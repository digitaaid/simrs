import React from 'react';
import { Link } from '@inertiajs/react';
import { ChevronDownIcon, XIcon } from '@/components/layout/Icons';
import {
    SidebarMenuSearchInput,
    SidebarMenuSearchResults,
    type SidebarSearchResult,
} from '@/components/layout/SidebarMenuSearch';
import {
    sidebarMenu,
    type SidebarDropdownItem,
    type SidebarLinkItem,
} from '@/config/sidebarMenu';
import type { AuthUser } from '@/types';

interface SidebarNavProps {
    appName: string;
    brandSubtitle: string;
    brandLogoImg: string;
    brandLogoAlt: string;
    user: AuthUser | null;
    layoutFixedSidebar: boolean;
    sidebarMini: 'lg' | 'md' | boolean;
    sidebarOpen: boolean;
    sidebarCollapsed: boolean;
    sidebarHovered: boolean;
    isMiniCollapsed: boolean;
    isVisuallyCollapsed: boolean;
    isSearching: boolean;
    menuSearch: string;
    searchResults: SidebarSearchResult[];
    searchSelectedIndex: number;
    openSections: Record<string, boolean>;
    navRef: React.RefObject<HTMLElement | null>;
    hasPermission: (permission?: string | string[]) => boolean;
    isItemActive: (item: Pick<SidebarLinkItem, 'href' | 'active' | 'activeAliases'>) => boolean;
    isDropdownActive: (section: SidebarDropdownItem) => boolean;
    onCloseMobileSidebar: () => void;
    onHoverChange: (hovered: boolean) => void;
    onMenuSearchChange: (value: string) => void;
    onMenuSearchKeyDown: (e: React.KeyboardEvent<HTMLInputElement>) => void;
    onSelectSearchResult: () => void;
    onToggleSection: (key: string) => void;
}

export function SidebarNav({
    appName,
    brandSubtitle,
    brandLogoImg,
    brandLogoAlt,
    user,
    layoutFixedSidebar,
    sidebarMini,
    sidebarOpen,
    sidebarCollapsed,
    sidebarHovered,
    isMiniCollapsed,
    isVisuallyCollapsed,
    isSearching,
    menuSearch,
    searchResults,
    searchSelectedIndex,
    openSections,
    navRef,
    hasPermission,
    isItemActive,
    isDropdownActive,
    onCloseMobileSidebar,
    onHoverChange,
    onMenuSearchChange,
    onMenuSearchKeyDown,
    onSelectSearchResult,
    onToggleSection,
}: SidebarNavProps) {
    const renderNestedItems = (items: (SidebarLinkItem | SidebarDropdownItem)[]) => {
        const visible = items.filter((item) => hasPermission(item.permission));
        return visible.map((item) => {
            if (item.type === 'dropdown') {
                const SubIcon = item.icon;
                const subOpen = Boolean(openSections[item.key]);
                const subVisible = item.items.filter((sub) => hasPermission(sub.permission));
                if (subVisible.length === 0) return null;
                return (
                    <div key={item.key} className="pt-0.5">
                        <button
                            type="button"
                            aria-expanded={subOpen}
                            onClick={() => onToggleSection(item.key)}
                            className="flex min-h-10 w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white lg:min-h-0 lg:text-xs"
                        >
                            <span className="flex min-w-0 items-center gap-2.5">
                                <SubIcon className="h-3.5 w-3.5 shrink-0 text-teal-400" />
                                <span className="truncate">{item.label}</span>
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
                    ? 'bg-brand text-white shadow-xs'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white'
            }`;

            if (item.inertia === false) {
                return (
                    <a
                        key={item.href}
                        href={item.href}
                        target={item.target ?? '_self'}
                        rel={item.target === '_blank' ? 'noreferrer' : undefined}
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
                    onClick={onCloseMobileSidebar}
                >
                    <Icon className="h-3.5 w-3.5 shrink-0" />
                    <span className="truncate">{item.label}</span>
                </Link>
            );
        });
    };

    return (
        <aside
            className={`fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] transition-all duration-200 lg:max-w-none lg:shrink-0 lg:translate-x-0 ${
                layoutFixedSidebar
                    ? 'lg:sticky lg:top-0 lg:h-screen'
                    : 'lg:relative lg:min-h-screen'
            } ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'} ${
                sidebarCollapsed ? (sidebarMini ? 'lg:w-16' : 'lg:hidden') : 'lg:w-64'
            }`}
        >
            <div
                onMouseEnter={() => {
                    if (isMiniCollapsed) onHoverChange(true);
                }}
                onMouseLeave={() => {
                    if (sidebarHovered) onHoverChange(false);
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
                        <div className={`leading-tight ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}>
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
                        onClick={onCloseMobileSidebar}
                        className="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <XIcon className="h-4 w-4" />
                    </button>
                </div>

                {/* User Panel */}
                {user && (
                    <div
                        className={`border-b border-slate-800 p-3 ${
                            isVisuallyCollapsed ? 'lg:px-2' : ''
                        }`}
                    >
                        <div
                            title={
                                isVisuallyCollapsed
                                    ? `${user.name} (${user.roles[0] ?? 'User'})`
                                    : undefined
                            }
                            className={`flex items-center gap-2.5 rounded-lg bg-slate-800/70 px-3 py-2 ${
                                isVisuallyCollapsed ? 'lg:justify-center lg:px-1.5' : ''
                            }`}
                        >
                            <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-600/25 text-xs font-bold text-teal-400">
                                {user.name.charAt(0).toUpperCase()}
                            </div>
                            <div className={`min-w-0 ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}>
                                <p className="truncate text-xs font-semibold text-white">
                                    {user.name}
                                </p>
                                <p className="truncate text-[11px] text-slate-400">
                                    {user.roles[0] ?? 'User'}
                                </p>
                            </div>
                        </div>
                    </div>
                )}

                {/* Sidebar Search */}
                <SidebarMenuSearchInput
                    value={menuSearch}
                    onChange={onMenuSearchChange}
                    onKeyDown={onMenuSearchKeyDown}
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
                            onSelect={onSelectSearchResult}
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
                                        ? 'bg-brand text-white shadow-xs'
                                        : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                }`;

                                if (entry.inertia !== false) {
                                    return (
                                        <Link
                                            key={entry.href}
                                            href={entry.href}
                                            title={isVisuallyCollapsed ? entry.label : undefined}
                                            aria-label={entry.label}
                                            data-active={active ? 'true' : undefined}
                                            aria-current={active ? 'page' : undefined}
                                            className={classes}
                                            onClick={onCloseMobileSidebar}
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
                                        rel={entry.target === '_blank' ? 'noreferrer' : undefined}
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

                            const SectionIcon = entry.icon;
                            const isOpen = Boolean(openSections[entry.key]);
                            const visibleItems = entry.items.filter((item) =>
                                hasPermission(item.permission),
                            );
                            if (visibleItems.length === 0) return null;
                            const hasActiveChild = isDropdownActive(entry);

                            return (
                                <div key={entry.key} className={entry.paddingTopClass ?? 'pt-1'}>
                                    <button
                                        type="button"
                                        title={isVisuallyCollapsed ? entry.label : undefined}
                                        aria-label={entry.label}
                                        aria-expanded={isOpen}
                                        onClick={() => onToggleSection(entry.key)}
                                        className={`flex min-h-10 w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold transition lg:min-h-0 lg:text-xs ${
                                            isVisuallyCollapsed ? 'lg:justify-center lg:px-2' : ''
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
    );
}
