import { Link, usePage } from '@inertiajs/react';
import { routes } from '@/lib/routes';
import type { SharedPageProps } from '@/types';

export function Footer() {
    const { appName } = usePage<SharedPageProps>().props;
    const year = new Date().getFullYear();

    return (
        <footer className="bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 mt-16">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div className="md:col-span-2 space-y-3">
                        <Link href={routes.home()} className="inline-flex items-center gap-2">
                            <div
                                className="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold"
                                aria-hidden="true"
                            >
                                C
                            </div>
                            <span className="text-base font-bold text-gray-900 dark:text-white">
                                {appName}
                            </span>
                        </Link>
                        <p className="text-sm text-gray-600 dark:text-gray-400 max-w-md">
                            A multi-vendor e-commerce platform connecting shoppers with verified independent sellers,
                            backed by real-time inventory protection and transparent order tracking.
                        </p>
                    </div>
                    <div>
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-white mb-3">
                            Shop
                        </h2>
                        <ul className="space-y-2 text-sm">
                            <li>
                                <Link
                                    href={routes.home()}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    Home
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href={routes.products.index()}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    All Products
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href={routes.products.index({ in_stock: 1 })}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    In Stock Now
                                </Link>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-white mb-3">
                            Portals
                        </h2>
                        <ul className="space-y-2 text-sm">
                            <li>
                                <Link
                                    href={routes.auth.login}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    Customer Sign In
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href={routes.auth.sellerLogin}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    Seller Portal
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href={routes.auth.adminLogin}
                                    className="text-gray-600 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors"
                                >
                                    Admin Control Room
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
                <div className="mt-8 pt-8 border-t border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-xs text-gray-500 dark:text-gray-400">
                    <p>&copy; {year} {appName}. All rights reserved.</p>
                    <p>Free shipping on orders $100+ &bull; Transactional stock protection</p>
                </div>
            </div>
        </footer>
    );
}
