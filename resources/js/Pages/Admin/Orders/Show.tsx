import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { StatusBadge } from '@/components/StatusBadge';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { formatCents, formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order, OrderStatus } from '@/types';

const STATUSES: OrderStatus[] = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

export default function AdminOrderShow({ order }: { order: Order }) {
    const form = useForm({ status: order.status });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.patch(routes.admin.orders.updateStatus(order.id));
    };

    return (
        <AdminLayout title={`Order #${order.id}`}>
            <Head title={`Admin - Order #${order.id}`} />

            <div className="max-w-4xl space-y-6">
                <Link
                    href={routes.admin.orders.index()}
                    className="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline"
                >
                    &larr; Back to orders
                </Link>

                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-6">
                    <div className="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 dark:border-gray-800 pb-5">
                        <div>
                            <div className="flex items-center gap-3">
                                <h2 className="text-xl font-extrabold text-gray-900 dark:text-white">
                                    Order #{order.id}
                                </h2>
                                <StatusBadge status={order.status} />
                            </div>
                            <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {order.user?.name ?? 'Customer'} ({order.user?.email}) &bull; {formatDate(order.created_at)}
                            </p>
                        </div>
                        <p className="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">
                            {formatDollars(order.total_price)}
                        </p>
                    </div>

                    <div className="grid sm:grid-cols-2 gap-6">
                        <div>
                            <h3 className="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">
                                Shipping Address
                            </h3>
                            <p className="text-sm text-gray-800 dark:text-gray-200">{order.address}</p>
                        </div>

                        <form onSubmit={submit} className="space-y-2">
                            <label htmlFor="order-status" className="block text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Update Status
                            </label>
                            <div className="flex gap-2">
                                <select
                                    id="order-status"
                                    value={form.data.status}
                                    onChange={(e) => form.setData('status', e.target.value as OrderStatus)}
                                    className="flex-1 px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                                >
                                    {STATUSES.map((s) => (
                                        <option key={s} value={s}>
                                            {s.charAt(0).toUpperCase() + s.slice(1)}
                                        </option>
                                    ))}
                                </select>
                                <button
                                    type="submit"
                                    disabled={form.processing}
                                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold disabled:opacity-60"
                                >
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>

                    <div className="table-region" tabIndex={0} role="region" aria-label="Order line items">
                        <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                            <thead className="bg-gray-50 dark:bg-gray-800/60">
                                <tr>
                                    <th scope="col" className="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                                    <th scope="col" className="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Seller</th>
                                    <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 uppercase">Price</th>
                                    <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 uppercase">Qty</th>
                                    <th scope="col" className="px-4 py-2.5 text-right text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                                {(order.items ?? []).map((item) => (
                                    <tr key={item.id}>
                                        <th scope="row" className="px-4 py-3 text-left font-medium text-gray-900 dark:text-white">
                                            {item.product?.name ?? 'Product'}
                                        </th>
                                        <td className="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            {item.product?.seller?.name ?? '—'}
                                        </td>
                                        <td className="px-4 py-3 text-right">{formatCents(item.price)}</td>
                                        <td className="px-4 py-3 text-right">{item.quantity}</td>
                                        <td className="px-4 py-3 text-right font-semibold">
                                            {formatCents(item.price * item.quantity)}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
