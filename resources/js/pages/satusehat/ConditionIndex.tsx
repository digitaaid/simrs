import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KunjunganRow = {
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string;
    idencounter: string | null;
    pasien?: { idpatient?: string | null };
    units?: { nama?: string | null };
    asesmenrajal?: { icd1?: string | null };
};

type Pager = { url: string | null; label: string; active: boolean };

type Props = {
    kunjungans: { data: KunjunganRow[]; links: Pager[]; from: number | null; to: number | null; total: number };
    filters: { tanggalperiksa: string; search: string };
};

export default function ConditionIndex({ kunjungans, filters }: Props) {
    const [tanggalperiksa, setTanggalperiksa] = useState(filters.tanggalperiksa);
    const [search, setSearch] = useState(filters.search);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/satusehat/condition',
            { tanggalperiksa, search },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const createCondition = (kode: string) => {
        router.post('/rilt/satusehat/condition/create', { kode }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Satu Sehat - Condition"
            subtitle="Pengiriman data diagnosa ICD-10 (Condition) ke Satu Sehat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Condition' }]}
        >
            <Head title="Satu Sehat - Condition" />

            <PageCard title="Daftar Condition (Diagnosa) Kunjungan" subtitle={`${kunjungans.total} kunjungan ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Kunjungan
                        <input
                            type="date"
                            className={`${riltInputClass} mt-1`}
                            value={tanggalperiksa}
                            onChange={(e) => setTanggalperiksa(e.target.value)}
                            required
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Cari Kunjungan
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={search}
                            placeholder="Kode, No RM, Nama, Encounter..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Filter
                        </button>
                    </div>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[720px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Pasien</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Encounter ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Diagnosa (ICD-10)</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {kunjungans.data.map((k) => (
                                <tr key={k.kode} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold dark:border-slate-800">{k.kode}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{k.nama}</div>
                                        <div className="font-mono text-[10px] text-slate-500">
                                            RM: {k.norm} · IHS: {k.pasien?.idpatient || '—'}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {k.idencounter || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {k.asesmenrajal?.icd1 || <span className="text-slate-400">Belum diisi</span>}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <button
                                            type="button"
                                            onClick={() => createCondition(k.kode)}
                                            className={riltButtonPrimaryClass}
                                        >
                                            Kirim Condition
                                        </button>
                                    </td>
                                </tr>
                            ))}
                            {kunjungans.data.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Tidak ada data kunjungan pada tanggal ini.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <span>
                        Menampilkan {kunjungans.from ?? 0}–{kunjungans.to ?? 0} dari {kunjungans.total}
                    </span>
                    <nav className="flex flex-wrap gap-1">
                        {kunjungans.links.map((page, idx) =>
                            page.url ? (
                                <Link
                                    key={idx}
                                    href={page.url}
                                    preserveScroll
                                    className={`rounded-md border px-2.5 py-1 ${
                                        page.active
                                            ? 'border-teal-600 bg-teal-600 text-white'
                                            : 'border-slate-300 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: page.label }}
                                />
                            ) : (
                                <span
                                    key={idx}
                                    className="rounded-md border border-slate-200 px-2.5 py-1 text-slate-400 dark:border-slate-800"
                                    dangerouslySetInnerHTML={{ __html: page.label }}
                                />
                            ),
                        )}
                    </nav>
                </div>
            </PageCard>
        </AppLayout>
    );
}
