import { useState } from 'react';
import { Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import Button from '@/Components/Button';

export default function Show({ isPremium, trialEndsAt, features, referral }) {
    const [copied, setCopied] = useState(false);

    const copy = async () => {
        try {
            await navigator.clipboard.writeText(referral.url);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch {
            setCopied(false);
        }
    };

    return (
        <AuthenticatedLayout
            title="Premium"
            header={
                <div>
                    <p className="eyebrow">Motologic Premium</p>
                    <h1 className="mt-3 text-4xl font-black uppercase">More value from every car</h1>
                </div>
            }
        >
            <div className="mx-auto max-w-6xl px-5 py-8 sm:px-8">
                <section className="border border-[var(--border)] bg-[var(--surface)] p-6 sm:p-8">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-xs font-black uppercase tracking-[0.16em] text-[var(--accent)]">
                                {isPremium ? 'Premium active' : 'Free plan'}
                            </p>
                            <h2 className="mt-2 text-2xl font-black uppercase">Your plan</h2>
                            <p className="mt-2 text-sm leading-6 text-[var(--text-muted)]">
                                {isPremium
                                    ? 'All Premium features are available to you.'
                                    : 'Earn Premium through qualified referrals and put every feature to use.'}
                            </p>
                            {trialEndsAt && (
                                <p className="mt-2 text-sm font-semibold">
                                    Referral trial {new Date(trialEndsAt) > new Date() ? 'ends' : 'ended'} on{' '}
                                    {new Date(trialEndsAt).toLocaleDateString()}.
                                </p>
                            )}
                        </div>
                        {!isPremium && (
                            <a
                                href="#referral"
                                className="inline-flex items-center border border-[var(--accent)] bg-[var(--accent)] px-4 py-2 text-xs font-black uppercase tracking-widest text-white"
                            >
                                Earn Premium
                            </a>
                        )}
                    </div>
                </section>

                <ul className="mt-6 grid gap-4 md:grid-cols-2" aria-label="Premium features">
                    {features.map((feature) => (
                        <li key={feature.key} className="border border-[var(--border)] bg-[var(--surface)] p-6">
                            <div className="flex items-start justify-between gap-4">
                                <h2 className="text-lg font-black uppercase tracking-[-0.02em]">{feature.label}</h2>
                                <span
                                    className={`shrink-0 px-2 py-1 text-[10px] font-black uppercase tracking-widest ${feature.unlocked ? 'bg-green-100 text-green-800' : 'bg-[var(--surface-muted)] text-[var(--text-muted)]'}`}
                                >
                                    {feature.unlocked ? 'Unlocked' : 'Premium'}
                                </span>
                            </div>
                            <p className="mt-3 text-sm leading-6 text-[var(--text-muted)]">{feature.description}</p>
                        </li>
                    ))}
                </ul>

                <section id="referral" className="mt-6 border border-[var(--border)] bg-[var(--surface)] p-6 sm:p-8">
                    <p className="eyebrow">Referral reward</p>
                    <h2 className="mt-3 text-2xl font-black uppercase">Earn {referral.trial_days} days of Premium</h2>
                    <p className="mt-3 max-w-2xl text-sm leading-6 text-[var(--text-muted)]">
                        Every {referral.trial_threshold} friends who add their first car extend your Premium trial by{' '}
                        {referral.trial_days} days. Each qualified friend also gives you{' '}
                        {referral.bonus_slots > 0 ? 'bonus car slots' : 'a bonus car slot'}.
                    </p>
                    <div className="mt-6">
                        <div className="flex items-center justify-between gap-4 text-xs font-bold uppercase tracking-wide">
                            <span>Progress to your next trial</span>
                            <span>
                                {referral.progress} / {referral.trial_threshold}
                            </span>
                        </div>
                        <progress
                            value={referral.progress}
                            max={referral.trial_threshold}
                            className="mt-2 h-3 w-full accent-[var(--accent)]"
                            aria-label="Referral trial progress"
                        />
                    </div>
                    <div className="mt-5 flex flex-wrap items-center gap-3">
                        <code className="min-w-0 flex-1 truncate border border-[var(--border)] bg-[var(--surface-muted)] px-3 py-2 font-mono text-xs">
                            {referral.url}
                        </code>
                        <Button type="button" onClick={copy}>
                            {copied ? 'Copied' : 'Copy referral link'}
                        </Button>
                    </div>
                    <dl className="mt-6 grid grid-cols-3 gap-px bg-[var(--border)]">
                        {[
                            ['Invited', referral.referred_count],
                            ['Qualified', referral.qualified_count],
                            ['Bonus slots', referral.bonus_slots],
                        ].map(([label, value]) => (
                            <div key={label} className="bg-[var(--surface)] py-3 pr-3">
                                <dt className="text-[9px] font-bold uppercase tracking-[0.14em] text-[var(--text-muted)]">
                                    {label}
                                </dt>
                                <dd className="mt-1 font-mono text-sm font-bold">{value}</dd>
                            </div>
                        ))}
                    </dl>
                </section>

                <p className="mt-6 text-sm text-[var(--text-muted)]">
                    Ready to add another vehicle?{' '}
                    <Link href="/cars/create" className="font-bold text-[var(--accent)] hover:underline">
                        Add a car
                    </Link>
                    .
                </p>
            </div>
        </AuthenticatedLayout>
    );
}
