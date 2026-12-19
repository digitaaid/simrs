import React, { useEffect, useRef, useState } from 'react';
import { Link } from '@inertiajs/react';
import {
    type AdminlteTheme,
    BADGE_THEME_CLASSES,
    cn,
    renderAdminlteIcon,
} from '../theme';

export interface NavbarNotificationItem {
    id: string | number;
    text: React.ReactNode;
    time?: string;
    icon?: React.ReactNode | string;
    href?: string;
    unread?: boolean;
}

export interface AdminlteNavbarNotificationProps {
    notifications?: NavbarNotificationItem[];
    badgeLabel?: React.ReactNode;
    badgeTheme?: AdminlteTheme;
    dropdownFooterLabel?: string;
    dropdownFooterHref?: string;
    emptyText?: string;
    onItemClick?: (item: NavbarNotificationItem) => void;
    className?: string;
}

export function NavbarNotification({
    notifications = [],
    badgeLabel,
    badgeTheme = 'warning',
    dropdownFooterLabel = 'Lihat semua notifikasi',
    dropdownFooterHref,
    emptyText = 'Tidak ada notifikasi baru.',
    onItemClick,
    className,
}: AdminlteNavbarNotificationProps) {
    const [open, setOpen] = useState(false);
    const containerRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        if (!open) {
            return;
        }
        const handleOutside = (event: MouseEvent) => {
            if (
                containerRef.current &&
                !containerRef.current.contains(event.target as Node)
            ) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handleOutside);
        return () => document.removeEventListener('mousedown', handleOutside);
    }, [open]);

    const unreadCount =
        badgeLabel ?? notifications.filter((item) => item.unread !== false).length;

    return (
        <div ref={containerRef} className={cn('relative inline-block', className)}>
            <button
                type="button"
                onClick={() => setOpen((prev) => !prev)}
                aria-expanded={open}
                aria-label="Notifikasi"
                className="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth={1.75}
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    className="h-4 w-4"
                    aria-hidden="true"
                >
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                </svg>
                {Boolean(unreadCount) && (
                    <span
                        className={cn(
                            'absolute -top-1 -right-1 rounded-full px-1.5 py-0.2 text-[10px] font-bold leading-tight',
                            BADGE_THEME_CLASSES[badgeTheme],
                        )}
                    >
                        {unreadCount}
                    </span>
                )}
            </button>

            {open && (
                <div className="absolute right-0 z-50 mt-2 w-72 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                    <div className="border-b border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:text-slate-200">
                        Notifikasi ({notifications.length})
                    </div>

                    <div className="max-h-64 divide-y divide-slate-100 overflow-y-auto dark:divide-slate-800">
                        {notifications.length === 0 ? (
                            <p className="px-3.5 py-5 text-center text-xs text-slate-400">
                                {emptyText}
                            </p>
                        ) : (
                            notifications.map((item) => {
                                const content = (
                                    <div
                                        onClick={() => {
                                            onItemClick?.(item);
                                            setOpen(false);
                                        }}
                                        className="flex cursor-pointer items-start gap-2.5 px-3.5 py-2.5 text-xs transition hover:bg-slate-50 dark:hover:bg-slate-800/60"
                                    >
                                        {item.icon && (
                                            <span className="mt-0.5 shrink-0 text-teal-600 dark:text-teal-400">
                                                {renderAdminlteIcon(item.icon)}
                                            </span>
                                        )}
                                        <div className="min-w-0 flex-1">
                                            <p className="text-slate-700 dark:text-slate-200">
                                                {item.text}
                                            </p>
                                            {item.time && (
                                                <p className="mt-0.5 text-[11px] text-slate-400">
                                                    {item.time}
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                );

                                return item.href ? (
                                    <Link key={item.id} href={item.href}>
                                        {content}
                                    </Link>
                                ) : (
                                    <div key={item.id}>{content}</div>
                                );
                            })
                        )}
                    </div>

                    {dropdownFooterHref && (
                        <Link
                            href={dropdownFooterHref}
                            onClick={() => setOpen(false)}
                            className="block border-t border-slate-200 bg-slate-50/70 px-3.5 py-2 text-center text-xs font-medium text-teal-600 transition hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-800/40 dark:text-teal-400"
                        >
                            {dropdownFooterLabel}
                        </Link>
                    )}
                </div>
            )}
        </div>
    );
}
