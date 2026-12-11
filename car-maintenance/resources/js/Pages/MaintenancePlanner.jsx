import { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { calculateMaintenancePlan } from '@/lib/maintenancePlanner';

const initialValues = {
    lastServiceDate: '',
    lastServiceMileage: '',
    currentMileage: '',
    dailyDistance: '30',
    intervalKilometers: '10000',
    intervalMonths: '12',
};

const checklistGroups = [
    {
        title: 'Before the next service',
        items: [
            'Record the current odometer reading and service date.',
            'Check the owner’s manual for the correct oil specification and interval.',
            'Note leaks, warning lights, unusual sounds, or changes in drivability.',
            'Gather previous invoices so repeated work and replaced parts are easy to identify.',
        ],
    },
    {
        title: 'Routine ownership checks',
        items: [
            'Check tire pressures, tread depth, and uneven wear.',
            'Inspect engine oil, coolant, brake fluid, and washer fluid as the manual directs.',
            'Test exterior lights, wipers, horn, and windshield washers.',
            'Inspect accessible belts, hoses, battery terminals, and underbody areas for obvious damage.',
        ],
    },
    {
        title: 'After the service',
        items: [
            'Verify the invoice lists the oil specification, filter, parts, and work performed.',
            'Reset the service reminder only after confirming the completed work.',
            'Record the odometer reading and next due distance or date in Motologic.',
            'Check for leaks and confirm fluid levels after the engine has cooled.',
        ],
    },
];

function formatDate(value) {
    return new Intl.DateTimeFormat('en-PH', { dateStyle: 'long', timeZone: 'UTC' }).format(
        new Date(`${value}T00:00:00Z`)
    );
}

function Field({ label, name, value, onChange, hint, type = 'number', ...inputProps }) {
    return (
        <label className="block">
            <span className="text-xs font-black uppercase tracking-[0.12em]">{label}</span>
            <input
                type={type}
                name={name}
                value={value}
                onChange={(event) => onChange(name, event.target.value)}
                className="mt-2 w-full border border-[var(--border)] bg-[var(--background)] px-4 py-3 text-base outline-none transition focus:border-[var(--accent)]"
                {...inputProps}
            />
            {hint && <span className="mt-2 block text-xs leading-5 text-[var(--text-muted)]">{hint}</span>}
        </label>
    );
}

export default function MaintenancePlanner({ canonicalUrl }) {
    const [values, setValues] = useState(initialValues);
    const [result, setResult] = useState(null);
    const [error, setError] = useState('');

    const updateValue = (name, value) => {
        setValues((current) => ({ ...current, [name]: value }));
        setResult(null);
        setError('');
    };

    const calculate = (event) => {
        event.preventDefault();

        try {
            setResult(calculateMaintenancePlan(values));
            setError('');
        } catch (exception) {
            setResult(null);
            setError(exception instanceof Error ? exception.message : 'Check the values and try again.');
        }
    };

    return (
        <AuthenticatedLayout title="Free Oil Change & Maintenance Planner">
            <Head>
                <meta
                    name="description"
                    content="Estimate your next oil-change date and mileage with Motologic’s free maintenance planner, then print a practical service checklist."
                />
                <link rel="canonical" href={canonicalUrl} />
            </Head>

            <section className="border-b border-[var(--border)] px-5 py-16 sm:px-8 lg:py-24">
                <div className="mx-auto grid max-w-[1180px] gap-10 lg:grid-cols-[1fr_.7fr] lg:items-end">
                    <div>
                        <p className="eyebrow">Free maintenance tool</p>
                        <h1 className="mt-5 text-5xl font-black uppercase leading-[0.9] tracking-[-0.05em] sm:text-7xl">
                            Know what’s due.
                            <br />
                            <span className="text-[var(--accent)]">Plan what’s next.</span>
                        </h1>
                    </div>
                    <p className="text-lg leading-8 text-[var(--text-muted)]">
                        Compare distance and time limits using your actual service history. No account, personal data,
                        or vehicle identification is needed for this estimate.
                    </p>
                </div>
            </section>

            <div className="mx-auto grid max-w-[1180px] gap-10 px-5 py-12 sm:px-8 lg:grid-cols-2 lg:py-20">
                <section aria-labelledby="planner-heading">
                    <p className="eyebrow">Oil-change estimate</p>
                    <h2 id="planner-heading" className="mt-3 text-3xl font-black uppercase tracking-tight">
                        Your last service and driving pattern
                    </h2>
                    <form onSubmit={calculate} className="mt-8 space-y-5" noValidate>
                        <Field
                            label="Last oil-change date"
                            name="lastServiceDate"
                            type="date"
                            value={values.lastServiceDate}
                            onChange={updateValue}
                            required
                        />
                        <div className="grid gap-5 sm:grid-cols-2">
                            <Field
                                label="Mileage at that service"
                                name="lastServiceMileage"
                                value={values.lastServiceMileage}
                                onChange={updateValue}
                                min="0"
                                max="2000000"
                                step="1"
                                placeholder="40,000"
                                required
                            />
                            <Field
                                label="Current mileage"
                                name="currentMileage"
                                value={values.currentMileage}
                                onChange={updateValue}
                                min="0"
                                max="2000000"
                                step="1"
                                placeholder="46,500"
                                required
                            />
                        </div>
                        <Field
                            label="Average distance per day / km"
                            name="dailyDistance"
                            value={values.dailyDistance}
                            onChange={updateValue}
                            min="0"
                            max="2000"
                            step="0.1"
                            hint="Use 0 if you only want the time-based estimate."
                            required
                        />
                        <div className="grid gap-5 sm:grid-cols-2">
                            <Field
                                label="Oil interval / km"
                                name="intervalKilometers"
                                value={values.intervalKilometers}
                                onChange={updateValue}
                                min="1"
                                max="100000"
                                step="1"
                                required
                            />
                            <Field
                                label="Oil interval / months"
                                name="intervalMonths"
                                value={values.intervalMonths}
                                onChange={updateValue}
                                min="1"
                                max="120"
                                step="1"
                                required
                            />
                        </div>
                        <p className="border-l-2 border-[var(--accent)] pl-4 text-sm leading-6 text-[var(--text-muted)]">
                            Use the interval in your owner’s manual or service plan. Driving conditions can require a
                            shorter severe-service interval.
                        </p>
                        {error && (
                            <p role="alert" className="border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-600">
                                {error}
                            </p>
                        )}
                        <button
                            type="submit"
                            className="w-full bg-[var(--accent)] px-6 py-4 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:opacity-90"
                        >
                            Calculate next service
                        </button>
                    </form>
                </section>

                <section aria-labelledby="estimate-heading" className="lg:pl-4">
                    <p className="eyebrow">Your estimate</p>
                    <h2 id="estimate-heading" className="mt-3 text-3xl font-black uppercase tracking-tight">
                        The earlier limit wins
                    </h2>
                    {!result ? (
                        <div className="mt-8 border border-dashed border-[var(--border)] p-8 text-sm leading-7 text-[var(--text-muted)]">
                            Enter your service details to see the estimated due mileage, due date, remaining distance,
                            and whether distance or time is likely to come first.
                        </div>
                    ) : (
                        <div className="mt-8 border border-[var(--border)] bg-[var(--surface)]" aria-live="polite">
                            <div className="border-b border-[var(--border)] p-6">
                                <p className="text-xs font-black uppercase tracking-[0.14em] text-[var(--text-muted)]">
                                    {result.isOverdue ? 'Service attention needed' : 'Estimated next service'}
                                </p>
                                <p className="mt-3 text-3xl font-black tracking-tight text-[var(--accent)]">
                                    {result.isOverdue ? 'Now due or overdue' : formatDate(result.nextServiceDate)}
                                </p>
                                <p className="mt-3 text-sm leading-6 text-[var(--text-muted)]">
                                    {result.isOverdue
                                        ? 'At least one interval limit has been reached. Confirm the vehicle’s service needs promptly.'
                                        : `${result.daysRemaining} days remaining under this estimate.`}
                                </p>
                            </div>
                            <dl className="grid grid-cols-2 gap-px bg-[var(--border)]">
                                <div className="bg-[var(--surface)] p-5">
                                    <dt className="text-[10px] font-black uppercase tracking-[0.12em] text-[var(--text-muted)]">
                                        Due mileage
                                    </dt>
                                    <dd className="mt-2 text-2xl font-black">
                                        {new Intl.NumberFormat('en-PH').format(result.mileageDueAt)} km
                                    </dd>
                                </div>
                                <div className="bg-[var(--surface)] p-5">
                                    <dt className="text-[10px] font-black uppercase tracking-[0.12em] text-[var(--text-muted)]">
                                        Distance remaining
                                    </dt>
                                    <dd className="mt-2 text-2xl font-black">
                                        {new Intl.NumberFormat('en-PH').format(Math.max(0, result.remainingKilometers))}{' '}
                                        km
                                    </dd>
                                </div>
                                <div className="bg-[var(--surface)] p-5">
                                    <dt className="text-[10px] font-black uppercase tracking-[0.12em] text-[var(--text-muted)]">
                                        Time limit
                                    </dt>
                                    <dd className="mt-2 text-sm font-bold">{formatDate(result.timeServiceDate)}</dd>
                                </div>
                                <div className="bg-[var(--surface)] p-5">
                                    <dt className="text-[10px] font-black uppercase tracking-[0.12em] text-[var(--text-muted)]">
                                        Distance estimate
                                    </dt>
                                    <dd className="mt-2 text-sm font-bold">
                                        {result.estimatedMileageDate
                                            ? formatDate(result.estimatedMileageDate)
                                            : 'Not estimated without daily distance'}
                                    </dd>
                                </div>
                            </dl>
                            <p className="border-t border-[var(--border)] p-5 text-sm leading-6 text-[var(--text-muted)]">
                                The <strong>{result.dueReason}</strong> limit arrives first in this estimate. Actual
                                requirements depend on the manufacturer’s schedule and your driving conditions.
                            </p>
                        </div>
                    )}
                    <div className="mt-6 border border-[var(--border)] p-6">
                        <h3 className="text-lg font-black uppercase">Keep the record automatically</h3>
                        <p className="mt-3 text-sm leading-6 text-[var(--text-muted)]">
                            Add your cars to Motologic to retain service entries, mileage, reminders, and
                            recommendations in one private garage.
                        </p>
                        <Link
                            href="/register"
                            className="mt-5 inline-block text-xs font-black uppercase tracking-[0.14em] text-[var(--accent)]"
                        >
                            Create your garage →
                        </Link>
                    </div>
                </section>
            </div>

            <section className="border-y border-[var(--border)] bg-[var(--surface)] px-5 py-14 sm:px-8 lg:py-20">
                <div className="mx-auto max-w-[1180px]">
                    <div className="flex flex-wrap items-end justify-between gap-5">
                        <div>
                            <p className="eyebrow">Printable service checklist</p>
                            <h2 className="mt-3 text-3xl font-black uppercase tracking-tight sm:text-4xl">
                                Bring a clear record to the workshop
                            </h2>
                        </div>
                        <button
                            type="button"
                            onClick={() => window.print()}
                            className="border border-[var(--border)] bg-[var(--background)] px-5 py-3 text-xs font-black uppercase tracking-[0.14em] print:hidden"
                        >
                            Print checklist
                        </button>
                    </div>
                    <div className="mt-8 grid gap-px bg-[var(--border)] md:grid-cols-3">
                        {checklistGroups.map((group) => (
                            <section key={group.title} className="bg-[var(--surface)] p-6">
                                <h3 className="text-lg font-black uppercase">{group.title}</h3>
                                <ul className="mt-5 space-y-4">
                                    {group.items.map((item) => (
                                        <li key={item}>
                                            <label className="flex items-start gap-3 text-sm leading-6 text-[var(--text-muted)]">
                                                <input
                                                    type="checkbox"
                                                    className="mt-1 h-4 w-4 shrink-0 accent-[var(--accent)] print:hidden"
                                                />
                                                <span>{item}</span>
                                            </label>
                                        </li>
                                    ))}
                                </ul>
                            </section>
                        ))}
                    </div>
                    <p className="mt-6 max-w-3xl text-xs leading-6 text-[var(--text-muted)]">
                        This planner provides estimates, not a manufacturer service schedule. Always follow the owner’s
                        manual and consult a qualified technician for vehicle-specific maintenance or safety concerns.
                    </p>
                </div>
            </section>
        </AuthenticatedLayout>
    );
}
