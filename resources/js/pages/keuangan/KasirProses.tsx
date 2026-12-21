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
    kunjungan: {
        id: number;
        kode: string;
        norm: string;
        nama: string;
        tgl_masuk: string | null;
        unit: string | null;
        dokter: string | null;
        jaminan: string | null;
        verifikasi: boolean;
    };
    layanans: { id: number; nama: string; jumlah: number; harga: number; subtotal: number; verified: boolean }[];
    reseps: { id: number; nama: string; jumlah: number; harga: number; subtotal: number }[];
    totalLayanan: number;
    totalFarmasi: number;
    activeShift: boolean;
    pembayaran: {
        id: number;
        no_kwitansi: string;
        status: string;
        total_tagihan: number;
        jumlah_bayar: number;
    } | null;
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function KasirProses({
    kunjungan,
    layanans,
    reseps,
    totalLayanan,
    totalFarmasi,
    activeShift,
    pembayaran,
}: Props) {
    const handleVerifikasi = () => {
        if (!confirm(`Verifikasi billing kunjungan ${kunjungan.kode} (${kunjungan.nama})?`)) {
            return;
        }
        router.post(
            `/rilt/pelayanan-kasir/proses/${encodeURIComponent(kunjungan.kode)}/verifikasi`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('Billing kasir berhasil diverifikasi.', 'success'),
            },
        );
    };

    return (
        <AppLayout
            title={`Proses Kasir: ${kunjungan.nama}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Kasir', href: '/rilt/pelayanan-kasir' },
                { label: kunjungan.kode },
            ]}
        >
            <Head title={`Proses Kasir: ${kunjungan.nama}`} />
            <div className="space-y-4">
                <PageCard
                    title={`Billing Pasien: ${kunjungan.nama} (RM: ${kunjungan.norm})`}
                    actions={
                        <div className="flex flex-wrap gap-2">
                            <Link href="/rilt/pelayanan-kasir" className={riltButtonSecondaryClass}>
                                Kembali
                            </Link>
                            {pembayaran && (
                                <a
                                    href={`/keuangan/print/kwitansi/${pembayaran.id}`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className={riltButtonSecondaryClass}
                                >
                                    Cetak Kwitansi ({pembayaran.no_kwitansi})
                                </a>
                            )}
                            {!kunjungan.verifikasi && (
                                <button
                                    type="button"
                                    disabled={!activeShift}
                                    onClick={handleVerifikasi}
                                    className={riltButtonPrimaryClass}
                                >
                                    Verifikasi & Catat Pembayaran
                                </button>
                            )}
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-3 text-sm md:grid-cols-4">
                        <div><span className="text-slate-500">Kode:</span> <span className="font-mono">{kunjungan.kode}</span></div>
                        <div><span className="text-slate-500">Unit:</span> {kunjungan.unit || '—'}</div>
                        <div><span className="text-slate-500">Jaminan:</span> {kunjungan.jaminan || '—'}</div>
                        <div>
                            <span className="text-slate-500">Grand Total:</span>{' '}
                            <span className="font-bold text-blue-600">{rp(totalLayanan + totalFarmasi)}</span>
                        </div>
                    </div>
                </PageCard>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Rincian Layanan (${rp(totalLayanan)})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-2">Tindakan / Layanan</th>
                                        <th className="p-2">Qty</th>
                                        <th className="p-2 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {layanans.map((l) => (
                                        <tr key={l.id} className="border-b">
                                            <td className="p-2">{l.nama}</td>
                                            <td className="p-2">{l.jumlah}</td>
                                            <td className="p-2 text-right font-mono">{rp(l.subtotal)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>

                    <PageCard title={`Rincian Farmasi (${rp(totalFarmasi)})`}>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-2">Obat</th>
                                        <th className="p-2">Qty</th>
                                        <th className="p-2 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {reseps.map((r) => (
                                        <tr key={r.id} className="border-b">
                                            <td className="p-2">{r.nama}</td>
                                            <td className="p-2">{r.jumlah}</td>
                                            <td className="p-2 text-right font-mono">{rp(r.subtotal)}</td>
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
