export const routes = {
    home: (params?: { storefront?: number }) =>
        params?.storefront ? '/?storefront=1' : '/',
    products: {
        index: (params?: Record<string, string | number | boolean | undefined | null>) => {
            if (!params) return '/products';
            const search = new URLSearchParams();
            Object.entries(params).forEach(([key, value]) => {
                if (value !== undefined && value !== null && value !== '' && value !== false) {
                    search.set(key, value === true ? '1' : String(value));
                }
            });
            const qs = search.toString();
            return qs ? `/products?${qs}` : '/products';
        },
        show: (id: number | string) => `/products/${id}`,
    },
    auth: {
        login: '/login',
        sellerLogin: '/seller/login',
        adminLogin: '/admin/login',
        register: (role?: 'customer' | 'seller') => (role ? `/register?role=${role}` : '/register'),
        logout: '/logout',
        forgotPassword: '/forgot-password',
        resetPassword: '/reset-password',
    },
    account: {
        profile: '/account/profile',
        password: '/account/password',
        addresses: '/account/addresses',
        addressUpdate: (id: number) => `/account/addresses/${id}`,
        addressDestroy: (id: number) => `/account/addresses/${id}`,
    },
    cart: {
        index: '/cart',
        add: '/cart/add',
        update: (id: number) => `/cart/${id}`,
        destroy: (id: number) => `/cart/${id}`,
    },
    checkout: {
        index: '/checkout',
        store: '/checkout',
        success: '/checkout/success',
    },
    orders: {
        index: (status?: string) => (status && status !== 'all' ? `/orders?status=${encodeURIComponent(status)}` : '/orders'),
        show: (id: number) => `/orders/${id}`,
        cancel: (id: number) => `/orders/${id}/cancel`,
    },
    seller: {
        dashboard: '/seller/dashboard',
        orders: (status?: string) =>
            status && status !== 'all' ? `/seller/orders?status=${encodeURIComponent(status)}` : '/seller/orders',
        products: {
            index: '/seller/products',
            create: '/seller/products/create',
            store: '/seller/products',
            edit: (id: number) => `/seller/products/${id}/edit`,
            update: (id: number) => `/seller/products/${id}`,
            destroy: (id: number) => `/seller/products/${id}`,
        },
    },
    admin: {
        dashboard: '/admin/dashboard',
        products: {
            index: '/admin/products',
            create: '/admin/products/create',
            store: '/admin/products',
            edit: (id: number) => `/admin/products/${id}/edit`,
            update: (id: number) => `/admin/products/${id}`,
            destroy: (id: number) => `/admin/products/${id}`,
        },
        categories: {
            index: '/admin/categories',
            store: '/admin/categories',
            edit: (id: number) => `/admin/categories/${id}/edit`,
            update: (id: number) => `/admin/categories/${id}`,
            destroy: (id: number) => `/admin/categories/${id}`,
        },
        orders: {
            index: (status?: string) =>
                status && status !== 'all' ? `/admin/orders?status=${encodeURIComponent(status)}` : '/admin/orders',
            show: (id: number) => `/admin/orders/${id}`,
            updateStatus: (id: number) => `/admin/orders/${id}/status`,
        },
        users: {
            index: (role?: string) =>
                role && role !== 'all' ? `/admin/users?role=${encodeURIComponent(role)}` : '/admin/users',
            updateRole: (id: number) => `/admin/users/${id}/role`,
        },
    },
} as const;
