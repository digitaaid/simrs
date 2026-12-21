import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
import { FormField, riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface DailyRow {
    tanggal: string;
    total: number;
    selesai: number;
    batal: number;
    proses: number;
    jkn: number;
    non_jkn: number;
}

interface Props {
    summary: {
        total: number;
        selesai: number;
        batal: number;
        proses: number;
        jkn: number;
        non_jkn: number;
    };
    dailyRows: DailyRow[];
    units: { kode: string; nama: string }[];
    filters: {
        bulan: string;
        kodepoli: string;
    };
}

export default function MonitoringRajalIndex({ summary, dailyRows, units, filters }: Props) {
    const [bulan, setBulan] = useState(filters.bulan);
    const [kodepoli, setKodepoli] = useState(filters.kodepoli);

    const applyFilter = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/monitoring-rajal',
            {
                bulan,
                kodepoli: kodepoli || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Monitoring Antrian Bulan"
            subtitle="Rekapitulasi antrian Rawat Jalan per bulan dan poliklinik"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian' },
                { label: 'Monitoring Antrian Bulan' },
            ]}
        >
            <Head title="Monitoring Antrian Bulan" />

            <div className="space-y-4">
                <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                    {[
                        { label: 'Total Antrian', value: summary.total, accent: 'border-l-slate-500' },
                        { label: 'Selesai (Task 5)', value: summary.selesai, accent: 'border-l-emerald-500' },
                        { label: 'Dalam Proses', value: summary.proses, accent: 'border-l-sky-500' },
                        { label: 'Batal (Task 99)', value: summary.batal, accent: 'border-l-rose-500' },
                        { label: 'Pasien JKN', value: summary.jkn, accent: 'border-l-teal-500' },
                        { label: 'Non JKN', value: summary.non_jkn, accent: 'border-l-amber-500' },
                    ].map((card) => (
                        <div
                            key={card.label}
                            className={`rounded-xl border border-slate-200 border-l-4 ${card.accent} bg-white p-3 shadow-xs dark:border-slate-800 dark:bg-slate-900`}
                        >
                            <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                {card.label}
                            </div>
                            <div className="mt-1 text-xl font-bold text-slate-900 dark:text-white">{card.value}</div>
                        </div>
                    ))}
                </div>

                <PageCard title="Filter & Rekap Harian">
                    <form onSubmit={applyFilter} className="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                        <div className="sm:col-span-4">
                            <FormField label="Bulan">
                                <input
                                    type="month"
                                    value={bulan}
                                    onChange={(e) => setBulan(e.target.value)}
                                    className={riltInputClass}
                                />
                            </FormField>
                        </div>
                        <div className="sm:col-span-5">
                            <FormField label="Poliklinik">
                                <select
                                    value={kodepoli}
                                    onChange={(e) => setKodepoli(e.target.value)}
                                    className={riltInputClass}
                                >
                                    <option value="">Semua Poliklinik</option>
                                    {units.map((u) => (
                                        <option key={u.kode} value={u.kode}>
                                            {u.kode} - {u.nama}
                                        </option>
                                    ))}
                                </select>
                            </FormField>
                        </div>
                        <div className="flex items-end gap-2 sm:col-span-3">
                            <button type="submit" className={`${riltButtonPrimaryClass} w-full`}>
                                Tampilkan
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    setKodepoli('');
                                    router.get('/rilt/monitoring-rajal', { bulan }, { replace: true });
                                }}
                                className={riltButtonSecondaryClass}
                            >
                                Reset
                            </button>
                        </div>
                    </form>

                    <ResponsiveTable>
                        <table className="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                            <thead className="bg-slate-50 text-left font-semibold text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="px-3 py-2.5">Tanggal</th>
                                    <th className="px-3 py-2.5 text-right">Total</th>
                                    <th className="px-3 py-2.5 text-right">Selesai</th>
                                    <th className="px-3 py-2.5 text-right">Proses</th>
                                    <th className="px-3 py-2.5 text-right">Batal</th>
                                    <th className="px-3 py-2.5 text-right">JKN</th>
                                    <th className="px-3 py-2.5 text-right">Non JKN</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {dailyRows.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="px-3 py-8 text-center text-slate-500">
                                            Tidak ada data antrian pada bulan ini.
                                        </td>
                                    </tr>
                                ) : (
                                    dailyRows.map((row) => (
                                        <tr key={row.tanggal} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="px-3 py-2 font-medium text-slate-800 dark:text-slate-200">
                                                {row.tanggal}
                                            </td>
                                            <td className="px-3 py-2 text-right font-semibold">{row.total}</td>
                                            <td className="px-3 py-2 text-right text-emerald-600 dark:text-emerald-400">
                                                {row.selesai}
                                            </td>
                                            <td className="px-3 py-2 text-right text-sky-600 dark:text-sky-400">
                                                {row.proses}
                                            </td>
                                            <td className="px-3 py-2 text-right text-rose-600 dark:text-rose-400">
                                                {row.batal}
                                            </td>
                                            <td className="px-3 py-2 text-right">{row.jkn}</td>
                                            <td className="px-3 py-2 text-right">{row.non_jkn}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>
        </AppLayout>
    );
}
