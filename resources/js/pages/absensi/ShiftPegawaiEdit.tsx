import { Head, Link, router, useForm } from '@inertiajs/react';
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

interface ShiftMaster {
    id: number;
    nama: string;
    slug: string;
    jam_masuk: string;
    jam_pulang: string;
}

interface RecordRow {
    id: number;
    shift_id: number;
    tanggal: string;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    absensi_masuk: string | null;
    absensi_pulang: string | null;
    jarak_masuk: number | null;
    jarak_pulang: number | null;
    foto_absensi_masuk: string | null;
    foto_absensi_pulang: string | null;
    telat: number | null;
    pulang_cepat: number | null;
    status_absen: string | null;
}

interface Props {
    pegawai: { id: number; name: string; email: string };
    bulan: string;
    records: RecordRow[];
    shifts: ShiftMaster[];
    users: { id: number; name: string }[];
}

function formatDuration(seconds: number | null): string {
    if (seconds === null || seconds === undefined) return '—';
    const abs = Math.abs(seconds);
    if (abs === 0) return '0 mnt';
    const h = Math.floor(abs / 3600);
    const m = Math.floor((abs % 3600) / 60);
    if (h > 0) return `${h}j ${m}m`;
    if (m > 0) return `${m}m`;
    return `${abs}d`;
}

