import { Head, router } from '@inertiajs/react';
import { FormEvent, useCallback, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    PencilIcon,
    SearchIcon,
    SearchXIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { Pagination, type PaginationLinkItem } from '@/components/ui/Pagination';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type UnitRow = {
    id: number;
    kode: string;
    nama: string;
    idorganization: string | null;
};

type Props = {
    units: {
        data: UnitRow[];
        links: PaginationLinkItem[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: { search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number };
};

type SyncResponse = {
    ok: boolean;
    code?: number;
    message: string;
    idorganization?: string | null;
};

type LookupType = 'name' | 'id' | 'partof';

type LookupResponse = {
    ok: boolean;
    message: string;
    data: unknown;
};

type ParsedFhirOrganization = {
    id: string;
    name: string;
    active: boolean | null;
    type: string | null;
    partOf: string | null;
    address: string | null;
};

type EditOrgForm = {
    unit_id: number;
    id: string;
    organization_id: string;
    identifier: string;
    name: string;
    active: boolean;
    type_code: string;
    type_display: string;
    phone: string;
    email: string;
    url: string;
    address: string;
    postalCode: string;
    province: string;
    city: string;
    district: string;
    village: string;
};

type UpdateOrgResponse = {
    ok?: boolean;
    code?: number;
    message?: string;
    errors?: Record<string, string[]>;
};

const ORG_TYPES = [
    { code: 'dept', display: 'Hospital Department' },
    { code: 'team', display: 'Organizational team' },
    { code: 'prov', display: 'Healthcare Provider' },
    { code: 'cg', display: 'Community Group' },
] as const;

type StatusFilter = 'all' | 'synced' | 'unsynced';

function parseOrganizationResource(resource: Record<string, unknown>): ParsedFhirOrganization | null {
    if (resource.resourceType !== 'Organization' && typeof resource.id !== 'string') {
        return null;
    }

    const types = Array.isArray(resource.type) ? resource.type : [];
    const firstType = (types[0] ?? {}) as Record<string, unknown>;
    const codings = Array.isArray(firstType.coding) ? firstType.coding : [];
    const firstCoding = (codings[0] ?? {}) as Record<string, unknown>;
    const typeLabel =
        (typeof firstCoding.display === 'string' && firstCoding.display) ||
        (typeof firstCoding.code === 'string' && firstCoding.code) ||
        null;

    const partOfObj = (resource.partOf ?? null) as Record<string, unknown> | null;
    const partOfRef = typeof partOfObj?.reference === 'string' ? partOfObj.reference : null;

    const addresses = Array.isArray(resource.address) ? resource.address : [];
    const firstAddr = (addresses[0] ?? {}) as Record<string, unknown>;
    const addrLines = Array.isArray(firstAddr.line)
        ? firstAddr.line.filter((item): item is string => typeof item === 'string')
        : [];
    const city = typeof firstAddr.city === 'string' ? firstAddr.city : '';
    const addressText = [...addrLines, city].filter(Boolean).join(', ') || null;

    return {
        id: typeof resource.id === 'string' ? resource.id : '-',
        name: typeof resource.name === 'string' ? resource.name : 'Nama tidak tersedia',
        active: typeof resource.active === 'boolean' ? resource.active : null,
        type: typeLabel,
        partOf: partOfRef,
        address: addressText,
    };
}

function extractFhirOrganizations(payload: unknown): ParsedFhirOrganization[] {
    if (!payload || typeof payload !== 'object') {
        return [];
    }

    const obj = payload as Record<string, unknown>;
    if (obj.resourceType === 'Organization') {
        const parsed = parseOrganizationResource(obj);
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
                return parseOrganizationResource(resource as Record<string, unknown>);
            })
            .filter((item): item is ParsedFhirOrganization => item !== null);
    }

    return [];
}

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function BuildingIcon({ className = 'h-5 w-5' }: { className?: string }) {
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
            <rect width="16" height="20" x="4" y="2" rx="2" ry="2" />
            <path d="M9 22v-4h6v4" />
            <path d="M8 6h.01" />
            <path d="M16 6h.01" />
            <path d="M12 6h.01" />
            <path d="M12 10h.01" />
            <path d="M12 14h.01" />
            <path d="M16 10h.01" />
            <path d="M16 14h.01" />
            <path d="M8 10h.01" />
            <path d="M8 14h.01" />
        </svg>
    );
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

export default function OrganizationIndex({ units, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState<StatusFilter>(
        filters.filterSync === 'synced' || filters.filterSync === 'unsynced' ? filters.filterSync : 'all',
    );
    const [isFiltering, setIsFiltering] = useState(false);
    const [syncingId, setSyncingId] = useState<number | null>(null);
    const [syncedIds, setSyncedIds] = useState<Record<number, string>>({});

    const [lookupType, setLookupType] = useState<LookupType>('name');
    const [lookupValue, setLookupValue] = useState('');
    const [lookupLoading, setLookupLoading] = useState(false);
    const [lookupError, setLookupError] = useState<string | null>(null);
    const [lookupResult, setLookupResult] = useState<{
        type: LookupType;
        query: string;
        response: LookupResponse;
    } | null>(null);

    const [editModalOpen, setEditModalOpen] = useState(false);
    const [editLoading, setEditLoading] = useState(false);
    const [editSubmitting, setEditSubmitting] = useState(false);
    const [editError, setEditError] = useState<string | null>(null);
    const [editForm, setEditForm] = useState<EditOrgForm | null>(null);

    const parsedOrganizations = useMemo(
        () => (lookupResult ? extractFhirOrganizations(lookupResult.response.data) : []),
        [lookupResult],
    );

    const syncPercent = stats.total > 0 ? Math.round((stats.synced / stats.total) * 1000) / 10 : 0;
    const hasActiveFilter = search.trim() !== '' || filterSync !== 'all';

    const applyFilter = useCallback((nextSearch: string, nextStatus: StatusFilter) => {
        router.get(
            '/rilt/satusehat/organization',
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

    const performLookup = async (type: LookupType, rawValue: string) => {
        const value = rawValue.trim();
        if (type !== 'partof' && !value) {
            setLookupError(
                type === 'id'
                    ? 'Masukkan Organization ID terlebih dahulu.'
                    : 'Masukkan nama unit / Organization terlebih dahulu.',
            );
            return;
        }

        setLookupError(null);
        setLookupLoading(true);
        try {
            const res = await fetch('/rilt/satusehat/organization/lookup', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ type, value }),
            });
            const data = (await res.json()) as LookupResponse;
            setLookupResult({ type, query: value || 'Organization Induk RS', response: data });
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

    const handleRowLookup = (unit: UnitRow) => {
        const effectiveId = syncedIds[unit.id] || unit.idorganization;
        if (effectiveId) {
            setLookupType('id');
            setLookupValue(effectiveId);
            void performLookup('id', effectiveId);
        } else {
            setLookupType('name');
            setLookupValue(unit.nama);
            void performLookup('name', unit.nama);
        }
    };

    const openEditModal = async (unit: UnitRow) => {
        setEditModalOpen(true);
        setEditLoading(true);
        setEditError(null);
        setEditForm(null);

        try {
            const res = await fetch(
                `/rilt/satusehat/organization/edit-payload?id=${encodeURIComponent(String(unit.id))}`,
                {
                    headers: { Accept: 'application/json' },
                },
            );
            const payload = (await res.json()) as {
                ok?: boolean;
                message?: string;
                data?: EditOrgForm;
            };

            if (!res.ok || !payload.ok || !payload.data) {
                const msg = payload.message || 'Gagal memuat data Organization.';
                setEditError(msg);
                showRiltToast('error', msg);
                return;
            }

            setEditForm(payload.data);
        } catch {
            const msg = 'Gagal menghubungi server untuk memuat data Organization.';
            setEditError(msg);
            showRiltToast('error', msg);
        } finally {
            setEditLoading(false);
        }
    };

    const updateEditField = <K extends keyof EditOrgForm>(
        key: K,
        value: EditOrgForm[K],
    ) => {
        setEditForm((prev) => (prev ? { ...prev, [key]: value } : prev));
        if (editError) {
            setEditError(null);
        }
    };

    const handleEditSubmit = async (e: FormEvent) => {
        e.preventDefault();
        if (!editForm) {
            return;
        }

        setEditSubmitting(true);
        setEditError(null);
        try {
            const res = await fetch('/rilt/satusehat/organization/update', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(editForm),
            });
            const data = (await res.json()) as UpdateOrgResponse;

            if (res.ok && data.ok) {
                setEditModalOpen(false);
                setEditForm(null);
                showRiltToast(
                    'success',
                    data.message || `Organization ${editForm.name} berhasil diperbarui.`,
                );
                router.reload({ only: ['units', 'stats'] });
                return;
            }

            const firstValidationError = data.errors
                ? Object.values(data.errors).flat()[0]
                : undefined;
            const msg =
                firstValidationError ||
                data.message ||
                'Gagal memperbarui Organization di Satu Sehat.';
            setEditError(msg);
            showRiltToast('error', msg);
        } catch {
            const msg = 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.';
            setEditError(msg);
            showRiltToast('error', msg);
        } finally {
            setEditSubmitting(false);
        }
    };

    const syncOrg = async (unit: UnitRow) => {
        setSyncingId(unit.id);
        try {
            const res = await fetch('/rilt/satusehat/organization/sync', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ id: unit.id }),
            });
            const data = (await res.json()) as SyncResponse;

            if (data.ok) {
                if (data.idorganization) {
                    const newId = data.idorganization;
                    setSyncedIds((prev) => ({ ...prev, [unit.id]: newId }));
                }
                showRiltToast(
                    'success',
                    data.message || `Organization unit ${unit.nama} berhasil disinkronkan.`,
                );
                router.reload({ only: ['units', 'stats'] });
                return;
            }

            showRiltToast('error', data.message || 'Gagal sinkronisasi Organization.');
        } catch {
            showRiltToast('error', 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setSyncingId(null);
        }
    };

    return (
        <AppLayout
            title="Satu Sehat - Organization"
            subtitle="Sinkronisasi Organization Unit / Poliklinik ke Satu Sehat Kemenkes"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Organization' }]}
        >
            <Head title="Satu Sehat - Organization" />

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
                            Total Unit
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                            {stats.total.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Klik untuk tampilkan semua
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-200/80 dark:bg-slate-800 dark:text-slate-300">
                        <BuildingIcon className="h-5 w-5" />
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
                                Sudah Sync Organization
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
                            Belum Sync
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-amber-600 dark:text-amber-400">
                            {stats.unsynced.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Perlu pembuatan Organization ID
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
                subtitle="Lookup Organization berdasarkan nama, Organization ID, atau daftar sub-unit di bawah Organization induk RS (partof)"
                badge={<Badge variant="info">Live API</Badge>}
            >
                <form onSubmit={handleLookupSubmit} className="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <select
                        aria-label="Metode lookup Organization"
                        className={`${riltInputClass} sm:w-52`}
                        value={lookupType}
                        onChange={(e) => {
                            setLookupType(e.target.value as LookupType);
                            setLookupError(null);
                        }}
                    >
                        <option value="name">Berdasarkan Nama</option>
                        <option value="id">Berdasarkan Organization ID</option>
                        <option value="partof">Sub-unit RS (PartOf)</option>
                    </select>

                    {lookupType !== 'partof' && (
                        <div className="relative flex-1 sm:max-w-sm">
                            <input
                                aria-label={lookupType === 'id' ? 'Organization ID' : 'Nama Organization'}
                                className={`${riltInputClass} pr-8 ${lookupType === 'id' ? 'font-mono' : ''}`}
                                value={lookupValue}
                                placeholder={
                                    lookupType === 'id'
                                        ? 'Contoh: abddd50b-b22f-4d68-...'
                                        : 'Contoh: Rawat Jalan / IGD'
                                }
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
                                    }}
                                    aria-label="Bersihkan input lookup"
                                    className="absolute top-1/2 right-2 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                >
                                    <XIcon className="h-3.5 w-3.5" />
                                </button>
                            )}
                        </div>
                    )}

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

            {/* Table Card */}
            <PageCard
                title="Data Organization Unit"
                subtitle={`Menampilkan ${units.total.toLocaleString('id-ID')} unit sesuai filter`}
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
                            aria-label="Cari unit"
                            className={`${riltInputClass} pl-8 pr-8`}
                            value={search}
                            placeholder="Cari kode unit, nama unit, atau Organization ID..."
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
                {units.data.length === 0 ? (
                    <EmptyState
                        icon={<SearchXIcon className="h-5 w-5" />}
                        title="Unit tidak ditemukan"
                        description={
                            hasActiveFilter
                                ? 'Tidak ada data unit yang cocok dengan pencarian atau filter status saat ini.'
                                : 'Belum ada data unit yang tersimpan.'
                        }
                        action={
                            hasActiveFilter ? (
                                <button
                                    type="button"
                                    onClick={handleResetFilter}
                                    className={riltButtonSecondaryClass}
                                >
                                    Tampilkan Semua Unit
                                </button>
                            ) : undefined
                        }
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[680px] text-left text-xs">
                            <thead className="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 dark:bg-slate-800/70 dark:text-slate-400">
                                <tr>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Kode Unit
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Nama Unit
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Aksi
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Organization ID
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 text-center font-semibold dark:border-slate-700">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {units.data.map((u) => {
                                    const effectiveId = syncedIds[u.id] || u.idorganization;
                                    const isSynced = Boolean(effectiveId && effectiveId.trim() !== '');
                                    const isRowSyncing = syncingId === u.id;

                                    return (
                                        <tr
                                            key={u.id}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3 font-mono font-semibold text-slate-800 dark:text-slate-100">
                                                {u.kode}
                                            </td>
                                            <td className="px-4 py-3 font-semibold text-slate-800 dark:text-slate-100">
                                                {u.nama}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex items-center justify-start gap-1.5">
                                                    <button
                                                        type="button"
                                                        onClick={() => handleRowLookup(u)}
                                                        title={
                                                            isSynced
                                                                ? 'Cek detail Organization di Satu Sehat berdasarkan ID'
                                                                : 'Cari Organization ini di Satu Sehat berdasarkan nama'
                                                        }
                                                        aria-label={
                                                            isSynced
                                                                ? 'Cek detail Organization di Satu Sehat berdasarkan ID'
                                                                : 'Cari Organization ini di Satu Sehat berdasarkan nama'
                                                        }
                                                        className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                    >
                                                        <EyeIcon className="h-3.5 w-3.5" />
                                                    </button>
                                                    {isSynced && (
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                void openEditModal(u);
                                                            }}
                                                            title="Edit Organization di Satu Sehat (PUT /Organization/:id)"
                                                            aria-label="Edit Organization di Satu Sehat"
                                                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-sky-200 bg-sky-50 text-sky-700 transition hover:bg-sky-100 focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:outline-none dark:border-sky-800/70 dark:bg-sky-950/50 dark:text-sky-300 dark:hover:bg-sky-900/60"
                                                        >
                                                            <PencilIcon className="h-3.5 w-3.5" />
                                                        </button>
                                                    )}
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            void syncOrg(u);
                                                        }}
                                                        disabled={isRowSyncing}
                                                        title={
                                                            isSynced
                                                                ? 'Sinkronisasi ulang Organization ID ke Satu Sehat'
                                                                : 'Sinkronkan / Buat Organization ID di Satu Sehat'
                                                        }
                                                        aria-label={
                                                            isSynced
                                                                ? 'Sinkronisasi ulang Organization ID ke Satu Sehat'
                                                                : 'Sinkronkan / Buat Organization ID di Satu Sehat'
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
                                                ) : (
                                                    <Badge variant="warning">Belum Sync</Badge>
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
                    links={units.links}
                    from={units.from}
                    to={units.to}
                    total={units.total}
                />
            </PageCard>

            {/* Edit Organization Modal */}
            <Modal
                open={editModalOpen}
                onClose={() => {
                    if (!editSubmitting) {
                        setEditModalOpen(false);
                        setEditError(null);
                    }
                }}
                title="Edit Organization Satu Sehat"
                subtitle={
                    editForm
                        ? `PUT /Organization/${editForm.id}`
                        : 'Memuat data Organization dari Satu Sehat...'
                }
                size="xl"
                footer={
                    <>
                        <button
                            type="button"
                            disabled={editSubmitting}
                            onClick={() => {
                                setEditModalOpen(false);
                                setEditError(null);
                            }}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="edit-satusehat-org-form"
                            disabled={editLoading || editSubmitting || !editForm}
                            className={riltButtonPrimaryClass}
                        >
                            {editSubmitting ? (
                                <SpinnerIcon className="h-3.5 w-3.5" />
                            ) : (
                                <PencilIcon className="h-3.5 w-3.5" />
                            )}
                            {editSubmitting ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </button>
                    </>
                }
            >
                {editLoading ? (
                    <div className="flex flex-col items-center justify-center gap-2 py-10 text-xs text-slate-500 dark:text-slate-400">
                        <SpinnerIcon className="h-6 w-6 text-brand" />
                        <span>Memuat detail Organization dari Satu Sehat...</span>
                    </div>
                ) : (
                    <form
                        id="edit-satusehat-org-form"
                        onSubmit={(e) => {
                            void handleEditSubmit(e);
                        }}
                        className="space-y-4"
                    >
                        {editError && (
                            <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                                <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{editError}</span>
                            </div>
                        )}

                        {editForm && (
                            <>
                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Informasi Utama Organization
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2">
                                        <FormField label="Nama Unit / Organization" htmlFor="org-name" required>
                                            <input
                                                id="org-name"
                                                className={riltInputClass}
                                                value={editForm.name}
                                                onChange={(e) => updateEditField('name', e.target.value)}
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Identifier" htmlFor="org-identifier" required>
                                            <input
                                                id="org-identifier"
                                                className={riltInputClass}
                                                value={editForm.identifier}
                                                onChange={(e) => updateEditField('identifier', e.target.value)}
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Tipe Organization" htmlFor="org-type" required>
                                            <select
                                                id="org-type"
                                                className={riltInputClass}
                                                value={editForm.type_code}
                                                onChange={(e) => {
                                                    const selected = ORG_TYPES.find((t) => t.code === e.target.value);
                                                    setEditForm((prev) =>
                                                        prev
                                                            ? {
                                                                  ...prev,
                                                                  type_code: e.target.value,
                                                                  type_display: selected?.display ?? e.target.value,
                                                              }
                                                            : prev,
                                                    );
                                                }}
                                            >
                                                {ORG_TYPES.map((t) => (
                                                    <option key={t.code} value={t.code}>
                                                        {t.display} ({t.code})
                                                    </option>
                                                ))}
                                            </select>
                                        </FormField>

                                        <FormField label="PartOf (Induk RS)" htmlFor="org-parent" required>
                                            <input
                                                id="org-parent"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.organization_id}
                                                onChange={(e) =>
                                                    updateEditField('organization_id', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                    </div>

                                    <label className="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700 dark:text-slate-300">
                                        <input
                                            type="checkbox"
                                            checked={editForm.active}
                                            onChange={(e) => updateEditField('active', e.target.checked)}
                                            className="h-3.5 w-3.5 rounded border-slate-300 text-brand focus:ring-brand-ring"
                                        />
                                        <span>Organization aktif</span>
                                    </label>
                                </div>

                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Kontak (Telecom)
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-3">
                                        <FormField label="Telepon" htmlFor="org-phone" required>
                                            <input
                                                id="org-phone"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.phone}
                                                onChange={(e) => updateEditField('phone', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Email" htmlFor="org-email" required>
                                            <input
                                                id="org-email"
                                                type="email"
                                                className={riltInputClass}
                                                value={editForm.email}
                                                onChange={(e) => updateEditField('email', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Website / URL" htmlFor="org-url" required>
                                            <input
                                                id="org-url"
                                                className={riltInputClass}
                                                value={editForm.url}
                                                onChange={(e) => updateEditField('url', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                    </div>
                                </div>

                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Alamat & Kode Wilayah Kemendagri
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        <div className="sm:col-span-2 lg:col-span-3">
                                            <FormField label="Alamat" htmlFor="org-address" required>
                                                <input
                                                    id="org-address"
                                                    className={riltInputClass}
                                                    value={editForm.address}
                                                    onChange={(e) =>
                                                        updateEditField('address', e.target.value)
                                                    }
                                                    required
                                                />
                                            </FormField>
                                        </div>
                                        <FormField label="Kode Pos" htmlFor="org-postal" required>
                                            <input
                                                id="org-postal"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.postalCode}
                                                onChange={(e) =>
                                                    updateEditField('postalCode', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Provinsi" htmlFor="org-province" required>
                                            <input
                                                id="org-province"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.province}
                                                onChange={(e) =>
                                                    updateEditField('province', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kab/Kota" htmlFor="org-city" required>
                                            <input
                                                id="org-city"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.city}
                                                onChange={(e) => updateEditField('city', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kecamatan" htmlFor="org-district" required>
                                            <input
                                                id="org-district"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.district}
                                                onChange={(e) =>
                                                    updateEditField('district', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kel/Desa" htmlFor="org-village" required>
                                            <input
                                                id="org-village"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.village}
                                                onChange={(e) =>
                                                    updateEditField('village', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                    </div>
                                </div>
                            </>
                        )}
                    </form>
                )}
            </Modal>

            {/* Lookup Result Modal */}
            <Modal
                open={lookupResult !== null}
                onClose={() => setLookupResult(null)}
                title="Hasil Cek Organization Satu Sehat"
                subtitle={
                    lookupResult
                        ? `${lookupResult.type === 'id' ? 'Organization ID' : lookupResult.type === 'partof' ? 'PartOf' : 'Nama'}: ${lookupResult.query}`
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

                        {parsedOrganizations.length > 0 ? (
                            <div className="space-y-3">
                                {parsedOrganizations.map((org, idx) => (
                                    <div
                                        key={`${org.id}-${idx}`}
                                        className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700 dark:bg-slate-800/40"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2.5 dark:border-slate-700">
                                            <div>
                                                <div className="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                    Organization Satu Sehat
                                                </div>
                                                <div className="mt-0.5 text-sm font-bold text-slate-900 dark:text-slate-100">
                                                    {org.name}
                                                </div>
                                            </div>
                                            {org.active !== null && (
                                                <Badge variant={org.active ? 'success' : 'neutral'}>
                                                    {org.active ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            )}
                                        </div>

                                        <dl className="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Organization ID
                                                </dt>
                                                <dd className="mt-0.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {org.id}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Tipe
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {org.type ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    PartOf (Induk)
                                                </dt>
                                                <dd className="mt-0.5 font-mono text-slate-800 dark:text-slate-200">
                                                    {org.partOf ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Alamat
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {org.address ?? '-'}
                                                </dd>
                                            </div>
                                        </dl>
                                    </div>
                                ))}
                            </div>
                        ) : lookupResult.response.ok ? (
                            <EmptyState
                                className="rounded-lg border border-dashed border-slate-300 py-6 dark:border-slate-700"
                                title="Data organization tidak ditemukan"
                                description="Server Satu Sehat tidak mengembalikan record organization yang cocok."
                            />
                        ) : null}

                        <details className="rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                            <summary className="cursor-pointer px-3.5 py-2 text-xs font-medium text-slate-600 select-none hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100">
                                Lihat Respon JSON Mentah (untuk kebutuhan teknis)
                            </summary>
                            <div className="border-t border-slate-200 p-3 dark:border-slate-700">
                                <pre className="max-h-72 overflow-auto rounded-lg bg-slate-50 p-3 font-mono text-[11px] break-words whitespace-pre-wrap text-slate-700 dark:bg-slate-950 dark:text-slate-300">
                                    {JSON.stringify(lookupResult.response, null, 2)}
                                </pre>
                            </div>
                        </details>
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
