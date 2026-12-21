import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    filters: {
        asalFaskes: string;
        mode: string;
        query: string;
        tglMulai: string;
        tglAkhir: string;
    };
    rujukans: Record<string, unknown>[];
    rujukanKeluars: Record<string, unknown>[];
    errorMsg: string | null;
};

export default function RujukanIndex({ filters, rujukans, rujukanKeluars, errorMsg }: Props) {
    const [asalFaskes, setAsalFaskes] = useState(filters.asalFaskes);
    const [mode, setMode] = useState(filters.mode);
    const [query, setQuery] = useState(filters.query);
    const [tglMulai, setTglMulai] = useState(filters.tglMulai);
    const [tglAkhir, setTglAkhir] = useState(filters.tglAkhir);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/rujukan',
            { asalFaskes, mode, query: query.trim(), tglMulai, tglAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Rujukan VClaim BPJS"
            subtitle="Pencarian rujukan FKTP / RS berdasarkan nomor rujukan, nomor kartu, atau daftar rujukan keluar"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Rujukan' },
            ]}
        >
            <Head title="Rujukan VClaim BPJS" />

            <PageCard title="Data Rujukan VClaim" subtitle="Cari rujukan masuk atau rujukan keluar RS">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Mode Pencarian
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={mode}
                            onChange={(e) => setMode(e.target.value)}
                        >
                            <option value="nomor">Nomor Rujukan</option>
                            <option value="kartu">Nomor Kartu Peserta</option>
                            <option value="keluar">List Rujukan Keluar RS</option>
                        </select>
                    </label>

                    {mode !== 'keluar' ? (
                        <>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Asal Faskes
                                <select
                                    className={`${riltInputClass} mt-1`}
                                    value={asalFaskes}
                                    onChange={(e) => setAsalFaskes(e.target.value)}
                                >
                                    <option value="1">FKTP / Puskesmas (1)</option>
                                    <option value="2">RS / FKTL (2)</option>
                                </select>
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                                {mode === 'kartu' ? 'Nomor Kartu (13 digit)' : 'Nomor Rujukan'}
                                <input
                                    className={`${riltInputClass} mt-1`}
                                    value={query}
                                    placeholder={mode === 'kartu' ? 'Masukkan 13 digit No Kartu...' : 'Masukkan No Rujukan...'}
                                    onChange={(e) => setQuery(e.target.value)}
                                    required
                                />
                            </label>
                        </>
                    ) : (
                        <>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tanggal Mulai
                                <input
                                    type="date"
                                    className={`${riltInputClass} mt-1`}
                                    value={tglMulai}
                                    onChange={(e) => setTglMulai(e.target.value)}
                                    required
                                />
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tanggal Akhir
                                <input
                                    type="date"
                                    className={`${riltInputClass} mt-1`}
                                    value={tglAkhir}
                                    onChange={(e) => setTglAkhir(e.target.value)}
                                    required
                                />
                            </label>
                        </>
                    )}

                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Rujukan
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                {mode !== 'keluar' ? (
                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                        <table className="w-full min-w-[720px] text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <tr>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Kunjungan / Rujukan</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Kunjungan</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli Rujukan</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Diagnosa</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rujukans.map((r, idx) => {
                                    const peserta = (r.peserta as Record<string, unknown>) ?? {};
                                    const poli = (r.poliRujukan as Record<string, unknown>) ?? {};
                                    const diag = (r.diagnosa as Record<string, unknown>) ?? {};
                                    return (
                                        <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                            <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                                {String(r.noKunjungan ?? '-')}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {String(r.tglKunjungan ?? '-')}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {String(peserta.nama ?? '-')} ({String(peserta.noKartu ?? '-')})
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {String(poli.nama ?? '-')} ({String(poli.kode ?? '-')})
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {String(diag.kode ?? '-')} - {String(diag.nama ?? '-')}
                                            </td>
                                        </tr>
                                    );
                                })}
                                {rujukans.length === 0 && (
                                    <tr>
                                        <td colSpan={5} className="p-8 text-center text-slate-500">
                                            Belum ada data rujukan.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                ) : (
                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                        <table className="w-full min-w-[720px] text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <tr>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Rujukan</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Rujukan</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Faskes Tujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rujukanKeluars.map((r, idx) => (
                                    <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {String(r.noRujukan ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(r.tglRujukan ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(r.nama ?? '-')} ({String(r.noKartu ?? '-')})
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(r.namaPpkDirujuk ?? '-')}
                                        </td>
                                    </tr>
                                ))}
                                {rujukanKeluars.length === 0 && (
                                    <tr>
                                        <td colSpan={4} className="p-8 text-center text-slate-500">
                                            Belum ada data rujukan keluar.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
