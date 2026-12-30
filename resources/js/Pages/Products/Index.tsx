import { Head, Link, router } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { Pagination } from '@/components/Pagination';
import { ProductCard } from '@/components/ProductCard';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';
import type { Category, Paginated, Product, User } from '@/types';

interface ProductsIndexProps {
    products: Paginated<Product>;
    categories: Category[];
    seller: Pick<User, 'id' | 'name'> | null;
    filters: {
        search: string;
        category: string;
        seller: string;
        min_price: string;
        max_price: string;
        in_stock: boolean;
        sort: string;
    };
}

export default function ProductsIndex({ products, categories, seller, filters }: ProductsIndexProps) {
    const [search, setSearch] = useState(filters.search);
    const [category, setCategory] = useState(filters.category);
    const [minPrice, setMinPrice] = useState(filters.min_price);
    const [maxPrice, setMaxPrice] = useState(filters.max_price);
    const [inStock, setInStock] = useState(filters.in_stock);
    const [sort, setSort] = useState(filters.sort);

    const applyFilters = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.products.index({
                search: search.trim() || undefined,
                category: category || undefined,
                seller: filters.seller || undefined,
                min_price: minPrice || undefined,
                max_price: maxPrice || undefined,
                in_stock: inStock || undefined,
                sort: sort !== 'newest' ? sort : undefined,
            }),
            {},
            { preserveState: true },
        );
    };

    const resetFilters = () => {
        setSearch('');
        setCategory('');
        setMinPrice('');
        setMaxPrice('');
        setInStock(false);
        setSort('newest');
        router.get(routes.products.index());
    };

    return (
        <StorefrontLayout>
            <Head title={seller ? `Products by ${seller.name}` : 'Shop Catalog'} />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <h1 className="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                            {seller ? `Products by ${seller.name}` : 'Shop Catalog'}
                        </h1>
                        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {products.total} {products.total === 1 ? 'product' : 'products'} found
                        </p>
                    </div>
                    {seller && (
                        <Link
                            href={routes.products.index()}
                            className="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                        >
                            Clear seller filter &rarr;
                        </Link>
                    )}
                </div>

                {/* Filters */}
                <form
                    onSubmit={applyFilters}
                    className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end"
                >
                    <div className="lg:col-span-2">
                        <label htmlFor="filter-search" className="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                            Search
                        </label>
                        <input
                            id="filter-search"
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Keywords..."
                            className="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        />
                    </div>

                    <div>
                        <label htmlFor="filter-category" className="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                            Category
                        </label>
                        <select
                            id="filter-category"
                            value={category}
                            onChange={(e) => setCategory(e.target.value)}
                            className="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        >
                            <option value="">All Categories</option>
                            {categories.map((cat) => (
                                <option key={cat.id} value={cat.slug}>
                                    {cat.name} ({cat.products_count ?? 0})
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="grid grid-cols-2 gap-2">
                        <div>
                            <label htmlFor="filter-min" className="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Min $
                            </label>
                            <input
                                id="filter-min"
                                type="number"
                                min="0"
                                step="1"
                                value={minPrice}
                                onChange={(e) => setMinPrice(e.target.value)}
                                placeholder="0"
                                className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                            />
                        </div>
                        <div>
                            <label htmlFor="filter-max" className="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Max $
                            </label>
                            <input
                                id="filter-max"
                                type="number"
                                min="0"
                                step="1"
                                value={maxPrice}
                                onChange={(e) => setMaxPrice(e.target.value)}
                                placeholder="Any"
                                className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                            />
                        </div>
                    </div>

                    <div>
                        <label htmlFor="filter-sort" className="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                            Sort by
                        </label>
                        <select
                            id="filter-sort"
                            value={sort}
                            onChange={(e) => setSort(e.target.value)}
                            className="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        >
                            <option value="newest">Newest</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="name_asc">Name: A to Z</option>
                        </select>
                    </div>

                    <div className="flex flex-col gap-2">
                        <label className="inline-flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300">
                            <input
                                type="checkbox"
                                checked={inStock}
                                onChange={(e) => setInStock(e.target.checked)}
                                className="w-4 h-4 rounded"
                            />
                            In stock only
                        </label>
                        <div className="flex gap-2">
                            <button
                                type="submit"
                                className="flex-1 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
                            >
                                Apply
                            </button>
                            <button
                                type="button"
                                onClick={resetFilters}
                                className="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                            >
                                Reset
                            </button>
                        </div>
                    </div>
                </form>

                {/* Grid */}
                {products.data.length > 0 ? (
                    <>
                        <div className="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                            {products.data.map((product, index) => (
                                <ProductCard key={product.id} product={product} eager={index < 4} />
                            ))}
                        </div>
                        <div className="pt-4">
                            <Pagination data={products} />
                        </div>
                    </>
                ) : (
                    <div className="text-center py-20 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900">
                        <p className="text-gray-600 dark:text-gray-400 mb-4">
                            No products match your filters.
                        </p>
                        <button
                            type="button"
                            onClick={resetFilters}
                            className="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700"
                        >
                            Clear filters
                        </button>
                    </div>
                )}
            </div>
        </StorefrontLayout>
    );
}
