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
    tipe: string;
    nama: string;
    norm: string;
    dokter_luar: string | null;
    status: string;
    total: number;
    items_count: number;
    pic: string | null;
}

interface ItemRow {
    obat_id: number | null;
    nama: string;
    stok: number | null;
    jumlah: number;
    harga: number;
    diskon: number;
    frekuensi: string;
    waktu: string;
    keterangan: string;
}

interface Props {
    rows: {
        data: OtcRow[];
        total: number;
        from: number | null;
        to: number | null;
        last_page: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    summary: { order: number; racik: number; selesai: number; omzet: number };
    apotekers: { id: number; nama: string }[];
    filters: { tanggal: string; search: string; status: string };
}

const rp = (n: number) => `Rp ${Math.round(n || 0).toLocaleString('id-ID')}`;

const emptyItem = (): ItemRow => ({
    obat_id: null,
    nama: '',
    stok: null,
    jumlah: 1,
    harga: 0,
    diskon: 0,
    frekuensi: '',
    waktu: '',
    keterangan: '',
});

const TELAAH_LUAR = [
    ['adm_kejelasan', 'Kejelasan tulisan resep'],
    ['adm_identitas', 'Identitas pasien lengkap'],
    ['adm_dokter', 'Identitas dokter'],
    ['far_sediaan', 'Bentuk sediaan'],
    ['far_dosis', 'Kekuatan & dosis'],
    ['far_jumlah', 'Jumlah obat'],
    ['kli_indikasi', 'Tepat indikasi'],
    ['kli_duplikasi', 'Bebas duplikasi'],
    ['kli_interaksi', 'Bebas interaksi / alergi'],
] as const;

export default function PenjualanObatIndex({ rows, summary, apotekers, filters }: Props) {
    const [showForm, setShowForm] = useState(false);
    const [busy, setBusy] = useState(false);
    const [editId, setEditId] = useState<number | null>(null);
    const [editKode, setEditKode] = useState('');
    const [tipePenjualan, setTipePenjualan] = useState<'Resep Luar' | 'Pembelian Bebas (OTC)'>('Resep Luar');
    const [dokterLuar, setDokterLuar] = useState('');
    const [norm, setNorm] = useState('');
    const [nama, setNama] = useState('');
    const [nohp, setNohp] = useState('');
    const [apotekerId, setApotekerId] = useState<string | number>(apotekers[0]?.id ?? '');
    const [penerimaObat, setPenerimaObat] = useState('');
    const [catatanPio, setCatatanPio] = useState('');
    const [uangBayar, setUangBayar] = useState(0);
    const [pengkajian, setPengkajian] = useState<Record<string, boolean>>({});
    const [items, setItems] = useState<ItemRow[]>([emptyItem()]);
    const [searchResult, setSearchResult] = useState<{ idx: number; list: any[] } | null>(null);

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/apotek/penjualan_obat', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const resetForm = () => {
        setEditId(null);
        setEditKode('');
        setTipePenjualan('Resep Luar');
        setDokterLuar('');
        setNorm('');
        setNama('');
        setNohp('');
        setApotekerId(apotekers[0]?.id ?? '');
        setPenerimaObat('');
        setCatatanPio('');
        setUangBayar(0);
        setPengkajian({});
        setItems([emptyItem()]);
        setSearchResult(null);
    };

    const openCreate = () => {
        resetForm();
        setShowForm(true);
    };

