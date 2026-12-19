import React, { useState } from 'react';
import {
    ChevronDownIcon,
    MaximizeIcon,
    MinimizeIcon,
    XIcon,
} from '@/components/layout/Icons';
import {
    type AdminlteTheme,
    cn,
    OUTLINE_BORDER_TOP_CLASSES,
    renderAdminlteIcon,
    SOLID_THEME_CLASSES,
} from '../theme';

export interface AdminlteCardProps {
    title?: React.ReactNode;
    icon?: React.ReactNode | string;
    theme?: AdminlteTheme;
    themeMode?: 'full' | 'outline';
    collapsible?: boolean;
    collapsed?: boolean;
    removable?: boolean;
    maximizable?: boolean;
    disabled?: boolean;
    headerClass?: string;
    bodyClass?: string;
    footerClass?: string;
    toolsSlot?: React.ReactNode;
    footerSlot?: React.ReactNode;
    className?: string;
    children?: React.ReactNode;
}

export function Card({
    title,
    icon,
    theme,
    themeMode = 'outline',
    collapsible = false,
    collapsed = false,
    removable = false,
    maximizable = false,
    disabled = false,
    headerClass,
    bodyClass,
    footerClass,
    toolsSlot,
    footerSlot,
    className,
    children,
}: AdminlteCardProps) {
    const [isCollapsed, setIsCollapsed] = useState(collapsed);
    const [isRemoved, setIsRemoved] = useState(false);
    const [isMaximized, setIsMaximized] = useState(false);

    if (isRemoved) {
        return null;
    }

    const isFullTheme = Boolean(theme) && themeMode === 'full';
    const isOutlineTheme = Boolean(theme) && themeMode === 'outline';
    const hasHeader = Boolean(
        title || icon || toolsSlot || collapsible || removable || maximizable,
    );

    return (
        <section
            className={cn(
                'relative overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs transition-all dark:border-slate-800 dark:bg-slate-900',
                isOutlineTheme && theme && OUTLINE_BORDER_TOP_CLASSES[theme],
                isMaximized &&
                    'fixed inset-4 z-50 flex flex-col overflow-auto shadow-2xl',
                className,
            )}
        >
            {hasHeader && (
                <div
                    className={cn(
                        'flex items-center justify-between gap-2 border-b border-slate-200 px-4 py-3 dark:border-slate-800',
                        isFullTheme && theme
                            ? SOLID_THEME_CLASSES[theme]
                            : 'bg-slate-50/70 text-slate-800 dark:bg-slate-800/50 dark:text-slate-100',
                        headerClass,
                    )}
                >
                    <h3 className="flex min-w-0 items-center gap-2 text-sm font-semibold">
                        {renderAdminlteIcon(icon)}
                        <span className="truncate">{title}</span>
                    </h3>

                    <div className="flex shrink-0 items-center gap-1">
                        {toolsSlot}
                        {collapsible && (
                            <button
                                type="button"
                                onClick={() => setIsCollapsed((prev) => !prev)}
                                aria-label={isCollapsed ? 'Perluas kartu' : 'Lipat kartu'}
                                className="rounded-md p-1 opacity-75 transition hover:bg-black/10 hover:opacity-100 dark:hover:bg-white/10"
                            >
                                <ChevronDownIcon
                                    className={cn(
                                        'h-4 w-4 transition-transform',
                                        isCollapsed && '-rotate-90',
                                    )}
                                />
                            </button>
                        )}
                        {maximizable && (
                            <button
                                type="button"
                                onClick={() => setIsMaximized((prev) => !prev)}
                                aria-label={isMaximized ? 'Perkecil kartu' : 'Perbesar kartu'}
                                className="rounded-md p-1 opacity-75 transition hover:bg-black/10 hover:opacity-100 dark:hover:bg-white/10"
                            >
                                {isMaximized ? (
                                    <MinimizeIcon className="h-4 w-4" />
                                ) : (
                                    <MaximizeIcon className="h-4 w-4" />
                                )}
                            </button>
                        )}
                        {removable && (
                            <button
                                type="button"
                                onClick={() => setIsRemoved(true)}
                                aria-label="Tutup kartu"
                                className="rounded-md p-1 opacity-75 transition hover:bg-black/10 hover:opacity-100 dark:hover:bg-white/10"
                            >
                                <XIcon className="h-4 w-4" />
                            </button>
                        )}
                    </div>
                </div>
            )}

            {!isCollapsed && (
                <>
                    <div className={cn('relative p-4 text-xs', bodyClass)}>
                        {children}
                        {disabled && (
                            <div
                                aria-hidden="true"
                                className="absolute inset-0 z-10 flex items-center justify-center bg-slate-900/20 backdrop-blur-[1px]"
                            />
                        )}
                    </div>

                    {footerSlot && (
                        <div
                            className={cn(
                                'border-t border-slate-200 bg-slate-50/70 px-4 py-2.5 text-xs dark:border-slate-800 dark:bg-slate-800/40',
                                footerClass,
                            )}
                        >
                            {footerSlot}
                        </div>
                    )}
                </>
            )}
        </section>
    );
}
