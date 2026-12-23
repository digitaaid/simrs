import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    filters: { tanggal: string; jenispelayanan: string };
    lpks: Record<string, unknown>[];
    errorMsg: string | null;
};

export default function LpkIndex({ filters, lpks, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        if (!tanggal) return;
        router.get(
            '/rilt/lpk',
            { tanggal, jenispelayanan },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Lembar Pengajuan Klaim (LPK)"
            subtitle="Data Lembar Pengajuan Klaim VClaim BPJS berdasarkan tanggal masuk"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Lembar Pengajuan Klaim' },
            ]}
        >
            <Head title="Lembar Pengajuan Klaim (LPK)" />

            <PageCard title="Data Lembar Pengajuan Klaim (LPK)" subtitle={`${lpks.length} data ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="lpk-tanggal">Tanggal Masuk</label>
                        <DateInput
                            id="lpk-tanggal"
                            name="tanggal"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal masuk"
                        />
                    </div>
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
                            Cari LPK
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[680px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Masuk / Keluar</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">DPJP</th>
                            </tr>
                        </thead>
                        <tbody>
                            {lpks.map((item, idx) => {
                                const peserta = (item.peserta as Record<string, unknown>) ?? {};
                                const perawatan = (item.perawatan as Record<string, unknown>) ?? {};
                                const ruang = (perawatan.ruangRawat as Record<string, unknown>) ?? {};
                                const dpjp = (item.DPJP as Record<string, unknown>) ?? {};
                                return (
                                    <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {String(item.noSep ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {item.tglMasuk ? formatTanggalIndonesia(String(item.tglMasuk)) : '-'} / {item.tglKeluar ? formatTanggalIndonesia(String(item.tglKeluar)) : '-'}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(peserta.nama ?? '-')} ({String(peserta.noKartu ?? '-')})
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(ruang.nama ?? item.poli ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(dpjp.nama ?? '-')}
                                        </td>
                                    </tr>
                                );
                            })}
                            {lpks.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Belum ada data LPK.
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
