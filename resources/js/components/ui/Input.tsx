import React from 'react';

const BASE_CONTROL_CLASS =
    'min-h-11 w-full rounded-lg border bg-white px-3 py-2 text-base text-slate-900 placeholder:text-slate-400 focus:ring-1 focus:outline-none disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 dark:bg-slate-800 dark:text-slate-100 dark:disabled:bg-slate-900 sm:min-h-9 sm:py-1.5 sm:text-xs';

const NORMAL_BORDER =
    'border-slate-300 focus:border-brand focus:ring-brand-ring dark:border-slate-700';
const ERROR_BORDER =
    'border-rose-400 focus:border-rose-500 focus:ring-rose-500 dark:border-rose-600';

export interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
    hasError?: boolean;
}

export const Input = React.forwardRef<HTMLInputElement, InputProps>(function Input(
    { hasError = false, className = '', ...props },
    ref,
) {
    return (
        <input
            ref={ref}
            aria-invalid={hasError || undefined}
            className={`${BASE_CONTROL_CLASS} ${hasError ? ERROR_BORDER : NORMAL_BORDER} ${className}`}
            {...props}
        />
    );
});

export interface SelectProps extends React.SelectHTMLAttributes<HTMLSelectElement> {
    hasError?: boolean;
}

export const Select = React.forwardRef<HTMLSelectElement, SelectProps>(function Select(
    { hasError = false, className = '', children, ...props },
    ref,
) {
    return (
        <select
            ref={ref}
            aria-invalid={hasError || undefined}
            className={`${BASE_CONTROL_CLASS} ${hasError ? ERROR_BORDER : NORMAL_BORDER} ${className}`}
            {...props}
        >
            {children}
        </select>
    );
});

export interface TextareaProps extends React.TextareaHTMLAttributes<HTMLTextAreaElement> {
    hasError?: boolean;
}

export const Textarea = React.forwardRef<HTMLTextAreaElement, TextareaProps>(function Textarea(
    { hasError = false, className = '', rows = 3, ...props },
    ref,
) {
    return (
        <textarea
            ref={ref}
            rows={rows}
            aria-invalid={hasError || undefined}
            className={`${BASE_CONTROL_CLASS} min-h-20 ${hasError ? ERROR_BORDER : NORMAL_BORDER} ${className}`}
            {...props}
        />
    );
});
