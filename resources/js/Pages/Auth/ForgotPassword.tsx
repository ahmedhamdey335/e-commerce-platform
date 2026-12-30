import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';

export default function ForgotPassword() {
    const form = useForm({
        email: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(routes.auth.forgotPassword);
    };

    return (
        <StorefrontLayout>
            <Head title="Forgot password" />
            <div className="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
                    <div className="text-center mb-7">
                        <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">
                            Forgot password?
                        </h1>
                        <p className="text-sm text-gray-600 dark:text-gray-400">
                            Enter your account email and we&apos;ll send you a secure password reset link.
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-5">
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
                                autoFocus
                                autoComplete="email"
                                autoCapitalize="none"
                                spellCheck={false}
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.email && (
                                <p className="mt-1 text-sm text-rose-600 dark:text-rose-400">{form.errors.email}</p>
                            )}
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors disabled:opacity-60"
                        >
                            {form.processing ? 'Sending link...' : 'Email Password Reset Link'}
                        </button>
                    </form>

                    <p className="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                        Remember your password?{' '}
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
