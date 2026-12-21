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

interface ShiftMaster {
    id: number;
    nama: string;
    slug: string;
    jam_masuk: string;
    jam_pulang: string;
}

interface CellShift {
    id: number;
    shift_id: number;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    status_absen: string | null;
}

interface Props {
    bulan: string;
    search: string;
    tanggals: string[];
    users: { id: number; name: string }[];
    shifts: ShiftMaster[];
    matrix: Record<number, Record<string, CellShift>>;
}

export default function ShiftPegawai({ bulan, search, tanggals, users, shifts, matrix }: Props) {
    const [searchText, setSearchText] = useState(search);
    const [bulanVal, setBulanVal] = useState(bulan);
    const [modalOpen, setModalOpen] = useState(false);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        id: null as number | null,
        user_id: 0,
        user_name: '',
        tanggal: '',
        shift_id: shifts[0]?.id ?? 0,
    });
    const firstRender = useRef(true);

    const visit = (nextBulan: string, nextSearch: string) => {
        router.get(
            '/rilt/shift-pegawai',
            {
                bulan: nextBulan,
                search: nextSearch || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit(bulanVal, searchText), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [searchText]);

    const openCell = (user: { id: number; name: string }, tanggal: string) => {
        const existing = matrix[user.id]?.[tanggal];
        setForm({
            id: existing?.id ?? null,
            user_id: user.id,
            user_name: user.name,
            tanggal,
            shift_id: existing?.shift_id ?? shifts[0]?.id ?? 0,
        });
        setModalOpen(true);
    };

    const handleSave = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/shift-pegawai',
            {
                id: form.id,
                user_id: form.user_id,
                tanggal: form.tanggal,
                shift_id: form.shift_id,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setModalOpen(false);
                    showRiltToast('Jadwal shift pegawai disimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Absensi & Shift Pegawai"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Absensi Pegawai' },
            ]}
        >
            <Head title="Absensi & Shift Pegawai" />
            <PageCard title={`Matriks Jadwal Shift Pegawai (${bulanVal})`}>
                <div className="mb-4 flex flex-wrap items-center gap-3">
                    <input
                        type="month"
                        value={bulanVal}
                        onChange={(e) => {
                            setBulanVal(e.target.value);
                            visit(e.target.value, searchText);
                        }}
                        className={`${riltInputClass} max-w-[180px]`}
                    />
                    <input
                        type="search"
                        value={searchText}
                        onChange={(e) => setSearchText(e.target.value)}
                        placeholder="Cari nama pegawai..."
                        className={`${riltInputClass} max-w-xs`}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full border-collapse text-left text-xs">
                        <thead>
                            <tr className="border-b bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="sticky left-0 z-10 border-r bg-slate-50 p-2 dark:bg-slate-800">
                                    Pegawai
                                </th>
                                {tanggals.map((tgl) => (
                                    <th key={tgl} className="min-w-[54px] border-r p-1.5 text-center">
                                        {tgl.slice(8)}
                                    </th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {users.length === 0 ? (
                                <tr>
                                    <td colSpan={tanggals.length + 1} className="p-6 text-center text-slate-500">
                                        Tidak ada pegawai ditemukan.
                                    </td>
                                </tr>
                            ) : (
                                users.map((u) => (
                                    <tr key={u.id} className="border-b hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <td className="sticky left-0 z-10 border-r bg-white p-2 font-medium whitespace-nowrap dark:bg-slate-900">
                                            <Link
                                                href={`/rilt/shift-pegawai-edit?kode=${u.id}&bulan=${bulanVal}`}
                                                className="text-blue-600 hover:underline"
                                            >
                                                {u.name}
                                            </Link>
                                        </td>
                                        {tanggals.map((tgl) => {
                                            const cell = matrix[u.id]?.[tgl];
                                            return (
                                                <td key={tgl} className="border-r p-1 text-center">
                                                    <button
                                                        type="button"
                                                        onClick={() => openCell(u, tgl)}
                                                        title={
                                                            cell
                                                                ? `${cell.nama_shift} (${cell.jam_masuk}-${cell.jam_pulang})`
                                                                : 'Klik untuk atur shift'
                                                        }
                                                        className={`w-full rounded px-1 py-0.5 text-[11px] font-medium ${
                                                            cell
                                                                ? cell.status_absen === 'Pulang'
                                                                    ? 'bg-emerald-100 text-emerald-700'
                                                                    : cell.status_absen === 'Masuk'
                                                                      ? 'bg-amber-100 text-amber-700'
                                                                      : 'bg-blue-100 text-blue-700'
                                                                : 'text-slate-300 hover:bg-slate-100 hover:text-slate-600'
                                                        }`}
                                                    >
                                                        {cell ? cell.nama_shift.slice(0, 6) : '+'}
                                                    </button>
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal
                open={modalOpen}
                onClose={() => setModalOpen(false)}
                title={`${form.id ? 'Edit' : 'Tambah'} Shift: ${form.user_name} (${form.tanggal})`}
            >
                <form onSubmit={handleSave} className="space-y-4">
                    <FormField label="Pilih Shift">
                        <select
                            className={riltInputClass}
                            value={form.shift_id}
                            onChange={(e) => setForm({ ...form, shift_id: Number(e.target.value) })}
                            required
                        >
                            {shifts.map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.nama} ({s.jam_masuk} - {s.jam_pulang})
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button
                            type="button"
                            onClick={() => setModalOpen(false)}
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
        </AppLayout>
    );
}
