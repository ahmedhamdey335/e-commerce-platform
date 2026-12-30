import { Link } from '@inertiajs/react';
import type { Paginated } from '@/types';

function decodeLabel(label: string): string {
    return label
        .replace(/&laquo;/g, '«')
        .replace(/&raquo;/g, '»')
        .replace(/&hellip;/g, '…')
        .trim();
}

export function Pagination<T>({ data }: { data: Paginated<T> }) {
    if (data.last_page <= 1) return null;

    return (
        <nav aria-label="Pagination" className="flex flex-wrap items-center justify-between gap-3">
            <p className="text-xs text-gray-600 dark:text-gray-400">
                Showing <span className="font-semibold text-gray-900 dark:text-white">{data.from ?? 0}</span> to{' '}
                <span className="font-semibold text-gray-900 dark:text-white">{data.to ?? 0}</span> of{' '}
                <span className="font-semibold text-gray-900 dark:text-white">{data.total}</span> results
            </p>
            <div className="flex flex-wrap items-center gap-1">
                {data.links.map((link, idx) => {
                    const label = decodeLabel(link.label);
                    if (!link.url) {
                        return (
                            <span
                                key={`${idx}-${label}`}
                                aria-disabled="true"
                                className="px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 dark:text-gray-600 border border-gray-200 dark:border-gray-800"
                            >
                                {label}
                            </span>
                        );
                    }
                    return (
                        <Link
                            key={`${idx}-${label}`}
                            href={link.url}
                            preserveScroll
                            aria-current={link.active ? 'page' : undefined}
                            className={`px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors border ${
                                link.active
                                    ? 'bg-indigo-600 text-white border-indigo-600'
                                    : 'bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-800 hover:bg-gray-100 dark:hover:bg-gray-800'
                            }`}
                        >
                            {label}
                        </Link>
                    );
                })}
            </div>
        </nav>
    );
}
