import { createContext, type ReactNode, useCallback, useContext, useEffect, useId, useRef, useState } from 'react';

export interface ConfirmOptions {
    title?: string;
    message: string;
    confirmLabel?: string;
    cancelLabel?: string;
    danger?: boolean;
}

type ConfirmFn = (options: ConfirmOptions) => Promise<boolean>;

const ConfirmDialogContext = createContext<ConfirmFn | null>(null);

export function useConfirm(): ConfirmFn {
    const ctx = useContext(ConfirmDialogContext);
    if (!ctx) {
        throw new Error('useConfirm must be used within ConfirmDialogProvider');
    }
    return ctx;
}

export function ConfirmDialogProvider({ children }: { children: ReactNode }) {
    const dialogRef = useRef<HTMLDialogElement>(null);
    const titleId = useId();
    const resolverRef = useRef<((confirmed: boolean) => void) | null>(null);
    const [options, setOptions] = useState<ConfirmOptions>({
        title: 'Confirm action',
        message: 'Are you sure you want to proceed?',
        confirmLabel: 'Confirm',
        cancelLabel: 'Cancel',
        danger: true,
    });

    const confirm = useCallback<ConfirmFn>((opts) => {
        setOptions({
            title: opts.title ?? 'Confirm action',
            message: opts.message,
            confirmLabel: opts.confirmLabel ?? 'Confirm',
            cancelLabel: opts.cancelLabel ?? 'Cancel',
            danger: opts.danger ?? true,
        });

        return new Promise<boolean>((resolve) => {
            resolverRef.current = resolve;
            const dialog = dialogRef.current;
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                resolve(window.confirm(opts.message));
                resolverRef.current = null;
            }
        });
    }, []);

    useEffect(() => {
        const dialog = dialogRef.current;
        if (!dialog) return;

        const handleClose = () => {
            const accepted = dialog.returnValue === 'confirm';
            dialog.returnValue = '';
            if (resolverRef.current) {
                const resolve = resolverRef.current;
                resolverRef.current = null;
                resolve(accepted);
            }
        };

        dialog.addEventListener('close', handleClose);

        // Fallback light-dismiss for browsers without <dialog closedby="any">
        let cleanupFallback: (() => void) | undefined;
        if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
            let pressedOutside = false;
            const isOutside = (e: PointerEvent) => {
                const rect = dialog.getBoundingClientRect();
                return (
                    e.clientX < rect.left ||
                    e.clientX > rect.right ||
                    e.clientY < rect.top ||
                    e.clientY > rect.bottom
                );
            };
            const onDown = (e: PointerEvent) => {
                pressedOutside = isOutside(e);
            };
            const onUp = (e: PointerEvent) => {
                if (pressedOutside && isOutside(e)) {
                    dialog.close('cancel');
                }
            };
            dialog.addEventListener('pointerdown', onDown);
            dialog.addEventListener('pointerup', onUp);
            cleanupFallback = () => {
                dialog.removeEventListener('pointerdown', onDown);
                dialog.removeEventListener('pointerup', onUp);
            };
        }

        return () => {
            dialog.removeEventListener('close', handleClose);
            cleanupFallback?.();
        };
    }, []);

    return (
        <ConfirmDialogContext.Provider value={confirm}>
            {children}
            <dialog
                ref={dialogRef}
                id="app-confirm-dialog"
                aria-labelledby={titleId}
                {...({ closedby: 'any' } as Record<string, string>)}
                className="w-full rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 text-gray-900 dark:text-gray-100 shadow-2xl"
            >
                <h2 id={titleId} className="text-lg font-bold text-gray-900 dark:text-white">
                    {options.title}
                </h2>
                <p className="mt-2 text-sm text-gray-600 dark:text-gray-300">{options.message}</p>
                <form method="dialog" className="mt-6 flex items-center justify-end gap-3">
                    <button
                        value="cancel"
                        autoFocus
                        className="inline-flex items-center justify-center rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors"
                    >
                        {options.cancelLabel}
                    </button>
                    <button
                        value="confirm"
                        className={`inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white transition-colors ${
                            options.danger
                                ? 'bg-rose-600 hover:bg-rose-700'
                                : 'bg-indigo-600 hover:bg-indigo-700'
                        }`}
                    >
                        {options.confirmLabel}
                    </button>
                </form>
            </dialog>
        </ConfirmDialogContext.Provider>
    );
}
