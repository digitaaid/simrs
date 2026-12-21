import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type HistoriItem = {
    noSep?: string;
    tglSep?: string;
    tglPlgSep?: string;
    poli?: string;
    diagnosa?: string;
    ppkPelayanan?: string;
    jnsPelayanan?: string;
    noRujukan?: string;
};

type Props = {
    filters: { nomorkartu: string; tanggalMulai: string; tanggalAkhir: string };
    histori: HistoriItem[];
    errorMsg: string | null;
};

export default function MonitoringPelayananPesertaIndex({ filters, histori, errorMsg }: Props) {
    const [nomorkartu, setNomorkartu] = useState(filters.nomorkartu);
    const [tanggalMulai, setTanggalMulai] = useState(filters.tanggalMulai);
    const [tanggalAkhir, setTanggalAkhir] = useState(filters.tanggalAkhir);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta',
            { nomorkartu: nomorkartu.trim(), tanggalMulai, tanggalAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Monitoring Pelayanan Peserta"
            subtitle="Riwayat pelayanan SEP peserta JKN pada rentang tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Monitoring Pelayanan Peserta' },
            ]}
        >
            <Head title="Monitoring Pelayanan Peserta" />

            <PageCard title="Riwayat Pelayanan Peserta" subtitle={`${histori.length} riwayat ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Nomor Kartu BPJS
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={nomorkartu}
                            placeholder="13 digit nomor kartu..."
                            onChange={(e) => setNomorkartu(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Mulai
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalMulai}
                            onChange={(e) => setTanggalMulai(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Akhir
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalAkhir}
                            onChange={(e) => setTanggalAkhir(e.target.value)}
                            required
                        />
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Riwayat
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[760px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl SEP / Pulang</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Faskes Pelayanan</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Diagnosa</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Rujukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            {histori.map((item, idx) => (
                                <tr key={`${item.noSep}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.noSep ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.tglSep ?? '-'} / {item.tglPlgSep ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.ppkPelayanan ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.poli ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.diagnosa ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">{item.noRujukan ?? '-'}</td>
                                </tr>
                            ))}
                            {histori.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Belum ada riwayat pelayanan peserta.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>
        </AppLayout>
    );
}
