import { Link } from '@inertiajs/react';

const links = [
    ['/maintenance-planner', 'Maintenance Planner'],
    ['/blog', 'Blog'],
    ['/about', 'About'],
    ['/editorial', 'Editorial Policy'],
    ['/contact', 'Contact'],
    ['/privacy', 'Privacy Policy'],
    ['/terms', 'Terms'],
];

export default function SiteFooter() {
    return (
        <footer className="mt-10 border-t border-[var(--border)] px-5 py-8 sm:px-8">
            <div className="mx-auto flex max-w-[1480px] flex-wrap items-center justify-between gap-4 text-xs font-bold uppercase tracking-[0.12em] text-[var(--text-muted)]">
                <span>© {new Date().getFullYear()} Motologic</span>
                <nav aria-label="Site information" className="flex flex-wrap gap-6">
                    {links.map(([href, label]) => (
                        <Link key={href} href={href} className="transition hover:text-[var(--accent)]">
                            {label}
                        </Link>
                    ))}
                </nav>
            </div>
        </footer>
    );
}
