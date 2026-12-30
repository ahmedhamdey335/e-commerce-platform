import { Head, Link, router } from '@inertiajs/react';
import { Pencil, Plus, Trash2 } from 'lucide-react';
import { type FormEvent, useState } from 'react';
import { useConfirm } from '@/components/ConfirmDialog';
import { Pagination } from '@/components/Pagination';
import { SellerLayout } from '@/Layouts/SellerLayout';
import { routes } from '@/lib/routes';
import type { Paginated, Product } from '@/types';

interface SellerProductsProps {
    products: Paginated<Product>;
    filters: { search: string; stock: string };
}

export default function SellerProductsIndex({ products, filters }: SellerProductsProps) {
    const confirm = useConfirm();
    const [search, setSearch] = useState(filters.search);
    const [stock, setStock] = useState(filters.stock);

    const submitFilter = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.seller.products.index,
            { search: search.trim() || undefined, stock: stock || undefined },
            { preserveState: true },
        );
    };

    const handleDelete = async (product: Product) => {
        const ok = await confirm({
            title: 'Delete product',
            message: `Delete "${product.name}"? Products linked to existing orders cannot be deleted.`,
            confirmLabel: 'Delete',
        });
        if (ok) {
            router.delete(routes.seller.products.destroy(product.id), { preserveScroll: true });
        }
    };

    return (
        <SellerLayout title="My Products">
            <Head title="My Products" />

            <div className="space-y-6">
                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form onSubmit={submitFilter} className="flex flex-wrap gap-2 flex-1">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search your products..."
                            aria-label="Search products"
                            className="px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white flex-1 min-w-48"
                        />
                        <select
                            value={stock}
                            onChange={(e) => setStock(e.target.value)}
                            aria-label="Filter by stock status"
                            className="px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        >
                            <option value="">All Stock</option>
                            <option value="in">In Stock</option>
                            <option value="low">Low Stock (&le;5)</option>
                            <option value="out">Out of Stock</option>
                        </select>
                        <button
                            type="submit"
                            className="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-semibold"
                        >
                            Filter
                        </button>
                    </form>

                    <Link
                        href={routes.seller.products.create}
                        className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition-colors shrink-0"
                    >
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        Add Product
                    </Link>
                </div>

                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
                    {products.data.length === 0 ? (
                        <div className="p-12 text-center text-sm text-gray-500 dark:text-gray-400">
                            No products found. Add your first listing to start selling!
                        </div>
                    ) : (
                        <>
                            <div className="table-region" tabIndex={0} role="region" aria-label="Seller products table">
                                <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                                    <thead className="bg-gray-50 dark:bg-gray-800/60">
                                        <tr>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Categories</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                                            <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stock</th>
                                            <th scope="col" className="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-200 dark:divide-gray-800">
                                        {products.data.map((product) => (
                                            <tr key={product.id}>
                                                <th scope="row" className="px-6 py-4 text-left font-medium text-gray-900 dark:text-white">
                                                    <div className="flex items-center gap-3">
                                                        {product.image_url && (
                                                            <img
                                                                src={product.image_url}
                                                                alt=""
                                                                width={40}
                                                                height={40}
                                                                className="w-10 h-10 rounded-lg object-cover shrink-0"
                                                            />
                                                        )}
                                                        <span className="truncate max-w-xs">{product.name}</span>
                                                    </div>
                                                </th>
                                                <td className="px-6 py-4 text-xs text-gray-600 dark:text-gray-400">
                                                    {(product.categories ?? []).map((c) => c.name).join(', ') || '—'}
                                                </td>
                                                <td className="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                                    {product.formatted_price}
                                                </td>
                                                <td className="px-6 py-4">
                                                    <span
                                                        className={`px-2.5 py-0.5 rounded-full text-xs font-semibold ${
                                                            product.stock <= 0
                                                                ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300'
                                                                : product.stock <= 5
                                                                  ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'
                                                                  : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300'
                                                        }`}
                                                    >
                                                        {product.stock}
                                                    </span>
                                                </td>
                                                <td className="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                                    <Link
                                                        href={routes.seller.products.edit(product.id)}
                                                        className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                                    >
                                                        <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                                                        Edit
                                                    </Link>
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDelete(product)}
                                                        className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-xs font-semibold text-rose-700 dark:text-rose-300 hover:bg-rose-100"
                                                    >
                                                        <Trash2 className="w-3.5 h-3.5" aria-hidden="true" />
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            <div className="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
                                <Pagination data={products} />
                            </div>
                        </>
                    )}
                </div>
            </div>
        </SellerLayout>
    );
}
