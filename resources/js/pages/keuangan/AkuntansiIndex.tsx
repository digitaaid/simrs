import { Head, router, useForm } from '@inertiajs/react';
import React, { useState } from 'react';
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

interface AkunOption {
    id: number;
    kode: string;
    nama: string;
    tipe: string;
    saldo_awal: number;
}

interface JurnalDetailRow {
    id: number;
    akun_kode: string;
    akun_nama: string;
    debit: number;
    kredit: number;
    keterangan: string | null;
}

interface JurnalRow {
    id: number;
    no_jurnal: string;
    tanggal: string;
    periode: string;
    deskripsi: string;
    referensi_type: string | null;
    referensi_id: number | null;
    total_debit: number;
    total_kredit: number;
    status: 'POSTED' | 'REVERSED';
    reversed_from_id: number | null;
    pic: string | null;
    details: JurnalDetailRow[];
}

interface LedgerRow {
    tanggal: string;
    no_jurnal: string;
    deskripsi: string;
    status: string;
    debit: number;
    kredit: number;
    saldo: number;
}

interface TrialBalanceRow {
    akun_id: number;
    kode: string;
    nama: string;
    tipe: string;
    debit: number;
    kredit: number;
}

interface PeriodeRow {
    periode: string;
    status: 'OPEN' | 'CLOSED';
    jml_jurnal: number;
    total_mutasi: number;
    closed_at: string | null;
    closed_by_name: string | null;
    catatan: string | null;
}

interface Paginated<T> {
    data: T[];
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinkItem[];
}

