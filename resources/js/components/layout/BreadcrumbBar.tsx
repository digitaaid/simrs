import React from 'react';
import { Link } from '@inertiajs/react';

export interface BreadcrumbItem {
    label: string;
    href?: string;
}

interface BreadcrumbBarProps {
    title: string;
    subtitle?: string;
    breadcrumbs?: BreadcrumbItem[];
    headerActions?: React.ReactNode;
}

export function BreadcrumbBar({
    title,
    subtitle,
    breadcrumbs,
    headerActions,
}: BreadcrumbBarProps) {
    return (
        <div className="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div className="min-w-0">
                <h1 className="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-xl">
                    {title}
                </h1>
                {subtitle && (
                    <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                        {subtitle}
                    </p>
                )}
            </div>

            <div className="flex w-full flex-wrap items-center justify-between gap-2 sm:w-auto sm:justify-end sm:gap-3">
                {breadcrumbs && breadcrumbs.length > 0 && (
                    <ol className="flex flex-wrap items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                        {breadcrumbs.map((crumb, index) => (
                            <li key={crumb.label} className="flex items-center gap-1.5">
                                {index > 0 && <span>/</span>}
                                {crumb.href ? (
                                    <Link
                                        href={crumb.href}
                                        className="text-brand hover:underline"
                                    >
                                        {crumb.label}
                                    </Link>
                                ) : (
                                    <span className="font-medium text-slate-700 dark:text-slate-200">
                                        {crumb.label}
                                    </span>
                                )}
                            </li>
                        ))}
                    </ol>
                )}
                {headerActions}
            </div>
        </div>
    );
}
