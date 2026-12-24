import { Head, Link, router } from '@inertiajs/react';
import React, { useMemo, useState } from 'react';
import { Badge, Button, EmptyState, PageCard, riltInputClass } from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';

interface SumberMap {
    rajal: number;
    igd: number;
    ranap: number;
    apotek: number;
}

interface TopUnitRow {
    nama_unit: string;
    jumlah_kunjungan: number;
    total_omzet: number;
}

interface TopDokterRow {
    nama_dokter: string;
    jumlah_pasien: number;
    total_omzet: number;
}

interface PerJaminanRow {
    nama_jaminan: string;
    jumlah_kunjungan: number;
}

interface SummaryData {
    jumlah_kunjungan: number;
    total_billing_layanan: number;
    total_billing_farmasi: number;
    total_tagihan_kasir: number;
    total_kas_masuk_kasir: number;
    total_piutang_periode: number;
    total_piutang_aktif: number;
    jumlah_transaksi_kasir: number;
    total_pemasukan_jurnal: number;
    total_pemasukan_non_kasir: number;
    total_pengeluaran_jurnal: number;
    total_payroll_dibayar: number;
    total_payroll_belum_bayar: number;
    pendapatan_bruto: number;
    total_beban: number;
    surplus_defisit: number;
    rata_rata_revenue: number;
    pendapatan_per_sumber: SumberMap;
    top_units: TopUnitRow[];
    top_dokters: TopDokterRow[];
    per_jaminan: PerJaminanRow[];
}

interface TrenData {
    labels: string[];
    pendapatan: number[];
    pengeluaran: number[];
}

interface Props {
    preset: string;
    tgl_awal: string;
    tgl_akhir: string;
    summary: SummaryData;
    tren: TrenData;
}

const PRESETS: { key: string; label: string }[] = [
    { key: 'hari_ini', label: 'Hari Ini' },
    { key: '7_hari', label: '7 Hari' },
    { key: 'bulan_ini', label: 'Bulan Ini' },
    { key: 'triwulan', label: 'Triwulan' },
    { key: 'tahun_ini', label: 'Tahun Ini' },
];

const SUMBER_META: { key: keyof SumberMap; label: string; color: string }[] = [
    { key: 'rajal', label: 'Rawat Jalan', color: 'bg-sky-500' },
    { key: 'igd', label: 'IGD', color: 'bg-amber-500' },
    { key: 'ranap', label: 'Rawat Inap', color: 'bg-emerald-500' },
    { key: 'apotek', label: 'Apotek / Farmasi', color: 'bg-violet-500' },
];

