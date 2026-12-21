import { Head, router } from '@inertiajs/react';
import { riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    preset: string;
    tgl_awal: string;
    tgl_akhir: string;
    summary: {
        pendapatan?: number;
        pengeluaran?: number;
        laba_bersih?: number;
        piutang?: number;
        pemasukan_kas?: number;
    };
    tren: { tanggal: string; pemasukan: number; pengeluaran: number }[];
}

const rp = (n: number) => `Rp ${Math.round(n || 0).toLocaleString('id-ID')}`;

export default function EksekutifDashboard({ preset, tgl_awal, tgl_akhir, summary, tren }: Props) {
    const visit = (params: Record<string, string>) => {
        router.get('/rilt/keuangan/dashboard', params, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Eksekutif Dashboard Keuangan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Eksekutif Dashboard' },
            ]}
        >
            <Head title="Eksekutif Dashboard Keuangan" />
            <div className="space-y-4">
                <PageCard title="Filter Periode">
                    <div className="flex flex-wrap items-center gap-2">
                        {[
                            ['hari_ini', 'Hari Ini'],
                            ['7_hari', '7 Hari'],
                            ['bulan_ini', 'Bulan Ini'],
                            ['triwulan', 'Triwulan'],
                            ['tahun_ini', 'Tahun Ini'],
                        ].map(([key, label]) => (
                            <button
                                key={key}
                                type="button"
                                onClick={() => visit({ preset: key })}
                                className={
                                    preset === key
                                        ? 'rounded bg-blue-600 px-3 py-1.5 text-xs font-medium text-white'
                                        : riltButtonSecondaryClass
                                }
                            >
                                {label}
                            </button>
                        ))}
                        <input
                            type="date"
                            value={tgl_awal}
                            onChange={(e) => visit({ preset: 'custom', tgl_awal: e.target.value, tgl_akhir })}
                            className={`${riltInputClass} max-w-[160px]`}
                        />
                        <input
                            type="date"
                            value={tgl_akhir}
                            onChange={(e) => visit({ preset: 'custom', tgl_awal, tgl_akhir: e.target.value })}
                            className={`${riltInputClass} max-w-[160px]`}
                        />
                    </div>
                </PageCard>

                <div className="grid grid-cols-1 gap-3 md:grid-cols-4">
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Pendapatan</div>
                        <div className="text-lg font-bold text-emerald-600">{rp(summary.pendapatan ?? 0)}</div>
                    </div>
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Pengeluaran</div>
                        <div className="text-lg font-bold text-red-600">{rp(summary.pengeluaran ?? 0)}</div>
                    </div>
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Laba Bersih</div>
                        <div className="text-lg font-bold text-blue-600">{rp(summary.laba_bersih ?? 0)}</div>
                    </div>
                    <div className="rounded border bg-white p-4 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Piutang Berjalan</div>
                        <div className="text-lg font-bold text-amber-600">{rp(summary.piutang ?? 0)}</div>
                    </div>
                </div>

                <PageCard title="Tren Harian Pemasukan & Pengeluaran">
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Tanggal</th>
                                    <th className="p-2 text-right">Pemasukan</th>
                                    <th className="p-2 text-right">Pengeluaran</th>
                                    <th className="p-2 text-right">Selisih</th>
                                </tr>
                            </thead>
                            <tbody>
                                {tren.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="p-6 text-center text-slate-500">
                                            Belum ada transaksi pada periode ini.
                                        </td>
                                    </tr>
                                ) : (
                                    tren.map((t) => (
                                        <tr key={t.tanggal} className="border-b">
                                            <td className="p-2 font-mono text-xs">{t.tanggal}</td>
                                            <td className="p-2 text-right font-mono text-xs text-emerald-600">
                                                {rp(t.pemasukan)}
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs text-red-600">
                                                {rp(t.pengeluaran)}
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs font-semibold">
                                                {rp(t.pemasukan - t.pengeluaran)}
                                            </td>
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
