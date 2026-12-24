import { Head, Link, router } from '@inertiajs/react';
import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    Modal,
    PageCard,
    Pagination,
    ResponsiveTable,
    riltInputClass,
    type BadgeVariant,
    type PaginationLinkItem,
    type ResponsiveTableColumn,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface KunjunganRow {
    id: number;
    kode: string;
    counter: number;
    tgl_masuk: string | null;
    tgl_pulang: string | null;
    norm: string;
    nama: string;
    gender: string | null;
    tgl_lahir: string | null;
    nomorkartu: string | null;
    kelas: string | null;
    penjamin: string | null;
    unit_nama: string | null;
    dokter_nama: string | null;
    jaminan: string;
    cara_masuk: string | null;
    nomorreferensi: string | null;
    sep: string | null;
    diagnosa_awal: string | null;
    diagnosa1: string | null;
    diagnosa2: string | null;
    jeniskunjungan: string;
    status: string;
    status_pulang: string | null;
    alasan_pulang: string | null;
    keterangan: string | null;
    catatan: string | null;
}

interface Filters {
    search: string;
    tanggal: string;
    jenis: string;
    status: string;
    unit: string;
    sort: string;
    direction: 'asc' | 'desc';
    per_page: number;
}

interface Props {
    kunjungans: {
        data: KunjunganRow[];
        total: number;
        from: number | null;
        to: number | null;
        per_page: number;
        current_page: number;
        last_page: number;
        links: PaginationLinkItem[];
    };
    filters: Filters;
    units: { kode: string; nama: string }[];
    jaminans: Record<string, string>;
}

const STATUS_META: Record<string, { text: string; variant: BadgeVariant }> = {
    '1': { text: 'Aktif / Proses', variant: 'info' },
    '2': { text: 'Selesai', variant: 'success' },
    '99': { text: 'Batal', variant: 'danger' },
};

const JENIS_META: Record<string, string> = {
    '1': 'Rujukan FKTP',
    '2': 'Rujukan Internal',
    '3': 'Kontrol',
    '4': 'Rujukan Antar RS',
    '5': 'Rawat Inap',
    '6': 'Gawat Darurat',
};

const CARA_MASUK_META: Record<string, string> = {
    gp: 'Rujukan FKTP / Dokter',
    hosp: 'Rujukan RS Lain',
    born: 'Lahir di RS',
    other: 'Lainnya',
    emd: 'Instalasi Gawat Darurat',
    outp: 'Rawat Jalan',
    inp: 'Rawat Inap',
};

const SORT_OPTIONS: { value: string; label: string }[] = [
    { value: 'tgl_masuk', label: 'Tanggal Masuk' },
    { value: 'kode', label: 'Kode Kunjungan' },
    { value: 'norm', label: 'No RM' },
    { value: 'nama', label: 'Nama Pasien' },
    { value: 'status', label: 'Status' },
];

const PER_PAGE_OPTIONS = [15, 25, 50, 100];

const BULAN_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

function formatDateTimeId(value: string | null): string {
    if (!value) return '—';
    const match = /^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}:\d{2}))?/.exec(value);
    if (!match) return value;
    const [, y, m, d, time] = match;
    const bulan = BULAN_ID[Number(m) - 1] ?? m;
    return time ? `${Number(d)} ${bulan} ${y}, ${time}` : `${Number(d)} ${bulan} ${y}`;
}

