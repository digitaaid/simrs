import { Head, Link, router } from '@inertiajs/react';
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

interface HasilRow {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    tanggal: string | null;
    pemeriksaan: string;
    hasil: string;
    filename: string | null;
    fileurl: string | null;
    resolved_file_url: string | null;
    is_image: boolean;
    pic: string | null;
}

interface PasienOption {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
}

interface Props {
    items: {
        data: HasilRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    config: {
        type: string;
        title: string;
        label: string;
        basePath: string;
    };
    filters: {
        search: string;
        tanggal: string;
        sort: string;
        direction: 'asc' | 'desc';
    };
}

const emptyForm = () => ({
    id: null as number | null,
    tanggal: new Date().toISOString().slice(0, 10),
    norm: '',
    nama: '',
    nik: '',
    nomorkartu: '',
    pemeriksaan: '',
    hasil: '',
    file: null as File | null,
    existingFileUrl: '' as string,
});

export default function HasilPenunjangIndex({ items, config, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState(emptyForm);
    const [formErrors, setFormErrors] = useState<Record<string, string>>({});
    const [pasienResults, setPasienResults] = useState<PasienOption[]>([]);
    const [searchingPasien, setSearchingPasien] = useState(false);

    const [previewRow, setPreviewRow] = useState<HasilRow | null>(null);
    const [deleteRow, setDeleteRow] = useState<HasilRow | null>(null);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            config.basePath,
            {
                search: next.search || undefined,
                tanggal: next.tanggal || undefined,
                sort: next.sort,
                direction: next.direction,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search, tanggal }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search, tanggal]);

