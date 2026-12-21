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

interface PegawaiRow {
    id: number;
    name: string;
    username: string;
    email: string;
    phone: string | null;
    nik: string | null;
    nohp: string | null;
    departemen: string | null;
    pendidikan: string | null;
    sip: string | null;
    str: string | null;
    status: string;
    updated_at: string | null;
}

interface Props {
    pegawais: {
        data: PegawaiRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        search: string;
        sort: string;
        direction: 'asc' | 'desc';
    };
}

export default function PegawaiIndex({ pegawais, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/pegawai',
            {
                search: next.search || undefined,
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

    const sort = (field: string) => {
        visit({
            sort: field,
            direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
        });
    };

    const handleDelete = (row: PegawaiRow) => {
        if (!confirm(`Hapus data profil pegawai ${row.name}?`)) {
            return;
        }
        router.delete(`/rilt/pegawai/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Data pegawai berhasil dihapus.', 'success'),
        });
    };

    const sortIcon = (field: string) => {
        if (filters.sort !== field) return '';
        return filters.direction === 'asc' ? ' ▲' : ' ▼';
    };

    return (
        <AppLayout
            title="Data Pegawai"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Kepegawaian' },
                { label: 'Data Pegawai' },
            ]}
        >
            <Head title="Data Pegawai" />
            <div className="space-y-4">
                <PageCard
                    title={`Daftar Pegawai (${pegawais.total})`}
                    actions={
                        <Link href="/rilt/pegawai/create" className={riltButtonPrimaryClass}>
                            + Tambah Pegawai
                        </Link>
                    }
                >
                    <div className="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, email, NIK, no HP, departemen..."
                            className={`${riltInputClass} max-w-md`}
                        />
                        {search && (
                            <button
                                type="button"
                                onClick={() => setSearch('')}
                                className={riltButtonSecondaryClass}
                            >
                                Reset
                            </button>
                        )}
                    </div>

                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="cursor-pointer p-2" onClick={() => sort('name')}>
                                        Nama{sortIcon('name')}
                                    </th>
                                    <th className="cursor-pointer p-2" onClick={() => sort('email')}>
                                        Email{sortIcon('email')}
                                    </th>
                                    <th className="p-2">NIK</th>
                                    <th className="p-2">No HP</th>
                                    <th className="p-2">Departemen</th>
                                    <th className="p-2">SIP / STR</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {pegawais.data.length === 0 ? (
                                    <tr>
                                        <td colSpan={8} className="p-6 text-center text-slate-500">
                                            Tidak ada data pegawai ditemukan.
                                        </td>
                                    </tr>
                                ) : (
                                    pegawais.data.map((row) => (
                                        <tr
                                            key={row.id}
                                            className="border-b hover:bg-slate-50 dark:hover:bg-slate-800/50"
                                        >
                                            <td className="p-2 font-medium">
                                                <div>{row.name}</div>
                                                <div className="text-xs text-slate-500">@{row.username}</div>
                                            </td>
                                            <td className="p-2">{row.email}</td>
                                            <td className="p-2 font-mono text-xs">{row.nik || '—'}</td>
                                            <td className="p-2">{row.nohp || row.phone || '—'}</td>
                                            <td className="p-2">{row.departemen || '—'}</td>
                                            <td className="p-2 text-xs">
                                                <div>SIP: {row.sip || '—'}</div>
                                                <div className="text-slate-500">STR: {row.str || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <span
                                                    className={`inline-flex rounded-full px-2 py-0.5 text-xs font-medium ${
                                                        row.status === '1'
                                                            ? 'bg-emerald-100 text-emerald-700'
                                                            : 'bg-slate-200 text-slate-700'
                                                    }`}
                                                >
                                                    {row.status === '1' ? 'Aktif' : 'Nonaktif'}
                                                </span>
                                            </td>
                                            <td className="p-2 text-right">
                                                <div className="inline-flex gap-2">
                                                    <Link
                                                        href={`/rilt/pegawai/edit/${row.id}`}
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
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>

                    {pegawais.links.length > 3 && (
                        <div className="mt-4 flex flex-wrap gap-1">
                            {pegawais.links.map((link, idx) => (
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
            </div>
        </AppLayout>
    );
}
