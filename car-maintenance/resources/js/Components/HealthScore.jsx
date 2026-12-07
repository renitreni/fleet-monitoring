import { classNames } from '@/lib/utils';

const LABEL_STYLES = {
    good: { text: 'Good', ring: 'text-green-600', badge: 'bg-green-100 text-green-800' },
    fair: { text: 'Fair', ring: 'text-yellow-600', badge: 'bg-yellow-100 text-yellow-800' },
    poor: { text: 'Poor', ring: 'text-red-600', badge: 'bg-red-100 text-red-800' },
};

export const FACTOR_MESSAGES = {
    no_oil_change_logged: 'No oil change logged yet',
    oil_overdue: 'Oil change is overdue',
    oil_due_soon: 'Oil change is due soon',
    stale_mileage: 'Mileage has not been updated in 60+ days',
};

export function describeFactor(key) {
    if (FACTOR_MESSAGES[key]) {
        return FACTOR_MESSAGES[key];
    }

    const match = key.match(/^(.+)_(overdue|due_soon)$/);
    if (!match) {
        return key;
    }

    const name = match[1].charAt(0).toUpperCase() + match[1].slice(1);

    return `${name} is ${match[2] === 'overdue' ? 'overdue' : 'due soon'}`;
}

export default function HealthScore({ health }) {
    const style = LABEL_STYLES[health.label] ?? LABEL_STYLES.fair;

    return (
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div className="flex items-baseline gap-2">
                <span className={classNames('text-5xl font-bold', style.ring)} data-testid="health-score">
                    {health.score}
                </span>
                <span className="text-sm text-gray-500">/ 100</span>
                <span className={classNames('ml-2 rounded-full px-2.5 py-0.5 text-xs font-medium', style.badge)}>
                    {style.text}
                </span>
            </div>

            {health.factors.length > 0 ? (
                <ul className="space-y-1 text-sm text-gray-600">
                    {health.factors.map((factor) => (
                        <li key={factor.key}>
                            −{factor.penalty} · {describeFactor(factor.key)}
                        </li>
                    ))}
                </ul>
            ) : (
                <p className="text-sm text-gray-600">Everything is up to date. Nice work!</p>
            )}
        </div>
    );
}
