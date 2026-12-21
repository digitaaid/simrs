import { Head, Link, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface PasienRow {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    idpatient: string | null;
    gender: string | null;
    tgl_lahir: string | null;
    nohp: string | null;
    alamat: string | null;
    status: number;
    is_meninggal: boolean;
}

interface Props {
    pasiens: {
        data: PasienRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        search: string;
        sort: string;
        direction: 'asc' | 'desc';
    };
}

export default function PasienIndex({ pasiens, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/pasien',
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

    const handleDelete = (row: PasienRow) => {
        if (!confirm(`Hapus data pasien ${row.nama} (${row.norm})?`)) return;
        router.delete(`/rilt/pasien/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Data pasien berhasil dihapus.', 'success'),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post(
            '/rilt/pasien/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    showRiltToast('Import pasien berhasil.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const sortIcon = (field: string) =>
        filters.sort === field ? (filters.direction === 'asc' ? ' ▲' : ' ▼') : '';

    return (
        <AppLayout
            title="Data Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien' },
                { label: 'Data Pasien' },
            ]}
        >
            <Head title="Data Pasien" />
            <PageCard
                title={`Data Pasien (${pasiens.total})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => setShowImport(true)}
                            className={riltButtonSecondaryClass}
                        >
                            Import Excel
                        </button>
                        <a href="/rilt/pasien/export" className={riltButtonSecondaryClass}>
                            Export Excel
                        </a>
                        <Link href="/rilt/pasien/create" className={riltButtonPrimaryClass}>
                            + Tambah Pasien
                        </Link>
                    </div>
                }
            >
                <div className="mb-4 flex flex-wrap items-center gap-2">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari No RM, nama, NIK, No Kartu BPJS, alamat..."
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
                                <th className="cursor-pointer p-2" onClick={() => sort('norm')}>
                                    No RM{sortIcon('norm')}
                                </th>
                                <th className="cursor-pointer p-2" onClick={() => sort('nama')}>
                                    Nama{sortIcon('nama')}
                                </th>
                                <th className="cursor-pointer p-2" onClick={() => sort('nik')}>
                                    NIK / BPJS{sortIcon('nik')}
                                </th>
                                <th className="cursor-pointer p-2" onClick={() => sort('tgl_lahir')}>
                                    Tgl Lahir / JK{sortIcon('tgl_lahir')}
                                </th>
                                <th className="p-2">No HP / Alamat</th>
                                <th className="p-2">SatuSehat</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {pasiens.data.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="p-6 text-center text-slate-500">
                                        Tidak ada data pasien.
                                    </td>
                                </tr>
                            ) : (
                                pasiens.data.map((row) => (
                                    <tr key={row.id} className="border-b hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <td className="p-2 font-mono text-xs font-semibold">{row.norm}</td>
                                        <td className="p-2">
                                            <div className="font-medium">{row.nama}</div>
                                            {row.is_meninggal && (
                                                <span className="rounded bg-red-100 px-1.5 py-0.5 text-[10px] font-medium text-red-700">
                                                    Meninggal
                                                </span>
                                            )}
                                        </td>
                                        <td className="p-2 font-mono text-xs">
                                            <div>NIK: {row.nik || '—'}</div>
                                            <div className="text-slate-500">BPJS: {row.nomorkartu || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>{row.tgl_lahir || '—'}</div>
                                            <div className="text-slate-500">{row.gender || '—'}</div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>{row.nohp || '—'}</div>
                                            <div className="max-w-xs truncate text-slate-500">{row.alamat || '—'}</div>
                                        </td>
                                        <td className="p-2 font-mono text-xs">
                                            {row.idpatient ? (
                                                <span className="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700">
                                                    {row.idpatient}
                                                </span>
                                            ) : (
                                                <span className="text-slate-400">Belum sinkron</span>
                                            )}
                                        </td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <a
                                                    href={`/rilt/pasien/print-label?norm=${encodeURIComponent(row.norm)}`}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="rounded border border-slate-200 px-2 py-1 text-xs text-slate-700 hover:bg-slate-50"
                                                >
                                                    Label
                                                </a>
                                                <Link
                                                    href={`/rilt/pasien/edit/${encodeURIComponent(row.norm)}`}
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

                {pasiens.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap gap-1">
                        {pasiens.links.map((link, idx) => (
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

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Data Pasien (.xlsx)">
                <form onSubmit={handleImport} className="space-y-4">
                    <input
                        type="file"
                        accept=".xlsx"
                        onChange={(e) => setImportFile(e.target.files?.[0] ?? null)}
                        className="block w-full text-sm"
                        required
                    />
                    <div className="flex justify-end gap-2">
                        <button
                            type="button"
                            onClick={() => setShowImport(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Mengimport...' : 'Import'}
                        </button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
