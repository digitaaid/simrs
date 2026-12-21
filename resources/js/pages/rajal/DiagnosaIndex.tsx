import { Head, Link, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface DiagnosaRow {
    id: number;
    nama: string;
}

interface Props {
    items: {
        data: DiagnosaRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        search: string;
    };
}

export default function DiagnosaIndex({ items, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [showForm, setShowForm] = useState(false);
    const [formId, setFormId] = useState<number | null>(null);
    const [nama, setNama] = useState('');
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => {
            router.get(
                '/rilt/diagnosa',
                { search: search || undefined },
                { preserveState: true, preserveScroll: true, replace: true },
            );
        }, 300);
        return () => clearTimeout(t);
    }, [search]);

    const openCreate = () => {
        setFormId(null);
        setNama('');
        setShowForm(true);
    };

    const openEdit = (row: DiagnosaRow) => {
        setFormId(row.id);
        setNama(row.nama);
        setShowForm(true);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/diagnosa',
            { id: formId, nama },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setShowForm(false);
                    showRiltToast('success', 'Data diagnosa berhasil disimpan.');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleDelete = (row: DiagnosaRow) => {
        if (!confirm(`Hapus diagnosa "${row.nama}"?`)) return;
        router.delete(`/rilt/diagnosa/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Data diagnosa berhasil dihapus.'),
        });
    };

    return (
        <AppLayout
            title="Master Data Diagnosa"
            subtitle="Pengelolaan daftar referensi diagnosa"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Rawat Jalan' },
                { label: 'Diagnosa' },
            ]}
        >
            <Head title="Data Diagnosa" />

            <PageCard
                title={`Data Diagnosa (${items.total})`}
                actions={
                    <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                        + Tambah Diagnosa
                    </button>
                }
            >
                <div className="mb-4 max-w-md">
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama diagnosa..."
                        className={riltInputClass}
                    />
                </div>

                <ResponsiveTable>
                    <table className="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                        <thead className="bg-slate-50 text-left font-semibold text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                            <tr>
                                <th className="w-16 px-3 py-2.5">ID</th>
                                <th className="px-3 py-2.5">Nama Diagnosa</th>
                                <th className="px-3 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                            {items.data.length === 0 ? (
                                <tr>
                                    <td colSpan={3} className="px-3 py-8 text-center text-slate-500">
                                        Belum ada data diagnosa.
                                    </td>
                                </tr>
                            ) : (
                                items.data.map((row) => (
                                    <tr key={row.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="px-3 py-2 text-slate-500">{row.id}</td>
                                        <td className="px-3 py-2 font-medium text-slate-900 dark:text-white">
                                            {row.nama}
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="cursor-pointer rounded-md border border-slate-300 px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200"
                                                >
                                                    Edit
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => handleDelete(row)}
                                                    className="cursor-pointer rounded-md border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300"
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

                {items.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap items-center justify-end gap-1">
                        {items.links.map((link, idx) =>
                            link.url ? (
                                <Link
                                    key={idx}
                                    href={link.url}
                                    preserveScroll
                                    preserveState
                                    className={`rounded-md px-2.5 py-1 text-xs ${
                                        link.active
                                            ? 'bg-teal-600 font-semibold text-white'
                                            : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ) : (
                                <span
                                    key={idx}
                                    className="rounded-md px-2.5 py-1 text-xs text-slate-400"
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ),
                        )}
                    </div>
                )}
            </PageCard>

            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={formId ? 'Edit Diagnosa' : 'Tambah Diagnosa'}
                size="sm"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" form="diagnosa-form" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan'}
                        </button>
                    </div>
                }
            >
                <form id="diagnosa-form" onSubmit={handleSubmit}>
                    <FormField label="Nama Diagnosa" required>
                        <input
                            type="text"
                            value={nama}
                            onChange={(e) => setNama(e.target.value)}
                            className={riltInputClass}
                            required
                        />
                    </FormField>
                </form>
            </Modal>
        </AppLayout>
    );
}
