import { Head, Link, router, useForm } from '@inertiajs/react';
import { Pencil, Trash2 } from 'lucide-react';
import { type FormEvent, useState } from 'react';
import { useConfirm } from '@/components/ConfirmDialog';
import { Pagination } from '@/components/Pagination';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { routes } from '@/lib/routes';
import type { Category, Paginated } from '@/types';

export default function AdminCategoriesIndex({
    categories,
    search: initialSearch,
}: {
    categories: Paginated<Category>;
    search: string;
}) {
    const confirm = useConfirm();
    const [search, setSearch] = useState(initialSearch);
    const createForm = useForm({ name: '', description: '' });

    const submitCreate = (e: FormEvent) => {
        e.preventDefault();
        createForm.post(routes.admin.categories.store, {
            onSuccess: () => createForm.reset(),
        });
    };

    const submitSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            routes.admin.categories.index,
            { search: search.trim() || undefined },
            { preserveState: true },
        );
    };

    const handleDelete = async (category: Category) => {
        const ok = await confirm({
            title: 'Delete category',
            message: `Delete "${category.name}"? Products will remain in the catalog.`,
            confirmLabel: 'Delete',
        });
        if (ok) {
            router.delete(routes.admin.categories.destroy(category.id), { preserveScroll: true });
        }
    };

    return (
        <AdminLayout title="Categories">
            <Head title="Admin - Categories" />

            <div className="grid lg:grid-cols-12 gap-6 items-start">
                <section className="lg:col-span-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
                    <h2 className="text-base font-bold text-gray-900 dark:text-white mb-4">Add Category</h2>
                    <form onSubmit={submitCreate} className="space-y-4">
                        <div>
                            <label htmlFor="cat-name" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Name
                            </label>
                            <input
                                id="cat-name"
                                type="text"
                                value={createForm.data.name}
                                onChange={(e) => createForm.setData('name', e.target.value)}
                                required
                                className="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                            />
                            {createForm.errors.name && (
                                <p className="mt-1 text-xs text-rose-600">{createForm.errors.name}</p>
                            )}
                        </div>
                        <div>
                            <label htmlFor="cat-desc" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Description
                            </label>
                            <textarea
                                id="cat-desc"
                                rows={3}
                                value={createForm.data.description}
                                onChange={(e) => createForm.setData('description', e.target.value)}
                                className="w-full px-3.5 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                            />
                        </div>
                        <button
                            type="submit"
                            disabled={createForm.processing}
                            className="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold disabled:opacity-60"
                        >
                            Create Category
                        </button>
                    </form>
                </section>

                <div className="lg:col-span-8 space-y-4">
                    <form onSubmit={submitSearch} className="flex gap-2">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search categories..."
                            aria-label="Search categories"
                            className="flex-1 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm text-gray-900 dark:text-white"
                        />
                        <button
                            type="submit"
                            className="px-4 py-2 rounded-xl bg-gray-900 dark:bg-gray-700 text-white text-sm font-semibold"
                        >
                            Search
                        </button>
                    </form>

                    <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
                        <div className="table-region" tabIndex={0} role="region" aria-label="Categories table">
                            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                                <thead className="bg-gray-50 dark:bg-gray-800/60">
                                    <tr>
                                        <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                                        <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Slug</th>
                                        <th scope="col" className="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Products</th>
                                        <th scope="col" className="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-200 dark:divide-gray-800">
                                    {categories.data.map((cat) => (
                                        <tr key={cat.id}>
                                            <th scope="row" className="px-6 py-4 text-left font-medium text-gray-900 dark:text-white">
                                                {cat.name}
                                            </th>
                                            <td className="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">
                                                {cat.slug}
                                            </td>
                                            <td className="px-6 py-4">{cat.products_count ?? 0}</td>
                                            <td className="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                                <Link
                                                    href={routes.admin.categories.edit(cat.id)}
                                                    className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300"
                                                >
                                                    <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                                                    Edit
                                                </Link>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(cat)}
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
                            <Pagination data={categories} />
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
