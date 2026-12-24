import React, {
    type PropsWithChildren,
    useCallback,
    useEffect,
    useMemo,
    useRef,
    useState,
} from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import {
    BreadcrumbBar,
    type BreadcrumbItem,
} from '@/components/layout/BreadcrumbBar';
import { FlashAlerts } from '@/components/layout/FlashAlerts';
import { SidebarNav } from '@/components/layout/SidebarNav';
import { filterSidebarMenu } from '@/components/layout/SidebarMenuSearch';
import {
    ToastContainer,
    type ToastState,
} from '@/components/layout/ToastContainer';
import { TopNavbar } from '@/components/layout/TopNavbar';
import {
    sidebarMenu,
    type SidebarDropdownItem,
    type SidebarLinkItem,
} from '@/config/sidebarMenu';
import { useTheme } from '@/lib/theme';
import {
    RILT_TOAST_EVENT,
    markRiltToastShown,
    setCurrentRiltPageTitle,
    type RiltToastPayload,
    type RiltToastType,
} from '@/lib/toast';
import type { SharedProps } from '@/types';

export type { BreadcrumbItem };

interface AppLayoutProps extends PropsWithChildren {
    title: string;
    subtitle?: string;
    breadcrumbs?: BreadcrumbItem[];
    headerActions?: React.ReactNode;
}

const SIDEBAR_COLLAPSED_STORAGE_KEY = 'simrs.rilt.sidebar_collapsed';

