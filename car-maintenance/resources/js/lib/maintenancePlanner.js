const DAY_IN_MS = 24 * 60 * 60 * 1000;

function utcDate(value) {
    return new Date(Date.UTC(value.getFullYear(), value.getMonth(), value.getDate()));
}

function parseServiceDate(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        throw new Error('Enter the date of the last oil change.');
    }

    const date = new Date(`${value}T00:00:00Z`);

    if (Number.isNaN(date.getTime()) || date.toISOString().slice(0, 10) !== value) {
        throw new Error('Enter a valid last oil-change date.');
    }

    return date;
}

function positiveNumber(value, label, maximum) {
    const number = Number(value);

    if (!Number.isFinite(number) || number <= 0 || number > maximum) {
        throw new Error(`${label} must be greater than 0 and no more than ${maximum.toLocaleString()}.`);
    }

    return number;
}

function mileageNumber(value, label) {
    if (String(value).trim() === '') {
        throw new Error(`Enter ${label.toLowerCase()}.`);
    }

    const number = Number(value);

    if (!Number.isFinite(number) || number < 0 || number > 2000000) {
        throw new Error(`${label} must be between 0 and 2,000,000 km.`);
    }

    return number;
}

function addDays(date, days) {
    return new Date(date.getTime() + days * DAY_IN_MS);
}

function addMonths(date, months) {
    const targetMonth = date.getUTCMonth() + months;
    const lastDay = new Date(Date.UTC(date.getUTCFullYear(), targetMonth + 1, 0)).getUTCDate();

    return new Date(Date.UTC(date.getUTCFullYear(), targetMonth, Math.min(date.getUTCDate(), lastDay)));
}

function isoDate(date) {
    return date.toISOString().slice(0, 10);
}

export function calculateMaintenancePlan(values, currentDate = new Date()) {
    const today = utcDate(currentDate);
    const serviceDate = parseServiceDate(values.lastServiceDate);

    if (serviceDate > today) {
        throw new Error('The last oil-change date cannot be in the future.');
    }

    const lastMileage = mileageNumber(values.lastServiceMileage, 'Last service mileage');
    const currentMileage = mileageNumber(values.currentMileage, 'Current mileage');

    if (currentMileage < lastMileage) {
        throw new Error('Current mileage must be at least the mileage recorded at the last oil change.');
    }

    const dailyDistance = Number(values.dailyDistance);

    if (
        String(values.dailyDistance).trim() === '' ||
        !Number.isFinite(dailyDistance) ||
        dailyDistance < 0 ||
        dailyDistance > 2000
    ) {
        throw new Error('Average daily distance must be between 0 and 2,000 km.');
    }

    const intervalKilometers = positiveNumber(values.intervalKilometers, 'Distance interval', 100000);
    const intervalMonths = positiveNumber(values.intervalMonths, 'Time interval', 120);

    if (!Number.isInteger(intervalMonths)) {
        throw new Error('Time interval must be a whole number of months.');
    }

    const mileageDueAt = lastMileage + intervalKilometers;
    const remainingKilometers = Math.ceil(mileageDueAt - currentMileage);
    const timeServiceDate = addMonths(serviceDate, intervalMonths);
    const estimatedMileageDate =
        remainingKilometers <= 0
            ? today
            : dailyDistance > 0
              ? addDays(today, Math.ceil(remainingKilometers / dailyDistance))
              : null;
    const isOverdue = remainingKilometers <= 0 || timeServiceDate <= today;
    const mileageArrivesFirst = estimatedMileageDate && estimatedMileageDate <= timeServiceDate;
    const nextServiceDate = isOverdue ? today : mileageArrivesFirst ? estimatedMileageDate : timeServiceDate;

    return {
        mileageDueAt,
        remainingKilometers,
        timeServiceDate: isoDate(timeServiceDate),
        estimatedMileageDate: estimatedMileageDate ? isoDate(estimatedMileageDate) : null,
        nextServiceDate: isoDate(nextServiceDate),
        daysRemaining: Math.max(0, Math.ceil((nextServiceDate.getTime() - today.getTime()) / DAY_IN_MS)),
        isOverdue,
        dueReason: mileageArrivesFirst ? 'distance' : 'time',
    };
}
