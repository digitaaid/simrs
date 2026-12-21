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

interface TxRow {
    id: number;
    no_bukti: string;
    tanggal: string;
    jenis: string;
    akun_id: number;
    akun_nama: string;
    kategori: string | null;
    deskripsi: string;
    pihak_terkait: string | null;
    metode_bayar: string;
    nominal: number;
    status: string;
}

interface PiutangRow {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    nama_pasien: string;
    nama_jaminan: string;
    total_tagihan: number;
    sisa_piutang: number;
    status: string;
}

interface AkunRow {
    id: number;
    kode: string;
    nama: string;
    tipe: string;
    kategori: string | null;
    saldo_awal: number;
    keterangan: string | null;
}

interface Props {
    transaksis: { data: TxRow[]; total: number };
    piutangs: { data: PiutangRow[]; total: number };
    akuns: AkunRow[];
    summary: { total_masuk: number; total_keluar: number; saldo_periode: number };
    tipeOptions: Record<string, string>;
    filters: { tgl_awal: string; tgl_akhir: string; jenis: string; search: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function ManajemenKeuanganIndex({ transaksis, piutangs, akuns, summary, tipeOptions, filters }: Props) {
    const [tab, setTab] = useState<'jurnal' | 'piutang' | 'coa'>('jurnal');
    const [showTx, setShowTx] = useState(false);
    const [showCoa, setShowCoa] = useState(false);
    const [busy, setBusy] = useState(false);

    const [txForm, setTxForm] = useState({
        id: null as number | null,
        tanggal: filters.tgl_akhir,
        jenis: 'PENGELUARAN',
        akun_id: akuns[0]?.id ?? 0,
        deskripsi: '',
        pihak_terkait: '',
        metode_bayar: 'TUNAI',
        nominal: '0',
    });

    const [coaForm, setCoaForm] = useState({
        id: null as number | null,
        kode: '',
        nama: '',
        tipe: 'beban',
        kategori: '',
        saldo_awal: '0',
    });

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/keuangan/manajemen', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const submitTx = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/keuangan/manajemen/tx',
            { ...txForm, nominal: Number(txForm.nominal) },
            {
                onSuccess: () => {
                    setShowTx(false);
                    showRiltToast('Transaksi jurnal tersimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const submitCoa = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/keuangan/manajemen/coa',
            { ...coaForm, saldo_awal: Number(coaForm.saldo_awal) },
            {
                onSuccess: () => {
                    setShowCoa(false);
                    showRiltToast('Akun COA tersimpan.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Manajemen Keuangan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Manajemen Keuangan' },
            ]}
        >
            <Head title="Manajemen Keuangan" />
            <div className="space-y-4">
                <div className="grid grid-cols-3 gap-3 text-sm">
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Pemasukan</div>
                        <div className="font-bold text-emerald-600">{rp(summary.total_masuk)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Pengeluaran</div>
                        <div className="font-bold text-red-600">{rp(summary.total_keluar)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Saldo Periode</div>
                        <div className="font-bold text-blue-600">{rp(summary.saldo_periode)}</div>
                    </div>
                </div>

                <div className="flex flex-wrap justify-between gap-2">
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setTab('jurnal')} className={tab === 'jurnal' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Jurnal ({transaksis.total})
                        </button>
                        <button type="button" onClick={() => setTab('piutang')} className={tab === 'piutang' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Piutang ({piutangs.total})
                        </button>
                        <button type="button" onClick={() => setTab('coa')} className={tab === 'coa' ? riltButtonPrimaryClass : riltButtonSecondaryClass}>
                            Master COA ({akuns.length})
                        </button>
                    </div>
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setShowTx(true)} className={riltButtonPrimaryClass}>
                            + Catat Jurnal
                        </button>
                        <button type="button" onClick={() => setShowCoa(true)} className={riltButtonSecondaryClass}>
                            + Tambah COA
                        </button>
                    </div>
                </div>

                <PageCard title={tab === 'jurnal' ? 'Jurnal Transaksi' : tab === 'piutang' ? 'Daftar Piutang' : 'Daftar Akun (COA)'}>
                    {tab === 'jurnal' && (
                        <>
                            <div className="mb-3 flex flex-wrap gap-2">
                                <input type="date" value={filters.tgl_awal} onChange={(e) => visit({ tgl_awal: e.target.value })} className={`${riltInputClass} max-w-[160px]`} />
                                <input type="date" value={filters.tgl_akhir} onChange={(e) => visit({ tgl_akhir: e.target.value })} className={`${riltInputClass} max-w-[160px]`} />
                                <select value={filters.jenis} onChange={(e) => visit({ jenis: e.target.value })} className={`${riltInputClass} max-w-[160px]`}>
                                    <option value="">Semua Jenis</option>
                                    <option value="PEMASUKAN">PEMASUKAN</option>
                                    <option value="PENGELUARAN">PENGELUARAN</option>
                                    <option value="JURNAL">JURNAL</option>
                                </select>
                            </div>
                            <ResponsiveTable>
                                <table className="w-full text-left text-sm">
                                    <thead>
                                        <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            <th className="p-2">No Bukti / Tgl</th>
                                            <th className="p-2">Akun / Deskripsi</th>
                                            <th className="p-2">Jenis</th>
                                            <th className="p-2 text-right">Nominal</th>
                                            <th className="p-2 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {transaksis.data.map((t) => (
                                            <tr key={t.id} className="border-b">
                                                <td className="p-2 text-xs">
                                                    <div className="font-mono font-semibold">{t.no_bukti}</div>
                                                    <div className="text-slate-500">{t.tanggal}</div>
                                                </td>
                                                <td className="p-2 text-xs">
                                                    <div className="font-medium">{t.deskripsi}</div>
                                                    <div className="text-slate-500">{t.akun_nama}</div>
                                                </td>
                                                <td className="p-2 text-xs">{t.jenis} ({t.status})</td>
                                                <td className="p-2 text-right font-mono text-xs">{rp(t.nominal)}</td>
                                                <td className="p-2 text-right">
                                                    {t.status !== 'BATAL' && (
                                                        <button
                                                            type="button"
                                                            onClick={() => confirm(`Batalkan ${t.no_bukti}?`) && router.post(`/rilt/keuangan/manajemen/tx/${t.id}/batal`, {}, { preserveScroll: true })}
                                                            className="rounded border border-red-200 px-2 py-1 text-xs text-red-600"
                                                        >
                                                            Batal
                                                        </button>
                                                    )}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        </>
                    )}

                    {tab === 'piutang' && (
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kwitansi</th>
                                        <th className="p-2">Pasien / Penjamin</th>
                                        <th className="p-2 text-right">Tagihan</th>
                                        <th className="p-2 text-right">Sisa Piutang</th>
                                        <th className="p-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {piutangs.data.map((p) => (
                                        <tr key={p.id} className="border-b">
                                            <td className="p-2 font-mono text-xs">{p.no_kwitansi}</td>
                                            <td className="p-2 text-xs">
                                                <div className="font-medium">{p.nama_pasien}</div>
                                                <div className="text-slate-500">{p.nama_jaminan}</div>
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(p.total_tagihan)}</td>
                                            <td className="p-2 text-right font-mono text-xs text-amber-600">{rp(p.sisa_piutang)}</td>
                                            <td className="p-2 text-xs">{p.status}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    )}

                    {tab === 'coa' && (
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kode</th>
                                        <th className="p-2">Nama Akun</th>
                                        <th className="p-2">Tipe</th>
                                        <th className="p-2 text-right">Saldo Awal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {akuns.map((a) => (
                                        <tr key={a.id} className="border-b">
                                            <td className="p-2 font-mono text-xs">{a.kode}</td>
                                            <td className="p-2 font-medium">{a.nama}</td>
                                            <td className="p-2 text-xs">{tipeOptions[a.tipe] || a.tipe}</td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(a.saldo_awal)}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    )}
                </PageCard>
            </div>

            <Modal open={showTx} onClose={() => setShowTx(false)} title="Catat Transaksi Jurnal">
                <form onSubmit={submitTx} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Tanggal">
                            <input type="date" className={riltInputClass} value={txForm.tanggal} onChange={(e) => setTxForm({ ...txForm, tanggal: e.target.value })} required />
                        </FormField>
                        <FormField label="Jenis">
                            <select className={riltInputClass} value={txForm.jenis} onChange={(e) => setTxForm({ ...txForm, jenis: e.target.value })}>
                                <option value="PEMASUKAN">PEMASUKAN</option>
                                <option value="PENGELUARAN">PENGELUARAN</option>
                                <option value="JURNAL">JURNAL</option>
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Akun COA">
                        <select className={riltInputClass} value={txForm.akun_id} onChange={(e) => setTxForm({ ...txForm, akun_id: Number(e.target.value) })} required>
                            {akuns.map((a) => (
                                <option key={a.id} value={a.id}>
                                    {a.kode} - {a.nama}
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <FormField label="Deskripsi">
                        <input type="text" className={riltInputClass} value={txForm.deskripsi} onChange={(e) => setTxForm({ ...txForm, deskripsi: e.target.value })} required />
                    </FormField>
                    <FormField label="Nominal (Rp)">
                        <input type="number" min={1} className={riltInputClass} value={txForm.nominal} onChange={(e) => setTxForm({ ...txForm, nominal: e.target.value })} required />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowTx(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>

            <Modal open={showCoa} onClose={() => setShowCoa(false)} title="Tambah Akun COA">
                <form onSubmit={submitCoa} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3">
                        <FormField label="Kode Akun">
                            <input type="text" className={riltInputClass} value={coaForm.kode} onChange={(e) => setCoaForm({ ...coaForm, kode: e.target.value })} required />
                        </FormField>
                        <FormField label="Tipe">
                            <select className={riltInputClass} value={coaForm.tipe} onChange={(e) => setCoaForm({ ...coaForm, tipe: e.target.value })}>
                                {Object.entries(tipeOptions).map(([k, v]) => (
                                    <option key={k} value={k}>{v}</option>
                                ))}
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Nama Akun">
                        <input type="text" className={riltInputClass} value={coaForm.nama} onChange={(e) => setCoaForm({ ...coaForm, nama: e.target.value })} required />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowCoa(false)} className={riltButtonSecondaryClass}>Batal</button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
