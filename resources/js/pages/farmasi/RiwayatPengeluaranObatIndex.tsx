import { Head, router } from '@inertiajs/react';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    obats: { id: number; nama: string; satuan: string | null; stok_aktual: number }[];
    details: { data: { id: number; created_at: string; jenis_mutasi: string; keluar: number; depo: string; keterangan: string | null }[] } | null;
    filters: { search_obat: string; obat_id: number | null; tanggal_mulai: string; tanggal_selesai: string; depo: string };
}

export default function RiwayatPengeluaranObatIndex({ obats, details, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/riwayat-pengeluaran-obat', { ...filters, ...next }, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Riwayat Pengeluaran Per Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Riwayat Pengeluaran Obat' }]}
        >
            <Head title="Riwayat Pengeluaran Per Obat" />
            <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <PageCard title="Pilih Obat">
                    <input
                        type="search"
                        defaultValue={filters.search_obat}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search_obat: e.currentTarget.value })}
                        placeholder="Cari obat (Enter)..."
                        className={`${riltInputClass} mb-3`}
                    />
                    <div className="max-h-96 space-y-1 overflow-y-auto text-xs">
                        {obats.map((o) => (
                            <button
                                key={o.id}
                                type="button"
                                onClick={() => visit({ obat_id: o.id })}
                                className={`flex w-full justify-between rounded border p-2 text-left ${
                                    filters.obat_id === o.id ? 'border-blue-600 bg-blue-50 font-semibold' : 'hover:bg-slate-50'
                                }`}
                            >
                                <span>{o.nama}</span>
                                <span className="font-mono">{o.stok_aktual}</span>
                            </button>
                        ))}
                    </div>
                </PageCard>

                <div className="lg:col-span-2">
                    <PageCard
                        title="Riwayat Transaksi Keluar"
                        actions={
                            filters.obat_id && (
                                <div className="flex gap-2">
                                    <a href={`/rilt/farmasi/riwayat-pengeluaran-obat/export?obat_id=${filters.obat_id}&tanggal_mulai=${filters.tanggal_mulai}&tanggal_selesai=${filters.tanggal_selesai}`} className={riltButtonSecondaryClass}>
                                        Export Excel
                                    </a>
                                    <a href={`/farmasi/riwayat-pengeluaran-obat/pdf?obat_id=${filters.obat_id}&tanggal_mulai=${filters.tanggal_mulai}&tanggal_selesai=${filters.tanggal_selesai}`} target="_blank" rel="noreferrer" className={riltButtonPrimaryClass}>
                                        Cetak PDF
                                    </a>
                                </div>
                            )
                        }
                    >
                        <div className="mb-4 flex flex-wrap gap-2">
                            <input type="date" value={filters.tanggal_mulai} onChange={(e) => visit({ tanggal_mulai: e.target.value })} className={`${riltInputClass} max-w-[160px]`} />
                            <input type="date" value={filters.tanggal_selesai} onChange={(e) => visit({ tanggal_selesai: e.target.value })} className={`${riltInputClass} max-w-[160px]`} />
                        </div>
                        {details ? (
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50 uppercase text-slate-600">
                                            <th className="p-2">Waktu</th>
                                            <th className="p-2">Depo</th>
                                            <th className="p-2 text-right">Keluar</th>
                                            <th className="p-2">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {details.data.map((d) => (
                                            <tr key={d.id} className="border-b">
                                                <td className="p-2 font-mono">{d.created_at}</td>
                                                <td className="p-2">{d.depo}</td>
                                                <td className="p-2 text-right font-mono font-semibold">{d.keluar}</td>
                                                <td className="p-2">{d.keterangan || '—'}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        ) : (
                            <p className="text-sm text-slate-500">Pilih obat di panel kiri untuk melihat riwayat pengeluaran.</p>
                        )}
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
