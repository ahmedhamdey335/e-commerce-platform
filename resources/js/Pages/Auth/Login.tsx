import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { PasswordInput } from '@/components/PasswordInput';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';

interface LoginProps {
    loginType: 'customer' | 'seller' | 'admin';
}

const TITLE_MAP = {
    customer: 'Welcome back',
    seller: 'Seller sign in',
    admin: 'Admin sign in',
};

const SUBTITLE_MAP = {
    customer: 'Sign in to manage your cart, saved addresses, and orders.',
    seller: 'Access SellerHub to manage listings and customer fulfillment.',
    admin: 'Sign in to the Admin Control Room to govern the marketplace.',
};

export default function Login({ loginType = 'customer' }: LoginProps) {
    const form = useForm({
        email: '',
        password: '',
        remember: false,
        login_type: loginType,
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(routes.auth.login, {
            onFinish: () => form.reset('password'),
        });
    };

    return (
        <StorefrontLayout>
            <Head title="Log in" />
            <div className="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
                    <div className="text-center mb-8">
                        <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">
                            {TITLE_MAP[loginType]}
                        </h1>
                        <p className="text-sm text-gray-600 dark:text-gray-400">
                            {SUBTITLE_MAP[loginType]}
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-5">
                        <div>
                            <label
                                htmlFor="email"
                                className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                Email address
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                required
                                autoFocus
                                autoComplete="username"
                                autoCapitalize="none"
                                spellCheck={false}
                                enterKeyHint="next"
                                aria-invalid={form.errors.email ? 'true' : undefined}
                                aria-describedby={form.errors.email ? 'email-error' : undefined}
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.email && (
                                <p id="email-error" className="mt-1 text-sm text-rose-600 dark:text-rose-400">
                                    {form.errors.email}
                                </p>
                            )}
                        </div>

                        <div>
                            <div className="flex items-center justify-between mb-1">
                                <label
                                    htmlFor="password"
                                    className="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                >
                                    Password
                                </label>
                                <Link
                                    href={routes.auth.forgotPassword}
                                    className="text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                                >
                                    Forgot password?
                                </Link>
                            </div>
                            <PasswordInput
                                id="password"
                                name="password"
                                value={form.data.password}
                                onChange={(val) => form.setData('password', val)}
                                required
                                autoComplete="current-password"
                                enterKeyHint="done"
                                error={form.errors.password}
                                describedBy={form.errors.password ? 'password-error' : undefined}
                            />
                            {form.errors.password && (
                                <p id="password-error" className="mt-1 text-sm text-rose-600 dark:text-rose-400">
                                    {form.errors.password}
                                </p>
                            )}
                        </div>

                        <div className="flex items-center gap-2">
                            <input
                                id="remember_me"
                                type="checkbox"
                                checked={form.data.remember}
                                onChange={(e) => form.setData('remember', e.target.checked)}
                                className="w-4 h-4 rounded"
                            />
                            <label htmlFor="remember_me" className="text-sm text-gray-700 dark:text-gray-300">
                                Keep me signed in
                            </label>
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors disabled:opacity-60"
                        >
                            {form.processing ? 'Signing in...' : 'Sign in'}
                        </button>
                    </form>

                    <p className="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                        Don&apos;t have an account?{' '}
                        <Link
                            href={routes.auth.register()}
                            className="font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                        >
                            Create account
                        </Link>
                    </p>

                    <div className="mt-6 rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 p-4 text-sm">
                        <p className="font-semibold text-gray-900 dark:text-white mb-2">
                            Switch sign-in portal
                        </p>
                        <div className="flex flex-wrap gap-3 text-xs font-semibold">
                            <Link href={routes.auth.login} className="text-indigo-600 dark:text-indigo-400 hover:underline">
                                Customer
                            </Link>
                            <span aria-hidden="true" className="text-gray-400">&bull;</span>
                            <Link href={routes.auth.sellerLogin} className="text-teal-600 dark:text-teal-400 hover:underline">
                                Seller Portal
                            </Link>
                            <span aria-hidden="true" className="text-gray-400">&bull;</span>
                            <Link href={routes.auth.adminLogin} className="text-purple-600 dark:text-purple-400 hover:underline">
                                Admin Control Room
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </StorefrontLayout>
    );
}
