import { Link, router, usePage } from '@inertiajs/react';
import { ChevronDown, Menu, Search, ShoppingCart, X } from 'lucide-react';
import { type CSSProperties, type FormEvent, useCallback, useEffect, useId, useRef, useState } from 'react';
import { ThemeToggle } from '@/components/ThemeToggle';
import { routes } from '@/lib/routes';
import type { SharedPageProps } from '@/types';

function usePopoverMenu(alignEnd = false) {
    const id = useId();
    const anchorName = `--nav-anchor-${id.replace(/[^a-zA-Z0-9_-]/g, '')}`;
    const btnRef = useRef<HTMLButtonElement>(null);
    const panelRef = useRef<HTMLDivElement>(null);
    const [open, setOpen] = useState(false);

    const positionFallback = useCallback(() => {
        if (typeof window === 'undefined' || typeof CSS === 'undefined') return;
        if (CSS.supports('position-area', 'block-end')) return;
        const btn = btnRef.current;
        const panel = panelRef.current;
        if (!btn || !panel) return;
        const rect = btn.getBoundingClientRect();
        const panelWidth = panel.offsetWidth || 256;
        const margin = 12;
        const rawLeft = alignEnd ? rect.right - panelWidth : rect.left;
        const clampedLeft = Math.max(margin, Math.min(rawLeft, window.innerWidth - panelWidth - margin));
        panel.style.top = `${Math.round(rect.bottom + 8)}px`;
        panel.style.left = `${Math.round(clampedLeft)}px`;
    }, [alignEnd]);

    useEffect(() => {
        const panel = panelRef.current;
        if (!panel) return;
        const onToggle = (e: Event) => {
            const evt = e as ToggleEvent;
            const isOpen = evt.newState === 'open';
            setOpen(isOpen);
            if (isOpen) {
                requestAnimationFrame(positionFallback);
            }
        };
        panel.addEventListener('toggle', onToggle);
        return () => panel.removeEventListener('toggle', onToggle);
    }, [positionFallback]);

    const close = () => {
        const panel = panelRef.current as (HTMLDivElement & { hidePopover?: () => void }) | null;
        if (panel && typeof panel.hidePopover === 'function') {
            try {
                panel.hidePopover();
            } catch {
                setOpen(false);
            }
        } else {
            setOpen(false);
        }
    };

    const supportsPopover =
        typeof HTMLElement !== 'undefined' && 'showPopover' in HTMLElement.prototype;

    const toggleFallback = () => {
        if (!supportsPopover) {
            setOpen((prev) => {
                const next = !prev;
                if (next) requestAnimationFrame(positionFallback);
                return next;
            });
        }
    };

    useEffect(() => {
        if (!open) return;
        const onReposition = () => positionFallback();
        window.addEventListener('resize', onReposition);
        window.addEventListener('scroll', onReposition, true);
        return () => {
            window.removeEventListener('resize', onReposition);
            window.removeEventListener('scroll', onReposition, true);
        };
    }, [open, positionFallback]);

    useEffect(() => {
        if (supportsPopover || !open) return;
        const onClick = (e: MouseEvent) => {
            const target = e.target as Node;
            if (!btnRef.current?.contains(target) && !panelRef.current?.contains(target)) {
                setOpen(false);
            }
        };
        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                setOpen(false);
                btnRef.current?.focus();
            }
        };
        document.addEventListener('mousedown', onClick);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onClick);
            document.removeEventListener('keydown', onKey);
        };
    }, [open, supportsPopover]);

    return { id, anchorName, btnRef, panelRef, open, close, supportsPopover, toggleFallback };
}

