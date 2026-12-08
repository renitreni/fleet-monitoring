import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import Button from '@/Components/Button';
import Label from '@/Components/Label';
import TextInput from '@/Components/TextInput';
import ErrorMessage from '@/Components/ErrorMessage';

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

const today = () => new Date().toISOString().split('T')[0];

export function barHeights(monthly) {
    const max = Math.max(...monthly.map((m) => m.total), 0);

    return monthly.map((m) => (max > 0 ? Math.round((m.total / max) * 100) : 0));
}

export default function CostSection({ car, summary, yearly, fuelLogs }) {
    const [form, setForm] = useState({ filled_at: today(), mileage: car.current_mileage, liters: '', cost: '' });
    const [errors, setErrors] = useState({});
    const [processing, setProcessing] = useState(false);

    const change = (field, value) => {
        setForm((prev) => ({ ...prev, [field]: value }));
        setErrors((prev) => ({ ...prev, [field]: null }));
    };

    const submit = (e) => {
        e.preventDefault();
        setProcessing(true);
        router.post(`/cars/${car.id}/fuel-logs`, form, {
            preserveScroll: true,
            onError: setErrors,
            onSuccess: () => setForm((prev) => ({ ...prev, liters: '', cost: '' })),
            onFinish: () => setProcessing(false),
        });
    };

    const selectYear = (year) =>
        router.get(`/cars/${car.id}`, { year }, { preserveScroll: true, preserveState: true, only: ['costSummary'] });

    const removeLog = (id) => router.delete(`/cars/${car.id}/fuel-logs/${id}`, { preserveScroll: true });

    const heights = summary ? barHeights(summary.monthly) : [];
    const years = summary ? [...new Set([summary.year, ...yearly.map((y) => y.year)])].sort((a, b) => b - a) : [];
    const stats = summary
        ? [
              { label: 'Total spend', value: summary.total.toFixed(2) },
              { label: 'Maintenance', value: summary.maintenance_total.toFixed(2) },
              { label: 'Fuel', value: summary.fuel_total.toFixed(2) },
              { label: 'Cost per km', value: summary.cost_per_km === null ? '—' : summary.cost_per_km.toFixed(3) },
          ]
        : [];

    return (
        <div className="space-y-6 p-6">
            {summary ? (
                <>
                    <div className="flex items-center gap-3">
                        <label htmlFor="cost_year" className="text-sm text-gray-600">
                            Year
                        </label>
                        <select
                            id="cost_year"
                            value={summary.year}
                            onChange={(e) => selectYear(e.target.value)}
                            className="rounded-md border-gray-300 text-sm shadow-sm"
                        >
                            {years.map((year) => (
                                <option key={year} value={year}>
                                    {year}
                                </option>
                            ))}
                        </select>
                    </div>

                    <dl className="grid gap-4 sm:grid-cols-4">
                        {stats.map((stat) => (
                            <div key={stat.label} className="rounded-md bg-gray-50 p-4">
                                <dt className="text-xs font-medium uppercase tracking-wide text-gray-500">
                                    {stat.label}
                                </dt>
                                <dd className="mt-1 text-sm font-semibold text-gray-900">{stat.value}</dd>
                            </div>
                        ))}
                    </dl>

                    <div
                        role="img"
                        aria-label={`Monthly spend for ${summary.year}`}
                        className="flex h-32 items-end gap-1"
                    >
                        {summary.monthly.map((m, i) => (
                            <div key={m.month} className="flex flex-1 flex-col items-center justify-end gap-1">
                                <div
                                    className="w-full rounded-t bg-indigo-500"
                                    style={{ height: `${heights[i]}%` }}
                                    title={`${MONTHS[i]}: ${m.total.toFixed(2)}`}
                                />
                                <span className="text-[10px] text-gray-500">{MONTHS[i]}</span>
                            </div>
                        ))}
                    </div>

                    {yearly.length > 0 && (
                        <table className="w-full text-left text-sm" aria-label="Yearly spend">
                            <thead className="text-xs uppercase text-gray-500">
                                <tr>
                                    <th className="py-1">Year</th>
                                    <th>Maintenance</th>
                                    <th>Fuel</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                {yearly.map((y) => (
                                    <tr key={y.year}>
                                        <td className="py-1">{y.year}</td>
                                        <td>{y.maintenance.toFixed(2)}</td>
                                        <td>{y.fuel.toFixed(2)}</td>
                                        <td className="font-semibold">{y.total.toFixed(2)}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    )}
                </>
            ) : (
                <div className="border border-[var(--border)] bg-[var(--surface-muted)] p-5">
                    <h4 className="text-sm font-black uppercase tracking-wide">Unlock cost analytics with Premium</h4>
                    <p className="mt-2 text-sm leading-6 text-[var(--text-muted)]">
                        See monthly spend charts, yearly breakdowns, and cost per km. Fuel logging remains available on
                        every plan.
                    </p>
                    <Link
                        href="/premium"
                        className="mt-4 inline-flex text-xs font-black uppercase tracking-widest text-[var(--accent)] hover:underline"
                    >
                        Explore Premium →
                    </Link>
                </div>
            )}

            <form onSubmit={submit} className="grid gap-4 sm:grid-cols-2">
                <div>
                    <Label htmlFor="fuel_filled_at">Date</Label>
                    <TextInput
                        id="fuel_filled_at"
                        type="date"
                        max={today()}
                        value={form.filled_at}
                        onChange={(e) => change('filled_at', e.target.value)}
                    />
                    {errors.filled_at && <ErrorMessage message={errors.filled_at} />}
                </div>
                <div>
                    <Label htmlFor="fuel_mileage">Mileage (km)</Label>
                    <TextInput
                        id="fuel_mileage"
                        type="number"
                        min="0"
                        value={form.mileage}
                        onChange={(e) => change('mileage', e.target.value)}
                    />
                    {errors.mileage && <ErrorMessage message={errors.mileage} />}
                </div>
                <div>
                    <Label htmlFor="fuel_liters">Liters</Label>
                    <TextInput
                        id="fuel_liters"
                        type="number"
                        min="0"
                        step="0.01"
                        value={form.liters}
                        onChange={(e) => change('liters', e.target.value)}
                    />
                    {errors.liters && <ErrorMessage message={errors.liters} />}
                </div>
                <div>
                    <Label htmlFor="fuel_cost">Cost</Label>
                    <TextInput
                        id="fuel_cost"
                        type="number"
                        min="0"
                        step="0.01"
                        value={form.cost}
                        onChange={(e) => change('cost', e.target.value)}
                    />
                    {errors.cost && <ErrorMessage message={errors.cost} />}
                </div>
                <div className="sm:col-span-2">
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Saving...' : 'Log Fill-up'}
                    </Button>
                </div>
            </form>

            {fuelLogs.length > 0 && (
                <ul className="divide-y divide-gray-100 text-sm" aria-label="Recent fill-ups">
                    {fuelLogs.map((log) => (
                        <li key={log.id} className="flex items-center justify-between py-2">
                            <span>
                                {log.filled_at} · {log.liters} L · {log.cost}
                            </span>
                            <button
                                type="button"
                                onClick={() => removeLog(log.id)}
                                className="text-red-600 hover:underline"
                            >
                                Delete
                            </button>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
