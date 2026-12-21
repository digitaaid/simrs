import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    tgl_awal: string;
    tgl_akhir: string;
    summary: { pendapatan?: number; pengeluaran?: number; laba_bersih?: number; piutang?: number };
    bebanPerAkun: { akun: string; total: number; jml: number }[];
    arusKasPerMetode: { metode_bayar: string; kas_masuk: number; kas_keluar: number }[];
    piutangs: { id: number; no_kwitansi: string; tanggal_bayar: string | null; nama_pasien: string; nama_jaminan: string; sisa_piutang: number; status: string }[];
    aging: { '0_30': number; '31_60': number; gt_60: number };
}

const rp = (n: number) => `Rp ${Math.round(n || 0).toLocaleString('id-ID')}`;

export default function LaporanKeuanganIndex({
    tgl_awal,
    tgl_akhir,
    summary,
    bebanPerAkun,
    arusKasPerMetode,
    piutangs,
    aging,
}: Props) {
    const [tab, setTab] = useState<'laba_rugi' | 'arus_kas' | 'piutang'>('laba_rugi');

    const visit = (awal: string, akhir: string) => {
        router.get('/rilt/keuangan/laporan', { tgl_awal: awal, tgl_akhir: akhir }, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Laporan Keuangan Lengkap"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Laporan Keuangan' },
            ]}
        >
            <Head title="Laporan Keuangan Lengkap" />
            <div className="space-y-4">
                <PageCard
                    title="Periode & Ekspor Laporan"
                    actions={
                        <div className="flex gap-2">
                            <a
                                href={`/keuangan/print/laporan?tgl_awal=${tgl_awal}&tgl_akhir=${tgl_akhir}`}
                                target="_blank"
                                rel="noreferrer"
                                className={riltButtonPrimaryClass}
                            >
                                Cetak PDF
                            </a>
                            <a
                                href={`/keuangan/export/csv?tgl_awal=${tgl_awal}&tgl_akhir=${tgl_akhir}`}
                                className={riltButtonSecondaryClass}
                            >
                                Export CSV
                            </a>
                        </div>
                    }
                >
                    <div className="flex flex-wrap items-center gap-2">
                        <input type="date" value={tgl_awal} onChange={(e) => visit(e.target.value, tgl_akhir)} className={`${riltInputClass} max-w-[170px]`} />
                        <input type="date" value={tgl_akhir} onChange={(e) => visit(tgl_awal, e.target.value)} className={`${riltInputClass} max-w-[170px]`} />
                    </div>
                </PageCard>

                <div className="flex gap-2">
                    <button type="button" onClick={() => setTab('laba_rugi')} className={tab === 'laba_rugi' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                        Laba Rugi
                    </button>
                    <button type="button" onClick={() => setTab('arus_kas')} className={tab === 'arus_kas' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                        Arus Kas
                    </button>
                    <button type="button" onClick={() => setTab('piutang')} className={tab === 'piutang' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                        Aging Piutang ({piutangs.length})
                    </button>
                </div>

                {tab === 'laba_rugi' && (
                    <PageCard title="Ringkasan Laba Rugi & Beban Per Akun">
                        <div className="mb-4 grid grid-cols-3 gap-3 text-sm">
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">Pendapatan</div><div className="font-bold text-emerald-600">{rp(summary.pendapatan ?? 0)}</div></div>
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">Pengeluaran</div><div className="font-bold text-red-600">{rp(summary.pengeluaran ?? 0)}</div></div>
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">Laba Bersih</div><div className="font-bold text-blue-600">{rp(summary.laba_bersih ?? 0)}</div></div>
                        </div>
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b text-xs uppercase text-slate-500">
                                        <th className="p-2">Akun Beban</th>
                                        <th className="p-2 text-right">Jml Tx</th>
                                        <th className="p-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {bebanPerAkun.map((b, i) => (
                                        <tr key={i} className="border-b">
                                            <td className="p-2">{b.akun}</td>
                                            <td className="p-2 text-right text-xs">{b.jml}</td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(b.total)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                )}

                {tab === 'arus_kas' && (
                    <PageCard title="Arus Kas per Metode Pembayaran">
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b text-xs uppercase text-slate-500">
                                        <th className="p-2">Metode</th>
                                        <th className="p-2 text-right">Kas Masuk</th>
                                        <th className="p-2 text-right">Kas Keluar</th>
                                        <th className="p-2 text-right">Net</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {arusKasPerMetode.map((a, i) => (
                                        <tr key={i} className="border-b">
                                            <td className="p-2 font-medium">{a.metode_bayar}</td>
                                            <td className="p-2 text-right font-mono text-xs text-emerald-600">{rp(a.kas_masuk)}</td>
                                            <td className="p-2 text-right font-mono text-xs text-red-600">{rp(a.kas_keluar)}</td>
                                            <td className="p-2 text-right font-mono text-xs font-semibold">{rp(a.kas_masuk - a.kas_keluar)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                )}

                {tab === 'piutang' && (
                    <PageCard title="Aging Piutang">
                        <div className="mb-4 grid grid-cols-3 gap-3 text-sm">
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">0 - 30 Hari</div><div className="font-bold">{rp(aging['0_30'])}</div></div>
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">31 - 60 Hari</div><div className="font-bold text-amber-600">{rp(aging['31_60'])}</div></div>
                            <div className="rounded border p-3"><div className="text-xs text-slate-500">&gt; 60 Hari</div><div className="font-bold text-red-600">{rp(aging.gt_60)}</div></div>
                        </div>
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b text-xs uppercase text-slate-500">
                                        <th className="p-2">Kwitansi</th>
                                        <th className="p-2">Pasien / Jaminan</th>
                                        <th className="p-2 text-right">Sisa Piutang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {piutangs.map((p) => (
                                        <tr key={p.id} className="border-b">
                                            <td className="p-2 font-mono text-xs">{p.no_kwitansi} ({p.tanggal_bayar})</td>
                                            <td className="p-2 text-xs">{p.nama_pasien} • {p.nama_jaminan}</td>
                                            <td className="p-2 text-right font-mono text-xs text-amber-600">{rp(p.sisa_piutang)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                )}
            </div>
        </AppLayout>
    );
}
