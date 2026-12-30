import { describe, expect, it } from 'vitest';
import { formatCents, formatDollars } from '@/lib/format';

describe('format helpers', () => {
    it('formats integer cents as USD dollars', () => {
        expect(formatCents(0)).toBe('$0.00');
        expect(formatCents(4500)).toBe('$45.00');
        expect(formatCents(129999)).toBe('$1,299.99');
    });

    it('formats decimal dollar numbers and strings', () => {
        expect(formatDollars(104)).toBe('$104.00');
        expect(formatDollars('899.5')).toBe('$899.50');
        expect(formatDollars('invalid')).toBe('$0.00');
    });
});