interface Props {
    tablesReady: boolean;
    tab: 'jurnal' | 'buku_besar' | 'neraca_saldo' | 'tutup_buku';
    akuns: AkunOption[];
    jurnals: Paginated<JurnalRow>;
    bukuBesar: {
        akun: { id: number; kode: string; nama: string; tipe: string } | null;
        saldo_awal: number;
        total_debit: number;
        total_kredit: number;
        saldo_akhir: number;
        rows: LedgerRow[];
    };
    neracaSaldo: {
        rows: TrialBalanceRow[];
        total_debit: number;
        total_kredit: number;
        is_balanced: boolean;
    };
    periodes: PeriodeRow[];
    filters: {
        tgl_awal: string;
        tgl_akhir: string;
        status: string;
        search: string;
        akun_id: number;
    };
}

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function AkuntansiIndex({
    tablesReady,
    tab: initialTab,
    akuns,
    jurnals,
    bukuBesar,
    neracaSaldo,
    periodes,
    filters,
}: Props) {
    const [tab, setTab] = useState<'jurnal' | 'buku_besar' | 'neraca_saldo' | 'tutup_buku'>(
        initialTab || 'jurnal',
    );
    const [tglAwal, setTglAwal] = useState(filters.tgl_awal);
    const [tglAkhir, setTglAkhir] = useState(filters.tgl_akhir);
    const [status, setStatus] = useState(filters.status);
    const [search, setSearch] = useState(filters.search);
    const [akunId, setAkunId] = useState<number>(filters.akun_id);
    const [expandedId, setExpandedId] = useState<number | null>(null);

    const [reverseTarget, setReverseTarget] = useState<JurnalRow | null>(null);
    const reverseForm = useForm({ alasan: '' });

    const [closeTarget, setCloseTarget] = useState<PeriodeRow | null>(null);
    const closeForm = useForm({ periode: '', catatan: '' });

    const applyFilters = (overrides: Record<string, string | number> = {}) => {
        router.get(
            '/rilt/keuangan/akuntansi',
            {
                tab,
                tgl_awal: tglAwal,
                tgl_akhir: tglAkhir,
                status,
                search,
                akun_id: akunId,
                ...overrides,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const switchTab = (nextTab: 'jurnal' | 'buku_besar' | 'neraca_saldo' | 'tutup_buku') => {
        setTab(nextTab);
        applyFilters({ tab: nextTab });
    };

    const submitReverse = (e: React.FormEvent) => {
        e.preventDefault();
        if (!reverseTarget) return;
        reverseForm.post(`/rilt/keuangan/akuntansi/jurnal/${reverseTarget.id}/reverse`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Jurnal pembalik berhasil diproses.');
                setReverseTarget(null);
                reverseForm.reset();
            },
            onError: () => showRiltToast('error', 'Periksa alasan pembalik jurnal.'),
        });
    };

    const submitClosePeriode = (e: React.FormEvent) => {
        e.preventDefault();
        closeForm.post('/rilt/keuangan/akuntansi/tutup-buku', {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Permintaan tutup buku periode diproses.');
                setCloseTarget(null);
                closeForm.reset();
            },
            onError: () => showRiltToast('error', 'Gagal menutup buku periode.'),
        });
    };

    const tabs: Array<{ key: typeof tab; label: string }> = [
        { key: 'jurnal', label: 'Jurnal Umum (Double-Entry)' },
        { key: 'buku_besar', label: 'Buku Besar' },
        { key: 'neraca_saldo', label: 'Neraca Saldo' },
        { key: 'tutup_buku', label: 'Tutup Buku Periode' },
    ];

    return (
        <AppLayout title="Akuntansi & Tutup Buku">
            <Head title="Akuntansi & Tutup Buku" />

            <div className="space-y-4">
                {!tablesReady && (
                    <div className="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-700/60 dark:bg-amber-950/40 dark:text-amber-200">
                        <strong>Migrasi belum dijalankan.</strong> Jalankan{' '}
                        <code className="rounded bg-amber-100 px-1.5 py-0.5 font-mono text-xs dark:bg-amber-900/60">
                            php artisan migrate
                        </code>{' '}
                        untuk mengaktifkan tabel jurnal <em>double-entry</em> (`keuangan_jurnals`,
                        `keuangan_jurnal_details`) dan tutup buku periode (`keuangan_periode_locks`).
                    </div>
                )}

                <PageCard
                    title="Akuntansi & Tutup Buku"
                    description="Jurnal umum berpasangan (debit/kredit), buku besar per akun, neraca saldo, dan penguncian tutup buku periode."
                >
                    {/* Tabs */}
                    <div className="mb-4 flex flex-wrap gap-2 border-b border-gray-200 pb-3 dark:border-slate-700">
                        {tabs.map((item) => (
                            <button
                                key={item.key}
                                type="button"
                                onClick={() => switchTab(item.key)}
                                className={`rounded-md px-3 py-1.5 text-sm font-medium transition ${
                                    tab === item.key
                                        ? 'bg-emerald-600 text-white shadow-sm'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700'
                                }`}
                            >
                                {item.label}
                            </button>
                        ))}
                    </div>

                    {/* Filter Bar (for jurnal, buku_besar, neraca_saldo) */}
                    {tab !== 'tutup_buku' && (
                        <div className="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                            <div className="md:col-span-2">
                                <label className="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                                    Tanggal Awal
                                </label>
                                <input
                                    type="date"
                                    value={tglAwal}
                                    onChange={(e) => setTglAwal(e.target.value)}
                                    className={riltInputClass}
                                />
                            </div>
                            <div className="md:col-span-2">
                                <label className="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                                    Tanggal Akhir
                                </label>
                                <input
                                    type="date"
                                    value={tglAkhir}
                                    onChange={(e) => setTglAkhir(e.target.value)}
                                    className={riltInputClass}
                                />
                            </div>

                            {tab === 'jurnal' && (
                                <>
                                    <div className="md:col-span-2">
                                        <label className="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                                            Status
                                        </label>
                                        <select
                                            value={status}
                                            onChange={(e) => setStatus(e.target.value)}
                                            className={riltInputClass}
                                        >
                                            <option value="">Semua Status</option>
                                            <option value="POSTED">POSTED</option>
                                            <option value="REVERSED">REVERSED</option>
                                        </select>
                                    </div>
                                    <div className="md:col-span-4">
                                        <label className="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                                            Cari Jurnal
                                        </label>
                                        <input
                                            type="text"
                                            value={search}
                                            onChange={(e) => setSearch(e.target.value)}
                                            placeholder="No jurnal, deskripsi, referensi, PIC..."
                                            className={riltInputClass}
                                        />
                                    </div>
                                </>
                            )}

                            {tab === 'buku_besar' && (
                                <div className="md:col-span-6">
                                    <label className="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                                        Akun COA
                                    </label>
                                    <select
                                        value={akunId}
                                        onChange={(e) => setAkunId(Number(e.target.value))}
                                        className={riltInputClass}
                                    >
                                        {akuns.map((a) => (
                                            <option key={a.id} value={a.id}>
                                                {a.kode} - {a.nama} ({a.tipe.toUpperCase()})
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            )}

                            {tab === 'neraca_saldo' && <div className="md:col-span-6" />}

                            <div className="flex items-end md:col-span-2">
                                <Button
                                    type="button"
                                    onClick={() => applyFilters()}
                                    className="w-full"
                                >
                                    Terapkan Filter
                                </Button>
                            </div>
                        </div>
                    )}

                    {/* TAB 1: JURNAL UMUM */}
                    {tab === 'jurnal' && (
                        <div>
                            {jurnals.data.length === 0 ? (
                                <EmptyState
                                    title="Belum ada jurnal double-entry"
                                    description="Jurnal akan otomatis tercatat saat transaksi kasir, pelunasan piutang, atau payroll diproses."
                                />
                            ) : (
                                <div className="overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700">
                                    <table className="min-w-full divide-y divide-gray-200 text-sm dark:divide-slate-700">
                                        <thead className="bg-gray-50 dark:bg-slate-800/80">
                                            <tr>
                                                <th className="px-3 py-2 text-left font-semibold">No Jurnal</th>
                                                <th className="px-3 py-2 text-left font-semibold">Tanggal</th>
                                                <th className="px-3 py-2 text-left font-semibold">Deskripsi</th>
                                                <th className="px-3 py-2 text-right font-semibold">Debit</th>
                                                <th className="px-3 py-2 text-right font-semibold">Kredit</th>
                                                <th className="px-3 py-2 text-center font-semibold">Status</th>
                                                <th className="px-3 py-2 text-right font-semibold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-gray-100 dark:divide-slate-800">
                                            {jurnals.data.map((j) => (
                                                <React.Fragment key={j.id}>
                                                    <tr className="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                                                        <td className="whitespace-nowrap px-3 py-2 font-mono text-xs">
                                                            {j.no_jurnal}
                                                            {j.referensi_type && (
                                                                <div className="text-[11px] text-gray-500">
                                                                    {j.referensi_type}
                                                                </div>
                                                            )}
                                                        </td>
                                                        <td className="whitespace-nowrap px-3 py-2">{j.tanggal}</td>
                                                        <td className="px-3 py-2">
                                                            <div className="font-medium">{j.deskripsi}</div>
                                                            {j.pic && (
                                                                <div className="text-xs text-gray-500">
                                                                    PIC: {j.pic}
                                                                </div>
                                                            )}
                                                        </td>
                                                        <td className="whitespace-nowrap px-3 py-2 text-right font-mono">
                                                            {rp(j.total_debit)}
                                                        </td>
                                                        <td className="whitespace-nowrap px-3 py-2 text-right font-mono">
                                                            {rp(j.total_kredit)}
                                                        </td>
                                                        <td className="px-3 py-2 text-center">
                                                            <Badge
                                                                variant={
                                                                    j.status === 'POSTED' ? 'success' : 'warning'
                                                                }
                                                            >
                                                                {j.status}
                                                            </Badge>
                                                        </td>
                                                        <td className="whitespace-nowrap px-3 py-2 text-right">
                                                            <div className="flex justify-end gap-1">
                                                                <Button
                                                                    size="sm"
                                                                    variant="secondary"
                                                                    onClick={() =>
                                                                        setExpandedId(
                                                                            expandedId === j.id ? null : j.id,
                                                                        )
                                                                    }
                                                                >
                                                                    {expandedId === j.id ? 'Tutup' : 'Detail'}
                                                                </Button>
                                                                {j.status === 'POSTED' && (
                                                                    <Button
                                                                        size="sm"
                                                                        variant="danger"
                                                                        onClick={() => {
                                                                            setReverseTarget(j);
                                                                            reverseForm.reset();
                                                                        }}
                                                                    >
                                                                        Balik
                                                                    </Button>
                                                                )}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    {expandedId === j.id && (
                                                        <tr className="bg-slate-50 dark:bg-slate-900/60">
                                                            <td colSpan={7} className="px-6 py-3">
                                                                <table className="min-w-full text-xs">
                                                                    <thead>
                                                                        <tr className="text-gray-500">
                                                                            <th className="py-1 text-left">Akun</th>
                                                                            <th className="py-1 text-left">
                                                                                Keterangan
                                                                            </th>
                                                                            <th className="py-1 text-right">Debit</th>
                                                                            <th className="py-1 text-right">
                                                                                Kredit
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        {j.details.map((d) => (
                                                                            <tr key={d.id}>
                                                                                <td className="py-1 font-mono">
                                                                                    {d.akun_kode} - {d.akun_nama}
                                                                                </td>
                                                                                <td className="py-1 text-gray-600 dark:text-slate-300">
                                                                                    {d.keterangan || '-'}
                                                                                </td>
                                                                                <td className="py-1 text-right font-mono">
                                                                                    {d.debit > 0 ? rp(d.debit) : '-'}
                                                                                </td>
                                                                                <td className="py-1 text-right font-mono">
                                                                                    {d.kredit > 0
                                                                                        ? rp(d.kredit)
                                                                                        : '-'}
                                                                                </td>
                                                                            </tr>
                                                                        ))}
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    )}
                                                </React.Fragment>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}

                            <div className="mt-4">
                                <Pagination
                                    links={jurnals.links}
                                    from={jurnals.from}
                                    to={jurnals.to}
                                    total={jurnals.total}
                                />
                            </div>
                        </div>
                    )}

                    {/* TAB 2: BUKU BESAR */}
                    {tab === 'buku_besar' && (
                        <div className="space-y-4">
                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-4">
                                <div className="rounded-lg border border-gray-200 p-3 dark:border-slate-700">
                                    <div className="text-xs text-gray-500">Saldo Awal</div>
                                    <div className="mt-1 text-base font-semibold">
                                        {rp(bukuBesar.saldo_awal)}
                                    </div>
                                </div>
                                <div className="rounded-lg border border-gray-200 p-3 dark:border-slate-700">
                                    <div className="text-xs text-gray-500">Total Debit</div>
                                    <div className="mt-1 text-base font-semibold text-emerald-600">
                                        {rp(bukuBesar.total_debit)}
                                    </div>
                                </div>
                                <div className="rounded-lg border border-gray-200 p-3 dark:border-slate-700">
                                    <div className="text-xs text-gray-500">Total Kredit</div>
                                    <div className="mt-1 text-base font-semibold text-rose-600">
                                        {rp(bukuBesar.total_kredit)}
                                    </div>
                                </div>
                                <div className="rounded-lg border border-gray-200 p-3 dark:border-slate-700">
                                    <div className="text-xs text-gray-500">Saldo Akhir</div>
                                    <div className="mt-1 text-base font-semibold">
                                        {rp(bukuBesar.saldo_akhir)}
                                    </div>
                                </div>
                            </div>

                            {bukuBesar.rows.length === 0 ? (
                                <EmptyState
                                    title="Tidak ada mutasi pada periode ini"
                                    description="Pilih akun atau rentang tanggal lain untuk melihat buku besar."
                                />
                            ) : (
                                <div className="overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700">
                                    <table className="min-w-full divide-y divide-gray-200 text-sm dark:divide-slate-700">
                                        <thead className="bg-gray-50 dark:bg-slate-800/80">
                                            <tr>
                                                <th className="px-3 py-2 text-left font-semibold">Tanggal</th>
                                                <th className="px-3 py-2 text-left font-semibold">No Jurnal</th>
                                                <th className="px-3 py-2 text-left font-semibold">Keterangan</th>
                                                <th className="px-3 py-2 text-right font-semibold">Debit</th>
                                                <th className="px-3 py-2 text-right font-semibold">Kredit</th>
                                                <th className="px-3 py-2 text-right font-semibold">Saldo</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-gray-100 dark:divide-slate-800">
                                            {bukuBesar.rows.map((r, idx) => (
                                                <tr key={`${r.no_jurnal}-${idx}`}>
                                                    <td className="whitespace-nowrap px-3 py-2">{r.tanggal}</td>
                                                    <td className="whitespace-nowrap px-3 py-2 font-mono text-xs">
                                                        {r.no_jurnal}
                                                    </td>
                                                    <td className="px-3 py-2">{r.deskripsi}</td>
                                                    <td className="whitespace-nowrap px-3 py-2 text-right font-mono">
                                                        {r.debit > 0 ? rp(r.debit) : '-'}
                                                    </td>
                                                    <td className="whitespace-nowrap px-3 py-2 text-right font-mono">
                                                        {r.kredit > 0 ? rp(r.kredit) : '-'}
                                                    </td>
                                                    <td className="whitespace-nowrap px-3 py-2 text-right font-mono font-semibold">
                                                        {rp(r.saldo)}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </div>
                    )}

                    {/* TAB 3: NERACA SALDO */}
                    {tab === 'neraca_saldo' && (
                        <div className="space-y-4">
                            <div className="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3 dark:border-slate-700">
                                <div className="text-sm font-medium">
                                    Status Keseimbangan Neraca Saldo ({filters.tgl_awal} s.d.{' '}
                                    {filters.tgl_akhir})
                                </div>
                                <Badge variant={neracaSaldo.is_balanced ? 'success' : 'danger'}>
                                    {neracaSaldo.is_balanced ? 'SEIMBANG (BALANCE)' : 'TIDAK SEIMBANG'}
                                </Badge>
                            </div>

                            {neracaSaldo.rows.length === 0 ? (
                                <EmptyState
                                    title="Belum ada data neraca saldo"
                                    description="Tidak ada mutasi jurnal pada rentang tanggal yang dipilih."
                                />
                            ) : (
                                <div className="overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700">
                                    <table className="min-w-full divide-y divide-gray-200 text-sm dark:divide-slate-700">
                                        <thead className="bg-gray-50 dark:bg-slate-800/80">
                                            <tr>
                                                <th className="px-3 py-2 text-left font-semibold">Kode</th>
                                                <th className="px-3 py-2 text-left font-semibold">Nama Akun</th>
                                                <th className="px-3 py-2 text-left font-semibold">Tipe</th>
                                                <th className="px-3 py-2 text-right font-semibold">Debit</th>
                                                <th className="px-3 py-2 text-right font-semibold">Kredit</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-gray-100 dark:divide-slate-800">
                                            {neracaSaldo.rows.map((r) => (
                                                <tr key={r.akun_id}>
                                                    <td className="px-3 py-2 font-mono">{r.kode}</td>
                                                    <td className="px-3 py-2">{r.nama}</td>
                                                    <td className="px-3 py-2 uppercase text-xs text-gray-500">
                                                        {r.tipe}
                                                    </td>
                                                    <td className="px-3 py-2 text-right font-mono">
                                                        {r.debit > 0 ? rp(r.debit) : '-'}
                                                    </td>
                                                    <td className="px-3 py-2 text-right font-mono">
                                                        {r.kredit > 0 ? rp(r.kredit) : '-'}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                        <tfoot className="bg-gray-50 font-semibold dark:bg-slate-800/80">
                                            <tr>
                                                <td colSpan={3} className="px-3 py-2 text-right">
                                                    TOTAL
                                                </td>
                                                <td className="px-3 py-2 text-right font-mono">
                                                    {rp(neracaSaldo.total_debit)}
                                                </td>
                                                <td className="px-3 py-2 text-right font-mono">
                                                    {rp(neracaSaldo.total_kredit)}
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            )}
                        </div>
                    )}

                    {/* TAB 4: TUTUP BUKU PERIODE */}
                    {tab === 'tutup_buku' && (
                        <div className="overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700">
                            <table className="min-w-full divide-y divide-gray-200 text-sm dark:divide-slate-700">
                                <thead className="bg-gray-50 dark:bg-slate-800/80">
                                    <tr>
                                        <th className="px-3 py-2 text-left font-semibold">Periode</th>
                                        <th className="px-3 py-2 text-center font-semibold">Status</th>
                                        <th className="px-3 py-2 text-right font-semibold">Jumlah Jurnal</th>
                                        <th className="px-3 py-2 text-right font-semibold">Total Mutasi</th>
                                        <th className="px-3 py-2 text-left font-semibold">Ditutup Oleh</th>
                                        <th className="px-3 py-2 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100 dark:divide-slate-800">
                                    {periodes.map((p) => (
                                        <tr key={p.periode}>
                                            <td className="px-3 py-2 font-mono font-semibold">{p.periode}</td>
                                            <td className="px-3 py-2 text-center">
                                                <Badge variant={p.status === 'CLOSED' ? 'danger' : 'success'}>
                                                    {p.status}
                                                </Badge>
                                            </td>
                                            <td className="px-3 py-2 text-right">{p.jml_jurnal}</td>
                                            <td className="px-3 py-2 text-right font-mono">
                                                {rp(p.total_mutasi)}
                                            </td>
                                            <td className="px-3 py-2 text-xs text-gray-600 dark:text-slate-300">
                                                {p.closed_at ? (
                                                    <>
                                                        <div>{p.closed_by_name || '-'}</div>
                                                        <div className="text-gray-400">{p.closed_at}</div>
                                                        {p.catatan && (
                                                            <div className="italic">{p.catatan}</div>
                                                        )}
                                                    </>
                                                ) : (
                                                    '-'
                                                )}
                                            </td>
                                            <td className="px-3 py-2 text-right">
                                                {p.status === 'OPEN' ? (
                                                    <Button
                                                        size="sm"
                                                        variant="danger"
                                                        onClick={() => {
                                                            setCloseTarget(p);
                                                            closeForm.setData({
                                                                periode: p.periode,
                                                                catatan: '',
                                                            });
                                                        }}
                                                    >
                                                        Tutup Buku
                                                    </Button>
                                                ) : (
                                                    <span className="text-xs text-gray-400">Terkunci</span>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </PageCard>
            </div>

            {/* Modal Balik Jurnal */}
            <Modal
                open={reverseTarget !== null}
                onClose={() => setReverseTarget(null)}
                title={`Balik Jurnal ${reverseTarget?.no_jurnal ?? ''}`}
            >
                <form onSubmit={submitReverse} className="space-y-4">
                    <p className="text-sm text-gray-600 dark:text-slate-300">
                        Sistem akan membuat <strong>jurnal pembalik</strong> (swap debit ↔ kredit) dan
                        menandai jurnal asli sebagai <code>REVERSED</code>.
                    </p>
                    <FormField
                        label="Alasan Pembalik"
                        required
                        error={reverseForm.errors.alasan}
                    >
                        <textarea
                            rows={3}
                            required
                            value={reverseForm.data.alasan}
                            onChange={(e) => reverseForm.setData('alasan', e.target.value)}
                            className={riltInputClass}
                            placeholder="Contoh: Salah akun atau koreksi input..."
                        />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <Button
                            type="button"
                            variant="secondary"
                            onClick={() => setReverseTarget(null)}
                        >
                            Batal
                        </Button>
                        <Button type="submit" variant="danger" disabled={reverseForm.processing}>
                            {reverseForm.processing ? 'Memproses...' : 'Buat Jurnal Pembalik'}
                        </Button>
                    </div>
                </form>
            </Modal>

            {/* Modal Tutup Buku Periode */}
            <Modal
                open={closeTarget !== null}
                onClose={() => setCloseTarget(null)}
                title={`Tutup Buku Periode ${closeTarget?.periode ?? ''}`}
            >
                <form onSubmit={submitClosePeriode} className="space-y-4">
                    <p className="text-sm text-gray-600 dark:text-slate-300">
                        Setelah periode <strong>{closeTarget?.periode}</strong> ditutup buku, seluruh
                        transaksi, pembatalan, dan jurnal pada bulan tersebut tidak dapat diubah lagi.
                    </p>
                    <FormField label="Catatan Tutup Buku" error={closeForm.errors.catatan}>
                        <textarea
                            rows={3}
                            value={closeForm.data.catatan}
                            onChange={(e) => closeForm.setData('catatan', e.target.value)}
                            className={riltInputClass}
                            placeholder="Opsional: nomor berita acara / hasil rekonsiliasi..."
                        />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <Button
                            type="button"
                            variant="secondary"
                            onClick={() => setCloseTarget(null)}
                        >
                            Batal
                        </Button>
                        <Button type="submit" variant="danger" disabled={closeForm.processing}>
                            {closeForm.processing ? 'Mengunci...' : 'Konfirmasi Tutup Buku'}
                        </Button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
