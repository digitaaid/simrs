import { Head, router } from '@inertiajs/react';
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

interface JaminanRow {
    id: number;
    kode: string;
    nama: string;
    slug: string | null;
    status: number;
}

interface Props {
    jaminans: { data: JaminanRow[]; total: number };
    search: string;
}

export default function JaminanIndex({ jaminans, search: initialSearch }: Props) {
    const [search, setSearch] = useState(initialSearch);
    const [showForm, setShowForm] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({ id: null as number | null, kode: '', nama: '', slug: '', status: 1 });
    const firstRender = useRef(true);

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => {
            router.get('/rilt/jaminan', { search: search || undefined }, { preserveState: true, preserveScroll: true, replace: true });
        }, 300);
        return () => clearTimeout(t);
    }, [search]);

    const openEdit = (row?: JaminanRow) => {
        if (row) {
            setForm({ id: row.id, kode: row.kode, nama: row.nama, slug: row.slug ?? '', status: row.status });
        } else {
            setForm({ id: null, kode: '', nama: '', slug: '', status: 1 });
        }
        setShowForm(true);
    };

    const submitForm = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/jaminan', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Data jaminan tersimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const submitImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) return;
        setBusy(true);
        router.post('/rilt/jaminan/import', { file: importFile }, {
            forceFormData: true,
            onSuccess: () => {
                setShowImport(false);
                setImportFile(null);
                showRiltToast('Import jaminan berhasil.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Data Jaminan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Data Jaminan' },
            ]}
        >
            <Head title="Data Jaminan" />
            <PageCard
                title={`Data Jaminan (${jaminans.total})`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button type="button" onClick={() => setShowImport(true)} className={riltButtonSecondaryClass}>Import Excel</button>
                        <a href="/rilt/jaminan/export" className={riltButtonSecondaryClass}>Export Excel</a>
                        <button type="button" onClick={() => openEdit()} className={riltButtonPrimaryClass}>+ Tambah Jaminan</button>
                    </div>
                }
            >
                <div className="mb-4">
                    <input
                        type="search"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari kode atau nama jaminan..."
                        className={`${riltInputClass} max-w-md`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode</th>
                                <th className="p-2">Nama Jaminan</th>
                                <th className="p-2">Slug</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {jaminans.data.map((row) => (
                                <tr key={row.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">{row.kode}</td>
                                    <td className="p-2 font-medium">{row.nama}</td>
                                    <td className="p-2 font-mono text-xs text-slate-500">{row.slug || '—'}</td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button type="button" onClick={() => openEdit(row)} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">Edit</button>
                                            <button type="button" onClick={() => confirm(`Hapus ${row.nama}?`) && router.delete(`/rilt/jaminan/${row.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title={form.id ? 'Edit Jaminan' : 'Tambah Jaminan'}>
                <form onSubmit={submitForm} className="space-y-3">
                    <FormField label="Kode *">
                        <input type="text" className={riltInputClass} value={form.kode} onChange={(e) => setForm({ ...form, kode: e.target.value })} required />
                    </FormField>
                    <FormField label="Nama Jaminan *">
                        <input type="text" className={riltInputClass} value={form.nama} onChange={(e) => setForm({ ...form, nama: e.target.value })} required />
                    </FormField>
                    <FormField label="Slug">
                        <input type="text" className={riltInputClass} value={form.slug} onChange={(e) => setForm({ ...form, slug: e.target.value })} />
                    </FormField>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Data Jaminan (.xlsx)">
                <form onSubmit={submitImport} className="space-y-4">
                    <input type="file" accept=".xlsx" onChange={(e) => setImportFile(e.target.files?.[0] ?? null)} className="block w-full text-sm" required />
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowImport(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Mengimport...' : 'Import'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
