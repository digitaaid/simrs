import { Head, router } from '@inertiajs/react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface ResepRow {
    id: number;
    kode: string;
    kodebooking: string | null;
    waktu: string | null;
    norm: string;
    nama: string;
    unit: string | null;
    dokter: string | null;
    status: string;
    items: { nama: string; jumlah: number | string; aturan: string }[];
}

interface Props {
    rows: { data: ResepRow[]; total: number };
    filters: { tanggalperiksa: string; search: string; status: string };
}

export default function PenerimaanResepIndex({ rows, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/penerimaan-resep', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const setStatus = (id: number, status: string) => {
        router.post(`/rilt/farmasi/penerimaan-resep/${id}/proses`, { status }, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Status resep diperbarui.', 'success'),
        });
    };

    return (
        <AppLayout
            title="Penerimaan Resep Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Penerimaan Resep' }]}
        >
            <Head title="Penerimaan Resep Obat" />
            <PageCard title={`Antrean Penerimaan Resep (${rows.total})`}>
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-3">
                    <input type="date" value={filters.tanggalperiksa} onChange={(e) => visit({ tanggalperiksa: e.target.value })} className={riltInputClass} />
                    <select value={filters.status} onChange={(e) => visit({ status: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Status</option>
                        <option value="1">Menunggu / Proses</option>
                        <option value="2">Diserahkan</option>
                        <option value="3">Batal</option>
                    </select>
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari nama, No RM, kode resep (Enter)..."
                        className={riltInputClass}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Waktu</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Poli / Dokter</th>
                                <th className="p-2">Item Obat</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 text-xs">
                                        <div className="font-mono font-semibold">{r.kode}</div>
                                        <div className="text-slate-500">{r.waktu || '—'}</div>
                                    </td>
                                    <td className="p-2 text-xs">
                                        <div className="font-medium">{r.nama}</div>
                                        <div className="font-mono text-slate-500">RM: {r.norm}</div>
                                    </td>
                                    <td className="p-2 text-xs">
                                        <div>{r.unit || '—'}</div>
                                        <div className="text-slate-500">{r.dokter || '—'}</div>
                                    </td>
                                    <td className="p-2 text-xs">
                                        {r.items.map((it, i) => (
                                            <div key={i}>{it.nama} (x{it.jumlah}) {it.aturan}</div>
                                        ))}
                                    </td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1">
                                            {r.status !== '2' && (
                                                <button type="button" onClick={() => setStatus(r.id, '2')} className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700">
                                                    Serahkan
                                                </button>
                                            )}
                                            {r.status !== '3' && (
                                                <button type="button" onClick={() => setStatus(r.id, '3')} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">
                                                    Batal
                                                </button>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
