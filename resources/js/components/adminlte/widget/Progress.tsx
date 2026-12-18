import React from 'react';
import {
    type AdminlteSize,
    type AdminlteTheme,
    cn,
    PROGRESS_BAR_CLASSES,
} from '../theme';

export interface AdminlteProgressProps {
    value?: number;
    max?: number;
    theme?: AdminlteTheme;
    size?: AdminlteSize;
    striped?: boolean;
    animated?: boolean;
    vertical?: boolean;
    withLabel?: boolean;
    className?: string;
    children?: React.ReactNode;
}

const HEIGHT_CLASSES: Record<AdminlteSize, string> = {
    xs: 'h-1.5',
    sm: 'h-2.5',
    md: 'h-4',
    lg: 'h-6',
};

export function Progress({
    value = 0,
    max = 100,
    theme = 'teal',
    size = 'sm',
    striped = false,
    animated = false,
    vertical = false,
    withLabel = false,
    className,
    children,
}: AdminlteProgressProps) {
    const safeMax = max > 0 ? max : 100;
    const pct = Math.max(0, Math.min(100, Math.round((value / safeMax) * 100)));

    if (vertical) {
        return (
            <div
                role="progressbar"
                aria-valuenow={value}
                aria-valuemin={0}
                aria-valuemax={safeMax}
                className={cn(
                    'flex h-36 w-5 flex-col justify-end overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700',
                    className,
                )}
            >
                <div
                    className={cn(
                        'w-full transition-all duration-300',
                        PROGRESS_BAR_CLASSES[theme],
                        animated && 'animate-pulse',
                    )}
                    style={{ height: `${pct}%` }}
                />
            </div>
        );
    }

    return (
        <div
            role="progressbar"
            aria-valuenow={value}
            aria-valuemin={0}
            aria-valuemax={safeMax}
            className={cn(
                'w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700',
                HEIGHT_CLASSES[size],
                className,
            )}
        >
            <div
                className={cn(
                    'flex h-full items-center justify-center rounded-full text-[10px] font-semibold text-white transition-all duration-300',
                    PROGRESS_BAR_CLASSES[theme],
                    striped &&
                        'bg-[linear-gradient(45deg,rgba(255,255,255,.18)_25%,transparent_25%,transparent_50%,rgba(255,255,255,.18)_50%,rgba(255,255,255,.18)_75%,transparent_75%,transparent)] bg-[length:1rem_1rem]',
                    animated && 'animate-pulse',
                )}
                style={{ width: `${pct}%` }}
            >
                {children ?? (withLabel ? `${pct}%` : null)}
            </div>
        </div>
    );
}
