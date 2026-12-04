import { useForm, Link } from '@inertiajs/react';
import GuestLayout from '@/Layouts/GuestLayout';
import TextInput from '@/Components/TextInput';
import Label from '@/Components/Label';
import ErrorMessage from '@/Components/ErrorMessage';
import Button from '@/Components/Button';

export default function ForgotPassword({ status }) {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/forgot-password');
    };

    return (
        <GuestLayout title="Forgot password">
            <div className="mb-8">
                <p className="text-[10px] font-black uppercase tracking-[0.24em] text-[#ee2b24]">Account recovery</p>
                <h1 className="mt-3 text-4xl font-black uppercase tracking-[-0.045em] text-white">Reset password</h1>
                <p className="mt-3 text-base leading-7 text-white/45">
                    Enter your email address and we will send you a password reset link.
                </p>
            </div>

            {status && (
                <div className="mb-5 border border-green-400/20 bg-green-400/10 px-4 py-3 text-sm font-medium text-green-300">
                    {status}
                </div>
            )}

            <form onSubmit={submit} className="space-y-5">
                <div>
                    <Label htmlFor="email" value="Email address" className="text-sm font-bold text-white/70" />
                    <TextInput
                        id="email"
                        type="email"
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        required
                        autoFocus
                        autoComplete="username"
                        variant="auth"
                    />
                    <ErrorMessage message={errors.email} />
                </div>

                <div className="pt-1">
                    <Button
                        processing={processing}
                        variant="auth"
                        className="h-12 w-full justify-center rounded-none text-sm tracking-[0.16em]"
                    >
                        Email password reset link
                    </Button>
                </div>
            </form>

            <div className="mt-7 text-center text-sm text-white/45">
                Remembered your password?{' '}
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
