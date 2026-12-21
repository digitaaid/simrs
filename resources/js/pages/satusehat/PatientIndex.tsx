import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type PasienRow = {
    norm: string;
    nama: string;
    nik: string | null;
    idpatient: string | null;
    tgl_lahir: string | null;
};

type Pager = { url: string | null; label: string; active: boolean };

type Props = {
    pasiens: { data: PasienRow[]; links: Pager[]; from: number | null; to: number | null; total: number };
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

export default function PatientIndex({ pasiens, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState(filters.filterSync);
    const [lookupType, setLookupType] = useState('nik');
    const [lookupValue, setLookupValue] = useState('');
    const [lookupModal, setLookupModal] = useState<string | null>(null);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        router.get('/rilt/satusehat/patient', { search, filterSync }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const lookup = async () => {
        const res = await fetch('/rilt/satusehat/patient/lookup', {
            method: 'POST',
            headers: csrfHeaders(),
            body: JSON.stringify({ type: lookupType, value: lookupValue }),
        });
        const data = await res.json();
        setLookupModal(JSON.stringify(data, null, 2));
    };

    const syncIhs = (norm: string) => {
        router.post('/rilt/satusehat/patient/sync', { norm }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Satu Sehat - Patient"
            subtitle="Sinkronisasi IHS Number Patient antara SIMRS dan Satu Sehat Kemenkes"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Patient' }]}
        >
            <Head title="Satu Sehat - Patient" />

            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-slate-800 dark:text-slate-100">{stats.total.toLocaleString('id-ID')}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Pasien</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-emerald-700 dark:text-emerald-400">{stats.synced.toLocaleString('id-ID')}</div>
                    <div className="mt-1 text-xs text-slate-500">Sudah Sync IHS</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-amber-600 dark:text-amber-400">{stats.unsynced.toLocaleString('id-ID')}</div>
                    <div className="mt-1 text-xs text-slate-500">Belum Sync IHS</div>
                </div>
            </div>

            <PageCard title="Data Patient Satu Sehat" subtitle="Cari pasien lokal atau lookup langsung ke server Satu Sehat">
                <div className="mb-4 flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                    <select className={`${riltInputClass} w-36`} value={lookupType} onChange={(e) => setLookupType(e.target.value)}>
                        <option value="nik">Lookup NIK</option>
                        <option value="ihs">Lookup IHS ID</option>
                    </select>
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={lookupValue}
                        placeholder="NIK atau Patient IHS..."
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
                        placeholder="Cari No RM, Nama, NIK, IHS..."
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
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No RM</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Pasien</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">NIK</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">IHS Patient ID</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {pasiens.data.map((p) => (
                                <tr key={p.norm} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold dark:border-slate-800">{p.norm}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{p.nama}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">{p.nik ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {p.idpatient || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <button type="button" onClick={() => syncIhs(p.norm)} className={riltButtonSecondaryClass}>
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
                        Menampilkan {pasiens.from ?? 0}–{pasiens.to ?? 0} dari {pasiens.total.toLocaleString('id-ID')}
                    </span>
                    <nav className="flex flex-wrap gap-1">
                        {pasiens.links.map((page, idx) =>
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
                            <h3 className="text-sm font-bold">Hasil Lookup Patient Satu Sehat</h3>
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
