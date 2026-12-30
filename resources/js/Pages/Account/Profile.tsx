import { Head, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { PasswordInput } from '@/components/PasswordInput';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { SellerLayout } from '@/Layouts/SellerLayout';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';
import type { SharedPageProps, User } from '@/types';

export default function Profile({ user }: { user: User }) {
    const { auth } = usePage<SharedPageProps>().props;
    const role = auth.user?.role ?? user.role;

    const profileForm = useForm({
        name: user.name ?? '',
        phone: user.phone ?? '',
    });

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const submitProfile = (e: FormEvent) => {
        e.preventDefault();
        profileForm.put(routes.account.profile);
    };

    const submitPassword = (e: FormEvent) => {
        e.preventDefault();
        passwordForm.put(routes.account.password, {
            onSuccess: () => passwordForm.reset(),
            onError: () => passwordForm.reset('current_password', 'password', 'password_confirmation'),
        });
    };

    const content = (
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            {role === 'customer' && (
                <div>
                    <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white">Account Settings</h1>
                    <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Manage your profile details and account security.
                    </p>
                </div>
            )}

            <section className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
                <h2 className="text-lg font-bold text-gray-900 dark:text-white mb-1">Profile Information</h2>
                <p className="text-sm text-gray-600 dark:text-gray-400 mb-5">
                    Signed in as <span className="font-semibold text-gray-900 dark:text-white">{user.email}</span>{' '}
                    (<span className="capitalize">{user.role}</span>)
                </p>

                <form onSubmit={submitProfile} className="space-y-4">
                    <div>
                        <label htmlFor="profile-name" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Full Name / Store Name
                        </label>
                        <input
                            id="profile-name"
                            type="text"
                            value={profileForm.data.name}
                            onChange={(e) => profileForm.setData('name', e.target.value)}
                            required
                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        />
                        {profileForm.errors.name && (
                            <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{profileForm.errors.name}</p>
                        )}
                    </div>

                    <div>
                        <label htmlFor="profile-phone" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Phone Number (Optional)
                        </label>
                        <input
                            id="profile-phone"
                            type="tel"
                            value={profileForm.data.phone}
                            onChange={(e) => profileForm.setData('phone', e.target.value)}
                            autoComplete="tel"
                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        />
                        {profileForm.errors.phone && (
                            <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">{profileForm.errors.phone}</p>
                        )}
                    </div>

                    <button
                        type="submit"
                        disabled={profileForm.processing}
                        className="inline-flex items-center px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors disabled:opacity-60"
                    >
                        {profileForm.processing ? 'Saving...' : 'Save Profile'}
                    </button>
                </form>
            </section>

            <section className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
                <h2 className="text-lg font-bold text-gray-900 dark:text-white mb-1">Change Password</h2>
                <p className="text-sm text-gray-600 dark:text-gray-400 mb-5">
                    Use a strong password with at least 8 characters.
                </p>

                <form onSubmit={submitPassword} className="space-y-4">
                    <div>
                        <label htmlFor="current_password" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Current Password
                        </label>
                        <PasswordInput
                            id="current_password"
                            name="current_password"
                            value={passwordForm.data.current_password}
                            onChange={(val) => passwordForm.setData('current_password', val)}
                            required
                            autoComplete="current-password"
                            error={passwordForm.errors.current_password}
                        />
                        {passwordForm.errors.current_password && (
                            <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">
                                {passwordForm.errors.current_password}
                            </p>
                        )}
                    </div>

                    <div>
                        <label htmlFor="new_password" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            New Password
                        </label>
                        <PasswordInput
                            id="new_password"
                            name="password"
                            value={passwordForm.data.password}
                            onChange={(val) => passwordForm.setData('password', val)}
                            required
                            minLength={8}
                            autoComplete="new-password"
                            error={passwordForm.errors.password}
                        />
                        {passwordForm.errors.password && (
                            <p className="mt-1 text-xs text-rose-600 dark:text-rose-400">
                                {passwordForm.errors.password}
                            </p>
                        )}
                    </div>

                    <div>
                        <label
                            htmlFor="new_password_confirmation"
                            className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                        >
                            Confirm New Password
                        </label>
                        <PasswordInput
                            id="new_password_confirmation"
                            name="password_confirmation"
                            value={passwordForm.data.password_confirmation}
                            onChange={(val) => passwordForm.setData('password_confirmation', val)}
                            required
                            minLength={8}
                            autoComplete="new-password"
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={passwordForm.processing}
                        className="inline-flex items-center px-5 py-2.5 rounded-xl bg-gray-900 dark:bg-indigo-600 hover:bg-gray-800 dark:hover:bg-indigo-700 text-white text-sm font-semibold transition-colors disabled:opacity-60"
                    >
                        {passwordForm.processing ? 'Updating...' : 'Update Password'}
                    </button>
                </form>
            </section>
        </div>
    );

    if (role === 'admin') {
        return (
            <AdminLayout title="Account Settings">
                <Head title="Account Settings" />
                {content}
            </AdminLayout>
        );
    }

    if (role === 'seller') {
        return (
            <SellerLayout title="Account Settings">
                <Head title="Account Settings" />
                {content}
            </SellerLayout>
        );
    }

    return (
        <StorefrontLayout>
            <Head title="Account Settings" />
            {content}
        </StorefrontLayout>
    );
}
