import React from 'react';
import { Link } from '@inertiajs/react';

export interface PaginationLinkItem {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginationProps {
    links: PaginationLinkItem[];
    from?: number | null;
    to?: number | null;
    total?: number | null;
    onNavigate?: (url: string) => void;
    className?: string;
}

function decodeLabel(label: string): string {
    return label
        .replace(/&laquo;/g, '«')
        .replace(/&raquo;/g, '»')
        .replace(/&amp;/g, '&')
        .replace(/<[^>]*>/g, '')
        .trim();
}

export function Pagination({
    links,
    from,
    to,
    total,
    onNavigate,
    className = '',
}: PaginationProps) {
    if (!links || links.length <= 3) {
        return null;
    }

    return (
        <div
            className={`flex flex-col items-center justify-between gap-2 border-t border-line px-4 py-3 text-xs sm:flex-row ${className}`}
        >
            <div className="text-slate-500 dark:text-slate-400">
                {typeof total === 'number' && typeof from === 'number' && typeof to === 'number' ? (
                    <span>
                        Menampilkan <strong className="text-slate-700 dark:text-slate-200">{from}</strong>
                        &ndash;
                        <strong className="text-slate-700 dark:text-slate-200">{to}</strong> dari{' '}
                        <strong className="text-slate-700 dark:text-slate-200">{total}</strong> data
                    </span>
                ) : null}
            </div>

            <nav aria-label="Navigasi halaman" className="flex flex-wrap items-center gap-1">
                {links.map((link, idx) => {
                    const text = decodeLabel(link.label);
                    const baseClass =
                        'inline-flex min-h-8 min-w-8 items-center justify-center rounded-lg px-2.5 text-xs font-medium transition';

                    if (!link.url) {
                        return (
                            <span
                                key={`${idx}-${text}`}
                                className={`${baseClass} cursor-not-allowed text-slate-400 dark:text-slate-600`}
                            >
                                {text}
                            </span>
                        );
                    }

                    if (link.active) {
                        return (
                            <span
                                key={`${idx}-${text}`}
                                aria-current="page"
                                className={`${baseClass} bg-brand text-white shadow-xs`}
                            >
                                {text}
                            </span>
                        );
                    }

                    if (onNavigate) {
                        return (
                            <button
                                key={`${idx}-${text}`}
                                type="button"
                                onClick={() => onNavigate(link.url!)}
                                className={`${baseClass} cursor-pointer border border-slate-200 bg-surface text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800`}
                            >
                                {text}
                            </button>
                        );
                    }

                    return (
                        <Link
                            key={`${idx}-${text}`}
                            href={link.url}
                            preserveScroll
                            className={`${baseClass} border border-slate-200 bg-surface text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800`}
                        >
                            {text}
                        </Link>
                    );
                })}
            </nav>
        </div>
    );
}
