import { useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import TripLeaderboard from '@/Components/TripLeaderboard';
import RoutePreview from '@/Components/RoutePreview';
import RouteLeaderboard from '@/Components/RouteLeaderboard';
import BrandLogo from '@/Components/BrandLogo';
import ThemeToggle from '@/Components/ThemeToggle';
import { useTheme } from '@/Contexts/ThemeContext';

const Arrow = () => (
    <svg viewBox="0 0 24 24" fill="none" className="h-5 w-5" aria-hidden="true">
        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" strokeWidth="1.8" strokeLinecap="square" />
    </svg>
);

const OilDropIcon = () => (
    <svg viewBox="0 0 24 24" fill="none" className="h-5 w-5" aria-hidden="true">
        <path
            d="M12 3.5s6 6.3 6 10.9a6 6 0 1 1-12 0c0-4.6 6-10.9 6-10.9Z"
            stroke="currentColor"
            strokeWidth="1.6"
            strokeLinejoin="round"
        />
    </svg>
);

const GaugeIcon = () => (
    <svg viewBox="0 0 24 24" fill="none" className="h-5 w-5" aria-hidden="true">
        <path d="M4.5 15a7.5 7.5 0 1 1 15 0" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
        <path d="m12 15 3.8-3.8" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
        <circle cx="12" cy="15" r="1.5" fill="currentColor" />
    </svg>
);

const SparkIcon = () => (
    <svg viewBox="0 0 24 24" fill="none" className="h-5 w-5" aria-hidden="true">
        <path
            d="m12 4 1.9 4.8L18.5 10l-4.6 1.2L12 16l-1.9-4.8L5.5 10l4.6-1.2L12 4Z"
            stroke="currentColor"
            strokeWidth="1.5"
            strokeLinejoin="round"
        />
    </svg>
);

const MenuIcon = ({ open }) => (
    <svg viewBox="0 0 24 24" fill="none" className="h-5 w-5" aria-hidden="true">
        {open ? (
            <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" strokeWidth="1.8" strokeLinecap="square" />
        ) : (
            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" strokeWidth="1.8" strokeLinecap="square" />
        )}
    </svg>
);

const navLinks = [
    { href: '#platform', label: 'Platform' },
    { href: '#intelligence', label: 'Intelligence' },
    { href: '#road-trips', label: 'Road trips' },
    { href: '#journal', label: 'Journal' },
    { href: '#garage', label: 'Your garage' },
];

const StatusIcon = ({ children }) => (
    <span className="grid h-11 w-11 shrink-0 place-items-center border border-white/10 bg-white/[0.04] text-[#ee2b24]">
        {children}
    </span>
);

function formatDate(value) {
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'long' }).format(new Date(value));
}

