import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type SuratItem = {
    noSuratKontrol?: string;
    jnsKontrol?: string;
    jnsPelayanan?: string;
    tglRencanaKontrol?: string;
    tglTerbitKontrol?: string;
    noSepAsalKontrol?: string;
    namaPoliTujuan?: string;
    namaDokter?: string;
    noKartu?: string;
    nama?: string;
};

type Props = {
    filters: { formatfilter: string; tanggalAwal: string; tanggalAkhir: string };
    suratkontrols: SuratItem[];
    errorMsg: string | null;
};

export default function SuratKontrolIndex({ filters, suratkontrols, errorMsg }: Props) {
    const [formatfilter, setFormatfilter] = useState(filters.formatfilter);
    const [tanggalAwal, setTanggalAwal] = useState(filters.tanggalAwal);
    const [tanggalAkhir, setTanggalAkhir] = useState(filters.tanggalAkhir);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/vclaim/surat-kontrol',
            { formatfilter, tanggalAwal, tanggalAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const hapus = (noSuratKontrol: string) => {
        if (!window.confirm(`Hapus Surat Kontrol ${noSuratKontrol}?`)) return;
        router.delete('/rilt/bpjs/vclaim/surat-kontrol', {
            data: { noSuratKontrol },
            preserveScroll: true,
        });
    };

    return (
        <AppLayout
            title="Surat Kontrol & SPRI VClaim"
            subtitle="Daftar Surat Rencana Kontrol dan SPRI pasien JKN"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Surat Kontrol' },
            ]}
        >
            <Head title="Surat Kontrol & SPRI" />

            <PageCard title="Data Surat Kontrol & SPRI" subtitle={`${suratkontrols.length} surat ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Filter Tanggal
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={formatfilter}
                            onChange={(e) => setFormatfilter(e.target.value)}
                        >
                            <option value="2">Tanggal Rencana Kontrol (2)</option>
                            <option value="1">Tanggal Entri (1)</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Awal
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalAwal}
                            onChange={(e) => setTanggalAwal(e.target.value)}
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
                            Cari Surat Kontrol
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Surat</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Kontrol</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli / Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">SEP Asal</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {suratkontrols.map((item, idx) => (
                                <tr key={`${item.noSuratKontrol}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-mono font-semibold text-teal-700 dark:text-teal-400">
                                            {item.noSuratKontrol ?? '-'}
                                        </div>
                                        <div className="text-[10px] text-slate-500">
                                            {item.jnsKontrol === '1' ? 'SPRI' : 'Surat Kontrol'}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.tglRencanaKontrol ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{item.nama ?? '-'}</div>
                                        <div className="font-mono text-[10px] text-slate-500">{item.noKartu ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div>{item.namaPoliTujuan ?? '-'}</div>
                                        <div className="text-[10px] text-slate-500">{item.namaDokter ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.noSepAsalKontrol ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        {item.noSuratKontrol && (
                                            <button
                                                type="button"
                                                onClick={() => hapus(item.noSuratKontrol!)}
                                                className={riltButtonDangerClass}
                                            >
                                                Hapus
                                            </button>
                                        )}
                                    </td>
                                </tr>
                            ))}
                            {suratkontrols.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Belum ada data Surat Kontrol / SPRI.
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