export default function AppLayout({
    title,
    subtitle,
    breadcrumbs,
    headerActions,
    children,
}: AppLayoutProps) {
    const { appName, appLongName, adminlte, auth, flash, errors, riltTheme } =
        usePage<SharedProps>().props;
    const { url } = usePage();
    const { isDark, toggleTheme } = useTheme();

    const sidebarCollapseDefault = adminlte?.sidebarCollapse ?? false;
    const sidebarCollapseRemember = adminlte?.sidebarCollapseRemember ?? true;
    const sidebarMini = adminlte?.sidebarMini ?? 'lg';
    const layoutFixedSidebar = adminlte?.layoutFixedSidebar ?? true;
    const layoutFixedNavbar = adminlte?.layoutFixedNavbar ?? true;
    const layoutBoxed = adminlte?.layoutBoxed ?? false;
    const sidebarNavAccordion = adminlte?.sidebarNavAccordion ?? false;
    const brandLogo = adminlte?.logo ?? 'SIMRS';
    const brandSubtitle = appLongName || brandLogo.replace(/<[^>]*>/g, '') || appName;
    const brandLogoImg = adminlte?.logoImg
        ? `/${adminlte.logoImg.replace(/^\/+/, '')}`
        : '/vendor/adminlte/dist/img/AdminLTELogo.png';
    const brandLogoAlt = adminlte?.logoImgAlt ?? 'SIMRS';
    const pageTitle = `${adminlte?.titlePrefix ?? ''}${title}${adminlte?.titlePostfix ?? ''}`;

    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [sidebarHovered, setSidebarHovered] = useState(false);
    const [isFullscreen, setIsFullscreen] = useState(false);
    const [menuSearch, setMenuSearch] = useState('');
    const [searchSelectedIndex, setSearchSelectedIndex] = useState(0);
    const [toast, setToast] = useState<ToastState | null>(null);
    const toastTimerRef = useRef<number | null>(null);
    const navRef = useRef<HTMLElement>(null);

    const triggerToast = useCallback((type: RiltToastType, message: string) => {
        if (!message.trim()) return;

        markRiltToastShown();
        const id = Date.now() + Math.random();
        setToast({ id, type, message });

        if (toastTimerRef.current !== null) {
            window.clearTimeout(toastTimerRef.current);
        }

        toastTimerRef.current = window.setTimeout(() => {
            setToast((current) => (current?.id === id ? null : current));
            toastTimerRef.current = null;
        }, 5000);
    }, []);

    const [sidebarCollapsed, setSidebarCollapsed] = useState<boolean>(() => {
        if (!sidebarCollapseRemember || typeof window === 'undefined') {
            return sidebarCollapseDefault;
        }
        try {
            const saved = window.localStorage.getItem(SIDEBAR_COLLAPSED_STORAGE_KEY);
            return saved !== null ? saved === '1' : sidebarCollapseDefault;
        } catch {
            return sidebarCollapseDefault;
        }
    });

    const isMiniCollapsed = Boolean(sidebarMini) && sidebarCollapsed;
    const isVisuallyCollapsed = isMiniCollapsed && !sidebarHovered;
    const isSearching = !isVisuallyCollapsed && menuSearch.trim().length > 0;

    useEffect(() => {
        setCurrentRiltPageTitle(title);
    }, [title]);

    useEffect(() => {
        if (!riltTheme?.vars || typeof document === 'undefined') return;
        const root = document.documentElement;
        Object.entries(riltTheme.vars).forEach(([key, value]) => {
            root.style.setProperty(key, value);
        });
    }, [riltTheme]);

    useEffect(() => {
        if (!sidebarCollapseRemember) return;
        try {
            window.localStorage.setItem(
                SIDEBAR_COLLAPSED_STORAGE_KEY,
                sidebarCollapsed ? '1' : '0',
            );
        } catch {
            // Ignore storage errors
        }
    }, [sidebarCollapsed, sidebarCollapseRemember]);

    useEffect(() => {
        const handleFullscreenChange = () => {
            setIsFullscreen(Boolean(document.fullscreenElement));
        };
        document.addEventListener('fullscreenchange', handleFullscreenChange);
        return () => document.removeEventListener('fullscreenchange', handleFullscreenChange);
    }, []);

    useEffect(() => {
        if (!sidebarOpen || typeof document === 'undefined') return;
        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';

        const handleKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape') setSidebarOpen(false);
        };

        window.addEventListener('keydown', handleKeyDown);
        return () => {
            document.body.style.overflow = previousOverflow;
            window.removeEventListener('keydown', handleKeyDown);
        };
    }, [sidebarOpen]);

    const toggleFullscreen = () => {
        if (typeof document === 'undefined') return;
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.().catch(() => {});
        } else {
            document.exitFullscreen?.().catch(() => {});
        }
    };

    useEffect(() => {
        const nextType = flash?.error
            ? 'error'
            : flash?.warning
              ? 'warning'
              : flash?.success
                ? 'success'
                : flash?.info
                  ? 'info'
                  : null;
        const nextMessage =
            flash?.error || flash?.warning || flash?.success || flash?.info || '';
        if (nextType && nextMessage) triggerToast(nextType, nextMessage);
    }, [flash?.success, flash?.error, flash?.warning, flash?.info, triggerToast]);

    useEffect(() => {
        const messages = Object.values(errors ?? {})
            .flatMap((val) => (Array.isArray(val) ? val : [val]))
            .map((val) => (typeof val === 'string' ? val.trim() : ''))
            .filter((val) => val.length > 0);
        if (messages.length === 0) return;

        triggerToast(
            'error',
            messages.length === 1 ? messages[0] : messages.map((msg) => `• ${msg}`).join('\n'),
        );
    }, [errors, triggerToast]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        const handleToastEvent = (event: Event) => {
            const customEvent = event as CustomEvent<RiltToastPayload>;
            if (customEvent.detail?.message) {
                triggerToast(customEvent.detail.type || 'info', customEvent.detail.message);
            }
        };
        window.addEventListener(RILT_TOAST_EVENT, handleToastEvent);
        return () => {
            window.removeEventListener(RILT_TOAST_EVENT, handleToastEvent);
            if (toastTimerRef.current !== null) {
                window.clearTimeout(toastTimerRef.current);
            }
        };
    }, [triggerToast]);

    const isAdmin = Boolean(
        auth.user?.permissions.includes('admin') ||
            auth.user?.roles.some((r) => r.toLowerCase() === 'admin'),
    );

    const hasPermission = useCallback(
        (permission?: string | string[]): boolean => {
            if (!permission) return true;
            if (!auth.user) return false;
            if (isAdmin) return true;
            const userPermissions = auth.user.permissions ?? [];
            const required = Array.isArray(permission) ? permission : [permission];
            return required.some((perm) => userPermissions.includes(perm));
        },
        [auth.user, isAdmin],
    );

    const matchHref = useCallback(
        (target: string) =>
            target === '/'
                ? url === '/'
                : url === target || url.startsWith(`${target}?`) || url.startsWith(`${target}/`),
        [url],
    );

    const matchActivePattern = useCallback(
        (pattern: string) => {
            if (pattern.includes('*')) {
                const escaped = pattern
                    .replace(/[.+?^${}()|[\]\\]/g, '\\$&')
                    .replace(/\*/g, '.*');
                const pathname = url.split('?')[0];
                return (
                    new RegExp(`^${escaped}$`).test(url) ||
                    new RegExp(`^${escaped}$`).test(pathname)
                );
            }
            return matchHref(pattern);
        },
        [url, matchHref],
    );

    const isItemActive = useCallback(
        (item: Pick<SidebarLinkItem, 'href' | 'active' | 'activeAliases'>) =>
            matchHref(item.href) ||
            (item.active?.some(matchActivePattern) ?? false) ||
            (item.activeAliases?.some(matchHref) ?? false),
        [matchHref, matchActivePattern],
    );

    const isDropdownActive = useCallback(
        (section: SidebarDropdownItem): boolean =>
            section.items.some((item) =>
                item.type === 'dropdown' ? isDropdownActive(item) : isItemActive(item),
            ),
        [isItemActive],
    );

    const collectDropdownActiveState = useCallback(
        (
            items: (SidebarDropdownItem | SidebarLinkItem | { type: 'header' })[],
            target: Record<string, boolean>,
        ) => {
            for (const item of items) {
                if (item.type === 'dropdown') {
                    target[item.key] = isDropdownActive(item);
                    collectDropdownActiveState(item.items, target);
                }
            }
        },
        [isDropdownActive],
    );

    const searchResults = useMemo(
        () => (isSearching ? filterSidebarMenu(sidebarMenu, menuSearch, hasPermission) : []),
        [isSearching, menuSearch, hasPermission],
    );

    useEffect(() => {
        setSearchSelectedIndex(0);
    }, [menuSearch]);

    const [openSections, setOpenSections] = useState<Record<string, boolean>>(() => {
        const initial: Record<string, boolean> = {};
        collectDropdownActiveState(sidebarMenu, initial);
        return initial;
    });

    useEffect(() => {
        setOpenSections((prev) => {
            const activeMap: Record<string, boolean> = {};
            collectDropdownActiveState(sidebarMenu, activeMap);
            let changed = false;
            const next = { ...prev };
            for (const [key, active] of Object.entries(activeMap)) {
                if (active && !next[key]) {
                    next[key] = true;
                    changed = true;
                }
            }
            return changed ? next : prev;
        });
    }, [url, collectDropdownActiveState]);

    const shouldScrollToActiveRef = useRef(true);

    useEffect(() => {
        shouldScrollToActiveRef.current = true;
    }, [url, sidebarOpen, sidebarCollapsed, sidebarHovered]);

    useEffect(() => {
        if (!shouldScrollToActiveRef.current || isVisuallyCollapsed) return;
        const nav = navRef.current;
        if (!nav) return;

        const frameId = window.requestAnimationFrame(() => {
            const activeEl = nav.querySelector<HTMLElement>('[data-active="true"]');
            if (!activeEl) {
                const hasPendingActiveDropdown = sidebarMenu.some(
                    (entry) =>
                        entry.type === 'dropdown' &&
                        isDropdownActive(entry) &&
                        !openSections[entry.key],
                );
                if (!hasPendingActiveDropdown) shouldScrollToActiveRef.current = false;
                return;
            }

            const navRect = nav.getBoundingClientRect();
            const elRect = activeEl.getBoundingClientRect();
            if (navRect.height === 0 || elRect.height === 0) return;

            shouldScrollToActiveRef.current = false;
            const isVisible = elRect.top >= navRect.top && elRect.bottom <= navRect.bottom;
            if (!isVisible) {
                const targetScrollTop =
                    nav.scrollTop +
                    (elRect.top - navRect.top) -
                    (navRect.height / 2 - elRect.height / 2);
                nav.scrollTo({ top: Math.max(0, targetScrollTop), behavior: 'auto' });
            }
        });

        return () => window.cancelAnimationFrame(frameId);
    }, [
        url,
        sidebarOpen,
        sidebarCollapsed,
        sidebarHovered,
        isVisuallyCollapsed,
        openSections,
        isDropdownActive,
    ]);

    const handleSearchKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
        if (e.key === 'Escape') {
            setMenuSearch('');
            return;
        }
        if (searchResults.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setSearchSelectedIndex((prev) => (prev + 1) % searchResults.length);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setSearchSelectedIndex(
                (prev) => (prev - 1 + searchResults.length) % searchResults.length,
            );
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const selected = searchResults[searchSelectedIndex] ?? searchResults[0];
            if (!selected) return;

            const { item, isTopLevel } = selected;
            setMenuSearch('');
            setSidebarOpen(false);

            if (item.inertia === false) {
                const target = isTopLevel ? item.target : (item.target ?? '_self');
                if (target === '_blank') {
                    window.open(item.href, '_blank', 'noreferrer');
                } else {
                    window.location.href = item.href;
                }
            } else {
                router.visit(item.href);
            }
        }
    };

    const handleSectionToggle = (key: string) => {
        const shouldOpen =
            isVisuallyCollapsed && typeof window !== 'undefined' && window.innerWidth >= 1024;
        if (shouldOpen) {
            setSidebarCollapsed(false);
            setSidebarHovered(false);
        }
        setOpenSections((prev) => {
            const nextVal = shouldOpen ? true : !prev[key];
            return sidebarNavAccordion ? { [key]: nextVal } : { ...prev, [key]: nextVal };
        });
    };

    return (
        <div
            className={`flex min-h-screen bg-surface-canvas text-slate-900 dark:text-slate-100 ${
                layoutBoxed ? 'mx-auto max-w-7xl shadow-lg' : ''
            }`}
        >
            <Head title={pageTitle} />

            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-[1px] lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            <SidebarNav
                appName={appName}
                brandSubtitle={brandSubtitle}
                brandLogoImg={brandLogoImg}
                brandLogoAlt={brandLogoAlt}
                user={auth.user}
                layoutFixedSidebar={layoutFixedSidebar}
                sidebarMini={sidebarMini}
                sidebarOpen={sidebarOpen}
                sidebarCollapsed={sidebarCollapsed}
                sidebarHovered={sidebarHovered}
                isMiniCollapsed={isMiniCollapsed}
                isVisuallyCollapsed={isVisuallyCollapsed}
                isSearching={isSearching}
                menuSearch={menuSearch}
                searchResults={searchResults}
                searchSelectedIndex={searchSelectedIndex}
                openSections={openSections}
                navRef={navRef}
                hasPermission={hasPermission}
                isItemActive={isItemActive}
                isDropdownActive={isDropdownActive}
                onCloseMobileSidebar={() => setSidebarOpen(false)}
                onHoverChange={setSidebarHovered}
                onMenuSearchChange={setMenuSearch}
                onMenuSearchKeyDown={handleSearchKeyDown}
                onSelectSearchResult={() => {
                    setMenuSearch('');
                    setSidebarOpen(false);
                }}
                onToggleSection={handleSectionToggle}
            />

            <div className="flex min-w-0 flex-1 flex-col">
                <TopNavbar
                    appName={appName}
                    url={url}
                    user={auth.user}
                    layoutFixedNavbar={layoutFixedNavbar}
                    sidebarCollapsed={sidebarCollapsed}
                    isFullscreen={isFullscreen}
                    isDark={isDark}
                    onOpenMobileSidebar={() => setSidebarOpen(true)}
                    onToggleSidebarCollapse={() => {
                        setSidebarHovered(false);
                        setSidebarCollapsed((v) => !v);
                    }}
                    onToggleFullscreen={toggleFullscreen}
                    onToggleTheme={toggleTheme}
                    onLogout={() => router.post('/logout')}
                />

                <main
                    className={`w-full flex-1 px-3 py-4 sm:px-6 sm:py-5 ${
                        layoutBoxed ? 'mx-auto max-w-7xl' : ''
                    }`}
                >
                    <BreadcrumbBar
                        title={title}
                        subtitle={subtitle}
                        breadcrumbs={breadcrumbs}
                        headerActions={headerActions}
                    />
                    <FlashAlerts flash={flash} />
                    {children}
                </main>

                <footer className="border-t border-line bg-surface px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] text-xs text-slate-500 dark:text-slate-400 sm:px-6">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <strong className="font-semibold text-slate-700 dark:text-slate-200">
                                {appName}
                            </strong>{' '}
                            &mdash; {brandSubtitle}
                        </div>
                        <div className="text-[11px] text-slate-400">
                            Laravel RILT (React + Inertia + Tailwind)
                        </div>
                    </div>
                </footer>
            </div>

            <ToastContainer toast={toast} onClose={() => setToast(null)} />
        </div>
    );
}
