import { Head, Link, router, usePage } from '@inertiajs/react';
import { Package } from 'lucide-react';
import { type FormEvent, useState } from 'react';
import { ProductCard } from '@/components/ProductCard';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';
import type { Product, SharedPageProps } from '@/types';

interface ProductsShowProps {
    product: Product;
    relatedProducts: Product[];
}

export default function ProductsShow({ product, relatedProducts }: ProductsShowProps) {
    const { auth } = usePage<SharedPageProps>().props;
    const [quantity, setQuantity] = useState(1);
    const [submitting, setSubmitting] = useState(false);

    const canShop = !auth.user || auth.user.role === 'customer';
    const maxQty = Math.min(10, Math.max(1, product.stock));

    const handleAddToCart = (e: FormEvent) => {
        e.preventDefault();
        if (product.stock <= 0 || submitting) return;
        setSubmitting(true);
        router.post(
            routes.cart.add,
            { product_id: product.id, quantity },
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
            },
        );
    };

    return (
        <StorefrontLayout>
            <Head title={product.name} />

            <div className="bg-white dark:bg-gray-900 py-8">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav className="flex text-sm text-gray-600 dark:text-gray-400 mb-8" aria-label="Breadcrumb">
                        <ol className="flex items-center space-x-2">
                            <li>
                                <Link href={routes.home()} className="hover:text-indigo-600 dark:hover:text-indigo-400">
                                    Home
                                </Link>
                            </li>
                            <li aria-hidden="true">/</li>
                            <li>
                                <Link href={routes.products.index()} className="hover:text-indigo-600 dark:hover:text-indigo-400">
                                    Products
                                </Link>
                            </li>
                            <li aria-hidden="true">/</li>
                            <li className="text-gray-900 dark:text-gray-100 font-medium truncate" aria-current="page">
                                {product.name}
                            </li>
                        </ol>
                    </nav>

                    <div className="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
                        <div className="lg:max-w-lg lg:self-start">
                            <div className="aspect-[4/3] rounded-2xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex items-center justify-center">
                                {product.image_url ? (
                                    <img
                                        src={product.image_url}
                                        alt={product.name}
                                        width={800}
                                        height={600}
                                        fetchPriority="high"
                                        decoding="async"
                                        className="w-full h-full object-center object-cover"
                                    />
                                ) : (
                                    <div className="flex flex-col items-center justify-center text-gray-400 p-10 text-center">
                                        <Package className="w-24 h-24 opacity-60" aria-hidden="true" />
                                        <span className="mt-3 text-sm font-medium">
                                            {product.categories?.[0]?.name ?? 'Marketplace Product'}
                                        </span>
                                    </div>
                                )}
                            </div>
                        </div>

                        <div className="mt-8 lg:mt-0">
                            <Link
                                href={routes.products.index()}
                                className="inline-flex items-center text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline mb-4"
                            >
                                &larr; Back to catalog
                            </Link>

                            <h1 className="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                                {product.name}
                            </h1>

                            <div className="mt-4 flex items-center justify-between flex-wrap gap-3">
                                <p className="text-3xl text-indigo-600 dark:text-indigo-400 font-extrabold">
                                    {product.formatted_price}
                                </p>
                                {product.stock > 0 ? (
                                    <span className="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        <span className="w-2 h-2 mr-2 bg-emerald-500 rounded-full" aria-hidden="true" />
                                        In Stock ({product.stock} available)
                                    </span>
                                ) : (
                                    <span className="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300">
                                        <span className="w-2 h-2 mr-2 bg-rose-500 rounded-full" aria-hidden="true" />
                                        Out of Stock
                                    </span>
                                )}
                            </div>

                            {product.categories && product.categories.length > 0 && (
                                <div className="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                                    <h2 className="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                                        Categories
                                    </h2>
                                    <div className="flex flex-wrap gap-2">
                                        {product.categories.map((category) => (
                                            <Link
                                                key={category.id}
                                                href={routes.products.index({ category: category.slug })}
                                                className="inline-flex items-center px-3 py-1 rounded-full border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-800 transition-colors"
                                            >
                                                {category.name}
                                            </Link>
                                        ))}
                                    </div>
                                </div>
                            )}

                            <div className="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                                <h2 className="text-base font-semibold text-gray-900 dark:text-white mb-2">
                                    Description
                                </h2>
                                <p className="text-sm leading-relaxed text-gray-600 dark:text-gray-300 whitespace-pre-line">
                                    {product.description || 'No description provided.'}
                                </p>
                            </div>

                            <div className="mt-6 border-t border-gray-200 dark:border-gray-800 pt-5">
                                <h2 className="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                                    Sold by
                                </h2>
                                <div className="flex items-center justify-between gap-4">
                                    <div className="flex items-center gap-3">
                                        <div
                                            className="w-10 h-10 rounded-full bg-teal-100 dark:bg-teal-900/40 flex items-center justify-center text-teal-700 dark:text-teal-300 font-bold"
                                            aria-hidden="true"
                                        >
                                            {(product.seller?.name ?? 'S').charAt(0).toUpperCase()}
                                        </div>
                                        <div>
                                            <p className="font-semibold text-gray-900 dark:text-white">
                                                {product.seller?.name ?? 'Verified Marketplace Seller'}
                                            </p>
                                            <p className="text-xs text-gray-500 dark:text-gray-400">Verified Seller</p>
                                        </div>
                                    </div>
                                    {product.seller && (
                                        <Link
                                            href={routes.products.index({ seller: product.seller.id })}
                                            className="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                                        >
                                            View seller store &rarr;
                                        </Link>
                                    )}
                                </div>
                            </div>

                            <div className="mt-8">
                                {canShop ? (
                                    <form onSubmit={handleAddToCart} className="flex gap-3">
                                        <div className="w-24">
                                            <label htmlFor="quantity" className="sr-only">
                                                Quantity
                                            </label>
                                            <select
                                                id="quantity"
                                                value={quantity}
                                                onChange={(e) => setQuantity(Number(e.target.value))}
                                                disabled={product.stock <= 0}
                                                className="w-full h-12 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-3"
                                            >
                                                {Array.from({ length: maxQty }, (_, i) => i + 1).map((n) => (
                                                    <option key={n} value={n}>
                                                        {n}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                        <button
                                            type="submit"
                                            disabled={product.stock <= 0 || submitting}
                                            className="flex-1 bg-indigo-600 rounded-xl py-3 px-8 text-base font-semibold text-white hover:bg-indigo-700 shadow-lg shadow-indigo-500/25 transition-colors disabled:bg-gray-400 disabled:shadow-none disabled:cursor-not-allowed"
                                        >
                                            {product.stock > 0
                                                ? submitting
                                                    ? 'Adding...'
                                                    : 'Add to Cart'
                                                : 'Currently Out of Stock'}
                                        </button>
                                    </form>
                                ) : (
                                    <div className="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/60 p-4 text-sm text-gray-600 dark:text-gray-300">
                                        You are signed in as a{' '}
                                        <strong className="capitalize">{auth.user?.role}</strong>. Sign in with a
                                        customer account to place orders.
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {relatedProducts.length > 0 && (
                <section className="bg-gray-50 dark:bg-gray-950 py-14 border-t border-gray-200 dark:border-gray-800 cv-auto">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <h2 className="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-8">
                            You may also like
                        </h2>
                        <div className="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                            {relatedProducts.map((related) => (
                                <ProductCard key={related.id} product={related} />
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </StorefrontLayout>
    );
}
