import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type AntrianItem = {
    kodebooking?: string;
    tanggal?: string;
    noantrean?: string;
    norekammedis?: string;
    nokapst?: string;
    sumberdata?: string;
    status?: string;
};

type Props = {
    filters: {
        kodepoli: string;
        kodedokter: string;
        hari: string;
        jampraktek: string;
    };
    antrians: AntrianItem[];
    errorMsg: string | null;
};

export default function AntreanDokterIndex({ filters, antrians, errorMsg }: Props) {
    const [form, setForm] = useState(filters);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get('/rilt/bpjs/antrian/antreandokter', form, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    return (
        <AppLayout
            title="Antrian Per Dokter BPJS"
            subtitle="Monitoring antrean per poliklinik, dokter, hari, dan jam praktik"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Dokter' },
            ]}
        >
            <Head title="Antrian Per Dokter BPJS" />

            <PageCard title="Antrian Dokter Poliklinik" subtitle={`${antrians.length} antrean ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Poli
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={form.kodepoli}
                            placeholder="INT"
                            onChange={(e) => setForm((c) => ({ ...c, kodepoli: e.target.value }))}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Dokter
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={form.kodedokter}
                            placeholder="12345"
                            onChange={(e) => setForm((c) => ({ ...c, kodedokter: e.target.value }))}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Hari (1-7)
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={form.hari}
                            placeholder="1"
                            onChange={(e) => setForm((c) => ({ ...c, hari: e.target.value }))}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jam Praktek
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={form.jampraktek}
                            placeholder="08:00-14:00"
                            onChange={(e) => setForm((c) => ({ ...c, jampraktek: e.target.value }))}
                            required
                        />
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Antrean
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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kodebooking</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tanggal</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Antrean</th>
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
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.norekammedis ?? '-'} / {item.nokapst ?? '-'}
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
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Isi parameter poli, dokter, hari, dan jam praktik lalu klik Cari Antrean.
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
