import { Head, Link } from '@inertiajs/react';
import { CheckCircle2 } from 'lucide-react';
import { StorefrontLayout } from '@/Layouts/StorefrontLayout';
import { routes } from '@/lib/routes';

export default function CheckoutSuccess({ orderId }: { orderId: number }) {
    return (
        <StorefrontLayout>
            <Head title="Order Confirmed" />

            <div className="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-8 sm:p-10 text-center shadow-sm">
                    <div className="w-16 h-16 mx-auto rounded-full bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-6">
                        <CheckCircle2 className="w-9 h-9" aria-hidden="true" />
                    </div>
                    <h1 className="text-3xl font-extrabold text-gray-900 dark:text-white">
                        Order Confirmed!
                    </h1>
                    <p className="mt-3 text-sm text-gray-600 dark:text-gray-400">
                        Thank you for shopping with us. Your order{' '}
                        <span className="font-semibold text-gray-900 dark:text-white">#{orderId}</span> has been
                        received and stock has been reserved.
                    </p>

                    <div className="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                        <Link
                            href={routes.orders.show(orderId)}
                            className="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors"
                        >
                            View Order #{orderId}
                        </Link>
                        <Link
                            href={routes.products.index()}
                            className="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        >
                            Continue Shopping
                        </Link>
                    </div>
                </div>
            </div>
        </StorefrontLayout>
    );
}
