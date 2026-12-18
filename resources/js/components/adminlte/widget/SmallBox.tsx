import React from 'react';
import { Link } from '@inertiajs/react';
import {
    type AdminlteTheme,
    cn,
    renderAdminlteIcon,
    SOLID_THEME_CLASSES,
} from '../theme';

export interface AdminlteSmallBoxProps {
    title: React.ReactNode;
    text: React.ReactNode;
    icon?: React.ReactNode | string;
    theme?: AdminlteTheme;
    url?: string;
    urlText?: string;
    loading?: boolean;
    className?: string;
}

export function SmallBox({
    title,
    text,
    icon,
    theme = 'info',
    url,
    urlText = 'Lihat detail',
    loading = false,
    className,
}: AdminlteSmallBoxProps) {
    const isInternalUrl = Boolean(url && url.startsWith('/') && !url.startsWith('//'));

    return (
        <div
            className={cn(
                'relative flex flex-col justify-between overflow-hidden rounded-xl shadow-xs',
                SOLID_THEME_CLASSES[theme],
                className,
            )}
        >
            <div className="relative flex items-start justify-between gap-3 p-4">
                <div className="min-w-0 space-y-1">
                    <div className="text-2xl font-bold tracking-tight tabular-nums">
                        {title}
                    </div>
                    <p className="text-xs font-medium opacity-90">{text}</p>
                </div>

                {icon && (
                    <div className="shrink-0 text-4xl opacity-25">
                        {renderAdminlteIcon(icon)}
                    </div>
                )}
            </div>

            {url &&
                (isInternalUrl ? (
                    <Link
                        href={url}
                        className="flex items-center justify-center gap-1.5 bg-black/15 px-3 py-1.5 text-[11px] font-medium transition hover:bg-black/25"
                    >
                        <span>{urlText}</span>
                        <span aria-hidden="true">→</span>
                    </Link>
                ) : (
                    <a
                        href={url}
                        className="flex items-center justify-center gap-1.5 bg-black/15 px-3 py-1.5 text-[11px] font-medium transition hover:bg-black/25"
                    >
                        <span>{urlText}</span>
                        <span aria-hidden="true">→</span>
                    </a>
                ))}

            {loading && (
                <div className="absolute inset-0 flex items-center justify-center bg-slate-900/40 backdrop-blur-[1px]">
                    <span className="h-6 w-6 animate-spin rounded-full border-2 border-white border-t-transparent" />
                </div>
            )}
        </div>
    );
}
