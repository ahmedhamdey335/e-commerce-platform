import { Head, Link, router, usePage } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { SellerLayout } from '@/Layouts/SellerLayout';
import { routes } from '@/lib/routes';
import type { Category, Product } from '@/types';

interface SellerProductFormProps {
    product: (Product & { category_ids: number[] }) | null;
    categories: Category[];
}

export default function SellerProductForm({ product, categories }: SellerProductFormProps) {
    const errors = usePage().props.errors as Record<string, string>;
    const isEdit = product !== null;

    const [name, setName] = useState(product?.name ?? '');
    const [description, setDescription] = useState(product?.description ?? '');
    const [price, setPrice] = useState(product ? String((product.price / 100).toFixed(2)) : '');
    const [stock, setStock] = useState(product ? String(product.stock) : '10');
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
            categories: selectedCategories,
            ...(image ? { image } : {}),
        };

        if (isEdit) {
            router.post(
                routes.seller.products.update(product.id),
                { _method: 'put', ...payload },
                { forceFormData: true, onFinish: () => setProcessing(false) },
            );
        } else {
            router.post(routes.seller.products.store, payload, {
                forceFormData: true,
                onFinish: () => setProcessing(false),
            });
        }
    };

    return (
        <SellerLayout title={isEdit ? 'Edit Product' : 'Add Product'}>
            <Head title={isEdit ? `Edit ${product.name}` : 'Add Product'} />

            <div className="max-w-2xl">
                <form
                    onSubmit={submit}
                    className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-5"
                >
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
                            className="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition-colors disabled:opacity-60"
                        >
                            {processing ? 'Saving...' : isEdit ? 'Update Product' : 'Create Product'}
                        </button>
                        <Link
                            href={routes.seller.products.index}
                            className="px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </SellerLayout>
    );
}
