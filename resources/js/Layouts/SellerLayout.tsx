import { Link, router, usePage } from '@inertiajs/react';
import {
    ExternalLink,
    Home,
    LogOut,
    Menu,
    Package,
    Plus,
    ShoppingBag,
    UserCog,
} from 'lucide-react';
import { type ReactNode, useEffect, useState } from 'react';
import { FlashMessages } from '@/components/FlashMessages';
import { ThemeToggle } from '@/components/ThemeToggle';
import { routes } from '@/lib/routes';
import type { SharedPageProps } from '@/types';

export function SellerLayout({ title, children }: { title: string; children: ReactNode }) {
    const { auth } = usePage<SharedPageProps>().props;
    const currentUrl = usePage().url;
    const user = auth.user;
    const [sidebarOpen, setSidebarOpen] = useState(false);

    useEffect(() => {
        if (!sidebarOpen) return;
        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setSidebarOpen(false);
        };
        document.addEventListener('keydown', onKey);
        return () => document.removeEventListener('keydown', onKey);
    }, [sidebarOpen]);

    const navItems = [
        { label: 'Dashboard', href: routes.seller.dashboard, icon: Home, active: currentUrl.startsWith('/seller/dashboard') },
        { label: 'My Products', href: routes.seller.products.index, icon: Package, active: currentUrl.startsWith('/seller/products') },
        { label: 'Order Fulfillment', href: routes.seller.orders(), icon: ShoppingBag, active: currentUrl.startsWith('/seller/orders') },
        { label: 'Account Settings', href: routes.account.profile, icon: UserCog, active: currentUrl.startsWith('/account/profile') },
    ];

    return (
        <div className="min-h-screen flex bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
            <a href="#main-content" className="skip-link">
                Skip to main content
            </a>

            {sidebarOpen && (
                <div
                    className="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 lg:hidden"
                    aria-hidden="true"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            <aside
                id="dashboard-sidebar"
                className={`w-64 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex flex-col fixed inset-y-0 left-0 z-40 transform transition-transform duration-200 lg:translate-x-0 ${
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                }`}
            >
                <div className="h-16 flex items-center px-6 border-b border-gray-200 dark:border-gray-800">
                    <Link href={routes.seller.dashboard} className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-lg bg-teal-600 flex items-center justify-center text-white font-bold">
                            S
                        </div>
                        <span className="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                            SellerHub
                        </span>
                    </Link>
                </div>

                <nav aria-label="Seller Navigation" className="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                    {navItems.map((item) => {
                        const Icon = item.icon;
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                onClick={() => setSidebarOpen(false)}
                                aria-current={item.active ? 'page' : undefined}
                                className={`flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-colors ${
                                    item.active
                                        ? 'text-teal-700 bg-teal-50 dark:bg-teal-500/15 dark:text-teal-300 border-l-4 border-teal-600'
                                        : 'text-gray-700 hover:text-teal-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800'
                                }`}
                            >
                                <Icon className="w-5 h-5 mr-3" aria-hidden="true" />
                                {item.label}
                            </Link>
                        );
                    })}

                    <div className="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800 space-y-1">
                        <Link
                            href={routes.seller.products.create}
                            onClick={() => setSidebarOpen(false)}
                            className="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl text-white bg-teal-600 hover:bg-teal-700 transition-colors"
                        >
                            <Plus className="w-5 h-5 mr-2" aria-hidden="true" />
                            Add New Product
                        </Link>
                        {user && (
                            <Link
                                href={routes.products.index({ seller: user.id })}
                                onClick={() => setSidebarOpen(false)}
                                className="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl text-gray-600 hover:text-teal-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800 transition-colors"
                            >
                                <ExternalLink className="w-5 h-5 mr-3" aria-hidden="true" />
                                My Storefront
                            </Link>
                        )}
                    </div>
                </nav>

                <div className="p-4 border-t border-gray-200 dark:border-gray-800">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-teal-100 dark:bg-teal-900/50 flex items-center justify-center text-teal-700 dark:text-teal-300 font-bold">
                            {user?.name?.charAt(0).toUpperCase() ?? 'S'}
                        </div>
                        <div className="flex-1 min-w-0">
                            <p className="text-sm font-medium text-gray-900 dark:text-white truncate">
                                {user?.name ?? 'Seller'}
                            </p>
                            <p className="text-xs text-gray-500 dark:text-gray-400 truncate">
                                {user?.email ?? ''}
                            </p>
                        </div>
                        <button
                            type="button"
                            onClick={() => router.post(routes.auth.logout)}
                            aria-label="Log out"
                            className="p-2 rounded-lg text-gray-500 hover:text-rose-600 hover:bg-rose-50 dark:text-gray-400 dark:hover:bg-rose-950/40 transition-colors"
                        >
                            <LogOut className="w-5 h-5" aria-hidden="true" />
                        </button>
                    </div>
                </div>
            </aside>

            <div className="flex-1 lg:ml-64 flex flex-col min-h-screen min-w-0">
                <header className="h-16 bg-white/85 dark:bg-gray-900/85 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
                    <div className="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            aria-controls="dashboard-sidebar"
                            aria-expanded={sidebarOpen}
                            aria-label="Open navigation menu"
                            className="lg:hidden p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            <Menu className="w-6 h-6" aria-hidden="true" />
                        </button>
                        <h1 className="text-xl font-bold text-gray-900 dark:text-white truncate">{title}</h1>
                    </div>
                    <ThemeToggle />
                </header>

                <main id="main-content" tabIndex={-1} className="p-4 sm:p-6 flex-1 focus:outline-none">
                    <FlashMessages />
                    {children}
                </main>
            </div>
        </div>
    );
}
