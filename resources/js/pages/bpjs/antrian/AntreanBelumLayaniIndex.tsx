import { Head, Link, router } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type AntrianItem = {
    kodebooking?: string;
    tanggal?: string;
    kodepoli?: string;
    kodedokter?: number | string;
    jampraktek?: string;
    norekammedis?: string;
    nokapst?: string;
    noantrean?: string;
    sumberdata?: string;
    status?: string;
};

type Props = {
    antrians: AntrianItem[];
    errorMsg: string | null;
};

export default function AntreanBelumLayaniIndex({ antrians, errorMsg }: Props) {
    return (
        <AppLayout
            title="Antrian Belum Dilayani BPJS"
            subtitle="Daftar antrean aktif di server BPJS yang belum selesai dilayani"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Belum Dilayani' },
            ]}
        >
            <Head title="Antrian Belum Dilayani BPJS" />

            <PageCard
                title="Antrian Belum Dilayani"
                subtitle={`${antrians.length} antrean aktif`}
                actions={
                    <button type="button" onClick={() => router.reload()} className={riltButtonPrimaryClass}>
                        Muat Ulang
                    </button>
                }
            >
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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tanggal</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Antrean</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli / Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No RM / Noka</th>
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
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.tanggal ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                        {item.noantrean ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.kodepoli} · Dokter {item.kodedokter} ({item.jampraktek})
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        RM: {item.norekammedis ?? '-'} / {item.nokapst ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.status ?? '-'}</td>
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
                                        Tidak ada antrean yang belum dilayani.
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
