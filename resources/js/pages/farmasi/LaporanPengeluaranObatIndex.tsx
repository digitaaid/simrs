import { Head, router } from '@inertiajs/react';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    items: { data: { obat_id: number; nama_obat: string; total_keluar: number; total_nilai?: number }[]; total: number };
    summary: { total_item?: number; total_qty?: number; total_nilai?: number };
    filters: { bulan: string; depo: string; unitType: string; search: string };
}

export default function LaporanPengeluaranObatIndex({ items, summary, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/laporan-pengeluaran-obat', { ...filters, ...next }, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Laporan Pengeluaran Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Laporan Pengeluaran Obat' }]}
        >
            <Head title="Laporan Pengeluaran Obat" />
            <PageCard
                title={`Laporan Pengeluaran Obat (${filters.bulan})`}
                actions={
                    <div className="flex gap-2">
                        <a href={`/rilt/farmasi/laporan-pengeluaran-obat/export?bulan=${filters.bulan}&depo=${filters.depo}`} className={riltButtonSecondaryClass}>
                            Export Excel
                        </a>
                        <a href={`/farmasi/laporan-pengeluaran-obat/pdf?bulan=${filters.bulan}&depo=${filters.depo}`} target="_blank" rel="noreferrer" className={riltButtonPrimaryClass}>
                            Cetak PDF
                        </a>
                    </div>
                }
            >
                <div className="mb-4 flex flex-wrap gap-2">
                    <input type="month" value={filters.bulan} onChange={(e) => visit({ bulan: e.target.value })} className={`${riltInputClass} max-w-[180px]`} />
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari nama obat (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                    <div className="ml-auto text-xs text-slate-600">
                        Total Qty Keluar: <strong>{summary.total_qty ?? 0}</strong>
                    </div>
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama Obat</th>
                                <th className="p-2 text-right">Total Keluar</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((r, i) => (
                                <tr key={i} className="border-b">
                                    <td className="p-2 font-medium">{r.nama_obat}</td>
                                    <td className="p-2 text-right font-mono text-xs">{r.total_keluar}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
