export type UserRole = 'customer' | 'seller' | 'admin';

export interface User {
    id: number;
    name: string;
    email: string;
    phone?: string | null;
    role: UserRole;
    created_at?: string;
    orders_count?: number;
    products_count?: number;
}

export interface Category {
    id: number;
    name: string;
    slug: string;
    description?: string | null;
    products_count?: number;
    created_at?: string;
}

export interface Product {
    id: number;
    name: string;
    slug: string;
    description?: string | null;
    price: number; // Integer cents
    price_dollars: number;
    formatted_price: string;
    stock: number;
    image?: string | null;
    image_url?: string | null;
    user_id?: number;
    categories?: Category[];
    seller?: Pick<User, 'id' | 'name' | 'email' | 'role'> | null;
    created_at?: string;
}

export interface CartItem {
    id: number;
    product_id: number;
    quantity: number;
    product: Product;
}

export interface CartTotals {
    subtotal_cents: number;
    shipping_cents: number;
    tax_cents: number;
    total_cents: number;
    free_shipping_threshold_cents: number;
    subtotal: number;
    shipping: number;
    tax: number;
    total: number;
}

export interface Address {
    id: number;
    title: string;
    address: string;
    city: string;
    postal_code?: string | null;
    country: string;
    created_at?: string;
}

export type OrderStatus = 'pending' | 'processing' | 'shipped' | 'delivered' | 'cancelled';

export interface OrderItem {
    id: number;
    order_id: number;
    product_id: number;
    quantity: number;
    price: number; // Integer cents snapshot
    product?: Product | null;
}

export interface Order {
    id: number;
    user_id: number;
    total_price: string | number; // decimal(10,2) dollars
    status: OrderStatus;
    address: string;
    created_at: string;
    user?: Pick<User, 'id' | 'name' | 'email'> | null;
    items?: OrderItem[];
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    prev_page_url: string | null;
    next_page_url: string | null;
    links: PaginationLink[];
}

export interface SeoMeta {
    title?: string;
    description?: string;
    type?: 'website' | 'product';
    image?: string | null;
    jsonLd?: Record<string, unknown> | null;
}

export interface SharedPageProps {
    appName: string;
    auth: {
        user: User | null;
    };
    flash: {
        success: string | null;
        error: string | null;
        status: string | null;
    };
    layoutCategories: Pick<Category, 'id' | 'name' | 'slug'>[];
    cartCount: number;
    seo?: SeoMeta;
    [key: string]: unknown;
}
