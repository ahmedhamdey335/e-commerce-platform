import { Head, Link, router } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { Pagination } from '@/components/Pagination';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { formatDate } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Paginated, User, UserRole } from '@/types';

const ROLE_TABS = [
    { key: 'all', label: 'All' },
    { key: 'customer', label: 'Customers' },
    { key: 'seller', label: 'Sellers' },
    { key: 'admin', label: 'Admins' },
];

export default function AdminUsersIndex({
    users,
    role,
    search: initialSearch,
}: {
    users: Paginated<User>;
    role: string;
    search: string;
}) {
    const [search, setSearch] = useState(initialSearch);

    const submitSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.admin.users.index(role),
            { search: search.trim() || undefined },
            { preserveState: true },
        );
    };

    const handleRoleChange = (userId: number, newRole: UserRole) => {
        router.patch(routes.admin.users.updateRole(userId), { role: newRole }, { preserveScroll: true });
    };

    return (
        <AdminLayout title="Users">
            <Head title="Admin - Users" />

            <div className="space-y-6">
                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <nav aria-label="Filter users by role" className="flex flex-wrap gap-2">
                        {ROLE_TABS.map((tab) => (
                            <Link
                                key={tab.key}
                                href={routes.admin.users.index(tab.key)}
                                aria-current={role === tab.key ? 'page' : undefined}
                                className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                                    role === tab.key
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'
                                }`}
                            >
                                {tab.label}
                            </Link>
                        ))}
                    </nav>

                    <form onSubmit={submitSearch} className="flex gap-2">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search name or email..."
                            aria-label="Search users"
                            className="px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white min-w-56"
                        />
                        <button
                            type="submit"
                            className="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-semibold"
                        >
                            Search
                        </button>
                    </form>
                </div>

                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
                    <div className="table-region" tabIndex={0} role="region" aria-label="Users table">
                        <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                            <thead className="bg-gray-50 dark:bg-gray-800/60">
                                <tr>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Orders</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Products</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Joined</th>
                                    <th scope="col" className="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Role</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200 dark:divide-gray-800">
                                {users.data.map((u) => (
                                    <tr key={u.id}>
                                        <th scope="row" className="px-6 py-4 text-left">
                                            <p className="font-medium text-gray-900 dark:text-white">{u.name}</p>
                                            <p className="text-xs text-gray-500 dark:text-gray-400">{u.email}</p>
                                        </th>
                                        <td className="px-6 py-4">{u.orders_count ?? 0}</td>
                                        <td className="px-6 py-4">{u.products_count ?? 0}</td>
                                        <td className="px-6 py-4 text-gray-500 dark:text-gray-400">
                                            {formatDate(u.created_at)}
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <label className="sr-only" htmlFor={`role-${u.id}`}>
                                                Role for {u.name}
                                            </label>
                                            <select
                                                id={`role-${u.id}`}
                                                value={u.role}
                                                onChange={(e) => handleRoleChange(u.id, e.target.value as UserRole)}
                                                className="px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-900 dark:text-white"
                                            >
                                                <option value="customer">Customer</option>
                                                <option value="seller">Seller</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <div className="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                        <Pagination data={users} />
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
