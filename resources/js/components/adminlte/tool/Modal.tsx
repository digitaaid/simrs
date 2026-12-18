import React, { useEffect } from 'react';
import { XIcon } from '@/components/layout/Icons';
import {
    type AdminlteSize,
    type AdminlteTheme,
    cn,
    renderAdminlteIcon,
    SOLID_THEME_CLASSES,
} from '../theme';

export interface AdminlteModalProps {
    open: boolean;
    onClose: () => void;
    title: React.ReactNode;
    icon?: React.ReactNode | string;
    theme?: AdminlteTheme;
    size?: AdminlteSize | 'xl';
    staticBackdrop?: boolean;
    vCentered?: boolean;
    scrollable?: boolean;
    footerSlot?: React.ReactNode;
    children: React.ReactNode;
}

const MODAL_SIZE_CLASSES: Record<AdminlteSize | 'xl', string> = {
    xs: 'sm:max-w-xs',
    sm: 'sm:max-w-md',
    md: 'sm:max-w-lg',
    lg: 'sm:max-w-2xl',
    xl: 'sm:max-w-4xl',
};

export function Modal({
    open,
    onClose,
    title,
    icon,
    theme,
    size = 'md',
    staticBackdrop = false,
    vCentered = true,
    scrollable = true,
    footerSlot,
    children,
}: AdminlteModalProps) {
    useEffect(() => {
        if (!open || typeof document === 'undefined') {
            return;
        }
        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';

        const handleKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape' && !staticBackdrop) {
                onClose();
            }
        };

        window.addEventListener('keydown', handleKeyDown);
        return () => {
            document.body.style.overflow = previousOverflow;
            window.removeEventListener('keydown', handleKeyDown);
        };
    }, [open, onClose, staticBackdrop]);

    if (!open) {
        return null;
    }

    return (
        <div
            className={cn(
                'fixed inset-0 z-50 flex justify-center bg-slate-900/60 p-0 backdrop-blur-[1px] sm:p-4',
                vCentered ? 'items-end sm:items-center' : 'items-start sm:pt-10',
            )}
            role="dialog"
            aria-modal="true"
            onClick={() => !staticBackdrop && onClose()}
        >
            <div
                className={cn(
                    'flex max-h-[90dvh] w-full flex-col overflow-hidden rounded-t-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900 sm:rounded-xl',
                    MODAL_SIZE_CLASSES[size],
                )}
                onClick={(e) => e.stopPropagation()}
            >
                <div
                    className={cn(
                        'flex shrink-0 items-center justify-between gap-3 border-b border-slate-200 px-4 py-3 dark:border-slate-800 sm:px-5',
                        theme
                            ? SOLID_THEME_CLASSES[theme]
                            : 'bg-slate-50/70 text-slate-900 dark:bg-slate-800/50 dark:text-slate-100',
                    )}
                >
                    <h3 className="flex min-w-0 items-center gap-2 text-sm font-semibold sm:text-base">
                        {renderAdminlteIcon(icon)}
                        <span className="truncate">{title}</span>
                    </h3>
                    <button
                        type="button"
                        onClick={onClose}
                        aria-label="Tutup modal"
                        className="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg opacity-80 transition hover:bg-black/10 hover:opacity-100 dark:hover:bg-white/10"
                    >
                        <XIcon className="h-4 w-4" />
                    </button>
                </div>

                <div
                    className={cn(
                        'flex-1 px-4 py-4 text-xs sm:px-5',
                        scrollable && 'overflow-y-auto',
                    )}
                >
                    {children}
                </div>

                {footerSlot && (
                    <div className="flex shrink-0 flex-wrap items-center justify-end gap-2 border-t border-slate-200 bg-slate-50/70 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/40 sm:px-5">
                        {footerSlot}
                    </div>
                )}
            </div>
        </div>
    );
}
