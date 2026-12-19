import React from 'react';
import { Link } from '@inertiajs/react';
import {
    type AdminlteTheme,
    BADGE_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface AdminlteProfileRowItemProps {
    title: React.ReactNode;
    text?: React.ReactNode;
    icon?: React.ReactNode | string;
    badge?: React.ReactNode;
    theme?: AdminlteTheme;
    url?: string;
    className?: string;
}

export function ProfileRowItem({
    title,
    text,
    icon,
    badge,
    theme = 'teal',
    url,
    className,
}: AdminlteProfileRowItemProps) {
    const isInternal = Boolean(url && url.startsWith('/') && !url.startsWith('//'));

    const inner = (
        <div
            className={cn(
                'flex items-center justify-between gap-3 border-b border-slate-100 py-2.5 text-xs last:border-b-0 dark:border-slate-800',
                url && 'rounded-md px-2 transition hover:bg-slate-50 dark:hover:bg-slate-800/60',
                className,
            )}
        >
            <div className="flex min-w-0 items-center gap-2 text-slate-600 dark:text-slate-300">
                {renderAdminlteIcon(icon)}
                <span className="truncate font-medium">{title}</span>
            </div>

            <div className="shrink-0 font-semibold text-slate-900 dark:text-slate-100">
                {badge !== undefined ? (
                    <span
                        className={cn(
                            'inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold',
                            BADGE_THEME_CLASSES[theme],
                        )}
                    >
                        {badge}
                    </span>
                ) : (
                    text
                )}
            </div>
        </div>
    );

    if (!url) {
        return inner;
    }

    return isInternal ? <Link href={url}>{inner}</Link> : <a href={url}>{inner}</a>;
}
