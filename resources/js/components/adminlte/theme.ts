import React from 'react';

export type AdminlteTheme =
    | 'primary'
    | 'secondary'
    | 'success'
    | 'danger'
    | 'warning'
    | 'info'
    | 'dark'
    | 'light'
    | 'default'
    | 'teal'
    | 'indigo'
    | 'purple'
    | 'pink'
    | 'orange';

export type AdminlteButtonTheme =
    | AdminlteTheme
    | 'outline-primary'
    | 'outline-secondary'
    | 'outline-success'
    | 'outline-danger'
    | 'outline-warning'
    | 'outline-info'
    | 'outline-dark'
    | 'outline-light'
    | 'outline-teal';

export type AdminlteSize = 'xs' | 'sm' | 'md' | 'lg';
export type AdminlteInputSize = 'sm' | 'md' | 'lg';

export function cn(...parts: Array<string | false | null | undefined>): string {
    return parts.filter(Boolean).join(' ');
}

/**
 * Render icon from either a ReactNode or a FontAwesome / CSS class string
 * (e.g. "fas fa-users") so Blade-familiar props work out of the box.
 */
export function renderAdminlteIcon(
    icon?: React.ReactNode | string,
    extraClass?: string,
): React.ReactNode {
    if (!icon) {
        return null;
    }

    if (typeof icon === 'string') {
        return React.createElement('i', {
            className: cn(icon, extraClass),
            'aria-hidden': true,
        });
    }

    return icon;
}

export const SOLID_THEME_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'bg-sky-600 text-white',
    secondary: 'bg-slate-600 text-white',
    success: 'bg-emerald-600 text-white',
    danger: 'bg-rose-600 text-white',
    warning: 'bg-amber-500 text-slate-950',
    info: 'bg-cyan-600 text-white',
    dark: 'bg-slate-800 text-white dark:bg-slate-950',
    light: 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-100',
    default: 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-100',
    teal: 'bg-teal-600 text-white',
    indigo: 'bg-indigo-600 text-white',
    purple: 'bg-purple-600 text-white',
    pink: 'bg-pink-600 text-white',
    orange: 'bg-orange-500 text-white',
};

export const BADGE_THEME_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200',
    secondary: 'bg-slate-200 text-slate-800 dark:bg-slate-700 dark:text-slate-200',
    success: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200',
    danger: 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200',
    warning: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200',
    info: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/50 dark:text-cyan-200',
    dark: 'bg-slate-800 text-white dark:bg-slate-700 dark:text-slate-100',
    light: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
    default: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
    teal: 'bg-teal-100 text-teal-800 dark:bg-teal-900/50 dark:text-teal-200',
    indigo: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200',
    purple: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200',
    pink: 'bg-pink-100 text-pink-800 dark:bg-pink-900/50 dark:text-pink-200',
    orange: 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-200',
};

export const OUTLINE_BORDER_TOP_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'border-t-2 border-t-sky-600',
    secondary: 'border-t-2 border-t-slate-500',
    success: 'border-t-2 border-t-emerald-600',
    danger: 'border-t-2 border-t-rose-600',
    warning: 'border-t-2 border-t-amber-500',
    info: 'border-t-2 border-t-cyan-600',
    dark: 'border-t-2 border-t-slate-800 dark:border-t-slate-400',
    light: 'border-t-2 border-t-slate-300 dark:border-t-slate-600',
    default: 'border-t-2 border-t-slate-300 dark:border-t-slate-600',
    teal: 'border-t-2 border-t-teal-600',
    indigo: 'border-t-2 border-t-indigo-600',
    purple: 'border-t-2 border-t-purple-600',
    pink: 'border-t-2 border-t-pink-600',
    orange: 'border-t-2 border-t-orange-500',
};

export const CALLOUT_THEME_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'border-l-4 border-l-sky-600 bg-sky-50/60 dark:bg-sky-950/30',
    secondary: 'border-l-4 border-l-slate-500 bg-slate-50 dark:bg-slate-800/50',
    success: 'border-l-4 border-l-emerald-600 bg-emerald-50/60 dark:bg-emerald-950/30',
    danger: 'border-l-4 border-l-rose-600 bg-rose-50/60 dark:bg-rose-950/30',
    warning: 'border-l-4 border-l-amber-500 bg-amber-50/60 dark:bg-amber-950/30',
    info: 'border-l-4 border-l-cyan-600 bg-cyan-50/60 dark:bg-cyan-950/30',
    dark: 'border-l-4 border-l-slate-800 bg-slate-100 dark:border-l-slate-400 dark:bg-slate-800/70',
    light: 'border-l-4 border-l-slate-300 bg-slate-50 dark:bg-slate-800/40',
    default: 'border-l-4 border-l-slate-400 bg-white dark:bg-slate-900',
    teal: 'border-l-4 border-l-teal-600 bg-teal-50/60 dark:bg-teal-950/30',
    indigo: 'border-l-4 border-l-indigo-600 bg-indigo-50/60 dark:bg-indigo-950/30',
    purple: 'border-l-4 border-l-purple-600 bg-purple-50/60 dark:bg-purple-950/30',
    pink: 'border-l-4 border-l-pink-600 bg-pink-50/60 dark:bg-pink-950/30',
    orange: 'border-l-4 border-l-orange-500 bg-orange-50/60 dark:bg-orange-950/30',
};

