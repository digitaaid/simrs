import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type UnitRow = {
    id: number;
    kode: string;
    nama: string;
    idorganization: string | null;
    idlocation: string | null;
};

type Pager = { url: string | null; label: string; active: boolean };

type Props = {
    units: { data: UnitRow[]; links: Pager[]; from: number | null; to: number | null; total: number };
    filters: { search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number };
};

export default function LocationIndex({ units, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get('/rilt/satusehat/location', { search, filterSync }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const syncLoc = (id: number) => {
        router.post('/rilt/satusehat/location/sync', { id }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Satu Sehat - Location"
            subtitle="Sinkronisasi Location Unit / Ruangan ke Satu Sehat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Location' }]}
        >
            <Head title="Satu Sehat - Location" />

            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold">{stats.total}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Unit</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-emerald-700 dark:text-emerald-400">{stats.synced}</div>
                    <div className="mt-1 text-xs text-slate-500">Sudah Sync Location</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-amber-600 dark:text-amber-400">{stats.unsynced}</div>
                    <div className="mt-1 text-xs text-slate-500">Belum Sync</div>
                </div>
            </div>

            <PageCard title="Data Location Unit" subtitle="Kelola ID Location Satu Sehat per unit">
                <form onSubmit={submit} className="mb-4 flex flex-wrap gap-3">
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={search}
                        placeholder="Cari Kode, Nama Unit, Location ID..."
                        onChange={(e) => setSearch(e.target.value)}
                    />
                    <select className={`${riltInputClass} w-44`} value={filterSync} onChange={(e) => setFilterSync(e.target.value)}>
                        <option value="all">Semua Status</option>
                        <option value="synced">Sudah Sync</option>
                        <option value="unsynced">Belum Sync</option>
                    </select>
                    <button type="submit" className={riltButtonPrimaryClass}>
                        Filter
                    </button>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[660px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Unit</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Unit</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Organization ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Location ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {units.data.map((u) => (
                                <tr key={u.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold dark:border-slate-800">{u.kode}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{u.nama}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-slate-500 dark:border-slate-800">
                                        {u.idorganization || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {u.idlocation || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <button type="button" onClick={() => syncLoc(u.id)} className={riltButtonSecondaryClass}>
                                            Sync Location
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <div className="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <span>
                        Menampilkan {units.from ?? 0}–{units.to ?? 0} dari {units.total}
                    </span>
                    <nav className="flex flex-wrap gap-1">
                        {units.links.map((page, idx) =>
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
