import { Head, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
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

interface AntreanRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string | null;
    sumber: string;
    unit_nama: string;
    jaminan_kode: string;
    jaminan_nama: string;
    total_layanan: number;
    total_farmasi: number;
}

interface RiwayatRow {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    sumber: string;
    kode_kunjungan: string | null;
    norm: string | null;
    nama_pasien: string;
    nama_jaminan: string;
    total_tagihan: number;
    jumlah_bayar: number;
    sisa_piutang: number;
    metode_bayar: string;
    status: string;
}

interface Props {
    antrean: { data: AntreanRow[]; total: number };
    riwayats: { data: RiwayatRow[]; total: number };
    summary: { total_tagihan: number; total_bayar: number; total_piutang: number; jumlah_lunas: number };
    metodeOptions: Record<string, string>;
    filters: { tgl_awal: string; tgl_akhir: string; sumber: string; metode: string; status: string; search: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function TransaksiKasirIndex({ antrean, riwayats, summary, metodeOptions, filters }: Props) {
    const [tab, setTab] = useState<'antrean' | 'riwayat'>('antrean');
    const [search, setSearch] = useState(filters.search);
    const [bayarModal, setBayarModal] = useState<AntreanRow | null>(null);
    const [lunasModal, setLunasModal] = useState<RiwayatRow | null>(null);
    const [diskon, setDiskon] = useState('0');
    const [jumlahBayar, setJumlahBayar] = useState('0');
    const [metodeBayar, setMetodeBayar] = useState('TUNAI');
    const [referensi, setReferensi] = useState('');
    const [catatan, setCatatan] = useState('');
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get('/rilt/keuangan/transaksi-kasir', merged, { preserveState: true, preserveScroll: true, replace: true });
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const openBayar = (row: AntreanRow) => {
        const total = row.total_layanan + row.total_farmasi;
        setBayarModal(row);
        setDiskon('0');
        setMetodeBayar('TUNAI');
        setJumlahBayar(String(total));
        setReferensi('');
        setCatatan('');
    };

    const submitBayar = (e: React.FormEvent) => {
        e.preventDefault();
        if (!bayarModal) return;
        setBusy(true);
        router.post(
            '/rilt/keuangan/transaksi-kasir/bayar',
            {
                kunjungan_id: bayarModal.id,
                sumber: bayarModal.sumber,
                kode_kunjungan: bayarModal.kode,
                norm: bayarModal.norm,
                nama_pasien: bayarModal.nama,
                jaminan_kode: bayarModal.jaminan_kode,
                nama_jaminan: bayarModal.jaminan_nama,
                unit_nama: bayarModal.unit_nama,
                total_layanan: bayarModal.total_layanan,
                total_farmasi: bayarModal.total_farmasi,
                diskon: Number(diskon),
                jumlah_bayar: Number(jumlahBayar),
                metode_bayar: metodeBayar,
                no_referensi: referensi,
                catatan,
            },
            {
                onSuccess: () => {
                    setBayarModal(null);
                    setTab('riwayat');
                    showRiltToast('Pembayaran berhasil dicatat.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const submitLunas = (e: React.FormEvent) => {
        e.preventDefault();
        if (!lunasModal) return;
        setBusy(true);
        router.post(
            `/rilt/keuangan/transaksi-kasir/${lunasModal.id}/pelunasan`,
            { nominal: Number(jumlahBayar), metode: metodeBayar, referensi, catatan },
            {
                onSuccess: () => {
                    setLunasModal(null);
                    showRiltToast('Pelunasan piutang dicatat.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleBatal = (row: RiwayatRow) => {
        if (!confirm(`Batalkan kwitansi ${row.no_kwitansi}?`)) return;
        router.post(`/rilt/keuangan/transaksi-kasir/${row.id}/batal`, {}, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Transaksi Penjualan & Kasir"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Transaksi Kasir' },
            ]}
        >
            <Head title="Transaksi Penjualan & Kasir" />
            <div className="space-y-4">
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Tagihan</div>
                        <div className="font-bold">{rp(summary.total_tagihan)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Terbayar</div>
                        <div className="font-bold text-emerald-600">{rp(summary.total_bayar)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Sisa Piutang</div>
                        <div className="font-bold text-amber-600">{rp(summary.total_piutang)}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Kwitansi Lunas</div>
                        <div className="font-bold text-blue-600">{summary.jumlah_lunas}</div>
                    </div>
                </div>

                <div className="flex gap-2">
                    <button
                        type="button"
                        onClick={() => setTab('antrean')}
                        className={tab === 'antrean' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Antrean Tagihan ({antrean.total})
                    </button>
                    <button
                        type="button"
                        onClick={() => setTab('riwayat')}
                        className={tab === 'riwayat' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Riwayat Kwitansi ({riwayats.total})
                    </button>
                </div>

                <PageCard title={tab === 'antrean' ? 'Antrean Kunjungan Belum Terbayar' : 'Riwayat Pembayaran Kasir'}>
                    <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-4">
                        <input
                            type="date"
                            value={filters.tgl_awal}
                            onChange={(e) => visit({ tgl_awal: e.target.value })}
                            className={riltInputClass}
                        />
                        <input
                            type="date"
                            value={filters.tgl_akhir}
                            onChange={(e) => visit({ tgl_akhir: e.target.value })}
                            className={riltInputClass}
                        />
                        <select
                            value={filters.sumber}
                            onChange={(e) => visit({ sumber: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua Sumber</option>
                            <option value="rajal">Rawat Jalan</option>
                            <option value="igd">IGD</option>
                            <option value="ranap">Rawat Inap</option>
                        </select>
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, No RM, kwitansi..."
                            className={riltInputClass}
                        />
                    </div>

                    <ResponsiveTable>
                        {tab === 'antrean' ? (
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kode / Tgl</th>
                                        <th className="p-2">Pasien</th>
                                        <th className="p-2">Unit / Jaminan</th>
                                        <th className="p-2 text-right">Total Tagihan</th>
                                        <th className="p-2 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {antrean.data.map((row) => (
                                        <tr key={row.id} className="border-b">
                                            <td className="p-2 text-xs">
                                                <div className="font-mono font-semibold">{row.kode}</div>
                                                <div className="text-slate-500">{row.tgl_masuk || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-medium">{row.nama}</div>
                                                <div className="font-mono text-xs text-slate-500">RM: {row.norm}</div>
                                            </td>
                                            <td className="p-2 text-xs">
                                                <div>{row.unit_nama}</div>
                                                <div className="text-slate-500">{row.jaminan_nama}</div>
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs">
                                                {rp(row.total_layanan + row.total_farmasi)}
                                            </td>
                                            <td className="p-2 text-right">
                                                <button
                                                    type="button"
                                                    onClick={() => openBayar(row)}
                                                    className={riltButtonPrimaryClass}
                                                >
                                                    Bayar
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        ) : (
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kwitansi / Tgl</th>
                                        <th className="p-2">Pasien</th>
                                        <th className="p-2 text-right">Tagihan</th>
                                        <th className="p-2 text-right">Sisa Piutang</th>
                                        <th className="p-2">Status</th>
                                        <th className="p-2 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {riwayats.data.map((row) => (
                                        <tr key={row.id} className="border-b">
                                            <td className="p-2 text-xs">
                                                <div className="font-mono font-semibold">{row.no_kwitansi}</div>
                                                <div className="text-slate-500">{row.tanggal_bayar || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-medium">{row.nama_pasien}</div>
                                                <div className="text-xs text-slate-500">{row.nama_jaminan} • {row.metode_bayar}</div>
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(row.total_tagihan)}</td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(row.sisa_piutang)}</td>
                                            <td className="p-2 text-xs font-semibold">{row.status}</td>
                                            <td className="p-2 text-right">
                                                <div className="inline-flex gap-1.5">
                                                    <a
                                                        href={`/keuangan/print/kwitansi/${row.id}`}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="rounded border border-slate-200 px-2 py-1 text-xs"
                                                    >
                                                        Cetak
                                                    </a>
                                                    {row.sisa_piutang > 0 && row.status !== 'BATAL' && (
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                setLunasModal(row);
                                                                setJumlahBayar(String(row.sisa_piutang));
                                                                setMetodeBayar('TRANSFER');
                                                            }}
                                                            className="rounded border border-emerald-200 px-2 py-1 text-xs text-emerald-700"
                                                        >
                                                            Lunasi
                                                        </button>
                                                    )}
                                                    {row.status !== 'BATAL' && (
                                                        <button
                                                            type="button"
                                                            onClick={() => handleBatal(row)}
                                                            className="rounded border border-red-200 px-2 py-1 text-xs text-red-600"
                                                        >
                                                            Batal
                                                        </button>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        )}
                    </ResponsiveTable>
                </PageCard>
            </div>

            <Modal open={bayarModal !== null} onClose={() => setBayarModal(null)} title={`Pembayaran: ${bayarModal?.nama ?? ''}`}>
                {bayarModal && (
                    <form onSubmit={submitBayar} className="space-y-3">
                        <div className="rounded bg-slate-50 p-3 text-xs dark:bg-slate-800">
                            Layanan: {rp(bayarModal.total_layanan)} • Farmasi: {rp(bayarModal.total_farmasi)} • Bruto:{' '}
                            <strong>{rp(bayarModal.total_layanan + bayarModal.total_farmasi)}</strong>
                        </div>
                        <FormField label="Diskon (Rp)">
                            <input
                                type="number"
                                min={0}
                                className={riltInputClass}
                                value={diskon}
                                onChange={(e) => setDiskon(e.target.value)}
                            />
                        </FormField>
                        <FormField label="Metode Bayar">
                            <select
                                className={riltInputClass}
                                value={metodeBayar}
                                onChange={(e) => setMetodeBayar(e.target.value)}
                            >
                                {Object.entries(metodeOptions).map(([k, v]) => (
                                    <option key={k} value={k}>
                                        {v}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Jumlah Bayar (Rp)">
                            <input
                                type="number"
                                min={0}
                                className={riltInputClass}
                                value={jumlahBayar}
                                onChange={(e) => setJumlahBayar(e.target.value)}
                                required
                            />
                        </FormField>
                        <FormField label="No Referensi">
                            <input
                                type="text"
                                className={riltInputClass}
                                value={referensi}
                                onChange={(e) => setReferensi(e.target.value)}
                            />
                        </FormField>
                        <div className="flex justify-end gap-2 border-t pt-3">
                            <button type="button" onClick={() => setBayarModal(null)} className={riltButtonSecondaryClass}>
                                Batal
                            </button>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                {busy ? 'Menyimpan...' : 'Simpan Pembayaran'}
                            </button>
                        </div>
                    </form>
                )}
            </Modal>

            <Modal open={lunasModal !== null} onClose={() => setLunasModal(null)} title={`Pelunasan: ${lunasModal?.no_kwitansi ?? ''}`}>
                <form onSubmit={submitLunas} className="space-y-3">
                    <FormField label="Nominal Pelunasan (Rp)">
                        <input
                            type="number"
                            min={1}
                            className={riltInputClass}
                            value={jumlahBayar}
                            onChange={(e) => setJumlahBayar(e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Metode">
                        <select className={riltInputClass} value={metodeBayar} onChange={(e) => setMetodeBayar(e.target.value)}>
                            {Object.entries(metodeOptions).map(([k, v]) => (
                                <option key={k} value={k}>
                                    {v}
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <div className="flex justify-end gap-2 border-t pt-3">
                        <button type="button" onClick={() => setLunasModal(null)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan Pelunasan'}
                        </button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
