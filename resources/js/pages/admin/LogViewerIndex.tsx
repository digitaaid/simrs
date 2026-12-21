import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type LogFile = {
    name: string;
    size: number;
    modified: string;
};

type LogEntry = {
    date: string;
    level: string;
    text: string;
};

type Props = {
    files: LogFile[];
    selected: string;
    entries: LogEntry[];
    truncated: boolean;
    levels: string[];
    filters: {
        level: string;
        search: string;
    };
    tailKb: number;
};

const levelBadgeClass: Record<string, string> = {
    emergency: 'border-rose-300 bg-rose-100 text-rose-900 dark:border-rose-900 dark:bg-rose-950/60 dark:text-rose-200',
    alert: 'border-rose-300 bg-rose-100 text-rose-900 dark:border-rose-900 dark:bg-rose-950/60 dark:text-rose-200',
    critical: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    error: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300',
    notice: 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-300',
    info: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300',
    debug: 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

function formatFileSize(bytes: number): string {
    if (bytes <= 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const power = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    return `${(bytes / 1024 ** power).toFixed(power === 0 ? 0 : 2)} ${units[power]}`;
}

export default function LogViewerIndex({ files, selected, entries, truncated, levels, filters, tailKb }: Props) {
    const [file, setFile] = useState(selected);
    const [level, setLevel] = useState(filters.level);
    const [search, setSearch] = useState(filters.search);
    const [expanded, setExpanded] = useState<Record<number, boolean>>({});

    const applyFilter = (event?: FormEvent, overrideFile?: string) => {
        event?.preventDefault();
        const targetFile = overrideFile ?? file;
        router.get(
            '/rilt/log-viewer',
            {
                file: targetFile,
                level,
                search,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const resetFilter = () => {
        setLevel('');
        setSearch('');
        router.get('/rilt/log-viewer', { file, level: '', search: '' }, { replace: true });
    };

    const selectedMeta = files.find((item) => item.name === selected);

    return (
        <AppLayout
            title="Log Viewer"
            subtitle="Pemeriksaan berkas log aplikasi Laravel"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pengaturan' },
                { label: 'Log Viewer' },
            ]}
        >
            <Head title="Log Viewer" />

            <PageCard
                title="Log Viewer Aplikasi"
                subtitle={
                    selectedMeta
                        ? `${selectedMeta.name} · ${formatFileSize(selectedMeta.size)} · Diubah ${selectedMeta.modified}`
                        : 'Pilih berkas log untuk diperiksa'
                }
                actions={
                    selected ? (
                        <a
                            href={`/rilt/log-viewer/download?file=${encodeURIComponent(selected)}`}
                            className={riltButtonPrimaryClass}
                        >
                            Unduh Log
                        </a>
                    ) : null
                }
            >
                <form
                    onSubmit={(e) => applyFilter(e)}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Berkas Log
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={file}
                            onChange={(e) => {
                                const next = e.target.value;
                                setFile(next);
                                applyFilter(undefined, next);
                            }}
                        >
                            {files.length === 0 && <option value="">Tidak ada berkas log</option>}
                            {files.map((item) => (
                                <option key={item.name} value={item.name}>
                                    {item.name} ({formatFileSize(item.size)})
                                </option>
                            ))}
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Level Log
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={level}
                            onChange={(e) => setLevel(e.target.value)}
                        >
                            <option value="">Semua level</option>
                            {levels.map((lvl) => (
                                <option key={lvl} value={lvl}>
                                    {lvl.toUpperCase()}
                                </option>
                            ))}
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Cari Teks
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={search}
                            placeholder="Pesan error, stacktrace, URL..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </label>

                    <div className="flex items-end gap-2">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Terapkan
                        </button>
                        <button type="button" onClick={resetFilter} className={riltButtonSecondaryClass}>
                            Reset
                        </button>
                    </div>
                </form>

                {truncated && (
                    <div className="mb-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                        Berkas log berukuran besar. Hanya membaca <strong>{tailKb} KB</strong> terakhir (maksimal 300 entri terbaru).
                    </div>
                )}

                {entries.length === 0 ? (
                    <div className="rounded-lg border border-slate-200 p-8 text-center text-xs text-slate-500 dark:border-slate-700">
                        Tidak ada entri log yang sesuai dengan filter saat ini.
                    </div>
                ) : (
                    <div className="space-y-2">
                        {entries.map((entry, idx) => {
                            const isLong = entry.text.length > 260 || entry.text.includes('\n');
                            const isOpen = Boolean(expanded[idx]);
                            const preview = isLong && !isOpen ? `${entry.text.slice(0, 260)}…` : entry.text;

                            return (
                                <div
                                    key={`${entry.date}-${idx}`}
                                    className="rounded-lg border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"
                                >
                                    <div className="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                                        <div className="flex items-center gap-2">
                                            <span
                                                className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${
                                                    levelBadgeClass[entry.level] ??
                                                    'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                                }`}
                                            >
                                                {entry.level || 'other'}
                                            </span>
                                            <span className="font-mono text-[11px] text-slate-500">
                                                {entry.date || 'Tanpa timestamp'}
                                            </span>
                                        </div>
                                        {isLong && (
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setExpanded((cur) => ({ ...cur, [idx]: !cur[idx] }))
                                                }
                                                className="text-[11px] font-semibold text-teal-700 hover:underline dark:text-teal-400"
                                            >
                                                {isOpen ? 'Tutup detail' : 'Lihat lengkap'}
                                            </button>
                                        )}
                                    </div>
                                    <pre className="overflow-x-auto whitespace-pre-wrap break-words rounded bg-slate-50 p-2 font-mono text-[11px] text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                        {preview}
                                    </pre>
                                </div>
                            );
                        })}
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
