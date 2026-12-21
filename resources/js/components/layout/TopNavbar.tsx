import React from 'react';
import { Link, router } from '@inertiajs/react';
import {
    LogOutIcon,
    MaximizeIcon,
    MenuIcon,
    MinimizeIcon,
    MoonIcon,
    PanelLeftCloseIcon,
    PanelLeftOpenIcon,
    SunIcon,
} from '@/components/layout/Icons';
import type { AuthUser } from '@/types';

interface TopNavbarProps {
    appName: string;
    url: string;
    user: AuthUser | null;
    layoutFixedNavbar: boolean;
    sidebarCollapsed: boolean;
    isFullscreen: boolean;
    isDark: boolean;
    onOpenMobileSidebar: () => void;
    onToggleSidebarCollapse: () => void;
    onToggleFullscreen: () => void;
    onToggleTheme: () => void;
    onLogout: () => void;
}

export function TopNavbar({
    appName,
    url,
    user,
    layoutFixedNavbar,
    sidebarCollapsed,
    isFullscreen,
    isDark,
    onOpenMobileSidebar,
    onToggleSidebarCollapse,
    onToggleFullscreen,
    onToggleTheme,
    onLogout,
}: TopNavbarProps) {
    return (
        <header
            className={`${
                layoutFixedNavbar ? 'sticky top-0' : 'relative'
            } z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-line bg-white/95 px-3 backdrop-blur dark:bg-slate-900/95 sm:px-6`}
        >
            <div className="flex min-w-0 items-center gap-2.5 sm:gap-3">
                <button
                    type="button"
                    onClick={onOpenMobileSidebar}
                    className="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden"
                    aria-label="Buka menu"
                >
                    <MenuIcon className="h-4 w-4" />
                </button>
                <button
                    type="button"
                    onClick={onToggleSidebarCollapse}
                    className="hidden cursor-pointer rounded-lg border border-slate-200 p-1.5 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white lg:inline-flex"
                    title={
                        sidebarCollapsed
                            ? 'Perluas sidebar'
                            : 'Perkecil sidebar (ikon saja)'
                    }
                    aria-label={sidebarCollapsed ? 'Perluas sidebar' : 'Perkecil sidebar'}
                    aria-expanded={!sidebarCollapsed}
                >
                    {sidebarCollapsed ? (
                        <PanelLeftOpenIcon className="h-4 w-4" />
                    ) : (
                        <PanelLeftCloseIcon className="h-4 w-4" />
                    )}
                </button>

                <span className="truncate text-xs font-semibold text-slate-700 dark:text-slate-200 sm:hidden">
                    {appName}
                </span>

                <nav
                    aria-label="Navigasi cepat"
                    className="hidden items-center gap-4 text-xs font-medium text-slate-600 dark:text-slate-300 sm:flex"
                >
                    <a
                        href="/home"
                        className="inline-flex min-h-9 items-center transition hover:text-brand"
                    >
                        Dashboard (AdminLTE)
                    </a>
                    <Link
                        href="/rilt"
                        className="inline-flex min-h-9 items-center transition hover:text-brand"
                    >
                        RILT Base
                    </Link>
                </nav>
            </div>

            <div className="flex shrink-0 items-center gap-1.5 sm:gap-2">
                {user && (
                    <button
                        type="button"
                        onClick={() =>
                            router.post('/ui-mode/switch', {
                                mode: 'livewire',
                                from: url,
                            })
                        }
                        title="Beralih ke Mode Livewire (AdminLTE)"
                        aria-label="Beralih ke Mode Livewire"
                        className="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg border border-brand-soft-border bg-brand-soft px-2.5 py-1.5 text-xs font-semibold text-brand-soft-text transition hover:opacity-90 lg:min-h-0"
                    >
                        <span className="inline-block h-2 w-2 rounded-full bg-brand" />
                        <span className="hidden sm:inline">Mode Livewire</span>
                    </button>
                )}

                <button
                    type="button"
                    onClick={onToggleFullscreen}
                    title={isFullscreen ? 'Keluar layar penuh' : 'Layar penuh'}
                    aria-label={isFullscreen ? 'Keluar layar penuh' : 'Layar penuh'}
                    className="hidden cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white sm:inline-flex lg:p-1.5"
                >
                    {isFullscreen ? (
                        <MinimizeIcon className="h-3.5 w-3.5" />
                    ) : (
                        <MaximizeIcon className="h-3.5 w-3.5" />
                    )}
                </button>

                <button
                    type="button"
                    onClick={onToggleTheme}
                    title={isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'}
                    aria-label={isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'}
                    className="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:hover:text-white lg:min-h-0"
                >
                    {isDark ? (
                        <>
                            <SunIcon className="h-3.5 w-3.5 text-amber-400" />
                            <span className="hidden sm:inline">Light</span>
                        </>
                    ) : (
                        <>
                            <MoonIcon className="h-3.5 w-3.5 text-slate-600" />
                            <span className="hidden sm:inline">Dark</span>
                        </>
                    )}
                </button>

                {user ? (
                    <button
                        type="button"
                        onClick={onLogout}
                        className="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-red-900/60 dark:hover:bg-red-950/50 dark:hover:text-red-400 sm:px-3 lg:min-h-0"
                    >
                        <LogOutIcon className="h-3.5 w-3.5" />
                        <span className="hidden sm:inline">Logout</span>
                    </button>
                ) : (
                    <a
                        href="/login"
                        className="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-brand px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-hover lg:min-h-0"
                    >
                        Login
                    </a>
                )}
            </div>
        </header>
    );
}
