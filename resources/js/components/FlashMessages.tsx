import { usePage } from '@inertiajs/react';
import { AlertCircle, CheckCircle2, Info, X } from 'lucide-react';
import { useEffect, useState } from 'react';
import type { SharedPageProps } from '@/types';

export function FlashMessages() {
    const { flash } = usePage<SharedPageProps>().props;
    const [dismissedKey, setDismissedKey] = useState<string | null>(null);

    const activeMessage = flash.error
        ? { type: 'error' as const, text: flash.error }
        : flash.success
          ? { type: 'success' as const, text: flash.success }
          : flash.status
            ? { type: 'status' as const, text: flash.status }
            : null;

    const currentKey = activeMessage ? `${activeMessage.type}:${activeMessage.text}` : null;

    useEffect(() => {
        setDismissedKey(null);
    }, [currentKey]);

    if (!activeMessage || currentKey === dismissedKey) {
        return null;
    }

    const styles = {
        success:
            'bg-emerald-50 border-emerald-200 text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-200',
        error: 'bg-rose-50 border-rose-200 text-rose-800 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-200',
        status: 'bg-indigo-50 border-indigo-200 text-indigo-800 dark:bg-indigo-950/40 dark:border-indigo-800 dark:text-indigo-200',
    }[activeMessage.type];

    const Icon =
        activeMessage.type === 'error'
            ? AlertCircle
            : activeMessage.type === 'success'
              ? CheckCircle2
              : Info;

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                role={activeMessage.type === 'error' ? 'alert' : 'status'}
                className={`mb-4 flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium ${styles}`}
            >
                <div className="flex items-center gap-2.5">
                    <Icon className="w-5 h-5 shrink-0" aria-hidden="true" />
                    <span>{activeMessage.text}</span>
                </div>
                <button
                    type="button"
                    onClick={() => setDismissedKey(currentKey)}
                    aria-label="Dismiss notification"
                    className="p-1 rounded-lg hover:bg-black/5 dark:hover:bg-white/10 transition-colors"
                >
                    <X className="w-4 h-4" aria-hidden="true" />
                </button>
            </div>
        </div>
    );
}
