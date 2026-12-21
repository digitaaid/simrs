import React from 'react';

interface EmptyStateProps {
    title?: string;
    description?: string;
    icon?: React.ReactNode;
    action?: React.ReactNode;
    className?: string;
}

export function EmptyState({
    title = 'Belum ada data',
    description = 'Data yang Anda cari belum tersedia atau belum ditambahkan.',
    icon,
    action,
    className = '',
}: EmptyStateProps) {
    return (
        <div
            className={`flex flex-col items-center justify-center px-4 py-10 text-center ${className}`}
        >
            {icon && (
                <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    {icon}
                </div>
            )}
            <p className="text-sm font-semibold text-slate-800 dark:text-slate-100">{title}</p>
            {description && (
                <p className="mt-1 max-w-md text-xs text-slate-500 dark:text-slate-400">
                    {description}
                </p>
            )}
            {action && <div className="mt-4">{action}</div>}
        </div>
    );
}
