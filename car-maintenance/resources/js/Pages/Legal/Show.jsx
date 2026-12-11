import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

const Section = ({ title, children }) => (
    <section className="mt-10">
        <h2 className="text-2xl font-black uppercase tracking-[-0.03em]">{title}</h2>
        <div className="mt-3 space-y-3 leading-7 text-[var(--text-muted)]">{children}</div>
    </section>
);

const List = ({ items }) => (
    <ul className="list-disc space-y-1 pl-6">
        {items.map((item) => (
            <li key={item}>{item}</li>
        ))}
    </ul>
);

function pages(email) {
    const mail = (
        <a className="text-[var(--accent)] underline" href={`mailto:${email}`}>
            {email}
        </a>
    );

    return {
        about: {
            title: 'About Motologic',
            description:
                'Motologic is a free car maintenance tracker with oil change reminders, AI oil recommendations and road trip tools.',
            body: (
                <>
                    <p className="text-xl leading-8 text-[var(--text-muted)]">
                        Motologic helps car owners stay on top of maintenance so nothing gets missed between services.
                    </p>
                    <Section title="What we do">
                        <List
                            items={[
                                'Track mileage and oil changes for every car you own.',
                                'Predict when your next service is due and send reminders before it is overdue.',
                                'Recommend engine oil suited to your vehicle and country.',
                                'Plan and follow group road trips with live progress.',
                                'Publish practical guides on car maintenance in our blog.',
                            ]}
                        />
                    </Section>
                    <Section title="Our approach">
                        <p>
                            Motologic is free to use. Oil recommendations are generated with AI and are guidance only;
                            always confirm against your owner&apos;s manual or a qualified mechanic. Journal content
                            follows our published sourcing, automation, verification, and correction standards.
                        </p>
                    </Section>
                    <Section title="Editorial responsibility">
                        <p>
                            The Motologic Editorial Team is the publication byline for general maintenance articles. It
                            does not imply individual firsthand testing or professional credentials. We explain how
                            automation is used and how to request a correction in our{' '}
                            <Link className="text-[var(--accent)] underline" href="/editorial">
                                editorial policy
                            </Link>
                            .
                        </p>
                    </Section>
                    <Section title="Get in touch">
                        <p>Questions or feedback? Email us at {mail}.</p>
                    </Section>
                </>
            ),
        },
        editorial: {
            title: 'Editorial Policy',
            description: 'How Motologic creates, verifies, maintains, and corrects automotive journal content.',
            body: (
                <>
                    <p className="text-xl leading-8 text-[var(--text-muted)]">
                        Motologic publishes general maintenance and ownership guidance to help readers understand their
                        vehicles and use our planning tools. Articles must serve a practical reader need; passing
                        quality checks takes priority over the publishing schedule.
                    </p>
                    <Section title="Who creates the content">
                        <p>
                            Articles use the Motologic Editorial Team byline. This is an organizational byline, not a
                            claim that a named mechanic personally tested every vehicle or procedure. We do not
                            fabricate author credentials, firsthand experiences, product tests, or endorsements.
                        </p>
                    </Section>
                    <Section title="How AI and automation are used">
                        <List
                            items={[
                                'AI may generate an initial draft using practical, generally applicable automotive guidance.',
                                'A separate AI verification request checks accuracy, originality, unsupported claims, safety guidance, and overlap with existing articles.',
                                'When the verifier revises an article, a final validation request must approve the revision before scheduling.',
                                'Automated title-similarity checks reject overlapping topics before publication.',
                                'An article that cannot pass these checks is rejected rather than published automatically.',
                            ]}
                        />
                        <p>
                            Automated checks reduce avoidable errors but cannot guarantee that every statement is
                            complete or suitable for every vehicle. Readers should use the owner&apos;s manual and a
                            qualified technician for vehicle-specific decisions.
                        </p>
                    </Section>
                    <Section title="Sources, scope, and limitations">
                        <p>
                            Articles must not invent statistics, citations, testing results, or personal experience.
                            General guides explain common systems and checks; they are not a substitute for manufacturer
                            service information. Safety-critical work should include appropriate limitations and
                            guidance to seek qualified assistance.
                        </p>
                    </Section>
                    <Section title="Ongoing maintenance">
                        <p>
                            We audit existing posts for topic overlap, short or incomplete treatment, and signs of low
                            reader value. Where appropriate, overlapping articles may be consolidated, substantially
                            rewritten, redirected, or removed. Dates should reflect meaningful publication or revision
                            activity rather than cosmetic changes.
                        </p>
                    </Section>
                    <Section title="Request a correction">
                        <p>
                            Email {mail} with the article URL, the statement that needs attention, and supporting
                            information. We will review the concern and correct or clarify material errors. Reader
                            feedback also helps us decide which guides and tools need maintenance.
                        </p>
                    </Section>
                </>
            ),
        },
        contact: {
            title: 'Contact Us',
            description: 'Contact the Motologic team for support, feedback, corrections or privacy requests.',
            body: (
                <>
                    <p className="text-xl leading-8 text-[var(--text-muted)]">
                        We read every message. Email us for support, feedback, article corrections or privacy requests.
                    </p>
                    <Section title="Email">
                        <p>{mail}</p>
                        <p>We aim to reply within a few business days.</p>
                    </Section>
                </>
            ),
        },
        privacy: {
            title: 'Privacy Policy',
            description:
                'How Motologic collects, uses and protects your information, including cookies and Google advertising.',
            body: (
                <>
                    <p>
                        This policy explains what Motologic (&quot;we&quot;, &quot;us&quot;) collects when you use
                        motologic.tech and how it is used.
                    </p>
                    <Section title="Information we collect">
                        <List
                            items={[
                                'Account details: name, email address, and sign-in provider (email, Google or Facebook).',
                                'Vehicle data you enter: make, model, year, VIN, mileage and oil change records.',
                                'Road trip data: if you join a trip, location data you choose to share for live progress.',
                                'Usage data: pages viewed, device and browser type, and approximate location from IP address.',
                            ]}
                        />
                    </Section>
                    <Section title="How we use it">
                        <List
                            items={[
                                'To provide maintenance tracking, reminders and oil recommendations.',
                                'To send service reminder emails and notifications you have enabled.',
                                'To secure the service, prevent abuse and understand how the site is used.',
                            ]}
                        />
                    </Section>
                    <Section title="Cookies and advertising">
                        <p>
                            We use cookies for sign-in sessions and your theme preference. We use Adsterra to show ads.
                            Adsterra and its partners may use cookies or similar technologies to deliver and measure
                            advertising.
                        </p>
                        <p>You can control or block cookies through your browser settings.</p>
                    </Section>
                    <Section title="Sharing">
                        <p>
                            We do not sell your personal information. We share data only with service providers that
                            help us run Motologic (hosting, email delivery, AI oil recommendations, sign-in providers,
                            and Google for advertising), or when required by law. Vehicle details may be sent to our AI
                            provider to generate oil recommendations.
                        </p>
                    </Section>
                    <Section title="Retention and your rights">
                        <p>
                            We keep your data while your account is active. You can edit or delete your cars and account
                            from your account settings. You may also request access, correction or deletion of your data
                            by emailing {mail}.
                        </p>
                    </Section>
                    <Section title="Children">
                        <p>
                            Motologic is not directed to children under 13 and we do not knowingly collect their
                            information.
                        </p>
                    </Section>
                    <Section title="Changes">
                        <p>We may update this policy and will change the date below when we do.</p>
                    </Section>
                    <Section title="Contact">
                        <p>Privacy questions: {mail}.</p>
                    </Section>
                </>
            ),
        },
        terms: {
            title: 'Terms of Service',
            description: 'The terms that apply when you use Motologic.',
            body: (
                <>
                    <p>
                        By using Motologic you agree to these terms. If you do not agree, please do not use the service.
                    </p>
                    <Section title="Use of the service">
                        <p>
                            You must provide accurate information and keep your account secure. You may not misuse the
                            service, attempt to access other users&apos; data, or interfere with its operation.
                        </p>
                    </Section>
                    <Section title="Not professional advice">
                        <p>
                            Maintenance schedules, reminders, AI oil recommendations and blog articles are for general
                            information only. They are not a substitute for your vehicle&apos;s owner manual or a
                            qualified mechanic. You are responsible for decisions about your vehicle.
                        </p>
                    </Section>
                    <Section title="Road trips and safety">
                        <p>
                            Obey traffic laws and never use the app while driving. Road trip features are for
                            organisation and entertainment; we are not responsible for routes, timing or conditions on
                            the road.
                        </p>
                    </Section>
                    <Section title="Your content">
                        <p>
                            You retain ownership of the data you enter. You grant us permission to store and process it
                            to operate the service.
                        </p>
                    </Section>
                    <Section title="Advertising and third parties">
                        <p>The site displays ads from Adsterra and may link to third-party sites we do not control.</p>
                    </Section>
                    <Section title="Availability and liability">
                        <p>
                            The service is provided &quot;as is&quot; without warranties. To the extent permitted by
                            law, Motologic is not liable for indirect or consequential losses arising from your use of
                            the service. We may change or discontinue features, and may suspend accounts that breach
                            these terms.
                        </p>
                    </Section>
                    <Section title="Contact">
                        <p>Questions about these terms: {mail}.</p>
                    </Section>
                </>
            ),
        },
    };
}

export default function Show({ page, url, contactEmail, updatedAt }) {
    const content = pages(contactEmail)[page];

    return (
        <AuthenticatedLayout title={`${content.title} — Motologic`}>
            <Head>
                <meta name="description" content={content.description} />
                <link rel="canonical" href={url} />
            </Head>
            <article className="mx-auto max-w-3xl px-5 py-16 sm:px-8 lg:py-24">
                <h1 className="text-5xl font-black uppercase leading-[0.9] tracking-[-0.05em] sm:text-6xl">
                    {content.title}
                </h1>
                {(page === 'privacy' || page === 'terms' || page === 'editorial') && (
                    <p className="mt-4 text-xs font-bold uppercase tracking-[0.12em] text-[var(--text-muted)]">
                        Last updated{' '}
                        <time dateTime={updatedAt}>
                            {new Intl.DateTimeFormat('en-US', { dateStyle: 'long', timeZone: 'UTC' }).format(
                                new Date(updatedAt)
                            )}
                        </time>
                    </p>
                )}
                <div className="mt-8 space-y-3 leading-7 text-[var(--text-muted)]">{content.body}</div>
            </article>
        </AuthenticatedLayout>
    );
}
