import { Head, router } from '@inertiajs/react';
import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    Pagination,
    ResponsiveTable,
    riltInputClass,
    type PaginationLinkItem,
    type ResponsiveTableColumn,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

export interface TenagaMedisRow {
    id: number;
    kode: string;
    nama: string;
    kodejkn?: string | null;
    nik: string | null;
    idpractitioner: string | null;
    title: string | null;
    gender: 'L' | 'P';
    sip?: string | null;
    sipa?: string | null;
    status: number;
    updated_at: string | null;
}

export interface TenagaMedisProps {
    rows: {
        data: TenagaMedisRow[];
        total: number;
        from?: number | null;
        to?: number | null;
        links: PaginationLinkItem[];
    };
    filters: {
        search: string;
        status: string;
        satusehat: string;
        sort: string;
        direction: 'asc' | 'desc';
        per_page: number;
    };
}

interface ManagerConfig {
    title: string;
    singular: string;
    baseUrl: string;
    hasKodeJkn?: boolean;
    licenseField?: 'sip' | 'sipa';
    licenseLabel?: string;
    supportsExcel?: boolean;
}

interface FormState {
    id: number | null;
    kode: string;
    nama: string;
    kodejkn: string;
    nik: string;
    idpractitioner: string;
    title: string;
    gender: 'L' | 'P';
    license: string;
    status: number;
}

const emptyForm: FormState = {
    id: null,
    kode: '',
    nama: '',
    kodejkn: '',
    nik: '',
    idpractitioner: '',
    title: '',
    gender: 'L',
    license: '',
    status: 1,
};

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
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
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
            <svg className="h-3 w-3 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        );
    }
    return direction === 'asc' ? (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round">
            <path d="m7 14 5-5 5 5" />
        </svg>
    ) : (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round">
            <path d="m7 10 5 5 5-5" />
        </svg>
    );
}

