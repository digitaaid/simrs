import { Head, router, useForm } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    Pagination,
    riltInputClass,
    type PaginationLinkItem,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface TindakanRow {
    id: number;
    nama: string;
    klasifikasi: string;
    jenispasien: 'SEMUA' | 'JKN' | 'NON-JKN';
    jasa_rs: number;
    jasa_pelayanan: number;
    jasa_dokter: number;
    harga: number;
    kode_icd9: string | null;
    nama_icd9: string | null;
    kode_snomed: string | null;
    status: number;
    pic: string | null;
    updated_at: string | null;
}

interface Props {
    tindakans: {
        data: TindakanRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: PaginationLinkItem[];
    };
    search: string;
}

const KLASIFIKASI_OPTIONS = [
    'Akomodasi',
    'Keperawatan',
    'Kunjungan / Konsultasi',
    'Laboratorium',
    'Obat / Farmasi',
    'Penunjang Medis',
    'Prosedur Bedah',
    'Prosedur Non Bedah',
    'Radiologi',
    'Rehabilitasi Medik',
    'Sewa Alat',
    'Tenaga Ahli',
    'Tindakan Medis',
    'Transfusi Darah',
    'Administrasi',
    'Ambulan',
    'Lain-lain',
];

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function TindakanIndex({ tindakans, search: initialSearch }: Props) {
    const [search, setSearch] = useState(initialSearch);
    const [showModal, setShowModal] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [importError, setImportError] = useState<string | null>(null);
    const [importing, setImporting] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<TindakanRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const firstRender = useRef(true);

    const form = useForm({
        id: null as number | null,
        nama: '',
        klasifikasi: 'Tindakan Medis',
        jenispasien: 'SEMUA' as 'SEMUA' | 'JKN' | 'NON-JKN',
        jasa_rs: 0,
        jasa_pelayanan: 0,
        jasa_dokter: 0,
        harga: 0,
        kode_icd9: '',
        nama_icd9: '',
        kode_snomed: '',
        status: 1,
    });

    const visitSearch = (q: string) => {
        router.get(
            '/rilt/tindakan',
            { search: q || undefined },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === initialSearch) return;
        const t = setTimeout(() => visitSearch(search), 320);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const openNew = () => {
        form.clearErrors();
        form.setData({
            id: null,
            nama: '',
            klasifikasi: 'Tindakan Medis',
            jenispasien: 'SEMUA',
            jasa_rs: 0,
            jasa_pelayanan: 0,
            jasa_dokter: 0,
            harga: 0,
            kode_icd9: '',
            nama_icd9: '',
            kode_snomed: '',
            status: 1,
        });
        setShowModal(true);
    };

    const openEdit = (t: TindakanRow) => {
        form.clearErrors();
        form.setData({
            id: t.id,
            nama: t.nama,
            klasifikasi: t.klasifikasi,
            jenispasien: t.jenispasien,
            jasa_rs: t.jasa_rs,
            jasa_pelayanan: t.jasa_pelayanan,
            jasa_dokter: t.jasa_dokter,
            harga: t.harga,
            kode_icd9: t.kode_icd9 ?? '',
            nama_icd9: t.nama_icd9 ?? '',
            kode_snomed: t.kode_snomed ?? '',
            status: t.status,
        });
        setShowModal(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/rilt/tindakan', {
            preserveScroll: true,
            onSuccess: () => {
                setShowModal(false);
                showRiltToast('success', 'Tarif tindakan tersimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data tarif tindakan.'),
        });
    };

    const toggleStatus = (t: TindakanRow) => {
        router.post(
            '/rilt/tindakan',
            {
                id: t.id,
                nama: t.nama,
                klasifikasi: t.klasifikasi,
                jenispasien: t.jenispasien,
                jasa_rs: t.jasa_rs,
                jasa_pelayanan: t.jasa_pelayanan,
                jasa_dokter: t.jasa_dokter,
                harga: t.harga,
                kode_icd9: t.kode_icd9 ?? '',
                nama_icd9: t.nama_icd9 ?? '',
                kode_snomed: t.kode_snomed ?? '',
                status: t.status === 1 ? 0 : 1,
            },
            {
                preserveScroll: true,
                onSuccess: () =>
                    showRiltToast(
                        'success',
                        `Status ${t.nama} diubah menjadi ${t.status === 1 ? 'Nonaktif' : 'Aktif'}.`,
                    ),
            },
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/tindakan/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Tarif tindakan berhasil dihapus.');
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Gagal menghapus tarif tindakan.'),
            onFinish: () => setDeleteBusy(false),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) {
            setImportError('Silakan pilih file Excel (.xlsx).');
            return;
        }
        setImporting(true);
        setImportError(null);
        router.post(
            '/rilt/tindakan/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('success', 'Import tarif tindakan berhasil.');
                },
                onError: (errors) => {
                    setImportError(errors.file || 'Gagal mengimport file.');
                    showRiltToast('error', 'Import tarif tindakan gagal.');
                },
                onFinish: () => setImporting(false),
            },
        );
    };

    const totalKomponen =
        Number(form.data.jasa_rs) +
        Number(form.data.jasa_pelayanan) +
        Number(form.data.jasa_dokter);

    return (
        <AppLayout
            title="Data Tarif Tindakan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Data Tarif Tindakan' },
            ]}
        >
            <Head title="Data Tarif Tindakan" />

            <PageCard
                title="Data Tarif Tindakan"
                badge={<Badge variant="brand">{tindakans.total.toLocaleString('id-ID')} item</Badge>}
                noPadding
                actions={
                    <div className="flex flex-wrap gap-1.5">
                        <Button size="sm" variant="secondary" onClick={() => setShowImport(true)}>
                            Import Excel
                        </Button>
                        <a
                            href="/rilt/tindakan/export"
                            onClick={(e) => {
                                if (!confirm('Export seluruh data tarif tindakan ke Excel?')) {
                                    e.preventDefault();
                                }
                            }}
                            className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Export Excel
                        </a>
                        <Button size="sm" variant="primary" onClick={openNew}>
                            + Tambah Tarif
                        </Button>
                    </div>
                }
            >
                <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4 dark:border-slate-800">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama, klasifikasi, jenis pasien, ICD-9, SNOMED, PIC..."
                        className={`${riltInputClass} max-w-md flex-1`}
                    />
                    {search && (
                        <Button size="sm" variant="secondary" onClick={() => setSearch('')}>
                            Reset
                        </Button>
                    )}
                </div>

                {tindakans.data.length === 0 ? (
                    <EmptyState
                        title="Tidak ada tarif tindakan"
                        description="Coba ubah kata kunci pencarian atau tambahkan tarif tindakan baru."
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="px-3 py-2.5">#</th>
                                    <th className="px-3 py-2.5">Nama Tindakan / Kode</th>
                                    <th className="px-3 py-2.5">Klasifikasi</th>
                                    <th className="px-3 py-2.5">Pasien</th>
                                    <th className="px-3 py-2.5 text-right">Jasa RS</th>
                                    <th className="px-3 py-2.5 text-right">Jasa Pel.</th>
                                    <th className="px-3 py-2.5 text-right">Jasa Dokter</th>
                                    <th className="px-3 py-2.5 text-right">Total Tarif</th>
                                    <th className="px-3 py-2.5 text-center">Status</th>
                                    <th className="px-3 py-2.5">PIC / Updated</th>
                                    <th className="px-3 py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {tindakans.data.map((t, idx) => (
                                    <tr key={t.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3 py-2.5 font-mono text-slate-400">
                                            {(tindakans.from ?? 1) + idx}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="font-medium text-slate-900 dark:text-slate-100">
                                                {t.nama}
                                            </div>
                                            <div className="font-mono text-[10px] text-slate-500">
                                                {t.kode_icd9 ? `ICD-9: ${t.kode_icd9}` : ''}
                                                {t.kode_icd9 && t.kode_snomed ? ' • ' : ''}
                                                {t.kode_snomed ? `SNOMED: ${t.kode_snomed}` : ''}
                                            </div>
                                        </td>
                                        <td className="px-3 py-2.5">{t.klasifikasi}</td>
                                        <td className="px-3 py-2.5">
                                            <Badge variant={t.jenispasien === 'JKN' ? 'info' : 'neutral'}>
                                                {t.jenispasien}
                                            </Badge>
                                        </td>
                                        <td className="px-3 py-2.5 text-right font-mono">{rp(t.jasa_rs)}</td>
                                        <td className="px-3 py-2.5 text-right font-mono">{rp(t.jasa_pelayanan)}</td>
                                        <td className="px-3 py-2.5 text-right font-mono">{rp(t.jasa_dokter)}</td>
                                        <td className="px-3 py-2.5 text-right font-mono font-semibold">
                                            {rp(t.harga)}
                                        </td>
                                        <td className="px-3 py-2.5 text-center">
                                            <button
                                                type="button"
                                                onClick={() => toggleStatus(t)}
                                                className="cursor-pointer"
                                                title="Klik untuk mengubah status"
                                            >
                                                <Badge variant={t.status === 1 ? 'success' : 'danger'}>
                                                    {t.status === 1 ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            </button>
                                        </td>
                                        <td className="px-3 py-2.5 text-[11px] text-slate-500">
                                            <div>{t.pic || '—'}</div>
                                            <div>{t.updated_at || '—'}</div>
                                        </td>
                                        <td className="px-3 py-2.5 text-right whitespace-nowrap">
                                            <div className="inline-flex gap-1">
                                                <Button size="sm" variant="secondary" onClick={() => openEdit(t)}>
                                                    Edit
                                                </Button>
                                                <Button
                                                    size="sm"
                                                    variant="ghost"
                                                    onClick={() => setDeleteTarget(t)}
                                                    className="text-rose-600 hover:bg-rose-50"
                                                >
                                                    Hapus
                                                </Button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                <Pagination
                    links={tindakans.links}
                    from={tindakans.from}
                    to={tindakans.to}
                    total={tindakans.total}
                    onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                />
            </PageCard>

            {/* Form Modal */}
            <Modal
                open={showModal}
                onClose={() => !form.processing && setShowModal(false)}
                title={form.data.id ? 'Edit Tarif Tindakan' : 'Tambah Tarif Tindakan'}
                size="lg"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowModal(false)} disabled={form.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-tindakan" variant="primary" loading={form.processing}>
                            Simpan Tarif
                        </Button>
                    </>
                }
            >
                <form id="form-tindakan" onSubmit={submit} className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div className="sm:col-span-2">
                        <FormField label="Nama Tindakan *" error={form.errors.nama}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={form.data.nama}
                                onChange={(e) => form.setData('nama', e.target.value)}
                                required
                            />
                        </FormField>
                    </div>
                    <FormField label="Klasifikasi *" error={form.errors.klasifikasi}>
                        <select
                            className={riltInputClass}
                            value={form.data.klasifikasi}
                            onChange={(e) => form.setData('klasifikasi', e.target.value)}
                        >
                            {KLASIFIKASI_OPTIONS.map((k) => (
                                <option key={k} value={k}>
                                    {k}
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <FormField label="Jenis Pasien *" error={form.errors.jenispasien}>
                        <select
                            className={riltInputClass}
                            value={form.data.jenispasien}
                            onChange={(e) =>
                                form.setData('jenispasien', e.target.value as TindakanRow['jenispasien'])
                            }
                        >
                            <option value="SEMUA">SEMUA</option>
                            <option value="JKN">JKN</option>
                            <option value="NON-JKN">NON-JKN</option>
                        </select>
                    </FormField>
                    <FormField label="Jasa RS / Faskes (Rp)" error={form.errors.jasa_rs}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.jasa_rs}
                            onChange={(e) => form.setData('jasa_rs', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Jasa Pelayanan (Rp)" error={form.errors.jasa_pelayanan}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.jasa_pelayanan}
                            onChange={(e) => form.setData('jasa_pelayanan', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Jasa Dokter (Rp)" error={form.errors.jasa_dokter}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={form.data.jasa_dokter}
                            onChange={(e) => form.setData('jasa_dokter', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField
                        label={totalKomponen > 0 ? 'Total Tarif (Otomatis)' : 'Total Tarif Manual (Rp)'}
                        error={form.errors.harga}
                    >
                        <input
                            type="number"
                            min={0}
                            readOnly={totalKomponen > 0}
                            className={`${riltInputClass} font-mono ${totalKomponen > 0 ? 'bg-slate-100 dark:bg-slate-800' : ''}`}
                            value={totalKomponen > 0 ? totalKomponen : form.data.harga}
                            onChange={(e) => form.setData('harga', Number(e.target.value))}
                        />
                    </FormField>
                    <FormField label="Kode ICD-9" error={form.errors.kode_icd9}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.data.kode_icd9}
                            onChange={(e) => form.setData('kode_icd9', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Nama ICD-9" error={form.errors.nama_icd9}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.nama_icd9}
                            onChange={(e) => form.setData('nama_icd9', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Kode SNOMED" error={form.errors.kode_snomed}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.data.kode_snomed}
                            onChange={(e) => form.setData('kode_snomed', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Status" error={form.errors.status}>
                        <select
                            className={riltInputClass}
                            value={form.data.status}
                            onChange={(e) => form.setData('status', Number(e.target.value))}
                        >
                            <option value={1}>Aktif</option>
                            <option value={0}>Nonaktif</option>
                        </select>
                    </FormField>
                </form>
            </Modal>

            {/* Import Modal */}
            <Modal
                open={showImport}
                onClose={() => !importing && setShowImport(false)}
                title="Import Tarif Tindakan (.xlsx)"
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowImport(false)} disabled={importing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-import-tindakan" variant="primary" loading={importing}>
                            Import
                        </Button>
                    </>
                }
            >
                <form id="form-import-tindakan" onSubmit={handleImport} className="space-y-3">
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

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Tarif Tindakan?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Tarif tindakan <strong>{deleteTarget.nama}</strong> akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
