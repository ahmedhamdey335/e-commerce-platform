export function formatCents(cents: number): string {
    const dollars = Number.isFinite(cents) ? cents / 100 : 0;
    return `$${dollars.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;
}

export function formatDollars(amount: number | string): string {
    const parsed = typeof amount === 'number' ? amount : Number.parseFloat(amount);
    const safe = Number.isFinite(parsed) ? parsed : 0;
    return `$${safe.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;
}

export function formatDate(isoDate?: string | null): string {
    if (!isoDate) return '';
    const date = new Date(isoDate);
    if (Number.isNaN(date.getTime())) return '';
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
    });
}
