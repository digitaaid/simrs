import React, {
    type PropsWithChildren,
    useCallback,
    useEffect,
    useMemo,
    useRef,
    useState,
} from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    ChevronDownIcon,
    InfoIcon,
    LogOutIcon,
    MaximizeIcon,
    MenuIcon,
    MinimizeIcon,
    MoonIcon,
    PanelLeftCloseIcon,
    PanelLeftOpenIcon,
    SunIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import {
    filterSidebarMenu,
    SidebarMenuSearchInput,
    SidebarMenuSearchResults,
} from '@/components/layout/SidebarMenuSearch';
import {
    sidebarMenu,
    type SidebarDropdownItem,
    type SidebarLinkItem,
} from '@/config/sidebarMenu';
import { useTheme } from '@/lib/theme';
import {
    RILT_TOAST_EVENT,
    type RiltToastPayload,
    type RiltToastType,
} from '@/lib/toast';
import type { SharedProps } from '@/types';

export interface BreadcrumbItem {
    label: string;
    href?: string;
}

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
    const { appName, appLongName, adminlte, auth, flash, errors, riltTheme } = usePage<SharedProps>().props;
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
    const [toast, setToast] = useState<{
        id: number;
        type: RiltToastType;
        message: string;
    } | null>(null);
    const toastTimerRef = useRef<number | null>(null);

    const triggerToast = useCallback((type: RiltToastType, message: string) => {
        if (!message.trim()) {
            return;
        }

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

    const navRef = useRef<HTMLElement>(null);

    const isMiniCollapsed = Boolean(sidebarMini) && sidebarCollapsed;
    const isVisuallyCollapsed = isMiniCollapsed && !sidebarHovered;
    const isSearching = !isVisuallyCollapsed && menuSearch.trim().length > 0;

    useEffect(() => {
        if (!riltTheme?.vars || typeof document === 'undefined') {
            return;
        }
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
        if (!sidebarOpen || typeof document === 'undefined') {
            return;
        }

        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';

        const handleKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                setSidebarOpen(false);
            }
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

        if (!nextType || !nextMessage) {
            return;
        }

        triggerToast(nextType, nextMessage);
    }, [flash?.success, flash?.error, flash?.warning, flash?.info, triggerToast]);

    useEffect(() => {
        const messages = Object.values(errors ?? {})
            .flatMap((val) => (Array.isArray(val) ? val : [val]))
            .map((val) => (typeof val === 'string' ? val.trim() : ''))
            .filter((val) => val.length > 0);

        if (messages.length === 0) {
            return;
        }

        const formatted =
            messages.length === 1
                ? messages[0]
                : messages.map((msg) => `• ${msg}`).join('\n');

        triggerToast('error', formatted);
    }, [errors, triggerToast]);

    useEffect(() => {
        if (typeof window === 'undefined') {
            return;
        }

        const handleToastEvent = (event: Event) => {
            const customEvent = event as CustomEvent<RiltToastPayload>;
            if (!customEvent.detail?.message) {
                return;
            }
            triggerToast(customEvent.detail.type || 'info', customEvent.detail.message);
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
        (target: string) => {
            if (target === '/') {
                return url === '/';
            }
            return url === target || url.startsWith(`${target}?`) || url.startsWith(`${target}/`);
        },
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
    }, [url, sidebarOpen, sidebarCollapsed]);

    useEffect(() => {
        if (!shouldScrollToActiveRef.current || isVisuallyCollapsed) return;

        const nav = navRef.current;
        if (!nav) return;

        const activeEl = nav.querySelector<HTMLElement>('[data-active="true"]');
        if (!activeEl) {
            const hasPendingActiveDropdown = sidebarMenu.some(
                (entry) =>
                    entry.type === 'dropdown' &&
                    isDropdownActive(entry) &&
                    !openSections[entry.key],
            );
            if (!hasPendingActiveDropdown) {
                shouldScrollToActiveRef.current = false;
            }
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

            nav.scrollTo({
                top: Math.max(0, targetScrollTop),
                behavior: 'auto',
            });
        }
    }, [url, sidebarOpen, sidebarCollapsed, isVisuallyCollapsed, openSections, isDropdownActive]);

    const handleLogout = () => {
        router.post('/logout');
    };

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
            if (sidebarNavAccordion) {
                return { [key]: nextVal };
            }
            return { ...prev, [key]: nextVal };
        });
    };

    return (
        <div
            className={`flex min-h-screen bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 ${
                layoutBoxed ? 'mx-auto max-w-7xl shadow-lg' : ''
            }`}
        >
            <Head title={pageTitle} />

            {/* Mobile overlay */}
            {sidebarOpen && (
                <div
                    className="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-[1px] lg:hidden"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Sidebar (AdminLTE dark-primary style) */}
            <aside
                className={`fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] transition-all duration-200 lg:max-w-none lg:shrink-0 lg:translate-x-0 ${
                    layoutFixedSidebar
                        ? 'lg:sticky lg:top-0 lg:h-screen'
                        : 'lg:relative lg:min-h-screen'
                } ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'} ${
                    sidebarCollapsed
                        ? sidebarMini
                            ? 'lg:w-16'
                            : 'lg:hidden'
                        : 'lg:w-64'
                }`}
            >
                <div
                    onMouseEnter={() => {
                        if (isMiniCollapsed) setSidebarHovered(true);
                    }}
                    onMouseLeave={() => {
                        if (sidebarHovered) setSidebarHovered(false);
                    }}
                    className={`flex h-full flex-col bg-slate-900 text-slate-100 shadow-xl transition-all duration-200 ${
                        isMiniCollapsed && sidebarHovered
                            ? 'lg:absolute lg:inset-y-0 lg:left-0 lg:w-64 lg:shadow-2xl'
                            : 'w-full'
                    }`}
                >
                    {/* Brand Logo */}
                    <div
                        className={`flex h-14 shrink-0 items-center justify-between border-b border-slate-800 px-4 ${
                            isVisuallyCollapsed ? 'lg:justify-center lg:px-2' : ''
                        }`}
                    >
                        <a
                            href="/home"
                            title={isVisuallyCollapsed ? `${appName} - ${brandSubtitle}` : undefined}
                            className="flex items-center gap-2.5"
                        >
                            <img
                                src={brandLogoImg}
                                alt={brandLogoAlt}
                                className="h-8 w-8 shrink-0 rounded-full bg-white/10 object-contain p-0.5 shadow-xs"
                            />
                            <div
                                className={`leading-tight ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}
                            >
                                <div className="text-sm font-bold tracking-tight text-white">
                                    {appName}
                                </div>
                                <div className="text-[10px] font-medium text-teal-400">
                                    {brandSubtitle}
                                </div>
                            </div>
                        </a>

                        <button
                            type="button"
                            onClick={() => setSidebarOpen(false)}
                            className="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                            aria-label="Tutup menu"
                        >
                            <XIcon className="h-4 w-4" />
                        </button>
                    </div>

                    {/* User Panel */}
                    {auth.user && (
                        <div
                            className={`border-b border-slate-800 p-3 ${
                                isVisuallyCollapsed ? 'lg:px-2' : ''
                            }`}
                        >
                            <div
                                title={
                                    isVisuallyCollapsed
                                        ? `${auth.user.name} (${auth.user.roles[0] ?? 'User'})`
                                        : undefined
                                }
                                className={`flex items-center gap-2.5 rounded-lg bg-slate-800/70 px-3 py-2 ${
                                    isVisuallyCollapsed ? 'lg:justify-center lg:px-1.5' : ''
                                }`}
                            >
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-600/25 text-xs font-bold text-teal-400">
                                    {auth.user.name.charAt(0).toUpperCase()}
                                </div>
                                <div
                                    className={`min-w-0 ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}
                                >
                                    <p className="truncate text-xs font-semibold text-white">
                                        {auth.user.name}
                                    </p>
                                    <p className="truncate text-[11px] text-slate-400">
                                        {auth.user.roles[0] ?? 'User'}
                                    </p>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Sidebar Search */}
                    <SidebarMenuSearchInput
                        value={menuSearch}
                        onChange={setMenuSearch}
                        onKeyDown={handleSearchKeyDown}
                        isVisuallyCollapsed={isVisuallyCollapsed}
                    />

                    {/* Navigation */}
                    <nav
                        ref={navRef}
                        className={`sidebar-scrollbar flex-1 space-y-1 overflow-y-auto px-3 py-4 ${
                            isVisuallyCollapsed ? 'lg:px-2' : ''
                        }`}
                    >
                        {isSearching ? (
                            <SidebarMenuSearchResults
                                query={menuSearch}
                                results={searchResults}
                                selectedIndex={searchSelectedIndex}
                                isItemActive={isItemActive}
                                onSelect={() => {
                                    setMenuSearch('');
                                    setSidebarOpen(false);
                                }}
                            />
                        ) : (
                            sidebarMenu.map((entry, idx) => {
                                if (!hasPermission(entry.permission)) return null;

                                if (entry.type === 'header') {
                                    return (
                                        <div
                                            key={`header-${idx}-${entry.label}`}
                                            className={`px-2 pb-1.5 text-[10px] font-semibold tracking-wider text-slate-400 uppercase ${
                                                idx > 0 ? 'pt-3' : ''
                                            } ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}
                                        >
                                            {entry.label}
                                        </div>
                                    );
                                }

                                if (entry.type === 'link') {
                                    const Icon = entry.icon;
                                    const active = isItemActive(entry);
                                    const classes = `flex min-h-10 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition lg:min-h-0 lg:text-xs ${
                                        isVisuallyCollapsed ? 'lg:justify-center lg:px-2' : ''
                                    } ${
                                        active
                                            ? 'bg-teal-600 text-white shadow-xs'
                                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                    }`;

                                    if (entry.inertia !== false) {
                                        return (
                                            <Link
                                                key={entry.href}
                                                href={entry.href}
                                                title={
                                                    isVisuallyCollapsed ? entry.label : undefined
                                                }
                                                aria-label={entry.label}
                                                data-active={active ? 'true' : undefined}
                                                aria-current={active ? 'page' : undefined}
                                                className={classes}
                                                onClick={() => setSidebarOpen(false)}
                                            >
                                                <Icon className="h-4 w-4 shrink-0" />
                                                <span
                                                    className={
                                                        isVisuallyCollapsed ? 'lg:hidden' : undefined
                                                    }
                                                >
                                                    {entry.label}
                                                </span>
                                            </Link>
                                        );
                                    }

                                    return (
                                        <a
                                            key={entry.href}
                                            href={entry.href}
                                            target={entry.target}
                                            rel={
                                                entry.target === '_blank' ? 'noreferrer' : undefined
                                            }
                                            title={isVisuallyCollapsed ? entry.label : undefined}
                                            aria-label={entry.label}
                                            data-active={active ? 'true' : undefined}
                                            aria-current={active ? 'page' : undefined}
                                            className={classes}
                                        >
                                            <Icon className="h-4 w-4 shrink-0" />
                                            <span
                                                className={
                                                    isVisuallyCollapsed ? 'lg:hidden' : undefined
                                                }
                                            >
                                                {entry.label}
                                            </span>
                                            <span
                                                className={`ml-auto rounded bg-slate-800 px-1.5 py-0.5 text-[9px] text-slate-400 ${
                                                    isVisuallyCollapsed ? 'lg:hidden' : ''
                                                }`}
                                            >
                                                Blade
                                            </span>
                                        </a>
                                    );
                                }

                                const renderNestedItems = (
                                    items: (SidebarLinkItem | SidebarDropdownItem)[],
                                ) => {
                                    const visible = items.filter((item) =>
                                        hasPermission(item.permission),
                                    );
                                    return visible.map((item) => {
                                        if (item.type === 'dropdown') {
                                            const SubIcon = item.icon;
                                            const subOpen = Boolean(openSections[item.key]);
                                            const subVisible = item.items.filter((sub) =>
                                                hasPermission(sub.permission),
                                            );
                                            if (subVisible.length === 0) return null;
                                            return (
                                                <div key={item.key} className="pt-0.5">
                                                    <button
                                                        type="button"
                                                        aria-expanded={subOpen}
                                                        onClick={() =>
                                                            handleSectionToggle(item.key)
                                                        }
                                                        className="flex min-h-10 w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white lg:min-h-0 lg:text-xs"
                                                    >
                                                        <span className="flex min-w-0 items-center gap-2.5">
                                                            <SubIcon className="h-3.5 w-3.5 shrink-0 text-teal-400" />
                                                            <span className="truncate">
                                                                {item.label}
                                                            </span>
                                                        </span>
                                                        <ChevronDownIcon
                                                            className={`h-3.5 w-3.5 shrink-0 transition-transform ${
                                                                subOpen ? 'rotate-180' : ''
                                                            }`}
                                                        />
                                                    </button>
                                                    {subOpen && (
                                                        <div className="mt-1 space-y-1 pl-3">
                                                            {renderNestedItems(subVisible)}
                                                        </div>
                                                    )}
                                                </div>
                                            );
                                        }

                                        const Icon = item.icon;
                                        const active = isItemActive(item);
                                        const classes = `flex min-h-10 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition lg:min-h-0 lg:text-xs ${
                                            active
                                                ? 'bg-teal-600 text-white shadow-xs'
                                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                        }`;

                                        if (item.inertia === false) {
                                            return (
                                                <a
                                                    key={item.href}
                                                    href={item.href}
                                                    target={item.target ?? '_self'}
                                                    rel={
                                                        item.target === '_blank'
                                                            ? 'noreferrer'
                                                            : undefined
                                                    }
                                                    data-active={active ? 'true' : undefined}
                                                    aria-current={active ? 'page' : undefined}
                                                    className={classes}
                                                >
                                                    <Icon className="h-3.5 w-3.5 shrink-0" />
                                                    <span className="truncate">{item.label}</span>
                                                </a>
                                            );
                                        }

                                        return (
                                            <Link
                                                key={`${item.label}-${item.href}`}
                                                href={item.href}
                                                data-active={active ? 'true' : undefined}
                                                aria-current={active ? 'page' : undefined}
                                                className={classes}
                                                onClick={() => setSidebarOpen(false)}
                                            >
                                                <Icon className="h-3.5 w-3.5 shrink-0" />
                                                <span className="truncate">{item.label}</span>
                                            </Link>
                                        );
                                    });
                                };

                                const SectionIcon = entry.icon;
                                const isOpen = Boolean(openSections[entry.key]);
                                const visibleItems = entry.items.filter((item) =>
                                    hasPermission(item.permission),
                                );
                                if (visibleItems.length === 0) return null;
                                const hasActiveChild = isDropdownActive(entry);

                                return (
                                    <div
                                        key={entry.key}
                                        className={entry.paddingTopClass ?? 'pt-1'}
                                    >
                                        <button
                                            type="button"
                                            title={isVisuallyCollapsed ? entry.label : undefined}
                                            aria-label={entry.label}
                                            aria-expanded={isOpen}
                                            onClick={() => handleSectionToggle(entry.key)}
                                            className={`flex min-h-10 w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold transition lg:min-h-0 lg:text-xs ${
                                                isVisuallyCollapsed
                                                    ? 'lg:justify-center lg:px-2'
                                                    : ''
                                            } ${
                                                isVisuallyCollapsed && hasActiveChild
                                                    ? 'bg-teal-600/20 text-teal-400'
                                                    : 'text-slate-200 hover:bg-slate-800'
                                            }`}
                                        >
                                            <span className="flex items-center gap-2.5">
                                                <SectionIcon className="h-4 w-4 shrink-0 text-teal-400" />
                                                <span
                                                    className={
                                                        isVisuallyCollapsed ? 'lg:hidden' : undefined
                                                    }
                                                >
                                                    {entry.label}
                                                </span>
                                            </span>
                                            <ChevronDownIcon
                                                className={`h-3.5 w-3.5 transition-transform ${
                                                    isOpen ? 'rotate-180' : ''
                                                } ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}
                                            />
                                        </button>

                                        {isOpen && (
                                            <div
                                                className={`mt-1 space-y-1 pl-3 ${
                                                    isVisuallyCollapsed ? 'lg:hidden' : ''
                                                }`}
                                            >
                                                {renderNestedItems(visibleItems)}
                                            </div>
                                        )}
                                    </div>
                                );
                            })
                        )}
                    </nav>
                </div>
            </aside>

            {/* Main content wrapper */}
            <div className="flex min-w-0 flex-1 flex-col">
                {/* Top Navbar */}
                <header
                    className={`${
                        layoutFixedNavbar ? 'sticky top-0' : 'relative'
                    } z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-slate-200 bg-white/95 px-3 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95 sm:px-6`}
                >
                    <div className="flex min-w-0 items-center gap-2.5 sm:gap-3">
                        <button
                            type="button"
                            onClick={() => setSidebarOpen(true)}
                            className="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden"
                            aria-label="Buka menu"
                        >
                            <MenuIcon className="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            onClick={() => {
                                setSidebarHovered(false);
                                setSidebarCollapsed((v) => !v);
                            }}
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
                                className="inline-flex min-h-9 items-center transition hover:text-teal-600 dark:hover:text-teal-400"
                            >
                                Dashboard (AdminLTE)
                            </a>
                            <Link
                                href="/rilt"
                                className="inline-flex min-h-9 items-center transition hover:text-teal-600 dark:hover:text-teal-400"
                            >
                                RILT Base
                            </Link>
                        </nav>
                    </div>

                    <div className="flex shrink-0 items-center gap-1.5 sm:gap-2">
                        {auth.user && (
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
                                className="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1.5 text-xs font-semibold text-teal-700 transition hover:bg-teal-100 hover:text-teal-900 dark:border-teal-800/70 dark:bg-teal-950/60 dark:text-teal-300 dark:hover:bg-teal-900/60 dark:hover:text-teal-100 lg:min-h-0"
                            >
                                <span className="inline-block h-2 w-2 rounded-full bg-teal-500" />
                                <span className="hidden sm:inline">Mode Livewire</span>
                            </button>
                        )}

                        <button
                            type="button"
                            onClick={toggleFullscreen}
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
                            onClick={toggleTheme}
                            title={isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'}
                            aria-label={
                                isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'
                            }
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

                        {auth.user ? (
                            <button
                                type="button"
                                onClick={handleLogout}
                                className="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-red-900/60 dark:hover:bg-red-950/50 dark:hover:text-red-400 sm:px-3 lg:min-h-0"
                            >
                                <LogOutIcon className="h-3.5 w-3.5" />
                                <span className="hidden sm:inline">Logout</span>
                            </button>
                        ) : (
                            <a
                                href="/login"
                                className="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-teal-500 lg:min-h-0"
                            >
                                Login
                            </a>
                        )}
                    </div>
                </header>

                {/* Main Page Content */}
                <main
                    className={`w-full flex-1 px-3 py-4 sm:px-6 sm:py-5 ${
                        layoutBoxed ? 'mx-auto max-w-7xl' : ''
                    }`}
                >
                    {/* Content Header (AdminLTE style) */}
                    <div className="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div className="min-w-0">
                            <h1 className="text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-xl">
                                {title}
                            </h1>
                            {subtitle && (
                                <p className="mt-0.5 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                                    {subtitle}
                                </p>
                            )}
                        </div>

                        <div className="flex w-full flex-wrap items-center justify-between gap-2 sm:w-auto sm:justify-end sm:gap-3">
                            {breadcrumbs && breadcrumbs.length > 0 && (
                                <ol className="flex flex-wrap items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                                    {breadcrumbs.map((crumb, index) => (
                                        <li key={crumb.label} className="flex items-center gap-1.5">
                                            {index > 0 && <span>/</span>}
                                            {crumb.href ? (
                                                <Link
                                                    href={crumb.href}
                                                    className="text-teal-600 hover:underline dark:text-teal-400"
                                                >
                                                    {crumb.label}
                                                </Link>
                                            ) : (
                                                <span className="font-medium text-slate-700 dark:text-slate-200">
                                                    {crumb.label}
                                                </span>
                                            )}
                                        </li>
                                    ))}
                                </ol>
                            )}
                            {headerActions}
                        </div>
                    </div>

                    {/* Flash Alerts */}
                    {flash?.success && (
                        <div className="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                            <CheckCircle2Icon className="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                            <span>{flash.success}</span>
                        </div>
                    )}
                    {flash?.error && (
                        <div className="mb-4 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-medium text-red-800 dark:border-red-800/60 dark:bg-red-950/50 dark:text-red-300">
                            <XCircleIcon className="h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                            <span>{flash.error}</span>
                        </div>
                    )}
                    {flash?.warning && (
                        <div className="mb-4 flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs font-medium text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-300">
                            <AlertTriangleIcon className="h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400" />
                            <span>{flash.warning}</span>
                        </div>
                    )}
                    {flash?.info && (
                        <div className="mb-4 flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-4 py-2.5 text-xs font-medium text-sky-800 dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300">
                            <InfoIcon className="h-4 w-4 shrink-0 text-sky-600 dark:text-sky-400" />
                            <span>{flash.info}</span>
                        </div>
                    )}

                    {children}
                </main>

                {/* Footer (AdminLTE style) */}
                <footer className="border-t border-slate-200 bg-white px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 sm:px-6">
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

            {/* Floating Toast Notification */}
            {toast && (
                <div
                    role="alert"
                    className={`fixed top-3 right-3 left-3 z-[70] flex items-start gap-2.5 rounded-lg border px-4 py-3 text-xs shadow-lg transition-all sm:top-4 sm:right-4 sm:left-auto sm:w-full sm:max-w-sm ${
                        toast.type === 'success'
                            ? 'border-emerald-600 bg-emerald-600 text-white'
                            : toast.type === 'error'
                              ? 'border-red-600 bg-red-600 text-white'
                              : toast.type === 'warning'
                                ? 'border-amber-500 bg-amber-500 text-white'
                                : 'border-sky-600 bg-sky-600 text-white'
                    }`}
                >
                    {toast.type === 'success' && (
                        <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                    )}
                    {toast.type === 'error' && <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />}
                    {toast.type === 'warning' && (
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    )}
                    {toast.type === 'info' && <InfoIcon className="mt-0.5 h-4 w-4 shrink-0" />}
                    <div className="min-w-0 flex-1">
                        <div className="font-bold">
                            {toast.type === 'success'
                                ? 'Berhasil'
                                : toast.type === 'error'
                                  ? 'Gagal'
                                  : toast.type === 'warning'
                                    ? 'Peringatan'
                                    : 'Informasi'}
                        </div>
                        <div className="mt-0.5 break-words whitespace-pre-line opacity-95">
                            {toast.message}
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={() => setToast(null)}
                        className="shrink-0 rounded p-0.5 opacity-80 hover:bg-white/20 hover:opacity-100"
                        aria-label="Tutup notifikasi"
                    >
                        <XIcon className="h-3.5 w-3.5" />
                    </button>
                </div>
            )}
        </div>
    );
}
