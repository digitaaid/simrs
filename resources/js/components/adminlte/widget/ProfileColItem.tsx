import React from 'react';
import { Link } from '@inertiajs/react';
import {
    type AdminlteTheme,
    BADGE_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface AdminlteProfileColItemProps {
    title: React.ReactNode;
    text?: React.ReactNode;
    icon?: React.ReactNode | string;
    badge?: React.ReactNode;
    theme?: AdminlteTheme;
    url?: string;
    className?: string;
}

export function ProfileColItem({
    title,
    text,
    icon,
    badge,
    theme = 'teal',
    url,
    className,
}: AdminlteProfileColItemProps) {
    const isInternal = Boolean(url && url.startsWith('/') && !url.startsWith('//'));

    const inner = (
        <div
            className={cn(
                'flex flex-col items-center justify-center rounded-lg px-2 py-2 text-center transition',
                url && 'hover:bg-slate-50 dark:hover:bg-slate-800/60',
                className,
            )}
        >
            {icon && (
                <div className="mb-1 text-slate-500 dark:text-slate-400">
                    {renderAdminlteIcon(icon)}
                </div>
            )}
            <div className="text-sm font-bold text-slate-900 tabular-nums dark:text-slate-100">
                {badge !== undefined ? (
                    <span
                        className={cn(
                            'inline-flex rounded-full px-2 py-0.5 text-xs font-semibold',
                            BADGE_THEME_CLASSES[theme],
                        )}
                    >
                        {badge}
                    </span>
                ) : (
                    text
                )}
            </div>
            <div className="mt-0.5 text-[11px] font-medium text-slate-500 uppercase dark:text-slate-400">
                {title}
            </div>
        </div>
    );

    if (!url) {
        return inner;
    }

    return isInternal ? <Link href={url}>{inner}</Link> : <a href={url}>{inner}</a>;
}
