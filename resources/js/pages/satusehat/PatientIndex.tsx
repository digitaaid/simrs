import { Head, router } from '@inertiajs/react';
import { FormEvent, useCallback, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    InfoIcon,
    SearchIcon,
    SearchXIcon,
    UserPlusIcon,
    UsersIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import { showRiltToast } from '@/lib/toast';
import { Badge } from '@/components/ui/Badge';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    FormField,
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
    logSensitiveAccess,
    maskSensitiveValue,
    redactSensitiveFhirJson,
} from '@/lib/sensitive';

type PasienRow = {
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu?: string | null;
    idpatient: string | null;
    tgl_lahir: string | null;
    gender?: string | null;
    nohp?: string | null;
};

type Props = {
    pasiens: {
        data: PasienRow[];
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
    idpatient?: string | null;
};

type CreatePatientForm = {
    norm: string;
    nik: string;
    nama: string;
    gender: 'L' | 'P';
    tgl_lahir: string;
    alamat: string;
    city_name: string;
    postal_code: string;
    province_code: string;
    city_code: string;
    district_code: string;
    village_code: string;
    rt: string;
    rw: string;
    marital_status: 'U' | 'M' | 'D' | 'W';
    multiple_birth: number;
    deceased: boolean;
    contact_name: string;
    contact_phone: string;
};

type CreatePatientResponse = {
    ok?: boolean;
    code?: number;
    message?: string;
    idpatient?: string | null;
    errors?: Record<string, string[]>;
};

type ParsedFhirPatient = {
    id: string;
    name: string;
    nik: string | null;
    gender: string | null;
    birthDate: string | null;
    active: boolean | null;
};

type StatusFilter = 'all' | 'synced' | 'unsynced';

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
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

function parsePatientResource(resource: Record<string, unknown>): ParsedFhirPatient | null {
    if (resource.resourceType !== 'Patient' && typeof resource.id !== 'string') {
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

function extractFhirPatients(payload: unknown): ParsedFhirPatient[] {
    if (!payload || typeof payload !== 'object') {
        return [];
    }

    const obj = payload as Record<string, unknown>;
    if (obj.resourceType === 'Patient') {
        const parsed = parsePatientResource(obj);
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
                return parsePatientResource(resource as Record<string, unknown>);
            })
            .filter((item): item is ParsedFhirPatient => item !== null);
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

export default function PatientIndex({ pasiens, filters, stats }: Props) {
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

    const [syncingNorm, setSyncingNorm] = useState<string | null>(null);
    const [notFoundNorms, setNotFoundNorms] = useState<Set<string>>(() => new Set());
    const [syncedIds, setSyncedIds] = useState<Record<string, string>>({});

    const [createModalOpen, setCreateModalOpen] = useState(false);
    const [createLoading, setCreateLoading] = useState(false);
    const [createSubmitting, setCreateSubmitting] = useState(false);
    const [createError, setCreateError] = useState<string | null>(null);
    const [createForm, setCreateForm] = useState<CreatePatientForm | null>(null);
    const [showCreateNik, setShowCreateNik] = useState(false);

    const syncPercent = stats.total > 0 ? Math.round((stats.synced / stats.total) * 1000) / 10 : 0;
    const hasActiveFilter = search.trim() !== '' || filterSync !== 'all';

    const parsedPatients = useMemo(
        () => (lookupResult ? extractFhirPatients(lookupResult.response.data) : []),
        [lookupResult],
    );

    const applyFilter = useCallback((nextSearch: string, nextStatus: StatusFilter) => {
        router.get(
            '/rilt/satusehat/patient',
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
            setLookupError(`Masukkan ${type === 'nik' ? 'NIK (16 digit)' : 'Patient IHS ID'} terlebih dahulu.`);
            return;
        }

        setLookupError(null);
        setLookupLoading(true);
        try {
            const res = await fetch('/rilt/satusehat/patient/lookup', {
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

    const handleRowLookup = (pasien: PasienRow) => {
        const effectiveId = syncedIds[pasien.norm] || pasien.idpatient;
        if (effectiveId) {
            setLookupType('ihs');
            setLookupValue(effectiveId);
            void performLookup('ihs', effectiveId);
        } else if (pasien.nik) {
            setLookupType('nik');
            setLookupValue(pasien.nik);
            void performLookup('nik', pasien.nik);
        }
    };

    const syncIhs = async (pasien: PasienRow) => {
        setSyncingNorm(pasien.norm);
        try {
            const res = await fetch('/rilt/satusehat/patient/sync', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ norm: pasien.norm }),
            });
            const data = (await res.json()) as SyncResponse;

            if (data.ok) {
                if (data.idpatient) {
                    const newId = data.idpatient;
                    setSyncedIds((prev) => ({ ...prev, [pasien.norm]: newId }));
                }
                setNotFoundNorms((prev) => {
                    if (!prev.has(pasien.norm)) {
                        return prev;
                    }
                    const next = new Set(prev);
                    next.delete(pasien.norm);
                    return next;
                });
                showRiltToast('success', data.message || `IHS Number pasien ${pasien.nama} berhasil disinkronkan.`);
                router.reload({ only: ['pasiens', 'stats'] });
                return;
            }

            if (data.not_found) {
                setNotFoundNorms((prev) => {
                    const next = new Set(prev);
                    next.add(pasien.norm);
                    return next;
                });
                showRiltToast('warning', data.message || 'Data Pasien Tidak Ditemukan Di Server Satu Sehat.');
                return;
            }

            showRiltToast('error', data.message || 'Gagal melakukan sinkronisasi IHS pasien.');
        } catch {
            showRiltToast('error', 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setSyncingNorm(null);
        }
    };

    const handleRegisterIhs = async (pasien: PasienRow) => {
        setCreateModalOpen(true);
        setCreateLoading(true);
        setCreateError(null);
        setCreateForm(null);
        setShowCreateNik(false);

        try {
            const res = await fetch(
                `/rilt/satusehat/patient/create-payload?norm=${encodeURIComponent(pasien.norm)}`,
                {
                    headers: { Accept: 'application/json' },
                },
            );
            const payload = (await res.json()) as {
                ok?: boolean;
                message?: string;
                data?: CreatePatientForm;
            };

            if (!res.ok || !payload.ok || !payload.data) {
                const msg = payload.message || 'Gagal memuat data pasien dari SIMRS.';
                setCreateError(msg);
                showRiltToast('error', msg);
                return;
            }

            setCreateForm(payload.data);
        } catch {
            const msg = 'Gagal menghubungi server untuk memuat data pendaftaran pasien.';
            setCreateError(msg);
            showRiltToast('error', msg);
        } finally {
            setCreateLoading(false);
        }
    };

    const updateCreateField = <K extends keyof CreatePatientForm>(
        key: K,
        value: CreatePatientForm[K],
    ) => {
        setCreateForm((prev) => (prev ? { ...prev, [key]: value } : prev));
        if (createError) {
            setCreateError(null);
        }
    };

    const handleCreateSubmit = async (e: FormEvent) => {
        e.preventDefault();
        if (!createForm) {
            return;
        }

        setCreateSubmitting(true);
        setCreateError(null);
        try {
            const res = await fetch('/rilt/satusehat/patient/create', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(createForm),
            });

            const data = (await res.json()) as CreatePatientResponse;

            if (res.ok && data.ok) {
                if (data.idpatient) {
                    const newId = data.idpatient;
                    setSyncedIds((prev) => ({ ...prev, [createForm.norm]: newId }));
                }
                setNotFoundNorms((prev) => {
                    if (!prev.has(createForm.norm)) {
                        return prev;
                    }
                    const next = new Set(prev);
                    next.delete(createForm.norm);
                    return next;
                });
                setCreateModalOpen(false);
                setCreateForm(null);
                showRiltToast(
                    'success',
                    data.message || `Patient ID berhasil dibuat untuk ${createForm.nama}.`,
                );
                router.reload({ only: ['pasiens', 'stats'] });
                return;
            }

            const firstValidationError = data.errors
                ? Object.values(data.errors).flat()[0]
                : undefined;
            const msg =
                firstValidationError ||
                data.message ||
                'Gagal mendaftarkan Patient ID ke Satu Sehat.';
            setCreateError(msg);
            showRiltToast('error', msg);
        } catch {
            const msg = 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.';
            setCreateError(msg);
            showRiltToast('error', msg);
        } finally {
            setCreateSubmitting(false);
        }
    };

    const missingAdminCodes =
        createForm !== null &&
        (!createForm.province_code.trim() ||
            !createForm.city_code.trim() ||
            !createForm.district_code.trim() ||
            !createForm.village_code.trim());

    return (
        <AppLayout
            title="Satu Sehat - Patient"
            subtitle="Sinkronisasi IHS Number Patient antara SIMRS dan Satu Sehat Kemenkes"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Patient' }]}
        >
            <Head title="Satu Sehat - Patient" />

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
                            Total Pasien
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                            {stats.total.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Klik untuk tampilkan semua
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-200/80 dark:bg-slate-800 dark:text-slate-300">
                        <UsersIcon className="h-5 w-5" />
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
                                Sudah Sync IHS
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
                            Belum Sync IHS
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
                subtitle="Lookup data pasien secara real-time di server Kemenkes menggunakan NIK atau Patient IHS ID"
                badge={<Badge variant="info">Live API</Badge>}
            >
                <form onSubmit={handleLookupSubmit} className="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <select
                        aria-label="Metode lookup Satu Sehat"
                        className={`${riltInputClass} sm:w-40`}
                        value={lookupType}
                        onChange={(e) => {
                            setLookupType(e.target.value as 'nik' | 'ihs');
                            setLookupError(null);
                        }}
                    >
                        <option value="nik">Berdasarkan NIK</option>
                        <option value="ihs">Berdasarkan IHS ID</option>
                    </select>

                    <div className="relative flex-1 sm:max-w-sm">
                        <input
                            type={lookupType === 'nik' && !showLookupNik ? 'password' : 'text'}
                            aria-label={lookupType === 'nik' ? 'Masukkan NIK pasien' : 'Masukkan Patient ID'}
                            className={`${riltInputClass} pr-8 font-mono`}
                            value={lookupValue}
                            placeholder={
                                lookupType === 'nik'
                                    ? 'Contoh: 3201xxxxxxxxxxxx (16 digit NIK)'
                                    : 'Contoh: P02478375538 (Patient ID)'
                            }
                            onFocus={() => {
                                if (lookupType === 'nik' && lookupValue && !showLookupNik) {
                                    setShowLookupNik(true);
                                    logSensitiveAccess('reveal', 'lookup_input', 'nik');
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

            {/* Patient Table Card */}
            <PageCard
                title="Daftar Pasien SIMRS"
                subtitle={`Menampilkan ${pasiens.total.toLocaleString('id-ID')} pasien sesuai filter`}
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
                            aria-label="Cari pasien lokal"
                            className={`${riltInputClass} pl-8 pr-8`}
                            value={search}
                            placeholder="Cari No RM, nama pasien, NIK, No BPJS, atau IHS ID..."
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
                {pasiens.data.length === 0 ? (
                    <EmptyState
                        icon={<SearchXIcon className="h-5 w-5" />}
                        title="Pasien tidak ditemukan"
                        description={
                            hasActiveFilter
                                ? 'Tidak ada data pasien yang cocok dengan pencarian atau filter status saat ini.'
                                : 'Belum ada data pasien yang tersimpan di SIMRS.'
                        }
                        action={
                            hasActiveFilter ? (
                                <button
                                    type="button"
                                    onClick={handleResetFilter}
                                    className={riltButtonSecondaryClass}
                                >
                                    Tampilkan Semua Pasien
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
                                        No RM
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Pasien
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        NIK
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Aksi
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Patient ID
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 text-center font-semibold dark:border-slate-700">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {pasiens.data.map((p) => {
                                    const effectiveIdPatient = syncedIds[p.norm] || p.idpatient;
                                    const isSynced = Boolean(effectiveIdPatient && effectiveIdPatient.trim() !== '');
                                    const hasNik = Boolean(p.nik && p.nik.trim() !== '');
                                    const isRowSyncing = syncingNorm === p.norm;
                                    const isNotFound = !isSynced && notFoundNorms.has(p.norm);
                                    const tglLahirFormatted = formatTanggal(p.tgl_lahir);
                                    const genderFormatted = formatGender(p.gender);

                                    return (
                                        <tr
                                            key={p.norm}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3 font-mono font-semibold text-slate-800 dark:text-slate-100">
                                                {p.norm}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="font-semibold text-slate-800 dark:text-slate-100">
                                                    {p.nama}
                                                </div>
                                                {(genderFormatted || tglLahirFormatted) && (
                                                    <div className="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                                        {genderFormatted && <span>{genderFormatted}</span>}
                                                        {genderFormatted && tglLahirFormatted && (
                                                            <span aria-hidden="true">•</span>
                                                        )}
                                                        {tglLahirFormatted && <span>Lahir: {tglLahirFormatted}</span>}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-slate-700 dark:text-slate-300">
                                                {hasNik ? (
                                                    <MaskedSensitiveValue
                                                        value={p.nik!}
                                                        label="NIK"
                                                        auditSource="table"
                                                        auditNorm={p.norm}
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
                                                            onClick={() => handleRowLookup(p)}
                                                            title={
                                                                isSynced
                                                                    ? 'Cek detail pasien di Satu Sehat berdasarkan Patient ID'
                                                                    : 'Cek data pasien di Satu Sehat berdasarkan NIK'
                                                            }
                                                            aria-label={
                                                                isSynced
                                                                    ? 'Cek detail pasien di Satu Sehat berdasarkan Patient ID'
                                                                    : 'Cek data pasien di Satu Sehat berdasarkan NIK'
                                                            }
                                                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                        >
                                                            <EyeIcon className="h-3.5 w-3.5" />
                                                        </button>
                                                    )}
                                                    {isNotFound ? (
                                                        <button
                                                            type="button"
                                                            onClick={() => handleRegisterIhs(p)}
                                                            title="Daftar ID (Create Patient ke Satu Sehat)"
                                                            aria-label="Daftar ID (Create Patient ke Satu Sehat)"
                                                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-amber-500/40 bg-amber-600 text-white transition hover:bg-amber-500 focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:outline-none"
                                                        >
                                                            <UserPlusIcon className="h-3.5 w-3.5" />
                                                        </button>
                                                    ) : (
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                void syncIhs(p);
                                                            }}
                                                            disabled={!hasNik || isRowSyncing}
                                                            title={
                                                                hasNik
                                                                    ? isSynced
                                                                        ? 'Get Ulang Patient ID dari Satu Sehat'
                                                                        : 'Get ID (Ambil Patient ID dari Satu Sehat)'
                                                                    : 'Lengkapi NIK pasien terlebih dahulu untuk mengambil Patient ID'
                                                            }
                                                            aria-label={
                                                                hasNik
                                                                    ? isSynced
                                                                        ? 'Get Ulang Patient ID dari Satu Sehat'
                                                                        : 'Get ID (Ambil Patient ID dari Satu Sehat)'
                                                                    : 'Lengkapi NIK pasien terlebih dahulu'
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
                                                    )}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {isSynced ? (
                                                    <div className="inline-flex items-center gap-1 rounded-md border border-teal-200/80 bg-teal-50/70 px-2 py-0.5 font-mono text-[11px] font-medium text-teal-800 dark:border-teal-800/70 dark:bg-teal-950/40 dark:text-teal-300">
                                                        <span>{effectiveIdPatient}</span>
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
                                                    <Badge variant="danger">Belum Terdaftar</Badge>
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
                    links={pasiens.links}
                    from={pasiens.from}
                    to={pasiens.to}
                    total={pasiens.total}
                />
            </PageCard>

            {/* Create Patient (Daftar ID) Modal */}
            <Modal
                open={createModalOpen}
                onClose={() => {
                    if (!createSubmitting) {
                        setCreateModalOpen(false);
                        setCreateError(null);
                    }
                }}
                title="Daftar Patient ID ke Satu Sehat"
                subtitle={
                    createForm
                        ? `Create Patient (POST /Patient) • No RM: ${createForm.norm}`
                        : 'Memuat data pasien dari SIMRS...'
                }
                size="xl"
                footer={
                    <>
                        <button
                            type="button"
                            disabled={createSubmitting}
                            onClick={() => {
                                setCreateModalOpen(false);
                                setCreateError(null);
                            }}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="create-satusehat-patient-form"
                            disabled={createLoading || createSubmitting || !createForm}
                            className={riltButtonPrimaryClass}
                        >
                            {createSubmitting ? (
                                <SpinnerIcon className="h-3.5 w-3.5" />
                            ) : (
                                <UserPlusIcon className="h-3.5 w-3.5" />
                            )}
                            {createSubmitting ? 'Mendaftarkan...' : 'Daftarkan ke Satu Sehat'}
                        </button>
                    </>
                }
            >
                {createLoading ? (
                    <div className="flex flex-col items-center justify-center gap-2 py-10 text-xs text-slate-500 dark:text-slate-400">
                        <SpinnerIcon className="h-6 w-6 text-brand" />
                        <span>Memuat data pasien dan kode wilayah Kemendagri...</span>
                    </div>
                ) : (
                    <form
                        id="create-satusehat-patient-form"
                        onSubmit={(e) => {
                            void handleCreateSubmit(e);
                        }}
                        className="space-y-4"
                    >
                        {createError && (
                            <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                                <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{createError}</span>
                            </div>
                        )}

                        {createForm && (
                            <>
                                {missingAdminCodes && (
                                    <div className="flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                        <span>
                                            Sebagian kode wilayah Kemendagri (provinsi, kab/kota,
                                            kecamatan, atau kelurahan/desa) belum terisi otomatis.
                                            Lengkapi terlebih dahulu sebelum mendaftarkan pasien.
                                        </span>
                                    </div>
                                )}

                                {/* Identitas Utama */}
                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Identitas Pasien (FHIR Patient)
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                        <FormField label="NIK" htmlFor="cp-nik" required>
                                            <input
                                                id="cp-nik"
                                                type={showCreateNik ? 'text' : 'password'}
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.nik}
                                                onFocus={() => {
                                                    if (createForm.nik && !showCreateNik) {
                                                        setShowCreateNik(true);
                                                        logSensitiveAccess('reveal', 'create_modal', 'nik', createForm.norm);
                                                        showRiltToast(
                                                            'info',
                                                            'NIK ditampilkan. Aktivitas ini tercatat di log aktifitas.',
                                                        );
                                                    }
                                                }}
                                                onBlur={() => {
                                                    if (showCreateNik) {
                                                        setShowCreateNik(false);
                                                    }
                                                }}
                                                onChange={(e) => updateCreateField('nik', e.target.value)}
                                                placeholder="16 digit NIK"
                                                title="Klik untuk menampilkan / mengedit NIK (tercatat di log aktifitas)"
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Nama Lengkap" htmlFor="cp-nama" required>
                                            <input
                                                id="cp-nama"
                                                className={riltInputClass}
                                                value={createForm.nama}
                                                onChange={(e) => updateCreateField('nama', e.target.value)}
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Jenis Kelamin" htmlFor="cp-gender" required>
                                            <select
                                                id="cp-gender"
                                                className={riltInputClass}
                                                value={createForm.gender}
                                                onChange={(e) =>
                                                    updateCreateField(
                                                        'gender',
                                                        e.target.value === 'P' ? 'P' : 'L',
                                                    )
                                                }
                                            >
                                                <option value="L">Laki-laki (male)</option>
                                                <option value="P">Perempuan (female)</option>
                                            </select>
                                        </FormField>

                                        <FormField label="Tanggal Lahir" htmlFor="cp-tgl-lahir" required>
                                            <input
                                                id="cp-tgl-lahir"
                                                type="date"
                                                className={riltInputClass}
                                                value={createForm.tgl_lahir}
                                                onChange={(e) =>
                                                    updateCreateField('tgl_lahir', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Status Pernikahan" htmlFor="cp-marital">
                                            <select
                                                id="cp-marital"
                                                className={riltInputClass}
                                                value={createForm.marital_status}
                                                onChange={(e) =>
                                                    updateCreateField(
                                                        'marital_status',
                                                        e.target.value as CreatePatientForm['marital_status'],
                                                    )
                                                }
                                            >
                                                <option value="U">Belum Menikah (U)</option>
                                                <option value="M">Menikah (M)</option>
                                                <option value="D">Cerai Hidup (D)</option>
                                                <option value="W">Cerai Mati (W)</option>
                                            </select>
                                        </FormField>

                                        <FormField
                                            label="Multiple Birth"
                                            htmlFor="cp-multiple-birth"
                                            hint="0 jika bukan kelahiran kembar"
                                        >
                                            <input
                                                id="cp-multiple-birth"
                                                type="number"
                                                min={0}
                                                className={riltInputClass}
                                                value={createForm.multiple_birth}
                                                onChange={(e) =>
                                                    updateCreateField(
                                                        'multiple_birth',
                                                        Math.max(0, Number(e.target.value) || 0),
                                                    )
                                                }
                                            />
                                        </FormField>
                                    </div>
                                    <label className="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs text-slate-700 dark:text-slate-300">
                                        <input
                                            type="checkbox"
                                            checked={createForm.deceased}
                                            onChange={(e) =>
                                                updateCreateField('deceased', e.target.checked)
                                            }
                                            className="h-3.5 w-3.5 rounded border-slate-300 text-brand focus:ring-brand-ring"
                                        />
                                        <span>Pasien sudah meninggal</span>
                                    </label>
                                </div>

                                {/* Alamat & Kode Wilayah */}
                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Alamat & Kode Wilayah Kemendagri
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        <div className="sm:col-span-2 lg:col-span-4">
                                            <FormField label="Alamat Lengkap" htmlFor="cp-alamat" required>
                                                <input
                                                    id="cp-alamat"
                                                    className={riltInputClass}
                                                    value={createForm.alamat}
                                                    onChange={(e) =>
                                                        updateCreateField('alamat', e.target.value)
                                                    }
                                                    required
                                                />
                                            </FormField>
                                        </div>

                                        <div className="sm:col-span-2">
                                            <FormField label="Nama Kota / Kabupaten" htmlFor="cp-city-name">
                                                <input
                                                    id="cp-city-name"
                                                    className={riltInputClass}
                                                    value={createForm.city_name}
                                                    onChange={(e) =>
                                                        updateCreateField('city_name', e.target.value)
                                                    }
                                                />
                                            </FormField>
                                        </div>

                                        <FormField label="Kode Pos" htmlFor="cp-postal">
                                            <input
                                                id="cp-postal"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.postal_code}
                                                onChange={(e) =>
                                                    updateCreateField('postal_code', e.target.value)
                                                }
                                                placeholder="Contoh: 12950"
                                            />
                                        </FormField>

                                        <div className="grid grid-cols-2 gap-2">
                                            <FormField label="RT" htmlFor="cp-rt">
                                                <input
                                                    id="cp-rt"
                                                    className={`${riltInputClass} font-mono`}
                                                    value={createForm.rt}
                                                    onChange={(e) =>
                                                        updateCreateField('rt', e.target.value)
                                                    }
                                                    placeholder="01"
                                                />
                                            </FormField>
                                            <FormField label="RW" htmlFor="cp-rw">
                                                <input
                                                    id="cp-rw"
                                                    className={`${riltInputClass} font-mono`}
                                                    value={createForm.rw}
                                                    onChange={(e) =>
                                                        updateCreateField('rw', e.target.value)
                                                    }
                                                    placeholder="02"
                                                />
                                            </FormField>
                                        </div>

                                        <FormField
                                            label="Kode Provinsi"
                                            htmlFor="cp-province"
                                            required
                                            hint="2 digit (mis. 32)"
                                        >
                                            <input
                                                id="cp-province"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.province_code}
                                                onChange={(e) =>
                                                    updateCreateField('province_code', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>

                                        <FormField
                                            label="Kode Kab/Kota"
                                            htmlFor="cp-city"
                                            required
                                            hint="4 digit (mis. 3212)"
                                        >
                                            <input
                                                id="cp-city"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.city_code}
                                                onChange={(e) =>
                                                    updateCreateField('city_code', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>

                                        <FormField
                                            label="Kode Kecamatan"
                                            htmlFor="cp-district"
                                            required
                                            hint="6 digit (mis. 321212)"
                                        >
                                            <input
                                                id="cp-district"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.district_code}
                                                onChange={(e) =>
                                                    updateCreateField('district_code', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>

                                        <FormField
                                            label="Kode Kel/Desa"
                                            htmlFor="cp-village"
                                            required
                                            hint="10 digit (mis. 3212122013)"
                                        >
                                            <input
                                                id="cp-village"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.village_code}
                                                onChange={(e) =>
                                                    updateCreateField('village_code', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                    </div>
                                </div>

                                {/* Kontak Keluarga (Opsional) */}
                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Kontak Keluarga / Darurat (Opsional)
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2">
                                        <FormField label="Nama Kontak" htmlFor="cp-contact-name">
                                            <input
                                                id="cp-contact-name"
                                                className={riltInputClass}
                                                value={createForm.contact_name}
                                                onChange={(e) =>
                                                    updateCreateField('contact_name', e.target.value)
                                                }
                                            />
                                        </FormField>
                                        <FormField label="No HP Kontak" htmlFor="cp-contact-phone">
                                            <input
                                                id="cp-contact-phone"
                                                className={`${riltInputClass} font-mono`}
                                                value={createForm.contact_phone}
                                                onChange={(e) =>
                                                    updateCreateField('contact_phone', e.target.value)
                                                }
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
                title="Hasil Cek Patient Satu Sehat"
                subtitle={
                    lookupResult
                        ? lookupResult.type === 'nik'
                            ? `NIK: ${maskSensitiveValue(lookupResult.query)}`
                            : `IHS ID: ${lookupResult.query}`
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
                        {/* Status Banner */}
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

                        {/* Human-readable Parsed Patient Summary */}
                        {parsedPatients.length > 0 ? (
                            <div className="space-y-3">
                                {parsedPatients.map((pt, idx) => (
                                    <div
                                        key={`${pt.id}-${idx}`}
                                        className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700 dark:bg-slate-800/40"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2.5 dark:border-slate-700">
                                            <div>
                                                <div className="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                    Data Pasien Satu Sehat
                                                </div>
                                                <div className="mt-0.5 text-sm font-bold text-slate-900 dark:text-slate-100">
                                                    {pt.name}
                                                </div>
                                            </div>
                                            {pt.active !== null && (
                                                <Badge variant={pt.active ? 'success' : 'neutral'}>
                                                    {pt.active ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            )}
                                        </div>

                                        <dl className="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    IHS Patient Number
                                                </dt>
                                                <dd className="mt-0.5 flex items-center gap-1.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    <span>{pt.id}</span>
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    NIK
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {pt.nik ? (
                                                        <MaskedSensitiveValue
                                                            value={pt.nik}
                                                            label="NIK"
                                                            auditSource="lookup_modal"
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
                                                    {pt.gender ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Tanggal Lahir
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {pt.birthDate ?? '-'}
                                                </dd>
                                            </div>
                                        </dl>
                                    </div>
                                ))}
                            </div>
                        ) : lookupResult.response.ok ? (
                            <EmptyState
                                className="rounded-lg border border-dashed border-slate-300 py-6 dark:border-slate-700"
                                title="Data pasien tidak ditemukan"
                                description="Server Satu Sehat tidak mengembalikan record pasien yang cocok dengan pencarian ini."
                            />
                        ) : null}

                        {/* Collapsible Raw JSON for Technical Debugging */}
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
