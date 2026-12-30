import { Head, Link, router } from '@inertiajs/react';
import { Package, ShoppingBag, Trash2 } from 'lucide-react';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { formatCents } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { CartItem, CartTotals } from '@/types';

interface CartIndexProps {
    cartItems: CartItem[];
    totals: CartTotals;
}

export default function CartIndex({ cartItems, totals }: CartIndexProps) {
    const updateQuantity = (itemId: number, quantity: number) => {
        router.put(routes.cart.update(itemId), { quantity }, { preserveScroll: true });
    };

    const removeItem = (itemId: number) => {
        router.delete(routes.cart.destroy(itemId), { preserveScroll: true });
    };

    const remainingForFreeShipping = Math.max(0, totals.free_shipping_threshold_cents - totals.subtotal_cents);

    return (
        <StorefrontLayout>
            <Head title="Shopping Cart" />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6">
                    Shopping Cart
                </h1>

                {cartItems.length === 0 ? (
                    <div className="bg-white dark:bg-gray-900 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 py-20 px-6 text-center">
                        <ShoppingBag className="w-12 h-12 mx-auto text-gray-400 mb-4" aria-hidden="true" />
                        <h2 className="text-lg font-bold text-gray-900 dark:text-white mb-2">
                            Your cart is empty
                        </h2>
                        <p className="text-sm text-gray-600 dark:text-gray-400 mb-6">
                            Explore our curated departments and add your favorites.
                        </p>
                        <Link
                            href={routes.products.index()}
                            className="inline-flex items-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors"
                        >
                            Browse Products
                        </Link>
                    </div>
                ) : (
                    <div className="lg:grid lg:grid-cols-12 lg:gap-8 items-start">
                        <div className="lg:col-span-8 space-y-4">
                            {cartItems.map((item) => {
                                const maxQty = Math.max(item.quantity, Math.min(20, item.product.stock));
                                return (
                                    <article
                                        key={item.id}
                                        className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5 flex gap-4 shadow-sm"
                                    >
                                        <div className="w-24 h-24 shrink-0 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                            {item.product.image_url ? (
                                                <img
                                                    src={item.product.image_url}
                                                    alt={item.product.name}
                                                    width={96}
                                                    height={96}
                                                    className="w-full h-full object-cover"
                                                />
                                            ) : (
                                                <Package className="w-8 h-8 text-gray-400" aria-hidden="true" />
                                            )}
                                        </div>

                                        <div className="flex-1 min-w-0 flex flex-col justify-between gap-2">
                                            <div className="flex justify-between gap-4">
                                                <div className="min-w-0">
                                                    <h2 className="text-base font-semibold text-gray-900 dark:text-white truncate">
                                                        <Link
                                                            href={routes.products.show(item.product.id)}
                                                            className="hover:text-indigo-600 dark:hover:text-indigo-400"
                                                        >
                                                            {item.product.name}
                                                        </Link>
                                                    </h2>
                                                    {item.product.seller && (
                                                        <p className="text-xs text-gray-500 dark:text-gray-400">
                                                            Sold by {item.product.seller.name}
                                                        </p>
                                                    )}
                                                    <p className="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                                        {item.product.formatted_price} each
                                                    </p>
                                                </div>
                                                <p className="text-base font-bold text-gray-900 dark:text-white shrink-0">
                                                    {formatCents(item.product.price * item.quantity)}
                                                </p>
                                            </div>

                                            <div className="flex items-center justify-between gap-3 pt-2">
                                                <div className="flex items-center gap-2">
                                                    <label
                                                        htmlFor={`qty-${item.id}`}
                                                        className="text-xs font-medium text-gray-600 dark:text-gray-400"
                                                    >
                                                        Qty
                                                    </label>
                                                    <select
                                                        id={`qty-${item.id}`}
                                                        value={item.quantity}
                                                        onChange={(e) =>
                                                            updateQuantity(item.id, Number(e.target.value))
                                                        }
                                                        className="px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                                                    >
                                                        {Array.from({ length: maxQty }, (_, i) => i + 1).map((n) => (
                                                            <option key={n} value={n}>
                                                                {n}
                                                            </option>
                                                        ))}
                                                    </select>
                                                </div>

                                                <button
                                                    type="button"
                                                    onClick={() => removeItem(item.id)}
                                                    aria-label={`Remove ${item.product.name} from cart`}
                                                    className="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline"
                                                >
                                                    <Trash2 className="w-4 h-4" aria-hidden="true" />
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </article>
                                );
                            })}
                        </div>

                        <aside className="mt-8 lg:mt-0 lg:col-span-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                            <h2 className="text-lg font-bold text-gray-900 dark:text-white">Order Summary</h2>

                            {remainingForFreeShipping > 0 ? (
                                <p className="text-xs rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 px-3 py-2">
                                    Add <strong>{formatCents(remainingForFreeShipping)}</strong> more for free shipping!
                                </p>
                            ) : (
                                <p className="text-xs rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 px-3 py-2">
                                    You&apos;ve unlocked free shipping!
                                </p>
                            )}

                            <dl className="space-y-2.5 text-sm border-t border-gray-100 dark:border-gray-800 pt-4">
                                <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                    <dt>Subtotal</dt>
                                    <dd className="font-medium text-gray-900 dark:text-white">
                                        {formatCents(totals.subtotal_cents)}
                                    </dd>
                                </div>
                                <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                    <dt>Shipping</dt>
                                    <dd className="font-medium text-gray-900 dark:text-white">
                                        {totals.shipping_cents === 0 ? 'Free' : formatCents(totals.shipping_cents)}
                                    </dd>
                                </div>
                                <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                    <dt>Estimated Tax (10%)</dt>
                                    <dd className="font-medium text-gray-900 dark:text-white">
                                        {formatCents(totals.tax_cents)}
                                    </dd>
                                </div>
                                <div className="flex justify-between text-base font-extrabold text-gray-900 dark:text-white border-t border-gray-200 dark:border-gray-800 pt-3">
                                    <dt>Total</dt>
                                    <dd>{formatCents(totals.total_cents)}</dd>
                                </div>
                            </dl>

                            <Link
                                href={routes.checkout.index}
                                className="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-lg shadow-indigo-500/20 transition-colors"
                            >
                                Proceed to Checkout
                            </Link>
                        </aside>
                    </div>
                )}
            </div>
        </StorefrontLayout>
    );
}
