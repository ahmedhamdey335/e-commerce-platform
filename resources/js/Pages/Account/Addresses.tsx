import { Head, router, useForm } from '@inertiajs/react';
import { MapPin, Pencil, Trash2 } from 'lucide-react';
import { type FormEvent, useState } from 'react';
import { useConfirm } from '@/components/ConfirmDialog';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';
import type { Address } from '@/types';

function AddressEditForm({ address, onCancel }: { address: Address; onCancel: () => void }) {
    const form = useForm({
        title: address.title,
        address: address.address,
        city: address.city,
        postal_code: address.postal_code ?? '',
        country: address.country,
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.put(routes.account.addressUpdate(address.id), {
            onSuccess: () => onCancel(),
        });
    };

    return (
        <form onSubmit={submit} className="mt-4 pt-4 border-t border-gray-200 dark:border-gray-800 space-y-3">
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label className="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Label</label>
                    <input
                        type="text"
                        value={form.data.title}
                        onChange={(e) => form.setData('title', e.target.value)}
                        required
                        className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                    />
                    {form.errors.title && <p className="mt-1 text-xs text-rose-600">{form.errors.title}</p>}
                </div>
                <div>
                    <label className="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                    <input
                        type="text"
                        value={form.data.country}
                        onChange={(e) => form.setData('country', e.target.value)}
                        required
                        autoComplete="country-name"
                        className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                    />
                    {form.errors.country && <p className="mt-1 text-xs text-rose-600">{form.errors.country}</p>}
                </div>
            </div>
            <div>
                <label className="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Street Address</label>
                <input
                    type="text"
                    value={form.data.address}
                    onChange={(e) => form.setData('address', e.target.value)}
                    required
                    autoComplete="street-address"
                    className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                />
                {form.errors.address && <p className="mt-1 text-xs text-rose-600">{form.errors.address}</p>}
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label className="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">City</label>
                    <input
                        type="text"
                        value={form.data.city}
                        onChange={(e) => form.setData('city', e.target.value)}
                        required
                        autoComplete="address-level2"
                        className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                    />
                    {form.errors.city && <p className="mt-1 text-xs text-rose-600">{form.errors.city}</p>}
                </div>
                <div>
                    <label className="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Postal Code</label>
                    <input
                        type="text"
                        value={form.data.postal_code}
                        onChange={(e) => form.setData('postal_code', e.target.value)}
                        autoComplete="postal-code"
                        className="w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white"
                    />
                </div>
            </div>
            <div className="flex gap-2 pt-1">
                <button
                    type="submit"
                    disabled={form.processing}
                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold"
                >
                    Save Changes
                </button>
                <button
                    type="button"
                    onClick={onCancel}
                    className="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300"
                >
                    Cancel
                </button>
            </div>
        </form>
    );
}

export default function Addresses({ addresses }: { addresses: Address[] }) {
    const confirm = useConfirm();
    const [editingId, setEditingId] = useState<number | null>(null);

    const createForm = useForm({
        title: '',
        address: '',
        city: '',
        postal_code: '',
        country: '',
    });

    const submitCreate = (e: FormEvent) => {
        e.preventDefault();
        createForm.post(routes.account.addresses, {
            onSuccess: () => createForm.reset(),
        });
    };

    const handleDelete = async (address: Address) => {
        const ok = await confirm({
            title: 'Delete shipping address',
            message: `Remove "${address.title}" from your saved addresses?`,
            confirmLabel: 'Delete',
        });
        if (ok) {
            router.delete(routes.account.addressDestroy(address.id), { preserveScroll: true });
        }
    };

    return (
        <StorefrontLayout>
            <Head title="Saved Addresses" />
            <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
                <div>
                    <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white">Saved Addresses</h1>
                    <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Manage your shipping destinations for faster checkout.
                    </p>
                </div>

                <div className="grid lg:grid-cols-12 gap-8 items-start">
                    <div className="lg:col-span-7 space-y-4">
                        {addresses.length === 0 ? (
                            <div className="bg-white dark:bg-gray-900 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-10 text-center">
                                <MapPin className="w-10 h-10 mx-auto text-gray-400 mb-3" aria-hidden="true" />
                                <p className="text-sm text-gray-600 dark:text-gray-400">
                                    No saved addresses yet. Add your first shipping address.
                                </p>
                            </div>
                        ) : (
                            addresses.map((address) => (
                                <article
                                    key={address.id}
                                    className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm"
                                >
                                    <div className="flex items-start justify-between gap-4">
                                        <div>
                                            <h2 className="text-base font-bold text-gray-900 dark:text-white">
                                                {address.title}
                                            </h2>
                                            <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                                {address.address}
                                            </p>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                {address.city}
                                                {address.postal_code ? `, ${address.postal_code}` : ''}, {address.country}
                                            </p>
                                        </div>
                                        <div className="flex items-center gap-2 shrink-0">
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setEditingId(editingId === address.id ? null : address.id)
                                                }
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => handleDelete(address)}
                                                className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-xs font-semibold text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/50"
                                            >
                                                <Trash2 className="w-3.5 h-3.5" aria-hidden="true" />
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                    {editingId === address.id && (
                                        <AddressEditForm
                                            address={address}
                                            onCancel={() => setEditingId(null)}
                                        />
                                    )}
                                </article>
                            ))
                        )}
                    </div>

                    <section className="lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
                        <h2 className="text-lg font-bold text-gray-900 dark:text-white mb-4">Add New Address</h2>
                        <form onSubmit={submitCreate} className="space-y-4">
                            <div>
                                <label htmlFor="new-title" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Label (e.g. Home, Office)
                                </label>
                                <input
                                    id="new-title"
                                    type="text"
                                    value={createForm.data.title}
                                    onChange={(e) => createForm.setData('title', e.target.value)}
                                    required
                                    className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                />
                                {createForm.errors.title && <p className="mt-1 text-xs text-rose-600">{createForm.errors.title}</p>}
                            </div>
                            <div>
                                <label htmlFor="new-address" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Street Address
                                </label>
                                <input
                                    id="new-address"
                                    type="text"
                                    value={createForm.data.address}
                                    onChange={(e) => createForm.setData('address', e.target.value)}
                                    required
                                    autoComplete="street-address"
                                    className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                />
                                {createForm.errors.address && <p className="mt-1 text-xs text-rose-600">{createForm.errors.address}</p>}
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label htmlFor="new-city" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        City
                                    </label>
                                    <input
                                        id="new-city"
                                        type="text"
                                        value={createForm.data.city}
                                        onChange={(e) => createForm.setData('city', e.target.value)}
                                        required
                                        autoComplete="address-level2"
                                        className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                    />
                                    {createForm.errors.city && <p className="mt-1 text-xs text-rose-600">{createForm.errors.city}</p>}
                                </div>
                                <div>
                                    <label htmlFor="new-postal" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Postal Code
                                    </label>
                                    <input
                                        id="new-postal"
                                        type="text"
                                        value={createForm.data.postal_code}
                                        onChange={(e) => createForm.setData('postal_code', e.target.value)}
                                        autoComplete="postal-code"
                                        className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                    />
                                </div>
                            </div>
                            <div>
                                <label htmlFor="new-country" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Country
                                </label>
                                <input
                                    id="new-country"
                                    type="text"
                                    value={createForm.data.country}
                                    onChange={(e) => createForm.setData('country', e.target.value)}
                                    required
                                    autoComplete="country-name"
                                    className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                />
                                {createForm.errors.country && <p className="mt-1 text-xs text-rose-600">{createForm.errors.country}</p>}
                            </div>
                            <button
                                type="submit"
                                disabled={createForm.processing}
                                className="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors disabled:opacity-60"
                            >
                                {createForm.processing ? 'Saving...' : 'Save Address'}
                            </button>
                        </form>
                    </section>
                </div>
            </div>
        </StorefrontLayout>
    );
}
