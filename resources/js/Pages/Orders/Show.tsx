import { Head, Link, router } from '@inertiajs/react';
import { useConfirm } from '@/components/ConfirmDialog';
import { StatusBadge } from '@/components/StatusBadge';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { formatCents, formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order } from '@/types';

export default function OrdersShow({ order }: { order: Order }) {
    const confirm = useConfirm();

    const handleCancel = async () => {
        const ok = await confirm({
            title: `Cancel Order #${order.id}`,
            message: 'Are you sure you want to cancel this pending order? Reserved stock will be restored.',
            confirmLabel: 'Cancel Order',
        });
        if (ok) {
            router.post(routes.orders.cancel(order.id));
        }
    };

    return (
        <StorefrontLayout>
            <Head title={`Order #${order.id}`} />

            <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                <Link
                    href={routes.orders.index()}
                    className="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline"
                >
                    &larr; Back to my orders
                </Link>

                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-6">
                    <div className="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 dark:border-gray-800 pb-5">
                        <div>
                            <div className="flex items-center gap-3">
                                <h1 className="text-2xl font-extrabold text-gray-900 dark:text-white">
                                    Order #{order.id}
                                </h1>
                                <StatusBadge status={order.status} />
                            </div>
                            <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Placed on {formatDate(order.created_at)}
                            </p>
                        </div>
                        <div className="text-right">
                            <p className="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Total</p>
                            <p className="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">
                                {formatDollars(order.total_price)}
                            </p>
                        </div>
                    </div>

                    <div>
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1">
                            Shipping Destination
                        </h2>
                        <p className="text-sm text-gray-800 dark:text-gray-200">{order.address}</p>
                    </div>

                    <div>
                        <h2 className="text-sm font-bold text-gray-900 dark:text-white mb-3">Items</h2>
                        <div className="table-region" tabIndex={0} role="region" aria-label="Order items">
                            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                                <thead className="bg-gray-50 dark:bg-gray-800/60">
                                    <tr>
                                        <th scope="col" className="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Product
                                        </th>
                                        <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Unit Price
                                        </th>
                                        <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Qty
                                        </th>
                                        <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                            Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                                    {(order.items ?? []).map((item) => (
                                        <tr key={item.id}>
                                            <th scope="row" className="px-4 py-3 text-left font-medium text-gray-900 dark:text-white">
                                                {item.product ? (
                                                    <Link
                                                        href={routes.products.show(item.product.id)}
                                                        className="hover:text-indigo-600 dark:hover:text-indigo-400"
                                                    >
                                                        {item.product.name}
                                                    </Link>
                                                ) : (
                                                    'Product'
                                                )}
                                            </th>
                                            <td className="px-4 py-3 text-right text-gray-600 dark:text-gray-400">
                                                {formatCents(item.price)}
                                            </td>
                                            <td className="px-4 py-3 text-right text-gray-600 dark:text-gray-400">
                                                {item.quantity}
                                            </td>
                                            <td className="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">
                                                {formatCents(item.price * item.quantity)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {order.status === 'pending' && (
                        <div className="pt-4 border-t border-gray-100 dark:border-gray-800 flex justify-end">
                            <button
                                type="button"
                                onClick={handleCancel}
                                className="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition-colors"
                            >
                                Cancel Order
                            </button>
                        </div>
                    )}
                </div>
            </div>
        </StorefrontLayout>
    );
}
