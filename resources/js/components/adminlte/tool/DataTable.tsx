import React, { useMemo, useState } from 'react';
import { SearchIcon } from '@/components/layout/Icons';
import { type AdminlteTheme, cn } from '../theme';

export interface AdminlteDataTableHead<T = Record<string, unknown>> {
    key: string;
    label: string;
    sortable?: boolean;
    width?: string;
    className?: string;
    noExport?: boolean;
    render?: (row: T, index: number) => React.ReactNode;
}

export interface AdminlteDataTableProps<T extends Record<string, unknown>> {
    id?: string;
    heads: Array<string | AdminlteDataTableHead<T>>;
    data: T[];
    theme?: AdminlteTheme;
    headTheme?: 'light' | 'dark' | 'teal';
    striped?: boolean;
    hoverable?: boolean;
    bordered?: boolean;
    compressed?: boolean;
    searchable?: boolean;
    sortable?: boolean;
    pagination?: boolean;
    perPage?: number;
    perPageOptions?: number[];
    withButtons?: boolean;
    emptyMessage?: string;
    loading?: boolean;
    keyExtractor?: (row: T, index: number) => string | number;
    className?: string;
}

export function DataTable<T extends Record<string, unknown>>({
    id,
    heads,
    data,
    headTheme = 'light',
    striped = true,
    hoverable = true,
    bordered = false,
    compressed = false,
    searchable = true,
    sortable = true,
    pagination = true,
    perPage: initialPerPage = 10,
    perPageOptions = [10, 25, 50, 100],
    withButtons = false,
    emptyMessage = 'Tidak ada data yang cocok.',
    loading = false,
    keyExtractor,
    className,
}: AdminlteDataTableProps<T>) {
    const normalizedHeads: AdminlteDataTableHead<T>[] = useMemo(
        () =>
            heads.map((h, idx) =>
                typeof h === 'string'
                    ? { key: String(idx), label: h, sortable: true }
                    : h,
            ),
        [heads],
    );

    const [searchQuery, setSearchQuery] = useState('');
    const [sortKey, setSortKey] = useState<string | null>(null);
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('asc');
    const [page, setPage] = useState(1);
    const [perPage, setPerPage] = useState(initialPerPage);

    const filteredData = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) {
            return data;
        }
        return data.filter((row) =>
            Object.values(row).some((val) =>
                String(val ?? '')
                    .toLowerCase()
                    .includes(q),
            ),
        );
    }, [data, searchQuery]);

    const sortedData = useMemo(() => {
        if (!sortKey) {
            return filteredData;
        }
        return [...filteredData].sort((a, b) => {
            const valA = a[sortKey];
            const valB = b[sortKey];
            const strA = String(valA ?? '');
            const strB = String(valB ?? '');
            const cmp = strA.localeCompare(strB, 'id', { numeric: true });
            return sortDir === 'asc' ? cmp : -cmp;
        });
    }, [filteredData, sortKey, sortDir]);

    const totalPages = pagination
        ? Math.max(1, Math.ceil(sortedData.length / perPage))
        : 1;
    const safePage = Math.min(page, totalPages);

    const pagedData = useMemo(() => {
        if (!pagination) {
            return sortedData;
        }
        const start = (safePage - 1) * perPage;
        return sortedData.slice(start, start + perPage);
    }, [pagination, sortedData, safePage, perPage]);

    const handleSort = (key: string, colSortable?: boolean) => {
        if (!sortable || colSortable === false) {
            return;
        }
        if (sortKey === key) {
            setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortKey(key);
            setSortDir('asc');
        }
    };

    const exportCsv = () => {
        const exportCols = normalizedHeads.filter((col) => !col.noExport);
        const headerLine = exportCols.map((c) => `"${c.label}"`).join(',');
        const rows = sortedData.map((row) =>
            exportCols
                .map((c) => `"${String(row[c.key] ?? '').replace(/"/g, '""')}"`)
                .join(','),
        );
        const csv = [headerLine, ...rows].join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${id ?? 'datatable'}.csv`;
        link.click();
        URL.revokeObjectURL(url);
    };

    const theadClass =
        headTheme === 'dark'
            ? 'bg-slate-800 text-white dark:bg-slate-950'
            : headTheme === 'teal'
              ? 'bg-teal-600 text-white'
              : 'bg-slate-50 text-slate-600 dark:bg-slate-800/70 dark:text-slate-300';

    const cellPad = compressed ? 'px-2.5 py-1.5' : 'px-3.5 py-2.5';

    return (
        <div id={id} className={cn('space-y-3', className)}>
            {(searchable || pagination || withButtons) && (
                <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div className="flex flex-wrap items-center gap-2">
                        {pagination && (
                            <label className="flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-300">
                                <span>Tampil</span>
                                <select
                                    value={perPage}
                                    onChange={(e) => {
                                        setPerPage(Number(e.target.value));
                                        setPage(1);
                                    }}
                                    className="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800"
                                >
                                    {perPageOptions.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                            </label>
                        )}

                        {withButtons && (
                            <div className="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    onClick={exportCsv}
                                    className="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    CSV
                                </button>
                                <button
                                    type="button"
                                    onClick={() => window.print()}
                                    className="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    Print
                                </button>
                            </div>
                        )}
                    </div>

                    {searchable && (
                        <div className="relative w-full sm:w-64">
                            <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                            <input
                                type="search"
                                value={searchQuery}
                                onChange={(e) => {
                                    setSearchQuery(e.target.value);
                                    setPage(1);
                                }}
                                placeholder="Cari data..."
                                className="w-full rounded-lg border border-slate-300 bg-white py-1.5 pr-3 pl-8 text-xs text-slate-900 placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                        </div>
                    )}
                </div>
            )}

            <div className="touch-scroll-x overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                <table className="w-full border-collapse text-left text-xs">
                    <thead
                        className={cn(
                            'border-b border-slate-200 text-[11px] font-semibold uppercase dark:border-slate-800',
                            theadClass,
                        )}
                    >
                        <tr>
                            {normalizedHeads.map((head) => {
                                const canSort = sortable && head.sortable !== false;
                                return (
                                    <th
                                        key={head.key}
                                        style={head.width ? { width: head.width } : undefined}
                                        onClick={() => handleSort(head.key, head.sortable)}
                                        className={cn(
                                            cellPad,
                                            'whitespace-nowrap',
                                            bordered &&
                                                'border-r border-slate-200 last:border-r-0 dark:border-slate-700',
                                            canSort && 'cursor-pointer select-none',
                                            head.className,
                                        )}
                                    >
                                        <span className="inline-flex items-center gap-1">
                                            {head.label}
                                            {canSort && sortKey === head.key && (
                                                <span>{sortDir === 'asc' ? '▲' : '▼'}</span>
                                            )}
                                        </span>
                                    </th>
                                );
                            })}
                        </tr>
                    </thead>

                    <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                        {loading ? (
                            <tr>
                                <td
                                    colSpan={normalizedHeads.length}
                                    className="px-4 py-8 text-center text-slate-400"
                                >
                                    Memuat data...
                                </td>
                            </tr>
                        ) : pagedData.length === 0 ? (
                            <tr>
                                <td
                                    colSpan={normalizedHeads.length}
                                    className="px-4 py-8 text-center text-slate-400"
                                >
                                    {emptyMessage}
                                </td>
                            </tr>
                        ) : (
                            pagedData.map((row, rowIdx) => (
                                <tr
                                    key={
                                        keyExtractor
                                            ? keyExtractor(row, rowIdx)
                                            : rowIdx
                                    }
                                    className={cn(
                                        'transition',
                                        striped &&
                                            rowIdx % 2 === 1 &&
                                            'bg-slate-50/60 dark:bg-slate-800/30',
                                        hoverable &&
                                            'hover:bg-teal-50/40 dark:hover:bg-slate-800/60',
                                    )}
                                >
                                    {normalizedHeads.map((head) => (
                                        <td
                                            key={head.key}
                                            className={cn(
                                                cellPad,
                                                'text-slate-700 dark:text-slate-200',
                                                bordered &&
                                                    'border-r border-slate-200 last:border-r-0 dark:border-slate-800',
                                                head.className,
                                            )}
                                        >
                                            {head.render
                                                ? head.render(row, rowIdx)
                                                : String(row[head.key] ?? '-')}
                                        </td>
                                    ))}
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>

            {pagination && sortedData.length > 0 && (
                <div className="flex flex-col items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 sm:flex-row">
                    <span>
                        Menampilkan {(safePage - 1) * perPage + 1} -{' '}
                        {Math.min(safePage * perPage, sortedData.length)} dari{' '}
                        {sortedData.length} data
                    </span>

                    <div className="flex items-center gap-1">
                        <button
                            type="button"
                            disabled={safePage <= 1}
                            onClick={() => setPage((p) => Math.max(1, p - 1))}
                            className="rounded-lg border border-slate-300 bg-white px-2.5 py-1 font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                        >
                            Sebelumnya
                        </button>
                        <span className="px-2 font-medium tabular-nums">
                            {safePage} / {totalPages}
                        </span>
                        <button
                            type="button"
                            disabled={safePage >= totalPages}
                            onClick={() => setPage((p) => Math.min(totalPages, p + 1))}
                            className="rounded-lg border border-slate-300 bg-white px-2.5 py-1 font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                        >
                            Berikutnya
                        </button>
                    </div>
                </div>
            )}
        </div>
    );
}
