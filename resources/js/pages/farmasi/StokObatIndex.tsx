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

interface StokRow {
    id: number;
    kode: string;
    no_batch: string | null;
    nama: string;
    depo: string;
    jumlah_satuan: number;
    sisa_stok: number;
    harga_beli: number;
    tgl_input: string | null;
    tgl_expire: string | null;
}

interface Props {
    rows: { data: StokRow[]; total: number };
    obats: { id: number; nama: string; harga_beli: number; konversi_satuan: number }[];
    filters: { search: string; depo: string };
}

export default function StokObatIndex({ rows, obats, filters }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        obat_id: obats[0]?.id ?? 0,
        no_batch: '',
        depo: 'FARMASI UTAMA',
        jumlah_satuan: 1,
        harga_beli: 0,
        tgl_input: new Date().toISOString().slice(0, 10),
        tgl_expire: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/stok-obat', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Stok masuk ditambahkan.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Stok Masuk Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Stok Masuk Obat' }]}
        >
            <Head title="Stok Masuk Obat" />
            <PageCard
                title={`Stok Masuk Obat (${rows.total})`}
                actions={
                    <button type="button" onClick={() => setShowForm(true)} className={riltButtonPrimaryClass}>
                        + Tambah Stok Masuk
                    </button>
                }
            >
                <div className="mb-4 flex flex-wrap gap-2">
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/farmasi/stok-obat', { ...filters, search: e.currentTarget.value }, { preserveState: true })}
                        placeholder="Cari nama obat / batch / kode (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                    <select
                        value={filters.depo}
                        onChange={(e) => router.get('/rilt/farmasi/stok-obat', { ...filters, depo: e.target.value }, { preserveState: true })}
                        className={`${riltInputClass} max-w-[200px]`}
                    >
                        <option value="">Semua Depo</option>
                        <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                        <option value="DEPO IGD">DEPO IGD</option>
                        <option value="DEPO RAJAL">DEPO RAJAL</option>
                        <option value="DEPO RANAP">DEPO RANAP</option>
                    </select>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Batch</th>
                                <th className="p-2">Obat</th>
                                <th className="p-2">Depo</th>
                                <th className="p-2 text-right">Masuk / Sisa</th>
                                <th className="p-2">Tgl Input / ED</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">
                                        <div>{r.kode}</div>
                                        <div className="text-slate-500">{r.no_batch || '—'}</div>
                                    </td>
                                    <td className="p-2 font-medium">{r.nama}</td>
                                    <td className="p-2 text-xs">{r.depo}</td>
                                    <td className="p-2 text-right font-mono text-xs">{r.jumlah_satuan} / <strong>{r.sisa_stok}</strong></td>
                                    <td className="p-2 font-mono text-xs">{r.tgl_input || '—'} / {r.tgl_expire || '—'}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title="Tambah Stok Masuk Obat">
                <form onSubmit={submit} className="space-y-3">
                    <FormField label="Pilih Obat *">
                        <select className={riltInputClass} value={form.obat_id} onChange={(e) => setForm({ ...form, obat_id: Number(e.target.value) })} required>
                            {obats.map((o) => (
                                <option key={o.id} value={o.id}>{o.nama}</option>
                            ))}
                        </select>
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Depo">
                            <select className={riltInputClass} value={form.depo} onChange={(e) => setForm({ ...form, depo: e.target.value })}>
                                <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                                <option value="DEPO IGD">DEPO IGD</option>
                                <option value="DEPO RAJAL">DEPO RAJAL</option>
                                <option value="DEPO RANAP">DEPO RANAP</option>
                            </select>
                        </FormField>
                        <FormField label="No Batch">
                            <input type="text" className={riltInputClass} value={form.no_batch} onChange={(e) => setForm({ ...form, no_batch: e.target.value })} />
                        </FormField>
                        <FormField label="Jumlah Satuan *">
                            <input type="number" min={1} className={riltInputClass} value={form.jumlah_satuan} onChange={(e) => setForm({ ...form, jumlah_satuan: Number(e.target.value) })} required />
                        </FormField>
                        <FormField label="Harga Beli *">
                            <input type="number" min={0} className={riltInputClass} value={form.harga_beli} onChange={(e) => setForm({ ...form, harga_beli: Number(e.target.value) })} required />
                        </FormField>
                        <FormField label="Tanggal Input *">
                            <input type="date" className={riltInputClass} value={form.tgl_input} onChange={(e) => setForm({ ...form, tgl_input: e.target.value })} required />
                        </FormField>
                        <FormField label="Tanggal Expire">
                            <input type="date" className={riltInputClass} value={form.tgl_expire} onChange={(e) => setForm({ ...form, tgl_expire: e.target.value })} />
                        </FormField>
                    </div>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
