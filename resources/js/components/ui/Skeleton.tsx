import React from 'react';
import { Badge, type BadgeVariant } from './Badge';

export function Skeleton({ className = '' }: { className?: string }) {
    return (
        <div
            aria-hidden="true"
            className={`animate-pulse rounded-lg bg-slate-200/80 dark:bg-slate-800 ${className}`}
        />
    );
}

export function TableSkeleton({ rows = 5, columns = 5 }: { rows?: number; columns?: number }) {
    return (
        <div className="space-y-2.5 p-4" aria-label="Memuat data tabel">
            <div className="grid gap-3" style={{ gridTemplateColumns: `repeat(${columns}, minmax(0, 1fr))` }}>
                {Array.from({ length: columns }).map((_, idx) => (
                    <Skeleton key={`head-${idx}`} className="h-4" />
                ))}
            </div>
            {Array.from({ length: rows }).map((_, rIdx) => (
                <div
                    key={`row-${rIdx}`}
                    className="grid gap-3 pt-1"
                    style={{ gridTemplateColumns: `repeat(${columns}, minmax(0, 1fr))` }}
                >
                    {Array.from({ length: columns }).map((__, cIdx) => (
                        <Skeleton key={`cell-${rIdx}-${cIdx}`} className="h-8" />
                    ))}
                </div>
            ))}
        </div>
    );
}

export type BridgingConnectionState = 'connected' | 'syncing' | 'error' | 'offline';

const BRIDGING_STATE_META: Record<
    BridgingConnectionState,
    { label: string; variant: BadgeVariant; dotClass: string }
> = {
    connected: {
        label: 'Terhubung',
        variant: 'success',
        dotClass: 'bg-emerald-500',
    },
    syncing: {
        label: 'Menyinkronkan...',
        variant: 'info',
        dotClass: 'bg-sky-500 animate-pulse',
    },
    error: {
        label: 'Gangguan Koneksi',
        variant: 'danger',
        dotClass: 'bg-rose-500',
    },
    offline: {
        label: 'Nonaktif',
        variant: 'neutral',
        dotClass: 'bg-slate-400',
    },
};

export function BridgingStatusBadge({
    serviceName,
    state,
    customLabel,
}: {
    serviceName: string;
    state: BridgingConnectionState;
    customLabel?: string;
}) {
    const meta = BRIDGING_STATE_META[state];
    return (
        <Badge variant={meta.variant}>
            <span className={`h-1.5 w-1.5 rounded-full ${meta.dotClass}`} aria-hidden="true" />
            <span>
                {serviceName}: {customLabel ?? meta.label}
            </span>
        </Badge>
    );
}
