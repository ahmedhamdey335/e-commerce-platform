import { Moon, Sun } from 'lucide-react';
import { useEffect } from 'react';

function getStoredScheme(): 'light' | 'dark' | null {
    if (typeof window === 'undefined') return null;
    try {
        const val = window.localStorage.getItem('color-scheme');
        return val === 'light' || val === 'dark' ? val : null;
    } catch {
        return null;
    }
}

function applyScheme(storedValue: 'light' | 'dark' | null): void {
    if (typeof document === 'undefined') return;
    const meta = document.querySelector<HTMLMetaElement>('meta[name="color-scheme"]');
    if (meta) {
        meta.content = storedValue ?? 'light dark';
    }
}

export function ThemeToggle() {
    useEffect(() => {
        const onStorage = (event: StorageEvent) => {
            if (event.key === 'color-scheme') {
                applyScheme(event.newValue === 'light' || event.newValue === 'dark' ? event.newValue : null);
            }
        };
        window.addEventListener('storage', onStorage);
        return () => window.removeEventListener('storage', onStorage);
    }, []);

    const handleClick = () => {
        const mql = window.matchMedia('(prefers-color-scheme: dark)');
        const systemScheme = mql.matches ? 'dark' : 'light';
        const current = getStoredScheme() ?? systemScheme;
        const target = current === 'dark' ? 'light' : 'dark';
        const nextStored = target !== systemScheme ? target : null;

        try {
            if (nextStored) {
                window.localStorage.setItem('color-scheme', nextStored);
            } else {
                window.localStorage.removeItem('color-scheme');
            }
        } catch {
            // Still apply to current page if storage is unavailable
        }

        applyScheme(nextStored);
    };

    return (
        <button
            type="button"
            onClick={handleClick}
            data-theme-toggle
            aria-label="Toggle color theme"
            className="inline-flex items-center justify-center p-2 rounded-full text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
        >
            <span className="theme-icon-dark" aria-hidden="true">
                <Moon className="w-5 h-5" />
            </span>
            <span className="theme-icon-light" aria-hidden="true">
                <Sun className="w-5 h-5" />
            </span>
        </button>
    );
}
