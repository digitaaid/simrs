import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    filters: { tanggalmulai: string; tanggalakhir: string; jenispelayanan: string };
    jaminans: Record<string, unknown>[];
    errorMsg: string | null;
};

export default function MonitoringKlaimJasaRaharjaIndex({ filters, jaminans, errorMsg }: Props) {
    const [tanggalmulai, setTanggalmulai] = useState(filters.tanggalmulai);
    const [tanggalakhir, setTanggalakhir] = useState(filters.tanggalakhir);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja',
            { tanggalmulai, tanggalakhir, jenispelayanan },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Monitoring Klaim Jasa Raharja"
            subtitle="Data klaim penjaminan kecelakaan lalu lintas Jasa Raharja"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Monitoring Klaim Jasa Raharja' },
            ]}
        >
            <Head title="Monitoring Klaim Jasa Raharja" />

            <PageCard title="Monitoring Klaim Jasa Raharja" subtitle={`${jaminans.length} data ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Mulai
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalmulai}
                            onChange={(e) => setTanggalmulai(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Akhir
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalakhir}
                            onChange={(e) => setTanggalakhir(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={jenispelayanan}
                            onChange={(e) => setJenispelayanan(e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Data
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[720px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Kejadian</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Register</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status Jaminan</th>
                            </tr>
                        </thead>
                        <tbody>
                            {jaminans.map((row, idx) => {
                                const sep = (row.sep as Record<string, unknown>) ?? row;
                                const jr = (row.jasaRaharja as Record<string, unknown>) ?? {};
                                return (
                                    <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {String(sep.noSEP ?? sep.noSep ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(sep.tglSEP ?? sep.tglSep ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(jr.tglKejadian ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                            {String(jr.noRegister ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(jr.ketStatusDijamin ?? jr.status ?? '-')}
                                        </td>
                                    </tr>
                                );
                            })}
                            {jaminans.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Belum ada data klaim Jasa Raharja.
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
