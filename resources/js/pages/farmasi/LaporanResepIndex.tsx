import { Head, router } from '@inertiajs/react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    rows: { data: { id: number; kode: string; waktu: string | null; norm: string; nama: string; namadokter: string | null; status: string; total: number }[]; total: number };
    filters: { tgl_awal: string; tgl_akhir: string; search: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function LaporanResepIndex({ rows, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/laporan-resep', { ...filters, ...next }, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Laporan Resep"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Laporan Resep' }]}
        >
            <Head title="Laporan Resep" />
            <PageCard title={`Laporan Resep (${rows.total})`}>
                <div className="mb-4 flex flex-wrap gap-2">
                    <input type="date" value={filters.tgl_awal} onChange={(e) => visit({ tgl_awal: e.target.value })} className={`${riltInputClass} max-w-[170px]`} />
                    <input type="date" value={filters.tgl_akhir} onChange={(e) => visit({ tgl_akhir: e.target.value })} className={`${riltInputClass} max-w-[170px]`} />
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari nama, No RM, kode resep (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Waktu</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Dokter</th>
                                <th className="p-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">{r.kode} ({r.waktu || '—'})</td>
                                    <td className="p-2 text-xs">
                                        <div className="font-medium">{r.nama}</div>
                                        <div className="font-mono text-slate-500">RM: {r.norm}</div>
                                    </td>
                                    <td className="p-2 text-xs">{r.namadokter || '—'}</td>
                                    <td className="p-2 text-right font-mono text-xs">{rp(r.total)}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
