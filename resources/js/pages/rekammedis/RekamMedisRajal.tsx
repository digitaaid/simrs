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

interface RajalRow {
    id: number;
    kodebooking: string;
    nomorantrean: string;
    tanggalperiksa: string;
    norm: string;
    nama: string;
    jenispasien: string;
    unit: string | null;
    dokter: string | null;
    taskid: number;
    sync_antrian: boolean;
    asesmen_perawat: string | null;
    asesmen_dokter: string | null;
    taskid1: string;
    taskid2: string;
    taskid3: string;
    taskid4: string;
    taskid5: string;
    taskid6: string;
    taskid7: string;
    keterangan: string;
}

interface Props {
    rows: {
        data: RajalRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        tanggalperiksa: string;
        search: string;
        jenispasien: string;
        sync: string;
        taskid: string;
    };
}

export default function RekamMedisRajal({ rows, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [taskModal, setTaskModal] = useState<RajalRow | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/rekam-medis/rajal',
            {
                tanggalperiksa: merged.tanggalperiksa || undefined,
                search: merged.search || undefined,
                jenispasien: merged.jenispasien || undefined,
                sync: merged.sync || undefined,
                taskid: merged.taskid || undefined,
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

    const handleSync = (kodebooking: string) => {
        router.post(`/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/sync`, {}, { preserveScroll: true });
    };

    const handleSaveTask = (e: React.FormEvent) => {
        e.preventDefault();
        if (!taskModal) return;
        setBusy(true);
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(taskModal.kodebooking)}/taskid`,
            {
                taskid: taskModal.taskid,
                taskid1: taskModal.taskid1 || null,
                taskid2: taskModal.taskid2 || null,
                taskid3: taskModal.taskid3 || null,
                taskid4: taskModal.taskid4 || null,
                taskid5: taskModal.taskid5 || null,
                taskid6: taskModal.taskid6 || null,
                taskid7: taskModal.taskid7 || null,
                keterangan: taskModal.keterangan || null,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setTaskModal(null);
                    showRiltToast('TaskId diperbarui.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Rekam Medis Rawat Jalan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis & Casemix' },
                { label: 'Rekam Medis Rawat Jalan' },
            ]}
        >
            <Head title="Rekam Medis Rawat Jalan" />
            <PageCard title={`Rekam Medis Rawat Jalan (${rows.total})`}>
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-5">
                    <input
                        type="date"
                        value={filters.tanggalperiksa}
                        onChange={(e) => visit({ tanggalperiksa: e.target.value })}
                        className={riltInputClass}
                    />
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari kodebooking, No RM, nama..."
                        className={riltInputClass}
                    />
                    <select
                        value={filters.jenispasien}
                        onChange={(e) => visit({ jenispasien: e.target.value })}
                        className={riltInputClass}
                    >
                        <option value="">Semua Pasien</option>
                        <option value="JKN">JKN</option>
                        <option value="NON-JKN">NON-JKN</option>
                    </select>
                    <select
                        value={filters.sync}
                        onChange={(e) => visit({ sync: e.target.value })}
                        className={riltInputClass}
                    >
                        <option value="">Semua Sync</option>
                        <option value="synced">Sudah Sync BPJS</option>
                        <option value="unsynced">Belum Sync</option>
                    </select>
                    <select
                        value={filters.taskid}
                        onChange={(e) => visit({ taskid: e.target.value })}
                        className={riltInputClass}
                    >
                        <option value="">Semua TaskId</option>
                        <option value="proses">Sedang Proses (1-6)</option>
                        <option value="7">Selesai (TaskId 7)</option>
                    </select>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Antrian / Tgl</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Poli / Dokter</th>
                                <th className="p-2">TaskId / Sync</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="p-6 text-center text-slate-500">
                                        Tidak ada data antrian rawat jalan.
                                    </td>
                                </tr>
                            ) : (
                                rows.data.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 text-xs">
                                            <div className="font-mono font-semibold">{row.nomorantrean}</div>
                                            <div className="font-mono text-slate-500">{row.kodebooking}</div>
                                        </td>
                                        <td className="p-2">
                                            <div className="font-medium">{row.nama}</div>
                                            <div className="text-xs text-slate-500">
                                                RM: {row.norm} • {row.jenispasien}
                                            </div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>{row.unit || '—'}</div>
                                            <div className="text-slate-500">{row.dokter || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <span className="mr-1 rounded bg-slate-100 px-1.5 py-0.5 font-mono">
                                                Task {row.taskid}
                                            </span>
                                            <span
                                                className={`rounded px-1.5 py-0.5 ${
                                                    row.sync_antrian
                                                        ? 'bg-emerald-100 text-emerald-700'
                                                        : 'bg-amber-100 text-amber-700'
                                                }`}
                                            >
                                                {row.sync_antrian ? 'Synced' : 'Belum Sync'}
                                            </span>
                                        </td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => setTaskModal(row)}
                                                    className="rounded border border-slate-200 px-2 py-1 text-xs hover:bg-slate-50"
                                                >
                                                    TaskId
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => handleSync(row.kodebooking)}
                                                    className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700 hover:bg-emerald-50"
                                                >
                                                    Sync
                                                </button>
                                                <Link
                                                    href={`/rilt/rekam-medis/rajal/edit/${encodeURIComponent(row.kodebooking)}`}
                                                    className="rounded border border-blue-200 px-2 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                >
                                                    Detail
                                                </Link>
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
                open={taskModal !== null}
                onClose={() => setTaskModal(null)}
                title={`Edit TaskId: ${taskModal?.kodebooking ?? ''}`}
            >
                {taskModal && (
                    <form onSubmit={handleSaveTask} className="space-y-3">
                        <FormField label="Status TaskId">
                            <select
                                className={riltInputClass}
                                value={taskModal.taskid}
                                onChange={(e) => setTaskModal({ ...taskModal, taskid: Number(e.target.value) })}
                            >
                                {[0, 1, 2, 3, 4, 5, 6, 7, 99].map((n) => (
                                    <option key={n} value={n}>
                                        TaskId {n}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <div className="grid grid-cols-2 gap-2">
                            {([1, 2, 3, 4, 5, 6, 7] as const).map((n) => {
                                const key = `taskid${n}` as keyof RajalRow;
                                return (
                                    <FormField key={n} label={`Waktu TaskId ${n}`}>
                                        <input
                                            type="datetime-local"
                                            className={riltInputClass}
                                            value={(taskModal[key] as string) || ''}
                                            onChange={(e) => setTaskModal({ ...taskModal, [key]: e.target.value })}
                                        />
                                    </FormField>
                                );
                            })}
                        </div>
                        <FormField label="Keterangan">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={taskModal.keterangan}
                                onChange={(e) => setTaskModal({ ...taskModal, keterangan: e.target.value })}
                            />
                        </FormField>
                        <div className="flex justify-end gap-2 border-t pt-3">
                            <button
                                type="button"
                                onClick={() => setTaskModal(null)}
                                className={riltButtonSecondaryClass}
                            >
                                Batal
                            </button>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                {busy ? 'Menyimpan...' : 'Simpan TaskId'}
                            </button>
                        </div>
                    </form>
                )}
            </Modal>
        </AppLayout>
    );
}
