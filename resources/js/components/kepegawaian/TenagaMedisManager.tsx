import { Head, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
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
        links: { url: string | null; label: string; active: boolean }[];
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

export function TenagaMedisManager({
    config,
    rows,
    filters,
}: TenagaMedisProps & { config: ManagerConfig }) {
    const [search, setSearch] = useState(filters.search);
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState<FormState>(emptyForm);
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [busy, setBusy] = useState(false);
    const [lookupBusy, setLookupBusy] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const firstRender = useRef(true);

    const visit = (params: Partial<TenagaMedisProps['filters']>) => {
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
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const sort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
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
            onError: (errs) => setErrors(errs),
            onSuccess: () => {
                setShowForm(false);
                showRiltToast(`Data ${config.singular} berhasil disimpan.`, 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const handleLookupSatuSehat = async () => {
        if (!form.nik.trim()) {
            showRiltToast('Isi NIK terlebih dahulu untuk mencari ID Practitioner.', 'error');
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
                showRiltToast(json.message || 'Practitioner tidak ditemukan.', 'error');
                return;
            }
            setForm((prev) => ({
                ...prev,
                idpractitioner: json.idpractitioner ?? prev.idpractitioner,
                nama: prev.nama || json.nama || prev.nama,
                gender: json.gender || prev.gender,
            }));
            showRiltToast(`ID Practitioner ditemukan: ${json.idpractitioner}`, 'success');
        } catch {
            showRiltToast('Gagal menghubungi endpoint lookup SatuSehat.', 'error');
        } finally {
            setLookupBusy(false);
        }
    };

    const handleSyncRow = (id: number) => {
        router.post(
            `${config.baseUrl}/sync-satusehat`,
            { id },
            { preserveScroll: true },
        );
    };

    const handleSyncAll = () => {
        if (!confirm(`Sinkronkan semua ${config.singular} yang memiliki NIK ke SatuSehat?`)) {
            return;
        }
        router.post(`${config.baseUrl}/sync-satusehat`, {}, { preserveScroll: true });
    };

    const handleToggleStatus = (row: TenagaMedisRow) => {
        router.post(`${config.baseUrl}/${row.id}/toggle-status`, {}, { preserveScroll: true });
    };

    const handleDelete = (row: TenagaMedisRow) => {
        if (!confirm(`Hapus ${config.singular} ${row.nama} (${row.kode})?`)) {
            return;
        }
        router.delete(`${config.baseUrl}/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast(`Data ${config.singular} berhasil dihapus.`, 'success'),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post(
            `${config.baseUrl}/import`,
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('Import berhasil.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const sortIcon = (field: string) => {
        if (filters.sort !== field) return '';
        return filters.direction === 'asc' ? ' ▲' : ' ▼';
    };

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
                title={`${config.title} (${rows.total})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button type="button" onClick={handleSyncAll} className={riltButtonSecondaryClass}>
                            Sync SatuSehat
                        </button>
                        {config.supportsExcel && (
                            <>
                                <button
                                    type="button"
                                    onClick={() => setShowImport(true)}
                                    className={riltButtonSecondaryClass}
                                >
                                    Import Excel
                                </button>
                                <a href={`${config.baseUrl}/export`} className={riltButtonSecondaryClass}>
                                    Export Excel
                                </a>
                            </>
                        )}
                        <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                            + Tambah {config.singular}
                        </button>
                    </div>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-4">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder={`Cari nama, kode, NIK, ID SatuSehat...`}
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
                    <select
                        value={filters.per_page}
                        onChange={(e) => visit({ per_page: Number(e.target.value) })}
                        className={riltInputClass}
                    >
                        {[15, 25, 50, 100].map((n) => (
                            <option key={n} value={n}>
                                {n} / halaman
                            </option>
                        ))}
                    </select>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="cursor-pointer p-2" onClick={() => sort('kode')}>
                                    Kode{sortIcon('kode')}
                                </th>
                                <th className="cursor-pointer p-2" onClick={() => sort('nama')}>
                                    Nama{sortIcon('nama')}
                                </th>
                                {config.hasKodeJkn && (
                                    <th className="cursor-pointer p-2" onClick={() => sort('kodejkn')}>
                                        Kode JKN{sortIcon('kodejkn')}
                                    </th>
                                )}
                                <th className="cursor-pointer p-2" onClick={() => sort('nik')}>
                                    NIK{sortIcon('nik')}
                                </th>
                                <th className="cursor-pointer p-2" onClick={() => sort('idpractitioner')}>
                                    ID SatuSehat{sortIcon('idpractitioner')}
                                </th>
                                {config.licenseField && <th className="p-2">{config.licenseLabel}</th>}
                                <th className="cursor-pointer p-2" onClick={() => sort('status')}>
                                    Status{sortIcon('status')}
                                </th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.length === 0 ? (
                                <tr>
                                    <td
                                        colSpan={6 + (config.hasKodeJkn ? 1 : 0) + (config.licenseField ? 1 : 0)}
                                        className="p-6 text-center text-slate-500"
                                    >
                                        Tidak ada data {config.singular}.
                                    </td>
                                </tr>
                            ) : (
                                rows.data.map((row) => (
                                    <tr
                                        key={row.id}
                                        className="border-b hover:bg-slate-50 dark:hover:bg-slate-800/50"
                                    >
                                        <td className="p-2 font-mono text-xs">{row.kode}</td>
                                        <td className="p-2">
                                            <div className="font-medium">{row.nama}</div>
                                            <div className="text-xs text-slate-500">
                                                {row.title ? `${row.title} • ` : ''}
                                                {row.gender === 'P' ? 'Perempuan' : 'Laki-laki'}
                                            </div>
                                        </td>
                                        {config.hasKodeJkn && (
                                            <td className="p-2 font-mono text-xs">{row.kodejkn || '—'}</td>
                                        )}
                                        <td className="p-2 font-mono text-xs">{row.nik || '—'}</td>
                                        <td className="p-2 font-mono text-xs">
                                            {row.idpractitioner ? (
                                                <span className="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700">
                                                    {row.idpractitioner}
                                                </span>
                                            ) : (
                                                <span className="text-slate-400">Belum sinkron</span>
                                            )}
                                        </td>
                                        {config.licenseField && (
                                            <td className="p-2 text-xs">{row[config.licenseField] || '—'}</td>
                                        )}
                                        <td className="p-2">
                                            <button
                                                type="button"
                                                onClick={() => handleToggleStatus(row)}
                                                className={`inline-flex rounded-full px-2 py-0.5 text-xs font-medium ${
                                                    row.status === 1
                                                        ? 'bg-emerald-100 text-emerald-700'
                                                        : 'bg-slate-200 text-slate-700'
                                                }`}
                                            >
                                                {row.status === 1 ? 'Aktif' : 'Nonaktif'}
                                            </button>
                                        </td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => handleSyncRow(row.id)}
                                                    className="rounded border border-emerald-200 px-2 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50"
                                                >
                                                    Sync
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="rounded border border-blue-200 px-2 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                >
                                                    Edit
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(row)}
                                                    className="rounded border border-red-200 px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {rows.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap gap-1">
                        {rows.links.map((link, idx) => (
                            <button
                                key={idx}
                                type="button"
                                disabled={!link.url}
                                onClick={() =>
                                    link.url &&
                                    router.get(link.url, {}, { preserveState: true, preserveScroll: true })
                                }
                                className={`rounded border px-3 py-1 text-xs ${
                                    link.active
                                        ? 'border-blue-600 bg-blue-600 text-white'
                                        : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40'
                                }`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>

            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? `Edit ${config.singular}` : `Tambah ${config.singular}`}
            >
                <form onSubmit={handleSubmit} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="Kode *" error={errors.kode}>
                            <input
                                type="text"
                                className={riltInputClass}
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
                                    className={riltInputClass}
                                    value={form.kodejkn}
                                    onChange={(e) => setForm({ ...form, kodejkn: e.target.value })}
                                />
                            </FormField>
                        )}
                        <FormField label="NIK" error={errors.nik}>
                            <div className="flex gap-1.5">
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={form.nik}
                                    onChange={(e) => setForm({ ...form, nik: e.target.value })}
                                />
                                <button
                                    type="button"
                                    disabled={lookupBusy}
                                    onClick={handleLookupSatuSehat}
                                    className={`${riltButtonSecondaryClass} shrink-0`}
                                >
                                    {lookupBusy ? '...' : 'Cari'}
                                </button>
                            </div>
                        </FormField>
                        <FormField label="ID Practitioner SatuSehat" error={errors.idpractitioner}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.idpractitioner}
                                onChange={(e) => setForm({ ...form, idpractitioner: e.target.value })}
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
                    </div>

                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button
                            type="button"
                            onClick={() => setShowForm(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan'}
                        </button>
                    </div>
                </form>
            </Modal>

            {config.supportsExcel && (
                <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Data Excel (.xlsx)">
                    <form onSubmit={handleImport} className="space-y-4">
                        <input
                            type="file"
                            accept=".xlsx"
                            onChange={(e) => setImportFile(e.target.files?.[0] ?? null)}
                            className="block w-full text-sm"
                            required
                        />
                        <div className="flex justify-end gap-2">
                            <button
                                type="button"
                                onClick={() => setShowImport(false)}
                                className={riltButtonSecondaryClass}
                            >
                                Batal
                            </button>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                {busy ? 'Mengimport...' : 'Import'}
                            </button>
                        </div>
                    </form>
                </Modal>
            )}
        </AppLayout>
    );
}
