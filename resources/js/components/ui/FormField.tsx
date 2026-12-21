import React from 'react';

interface FormFieldProps {
    label: string;
    htmlFor?: string;
    required?: boolean;
    hint?: string;
    error?: string;
    children: React.ReactNode;
}

export const riltInputClass =
    'min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base text-slate-900 placeholder:text-slate-400 focus:border-brand focus:ring-1 focus:ring-brand-ring focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 sm:min-h-9 sm:py-1.5 sm:text-xs';

export const riltButtonPrimaryClass =
    'inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-brand px-2.5 py-1 text-xs font-medium text-white transition hover:bg-brand-hover disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7 sm:py-1';

export const riltButtonSecondaryClass =
    'inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 sm:min-h-7 sm:py-1';

export const riltButtonDangerClass =
    'inline-flex min-h-8 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-rose-600 px-2.5 py-1 text-xs font-medium text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-60 sm:min-h-7 sm:py-1';

export const riltButtonXsSecondaryClass =
    'inline-flex min-h-6 cursor-pointer items-center justify-center gap-1 rounded-md border border-slate-300 bg-white px-2 py-0.5 text-[11px] font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700';

export function FormField({
    label,
    htmlFor,
    required = false,
    hint,
    error,
    children,
}: FormFieldProps) {
    return (
        <div>
            <label
                htmlFor={htmlFor}
                className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
            >
                {label}
                {required && <span className="ml-0.5 text-rose-500">*</span>}
            </label>
            {children}
            {hint && !error && (
                <p className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{hint}</p>
            )}
            {error && <p className="mt-1 text-[11px] text-rose-600 dark:text-rose-400">{error}</p>}
        </div>
    );
}
