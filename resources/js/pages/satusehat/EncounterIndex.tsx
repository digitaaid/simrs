import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KunjunganRow = {
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string;
    idencounter: string | null;
    pasien?: { idpatient?: string | null };
    units?: { nama?: string | null; idorganization?: string | null; idlocation?: string | null };
    dokters?: { nama?: string | null; idpractitioner?: string | null };
};

type Pager = { url: string | null; label: string; active: boolean };

type Props = {
    kunjungans: { data: KunjunganRow[]; links: Pager[]; from: number | null; to: number | null; total: number };
    filters: { tanggalperiksa: string; search: string; filterSync: string };
};

export default function EncounterIndex({ kunjungans, filters }: Props) {
    const [tanggalperiksa, setTanggalperiksa] = useState(filters.tanggalperiksa);
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            '/rilt/satusehat/encounter',
            { tanggalperiksa, search, filterSync },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const sendEncounter = (kode: string) => {
        router.post('/rilt/satusehat/encounter/send', { kode }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Satu Sehat - Encounter"
            subtitle="Pengiriman dan monitoring Encounter kunjungan pasien ke Satu Sehat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Encounter' }]}
        >
            <Head title="Satu Sehat - Encounter" />

            <PageCard title="Daftar Encounter Kunjungan" subtitle={`${kunjungans.total} kunjungan ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-4"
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
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Status Sync
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={filterSync}
                            onChange={(e) => setFilterSync(e.target.value)}
                        >
                            <option value="">Semua Status</option>
                            <option value="synced">Sudah Terkirim</option>
                            <option value="unsynced">Belum Terkirim</option>
                        </select>
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Filter
                        </button>
                    </div>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode / Tgl</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Pasien</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Unit / Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Encounter ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {kunjungans.data.map((k) => (
                                <tr key={k.kode} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-mono font-semibold">{k.kode}</div>
                                        <div className="text-[10px] text-slate-500">{k.tgl_masuk}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold">{k.nama}</div>
                                        <div className="font-mono text-[10px] text-slate-500">
                                            RM: {k.norm} · IHS: {k.pasien?.idpatient || '—'}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div>{k.units?.nama ?? '-'}</div>
                                        <div className="text-[10px] text-slate-500">{k.dokters?.nama ?? '-'}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {k.idencounter || '—'}
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        {k.idencounter ? (
                                            <Link
                                                href={`/rilt/satusehat/encounter/${encodeURIComponent(k.idencounter)}`}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Kelola Encounter
                                            </Link>
                                        ) : (
                                            <button
                                                type="button"
                                                onClick={() => sendEncounter(k.kode)}
                                                className={riltButtonPrimaryClass}
                                            >
                                                Kirim Encounter
                                            </button>
                                        )}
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
