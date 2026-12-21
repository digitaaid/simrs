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

interface OtcRow {
    id: number;
    kode: string;
    waktu: string | null;
    nama: string;
    norm: string;
    dokter_luar: string | null;
    status: string;
    total: number;
    items_count: number;
}

interface ObatOption {
    id: number;
    nama: string;
    harga_jual: number;
    stok_aktual: number;
}

interface Props {
    rows: { data: OtcRow[]; total: number };
    apotekers: { id: number; nama: string }[];
    filters: { tanggal: string; search: string; status: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function PenjualanObatIndex({ rows, apotekers, filters }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [busy, setBusy] = useState(false);
    const [nama, setNama] = useState('');
    const [dokterLuar, setDokterLuar] = useState('');
    const [apotekerId, setApotekerId] = useState('');
    const [obatQuery, setObatQuery] = useState('');
    const [obatOptions, setObatOptions] = useState<ObatOption[]>([]);
    const [items, setItems] = useState<{ obat_id: number; nama: string; jumlah: number; harga: number; frekuensi: string }[]>([]);

    const searchObat = async (q: string) => {
        setObatQuery(q);
        if (q.trim().length < 2) {
            setObatOptions([]);
            return;
        }
        const res = await fetch(`/rilt/farmasi/cari-obat?q=${encodeURIComponent(q)}`);
        if (res.ok) setObatOptions(await res.json());
    };

    const addItem = (o: ObatOption) => {
        setItems((prev) => [...prev, { obat_id: o.id, nama: o.nama, jumlah: 1, harga: o.harga_jual, frekuensi: '3x1' }]);
        setObatQuery('');
        setObatOptions([]);
    };

    const submitForm = (e: React.FormEvent) => {
        e.preventDefault();
        if (items.length === 0) {
            showRiltToast('Tambahkan minimal 1 obat.', 'error');
            return;
        }
        setBusy(true);
        router.post(
            '/rilt/apotek/penjualan_obat',
            { nama, dokter_luar: dokterLuar, apoteker_id: apotekerId || null, items },
            {
                onSuccess: () => {
                    setShowForm(false);
                    setNama('');
                    setItems([]);
                    showRiltToast('Penjualan obat berhasil disimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Penjualan Obat (OTC)"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Penjualan Obat (OTC)' }]}
        >
            <Head title="Penjualan Obat (OTC)" />
            <PageCard
                title={`Penjualan Obat OTC (${rows.total})`}
                actions={
                    <button type="button" onClick={() => setShowForm(true)} className={riltButtonPrimaryClass}>
                        + Transaksi Baru
                    </button>
                }
            >
                <div className="mb-4 flex flex-wrap gap-2">
                    <input
                        type="date"
                        value={filters.tanggal}
                        onChange={(e) => router.get('/rilt/apotek/penjualan_obat', { ...filters, tanggal: e.target.value }, { preserveState: true })}
                        className={`${riltInputClass} max-w-[170px]`}
                    />
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && router.get('/rilt/apotek/penjualan_obat', { ...filters, search: e.currentTarget.value }, { preserveState: true })}
                        placeholder="Cari kode / nama pembeli (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Waktu</th>
                                <th className="p-2">Pembeli / Keterangan</th>
                                <th className="p-2 text-right">Total</th>
                                <th className="p-2">Status</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r) => (
                                <tr key={r.id} className="border-b">
                                    <td className="p-2 text-xs">
                                        <div className="font-mono font-semibold">{r.kode}</div>
                                        <div className="text-slate-500">{r.waktu || '—'}</div>
                                    </td>
                                    <td className="p-2 text-xs">
                                        <div className="font-medium">{r.nama}</div>
                                        <div className="text-slate-500">{r.dokter_luar || 'OTC'} ({r.items_count} item)</div>
                                    </td>
                                    <td className="p-2 text-right font-mono text-xs">{rp(r.total)}</td>
                                    <td className="p-2 text-xs">{r.status === '2' ? 'Selesai' : r.status === '3' ? 'Batal' : 'Proses'}</td>
                                    <td className="p-2 text-right">
                                        <a href={`/apoteker/print_nota_penjualanobat/${encodeURIComponent(r.kode)}`} target="_blank" rel="noreferrer" className="rounded border border-slate-200 px-2 py-1 text-xs">
                                            Cetak Nota
                                        </a>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </PageCard>

            <Modal open={showForm} onClose={() => setShowForm(false)} title="Transaksi Penjualan Obat OTC">
                <form onSubmit={submitForm} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Nama Pembeli *">
                            <input type="text" className={riltInputClass} value={nama} onChange={(e) => setNama(e.target.value)} required />
                        </FormField>
                        <FormField label="Apoteker">
                            <select className={riltInputClass} value={apotekerId} onChange={(e) => setApotekerId(e.target.value)}>
                                <option value="">-- Opsional --</option>
                                {apotekers.map((a) => (
                                    <option key={a.id} value={a.id}>{a.nama}</option>
                                ))}
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Dokter Luar / Keterangan">
                        <input type="text" className={riltInputClass} value={dokterLuar} onChange={(e) => setDokterLuar(e.target.value)} placeholder="Pembelian Bebas (OTC)" />
                    </FormField>
                    <FormField label="Cari Obat">
                        <input type="text" className={riltInputClass} value={obatQuery} onChange={(e) => searchObat(e.target.value)} placeholder="Ketik nama obat min. 2 huruf..." />
                    </FormField>
                    {obatOptions.length > 0 && (
                        <div className="max-h-40 overflow-y-auto rounded border p-1 text-xs">
                            {obatOptions.map((o) => (
                                <button key={o.id} type="button" onClick={() => addItem(o)} className="flex w-full justify-between p-1.5 text-left hover:bg-blue-50">
                                    <span>{o.nama} (Stok: {o.stok_aktual})</span>
                                    <span className="font-mono">{rp(o.harga_jual)}</span>
                                </button>
                            ))}
                        </div>
                    )}
                    {items.length > 0 && (
                        <div className="space-y-1.5 rounded border p-2 text-xs">
                            {items.map((it, idx) => (
                                <div key={idx} className="flex items-center justify-between gap-2">
                                    <span className="flex-1 truncate">{it.nama}</span>
                                    <input
                                        type="number"
                                        min={1}
                                        value={it.jumlah}
                                        onChange={(e) => setItems((prev) => prev.map((x, i) => (i === idx ? { ...x, jumlah: Number(e.target.value) } : x)))}
                                        className="w-16 rounded border px-1.5 py-0.5"
                                    />
                                    <span className="w-24 text-right font-mono">{rp(it.harga * it.jumlah)}</span>
                                    <button type="button" onClick={() => setItems((prev) => prev.filter((_, i) => i !== idx))} className="text-red-600">×</button>
                                </div>
                            ))}
                        </div>
                    )}
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
