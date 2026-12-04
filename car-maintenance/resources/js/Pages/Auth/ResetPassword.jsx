import { useForm, Link } from '@inertiajs/react';
import GuestLayout from '@/Layouts/GuestLayout';
import TextInput from '@/Components/TextInput';
import Label from '@/Components/Label';
import ErrorMessage from '@/Components/ErrorMessage';
import Button from '@/Components/Button';

export default function ResetPassword({ token, email }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        token,
        email: email ?? '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/reset-password', {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <GuestLayout title="Set new password">
            <div className="mb-8">
                <p className="text-[10px] font-black uppercase tracking-[0.24em] text-[#ee2b24]">Account recovery</p>
                <h1 className="mt-3 text-4xl font-black uppercase tracking-[-0.045em] text-white">New password</h1>
                <p className="mt-3 text-base leading-7 text-white/45">
                    Choose a new password for your Motologic account.
                </p>
            </div>

            <form onSubmit={submit} className="space-y-5">
                <div>
                    <Label htmlFor="email" value="Email address" className="text-sm font-bold text-white/70" />
                    <TextInput
                        id="email"
                        type="email"
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        required
                        autoComplete="username"
                        variant="auth"
                    />
                    <ErrorMessage message={errors.email} />
                </div>

                <div className="grid gap-5 sm:grid-cols-2">
                    <div>
                        <Label htmlFor="password" value="Password" className="text-sm font-bold text-white/70" />
                        <TextInput
                            id="password"
                            type="password"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            required
                            autoFocus
                            autoComplete="new-password"
                            variant="auth"
                        />
                        <ErrorMessage message={errors.password} />
                    </div>

                    <div>
                        <Label
                            htmlFor="password_confirmation"
                            value="Confirm password"
                            className="text-sm font-bold text-white/70"
                        />
                        <TextInput
                            id="password_confirmation"
                            type="password"
                            value={data.password_confirmation}
                            onChange={(e) => setData('password_confirmation', e.target.value)}
                            required
                            autoComplete="new-password"
                            variant="auth"
                        />
                        <ErrorMessage message={errors.password_confirmation} />
                    </div>
                </div>

                <div className="pt-1">
                    <Button
                        processing={processing}
                        variant="auth"
                        className="h-12 w-full justify-center rounded-none text-sm tracking-[0.16em]"
                    >
                        Reset password
                    </Button>
                </div>
            </form>

            <div className="mt-7 text-center text-sm text-white/45">
                Back to{' '}
                <Link
                    href="/login"
                    className="font-bold text-white underline decoration-[#ee2b24] decoration-2 underline-offset-4 transition hover:text-[#ee2b24]"
                >
                    Sign in
                </Link>
            </div>
        </GuestLayout>
    );
}
