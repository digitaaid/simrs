import { Head, Link, router, useForm } from '@inertiajs/react';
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

interface ShiftSummary {
    jumlah_transaksi?: number;
    total_tagihan?: number;
    total_tunai?: number;
    total_non_tunai?: number;
    total_bpjs?: number;
    total_asuransi_piutang?: number;
    total_penerimaan?: number;
    saldo_sistem?: number;
}

interface ActiveShift {
    id: number;
    kode_shift: string;
    nama_kasir: string | null;
    waktu_buka: string | null;
    modal_awal: number;
    summary: ShiftSummary | null;
}

interface KunjunganRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string | null;
    jeniskunjungan: string;
    status_kunjungan: string;
    unit: string | null;
    dokter: string | null;
    jaminan: string | null;
    total_layanan: number;
    total_farmasi: number;
    verifikasi: boolean;
    kasir_pic: string | null;
}

interface ShiftPembayaran {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    sumber: string;
    kode_kunjungan: string | null;
    nama_pasien: string;
    metode_bayar: string;
    total_tagihan: number;
    jumlah_bayar: number;
}

interface ShiftRow {
    id: number;
    user_id: number | null;
    kode_shift: string;
    status: 'OPEN' | 'CLOSED';
    waktu_buka: string | null;
    waktu_tutup: string | null;
    modal_awal: number;
    saldo_aktual: number;
    saldo_sistem: number;
    selisih_kas: number;
    jumlah_transaksi: number;
    total_penerimaan: number;
    total_tagihan: number;
    total_tunai: number;
    total_non_tunai: number;
    total_bpjs: number;
    petugas: string | null;
    closed_by_name: string | null;
    laporan_id: number | null;
    kode_laporan: string | null;
    pembayarans: ShiftPembayaran[];
}

interface Paginated<T> {
    data: T[];
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinkItem[];
}

interface Props {
    tab: 'pelayanan' | 'laporan';
    currentUserId: number;
    activeShift: ActiveShift | null;
    kunjungans: Paginated<KunjunganRow>;
    kpi: { total: number; belum: number; sudah: number };
    shifts: Paginated<ShiftRow>;
    filters: {
        tanggal: string;
        unit: string;
        status: string;
        search: string;
    };
}