    const openEdit = async (row: OtcRow) => {
        resetForm();
        try {
            const res = await fetch(`/rilt/apotek/penjualan_obat/${row.id}/detail`);
            const d = await res.json();
            setEditId(d.id);
            setEditKode(d.kode);
            setTipePenjualan(d.tipe_penjualan === 'Resep Luar' ? 'Resep Luar' : 'Pembelian Bebas (OTC)');
            setDokterLuar(d.dokter_luar || '');
            setNorm(d.norm || '');
            setNama(d.nama || '');
            setNohp(d.nohp || '');
            setApotekerId(d.apoteker_id || '');
            setPenerimaObat(d.penerima_obat || '');
            setCatatanPio(d.catatan_pio || '');
            setPengkajian(d.pengkajian || {});
            setItems(d.items?.length ? d.items.map((it: any) => ({ ...emptyItem(), ...it })) : [emptyItem()]);
            setShowForm(true);
        } catch {
            showRiltToast('error', 'Gagal memuat detail transaksi.');
        }
    };

    const cariPasien = async () => {
        if (!norm.trim()) return;
        const res = await fetch(`/rilt/apotek/penjualan_obat/cari-pasien?norm=${encodeURIComponent(norm.trim())}`);
        const p = await res.json();
        if (p?.nama) {
            setNama(p.nama);
            setNohp(p.nohp || '');
            showRiltToast('success', `Pasien ditemukan: ${p.nama}`);
        } else {
            showRiltToast('error', 'No RM tidak ditemukan.');
        }
    };

    const searchObat = async (q: string, idx: number) => {
        if (q.trim().length < 2) {
            setSearchResult(null);
            return;
        }
        const res = await fetch(`/rilt/farmasi/cari-obat?q=${encodeURIComponent(q)}`);
        if (res.ok) setSearchResult({ idx, list: await res.json() });
    };

    const pickObat = (o: any, idx: number) => {
        setItems((prev) => prev.map((it, i) => i === idx ? {
            ...it,
            obat_id: o.id,
            nama: o.nama,
            harga: Number(o.harga_jual || 0),
            stok: Number(o.stok_aktual ?? 0),
        } : it));
        setSearchResult(null);
    };

    const grandTotal = items.reduce((sum, it) => {
        const gross = Number(it.harga || 0) * Number(it.jumlah || 0);
        return sum + (gross - (gross * Number(it.diskon || 0) / 100));
    }, 0);

    const kembalian = Number(uangBayar || 0) - grandTotal;

