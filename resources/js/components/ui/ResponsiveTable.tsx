import React from 'react';

export interface ResponsiveTableColumn<T> {
    key: string;
    header: string;
    /** Tandai kolom sebagai judul utama pada tampilan card mobile */
    isPrimaryMobile?: boolean;
    /** Sembunyikan pada tampilan card mobile jika tidak relevan */
    hideOnMobile?: boolean;
    className?: string;
    headerClassName?: string;
    render: (row: T) => React.ReactNode;
}

interface ResponsiveTableProps<T = any> {
    columns?: ResponsiveTableColumn<T>[];
    data?: T[];
    keyExtractor?: (row: T, index: number) => string | number;
    renderMobileActions?: (row: T) => React.ReactNode;
    emptyMessage?: string;
    loading?: boolean;
    children?: React.ReactNode;
}

export function ResponsiveTable<T = any>({
    columns = [],
    data = [],
    keyExtractor,
    renderMobileActions,
    emptyMessage = 'Belum ada data untuk ditampilkan.',
    loading = false,
    children,
}: ResponsiveTableProps<T>) {
    if (children !== undefined) {
        return <div className="touch-scroll-x overflow-x-auto">{children}</div>;
    }

    if (loading) {
        return (
            <div className="space-y-2 p-4">
                {[1, 2, 3].map((idx) => (
                    <div
                        key={idx}
                        className="h-12 animate-pulse rounded-lg bg-slate-100 dark:bg-slate-800"
                    />
                ))}
            </div>
        );
    }

    if (data.length === 0) {
        return (
            <div className="px-4 py-8 text-center text-xs text-slate-500 dark:text-slate-400">
                {emptyMessage}
            </div>
        );
    }

    const resolveKey = (row: T, idx: number): string | number =>
        keyExtractor ? keyExtractor(row, idx) : idx;

    const primaryColumn = columns.find((col) => col.isPrimaryMobile) ?? columns[0];
    const detailColumns = columns.filter(
        (col) => col.key !== primaryColumn?.key && !col.hideOnMobile,
    );

    return (
        <>
            {/* Desktop & Tablet Landscape/Portrait Table */}
            <div className="touch-scroll-x hidden md:block">
                <table className="w-full border-collapse text-left text-xs">
                    <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            {columns.map((col) => (
                                <th
                                    key={col.key}
                                    className={`px-3.5 py-2.5 whitespace-nowrap ${col.headerClassName ?? ''}`}
                                >
                                    {col.header}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                        {data.map((row, idx) => (
                            <tr
                                key={resolveKey(row, idx)}
                                className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                            >
                                {columns.map((col) => (
                                    <td
                                        key={col.key}
                                        className={`px-3.5 py-2.5 text-slate-700 dark:text-slate-200 ${col.className ?? ''}`}
                                    >
                                        {col.render(row)}
                                    </td>
                                ))}
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* Smartphone Card List */}
            <div className="divide-y divide-slate-200 dark:divide-slate-800 md:hidden">
                {data.map((row, idx) => (
                    <div key={resolveKey(row, idx)} className="space-y-2.5 p-3.5">
                        {primaryColumn && (
                            <div className="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {primaryColumn.render(row)}
                            </div>
                        )}

                        <dl className="grid grid-cols-1 gap-1.5 text-xs">
                            {detailColumns.map((col) => (
                                <div
                                    key={col.key}
                                    className="flex items-start justify-between gap-3"
                                >
                                    <dt className="shrink-0 text-slate-500 dark:text-slate-400">
                                        {col.header}
                                    </dt>
                                    <dd className="min-w-0 text-right font-medium text-slate-700 dark:text-slate-200">
                                        {col.render(row)}
                                    </dd>
                                </div>
                            ))}
                        </dl>

                        {renderMobileActions && (
                            <div className="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-2.5 dark:border-slate-800">
                                {renderMobileActions(row)}
                            </div>
                        )}
                    </div>
                ))}
            </div>
        </>
    );
}
