import { Head } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface JadwalRow {
    id: number;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    kapasitas: number;
    kuota_jkn: number;
    kuota_nonjkn: number;
}

interface Props {
    tanggal: string;
    jadwals: JadwalRow[];
}

export default function AnjunganAntrian({ tanggal, jadwals }: Props) {
    return (
        <AppLayout
            title="Anjungan Antrian"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Antrian' }, { label: 'Anjungan Antrian' }]}
        >
            <Head title="Anjungan Antrian" />
            <div className="space-y-4">
                <PageCard
                    title={`Anjungan Antrian Mandiri — ${tanggal}`}
                    actions={
                        <a href="/anjunganantrian" target="_blank" rel="noreferrer" className="rounded bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">
                            Buka Mode Kiosk Penuh ↗
                        </a>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-3">
                        {jadwals.length === 0 ? (
                            <p className="text-sm text-slate-500">Tidak ada jadwal poliklinik aktif hari ini.</p>
                        ) : (
                            jadwals.map((j) => (
                                <div key={j.id} className="rounded border p-4 text-sm">
                                    <div className="font-semibold text-blue-700">{j.namapoli}</div>
                                    <div className="text-slate-700 dark:text-slate-200">{j.namadokter}</div>
                                    <div className="mt-1 font-mono text-xs text-slate-500">Jam: {j.jampraktek}</div>
                                    <div className="mt-2 flex gap-2 text-xs">
                                        <span className="rounded bg-emerald-100 px-2 py-0.5 text-emerald-700">JKN: {j.kuota_jkn}</span>
                                        <span className="rounded bg-blue-100 px-2 py-0.5 text-blue-700">Umum: {j.kuota_nonjkn}</span>
                                    </div>
                                </div>
                            ))
                        )}
                    </div>
                </PageCard>
            </div>
        </AppLayout>
    );
}
