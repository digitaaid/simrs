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

interface Props {
    rows: { data: { id: number; nama: string }[]; total: number };
    search: string;
}

export default function DiagnosaIndex({ rows, search }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState({ id: null as number | null, nama: '' });
    const [busy, setBusy] = useState(false);

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/diagnosa', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Data diagnosa tersimpan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Master Diagnosa"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Rawat Jalan' }, { label: 'Diagnosa' }]}
        >
            <Head title="Master Diagnosa" />
            <PageCard
                title={`Master Diagnosa (${rows.total})`}
                actions={
                    <button type="button" onClick={() => { setForm({ id: null, nama: '' }); setShowForm(true); }} className={riltButtonPrimaryClass}>
                        + Tambah Diagnosa
                    </button>
                }
            >
                <div className="mb-4">
                    <input
                        type="search"
                        defaultValue={search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/diagnosa', { search: e.currentTarget.value }, { preserveState: true })}
                        placeholder="Cari diagnosa (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Nama Diagnosa</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-medium">{r.nama}</td>
                                    <td className="p-2 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button type="button" onClick={() => { setForm({ id: r.id, nama: r.nama }); setShowForm(true); }} className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600">Edit</button>
                                            <button type="button" onClick={() => confirm(`Hapus ${r.nama}?`) && router.delete(`/rilt/diagnosa/${r.id}`, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title={form.id ? 'Edit Diagnosa' : 'Tambah Diagnosa'}>
                <form onSubmit={submit} className="space-y-3">
                    <FormField label="Nama Diagnosa *">
                        <input type="text" className={riltInputClass} value={form.nama} onChange={(e) => setForm({ ...form, nama: e.target.value })} required />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
