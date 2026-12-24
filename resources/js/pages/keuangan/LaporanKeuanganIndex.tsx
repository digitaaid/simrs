import { Head, router } from '@inertiajs/react';
import React, { useMemo, useState } from 'react';
import { Badge, Button, PageCard, riltInputClass } from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';

interface SummaryData {
    pendapatan_bruto: number;
    total_beban: number;
    surplus_defisit: number;
    total_piutang_aktif: number;
    total_pemasukan_non_kasir: number;
    pendapatan_per_sumber: {
        rajal: number;
        igd: number;
        ranap: number;
        apotek: number;
    };
    top_units: { nama_unit: string; jumlah_kunjungan: number; total_omzet: number }[];
    per_metode: { metode_bayar: string; trx: number; total: number }[];
}

interface BebanRow {
    akun: string;
    total: number;
    jml: number;
}

interface ArusKasRow {
    metode_bayar: string;
    kas_masuk: number;
    kas_keluar: number;
}

interface PiutangRow {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    umur_hari: number;
    nama_pasien: string;
    nama_jaminan: string | null;
    metode_bayar: string | null;
    sisa_piutang: number;
    status: string;
}

interface Props {
    tgl_awal: string;
    tgl_akhir: string;
    summary: SummaryData;
    bebanPerAkun: BebanRow[];
    arusKasPerMetode: ArusKasRow[];
    piutangs: PiutangRow[];
    aging: { '0_30': number; '31_60': number; gt_60: number };
}

type TabKey = 'labarugi' | 'aruskas' | 'piutang' | 'unit_penjamin';