    const sort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
    };

    const sortIcon = (field: string) =>
        filters.sort === field ? (filters.direction === 'asc' ? ' ▲' : ' ▼') : '';

    const openCreate = () => {
        setForm(emptyForm());
        setFormErrors({});
        setPasienResults([]);
        setShowForm(true);
    };

    const openEdit = (row: HasilRow) => {
        setForm({
            id: row.id,
            tanggal: row.tanggal || new Date().toISOString().slice(0, 10),
            norm: row.norm || '',
            nama: row.nama || '',
            nik: row.nik || '',
            nomorkartu: row.nomorkartu || '',
            pemeriksaan: row.pemeriksaan || '',
            hasil: row.hasil || '',
            file: null,
            existingFileUrl: row.resolved_file_url || '',
        });
        setFormErrors({});
        setPasienResults([]);
        setShowForm(true);
    };

    const handleCariPasien = async () => {
        const q = form.norm.trim();
        if (!q) {
            showRiltToast('warning', 'Masukkan No RM, NIK, atau Nama pasien terlebih dahulu.');
            return;
        }
        setSearchingPasien(true);
        try {
            const res = await fetch(`/rilt/penunjang/api/pasien?q=${encodeURIComponent(q)}`);
            const json = await res.json();
            const list: PasienOption[] = json.items || [];
            if (json.exact && list.length === 1) {
                pilihPasien(list[0]);
                showRiltToast('success', `Pasien ${list[0].nama} dipilih.`);
            } else if (list.length === 0) {
                setPasienResults([]);
                showRiltToast('error', `Pasien dengan kata kunci "${q}" tidak ditemukan.`);
            } else {
                setPasienResults(list);
            }
        } catch {
            showRiltToast('error', 'Gagal mencari data pasien.');
        } finally {
            setSearchingPasien(false);
        }
    };

    const pilihPasien = (p: PasienOption) => {
        setForm((prev) => ({
            ...prev,
            norm: p.norm || '',
            nama: p.nama || '',
            nik: p.nik || '',
            nomorkartu: p.nomorkartu || '',
        }));
        setPasienResults([]);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        setFormErrors({});

        const url = form.id ? `${config.basePath}/${form.id}` : config.basePath;
        router.post(
            url,
            {
                tanggal: form.tanggal,
                norm: form.norm,
                nama: form.nama,
                nik: form.nik || null,
                nomorkartu: form.nomorkartu || null,
                pemeriksaan: form.pemeriksaan,
                hasil: form.hasil,
                file: form.file,
            },
            {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => {
                    setShowForm(false);
                    showRiltToast('success', `Data ${config.label.toLowerCase()} berhasil disimpan.`);
                },
                onError: (errors) => {
                    setFormErrors(errors as Record<string, string>);
                    const first = Object.values(errors)[0];
                    if (first) showRiltToast('error', String(first));
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleDelete = () => {
        if (!deleteRow) return;
        setBusy(true);
        router.delete(`${config.basePath}/${deleteRow.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                if (previewRow?.id === deleteRow.id) {
                    setPreviewRow(null);
                }
                setDeleteRow(null);
                showRiltToast('success', `Data ${config.label.toLowerCase()} berhasil dihapus.`);
            },
            onFinish: () => setBusy(false),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post(
            `${config.basePath}/import`,
            { file: importFile },
            {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('success', `Import ${config.label.toLowerCase()} berhasil.`);
                },
                onError: (errors) => {
                    const first = Object.values(errors)[0];
                    showRiltToast('error', first ? String(first) : 'Gagal mengimpor file.');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title={config.title}
            subtitle={`Pengelolaan data ${config.label.toLowerCase()} pasien`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Penunjang' },
                { label: config.title },
            ]}
        >
            <Head title={config.title} />

            <PageCard
                title={`${config.title} (${items.total})`}
                actions={
                    <div className="flex flex-wrap items-center gap-2">
                        <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                            + Tambah {config.label}
                        </button>
                        <button
                            type="button"
                            onClick={() => setShowImport(true)}
                            className={riltButtonSecondaryClass}
                        >
                            Import Excel
                        </button>
                        <a
                            href={`${config.basePath}/export`}
                            className={riltButtonSecondaryClass}
                        >
                            Export Excel
                        </a>
                    </div>
                }
            >
                {/* Filter bar */}
                <div className="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                    <div className="sm:col-span-6">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari No RM, Nama, NIK, Pemeriksaan, Hasil, PIC..."
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-4">
                        <input
                            type="date"
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-2">
                        <button
                            type="button"
                            onClick={() => {
                                setSearch('');
                                setTanggal('');
                                visit({ search: '', tanggal: '' });
                            }}
                            className={`${riltButtonSecondaryClass} w-full`}
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <ResponsiveTable>
                    <table className="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                        <thead className="bg-slate-50 text-left font-semibold text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                            <tr>
                                <th className="cursor-pointer px-3 py-2.5" onClick={() => sort('tanggal')}>
                                    Tanggal{sortIcon('tanggal')}
                                </th>
                                <th className="cursor-pointer px-3 py-2.5" onClick={() => sort('norm')}>
                                    No RM / Pasien{sortIcon('norm')}
                                </th>
                                <th className="cursor-pointer px-3 py-2.5" onClick={() => sort('pemeriksaan')}>
                                    Pemeriksaan{sortIcon('pemeriksaan')}
                                </th>
                                <th className="px-3 py-2.5">Hasil</th>
                                <th className="px-3 py-2.5">Lampiran</th>
                                <th className="cursor-pointer px-3 py-2.5" onClick={() => sort('pic')}>
                                    PIC{sortIcon('pic')}
                                </th>
                                <th className="px-3 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                            {items.data.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="px-3 py-8 text-center text-slate-500">
                                        Belum ada data {config.label.toLowerCase()}.
                                    </td>
                                </tr>
                            ) : (
                                items.data.map((row) => (
                                    <tr key={row.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="whitespace-nowrap px-3 py-2.5 text-slate-700 dark:text-slate-300">
                                            {row.tanggal || '-'}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="font-semibold text-slate-900 dark:text-white">
                                                {row.nama}
                                            </div>
                                            <div className="text-[11px] text-slate-500">
                                                RM: {row.norm}
                                                {row.nik ? ` • NIK: ${row.nik}` : ''}
                                            </div>
                                        </td>
                                        <td className="px-3 py-2.5 font-medium text-slate-800 dark:text-slate-200">
                                            {row.pemeriksaan}
                                        </td>
                                        <td className="max-w-xs px-3 py-2.5 whitespace-pre-line text-slate-600 dark:text-slate-300">
                                            {row.hasil}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5">
                                            {row.resolved_file_url ? (
                                                <button
                                                    type="button"
                                                    onClick={() => setPreviewRow(row)}
                                                    className="inline-flex cursor-pointer items-center rounded-md bg-sky-50 px-2.5 py-1 text-[11px] font-medium text-sky-700 ring-1 ring-inset ring-sky-600/20 hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300"
                                                >
                                                    Lihat Berkas
                                                </button>
                                            ) : (
                                                <span className="text-[11px] text-slate-400">Tidak ada</span>
                                            )}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 text-slate-600 dark:text-slate-400">
                                            {row.pic || '-'}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 text-right">
                                            <div className="inline-flex items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="cursor-pointer rounded-md border border-slate-300 px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                                >
                                                    Edit
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteRow(row)}
                                                    className="cursor-pointer rounded-md border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300"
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

                {/* Pagination */}
                {items.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap items-center justify-end gap-1">
                        {items.links.map((link, idx) =>
                            link.url ? (
                                <Link
                                    key={idx}
                                    href={link.url}
                                    preserveScroll
                                    preserveState
                                    className={`rounded-md px-2.5 py-1 text-xs ${
                                        link.active
                                            ? 'bg-teal-600 font-semibold text-white'
                                            : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ) : (
                                <span
                                    key={idx}
                                    className="rounded-md px-2.5 py-1 text-xs text-slate-400"
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ),
                        )}
                    </div>
                )}
            </PageCard>

            {/* Modal Tambah / Edit */}
            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? `Edit ${config.label}` : `Tambah ${config.label}`}
                size="lg"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" form="hasil-penunjang-form" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan'}
                        </button>
                    </div>
                }
            >
                <form id="hasil-penunjang-form" onSubmit={handleSubmit} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Tanggal Pemeriksaan" required error={formErrors.tanggal}>
                            <input
                                type="date"
                                value={form.tanggal}
                                onChange={(e) => setForm({ ...form, tanggal: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>

                        <FormField label="No RM (Cari Pasien)" required error={formErrors.norm}>
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    value={form.norm}
                                    onChange={(e) => setForm({ ...form, norm: e.target.value })}
                                    placeholder="Ketik No RM / Nama / NIK"
                                    className={riltInputClass}
                                />
                                <button
                                    type="button"
                                    onClick={handleCariPasien}
                                    disabled={searchingPasien}
                                    className={riltButtonSecondaryClass}
                                >
                                    {searchingPasien ? '...' : 'Cari'}
                                </button>
                            </div>
                        </FormField>
                    </div>

                    {pasienResults.length > 0 && (
                        <div className="rounded-lg border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-800/60">
                            <div className="mb-1 text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                Pilih Pasien:
                            </div>
                            <div className="max-h-40 space-y-1 overflow-y-auto">
                                {pasienResults.map((p) => (
                                    <button
                                        key={p.id}
                                        type="button"
                                        onClick={() => pilihPasien(p)}
                                        className="flex w-full cursor-pointer items-center justify-between rounded-md px-2.5 py-1.5 text-left text-xs hover:bg-teal-50 dark:hover:bg-slate-700"
                                    >
                                        <span className="font-medium text-slate-800 dark:text-slate-100">
                                            {p.norm} — {p.nama}
                                        </span>
                                        <span className="text-[11px] text-slate-500">{p.nik || ''}</span>
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <FormField label="Nama Pasien" required error={formErrors.nama}>
                            <input
                                type="text"
                                value={form.nama}
                                onChange={(e) => setForm({ ...form, nama: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="NIK" error={formErrors.nik}>
                            <input
                                type="text"
                                value={form.nik}
                                onChange={(e) => setForm({ ...form, nik: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="No Kartu BPJS" error={formErrors.nomorkartu}>
                            <input
                                type="text"
                                value={form.nomorkartu}
                                onChange={(e) => setForm({ ...form, nomorkartu: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    <FormField label="Nama Pemeriksaan" required error={formErrors.pemeriksaan}>
                        <input
                            type="text"
                            value={form.pemeriksaan}
                            onChange={(e) => setForm({ ...form, pemeriksaan: e.target.value })}
                            placeholder="Contoh: Darah Lengkap / Foto Thorax"
                            className={riltInputClass}
                        />
                    </FormField>

                    <FormField label="Hasil / Kesimpulan" required error={formErrors.hasil}>
                        <textarea
                            rows={4}
                            value={form.hasil}
                            onChange={(e) => setForm({ ...form, hasil: e.target.value })}
                            className={riltInputClass}
                        />
                    </FormField>

                    <FormField
                        label="Upload Berkas Hasil (PDF / Gambar, maks 10MB)"
                        error={formErrors.file}
                        hint={form.existingFileUrl ? 'Biarkan kosong jika tidak ingin mengganti berkas lama.' : undefined}
                    >
                        <input
                            type="file"
                            onChange={(e) => setForm({ ...form, file: e.target.files?.[0] || null })}
                            className={riltInputClass}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Preview Berkas */}
            <Modal
                open={!!previewRow}
                onClose={() => setPreviewRow(null)}
                title={`Berkas ${config.label}: ${previewRow?.nama ?? ''}`}
                subtitle={previewRow?.pemeriksaan}
                size="xl"
                footer={
                    previewRow?.resolved_file_url ? (
                        <div className="flex justify-end gap-2">
                            <a
                                href={previewRow.resolved_file_url}
                                target="_blank"
                                rel="noreferrer"
                                className={riltButtonPrimaryClass}
                            >
                                Buka di Tab Baru
                            </a>
                            <button
                                type="button"
                                onClick={() => setPreviewRow(null)}
                                className={riltButtonSecondaryClass}
                            >
                                Tutup
                            </button>
                        </div>
                    ) : undefined
                }
            >
                {previewRow?.resolved_file_url &&
                    (previewRow.is_image ? (
                        <img
                            src={previewRow.resolved_file_url}
                            alt={previewRow.pemeriksaan}
                            className="mx-auto max-h-[70vh] rounded-lg object-contain"
                        />
                    ) : (
                        <iframe
                            src={previewRow.resolved_file_url}
                            title={previewRow.pemeriksaan}
                            className="h-[70vh] w-full rounded-lg border border-slate-200 dark:border-slate-700"
                        />
                    ))}
            </Modal>

            {/* Modal Konfirmasi Hapus */}
            <Modal
                open={!!deleteRow}
                onClose={() => setDeleteRow(null)}
                title={`Hapus ${config.label}`}
                size="sm"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setDeleteRow(null)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button
                            type="button"
                            disabled={busy}
                            onClick={handleDelete}
                            className="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs font-medium text-white hover:bg-rose-500 disabled:opacity-60"
                        >
                            {busy ? 'Menghapus...' : 'Ya, Hapus'}
                        </button>
                    </div>
                }
            >
                <p className="text-xs text-slate-600 dark:text-slate-300">
                    Yakin ingin menghapus data pemeriksaan <strong>{deleteRow?.pemeriksaan}</strong> atas nama{' '}
                    <strong>{deleteRow?.nama}</strong> ({deleteRow?.norm})?
                </p>
            </Modal>

            {/* Modal Import Excel */}
            <Modal
                open={showImport}
                onClose={() => setShowImport(false)}
                title={`Import ${config.label}`}
                size="sm"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowImport(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="import-hasil-form"
                            disabled={busy || !importFile}
                            className={riltButtonPrimaryClass}
                        >
                            {busy ? 'Mengimpor...' : 'Import'}
                        </button>
                    </div>
                }
            >
                <form id="import-hasil-form" onSubmit={handleImport} className="space-y-3">
                    <FormField label="File Excel (.xlsx, .xls, .csv)" required>
                        <input
                            type="file"
                            accept=".xlsx,.xls,.csv"
                            onChange={(e) => setImportFile(e.target.files?.[0] || null)}
                            className={riltInputClass}
                        />
                    </FormField>
                </form>
            </Modal>
        </AppLayout>
    );
}
