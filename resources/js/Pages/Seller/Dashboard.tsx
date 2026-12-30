import { Head, Link } from '@inertiajs/react';
import { AlertTriangle, DollarSign, Package, ShoppingBag } from 'lucide-react';
import { StatusBadge } from '@/components/StatusBadge';
import { SellerLayout } from '@/Layouts/SellerLayout';
import { formatDate, formatDollars } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Order, Product } from '@/types';

interface SellerDashboardProps {
    totalProducts: number;
    lowStockCount: number;
    outOfStockCount: number;
    totalOrders: number;
    totalRevenue: number;
    unitsSold: number;
    lowStockProducts: Product[];
    recentOrders: Order[];
}

export default function SellerDashboard({
    totalProducts,
    lowStockCount,
    outOfStockCount,
    totalOrders,
    totalRevenue,
    unitsSold,
    lowStockProducts,
    recentOrders,
}: SellerDashboardProps) {
    const cards = [
        { label: 'Total Revenue', value: formatDollars(totalRevenue), sub: `${unitsSold} units sold`, icon: DollarSign, tone: 'text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40' },
        { label: 'Orders', value: String(totalOrders), sub: 'Containing your items', icon: ShoppingBag, tone: 'text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/40' },
        { label: 'Active Products', value: String(totalProducts), sub: `${outOfStockCount} out of stock`, icon: Package, tone: 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/40' },
        { label: 'Low Stock Alerts', value: String(lowStockCount), sub: '5 or fewer units left', icon: AlertTriangle, tone: 'text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40' },
    ];

    return (
        <SellerLayout title="Seller Dashboard">
            <Head title="Seller Dashboard" />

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
                            <h2 className="text-base font-bold text-gray-900 dark:text-white">Low Stock Products</h2>
                            <Link
                                href={routes.seller.products.index}
                                className="text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline"
                            >
                                Manage all &rarr;
                            </Link>
                        </div>
                        {lowStockProducts.length === 0 ? (
                            <p className="text-sm text-gray-500 dark:text-gray-400 py-6 text-center">
                                All products have healthy stock levels.
                            </p>
                        ) : (
                            <ul className="divide-y divide-gray-100 dark:divide-gray-800">
                                {lowStockProducts.map((product) => (
                                    <li key={product.id} className="py-3 flex items-center justify-between gap-3">
                                        <div className="min-w-0">
                                            <Link
                                                href={routes.seller.products.edit(product.id)}
                                                className="text-sm font-medium text-gray-900 dark:text-white hover:text-teal-600 truncate block"
                                            >
                                                {product.name}
                                            </Link>
                                            <p className="text-xs text-gray-500 dark:text-gray-400">
                                                {product.formatted_price}
                                            </p>
                                        </div>
                                        <span
                                            className={`px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 ${
                                                product.stock <= 0
                                                    ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300'
                                                    : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'
                                            }`}
                                        >
                                            {product.stock <= 0 ? 'Out of stock' : `${product.stock} left`}
                                        </span>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </section>

                    <section className="lg:col-span-7 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <div className="flex items-center justify-between mb-4">
                            <h2 className="text-base font-bold text-gray-900 dark:text-white">Recent Orders</h2>
                            <Link
                                href={routes.seller.orders()}
                                className="text-xs font-semibold text-teal-600 dark:text-teal-400 hover:underline"
                            >
                                View all &rarr;
                            </Link>
                        </div>
                        {recentOrders.length === 0 ? (
                            <p className="text-sm text-gray-500 dark:text-gray-400 py-6 text-center">
                                No orders containing your products yet.
                            </p>
                        ) : (
                            <div className="table-region" tabIndex={0} role="region" aria-label="Recent seller orders">
                                <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                                    <thead>
                                        <tr>
                                            <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                                            <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                                            <th scope="col" className="py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                            <th scope="col" className="py-2 text-right text-xs font-semibold text-gray-500 uppercase">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                                        {recentOrders.map((order) => (
                                            <tr key={order.id}>
                                                <th scope="row" className="py-2.5 text-left font-semibold text-gray-900 dark:text-white">
                                                    #{order.id}
                                                </th>
                                                <td className="py-2.5 text-gray-600 dark:text-gray-400">
                                                    {order.user?.name ?? 'Customer'}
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
                        )}
                    </section>
                </div>
            </div>
        </SellerLayout>
    );
}
