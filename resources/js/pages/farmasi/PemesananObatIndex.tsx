import { Head, router } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface PoRow {
    id: number;
    nomor: string;
    tgl_pemesanan: string | null;
    tgl_kedatangan: string | null;
    nama_supplier: string | null;
    status: string;
    items_count: number;
}

interface Props {
    rows: { data: PoRow[]; total: number };
}

export default function PemesananObatIndex({ rows }: Props) {
    const terima = (row: PoRow) => {
        if (!confirm(`Terima barang PO ${row.nomor} ke Stok Obat?`)) return;
        router.post(`/rilt/farmasi/pemesanan-obat/${row.id}/terima`, {}, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Barang PO diterima ke stok.', 'success'),
        });
    };

    return (
        <AppLayout
            title="Pemesanan Obat (PO)"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Pemesanan Obat (PO)' }]}
        >
            <Head title="Pemesanan Obat (PO)" />
            <PageCard title={`Daftar Surat Pesanan Obat (${rows.total})`}>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nomor PO</th>
                                <th className="p-2">Supplier</th>
                                <th className="p-2">Tgl Pesan / Datang</th>
                                <th className="p-2">Status</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs font-semibold">{r.nomor} ({r.items_count} item)</td>
                                    <td className="p-2">{r.nama_supplier || '—'}</td>
                                    <td className="p-2 font-mono text-xs">{r.tgl_pemesanan || '—'} / {r.tgl_kedatangan || '—'}</td>
                                    <td className="p-2 text-xs">{r.status === '2' ? 'Diterima' : 'Menunggu'}</td>
                                    <td className="p-2 text-right">
                                        {r.status !== '2' && (
                                            <button type="button" onClick={() => terima(r)} className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700 hover:bg-emerald-50">
                                                Terima Barang
                                            </button>
                                        )}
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
