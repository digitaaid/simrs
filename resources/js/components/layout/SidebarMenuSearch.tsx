import React, { useEffect, useRef } from 'react';
import { Link } from '@inertiajs/react';
import { ExternalLinkIcon, SearchIcon, SearchXIcon, XIcon } from '@/components/layout/Icons';
import type { SidebarLinkItem, SidebarMenuEntry } from '@/config/sidebarMenu';

export interface SidebarSearchResult {
    item: SidebarLinkItem;
    parentLabel?: string;
    isTopLevel: boolean;
}

interface SidebarMenuSearchInputProps {
    value: string;
    onChange: (value: string) => void;
    onKeyDown?: (e: React.KeyboardEvent<HTMLInputElement>) => void;
    isVisuallyCollapsed?: boolean;
}

export function SidebarMenuSearchInput({
    value,
    onChange,
    onKeyDown,
    isVisuallyCollapsed = false,
}: SidebarMenuSearchInputProps) {
    const inputRef = useRef<HTMLInputElement>(null);

    useEffect(() => {
        if (isVisuallyCollapsed) return;

        const handleGlobalKeyDown = (e: KeyboardEvent) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                inputRef.current?.focus();
                inputRef.current?.select();
            }
        };

        window.addEventListener('keydown', handleGlobalKeyDown);
        return () => window.removeEventListener('keydown', handleGlobalKeyDown);
    }, [isVisuallyCollapsed]);

    return (
        <div
            className={`border-b border-slate-800 px-3 py-2.5 ${isVisuallyCollapsed ? 'lg:hidden' : ''}`}
        >
            <div className="relative flex items-center">
                <SearchIcon className="pointer-events-none absolute left-2.5 h-3.5 w-3.5 text-slate-400" />
                <input
                    ref={inputRef}
                    type="text"
                    value={value}
                    onChange={(e) => onChange(e.target.value)}
                    onKeyDown={onKeyDown}
                    placeholder="Cari Menu atau URL..."
                    aria-label="Cari Menu atau URL (Ctrl+K)"
                    className="min-h-10 w-full rounded-lg border border-slate-700/80 bg-slate-800/80 py-2 pr-14 pl-8 text-base text-slate-100 placeholder:text-slate-400 focus:border-teal-500 focus:bg-slate-800 focus:ring-1 focus:ring-teal-500 focus:outline-none lg:min-h-0 lg:py-1.5 lg:text-xs"
                />
                {value.length > 0 ? (
                    <button
                        type="button"
                        onClick={() => onChange('')}
                        aria-label="Hapus pencarian menu"
                        title="Hapus pencarian"
                        className="absolute right-2 rounded p-1.5 text-slate-400 transition hover:bg-slate-700 hover:text-white lg:p-0.5"
                    >
                        <XIcon className="h-3.5 w-3.5" />
                    </button>
                ) : (
                    <kbd className="pointer-events-none absolute right-2 hidden rounded border border-slate-700 bg-slate-900/70 px-1.5 py-0.5 text-[10px] font-medium text-slate-400 lg:inline-block">
                        Ctrl+K
                    </kbd>
                )}
            </div>
        </div>
    );
}

export function filterSidebarMenu(
    menu: SidebarMenuEntry[],
    query: string,
    hasPermission: (permission?: string | string[]) => boolean,
): SidebarSearchResult[] {
    const normalized = query.trim().toLowerCase();
    if (!normalized) return [];

    const results: SidebarSearchResult[] = [];

    const matchesQuery = (item: SidebarLinkItem, parentLabel?: string): boolean => {
        if (item.label.toLowerCase().includes(normalized)) return true;
        if (item.href.toLowerCase().includes(normalized)) return true;
        if (parentLabel && parentLabel.toLowerCase().includes(normalized)) return true;
        if (item.active?.some((p) => p.toLowerCase().includes(normalized))) return true;
        if (item.activeAliases?.some((p) => p.toLowerCase().includes(normalized))) return true;
        return false;
    };

    const walkDropdown = (
        items: (
            | SidebarLinkItem
            | {
                  type: 'dropdown';
                  label: string;
                  permission?: string | string[];
                  items: (SidebarLinkItem | any)[];
              }
        )[],
        parentLabel: string,
    ) => {
        for (const item of items) {
            if (!hasPermission(item.permission)) continue;
            if (item.type === 'dropdown') {
                walkDropdown(item.items, `${parentLabel} › ${item.label}`);
                continue;
            }
            if (matchesQuery(item, parentLabel)) {
                results.push({
                    item,
                    parentLabel,
                    isTopLevel: false,
                });
            }
        }
    };

    for (const entry of menu) {
        if (!hasPermission(entry.permission)) continue;

        if (entry.type === 'link') {
            if (matchesQuery(entry)) {
                results.push({ item: entry, isTopLevel: true });
            }
            continue;
        }

        if (entry.type === 'dropdown') {
            walkDropdown(entry.items, entry.label);
        }
    }

    return results;
}

