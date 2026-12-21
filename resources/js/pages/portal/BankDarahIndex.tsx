import { Head, router } from '@inertiajs/react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface OrderRow {
    id: number;
    kode: string;
    pasien: string;
    norm: string;
    nama_pemeriksaan: string;
    nilai_hasil: string | null;
    status: string;
}

interface Props {
    tanggal: string;
    orders: OrderRow[];
}

export default function BankDarahIndex({ tanggal, orders }: Props) {
    return (
        <AppLayout
            title="Bank Darah"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Pelayanan Penunjang' }, { label: 'Bank Darah' }]}
        >
            <Head title="Bank Darah" />
            <PageCard title={`Permintaan & Pelayanan Bank Darah (${tanggal})`}>
                <div className="mb-4">
                    <input
                        type="date"
                        value={tanggal}
                        onChange={(e) => router.get('/rilt/bank-darah', { tanggal: e.target.value }, { preserveState: true })}
                        className={`${riltInputClass} max-w-[180px]`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode Kunjungan</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Pemeriksaan / Permintaan</th>
                                <th className="p-2">Hasil</th>
                                <th className="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {orders.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="p-6 text-center text-slate-500">
                                        Belum ada permintaan bank darah pada tanggal ini.
                                    </td>
                                </tr>
                            ) : (
                                orders.map((o) => (
                                    <tr key={o.id} className="border-b">
                                        <td className="p-2 font-mono text-xs">{o.kode}</td>
                                        <td className="p-2 text-xs">{o.pasien} ({o.norm})</td>
                                        <td className="p-2 font-medium">{o.nama_pemeriksaan}</td>
                                        <td className="p-2 text-xs">{o.nilai_hasil || '—'}</td>
                                        <td className="p-2 text-xs">{o.status}</td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
