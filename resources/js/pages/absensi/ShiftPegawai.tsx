import { Head, Link, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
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

interface MatrixCell {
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
    matrix: Record<number, Record<string, MatrixCell>>;
}

export default function ShiftPegawai({
    bulan: initialBulan,
    search: initialSearch,
    tanggals,
    users,
    shifts,
    matrix,
}: Props) {
    const [bulan, setBulan] = useState(initialBulan);
    const [search, setSearch] = useState(initialSearch);
    const [cell, setCell] = useState<{
        id: number | null;
        user_id: number;
        user_name: string;
        tanggal: string;
        shift_id: number;
    } | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (nextBulan: string, nextSearch: string) => {
        router.get(
            '/rilt/shift-pegawai',
            { bulan: nextBulan, search: nextSearch || undefined },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === initialSearch) return;
        const t = setTimeout(() => visit(bulan, search), 320);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const openCell = (user: { id: number; name: string }, tgl: string) => {
        const existing = matrix[user.id]?.[tgl];
        setCell({
            id: existing?.id ?? null,
            user_id: user.id,
            user_name: user.name,
            tanggal: tgl,
            shift_id: existing?.shift_id ?? shifts[0]?.id ?? 0,
        });
    };

    const handleSave = (e: React.FormEvent) => {
        e.preventDefault();
        if (!cell) return;
        setBusy(true);
        router.post(
            '/rilt/shift-pegawai',
            {
                id: cell.id,
                user_id: cell.user_id,
                tanggal: cell.tanggal,
                shift_id: cell.shift_id,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setCell(null);
                    showRiltToast('success', 'Jadwal shift pegawai berhasil disimpan.');
                },
                onError: () => showRiltToast('error', 'Gagal menyimpan jadwal shift pegawai.'),
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Absensi Pegawai"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Absensi Pegawai' },
            ]}
        >
            <Head title="Absensi Pegawai" />

            <PageCard
                title={`Matriks Jadwal Shift Pegawai (${initialBulan})`}
                subtitle="Klik sel tanggal untuk mengatur atau mengubah shift pegawai."
                badge={<Badge variant="brand">{users.length} pegawai</Badge>}
                noPadding
            >
                <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 p-4 dark:border-slate-800">
                    <div className="flex flex-wrap items-center gap-2">
                        <input
                            type="month"
                            value={bulan}
                            onChange={(e) => {
                                setBulan(e.target.value);
                                visit(e.target.value, search);
                            }}
                            className={`${riltInputClass} w-auto`}
                        />
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama pegawai..."
                            className={`${riltInputClass} w-56`}
                        />
                    </div>
                    <div className="flex flex-wrap items-center gap-2 text-[11px]">
                        <Badge variant="success">Pulang</Badge>
                        <Badge variant="warning">Masuk</Badge>
                        <Badge variant="info">Terjadwal</Badge>
                    </div>
                </div>

                {users.length === 0 ? (
                    <EmptyState
                        title="Tidak ada pegawai ditemukan"
                        description="Coba ubah kata kunci pencarian."
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full border-collapse text-left text-[11px]">
                            <thead className="border-b border-slate-200 bg-slate-50 font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="sticky left-0 z-10 min-w-[210px] border-r border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-800">
                                        Pegawai / Aksi
                                    </th>
                                    {tanggals.map((tgl) => (
                                        <th key={tgl} className="min-w-[52px] px-1 py-2 text-center font-mono">
                                            {tgl.slice(8, 10)}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {users.map((u) => (
                                    <tr key={u.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="sticky left-0 z-10 border-r border-slate-200 bg-surface px-3 py-2 dark:border-slate-800">
                                            <div className="font-semibold text-slate-900 dark:text-slate-100">
                                                {u.name}
                                            </div>
                                            <div className="mt-1 flex gap-1.5 text-[10px]">
                                                <Link
                                                    href={`/rilt/shift-pegawai-edit?kode=${u.id}&bulan=${encodeURIComponent(initialBulan)}`}
                                                    className="rounded border border-brand-soft-border bg-brand-soft px-1.5 py-0.5 font-medium text-brand-soft-text hover:opacity-85"
                                                >
                                                    Jadwal
                                                </Link>
                                                <a
                                                    href={`/rilt/print-laporan-absensi?user=${u.id}&bulan=${encodeURIComponent(initialBulan)}`}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="rounded border border-slate-200 px-1.5 py-0.5 font-medium text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300"
                                                >
                                                    Laporan
                                                </a>
                                            </div>
                                        </td>
                                        {tanggals.map((tgl) => {
                                            const item = matrix[u.id]?.[tgl];
                                            const cls = !item
                                                ? 'text-slate-300 hover:bg-slate-100 dark:text-slate-600 dark:hover:bg-slate-800'
                                                : item.status_absen === 'Pulang'
                                                  ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                  : item.status_absen === 'Masuk'
                                                    ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'
                                                    : 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300';
                                            return (
                                                <td key={tgl} className="p-0.5 text-center">
                                                    <button
                                                        type="button"
                                                        onClick={() => openCell(u, tgl)}
                                                        title={
                                                            item
                                                                ? `${item.nama_shift} (${item.jam_masuk}-${item.jam_pulang})${item.status_absen ? ` • ${item.status_absen}` : ''}`
                                                                : `Atur jadwal ${tgl}`
                                                        }
                                                        className={`w-full cursor-pointer rounded px-1 py-1.5 font-mono text-[10px] font-medium transition ${cls}`}
                                                    >
                                                        {item ? item.nama_shift.slice(0, 5) : '+'}
                                                    </button>
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </PageCard>

            <Modal
                open={Boolean(cell)}
                onClose={() => !busy && setCell(null)}
                title={cell ? `Atur Shift: ${cell.user_name}` : 'Atur Shift'}
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setCell(null)} disabled={busy}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-cell-shift" variant="primary" loading={busy}>
                            Simpan
                        </Button>
                    </>
                }
            >
                {cell && (
                    <form id="form-cell-shift" onSubmit={handleSave} className="space-y-3">
                        <div className="text-xs text-slate-500">
                            Tanggal: <strong className="font-mono text-slate-800 dark:text-slate-100">{cell.tanggal}</strong>
                        </div>
                        <FormField label="Pilih Shift *">
                            <select
                                className={riltInputClass}
                                value={cell.shift_id}
                                onChange={(e) => setCell({ ...cell, shift_id: Number(e.target.value) })}
                            >
                                {shifts.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.nama} ({s.jam_masuk} - {s.jam_pulang})
                                    </option>
                                ))}
                            </select>
                        </FormField>
                    </form>
                )}
            </Modal>
        </AppLayout>
    );
}
