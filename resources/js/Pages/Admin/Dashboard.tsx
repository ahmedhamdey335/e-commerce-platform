import { Head, Link } from '@inertiajs/react';
import { DollarSign, Package, ShoppingBag, Users } from 'lucide-react';
import { StatusBadge } from '@/components/StatusBadge';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Category, Order } from '@/types';

interface AdminDashboardProps {
    totalUsers: number;
    customerCount: number;
    sellerCount: number;
    adminCount: number;
    totalProducts: number;
    lowStockProducts: number;
    totalOrders: number;
    pendingOrders: number;
    totalRevenue: number;
    orderStatusCounts: Record<string, number>;
    topCategories: Category[];
    recentOrders: Order[];
}

export default function AdminDashboard({
    totalUsers,
    customerCount,
    sellerCount,
    adminCount,
    totalProducts,
    lowStockProducts,
    totalOrders,
    pendingOrders,
    totalRevenue,
    topCategories,
    recentOrders,
}: AdminDashboardProps) {
    const cards = [
        { label: 'Platform Revenue', value: formatDollars(totalRevenue), sub: 'Excludes cancelled orders', icon: DollarSign, tone: 'text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40' },
        { label: 'Total Orders', value: String(totalOrders), sub: `${pendingOrders} pending review`, icon: ShoppingBag, tone: 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/40' },
        { label: 'Products', value: String(totalProducts), sub: `${lowStockProducts} low stock`, icon: Package, tone: 'text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40' },
        { label: 'Users', value: String(totalUsers), sub: `${customerCount}C / ${sellerCount}S / ${adminCount}A`, icon: Users, tone: 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/40' },
    ];

    return (
        <AdminLayout title="Admin Dashboard">
            <Head title="Admin Dashboard" />

            <div className="space-y-6">
                <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    {cards.map((card) => {
                        const Icon = card.icon;
                        return (
                            <div
                                key={card.label}
                                className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm flex items-start justify-between gap-3"
                            >
                                <div>
                                    <p className="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        {card.label}
                                    </p>
                                    <p className="mt-2 text-2xl font-extrabold text-gray-900 dark:text-white">
                                        {card.value}
                                    </p>
                                    <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">{card.sub}</p>
                                </div>
                                <div className={`p-2.5 rounded-xl ${card.tone}`} aria-hidden="true">
                                    <Icon className="w-5 h-5" />
                                </div>
                            </div>
                        );
                    })}
                </div>

                <div className="grid lg:grid-cols-12 gap-6">
                    <section className="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-base font-bold text-gray-900 dark:text-white">Top Categories</h2>
                            <Link
                                href={routes.admin.categories.index}
                                className="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                            >
                                Manage &rarr;
                            </Link>
                        </div>
                        <ul className="divide-y divide-gray-100 dark:divide-gray-800">
                            {topCategories.map((cat) => (
                                <li key={cat.id} className="py-3 flex items-center justify-between gap-3">
                                    <Link
                                        href={routes.admin.categories.edit(cat.id)}
                                        className="text-sm font-medium text-gray-900 dark:text-white hover:text-indigo-600"
                                    >
                                        {cat.name}
                                    </Link>
                                    <span className="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                        {cat.products_count ?? 0} products
                                    </span>
                                </li>
                            ))}
                        </ul>
                    </section>

                    <section className="lg:col-span-7 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-base font-bold text-gray-900 dark:text-white">Recent Orders</h2>
                            <Link
                                href={routes.admin.orders.index()}
                                className="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                            >
                                View all &rarr;
                            </Link>
                        </div>
                        <div className="table-region" tabIndex={0} role="region" aria-label="Recent platform orders">
                            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                                <thead>
                                    <tr>
                                        <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                                        <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                                        <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                                        <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                        <th scope="col" className="py-2 text-right text-xs font-semibold text-gray-500 uppercase">Date</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                                    {recentOrders.map((order) => (
                                        <tr key={order.id}>
                                            <th scope="row" className="py-2.5 text-left font-semibold text-indigo-600 dark:text-indigo-400">
                                                <Link href={routes.admin.orders.show(order.id)} className="hover:underline">
                                                    #{order.id}
                                                </Link>
                                            </th>
                                            <td className="py-2.5 text-gray-700 dark:text-gray-300">
                                                {order.user?.name ?? 'Customer'}
                                            </td>
                                            <td className="py-2.5 font-semibold text-gray-900 dark:text-white">
                                                {formatDollars(order.total_price)}
                                            </td>
                                            <td className="py-2.5">
                                                <StatusBadge status={order.status} />
                                            </td>
                                            <td className="py-2.5 text-right text-gray-500 dark:text-gray-400">
                                                {formatDate(order.created_at)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        </AdminLayout>
    );
}