export default function ShiftPegawaiEdit({ pegawai, bulan, records, shifts, users }: Props) {
    const [editTarget, setEditTarget] = useState<RecordRow | null>(null);
    const [editShiftId, setEditShiftId] = useState<number>(shifts[0]?.id ?? 0);
    const [editTanggal, setEditTanggal] = useState('');
    const [editBusy, setEditBusy] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<RecordRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);

    const bulkForm = useForm({
        user_id: pegawai.id,
        shift_id: shifts[0]?.id ?? 0,
        tgl_awal: `${bulan}-01`,
        tgl_akhir: `${bulan}-01`,
    });

    const switchParams = (nextUserId: number, nextBulan: string) => {
        router.get(
            '/rilt/shift-pegawai-edit',
            { kode: nextUserId, bulan: nextBulan },
            { preserveState: false },
        );
    };

    const submitBulk = (e: React.FormEvent) => {
        e.preventDefault();
        bulkForm.post('/rilt/shift-pegawai-edit/bulk', {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Jadwal shift rentang tanggal berhasil disimpan.'),
            onError: () => showRiltToast('error', 'Periksa kembali rentang tanggal dan shift.'),
        });
    };

    const openEditRow = (row: RecordRow) => {
        setEditTarget(row);
        setEditShiftId(row.shift_id);
        setEditTanggal(row.tanggal);
    };

    const submitEditRow = (e: React.FormEvent) => {
        e.preventDefault();
        if (!editTarget) return;
        setEditBusy(true);
        router.post(
            '/rilt/shift-pegawai',
            {
                id: editTarget.id,
                user_id: pegawai.id,
                tanggal: editTanggal,
                shift_id: editShiftId,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setEditTarget(null);
                    showRiltToast('success', 'Jadwal shift berhasil diperbarui.');
                },
                onError: () => showRiltToast('error', 'Gagal memperbarui jadwal shift.'),
                onFinish: () => setEditBusy(false),
            },
        );
    };

    const handleReset = (id: number, type: 'masuk' | 'pulang') => {
        router.post(
            `/rilt/shift-pegawai-edit/${id}/reset-${type}`,
            {},
            {
                preserveScroll: true,
                onSuccess: () =>
                    showRiltToast(
                        'success',
                        type === 'masuk' ? 'Absensi masuk berhasil direset.' : 'Absensi pulang berhasil direset.',
                    ),
                onError: () => showRiltToast('error', 'Gagal mereset absensi.'),
            },
        );
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/shift-pegawai-edit/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Jadwal shift berhasil dihapus.');
                setDeleteTarget(null);
            },
            onError: () => showRiltToast('error', 'Jadwal tidak dapat dihapus.'),
            onFinish: () => setDeleteBusy(false),
        });
    };

    return (
        <AppLayout
            title={`Jadwal Pegawai: ${pegawai.name}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Absensi Pegawai', href: `/rilt/shift-pegawai?bulan=${encodeURIComponent(bulan)}` },
                { label: pegawai.name },
            ]}
        >
            <Head title={`Jadwal Pegawai: ${pegawai.name}`} />

            <div className="space-y-4">
                <PageCard
                    title={`Detail & Edit Jadwal: ${pegawai.name}`}
                    subtitle={pegawai.email}
                    actions={
                        <div className="flex flex-wrap gap-1.5">
                            <a
                                href={`/rilt/print-laporan-absensi?user=${pegawai.id}&bulan=${encodeURIComponent(bulan)}`}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Cetak PDF
                            </a>
                            <Link
                                href={`/rilt/shift-pegawai?bulan=${encodeURIComponent(bulan)}`}
                                className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Kembali
                            </Link>
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="Pilih Pegawai">
                            <select
                                className={riltInputClass}
                                value={pegawai.id}
                                onChange={(e) => switchParams(Number(e.target.value), bulan)}
                            >
                                {users.map((u) => (
                                    <option key={u.id} value={u.id}>
                                        {u.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Bulan">
                            <input
                                type="month"
                                className={riltInputClass}
                                value={bulan}
                                onChange={(e) => switchParams(pegawai.id, e.target.value)}
                            />
                        </FormField>
                    </div>
                </PageCard>

                {/* Bulk Shift Form */}
                <PageCard title="Tambah / Ubah Jadwal Rentang Tanggal">
                    <form onSubmit={submitBulk} className="grid grid-cols-1 gap-3 sm:grid-cols-4 sm:items-end">
                        <FormField label="Shift *" error={bulkForm.errors.shift_id}>
                            <select
                                className={riltInputClass}
                                value={bulkForm.data.shift_id}
                                onChange={(e) => bulkForm.setData('shift_id', Number(e.target.value))}
                            >
                                {shifts.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.nama} ({s.jam_masuk} - {s.jam_pulang})
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Tanggal Awal *" error={bulkForm.errors.tgl_awal}>
                            <input
                                type="date"
                                className={riltInputClass}
                                value={bulkForm.data.tgl_awal}
                                onChange={(e) => bulkForm.setData('tgl_awal', e.target.value)}
                                required
                            />
                        </FormField>
                        <FormField label="Tanggal Akhir *" error={bulkForm.errors.tgl_akhir}>
                            <input
                                type="date"
                                className={riltInputClass}
                                value={bulkForm.data.tgl_akhir}
                                onChange={(e) => bulkForm.setData('tgl_akhir', e.target.value)}
                                required
                            />
                        </FormField>
                        <Button type="submit" variant="primary" loading={bulkForm.processing}>
                            Terapkan Jadwal
                        </Button>
                    </form>
                </PageCard>

                <PageCard title={`Daftar Jadwal & Absensi (${records.length})`} noPadding>
                    {records.length === 0 ? (
                        <EmptyState
                            title="Belum ada jadwal bulan ini"
                            description="Gunakan form rentang tanggal di atas untuk menambahkan jadwal pegawai."
                        />
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3 py-2.5">Tanggal / Shift</th>
                                        <th className="px-3 py-2.5">Masuk (Jarak / Telat)</th>
                                        <th className="px-3 py-2.5 text-center">Foto Masuk</th>
                                        <th className="px-3 py-2.5">Pulang (Jarak / Cepat)</th>
                                        <th className="px-3 py-2.5 text-center">Foto Pulang</th>
                                        <th className="px-3 py-2.5">Status</th>
                                        <th className="px-3 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {records.map((r) => (
                                        <tr key={r.id}>
                                            <td className="px-3 py-2.5">
                                                <div className="font-mono font-semibold">{r.tanggal}</div>
                                                <div className="text-[11px] text-slate-500">
                                                    {r.nama_shift} ({r.jam_masuk}-{r.jam_pulang})
                                                </div>
                                            </td>
                                            <td className="px-3 py-2.5 text-[11px]">
                                                <div className="font-mono">{r.absensi_masuk || '—'}</div>
                                                {r.absensi_masuk && (
                                                    <div className="text-slate-500">
                                                        {r.jarak_masuk !== null ? `${Math.round(r.jarak_masuk)} m` : '—'}
                                                        {(r.telat ?? 0) > 0 && (
                                                            <span className="ml-1 text-amber-600">
                                                                (Telat {formatDuration(r.telat)})
                                                            </span>
                                                        )}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-3 py-2.5 text-center">
                                                {r.foto_absensi_masuk ? (
                                                    <a href={r.foto_absensi_masuk} target="_blank" rel="noreferrer">
                                                        <img
                                                            src={r.foto_absensi_masuk}
                                                            alt="Masuk"
                                                            className="mx-auto h-9 w-9 rounded object-cover"
                                                        />
                                                    </a>
                                                ) : (
                                                    '—'
                                                )}
                                            </td>
                                            <td className="px-3 py-2.5 text-[11px]">
                                                <div className="font-mono">{r.absensi_pulang || '—'}</div>
                                                {r.absensi_pulang && (
                                                    <div className="text-slate-500">
                                                        {r.jarak_pulang !== null ? `${Math.round(r.jarak_pulang)} m` : '—'}
                                                        {(r.pulang_cepat ?? 0) < 0 && (
                                                            <span className="ml-1 text-amber-600">
                                                                (Cepat {formatDuration(r.pulang_cepat)})
                                                            </span>
                                                        )}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-3 py-2.5 text-center">
                                                {r.foto_absensi_pulang ? (
                                                    <a href={r.foto_absensi_pulang} target="_blank" rel="noreferrer">
                                                        <img
                                                            src={r.foto_absensi_pulang}
                                                            alt="Pulang"
                                                            className="mx-auto h-9 w-9 rounded object-cover"
                                                        />
                                                    </a>
                                                ) : (
                                                    '—'
                                                )}
                                            </td>
                                            <td className="px-3 py-2.5">
                                                <Badge
                                                    variant={
                                                        r.status_absen === 'Pulang'
                                                            ? 'success'
                                                            : r.status_absen === 'Masuk'
                                                              ? 'warning'
                                                              : 'neutral'
                                                    }
                                                >
                                                    {r.status_absen || 'Terjadwal'}
                                                </Badge>
                                            </td>
                                            <td className="px-3 py-2.5 text-right whitespace-nowrap">
                                                <div className="inline-flex gap-1">
                                                    <Button size="sm" variant="secondary" onClick={() => openEditRow(r)}>
                                                        Edit
                                                    </Button>
                                                    {r.absensi_masuk && !r.absensi_pulang && (
                                                        <Button
                                                            size="sm"
                                                            variant="outline"
                                                            onClick={() => handleReset(r.id, 'masuk')}
                                                        >
                                                            Reset Masuk
                                                        </Button>
                                                    )}
                                                    {r.absensi_pulang && (
                                                        <Button
                                                            size="sm"
                                                            variant="outline"
                                                            onClick={() => handleReset(r.id, 'pulang')}
                                                        >
                                                            Reset Pulang
                                                        </Button>
                                                    )}
                                                    {!r.absensi_masuk && (
                                                        <Button
                                                            size="sm"
                                                            variant="ghost"
                                                            onClick={() => setDeleteTarget(r)}
                                                            className="text-rose-600 hover:bg-rose-50"
                                                        >
                                                            Hapus
                                                        </Button>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </PageCard>
            </div>

            <Modal
                open={Boolean(editTarget)}
                onClose={() => !editBusy && setEditTarget(null)}
                title="Edit Jadwal Shift"
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setEditTarget(null)} disabled={editBusy}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-edit-shift-row" variant="primary" loading={editBusy}>
                            Simpan
                        </Button>
                    </>
                }
            >
                <form id="form-edit-shift-row" onSubmit={submitEditRow} className="space-y-3">
                    <FormField label="Tanggal *">
                        <input
                            type="date"
                            className={riltInputClass}
                            value={editTanggal}
                            onChange={(e) => setEditTanggal(e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Shift *">
                        <select
                            className={riltInputClass}
                            value={editShiftId}
                            onChange={(e) => setEditShiftId(Number(e.target.value))}
                        >
                            {shifts.map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.nama} ({s.jam_masuk} - {s.jam_pulang})
                                </option>
                            ))}
                        </select>
                    </FormField>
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
                            Jadwal tanggal <strong className="font-mono">{deleteTarget.tanggal}</strong> ({deleteTarget.nama_shift}) akan dihapus.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
