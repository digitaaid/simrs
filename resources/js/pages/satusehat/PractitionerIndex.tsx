import { Head, router } from '@inertiajs/react';
import { FormEvent, useCallback, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    InfoIcon,
    SearchIcon,
    SearchXIcon,
    StethoscopeIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { MaskedSensitiveValue } from '@/components/ui/MaskedSensitiveValue';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { Pagination, type PaginationLinkItem } from '@/components/ui/Pagination';
import AppLayout from '@/layouts/AppLayout';
import {
    maskSensitiveValue,
    redactSensitiveFhirJson,
} from '@/lib/sensitive';
import { showRiltToast } from '@/lib/toast';

type DokterRow = {
    id: number;
    kode: string;
    kodejkn?: string | null;
    nama: string;
    nik: string | null;
    idpractitioner: string | null;
};

type Props = {
    dokters: {
        data: DokterRow[];
        links: PaginationLinkItem[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: { search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number };
};

type LookupResponse = {
    ok: boolean;
    message: string;
    data: unknown;
};

type SyncResponse = {
    ok: boolean;
    code?: number;
    not_found?: boolean;
    message: string;
    idpractitioner?: string | null;
};

type ParsedFhirPractitioner = {
    id: string;
    name: string;
    nik: string | null;
    gender: string | null;
    birthDate: string | null;
    active: boolean | null;
};

type StatusFilter = 'all' | 'synced' | 'unsynced';
type PractitionerAuditSource = 'table' | 'lookup_input' | 'lookup_modal';

const PRACTITIONER_AUDIT_ENDPOINT = '/rilt/satusehat/practitioner/log-nik-access';

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function logPractitionerNikAccess(
    action: 'reveal' | 'copy',
    source: PractitionerAuditSource,
    id?: number,
): void {
    void fetch(PRACTITIONER_AUDIT_ENDPOINT, {
        method: 'POST',
        headers: csrfHeaders(),
        body: JSON.stringify({
            action,
            field: 'nik',
            source,
            id,
        }),
    }).catch(() => {
        // Ignore audit transport errors silently on the client side.
    });
}

function formatTanggal(value: string | null | undefined): string | null {
    if (!value) {
        return null;
    }

    const parsed = new Date(value);
    if (Number.isNaN(parsed.getTime())) {
        return value;
    }

    return parsed.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

function formatGender(value: string | null | undefined): string | null {
    if (!value) {
        return null;
    }

    const normalized = value.trim().toLowerCase();
    if (normalized === 'male' || normalized === 'l' || normalized === 'laki-laki') {
        return 'Laki-laki';
    }
    if (normalized === 'female' || normalized === 'p' || normalized === 'perempuan') {
        return 'Perempuan';
    }

    return value;
}

function parsePractitionerResource(resource: Record<string, unknown>): ParsedFhirPractitioner | null {
    if (resource.resourceType !== 'Practitioner' && typeof resource.id !== 'string') {
        return null;
    }

    const names = Array.isArray(resource.name) ? resource.name : [];
    const firstName = (names[0] ?? {}) as Record<string, unknown>;
    let displayName = typeof firstName.text === 'string' ? firstName.text.trim() : '';

    if (!displayName) {
        const parts: string[] = [];
        if (Array.isArray(firstName.prefix)) {
            parts.push(...firstName.prefix.filter((item): item is string => typeof item === 'string'));
        }
        if (Array.isArray(firstName.given)) {
            parts.push(...firstName.given.filter((item): item is string => typeof item === 'string'));
        }
        if (typeof firstName.family === 'string') {
            parts.push(firstName.family);
        }
        if (Array.isArray(firstName.suffix)) {
            parts.push(...firstName.suffix.filter((item): item is string => typeof item === 'string'));
        }
        displayName = parts.join(' ').trim();
    }

    const identifiers = Array.isArray(resource.identifier) ? resource.identifier : [];
    const nikIdentifier = identifiers.find((item) => {
        const entry = item as Record<string, unknown>;
        return typeof entry.system === 'string' && entry.system.includes('/nik');
    }) as Record<string, unknown> | undefined;

    return {
        id: typeof resource.id === 'string' ? resource.id : '-',
        name: displayName || 'Nama tidak tersedia',
        nik: typeof nikIdentifier?.value === 'string' ? nikIdentifier.value : null,
        gender: typeof resource.gender === 'string' ? formatGender(resource.gender) : null,
        birthDate: typeof resource.birthDate === 'string' ? formatTanggal(resource.birthDate) : null,
        active: typeof resource.active === 'boolean' ? resource.active : null,
    };
}

function extractFhirPractitioners(payload: unknown): ParsedFhirPractitioner[] {
    if (!payload || typeof payload !== 'object') {
        return [];
    }

    const obj = payload as Record<string, unknown>;
    if (obj.resourceType === 'Practitioner') {
        const parsed = parsePractitionerResource(obj);
        return parsed ? [parsed] : [];
    }

    if (obj.resourceType === 'Bundle' && Array.isArray(obj.entry)) {
        return obj.entry
            .map((entry) => {
                if (!entry || typeof entry !== 'object') {
                    return null;
                }
                const resource = (entry as Record<string, unknown>).resource;
                if (!resource || typeof resource !== 'object') {
                    return null;
                }
                return parsePractitionerResource(resource as Record<string, unknown>);
            })
            .filter((item): item is ParsedFhirPractitioner => item !== null);
    }

    return [];
}

function SpinnerIcon({ className = 'h-3.5 w-3.5' }: { className?: string }) {
    return (
        <svg
            className={`animate-spin ${className}`}
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
            <path
                className="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"
            />
        </svg>
    );
}

function SyncIcon({ className = 'h-3.5 w-3.5' }: { className?: string }) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={1.75}
            strokeLinecap="round"
            strokeLinejoin="round"
            className={className}
            aria-hidden="true"
        >
            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
            <path d="M16 16h5v5" />
        </svg>
    );
}

export default function PractitionerIndex({ dokters, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState<StatusFilter>(
        filters.filterSync === 'synced' || filters.filterSync === 'unsynced' ? filters.filterSync : 'all',
    );
    const [isFiltering, setIsFiltering] = useState(false);

    const [lookupType, setLookupType] = useState<'nik' | 'ihs'>('nik');
    const [lookupValue, setLookupValue] = useState('');
    const [showLookupNik, setShowLookupNik] = useState(false);
    const [lookupLoading, setLookupLoading] = useState(false);
    const [lookupError, setLookupError] = useState<string | null>(null);
    const [lookupResult, setLookupResult] = useState<{
        type: 'nik' | 'ihs';
        query: string;
        response: LookupResponse;
    } | null>(null);

    const [syncingId, setSyncingId] = useState<number | null>(null);
    const [notFoundIds, setNotFoundIds] = useState<Set<number>>(() => new Set());
    const [syncedIds, setSyncedIds] = useState<Record<number, string>>({});

    const syncPercent = stats.total > 0 ? Math.round((stats.synced / stats.total) * 1000) / 10 : 0;
    const hasActiveFilter = search.trim() !== '' || filterSync !== 'all';

    const parsedPractitioners = useMemo(
        () => (lookupResult ? extractFhirPractitioners(lookupResult.response.data) : []),
        [lookupResult],
    );

    const applyFilter = useCallback((nextSearch: string, nextStatus: StatusFilter) => {
        router.get(
            '/rilt/satusehat/practitioner',
            { search: nextSearch.trim(), filterSync: nextStatus },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setIsFiltering(true),
                onFinish: () => setIsFiltering(false),
            },
        );
    }, []);

    const handleFilterSubmit = (e: FormEvent) => {
        e.preventDefault();
        applyFilter(search, filterSync);
    };

    const handleStatusChange = (nextStatus: StatusFilter) => {
        setFilterSync(nextStatus);
        applyFilter(search, nextStatus);
    };

    const handleResetFilter = () => {
        setSearch('');
        setFilterSync('all');
        applyFilter('', 'all');
    };

    const performLookup = async (type: 'nik' | 'ihs', rawValue: string) => {
        const value = rawValue.trim();
        if (!value) {
            setLookupError(`Masukkan ${type === 'nik' ? 'NIK (16 digit)' : 'Practitioner ID'} terlebih dahulu.`);
            return;
        }

        setLookupError(null);
        setLookupLoading(true);
        try {
            const res = await fetch('/rilt/satusehat/practitioner/lookup', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ type, value }),
            });

            const data = (await res.json()) as LookupResponse;
            setLookupResult({ type, query: value, response: data });
        } catch {
            setLookupError('Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setLookupLoading(false);
        }
    };

    const handleLookupSubmit = (e: FormEvent) => {
        e.preventDefault();
        void performLookup(lookupType, lookupValue);
    };

    const handleRowLookup = (dokter: DokterRow) => {
        const effectiveId = syncedIds[dokter.id] || dokter.idpractitioner;
        if (effectiveId) {
            setLookupType('ihs');
            setLookupValue(effectiveId);
            void performLookup('ihs', effectiveId);
        } else if (dokter.nik) {
            setLookupType('nik');
            setLookupValue(dokter.nik);
            void performLookup('nik', dokter.nik);
        }
    };

    const syncPractitioner = async (dokter: DokterRow) => {
        setSyncingId(dokter.id);
        try {
            const res = await fetch('/rilt/satusehat/practitioner/sync', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ id: dokter.id }),
            });
            const data = (await res.json()) as SyncResponse;

            if (data.ok) {
                if (data.idpractitioner) {
                    const newId = data.idpractitioner;
                    setSyncedIds((prev) => ({ ...prev, [dokter.id]: newId }));
                }
                setNotFoundIds((prev) => {
                    if (!prev.has(dokter.id)) {
                        return prev;
                    }
                    const next = new Set(prev);
                    next.delete(dokter.id);
                    return next;
                });
                showRiltToast(
                    'success',
                    data.message || `Practitioner ID ${dokter.nama} berhasil disinkronkan.`,
                );
                router.reload({ only: ['dokters', 'stats'] });
                return;
            }

            if (data.not_found) {
                setNotFoundIds((prev) => {
                    const next = new Set(prev);
                    next.add(dokter.id);
                    return next;
                });
                showRiltToast(
                    'warning',
                    data.message || 'Data Practitioner Tidak Ditemukan Di Server Satu Sehat.',
                );
                return;
            }

            showRiltToast('error', data.message || 'Gagal mengambil Practitioner ID.');
        } catch {
            showRiltToast('error', 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setSyncingId(null);
        }
    };

    return (
        <AppLayout
            title="Satu Sehat - Practitioner"
            subtitle="Sinkronisasi Practitioner ID dokter dan tenaga kesehatan dengan Satu Sehat Kemenkes"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Practitioner' }]}
        >
            <Head title="Satu Sehat - Practitioner" />

            {/* Stat Cards (clickable quick filters) */}
            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                <button
                    type="button"
                    onClick={() => handleStatusChange('all')}
                    className={`group flex cursor-pointer items-center justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'all'
                            ? 'border-brand bg-brand-soft/40 ring-1 ring-brand/30'
                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/70 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700'
                    }`}
                >
                    <div>
                        <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                            Total Dokter / Nakes
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                            {stats.total.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Klik untuk tampilkan semua
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-200/80 dark:bg-slate-800 dark:text-slate-300">
                        <StethoscopeIcon className="h-5 w-5" />
                    </div>
                </button>

                <button
                    type="button"
                    onClick={() => handleStatusChange('synced')}
                    className={`group flex cursor-pointer flex-col justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'synced'
                            ? 'border-emerald-500 bg-emerald-50/70 ring-1 ring-emerald-500/30 dark:bg-emerald-950/30'
                            : 'border-slate-200 bg-white hover:border-emerald-300 hover:bg-emerald-50/30 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-800'
                    }`}
                >
                    <div className="flex w-full items-center justify-between gap-2">
                        <div>
                            <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                                Sudah Sync ID
                            </div>
                            <div className="mt-1 text-2xl font-bold tracking-tight text-emerald-700 dark:text-emerald-400">
                                {stats.synced.toLocaleString('id-ID')}
                            </div>
                        </div>
                        <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400">
                            <CheckCircle2Icon className="h-5 w-5" />
                        </div>
                    </div>
                    <div className="mt-2.5 w-full">
                        <div className="mb-1 flex items-center justify-between text-[11px]">
                            <span className="text-slate-500 dark:text-slate-400">Cakupan Sinkronisasi</span>
                            <span className="font-semibold text-emerald-700 dark:text-emerald-400">
                                {syncPercent.toLocaleString('id-ID')}%
                            </span>
                        </div>
                        <div className="h-1.5 w-full overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950/70">
                            <div
                                className="h-full rounded-full bg-emerald-600 transition-all duration-500 dark:bg-emerald-500"
                                style={{ width: `${Math.min(100, syncPercent)}%` }}
                            />
                        </div>
                    </div>
                </button>

                <button
                    type="button"
                    onClick={() => handleStatusChange('unsynced')}
                    className={`group flex cursor-pointer items-center justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'unsynced'
                            ? 'border-amber-500 bg-amber-50/70 ring-1 ring-amber-500/30 dark:bg-amber-950/30'
                            : 'border-slate-200 bg-white hover:border-amber-300 hover:bg-amber-50/30 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-800'
                    }`}
                >
                    <div>
                        <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                            Belum Sync ID
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-amber-600 dark:text-amber-400">
                            {stats.unsynced.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Perlu pengecekan / sinkronisasi
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400">
                        <AlertTriangleIcon className="h-5 w-5" />
                    </div>
                </button>
            </div>

            {/* Quick Direct Lookup Card */}
            <PageCard
                className="mb-4"
                title="Cek Langsung ke Satu Sehat"
                subtitle="Lookup data Practitioner secara real-time di server Kemenkes menggunakan NIK atau Practitioner ID"
                badge={<Badge variant="info">Live API</Badge>}
            >
                <form onSubmit={handleLookupSubmit} className="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <select
                        aria-label="Metode lookup Satu Sehat"
                        className={`${riltInputClass} sm:w-44`}
                        value={lookupType}
                        onChange={(e) => {
                            setLookupType(e.target.value as 'nik' | 'ihs');
                            setLookupError(null);
                            setShowLookupNik(false);
                        }}
                    >
                        <option value="nik">Berdasarkan NIK</option>
                        <option value="ihs">Berdasarkan Practitioner ID</option>
                    </select>

                    <div className="relative flex-1 sm:max-w-sm">
                        <input
                            type={lookupType === 'nik' && !showLookupNik ? 'password' : 'text'}
                            aria-label={lookupType === 'nik' ? 'Masukkan NIK dokter' : 'Masukkan Practitioner ID'}
                            className={`${riltInputClass} pr-8 font-mono`}
                            value={lookupValue}
                            placeholder={
                                lookupType === 'nik'
                                    ? 'Contoh: 3201xxxxxxxxxxxx (16 digit NIK)'
                                    : 'Contoh: 10009880728 (Practitioner ID)'
                            }
                            onFocus={() => {
                                if (lookupType === 'nik' && lookupValue && !showLookupNik) {
                                    setShowLookupNik(true);
                                    logPractitionerNikAccess('reveal', 'lookup_input');
                                    showRiltToast(
                                        'info',
                                        'NIK ditampilkan. Aktivitas ini tercatat di log aktifitas.',
                                    );
                                }
                            }}
                            onBlur={() => {
                                if (lookupType === 'nik' && showLookupNik) {
                                    setShowLookupNik(false);
                                }
                            }}
                            onChange={(e) => {
                                setLookupValue(e.target.value);
                                if (lookupError) {
                                    setLookupError(null);
                                }
                            }}
                        />
                        {lookupValue && (
                            <button
                                type="button"
                                onClick={() => {
                                    setLookupValue('');
                                    setLookupError(null);
                                    setShowLookupNik(false);
                                }}
                                aria-label="Bersihkan input lookup"
                                className="absolute top-1/2 right-2 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </button>
                        )}
                    </div>

                    <button type="submit" disabled={lookupLoading} className={riltButtonPrimaryClass}>
                        {lookupLoading ? <SpinnerIcon /> : <SearchIcon className="h-3.5 w-3.5" />}
                        {lookupLoading ? 'Mencari...' : 'Cek Satu Sehat'}
                    </button>
                </form>

                {lookupError && (
                    <div className="mt-2.5 flex items-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                        <XCircleIcon className="h-4 w-4 shrink-0" />
                        <span>{lookupError}</span>
                    </div>
                )}
            </PageCard>

            {/* Practitioner Table Card */}
            <PageCard
                title="Daftar Dokter & Tenaga Kesehatan"
                subtitle={`Menampilkan ${dokters.total.toLocaleString('id-ID')} dokter sesuai filter`}
                noPadding
                actions={
                    <div className="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                        {(
                            [
                                { value: 'all', label: 'Semua' },
                                { value: 'synced', label: 'Sudah Sync' },
                                { value: 'unsynced', label: 'Belum Sync' },
                            ] as const
                        ).map((tab) => (
                            <button
                                key={tab.value}
                                type="button"
                                onClick={() => handleStatusChange(tab.value)}
                                className={`cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-medium transition ${
                                    filterSync === tab.value
                                        ? 'bg-brand text-white shadow-xs'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
                                }`}
                            >
                                {tab.label}
                            </button>
                        ))}
                    </div>
                }
            >
                {/* Search Bar */}
                <form
                    onSubmit={handleFilterSubmit}
                    className="flex flex-wrap items-center gap-2 border-b border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div className="relative flex-1 sm:max-w-md">
                        <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                        <input
                            aria-label="Cari dokter atau tenaga kesehatan"
                            className={`${riltInputClass} pl-8 pr-8`}
                            value={search}
                            placeholder="Cari kode, nama dokter, NIK, atau Practitioner ID..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                        {search && (
                            <button
                                type="button"
                                onClick={() => {
                                    setSearch('');
                                    applyFilter('', filterSync);
                                }}
                                aria-label="Hapus kata kunci pencarian"
                                className="absolute top-1/2 right-2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </button>
                        )}
                    </div>

                    <button type="submit" disabled={isFiltering} className={riltButtonPrimaryClass}>
                        {isFiltering ? <SpinnerIcon /> : <SearchIcon className="h-3.5 w-3.5" />}
                        Cari
                    </button>

                    {hasActiveFilter && (
                        <button type="button" onClick={handleResetFilter} className={riltButtonSecondaryClass}>
                            Reset Filter
                        </button>
                    )}
                </form>

                {/* Table / Empty State */}
                {dokters.data.length === 0 ? (
                    <EmptyState
                        icon={<SearchXIcon className="h-5 w-5" />}
                        title="Dokter tidak ditemukan"
                        description={
                            hasActiveFilter
                                ? 'Tidak ada data dokter yang cocok dengan pencarian atau filter status saat ini.'
                                : 'Belum ada data dokter / tenaga kesehatan yang tersimpan.'
                        }
                        action={
                            hasActiveFilter ? (
                                <button
                                    type="button"
                                    onClick={handleResetFilter}
                                    className={riltButtonSecondaryClass}
                                >
                                    Tampilkan Semua Dokter
                                </button>
                            ) : undefined
                        }
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[780px] text-left text-xs">
                            <thead className="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 dark:bg-slate-800/70 dark:text-slate-400">
                                <tr>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Kode
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Nama Dokter
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        NIK
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Aksi
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Practitioner ID
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 text-center font-semibold dark:border-slate-700">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {dokters.data.map((d) => {
                                    const effectiveId = syncedIds[d.id] || d.idpractitioner;
                                    const isSynced = Boolean(effectiveId && effectiveId.trim() !== '');
                                    const hasNik = Boolean(d.nik && d.nik.trim() !== '');
                                    const isRowSyncing = syncingId === d.id;
                                    const isNotFound = !isSynced && notFoundIds.has(d.id);

                                    return (
                                        <tr
                                            key={d.id}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3 font-mono font-semibold text-slate-800 dark:text-slate-100">
                                                {d.kode}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="font-semibold text-slate-800 dark:text-slate-100">
                                                    {d.nama}
                                                </div>
                                                {d.kodejkn && (
                                                    <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                        Kode BPJS/JKN: <span className="font-mono">{d.kodejkn}</span>
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-slate-700 dark:text-slate-300">
                                                {hasNik ? (
                                                    <MaskedSensitiveValue
                                                        value={d.nik!}
                                                        label="NIK"
                                                        auditSource="table"
                                                        auditEndpoint={PRACTITIONER_AUDIT_ENDPOINT}
                                                        auditNorm={String(d.id)}
                                                    />
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 text-[11px] text-rose-600 dark:text-rose-400">
                                                        <InfoIcon className="h-3.5 w-3.5" />
                                                        Belum ada NIK
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex items-center justify-start gap-1.5">
                                                    {(isSynced || hasNik) && (
                                                        <button
                                                            type="button"
                                                            onClick={() => handleRowLookup(d)}
                                                            title={
                                                                isSynced
                                                                    ? 'Cek detail dokter di Satu Sehat berdasarkan Practitioner ID'
                                                                    : 'Cek data dokter di Satu Sehat berdasarkan NIK'
                                                            }
                                                            aria-label={
                                                                isSynced
                                                                    ? 'Cek detail dokter di Satu Sehat berdasarkan Practitioner ID'
                                                                    : 'Cek data dokter di Satu Sehat berdasarkan NIK'
                                                            }
                                                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                        >
                                                            <EyeIcon className="h-3.5 w-3.5" />
                                                        </button>
                                                    )}
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            void syncPractitioner(d);
                                                        }}
                                                        disabled={!hasNik || isRowSyncing}
                                                        title={
                                                            hasNik
                                                                ? isSynced
                                                                    ? 'Get Ulang Practitioner ID dari Satu Sehat'
                                                                    : 'Get ID (Ambil Practitioner ID dari Satu Sehat)'
                                                                : 'Lengkapi NIK dokter terlebih dahulu untuk mengambil Practitioner ID'
                                                        }
                                                        aria-label={
                                                            hasNik
                                                                ? isSynced
                                                                    ? 'Get Ulang Practitioner ID dari Satu Sehat'
                                                                    : 'Get ID (Ambil Practitioner ID dari Satu Sehat)'
                                                                : 'Lengkapi NIK dokter terlebih dahulu'
                                                        }
                                                        className={
                                                            isSynced
                                                                ? 'inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-teal-200 bg-teal-50 text-teal-700 transition hover:bg-teal-100 focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 dark:border-teal-800/70 dark:bg-teal-950/50 dark:text-teal-300 dark:hover:bg-teal-900/60'
                                                                : 'inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-brand text-white transition hover:bg-brand-hover focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50'
                                                        }
                                                    >
                                                        {isRowSyncing ? (
                                                            <SpinnerIcon className="h-3.5 w-3.5" />
                                                        ) : (
                                                            <SyncIcon className="h-3.5 w-3.5" />
                                                        )}
                                                    </button>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {isSynced ? (
                                                    <div className="inline-flex items-center rounded-md border border-teal-200/80 bg-teal-50/70 px-2 py-0.5 font-mono text-[11px] font-medium text-teal-800 dark:border-teal-800/70 dark:bg-teal-950/40 dark:text-teal-300">
                                                        {effectiveId}
                                                    </div>
                                                ) : (
                                                    <span className="text-slate-400">—</span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-center">
                                                {isSynced ? (
                                                    <Badge variant="success">
                                                        <CheckCircle2Icon className="h-3 w-3" />
                                                        Tersinkron
                                                    </Badge>
                                                ) : isNotFound ? (
                                                    <Badge variant="danger">Tidak Ditemukan</Badge>
                                                ) : hasNik ? (
                                                    <Badge variant="warning">Belum Sync</Badge>
                                                ) : (
                                                    <Badge variant="danger">Tanpa NIK</Badge>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                )}

                <Pagination
                    links={dokters.links}
                    from={dokters.from}
                    to={dokters.to}
                    total={dokters.total}
                />
            </PageCard>

            {/* Lookup Result Modal */}
            <Modal
                open={lookupResult !== null}
                onClose={() => setLookupResult(null)}
                title="Hasil Cek Practitioner Satu Sehat"
                subtitle={
                    lookupResult
                        ? lookupResult.type === 'nik'
                            ? `NIK: ${maskSensitiveValue(lookupResult.query)}`
                            : `Practitioner ID: ${lookupResult.query}`
                        : undefined
                }
                size="lg"
                footer={
                    <button
                        type="button"
                        onClick={() => setLookupResult(null)}
                        className={riltButtonSecondaryClass}
                    >
                        Tutup
                    </button>
                }
            >
                {lookupResult && (
                    <div className="space-y-4">
                        <div
                            className={`flex items-start gap-2.5 rounded-lg border px-3.5 py-2.5 text-xs ${
                                lookupResult.response.ok
                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300'
                                    : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300'
                            }`}
                        >
                            {lookupResult.response.ok ? (
                                <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                            ) : (
                                <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                            )}
                            <div>
                                <div className="font-semibold">
                                    {lookupResult.response.ok
                                        ? 'Koneksi & Lookup Berhasil'
                                        : 'Lookup Tidak Berhasil'}
                                </div>
                                <div className="mt-0.5">{lookupResult.response.message}</div>
                            </div>
                        </div>

                        {parsedPractitioners.length > 0 ? (
                            <div className="space-y-3">
                                {parsedPractitioners.map((pr, idx) => (
                                    <div
                                        key={`${pr.id}-${idx}`}
                                        className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700 dark:bg-slate-800/40"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2.5 dark:border-slate-700">
                                            <div>
                                                <div className="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                    Data Practitioner Satu Sehat
                                                </div>
                                                <div className="mt-0.5 text-sm font-bold text-slate-900 dark:text-slate-100">
                                                    {pr.name}
                                                </div>
                                            </div>
                                            {pr.active !== null && (
                                                <Badge variant={pr.active ? 'success' : 'neutral'}>
                                                    {pr.active ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            )}
                                        </div>

                                        <dl className="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Practitioner ID
                                                </dt>
                                                <dd className="mt-0.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {pr.id}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    NIK
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {pr.nik ? (
                                                        <MaskedSensitiveValue
                                                            value={pr.nik}
                                                            label="NIK"
                                                            auditSource="lookup_modal"
                                                            auditEndpoint={PRACTITIONER_AUDIT_ENDPOINT}
                                                        />
                                                    ) : (
                                                        '-'
                                                    )}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Jenis Kelamin
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {pr.gender ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Tanggal Lahir
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {pr.birthDate ?? '-'}
                                                </dd>
                                            </div>
                                        </dl>
                                    </div>
                                ))}
                            </div>
                        ) : lookupResult.response.ok ? (
                            <EmptyState
                                className="rounded-lg border border-dashed border-slate-300 py-6 dark:border-slate-700"
                                title="Data practitioner tidak ditemukan"
                                description="Server Satu Sehat tidak mengembalikan record dokter/nakes yang cocok dengan pencarian ini."
                            />
                        ) : null}

                        <details className="rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                            <summary className="cursor-pointer px-3.5 py-2 text-xs font-medium text-slate-600 select-none hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100">
                                Lihat Respon JSON Mentah (untuk kebutuhan teknis)
                            </summary>
                            <div className="border-t border-slate-200 p-3 dark:border-slate-700">
                                <pre className="max-h-72 overflow-auto rounded-lg bg-slate-50 p-3 font-mono text-[11px] break-words whitespace-pre-wrap text-slate-700 dark:bg-slate-950 dark:text-slate-300">
                                    {JSON.stringify(redactSensitiveFhirJson(lookupResult.response), null, 2)}
                                </pre>
                            </div>
                        </details>
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
