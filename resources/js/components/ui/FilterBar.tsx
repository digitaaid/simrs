import React from 'react';
import { Button } from './Button';

interface FilterBarProps {
    onSubmit?: (e: React.FormEvent<HTMLFormElement>) => void;
    onReset?: () => void;
    submitLabel?: string;
    resetLabel?: string;
    loading?: boolean;
    showActions?: boolean;
    children: React.ReactNode;
    className?: string;
}

export function FilterBar({
    onSubmit,
    onReset,
    submitLabel = 'Terapkan',
    resetLabel = 'Reset',
    loading = false,
    showActions = true,
    children,
    className = '',
}: FilterBarProps) {
    const content = (
        <div
            className={`flex flex-col gap-3 rounded-xl border border-line bg-surface p-3.5 shadow-xs sm:flex-row sm:flex-wrap sm:items-end ${className}`}
        >
            <div className="grid flex-1 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                {children}
            </div>

            {showActions && (onSubmit || onReset) && (
                <div className="flex shrink-0 items-center gap-2">
                    {onSubmit && (
                        <Button type="submit" variant="primary" loading={loading}>
                            {submitLabel}
                        </Button>
                    )}
                    {onReset && (
                        <Button type="button" variant="secondary" onClick={onReset} disabled={loading}>
                            {resetLabel}
                        </Button>
                    )}
                </div>
            )}
        </div>
    );

    if (onSubmit) {
        return <form onSubmit={onSubmit}>{content}</form>;
    }

    return content;
}
