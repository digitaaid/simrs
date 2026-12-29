import { Head, Link, router } from '@inertiajs/react';
import React, { useMemo, useState } from 'react';
import { CalendarIcon, SearchIcon, XIcon } from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { FormField, riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { Pagination, type PaginationLinkItem } from '@/components/ui/Pagination';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface MonitoringRow {
    id: number;
    tanggalperiksa: string;
    kodebooking: string;
    nomorantrean: string | null;
    nama: string;
    norm: string;
    nomorkartu: string | null;
    namapoli: string | null;
    namadokter: string | null;
    method: string | null;
    taskid: number;
    jenispasien: string;
}

interface Summary {
    total: number;
    belum: number;
    proses: number;
    farmasi: number;
    selesai: number;
    batal: number;
    jkn: number;
    non_jkn: number;
}

interface Filters {
    tgl_awal: string;
    tgl_akhir: string;
    search: string;
    jenispasien: string;
    status: string;
}

interface Props {
    rows: {
        data: MonitoringRow[];
        total: number;
        from?: number | null;
        to?: number | null;
        links: PaginationLinkItem[];
    };
    summary: Summary;
    filters: Filters;
}

const TASKID_BADGE: Record<number, { label: string; className: string }> = {
    0: { label: '0 - Belum Checkin', className: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' },
    1: { label: '1 - Checkin', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' },
    2: { label: '2 - Pendaftaran', className: 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-200' },
    3: { label: '3 - Tunggu Poli', className: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200' },
    4: { label: '4 - Dilayani Poli', className: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200' },
    5: { label: '5 - Tunggu Farmasi', className: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200' },
    6: { label: '6 - Dilayani Farmasi', className: 'bg-fuchsia-100 text-fuchsia-800 dark:bg-fuchsia-900/50 dark:text-fuchsia-200' },
    7: { label: '7 - Selesai', className: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' },
    99: { label: '99 - Batal', className: 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200' },
};

function toIsoDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function getPresets() {
    const now = new Date();
    const today = toIsoDate(now);

    const last7 = new Date(now);
    last7.setDate(now.getDate() - 6);

    const startMonth = toIsoDate(new Date(now.getFullYear(), now.getMonth(), 1));

    const prevMonthStart = toIsoDate(new Date(now.getFullYear(), now.getMonth() - 1, 1));
    const prevMonthEnd = toIsoDate(new Date(now.getFullYear(), now.getMonth(), 0));

    return [
        { key: 'today', label: 'Hari Ini', tgl_awal: today, tgl_akhir: today },
        { key: '7d', label: '7 Hari', tgl_awal: toIsoDate(last7), tgl_akhir: today },
        { key: 'month', label: 'Bulan Ini', tgl_awal: startMonth, tgl_akhir: today },
        { key: 'prev_month', label: 'Bulan Lalu', tgl_awal: prevMonthStart, tgl_akhir: prevMonthEnd },
    ];
}

export default function MonitoringRajal({ rows, summary, filters }: Props) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [loading, setLoading] = useState(false);

    const presets = useMemo(() => getPresets(), []);

    const visit = (next: Partial<Filters>) => {
        const merged: Filters = {
            tgl_awal: next.tgl_awal ?? filters.tgl_awal,
            tgl_akhir: next.tgl_akhir ?? filters.tgl_akhir,
            search: next.search ?? filters.search,
            jenispasien: next.jenispasien ?? filters.jenispasien,
            status: next.status ?? filters.status,
        };

        const query: Record<string, string> = {
            tgl_awal: merged.tgl_awal,
            tgl_akhir: merged.tgl_akhir,
        };
        if (merged.search.trim() !== '') query.search = merged.search.trim();
        if (merged.jenispasien !== '') query.jenispasien = merged.jenispasien;
        if (merged.status !== '') query.status = merged.status;

        router.get('/monitoring-rajal', query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onStart: () => setLoading(true),
            onFinish: () => setLoading(false),
        });
    };

    const handleSearchSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        visit({ search });
    };

    const handleReset = () => {
        const monthPreset = presets.find((p) => p.key === 'month')!;
        setSearch('');
        router.get(
            '/monitoring-rajal',
            { tgl_awal: monthPreset.tgl_awal, tgl_akhir: monthPreset.tgl_akhir },
            {
                preserveState: false,
                replace: true,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );
    };

    const hasActiveExtraFilter =
        Boolean(filters.search) || Boolean(filters.jenispasien) || Boolean(filters.status);

    const kpiCards: {
        status: string;
        label: string;
        sublabel: string;
        value: number;
        accent: string;
        activeRing: string;
    }[] = [
        {
            status: '',
            label: 'Total Antrian',
            sublabel: `${summary.jkn} JKN · ${summary.non_jkn} Non JKN`,
            value: summary.total,
            accent: 'border-l-slate-500',
            activeRing: 'ring-2 ring-slate-400 border-slate-400',
        },
        {
            status: 'belum',
            label: 'Belum Checkin',
            sublabel: 'Task 0',
            value: summary.belum,
            accent: 'border-l-slate-400',
            activeRing: 'ring-2 ring-slate-400 border-slate-400',
        },
        {
            status: 'proses',
            label: 'Admisi & Poli',
            sublabel: 'Task 1–4',
            value: summary.proses,
            accent: 'border-l-sky-500',
            activeRing: 'ring-2 ring-sky-500 border-sky-500',
        },
        {
            status: 'farmasi',
            label: 'Farmasi',
            sublabel: 'Task 5–6',
            value: summary.farmasi,
            accent: 'border-l-purple-500',
            activeRing: 'ring-2 ring-purple-500 border-purple-500',
        },
        {
            status: 'selesai',
            label: 'Selesai',
            sublabel: 'Task 7',
            value: summary.selesai,
            accent: 'border-l-emerald-500',
            activeRing: 'ring-2 ring-emerald-500 border-emerald-500',
        },
        {
            status: 'batal',
            label: 'Batal',
            sublabel: 'Task 99',
            value: summary.batal,
            accent: 'border-l-rose-500',
            activeRing: 'ring-2 ring-rose-500 border-rose-500',
        },
    ];

    return (
        <AppLayout
            title="Monitoring Antrian Bulan"
            subtitle={`Periode ${formatTanggalIndonesia(filters.tgl_awal)} s/d ${formatTanggalIndonesia(filters.tgl_akhir)}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian' },
                { label: 'Monitoring Antrian Bulan' },
            ]}
        >
            <Head title="Monitoring Antrian Bulan" />

            <div className="space-y-4">
                {/* KPI Cards (Quick Status Filter) */}
                <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                    {kpiCards.map((card) => {
                        const isActive = filters.status === card.status;
                        return (
                            <button
                                key={card.label}
                                type="button"
                                onClick={() => visit({ status: isActive && card.status !== '' ? '' : card.status })}
                                className={`cursor-pointer rounded-xl border border-slate-200 border-l-4 ${card.accent} bg-white p-3 text-left shadow-xs transition hover:shadow-sm dark:border-slate-800 dark:bg-slate-900 ${
                                    isActive ? card.activeRing : ''
                                }`}
                                title={`Filter status: ${card.label}`}
                            >
                                <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                    {card.label}
                                </div>
                                <div className="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                                    {card.value.toLocaleString('id-ID')}
                                </div>
                                <div className="mt-0.5 truncate text-[10px] text-slate-400 dark:text-slate-500">
                                    {card.sublabel}
                                </div>
                            </button>
                        );
                    })}
                </div>

                {/* Main Card */}
                <PageCard
                    title={`Daftar Antrian (${rows.total.toLocaleString('id-ID')})`}
                    actions={
                        <Link
                            href="/rilt/monitoring-rajal"
                            className={`${riltButtonSecondaryClass} whitespace-nowrap`}
                        >
                            Rekap Per Hari
                        </Link>
                    }
                    bodyClassName="p-0"
                >
                    {/* Filter Bar */}
                    <div className="space-y-3 border-b border-line p-4">
                        {/* Quick Date Presets */}
                        <div className="flex flex-wrap items-center gap-1.5">
                            <span className="mr-1 inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                <CalendarIcon className="h-3.5 w-3.5" />
                                Rentang cepat:
                            </span>
                            {presets.map((preset) => {
                                const isPresetActive =
                                    filters.tgl_awal === preset.tgl_awal && filters.tgl_akhir === preset.tgl_akhir;
                                return (
                                    <button
                                        key={preset.key}
                                        type="button"
                                        onClick={() => visit({ tgl_awal: preset.tgl_awal, tgl_akhir: preset.tgl_akhir })}
                                        className={`cursor-pointer rounded-full border px-2.5 py-0.5 text-[11px] font-semibold transition ${
                                            isPresetActive
                                                ? 'border-brand bg-brand text-white'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'
                                        }`}
                                    >
                                        {preset.label}
                                    </button>
                                );
                            })}
                            {loading && (
                                <span className="ml-auto text-[11px] font-medium text-brand">Memuat data...</span>
                            )}
                        </div>

                        <form
                            onSubmit={handleSearchSubmit}
                            className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12"
                        >
                            <div className="lg:col-span-2">
                                <FormField label="Tanggal Awal">
                                    <DateInput
                                        value={filters.tgl_awal}
                                        onChange={(val) => val && visit({ tgl_awal: val })}
                                        clearable={false}
                                        max={filters.tgl_akhir || undefined}
                                    />
                                </FormField>
                            </div>

                            <div className="lg:col-span-2">
                                <FormField label="Tanggal Akhir">
                                    <DateInput
                                        value={filters.tgl_akhir}
                                        onChange={(val) => val && visit({ tgl_akhir: val })}
                                        clearable={false}
                                        min={filters.tgl_awal || undefined}
                                    />
                                </FormField>
                            </div>

                            <div className="lg:col-span-2">
                                <FormField label="Jenis Pasien">
                                    <select
                                        value={filters.jenispasien}
                                        onChange={(e) => visit({ jenispasien: e.target.value })}
                                        className={riltInputClass}
                                    >
                                        <option value="">Semua Jenis</option>
                                        <option value="JKN">JKN (BPJS)</option>
                                        <option value="NON JKN">Non JKN (Umum)</option>
                                    </select>
                                </FormField>
                            </div>

                            <div className="sm:col-span-2 lg:col-span-4">
                                <FormField label="Cari Pasien / Kode">
                                    <div className="relative">
                                        <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                        <input
                                            type="text"
                                            value={search}
                                            onChange={(e) => setSearch(e.target.value)}
                                            placeholder="Nama, No RM, NIK, No Kartu, Kode Booking, SEP..."
                                            className={`${riltInputClass} pr-8 pl-8`}
                                        />
                                        {search && (
                                            <button
                                                type="button"
                                                aria-label="Hapus pencarian"
                                                onClick={() => {
                                                    setSearch('');
                                                    if (filters.search) visit({ search: '' });
                                                }}
                                                className="absolute top-1/2 right-2 -translate-y-1/2 cursor-pointer rounded p-0.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                            >
                                                <XIcon className="h-3.5 w-3.5" />
                                            </button>
                                        )}
                                    </div>
                                </FormField>
                            </div>

                            <div className="flex items-end gap-2 sm:col-span-2 lg:col-span-2">
                                <button type="submit" className={`${riltButtonPrimaryClass} flex-1`}>
                                    Cari
                                </button>
                                {hasActiveExtraFilter && (
                                    <button
                                        type="button"
                                        onClick={handleReset}
                                        className={riltButtonSecondaryClass}
                                        title="Reset semua filter"
                                    >
                                        Reset
                                    </button>
                                )}
                            </div>
                        </form>
                    </div>

                    {/* Table */}
                    <div className={loading ? 'opacity-60 transition-opacity' : 'transition-opacity'}>
                        <ResponsiveTable>
                            <table className="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                                <thead className="bg-slate-50 text-left font-semibold text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-4 py-2.5 whitespace-nowrap">Tanggal / Antrian</th>
                                        <th className="px-4 py-2.5">Pasien</th>
                                        <th className="px-4 py-2.5">Poliklinik / Dokter</th>
                                        <th className="px-4 py-2.5 whitespace-nowrap">Jenis / Kanal</th>
                                        <th className="px-4 py-2.5 whitespace-nowrap">Status (Task ID)</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 bg-white dark:divide-slate-800 dark:bg-slate-900">
                                    {rows.data.length === 0 ? (
                                        <tr>
                                            <td colSpan={5}>
                                                <EmptyState
                                                    icon={<CalendarIcon className="h-5 w-5" />}
                                                    title="Tidak ada data antrian"
                                                    description={
                                                        hasActiveExtraFilter
                                                            ? 'Tidak ditemukan antrian yang cocok dengan filter aktif. Coba ubah kata kunci atau reset filter.'
                                                            : 'Belum ada data antrian pada rentang tanggal yang dipilih.'
                                                    }
                                                    action={
                                                        hasActiveExtraFilter ? (
                                                            <button
                                                                type="button"
                                                                onClick={handleReset}
                                                                className={riltButtonSecondaryClass}
                                                            >
                                                                Reset Filter
                                                            </button>
                                                        ) : undefined
                                                    }
                                                />
                                            </td>
                                        </tr>
                                    ) : (
                                        rows.data.map((r) => {
                                            const badge = TASKID_BADGE[r.taskid] ?? {
                                                label: `Task ${r.taskid}`,
                                                className:
                                                    'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                                            };
                                            const isJkn = r.jenispasien?.toUpperCase() === 'JKN';

                                            return (
                                                <tr
                                                    key={r.id}
                                                    className={`transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/50 ${
                                                        r.taskid === 99 ? 'opacity-70' : ''
                                                    }`}
                                                >
                                                    <td className="px-4 py-2.5 align-top whitespace-nowrap">
                                                        <div className="font-medium text-slate-800 dark:text-slate-100">
                                                            {formatTanggalIndonesia(r.tanggalperiksa)}
                                                        </div>
                                                        <div className="mt-0.5 flex items-center gap-1.5 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                                            {r.nomorantrean && (
                                                                <span className="rounded bg-slate-100 px-1.5 py-0.5 font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                                                    {r.nomorantrean}
                                                                </span>
                                                            )}
                                                            <span>{r.kodebooking}</span>
                                                        </div>
                                                    </td>
                                                    <td className="px-4 py-2.5 align-top">
                                                        <div className="font-semibold text-slate-900 dark:text-white">
                                                            {r.nama || '—'}
                                                        </div>
                                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                            RM: <span className="font-mono">{r.norm || '—'}</span>
                                                            {r.nomorkartu && (
                                                                <>
                                                                    {' · '}
                                                                    <span className="font-mono">{r.nomorkartu}</span>
                                                                </>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="px-4 py-2.5 align-top">
                                                        <div className="font-medium text-slate-800 dark:text-slate-200">
                                                            {r.namapoli || '—'}
                                                        </div>
                                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                            {r.namadokter || '—'}
                                                        </div>
                                                    </td>
                                                    <td className="px-4 py-2.5 align-top whitespace-nowrap">
                                                        <Badge variant={isJkn ? 'success' : 'warning'}>
                                                            {r.jenispasien || '—'}
                                                        </Badge>
                                                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                                            {r.method || '—'}
                                                        </div>
                                                    </td>
                                                    <td className="px-4 py-2.5 align-top whitespace-nowrap">
                                                        <span
                                                            className={`inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${badge.className}`}
                                                        >
                                                            {badge.label}
                                                        </span>
                                                    </td>
                                                </tr>
                                            );
                                        })
                                    )}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </div>

                    {/* Pagination */}
                    <Pagination
                        links={rows.links}
                        from={rows.from}
                        to={rows.to}
                        total={rows.total}
                        onNavigate={(url) =>
                            router.get(
                                url,
                                {},
                                {
                                    preserveState: true,
                                    preserveScroll: true,
                                    onStart: () => setLoading(true),
                                    onFinish: () => setLoading(false),
                                },
                            )
                        }
                    />
                </PageCard>
            </div>
        </AppLayout>
    );
}
