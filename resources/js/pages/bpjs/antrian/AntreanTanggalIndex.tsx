import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type AntrianItem = {
    kodebooking?: string;
    tanggal?: string;
    kodepoli?: string;
    kodedokter?: number | string;
    jampraktek?: string;
    nik?: string;
    nokapst?: string;
    nohp?: string;
    norekammedis?: string;
    jeniskunjungan?: number | string;
    nomorreferensi?: string;
    sumberdata?: string;
    ispeserta?: number;
    noantrean?: string;
    estimasidilayani?: number;
    status?: string;
};

type Props = {
    tanggal: string;
    antrians: AntrianItem[];
    errorMsg: string | null;
};

export default function AntreanTanggalIndex({ tanggal: initialTanggal, antrians, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(initialTanggal);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/antrian/antreantanggal',
            { tanggal },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Antrian Per Tanggal BPJS"
            subtitle="Daftar antrean yang tercatat di server BPJS berdasarkan tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Tanggal' },
            ]}
        >
            <Head title="Antrian Per Tanggal BPJS" />

            <PageCard title="Antrian Per Tanggal" subtitle={`${antrians.length} antrean ditemukan`}>
                <form onSubmit={submit} className="mb-4 flex flex-wrap items-end gap-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Periksa
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1 w-48`}
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            required
                        />
                    </label>
                    <button type="submit" className={riltButtonPrimaryClass}>
                        Cari Antrean
                    </button>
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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kodebooking</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Antrean</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli / Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No RM / Noka</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Sumber</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {antrians.map((item, idx) => (
                                <tr key={`${item.kodebooking}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.kodebooking}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                        {item.noantrean ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.kodepoli} · Dokter {item.kodedokter} ({item.jampraktek})
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        RM: {item.norekammedis ?? '-'} / {item.nokapst ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.sumberdata ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.status ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <Link
                                            href={`/rilt/bpjs/antrian/antreankodebooking/${encodeURIComponent(String(item.kodebooking ?? ''))}`}
                                            className={riltButtonSecondaryClass}
                                        >
                                            Detail
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {antrians.length === 0 && (
                                <tr>
                                    <td colSpan={7} className="p-8 text-center text-slate-500">
                                        Belum ada data antrean untuk tanggal ini.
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