export function TenagaMedisManager({
    config,
    rows,
    filters,
}: TenagaMedisProps & { config: ManagerConfig }) {
    const [search, setSearch] = useState(filters.search);
    const [isFetching, setIsFetching] = useState(false);
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState<FormState>(emptyForm);
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [busy, setBusy] = useState(false);
    const [lookupBusy, setLookupBusy] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [importError, setImportError] = useState<string | null>(null);
    const [showSyncAllConfirm, setShowSyncAllConfirm] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<TenagaMedisRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = useCallback(
        (params: Partial<TenagaMedisProps['filters']>) => {
            const next = { ...filters, ...params };
            router.get(
                config.baseUrl,
                {
                    search: next.search || undefined,
                    status: next.status || undefined,
                    satusehat: next.satusehat || undefined,
                    sort: next.sort,
                    direction: next.direction,
                    per_page: next.per_page,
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
        [config.baseUrl, filters],
    );

    useEffect(() => {
        setSearch(filters.search);
    }, [filters.search]);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) return;
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
    }, [search, filters.search, visit]);

    const handleSort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
    };

    const hasFilters = Boolean(filters.search || filters.status || filters.satusehat);

    const resetFilters = () => {
        setSearch('');
        visit({ search: '', status: '', satusehat: '' });
    };

    const openCreate = () => {
        setForm(emptyForm);
        setErrors({});
        setShowForm(true);
    };

    const openEdit = (row: TenagaMedisRow) => {
        setForm({
            id: row.id,
            kode: row.kode,
            nama: row.nama,
            kodejkn: row.kodejkn ?? '',
            nik: row.nik ?? '',
            idpractitioner: row.idpractitioner ?? '',
            title: row.title ?? '',
            gender: row.gender || 'L',
            license: (config.licenseField ? row[config.licenseField] : '') ?? '',
            status: row.status,
        });
        setErrors({});
        setShowForm(true);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        const payload: Record<string, unknown> = {
            id: form.id,
            kode: form.kode,
            nama: form.nama,
            nik: form.nik || null,
            idpractitioner: form.idpractitioner || null,
            title: form.title || null,
            gender: form.gender,
            status: form.status,
        };
        if (config.hasKodeJkn) {
            payload.kodejkn = form.kodejkn || null;
        }
        if (config.licenseField) {
            payload[config.licenseField] = form.license || null;
        }

        router.post(config.baseUrl, payload, {
            preserveScroll: true,
            onError: (errs) => {
                setErrors(errs);
                showRiltToast('error', `Periksa kembali data ${config.singular}.`);
            },
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('success', `Data ${config.singular} berhasil disimpan.`);
            },
            onFinish: () => setBusy(false),
        });
    };

    const handleLookupSatuSehat = async () => {
        if (!form.nik.trim()) {
            showRiltToast('warning', 'Isi NIK terlebih dahulu untuk mencari ID Practitioner.');
            return;
        }
        setLookupBusy(true);
        try {
            const csrfToken =
                document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch(`${config.baseUrl}/lookup-practitioner`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ nik: form.nik.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast('error', json.message || 'Practitioner tidak ditemukan.');
                return;
            }
            setForm((prev) => ({
                ...prev,
                idpractitioner: json.idpractitioner ?? prev.idpractitioner,
                nama: prev.nama || json.nama || prev.nama,
                gender: json.gender || prev.gender,
            }));
            showRiltToast('success', `ID Practitioner ditemukan: ${json.idpractitioner}`);
        } catch {
            showRiltToast('error', 'Gagal menghubungi endpoint lookup SatuSehat.');
        } finally {
            setLookupBusy(false);
        }
    };

    const handleSyncRow = (row: TenagaMedisRow) => {
        router.post(
            `${config.baseUrl}/sync-satusehat`,
            { id: row.id },
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Sinkronisasi ${row.nama} selesai.`),
                onError: () => showRiltToast('error', `Gagal sinkronisasi ${row.nama}.`),
            },
        );
    };

    const confirmSyncAll = () => {
        setShowSyncAllConfirm(false);
        router.post(
            `${config.baseUrl}/sync-satusehat`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', 'Proses sinkronisasi SatuSehat selesai.'),
                onError: () => showRiltToast('error', 'Gagal sinkronisasi SatuSehat.'),
            },
        );
    };

    const handleToggleStatus = (row: TenagaMedisRow) => {
        router.post(
            `${config.baseUrl}/${row.id}/toggle-status`,
            {},
            {
                preserveScroll: true,
                onSuccess: () =>
                    showRiltToast(
                        'success',
                        `Status ${row.nama} diubah menjadi ${row.status === 1 ? 'Nonaktif' : 'Aktif'}.`,
                    ),
            },
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`${config.baseUrl}/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Data ${config.singular} ${deleteTarget.nama} berhasil dihapus.`);
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', `Gagal menghapus data ${config.singular}.`),
            onFinish: () => setDeleteBusy(false),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) {
            setImportError('Silakan pilih file Excel (.xlsx).');
            return;
        }
        setBusy(true);
        setImportError(null);
        router.post(
            `${config.baseUrl}/import`,
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('success', 'Import berhasil.');
                },
                onError: (errs) => {
                    setImportError(errs.file || 'Gagal mengimport file.');
                    showRiltToast('error', 'Import gagal.');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const columns: ResponsiveTableColumn<TenagaMedisRow>[] = useMemo(() => {
        const list: ResponsiveTableColumn<TenagaMedisRow>[] = [
            {
                key: 'kode',
                header: 'Kode',
                render: (row) => (
                    <div className="inline-flex items-center gap-1 font-mono text-xs font-semibold">
                        <span>{row.kode}</span>
                        <CopyButton value={row.kode} label="Kode" />
                    </div>
                ),
            },
            {
                key: 'nama',
                header: 'Nama',
                isPrimaryMobile: true,
                render: (row) => (
                    <div className="space-y-0.5">
                        <div className="font-semibold text-slate-900 dark:text-slate-100">
                            {row.nama}
                        </div>
                        <div className="text-[11px] font-normal text-slate-500">
                            {row.title ? `${row.title} • ` : ''}
                            {row.gender === 'P' ? 'Perempuan' : 'Laki-laki'}
                        </div>
                    </div>
                ),
            },
        ];

        if (config.hasKodeJkn) {
            list.push({
                key: 'kodejkn',
                header: 'Kode JKN',
                render: (row) => <span className="font-mono text-xs">{row.kodejkn || '—'}</span>,
            });
        }

        list.push(
            {
                key: 'nik',
                header: 'NIK',
                render: (row) => (
                    <div className="inline-flex items-center gap-1 font-mono text-xs">
                        <span className={row.nik ? '' : 'text-slate-400'}>{row.nik || '—'}</span>
                        {row.nik && <CopyButton value={row.nik} label="NIK" />}
                    </div>
                ),
            },
            {
                key: 'idpractitioner',
                header: 'ID Practitioner SatuSehat',
                render: (row) =>
                    row.idpractitioner ? (
                        <div className="inline-flex items-center gap-1">
                            <Badge variant="success">
                                <span className="font-mono" title={row.idpractitioner}>
                                    {row.idpractitioner}
                                </span>
                            </Badge>
                            <CopyButton value={row.idpractitioner} label="ID Practitioner" />
                        </div>
                    ) : (
                        <Badge variant="neutral">Belum sinkron</Badge>
                    ),
            },
        );

        if (config.licenseField) {
            const field = config.licenseField;
            list.push({
                key: field,
                header: config.licenseLabel || 'No Izin',
                render: (row) => <span className="text-xs">{row[field] || '—'}</span>,
            });
        }

        list.push(
            {
                key: 'status',
                header: 'Status',
                render: (row) => (
                    <button
                        type="button"
                        onClick={() => handleToggleStatus(row)}
                        className="cursor-pointer"
                        title="Klik untuk mengubah status"
                    >
                        <Badge variant={row.status === 1 ? 'success' : 'neutral'}>
                            {row.status === 1 ? 'Aktif' : 'Nonaktif'}
                        </Badge>
                    </button>
                ),
            },
            {
                key: 'aksi',
                header: 'Aksi',
                hideOnMobile: true,
                headerClassName: 'text-right',
                className: 'text-right whitespace-nowrap',
                render: (row) => (
                    <div className="inline-flex gap-1">
                        <Button size="sm" variant="outline" onClick={() => handleSyncRow(row)}>
                            Sync
                        </Button>
                        <Button size="sm" variant="secondary" onClick={() => openEdit(row)}>
                            Edit
                        </Button>
                        <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => setDeleteTarget(row)}
                            className="text-rose-600 hover:bg-rose-50 dark:text-rose-400"
                        >
                            Hapus
                        </Button>
                    </div>
                ),
            },
        );

        return list;
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [config.hasKodeJkn, config.licenseField, config.licenseLabel]);

    const sortableKeys = new Set(['kode', 'nama', 'kodejkn', 'nik', 'idpractitioner', 'status']);

    return (
        <AppLayout
            title={config.title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Kepegawaian' },
                { label: config.title },
            ]}
        >
            <Head title={config.title} />

            <PageCard
                title={config.title}
                subtitle={`Kelola master ${config.singular.toLowerCase()}, pencarian NIK, serta sinkronisasi ID Practitioner SatuSehat.`}
                badge={<Badge variant="brand">{rows.total.toLocaleString('id-ID')} data</Badge>}
                noPadding
                actions={
                    <div className="flex flex-wrap gap-1.5">
                        <Button
                            size="sm"
                            variant="outline"
                            onClick={() => setShowSyncAllConfirm(true)}
                        >
                            Sync SatuSehat
                        </Button>
                        {config.supportsExcel && (
                            <>
                                <Button
                                    size="sm"
                                    variant="secondary"
                                    onClick={() => setShowImport(true)}
                                >
                                    Import Excel
                                </Button>
                                <a
                                    href={`${config.baseUrl}/export`}
                                    className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    Export Excel
                                </a>
                            </>
                        )}
                        <Button size="sm" variant="primary" onClick={openCreate}>
                            + Tambah {config.singular}
                        </Button>
                    </div>
                }
            >
                <div className="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                    <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, kode, NIK, ID SatuSehat..."
                            className={riltInputClass}
                        />
                        <select
                            value={filters.status}
                            onChange={(e) => visit({ status: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                        <select
                            value={filters.satusehat}
                            onChange={(e) => visit({ satusehat: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua SatuSehat</option>
                            <option value="synced">Tersinkronisasi</option>
                            <option value="unsynced">Belum Sinkron</option>
                        </select>
                        <div className="flex gap-2">
                            <select
                                value={filters.per_page}
                                onChange={(e) => visit({ per_page: Number(e.target.value) })}
                                className={`${riltInputClass} flex-1`}
                            >
                                {[15, 25, 50, 100].map((n) => (
                                    <option key={n} value={n}>
                                        {n} / hal
                                    </option>
                                ))}
                            </select>
                            {hasFilters && (
                                <Button variant="secondary" onClick={resetFilters}>
                                    Reset
                                </Button>
                            )}
                        </div>
                    </div>
                    {isFetching && (
                        <div className="inline-flex items-center gap-1.5 text-xs text-slate-500">
                            <span className="h-3 w-3 animate-spin rounded-full border-2 border-brand border-t-transparent" />
                            Memuat data...
                        </div>
                    )}
                </div>

                {rows.data.length === 0 ? (
                    <EmptyState
                        title={`Tidak ada data ${config.singular}`}
                        description="Coba ubah filter/pencarian atau tambahkan data baru."
                        action={
                            hasFilters ? (
                                <Button variant="secondary" onClick={resetFilters}>
                                    Reset Filter
                                </Button>
                            ) : undefined
                        }
                    />
                ) : (
                    <>
                        <div className={`touch-scroll-x hidden transition-opacity md:block ${isFetching ? 'opacity-60' : ''}`}>
                            <table className="w-full border-collapse text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        {columns.map((col) => (
                                            <th
                                                key={col.key}
                                                className={`px-3.5 py-2.5 whitespace-nowrap ${col.headerClassName ?? ''}`}
                                            >
                                                {sortableKeys.has(col.key) ? (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleSort(col.key)}
                                                        className="inline-flex cursor-pointer items-center gap-1 font-semibold uppercase transition hover:text-brand"
                                                    >
                                                        <span>{col.header}</span>
                                                        <SortIcon
                                                            active={filters.sort === col.key}
                                                            direction={filters.direction}
                                                        />
                                                    </button>
                                                ) : (
                                                    col.header
                                                )}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {rows.data.map((row) => (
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

                        <div className={`md:hidden ${isFetching ? 'opacity-60' : ''}`}>
                            <ResponsiveTable
                                columns={columns}
                                data={rows.data}
                                keyExtractor={(row) => row.id}
                                renderMobileActions={(row) => (
                                    <>
                                        <Button size="md" variant="outline" onClick={() => handleSyncRow(row)}>
                                            Sync
                                        </Button>
                                        <Button size="md" variant="secondary" onClick={() => openEdit(row)}>
                                            Edit
                                        </Button>
                                        <Button
                                            size="md"
                                            variant="ghost"
                                            onClick={() => setDeleteTarget(row)}
                                            className="text-rose-600 hover:bg-rose-50 dark:text-rose-400"
                                        >
                                            Hapus
                                        </Button>
                                    </>
                                )}
                            />
                        </div>
                    </>
                )}

                <Pagination
                    links={rows.links}
                    from={rows.from}
                    to={rows.to}
                    total={rows.total}
                    onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                />
            </PageCard>

            {/* Form Modal */}
            <Modal
                open={showForm}
                onClose={() => !busy && setShowForm(false)}
                title={form.id ? `Edit ${config.singular}` : `Tambah ${config.singular}`}
                size="lg"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowForm(false)} disabled={busy}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-tenaga-medis" variant="primary" loading={busy}>
                            {busy ? 'Menyimpan...' : 'Simpan'}
                        </Button>
                    </>
                }
            >
                <form id="form-tenaga-medis" onSubmit={handleSubmit} className="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <FormField label="Kode *" error={errors.kode}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.kode}
                            onChange={(e) => setForm({ ...form, kode: e.target.value })}
                            required
                        />
                    </FormField>
                    <FormField label="Nama *" error={errors.nama}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.nama}
                            onChange={(e) => setForm({ ...form, nama: e.target.value })}
                            required
                        />
                    </FormField>
                    {config.hasKodeJkn && (
                        <FormField label="Kode JKN / BPJS" error={errors.kodejkn}>
                            <input
                                type="text"
                                className={`${riltInputClass} font-mono`}
                                value={form.kodejkn}
                                onChange={(e) => setForm({ ...form, kodejkn: e.target.value })}
                            />
                        </FormField>
                    )}
                    <FormField label="NIK (Cari ID Practitioner SatuSehat)" error={errors.nik}>
                        <div className="flex gap-1.5">
                            <input
                                type="text"
                                maxLength={20}
                                className={`${riltInputClass} font-mono`}
                                value={form.nik}
                                onChange={(e) => setForm({ ...form, nik: e.target.value })}
                                placeholder="16 digit NIK"
                            />
                            <Button
                                type="button"
                                variant="secondary"
                                loading={lookupBusy}
                                onClick={handleLookupSatuSehat}
                                className="shrink-0"
                            >
                                Cari ID
                            </Button>
                        </div>
                    </FormField>
                    <FormField label="ID Practitioner SatuSehat" error={errors.idpractitioner}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.idpractitioner}
                            onChange={(e) => setForm({ ...form, idpractitioner: e.target.value })}
                            placeholder="Otomatis dari Cari ID NIK"
                        />
                    </FormField>
                    <FormField label="Gelar / Title" error={errors.title}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.title}
                            onChange={(e) => setForm({ ...form, title: e.target.value })}
                        />
                    </FormField>
                    <FormField label="Jenis Kelamin *" error={errors.gender}>
                        <select
                            className={riltInputClass}
                            value={form.gender}
                            onChange={(e) => setForm({ ...form, gender: e.target.value as 'L' | 'P' })}
                        >
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </FormField>
                    {config.licenseField && (
                        <FormField
                            label={config.licenseLabel || 'No Izin'}
                            error={errors[config.licenseField]}
                        >
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.license}
                                onChange={(e) => setForm({ ...form, license: e.target.value })}
                            />
                        </FormField>
                    )}
                    {form.id && (
                        <FormField label="Status" error={errors.status}>
                            <select
                                className={riltInputClass}
                                value={form.status}
                                onChange={(e) => setForm({ ...form, status: Number(e.target.value) })}
                            >
                                <option value={1}>Aktif</option>
                                <option value={0}>Nonaktif</option>
                            </select>
                        </FormField>
                    )}
                </form>
            </Modal>

            {config.supportsExcel && (
                <Modal
                    open={showImport}
                    onClose={() => !busy && setShowImport(false)}
                    title="Import Data Excel (.xlsx)"
                    size="sm"
                    footer={
                        <>
                            <Button variant="secondary" onClick={() => setShowImport(false)} disabled={busy}>
                                Batal
                            </Button>
                            <Button type="submit" form="form-import-medis" variant="primary" loading={busy}>
                                Import
                            </Button>
                        </>
                    }
                >
                    <form id="form-import-medis" onSubmit={handleImport} className="space-y-3">
                        <input
                            type="file"
                            accept=".xlsx"
                            onChange={(e) => {
                                setImportFile(e.target.files?.[0] ?? null);
                                setImportError(null);
                            }}
                            className="block w-full text-xs"
                            required
                        />
                        {importError && <p className="text-xs text-rose-600">{importError}</p>}
                    </form>
                </Modal>
            )}

            <ConfirmDialog
                open={showSyncAllConfirm}
                onClose={() => setShowSyncAllConfirm(false)}
                onConfirm={confirmSyncAll}
                variant="primary"
                title={`Sinkronisasi SatuSehat (${config.title})?`}
                confirmLabel="Mulai Sync"
                message={
                    <p>
                        Sistem akan mencari dan memperbarui <strong>ID Practitioner</strong> untuk
                        semua {config.singular.toLowerCase()} yang memiliki NIK dan belum
                        tersinkronisasi.
                    </p>
                }
            />

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title={`Hapus ${config.singular}?`}
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Data {config.singular.toLowerCase()} <strong>{deleteTarget.nama}</strong>{' '}
                            (<span className="font-mono">{deleteTarget.kode}</span>) akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
