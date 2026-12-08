import { useRef } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import Button from '@/Components/Button';
import ErrorMessage from '@/Components/ErrorMessage';
import Label from '@/Components/Label';
import TextInput from '@/Components/TextInput';

function formatBytes(bytes) {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

export default function DocumentVault({ car, documents, categories, canStore }) {
    const fileInput = useRef(null);
    const form = useForm({
        title: '',
        category: categories[0]?.value ?? 'other',
        document: null,
        expires_at: '',
        notes: '',
    });

    const submit = (event) => {
        event.preventDefault();
        form.post(`/cars/${car.id}/documents`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                if (fileInput.current) fileInput.current.value = '';
            },
        });
    };

    const remove = (document) => {
        router.delete(`/cars/${car.id}/documents/${document.id}`, { preserveScroll: true });
    };

    return (
        <div className="space-y-6 p-6">
            {canStore ? (
                <form onSubmit={submit} className="grid gap-4 sm:grid-cols-2">
                    <div>
                        <Label htmlFor="document_title">Title</Label>
                        <TextInput
                            id="document_title"
                            value={form.data.title}
                            maxLength={255}
                            onChange={(event) => form.setData('title', event.target.value)}
                        />
                        <ErrorMessage message={form.errors.title} />
                    </div>
                    <div>
                        <Label htmlFor="document_category">Category</Label>
                        <select
                            id="document_category"
                            value={form.data.category}
                            onChange={(event) => form.setData('category', event.target.value)}
                            className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            {categories.map((category) => (
                                <option key={category.value} value={category.value}>
                                    {category.label}
                                </option>
                            ))}
                        </select>
                        <ErrorMessage message={form.errors.category} />
                    </div>
                    <div>
                        <Label htmlFor="document_file">File</Label>
                        <input
                            ref={fileInput}
                            id="document_file"
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png,.webp"
                            onChange={(event) => form.setData('document', event.target.files[0] ?? null)}
                            className="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700"
                        />
                        <p className="mt-1 text-xs text-gray-500">PDF, JPG, PNG, or WebP. Maximum 10 MB.</p>
                        <ErrorMessage message={form.errors.document} />
                    </div>
                    <div>
                        <Label htmlFor="document_expires_at">Expiry date (optional)</Label>
                        <TextInput
                            id="document_expires_at"
                            type="date"
                            value={form.data.expires_at}
                            onChange={(event) => form.setData('expires_at', event.target.value)}
                        />
                        <ErrorMessage message={form.errors.expires_at} />
                    </div>
                    <div className="sm:col-span-2">
                        <Label htmlFor="document_notes">Notes (optional)</Label>
                        <textarea
                            id="document_notes"
                            value={form.data.notes}
                            maxLength={1000}
                            onChange={(event) => form.setData('notes', event.target.value)}
                            className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            rows={3}
                        />
                        <ErrorMessage message={form.errors.notes} />
                    </div>
                    <div className="flex items-center gap-4 sm:col-span-2">
                        <Button processing={form.processing}>Upload document</Button>
                        {form.progress && (
                            <progress value={form.progress.percentage} max="100" className="h-2 w-32">
                                {form.progress.percentage}%
                            </progress>
                        )}
                    </div>
                </form>
            ) : (
                <div className="rounded-md border border-indigo-200 bg-indigo-50 p-4">
                    <h4 className="text-sm font-semibold text-indigo-900">Document storage is a Premium feature</h4>
                    <p className="mt-1 text-sm leading-6 text-indigo-800">
                        Upgrade or earn a referral trial to upload receipts, registration, insurance, and inspection
                        documents. Your existing documents remain available below.
                    </p>
                    <Link href="/premium" className="mt-3 inline-flex text-sm font-semibold text-indigo-900 underline">
                        Explore Premium
                    </Link>
                </div>
            )}

            {documents.length > 0 ? (
                <ul className="divide-y divide-gray-100" aria-label="Stored documents">
                    {documents.map((document) => (
                        <li
                            key={document.id}
                            className="flex flex-col gap-3 py-4 sm:flex-row sm:items-start sm:justify-between"
                        >
                            <div className="min-w-0">
                                <p className="font-medium text-gray-900">{document.title}</p>
                                <p className="mt-1 text-sm text-gray-500">
                                    {document.category_label} · {document.original_filename} ·{' '}
                                    {formatBytes(document.size_bytes)}
                                </p>
                                {document.expires_at && (
                                    <p className="mt-1 text-sm text-gray-600">Expires {document.expires_at}</p>
                                )}
                                {document.notes && <p className="mt-2 text-sm text-gray-600">{document.notes}</p>}
                            </div>
                            <div className="flex shrink-0 gap-3 text-sm">
                                <a href={document.download_url} className="font-medium text-indigo-600 hover:underline">
                                    Download
                                </a>
                                <button
                                    type="button"
                                    onClick={() => remove(document)}
                                    className="font-medium text-red-600 hover:underline"
                                >
                                    Delete
                                </button>
                            </div>
                        </li>
                    ))}
                </ul>
            ) : (
                <p className="text-sm text-gray-600">No documents stored for this car yet.</p>
            )}
        </div>
    );
}
