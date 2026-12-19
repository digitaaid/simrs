import React from 'react';

interface PageCardProps {
    title: string;
    subtitle?: string;
    badge?: React.ReactNode;
    actions?: React.ReactNode;
    children: React.ReactNode;
    noPadding?: boolean;
    className?: string;
}

export function PageCard({
    title,
    subtitle,
    badge,
    actions,
    children,
    noPadding = false,
    className = '',
}: PageCardProps) {
    return (
        <section
            className={`overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900 ${className}`}
        >
            <div className="flex flex-col gap-2 border-b border-slate-200 bg-slate-50/70 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/50 sm:flex-row sm:items-center sm:justify-between">
                <div className="min-w-0">
                    <div className="flex flex-wrap items-center gap-2">
                        <h2 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {title}
                        </h2>
                        {badge}
                    </div>
                    {subtitle && (
                        <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                            {subtitle}
                        </p>
                    )}
                </div>

                {actions && (
                    <div className="flex flex-wrap items-center gap-2">{actions}</div>
                )}
            </div>

            <div className={noPadding ? '' : 'p-4'}>{children}</div>
        </section>
    );
}
