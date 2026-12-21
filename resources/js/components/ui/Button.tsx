import React from 'react';

export type ButtonVariant = 'primary' | 'secondary' | 'danger' | 'outline' | 'ghost';
export type ButtonSize = 'xs' | 'sm' | 'md';

export interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: ButtonVariant;
    size?: ButtonSize;
    loading?: boolean;
    icon?: React.ReactNode;
}

const VARIANT_CLASSES: Record<ButtonVariant, string> = {
    primary:
        'bg-brand text-white hover:bg-brand-hover focus-visible:ring-brand-ring border border-transparent',
    secondary:
        'border border-slate-300 bg-surface text-slate-700 hover:bg-slate-100 focus-visible:ring-slate-400 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800',
    danger:
        'bg-rose-600 text-white hover:bg-rose-500 focus-visible:ring-rose-500 border border-transparent',
    outline:
        'border border-brand text-brand bg-transparent hover:bg-brand-soft focus-visible:ring-brand-ring',
    ghost:
        'border border-transparent bg-transparent text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus-visible:ring-slate-400 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white',
};

const SIZE_CLASSES: Record<ButtonSize, string> = {
    xs: 'min-h-8 px-2.5 py-1 text-[11px] sm:min-h-7',
    sm: 'min-h-9 px-3 py-1.5 text-xs sm:min-h-8',
    md: 'min-h-10 px-3.5 py-2 text-xs sm:min-h-9 sm:py-1.5',
};

export function Button({
    variant = 'primary',
    size = 'md',
    loading = false,
    disabled = false,
    icon,
    type = 'button',
    className = '',
    children,
    ...props
}: ButtonProps) {
    const isDisabled = disabled || loading;

    return (
        <button
            type={type}
            disabled={isDisabled}
            aria-busy={loading || undefined}
            className={`inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg font-medium transition focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-60 ${VARIANT_CLASSES[variant]} ${SIZE_CLASSES[size]} ${className}`}
            {...props}
        >
            {loading ? (
                <span
                    className="h-3.5 w-3.5 animate-spin rounded-full border-2 border-current border-t-transparent"
                    aria-hidden="true"
                />
            ) : (
                icon
            )}
            {children}
        </button>
    );
}
