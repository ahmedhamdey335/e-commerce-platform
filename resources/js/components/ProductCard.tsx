import { Link, router, usePage } from '@inertiajs/react';
import { Package, ShoppingCart } from 'lucide-react';
import { useState } from 'react';
import { routes } from '@/lib/routes';
import type { Product, SharedPageProps } from '@/types';

export function ProductCard({ product, eager = false }: { product: Product; eager?: boolean }) {
    const { auth } = usePage<SharedPageProps>().props;
    const [adding, setAdding] = useState(false);
    const canShop = !auth.user || auth.user.role === 'customer';

    const handleAddToCart = () => {
        if (product.stock <= 0 || adding) return;
        setAdding(true);
        router.post(
            routes.cart.add,
            { product_id: product.id, quantity: 1 },
            {
                preserveScroll: true,
                onFinish: () => setAdding(false),
            },
        );
    };

    return (
        <article className="group relative bg-white dark:bg-gray-900 rounded-2xl shadow-sm hover:shadow-xl dark:shadow-none border border-gray-200/80 dark:border-gray-800 transition-all duration-200 overflow-hidden flex flex-col">
            <div className="relative aspect-[4/3] bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 overflow-hidden flex items-center justify-center">
                {product.image_url ? (
                    <img
                        src={product.image_url}
                        alt={product.name}
                        width={480}
                        height={360}
                        fetchPriority={eager ? 'high' : undefined}
                        loading={eager ? undefined : 'lazy'}
                        decoding="async"
                        className="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300"
                    />
                ) : (
                    <div className="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 p-6 text-center">
                        <Package className="w-12 h-12 mb-2 opacity-60" aria-hidden="true" />
                        <span className="text-xs font-medium uppercase tracking-wider opacity-75">
                            {product.categories?.[0]?.name ?? 'Product'}
                        </span>
                    </div>
                )}

                {product.stock <= 0 ? (
                    <span className="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-600 text-white">
                        Sold out
                    </span>
                ) : product.stock <= 5 ? (
                    <span className="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500 text-gray-950">
                        Only {product.stock} left
                    </span>
                ) : null}
            </div>

            <div className="p-5 flex-1 flex flex-col">
                {product.categories && product.categories.length > 0 && (
                    <div className="mb-2 flex flex-wrap gap-1.5">
                        {product.categories.slice(0, 2).map((cat) => (
                            <Link
                                key={cat.id}
                                href={routes.products.index({ category: cat.slug })}
                                className="relative z-10 inline-flex items-center rounded-full bg-indigo-50 dark:bg-indigo-950/60 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition-colors"
                            >
                                {cat.name}
                            </Link>
                        ))}
                    </div>
                )}

                <div className="flex justify-between items-start gap-3 mb-2">
                    <h3 className="text-base font-semibold text-gray-900 dark:text-white leading-snug line-clamp-2">
                        <Link
                            href={routes.products.show(product.id)}
                            className="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                        >
                            {product.name}
                        </Link>
                    </h3>
                    <span className="text-base font-bold text-indigo-600 dark:text-indigo-400 shrink-0">
                        {product.formatted_price}
                    </span>
                </div>

                {product.description && (
                    <p className="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-5">
                        {product.description}
                    </p>
                )}

                <div className="mt-auto pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2">
                    <span className="text-xs text-gray-600 dark:text-gray-400">
                        {product.stock > 0 ? (
                            <>
                                <span className="text-emerald-700 dark:text-emerald-400 font-semibold">
                                    In stock
                                </span>{' '}
                                ({product.stock})
                            </>
                        ) : (
                            <span className="text-rose-600 dark:text-rose-400 font-semibold">
                                Out of stock
                            </span>
                        )}
                    </span>

                    {canShop ? (
                        <button
                            type="button"
                            onClick={handleAddToCart}
                            disabled={product.stock <= 0 || adding}
                            aria-label={`Add ${product.name} to cart`}
                            className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-600 dark:hover:text-white text-xs font-semibold transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                        >
                            <ShoppingCart className="w-4 h-4" aria-hidden="true" />
                            {adding ? 'Adding...' : 'Add'}
                        </button>
                    ) : (
                        <Link
                            href={routes.products.show(product.id)}
                            className="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                        >
                            View details
                        </Link>
                    )}
                </div>
            </div>
        </article>
    );
}
