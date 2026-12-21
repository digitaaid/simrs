import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface IgdRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string | null;
    unit: string | null;
    dokter: string | null;
    jaminan: string | null;
    status: string;
}

interface Props {
    title: string;
    kind: 'pendaftaran' | 'keperawatan' | 'pemeriksaan';
    rows: IgdRow[];
    filters: { tanggal: string; search: string };
}

export default function IgdQueue({ title, kind, rows, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);
    const baseUrl = `/rilt/igd/${kind}`;

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            baseUrl,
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
            title={title}
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Gawat Darurat' }, { label: title }]}
        >
            <Head title={title} />
            <PageCard title={`${title} (${rows.length})`}>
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
                                <th className="p-2">Unit / Dokter</th>
                                <th className="p-2">Jaminan</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="p-6 text-center text-slate-500">
                                        Tidak ada pasien IGD ditemukan.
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
                                            <div>{row.unit || '—'}</div>
                                            <div className="text-slate-500">{row.dokter || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs">{row.jaminan || '—'}</td>
                                        <td className="p-2 text-right">
                                            <Link
                                                href={`${baseUrl}/proses/${encodeURIComponent(row.kode)}`}
                                                className="rounded border border-blue-200 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                            >
                                                Proses
                                            </Link>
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
