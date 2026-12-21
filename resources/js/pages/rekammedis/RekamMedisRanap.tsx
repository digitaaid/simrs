import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface RanapRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string | null;
    tgl_pulang: string | null;
    unit: string | null;
    dokter: string | null;
    bed: string | null;
    status: string;
    has_asesmen: boolean;
    cppt_count: number;
    has_resume: boolean;
    layanans_count: number;
}

interface Props {
    rows: RanapRow[];
    filters: { tanggal: string; search: string };
    bedStats: { total: number; terisi: number; kosong: number };
}

export default function RekamMedisRanap({ rows, filters, bedStats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/rekam-medis/ranap',
            {
                tanggal: merged.tanggal || undefined,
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

    return (
        <AppLayout
            title="Rekam Medis Rawat Inap"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis & Casemix' },
                { label: 'Rekam Medis Rawat Inap' },
            ]}
        >
            <Head title="Rekam Medis Rawat Inap" />
            <div className="space-y-4">
                <div className="grid grid-cols-3 gap-3 text-center text-sm">
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Bed</div>
                        <div className="text-lg font-bold">{bedStats.total}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Bed Terisi</div>
                        <div className="text-lg font-bold text-amber-600">{bedStats.terisi}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Bed Kosong</div>
                        <div className="text-lg font-bold text-emerald-600">{bedStats.kosong}</div>
                    </div>
                </div>

                <PageCard title={`Rekam Medis Rawat Inap (${rows.length})`}>
                    <div className="mb-4 flex flex-wrap gap-2">
                        <input
                            type="date"
                            value={filters.tanggal}
                            onChange={(e) => visit({ tanggal: e.target.value })}
                            className={`${riltInputClass} max-w-[180px]`}
                        />
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari kode, No RM, nama, NIK..."
                            className={`${riltInputClass} max-w-sm`}
                        />
                    </div>

                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Kode / Masuk</th>
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">Ruangan / Bed / Dokter</th>
                                    <th className="p-2">Dokumen RM</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rows.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="p-6 text-center text-slate-500">
                                            Tidak ada kunjungan rawat inap ditemukan.
                                        </td>
                                    </tr>
                                ) : (
                                    rows.map((row) => (
                                        <tr key={row.id} className="border-b">
                                            <td className="p-2 text-xs">
                                                <div className="font-mono font-semibold">{row.kode}</div>
                                                <div className="text-slate-500">{row.tgl_masuk || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-medium">{row.nama}</div>
                                                <div className="font-mono text-xs text-slate-500">RM: {row.norm}</div>
                                            </td>
                                            <td className="p-2 text-xs">
                                                <div>{row.unit || '—'} ({row.bed || '—'})</div>
                                                <div className="text-slate-500">{row.dokter || '—'}</div>
                                            </td>
                                            <td className="p-2 text-xs">
                                                <div className="flex flex-wrap gap-1">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[11px] ${
                                                            row.has_asesmen
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-slate-100 text-slate-400'
                                                        }`}
                                                    >
                                                        Asesmen
                                                    </span>
                                                    <span className="rounded bg-blue-50 px-1.5 py-0.5 text-[11px] text-blue-700">
                                                        CPPT: {row.cppt_count}
                                                    </span>
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[11px] ${
                                                            row.has_resume
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-slate-100 text-slate-400'
                                                        }`}
                                                    >
                                                        Resume
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="p-2 text-right">
                                                <Link
                                                    href={`/rilt/rekam-medis/ranap/edit/${encodeURIComponent(row.kode)}`}
                                                    className="rounded border border-blue-200 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                >
                                                    Detail RM
                                                </Link>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>
        </AppLayout>
    );
}