const rp = (n: number | undefined | null) =>
    `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

function layananBadge(jk: string): { label: string; variant: 'info' | 'warning' | 'success' } {
    if (jk === '5') return { label: 'IGD', variant: 'warning' };
    if (jk === '6') return { label: 'Ranap', variant: 'success' };
    return { label: 'Rajal', variant: 'info' };
}

export default function PelayananKasir({
    tab: initialTab,
    currentUserId,
    activeShift,
    kunjungans,
    kpi,
    shifts,
    filters,
}: Props) {
    const [tab, setTab] = useState<'pelayanan' | 'laporan'>(initialTab || 'pelayanan');
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [search, setSearch] = useState(filters.search);
    const [showOpen, setShowOpen] = useState(false);
    const [showClose, setShowClose] = useState(false);
    const [detailShift, setDetailShift] = useState<ShiftRow | null>(null);
    const firstRender = useRef(true);

    const openForm = useForm({ modal_awal: 0, catatan: '' });
    const closeForm = useForm({
        saldo_aktual: Number(activeShift?.summary?.saldo_sistem ?? 0),
        catatan: '',
    });

    const visit = (next: Partial<Props['filters']> & { tab?: 'pelayanan' | 'laporan' }) => {
        const merged = { ...filters, ...next };
        const nextTab = next.tab ?? tab;
        router.get(
            '/pelayanan-kasir',
            {
                tab: nextTab !== 'pelayanan' ? nextTab : undefined,
                tanggal: merged.tanggal,
                unit: merged.unit || undefined,
                status: merged.status || undefined,
                search: merged.search || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const switchTab = (nextTab: 'pelayanan' | 'laporan') => {
        setTab(nextTab);
        visit({ tab: nextTab });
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

    const hasFilters = Boolean(filters.unit || filters.status || filters.search);

    const resetFilter = () => {
        setSearch('');
        visit({ unit: '', status: '', search: '' });
    };

    const submitOpen = (e: React.FormEvent) => {
        e.preventDefault();
        openForm.post('/pelayanan-kasir/open', {
            preserveScroll: true,
            onSuccess: () => {
                setShowOpen(false);
                openForm.reset();
                showRiltToast('success', 'Shift kasir dibuka.');
            },
            onError: () => showRiltToast('error', 'Gagal membuka shift kasir.'),
        });
    };

    const submitClose = (e: React.FormEvent) => {
        e.preventDefault();
        closeForm.post('/pelayanan-kasir/close', {
            preserveScroll: true,
            onSuccess: () => {
                setShowClose(false);
                closeForm.reset();
                showRiltToast('success', 'Shift kasir ditutup.');
            },
            onError: () => showRiltToast('error', 'Gagal menutup shift kasir.'),
        });
    };

    const saldoSistem = Number(activeShift?.summary?.saldo_sistem ?? 0);

    return (
        <AppLayout
            title="Pelayanan Kasir"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keuangan' },
                { label: 'Pelayanan Kasir' },
            ]}
        >
            <Head title="Pelayanan Kasir" />

            <div className="space-y-4">
                {/* Active Shift Banner */}
                <div
                    className={`flex flex-col gap-3 rounded-xl border p-4 sm:flex-row sm:items-center sm:justify-between ${
                        activeShift
                            ? 'border-emerald-200 bg-emerald-50/70 dark:border-emerald-900/60 dark:bg-emerald-950/30'
                            : 'border-amber-200 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/30'
                    }`}
                >
                    {activeShift ? (
                        <div className="space-y-1 text-xs">
                            <div className="flex flex-wrap items-center gap-2">
                                <Badge variant="success">SHIFT OPEN</Badge>
                                <span className="font-mono font-semibold text-emerald-900 dark:text-emerald-100">
                                    {activeShift.kode_shift}
                                </span>
                                <span className="text-emerald-700 dark:text-emerald-300">
                                    Kasir: <strong>{activeShift.nama_kasir || '—'}</strong>
                                </span>
                                <span className="text-emerald-700/80 dark:text-emerald-300/80">
                                    Buka: {activeShift.waktu_buka || '—'}
                                </span>
                            </div>
                            <div className="flex flex-wrap gap-x-4 gap-y-1 text-emerald-800 dark:text-emerald-200">
                                <span>Modal Awal: <strong className="font-mono">{rp(activeShift.modal_awal)}</strong></span>
                                <span>Transaksi: <strong className="font-mono">{activeShift.summary?.jumlah_transaksi ?? 0}</strong></span>
                                <span>Penerimaan: <strong className="font-mono">{rp(activeShift.summary?.total_penerimaan)}</strong></span>
                                <span>Saldo Sistem: <strong className="font-mono">{rp(saldoSistem)}</strong></span>
                            </div>
                        </div>
                    ) : (
                        <div className="text-xs text-amber-900 dark:text-amber-100">
                            <div className="flex items-center gap-2">
                                <Badge variant="warning">SHIFT CLOSED</Badge>
                                <span className="font-semibold">Kasir belum dibuka</span>
                            </div>
                            <p className="mt-1 text-amber-800/80 dark:text-amber-200/80">
                                Lakukan <strong>Open Kasir</strong> terlebih dahulu sebelum memverifikasi pembayaran pasien.
                            </p>
                        </div>
                    )}

                    <div className="shrink-0">
                        {activeShift ? (
                            <Button
                                variant="danger"
                                onClick={() => {
                                    closeForm.setData({ saldo_aktual: saldoSistem, catatan: '' });
                                    setShowClose(true);
                                }}
                            >
                                Tutup Kasir
                            </Button>
                        ) : (
                            <Button variant="primary" onClick={() => setShowOpen(true)}>
                                Open Kasir
                            </Button>
                        )}
                    </div>
                </div>

                {/* 4 KPI Cards */}
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div className="rounded-xl border border-slate-200 bg-surface p-4 dark:border-slate-800">
                        <div className="text-xs text-slate-500">Total Kunjungan</div>
                        <div className="mt-1 text-xl font-bold text-slate-900 dark:text-slate-100">
                            {kpi.total}
                        </div>
                    </div>
                    <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <div className="text-xs text-amber-700 dark:text-amber-300">Belum Verifikasi</div>
                        <div className="mt-1 text-xl font-bold text-amber-900 dark:text-amber-100">
                            {kpi.belum}
                        </div>
                    </div>
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs text-emerald-700 dark:text-emerald-300">Sudah Verifikasi</div>
                        <div className="mt-1 text-xl font-bold text-emerald-900 dark:text-emerald-100">
                            {kpi.sudah}
                        </div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Saldo Kas Sistem</div>
                        <div className="mt-1 text-lg font-bold text-sky-900 dark:text-sky-100">
                            {rp(saldoSistem)}
                        </div>
                    </div>
                </div>

                <PageCard title="Pelayanan Kasir Terpadu" noPadding>
                    <div className="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                        <div className="flex flex-wrap gap-1.5">
                            <Button
                                size="sm"
                                variant={tab === 'pelayanan' ? 'primary' : 'secondary'}
                                onClick={() => switchTab('pelayanan')}
                            >
                                Antrean Pelayanan ({kunjungans.total})
                            </Button>
                            <Button
                                size="sm"
                                variant={tab === 'laporan' ? 'primary' : 'secondary'}
                                onClick={() => switchTab('laporan')}
                            >
                                Riwayat &amp; Laporan Shift ({shifts.total})
                            </Button>
                        </div>

                        {tab === 'pelayanan' && (
                            <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-5">
                                <input
                                    type="date"
                                    value={tanggal}
                                    onChange={(e) => {
                                        setTanggal(e.target.value);
                                        visit({ tanggal: e.target.value });
                                    }}
                                    className={riltInputClass}
                                />
                                <select
                                    value={filters.unit}
                                    onChange={(e) => visit({ unit: e.target.value })}
                                    className={riltInputClass}
                                >
                                    <option value="">Semua Layanan</option>
                                    <option value="rajal">Rawat Jalan</option>
                                    <option value="igd">IGD</option>
                                    <option value="ranap">Rawat Inap</option>
                                </select>
                                <select
                                    value={filters.status}
                                    onChange={(e) => visit({ status: e.target.value })}
                                    className={riltInputClass}
                                >
                                    <option value="">Semua Status Verifikasi</option>
                                    <option value="belum">Belum Verifikasi</option>
                                    <option value="sudah">Sudah Verifikasi</option>
                                </select>
                                <input
                                    type="search"
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    placeholder="Cari nama, RM, kode, SEP..."
                                    className={riltInputClass}
                                />
                                {hasFilters && (
                                    <Button variant="secondary" onClick={resetFilter}>
                                        Reset Filter
                                    </Button>
                                )}
                            </div>
                        )}
                    </div>

                    {tab === 'pelayanan' ? (
                        <>
                            {kunjungans.data.length === 0 ? (
                                <EmptyState
                                    title="Tidak ada kunjungan"
                                    description="Tidak ditemukan kunjungan pada tanggal atau filter yang dipilih."
                                />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Kode / Layanan</th>
                                                <th className="px-3.5 py-2.5">Pasien</th>
                                                <th className="px-3.5 py-2.5">Unit / Dokter</th>
                                                <th className="px-3.5 py-2.5">Jaminan</th>
                                                <th className="px-3.5 py-2.5 text-right">Layanan</th>
                                                <th className="px-3.5 py-2.5 text-right">Farmasi</th>
                                                <th className="px-3.5 py-2.5 text-right">Total</th>
                                                <th className="px-3.5 py-2.5">Status</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {kunjungans.data.map((k) => {
                                                const lb = layananBadge(k.jeniskunjungan);
                                                return (
                                                    <tr key={k.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                        <td className="px-3.5 py-2.5">
                                                            <div className="font-mono font-semibold">{k.kode}</div>
                                                            <div className="mt-0.5 flex items-center gap-1">
                                                                <Badge variant={lb.variant}>{lb.label}</Badge>
                                                                <span className="text-[10px] text-slate-400">
                                                                    {k.status_kunjungan === '2' ? 'Selesai' : 'Aktif'}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td className="px-3.5 py-2.5">
                                                            <div className="font-medium">{k.nama}</div>
                                                            <div className="font-mono text-[11px] text-slate-500">
                                                                RM: {k.norm}
                                                            </div>
                                                        </td>
                                                        <td className="px-3.5 py-2.5">
                                                            <div>{k.unit || '—'}</div>
                                                            <div className="text-[11px] text-slate-500">{k.dokter || '—'}</div>
                                                        </td>
                                                        <td className="px-3.5 py-2.5">{k.jaminan || '—'}</td>
                                                        <td className="px-3.5 py-2.5 text-right font-mono">{rp(k.total_layanan)}</td>
                                                        <td className="px-3.5 py-2.5 text-right font-mono">{rp(k.total_farmasi)}</td>
                                                        <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                            {rp(k.total_layanan + k.total_farmasi)}
                                                        </td>
                                                        <td className="px-3.5 py-2.5">
                                                            {k.verifikasi ? (
                                                                <div>
                                                                    <Badge variant="success">Verified</Badge>
                                                                    {k.kasir_pic && (
                                                                        <div className="mt-0.5 text-[10px] text-slate-500">
                                                                            {k.kasir_pic}
                                                                        </div>
                                                                    )}
                                                                </div>
                                                            ) : (
                                                                <Badge variant="warning">Belum</Badge>
                                                            )}
                                                        </td>
                                                        <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                                            <div className="inline-flex gap-1">
                                                                <a
                                                                    href={`/kasir/print_notarajalf/${encodeURIComponent(k.kode)}`}
                                                                    target="_blank"
                                                                    rel="noreferrer"
                                                                    className="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2 py-0.5 text-[11px] font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800"
                                                                >
                                                                    Nota
                                                                </a>
                                                                <Link
                                                                    href={`/pelayanan-kasir/proses/${encodeURIComponent(k.kode)}?tanggal=${encodeURIComponent(filters.tanggal)}`}
                                                                    className="inline-flex min-h-7 items-center rounded-lg bg-brand px-2.5 py-0.5 text-[11px] font-medium text-white hover:bg-brand-hover"
                                                                >
                                                                    Proses
                                                                </Link>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                            <Pagination
                                links={kunjungans.links}
                                from={kunjungans.from}
                                to={kunjungans.to}
                                total={kunjungans.total}
                                onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                            />
                        </>
                    ) : (
                        <>
                            {shifts.data.length === 0 ? (
                                <EmptyState title="Belum ada riwayat shift" description="Riwayat buka/tutup kasir akan tampil di sini." />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Kode Shift</th>
                                                <th className="px-3.5 py-2.5">Petugas</th>
                                                <th className="px-3.5 py-2.5">Waktu Buka / Tutup</th>
                                                <th className="px-3.5 py-2.5 text-center">Trx</th>
                                                <th className="px-3.5 py-2.5 text-right">Penerimaan</th>
                                                <th className="px-3.5 py-2.5 text-right">Selisih Kas</th>
                                                <th className="px-3.5 py-2.5">Status</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {shifts.data.map((s) => (
                                                <tr key={s.id}>
                                                    <td className="px-3.5 py-2.5 font-mono font-semibold">
                                                        <div>{s.kode_shift}</div>
                                                        {s.kode_laporan && (
                                                            <div className="text-[10px] text-slate-500">{s.kode_laporan}</div>
                                                        )}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">{s.petugas || '—'}</td>
                                                    <td className="px-3.5 py-2.5 text-[11px]">
                                                        <div>{s.waktu_buka || '—'}</div>
                                                        <div className="text-slate-500">{s.waktu_tutup || 'Masih terbuka'}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-center font-mono">{s.jumlah_transaksi}</td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                        {rp(s.total_penerimaan)}
                                                    </td>
                                                    <td
                                                        className={`px-3.5 py-2.5 text-right font-mono ${
                                                            s.selisih_kas !== 0 ? 'font-semibold text-rose-600' : 'text-slate-500'
                                                        }`}
                                                    >
                                                        {rp(s.selisih_kas)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge variant={s.status === 'OPEN' ? 'success' : 'neutral'}>
                                                            {s.status}
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right whitespace-nowrap">
                                                        <div className="inline-flex gap-1">
                                                            <Button size="sm" variant="secondary" onClick={() => setDetailShift(s)}>
                                                                Detail
                                                            </Button>
                                                            {s.status === 'OPEN' && s.user_id === currentUserId && (
                                                                <Button
                                                                    size="sm"
                                                                    variant="danger"
                                                                    onClick={() => {
                                                                        closeForm.setData({ saldo_aktual: s.saldo_sistem, catatan: '' });
                                                                        setShowClose(true);
                                                                    }}
                                                                >
                                                                    Tutup
                                                                </Button>
                                                            )}
                                                            {s.laporan_id && (
                                                                <a
                                                                    href={`/pelayanan-kasir/laporan/print/${s.laporan_id}`}
                                                                    target="_blank"
                                                                    rel="noreferrer"
                                                                    className="inline-flex min-h-7 items-center rounded-lg border border-slate-200 px-2 py-0.5 text-[11px] font-medium hover:bg-slate-100 dark:border-slate-700"
                                                                >
                                                                    Cetak
                                                                </a>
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
                                links={shifts.links}
                                from={shifts.from}
                                to={shifts.to}
                                total={shifts.total}
                                onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                            />
                        </>
                    )}
                </PageCard>
            </div>

            {/* Modal Open Shift */}
            <Modal
                open={showOpen}
                onClose={() => !openForm.processing && setShowOpen(false)}
                title="Open Kasir (Buka Shift)"
                size="sm"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowOpen(false)} disabled={openForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-open-kasir" variant="primary" loading={openForm.processing}>
                            Buka Shift
                        </Button>
                    </>
                }
            >
                <form id="form-open-kasir" onSubmit={submitOpen} className="space-y-3">
                    <FormField label="Modal Awal (Rp) *" error={openForm.errors.modal_awal}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={openForm.data.modal_awal}
                            onChange={(e) => openForm.setData('modal_awal', Number(e.target.value))}
                            required
                        />
                    </FormField>
                    <FormField label="Catatan" error={openForm.errors.catatan}>
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={openForm.data.catatan}
                            onChange={(e) => openForm.setData('catatan', e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Close Shift */}
            <Modal
                open={showClose}
                onClose={() => !closeForm.processing && setShowClose(false)}
                title="Tutup Shift Kasir"
                size="md"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowClose(false)} disabled={closeForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-close-kasir" variant="danger" loading={closeForm.processing}>
                            Tutup Shift &amp; Buat Laporan
                        </Button>
                    </>
                }
            >
                <form id="form-close-kasir" onSubmit={submitClose} className="space-y-3">
                    {activeShift?.summary && (
                        <div className="grid grid-cols-2 gap-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3 text-xs dark:border-slate-800 dark:bg-slate-800/40">
                            <div>Modal Awal: <strong className="font-mono">{rp(activeShift.modal_awal)}</strong></div>
                            <div>Jml Transaksi: <strong className="font-mono">{activeShift.summary.jumlah_transaksi ?? 0}</strong></div>
                            <div>Total Tunai: <strong className="font-mono">{rp(activeShift.summary.total_tunai)}</strong></div>
                            <div>Non-Tunai: <strong className="font-mono">{rp(activeShift.summary.total_non_tunai)}</strong></div>
                            <div>BPJS / Piutang: <strong className="font-mono">{rp(activeShift.summary.total_bpjs)}</strong></div>
                            <div>Saldo Sistem: <strong className="font-mono text-sky-700 dark:text-sky-300">{rp(saldoSistem)}</strong></div>
                        </div>
                    )}
                    <FormField label="Saldo Aktual Fisik (Rp) *" error={closeForm.errors.saldo_aktual}>
                        <input
                            type="number"
                            min={0}
                            className={`${riltInputClass} font-mono`}
                            value={closeForm.data.saldo_aktual}
                            onChange={(e) => closeForm.setData('saldo_aktual', Number(e.target.value))}
                            required
                        />
                    </FormField>
                    <div className="text-xs text-slate-500">
                        Estimasi Selisih Kas:{' '}
                        <strong className="font-mono">
                            {rp(Number(closeForm.data.saldo_aktual) - saldoSistem)}
                        </strong>
                    </div>
                    <FormField label="Catatan" error={closeForm.errors.catatan}>
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={closeForm.data.catatan}
                            onChange={(e) => closeForm.setData('catatan', e.target.value)}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Detail Shift */}
            <Modal
                open={Boolean(detailShift)}
                onClose={() => setDetailShift(null)}
                title={detailShift ? `Detail Laporan Shift: ${detailShift.kode_shift}` : 'Detail Shift'}
                size="lg"
                footer={
                    <>
                        {detailShift?.laporan_id && (
                            <a
                                href={`/pelayanan-kasir/laporan/print/${detailShift.laporan_id}`}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex min-h-8 items-center rounded-lg bg-brand px-3 py-1 text-xs font-medium text-white hover:bg-brand-hover"
                            >
                                Cetak Laporan PDF
                            </a>
                        )}
                        <Button variant="secondary" onClick={() => setDetailShift(null)}>
                            Tutup
                        </Button>
                    </>
                }
            >
                {detailShift && (
                    <div className="space-y-4">
                        <div className="grid grid-cols-2 gap-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3 text-xs sm:grid-cols-3 dark:border-slate-800 dark:bg-slate-800/40">
                            <div>Petugas: <strong>{detailShift.petugas || '—'}</strong></div>
                            <div>Modal Awal: <strong className="font-mono">{rp(detailShift.modal_awal)}</strong></div>
                            <div>Saldo Sistem: <strong className="font-mono">{rp(detailShift.saldo_sistem)}</strong></div>
                            <div>Saldo Aktual: <strong className="font-mono">{rp(detailShift.saldo_aktual)}</strong></div>
                            <div>Total Penerimaan: <strong className="font-mono">{rp(detailShift.total_penerimaan)}</strong></div>
                            <div>Selisih Kas: <strong className="font-mono">{rp(detailShift.selisih_kas)}</strong></div>
                        </div>

                        <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3 py-2">Kwitansi</th>
                                        <th className="px-3 py-2">Pasien</th>
                                        <th className="px-3 py-2">Metode</th>
                                        <th className="px-3 py-2 text-right">Tagihan</th>
                                        <th className="px-3 py-2 text-right">Dibayar</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {detailShift.pembayarans.length === 0 ? (
                                        <tr>
                                            <td colSpan={5} className="p-4 text-center text-slate-500">
                                                Belum ada transaksi pada shift ini.
                                            </td>
                                        </tr>
                                    ) : (
                                        detailShift.pembayarans.map((p) => (
                                            <tr key={p.id}>
                                                <td className="px-3 py-2 font-mono">{p.no_kwitansi}</td>
                                                <td className="px-3 py-2">{p.nama_pasien}</td>
                                                <td className="px-3 py-2">{p.metode_bayar}</td>
                                                <td className="px-3 py-2 text-right font-mono">{rp(p.total_tagihan)}</td>
                                                <td className="px-3 py-2 text-right font-mono font-semibold">{rp(p.jumlah_bayar)}</td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
