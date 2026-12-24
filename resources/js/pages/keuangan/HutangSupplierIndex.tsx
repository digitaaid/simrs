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

interface PembayaranRow {
    id: number;
    no_bukti: string;
    tanggal_bayar: string;
    nominal: number;
    metode_bayar: string;
    no_referensi: string | null;
    pic: string | null;
}

interface HutangRow {
    id: number;
    no_hutang: string;
    supplier_id: number | null;
    nama_supplier: string;
    no_faktur: string | null;
    tanggal_faktur: string;
    tanggal_jatuh_tempo: string | null;
    overdue: boolean;
    total_hutang: number;
    total_dibayar: number;
    sisa_hutang: number;
    status: 'BELUM_LUNAS' | 'SEBAGIAN' | 'LUNAS' | 'BATAL';
    keterangan: string | null;
    pembayarans: PembayaranRow[];
}

interface SupplierOption {
    id: number;
    nama: string;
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
    hutangs: Paginated<HutangRow>;
    summary: {
        total_hutang_aktif: number;
        total_jatuh_tempo: number;
        total_dibayar_bulan_ini: number;
    };
    suppliers: SupplierOption[];
    filters: {
        status: string;
        search: string;
    };
}

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;
const today = () => new Date().toISOString().slice(0, 10);