function HighlightedText({ text, query }: { text: string; query: string }) {
    const trimmed = query.trim();
    if (!trimmed) return <>{text}</>;

    const lowerText = text.toLowerCase();
    const lowerQuery = trimmed.toLowerCase();
    const index = lowerText.indexOf(lowerQuery);
    if (index === -1) return <>{text}</>;

    const before = text.slice(0, index);
    const match = text.slice(index, index + trimmed.length);
    const after = text.slice(index + trimmed.length);

    return (
        <>
            {before}
            <mark className="rounded bg-teal-500/25 px-0.5 text-teal-200">{match}</mark>
            {after}
        </>
    );
}

interface SidebarMenuSearchResultsProps {
    query: string;
    results: SidebarSearchResult[];
    selectedIndex: number;
    isItemActive: (item: SidebarLinkItem) => boolean;
    onSelect: () => void;
}

export function SidebarMenuSearchResults({
    query,
    results,
    selectedIndex,
    isItemActive,
    onSelect,
}: SidebarMenuSearchResultsProps) {
    if (results.length === 0) {
        return (
            <div className="flex flex-col items-center justify-center rounded-lg border border-slate-800 bg-slate-800/40 px-3 py-6 text-center">
                <SearchXIcon className="mb-2 h-6 w-6 text-slate-500" />
                <p className="text-xs font-medium text-slate-300">Menu tidak ditemukan</p>
                <p className="mt-1 text-[11px] text-slate-500">
                    Tidak ada halaman atau URL yang cocok dengan &ldquo;{query.trim()}&rdquo;.
                </p>
            </div>
        );
    }

    return (
        <div className="space-y-1">
            <div className="px-2 pb-1 text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
                Hasil Pencarian ({results.length})
            </div>
            {results.map(({ item, parentLabel, isTopLevel }, idx) => {
                const Icon = item.icon;
                const active = isItemActive(item);
                const highlighted = idx === selectedIndex;
                const classes = `flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium transition ${
                    active
                        ? 'bg-teal-600 text-white shadow-xs'
                        : highlighted
                          ? 'bg-slate-800 text-white ring-1 ring-teal-500/60'
                          : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                }`;

                const content = (
                    <>
                        <Icon className="h-4 w-4 shrink-0" />
                        <div className="min-w-0 flex-1">
                            <div className="truncate">
                                <HighlightedText text={item.label} query={query} />
                            </div>
                            {parentLabel && (
                                <div className="truncate text-[10px] opacity-75">
                                    <HighlightedText text={parentLabel} query={query} />
                                </div>
                            )}
                        </div>
                        {item.inertia === false && (
                            <ExternalLinkIcon className="h-3 w-3 shrink-0 opacity-60" />
                        )}
                    </>
                );

                if (item.inertia === false) {
                    const target = isTopLevel ? item.target : (item.target ?? '_self');
                    return (
                        <a
                            key={`${item.label}-${item.href}`}
                            href={item.href}
                            target={target}
                            rel={target === '_blank' ? 'noreferrer' : undefined}
                            className={classes}
                            onClick={onSelect}
                        >
                            {content}
                        </a>
                    );
                }

                return (
                    <Link
                        key={`${item.label}-${item.href}`}
                        href={item.href}
                        className={classes}
                        onClick={onSelect}
                    >
                        {content}
                    </Link>
                );
            })}
        </div>
    );
}
