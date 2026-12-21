import { Head, router } from '@inertiajs/react';
import { useEffect } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface AntrianRow {
    id: number;
    nomorantrean: string;
    kodebooking: string;
    nama: string;
    poli: string;
    dokter: string;
    taskid: number;
}

interface Props {
    tanggal: string;
    rows: AntrianRow[];
}

export default function DisplayAntrian({ tanggal, rows }: Props) {
    useEffect(() => {
        const timer = setInterval(() => {
            router.reload({ only: ['rows'] });
        }, 10000);
        return () => clearInterval(timer);
    }, []);

    return (
        <AppLayout
            title="Display Antrian"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Antrian' }, { label: 'Display Antrian' }]}
        >
            <Head title="Display Antrian" />
            <PageCard
                title={`Display Antrian Poliklinik (${tanggal})`}
                actions={
                    <a href="/displayantrian" target="_blank" rel="noreferrer" className="rounded border px-3 py-1.5 text-xs">
                        Mode Layar TV ↗
                    </a>
                }
            >
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nomor</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Poliklinik / Dokter</th>
                                <th className="p-2">Status TaskId</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-base font-bold text-blue-600">{r.nomorantrean}</td>
                                    <td className="p-2 font-medium">{r.nama}</td>
                                    <td className="p-2 text-xs">{r.poli} — {r.dokter}</td>
                                    <td className="p-2 text-xs">Task {r.taskid}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
