import React from 'react';
import { type AdminlteInputSize, cn } from '../theme';

export interface InputGroupBaseProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    required?: boolean;
    hint?: React.ReactNode;
    error?: string;
    disableFeedback?: boolean;
    igSize?: AdminlteInputSize;
    fgroupClass?: string;
    labelClass?: string;
    igroupClass?: string;
    prependSlot?: React.ReactNode;
    appendSlot?: React.ReactNode;
    bottomSlot?: React.ReactNode;
}

interface InputGroupProps extends InputGroupBaseProps {
    children: React.ReactNode;
}

export const INPUT_SIZE_CLASSES: Record<AdminlteInputSize, string> = {
    sm: 'min-h-8 px-2.5 py-1 text-xs',
    md: 'min-h-10 px-3 py-2 text-sm sm:min-h-9 sm:py-1.5 sm:text-xs',
    lg: 'min-h-11 px-3.5 py-2.5 text-base',
};

export const ADDON_SIZE_CLASSES: Record<AdminlteInputSize, string> = {
    sm: 'px-2.5 text-xs',
    md: 'px-3 text-xs',
    lg: 'px-3.5 text-sm',
};

export function getAdminlteInputClass(
    igSize: AdminlteInputSize = 'md',
    hasError = false,
    hasPrepend = false,
    hasAppend = false,
    extraClass?: string,
): string {
    return cn(
        'w-full border bg-white text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-1 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 dark:bg-slate-800 dark:text-slate-100 dark:disabled:bg-slate-800/60 dark:disabled:text-slate-400',
        INPUT_SIZE_CLASSES[igSize],
        hasError
            ? 'border-rose-500 focus:border-rose-500 focus:ring-rose-500 dark:border-rose-500'
            : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-700',
        hasPrepend && hasAppend
            ? 'rounded-none'
            : hasPrepend
              ? 'rounded-r-lg rounded-l-none'
              : hasAppend
                ? 'rounded-l-lg rounded-r-none'
                : 'rounded-lg',
        extraClass,
    );
}

export function InputGroup({
    id,
    name,
    label,
    required = false,
    hint,
    error,
    disableFeedback = false,
    igSize = 'md',
    fgroupClass,
    labelClass,
    igroupClass,
    prependSlot,
    appendSlot,
    bottomSlot,
    children,
}: InputGroupProps) {
    const fieldId = id ?? name;

    return (
        <div className={cn('space-y-1', fgroupClass)}>
            {label && (
                <label
                    htmlFor={fieldId}
                    className={cn(
                        'block text-xs font-semibold text-slate-700 dark:text-slate-200',
                        labelClass,
                    )}
                >
                    {label}
                    {required && <span className="ml-0.5 text-rose-500">*</span>}
                </label>
            )}

            <div className={cn('flex w-full items-stretch', igroupClass)}>
                {prependSlot && (
                    <div
                        className={cn(
                            'inline-flex shrink-0 items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-300',
                            ADDON_SIZE_CLASSES[igSize],
                        )}
                    >
                        {prependSlot}
                    </div>
                )}

                <div className="min-w-0 flex-1">{children}</div>

                {appendSlot && (
                    <div
                        className={cn(
                            'inline-flex shrink-0 items-center rounded-r-lg border border-l-0 border-slate-300 bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-300',
                            ADDON_SIZE_CLASSES[igSize],
                        )}
                    >
                        {appendSlot}
                    </div>
                )}
            </div>

            {bottomSlot}

            {hint && (!error || disableFeedback) && (
                <p className="text-[11px] text-slate-500 dark:text-slate-400">{hint}</p>
            )}

            {!disableFeedback && error && (
                <p className="text-[11px] font-medium text-rose-600 dark:text-rose-400">
                    {error}
                </p>
            )}
        </div>
    );
}
