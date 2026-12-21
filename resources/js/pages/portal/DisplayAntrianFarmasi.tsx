import { Head, router } from '@inertiajs/react';
import { useEffect } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface FarmasiRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    unit: string;
    status: string;
    waktu: string | null;
}

interface Props {
    tanggal: string;
    rows: FarmasiRow[];
}

export default function DisplayAntrianFarmasi({ tanggal, rows }: Props) {
    useEffect(() => {
        const timer = setInterval(() => {
            router.reload({ only: ['rows'] });
        }, 10000);
        return () => clearInterval(timer);
    }, []);

    return (
        <AppLayout
            title="Display Antrian Farmasi"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Antrian' }, { label: 'Display Antrian Farmasi' }]}
        >
            <Head title="Display Antrian Farmasi" />
            <PageCard
                title={`Display Antrian Farmasi (${tanggal})`}
                actions={
                    <a href="/displayantrianfarmasi" target="_blank" rel="noreferrer" className="rounded border px-3 py-1.5 text-xs">
                        Mode Layar TV ↗
                    </a>
                }
            >
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode Resep</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Unit</th>
                                <th className="p-2">Waktu</th>
                                <th className="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs font-semibold">{r.kode}</td>
                                    <td className="p-2 font-medium">{r.nama} ({r.norm})</td>
                                    <td className="p-2 text-xs">{r.unit}</td>
                                    <td className="p-2 font-mono text-xs">{r.waktu || '—'}</td>
                                    <td className="p-2 text-xs">
                                        <span className={`rounded-full px-2 py-0.5 font-medium ${r.status === '2' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}`}>
                                            {r.status === '2' ? 'Siap / Diserahkan' : 'Sedang Disiapkan'}
                                        </span>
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
