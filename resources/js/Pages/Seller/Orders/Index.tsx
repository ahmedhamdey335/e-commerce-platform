import { Head, Link, usePage } from '@inertiajs/react';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { SellerLayout } from '@/Layouts/SellerLayout';
import { formatCents, formatDate } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order, Paginated, SharedPageProps } from '@/types';

const STATUS_TABS = [
    { key: 'all', label: 'All' },
    { key: 'pending', label: 'Pending' },
    { key: 'processing', label: 'Processing' },
    { key: 'shipped', label: 'Shipped' },
    { key: 'delivered', label: 'Delivered' },
    { key: 'cancelled', label: 'Cancelled' },
];

export default function SellerOrdersIndex({
    orders,
    status,
}: {
    orders: Paginated<Order>;
    status: string;
}) {
    const { auth } = usePage<SharedPageProps>().props;
    const sellerId = auth.user?.id;

    return (
        <SellerLayout title="Order Fulfillment">
            <Head title="Order Fulfillment" />

            <div className="space-y-6">
                <div className="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 className="text-base font-bold text-gray-900 dark:text-white">
                            Orders containing your inventory
                        </h2>
                        <p className="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            {orders.total} matching orders
                        </p>
                    </div>

                    <nav aria-label="Filter orders by status" className="flex flex-wrap gap-2">
                        {STATUS_TABS.map((tab) => (
                            <Link
                                key={tab.key}
                                href={routes.seller.orders(tab.key)}
                                aria-current={status === tab.key ? 'page' : undefined}
                                className={`px-3 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                                    status === tab.key
                                        ? 'bg-teal-600 text-white'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'
                                }`}
                            >
                                {tab.label}
                            </Link>
                        ))}
                    </nav>
                </div>

                <div className="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                    {orders.data.length > 0 ? (
                        <>
                            <div className="table-region" tabIndex={0} role="region" aria-label="Seller order fulfillment table">
                                <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                                    <thead className="bg-gray-50 dark:bg-gray-800/60">
                                        <tr>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer &amp; Destination</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Your Items</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Your Subtotal</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-200 dark:divide-gray-800">
                                        {orders.data.map((order) => {
                                            const sellerItems = (order.items ?? []).filter(
                                                (item) => item.product?.user_id === sellerId,
                                            );
                                            const subtotalCents = sellerItems.reduce(
                                                (sum, item) => sum + item.price * item.quantity,
                                                0,
                                            );
                                            return (
                                                <tr key={order.id}>
                                                    <th scope="row" className="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white text-left">
                                                        #{order.id}
                                                    </th>
                                                    <td className="px-6 py-4 text-sm">
                                                        <p className="font-medium text-gray-900 dark:text-white">
                                                            {order.user?.name ?? 'Customer'}
                                                        </p>
                                                        <p className="text-xs text-gray-500 dark:text-gray-400 max-w-xs truncate">
                                                            {order.address}
                                                        </p>
                                                    </td>
                                                    <td className="px-6 py-4 text-xs text-gray-700 dark:text-gray-300 space-y-1">
                                                        {sellerItems.map((item) => (
                                                            <p key={item.id}>
                                                                {item.product?.name ?? 'Product'}{' '}
                                                                <span className="font-semibold">
                                                                    &times; {item.quantity}
                                                                </span>
                                                            </p>
                                                        ))}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                                        {formatCents(subtotalCents)}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap">
                                                        <StatusBadge status={order.status} />
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                        {formatDate(order.created_at)}
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>
                            <div className="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                                <Pagination data={orders} />
                            </div>
                        </>
                    ) : (
                        <div className="px-6 py-14 text-center text-sm text-gray-500 dark:text-gray-400">
                            No orders found for this filter.
                        </div>
                    )}
                </div>
            </div>
        </SellerLayout>
    );
}
