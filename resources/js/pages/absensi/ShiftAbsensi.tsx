import { Head, router, useForm } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    riltInputClass,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface ShiftRow {
    id: number;
    nama: string;
    slug: string;
    jam_masuk: string;
    jam_pulang: string;
    pic: string | null;
}

interface Props {
    shifts: ShiftRow[];
}

export default function ShiftAbsensi({ shifts }: Props) {
    const [showModal, setShowModal] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [importError, setImportError] = useState<string | null>(null);
    const [importing, setImporting] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<ShiftRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);

    const form = useForm({
        id: null as number | null,
        nama: '',
        slug: '',
        jam_masuk: '07:00',
        jam_pulang: '14:00',
    });

    const openNew = () => {
        form.clearErrors();
        form.setData({ id: null, nama: '', slug: '', jam_masuk: '07:00', jam_pulang: '14:00' });
        setShowModal(true);
    };

    const openEdit = (s: ShiftRow) => {
        form.clearErrors();
        form.setData({
            id: s.id,
            nama: s.nama,
            slug: s.slug,
            jam_masuk: s.jam_masuk,
            jam_pulang: s.jam_pulang,
        });
        setShowModal(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/rilt/shift-absensi', {
            preserveScroll: true,
            onSuccess: () => {
                setShowModal(false);
                showRiltToast('success', 'Jadwal shift berhasil disimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data jadwal shift.'),
        });
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/shift-absensi/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Jadwal shift ${deleteTarget.nama} dihapus.`);
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Gagal menghapus jadwal shift.'),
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
            '/rilt/shift-absensi/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('success', 'Import jadwal shift berhasil.');
                },
                onError: (errors) => {
                    setImportError(errors.file || 'Gagal mengimport file Excel.');
                    showRiltToast('error', 'Import jadwal shift gagal.');
                },
                onFinish: () => setImporting(false),
            },
        );
    };

    return (
        <AppLayout
            title="Jadwal Absensi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Jadwal Absensi' },
            ]}
        >
            <Head title="Jadwal Absensi" />

            <PageCard
                title="Master Jadwal Shift Absensi"
                badge={<Badge variant="brand">{shifts.length} shift</Badge>}
                noPadding
                actions={
                    <div className="flex flex-wrap gap-1.5">
                        <Button size="sm" variant="secondary" onClick={() => setShowImport(true)}>
                            Import Excel
                        </Button>
                        <a
                            href="/rilt/shift-absensi/export"
                            onClick={(e) => {
                                if (!confirm('Export seluruh jadwal shift absensi ke Excel?')) {
                                    e.preventDefault();
                                }
                            }}
                            className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Export Excel
                        </a>
                        <Button size="sm" variant="primary" onClick={openNew}>
                            + Tambah Shift
                        </Button>
                    </div>
                }
            >
                {shifts.length === 0 ? (
                    <EmptyState
                        title="Belum ada master shift"
                        description="Tambahkan jadwal shift baru atau import dari Excel (.xlsx)."
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="px-3.5 py-2.5">#</th>
                                    <th className="px-3.5 py-2.5">Nama Shift</th>
                                    <th className="px-3.5 py-2.5">Slug / Kode</th>
                                    <th className="px-3.5 py-2.5">Jam Masuk</th>
                                    <th className="px-3.5 py-2.5">Jam Pulang</th>
                                    <th className="px-3.5 py-2.5">PIC</th>
                                    <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {shifts.map((s, idx) => (
                                    <tr key={s.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3.5 py-2.5 font-mono text-slate-400">{idx + 1}</td>
                                        <td className="px-3.5 py-2.5 font-semibold text-slate-900 dark:text-slate-100">
                                            {s.nama}
                                        </td>
                                        <td className="px-3.5 py-2.5">
                                            <Badge variant="neutral">{s.slug}</Badge>
                                        </td>
                                        <td className="px-3.5 py-2.5 font-mono">{s.jam_masuk}</td>
                                        <td className="px-3.5 py-2.5 font-mono">{s.jam_pulang}</td>
                                        <td className="px-3.5 py-2.5 text-slate-500">{s.pic || '—'}</td>
                                        <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                            <div className="inline-flex gap-1">
                                                <Button size="sm" variant="secondary" onClick={() => openEdit(s)}>
                                                    Edit
                                                </Button>
                                                <Button
                                                    size="sm"
                                                    variant="ghost"
                                                    onClick={() => setDeleteTarget(s)}
                                                    className="text-rose-600 hover:bg-rose-50 dark:text-rose-400"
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
            </PageCard>

            <Modal
                open={showModal}
                onClose={() => !form.processing && setShowModal(false)}
                title={form.data.id ? 'Edit Jadwal Shift' : 'Tambah Jadwal Shift'}
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowModal(false)} disabled={form.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-shift" variant="primary" loading={form.processing}>
                            Simpan Shift
                        </Button>
                    </>
                }
            >
                <form id="form-shift" onSubmit={submit} className="space-y-3">
                    <FormField label="Nama Shift *" error={form.errors.nama}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.data.nama}
                            onChange={(e) => form.setData('nama', e.target.value)}
                            placeholder="Mis. Pagi"
                            required
                        />
                    </FormField>
                    <FormField label="Slug / Kode *" error={form.errors.slug}>
                        <input
                            type="text"
                            className={`${riltInputClass} font-mono`}
                            value={form.data.slug}
                            onChange={(e) => form.setData('slug', e.target.value)}
                            placeholder="Mis. P"
                            required
                        />
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Jam Masuk *" error={form.errors.jam_masuk}>
                            <input
                                type="time"
                                className={riltInputClass}
                                value={form.data.jam_masuk}
                                onChange={(e) => form.setData('jam_masuk', e.target.value)}
                                required
                            />
                        </FormField>
                        <FormField label="Jam Pulang *" error={form.errors.jam_pulang}>
                            <input
                                type="time"
                                className={riltInputClass}
                                value={form.data.jam_pulang}
                                onChange={(e) => form.setData('jam_pulang', e.target.value)}
                                required
                            />
                        </FormField>
                    </div>
                </form>
            </Modal>

            <Modal
                open={showImport}
                onClose={() => !importing && setShowImport(false)}
                title="Import Jadwal Shift (.xlsx)"
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowImport(false)} disabled={importing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-import-shift" variant="primary" loading={importing}>
                            Import
                        </Button>
                    </>
                }
            >
                <form id="form-import-shift" onSubmit={handleImport} className="space-y-3">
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
                title="Hapus Jadwal Shift?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Jadwal shift <strong>{deleteTarget.nama}</strong> ({deleteTarget.jam_masuk} -{' '}
                            {deleteTarget.jam_pulang}) akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
