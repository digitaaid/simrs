import { Head, router, useForm } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
    EmptyState,
    FormField,
    Modal,
    PageCard,
    Pagination,
    riltInputClass,
    type PaginationLinkItem,
} from '@/components/ui';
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
    sep: string | null;
    total_layanan: number;
    total_farmasi: number;
}

interface SplitPaymentLine {
    metode_bayar: string;
    nominal: number;
    no_referensi: string;
}

interface RiwayatRow {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    sumber: string;
    kode_kunjungan: string | null;
    norm: string | null;
    nama_pasien: string;
    nama_jaminan: string | null;
    unit_nama: string | null;
    total_tagihan: number;
    jumlah_bayar: number;
    sisa_piutang: number;
    metode_bayar: string;
    no_referensi: string | null;
    catatan: string | null;
    status: string;
    details?: Array<{
        metode_bayar: string;
        nominal: number;
        no_referensi: string | null;
    }>;
}

interface Paginated<T> {
    data: T[];
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinkItem[];
}

interface Props {
    antrean: Paginated<AntreanRow>;
    riwayats: Paginated<RiwayatRow>;
    summary: {
        total_tagihan: number;
        total_bayar: number;
        total_piutang: number;
        jumlah_lunas: number;
    };
    metodeOptions: Record<string, string>;
    filters: {
        tgl_awal: string;
        tgl_akhir: string;
        sumber: string;
        metode: string;
        status: string;
        search: string;
    };
}

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function TransaksiKasirIndex({
    antrean,
    riwayats,
    summary,
    metodeOptions,
    filters,
}: Props) {
    const [tab, setTab] = useState<'antrean' | 'riwayat'>('antrean');
    const [tglAwal, setTglAwal] = useState(filters.tgl_awal);
    const [tglAkhir, setTglAkhir] = useState(filters.tgl_akhir);
    const [search, setSearch] = useState(filters.search);
    const [bayarTarget, setBayarTarget] = useState<AntreanRow | null>(null);
    const [pelunasanTarget, setPelunasanTarget] = useState<RiwayatRow | null>(null);
    const [batalTarget, setBatalTarget] = useState<RiwayatRow | null>(null);
    const [batalBusy, setBatalBusy] = useState(false);
    const [alasanBatal, setAlasanBatal] = useState('');
    const [useSplit, setUseSplit] = useState(false);
    const firstRender = useRef(true);

    const bayarForm = useForm({
        kunjungan_id: null as number | null,
        sumber: 'rajal',
        kode_kunjungan: '',
        norm: '',
        nama_pasien: '',
        jaminan_kode: '',
        nama_jaminan: '',
        unit_nama: '',
        total_layanan: 0,
        total_farmasi: 0,
        diskon: 0,
        jumlah_bayar: 0,
        metode_bayar: 'TUNAI',
        no_referensi: '',
        catatan: '',
        split_payments: [] as SplitPaymentLine[],
    });

    const pelunasanForm = useForm({
        nominal: 0,
        metode: 'TRANSFER',
        referensi: '',
        catatan: '',
    });

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/keuangan/transaksi-kasir',
            {
                tgl_awal: merged.tgl_awal,
                tgl_akhir: merged.tgl_akhir,
                sumber: merged.sumber || undefined,
                metode: merged.metode || undefined,
                status: merged.status || undefined,
                search: merged.search || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) return;
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const openBayar = (row: AntreanRow) => {
        const bruto = row.total_layanan + row.total_farmasi;
        const isBpjs = /bpjs|jkn/i.test(row.jaminan_nama);
        setUseSplit(false);
        setBayarTarget(row);
        bayarForm.setData({
            kunjungan_id: row.id,
            sumber: row.sumber,
            kode_kunjungan: row.kode,
            norm: row.norm,
            nama_pasien: row.nama,
            jaminan_kode: row.jaminan_kode,
            nama_jaminan: row.jaminan_nama,
            unit_nama: row.unit_nama,
            total_layanan: row.total_layanan,
            total_farmasi: row.total_farmasi,
            diskon: 0,
            jumlah_bayar: isBpjs ? 0 : bruto,
            metode_bayar: isBpjs ? 'BPJS' : 'TUNAI',
            no_referensi: isBpjs ? (row.sep ?? '') : '',
            catatan: '',
            split_payments: [],
        });
    };

    const toggleSplitMode = (checked: boolean) => {
        setUseSplit(checked);
        const bruto = bayarForm.data.total_layanan + bayarForm.data.total_farmasi;
        const tagihan = Math.max(0, bruto - bayarForm.data.diskon);
        if (checked) {
            const half = Math.floor(tagihan / 2);
            const rest = tagihan - half;
            bayarForm.setData((prev) => ({
                ...prev,
                split_payments: [
                    { metode_bayar: 'TUNAI', nominal: half, no_referensi: '' },
                    { metode_bayar: 'QRIS', nominal: rest, no_referensi: '' },
                ],
                jumlah_bayar: tagihan,
            }));
        } else {
            bayarForm.setData((prev) => ({
                ...prev,
                split_payments: [],
            }));
        }
    };

    const updateSplitLine = (index: number, patch: Partial<SplitPaymentLine>) => {
        bayarForm.setData((prev) => {
            const next = prev.split_payments.map((line, i) => (i === index ? { ...line, ...patch } : line));
            const totalSplit = next.reduce((acc, row) => acc + (Number(row.nominal) || 0), 0);
            return {
                ...prev,
                split_payments: next,
                jumlah_bayar: totalSplit,
            };
        });
    };

    const addSplitLine = () => {
        bayarForm.setData((prev) => ({
            ...prev,
            split_payments: [
                ...prev.split_payments,
                { metode_bayar: 'TRANSFER', nominal: 0, no_referensi: '' },
            ],
        }));
    };

    const removeSplitLine = (index: number) => {
        bayarForm.setData((prev) => {
            const next = prev.split_payments.filter((_, i) => i !== index);
            const totalSplit = next.reduce((acc, row) => acc + (Number(row.nominal) || 0), 0);
            return {
                ...prev,
                split_payments: next,
                jumlah_bayar: totalSplit,
            };
        });
    };

    const handleBayarDiskonChange = (diskonVal: number) => {
        const bruto = bayarForm.data.total_layanan + bayarForm.data.total_farmasi;
        const clampedDiskon = Math.max(0, Math.min(diskonVal, bruto));
        const tagihan = Math.max(0, bruto - clampedDiskon);
        const isBpjs = bayarForm.data.metode_bayar === 'BPJS';
        bayarForm.setData((prev) => ({
            ...prev,
            diskon: clampedDiskon,
            jumlah_bayar: isBpjs ? 0 : tagihan,
        }));
    };

    const handleBayarMetodeChange = (metodeVal: string) => {
        const bruto = bayarForm.data.total_layanan + bayarForm.data.total_farmasi;
        const tagihan = Math.max(0, bruto - bayarForm.data.diskon);
        bayarForm.setData((prev) => ({
            ...prev,
            metode_bayar: metodeVal,
            jumlah_bayar: metodeVal === 'BPJS' ? 0 : tagihan,
        }));
    };

    const submitBayar = (e: React.FormEvent) => {
        e.preventDefault();
        bayarForm.post('/rilt/keuangan/transaksi-kasir/bayar', {
            preserveScroll: true,
            onSuccess: () => {
                setBayarTarget(null);
                bayarForm.reset();
                showRiltToast('success', 'Pembayaran berhasil dicatat.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data pembayaran.'),
        });
    };

    const openPelunasan = (row: RiwayatRow) => {
        setPelunasanTarget(row);
        pelunasanForm.setData({
            nominal: row.sisa_piutang,
            metode: 'TRANSFER',
            referensi: '',
            catatan: '',
        });
    };

    const submitPelunasan = (e: React.FormEvent) => {
        e.preventDefault();
        if (!pelunasanTarget) return;
        pelunasanForm.post(`/rilt/keuangan/transaksi-kasir/${pelunasanTarget.id}/pelunasan`, {
            preserveScroll: true,
            onSuccess: () => {
                setPelunasanTarget(null);
                pelunasanForm.reset();
                showRiltToast('success', 'Pelunasan piutang dicatat.');
            },
            onError: () => showRiltToast('error', 'Gagal mencatat pelunasan piutang.'),
        });
    };

    const confirmBatal = (e?: React.FormEvent) => {
        e?.preventDefault();
        if (!batalTarget) return;
        setBatalBusy(true);
        router.post(
            `/rilt/keuangan/transaksi-kasir/${batalTarget.id}/batal`,
            { alasan_batal: alasanBatal.trim() || undefined },
            {
                preserveScroll: true,
                onSuccess: () => {
                    showRiltToast('success', `Kwitansi ${batalTarget.no_kwitansi} dibatalkan.`);
                    setBatalTarget(null);
                    setAlasanBatal('');
                },
                onError: () => showRiltToast('error', 'Gagal membatalkan kwitansi.'),
                onFinish: () => setBatalBusy(false),
            },
        );
    };

    const bayarBruto = bayarForm.data.total_layanan + bayarForm.data.total_farmasi;
    const bayarTagihanAkhir = Math.max(0, bayarBruto - bayarForm.data.diskon);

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
                {/* Summary KPIs */}
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="rounded-xl border border-slate-200 bg-surface p-4 dark:border-slate-800">
                        <div className="text-xs text-slate-500">Total Tagihan</div>
                        <div className="mt-1 text-lg font-bold text-slate-900 dark:text-slate-100">
                            {rp(summary.total_tagihan)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs text-emerald-700 dark:text-emerald-300">Total Kas Masuk</div>
                        <div className="mt-1 text-lg font-bold text-emerald-900 dark:text-emerald-100">
                            {rp(summary.total_bayar)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <div className="text-xs text-amber-700 dark:text-amber-300">Sisa Piutang</div>
                        <div className="mt-1 text-lg font-bold text-amber-900 dark:text-amber-100">
                            {rp(summary.total_piutang)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Kwitansi Lunas</div>
                        <div className="mt-1 text-lg font-bold text-sky-900 dark:text-sky-100">
                            {summary.jumlah_lunas.toLocaleString('id-ID')}
                        </div>
                    </div>
                </div>

                <PageCard title="Transaksi Penjualan & Kasir" noPadding>
                    {/* Filters & Tabs */}
                    <div className="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                        <div className="flex flex-wrap items-center gap-2">
                            <Button
                                size="sm"
                                variant={tab === 'antrean' ? 'primary' : 'secondary'}
                                onClick={() => setTab('antrean')}
                            >
                                Antrean Belum Bayar ({antrean.total})
                            </Button>
                            <Button
                                size="sm"
                                variant={tab === 'riwayat' ? 'primary' : 'secondary'}
                                onClick={() => setTab('riwayat')}
                            >
                                Riwayat Kwitansi ({riwayats.total})
                            </Button>
                        </div>

                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-6">
                            <input
                                type="date"
                                value={tglAwal}
                                onChange={(e) => {
                                    setTglAwal(e.target.value);
                                    visit({ tgl_awal: e.target.value });
                                }}
                                aria-label="Tanggal awal"
                                className={riltInputClass}
                            />
                            <input
                                type="date"
                                value={tglAkhir}
                                onChange={(e) => {
                                    setTglAkhir(e.target.value);
                                    visit({ tgl_akhir: e.target.value });
                                }}
                                aria-label="Tanggal akhir"
                                className={riltInputClass}
                            />
                            <select
                                value={filters.sumber}
                                onChange={(e) => visit({ sumber: e.target.value })}
                                aria-label="Filter sumber layanan"
                                className={riltInputClass}
                            >
                                <option value="">Semua Sumber</option>
                                <option value="rajal">Rawat Jalan</option>
                                <option value="igd">IGD</option>
                                <option value="ranap">Rawat Inap</option>
                                <option value="apotek">Apotek</option>
                            </select>
                            <select
                                value={filters.metode}
                                onChange={(e) => visit({ metode: e.target.value })}
                                aria-label="Filter metode pembayaran"
                                className={riltInputClass}
                            >
                                <option value="">Semua Metode</option>
                                {Object.entries(metodeOptions).map(([k, v]) => (
                                    <option key={k} value={k}>
                                        {v}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={filters.status}
                                onChange={(e) => visit({ status: e.target.value })}
                                aria-label="Filter status pembayaran"
                                className={riltInputClass}
                            >
                                <option value="">Semua Status</option>
                                <option value="LUNAS">LUNAS</option>
                                <option value="SEBAGIAN">SEBAGIAN</option>
                                <option value="PIUTANG">PIUTANG</option>
                                <option value="BATAL">BATAL</option>
                            </select>
                            <input
                                type="search"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari pasien, RM, kwitansi, SEP..."
                                className={riltInputClass}
                            />
                        </div>
                    </div>

                    {tab === 'antrean' ? (
                        <>
                            {antrean.data.length === 0 ? (
                                <EmptyState
                                    title="Tidak ada antrean belum bayar"
                                    description="Semua kunjungan pada periode ini sudah diproses atau tidak sesuai filter."
                                />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Kunjungan</th>
                                                <th className="px-3.5 py-2.5">Pasien</th>
                                                <th className="px-3.5 py-2.5">Sumber / Unit</th>
                                                <th className="px-3.5 py-2.5">Jaminan</th>
                                                <th className="px-3.5 py-2.5 text-right">Layanan</th>
                                                <th className="px-3.5 py-2.5 text-right">Farmasi</th>
                                                <th className="px-3.5 py-2.5 text-right">Total</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {antrean.data.map((row) => (
                                                <tr key={row.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-mono font-semibold">{row.kode}</div>
                                                        <div className="text-[11px] text-slate-500">{row.tgl_masuk || '—'}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-medium">{row.nama}</div>
                                                        <div className="font-mono text-[11px] text-slate-500">RM: {row.norm}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge variant="info">{row.sumber.toUpperCase()}</Badge>
                                                        <div className="mt-0.5 text-[11px] text-slate-500">{row.unit_nama}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div>{row.jaminan_nama}</div>
                                                        {row.sep && (
                                                            <div className="font-mono text-[10px] text-slate-400">
                                                                SEP: {row.sep}
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono">
                                                        {rp(row.total_layanan)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono">
                                                        {rp(row.total_farmasi)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                        {rp(row.total_layanan + row.total_farmasi)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right">
                                                        <Button size="sm" variant="primary" onClick={() => openBayar(row)}>
                                                            Bayar
                                                        </Button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                            <Pagination
                                links={antrean.links}
                                from={antrean.from}
                                to={antrean.to}
                                total={antrean.total}
                                onNavigate={(url) =>
                                    router.get(url, {}, { preserveState: true, preserveScroll: true })
                                }
                            />
                        </>
                    ) : (
                        <>
                            {riwayats.data.length === 0 ? (
                                <EmptyState
                                    title="Belum ada riwayat kwitansi"
                                    description="Kwitansi pembayaran yang sudah tercatat akan tampil di sini."
                                />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Kwitansi</th>
                                                <th className="px-3.5 py-2.5">Pasien / RM</th>
                                                <th className="px-3.5 py-2.5">Unit / Jaminan</th>
                                                <th className="px-3.5 py-2.5 text-right">Tagihan</th>
                                                <th className="px-3.5 py-2.5 text-right">Dibayar</th>
                                                <th className="px-3.5 py-2.5 text-right">Piutang</th>
                                                <th className="px-3.5 py-2.5">Status</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {riwayats.data.map((r) => (
                                                <tr key={r.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-mono font-semibold">{r.no_kwitansi}</div>
                                                        <div className="text-[11px] text-slate-500">{r.tanggal_bayar || '—'}</div>
                                                        {r.kode_kunjungan && (
                                                            <div className="font-mono text-[10px] text-slate-400">
                                                                {r.kode_kunjungan}
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-medium">{r.nama_pasien}</div>
                                                        <div className="font-mono text-[11px] text-slate-500">
                                                            RM: {r.norm || '—'}
                                                        </div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div>{r.unit_nama || r.sumber.toUpperCase()}</div>
                                                        <div className="text-[11px] text-slate-500">
                                                            {r.nama_jaminan || 'Umum'} &bull; {r.metode_bayar}
                                                        </div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono">
                                                        {rp(r.total_tagihan)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono text-emerald-700 dark:text-emerald-300">
                                                        {rp(r.jumlah_bayar)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono text-amber-700 dark:text-amber-300">
                                                        {rp(r.sisa_piutang)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge
                                                            variant={
                                                                r.status === 'LUNAS'
                                                                    ? 'success'
                                                                    : r.status === 'BATAL'
                                                                      ? 'neutral'
                                                                      : r.status === 'SEBAGIAN'
                                                                        ? 'warning'
                                                                        : 'danger'
                                                            }
                                                        >
                                                            {r.status}
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                                        <div className="inline-flex gap-1">
                                                            <a
                                                                href={`/keuangan/print/kwitansi/${r.id}`}
                                                                target="_blank"
                                                                rel="noreferrer"
                                                                className="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2 py-0.5 text-[11px] font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800"
                                                            >
                                                                Cetak
                                                            </a>
                                                            {(r.status === 'PIUTANG' || r.status === 'SEBAGIAN') && (
                                                                <Button
                                                                    size="sm"
                                                                    variant="primary"
                                                                    onClick={() => openPelunasan(r)}
                                                                >
                                                                    Lunasi
                                                                </Button>
                                                            )}
                                                            {r.status !== 'BATAL' && (
                                                                <Button
                                                                    size="sm"
                                                                    variant="ghost"
                                                                    onClick={() => setBatalTarget(r)}
                                                                    className="text-rose-600 hover:bg-rose-50"
                                                                >
                                                                    Batal
                                                                </Button>
                                                            )}
                                                        </div>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                            <Pagination
                                links={riwayats.links}
                                from={riwayats.from}
                                to={riwayats.to}
                                total={riwayats.total}
                                onNavigate={(url) =>
                                    router.get(url, {}, { preserveState: true, preserveScroll: true })
                                }
                            />
                        </>
                    )}
                </PageCard>
            </div>

            {/* Modal Bayar */}
            <Modal
                open={Boolean(bayarTarget)}
                onClose={() => !bayarForm.processing && setBayarTarget(null)}
                title={bayarTarget ? `Pembayaran: ${bayarTarget.nama} (${bayarTarget.kode})` : 'Pembayaran'}
                size="md"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setBayarTarget(null)} disabled={bayarForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-bayar-kasir" variant="primary" loading={bayarForm.processing}>
                            Simpan Pembayaran
                        </Button>
                    </>
                }
            >
                <form id="form-bayar-kasir" onSubmit={submitBayar} className="space-y-3">
                    <div className="grid grid-cols-2 gap-3 text-xs">
                        <div className="rounded-lg bg-slate-50 p-2.5 dark:bg-slate-800/60">
                            <div className="text-slate-500">Total Layanan</div>
                            <div className="font-mono font-semibold">{rp(bayarForm.data.total_layanan)}</div>
                        </div>
                        <div className="rounded-lg bg-slate-50 p-2.5 dark:bg-slate-800/60">
                            <div className="text-slate-500">Total Farmasi</div>
                            <div className="font-mono font-semibold">{rp(bayarForm.data.total_farmasi)}</div>
                        </div>
                    </div>

                    <div className="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs dark:border-slate-700 dark:bg-slate-800/60">
                        <label className="flex cursor-pointer items-center gap-2 font-medium text-slate-700 dark:text-slate-200">
                            <input
                                type="checkbox"
                                checked={useSplit}
                                onChange={(e) => toggleSplitMode(e.target.checked)}
                                className="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                            />
                            Split Payment (bayar gabungan, mis. Tunai + QRIS)
                        </label>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Diskon (Rp)" error={bayarForm.errors.diskon}>
                            <input
                                type="number"
                                min={0}
                                className={riltInputClass}
                                value={bayarForm.data.diskon}
                                onChange={(e) => handleBayarDiskonChange(Number(e.target.value))}
                            />
                        </FormField>
                        <FormField label="Total Tagihan Akhir">
                            <input
                                type="text"
                                readOnly
                                className={`${riltInputClass} bg-slate-100 font-mono font-semibold dark:bg-slate-800`}
                                value={rp(bayarTagihanAkhir)}
                            />
                        </FormField>
                    </div>

                    {!useSplit ? (
                        <>
                            <FormField label="Metode Pembayaran" error={bayarForm.errors.metode_bayar}>
                                <select
                                    className={riltInputClass}
                                    value={bayarForm.data.metode_bayar}
                                    onChange={(e) => handleBayarMetodeChange(e.target.value)}
                                >
                                    {Object.entries(metodeOptions).map(([k, v]) => (
                                        <option key={k} value={k}>
                                            {v}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <FormField label="Jumlah Bayar (Rp)" error={bayarForm.errors.jumlah_bayar}>
                                <input
                                    type="number"
                                    min={0}
                                    className={`${riltInputClass} font-mono`}
                                    value={bayarForm.data.jumlah_bayar}
                                    onChange={(e) => bayarForm.setData('jumlah_bayar', Number(e.target.value))}
                                />
                            </FormField>
                        </>
                    ) : (
                        <div className="space-y-2 rounded-lg border border-emerald-200 bg-emerald-50/40 p-3 dark:border-emerald-900/50 dark:bg-emerald-950/20">
                            <div className="flex items-center justify-between text-xs font-semibold text-emerald-800 dark:text-emerald-200">
                                <span>Rincian Pembayaran Gabungan</span>
                                <Button type="button" size="sm" variant="secondary" onClick={addSplitLine}>
                                    + Metode
                                </Button>
                            </div>
                            {bayarForm.data.split_payments.map((line, idx) => (
                                <div key={idx} className="grid grid-cols-12 gap-2">
                                    <select
                                        className={`${riltInputClass} col-span-4 text-xs`}
                                        value={line.metode_bayar}
                                        onChange={(e) =>
                                            updateSplitLine(idx, { metode_bayar: e.target.value })
                                        }
                                    >
                                        {Object.entries(metodeOptions).map(([k, v]) => (
                                            <option key={k} value={k}>
                                                {v}
                                            </option>
                                        ))}
                                    </select>
                                    <input
                                        type="number"
                                        min={0}
                                        className={`${riltInputClass} col-span-4 font-mono text-xs`}
                                        placeholder="Nominal"
                                        value={line.nominal}
                                        onChange={(e) =>
                                            updateSplitLine(idx, { nominal: Number(e.target.value) })
                                        }
                                    />
                                    <input
                                        type="text"
                                        className={`${riltInputClass} col-span-3 text-xs`}
                                        placeholder="Ref"
                                        value={line.no_referensi}
                                        onChange={(e) =>
                                            updateSplitLine(idx, { no_referensi: e.target.value })
                                        }
                                    />
                                    <button
                                        type="button"
                                        onClick={() => removeSplitLine(idx)}
                                        disabled={bayarForm.data.split_payments.length <= 1}
                                        className="col-span-1 rounded border border-rose-200 text-xs font-bold text-rose-600 disabled:opacity-40"
                                        title="Hapus baris"
                                    >
                                        ×
                                    </button>
                                </div>
                            ))}
                            <div className="flex items-center justify-between border-t border-emerald-200 pt-2 text-xs font-mono dark:border-emerald-900/50">
                                <span>Total Split: {rp(bayarForm.data.jumlah_bayar)}</span>
                                <span>
                                    Sisa / Piutang:{' '}
                                    <strong>
                                        {rp(Math.max(0, bayarTagihanAkhir - bayarForm.data.jumlah_bayar))}
                                    </strong>
                                </span>
                            </div>
                        </div>
                    )}

                    <FormField label="No Referensi / SEP" error={bayarForm.errors.no_referensi}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={bayarForm.data.no_referensi}
                            onChange={(e) => bayarForm.setData('no_referensi', e.target.value)}
                        />
                    </FormField>

                    <FormField label="Catatan" error={bayarForm.errors.catatan}>
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={bayarForm.data.catatan}
                            onChange={(e) => bayarForm.setData('catatan', e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Pelunasan Piutang */}
            <Modal
                open={Boolean(pelunasanTarget)}
                onClose={() => !pelunasanForm.processing && setPelunasanTarget(null)}
                title={pelunasanTarget ? `Pelunasan Piutang: ${pelunasanTarget.no_kwitansi}` : 'Pelunasan Piutang'}
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setPelunasanTarget(null)} disabled={pelunasanForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-pelunasan" variant="primary" loading={pelunasanForm.processing}>
                            Simpan Pelunasan
                        </Button>
                    </>
                }
            >
                <form id="form-pelunasan" onSubmit={submitPelunasan} className="space-y-3">
                    <FormField label="Sisa Piutang">
                        <input
                            type="text"
                            readOnly
                            className={`${riltInputClass} bg-slate-100 font-mono font-semibold dark:bg-slate-800`}
                            value={rp(pelunasanTarget?.sisa_piutang ?? 0)}
                        />
                    </FormField>
                    <FormField label="Nominal Pelunasan (Rp)" error={pelunasanForm.errors.nominal}>
                        <input
                            type="number"
                            min={1}
                            className={`${riltInputClass} font-mono`}
                            value={pelunasanForm.data.nominal}
                            onChange={(e) => pelunasanForm.setData('nominal', Number(e.target.value))}
                            required
                        />
                    </FormField>
                    <FormField label="Metode Pembayaran" error={pelunasanForm.errors.metode}>
                        <select
                            className={riltInputClass}
                            value={pelunasanForm.data.metode}
                            onChange={(e) => pelunasanForm.setData('metode', e.target.value)}
                        >
                            {Object.entries(metodeOptions).map(([k, v]) => (
                                <option key={k} value={k}>
                                    {v}
                                </option>
                            ))}
                        </select>
                    </FormField>
                    <FormField label="No Referensi" error={pelunasanForm.errors.referensi}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={pelunasanForm.data.referensi}
                            onChange={(e) => pelunasanForm.setData('referensi', e.target.value)}
                        />
                    </FormField>
                    <FormField label="Catatan" error={pelunasanForm.errors.catatan}>
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={pelunasanForm.data.catatan}
                            onChange={(e) => pelunasanForm.setData('catatan', e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Batalkan Kwitansi dengan Alasan */}
            <Modal
                open={Boolean(batalTarget)}
                onClose={() => {
                    if (!batalBusy) {
                        setBatalTarget(null);
                        setAlasanBatal('');
                    }
                }}
                title={batalTarget ? `Batalkan Kwitansi: ${batalTarget.no_kwitansi}` : 'Batalkan Kwitansi'}
                footer={
                    <>
                        <Button
                            type="button"
                            variant="secondary"
                            disabled={batalBusy}
                            onClick={() => {
                                setBatalTarget(null);
                                setAlasanBatal('');
                            }}
                        >
                            Kembali
                        </Button>
                        <Button
                            type="submit"
                            form="form-batal-kwitansi"
                            variant="danger"
                            loading={batalBusy}
                        >
                            Ya, Batalkan
                        </Button>
                    </>
                }
            >
                <form id="form-batal-kwitansi" onSubmit={confirmBatal} className="space-y-3">
                    <p className="text-sm text-slate-600 dark:text-slate-300">
                        Kwitansi <strong className="font-mono">{batalTarget?.no_kwitansi}</strong>{' '}
                        beserta jurnal terkait akan dibatalkan (dan jurnal pembalik otomatis dibuat).
                    </p>
                    <FormField label="Alasan Pembatalan" required>
                        <textarea
                            rows={3}
                            required
                            maxLength={255}
                            className={riltInputClass}
                            placeholder="Contoh: Salah input metode pembayaran / koreksi tagihan..."
                            value={alasanBatal}
                            onChange={(e) => setAlasanBatal(e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>
        </AppLayout>
    );
}
