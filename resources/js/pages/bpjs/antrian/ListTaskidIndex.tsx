import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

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

            <PageCard title="Cek List Task ID" subtitle="Masukkan kode booking untuk memeriksa log Task ID BPJS">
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
                            {[1, 2, 3, 4, 5, 6, 7].map((id) => (
                                <div key={id} className="rounded bg-white p-2 dark:bg-slate-900">
                                    <div className="font-semibold text-slate-600 dark:text-slate-300">Task {id}</div>
                                    <div className="mt-0.5 font-mono text-[10px] text-slate-500">
                                        {antrianInfo.lokal[id] ?? '—'}
                                    </div>
                                </div>
                            ))}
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
        </AppLayout>
    );
}
