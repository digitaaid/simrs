import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface KpiData {
    period: { start_date: string; end_date: string; days: number };
    ranap_kpi: {
        total_bed: number;
        hari_perawatan: number;
        pasien_keluar: number;
        pasien_meninggal: number;
        lama_dirawat: number;
        bor: number;
        alos: number;
        toi: number;
        bto: number;
        ndr: number;
        gdr: number;
    };
    waiting_time: {
        total_antrian: number;
        task_lengkap: number;
        task_lengkap_pct: number;
        sync_bpjs_pct: number;
        sync_inacbg_pct: number;
        avg_admisi_menit: number;
        avg_tunggu_poli_menit: number;
        avg_layanan_dokter_menit: number;
        avg_tunggu_farmasi_menit: number;
        avg_total_menit: number;
    };
    kunjungan_summary: {
        total: number;
        bpjs: number;
        umum_lainnya: number;
        pasien_baru: number;
        pasien_lama: number;
        satusehat_synced: number;
        satusehat_pct: number;
        total_sep: number;
        top_units: { kode: string; nama: string; total: number }[];
        daily_trend: { tanggal: string; total: number; bpjs: number; umum: number }[];
    };
    keuangan_summary: {
        pemasukan: number;
        pengeluaran: number;
        surplus: number;
    };
}

interface Props {
    kpi: KpiData;
}

const formatRupiah = (amount: number): string =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);

function statusBadge(value: number, min: number, max: number): { label: string; cls: string } {
    if (value === 0) {
        return { label: 'Belum Ada Data', cls: 'bg-slate-100 text-slate-600' };
    }
    if (value >= min && value <= max) {
        return { label: 'Ideal', cls: 'bg-emerald-100 text-emerald-700' };
    }
    if (value < min) {
        return { label: 'Di Bawah Standar', cls: 'bg-amber-100 text-amber-700' };
    }
    return { label: 'Di Atas Standar', cls: 'bg-rose-100 text-rose-700' };
}

function formatDateIso(date: Date): string {
    return date.toISOString().slice(0, 10);
}

