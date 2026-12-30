import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { PasswordInput } from '@/components/PasswordInput';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';

export default function Register({ defaultRole = 'customer' }: { defaultRole?: 'customer' | 'seller' }) {
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        role: defaultRole,
        password: '',
        password_confirmation: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post('/register', {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    };

    return (
        <StorefrontLayout>
            <Head title="Sign up" />
            <div className="min-h-[calc(100vh-180px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div className="max-w-md w-full bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none border border-gray-200 dark:border-gray-800 p-8">
                    <div className="text-center mb-7">
                        <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">
                            Create an account
                        </h1>
                        <p className="text-sm text-gray-600 dark:text-gray-400">
                            Join as a shopper or open your seller storefront.
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-4">
                        <fieldset>
                            <legend className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Account type
                            </legend>
                            <div className="grid grid-cols-2 gap-3">
                                <label className="relative flex flex-col cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 p-3.5 text-center">
                                    <input
                                        type="radio"
                                        name="role"
                                        value="customer"
                                        checked={form.data.role === 'customer'}
                                        onChange={() => form.setData('role', 'customer')}
                                        className="sr-only peer"
                                    />
                                    <span className="text-sm font-semibold text-gray-900 dark:text-white">
                                        Customer
                                    </span>
                                    <span className="text-xs text-gray-500 dark:text-gray-400">
                                        Shop &amp; track orders
                                    </span>
                                    <span
                                        className={`pointer-events-none absolute -inset-px rounded-xl border-2 ${
                                            form.data.role === 'customer'
                                                ? 'border-indigo-600 dark:border-indigo-400'
                                                : 'border-transparent'
                                        }`}
                                        aria-hidden="true"
                                    />
                                </label>
                                <label className="relative flex flex-col cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 p-3.5 text-center">
                                    <input
                                        type="radio"
                                        name="role"
                                        value="seller"
                                        checked={form.data.role === 'seller'}
                                        onChange={() => form.setData('role', 'seller')}
                                        className="sr-only peer"
                                    />
                                    <span className="text-sm font-semibold text-gray-900 dark:text-white">
                                        Seller
                                    </span>
                                    <span className="text-xs text-gray-500 dark:text-gray-400">
                                        List &amp; sell products
                                    </span>
                                    <span
                                        className={`pointer-events-none absolute -inset-px rounded-xl border-2 ${
                                            form.data.role === 'seller'
                                                ? 'border-teal-600 dark:border-teal-400'
                                                : 'border-transparent'
                                        }`}
                                        aria-hidden="true"
                                    />
                                </label>
                            </div>
                            {form.errors.role && (
                                <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{form.errors.role}</p>
                            )}
                        </fieldset>

                        <div>
                            <label htmlFor="name" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Full Name / Store Name
                            </label>
                            <input
                                id="name"
                                type="text"
                                value={form.data.name}
                                onChange={(e) => form.setData('name', e.target.value)}
                                required
                                autoFocus
                                autoComplete="name"
                                enterKeyHint="next"
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.name && (
                                <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{form.errors.name}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="email" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Email Address
                            </label>
                            <input
                                id="email"
                                type="email"
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                required
                                autoComplete="email"
                                autoCapitalize="none"
                                spellCheck={false}
                                enterKeyHint="next"
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.email && (
                                <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{form.errors.email}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="phone" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Phone Number (Optional)
                            </label>
                            <input
                                id="phone"
                                type="tel"
                                value={form.data.phone}
                                onChange={(e) => form.setData('phone', e.target.value)}
                                autoComplete="tel"
                                enterKeyHint="next"
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {form.errors.phone && (
                                <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{form.errors.phone}</p>
                            )}
                        </div>

                        <div>
                            <label htmlFor="password" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Password
                            </label>
                            <p id="password-hint" className="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                Use at least 8 characters.
                            </p>
                            <PasswordInput
                                id="password"
                                name="password"
                                value={form.data.password}
                                onChange={(val) => form.setData('password', val)}
                                required
                                minLength={8}
                                autoComplete="new-password"
                                describedBy="password-hint"
                                error={form.errors.password}
                                enterKeyHint="next"
                            />
                            {form.errors.password && (
                                <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{form.errors.password}</p>
                            )}
                        </div>

                        <div>
                            <label
                                htmlFor="password_confirmation"
                                className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                            >
                                Confirm Password
                            </label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                value={form.data.password_confirmation}
                                onChange={(val) => form.setData('password_confirmation', val)}
                                required
                                minLength={8}
                                autoComplete="new-password"
                                enterKeyHint="done"
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors disabled:opacity-60 mt-2"
                        >
                            {form.processing ? 'Creating Account...' : 'Create Account'}
                        </button>
                    </form>

                    <p className="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                        Already have an account?{' '}
                        <Link
                            href={routes.auth.login}
                            className="font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                        >
                            Sign in
                        </Link>
                    </p>
                </div>
            </div>
        </StorefrontLayout>
    );
}
