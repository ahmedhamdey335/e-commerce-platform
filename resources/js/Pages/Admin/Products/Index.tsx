import { Head, Link, router } from '@inertiajs/react';
import { Pencil, Plus, Trash2 } from 'lucide-react';
import { type FormEvent, useState } from 'react';
import { useConfirm } from '@/components/ConfirmDialog';
import { Pagination } from '@/components/Pagination';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { routes } from '@/lib/routes';
import type { Category, Paginated, Product, User } from '@/types';

interface AdminProductsProps {
    products: Paginated<Product>;
    categories: Pick<Category, 'id' | 'name'>[];
    sellers: Pick<User, 'id' | 'name' | 'role'>[];
    filters: { search: string; category: string; seller: string };
}

export default function AdminProductsIndex({
    products,
    categories,
    sellers,
    filters,
}: AdminProductsProps) {
    const confirm = useConfirm();
    const [search, setSearch] = useState(filters.search);
    const [category, setCategory] = useState(filters.category);
    const [seller, setSeller] = useState(filters.seller);

    const submitFilter = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.admin.products.index,
            {
                search: search.trim() || undefined,
                category: category || undefined,
                seller: seller || undefined,
            },
            { preserveState: true },
        );
    };

    const handleDelete = async (product: Product) => {
        const ok = await confirm({
            title: 'Delete product',
            message: `Delete "${product.name}" from the platform?`,
            confirmLabel: 'Delete',
        });
        if (ok) {
            router.delete(routes.admin.products.destroy(product.id), { preserveScroll: true });
        }
    };

    return (
        <AdminLayout title="Products">
            <Head title="Admin - Products" />

            <div className="space-y-6">
                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <form onSubmit={submitFilter} className="flex flex-wrap gap-2 flex-1">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search products..."
                            aria-label="Search products"
                            className="px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white flex-1 min-w-44"
                        />
                        <select
                            value={category}
                            onChange={(e) => setCategory(e.target.value)}
                            aria-label="Filter by category"
                            className="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        >
                            <option value="">All Categories</option>
                            {categories.map((cat) => (
                                <option key={cat.id} value={String(cat.id)}>
                                    {cat.name}
                                </option>
                            ))}
                        </select>
                        <select
                            value={seller}
                            onChange={(e) => setSeller(e.target.value)}
                            aria-label="Filter by seller"
                            className="px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                        >
                            <option value="">All Sellers</option>
                            {sellers.map((s) => (
                                <option key={s.id} value={String(s.id)}>
                                    {s.name} ({s.role})
                                </option>
                            ))}
                        </select>
                        <button
                            type="submit"
                            className="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-semibold"
                        >
                            Filter
                        </button>
                    </form>

                    <Link
                        href={routes.admin.products.create}
                        className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shrink-0"
                    >
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        Add Product
                    </Link>
                </div>

                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
                    <div className="table-region" tabIndex={0} role="region" aria-label="Platform products table">
                        <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                            <thead className="bg-gray-50 dark:bg-gray-800/60">
                                <tr>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                                    <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Seller</th>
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
                                        <td className="px-6 py-4 text-gray-600 dark:text-gray-400">
                                            {product.seller?.name ?? '—'}
                                        </td>
                                        <td className="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                            {product.formatted_price}
                                        </td>
                                        <td className="px-6 py-4">{product.stock}</td>
                                        <td className="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                            <Link
                                                href={routes.admin.products.edit(product.id)}
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                                                Edit
                                            </Link>
                                            <button
                                                type="button"
                                                onClick={() => handleDelete(product)}
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-xs font-semibold text-rose-700 dark:text-rose-300"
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
                </div>
            </div>
        </AdminLayout>
    );
}
