import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface CasemixRow {
    id: number;
    kodebooking: string;
    nomorantrean: string;
    tanggalperiksa: string;
    norm: string;
    nama: string;
    unit: string | null;
    dokter: string | null;
    sep: string | null;
    taskid: number;
    sync_antrian: boolean;
    asesmen_perawat: string | null;
    asesmen_dokter: string | null;
    layanans_count: number;
}

interface Props {
    rows: CasemixRow[];
    filters: { tanggalperiksa: string; search: string };
}

export default function CasemixIndex({ rows, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/casemix',
            {
                tanggalperiksa: merged.tanggalperiksa || undefined,
                search: merged.search || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const handleSync = (kodebooking: string) => {
        router.post(`/rilt/casemix/${encodeURIComponent(kodebooking)}/sync`, {}, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Data Casemix"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis & Casemix' },
                { label: 'Data Casemix' },
            ]}
        >
            <Head title="Data Casemix" />
            <PageCard title={`Data Casemix (${rows.length})`}>
                <div className="mb-4 flex flex-wrap gap-2">
                    <input
                        type="date"
                        value={filters.tanggalperiksa}
                        onChange={(e) => visit({ tanggalperiksa: e.target.value })}
                        className={`${riltInputClass} max-w-[180px]`}
                    />
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama atau No RM..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Antrian / Kode</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Poli / Dokter</th>
                                <th className="p-2">Asesmen / Layanan</th>
                                <th className="p-2">Sync BPJS</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="p-6 text-center text-slate-500">
                                        Tidak ada data casemix.
                                    </td>
                                </tr>
                            ) : (
                                rows.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 text-xs">
                                            <div className="font-mono font-semibold">{row.nomorantrean}</div>
                                            <div className="font-mono text-slate-500">{row.kodebooking}</div>
                                        </td>
                                        <td className="p-2">
                                            <div className="font-medium">{row.nama}</div>
                                            <div className="font-mono text-xs text-slate-500">
                                                RM: {row.norm} • SEP: {row.sep || '—'}
                                            </div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>{row.unit || '—'}</div>
                                            <div className="text-slate-500">{row.dokter || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>Perawat: {row.asesmen_perawat || '—'}</div>
                                            <div>Dokter: {row.asesmen_dokter || '—'} • Layanan: {row.layanans_count}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <span
                                                className={`rounded px-1.5 py-0.5 ${
                                                    row.sync_antrian
                                                        ? 'bg-emerald-100 text-emerald-700'
                                                        : 'bg-amber-100 text-amber-700'
                                                }`}
                                            >
                                                {row.sync_antrian ? 'Synced' : 'Belum'}
                                            </span>
                                        </td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => handleSync(row.kodebooking)}
                                                    className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700 hover:bg-emerald-50"
                                                >
                                                    Sync TaskId
                                                </button>
                                                <Link
                                                    href={`/rilt/rekam-medis/rajal/edit/${encodeURIComponent(row.kodebooking)}`}
                                                    className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600 hover:bg-blue-50"
                                                >
                                                    Detail
                                                </Link>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>
        </AppLayout>
    );
}
