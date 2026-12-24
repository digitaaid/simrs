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

interface BatchRow {
    id: number;
    obat_id: number;
    nama: string;
    satuan: string;
    no_batch: string;
    depo: string;
    sisa_stok: number;
    tgl_expire: string | null;
    sisa_hari: number | null;
}

interface LowStockRow {
    id: number;
    nama: string;
    satuan: string | null;
    golongan_obat: string;
    stok_aktual: number;
    stok_minimum: number;
    stok_buffer: number;
    harga_beli: number;
    rekomendasi_po: number;
    status_stok: string;
}

interface Props {
    expiredBatches: BatchRow[];
    nearEdBatches: BatchRow[];
    lowStockObats: LowStockRow[];
    suppliers: { id: number; nama: string }[];
    depos: string[];
    summary: {
        expired_count: number;
        near_ed_count: number;
        minus_count: number;
        low_stock_count: number;
    };
    filters: { bulan_ed: number; depo: string; search: string };
}

export default function MonitoringStokIndex({
    expiredBatches,
    nearEdBatches,
    lowStockObats,
    suppliers,
    depos,
    summary,
    filters,
}: Props) {
    const [tab, setTab] = useState<'low' | 'near_ed' | 'expired'>('low');
    const [selected, setSelected] = useState<Record<number, number>>({});
    const [showPoModal, setShowPoModal] = useState(false);
    const [supplierId, setSupplierId] = useState<number>(suppliers[0]?.id ?? 0);
    const [keterangan, setKeterangan] = useState('Draft PO dari Monitoring Stok Minimum/Buffer');
    const [busy, setBusy] = useState(false);

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/monitoring-stok', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const toggleSelect = (row: LowStockRow) => {
        setSelected((prev) => {
            const next = { ...prev };
            if (next[row.id]) {
                delete next[row.id];
            } else {
                next[row.id] = row.rekomendasi_po;
            }
            return next;
        });
    };

    const selectedCount = Object.keys(selected).length;

    const submitPo = (e: React.FormEvent) => {
        e.preventDefault();
        const items = Object.entries(selected).map(([obat_id, jumlah]) => ({ obat_id: Number(obat_id), jumlah }));
        if (!supplierId || items.length === 0) return;
        setBusy(true);
        router.post('/rilt/farmasi/monitoring-stok/buat-po', { supplier_id: supplierId, items, keterangan }, {
            onSuccess: () => {
                setShowPoModal(false);
                setSelected({});
                showRiltToast('success', 'Draft PO berhasil dibuat.');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Monitoring ED & Stok Minimum"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Monitoring ED & Stok Min' }]}
        >
            <Head title="Monitoring ED & Stok Minimum" />

            <div className="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div className="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-900 dark:bg-red-950/30">
                    <div className="text-xs text-red-700 dark:text-red-300">Sudah Kedaluwarsa</div>
                    <div className="text-2xl font-bold text-red-700 dark:text-red-300">{summary.expired_count}</div>
                </div>
                <div className="rounded-lg border border-amber-200 bg-amber-50 p-3 dark:border-amber-900 dark:bg-amber-950/30">
                    <div className="text-xs text-amber-700 dark:text-amber-300">Near-ED ({filters.bulan_ed} bln)</div>
                    <div className="text-2xl font-bold text-amber-700 dark:text-amber-300">{summary.near_ed_count}</div>
                </div>
                <div className="rounded-lg border border-rose-200 bg-rose-50 p-3 dark:border-rose-900 dark:bg-rose-950/30">
                    <div className="text-xs text-rose-700 dark:text-rose-300">Stok Minus</div>
                    <div className="text-2xl font-bold text-rose-700 dark:text-rose-300">{summary.minus_count}</div>
                </div>
                <div className="rounded-lg border border-sky-200 bg-sky-50 p-3 dark:border-sky-900 dark:bg-sky-950/30">
                    <div className="text-xs text-sky-700 dark:text-sky-300">Di Bawah Min / Buffer</div>
                    <div className="text-2xl font-bold text-sky-700 dark:text-sky-300">{summary.low_stock_count}</div>
                </div>
            </div>

            <PageCard
                title="Monitoring Expired Date & Stok Minimum/Buffer"
                actions={
                    tab === 'low' && selectedCount > 0 ? (
                        <button type="button" onClick={() => setShowPoModal(true)} className={riltButtonPrimaryClass}>
                            Buat Draft PO ({selectedCount})
                        </button>
                    ) : null
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-3">
                    <select value={filters.bulan_ed} onChange={(e) => visit({ bulan_ed: Number(e.target.value) })} className={riltInputClass}>
                        <option value={3}>Near-ED: 3 Bulan ke depan</option>
                        <option value={6}>Near-ED: 6 Bulan ke depan</option>
                        <option value={12}>Near-ED: 12 Bulan ke depan</option>
                    </select>
                    <select value={filters.depo} onChange={(e) => visit({ depo: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Depo</option>
                        {depos.map((d) => <option key={d} value={d}>{d}</option>)}
                    </select>
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari nama obat / no batch (Enter)..."
                        className={riltInputClass}
                    />
                </div>

                <div className="mb-4 flex flex-wrap gap-2 border-b pb-2">
                    <button
                        type="button"
                        onClick={() => setTab('low')}
                        className={tab === 'low' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Stok Minimum & Buffer ({lowStockObats.length})
                    </button>
                    <button
                        type="button"
                        onClick={() => setTab('near_ed')}
                        className={tab === 'near_ed' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Near-ED ({nearEdBatches.length})
                    </button>
                    <button
                        type="button"
                        onClick={() => setTab('expired')}
                        className={tab === 'expired' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Sudah Kedaluwarsa ({expiredBatches.length})
                    </button>
                </div>

                {tab === 'low' && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="w-10 p-2">PO</th>
                                    <th className="p-2">Nama Obat</th>
                                    <th className="p-2">Golongan</th>
                                    <th className="p-2 text-right">Stok</th>
                                    <th className="p-2 text-right">Min / Buffer</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Rekomendasi PO</th>
                                </tr>
                            </thead>
                            <tbody>
                                {lowStockObats.map((o) => {
                                    const checked = selected[o.id] !== undefined;
                                    return (
                                        <tr key={o.id} className="border-b">
                                            <td className="p-2">
                                                <input type="checkbox" checked={checked} onChange={() => toggleSelect(o)} />
                                            </td>
                                            <td className="p-2 text-xs font-medium">{o.nama} <span className="text-slate-400">{o.satuan ?? ''}</span></td>
                                            <td className="p-2 text-xs">{o.golongan_obat}</td>
                                            <td className={`p-2 text-right font-mono text-xs ${o.stok_aktual < 0 ? 'font-bold text-red-600' : ''}`}>{o.stok_aktual}</td>
                                            <td className="p-2 text-right font-mono text-xs">{o.stok_minimum} / {o.stok_buffer}</td>
                                            <td className="p-2 text-xs">
                                                <span className={`rounded px-2 py-0.5 text-[11px] font-medium ${o.status_stok === 'Minus' ? 'bg-red-100 text-red-700' : o.status_stok === 'Di Bawah Min' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700'}`}>
                                                    {o.status_stok}
                                                </span>
                                            </td>
                                            <td className="p-2 text-right">
                                                {checked ? (
                                                    <input
                                                        type="number"
                                                        min={1}
                                                        value={selected[o.id]}
                                                        onChange={(e) => setSelected((prev) => ({ ...prev, [o.id]: Math.max(1, Number(e.target.value)) }))}
                                                        className="w-20 rounded border px-2 py-1 text-right text-xs"
                                                    />
                                                ) : (
                                                    <span className="font-mono text-xs">{o.rekomendasi_po}</span>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })}
                                {lowStockObats.length === 0 && (
                                    <tr><td colSpan={7} className="p-4 text-center text-xs text-slate-500">Semua stok obat aman.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}

                {(tab === 'near_ed' || tab === 'expired') && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Obat</th>
                                    <th className="p-2">No. Batch</th>
                                    <th className="p-2">Depo</th>
                                    <th className="p-2 text-right">Sisa Stok</th>
                                    <th className="p-2">Tgl. Expire</th>
                                    <th className="p-2 text-right">Sisa Hari</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(tab === 'near_ed' ? nearEdBatches : expiredBatches).map((b) => (
                                    <tr key={b.id} className="border-b">
                                        <td className="p-2 text-xs font-medium">{b.nama}</td>
                                        <td className="p-2 font-mono text-xs">{b.no_batch}</td>
                                        <td className="p-2 text-xs">{b.depo}</td>
                                        <td className="p-2 text-right font-mono text-xs">{b.sisa_stok} {b.satuan}</td>
                                        <td className="p-2 font-mono text-xs">{b.tgl_expire || '—'}</td>
                                        <td className={`p-2 text-right font-mono text-xs font-semibold ${(b.sisa_hari ?? 0) < 0 ? 'text-red-600' : 'text-amber-700'}`}>
                                            {b.sisa_hari !== null ? `${b.sisa_hari} hari` : '—'}
                                        </td>
                                    </tr>
                                ))}
                                {(tab === 'near_ed' ? nearEdBatches : expiredBatches).length === 0 && (
                                    <tr><td colSpan={6} className="p-4 text-center text-xs text-slate-500">Tidak ada batch dalam kategori ini.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}
            </PageCard>

            <Modal open={showPoModal} onClose={() => setShowPoModal(false)} title={`Buat Draft PO (${selectedCount} obat)`}>
                <form onSubmit={submitPo} className="space-y-3">
                    <FormField label="Supplier / PBF" required>
                        <select value={supplierId} onChange={(e) => setSupplierId(Number(e.target.value))} className={riltInputClass} required>
                            {suppliers.map((s) => <option key={s.id} value={s.id}>{s.nama}</option>)}
                        </select>
                    </FormField>
                    <FormField label="Keterangan">
                        <input value={keterangan} onChange={(e) => setKeterangan(e.target.value)} className={riltInputClass} />
                    </FormField>
                    <div className="flex justify-end gap-2 pt-2">
                        <button type="button" onClick={() => setShowPoModal(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Buat Draft PO'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