export const ALERT_THEME_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-100',
    secondary: 'border-slate-300 bg-slate-100 text-slate-800 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100',
    success: 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-100',
    danger: 'border-rose-200 bg-rose-50 text-rose-900 dark:border-rose-800/60 dark:bg-rose-950/50 dark:text-rose-100',
    warning: 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-100',
    info: 'border-cyan-200 bg-cyan-50 text-cyan-900 dark:border-cyan-800/60 dark:bg-cyan-950/50 dark:text-cyan-100',
    dark: 'border-slate-700 bg-slate-800 text-white dark:border-slate-700 dark:bg-slate-900',
    light: 'border-slate-200 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
    default: 'border-slate-200 bg-slate-50 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
    teal: 'border-teal-200 bg-teal-50 text-teal-900 dark:border-teal-800/60 dark:bg-teal-950/50 dark:text-teal-100',
    indigo: 'border-indigo-200 bg-indigo-50 text-indigo-900 dark:border-indigo-800/60 dark:bg-indigo-950/50 dark:text-indigo-100',
    purple: 'border-purple-200 bg-purple-50 text-purple-900 dark:border-purple-800/60 dark:bg-purple-950/50 dark:text-purple-100',
    pink: 'border-pink-200 bg-pink-50 text-pink-900 dark:border-pink-800/60 dark:bg-pink-950/50 dark:text-pink-100',
    orange: 'border-orange-200 bg-orange-50 text-orange-900 dark:border-orange-800/60 dark:bg-orange-950/50 dark:text-orange-100',
};

export const PROGRESS_BAR_CLASSES: Record<AdminlteTheme, string> = {
    primary: 'bg-sky-600',
    secondary: 'bg-slate-600',
    success: 'bg-emerald-600',
    danger: 'bg-rose-600',
    warning: 'bg-amber-500',
    info: 'bg-cyan-600',
    dark: 'bg-slate-800 dark:bg-slate-400',
    light: 'bg-slate-400',
    default: 'bg-teal-600',
    teal: 'bg-teal-600',
    indigo: 'bg-indigo-600',
    purple: 'bg-purple-600',
    pink: 'bg-pink-600',
    orange: 'bg-orange-500',
};

export const BUTTON_THEME_CLASSES: Record<AdminlteButtonTheme, string> = {
    primary: 'bg-sky-600 text-white hover:bg-sky-500 focus-visible:ring-sky-500',
    secondary: 'bg-slate-600 text-white hover:bg-slate-500 focus-visible:ring-slate-500',
    success: 'bg-emerald-600 text-white hover:bg-emerald-500 focus-visible:ring-emerald-500',
    danger: 'bg-rose-600 text-white hover:bg-rose-500 focus-visible:ring-rose-500',
    warning: 'bg-amber-500 text-slate-950 hover:bg-amber-400 focus-visible:ring-amber-500',
    info: 'bg-cyan-600 text-white hover:bg-cyan-500 focus-visible:ring-cyan-500',
    dark: 'bg-slate-800 text-white hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 focus-visible:ring-slate-500',
    light: 'border border-slate-200 bg-slate-100 text-slate-800 hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700',
    default: 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',
    teal: 'bg-teal-600 text-white hover:bg-teal-500 focus-visible:ring-teal-500',
    indigo: 'bg-indigo-600 text-white hover:bg-indigo-500 focus-visible:ring-indigo-500',
    purple: 'bg-purple-600 text-white hover:bg-purple-500 focus-visible:ring-purple-500',
    pink: 'bg-pink-600 text-white hover:bg-pink-500 focus-visible:ring-pink-500',
    orange: 'bg-orange-500 text-white hover:bg-orange-400 focus-visible:ring-orange-500',
    'outline-primary': 'border border-sky-600 text-sky-600 hover:bg-sky-600 hover:text-white dark:border-sky-500 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white',
    'outline-secondary': 'border border-slate-400 text-slate-700 hover:bg-slate-600 hover:text-white dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-700',
    'outline-success': 'border border-emerald-600 text-emerald-600 hover:bg-emerald-600 hover:text-white dark:border-emerald-500 dark:text-emerald-400 dark:hover:bg-emerald-500 dark:hover:text-white',
    'outline-danger': 'border border-rose-600 text-rose-600 hover:bg-rose-600 hover:text-white dark:border-rose-500 dark:text-rose-400 dark:hover:bg-rose-500 dark:hover:text-white',
    'outline-warning': 'border border-amber-500 text-amber-600 hover:bg-amber-500 hover:text-slate-950 dark:border-amber-400 dark:text-amber-400 dark:hover:bg-amber-400 dark:hover:text-slate-950',
    'outline-info': 'border border-cyan-600 text-cyan-600 hover:bg-cyan-600 hover:text-white dark:border-cyan-500 dark:text-cyan-400 dark:hover:bg-cyan-500 dark:hover:text-white',
    'outline-dark': 'border border-slate-800 text-slate-800 hover:bg-slate-800 hover:text-white dark:border-slate-400 dark:text-slate-200 dark:hover:bg-slate-700',
    'outline-light': 'border border-slate-300 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800',
    'outline-teal': 'border border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-white dark:border-teal-500 dark:text-teal-400 dark:hover:bg-teal-500 dark:hover:text-white',
};
