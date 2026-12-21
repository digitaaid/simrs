import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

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

export default function DashboardTanggalIndex({ filters, antrians, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [waktu, setWaktu] = useState(filters.waktu);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/antrian/dashboardtanggal',
            { tanggal, waktu },
            { preserveState: true, preserveScroll: true, replace: true },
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
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal
                        <input
                            type="date"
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
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Tampilkan Dashboard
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
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 1</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 2</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 3</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 4</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 5</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Avg Task 6</th>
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
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task1 ?? 0} dtk
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task2 ?? 0} dtk
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task3 ?? 0} dtk
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task4 ?? 0} dtk
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task5 ?? 0} dtk
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.avg_waktu_task6 ?? 0} dtk
                                    </td>
                                </tr>
                            ))}
                            {antrians.length === 0 && (
                                <tr>
                                    <td colSpan={8} className="p-8 text-center text-slate-500">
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