export function Navbar() {
    const { auth, layoutCategories, cartCount, appName } = usePage<SharedPageProps>().props;
    const user = auth.user;
    const [searchQuery, setSearchQuery] = useState('');
    const [mobileOpen, setMobileOpen] = useState(false);

    const catMenu = usePopoverMenu(false);
    const userMenu = usePopoverMenu(true);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        const qs = new URLSearchParams(window.location.search);
        setSearchQuery(qs.get('search') ?? '');
    }, []);

    const handleSearch = (e: FormEvent) => {
        e.preventDefault();
        setMobileOpen(false);
        router.get(routes.products.index({ search: searchQuery.trim() || undefined }));
    };

    const handleLogout = () => {
        userMenu.close();
        setMobileOpen(false);
        router.post(routes.auth.logout);
    };

    return (
        <header className="bg-white/90 dark:bg-gray-950/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 dark:border-gray-800">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex justify-between h-16 items-center gap-4">
                    <div className="flex items-center gap-6 min-w-0">
                        <Link href={routes.home()} className="flex items-center gap-2.5 shrink-0">
                            <div
                                className="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-500/20"
                                aria-hidden="true"
                            >
                                C
                            </div>
                            <div className="space-y-0.5 text-left">
                                <span className="block text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-500 leading-tight">
                                    Commerce
                                </span>
                                <span className="block text-xs text-gray-500 dark:text-gray-400 leading-tight">
                                    {appName.replace(/^Commerce\s*/i, '') || 'Marketplace'}
                                </span>
                            </div>
                        </Link>

                        <nav aria-label="Primary" className="hidden md:flex items-center gap-1">
                            <Link
                                href={routes.products.index()}
                                className="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-900 transition-colors"
                            >
                                Shop
                            </Link>

                            {layoutCategories.length > 0 && (
                                <div className="relative">
                                    <button
                                        ref={catMenu.btnRef}
                                        type="button"
                                        popoverTarget={catMenu.supportsPopover ? catMenu.id : undefined}
                                        aria-expanded={catMenu.open}
                                        aria-controls={catMenu.id}
                                        onClick={catMenu.toggleFallback}
                                        style={{ anchorName: catMenu.anchorName } as CSSProperties}
                                        className="nav-dropdown-trigger flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-900 transition-colors"
                                    >
                                        Categories
                                        <ChevronDown className="nav-dropdown-chevron w-4 h-4 transition-transform duration-150" aria-hidden="true" />
                                    </button>
                                    <div
                                        ref={catMenu.panelRef}
                                        id={catMenu.id}
                                        {...(catMenu.supportsPopover
                                            ? ({ popover: 'auto' } as Record<string, string>)
                                            : {})}
                                        hidden={!catMenu.supportsPopover && !catMenu.open}
                                        style={{ positionAnchor: catMenu.anchorName } as CSSProperties}
                                        className="nav-dropdown-popover w-64 rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-2 z-50"
                                    >
                                        <ul>
                                            {layoutCategories.slice(0, 8).map((category) => (
                                                <li key={category.id}>
                                                    <Link
                                                        href={routes.products.index({ category: category.slug })}
                                                        onClick={catMenu.close}
                                                        className="block px-3 py-2 rounded-xl text-sm text-gray-700 dark:text-gray-300 hover:bg-indigo-50 hover:text-indigo-700 dark:hover:bg-gray-800 dark:hover:text-indigo-300 transition-colors"
                                                    >
                                                        {category.name}
                                                    </Link>
                                                </li>
                                            ))}
                                        </ul>
                                    </div>
                                </div>
                            )}
                        </nav>

                        <search className="hidden lg:block">
                            <form
                                onSubmit={handleSearch}
                                className="flex items-center bg-gray-100 dark:bg-gray-900 rounded-full px-3 py-1 border border-gray-200 dark:border-gray-700"
                            >
                                <label htmlFor="navbar-search" className="sr-only">
                                    Search products
                                </label>
                                <input
                                    id="navbar-search"
                                    type="search"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    placeholder="Search products..."
                                    autoComplete="off"
                                    spellCheck={false}
                                    enterKeyHint="search"
                                    className="bg-transparent border-none outline-none text-sm text-gray-900 dark:text-gray-100 placeholder:text-gray-500 dark:placeholder:text-gray-400 px-3 py-1.5 w-60"
                                />
                                <button
                                    type="submit"
                                    aria-label="Submit product search"
                                    className="text-indigo-600 dark:text-indigo-400 p-1.5 rounded-full hover:bg-indigo-50 dark:hover:bg-indigo-900/40 transition-colors"
                                >
                                    <Search className="w-4 h-4" aria-hidden="true" />
                                </button>
                            </form>
                        </search>
                    </div>

                    <div className="flex items-center gap-2 sm:gap-3 shrink-0">
                        <ThemeToggle />

                        {(!user || user.role === 'customer') && (
                            <Link
                                href={routes.cart.index}
                                aria-label={`Shopping cart${cartCount > 0 ? `, ${cartCount} items` : ''}`}
                                className="relative p-2 rounded-full text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                            >
                                <ShoppingCart className="h-6 w-6" aria-hidden="true" />
                                {cartCount > 0 && (
                                    <span className="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-[11px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                        {cartCount}
                                    </span>
                                )}
                            </Link>
                        )}

                        {user ? (
                            <div className="relative hidden sm:block">
                                <button
                                    ref={userMenu.btnRef}
                                    type="button"
                                    popoverTarget={userMenu.supportsPopover ? userMenu.id : undefined}
                                    aria-expanded={userMenu.open}
                                    aria-controls={userMenu.id}
                                    onClick={userMenu.toggleFallback}
                                    style={{ anchorName: userMenu.anchorName } as CSSProperties}
                                    className="nav-dropdown-trigger flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                                >
                                    <span
                                        className="w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-xs font-bold"
                                        aria-hidden="true"
                                    >
                                        {user.name.charAt(0).toUpperCase()}
                                    </span>
                                    <span className="max-w-32 truncate">{user.name}</span>
                                    <ChevronDown className="nav-dropdown-chevron w-4 h-4 transition-transform duration-150" aria-hidden="true" />
                                </button>
                                <div
                                    ref={userMenu.panelRef}
                                    id={userMenu.id}
                                    {...(userMenu.supportsPopover
                                        ? ({ popover: 'auto' } as Record<string, string>)
                                        : {})}
                                    hidden={!userMenu.supportsPopover && !userMenu.open}
                                    style={{ positionAnchor: userMenu.anchorName } as CSSProperties}
                                    className="nav-dropdown-popover nav-dropdown-popover--end w-56 py-2 bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 z-50"
                                >
                                    <div className="px-4 py-2 border-b border-gray-100 dark:border-gray-800">
                                        <p className="text-xs uppercase tracking-wider font-semibold text-indigo-600 dark:text-indigo-400">
                                            {user.role}
                                        </p>
                                        <p className="text-xs text-gray-500 dark:text-gray-400 truncate">
                                            {user.email}
                                        </p>
                                    </div>
                                    {user.role === 'admin' ? (
                                        <Link
                                            href={routes.admin.dashboard}
                                            onClick={userMenu.close}
                                            className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                        >
                                            Admin Dashboard
                                        </Link>
                                    ) : user.role === 'seller' ? (
                                        <>
                                            <Link
                                                href={routes.seller.dashboard}
                                                onClick={userMenu.close}
                                                className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                Seller Dashboard
                                            </Link>
                                            <Link
                                                href={routes.seller.products.create}
                                                onClick={userMenu.close}
                                                className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                Add Product
                                            </Link>
                                        </>
                                    ) : (
                                        <>
                                            <Link
                                                href={routes.orders.index()}
                                                onClick={userMenu.close}
                                                className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                My Orders
                                            </Link>
                                            <Link
                                                href={routes.account.addresses}
                                                onClick={userMenu.close}
                                                className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                            >
                                                Saved Addresses
                                            </Link>
                                        </>
                                    )}
                                    <Link
                                        href={routes.account.profile}
                                        onClick={userMenu.close}
                                        className="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                                    >
                                        Account Settings
                                    </Link>
                                    <div className="border-t border-gray-100 dark:border-gray-800 my-1" />
                                    <button
                                        type="button"
                                        onClick={handleLogout}
                                        className="w-full text-left px-4 py-2.5 text-sm font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                    >
                                        Log out
                                    </button>
                                </div>
                            </div>
                        ) : (
                            <div className="hidden sm:flex items-center gap-2">
                                <Link
                                    href={routes.auth.login}
                                    className="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href={routes.auth.register()}
                                    className="inline-flex items-center px-4 py-2 rounded-full bg-indigo-600 text-white text-sm font-semibold shadow-sm hover:bg-indigo-700 transition-colors"
                                >
                                    Sign up
                                </Link>
                            </div>
                        )}

                        <button
                            type="button"
                            onClick={() => setMobileOpen((prev) => !prev)}
                            aria-expanded={mobileOpen}
                            aria-controls="mobile-nav-panel"
                            aria-label="Toggle navigation menu"
                            className="md:hidden p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            {mobileOpen ? (
                                <X className="w-6 h-6" aria-hidden="true" />
                            ) : (
                                <Menu className="w-6 h-6" aria-hidden="true" />
                            )}
                        </button>
                    </div>
                </div>
            </div>

            {mobileOpen && (
                <div
                    id="mobile-nav-panel"
                    className="md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 px-4 py-4 space-y-4"
                >
                    <search>
                        <form onSubmit={handleSearch} className="flex gap-2">
                            <label htmlFor="mobile-search" className="sr-only">
                                Search products
                            </label>
                            <input
                                id="mobile-search"
                                type="search"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Search products..."
                                className="flex-1 px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-900 dark:text-white"
                            />
                            <button
                                type="submit"
                                className="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium"
                            >
                                Search
                            </button>
                        </form>
                    </search>

                    <nav aria-label="Mobile Navigation" className="space-y-1">
                        <Link
                            href={routes.home()}
                            onClick={() => setMobileOpen(false)}
                            className="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            Home
                        </Link>
                        <Link
                            href={routes.products.index()}
                            onClick={() => setMobileOpen(false)}
                            className="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800"
                        >
                            Shop All Products
                        </Link>
                        {layoutCategories.length > 0 && (
                            <div className="pt-2">
                                <p className="px-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Categories
                                </p>
                                <div className="mt-1 grid grid-cols-2 gap-1">
                                    {layoutCategories.slice(0, 6).map((cat) => (
                                        <Link
                                            key={cat.id}
                                            href={routes.products.index({ category: cat.slug })}
                                            onClick={() => setMobileOpen(false)}
                                            className="px-3 py-2 rounded-lg text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 truncate"
                                        >
                                            {cat.name}
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        )}
                    </nav>

                    <div className="pt-3 border-t border-gray-200 dark:border-gray-800 flex flex-col gap-2">
                        {user ? (
                            <>
                                {user.role === 'admin' ? (
                                    <Link
                                        href={routes.admin.dashboard}
                                        onClick={() => setMobileOpen(false)}
                                        className="px-3 py-2 rounded-lg text-sm font-medium text-indigo-600 dark:text-indigo-400"
                                    >
                                        Admin Dashboard
                                    </Link>
                                ) : user.role === 'seller' ? (
                                    <Link
                                        href={routes.seller.dashboard}
                                        onClick={() => setMobileOpen(false)}
                                        className="px-3 py-2 rounded-lg text-sm font-medium text-teal-600 dark:text-teal-400"
                                    >
                                        Seller Dashboard
                                    </Link>
                                ) : (
                                    <>
                                        <Link
                                            href={routes.orders.index()}
                                            onClick={() => setMobileOpen(false)}
                                            className="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200"
                                        >
                                            My Orders
                                        </Link>
                                        <Link
                                            href={routes.account.addresses}
                                            onClick={() => setMobileOpen(false)}
                                            className="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200"
                                        >
                                            Saved Addresses
                                        </Link>
                                    </>
                                )}
                                <Link
                                    href={routes.account.profile}
                                    onClick={() => setMobileOpen(false)}
                                    className="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200"
                                >
                                    Account Settings
                                </Link>
                                <button
                                    type="button"
                                    onClick={handleLogout}
                                    className="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-rose-600 dark:text-rose-400"
                                >
                                    Log out
                                </button>
                            </>
                        ) : (
                            <div className="flex gap-2">
                                <Link
                                    href={routes.auth.login}
                                    onClick={() => setMobileOpen(false)}
                                    className="flex-1 text-center px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-200"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href={routes.auth.register()}
                                    onClick={() => setMobileOpen(false)}
                                    className="flex-1 text-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold"
                                >
                                    Sign up
                                </Link>
                            </div>
                        )}
                    </div>
                </div>
            )}
        </header>
    );
}
