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

interface MutasiRow {
    id: number;
    kode_mutasi: string;
    tanggal: string | null;
    depo_asal: string;
    depo_tujuan: string;
    status: string;
    keterangan: string | null;
    items_count: number;
}

interface Props {
    rows: { data: MutasiRow[]; total: number };
    obats: { id: number; nama: string; satuan: string | null }[];
    depos: string[];
    statusFilter: string;
}

export default function MutasiDepoIndex({ rows, obats, depos, statusFilter }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [busy, setBusy] = useState(false);
    const [depoAsal, setDepoAsal] = useState(depos[0] ?? 'FARMASI UTAMA');
    const [depoTujuan, setDepoTujuan] = useState(depos[1] ?? 'DEPO IGD');
    const [obatId, setObatId] = useState(obats[0]?.id ?? 0);
    const [qty, setQty] = useState(1);
    const [keterangan, setKeterangan] = useState('');

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/farmasi/mutasi-depo',
            {
                depo_asal: depoAsal,
                depo_tujuan: depoTujuan,
                keterangan,
                items: [{ obat_id: obatId, qty_request: qty }],
            },
            {
                onSuccess: () => {
                    setShowForm(false);
                    showRiltToast('Request mutasi dibuat.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Mutasi Antar Depo"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Mutasi Antar Depo' }]}
        >
            <Head title="Mutasi Antar Depo" />
            <PageCard
                title={`Mutasi Antar Depo (${rows.total})`}
                actions={
                    <button type="button" onClick={() => setShowForm(true)} className={riltButtonPrimaryClass}>
                        + Request Mutasi
                    </button>
                }
            >
                <div className="mb-4">
                    <select
                        value={statusFilter}
                        onChange={(e) => router.get('/rilt/farmasi/mutasi-depo', { status: e.target.value || undefined }, { preserveState: true })}
                        className={`${riltInputClass} max-w-[200px]`}
                    >
                        <option value="">Semua Status</option>
                        <option value="PENDING">PENDING</option>
                        <option value="SELESAI">SELESAI</option>
                        <option value="DITOLAK">DITOLAK</option>
                    </select>
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Tanggal</th>
                                <th className="p-2">Asal → Tujuan</th>
                                <th className="p-2">Status</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 font-mono text-xs">{r.kode_mutasi} ({r.tanggal || '—'})</td>
                                    <td className="p-2 text-xs">{r.depo_asal} → {r.depo_tujuan} ({r.items_count} item)</td>
                                    <td className="p-2 text-xs font-semibold">{r.status}</td>
                                    <td className="p-2 text-right">
                                        {r.status === 'PENDING' && (
                                            <div className="inline-flex gap-1.5">
                                                <button type="button" onClick={() => router.post(`/rilt/farmasi/mutasi-depo/${r.id}/approve`, {}, { preserveScroll: true })} className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700">Setujui</button>
                                                <button type="button" onClick={() => router.post(`/rilt/farmasi/mutasi-depo/${r.id}/tolak`, {}, { preserveScroll: true })} className="rounded border border-red-200 px-2 py-1 text-xs text-red-600">Tolak</button>
                                            </div>
                                        )}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title="Request Mutasi Antar Depo">
                <form onSubmit={submit} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Depo Asal">
                            <select className={riltInputClass} value={depoAsal} onChange={(e) => setDepoAsal(e.target.value)}>
                                {depos.map((d) => <option key={d} value={d}>{d}</option>)}
                            </select>
                        </FormField>
                        <FormField label="Depo Tujuan">
                            <select className={riltInputClass} value={depoTujuan} onChange={(e) => setDepoTujuan(e.target.value)}>
                                {depos.map((d) => <option key={d} value={d}>{d}</option>)}
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Obat">
                        <select className={riltInputClass} value={obatId} onChange={(e) => setObatId(Number(e.target.value))}>
                            {obats.map((o) => <option key={o.id} value={o.id}>{o.nama}</option>)}
                        </select>
                    </FormField>
                    <FormField label="Jumlah Request">
                        <input type="number" min={1} className={riltInputClass} value={qty} onChange={(e) => setQty(Number(e.target.value))} required />
                    </FormField>
                    <FormField label="Keterangan">
                        <input type="text" className={riltInputClass} value={keterangan} onChange={(e) => setKeterangan(e.target.value)} />
                    </FormField>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Mengirim...' : 'Kirim Request'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
