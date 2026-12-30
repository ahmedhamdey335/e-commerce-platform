import { Head, Link, router } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order, Paginated } from '@/types';

const STATUS_TABS = [
    { key: 'all', label: 'All' },
    { key: 'pending', label: 'Pending' },
    { key: 'processing', label: 'Processing' },
    { key: 'shipped', label: 'Shipped' },
    { key: 'delivered', label: 'Delivered' },
    { key: 'cancelled', label: 'Cancelled' },
];

export default function AdminOrdersIndex({
    orders,
    status,
    search: initialSearch,
}: {
    orders: Paginated<Order>;
    status: string;
    search: string;
}) {
    const [search, setSearch] = useState(initialSearch);

    const submitSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.admin.orders.index(status),
            { search: search.trim() || undefined },
            { preserveState: true },
        );
    };

    return (
        <AdminLayout title="Orders">
            <Head title="Admin - Orders" />

            <div className="space-y-6">
                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <nav aria-label="Filter orders by status" className="flex flex-wrap gap-2">
                        {STATUS_TABS.map((tab) => (
                            <Link
                                key={tab.key}
                                href={routes.admin.orders.index(tab.key)}
                                aria-current={status === tab.key ? 'page' : undefined}
                                className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                                    status === tab.key
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'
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
                            placeholder="Order #, name, or email..."
                            aria-label="Search orders"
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
                    <div className="table-region" tabIndex={0} role="region" aria-label="Orders table">
                        <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                            <thead className="bg-gray-50 dark:bg-gray-800/60">
                                <tr>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                                    <th scope="col" className="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200 dark:divide-gray-800">
                                {orders.data.map((order) => (
                                    <tr key={order.id}>
                                        <th scope="row" className="px-6 py-4 text-left font-semibold text-gray-900 dark:text-white">
                                            #{order.id}
                                        </th>
                                        <td className="px-6 py-4">
                                            <p className="font-medium text-gray-900 dark:text-white">
                                                {order.user?.name ?? 'Customer'}
                                            </p>
                                            <p className="text-xs text-gray-500 dark:text-gray-400">
                                                {order.user?.email}
                                            </p>
                                        </td>
                                        <td className="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                            {formatDollars(order.total_price)}
                                        </td>
                                        <td className="px-6 py-4">
                                            <StatusBadge status={order.status} />
                                        </td>
                                        <td className="px-6 py-4 text-gray-500 dark:text-gray-400">
                                            {formatDate(order.created_at)}
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <Link
                                                href={routes.admin.orders.show(order.id)}
                                                className="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                                            >
                                                Manage &rarr;
                                            </Link>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <div className="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                        <Pagination data={orders} />
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
