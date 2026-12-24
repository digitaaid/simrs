import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type DashboardItem = {
    kodepoli?: string;
    namapoli?: string;
    tanggal?: string;
    jumlah_antrean?: number;
    avg_waktu_task1?: number;
    avg_waktu_task2?: number;
    avg_waktu_task3?: number;
    avg_waktu_task4?: number;
    avg_waktu_task5?: number;
    avg_waktu_task6?: number;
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

export default function DashboardBulanIndex({ filters, antrians, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [waktu, setWaktu] = useState(filters.waktu);
    const [loading, setLoading] = useState(false);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/bpjs/antrian/dashboardbulan',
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
                            ? `Dashboard bulanan berhasil dimuat (${rows.length} baris data).`
                            : 'Proses selesai, tidak ada data dashboard pada bulan ini.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memuat dashboard bulanan dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="Dashboard Bulan Antrian BPJS"
            subtitle="Rekapitulasi capaian waktu tunggu dan layanan per bulan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Dashboard Bulan' },
            ]}
        >
            <Head title="Dashboard Bulan Antrian BPJS" />

            <PageCard title="Dashboard Waktu Antrian Per Bulan" subtitle="Pilih bulan, tahun, dan sumber waktu">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Bulan &amp; Tahun
                        <input
                            type="month"
                            className={`${riltInputClass} mt-1`}
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            required
                        />
                    </label>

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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tanggal</th>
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
                                <tr key={`${row.kodepoli}-${row.tanggal}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{row.tanggal ?? '-'}</td>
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
                                    <td colSpan={10} className="p-8 text-center text-slate-500">
                                        Belum ada data dashboard bulanan.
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
