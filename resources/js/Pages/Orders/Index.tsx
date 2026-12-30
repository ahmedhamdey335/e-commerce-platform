import { Head, Link } from '@inertiajs/react';
import { Package } from 'lucide-react';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order, Paginated } from '@/types';

const FILTERS = [
    { key: 'all', label: 'All' },
    { key: 'active', label: 'Active' },
    { key: 'pending', label: 'Pending' },
    { key: 'processing', label: 'Processing' },
    { key: 'shipped', label: 'Shipped' },
    { key: 'delivered', label: 'Delivered' },
    { key: 'cancelled', label: 'Cancelled' },
];

export default function OrdersIndex({ orders, filter }: { orders: Paginated<Order>; filter: string }) {
    return (
        <StorefrontLayout>
            <Head title="My Orders" />

            <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                            My Orders
                        </h1>
                        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Track deliveries and manage your order history.
                        </p>
                    </div>
                    <nav aria-label="Filter orders by status" className="flex flex-wrap gap-1.5">
                        {FILTERS.map((f) => (
                            <Link
                                key={f.key}
                                href={routes.orders.index(f.key)}
                                aria-current={filter === f.key ? 'page' : undefined}
                                className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                                    filter === f.key
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                                }`}
                            >
                                {f.label}
                            </Link>
                        ))}
                    </nav>
                </div>

                {orders.data.length === 0 ? (
                    <div className="bg-white dark:bg-gray-900 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 py-16 px-6 text-center">
                        <Package className="w-10 h-10 mx-auto text-gray-400 mb-3" aria-hidden="true" />
                        <p className="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            No orders found for this filter.
                        </p>
                        <Link
                            href={routes.products.index()}
                            className="inline-flex items-center px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700"
                        >
                            Start Shopping
                        </Link>
                    </div>
                ) : (
                    <div className="space-y-4">
                        {orders.data.map((order) => (
                            <article
                                key={order.id}
                                className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm"
                            >
                                <div className="flex flex-wrap items-center justify-between gap-4 pb-3 border-b border-gray-100 dark:border-gray-800">
                                    <div className="flex items-center gap-3">
                                        <h2 className="text-base font-bold text-gray-900 dark:text-white">
                                            Order #{order.id}
                                        </h2>
                                        <StatusBadge status={order.status} />
                                    </div>
                                    <div className="flex items-center gap-4 text-sm">
                                        <span className="text-gray-500 dark:text-gray-400">
                                            {formatDate(order.created_at)}
                                        </span>
                                        <span className="font-bold text-gray-900 dark:text-white">
                                            {formatDollars(order.total_price)}
                                        </span>
                                        <Link
                                            href={routes.orders.show(order.id)}
                                            className="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                                        >
                                            View details &rarr;
                                        </Link>
                                    </div>
                                </div>
                                {order.items && order.items.length > 0 && (
                                    <div className="pt-3 flex flex-wrap gap-2 text-xs text-gray-600 dark:text-gray-400">
                                        {order.items.map((item) => (
                                            <span
                                                key={item.id}
                                                className="px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-800"
                                            >
                                                {item.product?.name ?? 'Item'} &times; {item.quantity}
                                            </span>
                                        ))}
                                    </div>
                                )}
                            </article>
                        ))}
                        <Pagination data={orders} />
                    </div>
                )}
            </div>
        </StorefrontLayout>
    );
}