export default function HutangSupplierIndex({
    tablesReady,
    hutangs,
    summary,
    suppliers,
    filters,
}: Props) {
    const [status, setStatus] = useState(filters.status);
    const [search, setSearch] = useState(filters.search);
    const [expandedId, setExpandedId] = useState<number | null>(null);

    const [showCreate, setShowCreate] = useState(false);
    const createForm = useForm({
        supplier_id: '' as string | number,
        nama_supplier: '',
        no_faktur: '',
        tanggal_faktur: today(),
        tanggal_jatuh_tempo: '',
        total_hutang: '',
        keterangan: '',
    });

    const [bayarTarget, setBayarTarget] = useState<HutangRow | null>(null);
    const bayarForm = useForm({
        tanggal_bayar: today(),
        nominal: '',
        metode_bayar: 'TRANSFER' as 'TRANSFER' | 'TUNAI' | 'GIRO',
        no_referensi: '',
        catatan: '',
    });

    const [batalTarget, setBatalTarget] = useState<HutangRow | null>(null);
    const batalForm = useForm({ alasan: '' });

    const applyFilter = () => {
        router.get(
            '/rilt/keuangan/hutang-supplier',
            { status, search },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const handleSelectSupplier = (val: string) => {
        const found = suppliers.find((s) => String(s.id) === val);
        createForm.setData({
            ...createForm.data,
            supplier_id: val ? Number(val) : '',
            nama_supplier: found ? found.nama : createForm.data.nama_supplier,
        });
    };

    const submitCreate = (e: React.FormEvent) => {
        e.preventDefault();
        createForm.post('/rilt/keuangan/hutang-supplier', {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Faktur hutang supplier berhasil dicatat.');
                setShowCreate(false);
                createForm.reset();
            },
            onError: () => showRiltToast('error', 'Periksa kembali data faktur hutang.'),
        });
    };

    const submitBayar = (e: React.FormEvent) => {
        e.preventDefault();
        if (!bayarTarget) return;
        bayarForm.post(`/rilt/keuangan/hutang-supplier/${bayarTarget.id}/bayar`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Pembayaran hutang berhasil diproses.');
                setBayarTarget(null);
                bayarForm.reset();
            },
            onError: () => showRiltToast('error', 'Gagal memproses pembayaran hutang.'),
        });
    };

    const submitBatal = (e: React.FormEvent) => {
        e.preventDefault();
        if (!batalTarget) return;
        batalForm.post(`/rilt/keuangan/hutang-supplier/${batalTarget.id}/batal`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Faktur hutang dibatalkan.');
                setBatalTarget(null);
                batalForm.reset();
            },
            onError: () => showRiltToast('error', 'Periksa alasan pembatalan.'),
        });
    };

    const badgeVariant = (s: HutangRow['status']) => {
        if (s === 'LUNAS') return 'success' as const;
        if (s === 'SEBAGIAN') return 'warning' as const;
        if (s === 'BATAL') return 'secondary' as const;
        return 'danger' as const;
    };

    return (
        <AppLayout title="Hutang Supplier">
            <Head title="Hutang Supplier" />

            <div className="space-y-4">
                {!tablesReady && (
                    <div className="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-700/60 dark:bg-amber-950/40 dark:text-amber-200">
                        <strong>Migrasi belum dijalankan.</strong> Jalankan{' '}
                        <code className="rounded bg-amber-100 px-1.5 py-0.5 font-mono text-xs dark:bg-amber-900/60">
                            php artisan migrate
                        </code>{' '}
                        untuk mengaktifkan tabel hutang supplier (`keuangan_hutang_suppliers` &amp;
                        `keuangan_hutang_pembayarans`).
                    </div>
                )}

                {/* Summary Cards */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div className="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                        <div className="text-xs font-medium text-gray-500">Total Hutang Aktif</div>
                        <div className="mt-1 text-xl font-bold text-gray-900 dark:text-white">
                            {rp(summary.total_hutang_aktif)}
                        </div>
                    </div>
                    <div className="rounded-lg border border-rose-200 bg-white p-4 shadow-sm dark:border-rose-900/60 dark:bg-slate-900">
                        <div className="text-xs font-medium text-rose-600">Jatuh Tempo (Overdue)</div>
                        <div className="mt-1 text-xl font-bold text-rose-600">
                            {rp(summary.total_jatuh_tempo)}
                        </div>
                    </div>
                    <div className="rounded-lg border border-emerald-200 bg-white p-4 shadow-sm dark:border-emerald-900/60 dark:bg-slate-900">
                        <div className="text-xs font-medium text-emerald-600">
                            Dibayar Bulan Ini
                        </div>
                        <div className="mt-1 text-xl font-bold text-emerald-600">
                            {rp(summary.total_dibayar_bulan_ini)}
                        </div>
                    </div>
                </div>

                <PageCard
                    title="Hutang Supplier & Pembayaran Distributor"
                    description="Pencatatan faktur pembelian obat/BMHP ke supplier, jadwal jatuh tempo, cicilan pembayaran, dan integrasi jurnal double-entry (2-101)."
                    actions={
                        <Button
                            onClick={() => setShowCreate(true)}
                            disabled={!tablesReady}
                        >
                            + Catat Faktur Hutang
                        </Button>
                    }
                >
                    {/* Filter */}
                    <div className="mb-4 grid grid-cols-1 gap-3 md:grid-cols-12">
                        <div className="md:col-span-3">
                            <select
                                value={status}
                                onChange={(e) => setStatus(e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">Semua Status</option>
                                <option value="BELUM_LUNAS">BELUM LUNAS</option>
                                <option value="SEBAGIAN">SEBAGIAN</option>
                                <option value="LUNAS">LUNAS</option>
                                <option value="BATAL">BATAL</option>
                            </select>
                        </div>
                        <div className="md:col-span-7">
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari no hutang, nama supplier, atau no faktur..."
                                className={riltInputClass}
                            />
                        </div>
                        <div className="md:col-span-2">
                            <Button type="button" onClick={applyFilter} className="w-full">
                                Cari
                            </Button>
                        </div>
                    </div>

                    {hutangs.data.length === 0 ? (
                        <EmptyState
                            title="Belum ada faktur hutang supplier"
                            description="Klik tombol '+ Catat Faktur Hutang' untuk mulai mencatat kewajiban ke distributor."
                        />
                    ) : (
                        <div className="overflow-x-auto rounded-lg border border-gray-200 dark:border-slate-700">
                            <table className="min-w-full divide-y divide-gray-200 text-sm dark:divide-slate-700">
                                <thead className="bg-gray-50 dark:bg-slate-800/80">
                                    <tr>
                                        <th className="px-3 py-2 text-left font-semibold">No Hutang / Faktur</th>
                                        <th className="px-3 py-2 text-left font-semibold">Supplier</th>
                                        <th className="px-3 py-2 text-left font-semibold">Jatuh Tempo</th>
                                        <th className="px-3 py-2 text-right font-semibold">Total</th>
                                        <th className="px-3 py-2 text-right font-semibold">Sisa</th>
                                        <th className="px-3 py-2 text-center font-semibold">Status</th>
                                        <th className="px-3 py-2 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100 dark:divide-slate-800">
                                    {hutangs.data.map((h) => (
                                        <React.Fragment key={h.id}>
                                            <tr className="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                                                <td className="px-3 py-2 font-mono text-xs">
                                                    <div className="font-semibold">{h.no_hutang}</div>
                                                    <div className="text-gray-500">
                                                        Faktur: {h.no_faktur || '-'}
                                                    </div>
                                                </td>
                                                <td className="px-3 py-2">
                                                    <div className="font-medium">{h.nama_supplier}</div>
                                                    <div className="text-xs text-gray-500">
                                                        Tgl: {h.tanggal_faktur}
                                                    </div>
                                                </td>
                                                <td className="px-3 py-2 text-xs">
                                                    <div>{h.tanggal_jatuh_tempo || '-'}</div>
                                                    {h.overdue && (
                                                        <span className="font-semibold text-rose-600">
                                                            Overdue
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="whitespace-nowrap px-3 py-2 text-right font-mono">
                                                    {rp(h.total_hutang)}
                                                </td>
                                                <td className="whitespace-nowrap px-3 py-2 text-right font-mono font-semibold">
                                                    {rp(h.sisa_hutang)}
                                                </td>
                                                <td className="px-3 py-2 text-center">
                                                    <Badge variant={badgeVariant(h.status)}>
                                                        {h.status.replace('_', ' ')}
                                                    </Badge>
                                                </td>
                                                <td className="whitespace-nowrap px-3 py-2 text-right">
                                                    <div className="flex justify-end gap-1">
                                                        {h.pembayarans.length > 0 && (
                                                            <Button
                                                                size="sm"
                                                                variant="secondary"
                                                                onClick={() =>
                                                                    setExpandedId(
                                                                        expandedId === h.id ? null : h.id,
                                                                    )
                                                                }
                                                            >
                                                                Riwayat
                                                            </Button>
                                                        )}
                                                        {(h.status === 'BELUM_LUNAS' ||
                                                            h.status === 'SEBAGIAN') && (
                                                            <Button
                                                                size="sm"
                                                                onClick={() => {
                                                                    setBayarTarget(h);
                                                                    bayarForm.setData({
                                                                        tanggal_bayar: today(),
                                                                        nominal: String(h.sisa_hutang),
                                                                        metode_bayar: 'TRANSFER',
                                                                        no_referensi: '',
                                                                        catatan: '',
                                                                    });
                                                                }}
                                                            >
                                                                Bayar
                                                            </Button>
                                                        )}
                                                        {h.status === 'BELUM_LUNAS' &&
                                                            h.total_dibayar <= 0 && (
                                                                <Button
                                                                    size="sm"
                                                                    variant="danger"
                                                                    onClick={() => {
                                                                        setBatalTarget(h);
                                                                        batalForm.reset();
                                                                    }}
                                                                >
                                                                    Batal
                                                                </Button>
                                                            )}
                                                    </div>
                                                </td>
                                            </tr>
                                            {expandedId === h.id && (
                                                <tr className="bg-slate-50 dark:bg-slate-900/60">
                                                    <td colSpan={7} className="px-6 py-3">
                                                        <div className="mb-1 text-xs font-semibold text-gray-500">
                                                            Riwayat Pembayaran ({h.no_hutang})
                                                        </div>
                                                        <table className="min-w-full text-xs">
                                                            <thead>
                                                                <tr className="text-gray-500">
                                                                    <th className="py-1 text-left">No Bukti</th>
                                                                    <th className="py-1 text-left">Tanggal</th>
                                                                    <th className="py-1 text-left">Metode</th>
                                                                    <th className="py-1 text-left">Ref</th>
                                                                    <th className="py-1 text-left">PIC</th>
                                                                    <th className="py-1 text-right">Nominal</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                {h.pembayarans.map((p) => (
                                                                    <tr key={p.id}>
                                                                        <td className="py-1 font-mono">
                                                                            {p.no_bukti}
                                                                        </td>
                                                                        <td className="py-1">{p.tanggal_bayar}</td>
                                                                        <td className="py-1">{p.metode_bayar}</td>
                                                                        <td className="py-1">
                                                                            {p.no_referensi || '-'}
                                                                        </td>
                                                                        <td className="py-1">{p.pic || '-'}</td>
                                                                        <td className="py-1 text-right font-mono">
                                                                            {rp(p.nominal)}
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
                            links={hutangs.links}
                            from={hutangs.from}
                            to={hutangs.to}
                            total={hutangs.total}
                        />
                    </div>
                </PageCard>
            </div>

            {/* Modal Tambah Faktur Hutang */}
            <Modal
                open={showCreate}
                onClose={() => setShowCreate(false)}
                title="Catat Faktur Hutang Supplier"
            >
                <form onSubmit={submitCreate} className="space-y-3">
                    {suppliers.length > 0 && (
                        <FormField label="Pilih dari Master Supplier (Opsional)">
                            <select
                                value={createForm.data.supplier_id}
                                onChange={(e) => handleSelectSupplier(e.target.value)}
                                className={riltInputClass}
                            >
                                <option value="">-- Input manual atau pilih supplier --</option>
                                {suppliers.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                    )}
                    <FormField
                        label="Nama Supplier / Distributor"
                        required
                        error={createForm.errors.nama_supplier}
                    >
                        <input
                            type="text"
                            required
                            value={createForm.data.nama_supplier}
                            onChange={(e) => createForm.setData('nama_supplier', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="No Faktur" error={createForm.errors.no_faktur}>
                            <input
                                type="text"
                                value={createForm.data.no_faktur}
                                onChange={(e) => createForm.setData('no_faktur', e.target.value)}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField
                            label="Total Hutang (Rp)"
                            required
                            error={createForm.errors.total_hutang}
                        >
                            <input
                                type="number"
                                min={1}
                                required
                                value={createForm.data.total_hutang}
                                onChange={(e) => createForm.setData('total_hutang', e.target.value)}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField
                            label="Tanggal Faktur"
                            required
                            error={createForm.errors.tanggal_faktur}
                        >
                            <input
                                type="date"
                                required
                                value={createForm.data.tanggal_faktur}
                                onChange={(e) => createForm.setData('tanggal_faktur', e.target.value)}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField
                            label="Tanggal Jatuh Tempo"
                            error={createForm.errors.tanggal_jatuh_tempo}
                        >
                            <input
                                type="date"
                                value={createForm.data.tanggal_jatuh_tempo}
                                onChange={(e) =>
                                    createForm.setData('tanggal_jatuh_tempo', e.target.value)
                                }
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>
                    <FormField label="Keterangan" error={createForm.errors.keterangan}>
                        <textarea
                            rows={2}
                            value={createForm.data.keterangan}
                            onChange={(e) => createForm.setData('keterangan', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <div className="flex justify-end gap-2 pt-2">
                        <Button type="button" variant="secondary" onClick={() => setShowCreate(false)}>
                            Batal
                        </Button>
                        <Button type="submit" disabled={createForm.processing}>
                            {createForm.processing ? 'Menyimpan...' : 'Simpan & Jurnal'}
                        </Button>
                    </div>
                </form>
            </Modal>

            {/* Modal Bayar Hutang */}
            <Modal
                open={bayarTarget !== null}
                onClose={() => setBayarTarget(null)}
                title={`Bayar Hutang ${bayarTarget?.no_hutang ?? ''}`}
            >
                <form onSubmit={submitBayar} className="space-y-3">
                    <div className="rounded bg-slate-50 p-3 text-sm dark:bg-slate-800">
                        <div>{bayarTarget?.nama_supplier}</div>
                        <div className="font-semibold">
                            Sisa hutang: {rp(bayarTarget?.sisa_hutang ?? 0)}
                        </div>
                    </div>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField
                            label="Tanggal Bayar"
                            required
                            error={bayarForm.errors.tanggal_bayar}
                        >
                            <input
                                type="date"
                                required
                                value={bayarForm.data.tanggal_bayar}
                                onChange={(e) => bayarForm.setData('tanggal_bayar', e.target.value)}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Metode" required error={bayarForm.errors.metode_bayar}>
                            <select
                                value={bayarForm.data.metode_bayar}
                                onChange={(e) =>
                                    bayarForm.setData(
                                        'metode_bayar',
                                        e.target.value as 'TRANSFER' | 'TUNAI' | 'GIRO',
                                    )
                                }
                                className={riltInputClass}
                            >
                                <option value="TRANSFER">Transfer Bank (1-102)</option>
                                <option value="TUNAI">Kas Tunai (1-101)</option>
                                <option value="GIRO">Giro (1-102)</option>
                            </select>
                        </FormField>
                    </div>
                    <FormField
                        label="Nominal Pembayaran (Rp)"
                        required
                        error={bayarForm.errors.nominal}
                    >
                        <input
                            type="number"
                            min={1}
                            max={bayarTarget?.sisa_hutang ?? undefined}
                            required
                            value={bayarForm.data.nominal}
                            onChange={(e) => bayarForm.setData('nominal', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="No Referensi / Bukti Transfer" error={bayarForm.errors.no_referensi}>
                        <input
                            type="text"
                            value={bayarForm.data.no_referensi}
                            onChange={(e) => bayarForm.setData('no_referensi', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="Catatan" error={bayarForm.errors.catatan}>
                        <textarea
                            rows={2}
                            value={bayarForm.data.catatan}
                            onChange={(e) => bayarForm.setData('catatan', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <div className="flex justify-end gap-2 pt-2">
                        <Button type="button" variant="secondary" onClick={() => setBayarTarget(null)}>
                            Batal
                        </Button>
                        <Button type="submit" disabled={bayarForm.processing}>
                            {bayarForm.processing ? 'Memproses...' : 'Bayar & Jurnal'}
                        </Button>
                    </div>
                </form>
            </Modal>

            {/* Modal Batal Faktur */}
            <Modal
                open={batalTarget !== null}
                onClose={() => setBatalTarget(null)}
                title={`Batalkan Faktur ${batalTarget?.no_hutang ?? ''}`}
            >
                <form onSubmit={submitBatal} className="space-y-3">
                    <FormField label="Alasan Pembatalan" required error={batalForm.errors.alasan}>
                        <textarea
                            rows={3}
                            required
                            value={batalForm.data.alasan}
                            onChange={(e) => batalForm.setData('alasan', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <div className="flex justify-end gap-2 pt-2">
                        <Button type="button" variant="secondary" onClick={() => setBatalTarget(null)}>
                            Kembali
                        </Button>
                        <Button type="submit" variant="danger" disabled={batalForm.processing}>
                            {batalForm.processing ? 'Membatalkan...' : 'Konfirmasi Batal'}
                        </Button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
