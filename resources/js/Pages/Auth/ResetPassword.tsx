import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { PasswordInput } from '@/components/PasswordInput';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';

export default function ResetPassword({ token, email }: { token: string; email: string }) {
    const form = useForm({
        token,
        email,
        password: '',
        password_confirmation: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(routes.auth.resetPassword, {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    };

    return (
        <StorefrontLayout>
            <Head title="Reset password" />
            <div className="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
                    <div className="text-center mb-7">
                        <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">
                            Choose a new password
                        </h1>
                        <p className="text-sm text-gray-600 dark:text-gray-400">
                            Resetting password for <span className="font-semibold text-gray-900 dark:text-white">{email}</span>
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-4">
                        <div>
                            <label htmlFor="email" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Email address
                            </label>
                            <input
                                id="email"
                                type="email"
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                required
                                autoComplete="email"
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.email && (
                                <p className="mt-1 text-sm text-rose-600 dark:text-rose-400">{form.errors.email}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="password" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                New Password
                            </label>
                            <PasswordInput
                                id="password"
                                name="password"
                                value={form.data.password}
                                onChange={(val) => form.setData('password', val)}
                                required
                                minLength={8}
                                autoComplete="new-password"
                                error={form.errors.password}
                            />
                            {form.errors.password && (
                                <p className="mt-1 text-sm text-rose-600 dark:text-rose-400">{form.errors.password}</p>
                            )}
                        </div>

                        <div>
                            <label
                                htmlFor="password_confirmation"
                                className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                Confirm New Password
                            </label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                value={form.data.password_confirmation}
                                onChange={(val) => form.setData('password_confirmation', val)}
                                required
                                minLength={8}
                                autoComplete="new-password"
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors disabled:opacity-60"
                        >
                            {form.processing ? 'Resetting...' : 'Reset Password'}
                        </button>
                    </form>

                    <p className="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                        <Link
                            href={routes.auth.login}
                            className="font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                        >
                            Back to sign in
                        </Link>
                    </p>
                </div>
            </div>
        </StorefrontLayout>
    );
}
