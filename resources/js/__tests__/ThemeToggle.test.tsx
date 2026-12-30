import { fireEvent, render, screen } from '@testing-library/react';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { ThemeToggle } from '@/components/ThemeToggle';

describe('ThemeToggle', () => {
    beforeEach(() => {
        document.head.innerHTML = '<meta name="color-scheme" content="light dark">';
        window.localStorage.clear();
        Object.defineProperty(window, 'matchMedia', {
            writable: true,
            value: vi.fn().mockImplementation((query: string) => ({
                matches: false,
                media: query,
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            })),
        });
    });

    it('toggles color-scheme meta tag and persists override to localStorage', () => {
        render(<ThemeToggle />);
        const button = screen.getByRole('button', { name: /toggle color theme/i });
        const meta = document.querySelector<HTMLMetaElement>('meta[name="color-scheme"]')!;

        fireEvent.click(button);
        expect(meta.content).toBe('dark');
        expect(window.localStorage.getItem('color-scheme')).toBe('dark');

        fireEvent.click(button);
        expect(meta.content).toBe('light dark');
        expect(window.localStorage.getItem('color-scheme')).toBeNull();
    });
});
