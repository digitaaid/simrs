import { Head, Link, router } from '@inertiajs/react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    antrian: {
        id: number;
        kodebooking: string;
        nomorantrean: string;
        tanggalperiksa: string;
        norm: string;
        nama: string;
        nik: string | null;
        nomorkartu: string | null;
        nohp: string | null;
        jenispasien: string;
        taskid: number;
        unit: string | null;
        dokter: string | null;
        jaminan: string | null;
        sep: string | null;
        asesmen_perawat: string | null;
        asesmen_dokter: string | null;
        keluhan_utama: string | null;
        diagnosa_kerja: string | null;
    };
    layanans: { id: number; nama: string; tarif: number; jumlah: number }[];
    reseps: { id: number; nama: string; jumlah: number | string; aturan_pakai: string }[];
}

export default function RekamMedisRajalEdit({ antrian, layanans, reseps }: Props) {
    const runAction = (action: 'panggil' | 'selesai' | 'batal') => {
        if (action === 'batal' && !confirm(`Batalkan antrian ${antrian.nomorantrean}?`)) {
            return;
        }
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(antrian.kodebooking)}/action`,
            { action },
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast(`Aksi ${action} berhasil dijalankan.`, 'success'),
            },
        );
    };

    return (
        <AppLayout
            title={`RM Rajal: ${antrian.nama}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis Rajal', href: '/rilt/rekam-medis/rajal' },
                { label: antrian.kodebooking },
            ]}
        >
            <Head title={`RM Rajal: ${antrian.nama}`} />
            <div className="space-y-4">
                <PageCard
                    title={`Pasien: ${antrian.nama} (${antrian.nomorantrean})`}
                    actions={
                        <div className="flex flex-wrap gap-2">
                            <Link href="/rilt/rekam-medis/rajal" className={riltButtonSecondaryClass}>
                                Kembali
                            </Link>
                            {antrian.taskid <= 2 && (
                                <>
                                    <button
                                        type="button"
                                        onClick={() => runAction('panggil')}
                                        className={riltButtonSecondaryClass}
                                    >
                                        Panggil
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => runAction('selesai')}
                                        className={riltButtonPrimaryClass}
                                    >
                                        Selesai Pendaftaran
                                    </button>
                                </>
                            )}
                            {antrian.taskid !== 99 && (
                                <button
                                    type="button"
                                    onClick={() => runAction('batal')}
                                    className="rounded border border-red-300 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-100"
                                >
                                    Batalkan
                                </button>
                            )}
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 text-sm md:grid-cols-3">
                        <div><span className="text-slate-500">Kodebooking:</span> <span className="font-mono">{antrian.kodebooking}</span></div>
                        <div><span className="text-slate-500">No RM:</span> <span className="font-mono">{antrian.norm}</span></div>
                        <div><span className="text-slate-500">Tanggal:</span> {antrian.tanggalperiksa}</div>
                        <div><span className="text-slate-500">Unit:</span> {antrian.unit || '—'}</div>
                        <div><span className="text-slate-500">Dokter:</span> {antrian.dokter || '—'}</div>
                        <div><span className="text-slate-500">Jaminan / SEP:</span> {antrian.jaminan || '—'} ({antrian.sep || '—'})</div>
                        <div className="md:col-span-3">
                            <span className="text-slate-500">Keluhan / Diagnosa:</span>{' '}
                            {antrian.keluhan_utama || '—'} / {antrian.diagnosa_kerja || '—'}
                        </div>
                    </div>
                </PageCard>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Layanan & Tindakan (${layanans.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-2">Nama Layanan</th>
                                        <th className="p-2">Qty</th>
                                        <th className="p-2 text-right">Tarif</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {layanans.map((l) => (
                                        <tr key={l.id} className="border-b">
                                            <td className="p-2">{l.nama}</td>
                                            <td className="p-2">{l.jumlah}</td>
                                            <td className="p-2 text-right">{l.tarif.toLocaleString('id-ID')}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Resep Obat (${reseps.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-2">Obat</th>
                                        <th className="p-2">Qty</th>
                                        <th className="p-2">Aturan Pakai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {reseps.map((r) => (
                                        <tr key={r.id} className="border-b">
                                            <td className="p-2">{r.nama}</td>
                                            <td className="p-2">{r.jumlah}</td>
                                            <td className="p-2">{r.aturan_pakai || '—'}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
