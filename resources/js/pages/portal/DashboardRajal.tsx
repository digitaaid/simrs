import { Head } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    totals: { total: number; jkn: number; non_jkn: number };
    bulanan: { bulan: number; jkn: number; non_jkn: number }[];
    harian: { hari: number; jkn: number; non_jkn: number }[];
    tahun: number;
    bulan: number;
}

const namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

export default function DashboardRajal({ totals, bulanan, harian, tahun, bulan }: Props) {
    return (
        <AppLayout
            title="Dashboard Rawat Jalan"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Antrian' }, { label: 'Dashboard Rawat Jalan' }]}
        >
            <Head title="Dashboard Rawat Jalan" />
            <div className="space-y-4">
                <div className="grid grid-cols-3 gap-3 text-sm">
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Kunjungan</div>
                        <div className="text-2xl font-bold">{totals.total.toLocaleString('id-ID')}</div>
                    </div>
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Pasien JKN</div>
                        <div className="text-2xl font-bold text-emerald-600">{totals.jkn.toLocaleString('id-ID')}</div>
                    </div>
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Pasien NON-JKN</div>
                        <div className="text-2xl font-bold text-blue-600">{totals.non_jkn.toLocaleString('id-ID')}</div>
                    </div>
                </div>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Rekap Bulanan Tahun ${tahun}`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b"><th className="p-2">Bulan</th><th className="p-2 text-right">JKN</th><th className="p-2 text-right">NON-JKN</th><th className="p-2 text-right">Total</th></tr>
                                </thead>
                                <tbody>
                                    {bulanan.map((b) => (
                                        <tr key={b.bulan} className="border-b">
                                            <td className="p-2 font-medium">{namaBulan[b.bulan - 1]}</td>
                                            <td className="p-2 text-right font-mono">{b.jkn}</td>
                                            <td className="p-2 text-right font-mono">{b.non_jkn}</td>
                                            <td className="p-2 text-right font-mono font-semibold">{b.jkn + b.non_jkn}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Rekap Harian (${namaBulan[bulan - 1]} ${tahun})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b"><th className="p-2">Tgl</th><th className="p-2 text-right">JKN</th><th className="p-2 text-right">NON-JKN</th><th className="p-2 text-right">Total</th></tr>
                                </thead>
                                <tbody>
                                    {harian.map((h) => (
                                        <tr key={h.hari} className="border-b">
                                            <td className="p-2 font-mono">{h.hari}</td>
                                            <td className="p-2 text-right font-mono">{h.jkn}</td>
                                            <td className="p-2 text-right font-mono">{h.non_jkn}</td>
                                            <td className="p-2 text-right font-mono font-semibold">{h.jkn + h.non_jkn}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
