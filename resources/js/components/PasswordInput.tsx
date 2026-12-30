import { useState } from 'react';

interface PasswordInputProps {
    id: string;
    name: string;
    value: string;
    onChange: (value: string) => void;
    autoComplete?: string;
    required?: boolean;
    minLength?: number;
    error?: string;
    describedBy?: string;
    enterKeyHint?: 'next' | 'done';
}

export function PasswordInput({
    id,
    name,
    value,
    onChange,
    autoComplete,
    required,
    minLength,
    error,
    describedBy,
    enterKeyHint,
}: PasswordInputProps) {
    const [visible, setVisible] = useState(false);

    return (
        <div className="relative">
            <input
                id={id}
                name={name}
                type={visible ? 'text' : 'password'}
                value={value}
                onChange={(e) => onChange(e.target.value)}
                required={required}
                minLength={minLength}
                autoComplete={autoComplete}
                enterKeyHint={enterKeyHint}
                aria-invalid={error ? 'true' : undefined}
                aria-describedby={describedBy}
                className="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
            />
            <button
                type="button"
                aria-controls={id}
                aria-pressed={visible}
                onClick={() => setVisible((prev) => !prev)}
                className="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors"
            >
                {visible ? 'Hide' : 'Show'}
            </button>
        </div>
    );
}
