import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function toDateTimeLocalValue(dmyHms?: string | null): string {
    if (!dmyHms) return '';
    const match = dmyHms.match(/^(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}:\d{2})(?::(\d{2}))?/);
    if (!match) return '';
    return `${match[3]}-${match[2]}-${match[1]}T${match[4]}${match[5] ? `:${match[5]}` : ''}`;
}

type TaskRow = {
    taskid?: number | string;
    taskname?: string;
    wakturs?: string;
    waktu?: string;
    kodebooking?: string;
};

type AntrianInfo = {
    kodebooking: string;
    nama: string;
    norm: string;
    namapoli: string;
    namadokter: string;
    jenispasien: string;
    taskid_lokal: number | string | null;
    lokal: Record<number, string | null>;
};

type Props = {
    kodebooking: string;
    taskid: TaskRow[];
    antrianInfo: AntrianInfo | null;
    taskLabels: Record<number, string>;
    errorMsg: string | null;
};

export default function ListTaskidIndex({ kodebooking, taskid, antrianInfo, taskLabels, errorMsg }: Props) {
    const [kode, setKode] = useState(kodebooking);
    const [loading, setLoading] = useState(false);
    const [sendingTask, setSendingTask] = useState<number | null>(null);
    const [modalOpen, setModalOpen] = useState(false);
    const [manualTaskId, setManualTaskId] = useState('1');
    const [manualWaktu, setManualWaktu] = useState('');
    const [manualJenisResep, setManualJenisResep] = useState('');
    const [manualError, setManualError] = useState<string | null>(null);
    const [manualSubmitting, setManualSubmitting] = useState(false);

    const sentTaskIds = new Set(taskid.map((t) => Number(t.taskid)));

    const openKirimModal = (taskIdNum?: number) => {
        setManualError(null);
        const targetId = taskIdNum ?? 1;
        setManualTaskId(String(targetId));
        setManualWaktu(toDateTimeLocalValue(antrianInfo?.lokal[targetId] ?? null));
        setManualJenisResep('');
        setModalOpen(true);
    };

    const kirimTask = async (taskIdNum: number, waktu?: string, jenisresep?: string): Promise<boolean> => {
        const targetKode = kodebooking.trim() || kode.trim();
        if (!targetKode) {
            showRiltToast('error', 'Kode booking wajib diisi terlebih dahulu.');
            return false;
        }

        setSendingTask(taskIdNum);
        try {
            const response = await fetch('/bpjs/antrian/listtaskid/kirim', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    kodebooking: targetKode,
                    taskid: taskIdNum,
                    ...(waktu ? { waktu } : {}),
                    ...(taskIdNum === 5 && jenisresep ? { jenisresep } : {}),
                }),
            });
            const data = (await response.json()) as {
                ok?: boolean;
                message?: string;
                errors?: Record<string, string[]>;
            };
            if (!response.ok || !data.ok) {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : undefined;
                const msg = firstErr ?? data.message ?? `Gagal mengirim Task ID ${taskIdNum} ke BPJS.`;
                showRiltToast('error', msg);
                setManualError(msg);
                return false;
            }

            showRiltToast('success', data.message ?? `Task ID ${taskIdNum} berhasil dikirim ke BPJS.`);
            router.reload({ only: ['taskid', 'antrianInfo', 'errorMsg'] });
            return true;
        } catch {
            const msg = 'Terjadi kesalahan jaringan saat menghubungi server.';
            showRiltToast('error', msg);
            setManualError(msg);
            return false;
        } finally {
            setSendingTask(null);
        }
    };

    const submitManual = async (e: FormEvent) => {
        e.preventDefault();
        setManualError(null);
        setManualSubmitting(true);
        const ok = await kirimTask(Number(manualTaskId), manualWaktu || undefined, manualJenisResep || undefined);
        setManualSubmitting(false);
        if (ok) {
            setModalOpen(false);
        }
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/bpjs/antrian/listtaskid',
            { kodebooking: kode.trim() },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onSuccess: (page) => {
                    const nextError = (page.props.errorMsg as string | null | undefined) ?? null;
                    if (nextError) {
                        showRiltToast('error', nextError);
                        return;
                    }
                    const rows = (page.props.taskid as TaskRow[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Data Task ID berhasil dimuat (${rows.length} task).`
                            : 'Proses selesai, tidak ada data Task ID ditemukan.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memuat data Task ID dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="List Task ID Antrian BPJS"
            subtitle="Perbandingan waktu Task ID lokal SIMRS dan server BPJS"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'List Taskid' },
            ]}
        >
            <Head title="List Taskid Antrian BPJS" />

            <PageCard
                title="Cek List Task ID"
                subtitle="Masukkan kode booking untuk memeriksa log Task ID BPJS dan mengirim ulang task yang belum terkirim"
                actions={
                    kodebooking ? (
                        <button type="button" onClick={() => openKirimModal()} className={riltButtonSecondaryClass}>
                            Kirim Task ID Manual
                        </button>
                    ) : undefined
                }
            >
                <form onSubmit={submit} className="mb-4 flex flex-wrap items-end gap-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Booking
                        <input
                            className={`${riltInputClass} mt-1 w-64`}
                            value={kode}
                            placeholder="Contoh: 20261221A001..."
                            onChange={(e) => setKode(e.target.value)}
                            required
                        />
                    </label>
                    <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                        {loading ? 'Mencari…' : 'Cari Task ID'}
                    </button>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                {antrianInfo && (
                    <div className="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/40">
                        <div className="grid gap-3 text-xs sm:grid-cols-3 lg:grid-cols-6">
                            <div>
                                <div className="text-slate-500">Kodebooking</div>
                                <div className="font-mono font-bold">{antrianInfo.kodebooking}</div>
                            </div>
                            <div>
                                <div className="text-slate-500">Nama Pasien</div>
                                <div className="font-semibold">{antrianInfo.nama}</div>
                            </div>
                            <div>
                                <div className="text-slate-500">No RM</div>
                                <div className="font-mono font-semibold">{antrianInfo.norm}</div>
                            </div>
                            <div>
                                <div className="text-slate-500">Poliklinik</div>
                                <div className="font-semibold">{antrianInfo.namapoli}</div>
                            </div>
                            <div>
                                <div className="text-slate-500">Dokter</div>
                                <div className="font-semibold">{antrianInfo.namadokter}</div>
                            </div>
                            <div>
                                <div className="text-slate-500">Task ID Lokal</div>
                                <div className="font-bold text-teal-700 dark:text-teal-400">
                                    {antrianInfo.taskid_lokal ?? '-'}
                                </div>
                            </div>
                        </div>
                        <div className="mt-3 grid gap-2 border-t border-slate-200 pt-3 text-[11px] dark:border-slate-700 sm:grid-cols-4 lg:grid-cols-7">
                            {[1, 2, 3, 4, 5, 6, 7].map((id) => {
                                const hasLocal = Boolean(antrianInfo.lokal[id]);
                                const alreadySent = sentTaskIds.has(id);
                                return (
                                    <div key={id} className="flex flex-col justify-between rounded bg-white p-2 dark:bg-slate-900">
                                        <div>
                                            <div className="flex items-center justify-between gap-1">
                                                <span className="font-semibold text-slate-600 dark:text-slate-300">Task {id}</span>
                                                {alreadySent && (
                                                    <span className="rounded bg-emerald-100 px-1 py-0.5 text-[9px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                        BPJS
                                                    </span>
                                                )}
                                            </div>
                                            <div className="mt-0.5 font-mono text-[10px] text-slate-500">
                                                {antrianInfo.lokal[id] ?? '—'}
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            disabled={sendingTask === id}
                                            onClick={() => (hasLocal ? void kirimTask(id) : openKirimModal(id))}
                                            className="mt-2 rounded border border-slate-200 px-1.5 py-0.5 text-[10px] font-semibold text-teal-700 transition hover:border-teal-300 hover:bg-teal-50 disabled:opacity-50 dark:border-slate-700 dark:text-teal-400 dark:hover:bg-teal-950/40"
                                        >
                                            {sendingTask === id
                                                ? 'Mengirim…'
                                                : alreadySent
                                                  ? 'Kirim Ulang'
                                                  : hasLocal
                                                    ? 'Kirim ke BPJS'
                                                    : 'Input & Kirim'}
                                        </button>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[600px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Task ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Task</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu RS</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu Server BPJS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {taskid.map((t, idx) => (
                                <tr key={`${t.taskid}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-bold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {t.taskid}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {t.taskname ?? taskLabels[Number(t.taskid)] ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {t.wakturs ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {t.waktu ?? '-'}
                                    </td>
                                </tr>
                            ))}
                            {taskid.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="p-8 text-center text-slate-500">
                                        {kodebooking ? 'Tidak ada data Task ID dari BPJS.' : 'Masukkan kode booking untuk melihat Task ID.'}
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {modalOpen && (
                <div
                    className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="kirim-taskid-modal-title"
                >
                    <div className="w-full max-w-md rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <div>
                                <h3 id="kirim-taskid-modal-title" className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    Kirim / Kirim Ulang Task ID
                                </h3>
                                <p className="font-mono text-xs text-slate-500 dark:text-slate-400">
                                    Kodebooking: {kodebooking || kode}
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setModalOpen(false)}
                                className="rounded-md px-2 py-1 text-xs text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800"
                            >
                                Tutup
                            </button>
                        </div>

                        <form onSubmit={submitManual} className="space-y-4 p-4">
                            <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                                Pastikan pengiriman Task ID berurutan (Pasien Baru: 1→2→3→4→5, Pasien Lama: 3→4→5, obat: 6→7) dan timestamp task lebih kecil selalu mendahului task lebih besar.
                            </div>

                            {manualError && (
                                <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                    {manualError}
                                </div>
                            )}

                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Task ID
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={manualTaskId}
                                    onChange={(e) => {
                                        const nextId = e.target.value;
                                        setManualTaskId(nextId);
                                        setManualWaktu(toDateTimeLocalValue(antrianInfo?.lokal[Number(nextId)] ?? null));
                                    }}
                                >
                                    {[1, 2, 3, 4, 5, 6, 7, 99].map((id) => (
                                        <option key={id} value={String(id)}>
                                            {id} — {taskLabels[id] ?? ''}
                                        </option>
                                    ))}
                                </select>
                            </label>

                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Waktu (WIB)
                                <input
                                    type="datetime-local"
                                    step="1"
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={manualWaktu}
                                    onChange={(e) => setManualWaktu(e.target.value)}
                                    required
                                />
                            </label>

                            {manualTaskId === '5' && (
                                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Jenis Resep (Opsional)
                                    <select
                                        className={`${riltInputClass} mt-1 font-normal`}
                                        value={manualJenisResep}
                                        onChange={(e) => setManualJenisResep(e.target.value)}
                                    >
                                        <option value="">— Kosongkan jika belum pakai antrean farmasi —</option>
                                        <option value="Tidak ada">Tidak ada</option>
                                        <option value="Non racikan">Non racikan</option>
                                        <option value="Racikan">Racikan</option>
                                    </select>
                                </label>
                            )}

                            <div className="flex items-center justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                                <button type="button" onClick={() => setModalOpen(false)} className={riltButtonSecondaryClass}>
                                    Batal
                                </button>
                                <button type="submit" disabled={manualSubmitting} className={riltButtonPrimaryClass}>
                                    {manualSubmitting ? 'Mengirim…' : 'Kirim ke BPJS'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
