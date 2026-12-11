import test from 'node:test';
import assert from 'node:assert/strict';
import { calculateMaintenancePlan } from './maintenancePlanner.js';

const currentDate = new Date('2026-06-01T00:00:00Z');

function validValues(overrides = {}) {
    return {
        lastServiceDate: '2026-01-01',
        lastServiceMileage: '10000',
        currentMileage: '14000',
        dailyDistance: '50',
        intervalKilometers: '10000',
        intervalMonths: '12',
        ...overrides,
    };
}

test('uses the distance estimate when it arrives before the time interval', () => {
    const result = calculateMaintenancePlan(validValues(), currentDate);

    assert.equal(result.mileageDueAt, 20000);
    assert.equal(result.remainingKilometers, 6000);
    assert.equal(result.estimatedMileageDate, '2026-09-29');
    assert.equal(result.nextServiceDate, '2026-09-29');
    assert.equal(result.dueReason, 'distance');
    assert.equal(result.isOverdue, false);
});

test('uses the time interval when it arrives first', () => {
    const result = calculateMaintenancePlan(validValues({ intervalMonths: '6' }), currentDate);

    assert.equal(result.timeServiceDate, '2026-07-01');
    assert.equal(result.nextServiceDate, '2026-07-01');
    assert.equal(result.dueReason, 'time');
});

test('reports a service as overdue and handles month-end dates', () => {
    const overdue = calculateMaintenancePlan(validValues({ currentMileage: '20001' }), currentDate);
    const monthEnd = calculateMaintenancePlan(
        validValues({ lastServiceDate: '2025-08-31', intervalMonths: '6', currentMileage: '10000' }),
        new Date('2026-02-01T00:00:00Z')
    );

    assert.equal(overdue.isOverdue, true);
    assert.equal(overdue.nextServiceDate, '2026-06-01');
    assert.equal(monthEnd.timeServiceDate, '2026-02-28');
});

test('rejects impossible mileage and future service dates', () => {
    assert.throws(
        () => calculateMaintenancePlan(validValues({ currentMileage: '9000' }), currentDate),
        /Current mileage must be at least/
    );
    assert.throws(
        () => calculateMaintenancePlan(validValues({ lastServiceDate: '2026-06-02' }), currentDate),
        /cannot be in the future/
    );
    assert.throws(
        () => calculateMaintenancePlan(validValues({ intervalMonths: '6.5' }), currentDate),
        /whole number of months/
    );
});
