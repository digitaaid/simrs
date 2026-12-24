import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import { Badge, Button, PageCard } from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface LayananItem {
    id: number;
    nama: string;
    jumlah: number;
    harga: number;
    subtotal: number;
    verified: boolean;
}

interface ResepItem {
    id: number;
    nama: string;
    klasifikasi: string | null;
    jumlah: number;
    harga: number;
    diskon: number;
    subtotal: number;
}

interface Props {
    tanggalBack: string;
    kunjungan: {
        id: number;
        kode: string;
        counter: number;
        norm: string;
        nama: string;
        gender: string | null;
        tgl_lahir: string | null;
        tgl_masuk: string | null;
        tgl_pulang: string | null;
        sep: string | null;
        status: string;
        unit: string | null;
        dokter: string | null;
        jaminan: string | null;
        verifikasi: boolean;
        verifikator: string | null;
    };
    layanans: LayananItem[];
    reseps: ResepItem[];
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

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function KasirProses({
    tanggalBack,
    kunjungan,
    layanans,
    reseps,
    totalLayanan,
    totalFarmasi,
    activeShift,
    pembayaran,
}: Props) {
    const [busy, setBusy] = useState(false);
    const [showNotaPreview, setShowNotaPreview] = useState(false);

    const backHref = tanggalBack
        ? `/rilt/pelayanan-kasir?tanggal=${encodeURIComponent(tanggalBack)}`
        : '/rilt/pelayanan-kasir';

    const notaUrl = `/print/notarajalf/${encodeURIComponent(kunjungan.kode)}`;

    const handleVerifikasi = () => {
        setBusy(true);
        router.post(
            `/rilt/pelayanan-kasir/proses/${encodeURIComponent(kunjungan.kode)}/verifikasi`,
            {},
            {
                preserveScroll: true,
                onSuccess: () =>
                    showRiltToast('success', 'Billing kasir berhasil diverifikasi.'),
                onError: () =>
                    showRiltToast('error', 'Gagal memverifikasi billing kasir.'),
                onFinish: () => setBusy(false),
            },
        );
    };

    const grandTotal = totalLayanan + totalFarmasi;

    return (
        <AppLayout
            title={`Proses Kasir: ${kunjungan.kode}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Pelayanan Kasir', href: backHref },
                { label: kunjungan.kode },
            ]}
        >
            <Head title={`Proses Kasir: ${kunjungan.kode}`} />

            <div className="space-y-4">
                {!activeShift && (
                    <div className="rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-100">
                        <strong>Kasir masih CLOSED.</strong> Silakan kembali ke halaman{' '}
                        <Link href={backHref} className="font-semibold underline">
                            Pelayanan Kasir
                        </Link>{' '}
                        dan lakukan <strong>Open Kasir</strong> terlebih dahulu sebelum memverifikasi
                        billing.
                    </div>
                )}

                <PageCard
                    title={`Pasien: ${kunjungan.nama} (${kunjungan.norm})`}
                    subtitle={`Kode: ${kunjungan.kode} • Kunjungan ke-${kunjungan.counter}`}
                    badge={
                        kunjungan.verifikasi ? (
                            <Badge variant="success">
                                Verified{kunjungan.verifikator ? ` (${kunjungan.verifikator})` : ''}
                            </Badge>
                        ) : (
                            <Badge variant="warning">Belum Verifikasi</Badge>
                        )
                    }
                    actions={
                        <div className="flex flex-wrap gap-1.5">
                            <Button
                                size="sm"
                                variant="secondary"
                                onClick={() => setShowNotaPreview((v) => !v)}
                            >
                                {showNotaPreview ? 'Tutup Pratinjau Nota' : 'Pratinjau Nota'}
                            </Button>
                            <a
                                href={notaUrl}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Cetak Nota
                            </a>
                            <Link
                                href={backHref}
                                className="inline-flex min-h-7 items-center rounded-lg border border-slate-300 bg-surface px-2.5 py-0.5 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Kembali
                            </Link>
                        </div>
                    }
                >
                    <div className="grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                        <div>
                            <div className="text-slate-500">Gender / Tgl Lahir</div>
                            <div className="font-medium">
                                {kunjungan.gender === 'P' ? 'Perempuan' : 'Laki-laki'} &bull;{' '}
                                {kunjungan.tgl_lahir || '—'}
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Unit / Dokter</div>
                            <div className="font-medium">{kunjungan.unit || '—'}</div>
                            <div className="text-[11px] text-slate-500">{kunjungan.dokter || '—'}</div>
                        </div>
                        <div>
                            <div className="text-slate-500">Jaminan / SEP</div>
                            <div className="font-medium">{kunjungan.jaminan || '—'}</div>
                            <div className="font-mono text-[11px] text-slate-500">
                                {kunjungan.sep || '—'}
                            </div>
                        </div>
                        <div>
                            <div className="text-slate-500">Masuk / Pulang</div>
                            <div className="font-medium">{kunjungan.tgl_masuk || '—'}</div>
                            <div className="text-[11px] text-slate-500">
                                {kunjungan.tgl_pulang || 'Belum pulang'}
                            </div>
                        </div>
                    </div>
                </PageCard>

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Rincian Layanan & Tindakan (${layanans.length})`} noPadding>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3.5 py-2.5">Layanan</th>
                                        <th className="px-3.5 py-2.5 text-right">Harga</th>
                                        <th className="px-3.5 py-2.5 text-center">Qty</th>
                                        <th className="px-3.5 py-2.5 text-right">Subtotal</th>
                                        <th className="px-3.5 py-2.5 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {layanans.length === 0 ? (
                                        <tr>
                                            <td colSpan={5} className="p-6 text-center text-slate-500">
                                                Belum ada layanan / tindakan tercatat.
                                            </td>
                                        </tr>
                                    ) : (
                                        layanans.map((l) => (
                                            <tr key={l.id}>
                                                <td className="px-3.5 py-2.5 font-medium">{l.nama}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono">{rp(l.harga)}</td>
                                                <td className="px-3.5 py-2.5 text-center font-mono">{l.jumlah}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono font-semibold">{rp(l.subtotal)}</td>
                                                <td className="px-3.5 py-2.5 text-center">
                                                    <Badge variant={l.verified ? 'success' : 'warning'}>
                                                        {l.verified ? 'Verified' : 'Pending'}
                                                    </Badge>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                                <tfoot className="border-t bg-slate-50 font-semibold dark:border-slate-800 dark:bg-slate-800/50">
                                    <tr>
                                        <td colSpan={3} className="px-3.5 py-2.5">Total Layanan</td>
                                        <td className="px-3.5 py-2.5 text-right font-mono">{rp(totalLayanan)}</td>
                                        <td />
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </PageCard>

                    <PageCard title={`Rincian Farmasi / Resep (${reseps.length})`} noPadding>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3.5 py-2.5">Obat / Alkes</th>
                                        <th className="px-3.5 py-2.5 text-right">Harga</th>
                                        <th className="px-3.5 py-2.5 text-center">Qty</th>
                                        <th className="px-3.5 py-2.5 text-right">Disc</th>
                                        <th className="px-3.5 py-2.5 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {reseps.length === 0 ? (
                                        <tr>
                                            <td colSpan={5} className="p-6 text-center text-slate-500">
                                                Belum ada resep farmasi tercatat.
                                            </td>
                                        </tr>
                                    ) : (
                                        reseps.map((r) => (
                                            <tr key={r.id}>
                                                <td className="px-3.5 py-2.5">
                                                    <div className="font-medium">{r.nama}</div>
                                                    {r.klasifikasi && (
                                                        <div className="text-[10px] text-slate-500">{r.klasifikasi}</div>
                                                    )}
                                                </td>
                                                <td className="px-3.5 py-2.5 text-right font-mono">{rp(r.harga)}</td>
                                                <td className="px-3.5 py-2.5 text-center font-mono">{r.jumlah}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono">{rp(r.diskon)}</td>
                                                <td className="px-3.5 py-2.5 text-right font-mono font-semibold">{rp(r.subtotal)}</td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                                <tfoot className="border-t bg-slate-50 font-semibold dark:border-slate-800 dark:bg-slate-800/50">
                                    <tr>
                                        <td colSpan={4} className="px-3.5 py-2.5">Total Farmasi</td>
                                        <td className="px-3.5 py-2.5 text-right font-mono">{rp(totalFarmasi)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </PageCard>
                </div>

                {/* Grand Total & Actions */}
                <PageCard title="Ringkasan Pembayaran">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div className="text-xs text-slate-500">Grand Total Billing</div>
                            <div className="font-mono text-2xl font-bold text-slate-900 dark:text-slate-100">
                                {rp(grandTotal)}
                            </div>
                            {pembayaran && (
                                <div className="mt-1 text-xs text-emerald-700 dark:text-emerald-300">
                                    Kwitansi <strong className="font-mono">{pembayaran.no_kwitansi}</strong> —{' '}
                                    <Badge variant={pembayaran.status === 'LUNAS' ? 'success' : 'warning'}>
                                        {pembayaran.status}
                                    </Badge>
                                </div>
                            )}
                        </div>
                        <div className="flex flex-wrap gap-2">
                            {pembayaran && (
                                <a
                                    href={`/keuangan/print/kwitansi/${pembayaran.id}`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 bg-surface px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    Cetak Kwitansi
                                </a>
                            )}
                            <Button
                                variant="primary"
                                loading={busy}
                                disabled={!activeShift || busy}
                                onClick={handleVerifikasi}
                            >
                                {kunjungan.verifikasi
                                    ? 'Verifikasi Ulang Billing'
                                    : 'Verifikasi & Catat Pembayaran'}
                            </Button>
                        </div>
                    </div>
                </PageCard>

                {showNotaPreview && (
                    <PageCard title="Pratinjau Nota Pembayaran" noPadding>
                        <iframe
                            src={notaUrl}
                            title={`Nota ${kunjungan.kode}`}
                            className="h-[460px] w-full bg-slate-100"
                        />
                    </PageCard>
                )}
            </div>
        </AppLayout>
    );
}