const rp = (n: number | undefined | null) =>
    `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function EksekutifDashboard({
    preset,
    tgl_awal,
    tgl_akhir,
    summary,
    tren,
}: Props) {
    const [awal, setAwal] = useState(tgl_awal);
    const [akhir, setAkhir] = useState(tgl_akhir);
    const [loading, setLoading] = useState(false);

    const applyPreset = (key: string) => {
        router.get(
            '/rilt/keuangan/dashboard',
            { preset: key },
            {
                preserveState: false,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );
    };

    const applyRange = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/keuangan/dashboard',
            { preset: 'custom', tgl_awal: awal, tgl_akhir: akhir },
            {
                preserveState: true,
                onStart: () => setLoading(true),
                onFinish: () => setLoading(false),
            },
        );
    };

    const isSurplus = (summary.surplus_defisit ?? 0) >= 0;

    const totalSumber = useMemo(() => {
        const s = summary.pendapatan_per_sumber;
        return (s?.rajal ?? 0) + (s?.igd ?? 0) + (s?.ranap ?? 0) + (s?.apotek ?? 0);
    }, [summary.pendapatan_per_sumber]);

    const trenRows = useMemo(() => {
        const labels = tren?.labels ?? [];
        const pendapatan = tren?.pendapatan ?? [];
        const pengeluaran = tren?.pengeluaran ?? [];
        return labels.map((label, idx) => ({
            label,
            pendapatan: Number(pendapatan[idx] ?? 0),
            pengeluaran: Number(pengeluaran[idx] ?? 0),
        }));
    }, [tren]);

    const maxTrenVal = useMemo(() => {
        const peak = trenRows.reduce(
            (m, r) => Math.max(m, r.pendapatan, r.pengeluaran),
            0,
        );
        return peak > 0 ? peak : 1;
    }, [trenRows]);

    const totalKunjunganJaminan = useMemo(
        () =>
            (summary.per_jaminan ?? []).reduce(
                (acc, r) => acc + Number(r.jumlah_kunjungan ?? 0),
                0,
            ),
        [summary.per_jaminan],
    );

    return (
        <AppLayout
            title="Eksekutif Dashboard Keuangan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Eksekutif Dashboard' },
            ]}
        >
            <Head title="Eksekutif Dashboard Keuangan" />

            <div className="space-y-4">
                {/* Filter Periode */}
                <PageCard
                    title="Periode Analisis"
                    subtitle={`Menampilkan ringkasan periode ${tgl_awal} s/d ${tgl_akhir}`}
                    actions={
                        <div className="flex flex-wrap gap-1.5">
                            {PRESETS.map((p) => (
                                <Button
                                    key={p.key}
                                    size="sm"
                                    variant={preset === p.key ? 'primary' : 'secondary'}
                                    onClick={() => applyPreset(p.key)}
                                    disabled={loading}
                                >
                                    {p.label}
                                </Button>
                            ))}
                        </div>
                    }
                >
                    <form onSubmit={applyRange} className="flex flex-wrap items-end gap-2">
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
                            Terapkan
                        </Button>
                    </form>
                </PageCard>

                {/* 4 KPI Cards */}
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            Pendapatan Bruto
                        </div>
                        <div className="mt-1 text-xl font-bold text-emerald-900 dark:text-emerald-100">
                            {rp(summary.pendapatan_bruto)}
                        </div>
                        <div className="mt-1.5 flex items-center justify-between text-[11px] text-emerald-700/80 dark:text-emerald-300/80">
                            <span>Kasir lunas: {rp(summary.total_kas_masuk_kasir)}</span>
                        </div>
                        <Link
                            href="/rilt/keuangan/transaksi-kasir"
                            className="mt-2 inline-block text-[11px] font-medium text-emerald-800 hover:underline dark:text-emerald-200"
                        >
                            Buka Transaksi Kasir &rarr;
                        </Link>
                    </div>

                    <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                        <div className="text-xs font-medium text-rose-700 dark:text-rose-300">
                            Total Beban &amp; Pengeluaran
                        </div>
                        <div className="mt-1 text-xl font-bold text-rose-900 dark:text-rose-100">
                            {rp(summary.total_beban)}
                        </div>
                        <div className="mt-1.5 text-[11px] text-rose-700/80 dark:text-rose-300/80">
                            Payroll dibayar: {rp(summary.total_payroll_dibayar)}
                        </div>
                        <Link
                            href="/rilt/keuangan/manajemen"
                            className="mt-2 inline-block text-[11px] font-medium text-rose-800 hover:underline dark:text-rose-200"
                        >
                            Buka Manajemen Keuangan &rarr;
                        </Link>
                    </div>

                    <div
                        className={`rounded-xl border p-4 ${
                            isSurplus
                                ? 'border-sky-200 bg-sky-50/70 dark:border-sky-900/60 dark:bg-sky-950/30'
                                : 'border-amber-200 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/30'
                        }`}
                    >
                        <div
                            className={`text-xs font-medium ${
                                isSurplus
                                    ? 'text-sky-700 dark:text-sky-300'
                                    : 'text-amber-700 dark:text-amber-300'
                            }`}
                        >
                            {isSurplus ? 'Surplus Operasional' : 'Defisit Operasional'}
                        </div>
                        <div
                            className={`mt-1 text-xl font-bold ${
                                isSurplus
                                    ? 'text-sky-900 dark:text-sky-100'
                                    : 'text-amber-900 dark:text-amber-100'
                            }`}
                        >
                            {rp(summary.surplus_defisit)}
                        </div>
                        <div
                            className={`mt-1.5 text-[11px] ${
                                isSurplus
                                    ? 'text-sky-700/80 dark:text-sky-300/80'
                                    : 'text-amber-700/80 dark:text-amber-300/80'
                            }`}
                        >
                            Rata-rata/Kunjungan: {rp(summary.rata_rata_revenue)}
                        </div>
                        <Link
                            href={`/rilt/keuangan/laporan?tgl_awal=${encodeURIComponent(tgl_awal)}&tgl_akhir=${encodeURIComponent(tgl_akhir)}`}
                            className={`mt-2 inline-block text-[11px] font-medium hover:underline ${
                                isSurplus
                                    ? 'text-sky-800 dark:text-sky-200'
                                    : 'text-amber-800 dark:text-amber-200'
                            }`}
                        >
                            Lihat Laporan Laba Rugi &rarr;
                        </Link>
                    </div>

                    <div className="rounded-xl border border-violet-200 bg-violet-50/70 p-4 dark:border-violet-900/60 dark:bg-violet-950/30">
                        <div className="text-xs font-medium text-violet-700 dark:text-violet-300">
                            Piutang Aktif / Klaim
                        </div>
                        <div className="mt-1 text-xl font-bold text-violet-900 dark:text-violet-100">
                            {rp(summary.total_piutang_aktif)}
                        </div>
                        <div className="mt-1.5 text-[11px] text-violet-700/80 dark:text-violet-300/80">
                            {summary.jumlah_kunjungan.toLocaleString('id-ID')} kunjungan &bull;{' '}
                            {summary.jumlah_transaksi_kasir.toLocaleString('id-ID')} kwitansi
                        </div>
                        <Link
                            href="/rilt/keuangan/manajemen?tab=piutang"
                            className="mt-2 inline-block text-[11px] font-medium text-violet-800 hover:underline dark:text-violet-200"
                        >
                            Kelola Piutang &rarr;
                        </Link>
                    </div>
                </div>

                {/* Trend Chart + Source Breakdown */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-12">
                    <PageCard
                        title="Tren Harian Pendapatan vs Pengeluaran"
                        subtitle={`${trenRows.length} titik hari`}
                        className="lg:col-span-8"
                    >
                        {trenRows.length === 0 ? (
                            <EmptyState
                                title="Belum ada data tren"
                                description="Tidak ada transaksi atau billing layanan pada rentang tanggal ini."
                            />
                        ) : (
                            <div className="space-y-3">
                                <div className="flex items-center gap-4 text-[11px] text-slate-600 dark:text-slate-300">
                                    <span className="inline-flex items-center gap-1.5">
                                        <span className="h-2.5 w-2.5 rounded-sm bg-emerald-500" />
                                        Pendapatan
                                    </span>
                                    <span className="inline-flex items-center gap-1.5">
                                        <span className="h-2.5 w-2.5 rounded-sm bg-rose-500" />
                                        Pengeluaran
                                    </span>
                                </div>
                                <div className="overflow-x-auto pb-2">
                                    <div
                                        className="flex h-48 items-end gap-1.5"
                                        style={{ minWidth: `${Math.max(trenRows.length * 22, 320)}px` }}
                                    >
                                        {trenRows.map((row) => {
                                            const hIn = Math.max(
                                                row.pendapatan > 0 ? 4 : 0,
                                                Math.round((row.pendapatan / maxTrenVal) * 160),
                                            );
                                            const hOut = Math.max(
                                                row.pengeluaran > 0 ? 4 : 0,
                                                Math.round((row.pengeluaran / maxTrenVal) * 160),
                                            );
                                            return (
                                                <div
                                                    key={row.label}
                                                    className="group flex flex-1 flex-col items-center gap-1"
                                                    title={`${row.label}\nPendapatan: ${rp(row.pendapatan)}\nPengeluaran: ${rp(row.pengeluaran)}`}
                                                >
                                                    <div className="flex h-40 w-full items-end justify-center gap-0.5">
                                                        <div
                                                            className="w-2.5 rounded-t bg-emerald-500/90 transition group-hover:bg-emerald-400"
                                                            style={{ height: `${hIn}px` }}
                                                        />
                                                        <div
                                                            className="w-2.5 rounded-t bg-rose-500/90 transition group-hover:bg-rose-400"
                                                            style={{ height: `${hOut}px` }}
                                                        />
                                                    </div>
                                                    <span className="text-[9px] text-slate-400">
                                                        {row.label}
                                                    </span>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            </div>
                        )}
                    </PageCard>

                    <PageCard
                        title="Komposisi Pendapatan per Layanan"
                        subtitle={`Total: ${rp(totalSumber)}`}
                        className="lg:col-span-4"
                    >
                        <div className="space-y-3">
                            {SUMBER_META.map((s) => {
                                const val = Number(summary.pendapatan_per_sumber?.[s.key] ?? 0);
                                const pct = totalSumber > 0 ? Math.round((val / totalSumber) * 100) : 0;
                                return (
                                    <div key={s.key} className="space-y-1">
                                        <div className="flex items-center justify-between text-xs">
                                            <span className="font-medium text-slate-700 dark:text-slate-200">
                                                {s.label}
                                            </span>
                                            <span className="font-mono text-[11px] text-slate-600 dark:text-slate-300">
                                                {rp(val)} ({pct}%)
                                            </span>
                                        </div>
                                        <div className="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                            <div
                                                className={`h-full rounded-full ${s.color}`}
                                                style={{ width: `${pct}%` }}
                                            />
                                        </div>
                                    </div>
                                );
                            })}
                        </div>

                        {(summary.per_jaminan ?? []).length > 0 && (
                            <div className="mt-5 border-t border-slate-200 pt-3 dark:border-slate-800">
                                <div className="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Komposisi Kunjungan per Penjamin
                                </div>
                                <div className="flex flex-wrap gap-1.5">
                                    {summary.per_jaminan.map((j) => {
                                        const pct =
                                            totalKunjunganJaminan > 0
                                                ? Math.round((j.jumlah_kunjungan / totalKunjunganJaminan) * 100)
                                                : 0;
                                        return (
                                            <Badge key={j.nama_jaminan} variant="neutral">
                                                {j.nama_jaminan}: {j.jumlah_kunjungan} ({pct}%)
                                            </Badge>
                                        );
                                    })}
                                </div>
                            </div>
                        )}
                    </PageCard>
                </div>

                {/* Top 5 Units & Top 5 Dokters */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title="Top 5 Unit / Poliklinik" noPadding>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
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
                                                <td className="px-4 py-2.5 font-medium text-slate-800 dark:text-slate-100">
                                                    {u.nama_unit}
                                                </td>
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
                        </div>
                    </PageCard>

                    <PageCard title="Top 5 Dokter / Pelaksana" noPadding>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-4 py-2.5">Dokter / Pelaksana</th>
                                        <th className="px-4 py-2.5 text-center">Pasien</th>
                                        <th className="px-4 py-2.5 text-right">Omzet Layanan</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {(summary.top_dokters ?? []).length === 0 ? (
                                        <tr>
                                            <td colSpan={3} className="p-6 text-center text-slate-500">
                                                Belum ada data omzet dokter.
                                            </td>
                                        </tr>
                                    ) : (
                                        summary.top_dokters.map((d) => (
                                            <tr key={d.nama_dokter}>
                                                <td className="px-4 py-2.5 font-medium text-slate-800 dark:text-slate-100">
                                                    {d.nama_dokter}
                                                </td>
                                                <td className="px-4 py-2.5 text-center font-mono">
                                                    {Number(d.jumlah_pasien).toLocaleString('id-ID')}
                                                </td>
                                                <td className="px-4 py-2.5 text-right font-mono font-semibold">
                                                    {rp(d.total_omzet)}
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
