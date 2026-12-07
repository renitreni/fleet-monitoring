const PLATE = 'M6 6h36l16 16v36H22L6 42V6Z';

const PICTOGRAMS = {
    on_time_servicer: (stroke) => (
        <>
            <path
                d="M32 13c0 0-13 15.5-13 23.5a13 13 0 0 0 26 0C45 28.5 32 13 32 13Z"
                stroke={stroke}
                strokeWidth="3.5"
                strokeLinejoin="miter"
            />
            <path d="m26 37 4.5 4.5L39 32" stroke={stroke} strokeWidth="3.5" strokeLinecap="square" />
        </>
    ),
    first_trip: (stroke) => (
        <>
            <path d="M21 49 29 17" stroke={stroke} strokeWidth="3.5" strokeLinecap="square" />
            <path d="M43 49 35 17" stroke={stroke} strokeWidth="3.5" strokeLinecap="square" />
            <path d="M32 45v-6M32 33v-6M32 21v-4" stroke={stroke} strokeWidth="3.5" strokeLinecap="square" />
        </>
    ),
    route_finisher: (stroke) => (
        <>
            <path d="M19 12v40" stroke={stroke} strokeWidth="3.5" strokeLinecap="square" />
            <path d="M19 14h27v19H19" stroke={stroke} strokeWidth="3.5" strokeLinejoin="miter" />
            {[0, 1, 2].map((row) =>
                [0, 1, 2, 3]
                    .filter((col) => (row + col) % 2 === 0)
                    .map((col) => (
                        <rect
                            key={`${row}-${col}`}
                            x={21 + col * 6}
                            y={16 + row * 5.2}
                            width="6"
                            height="5.2"
                            fill={stroke}
                        />
                    ))
            )}
        </>
    ),
};

export default function BadgeIcon({ badge, earned = false, className = 'h-12 w-12' }) {
    const pictogram = PICTOGRAMS[badge];
    if (!pictogram) {
        return null;
    }
    const stroke = earned ? '#ffffff' : 'var(--text-muted)';

    return (
        <svg viewBox="0 0 64 64" fill="none" className={className} aria-hidden="true">
            <path
                d={PLATE}
                fill={earned ? 'var(--accent)' : 'none'}
                stroke={earned ? 'var(--accent)' : 'var(--border)'}
                strokeWidth="3"
                strokeLinejoin="miter"
            />
            {pictogram(stroke)}
        </svg>
    );
}
