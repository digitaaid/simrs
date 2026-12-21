import { Head, Link, router } from '@inertiajs/react';
import { riltButtonSecondaryClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    kunjungan: {
        id: number;
        kode: string;
        norm: string;
        nama: string;
        nik: string | null;
        tgl_masuk: string | null;
        tgl_pulang: string | null;
        unit: string | null;
        dokter: string | null;
        jaminan: string | null;
        bed: string | null;
        sep: string | null;
        status: string;
    };
    cppts: { id: number; tanggal: string | null; profesi: string; catatan: string }[];
    layanans: { id: number; nama: string; jumlah: number; harga: number }[];
    penunjangs: { id: number; jenis: string; nama_pemeriksaan: string; nilai_hasil: string | null }[];
    obats: { id: number; nama: string; jumlah: number | string; aturan: string }[];
}

export default function RekamMedisRanapEdit({
    kunjungan,
    cppts,
    layanans,
    penunjangs,
    obats,
}: Props) {
    const handleBatal = () => {
        if (!confirm(`Batalkan kunjungan rawat inap ${kunjungan.nama}?`)) return;
        router.post(
            `/rilt/rekam-medis/ranap/${encodeURIComponent(kunjungan.kode)}/batal`,
            {},
            { onSuccess: () => showRiltToast('Kunjungan dibatalkan.', 'success') },
        );
    };

    return (
        <AppLayout
            title={`RM Ranap: ${kunjungan.nama}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis Ranap', href: '/rilt/rekam-medis/ranap' },
                { label: kunjungan.kode },
            ]}
        >
            <Head title={`RM Ranap: ${kunjungan.nama}`} />
            <div className="space-y-4">
                <PageCard
                    title={`Pasien: ${kunjungan.nama} (RM: ${kunjungan.norm})`}
                    actions={
                        <div className="flex gap-2">
                            <Link href="/rilt/rekam-medis/ranap" className={riltButtonSecondaryClass}>
                                Kembali
                            </Link>
                            {kunjungan.status !== '99' && (
                                <button
                                    type="button"
                                    onClick={handleBatal}
                                    className="rounded border border-red-300 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-100"
                                >
                                    Batalkan Kunjungan
                                </button>
                            )}
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 text-sm md:grid-cols-3">
                        <div><span className="text-slate-500">Kode:</span> <span className="font-mono">{kunjungan.kode}</span></div>
                        <div><span className="text-slate-500">Tgl Masuk:</span> {kunjungan.tgl_masuk || '—'}</div>
                        <div><span className="text-slate-500">Tgl Pulang:</span> {kunjungan.tgl_pulang || 'Belum pulang'}</div>
                        <div><span className="text-slate-500">Ruangan / Bed:</span> {kunjungan.unit || '—'} ({kunjungan.bed || '—'})</div>
                        <div><span className="text-slate-500">Dokter DPJP:</span> {kunjungan.dokter || '—'}</div>
                        <div><span className="text-slate-500">Jaminan / SEP:</span> {kunjungan.jaminan || '—'} ({kunjungan.sep || '—'})</div>
                    </div>
                </PageCard>

                <PageCard title={`CPPT Rawat Inap (${cppts.length})`}>
                    <ResponsiveTable>
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="border-b">
                                    <th className="p-2">Tanggal</th>
                                    <th className="p-2">Profesi</th>
                                    <th className="p-2">Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {cppts.length === 0 ? (
                                    <tr>
                                        <td colSpan={3} className="p-4 text-center text-slate-500">
                                            Belum ada CPPT.
                                        </td>
                                    </tr>
                                ) : (
                                    cppts.map((c) => (
                                        <tr key={c.id} className="border-b">
                                            <td className="p-2 font-mono">{c.tanggal || '—'}</td>
                                            <td className="p-2">{c.profesi}</td>
                                            <td className="p-2">{c.catatan}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <PageCard title={`Layanan (${layanans.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-1.5">Layanan</th>
                                        <th className="p-1.5 text-right">Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {layanans.map((l) => (
                                        <tr key={l.id} className="border-b">
                                            <td className="p-1.5">{l.nama} (x{l.jumlah})</td>
                                            <td className="p-1.5 text-right">{l.harga.toLocaleString('id-ID')}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Penunjang (${penunjangs.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-1.5">Pemeriksaan</th>
                                        <th className="p-1.5">Hasil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {penunjangs.map((p) => (
                                        <tr key={p.id} className="border-b">
                                            <td className="p-1.5">{p.nama_pemeriksaan}</td>
                                            <td className="p-1.5">{p.nilai_hasil || '—'}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Resep Obat (${obats.length})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-1.5">Obat</th>
                                        <th className="p-1.5">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {obats.map((o) => (
                                        <tr key={o.id} className="border-b">
                                            <td className="p-1.5">{o.nama}</td>
                                            <td className="p-1.5">{o.jumlah}</td>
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