const rp = (n: number | undefined | null) =>
    `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function LaporanKeuanganIndex({
    tgl_awal,
    tgl_akhir,
    summary,
    bebanPerAkun,
    arusKasPerMetode,
    piutangs,
    aging,
}: Props) {
    const [tab, setTab] = useState<TabKey>('labarugi');
    const [awal, setAwal] = useState(tgl_awal);
    const [akhir, setAkhir] = useState(tgl_akhir);
    const [loading, setLoading] = useState(false);

    const applyFilter = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/keuangan/laporan',
            { tgl_awal: awal, tgl_akhir: akhir },
            {
                preserveState: true,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );
    };

    const totalArusMasuk = useMemo(
        () => arusKasPerMetode.reduce((s, r) => s + Number(r.kas_masuk ?? 0), 0),
        [arusKasPerMetode],
    );
    const totalArusKeluar = useMemo(
        () => arusKasPerMetode.reduce((s, r) => s + Number(r.kas_keluar ?? 0), 0),
        [arusKasPerMetode],
    );

    const pendapatanItems = [
        { kode: '4-101', nama: 'Pendapatan Rawat Jalan', nilai: summary.pendapatan_per_sumber?.rajal ?? 0 },
        { kode: '4-102', nama: 'Pendapatan IGD', nilai: summary.pendapatan_per_sumber?.igd ?? 0 },
        { kode: '4-103', nama: 'Pendapatan Rawat Inap', nilai: summary.pendapatan_per_sumber?.ranap ?? 0 },
        { kode: '4-104', nama: 'Pendapatan Apotek / Farmasi', nilai: summary.pendapatan_per_sumber?.apotek ?? 0 },
        { kode: '4-201', nama: 'Pemasukan Non-Kasir / Lainnya', nilai: summary.total_pemasukan_non_kasir ?? 0 },
    ];

    const totalPendapatanA = pendapatanItems.reduce((s, i) => s + Number(i.nilai), 0);
    const totalBebanB = bebanPerAkun.reduce((s, b) => s + Number(b.total), 0);
    const surplus = summary.surplus_defisit ?? totalPendapatanA - totalBebanB;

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
                    title="Laporan Keuangan Lengkap"
                    subtitle={`Periode ${tgl_awal} s/d ${tgl_akhir}`}
                    actions={
                        <Button variant="secondary" size="sm" onClick={() => window.print()}>
                            Cetak Halaman
                        </Button>
                    }
                >
                    <form onSubmit={applyFilter} className="mb-4 flex flex-wrap items-end gap-2">
                        <div>
                            <label className="mb-1 block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                Tanggal Awal
                            </label>
                            <input
                                type="date"
                                value={awal}
                                onChange={(e) => setAwal(e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <div>
                            <label className="mb-1 block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                value={akhir}
                                onChange={(e) => setAkhir(e.target.value)}
                                className={riltInputClass}
                            />
                        </div>
                        <Button type="submit" variant="primary" loading={loading}>
                            Tampilkan
                        </Button>
                    </form>

                    {/* Tabs */}
                    <div className="flex flex-wrap gap-1.5 border-t border-slate-200 pt-3 dark:border-slate-800">
                        {(
                            [
                                ['labarugi', 'Laba Rugi'],
                                ['aruskas', 'Arus Kas'],
                                ['piutang', `Aging Piutang (${piutangs.length})`],
                                ['unit_penjamin', 'Pendapatan Unit & Penjamin'],
                            ] as [TabKey, string][]
                        ).map(([key, label]) => (
                            <Button
                                key={key}
                                size="sm"
                                variant={tab === key ? 'primary' : 'secondary'}
                                onClick={() => setTab(key)}
                            >
                                {label}
                            </Button>
                        ))}
                    </div>
                </PageCard>

                {/* Tab: Laba Rugi */}
                {tab === 'labarugi' && (
                    <div className="space-y-4">
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                                <div className="text-xs text-emerald-700 dark:text-emerald-300">Pendapatan Bruto</div>
                                <div className="mt-1 text-lg font-bold text-emerald-900 dark:text-emerald-100">
                                    {rp(summary.pendapatan_bruto)}
                                </div>
                            </div>
                            <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                                <div className="text-xs text-rose-700 dark:text-rose-300">Total Beban</div>
                                <div className="mt-1 text-lg font-bold text-rose-900 dark:text-rose-100">
                                    {rp(summary.total_beban)}
                                </div>
                            </div>
                            <div
                                className={`rounded-xl border p-4 ${
                                    surplus >= 0
                                        ? 'border-sky-200 bg-sky-50/70 dark:border-sky-900/60 dark:bg-sky-950/30'
                                        : 'border-amber-200 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/30'
                                }`}
                            >
                                <div className="text-xs text-slate-700 dark:text-slate-300">
                                    {surplus >= 0 ? 'Surplus (Laba Bersih)' : 'Defisit'}
                                </div>
                                <div className="mt-1 text-lg font-bold text-slate-900 dark:text-slate-100">
                                    {rp(surplus)}
                                </div>
                            </div>
                            <div className="rounded-xl border border-violet-200 bg-violet-50/70 p-4 dark:border-violet-900/60 dark:bg-violet-950/30">
                                <div className="text-xs text-violet-700 dark:text-violet-300">Piutang Aktif</div>
                                <div className="mt-1 text-lg font-bold text-violet-900 dark:text-violet-100">
                                    {rp(summary.total_piutang_aktif)}
                                </div>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                            <PageCard title="A. Rincian Pendapatan" noPadding>
                                <table className="w-full text-left text-xs">
                                    <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                        <tr>
                                            <th className="px-4 py-2.5">Akun</th>
                                            <th className="px-4 py-2.5 text-right">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                        {pendapatanItems.map((item) => (
                                            <tr key={item.kode}>
                                                <td className="px-4 py-2.5">
                                                    <span className="mr-2 font-mono text-[11px] text-slate-400">
                                                        {item.kode}
                                                    </span>
                                                    <span className="font-medium text-slate-800 dark:text-slate-100">
                                                        {item.nama}
                                                    </span>
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono">
                                                    {rp(item.nilai)}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                    <tfoot className="border-t-2 border-slate-200 bg-emerald-50/50 font-semibold dark:border-slate-700 dark:bg-emerald-950/20">
                                        <tr>
                                            <td className="px-4 py-2.5">TOTAL PENDAPATAN (A)</td>
                                            <td className="px-4 py-2.5 text-right font-mono text-emerald-700 dark:text-emerald-300">
                                                {rp(totalPendapatanA)}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </PageCard>

                            <PageCard title="B. Rincian Beban per Akun" noPadding>
                                <table className="w-full text-left text-xs">
                                    <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                        <tr>
                                            <th className="px-4 py-2.5">Akun Beban</th>
                                            <th className="px-4 py-2.5 text-center">Trx</th>
                                            <th className="px-4 py-2.5 text-right">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                        {bebanPerAkun.length === 0 ? (
                                            <tr>
                                                <td colSpan={3} className="p-6 text-center text-slate-500">
                                                    Belum ada beban tercatat pada periode ini.
                                                </td>
                                            </tr>
                                        ) : (
                                            bebanPerAkun.map((b) => (
                                                <tr key={b.akun}>
                                                    <td className="px-4 py-2.5 font-medium text-slate-800 dark:text-slate-100">
                                                        {b.akun}
                                                    </td>
                                                    <td className="px-4 py-2.5 text-center font-mono">
                                                        {b.jml}
                                                    </td>
                                                    <td className="px-4 py-2.5 text-right font-mono">
                                                        {rp(b.total)}
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                    <tfoot className="border-t-2 border-slate-200 bg-rose-50/50 font-semibold dark:border-slate-700 dark:bg-rose-950/20">
                                        <tr>
                                            <td colSpan={2} className="px-4 py-2.5">
                                                TOTAL BEBAN (B)
                                            </td>
                                            <td className="px-4 py-2.5 text-right font-mono text-rose-700 dark:text-rose-300">
                                                {rp(totalBebanB)}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </PageCard>
                        </div>
                    </div>
                )}

                {/* Tab: Arus Kas */}
                {tab === 'aruskas' && (
                    <PageCard title="Arus Kas per Metode Pembayaran" noPadding>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-4 py-2.5">Metode</th>
                                        <th className="px-4 py-2.5 text-right">Kas Masuk</th>
                                        <th className="px-4 py-2.5 text-right">Kas Keluar</th>
                                        <th className="px-4 py-2.5 text-right">Arus Bersih (Net)</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {arusKasPerMetode.length === 0 ? (
                                        <tr>
                                            <td colSpan={4} className="p-6 text-center text-slate-500">
                                                Belum ada pergerakan arus kas pada periode ini.
                                            </td>
                                        </tr>
                                    ) : (
                                        arusKasPerMetode.map((row) => (
                                            <tr key={row.metode_bayar}>
                                                <td className="px-4 py-2.5 font-semibold">{row.metode_bayar}</td>
                                                <td className="px-4 py-2.5 text-right font-mono text-emerald-700 dark:text-emerald-300">
                                                    {rp(row.kas_masuk)}
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono text-rose-700 dark:text-rose-300">
                                                    {rp(row.kas_keluar)}
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono font-semibold">
                                                    {rp(row.kas_masuk - row.kas_keluar)}
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                                <tfoot className="border-t-2 border-slate-200 bg-slate-50 font-semibold dark:border-slate-700 dark:bg-slate-800/60">
                                    <tr>
                                        <td className="px-4 py-2.5">TOTAL ARUS KAS</td>
                                        <td className="px-4 py-2.5 text-right font-mono text-emerald-700 dark:text-emerald-300">
                                            {rp(totalArusMasuk)}
                                        </td>
                                        <td className="px-4 py-2.5 text-right font-mono text-rose-700 dark:text-rose-300">
                                            {rp(totalArusKeluar)}
                                        </td>
                                        <td className="px-4 py-2.5 text-right font-mono">
                                            {rp(totalArusMasuk - totalArusKeluar)}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </PageCard>
                )}

                {/* Tab: Aging Piutang */}
                {tab === 'piutang' && (
                    <div className="space-y-4">
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                                <div className="text-xs text-emerald-700 dark:text-emerald-300">0–30 Hari</div>
                                <div className="mt-1 text-lg font-bold text-emerald-900 dark:text-emerald-100">
                                    {rp(aging['0_30'])}
                                </div>
                            </div>
                            <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                                <div className="text-xs text-amber-700 dark:text-amber-300">31–60 Hari</div>
                                <div className="mt-1 text-lg font-bold text-amber-900 dark:text-amber-100">
                                    {rp(aging['31_60'])}
                                </div>
                            </div>
                            <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                                <div className="text-xs text-rose-700 dark:text-rose-300">&gt; 60 Hari</div>
                                <div className="mt-1 text-lg font-bold text-rose-900 dark:text-rose-100">
                                    {rp(aging.gt_60)}
                                </div>
                            </div>
                        </div>

                        <PageCard title="Daftar Aging Piutang Aktif" noPadding>
                            <div className="overflow-x-auto">
                                <table className="w-full text-left text-xs">
                                    <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                        <tr>
                                            <th className="px-4 py-2.5">Kwitansi</th>
                                            <th className="px-4 py-2.5">Tanggal</th>
                                            <th className="px-4 py-2.5 text-center">Umur</th>
                                            <th className="px-4 py-2.5">Pasien / Jaminan</th>
                                            <th className="px-4 py-2.5">Metode</th>
                                            <th className="px-4 py-2.5 text-right">Sisa Piutang</th>
                                            <th className="px-4 py-2.5">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                        {piutangs.length === 0 ? (
                                            <tr>
                                                <td colSpan={7} className="p-6 text-center text-slate-500">
                                                    Tidak ada piutang aktif.
                                                </td>
                                            </tr>
                                        ) : (
                                            piutangs.map((p) => (
                                                <tr key={p.id}>
                                                    <td className="px-4 py-2.5 font-mono font-semibold">
                                                        {p.no_kwitansi}
                                                    </td>
                                                    <td className="px-4 py-2.5">{p.tanggal_bayar || '—'}</td>
                                                    <td className="px-4 py-2.5 text-center">
                                                        <Badge
                                                            variant={
                                                                p.umur_hari > 60
                                                                    ? 'danger'
                                                                    : p.umur_hari > 30
                                                                      ? 'warning'
                                                                      : 'success'
                                                            }
                                                        >
                                                            {p.umur_hari} hr
                                                        </Badge>
                                                    </td>
                                                    <td className="px-4 py-2.5">
                                                        <div className="font-medium">{p.nama_pasien}</div>
                                                        <div className="text-[11px] text-slate-500">
                                                            {p.nama_jaminan || 'Umum'}
                                                        </div>
                                                    </td>
                                                    <td className="px-4 py-2.5">{p.metode_bayar || '—'}</td>
                                                    <td className="px-4 py-2.5 text-right font-mono font-semibold">
                                                        {rp(p.sisa_piutang)}
                                                    </td>
                                                    <td className="px-4 py-2.5">
                                                        <Badge variant={p.status === 'SEBAGIAN' ? 'warning' : 'danger'}>
                                                            {p.status}
                                                        </Badge>
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </PageCard>
                    </div>
                )}

                {/* Tab: Pendapatan Unit & Penjamin */}
                {tab === 'unit_penjamin' && (
                    <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <PageCard title="Omzet per Unit / Poliklinik" noPadding>
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-4 py-2.5">Unit / Poli</th>
                                        <th className="px-4 py-2.5 text-center">Kunjungan</th>
                                        <th className="px-4 py-2.5 text-right">Omzet Layanan</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {(summary.top_units ?? []).length === 0 ? (
                                        <tr>
                                            <td colSpan={3} className="p-6 text-center text-slate-500">
                                                Belum ada data omzet unit.
                                            </td>
                                        </tr>
                                    ) : (
                                        summary.top_units.map((u) => (
                                            <tr key={u.nama_unit}>
                                                <td className="px-4 py-2.5 font-medium">{u.nama_unit}</td>
                                                <td className="px-4 py-2.5 text-center font-mono">
                                                    {Number(u.jumlah_kunjungan).toLocaleString('id-ID')}
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono font-semibold">
                                                    {rp(u.total_omzet)}
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </PageCard>

                        <PageCard title="Realisasi Kasir per Metode" noPadding>
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-4 py-2.5">Metode</th>
                                        <th className="px-4 py-2.5 text-center">Transaksi</th>
                                        <th className="px-4 py-2.5 text-right">Total Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {(summary.per_metode ?? []).length === 0 ? (
                                        <tr>
                                            <td colSpan={3} className="p-6 text-center text-slate-500">
                                                Belum ada transaksi kasir pada periode ini.
                                            </td>
                                        </tr>
                                    ) : (
                                        summary.per_metode.map((m) => (
                                            <tr key={m.metode_bayar}>
                                                <td className="px-4 py-2.5 font-semibold">{m.metode_bayar}</td>
                                                <td className="px-4 py-2.5 text-center font-mono">
                                                    {Number(m.trx).toLocaleString('id-ID')}
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono font-semibold">
                                                    {rp(m.total)}
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </PageCard>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
