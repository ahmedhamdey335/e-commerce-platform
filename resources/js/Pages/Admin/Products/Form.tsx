import { Head, Link, router, usePage } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { AdminLayout } from '@/Layouts/AdminLayout';
import { routes } from '@/lib/routes';
import type { Category, Product, User } from '@/types';

interface AdminProductFormProps {
    product: (Product & { category_ids: number[] }) | null;
    categories: Category[];
    sellers: Pick<User, 'id' | 'name' | 'role'>[];
}

export default function AdminProductForm({ product, categories, sellers }: AdminProductFormProps) {
    const errors = usePage().props.errors as Record<string, string>;
    const isEdit = product !== null;

    const [name, setName] = useState(product?.name ?? '');
    const [description, setDescription] = useState(product?.description ?? '');
    const [price, setPrice] = useState(product ? String((product.price / 100).toFixed(2)) : '');
    const [stock, setStock] = useState(product ? String(product.stock) : '10');
    const [userId, setUserId] = useState(
        product?.user_id ? String(product.user_id) : sellers[0] ? String(sellers[0].id) : '',
    );
    const [selectedCategories, setSelectedCategories] = useState<number[]>(product?.category_ids ?? []);
    const [image, setImage] = useState<File | null>(null);
    const [processing, setProcessing] = useState(false);

    const toggleCategory = (id: number) => {
        setSelectedCategories((prev) =>
            prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id],
        );
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        setProcessing(true);

        const payload = {
            name,
            description,
            price,
            stock,
            user_id: userId,
            categories: selectedCategories,
            ...(image ? { image } : {}),
        };

        if (isEdit) {
            router.post(
                routes.admin.products.update(product.id),
                { _method: 'put', ...payload },
                { forceFormData: true, onFinish: () => setProcessing(false) },
            );
        } else {
            router.post(routes.admin.products.store, payload, {
                forceFormData: true,
                onFinish: () => setProcessing(false),
            });
        }
    };

    return (
        <AdminLayout title={isEdit ? 'Edit Product' : 'Add Product'}>
            <Head title={isEdit ? `Edit ${product.name}` : 'Add Product'} />

            <div className="max-w-2xl">
                <form
                    onSubmit={submit}
                    className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-5"
                >
                    <div>
                        <label htmlFor="user_id" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Owner (Seller / Admin)
                        </label>
                        <select
                            id="user_id"
                            value={userId}
                            onChange={(e) => setUserId(e.target.value)}
                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        >
                            {sellers.map((s) => (
                                <option key={s.id} value={String(s.id)}>
                                    {s.name} ({s.role})
                                </option>
                            ))}
                        </select>
                        {errors.user_id && <p className="mt-1 text-xs text-rose-600">{errors.user_id}</p>}
                    </div>

                    <div>
                        <label htmlFor="name" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Product Name
                        </label>
                        <input
                            id="name"
                            type="text"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            required
                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        />
                        {errors.name && <p className="mt-1 text-xs text-rose-600">{errors.name}</p>}
                    </div>

                    <div>
                        <label htmlFor="description" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Description
                        </label>
                        <textarea
                            id="description"
                            rows={4}
                            value={description}
                            onChange={(e) => setDescription(e.target.value)}
                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        />
                        {errors.description && <p className="mt-1 text-xs text-rose-600">{errors.description}</p>}
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label htmlFor="price" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Price (USD)
                            </label>
                            <input
                                id="price"
                                type="number"
                                step="0.01"
                                min="0.01"
                                value={price}
                                onChange={(e) => setPrice(e.target.value)}
                                required
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {errors.price && <p className="mt-1 text-xs text-rose-600">{errors.price}</p>}
                        </div>
                        <div>
                            <label htmlFor="stock" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Stock Quantity
                            </label>
                            <input
                                id="stock"
                                type="number"
                                min="0"
                                step="1"
                                value={stock}
                                onChange={(e) => setStock(e.target.value)}
                                required
                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            />
                            {errors.stock && <p className="mt-1 text-xs text-rose-600">{errors.stock}</p>}
                        </div>
                    </div>

                    <fieldset>
                        <legend className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Categories
                        </legend>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            {categories.map((cat) => (
                                <label
                                    key={cat.id}
                                    className="flex items-center gap-2 p-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-sm cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800"
                                >
                                    <input
                                        type="checkbox"
                                        checked={selectedCategories.includes(cat.id)}
                                        onChange={() => toggleCategory(cat.id)}
                                    />
                                    <span className="text-gray-800 dark:text-gray-200">{cat.name}</span>
                                </label>
                            ))}
                        </div>
                        {errors.categories && <p className="mt-1 text-xs text-rose-600">{errors.categories}</p>}
                    </fieldset>

                    <div>
                        <label htmlFor="image" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Product Image (JPEG, PNG, GIF, WebP &bull; max 2MB)
                        </label>
                        {product?.image_url && !image && (
                            <img
                                src={product.image_url}
                                alt={product.name}
                                width={160}
                                height={120}
                                className="mb-3 rounded-xl object-cover border border-gray-200 dark:border-gray-700"
                            />
                        )}
                        <input
                            id="image"
                            type="file"
                            accept="image/jpeg,image/png,image/gif,image/webp"
                            onChange={(e) => setImage(e.target.files?.[0] ?? null)}
                            className="w-full text-sm text-gray-700 dark:text-gray-300"
                        />
                        {errors.image && <p className="mt-1 text-xs text-rose-600">{errors.image}</p>}
                    </div>

                    <div className="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            disabled={processing}
                            className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold disabled:opacity-60"
                        >
                            {processing ? 'Saving...' : isEdit ? 'Update Product' : 'Create Product'}
                        </button>
                        <Link
                            href={routes.admin.products.index}
                            className="px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-semibold text-gray-700 dark:text-gray-300"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
