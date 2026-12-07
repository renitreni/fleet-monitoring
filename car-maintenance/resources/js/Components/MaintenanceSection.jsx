import { useState } from 'react';
import { router } from '@inertiajs/react';
import Button from '@/Components/Button';
import Label from '@/Components/Label';
import TextInput from '@/Components/TextInput';
import ErrorMessage from '@/Components/ErrorMessage';
import OilChangeStatus from '@/Components/OilChangeStatus';

const today = () => new Date().toISOString().split('T')[0];

export default function MaintenanceSection({ car, types, items, records }) {
    const [form, setForm] = useState({
        type: types[0]?.value ?? '',
        performed_at: today(),
        mileage: car.current_mileage,
        cost: '',
    });
    const [errors, setErrors] = useState({});
    const [processing, setProcessing] = useState(false);

    const change = (field, value) => {
        setForm((prev) => ({ ...prev, [field]: value }));
        setErrors((prev) => ({ ...prev, [field]: null }));
    };

    const submit = (e) => {
        e.preventDefault();
        setProcessing(true);
        router.post(`/cars/${car.id}/maintenance-records`, form, {
            preserveScroll: true,
            onError: setErrors,
            onSuccess: () => setForm((prev) => ({ ...prev, cost: '' })),
            onFinish: () => setProcessing(false),
        });
    };

    const remove = (id) => router.delete(`/cars/${car.id}/maintenance-records/${id}`, { preserveScroll: true });

    return (
        <div className="space-y-6 p-6">
            {items.length > 0 ? (
                <ul className="divide-y divide-gray-100" aria-label="Maintenance status">
                    {items.map((item) => (
                        <li key={item.type} className="flex items-center justify-between py-2 text-sm">
                            <div>
                                <p className="font-medium text-gray-900">{item.label}</p>
                                <p className="text-gray-500">
                                    {item.next_due_date ? `Due ${item.next_due_date}` : ''}
                                    {item.next_due_date && item.next_due_mileage ? ' or ' : ''}
                                    {item.next_due_mileage ? `${item.next_due_mileage.toLocaleString()} km` : ''}
                                </p>
                            </div>
                            <OilChangeStatus status={item.status} />
                        </li>
                    ))}
                </ul>
            ) : (
                <p className="text-sm text-gray-600">
                    Log tires, brakes, battery, registration, insurance, inspection or filters to get reminders.
                </p>
            )}

            <form onSubmit={submit} className="grid gap-4 sm:grid-cols-2">
                <div>
                    <Label htmlFor="maintenance_type">Type</Label>
                    <select
                        id="maintenance_type"
                        value={form.type}
                        onChange={(e) => change('type', e.target.value)}
                        className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        {types.map((type) => (
                            <option key={type.value} value={type.value}>
                                {type.label}
                            </option>
                        ))}
                    </select>
                    {errors.type && <ErrorMessage message={errors.type} />}
                </div>
                <div>
                    <Label htmlFor="maintenance_performed_at">Date</Label>
                    <TextInput
                        id="maintenance_performed_at"
                        type="date"
                        max={today()}
                        value={form.performed_at}
                        onChange={(e) => change('performed_at', e.target.value)}
                    />
                    {errors.performed_at && <ErrorMessage message={errors.performed_at} />}
                </div>
                <div>
                    <Label htmlFor="maintenance_mileage">Mileage (km)</Label>
                    <TextInput
                        id="maintenance_mileage"
                        type="number"
                        min="0"
                        value={form.mileage}
                        onChange={(e) => change('mileage', e.target.value)}
                    />
                    {errors.mileage && <ErrorMessage message={errors.mileage} />}
                </div>
                <div>
                    <Label htmlFor="maintenance_cost">Cost</Label>
                    <TextInput
                        id="maintenance_cost"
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
                        {processing ? 'Saving...' : 'Log Maintenance'}
                    </Button>
                </div>
            </form>

            {records.length > 0 && (
                <ul className="divide-y divide-gray-100 text-sm" aria-label="Recent maintenance">
                    {records.map((record) => (
                        <li key={record.id} className="flex items-center justify-between py-2">
                            <span>
                                {record.label} · {record.performed_at}
                                {record.cost ? ` · ${record.cost}` : ''}
                            </span>
                            <button
                                type="button"
                                onClick={() => remove(record.id)}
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
