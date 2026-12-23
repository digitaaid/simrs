import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { DateInput } from '@/components/ui/DateInput';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type DashboardItem = {
    kdppk?: string;
    nmppk?: string;
    kodepoli?: string;
    namapoli?: string;
    jumlah_antrean?: number;
    waktu_task1?: number;
    waktu_task2?: number;
    waktu_task3?: number;
    waktu_task4?: number;
    waktu_task5?: number;
    waktu_task6?: number;
    avg_waktu_task1?: number;
    avg_waktu_task2?: number;
    avg_waktu_task3?: number;
    avg_waktu_task4?: number;
    avg_waktu_task5?: number;
    avg_waktu_task6?: number;
    insertdate?: number | string;
};

type Props = {
    filters: { tanggal: string; waktu: string };
    antrians: DashboardItem[];
    errorMsg: string | null;
};

function formatDurationHms(seconds?: number): string {
    const total = Math.max(0, Math.round(Number(seconds ?? 0) || 0));
    const hours = Math.floor(total / 3600);
    const minutes = Math.floor((total % 3600) / 60);
    const secs = total % 60;
    return [hours, minutes, secs].map((unit) => String(unit).padStart(2, '0')).join(':');
}

function getTotalAvgSeconds(row: DashboardItem): number {
    return (
        Number(row.avg_waktu_task1 ?? 0) +
        Number(row.avg_waktu_task2 ?? 0) +
        Number(row.avg_waktu_task3 ?? 0) +
        Number(row.avg_waktu_task4 ?? 0) +
        Number(row.avg_waktu_task5 ?? 0) +
        Number(row.avg_waktu_task6 ?? 0)
    );
}

export default function DashboardTanggalIndex({ filters, antrians, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [waktu, setWaktu] = useState(filters.waktu);
    const [loading, setLoading] = useState(false);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/bpjs/antrian/dashboardtanggal',
            { tanggal, waktu },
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
                    const rows = (page.props.antrians as DashboardItem[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Dashboard tanggal berhasil dimuat (${rows.length} poliklinik).`
                            : 'Proses selesai, tidak ada data dashboard pada tanggal ini.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memuat dashboard tanggal dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="Dashboard Tanggal Antrian BPJS"
            subtitle="Monitoring capaian waktu tunggu dan layanan per tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Dashboard Tanggal' },
            ]}
        >
            <Head title="Dashboard Tanggal Antrian BPJS" />

            <PageCard title="Dashboard Waktu Antrian Per Tanggal" subtitle="Pilih tanggal dan sumber waktu (RS / Server BPJS)">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="dashboard-tanggal">Tanggal</label>
                        <DateInput
                            id="dashboard-tanggal"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal..."
                        />
                    </div>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Sumber Waktu
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={waktu}
                            onChange={(e) => setWaktu(e.target.value)}
                        >
                            <option value="rs">Waktu RS (rs)</option>
                            <option value="server">Waktu Server BPJS (server)</option>
                        </select>
                    </label>

                    <div className="flex items-end">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Memuat…' : 'Tampilkan Dashboard'}
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poliklinik</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Jml Antrean</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 1</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Tunggu Pendaftaran</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 2</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Pelayanan Pendaftaran</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 3</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Tunggu Poliklinik</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 4</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Pelayanan Poliklinik</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 5</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Tunggu Farmasi</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Task 6</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Pelayanan Farmasi</div>
                                </th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                    <div>Avg Total</div>
                                    <div className="text-[10px] font-normal text-slate-500 dark:text-slate-400">Waktu Total Pelayanan</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {antrians.map((row, idx) => (
                                <tr key={`${row.kodepoli}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                        {row.namapoli} ({row.kodepoli})
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-bold dark:border-slate-800">
                                        {row.jumlah_antrean ?? 0}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task1)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task2)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task3)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task4)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task5)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono dark:border-slate-800">
                                        {formatDurationHms(row.avg_waktu_task6)}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-mono font-bold dark:border-slate-800">
                                        {formatDurationHms(getTotalAvgSeconds(row))}
                                    </td>
                                </tr>
                            ))}
                            {antrians.length === 0 && (
                                <tr>
                                    <td colSpan={9} className="p-8 text-center text-slate-500">
                                        Belum ada data dashboard. Pilih tanggal lalu klik Tampilkan Dashboard.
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
