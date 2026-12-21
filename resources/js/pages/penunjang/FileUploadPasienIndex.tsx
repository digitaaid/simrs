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

interface BerkasRow {
    id: number;
    kunjungan_id: number | null;
    kodekunjungan: string | null;
    kodebooking: string | null;
    antrian_id: number | null;
    norm: string | null;
    namapasien: string;
    nama: string;
    label: string | null;
    type: string;
    resolved_file_url: string | null;
    is_image: boolean;
    is_pdf: boolean;
    created_at: string | null;
}

interface KunjunganOption {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    unit_nama: string | null;
    tgl_masuk: string | null;
    antrian_id: number | null;
    kodebooking: string | null;
}

interface Props {
    items: {
        data: BerkasRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    labels: string[];
    filters: {
        search: string;
        label: string;
        type: string;
    };
}

const emptyForm = () => ({
    id: null as number | null,
    kunjungan_id: null as number | null,
    kodekunjungan: '',
    kodebooking: '',
    antrian_id: null as number | null,
    norm: '',
    namapasien: '',
    nama: '',
    label: '',
    file: null as File | null,
    existingFileUrl: '',
});

export default function FileUploadPasienIndex({ items, labels, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterLabel, setFilterLabel] = useState(filters.label);
    const [filterType, setFilterType] = useState(filters.type);

    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState(emptyForm);
    const [formErrors, setFormErrors] = useState<Record<string, string>>({});

    const [searchKunjungan, setSearchKunjungan] = useState('');
    const [kunjunganOptions, setKunjunganOptions] = useState<KunjunganOption[]>([]);
    const [searchingKunjungan, setSearchingKunjungan] = useState(false);

    const [previewRow, setPreviewRow] = useState<BerkasRow | null>(null);
    const [deleteRow, setDeleteRow] = useState<BerkasRow | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/upload-berkas',
            {
                search: next.search || undefined,
                label: next.label || undefined,
                type: next.type || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search, label: filterLabel, type: filterType }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search, filterLabel, filterType]);

    useEffect(() => {
        if (!showForm || !searchKunjungan.trim()) {
            setKunjunganOptions([]);
            return;
        }
        const t = setTimeout(async () => {
            setSearchingKunjungan(true);
            try {
                const res = await fetch(
                    `/rilt/upload-berkas/api/kunjungan?q=${encodeURIComponent(searchKunjungan.trim())}`,
                );
                const json = await res.json();
                setKunjunganOptions(json.items || []);
            } catch {
                setKunjunganOptions([]);
            } finally {
                setSearchingKunjungan(false);
            }
        }, 300);
        return () => clearTimeout(t);
    }, [showForm, searchKunjungan]);

    const openCreate = () => {
        setForm(emptyForm());
        setFormErrors({});
        setSearchKunjungan('');
        setKunjunganOptions([]);
        setShowForm(true);
    };

    const openEdit = (row: BerkasRow) => {
        setForm({
            id: row.id,
            kunjungan_id: row.kunjungan_id,
            kodekunjungan: row.kodekunjungan || '',
            kodebooking: row.kodebooking || '',
            antrian_id: row.antrian_id,
            norm: row.norm || '',
            namapasien: row.namapasien || '',
            nama: row.nama || '',
            label: row.label || '',
            file: null,
            existingFileUrl: row.resolved_file_url || '',
        });
        setFormErrors({});
        setSearchKunjungan('');
        setKunjunganOptions([]);
        setShowForm(true);
    };

    const selectKunjungan = (k: KunjunganOption) => {
        setForm((prev) => ({
            ...prev,
            kunjungan_id: k.id,
            kodekunjungan: k.kode || '',
            kodebooking: k.kodebooking || k.kode || '',
            antrian_id: k.antrian_id,
            norm: k.norm || '',
            namapasien: k.nama || '',
        }));
        setSearchKunjungan('');
        setKunjunganOptions([]);
    };

    const clearKunjungan = () => {
        setForm((prev) => ({
            ...prev,
            kunjungan_id: null,
            kodekunjungan: '',
            kodebooking: '',
            antrian_id: null,
        }));
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        setFormErrors({});

        const url = form.id ? `/rilt/upload-berkas/${form.id}` : '/rilt/upload-berkas';
        router.post(
            url,
            {
                kunjungan_id: form.kunjungan_id,
                kodekunjungan: form.kodekunjungan || null,
                kodebooking: form.kodebooking || null,
                antrian_id: form.antrian_id,
                norm: form.norm || null,
                namapasien: form.namapasien,
                nama: form.nama,
                label: form.label || null,
                file: form.file,
            },
            {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => {
                    setShowForm(false);
                    showRiltToast(
                        'success',
                        form.id ? 'Berkas pasien berhasil diperbarui.' : 'Berkas pasien berhasil diunggah.',
                    );
                },
                onError: (errors) => {
                    setFormErrors(errors as Record<string, string>);
                    const first = Object.values(errors)[0];
                    if (first) showRiltToast('warning', String(first));
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleDelete = () => {
        if (!deleteRow) return;
        setBusy(true);
        router.delete(`/rilt/upload-berkas/${deleteRow.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setDeleteRow(null);
                showRiltToast('success', 'Berkas pasien berhasil dihapus.');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Upload Berkas Pasien"
            subtitle="Unggah dan kelola dokumen penunjang atau berkas medis pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Penunjang' },
                { label: 'Upload Berkas Pasien' },
            ]}
        >
            <Head title="Upload Berkas Pasien" />

            <PageCard
                title={`Upload Berkas Pasien (${items.total})`}
                actions={
                    <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                        + Upload Berkas
                    </button>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                    <div className="sm:col-span-5">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari Nama Pasien, No RM, Kode Kunjungan, Nama Berkas..."
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-3">
                        <select
                            value={filterLabel}
                            onChange={(e) => setFilterLabel(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">Semua Label</option>
                            {labels.map((lbl) => (
                                <option key={lbl} value={lbl}>
                                    {lbl}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="sm:col-span-2">
                        <select
                            value={filterType}
                            onChange={(e) => setFilterType(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">Semua Tipe</option>
                            <option value="pdf">PDF</option>
                            <option value="image">Gambar</option>
                            <option value="other">Lainnya (DOC/X)</option>
                        </select>
                    </div>
                    <div className="sm:col-span-2">
                        <button
                            type="button"
                            onClick={() => {
                                setSearch('');
                                setFilterLabel('');
                                setFilterType('');
                                visit({ search: '', label: '', type: '' });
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
                                <th className="px-3 py-2.5">Pasien / Kunjungan</th>
                                <th className="px-3 py-2.5">Nama Berkas</th>
                                <th className="px-3 py-2.5">Label</th>
                                <th className="px-3 py-2.5">Tipe</th>
                                <th className="px-3 py-2.5">Diunggah</th>
                                <th className="px-3 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                            {items.data.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="px-3 py-8 text-center text-slate-500">
                                        Belum ada berkas pasien yang diunggah.
                                    </td>
                                </tr>
                            ) : (
                                items.data.map((row) => (
                                    <tr key={row.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3 py-2.5">
                                            <div className="font-semibold text-slate-900 dark:text-white">
                                                {row.namapasien}
                                            </div>
                                            <div className="text-[11px] text-slate-500">
                                                {row.norm ? `RM: ${row.norm}` : 'Tanpa No RM'}
                                                {row.kodekunjungan ? ` • Kunj: ${row.kodekunjungan}` : ''}
                                            </div>
                                        </td>
                                        <td className="px-3 py-2.5 font-medium text-slate-800 dark:text-slate-200">
                                            {row.nama}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            {row.label ? (
                                                <span className="inline-flex rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-medium text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                                                    {row.label}
                                                </span>
                                            ) : (
                                                <span className="text-slate-400">-</span>
                                            )}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 uppercase text-slate-600 dark:text-slate-400">
                                            {row.type || '-'}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 text-slate-500">
                                            {row.created_at || '-'}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 text-right">
                                            <div className="inline-flex items-center gap-1.5">
                                                {row.resolved_file_url && (
                                                    <button
                                                        type="button"
                                                        onClick={() => setPreviewRow(row)}
                                                        className="cursor-pointer rounded-md bg-sky-50 px-2 py-1 text-[11px] font-medium text-sky-700 hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300"
                                                    >
                                                        Lihat
                                                    </button>
                                                )}
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="cursor-pointer rounded-md border border-slate-300 px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200"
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

            {/* Modal Upload / Edit */}
            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? 'Edit Berkas Pasien' : 'Upload Berkas Pasien'}
                size="lg"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" form="upload-berkas-form" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan'}
                        </button>
                    </div>
                }
            >
                <form id="upload-berkas-form" onSubmit={handleSubmit} className="space-y-3">
                    <FormField label="Tautkan Kunjungan (Opsional)">
                        {form.kunjungan_id ? (
                            <div className="flex items-center justify-between rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs text-teal-900 dark:border-teal-900/60 dark:bg-teal-950/40 dark:text-teal-200">
                                <span>
                                    Kunjungan: <strong>{form.kodekunjungan}</strong> ({form.norm} — {form.namapasien})
                                </span>
                                <button
                                    type="button"
                                    onClick={clearKunjungan}
                                    className="cursor-pointer font-semibold text-rose-600 hover:underline"
                                >
                                    Lepas
                                </button>
                            </div>
                        ) : (
                            <div className="space-y-2">
                                <input
                                    type="text"
                                    value={searchKunjungan}
                                    onChange={(e) => setSearchKunjungan(e.target.value)}
                                    placeholder="Ketik No RM, Nama Pasien, atau Kode Kunjungan..."
                                    className={riltInputClass}
                                />
                                {searchingKunjungan && (
                                    <div className="text-[11px] text-slate-500">Mencari kunjungan...</div>
                                )}
                                {kunjunganOptions.length > 0 && (
                                    <div className="max-h-40 space-y-1 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50 p-1.5 dark:border-slate-700 dark:bg-slate-800/60">
                                        {kunjunganOptions.map((k) => (
                                            <button
                                                key={k.id}
                                                type="button"
                                                onClick={() => selectKunjungan(k)}
                                                className="flex w-full cursor-pointer items-center justify-between rounded-md px-2.5 py-1.5 text-left text-xs hover:bg-teal-50 dark:hover:bg-slate-700"
                                            >
                                                <span className="font-medium text-slate-800 dark:text-slate-100">
                                                    {k.kode} — {k.nama} ({k.norm})
                                                </span>
                                                <span className="text-[11px] text-slate-500">{k.unit_nama || ''}</span>
                                            </button>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </FormField>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="No RM" error={formErrors.norm}>
                            <input
                                type="text"
                                value={form.norm}
                                onChange={(e) => setForm({ ...form, norm: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Nama Pasien" required error={formErrors.namapasien}>
                            <input
                                type="text"
                                value={form.namapasien}
                                onChange={(e) => setForm({ ...form, namapasien: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Nama Berkas" required error={formErrors.nama}>
                            <input
                                type="text"
                                value={form.nama}
                                onChange={(e) => setForm({ ...form, nama: e.target.value })}
                                placeholder="Contoh: Surat Rujukan / Hasil PA"
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Label / Kategori" error={formErrors.label}>
                            <input
                                type="text"
                                list="berkas-label-list"
                                value={form.label}
                                onChange={(e) => setForm({ ...form, label: e.target.value })}
                                placeholder="Contoh: Rujukan, Lab Luar, Informed Consent"
                                className={riltInputClass}
                            />
                            <datalist id="berkas-label-list">
                                {labels.map((lbl) => (
                                    <option key={lbl} value={lbl} />
                                ))}
                            </datalist>
                        </FormField>
                    </div>

                    <FormField
                        label="File Berkas (PDF, JPG, PNG, WEBP, DOC, DOCX — maks 10MB)"
                        required={!form.id}
                        error={formErrors.file}
                        hint={form.existingFileUrl ? 'Biarkan kosong jika tidak ingin mengganti berkas lama.' : undefined}
                    >
                        <input
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                            onChange={(e) => setForm({ ...form, file: e.target.files?.[0] || null })}
                            className={riltInputClass}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Preview */}
            <Modal
                open={!!previewRow}
                onClose={() => setPreviewRow(null)}
                title={previewRow?.nama ?? 'Preview Berkas'}
                subtitle={`${previewRow?.namapasien ?? ''} ${previewRow?.norm ? `(${previewRow.norm})` : ''}`}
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
                                Buka / Unduh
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
                            alt={previewRow.nama}
                            className="mx-auto max-h-[70vh] rounded-lg object-contain"
                        />
                    ) : previewRow.is_pdf ? (
                        <iframe
                            src={previewRow.resolved_file_url}
                            title={previewRow.nama}
                            className="h-[70vh] w-full rounded-lg border border-slate-200 dark:border-slate-700"
                        />
                    ) : (
                        <div className="rounded-lg border border-slate-200 bg-slate-50 p-6 text-center text-xs text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-300">
                            Preview langsung tidak tersedia untuk format <strong>{previewRow.type.toUpperCase()}</strong>.
                            Silakan klik tombol <strong>Buka / Unduh</strong> di bawah.
                        </div>
                    ))}
            </Modal>

            {/* Modal Delete */}
            <Modal
                open={!!deleteRow}
                onClose={() => setDeleteRow(null)}
                title="Hapus Berkas Pasien"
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
                    Yakin ingin menghapus berkas <strong>{deleteRow?.nama}</strong> atas nama{' '}
                    <strong>{deleteRow?.namapasien}</strong>?
                </p>
            </Modal>
        </AppLayout>
    );
}
