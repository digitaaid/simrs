import React from 'react';
import {
    type AdminlteTheme,
    CALLOUT_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface AdminlteCalloutProps {
    theme?: AdminlteTheme;
    title?: React.ReactNode;
    icon?: React.ReactNode | string;
    className?: string;
    titleClass?: string;
    children?: React.ReactNode;
}

export function Callout({
    theme = 'info',
    title,
    icon,
    className,
    titleClass,
    children,
}: AdminlteCalloutProps) {
    return (
        <div
            className={cn(
                'rounded-r-xl border border-slate-200 px-4 py-3 text-xs text-slate-700 shadow-2xs dark:border-slate-800 dark:text-slate-200',
                CALLOUT_THEME_CLASSES[theme],
                className,
            )}
        >
            {title && (
                <h5
                    className={cn(
                        'mb-1 flex items-center gap-2 text-sm font-semibold text-slate-900 dark:text-slate-100',
                        titleClass,
                    )}
                >
                    {renderAdminlteIcon(icon)}
                    <span>{title}</span>
                </h5>
            )}
            {children && <div className="leading-relaxed">{children}</div>}
        </div>
    );
}
