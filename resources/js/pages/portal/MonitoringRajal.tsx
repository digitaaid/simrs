import { Head, router } from '@inertiajs/react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface MonitoringRow {
    id: number;
    tanggalperiksa: string;
    kodebooking: string;
    nama: string;
    norm: string;
    nomorkartu: string | null;
    method: string | null;
    taskid: number;
    jenispasien: string;
}

interface Props {
    rows: { data: MonitoringRow[]; total: number; links: { url: string | null; label: string; active: boolean }[] };
    filters: { tgl_awal: string; tgl_akhir: string };
}

export default function MonitoringRajal({ rows, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/monitoring-rajal', { ...filters, ...next }, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Monitoring Antrian Bulan"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Antrian' }, { label: 'Monitoring Antrian Bulan' }]}
        >
            <Head title="Monitoring Antrian Bulan" />
            <PageCard title={`Monitoring Antrian (${rows.total})`}>
                <div className="mb-4 flex flex-wrap gap-2">
                    <input type="date" value={filters.tgl_awal} onChange={(e) => visit({ tgl_awal: e.target.value })} className={`${riltInputClass} max-w-[170px]`} />
                    <input type="date" value={filters.tgl_akhir} onChange={(e) => visit({ tgl_akhir: e.target.value })} className={`${riltInputClass} max-w-[170px]`} />
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Tanggal / Kode</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Jenis / Method</th>
                                <th className="p-2">TaskId</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">{r.tanggalperiksa} ({r.kodebooking})</td>
                                    <td className="p-2 text-xs">{r.nama} (RM: {r.norm})</td>
                                    <td className="p-2 text-xs">{r.jenispasien} • {r.method || '—'}</td>
                                    <td className="p-2 font-mono text-xs">Task {r.taskid}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {rows.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap gap-1">
                        {rows.links.map((link, idx) => (
                            <button
                                key={idx}
                                type="button"
                                disabled={!link.url}
                                onClick={() => link.url && router.get(link.url, {}, { preserveState: true, preserveScroll: true })}
                                className={`rounded border px-3 py-1 text-xs ${link.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300 bg-white text-slate-700 disabled:opacity-40'}`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
