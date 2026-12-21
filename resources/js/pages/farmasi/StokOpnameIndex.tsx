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

interface OpnameRow {
    id: number;
    kode_opname: string;
    tgl_opname: string;
    nama_obat: string;
    depo: string;
    stok_sistem: number;
    stok_fisik: number;
    selisih: number;
    alasan: string | null;
}

interface Props {
    rows: { data: OpnameRow[]; total: number };
    obats: { id: number; nama: string; stok_aktual: number; satuan: string | null }[];
    minusCount: number;
    search: string;
}

export default function StokOpnameIndex({ rows, obats, minusCount, search }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [busy, setBusy] = useState(false);
    const [form, setForm] = useState({
        obat_id: obats[0]?.id ?? 0,
        depo: 'FARMASI UTAMA',
        tgl_opname: new Date().toISOString().slice(0, 10),
        stok_fisik: obats[0]?.stok_aktual ?? 0,
        alasan: 'Penyesuaian Stok Fisik Rutin',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/stok-opname', form, {
            onSuccess: () => {
                setShowForm(false);
                showRiltToast('Stok opname dicatat.', 'success');
            },
            onFinish: () => setBusy(false),
        });
    };

    const normalisasi = () => {
        if (!confirm(`Normalisasi ${minusCount} obat dengan stok minus menjadi 0?`)) return;
        router.post('/rilt/farmasi/stok-opname/normalisasi', {}, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Stok Opname Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Stok Opname' }]}
        >
            <Head title="Stok Opname Obat" />
            <PageCard
                title={`Stok Opname Obat (${rows.total})`}
                actions={
                    <div className="flex gap-2">
                        {minusCount > 0 && (
                            <button type="button" onClick={normalisasi} className={riltButtonSecondaryClass}>
                                Normalisasi Stok Minus ({minusCount})
                            </button>
                        )}
                        <button type="button" onClick={() => setShowForm(true)} className={riltButtonPrimaryClass}>
                            + Catat Opname
                        </button>
                    </div>
                }
            >
                <div className="mb-4">
                    <input
                        type="search"
                        defaultValue={search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/farmasi/stok-opname', { search: e.currentTarget.value }, { preserveState: true })}
                        placeholder="Cari nama obat / kode opname (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Tanggal</th>
                                <th className="p-2">Obat / Depo</th>
                                <th className="p-2 text-right">Sistem</th>
                                <th className="p-2 text-right">Fisik</th>
                                <th className="p-2 text-right">Selisih</th>
                                <th className="p-2">Alasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">{r.kode_opname} ({r.tgl_opname})</td>
                                    <td className="p-2 text-xs">
                                        <div className="font-medium">{r.nama_obat}</div>
                                        <div className="text-slate-500">{r.depo}</div>
                                    </td>
                                    <td className="p-2 text-right font-mono text-xs">{r.stok_sistem}</td>
                                    <td className="p-2 text-right font-mono text-xs">{r.stok_fisik}</td>
                                    <td className={`p-2 text-right font-mono text-xs font-semibold ${r.selisih < 0 ? 'text-red-600' : 'text-emerald-600'}`}>
                                        {r.selisih > 0 ? `+${r.selisih}` : r.selisih}
                                    </td>
                                    <td className="p-2 text-xs">{r.alasan || '—'}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title="Catat Stok Opname">
                <form onSubmit={submit} className="space-y-3">
                    <FormField label="Obat *">
                        <select
                            className={riltInputClass}
                            value={form.obat_id}
                            onChange={(e) => {
                                const id = Number(e.target.value);
                                const found = obats.find((o) => o.id === id);
                                setForm({ ...form, obat_id: id, stok_fisik: found?.stok_aktual ?? 0 });
                            }}
                        >
                            {obats.map((o) => (
                                <option key={o.id} value={o.id}>
                                    {o.nama} (Sistem: {o.stok_aktual})
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Tanggal">
                            <input type="date" className={riltInputClass} value={form.tgl_opname} onChange={(e) => setForm({ ...form, tgl_opname: e.target.value })} required />
                        </FormField>
                        <FormField label="Stok Fisik *">
                            <input type="number" min={0} className={riltInputClass} value={form.stok_fisik} onChange={(e) => setForm({ ...form, stok_fisik: Number(e.target.value) })} required />
                        </FormField>
                    </div>
                    <FormField label="Alasan">
                        <input type="text" className={riltInputClass} value={form.alasan} onChange={(e) => setForm({ ...form, alasan: e.target.value })} required />
                    </FormField>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
