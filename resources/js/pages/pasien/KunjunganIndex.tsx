import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface KunjunganRow {
    id: number;
    kode: string;
    counter: number;
    tgl_masuk: string | null;
    norm: string;
    nama: string;
    unit_nama: string | null;
    dokter_nama: string | null;
    jaminan: string;
    sep: string | null;
    jeniskunjungan: string;
    status: string;
}

interface Props {
    kunjungans: {
        data: KunjunganRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        search: string;
        tanggal: string;
        jenis: string;
        status: string;
        unit: string;
        sort: string;
        direction: 'asc' | 'desc';
    };
    units: { kode: string; nama: string }[];
    jaminans: Record<string, string>;
}

const statusLabel: Record<string, { text: string; cls: string }> = {
    '1': { text: 'Aktif / Proses', cls: 'bg-blue-100 text-blue-700' },
    '2': { text: 'Selesai', cls: 'bg-emerald-100 text-emerald-700' },
    '99': { text: 'Batal', cls: 'bg-red-100 text-red-700' },
};

export default function KunjunganIndex({ kunjungans, filters, units, jaminans }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/kunjungan-pasien',
            {
                search: next.search || undefined,
                tanggal: next.tanggal || undefined,
                jenis: next.jenis || undefined,
                status: next.status || undefined,
                unit: next.unit || undefined,
                sort: next.sort,
                direction: next.direction,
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

    const handleDelete = (row: KunjunganRow) => {
        if (!confirm(`Hapus kunjungan ${row.kode} (${row.nama})?`)) return;
        router.delete(`/rilt/kunjungan-pasien/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Data kunjungan berhasil dihapus.', 'success'),
        });
    };

    return (
        <AppLayout
            title="Data Kunjungan Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: 'Data Kunjungan Pasien' },
            ]}
        >
            <Head title="Data Kunjungan Pasien" />
            <PageCard
                title={`Data Kunjungan Pasien (${kunjungans.total})`}
                actions={
                    <Link href="/rilt/kunjungan-pasien/create" className={riltButtonPrimaryClass}>
                        + Tambah Kunjungan
                    </Link>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-5">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari kode, No RM, nama, SEP..."
                        className={riltInputClass}
                    />
                    <input
                        type="date"
                        value={filters.tanggal}
                        onChange={(e) => visit({ tanggal: e.target.value })}
                        className={riltInputClass}
                    />
                    <select
                        value={filters.unit}
                        onChange={(e) => visit({ unit: e.target.value })}
                        className={riltInputClass}
                    >
                        <option value="">Semua Unit</option>
                        {units.map((u) => (
                            <option key={u.kode} value={u.kode}>
                                {u.nama}
                            </option>
                        ))}
                    </select>
                    <select
                        value={filters.status}
                        onChange={(e) => visit({ status: e.target.value })}
                        className={riltInputClass}
                    >
                        <option value="">Semua Status</option>
                        <option value="1">Aktif / Proses</option>
                        <option value="2">Selesai</option>
                        <option value="99">Batal</option>
                    </select>
                    <button
                        type="button"
                        onClick={() => {
                            setSearch('');
                            visit({ search: '', tanggal: '', jenis: '', status: '', unit: '' });
                        }}
                        className={riltButtonSecondaryClass}
                    >
                        Reset Filter
                    </button>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Tgl Masuk</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Unit / Dokter</th>
                                <th className="p-2">Jaminan / SEP</th>
                                <th className="p-2">Status</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {kunjungans.data.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="p-6 text-center text-slate-500">
                                        Tidak ada data kunjungan ditemukan.
                                    </td>
                                </tr>
                            ) : (
                                kunjungans.data.map((row) => {
                                    const st = statusLabel[row.status] ?? {
                                        text: row.status,
                                        cls: 'bg-slate-100 text-slate-700',
                                    };
                                    return (
                                        <tr key={row.id} className="border-b">
                                            <td className="p-2 text-xs">
                                                <div className="font-mono font-semibold">{row.kode}</div>
                                                <div className="text-slate-500">{row.tgl_masuk || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-medium">{row.nama}</div>
                                                <div className="font-mono text-xs text-slate-500">
                                                    RM: {row.norm} (Ke-{row.counter})
                                                </div>
                                            </td>
                                            <td className="p-2 text-xs">
                                                <div className="font-medium">{row.unit_nama || '—'}</div>
                                                <div className="text-slate-500">{row.dokter_nama || '—'}</div>
                                            </td>
                                            <td className="p-2 text-xs">
                                                <div>{jaminans[row.jaminan] || row.jaminan}</div>
                                                <div className="font-mono text-slate-500">{row.sep || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <span className={`inline-flex rounded-full px-2 py-0.5 text-xs font-medium ${st.cls}`}>
                                                    {st.text}
                                                </span>
                                            </td>
                                            <td className="p-2 text-right">
                                                <div className="inline-flex gap-1.5">
                                                    <Link
                                                        href={`/rilt/kunjungan-pasien/edit/${row.id}`}
                                                        className="rounded border border-blue-200 px-2 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                    >
                                                        Edit
                                                    </Link>
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDelete(row)}
                                                        className="rounded border border-red-200 px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {kunjungans.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap gap-1">
                        {kunjungans.links.map((link, idx) => (
                            <button
                                key={idx}
                                type="button"
                                disabled={!link.url}
                                onClick={() =>
                                    link.url &&
                                    router.get(link.url, {}, { preserveState: true, preserveScroll: true })
                                }
                                className={`rounded border px-3 py-1 text-xs ${
                                    link.active
                                        ? 'border-blue-600 bg-blue-600 text-white'
                                        : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40'
                                }`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
