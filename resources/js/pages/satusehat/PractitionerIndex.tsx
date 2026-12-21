import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type DokterRow = {
    id: number;
    kode: string;
    nama: string;
    nik: string | null;
    idpractitioner: string | null;
};

type Pager = { url: string | null; label: string; active: boolean };

type Props = {
    dokters: { data: DokterRow[]; links: Pager[]; from: number | null; to: number | null; total: number };
    filters: { search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number };
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PractitionerIndex({ dokters, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);
    const [lookupType, setLookupType] = useState('nik');
    const [lookupValue, setLookupValue] = useState('');
    const [lookupModal, setLookupModal] = useState<string | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get('/rilt/satusehat/practitioner', { search, filterSync }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const lookup = async () => {
        const res = await fetch('/rilt/satusehat/practitioner/lookup', {
            method: 'POST',
            headers: csrfHeaders(),
            body: JSON.stringify({ type: lookupType, value: lookupValue }),
        });
        const data = await res.json();
        setLookupModal(JSON.stringify(data, null, 2));
    };

    const syncIhs = (id: number) => {
        router.post('/rilt/satusehat/practitioner/sync', { id }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Satu Sehat - Practitioner"
            subtitle="Sinkronisasi IHS Number Dokter / Tenaga Kesehatan"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Practitioner' }]}
        >
            <Head title="Satu Sehat - Practitioner" />

            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold">{stats.total}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Dokter</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-emerald-700 dark:text-emerald-400">{stats.synced}</div>
                    <div className="mt-1 text-xs text-slate-500">Sudah Sync IHS</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-amber-600 dark:text-amber-400">{stats.unsynced}</div>
                    <div className="mt-1 text-xs text-slate-500">Belum Sync IHS</div>
                </div>
            </div>

            <PageCard title="Data Practitioner Satu Sehat" subtitle="Sinkronisasi IHS Practitioner berdasarkan NIK">
                <div className="mb-4 flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                    <select className={`${riltInputClass} w-36`} value={lookupType} onChange={(e) => setLookupType(e.target.value)}>
                        <option value="nik">Lookup NIK</option>
                        <option value="ihs">Lookup IHS ID</option>
                    </select>
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={lookupValue}
                        placeholder="NIK atau Practitioner ID..."
                        onChange={(e) => setLookupValue(e.target.value)}
                    />
                    <button type="button" onClick={lookup} className={riltButtonSecondaryClass}>
                        Cek Satu Sehat
                    </button>
                </div>

                <form onSubmit={submit} className="mb-4 flex flex-wrap gap-3">
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={search}
                        placeholder="Cari Nama, Kode, NIK, IHS..."
                        onChange={(e) => setSearch(e.target.value)}
                    />
                    <select className={`${riltInputClass} w-44`} value={filterSync} onChange={(e) => setFilterSync(e.target.value)}>
                        <option value="all">Semua Status</option>
                        <option value="synced">Sudah Sync IHS</option>
                        <option value="unsynced">Belum Sync IHS</option>
                    </select>
                    <button type="submit" className={riltButtonPrimaryClass}>
                        Filter
                    </button>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[680px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">NIK</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">IHS Practitioner</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {dokters.data.map((d) => (
                                <tr key={d.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold dark:border-slate-800">{d.kode}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{d.nama}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">{d.nik ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {d.idpractitioner || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <button type="button" onClick={() => syncIhs(d.id)} className={riltButtonSecondaryClass}>
                                            Sync IHS
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <div className="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <span>
                        Menampilkan {dokters.from ?? 0}–{dokters.to ?? 0} dari {dokters.total}
                    </span>
                    <nav className="flex flex-wrap gap-1">
                        {dokters.links.map((page, idx) =>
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

            {lookupModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <h3 className="text-sm font-bold">Hasil Lookup Practitioner</h3>
                            <button type="button" onClick={() => setLookupModal(null)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                        <div className="max-h-[70vh] overflow-auto p-4">
                            <pre className="whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs dark:bg-slate-950">
                                {lookupModal}
                            </pre>
                        </div>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
