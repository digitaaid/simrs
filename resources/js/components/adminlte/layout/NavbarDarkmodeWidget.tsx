import React from 'react';
import { MoonIcon, SunIcon } from '@/components/layout/Icons';
import { useTheme } from '@/lib/theme';
import { cn, renderAdminlteIcon } from '../theme';

export interface AdminlteNavbarDarkmodeWidgetProps {
    iconEnabled?: React.ReactNode | string;
    iconDisabled?: React.ReactNode | string;
    className?: string;
}

export function NavbarDarkmodeWidget({
    iconEnabled,
    iconDisabled,
    className,
}: AdminlteNavbarDarkmodeWidgetProps) {
    const { isDark, toggleTheme } = useTheme();

    return (
        <button
            type="button"
            onClick={toggleTheme}
            aria-label={isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'}
            title={isDark ? 'Mode Terang' : 'Mode Gelap'}
            className={cn(
                'inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',
                className,
            )}
        >
            {isDark
                ? renderAdminlteIcon(iconEnabled) ?? <SunIcon className="h-4 w-4 text-amber-400" />
                : renderAdminlteIcon(iconDisabled) ?? <MoonIcon className="h-4 w-4" />}
        </button>
    );
}
