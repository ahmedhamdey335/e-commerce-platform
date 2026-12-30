import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { formatCents } from '@/lib/format';
import { routes } from '@/lib/routes';
import type { Address, CartItem, CartTotals } from '@/types';

interface CheckoutIndexProps {
    cartItems: CartItem[];
    totals: CartTotals;
    addresses: Address[];
}

export default function CheckoutIndex({ cartItems, totals, addresses }: CheckoutIndexProps) {
    const [useNewAddress, setUseNewAddress] = useState(addresses.length === 0);

    const form = useForm({
        address_id: addresses.length > 0 ? String(addresses[0].id) : '',
        address_title: '',
        new_address: '',
        city: '',
        postal_code: '',
        country: '',
        save_address: false,
    });

    const selectSaved = (addressId: string) => {
        setUseNewAddress(false);
        form.setData('address_id', addressId);
    };

    const selectNew = () => {
        setUseNewAddress(true);
        form.setData('address_id', '');
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(routes.checkout.store);
    };

    return (
        <StorefrontLayout>
            <Head title="Checkout" />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white mb-6">
                    Checkout
                </h1>

                <form onSubmit={submit} className="lg:grid lg:grid-cols-12 lg:gap-8 items-start">
                    <div className="lg:col-span-7 space-y-6">
                        <section className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                            <h2 className="text-lg font-bold text-gray-900 dark:text-white">
                                Shipping Address
                            </h2>

                            {addresses.length > 0 && (
                                <div className="space-y-2.5">
                                    {addresses.map((addr) => {
                                        const selected = !useNewAddress && form.data.address_id === String(addr.id);
                                        return (
                                            <label
                                                key={addr.id}
                                                className={`flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition-colors ${
                                                    selected
                                                        ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30 dark:border-indigo-400'
                                                        : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800/50'
                                                }`}
                                            >
                                                <input
                                                    type="radio"
                                                    name="address_choice"
                                                    checked={selected}
                                                    onChange={() => selectSaved(String(addr.id))}
                                                    className="mt-1"
                                                />
                                                <div className="text-sm">
                                                    <p className="font-semibold text-gray-900 dark:text-white">
                                                        {addr.title}
                                                    </p>
                                                    <p className="text-gray-600 dark:text-gray-400">
                                                        {addr.address}, {addr.city}
                                                        {addr.postal_code ? `, ${addr.postal_code}` : ''},{' '}
                                                        {addr.country}
                                                    </p>
                                                </div>
                                            </label>
                                        );
                                    })}

                                    <label
                                        className={`flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors ${
                                            useNewAddress
                                                ? 'border-indigo-600 bg-indigo-50/50 dark:bg-indigo-950/30 dark:border-indigo-400'
                                                : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800/50'
                                        }`}
                                    >
                                        <input
                                            type="radio"
                                            name="address_choice"
                                            checked={useNewAddress}
                                            onChange={selectNew}
                                        />
                                        <span className="text-sm font-semibold text-gray-900 dark:text-white">
                                            Ship to a new address
                                        </span>
                                    </label>
                                </div>
                            )}

                            {useNewAddress && (
                                <div className="space-y-4 pt-2">
                                    <div>
                                        <label htmlFor="address_title" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Address Label (Optional)
                                        </label>
                                        <input
                                            id="address_title"
                                            type="text"
                                            value={form.data.address_title}
                                            onChange={(e) => form.setData('address_title', e.target.value)}
                                            placeholder="Home, Office, etc."
                                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="new_address" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Street Address
                                        </label>
                                        <input
                                            id="new_address"
                                            type="text"
                                            value={form.data.new_address}
                                            onChange={(e) => form.setData('new_address', e.target.value)}
                                            required={useNewAddress}
                                            autoComplete="street-address"
                                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                        />
                                        {form.errors.new_address && (
                                            <p className="mt-1 text-xs text-rose-600">{form.errors.new_address}</p>
                                        )}
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label htmlFor="city" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                City
                                            </label>
                                            <input
                                                id="city"
                                                type="text"
                                                value={form.data.city}
                                                onChange={(e) => form.setData('city', e.target.value)}
                                                required={useNewAddress}
                                                autoComplete="address-level2"
                                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                            />
                                            {form.errors.city && (
                                                <p className="mt-1 text-xs text-rose-600">{form.errors.city}</p>
                                            )}
                                        </div>
                                        <div>
                                            <label htmlFor="postal_code" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                                Postal Code
                                            </label>
                                            <input
                                                id="postal_code"
                                                type="text"
                                                value={form.data.postal_code}
                                                onChange={(e) => form.setData('postal_code', e.target.value)}
                                                autoComplete="postal-code"
                                                className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label htmlFor="country" className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Country
                                        </label>
                                        <input
                                            id="country"
                                            type="text"
                                            value={form.data.country}
                                            onChange={(e) => form.setData('country', e.target.value)}
                                            required={useNewAddress}
                                            autoComplete="country-name"
                                            className="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                        />
                                        {form.errors.country && (
                                            <p className="mt-1 text-xs text-rose-600">{form.errors.country}</p>
                                        )}
                                    </div>
                                    <label className="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                        <input
                                            type="checkbox"
                                            checked={form.data.save_address}
                                            onChange={(e) => form.setData('save_address', e.target.checked)}
                                            className="w-4 h-4 rounded"
                                        />
                                        Save this address to my account
                                    </label>
                                </div>
                            )}
                        </section>

                        <section className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm">
                            <h2 className="text-lg font-bold text-gray-900 dark:text-white mb-2">
                                Payment Method
                            </h2>
                            <div className="rounded-xl border border-indigo-200 dark:border-indigo-800 bg-indigo-50/60 dark:bg-indigo-950/30 p-4 text-sm">
                                <p className="font-semibold text-gray-900 dark:text-white">
                                    Cash on Delivery (COD)
                                </p>
                                <p className="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                    Pay when your order arrives. Inventory is reserved immediately with row-level lock protection.
                                </p>
                            </div>
                        </section>
                    </div>

                    <aside className="mt-8 lg:mt-0 lg:col-span-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                        <h2 className="text-lg font-bold text-gray-900 dark:text-white">Order Summary</h2>

                        <ul className="divide-y divide-gray-100 dark:divide-gray-800">
                            {cartItems.map((item) => (
                                <li key={item.id} className="py-3 flex justify-between gap-3 text-sm">
                                    <div className="min-w-0">
                                        <p className="font-medium text-gray-900 dark:text-white truncate">
                                            {item.product.name}
                                        </p>
                                        <p className="text-xs text-gray-500 dark:text-gray-400">
                                            Qty {item.quantity} &times; {item.product.formatted_price}
                                        </p>
                                    </div>
                                    <span className="font-semibold text-gray-900 dark:text-white shrink-0">
                                        {formatCents(item.product.price * item.quantity)}
                                    </span>
                                </li>
                            ))}
                        </ul>

                        <dl className="space-y-2 text-sm border-t border-gray-200 dark:border-gray-800 pt-4">
                            <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                <dt>Subtotal</dt>
                                <dd>{formatCents(totals.subtotal_cents)}</dd>
                            </div>
                            <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                <dt>Shipping</dt>
                                <dd>{totals.shipping_cents === 0 ? 'Free' : formatCents(totals.shipping_cents)}</dd>
                            </div>
                            <div className="flex justify-between text-gray-600 dark:text-gray-400">
                                <dt>Tax (10%)</dt>
                                <dd>{formatCents(totals.tax_cents)}</dd>
                            </div>
                            <div className="flex justify-between text-base font-extrabold text-gray-900 dark:text-white border-t border-gray-200 dark:border-gray-800 pt-3">
                                <dt>Total</dt>
                                <dd>{formatCents(totals.total_cents)}</dd>
                            </div>
                        </dl>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-lg shadow-indigo-500/20 transition-colors disabled:opacity-60"
                        >
                            {form.processing ? 'Placing Order...' : `Place Order (${formatCents(totals.total_cents)})`}
                        </button>

                        <Link
                            href={routes.cart.index}
                            className="block text-center text-xs font-semibold text-gray-600 dark:text-gray-400 hover:underline"
                        >
                            &larr; Return to cart
                        </Link>
                    </aside>
                </form>
            </div>
        </StorefrontLayout>
    );
}
