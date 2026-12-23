import { Head, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KunjunganItem = {
    noSep?: string;
    tglSep?: string;
    noKartu?: string;
    nama?: string;
    poli?: string;
    diagnosa?: string;
    jnsPelayanan?: string;
    kelasRawat?: string;
};

type Props = {
    filters: { tanggal: string; jenispelayanan: string };
    kunjungans: KunjunganItem[];
    errorMsg: string | null;
};

export default function MonitoringDataKunjunganIndex({ filters, kunjungans, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);
    const [search, setSearch] = useState('');

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return kunjungans;
        return kunjungans.filter((k) =>
            `${k.noSep ?? ''} ${k.noKartu ?? ''} ${k.nama ?? ''} ${k.poli ?? ''} ${k.diagnosa ?? ''}`
                .toLowerCase()
                .includes(q),
        );
    }, [kunjungans, search]);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        if (!tanggal) return;
        router.get(
            '/rilt/bpjs/vclaim/monitoring-data-kunjungan',
            { tanggal, jenispelayanan },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    return (
        <AppLayout
            title="Monitoring Data Kunjungan VClaim"
            subtitle="Daftar SEP kunjungan pasien berdasarkan tanggal dan jenis pelayanan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Monitoring Data Kunjungan' },
            ]}
        >
            <Head title="Monitoring Data Kunjungan VClaim" />

            <PageCard title="Monitoring Data Kunjungan" subtitle={`${filtered.length} SEP ditampilkan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="kunjungan-tanggal">Tanggal SEP</label>
                        <DateInput
                            id="kunjungan-tanggal"
                            name="tanggal"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal SEP"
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

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Filter Lokal
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={search}
                            placeholder="Cari SEP, Noka, Nama, Poli..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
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
                    <table className="w-full min-w-[760px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Diagnosa</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filtered.map((item, idx) => (
                                <tr key={`${item.noSep}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.noSep ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.tglSep ? formatTanggalIndonesia(item.tglSep) : '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{item.nama ?? '-'}</div>
                                        <div className="font-mono text-[10px] text-slate-500">{item.noKartu ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.poli ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.diagnosa ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.kelasRawat ?? '-'}</td>
                                </tr>
                            ))}
                            {filtered.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Belum ada data kunjungan.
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