export default function Welcome({ publicTrips = [], recentPosts = [] }) {
    const user = usePage().props.auth?.user;
    const { theme } = useTheme();
    const [menuOpen, setMenuOpen] = useState(false);

    return (
        <>
            <Head title="Free Car Maintenance Tracker & Oil Change Reminders">
                <meta
                    name="description"
                    content="Motologic tracks mileage and oil changes, predicts your next service before the warning light, and recommends the right engine oil for your car — free."
                />
                <link rel="canonical" href="https://motologic.tech/" />
                <meta property="og:type" content="website" />
                <meta property="og:site_name" content="Motologic" />
                <meta property="og:title" content="Motologic — Free Car Maintenance Tracker & Oil Change Reminders" />
                <meta
                    property="og:description"
                    content="Motologic tracks mileage and oil changes, predicts your next service before the warning light, and recommends the right engine oil for your car — free."
                />
                <meta property="og:url" content="https://motologic.tech/" />
                <meta property="og:image" content="https://motologic.tech/images/motologic-hero.png" />
                <meta name="twitter:card" content="summary_large_image" />
                <meta name="twitter:title" content="Motologic — Free Car Maintenance Tracker & Oil Change Reminders" />
                <meta
                    name="twitter:description"
                    content="Track mileage, get oil-change reminders, and know the right oil for your engine — free."
                />
                <meta name="twitter:image" content="https://motologic.tech/images/motologic-hero.png" />
            </Head>

            <div className="editorial-shell min-h-screen bg-[var(--background)] text-[var(--text)] selection:bg-[var(--accent)] selection:text-white">
                <header className="hero-header absolute inset-x-0 top-0 z-40 border-b border-white/10">
                    <nav className="mx-auto flex h-20 max-w-[1480px] items-center justify-between px-5 sm:px-8 lg:px-12">
                        <a href="#top" aria-label="Motologic home">
                            <BrandLogo wordmarkClassName="text-white" />
                        </a>
                        <div className="hidden items-center gap-9 text-[12px] font-bold uppercase tracking-[0.18em] text-white/55 lg:flex">
                            {navLinks.map((link) => (
                                <a key={link.href} href={link.href} className="transition hover:text-white">
                                    {link.label}
                                </a>
                            ))}
                            <Link href="/maintenance-planner" className="transition hover:text-white">
                                Planner
                            </Link>
                            <Link href="/routes" className="transition hover:text-white">
                                Browse routes
                            </Link>
                        </div>
                        <div className="flex items-center gap-4">
                            <ThemeToggle />
                            <button
                                type="button"
                                onClick={() => setMenuOpen((open) => !open)}
                                aria-expanded={menuOpen}
                                aria-controls="mobile-nav"
                                aria-label={menuOpen ? 'Close navigation menu' : 'Open navigation menu'}
                                className="grid h-10 w-10 place-items-center border border-white/20 text-white transition hover:border-white lg:hidden"
                            >
                                <MenuIcon open={menuOpen} />
                            </button>
                            {user ? (
                                <Link
                                    href="/dashboard"
                                    className="group flex items-center gap-3 bg-[#ee2b24] px-5 py-3 text-xs font-black uppercase tracking-[0.14em] transition hover:bg-white hover:text-black"
                                >
                                    My Dashboard <Arrow />
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href="/login"
                                        className="hidden text-sm font-semibold text-white/65 transition hover:text-white sm:block"
                                    >
                                        Sign in
                                    </Link>
                                    <Link
                                        href="/register"
                                        className="group flex items-center gap-3 bg-[#ee2b24] px-5 py-3 text-xs font-black uppercase tracking-[0.14em] transition hover:bg-white hover:text-black"
                                    >
                                        Get started <Arrow />
                                    </Link>
                                </>
                            )}
                        </div>
                    </nav>
                    {menuOpen && (
                        <div
                            id="mobile-nav"
                            className="border-t border-white/10 bg-[#090b0d]/95 px-5 py-6 backdrop-blur-xl sm:px-8 lg:hidden"
                        >
                            <div className="flex flex-col gap-5 text-[13px] font-bold uppercase tracking-[0.18em] text-white/70">
                                {navLinks.map((link) => (
                                    <a
                                        key={link.href}
                                        href={link.href}
                                        onClick={() => setMenuOpen(false)}
                                        className="transition hover:text-white"
                                    >
                                        {link.label}
                                    </a>
                                ))}
                                <Link
                                    href="/maintenance-planner"
                                    onClick={() => setMenuOpen(false)}
                                    className="transition hover:text-white"
                                >
                                    Maintenance planner
                                </Link>
                                <Link
                                    href="/routes"
                                    onClick={() => setMenuOpen(false)}
                                    className="transition hover:text-white"
                                >
                                    Browse routes
                                </Link>
                                {!user && (
                                    <Link
                                        href="/login"
                                        onClick={() => setMenuOpen(false)}
                                        className="border-t border-white/10 pt-5 transition hover:text-white"
                                    >
                                        Sign in
                                    </Link>
                                )}
                            </div>
                        </div>
                    )}
                </header>

                <main id="top">
                    <section className="hero-stage relative isolate min-h-[82vh] overflow-hidden border-b border-white/10">
                        <img
                            src={theme === 'dark' ? '/images/motologic-hero.png' : '/images/motologic-hero-light.png'}
                            alt={`Graphite performance car in a ${theme === 'dark' ? 'night-time' : 'daylight'} pit lane`}
                            fetchPriority="high"
                            decoding="async"
                            className="absolute inset-0 h-full w-full object-cover object-[66%_center]"
                        />
                        <div className="absolute inset-0 bg-[linear-gradient(90deg,#090b0d_0%,rgba(9,11,13,.93)_27%,rgba(9,11,13,.35)_64%,rgba(9,11,13,.06)_100%)]" />
                        <div className="absolute inset-0 bg-[linear-gradient(180deg,rgba(9,11,13,.55)_0%,transparent_25%,transparent_70%,#090b0d_100%)]" />
                        <div className="motologic-grid absolute inset-0 opacity-25" />

                        <div className="relative mx-auto flex min-h-[82vh] max-w-[1480px] items-end px-5 pb-20 pt-36 sm:px-8 lg:items-center lg:px-12 lg:pb-0">
                            <div className="max-w-[760px]">
                                <div className="flex items-center gap-3 text-[11px] font-black uppercase tracking-[0.26em] text-white/55">
                                    <span className="h-px w-10 bg-[#ee2b24]" /> Free car maintenance tracker
                                </div>
                                <h1 className="mt-7 text-[clamp(4.6rem,9vw,9.6rem)] font-black uppercase leading-[0.78] tracking-[-0.075em]">
                                    Drive
                                    <br />
                                    <span className="text-outline">ready.</span>
                                </h1>
                                <p className="mt-9 max-w-xl text-lg leading-8 text-white/65 sm:text-xl">
                                    Motologic logs every kilometer and oil change, predicts your next service before the
                                    warning light, and recommends the exact oil your engine needs — free.
                                </p>
                                <div className="mt-10 flex flex-col gap-5 sm:flex-row sm:items-center">
                                    <Link
                                        href="/register"
                                        className="group flex w-fit items-center gap-6 bg-white px-7 py-4 text-sm font-black uppercase tracking-[0.12em] text-black transition hover:bg-[#ee2b24] hover:text-white"
                                    >
                                        Add your car <Arrow />
                                    </Link>
                                    <a
                                        href="#platform"
                                        className="flex w-fit items-center gap-3 border border-white/25 px-7 py-4 text-sm font-black uppercase tracking-[0.12em] text-white/80 transition hover:border-white hover:text-white"
                                    >
                                        See how it works
                                    </a>
                                    <p className="text-xs font-bold uppercase tracking-[0.16em] text-white/55">
                                        No card · Setup in 2 minutes
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="absolute bottom-0 right-0 hidden w-[380px] border-l border-t border-white/10 bg-black/55 p-6 backdrop-blur-xl xl:block">
                            <div className="flex items-center justify-between text-[10px] font-black uppercase tracking-[0.2em] text-white/55">
                                <span>Vehicle status</span>
                                <span className="flex items-center gap-2 text-[#72e69b]">
                                    <span
                                        aria-hidden="true"
                                        className="h-1.5 w-1.5 animate-pulse rounded-full bg-[#72e69b]"
                                    />
                                    Ready
                                </span>
                            </div>
                            <div className="mt-5 flex items-end justify-between">
                                <div>
                                    <p className="text-sm text-white/65">2019 Honda Civic</p>
                                    <p className="mt-1 text-2xl font-bold tracking-tight">7,420 km</p>
                                </div>
                                <p className="font-mono text-xs text-white/55">MQL-019</p>
                            </div>
                        </div>
                    </section>

                    <section className="border-b border-white/10 bg-[#090b0d]">
                        <div className="mx-auto grid max-w-[1480px] divide-y divide-white/10 px-5 sm:px-8 md:grid-cols-3 md:divide-x md:divide-y-0 lg:px-12">
                            {[
                                ['01', 'Track', 'Service history and mileage, always in sync.'],
                                ['02', 'Predict', 'Know what is due before the warning light.'],
                                ['03', 'Protect', 'The right oil spec for your engine and climate.'],
                            ].map(([number, title, copy]) => (
                                <div
                                    key={number}
                                    className="flex gap-6 py-8 md:px-7 md:first:pl-0 md:last:pr-0 lg:py-10"
                                >
                                    <span className="font-mono text-xs text-[#ee2b24]">/{number}</span>
                                    <div>
                                        <h2 className="text-lg font-bold uppercase tracking-[-0.01em]">{title}</h2>
                                        <p className="mt-2 text-sm leading-6 text-white/55">{copy}</p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </section>

                    <section id="platform" className="px-5 py-24 sm:px-8 lg:px-12 lg:py-36">
                        <div className="mx-auto max-w-[1384px]">
                            <div className="grid gap-8 lg:grid-cols-2 lg:items-end">
                                <div>
                                    <p className="eyebrow">The cockpit</p>
                                    <h2 className="mt-6 text-5xl font-black uppercase leading-[0.9] tracking-[-0.055em] sm:text-7xl">
                                        Everything your car needs.
                                        <br />
                                        <span className="text-white/30">Nothing it doesn’t.</span>
                                    </h2>
                                </div>
                                <p className="max-w-lg text-lg leading-8 text-white/45 lg:justify-self-end">
                                    A clean command center for every vehicle you own. See health, maintenance, and
                                    recommendations without digging through receipts or guessing at intervals.
                                </p>
                            </div>

                            <div className="relative mt-16 overflow-hidden border border-white/10 bg-[#101316]">
                                <div className="flex h-12 items-center justify-between border-b border-white/10 px-5">
                                    <span className="font-mono text-[10px] uppercase tracking-[0.18em] text-white/45">
                                        Garage / Overview
                                    </span>
                                    <span className="flex gap-1.5" aria-hidden="true">
                                        <span className="h-1.5 w-1.5 rounded-full bg-[var(--border)]" />
                                        <span className="h-1.5 w-1.5 rounded-full bg-[var(--border)]" />
                                        <span className="h-1.5 w-1.5 rounded-full bg-[#ee2b24]" />
                                    </span>
                                </div>
                                <div className="grid lg:grid-cols-[1.25fr_.75fr]">
                                    <div className="border-b border-white/10 p-6 sm:p-10 lg:border-b-0 lg:border-r">
                                        <div className="flex flex-col justify-between gap-8 sm:flex-row sm:items-start">
                                            <div>
                                                <p className="text-xs font-bold uppercase tracking-[0.18em] text-[#ee2b24]">
                                                    Daily driver
                                                </p>
                                                <h3 className="mt-3 text-4xl font-bold tracking-[-0.04em]">
                                                    Honda Civic RS
                                                </h3>
                                                <p className="mt-2 font-mono text-xs text-white/45">
                                                    2019 · 1.5L TURBO · CVT
                                                </p>
                                            </div>
                                            <span className="w-fit border border-[#72e69b]/25 bg-[#72e69b]/10 px-3 py-2 text-[10px] font-black uppercase tracking-[0.16em] text-[#72e69b]">
                                                All systems ready
                                            </span>
                                        </div>
                                        <div className="mt-16 grid grid-cols-2 gap-px bg-white/10 sm:grid-cols-4">
                                            {[
                                                ['42,180', 'Odometer / km'],
                                                ['84%', 'Oil life'],
                                                ['12', 'Days to service'],
                                                ['0W-20', 'Recommended'],
                                            ].map(([value, label]) => (
                                                <div key={label} className="bg-[#101316] py-5 pr-3">
                                                    <p className="text-2xl font-bold tracking-tight sm:text-3xl">
                                                        {value}
                                                    </p>
                                                    <p className="mt-2 text-[9px] font-bold uppercase tracking-[0.16em] text-white/45">
                                                        {label}
                                                    </p>
                                                </div>
                                            ))}
                                        </div>
                                        <div className="mt-10">
                                            <div className="flex justify-between text-[10px] font-bold uppercase tracking-[0.15em] text-white/55">
                                                <span>Service interval</span>
                                                <span>6,720 / 8,000 km</span>
                                            </div>
                                            <div className="mt-4 h-1 bg-white/10">
                                                <div className="h-full w-[84%] bg-[#ee2b24]" />
                                            </div>
                                        </div>
                                    </div>
                                    <div className="p-6 sm:p-10">
                                        <p className="text-[10px] font-black uppercase tracking-[0.2em] text-white/45">
                                            Next actions
                                        </p>
                                        <div className="mt-7 space-y-3">
                                            <div className="flex items-center gap-4 border border-white/10 bg-white/[0.025] p-4">
                                                <StatusIcon>
                                                    <OilDropIcon />
                                                </StatusIcon>
                                                <div className="min-w-0 grow">
                                                    <p className="text-sm font-bold">Engine oil</p>
                                                    <p className="mt-1 text-xs text-white/55">Due in 12 days</p>
                                                </div>
                                                <span className="text-xs font-bold text-[#ee2b24]">84%</span>
                                            </div>
                                            <div className="flex items-center gap-4 border border-white/10 bg-white/[0.025] p-4">
                                                <StatusIcon>
                                                    <GaugeIcon />
                                                </StatusIcon>
                                                <div className="min-w-0 grow">
                                                    <p className="text-sm font-bold">Mileage update</p>
                                                    <p className="mt-1 text-xs text-white/55">
                                                        Last updated 4 days ago
                                                    </p>
                                                </div>
                                                <Arrow />
                                            </div>
                                            <div className="flex items-center gap-4 border border-white/10 bg-white/[0.025] p-4">
                                                <StatusIcon>
                                                    <SparkIcon />
                                                </StatusIcon>
                                                <div className="min-w-0 grow">
                                                    <p className="text-sm font-bold">Motologic intelligence</p>
                                                    <p className="mt-1 text-xs text-white/55">Oil match is ready</p>
                                                </div>
                                                <Arrow />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section
                        id="planner"
                        className="border-y border-[var(--border)] bg-[var(--surface)] px-5 py-20 sm:px-8 lg:px-12"
                    >
                        <div className="mx-auto grid max-w-[1384px] gap-10 lg:grid-cols-[1fr_.8fr] lg:items-center">
                            <div>
                                <p className="eyebrow">Free public tool</p>
                                <h2 className="mt-5 text-4xl font-black uppercase leading-[0.95] tracking-tight sm:text-6xl">
                                    Your next oil change,
                                    <br />
                                    calculated from real records.
                                </h2>
                                <p className="mt-6 max-w-2xl text-lg leading-8 text-[var(--text-muted)]">
                                    Enter your last service, current mileage, daily driving, and manufacturer interval.
                                    The planner compares distance against time and gives you a printable workshop
                                    checklist—no account required.
                                </p>
                                <Link
                                    href="/maintenance-planner"
                                    className="mt-8 inline-block bg-[var(--accent)] px-6 py-4 text-xs font-black uppercase tracking-widest text-white"
                                >
                                    Open maintenance planner →
                                </Link>
                            </div>
                            <div className="grid grid-cols-2 gap-px bg-[var(--border)] border border-[var(--border)]">
                                {[
                                    ['10,000 km', 'Distance interval'],
                                    ['12 months', 'Time interval'],
                                    ['Earlier one', 'Service trigger'],
                                    ['Your manual', 'Final authority'],
                                ].map(([value, label]) => (
                                    <div key={label} className="bg-[var(--background)] p-6 sm:p-8">
                                        <p className="text-2xl font-black tracking-tight">{value}</p>
                                        <p className="mt-2 text-[10px] font-bold uppercase tracking-[0.16em] text-[var(--text-muted)]">
                                            {label}
                                        </p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>

                    <section
                        id="intelligence"
                        className="relative overflow-hidden border-y border-white/10 bg-[#ee2b24] px-5 py-24 text-white sm:px-8 lg:px-12 lg:py-32"
                    >
                        <div className="speed-lines absolute inset-0 opacity-20" />
                        <div className="relative mx-auto grid max-w-[1384px] gap-14 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
                            <div>
                                <p className="text-xs font-black uppercase tracking-[0.22em] text-black/60">
                                    Motologic intelligence
                                </p>
                                <p className="mt-8 font-mono text-7xl font-bold tracking-[-0.07em] sm:text-9xl">
                                    0W<span className="text-black/40">—</span>20
                                </p>
                                <p className="mt-5 text-sm font-bold uppercase tracking-[0.14em]">
                                    Full synthetic · API SP
                                </p>
                            </div>
                            <div>
                                <h2 className="text-5xl font-black uppercase leading-[0.9] tracking-[-0.055em] sm:text-7xl">
                                    The right oil.
                                    <br />
                                    For this engine.
                                    <br />
                                    <span className="text-black/40">In this climate.</span>
                                </h2>
                                <p className="mt-8 max-w-xl text-lg leading-8 text-white/70">
                                    Recommendations built from your vehicle, country, and driving conditions—then saved
                                    so the answer is ready when you are.
                                </p>
                            </div>
                        </div>
                    </section>

                    <section id="road-trips" className="border-y border-[var(--border)] px-5 py-20 sm:px-8 lg:px-12">
                        <div className="mx-auto max-w-[1384px] space-y-8">
                            <div className="flex flex-wrap items-end justify-between gap-6">
                                <div>
                                    <p className="eyebrow">Together on the road</p>
                                    <h2 className="mt-5 text-4xl font-black uppercase tracking-tight sm:text-6xl">
                                        The route. The group.
                                        <br />
                                        Every checkpoint.
                                    </h2>
                                    <p className="mt-5 max-w-2xl text-[var(--text-muted)]">
                                        Explore published courses, join whenever you are ready, and record your personal
                                        best. Each route has its own leaderboard.
                                    </p>
                                </div>
                                <Link
                                    href="/routes"
                                    className="bg-[var(--accent)] px-6 py-4 text-xs font-black uppercase tracking-widest text-white"
                                >
                                    Browse routes →
                                </Link>
                            </div>
                            {!publicTrips.length && (
                                <p className="border border-dashed border-[var(--border)] p-8 text-[var(--text-muted)]">
                                    The next group adventure is taking shape. Featured routes and shared results will
                                    appear here.
                                </p>
                            )}
                            {publicTrips.map((trip) => (
                                <article
                                    key={trip.id}
                                    className="space-y-5 border border-[var(--border)] bg-[var(--surface)] p-5 sm:p-8"
                                >
                                    <div>
                                        <p className="text-xs font-bold uppercase tracking-widest text-[var(--accent)]">
                                            {trip.open ? 'Open route challenge' : 'Completed event'}
                                        </p>
                                        <h3 className="mt-2 text-2xl font-black uppercase">{trip.name}</h3>
                                        <p className="mt-2 text-sm text-[var(--text-muted)]">
                                            Route created by <strong>{trip.creator}</strong> · {trip.distance_km} km ·{' '}
                                            {trip.checkpoint_count} required checkpoints
                                        </p>
                                    </div>
                                    {trip.is_route && <RoutePreview points={trip.route_points} name={trip.name} />}
                                    {trip.is_route ? (
                                        <>
                                            <RouteLeaderboard rows={trip.standings} />
                                            <Link
                                                href={trip.url}
                                                className="inline-block font-bold text-[var(--accent)]"
                                            >
                                                View route & join in →
                                            </Link>
                                        </>
                                    ) : (
                                        <TripLeaderboard
                                            rows={trip.standings}
                                            checkpointCount={trip.checkpoint_count}
                                            publicView
                                        />
                                    )}
                                </article>
                            ))}
                            <p className="text-xs leading-6 text-[var(--text-muted)]">
                                Showing up to six featured routes and ten shared entries per route. Participants choose
                                whether to appear. Browse routes to find a course and join anytime.
                            </p>
                        </div>
                    </section>

                    <section
                        id="journal"
                        className="border-b border-[var(--border)] px-5 py-20 sm:px-8 lg:px-12 lg:py-28"
                    >
                        <div className="mx-auto max-w-[1384px]">
                            <div className="flex flex-wrap items-end justify-between gap-6">
                                <div>
                                    <p className="eyebrow">Motologic journal</p>
                                    <h2 className="mt-5 text-4xl font-black uppercase tracking-tight sm:text-6xl">
                                        Know more.
                                        <br />
                                        Drive smarter.
                                    </h2>
                                    <p className="mt-5 max-w-2xl text-[var(--text-muted)]">
                                        Practical maintenance guides, ownership advice, and ideas for the road ahead.
                                    </p>
                                </div>
                                <Link
                                    href="/blog"
                                    className="border border-[var(--border)] px-6 py-4 text-xs font-black uppercase tracking-widest transition hover:border-[var(--accent)] hover:text-[var(--accent)]"
                                >
                                    View all articles →
                                </Link>
                            </div>

                            {!recentPosts.length ? (
                                <p className="mt-10 border border-dashed border-[var(--border)] p-8 text-[var(--text-muted)]">
                                    The first story is in the garage. Check back soon for practical motoring advice.
                                </p>
                            ) : (
                                <div className="mt-10 grid gap-px bg-[var(--border)] md:grid-cols-2 xl:grid-cols-3">
                                    {recentPosts.map((post, index) => (
                                        <article
                                            key={post.slug}
                                            className="group flex min-h-80 flex-col bg-[var(--surface)] p-7 sm:p-9"
                                        >
                                            <div className="flex items-center justify-between text-[10px] font-black uppercase tracking-[0.18em] text-[var(--text-muted)]">
                                                <span>/{String(index + 1).padStart(2, '0')}</span>
                                                <span>{post.reading_time} min read</span>
                                            </div>
                                            <h3 className="mt-12 text-3xl font-black uppercase leading-[0.95] tracking-[-0.04em]">
                                                <Link
                                                    href={post.url}
                                                    className="transition group-hover:text-[var(--accent)]"
                                                >
                                                    {post.title}
                                                </Link>
                                            </h3>
                                            <p className="mt-5 flex-1 text-sm leading-7 text-[var(--text-muted)]">
                                                {post.excerpt}
                                            </p>
                                            <div className="mt-8 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-[var(--border)] pt-5 text-xs">
                                                <span className="break-all text-[var(--text-muted)]">
                                                    By {post.author_name}
                                                </span>
                                                <time dateTime={post.published_at} className="text-[var(--text-muted)]">
                                                    {formatDate(post.published_at)}
                                                </time>
                                            </div>
                                        </article>
                                    ))}
                                </div>
                            )}
                        </div>
                    </section>

                    <section id="garage" className="px-5 py-24 sm:px-8 lg:px-12 lg:py-36">
                        <div className="mx-auto max-w-[1384px]">
                            <div className="grid gap-16 lg:grid-cols-[.9fr_1.1fr]">
                                <div>
                                    <p className="eyebrow">Built for ownership</p>
                                    <h2 className="mt-6 text-5xl font-black uppercase leading-[0.9] tracking-[-0.055em] sm:text-7xl">
                                        Your complete garage memory.
                                    </h2>
                                    <p className="mt-8 max-w-lg text-lg leading-8 text-white/55">
                                        Every change, every kilometer, every next step. Motologic turns scattered car
                                        care into a clear record you can trust.
                                    </p>
                                </div>
                                <div className="divide-y divide-white/10 border-y border-white/10">
                                    {[
                                        [
                                            '01',
                                            'Automatic service timing',
                                            'Next due dates and mileage calculated from every oil change.',
                                        ],
                                        [
                                            '02',
                                            'Precision reminders',
                                            'A daily check that only speaks up when your car needs attention.',
                                        ],
                                        [
                                            '03',
                                            'Multi-car clarity',
                                            'One account, every car, each with its own timeline and status.',
                                        ],
                                    ].map(([number, title, copy]) => (
                                        <div
                                            key={number}
                                            className="grid gap-5 py-7 sm:grid-cols-[64px_1fr_1fr] sm:items-start"
                                        >
                                            <span className="font-mono text-xs text-[#ee2b24]">{number}</span>
                                            <h3 className="text-lg font-bold uppercase">{title}</h3>
                                            <p className="text-sm leading-6 text-white/55">{copy}</p>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </section>

                    <section className="px-5 pb-6 sm:px-8 lg:px-12">
                        <div className="relative mx-auto max-w-[1384px] overflow-hidden border border-white/10 bg-[#101316] px-6 py-20 text-center sm:px-12 lg:py-28">
                            <div className="motologic-grid absolute inset-0 opacity-20" />
                            <div className="relative">
                                <p className="eyebrow">Your next drive starts here</p>
                                <h2 className="mx-auto mt-6 max-w-5xl text-5xl font-black uppercase leading-[0.88] tracking-[-0.06em] sm:text-8xl">
                                    Never get caught
                                    <br />
                                    <span className="text-[#ee2b24]">off guard.</span>
                                </h2>
                                <Link
                                    href="/register"
                                    className="group mt-10 inline-flex items-center gap-6 bg-white px-7 py-4 text-sm font-black uppercase tracking-[0.12em] text-black transition hover:bg-[#ee2b24] hover:text-white"
                                >
                                    Start your garage <Arrow />
                                </Link>
                            </div>
                        </div>
                    </section>
                </main>

                <footer className="mx-auto flex max-w-[1480px] flex-col gap-10 px-5 py-12 sm:px-8 lg:flex-row lg:items-end lg:justify-between lg:px-12">
                    <div>
                        <BrandLogo wordmarkClassName="text-white" />
                        <p className="mt-5 max-w-sm text-sm leading-6 text-white/45">
                            Precision maintenance intelligence for the cars that move you.
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-7 text-xs font-bold uppercase tracking-[0.12em] text-white/55">
                        <a href="#platform">Platform</a>
                        <Link href="/maintenance-planner">Planner</Link>
                        <Link href="/routes">Browse routes</Link>
                        <Link href="/blog">Blog</Link>
                        <Link href="/about">About</Link>
                        <Link href="/editorial">Editorial policy</Link>
                        <Link href="/contact">Contact</Link>
                        <Link href="/privacy">Privacy</Link>
                        <Link href="/terms">Terms</Link>
                        <Link href="/login">Sign in</Link>
                        <Link href="/register">Join Motologic</Link>
                        <span>© {new Date().getFullYear()}</span>
                    </div>
                </footer>
            </div>
        </>
    );
}
