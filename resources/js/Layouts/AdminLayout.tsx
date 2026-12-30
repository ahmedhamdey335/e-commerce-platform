import { Link, router, usePage } from '@inertiajs/react';
import {
    ExternalLink,
    Home,
    LogOut,
    Menu,
    Package,
    ShoppingBag,
    Tag,
    UserCog,
    Users,
} from 'lucide-react';
import { type ReactNode, useEffect, useState } from 'react';
import { FlashMessages } from '@/components/FlashMessages';
import { ThemeToggle } from '@/components/ThemeToggle';
import { routes } from '@/lib/routes';
import type { SharedPageProps } from '@/types';

export function AdminLayout({ title, children }: { title: string; children: ReactNode }) {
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
        { label: 'Dashboard', href: routes.admin.dashboard, icon: Home, active: currentUrl.startsWith('/admin/dashboard') },
        { label: 'Products', href: routes.admin.products.index, icon: Package, active: currentUrl.startsWith('/admin/products') },
        { label: 'Categories', href: routes.admin.categories.index, icon: Tag, active: currentUrl.startsWith('/admin/categories') },
        { label: 'Orders', href: routes.admin.orders.index(), icon: ShoppingBag, active: currentUrl.startsWith('/admin/orders') },
        { label: 'Users', href: routes.admin.users.index(), icon: Users, active: currentUrl.startsWith('/admin/users') },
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
                    <Link href={routes.admin.dashboard} className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold">
                            A
                        </div>
                        <span className="text-lg font-bold tracking-tight text-gray-900 dark:text-white">
                            AdminPanel
                        </span>
                    </Link>
                </div>

                <nav aria-label="Admin Navigation" className="flex-1 overflow-y-auto py-4 px-3 space-y-1">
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
                                        ? 'text-indigo-700 bg-indigo-50 dark:bg-indigo-500/15 dark:text-indigo-300 border-l-4 border-indigo-600'
                                        : 'text-gray-700 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800'
                                }`}
                            >
                                <Icon className="w-5 h-5 mr-3" aria-hidden="true" />
                                {item.label}
                            </Link>
                        );
                    })}

                    <div className="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800">
                        <Link
                            href={routes.home({ storefront: 1 })}
                            onClick={() => setSidebarOpen(false)}
                            className="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl text-gray-600 hover:text-indigo-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800 transition-colors"
                        >
                            <ExternalLink className="w-5 h-5 mr-3" aria-hidden="true" />
                            View Storefront
                        </Link>
                    </div>
                </nav>

                <div className="p-4 border-t border-gray-200 dark:border-gray-800">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold">
                            {user?.name?.charAt(0).toUpperCase() ?? 'A'}
                        </div>
                        <div className="flex-1 min-w-0">
                            <p className="text-sm font-medium text-gray-900 dark:text-white truncate">
                                {user?.name ?? 'Admin'}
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
