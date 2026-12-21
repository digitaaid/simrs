import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type PoliItem = {
    kdpoli?: string;
    nmsubspesialis?: string;
};

type JadwalItem = {
    kodesubspesialis?: string;
    hari?: number;
    kapasitaspasien?: number;
    libur?: number;
    namahari?: string;
    jadwal?: string;
    namasubspesialis?: string;
    namadokter?: string;
    kodepoli?: string;
    namapoli?: string;
    kodedokter?: number | string;
};

type Props = {
    polikliniks: PoliItem[];
    jadwals: JadwalItem[];
    filters: {
        kodepoli: string;
        tanggal: string;
    };
    errorMsg: string | null;
};

export default function RefJadwalDokterIndex({ polikliniks, jadwals, filters, errorMsg }: Props) {
    const [kodepoli, setKodepoli] = useState(filters.kodepoli);
    const [tanggal, setTanggal] = useState(filters.tanggal);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/bpjs/antrian/refjadwaldokter',
            { kodepoli, tanggal },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Referensi Jadwal Dokter BPJS"
            subtitle="Cek jadwal praktik dokter HFIS per poliklinik dan tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Jadwal Dokter' },
            ]}
        >
            <Head title="Referensi Jadwal Dokter BPJS" />

            <PageCard title="Jadwal Dokter HFIS BPJS" subtitle="Pilih poliklinik dan tanggal periksa">
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Poliklinik (Kode / Subspesialis)
                        <input
                            list="bpjs-poli-list"
                            className={`${riltInputClass} mt-1`}
                            value={kodepoli}
                            placeholder="Contoh: INT, ANA, BED..."
                            onChange={(e) => setKodepoli(e.target.value)}
                            required
                        />
                        <datalist id="bpjs-poli-list">
                            {polikliniks.map((p, i) => (
                                <option key={`${p.kdpoli}-${i}`} value={p.kdpoli}>
                                    {p.kdpoli} - {p.nmsubspesialis}
                                </option>
                            ))}
                        </datalist>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Periksa
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            required
                        />
                    </label>

                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari Jadwal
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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Hari / Jam</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Kapasitas</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Status</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {jadwals.map((j, idx) => (
                                <tr key={`${j.kodedokter}-${j.jadwal}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">{j.namadokter}</div>
                                        <div className="font-mono text-[10px] text-slate-500">Kode: {j.kodedokter}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {j.namapoli} ({j.kodepoli})
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {j.namahari} · <span className="font-semibold">{j.jadwal}</span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {j.kapasitaspasien ?? 0}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <span
                                            className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold ${
                                                j.libur === 1
                                                    ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300'
                                                    : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'
                                            }`}
                                        >
                                            {j.libur === 1 ? 'LIBUR' : 'AKTIF'}
                                        </span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <Link
                                            href={`/rilt/bpjs/antrian/antreandokter?kodepoli=${encodeURIComponent(
                                                String(j.kodepoli ?? kodepoli),
                                            )}&kodedokter=${encodeURIComponent(
                                                String(j.kodedokter ?? ''),
                                            )}&hari=${encodeURIComponent(String(j.hari ?? ''))}&jampraktek=${encodeURIComponent(
                                                String(j.jadwal ?? ''),
                                            )}`}
                                            className={riltButtonSecondaryClass}
                                        >
                                            Lihat Antrean
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {jadwals.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Pilih poliklinik dan tanggal lalu klik Cari Jadwal.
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