function getRelativeIsoDate(offsetDays = 0): string {
    const dt = new Date();
    dt.setDate(dt.getDate() + offsetDays);
    const y = dt.getFullYear();
    const m = String(dt.getMonth() + 1).padStart(2, '0');
    const d = String(dt.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function CopyButton({ value, label }: { value: string; label: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = async (e: React.MouseEvent) => {
        e.stopPropagation();
        try {
            await navigator.clipboard.writeText(value);
            setCopied(true);
            showRiltToast('success', `${label} disalin ke clipboard.`);
            setTimeout(() => setCopied(false), 1500);
        } catch {
            showRiltToast('error', `Gagal menyalin ${label}.`);
        }
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={`Salin ${label}`}
            aria-label={`Salin ${label}`}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? (
                <svg className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            ) : (
                <svg className="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
            )}
        </button>
    );
}

function SortIcon({ active, direction }: { active: boolean; direction: 'asc' | 'desc' }) {
    if (!active) {
        return (
            <svg className="h-3 w-3 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        );
    }
    return direction === 'asc' ? (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m7 14 5-5 5 5" />
        </svg>
    ) : (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m7 10 5 5 5-5" />
        </svg>
    );
}

function DetailRow({ label, value }: { label: string; value: React.ReactNode }) {
    return (
        <div className="flex flex-col gap-0.5 border-b border-slate-100 py-2 last:border-b-0 sm:flex-row sm:items-start sm:justify-between sm:gap-4 dark:border-slate-800">
            <dt className="shrink-0 text-xs text-slate-500 dark:text-slate-400">{label}</dt>
            <dd className="text-xs font-medium text-slate-800 sm:text-right dark:text-slate-100">
                {value || '—'}
            </dd>
        </div>
    );
}

export default function KunjunganIndex({ kunjungans, filters, units, jaminans }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [isFetching, setIsFetching] = useState(false);
    const [detailTarget, setDetailTarget] = useState<KunjunganRow | null>(null);
    const [deleteTarget, setDeleteTarget] = useState<KunjunganRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const todayIso = useMemo(() => getRelativeIsoDate(0), []);
    const yesterdayIso = useMemo(() => getRelativeIsoDate(-1), []);

    const visit = useCallback(
        (params: Partial<Filters>) => {
            const next: Filters = { ...filters, ...params };
            router.get(
                '/rilt/kunjungan-pasien',
                {
                    search: next.search || undefined,
                    tanggal: next.tanggal || undefined,
                    jenis: next.jenis || undefined,
                    status: next.status || undefined,
                    unit: next.unit || undefined,
                    sort: next.sort,
                    direction: next.direction,
                    per_page: next.per_page !== 15 ? next.per_page : undefined,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace: true,
                    onStart: () => setIsFetching(true),
                    onFinish: () => setIsFetching(false),
                },
            );
        },
        [filters],
    );

    useEffect(() => {
        setSearch(filters.search);
    }, [filters.search]);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) {
            return;
        }
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
    }, [search, filters.search, visit]);

    const handleSort = useCallback(
        (field: string) => {
            visit({
                sort: field,
                direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
            });
        },
        [filters.direction, filters.sort, visit],
    );

    const hasActiveFilters =
        Boolean(filters.search) ||
        Boolean(filters.tanggal) ||
        Boolean(filters.unit) ||
        Boolean(filters.jenis) ||
        Boolean(filters.status);

    const resetFilters = () => {
        setSearch('');
        visit({
            search: '',
            tanggal: '',
            jenis: '',
            status: '',
            unit: '',
        });
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/kunjungan-pasien/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Data kunjungan ${deleteTarget.kode} berhasil dihapus.`);
                setDeleteTarget(null);
                if (detailTarget?.id === deleteTarget.id) {
                    setDetailTarget(null);
                }
            },
            onError: () => {
                showRiltToast('error', 'Gagal menghapus data kunjungan.');
            },
            onFinish: () => setDeleteBusy(false),
        });
    };

    const renderSortHeader = (field: string, label: string) => (
        <button
            type="button"
            onClick={() => handleSort(field)}
            className="inline-flex cursor-pointer items-center gap-1 font-semibold uppercase transition hover:text-brand focus-visible:outline-none"
            title={`Urutkan berdasarkan ${label}`}
        >
            <span>{label}</span>
            <SortIcon active={filters.sort === field} direction={filters.direction} />
        </button>
    );

    const columns: ResponsiveTableColumn<KunjunganRow>[] = useMemo(
        () => [
            {
                key: 'kode',
                header: 'Kode / Tgl Masuk',
                isPrimaryMobile: true,
                render: (row) => {
                    const st = STATUS_META[row.status] ?? { text: row.status, variant: 'neutral' as BadgeVariant };
                    return (
                        <div className="space-y-1">
                            <div className="flex flex-wrap items-center gap-1.5">
                                <span className="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-800 dark:bg-slate-800 dark:text-slate-100">
                                    {row.kode}
                                </span>
                                <CopyButton value={row.kode} label="Kode Kunjungan" />
                                <span className="md:hidden">
                                    <Badge variant={st.variant}>{st.text}</Badge>
                                </span>
                            </div>
                            <div className="text-[11px] font-normal text-slate-500 dark:text-slate-400">
                                {formatDateTimeId(row.tgl_masuk)}
                            </div>
                            {/* Mobile patient name */}
                            <div className="text-sm font-semibold text-slate-900 md:hidden dark:text-slate-100">
                                {row.nama}
                            </div>
                        </div>
                    );
                },
            },
            {
                key: 'pasien',
                header: 'Pasien',
                render: (row) => (
                    <div className="space-y-0.5">
                        <button
                            type="button"
                            onClick={() => setDetailTarget(row)}
                            className="hidden cursor-pointer text-left font-semibold text-slate-900 transition hover:text-brand md:inline dark:text-slate-100 dark:hover:text-brand"
                        >
                            {row.nama}
                        </button>
                        <div className="flex items-center justify-end gap-1 font-mono text-[11px] text-slate-500 md:justify-start dark:text-slate-400">
                            <span>RM: {row.norm}</span>
                            <CopyButton value={row.norm} label="No RM" />
                            <span className="font-sans text-slate-400">&bull; Ke-{row.counter}</span>
                        </div>
                    </div>
                ),
            },
            {
                key: 'unit',
                header: 'Unit / Dokter',
                render: (row) => (
                    <div className="space-y-0.5 text-xs">
                        <div className="font-medium text-slate-800 dark:text-slate-100">
                            {row.unit_nama || '—'}
                        </div>
                        <div className="text-[11px] text-slate-500 dark:text-slate-400">
                            {row.dokter_nama || '—'}
                        </div>
                        <div className="text-[10px] text-slate-400 dark:text-slate-500">
                            {JENIS_META[row.jeniskunjungan] ?? `Jenis ${row.jeniskunjungan}`}
                        </div>
                    </div>
                ),
            },
            {
                key: 'jaminan',
                header: 'Jaminan / SEP',
                render: (row) => (
                    <div className="space-y-0.5 text-xs">
                        <div className="font-medium text-slate-700 dark:text-slate-200">
                            {jaminans[row.jaminan] || row.jaminan}
                        </div>
                        {row.sep ? (
                            <div className="flex items-center justify-end gap-1 font-mono text-[11px] text-slate-500 md:justify-start dark:text-slate-400">
                                <span>{row.sep}</span>
                                <CopyButton value={row.sep} label="No SEP" />
                            </div>
                        ) : (
                            <div className="text-[11px] text-slate-400">Tanpa SEP</div>
                        )}
                    </div>
                ),
            },
            {
                key: 'status',
                header: 'Status',
                hideOnMobile: true,
                render: (row) => {
                    const st = STATUS_META[row.status] ?? { text: row.status, variant: 'neutral' as BadgeVariant };
                    return <Badge variant={st.variant}>{st.text}</Badge>;
                },
            },
            {
                key: 'aksi',
                header: 'Aksi',
                hideOnMobile: true,
                headerClassName: 'text-right',
                className: 'text-right whitespace-nowrap',
                render: (row) => (
                    <div className="inline-flex items-center justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => setDetailTarget(row)}
                            title="Lihat detail kunjungan"
                            aria-label={`Detail kunjungan ${row.kode}`}
                            className="h-7 w-7 border border-sky-200 bg-sky-50 px-0 text-sky-700 hover:bg-sky-100 focus-visible:ring-sky-400 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-300 dark:hover:bg-sky-900/50"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </Button>
                        <Link
                            href={`/rilt/kunjungan-pasien/edit/${row.id}`}
                            title="Edit kunjungan"
                            aria-label={`Edit kunjungan ${row.kode}`}
                            className="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-brand-soft-border bg-brand-soft text-brand-soft-text transition hover:opacity-85"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
                            </svg>
                        </Link>
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => setDeleteTarget(row)}
                            title="Hapus kunjungan"
                            aria-label={`Hapus kunjungan ${row.kode}`}
                            className="h-7 w-7 border border-rose-200 bg-rose-50 px-0 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-400 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            </svg>
                        </Button>
                    </div>
                ),
            },
        ],
        [jaminans],
    );

    const sortMap: Record<string, { field: string; label: string }> = {
        kode: { field: 'tgl_masuk', label: 'Kode / Tgl Masuk' },
        pasien: { field: 'nama', label: 'Pasien' },
        status: { field: 'status', label: 'Status' },
    };

    const unitNameByKode = useMemo(
        () => Object.fromEntries(units.map((u) => [u.kode, u.nama])),
        [units],
    );

    return (
        <AppLayout
            title="Data Kunjungan Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: 'Data Kunjungan Pasien' },
            ]}
        >
            <Head title="Data Kunjungan Pasien" />

            <PageCard
                title="Data Kunjungan Pasien"
                subtitle="Kelola registrasi kunjungan, lihat detail pelayanan, perbarui diagnosa/status, atau hapus kunjungan."
                badge={
                    <Badge variant="brand">
                        {kunjungans.total.toLocaleString('id-ID')} kunjungan
                    </Badge>
                }
                noPadding
                actions={
                    <Link
                        href="/rilt/kunjungan-pasien/create"
                        className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg border border-transparent bg-brand px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-hover focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:ring-offset-1 focus-visible:outline-none sm:min-h-7"
                    >
                        <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        Tambah Kunjungan
                    </Link>
                }
            >
                {/* Search & Filter Toolbar */}
                <div className="space-y-3 border-b border-slate-200 bg-surface p-4 dark:border-slate-800">
                    <div className="flex flex-col gap-2.5 lg:flex-row lg:items-center">
                        {/* Search Input */}
                        <div className="relative flex-1">
                            <svg
                                className="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth={2}
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input
                                type="search"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari kode kunjungan, No RM, nama pasien, No Kartu, SEP, atau no referensi..."
                                aria-label="Cari kunjungan"
                                className={`${riltInputClass} pr-9 pl-9`}
                            />
                            {search && (
                                <button
                                    type="button"
                                    onClick={() => setSearch('')}
                                    aria-label="Bersihkan pencarian"
                                    title="Bersihkan pencarian"
                                    className="absolute top-1/2 right-2.5 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                >
                                    <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            )}
                        </div>

                        {/* Date Filter + Quick Chips */}
                        <div className="flex flex-wrap items-center gap-1.5">
                            <input
                                type="date"
                                value={filters.tanggal}
                                onChange={(e) => visit({ tanggal: e.target.value })}
                                aria-label="Filter tanggal masuk"
                                className={`${riltInputClass} w-auto`}
                            />
                            <Button
                                size="sm"
                                variant={filters.tanggal === todayIso ? 'primary' : 'secondary'}
                                onClick={() =>
                                    visit({ tanggal: filters.tanggal === todayIso ? '' : todayIso })
                                }
                            >
                                Hari ini
                            </Button>
                            <Button
                                size="sm"
                                variant={filters.tanggal === yesterdayIso ? 'primary' : 'secondary'}
                                onClick={() =>
                                    visit({ tanggal: filters.tanggal === yesterdayIso ? '' : yesterdayIso })
                                }
                            >
                                Kemarin
                            </Button>
                        </div>
                    </div>

                    {/* Second Filter Row */}
                    <div className="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                        <select
                            aria-label="Filter unit / poliklinik"
                            value={filters.unit}
                            onChange={(e) => visit({ unit: e.target.value })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[160px]`}
                        >
                            <option value="">Semua Unit / Poli</option>
                            {units.map((u) => (
                                <option key={u.kode} value={u.kode}>
                                    {u.nama}
                                </option>
                            ))}
                        </select>

                        <select
                            aria-label="Filter jenis kunjungan"
                            value={filters.jenis}
                            onChange={(e) => visit({ jenis: e.target.value })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[155px]`}
                        >
                            <option value="">Semua Jenis</option>
                            {Object.entries(JENIS_META).map(([val, label]) => (
                                <option key={val} value={val}>
                                    {label}
                                </option>
                            ))}
                        </select>

                        <select
                            aria-label="Filter status kunjungan"
                            value={filters.status}
                            onChange={(e) => visit({ status: e.target.value })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[140px]`}
                        >
                            <option value="">Semua Status</option>
                            <option value="1">Aktif / Proses</option>
                            <option value="2">Selesai</option>
                            <option value="99">Batal</option>
                        </select>

                        <select
                            aria-label="Urutkan berdasarkan"
                            value={filters.sort}
                            onChange={(e) => visit({ sort: e.target.value })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[150px]`}
                        >
                            {SORT_OPTIONS.map((opt) => (
                                <option key={opt.value} value={opt.value}>
                                    Urut: {opt.label}
                                </option>
                            ))}
                        </select>

                        <Button
                            variant="secondary"
                            size="md"
                            onClick={() =>
                                visit({
                                    direction: filters.direction === 'asc' ? 'desc' : 'asc',
                                })
                            }
                            className="w-full sm:w-auto"
                        >
                            {filters.direction === 'asc' ? '↑ Naik' : '↓ Turun'}
                        </Button>

                        <select
                            aria-label="Jumlah data per halaman"
                            value={filters.per_page}
                            onChange={(e) => visit({ per_page: Number(e.target.value) })}
                            className={`${riltInputClass} w-full sm:w-auto sm:min-w-[95px]`}
                        >
                            {PER_PAGE_OPTIONS.map((opt) => (
                                <option key={opt} value={opt}>
                                    {opt} / hal
                                </option>
                            ))}
                        </select>
                    </div>

                    {/* Active Filter & Loading Bar */}
                    {(hasActiveFilters || isFetching) && (
                        <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div className="flex flex-wrap items-center gap-1.5">
                                {filters.search && (
                                    <Badge variant="info">Pencarian: &ldquo;{filters.search}&rdquo;</Badge>
                                )}
                                {filters.tanggal && (
                                    <Badge variant="info">Tanggal: {formatDateTimeId(filters.tanggal)}</Badge>
                                )}
                                {filters.unit && (
                                    <Badge variant="neutral">
                                        Unit: {unitNameByKode[filters.unit] || filters.unit}
                                    </Badge>
                                )}
                                {filters.jenis && (
                                    <Badge variant="neutral">
                                        Jenis: {JENIS_META[filters.jenis] || filters.jenis}
                                    </Badge>
                                )}
                                {filters.status && (
                                    <Badge variant={STATUS_META[filters.status]?.variant ?? 'neutral'}>
                                        Status: {STATUS_META[filters.status]?.text ?? filters.status}
                                    </Badge>
                                )}
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={resetFilters}
                                        className="ml-1 cursor-pointer font-medium text-brand hover:underline"
                                    >
                                        Reset semua filter
                                    </button>
                                )}
                            </div>
                            {isFetching && (
                                <span className="inline-flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                    <span className="h-3 w-3 animate-spin rounded-full border-2 border-brand border-t-transparent" />
                                    Memuat data...
                                </span>
                            )}
                        </div>
                    )}
                </div>

                {/* Data Table (Desktop) / Cards (Mobile) */}
                {kunjungans.data.length === 0 ? (
                    <EmptyState
                        title={
                            hasActiveFilters
                                ? 'Tidak ada kunjungan yang cocok'
                                : 'Belum ada data kunjungan'
                        }
                        description={
                            hasActiveFilters
                                ? 'Coba ubah kata kunci, tanggal, atau reset filter untuk melihat semua kunjungan.'
                                : 'Tambahkan registrasi kunjungan pasien pertama Anda sekarang.'
                        }
                        icon={
                            <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round">
                                <rect width="18" height="18" x="3" y="4" rx="2" />
                                <line x1="16" x2="16" y1="2" y2="6" />
                                <line x1="8" x2="8" y1="2" y2="6" />
                                <line x1="3" x2="21" y1="10" y2="10" />
                            </svg>
                        }
                        action={
                            hasActiveFilters ? (
                                <Button variant="secondary" onClick={resetFilters}>
                                    Reset Filter
                                </Button>
                            ) : (
                                <Link
                                    href="/rilt/kunjungan-pasien/create"
                                    className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg bg-brand px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-hover"
                                >
                                    + Tambah Kunjungan
                                </Link>
                            )
                        }
                    />
                ) : (
                    <>
                        {/* Desktop Table */}
                        <div className={`touch-scroll-x hidden transition-opacity md:block ${isFetching ? 'opacity-60' : ''}`}>
                            <table className="w-full border-collapse text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        {columns.map((col) => {
                                            const sortMeta = sortMap[col.key];
                                            return (
                                                <th
                                                    key={col.key}
                                                    aria-sort={
                                                        sortMeta && filters.sort === sortMeta.field
                                                            ? filters.direction === 'asc'
                                                                ? 'ascending'
                                                                : 'descending'
                                                            : undefined
                                                    }
                                                    className={`px-3.5 py-2.5 whitespace-nowrap ${col.headerClassName ?? ''}`}
                                                >
                                                    {sortMeta
                                                        ? renderSortHeader(sortMeta.field, sortMeta.label)
                                                        : col.header}
                                                </th>
                                            );
                                        })}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {kunjungans.data.map((row) => (
                                        <tr
                                            key={row.id}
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

                        {/* Mobile Card List */}
                        <div className={`md:hidden ${isFetching ? 'opacity-60' : ''}`}>
                            <ResponsiveTable
                                columns={columns}
                                data={kunjungans.data}
                                keyExtractor={(row) => row.id}
                                renderMobileActions={(row) => (
                                    <>
                                        <Button
                                            variant="ghost"
                                            size="md"
                                            onClick={() => setDetailTarget(row)}
                                            title="Lihat detail kunjungan"
                                            aria-label={`Detail kunjungan ${row.kode}`}
                                            className="h-8 w-8 border border-sky-200 bg-sky-50 px-0 text-sky-700 hover:bg-sky-100 focus-visible:ring-sky-400 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-300 dark:hover:bg-sky-900/50"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </Button>
                                        <Link
                                            href={`/rilt/kunjungan-pasien/edit/${row.id}`}
                                            title="Edit kunjungan"
                                            aria-label={`Edit kunjungan ${row.kode}`}
                                            className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-brand-soft-border bg-brand-soft text-brand-soft-text"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M12 20h9" />
                                                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
                                            </svg>
                                        </Link>
                                        <Button
                                            variant="ghost"
                                            size="md"
                                            onClick={() => setDeleteTarget(row)}
                                            title="Hapus kunjungan"
                                            aria-label={`Hapus kunjungan ${row.kode}`}
                                            className="h-8 w-8 border border-rose-200 bg-rose-50 px-0 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-400 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </Button>
                                    </>
                                )}
                            />
                        </div>
                    </>
                )}

                <Pagination
                    links={kunjungans.links}
                    from={kunjungans.from}
                    to={kunjungans.to}
                    total={kunjungans.total}
                    onNavigate={(url) =>
                        router.get(
                            url,
                            {},
                            {
                                preserveState: true,
                                preserveScroll: true,
                                onStart: () => setIsFetching(true),
                                onFinish: () => setIsFetching(false),
                            },
                        )
                    }
                />
            </PageCard>

            {/* Detail Kunjungan Modal */}
            <Modal
                open={Boolean(detailTarget)}
                onClose={() => setDetailTarget(null)}
                title={detailTarget ? `Detail Kunjungan: ${detailTarget.kode}` : 'Detail Kunjungan'}
                size="lg"
                footer={
                    detailTarget ? (
                        <>
                            <Button
                                variant="ghost"
                                onClick={() => setDeleteTarget(detailTarget)}
                                className="mr-auto text-rose-600 hover:bg-rose-50 dark:text-rose-400"
                            >
                                Hapus
                            </Button>
                            <Button variant="secondary" onClick={() => setDetailTarget(null)}>
                                Tutup
                            </Button>
                            <Link
                                href={`/rilt/kunjungan-pasien/edit/${detailTarget.id}`}
                                className="inline-flex min-h-8 items-center justify-center rounded-lg bg-brand px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-hover"
                            >
                                Edit Kunjungan
                            </Link>
                        </>
                    ) : null
                }
            >
                {detailTarget && (
                    <div className="space-y-4">
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-800 dark:bg-slate-800/50">
                            <div>
                                <div className="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {detailTarget.nama}
                                </div>
                                <div className="font-mono text-xs text-slate-500 dark:text-slate-400">
                                    RM: {detailTarget.norm} &bull; Kunjungan ke-{detailTarget.counter}
                                </div>
                            </div>
                            <Badge variant={STATUS_META[detailTarget.status]?.variant ?? 'neutral'}>
                                {STATUS_META[detailTarget.status]?.text ?? detailTarget.status}
                            </Badge>
                        </div>

                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <dl className="rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                                <div className="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Informasi Kunjungan
                                </div>
                                <DetailRow label="Tanggal Masuk" value={formatDateTimeId(detailTarget.tgl_masuk)} />
                                <DetailRow label="Tanggal Pulang" value={formatDateTimeId(detailTarget.tgl_pulang)} />
                                <DetailRow label="Unit / Poli" value={detailTarget.unit_nama} />
                                <DetailRow label="Dokter" value={detailTarget.dokter_nama} />
                                <DetailRow
                                    label="Jenis Kunjungan"
                                    value={JENIS_META[detailTarget.jeniskunjungan] ?? detailTarget.jeniskunjungan}
                                />
                                <DetailRow
                                    label="Cara Masuk"
                                    value={detailTarget.cara_masuk ? (CARA_MASUK_META[detailTarget.cara_masuk] ?? detailTarget.cara_masuk) : '—'}
                                />
                            </dl>

                            <dl className="rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                                <div className="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Jaminan &amp; Diagnosa
                                </div>
                                <DetailRow label="Jaminan" value={jaminans[detailTarget.jaminan] || detailTarget.jaminan} />
                                <DetailRow label="No Kartu" value={detailTarget.nomorkartu} />
                                <DetailRow label="No SEP" value={detailTarget.sep} />
                                <DetailRow label="No Referensi" value={detailTarget.nomorreferensi} />
                                <DetailRow label="Diagnosa Awal" value={detailTarget.diagnosa_awal} />
                                <DetailRow label="Diagnosa Utama" value={detailTarget.diagnosa1} />
                                <DetailRow label="Diagnosa Sekunder" value={detailTarget.diagnosa2} />
                            </dl>
                        </div>

                        {(detailTarget.status_pulang || detailTarget.alasan_pulang || detailTarget.keterangan || detailTarget.catatan) && (
                            <dl className="rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                                <div className="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Kepulangan &amp; Catatan
                                </div>
                                {detailTarget.status_pulang && (
                                    <DetailRow label="Status Pulang" value={detailTarget.status_pulang} />
                                )}
                                {detailTarget.alasan_pulang && (
                                    <DetailRow label="Alasan Pulang" value={detailTarget.alasan_pulang} />
                                )}
                                {detailTarget.keterangan && (
                                    <DetailRow label="Keterangan" value={detailTarget.keterangan} />
                                )}
                                {detailTarget.catatan && (
                                    <DetailRow label="Catatan" value={detailTarget.catatan} />
                                )}
                            </dl>
                        )}
                    </div>
                )}
            </Modal>

            {/* Delete Confirmation Dialog */}
            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Data Kunjungan?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Kunjungan{' '}
                            <span className="font-mono font-semibold">{deleteTarget.kode}</span>{' '}
                            atas nama <strong>{deleteTarget.nama}</strong> (RM:{' '}
                            <span className="font-mono">{deleteTarget.norm}</span>) akan dihapus.
                            Tindakan ini dapat memengaruhi data pelayanan terkait.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
