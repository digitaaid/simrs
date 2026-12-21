import React from 'react';
import {
    type AdminlteButtonTheme,
    type AdminlteSize,
    BUTTON_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface AdminlteButtonProps
    extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    label?: React.ReactNode;
    theme?: AdminlteButtonTheme;
    icon?: React.ReactNode | string;
    size?: AdminlteSize;
    block?: boolean;
    loading?: boolean;
}

const BUTTON_SIZE_CLASSES: Record<AdminlteSize, string> = {
    xs: 'min-h-6 px-2 py-0.5 text-[11px]',
    sm: 'min-h-7 px-2 py-0.5 text-[11px]',
    md: 'min-h-8 px-2.5 py-1 text-xs sm:min-h-7',
    lg: 'min-h-10 px-4 py-2 text-sm',
};

export function Button({
    label,
    theme = 'default',
    icon,
    size = 'md',
    block = false,
    loading = false,
    disabled,
    type = 'button',
    className,
    children,
    ...rest
}: AdminlteButtonProps) {
    return (
        <button
            type={type}
            disabled={disabled || loading}
            className={cn(
                'inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-60',
                BUTTON_THEME_CLASSES[theme],
                BUTTON_SIZE_CLASSES[size],
                block && 'w-full',
                className,
            )}
            {...rest}
        >
            {loading ? (
                <span
                    className="h-3.5 w-3.5 animate-spin rounded-full border-2 border-current border-t-transparent"
                    aria-hidden="true"
                />
            ) : (
                renderAdminlteIcon(icon)
            )}
            {label ?? children}
        </button>
    );
}
