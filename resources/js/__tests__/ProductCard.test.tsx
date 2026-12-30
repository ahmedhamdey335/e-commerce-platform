import { render, screen } from '@testing-library/react';
import type { ReactNode } from 'react';
import { describe, expect, it, vi } from 'vitest';
import { ProductCard } from '@/components/ProductCard';
import type { Product } from '@/types';

vi.mock('@inertiajs/react', () => ({
    Link: ({ href, children, ...rest }: { href: string; children: ReactNode; [k: string]: unknown }) => (
        <a href={href} {...rest}>
            {children}
        </a>
    ),
    router: { post: vi.fn() },
    usePage: () => ({ props: { auth: { user: null } } }),
}));

const sampleProduct: Product = {
    id: 1,
    name: 'StudioQuiet ANC Headphones',
    slug: 'studioquiet-anc-headphones',
    description: 'Hybrid noise cancellation.',
    price: 27900,
    price_dollars: 279,
    formatted_price: '$279.00',
    stock: 3,
    image_url: '/storage/products/studioquiet.jpg',
    categories: [{ id: 1, name: 'Electronics & Audio', slug: 'electronics-audio' }],
};

describe('ProductCard', () => {
    it('renders price, low-stock badge, and eager fetchPriority on LCP card', () => {
        render(<ProductCard product={sampleProduct} eager />);
        expect(screen.getByText('$279.00')).toBeInTheDocument();
        expect(screen.getByText('Only 3 left')).toBeInTheDocument();
        const img = screen.getByRole('img', { name: /StudioQuiet ANC Headphones/i });
        expect(img).toHaveAttribute('width', '480');
        expect(img).toHaveAttribute('height', '360');
        expect(img).toHaveAttribute('fetchpriority', 'high');
    });

    it('disables add-to-cart button when out of stock', () => {
        render(<ProductCard product={{ ...sampleProduct, stock: 0 }} />);
        expect(screen.getByText('Sold out')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: /add .* to cart/i })).toBeDisabled();
    });
});
