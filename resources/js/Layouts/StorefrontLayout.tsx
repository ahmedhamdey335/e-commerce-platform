import type { ReactNode } from 'react';
import { FlashMessages } from '@/components/FlashMessages';
import { Footer } from '@/components/Footer';
import { Navbar } from '@/components/Navbar';

export function StorefrontLayout({ children }: { children: ReactNode }) {
    return (
        <div className="min-h-screen flex flex-col bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
            <a href="#main-content" className="skip-link">
                Skip to main content
            </a>

            <Navbar />

            <div className="pt-4">
                <FlashMessages />
            </div>

            <main id="main-content" tabIndex={-1} className="flex-grow focus:outline-none">
                {children}
            </main>

            <Footer />
        </div>
    );
}
