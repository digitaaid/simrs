import { Head, Link, router } from '@inertiajs/react';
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

interface ShiftRecord {
    id: number;
    shift_id: number;
    tanggal: string;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    absensi_masuk: string | null;
    absensi_pulang: string | null;
    telat: number | null;
    pulang_cepat: number | null;
    status_absen: string | null;
}

interface ShiftMaster {
    id: number;
    nama: string;
    slug: string;
    jam_masuk: string;
    jam_pulang: string;
}

interface Props {
    pegawai: { id: number; name: string; email: string };
    bulan: string;
    records: ShiftRecord[];
    shifts: ShiftMaster[];
    users: { id: number; name: string }[];
}

export default function ShiftPegawaiEdit({ pegawai, bulan, records, shifts, users }: Props) {
    const [showBulk, setShowBulk] = useState(false);
    const [busy, setBusy] = useState(false);
    const [bulk, setBulk] = useState({
        shift_id: shifts[0]?.id ?? 0,
        tgl_awal: `${bulan}-01`,
        tgl_akhir: `${bulan}-01`,
    });

    const changeFilter = (nextUserId: number, nextBulan: string) => {
        router.get(
            '/rilt/shift-pegawai-edit',
            { kode: nextUserId, bulan: nextBulan },
            { preserveState: true, preserveScroll: true },
        );
    };

    const handleBulkSave = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/shift-pegawai-edit/bulk',
            {
                user_id: pegawai.id,
                ...bulk,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setShowBulk(false);
                    showRiltToast('Jadwal rentang tanggal berhasil disimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleReset = (id: number, type: 'masuk' | 'pulang') => {
        if (!confirm(`Reset absensi ${type} untuk jadwal ini?`)) return;
        router.post(`/rilt/shift-pegawai-edit/${id}/reset-${type}`, {}, {
            preserveScroll: true,
            onSuccess: () => showRiltToast(`Absensi ${type} direset.`, 'success'),
        });
    };

    const handleDelete = (id: number) => {
        if (!confirm('Hapus jadwal shift ini?')) return;
        router.delete(`/rilt/shift-pegawai-edit/${id}`, { preserveScroll: true });
    };

    return (
        <AppLayout
            title={`Shift Pegawai: ${pegawai.name}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Absensi Pegawai', href: '/rilt/shift-pegawai' },
                { label: pegawai.name },
            ]}
        >
            <Head title={`Shift Pegawai: ${pegawai.name}`} />
            <PageCard
                title={`Jadwal & Riwayat Absensi: ${pegawai.name}`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <Link href="/rilt/shift-pegawai" className={riltButtonSecondaryClass}>
                            Kembali ke Matriks
                        </Link>
                        <button
                            type="button"
                            onClick={() => setShowBulk(true)}
                            className={riltButtonPrimaryClass}
                        >
                            + Atur Rentang Tanggal
                        </button>
                    </div>
                }
            >
                <div className="mb-4 flex flex-wrap gap-3">
                    <select
                        value={pegawai.id}
                        onChange={(e) => changeFilter(Number(e.target.value), bulan)}
                        className={`${riltInputClass} max-w-xs`}
                    >
                        {users.map((u) => (
                            <option key={u.id} value={u.id}>
                                {u.name}
                            </option>
                        ))}
                    </select>
                    <input
                        type="month"
                        value={bulan}
                        onChange={(e) => changeFilter(pegawai.id, e.target.value)}
                        className={`${riltInputClass} max-w-[180px]`}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Tanggal</th>
                                <th className="p-2">Shift</th>
                                <th className="p-2">Absen Masuk</th>
                                <th className="p-2">Absen Pulang</th>
                                <th className="p-2">Status</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {records.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="p-6 text-center text-slate-500">
                                        Belum ada jadwal pada bulan ini.
                                    </td>
                                </tr>
                            ) : (
                                records.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 font-mono text-xs">{row.tanggal}</td>
                                        <td className="p-2">
                                            <div className="font-medium">{row.nama_shift}</div>
                                            <div className="text-xs text-slate-500">
                                                {row.jam_masuk} - {row.jam_pulang}
                                            </div>
                                        </td>
                                        <td className="p-2 font-mono text-xs">{row.absensi_masuk || '—'}</td>
                                        <td className="p-2 font-mono text-xs">{row.absensi_pulang || '—'}</td>
                                        <td className="p-2 text-xs">{row.status_absen || 'Terjadwal'}</td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex flex-wrap gap-1.5">
                                                {row.absensi_masuk && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleReset(row.id, 'masuk')}
                                                        className="rounded border border-amber-200 px-2 py-1 text-xs text-amber-700 hover:bg-amber-50"
                                                    >
                                                        Reset Masuk
                                                    </button>
                                                )}
                                                {row.absensi_pulang && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleReset(row.id, 'pulang')}
                                                        className="rounded border border-amber-200 px-2 py-1 text-xs text-amber-700 hover:bg-amber-50"
                                                    >
                                                        Reset Pulang
                                                    </button>
                                                )}
                                                {!row.absensi_masuk && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDelete(row.id)}
                                                        className="rounded border border-red-200 px-2 py-1 text-xs text-red-600 hover:bg-red-50"
                                                    >
                                                        Hapus
                                                    </button>
                                                )}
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
                open={showBulk}
                onClose={() => setShowBulk(false)}
                title={`Atur Shift Rentang Tanggal: ${pegawai.name}`}
            >
                <form onSubmit={handleBulkSave} className="space-y-3">
                    <FormField label="Shift">
                        <select
                            className={riltInputClass}
                            value={bulk.shift_id}
                            onChange={(e) => setBulk({ ...bulk, shift_id: Number(e.target.value) })}
                            required
                        >
                            {shifts.map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.nama} ({s.jam_masuk} - {s.jam_pulang})
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Tanggal Awal">
                            <input
                                type="date"
                                className={riltInputClass}
                                value={bulk.tgl_awal}
                                onChange={(e) => setBulk({ ...bulk, tgl_awal: e.target.value })}
                                required
                            />
                        </FormField>
                        <FormField label="Tanggal Akhir">
                            <input
                                type="date"
                                className={riltInputClass}
                                value={bulk.tgl_akhir}
                                onChange={(e) => setBulk({ ...bulk, tgl_akhir: e.target.value })}
                                required
                            />
                        </FormField>
                    </div>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button
                            type="button"
                            onClick={() => setShowBulk(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan Jadwal'}
                        </button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
