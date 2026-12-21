import { Head, router } from '@inertiajs/react';
import React, { useState } from 'react';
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

interface SupplierRow {
    id: number;
    nama: string;
    alamat: string;
    distributor: string | null;
    kontak: string;
    email: string | null;
    nohp: string | null;
}

interface Props {
    rows: { data: SupplierRow[]; total: number };
    search: string;
}

export default function SupplierObatIndex({ rows, search }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [file, setFile] = useState<File | null>(null);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({ id: null as number | null, nama: '', alamat: '', distributor: '', kontak: '', email: '', nohp: '' });

    const openEdit = (r?: SupplierRow) => {
        if (r) {
            setForm({ id: r.id, nama: r.nama, alamat: r.alamat, distributor: r.distributor ?? '', kontak: r.kontak, email: r.email ?? '', nohp: r.nohp ?? '' });
        } else {
            setForm({ id: null, nama: '', alamat: '', distributor: '', kontak: '', email: '', nohp: '' });
        }
        setShowForm(true);
    };

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/supplier-obat', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Supplier tersimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const submitImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!file) return;
        setBusy(true);
        router.post('/rilt/farmasi/supplier-obat/import', { file }, {
            forceFormData: true,
            onSuccess: () => {
                setShowImport(false);
                setFile(null);
                showRiltToast('Import berhasil.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Supplier Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Supplier Obat' }]}
        >
            <Head title="Supplier Obat" />
            <PageCard
                title={`Supplier Obat (${rows.total})`}
                actions={
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setShowImport(true)} className={riltButtonSecondaryClass}>Import Excel</button>
                        <a href="/rilt/farmasi/supplier-obat/export" className={riltButtonSecondaryClass}>Export Excel</a>
                        <button type="button" onClick={() => openEdit()} className={riltButtonPrimaryClass}>+ Tambah Supplier</button>
                    </div>
                }
            >
                <div className="mb-4">
                    <input
                        type="search"
                        defaultValue={search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/farmasi/supplier-obat', { search: e.currentTarget.value }, { preserveState: true })}
                        placeholder="Cari supplier (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama / Distributor</th>
                                <th className="p-2">Kontak / HP</th>
                                <th className="p-2">Alamat</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2">
                                        <div className="font-medium">{r.nama}</div>
                                        <div className="text-xs text-slate-500">{r.distributor || '—'}</div>
                                    </td>
                                    <td className="p-2 text-xs">{r.kontak} ({r.nohp || '—'})</td>
                                    <td className="p-2 text-xs">{r.alamat}</td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button type="button" onClick={() => openEdit(r)} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">Edit</button>
                                            <button type="button" onClick={() => confirm(`Hapus ${r.nama}?`) && router.delete(`/rilt/farmasi/supplier-obat/${r.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title={form.id ? 'Edit Supplier' : 'Tambah Supplier'}>
                <form onSubmit={submit} className="space-y-3">
                    <FormField label="Nama Supplier *">
                        <input type="text" className={riltInputClass} value={form.nama} onChange={(e) => setForm({ ...form, nama: e.target.value })} required />
                    </FormField>
                    <FormField label="Distributor">
                        <input type="text" className={riltInputClass} value={form.distributor} onChange={(e) => setForm({ ...form, distributor: e.target.value })} />
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Kontak *">
                            <input type="text" className={riltInputClass} value={form.kontak} onChange={(e) => setForm({ ...form, kontak: e.target.value })} required />
                        </FormField>
                        <FormField label="No HP">
                            <input type="text" className={riltInputClass} value={form.nohp} onChange={(e) => setForm({ ...form, nohp: e.target.value })} />
                        </FormField>
                    </div>
                    <FormField label="Alamat *">
                        <textarea rows={2} className={riltInputClass} value={form.alamat} onChange={(e) => setForm({ ...form, alamat: e.target.value })} required />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>

            <Modal open={showImport} onClose={() => setShowImport(false)} title="Import Supplier (.xlsx)">
                <form onSubmit={submitImport} className="space-y-4">
                    <input type="file" accept=".xlsx" onChange={(e) => setFile(e.target.files?.[0] ?? null)} className="block w-full text-sm" required />
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowImport(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Mengimport...' : 'Import'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