    const save = (langsungSelesai: boolean) => {
        const validItems = items.filter((it) => it.obat_id && it.jumlah > 0);
        if (!nama.trim()) {
            showRiltToast('error', 'Nama pembeli wajib diisi.');
            return;
        }
        if (validItems.length === 0) {
            showRiltToast('error', 'Pilih minimal 1 obat dari hasil pencarian.');
            return;
        }
        if (langsungSelesai && !confirm('Simpan transaksi & langsung tandai selesai diserahkan (stok otomatis terpotong)?')) {
            return;
        }
        setBusy(true);
        router.post('/rilt/apotek/penjualan_obat', {
            id: editId,
            tipe_penjualan: tipePenjualan,
            dokter_luar: dokterLuar,
            norm,
            nama,
            nohp,
            apoteker_id: apotekerId || null,
            penerima_obat: penerimaObat,
            catatan_pio: catatanPio,
            langsung_selesai: langsungSelesai,
            pengkajian,
            items: validItems,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                setShowForm(false);
                resetForm();
                showRiltToast('success', 'Transaksi penjualan obat berhasil disimpan.');
            },
            onFinish: () => setBusy(false),
        });
    };

    const setStatus = (id: number, status: string) => {
        router.post(`/rilt/apotek/penjualan_obat/${id}/status`, { status }, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Status transaksi diperbarui.'),
        });
    };

    const hapus = (row: OtcRow) => {
        if (!confirm(`Batalkan transaksi ${row.kode}? Stok obat akan otomatis dikembalikan.`)) return;
        router.delete(`/rilt/apotek/penjualan_obat/${row.id}`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', `Transaksi ${row.kode} dibatalkan.`),
        });
    };

    return (
        <AppLayout
            title="Penjualan Obat (OTC / Resep Luar)"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Penjualan Obat (OTC)' }]}
        >
            <Head title="Penjualan Obat (OTC)" />

            {/* 4 Summary Box */}
            <div className="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <div className="rounded-lg border border-amber-200 bg-amber-50 p-3 text-amber-900">
                    <div className="text-2xl font-bold">{summary.order}</div>
                    <div className="text-xs font-medium">1. Order Baru</div>
                </div>
                <div className="rounded-lg border border-sky-200 bg-sky-50 p-3 text-sky-900">
                    <div className="text-2xl font-bold">{summary.racik}</div>
                    <div className="text-xs font-medium">2. Peracikan</div>
                </div>
                <div className="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-emerald-900">
                    <div className="text-2xl font-bold">{summary.selesai}</div>
                    <div className="text-xs font-medium">3. Selesai Diserahkan</div>
                </div>
                <div className="rounded-lg border border-cyan-200 bg-cyan-50 p-3 text-cyan-900">
                    <div className="text-2xl font-bold">{rp(summary.omzet)}</div>
                    <div className="text-xs font-medium">Total Penjualan Hari Ini</div>
                </div>
            </div>

            <PageCard
                title={`Data Penjualan Obat Apotek (${rows.total})`}
                actions={
                    <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                        + Tambah Penjualan / Resep Luar
                    </button>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-4">
                    <input type="date" value={filters.tanggal} onChange={(e) => visit({ tanggal: e.target.value })} className={riltInputClass} />
                    <select value={filters.status} onChange={(e) => visit({ status: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Status</option>
                        <option value="1">1. Order</option>
                        <option value="2">2. Peracikan</option>
                        <option value="3">3. Selesai</option>
                    </select>
                    <input
                        type="search"
                        defaultValue={filters.search}
                        onKeyDown={(e) => e.key === 'Enter' && visit({ search: e.currentTarget.value })}
                        placeholder="Cari Kode / Nama / No RM / Dokter (Enter)..."
                        className={`${riltInputClass} md:col-span-2`}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full whitespace-nowrap text-left text-xs">
                        <thead>
                            <tr className="border-b bg-slate-50 uppercase text-slate-600">
                                <th className="p-2">#</th>
                                <th className="p-2">Kode</th>
                                <th className="p-2">Waktu</th>
                                <th className="p-2">Tipe</th>
                                <th className="p-2">No RM</th>
                                <th className="p-2">Pembeli / Pasien</th>
                                <th className="p-2">Dokter / Sumber</th>
                                <th className="p-2">Item</th>
                                <th className="p-2">Status</th>
                                <th className="p-2">Action</th>
                                <th className="p-2">Cetak</th>
                                <th className="p-2 text-right">Total (Rp)</th>
                                <th className="p-2">Apoteker / PIC</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.map((r, idx) => (
                                <tr key={r.id} className="border-b hover:bg-slate-50">
                                    <td className="p-2">{(rows.from ?? 1) + idx}</td>
                                    <td className="p-2 font-mono font-semibold">{r.kode}</td>
                                    <td className="p-2">{r.waktu}</td>
                                    <td className="p-2">
                                        <span className={`rounded px-1.5 py-0.5 ${r.tipe.includes('OTC') ? 'bg-cyan-100 text-cyan-800' : 'bg-blue-100 text-blue-800'}`}>
                                            {r.tipe}
                                        </span>
                                    </td>
                                    <td className="p-2 font-mono">{r.norm}</td>
                                    <td className="p-2 font-semibold">{r.nama}</td>
                                    <td className="p-2">{r.dokter_luar || '—'}</td>
                                    <td className="p-2"><span className="rounded bg-slate-200 px-1.5 py-0.5">{r.items_count} item</span></td>
                                    <td className="p-2">
                                        {r.status === '1' && <span className="rounded bg-amber-100 px-1.5 py-0.5 text-amber-800">1. Order</span>}
                                        {r.status === '2' && <span className="rounded bg-sky-100 px-1.5 py-0.5 text-sky-800">2. Peracikan</span>}
                                        {r.status === '3' && <span className="rounded bg-emerald-100 px-1.5 py-0.5 text-emerald-800">3. Selesai</span>}
                                    </td>
                                    <td className="p-2">
                                        <div className="inline-flex gap-1">
                                            {r.status === '1' && (
                                                <button type="button" onClick={() => setStatus(r.id, '2')} className="rounded bg-blue-600 px-2 py-1 text-white">Racik</button>
                                            )}
                                            {r.status === '2' && (
                                                <button type="button" onClick={() => setStatus(r.id, '3')} className="rounded bg-emerald-600 px-2 py-1 text-white">Serahkan</button>
                                            )}
                                            <button type="button" onClick={() => openEdit(r)} className="rounded bg-amber-500 px-2 py-1 text-white">Edit</button>
                                            <button type="button" onClick={() => hapus(r)} className="rounded bg-red-600 px-2 py-1 text-white">Hapus</button>
                                        </div>
                                    </td>
                                    <td className="p-2">
                                        <div className="inline-flex gap-1">
                                            <a href={`/farmasi/print_etiket?kode=${encodeURIComponent(r.kode)}`} target="_blank" rel="noreferrer" className="rounded bg-emerald-600 px-2 py-1 text-white" title="Cetak Etiket">E</a>
                                            <a href={`/apoteker/print_penjualan_obat/${encodeURIComponent(r.kode)}`} target="_blank" rel="noreferrer" className="rounded bg-blue-600 px-2 py-1 text-white" title="Cetak Resep & Telaah">R</a>
                                            <a href={`/print/nota_penjualan_obat/${encodeURIComponent(r.kode)}`} target="_blank" rel="noreferrer" className="rounded bg-amber-500 px-2 py-1 text-white" title="Cetak Nota">Nota</a>
                                        </div>
                                    </td>
                                    <td className="p-2 text-right font-mono font-semibold">{rp(r.total)}</td>
                                    <td className="p-2">{r.pic || '—'}</td>
                                </tr>
                            ))}
                            {rows.data.length === 0 && (
                                <tr><td colSpan={13} className="p-6 text-center text-slate-500">Belum ada transaksi penjualan obat / resep luar pada tanggal {filters.tanggal}.</td></tr>
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {rows.last_page > 1 && (
                    <div className="mt-3 flex flex-wrap justify-end gap-1">
                        {rows.links.map((l, i) => (
                            <button
                                key={i}
                                type="button"
                                disabled={!l.url}
                                onClick={() => l.url && router.get(l.url, {}, { preserveState: true, preserveScroll: true })}
                                className={`rounded border px-2.5 py-1 text-xs ${l.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300 bg-white text-slate-700 disabled:opacity-40'}`}
                                dangerouslySetInnerHTML={{ __html: l.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>

            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={editKode ? `Edit Penjualan Obat: ${editKode}` : 'Transaksi Penjualan Obat (Resep Luar / Pembelian Bebas OTC)'}
                size="xl"
            >
                <div className="grid grid-cols-1 gap-4 text-xs md:grid-cols-12">
                    {/* Identitas Pembeli */}
                    <div className="space-y-2 md:col-span-4">
                        <h6 className="font-bold text-blue-700">Identitas Pembeli / Pasien</h6>
                        <FormField label="Jenis Transaksi">
                            <select value={tipePenjualan} onChange={(e) => setTipePenjualan(e.target.value as any)} className={riltInputClass}>
                                <option value="Resep Luar">Resep Luar (Tanpa Sistem)</option>
                                <option value="Pembelian Bebas (OTC)">Pembelian Bebas (OTC)</option>
                            </select>
                        </FormField>
                        {tipePenjualan === 'Resep Luar' && (
                            <FormField label="Dokter / Asal Resep">
                                <input value={dokterLuar} onChange={(e) => setDokterLuar(e.target.value)} placeholder="Nama Dokter / Klinik" className={riltInputClass} />
                            </FormField>
                        )}
                        <FormField label="No RM (Opsional)">
                            <div className="flex gap-1">
                                <input value={norm} onChange={(e) => setNorm(e.target.value)} placeholder="Kosongkan jika umum" className={riltInputClass} />
                                <button type="button" onClick={cariPasien} className={riltButtonSecondaryClass}>Cari</button>
                            </div>
                        </FormField>
                        <FormField label="Nama Pembeli" required>
                            <input value={nama} onChange={(e) => setNama(e.target.value)} className={riltInputClass} required />
                        </FormField>
                        <FormField label="No HP">
                            <input value={nohp} onChange={(e) => setNohp(e.target.value)} placeholder="08..." className={riltInputClass} />
                        </FormField>
                        <FormField label="Apoteker">
                            <select value={apotekerId} onChange={(e) => setApotekerId(e.target.value)} className={riltInputClass}>
                                <option value="">-- Petugas Login --</option>
                                {apotekers.map((a) => <option key={a.id} value={a.id}>{a.nama}</option>)}
                            </select>
                        </FormField>
                        <FormField label="Penerima Obat">
                            <input value={penerimaObat} onChange={(e) => setPenerimaObat(e.target.value)} placeholder="Pasien / Keluarga" className={riltInputClass} />
                        </FormField>
                        <FormField label="Catatan PIO">
                            <input value={catatanPio} onChange={(e) => setCatatanPio(e.target.value)} placeholder="Edukasi penggunaan obat" className={riltInputClass} />
                        </FormField>
                    </div>

                    {/* Daftar Obat & Kalkulator */}
                    <div className="space-y-3 md:col-span-8">
                        <div className="flex items-center justify-between">
                            <h6 className="font-bold text-blue-700">Daftar Obat Keluar (Stok Real &amp; Batch FEFO)</h6>
                            <button type="button" onClick={() => setItems((p) => [...p, emptyItem()])} className="rounded bg-emerald-600 px-2 py-1 text-white">+ Tambah Obat</button>
                        </div>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b bg-slate-50">
                                        <th className="w-6 p-1"></th>
                                        <th className="p-1">Nama Obat (Stok)</th>
                                        <th className="w-16 p-1">Qty</th>
                                        <th className="w-24 p-1">Harga</th>
                                        <th className="w-16 p-1">Disc%</th>
                                        <th className="p-1">Aturan Pakai</th>
                                        <th className="p-1 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {items.map((it, idx) => {
                                        const gross = Number(it.harga || 0) * Number(it.jumlah || 0);
                                        const sub = gross - (gross * Number(it.diskon || 0) / 100);
                                        return (
                                            <tr key={idx} className="border-b">
                                                <td className="p-1">
                                                    {items.length > 1 && <button type="button" onClick={() => setItems((p) => p.filter((_, i) => i !== idx))} className="text-red-600">✕</button>}
                                                </td>
                                                <td className="relative p-1">
                                                    <input value={it.nama} onChange={(e) => {
                                                        const v = e.target.value;
                                                        setItems((p) => p.map((r, i) => i === idx ? { ...r, nama: v } : r));
                                                        searchObat(v, idx);
                                                    }} placeholder="Ketik nama obat..." className={riltInputClass} />
                                                    {it.stok !== null && (
                                                        <div className={`text-[10px] font-semibold ${it.stok < it.jumlah ? 'text-red-600' : 'text-emerald-700'}`}>
                                                            Stok tersedia: {it.stok}
                                                        </div>
                                                    )}
                                                    {searchResult?.idx === idx && searchResult.list.length > 0 && (
                                                        <div className="absolute z-20 mt-1 max-h-40 w-72 overflow-auto rounded border bg-white shadow-lg">
                                                            {searchResult.list.map((o) => (
                                                                <button key={o.id} type="button" onClick={() => pickObat(o, idx)} className="block w-full border-b px-2 py-1 text-left hover:bg-blue-50">
                                                                    <b>{o.nama}</b> — Stok: {o.stok_aktual} ({rp(o.harga_jual)})
                                                                </button>
                                                            ))}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="p-1"><input type="number" min={1} value={it.jumlah} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, jumlah: Math.max(1, Number(e.target.value)) } : r))} className={riltInputClass} /></td>
                                                <td className="p-1"><input type="number" min={0} value={it.harga} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, harga: Number(e.target.value) } : r))} className={riltInputClass} /></td>
                                                <td className="p-1"><input type="number" min={0} max={100} value={it.diskon} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, diskon: Number(e.target.value) } : r))} className={riltInputClass} /></td>
                                                <td className="space-y-1 p-1">
                                                    <div className="flex gap-1">
                                                        <input placeholder="3x1" value={it.frekuensi} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, frekuensi: e.target.value } : r))} className={riltInputClass} />
                                                        <input placeholder="Sesudah makan" value={it.waktu} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, waktu: e.target.value } : r))} className={riltInputClass} />
                                                    </div>
                                                    <input placeholder="Ket. opsional" value={it.keterangan} onChange={(e) => setItems((p) => p.map((r, i) => i === idx ? { ...r, keterangan: e.target.value } : r))} className={riltInputClass} />
                                                </td>
                                                <td className="p-1 text-right font-mono font-semibold">{rp(sub)}</td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                                <tfoot>
                                    <tr className="bg-slate-50 font-bold">
                                        <td colSpan={6} className="p-2 text-right">Grand Total Pembayaran:</td>
                                        <td className="p-2 text-right text-blue-700">{rp(grandTotal)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </ResponsiveTable>

                        {/* Kalkulator Uang Bayar / Kembalian */}
                        <div className="grid grid-cols-1 items-center gap-3 rounded border bg-slate-50 p-2.5 md:grid-cols-2">
                            <FormField label="Uang Bayar (Rp)">
                                <input type="number" min={0} value={uangBayar} onChange={(e) => setUangBayar(Number(e.target.value))} className={riltInputClass} />
                            </FormField>
                            <div className="text-right">
                                <div className="text-[11px] text-slate-500">Kembalian:</div>
                                <div className={`text-lg font-bold ${kembalian < 0 ? 'text-red-600' : 'text-emerald-700'}`}>
                                    {uangBayar > 0 ? rp(Math.max(0, kembalian)) : '—'}
                                </div>
                            </div>
                        </div>

                        {/* Ceklis Telaah Resep Luar */}
                        {tipePenjualan === 'Resep Luar' && (
                            <div className="rounded border bg-slate-50 p-2.5">
                                <div className="mb-1.5 font-semibold text-blue-700">Ceklis Telaah Resep Luar (Administrasi, Farmasetik, Klinis)</div>
                                <div className="grid grid-cols-2 gap-1 md:grid-cols-3">
                                    {TELAAH_LUAR.map(([k, lbl]) => (
                                        <label key={k} className="flex items-center gap-1.5">
                                            <input type="checkbox" checked={Boolean(pengkajian[k])} onChange={() => setPengkajian((p) => ({ ...p, [k]: !p[k] }))} />
                                            <span>{lbl}</span>
                                        </label>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>

                <div className="mt-4 flex flex-wrap justify-end gap-2 border-t pt-3">
                    <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>Tutup</button>
                    <button type="button" disabled={busy} onClick={() => save(false)} className={riltButtonPrimaryClass}>
                        {busy ? 'Menyimpan...' : 'Simpan sebagai Order'}
                    </button>
                    <button type="button" disabled={busy} onClick={() => save(true)} className="rounded bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 disabled:opacity-50">
                        {busy ? 'Menyimpan...' : 'Simpan & Serahkan (Selesai)'}
                    </button>
                </div>
            </Modal>
        </AppLayout>
    );
}
