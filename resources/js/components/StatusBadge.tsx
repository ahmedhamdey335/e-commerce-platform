import type { OrderStatus } from '@/types';

const STATUS_STYLES: Record<OrderStatus, string> = {
    delivered: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
    shipped: 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
    processing: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300',
    cancelled: 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
    pending: 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
};

export function StatusBadge({ status }: { status: OrderStatus }) {
    const label = status.charAt(0).toUpperCase() + status.slice(1);
    return (
        <span
            className={`px-2.5 py-0.5 inline-flex items-center text-xs font-semibold rounded-full ${
                STATUS_STYLES[status] ?? STATUS_STYLES.pending
            }`}
        >
            {label}
        </span>
    );
}
