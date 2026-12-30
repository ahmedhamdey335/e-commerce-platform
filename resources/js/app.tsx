import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { ConfirmDialogProvider } from '@/components/ConfirmDialog';

const appName = import.meta.env.VITE_APP_NAME || 'Commerce Marketplace';

// Activate deferred Google/Bunny Fonts stylesheet without inline event handlers (CSP-safe)
document.querySelectorAll<HTMLLinkElement>('link[data-async-stylesheet]').forEach((link) => {
    link.media = 'all';
});

createInertiaApp({
    title: (title) => (title ? (title.includes(appName) ? title : `${title} - ${appName}`) : appName),
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.tsx`, import.meta.glob('./Pages/**/*.tsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(
            <StrictMode>
                <ConfirmDialogProvider>
                    <App {...props} />
                </ConfirmDialogProvider>
            </StrictMode>,
        );
    },
    progress: {
        color: '#4f46e5',
    },
});