export default function DashboardKpi({ kpi }: Props) {
    const [startDate, setStartDate] = useState(kpi.period.start_date);
    const [endDate, setEndDate] = useState(kpi.period.end_date);

    const applyFilter = (start: string, end: string) => {
        router.get(
            '/rilt/dashboard-kpi',
            { start_date: start, end_date: end },
            { preserveState: true, replace: true }
        );
    };

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        applyFilter(startDate, endDate);
    };

    const setPreset = (days: number | 'month' | 'year') => {
        const today = new Date();
        let start: Date;
        if (days === 'month') {
            start = new Date(today.getFullYear(), today.getMonth(), 1);
        } else if (days === 'year') {
            start = new Date(today.getFullYear(), 0, 1);
        } else {
            start = new Date(today);
            start.setDate(today.getDate() - (days - 1));
        }
        const s = formatDateIso(start);
        const e = formatDateIso(today);
        setStartDate(s);
        setEndDate(e);
        applyFilter(s, e);
    };

    const borBadge = statusBadge(kpi.ranap_kpi.bor, 60, 85);
    const alosBadge = statusBadge(kpi.ranap_kpi.alos, 6, 9);
    const toiBadge = statusBadge(kpi.ranap_kpi.toi, 1, 3);
    const maxDaily = Math.max(1, ...kpi.kunjungan_summary.daily_trend.map((d) => d.total));
    const maxWaiting = Math.max(
        1,
        kpi.waiting_time.avg_admisi_menit,
        kpi.waiting_time.avg_tunggu_poli_menit,
        kpi.waiting_time.avg_layanan_dokter_menit,
        kpi.waiting_time.avg_tunggu_farmasi_menit
    );

    const waitingItems = [
        { label: 'Admisi (Task 1 → 3)', value: kpi.waiting_time.avg_admisi_menit, color: 'bg-sky-500' },
        { label: 'Tunggu Poli (Task 3 → 4)', value: kpi.waiting_time.avg_tunggu_poli_menit, color: 'bg-amber-500' },
        { label: 'Layanan Dokter (Task 4 → 5)', value: kpi.waiting_time.avg_layanan_dokter_menit, color: 'bg-emerald-500' },
        { label: 'Tunggu Farmasi (Task 5 → 7)', value: kpi.waiting_time.avg_tunggu_farmasi_menit, color: 'bg-indigo-500' },
    ];

    return (
        <AppLayout
            title="Dashboard KPI & Manajemen Mutu"
            breadcrumbs={[{ label: 'Dashboard', href: '/home' }, { label: 'KPI & Manajemen Mutu' }]}
        >
            <Head title="Dashboard KPI & Manajemen Mutu" />

            <div className="space-y-4">
                <PageCard title={`Filter Periode (${kpi.period.days} hari)`}>
                    <form onSubmit={handleSubmit} className="flex flex-wrap items-end gap-3 text-sm">
                        <div>
                            <label className="mb-1 block text-xs font-medium text-slate-600">Tanggal Mulai</label>
                            <input
                                type="date"
                                value={startDate}
                                onChange={(e) => setStartDate(e.target.value)}
                                className="rounded border border-slate-300 px-2.5 py-1.5 text-sm dark:border-slate-700 dark:bg-slate-800"
                            />
                        </div>
                        <div>
                            <label className="mb-1 block text-xs font-medium text-slate-600">Tanggal Akhir</label>
                            <input
                                type="date"
                                value={endDate}
                                onChange={(e) => setEndDate(e.target.value)}
                                className="rounded border border-slate-300 px-2.5 py-1.5 text-sm dark:border-slate-700 dark:bg-slate-800"
                            />
                        </div>
                        <button
                            type="submit"
                            className="rounded bg-blue-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-blue-700"
                        >
                            Terapkan
                        </button>
                        <div className="flex flex-wrap gap-1.5">
                            <button
                                type="button"
                                onClick={() => setPreset('month')}
                                className="rounded border px-2.5 py-1.5 text-xs hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                            >
                                Bulan Ini
                            </button>
                            <button
                                type="button"
                                onClick={() => setPreset(30)}
                                className="rounded border px-2.5 py-1.5 text-xs hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                            >
                                30 Hari
                            </button>
                            <button
                                type="button"
                                onClick={() => setPreset('year')}
                                className="rounded border px-2.5 py-1.5 text-xs hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"
                            >
                                Tahun Ini
                            </button>
                        </div>
                    </form>
                </PageCard>

                {/* Indikator Rawat Inap Kemenkes */}
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-lg border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-medium text-slate-500">BOR (Okupansi Bed)</span>
                            <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${borBadge.cls}`}>{borBadge.label}</span>
                        </div>
                        <div className="mt-2 text-2xl font-bold">{kpi.ranap_kpi.bor}%</div>
                        <div className="mt-1 text-xs text-slate-500">Standar Kemenkes: 60% – 85%</div>
                    </div>

                    <div className="rounded-lg border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-medium text-slate-500">ALOS (Rata-rata Rawat)</span>
                            <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${alosBadge.cls}`}>{alosBadge.label}</span>
                        </div>
                        <div className="mt-2 text-2xl font-bold">{kpi.ranap_kpi.alos} hari</div>
                        <div className="mt-1 text-xs text-slate-500">Standar Kemenkes: 6 – 9 hari</div>
                    </div>

                    <div className="rounded-lg border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-medium text-slate-500">TOI (Tenggang Bed)</span>
                            <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${toiBadge.cls}`}>{toiBadge.label}</span>
                        </div>
                        <div className="mt-2 text-2xl font-bold">{kpi.ranap_kpi.toi} hari</div>
                        <div className="mt-1 text-xs text-slate-500">Standar Kemenkes: 1 – 3 hari</div>
                    </div>

                    <div className="rounded-lg border bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-medium text-slate-500">BTO (Pemakaian Bed)</span>
                            <span className="rounded bg-blue-100 px-2 py-0.5 text-[11px] font-medium text-blue-700">Periode Ini</span>
                        </div>
                        <div className="mt-2 text-2xl font-bold">{kpi.ranap_kpi.bto}x</div>
                        <div className="mt-1 text-xs text-slate-500">
                            TT: {kpi.ranap_kpi.total_bed} | Keluar: {kpi.ranap_kpi.pasien_keluar} | HP: {kpi.ranap_kpi.hari_perawatan}
                        </div>
                    </div>
                </div>

                {/* NDR, GDR, Kunjungan & Bridging */}
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-6">
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">NDR (&ge;48 jam)</div>
                        <div className="text-lg font-semibold">{kpi.ranap_kpi.ndr}‰</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">GDR (Total)</div>
                        <div className="text-lg font-semibold">{kpi.ranap_kpi.gdr}‰</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Kunjungan</div>
                        <div className="text-lg font-semibold">{kpi.kunjungan_summary.total.toLocaleString('id-ID')}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">SEP Terbit</div>
                        <div className="text-lg font-semibold text-emerald-600">{kpi.kunjungan_summary.total_sep.toLocaleString('id-ID')}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Sync BPJS Antrian</div>
                        <div className="text-lg font-semibold text-blue-600">{kpi.waiting_time.sync_bpjs_pct}%</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Sync SatuSehat</div>
                        <div className="text-lg font-semibold text-teal-600">{kpi.kunjungan_summary.satusehat_pct}%</div>
                    </div>
                </div>

                {/* Waktu Tunggu & Ringkasan Keuangan */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title={`Waktu Tunggu Pelayanan (Rata-rata Total: ${kpi.waiting_time.avg_total_menit} menit)`}>
                        <div className="space-y-3">
                            {waitingItems.map((item) => (
                                <div key={item.label}>
                                    <div className="mb-1 flex justify-between text-xs">
                                        <span className="font-medium text-slate-700 dark:text-slate-300">{item.label}</span>
                                        <span className="font-mono font-semibold">{item.value} menit</span>
                                    </div>
                                    <div className="h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                        <div
                                            className={`h-full rounded-full ${item.color}`}
                                            style={{ width: `${Math.min(100, (item.value / maxWaiting) * 100)}%` }}
                                        />
                                    </div>
                                </div>
                            ))}
                            <div className="mt-3 flex flex-wrap gap-4 border-t pt-3 text-xs text-slate-600 dark:border-slate-800 dark:text-slate-400">
                                <span>Total Antrian: <strong>{kpi.waiting_time.total_antrian.toLocaleString('id-ID')}</strong></span>
                                <span>Task Lengkap (3–5): <strong>{kpi.waiting_time.task_lengkap_pct}%</strong></span>
                                <span>Sync INACBG: <strong>{kpi.waiting_time.sync_inacbg_pct}%</strong></span>
                            </div>
                        </div>
                    </PageCard>

                    <PageCard title="Ringkasan Keuangan & Komposisi Kunjungan">
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div className="rounded bg-emerald-50 p-3 dark:bg-emerald-950/30">
                                <div className="text-xs text-emerald-700 dark:text-emerald-300">Pemasukan</div>
                                <div className="mt-1 text-base font-bold text-emerald-800 dark:text-emerald-200">
                                    {formatRupiah(kpi.keuangan_summary.pemasukan)}
                                </div>
                            </div>
                            <div className="rounded bg-rose-50 p-3 dark:bg-rose-950/30">
                                <div className="text-xs text-rose-700 dark:text-rose-300">Pengeluaran</div>
                                <div className="mt-1 text-base font-bold text-rose-800 dark:text-rose-200">
                                    {formatRupiah(kpi.keuangan_summary.pengeluaran)}
                                </div>
                            </div>
                            <div className="rounded bg-slate-50 p-3 dark:bg-slate-800">
                                <div className="text-xs text-slate-600 dark:text-slate-300">Surplus / Defisit</div>
                                <div className={`mt-1 text-base font-bold ${kpi.keuangan_summary.surplus >= 0 ? 'text-emerald-700' : 'text-rose-700'}`}>
                                    {formatRupiah(kpi.keuangan_summary.surplus)}
                                </div>
                            </div>
                        </div>

                        <div className="mt-4 grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                            <div className="rounded border p-2.5 dark:border-slate-800">
                                <div className="text-slate-500">BPJS / JKN</div>
                                <div className="text-base font-semibold text-emerald-600">{kpi.kunjungan_summary.bpjs.toLocaleString('id-ID')}</div>
                            </div>
                            <div className="rounded border p-2.5 dark:border-slate-800">
                                <div className="text-slate-500">Umum / Lainnya</div>
                                <div className="text-base font-semibold text-blue-600">{kpi.kunjungan_summary.umum_lainnya.toLocaleString('id-ID')}</div>
                            </div>
                            <div className="rounded border p-2.5 dark:border-slate-800">
                                <div className="text-slate-500">Pasien Baru</div>
                                <div className="text-base font-semibold">{kpi.kunjungan_summary.pasien_baru.toLocaleString('id-ID')}</div>
                            </div>
                            <div className="rounded border p-2.5 dark:border-slate-800">
                                <div className="text-slate-500">Pasien Lama</div>
                                <div className="text-base font-semibold">{kpi.kunjungan_summary.pasien_lama.toLocaleString('id-ID')}</div>
                            </div>
                        </div>
                    </PageCard>
                </div>

                {/* Tren Harian & Top 5 Unit */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <div className="lg:col-span-2">
                        <PageCard title="Tren Kunjungan Harian">
                            {kpi.kunjungan_summary.daily_trend.length === 0 ? (
                                <div className="py-6 text-center text-sm text-slate-500">Belum ada data kunjungan pada periode ini.</div>
                            ) : (
                                <div className="flex h-48 items-end gap-1 overflow-x-auto pb-2">
                                    {kpi.kunjungan_summary.daily_trend.map((d) => {
                                        const pct = Math.max(4, Math.round((d.total / maxDaily) * 100));
                                        return (
                                            <div key={d.tanggal} className="flex min-w-[20px] flex-1 flex-col items-center gap-1" title={`${d.tanggal}: ${d.total} (BPJS ${d.bpjs}, Umum ${d.umum})`}>
                                                <span className="text-[10px] text-slate-500">{d.total}</span>
                                                <div className="flex w-full items-end justify-center" style={{ height: '140px' }}>
                                                    <div className="w-full max-w-[24px] rounded-t bg-blue-500" style={{ height: `${pct}%` }} />
                                                </div>
                                                <span className="text-[10px] text-slate-500">{d.tanggal.slice(8, 10)}</span>
                                            </div>
                                        );
                                    })}
                                </div>
                            )}
                        </PageCard>
                    </div>

                    <PageCard title="Top 5 Poliklinik / Unit">
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b">
                                        <th className="p-2">Unit</th>
                                        <th className="p-2 text-right">Kunjungan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {kpi.kunjungan_summary.top_units.length === 0 ? (
                                        <tr>
                                            <td colSpan={2} className="p-3 text-center text-slate-500">
                                                Belum ada data unit.
                                            </td>
                                        </tr>
                                    ) : (
                                        kpi.kunjungan_summary.top_units.map((u) => (
                                            <tr key={u.kode} className="border-b">
                                                <td className="p-2 font-medium">{u.nama}</td>
                                                <td className="p-2 text-right font-mono font-semibold">{u.total.toLocaleString('id-ID')}</td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
