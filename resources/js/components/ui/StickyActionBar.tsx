import React from 'react';

interface StickyActionBarProps {
    summary?: React.ReactNode;
    children: React.ReactNode;
    className?: string;
}

export function StickyActionBar({ summary, children, className = '' }: StickyActionBarProps) {
    return (
        <div
            className={`sticky bottom-0 z-20 -mx-3 mt-4 border-t border-line bg-surface/95 px-3 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[0_-4px_16px_-6px_rgba(15,23,42,0.12)] backdrop-blur sm:-mx-6 sm:px-6 ${className}`}
        >
            <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                {summary ? (
                    <div className="text-xs text-slate-600 dark:text-slate-300">{summary}</div>
                ) : (
                    <div />
                )}
                <div className="flex flex-wrap items-center justify-end gap-2">{children}</div>
            </div>
        </div>
    );
}
