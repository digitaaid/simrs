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

interface SipnapRow {
    id: number;
    kode_kfa: string | null;
    nama: string;
    zat_aktif: string | null;
    kekuatan: string | null;
    satuan: string | null;
    golongan_obat: string;
    stok_awal: number;
    pemasukan: number;
    pengeluaran: number;
    stok_akhir: number;
}

interface SpRow {
    id: number;
    nomor: string;
    tgl_pemesanan: string;
    jenis_obat: string;
    nama_supplier: string;
    apoteker: string;
    sipa: string;
    status: string;
    items_count: number;
}

interface Props {
    sipnapRows: SipnapRow[];
    spRows: SpRow[];
    obatOptions: { id: number; nama: string; satuan: string | null; golongan_obat: string; harga_beli: number }[];
    suppliers: { id: number; nama: string; alamat: string; nohp: string; kontak: string }[];
    apotekers: { id: number; nama: string; sipa: string | null }[];
    filters: { bulan: string; golongan: string };
}

export default function NarkotikaSipnapIndex({ sipnapRows, spRows, obatOptions, suppliers, apotekers, filters }: Props) {
    const [tab, setTab] = useState<'sipnap' | 'sp'>('sipnap');
    const [showSpModal, setShowSpModal] = useState(false);
    const [busy, setBusy] = useState(false);
    const [spForm, setSpForm] = useState({
        jenis_obat: 'Psikotropika',
        supplier_id: suppliers[0]?.id ?? 0,
        apoteker_id: apotekers[0]?.id ?? 0,
        sipa: apotekers[0]?.sipa ?? '',
        no_izin_sarana: '',
        keterangan: '',
        items: [{ obat_id: obatOptions[0]?.id ?? 0, jumlah: 1 }],
    });

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/narkotika-sipnap', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const addItem = () => {
        setSpForm((p) => ({ ...p, items: [...p.items, { obat_id: obatOptions[0]?.id ?? 0, jumlah: 1 }] }));
    };

    const updateItem = (idx: number, key: 'obat_id' | 'jumlah', value: number) => {
        setSpForm((p) => ({
            ...p,
            items: p.items.map((it, i) => (i === idx ? { ...it, [key]: value } : it)),
        }));
    };

    const removeItem = (idx: number) => {
        setSpForm((p) => ({ ...p, items: p.items.filter((_, i) => i !== idx) }));
    };

    const submitSp = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post('/rilt/farmasi/narkotika-sipnap/sp', spForm, {
            onSuccess: () => {
                setShowSpModal(false);
                showRiltToast('success', 'Surat Pesanan Khusus berhasil dibuat.');
            },
            onFinish: () => setBusy(false),
        });
    };

    return (
        <AppLayout
            title="Narkotika, Psikotropika, Prekursor & SIPNAP"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Narkotika & SIPNAP' }]}
        >
            <Head title="Narkotika & SIPNAP" />

            <PageCard
                title="Pengelolaan Obat Khusus (Narkotika / Psikotropika / Prekursor / OOT)"
                actions={
                    <button type="button" onClick={() => setShowSpModal(true)} className={riltButtonPrimaryClass} disabled={obatOptions.length === 0}>
                        + Buat SP Khusus
                    </button>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-3">
                    <input type="month" value={filters.bulan} onChange={(e) => visit({ bulan: e.target.value })} className={riltInputClass} />
                    <select value={filters.golongan} onChange={(e) => visit({ golongan: e.target.value })} className={riltInputClass}>
                        <option value="">Semua Golongan Khusus</option>
                        <option value="Narkotika">Narkotika</option>
                        <option value="Psikotropika">Psikotropika</option>
                        <option value="Prekursor">Prekursor</option>
                        <option value="OOT">OOT</option>
                    </select>
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setTab('sipnap')} className={tab === 'sipnap' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Laporan SIPNAP
                        </button>
                        <button type="button" onClick={() => setTab('sp')} className={tab === 'sp' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            SP Khusus ({spRows.length})
                        </button>
                    </div>
                </div>

                {tab === 'sipnap' && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Golongan</th>
                                    <th className="p-2">Nama Obat / Zat Aktif</th>
                                    <th className="p-2">Satuan</th>
                                    <th className="p-2 text-right">Stok Awal</th>
                                    <th className="p-2 text-right">Pemasukan</th>
                                    <th className="p-2 text-right">Pengeluaran</th>
                                    <th className="p-2 text-right">Stok Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                {sipnapRows.map((r) => (
                                    <tr key={r.id} className="border-b">
                                        <td className="p-2 text-xs">
                                            <span className="rounded bg-purple-100 px-2 py-0.5 text-[11px] font-medium text-purple-800">{r.golongan_obat}</span>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div className="font-medium">{r.nama}</div>
                                            {r.zat_aktif && <div className="text-slate-500">{r.zat_aktif} {r.kekuatan ?? ''}</div>}
                                        </td>
                                        <td className="p-2 text-xs">{r.satuan || '—'}</td>
                                        <td className="p-2 text-right font-mono text-xs">{r.stok_awal}</td>
                                        <td className="p-2 text-right font-mono text-xs text-emerald-700">{r.pemasukan}</td>
                                        <td className="p-2 text-right font-mono text-xs text-red-600">{r.pengeluaran}</td>
                                        <td className="p-2 text-right font-mono text-xs font-semibold">{r.stok_akhir}</td>
                                    </tr>
                                ))}
                                {sipnapRows.length === 0 && (
                                    <tr>
                                        <td colSpan={7} className="p-4 text-center text-xs text-slate-500">
                                            Belum ada obat bertanda Narkotika / Psikotropika / Prekursor / OOT. Silakan atur golongan obat di menu Data Obat &amp; KFA.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}

                {tab === 'sp' && (
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Nomor SP</th>
                                    <th className="p-2">Tanggal</th>
                                    <th className="p-2">Golongan</th>
                                    <th className="p-2">PBF / Supplier</th>
                                    <th className="p-2">Apoteker / SIPA</th>
                                    <th className="p-2 text-center">Item</th>
                                    <th className="p-2 text-right">Cetak</th>
                                </tr>
                            </thead>
                            <tbody>
                                {spRows.map((p) => (
                                    <tr key={p.id} className="border-b">
                                        <td className="p-2 font-mono text-xs font-semibold">{p.nomor}</td>
                                        <td className="p-2 text-xs">{p.tgl_pemesanan}</td>
                                        <td className="p-2 text-xs">{p.jenis_obat}</td>
                                        <td className="p-2 text-xs">{p.nama_supplier}</td>
                                        <td className="p-2 text-xs">{p.apoteker} <span className="text-slate-500">({p.sipa})</span></td>
                                        <td className="p-2 text-center text-xs">{p.items_count}</td>
                                        <td className="p-2 text-right">
                                            <a
                                                href={`/rilt/farmasi/narkotika-sipnap/sp/${p.id}/print`}
                                                target="_blank"
                                                rel="noreferrer"
                                                className="rounded border border-sky-200 px-2 py-1 text-xs text-sky-700 hover:bg-sky-50"
                                            >
                                                Cetak PDF
                                            </a>
                                        </td>
                                    </tr>
                                ))}
                                {spRows.length === 0 && (
                                    <tr><td colSpan={7} className="p-4 text-center text-xs text-slate-500">Belum ada Surat Pesanan Khusus.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}
            </PageCard>

            <Modal open={showSpModal} onClose={() => setShowSpModal(false)} title="Buat Surat Pesanan (SP) Khusus">
                <form onSubmit={submitSp} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="Golongan SP" required>
                            <select value={spForm.jenis_obat} onChange={(e) => setSpForm((p) => ({ ...p, jenis_obat: e.target.value }))} className={riltInputClass}>
                                <option value="Narkotika">Narkotika</option>
                                <option value="Psikotropika">Psikotropika</option>
                                <option value="Prekursor">Prekursor</option>
                                <option value="OOT">OOT</option>
                            </select>
                        </FormField>
                        <FormField label="PBF / Supplier" required>
                            <select value={spForm.supplier_id} onChange={(e) => setSpForm((p) => ({ ...p, supplier_id: Number(e.target.value) }))} className={riltInputClass}>
                                {suppliers.map((s) => <option key={s.id} value={s.id}>{s.nama}</option>)}
                            </select>
                        </FormField>
                        <FormField label="Apoteker Penanggung Jawab">
                            <select value={spForm.apoteker_id} onChange={(e) => {
                                const ap = apotekers.find((a) => a.id === Number(e.target.value));
                                setSpForm((p) => ({ ...p, apoteker_id: Number(e.target.value), sipa: ap?.sipa ?? p.sipa }));
                            }} className={riltInputClass}>
                                {apotekers.map((a) => <option key={a.id} value={a.id}>{a.nama}</option>)}
                            </select>
                        </FormField>
                        <FormField label="No. SIPA">
                            <input value={spForm.sipa} onChange={(e) => setSpForm((p) => ({ ...p, sipa: e.target.value }))} className={riltInputClass} />
                        </FormField>
                    </div>
                    <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <FormField label="No. Izin Sarana Klinik">
                            <input value={spForm.no_izin_sarana} onChange={(e) => setSpForm((p) => ({ ...p, no_izin_sarana: e.target.value }))} className={riltInputClass} />
                        </FormField>
                        <FormField label="Keterangan">
                            <input value={spForm.keterangan} onChange={(e) => setSpForm((p) => ({ ...p, keterangan: e.target.value }))} className={riltInputClass} />
                        </FormField>
                    </div>

                    <div className="space-y-2 border-t pt-2">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-semibold">Item Obat</span>
                            <button type="button" onClick={addItem} className="text-xs text-sky-700 hover:underline">+ Tambah Baris</button>
                        </div>
                        {spForm.items.map((it, idx) => (
                            <div key={idx} className="flex gap-2">
                                <select value={it.obat_id} onChange={(e) => updateItem(idx, 'obat_id', Number(e.target.value))} className={`${riltInputClass} flex-1`}>
                                    {obatOptions.map((o) => <option key={o.id} value={o.id}>[{o.golongan_obat}] {o.nama}</option>)}
                                </select>
                                <input type="number" min={1} value={it.jumlah} onChange={(e) => updateItem(idx, 'jumlah', Math.max(1, Number(e.target.value)))} className={`${riltInputClass} w-24`} />
                                {spForm.items.length > 1 && (
                                    <button type="button" onClick={() => removeItem(idx)} className="px-2 text-xs text-red-600">Hapus</button>
                                )}
                            </div>
                        ))}
                    </div>

                    <div className="flex justify-end gap-2 pt-2">
                        <button type="button" onClick={() => setShowSpModal(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan SP'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
