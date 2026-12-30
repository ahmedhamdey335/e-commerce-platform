import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { ConfirmDialogProvider, useConfirm } from '@/components/ConfirmDialog';

function Trigger({ onResult }: { onResult: (val: boolean) => void }) {
    const confirm = useConfirm();
    return (
        <button
            type="button"
            onClick={async () => {
                const ok = await confirm({
                    title: 'Cancel Order',
                    message: 'Are you sure?',
                    confirmLabel: 'Yes, cancel',
                });
                onResult(ok);
            }}
        >
            Open
        </button>
    );
}

describe('ConfirmDialogProvider', () => {
    it('renders a dialog without an h1 heading and falls back cleanly', async () => {
        const onResult = vi.fn();
        vi.spyOn(window, 'confirm').mockReturnValue(true);

        const { container } = render(
            <ConfirmDialogProvider>
                <Trigger onResult={onResult} />
            </ConfirmDialogProvider>,
        );

        expect(container.querySelector('h1')).toBeNull();
        expect(container.querySelector('dialog')).not.toBeNull();

        fireEvent.click(screen.getByRole('button', { name: 'Open' }));
        await waitFor(() => expect(onResult).toHaveBeenCalledWith(true));
    });
});
