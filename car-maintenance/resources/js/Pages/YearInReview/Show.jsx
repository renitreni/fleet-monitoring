import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import BrandLogo from '@/Components/BrandLogo';

function Stat({ label, value }) {
    return (
        <div className="bg-[var(--surface)] p-5 sm:p-6">
            <p className="text-[9px] font-black uppercase tracking-[0.16em] text-[var(--text-muted)]">{label}</p>
            <p className="mt-3 font-mono text-3xl font-bold tracking-[-0.06em] sm:text-4xl">{value}</p>
        </div>
    );
}

function ReviewStats({ review }) {
    return (
        <div className="grid gap-px border border-[var(--border)] bg-[var(--border)] sm:grid-cols-2 lg:grid-cols-4">
            <Stat label="Kilometres driven" value={review.distance_km.toLocaleString()} />
            <Stat label="Total spend" value={review.total_spent.toFixed(2)} />
            <Stat label="Fuel spend" value={review.fuel_total.toFixed(2)} />
            <Stat label="Maintenance spend" value={review.maintenance_total.toFixed(2)} />
            <Stat label="Oil changes" value={review.oil_changes} />
            <Stat label="Maintenance records" value={review.maintenance_records} />
            <Stat label="Fuel logs" value={review.fuel_logs} />
            <Stat label="Badges earned" value={review.badges_earned} />
            <Stat label="Cars in garage" value={review.cars} />
            <Stat label="Trips joined" value={review.trips_joined} />
            <Stat label="Trips completed" value={review.trips_completed} />
        </div>
    );
}

function SharePanel({ shareUrl }) {
    const [copied, setCopied] = useState(false);
    const copy = async () => {
        try {
            await navigator.clipboard.writeText(shareUrl);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch {
            setCopied(false);
        }
    };

    return (
        <section className="mt-8 border border-[var(--border)] bg-[var(--surface)] p-6 sm:p-8" aria-label="Share">
            <p className="eyebrow">Share</p>
            <h2 className="mt-3 text-2xl font-black uppercase tracking-[-0.04em]">Share your year</h2>
            <p className="mt-3 max-w-xl text-sm leading-6 text-[var(--text-muted)]">
                Create a public link to this card. Anyone with the link can view it — disable it anytime.
            </p>
            {shareUrl ? (
                <div className="mt-5 flex flex-wrap items-center gap-3">
                    <code className="min-w-0 flex-1 truncate border border-[var(--border)] bg-[var(--surface-muted)] px-3 py-2 font-mono text-xs">
                        {shareUrl}
                    </code>
                    <button
                        type="button"
                        onClick={copy}
                        className="border border-[var(--accent)] px-4 py-2 text-[10px] font-black uppercase tracking-[0.16em] text-[var(--accent)] transition hover:bg-[var(--accent)] hover:text-white focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
                    >
                        {copied ? 'Copied' : 'Copy link'}
                    </button>
                    <button
                        type="button"
                        onClick={() => router.delete('/year-in-review/share', { preserveScroll: true })}
                        className="border border-[var(--border)] px-4 py-2 text-[10px] font-black uppercase tracking-[0.16em] text-[var(--text-muted)] transition hover:border-red-500 hover:text-red-500 focus:outline-none focus:ring-2 focus:ring-red-500"
                    >
                        Disable
                    </button>
                </div>
            ) : (
                <button
                    type="button"
                    onClick={() => router.post('/year-in-review/share', {}, { preserveScroll: true })}
                    className="mt-5 inline-flex items-center justify-center bg-[var(--accent)] px-5 py-3 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
                >
                    Create share link
                </button>
            )}
        </section>
    );
}

function ReviewHeading({ review }) {
    return (
        <div>
            <p className="eyebrow">Year in review</p>
            <h1 className="mt-3 text-4xl font-black uppercase leading-[0.9] tracking-[-0.05em] sm:text-6xl">
                {review.name}
                <br />
                <span className="text-[var(--text-muted)]">{review.year}</span>
            </h1>
        </div>
    );
}

export default function Show() {
    const { review, shareUrl, isOwner } = usePage().props;
    const currentYear = new Date().getFullYear();

    if (!isOwner) {
        return (
            <div className="min-h-screen bg-[var(--background)] text-[var(--text)]">
                <Head title={`${review.name}'s ${review.year} year in review`} />
                <div className="motologic-grid pointer-events-none fixed inset-0 opacity-25" />
                <header className="relative z-10 mx-auto flex h-20 max-w-[1480px] items-center justify-between px-5 sm:px-8 lg:px-12">
                    <Link href="/" aria-label="Motologic home">
                        <BrandLogo wordmarkClassName="text-[var(--text)]" />
                    </Link>
                </header>
                <main className="relative z-10 mx-auto max-w-[1480px] px-5 py-10 sm:px-8 lg:px-12">
                    <ReviewHeading review={review} />
                    <div className="mt-10">
                        <ReviewStats review={review} />
                    </div>
                    <section className="mt-10 border border-[var(--border)] bg-[var(--surface)] p-6 sm:p-8">
                        <p className="text-sm leading-6 text-[var(--text-muted)]">
                            Track maintenance, fuel, and road trips for your own car — free.
                        </p>
                        <Link
                            href="/register"
                            className="mt-4 inline-flex items-center justify-center bg-[var(--accent)] px-5 py-3 text-xs font-black uppercase tracking-[0.16em] text-white transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[var(--accent)]"
                        >
                            Start your garage <span className="ml-3">→</span>
                        </Link>
                    </section>
                </main>
            </div>
        );
    }

    return (
        <AuthenticatedLayout
            title="Year in review"
            header={
                <div>
                    <p className="text-[10px] font-black uppercase tracking-[0.22em] text-[var(--accent)]">
                        Garage / Year in review
                    </p>
                    <h1 className="mt-2 text-3xl font-black uppercase tracking-[-0.04em]">Year in review</h1>
                </div>
            }
        >
            <div className="motologic-grid pointer-events-none fixed inset-0 opacity-25" />
            <div className="relative mx-auto max-w-[1480px] px-5 py-8 sm:px-8 lg:px-12 lg:py-12">
                <section className="flex flex-wrap items-end justify-between gap-6 border border-[var(--border)] bg-[var(--surface)] p-7 sm:p-10">
                    <ReviewHeading review={review} />
                    <nav className="flex items-center gap-3" aria-label="Year navigation">
                        <Link
                            href={`/year-in-review?year=${review.year - 1}`}
                            className="border border-[var(--border)] px-4 py-2 font-mono text-sm font-bold transition hover:border-[var(--accent)] hover:text-[var(--accent)]"
                        >
                            ← {review.year - 1}
                        </Link>
                        {review.year < currentYear && (
                            <Link
                                href={`/year-in-review?year=${review.year + 1}`}
                                className="border border-[var(--border)] px-4 py-2 font-mono text-sm font-bold transition hover:border-[var(--accent)] hover:text-[var(--accent)]"
                            >
                                {review.year + 1} →
                            </Link>
                        )}
                    </nav>
                </section>

                <div className="mt-6">
                    <ReviewStats review={review} />
                </div>

                <SharePanel shareUrl={shareUrl} />
            </div>
        </AuthenticatedLayout>
    );
}
