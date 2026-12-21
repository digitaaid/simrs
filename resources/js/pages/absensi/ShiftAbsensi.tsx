import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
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
    const [showForm, setShowForm] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [form, setForm] = useState({
        id: null as number | null,
        nama: '',
        slug: '',
        jam_masuk: '07:30',
        jam_pulang: '14:30',
    });

    const openCreate = () => {
        setForm({ id: null, nama: '', slug: '', jam_masuk: '07:30', jam_pulang: '14:30' });
        setErrors({});
        setShowForm(true);
    };

    const openEdit = (row: ShiftRow) => {
        setForm({
            id: row.id,
            nama: row.nama,
            slug: row.slug,
            jam_masuk: row.jam_masuk,
            jam_pulang: row.jam_pulang,
        });
        setErrors({});
        setShowForm(true);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/shift-absensi', form, {
            preserveScroll: true,
            onError: (errs) => setErrors(errs),
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Jadwal shift berhasil disimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const handleDelete = (row: ShiftRow) => {
        if (!confirm(`Hapus jadwal shift ${row.nama}?`)) return;
        router.delete(`/rilt/shift-absensi/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Jadwal shift berhasil dihapus.', 'success'),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post(
            '/rilt/shift-absensi/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('Import shift berhasil.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Jadwal Shift Absensi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Jadwal Absensi' },
            ]}
        >
            <Head title="Jadwal Shift Absensi" />
            <PageCard
                title={`Master Jadwal Shift (${shifts.length})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => setShowImport(true)}
                            className={riltButtonSecondaryClass}
                        >
                            Import Excel
                        </button>
                        <a href="/rilt/shift-absensi/export" className={riltButtonSecondaryClass}>
                            Export Excel
                        </a>
                        <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                            + Tambah Shift
                        </button>
                    </div>
                }
            >
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama Shift</th>
                                <th className="p-2">Kode / Slug</th>
                                <th className="p-2">Jam Masuk</th>
                                <th className="p-2">Jam Pulang</th>
                                <th className="p-2">PIC</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {shifts.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="p-6 text-center text-slate-500">
                                        Belum ada data shift.
                                    </td>
                                </tr>
                            ) : (
                                shifts.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 font-medium">{row.nama}</td>
                                        <td className="p-2 font-mono text-xs">{row.slug}</td>
                                        <td className="p-2 font-mono text-xs">{row.jam_masuk}</td>
                                        <td className="p-2 font-mono text-xs">{row.jam_pulang}</td>
                                        <td className="p-2 text-xs text-slate-500">{row.pic || '—'}</td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-2">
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
            </PageCard>

            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? 'Edit Shift' : 'Tambah Shift'}
            >
                <form onSubmit={handleSubmit} className="space-y-3">
                    <FormField label="Nama Shift *" error={errors.nama}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.nama}
                            onChange={(e) => setForm({ ...form, nama: e.target.value })}
                            required
                        />
                    </FormField>
                    <FormField label="Slug / Singkatan *" error={errors.slug}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={form.slug}
                            onChange={(e) => setForm({ ...form, slug: e.target.value })}
                            placeholder="Contoh: P, S, M"
                            required
                        />
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Jam Masuk *" error={errors.jam_masuk}>
                            <input
                                type="time"
                                className={riltInputClass}
                                value={form.jam_masuk}
                                onChange={(e) => setForm({ ...form, jam_masuk: e.target.value })}
                                required
                            />
                        </FormField>
                        <FormField label="Jam Pulang *" error={errors.jam_pulang}>
                            <input
                                type="time"
                                className={riltInputClass}
                                value={form.jam_pulang}
                                onChange={(e) => setForm({ ...form, jam_pulang: e.target.value })}
                                required
                            />
                        </FormField>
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

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Shift Excel (.xlsx)">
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
        </AppLayout>
    );
}
