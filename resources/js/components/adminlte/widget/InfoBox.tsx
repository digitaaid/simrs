import React from 'react';
import { Link } from '@inertiajs/react';
import {
    type AdminlteTheme,
    cn,
    PROGRESS_BAR_CLASSES,
    renderAdminlteIcon,
    SOLID_THEME_CLASSES,
} from '../theme';

export interface AdminlteInfoBoxProps {
    title?: React.ReactNode;
    text?: React.ReactNode;
    icon?: React.ReactNode | string;
    iconTheme?: AdminlteTheme;
    theme?: AdminlteTheme;
    progress?: number;
    progressTheme?: AdminlteTheme;
    description?: React.ReactNode;
    url?: string;
    loading?: boolean;
    className?: string;
}

export function InfoBox({
    title,
    text,
    icon,
    iconTheme = 'teal',
    theme,
    progress,
    progressTheme,
    description,
    url,
    loading = false,
    className,
}: AdminlteInfoBoxProps) {
    const isSolid = Boolean(theme);
    const hasProgress = typeof progress === 'number';
    const clampedProgress = hasProgress
        ? Math.max(0, Math.min(100, progress))
        : 0;

    const content = (
        <div
            className={cn(
                'relative flex items-center gap-3.5 overflow-hidden rounded-xl border p-3 shadow-xs transition',
                isSolid && theme
                    ? cn('border-transparent', SOLID_THEME_CLASSES[theme])
                    : 'border-slate-200 bg-white text-slate-800 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100',
                url && 'hover:shadow-md',
                className,
            )}
        >
            {icon && (
                <div
                    className={cn(
                        'flex h-14 w-14 shrink-0 items-center justify-center rounded-xl text-2xl',
                        isSolid ? 'bg-black/15 text-white' : SOLID_THEME_CLASSES[iconTheme],
                    )}
                >
                    {renderAdminlteIcon(icon)}
                </div>
            )}

            <div className="min-w-0 flex-1 space-y-1">
                {title && (
                    <p
                        className={cn(
                            'truncate text-xs font-medium',
                            isSolid ? 'opacity-90' : 'text-slate-500 dark:text-slate-400',
                        )}
                    >
                        {title}
                    </p>
                )}
                {text !== undefined && (
                    <p className="truncate text-lg font-bold tabular-nums">{text}</p>
                )}
                {hasProgress && (
                    <div
                        className={cn(
                            'h-1.5 w-full overflow-hidden rounded-full',
                            isSolid
                                ? 'bg-white/25'
                                : 'bg-slate-200 dark:bg-slate-700',
                        )}
                    >
                        <div
                            className={cn(
                                'h-full rounded-full transition-all',
                                isSolid
                                    ? 'bg-white'
                                    : PROGRESS_BAR_CLASSES[progressTheme ?? iconTheme],
                            )}
                            style={{ width: `${clampedProgress}%` }}
                        />
                    </div>
                )}
                {description && (
                    <p
                        className={cn(
                            'truncate text-[11px]',
                            isSolid ? 'opacity-85' : 'text-slate-500 dark:text-slate-400',
                        )}
                    >
                        {description}
                    </p>
                )}
            </div>

            {loading && (
                <div className="absolute inset-0 flex items-center justify-center bg-slate-900/35 backdrop-blur-[1px]">
                    <span className="h-5 w-5 animate-spin rounded-full border-2 border-white border-t-transparent" />
                </div>
            )}
        </div>
    );

    if (!url) {
        return content;
    }

    const isInternalUrl = url.startsWith('/') && !url.startsWith('//');
    return isInternalUrl ? (
        <Link href={url} className="block">
            {content}
        </Link>
    ) : (
        <a href={url} className="block">
            {content}
        </a>
    );
}
