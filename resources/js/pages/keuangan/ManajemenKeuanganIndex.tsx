import { Head, router, useForm } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    Badge,
    Button,
    ConfirmDialog,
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

interface TxRow {
    id: number;
    no_bukti: string;
    tanggal: string;
    jenis: 'PEMASUKAN' | 'PENGELUARAN' | 'JURNAL';
    akun_id: number;
    akun_lawan_id: number | null;
    akun_nama: string;
    akun_lawan_nama: string | null;
    kategori: string | null;
    deskripsi: string;
    pihak_terkait: string | null;
    metode_bayar: string;
    referensi_type: string | null;
    nominal: number;
    status: string;
}

interface PiutangRow {
    id: number;
    no_kwitansi: string;
    tanggal_bayar: string | null;
    umur_hari: number;
    kode_kunjungan: string | null;
    norm: string | null;
    nama_pasien: string;
    nama_jaminan: string | null;
    no_referensi: string | null;
    metode_bayar: string;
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

interface Paginated<T> {
    data: T[];
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinkItem[];
}

interface Props {
    tab: 'jurnal' | 'piutang' | 'coa';
    transaksis: Paginated<TxRow>;
    piutangs: Paginated<PiutangRow>;
    akuns: AkunRow[];
    metodeOptions: Record<string, string>;
    summary: {
        total_masuk: number;
        total_keluar: number;
        saldo_periode: number;
    };
    tipeOptions: Record<string, string>;
    filters: {
        tgl_awal: string;
        tgl_akhir: string;
        jenis: string;
        search: string;
    };
}

const rp = (n: number) => `Rp ${Math.round(Number(n ?? 0)).toLocaleString('id-ID')}`;

export default function ManajemenKeuanganIndex({
    tab: initialTab,
    transaksis,
    piutangs,
    akuns,
    metodeOptions,
    summary,
    tipeOptions,
    filters,
}: Props) {
    const [tab, setTab] = useState<'jurnal' | 'piutang' | 'coa'>(initialTab || 'jurnal');
    const [search, setSearch] = useState(filters.search);
    const [showTxModal, setShowTxModal] = useState(false);
    const [showCoaModal, setShowCoaModal] = useState(false);
    const [pelunasanTarget, setPelunasanTarget] = useState<PiutangRow | null>(null);
    const [batalTarget, setBatalTarget] = useState<TxRow | null>(null);
    const [batalBusy, setBatalBusy] = useState(false);
    const firstRender = useRef(true);

    const txForm = useForm({
        id: null as number | null,
        tanggal: filters.tgl_akhir,
        jenis: 'PENGELUARAN' as 'PEMASUKAN' | 'PENGELUARAN' | 'JURNAL',
        akun_id: akuns[0]?.id ?? 0,
        akun_lawan_id: '' as string | number,
        kategori: '',
        deskripsi: '',
        pihak_terkait: '',
        metode_bayar: 'TUNAI',
        nominal: 0,
    });

    const coaForm = useForm({
        id: null as number | null,
        kode: '',
        nama: '',
        tipe: 'beban',
        kategori: '',
        saldo_awal: 0,
        keterangan: '',
    });

    const pelunasanForm = useForm({
        nominal: 0,
        metode: 'TRANSFER',
        referensi: '',
        catatan: '',
    });

    const visit = (next: Partial<Props['filters']> & { tab?: 'jurnal' | 'piutang' | 'coa' }) => {
        const merged = { ...filters, ...next };
        const nextTab = next.tab ?? tab;
        router.get(
            '/rilt/keuangan/manajemen',
            {
                tab: nextTab !== 'jurnal' ? nextTab : undefined,
                tgl_awal: merged.tgl_awal,
                tgl_akhir: merged.tgl_akhir,
                jenis: merged.jenis || undefined,
                search: merged.search || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const switchTab = (nextTab: 'jurnal' | 'piutang' | 'coa') => {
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

    const openNewTx = (jenis: 'PEMASUKAN' | 'PENGELUARAN' | 'JURNAL') => {
        txForm.clearErrors();
        txForm.setData({
            id: null,
            tanggal: filters.tgl_akhir,
            jenis,
            akun_id: akuns[0]?.id ?? 0,
            akun_lawan_id: '',
            kategori: '',
            deskripsi: '',
            pihak_terkait: '',
            metode_bayar: 'TUNAI',
            nominal: 0,
        });
        setShowTxModal(true);
    };

    const submitTx = (e: React.FormEvent) => {
        e.preventDefault();
        txForm.post('/rilt/keuangan/manajemen/tx', {
            preserveScroll: true,
            onSuccess: () => {
                setShowTxModal(false);
                showRiltToast('success', 'Transaksi jurnal tersimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data transaksi.'),
        });
    };

    const openNewCoa = () => {
        coaForm.clearErrors();
        coaForm.setData({
            id: null,
            kode: '',
            nama: '',
            tipe: 'beban',
            kategori: '',
            saldo_awal: 0,
            keterangan: '',
        });
        setShowCoaModal(true);
    };

    const openEditCoa = (a: AkunRow) => {
        coaForm.clearErrors();
        coaForm.setData({
            id: a.id,
            kode: a.kode,
            nama: a.nama,
            tipe: a.tipe,
            kategori: a.kategori ?? '',
            saldo_awal: a.saldo_awal,
            keterangan: a.keterangan ?? '',
        });
        setShowCoaModal(true);
    };

    const submitCoa = (e: React.FormEvent) => {
        e.preventDefault();
        coaForm.post('/rilt/keuangan/manajemen/coa', {
            preserveScroll: true,
            onSuccess: () => {
                setShowCoaModal(false);
                showRiltToast('success', 'Akun COA tersimpan.');
            },
            onError: () => showRiltToast('error', 'Periksa kembali data akun COA.'),
        });
    };

    const openPelunasan = (p: PiutangRow) => {
        pelunasanForm.clearErrors();
        pelunasanForm.setData({
            nominal: p.sisa_piutang,
            metode: 'TRANSFER',
            referensi: '',
            catatan: '',
        });
        setPelunasanTarget(p);
    };

    const submitPelunasan = (e: React.FormEvent) => {
        e.preventDefault();
        if (!pelunasanTarget) return;
        pelunasanForm.post(`/rilt/keuangan/transaksi-kasir/${pelunasanTarget.id}/pelunasan`, {
            preserveScroll: true,
            onSuccess: () => {
                setPelunasanTarget(null);
                showRiltToast('success', 'Pelunasan piutang berhasil dicatat.');
            },
            onError: () => showRiltToast('error', 'Gagal mencatat pelunasan piutang.'),
        });
    };

    const confirmBatalTx = () => {
        if (!batalTarget) return;
        setBatalBusy(true);
        router.post(
            `/rilt/keuangan/manajemen/tx/${batalTarget.id}/batal`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => {
                    showRiltToast('success', `Transaksi ${batalTarget.no_bukti} dibatalkan.`);
                    setBatalTarget(null);
                },
                onError: () => showRiltToast('error', 'Gagal membatalkan transaksi.'),
                onFinish: () => setBatalBusy(false),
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
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs text-emerald-700 dark:text-emerald-300">Pemasukan Periode</div>
                        <div className="mt-1 text-lg font-bold text-emerald-900 dark:text-emerald-100">
                            {rp(summary.total_masuk)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                        <div className="text-xs text-rose-700 dark:text-rose-300">Pengeluaran Periode</div>
                        <div className="mt-1 text-lg font-bold text-rose-900 dark:text-rose-100">
                            {rp(summary.total_keluar)}
                        </div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Saldo Periode</div>
                        <div className="mt-1 text-lg font-bold text-sky-900 dark:text-sky-100">
                            {rp(summary.saldo_periode)}
                        </div>
                    </div>
                </div>

                <PageCard
                    title="Manajemen Keuangan"
                    noPadding
                    actions={
                        <div className="flex flex-wrap gap-1.5">
                            <Button size="sm" variant="primary" onClick={() => openNewTx('PEMASUKAN')}>
                                + Kas Masuk
                            </Button>
                            <Button size="sm" variant="danger" onClick={() => openNewTx('PENGELUARAN')}>
                                + Kas Keluar
                            </Button>
                            <Button size="sm" variant="secondary" onClick={openNewCoa}>
                                + Tambah COA
                            </Button>
                        </div>
                    }
                >
                    <div className="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                        <div className="flex flex-wrap items-center gap-1.5">
                            <Button
                                size="sm"
                                variant={tab === 'jurnal' ? 'primary' : 'secondary'}
                                onClick={() => switchTab('jurnal')}
                            >
                                Jurnal Transaksi ({transaksis.total})
                            </Button>
                            <Button
                                size="sm"
                                variant={tab === 'piutang' ? 'primary' : 'secondary'}
                                onClick={() => switchTab('piutang')}
                            >
                                Piutang Aktif ({piutangs.total})
                            </Button>
                            <Button
                                size="sm"
                                variant={tab === 'coa' ? 'primary' : 'secondary'}
                                onClick={() => switchTab('coa')}
                            >
                                Bagan Akun / COA ({akuns.length})
                            </Button>
                        </div>

                        {tab !== 'coa' && (
                            <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                                <input
                                    type="search"
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    placeholder={
                                        tab === 'jurnal'
                                            ? 'Cari no bukti, deskripsi, pihak terkait...'
                                            : 'Cari pasien, RM, kwitansi, jaminan...'
                                    }
                                    className={riltInputClass}
                                />
                                {tab === 'jurnal' && (
                                    <>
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
                                            value={filters.jenis}
                                            onChange={(e) => visit({ jenis: e.target.value })}
                                            className={riltInputClass}
                                        >
                                            <option value="">Semua Jenis</option>
                                            <option value="PEMASUKAN">PEMASUKAN</option>
                                            <option value="PENGELUARAN">PENGELUARAN</option>
                                            <option value="JURNAL">JURNAL</option>
                                        </select>
                                    </>
                                )}
                            </div>
                        )}
                    </div>

                    {tab === 'jurnal' && (
                        <>
                            {transaksis.data.length === 0 ? (
                                <EmptyState title="Belum ada transaksi jurnal" description="Catat kas masuk atau kas keluar baru pada periode ini." />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Bukti / Tanggal</th>
                                                <th className="px-3.5 py-2.5">Jenis</th>
                                                <th className="px-3.5 py-2.5">Akun &amp; Akun Lawan</th>
                                                <th className="px-3.5 py-2.5">Deskripsi / Pihak</th>
                                                <th className="px-3.5 py-2.5">Metode</th>
                                                <th className="px-3.5 py-2.5 text-right">Nominal</th>
                                                <th className="px-3.5 py-2.5">Status</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {transaksis.data.map((t) => (
                                                <tr key={t.id}>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-mono font-semibold">{t.no_bukti}</div>
                                                        <div className="text-[11px] text-slate-500">{t.tanggal}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge variant={t.jenis === 'PEMASUKAN' ? 'success' : t.jenis === 'PENGELUARAN' ? 'danger' : 'info'}>
                                                            {t.jenis}
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-medium">{t.akun_nama}</div>
                                                        {t.akun_lawan_nama && (
                                                            <div className="text-[11px] text-slate-500">
                                                                Lawan: {t.akun_lawan_nama}
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div>{t.deskripsi}</div>
                                                        {t.pihak_terkait && (
                                                            <div className="text-[11px] text-slate-500">{t.pihak_terkait}</div>
                                                        )}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">{t.metode_bayar}</td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                        {rp(t.nominal)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge variant={t.status === 'POSTED' ? 'success' : 'neutral'}>
                                                            {t.status}
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right">
                                                        {t.status !== 'BATAL' && !t.referensi_type ? (
                                                            <Button
                                                                size="sm"
                                                                variant="ghost"
                                                                onClick={() => setBatalTarget(t)}
                                                                className="text-rose-600 hover:bg-rose-50"
                                                            >
                                                                Batal
                                                            </Button>
                                                        ) : (
                                                            <span className="text-[11px] text-slate-400">
                                                                {t.referensi_type ? 'Otomatis' : '—'}
                                                            </span>
                                                        )}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                            <Pagination
                                links={transaksis.links}
                                from={transaksis.from}
                                to={transaksis.to}
                                total={transaksis.total}
                                onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                            />
                        </>
                    )}

                    {tab === 'piutang' && (
                        <>
                            {piutangs.data.length === 0 ? (
                                <EmptyState title="Tidak ada piutang aktif" description="Seluruh tagihan sudah lunas." />
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                            <tr>
                                                <th className="px-3.5 py-2.5">Kwitansi / Tgl</th>
                                                <th className="px-3.5 py-2.5 text-center">Umur</th>
                                                <th className="px-3.5 py-2.5">Pasien / Kunjungan</th>
                                                <th className="px-3.5 py-2.5">Jaminan / Metode</th>
                                                <th className="px-3.5 py-2.5 text-right">Sisa Piutang</th>
                                                <th className="px-3.5 py-2.5">Status</th>
                                                <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {piutangs.data.map((p) => (
                                                <tr key={p.id}>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-mono font-semibold">{p.no_kwitansi}</div>
                                                        <div className="text-[11px] text-slate-500">{p.tanggal_bayar || '—'}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-center">
                                                        <Badge variant={p.umur_hari > 60 ? 'danger' : p.umur_hari > 30 ? 'warning' : 'success'}>
                                                            {p.umur_hari} hr
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div className="font-medium">{p.nama_pasien}</div>
                                                        <div className="font-mono text-[11px] text-slate-500">
                                                            RM: {p.norm || '—'} &bull; {p.kode_kunjungan || '—'}
                                                        </div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <div>{p.nama_jaminan || 'Umum'}</div>
                                                        <div className="text-[11px] text-slate-500">{p.metode_bayar}</div>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right font-mono font-semibold">
                                                        {rp(p.sisa_piutang)}
                                                    </td>
                                                    <td className="px-3.5 py-2.5">
                                                        <Badge variant={p.status === 'SEBAGIAN' ? 'warning' : 'danger'}>
                                                            {p.status}
                                                        </Badge>
                                                    </td>
                                                    <td className="px-3.5 py-2.5 text-right">
                                                        <Button size="sm" variant="primary" onClick={() => openPelunasan(p)}>
                                                            Lunasi
                                                        </Button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                            <Pagination
                                links={piutangs.links}
                                from={piutangs.from}
                                to={piutangs.to}
                                total={piutangs.total}
                                onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                            />
                        </>
                    )}

                    {tab === 'coa' && (
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th className="px-3.5 py-2.5">Kode</th>
                                        <th className="px-3.5 py-2.5">Nama Akun</th>
                                        <th className="px-3.5 py-2.5">Tipe</th>
                                        <th className="px-3.5 py-2.5">Kategori</th>
                                        <th className="px-3.5 py-2.5 text-right">Saldo Awal</th>
                                        <th className="px-3.5 py-2.5">Keterangan</th>
                                        <th className="px-3.5 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {akuns.map((a) => (
                                        <tr key={a.id}>
                                            <td className="px-3.5 py-2.5 font-mono font-semibold">{a.kode}</td>
                                            <td className="px-3.5 py-2.5 font-medium">{a.nama}</td>
                                            <td className="px-3.5 py-2.5">
                                                <Badge variant="neutral">{tipeOptions[a.tipe] ?? a.tipe}</Badge>
                                            </td>
                                            <td className="px-3.5 py-2.5 text-slate-500">{a.kategori || '—'}</td>
                                            <td className="px-3.5 py-2.5 text-right font-mono">{rp(a.saldo_awal)}</td>
                                            <td className="px-3.5 py-2.5 text-slate-500">{a.keterangan || '—'}</td>
                                            <td className="px-3.5 py-2.5 text-right">
                                                <Button size="sm" variant="secondary" onClick={() => openEditCoa(a)}>
                                                    Edit
                                                </Button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </PageCard>
            </div>

            {/* Modal Jurnal */}
            <Modal
                open={showTxModal}
                onClose={() => !txForm.processing && setShowTxModal(false)}
                title={`Catat Transaksi ${txForm.data.jenis}`}
                size="md"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowTxModal(false)} disabled={txForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-jurnal" variant="primary" loading={txForm.processing}>
                            Simpan Transaksi
                        </Button>
                    </>
                }
            >
                <form id="form-jurnal" onSubmit={submitTx} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Tanggal *" error={txForm.errors.tanggal}>
                            <input
                                type="date"
                                className={riltInputClass}
                                value={txForm.data.tanggal}
                                onChange={(e) => txForm.setData('tanggal', e.target.value)}
                                required
                            />
                        </FormField>
                        <FormField label="Jenis *" error={txForm.errors.jenis}>
                            <select
                                className={riltInputClass}
                                value={txForm.data.jenis}
                                onChange={(e) => txForm.setData('jenis', e.target.value as TxRow['jenis'])}
                            >
                                <option value="PEMASUKAN">PEMASUKAN</option>
                                <option value="PENGELUARAN">PENGELUARAN</option>
                                <option value="JURNAL">JURNAL</option>
                            </select>
                        </FormField>
                    </div>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Akun Utama *" error={txForm.errors.akun_id}>
                            <select
                                className={riltInputClass}
                                value={txForm.data.akun_id}
                                onChange={(e) => txForm.setData('akun_id', Number(e.target.value))}
                                required
                            >
                                {akuns.map((a) => (
                                    <option key={a.id} value={a.id}>
                                        {a.kode} - {a.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Akun Lawan" error={txForm.errors.akun_lawan_id}>
                            <select
                                className={riltInputClass}
                                value={txForm.data.akun_lawan_id}
                                onChange={(e) => txForm.setData('akun_lawan_id', e.target.value ? Number(e.target.value) : '')}
                            >
                                <option value="">— Opsional —</option>
                                {akuns.map((a) => (
                                    <option key={a.id} value={a.id}>
                                        {a.kode} - {a.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Deskripsi *" error={txForm.errors.deskripsi}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={txForm.data.deskripsi}
                            onChange={(e) => txForm.setData('deskripsi', e.target.value)}
                            required
                        />
                    </FormField>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <FormField label="Nominal (Rp) *" error={txForm.errors.nominal}>
                            <input
                                type="number"
                                min={1}
                                className={`${riltInputClass} font-mono`}
                                value={txForm.data.nominal}
                                onChange={(e) => txForm.setData('nominal', Number(e.target.value))}
                                required
                            />
                        </FormField>
                        <FormField label="Metode *" error={txForm.errors.metode_bayar}>
                            <select
                                className={riltInputClass}
                                value={txForm.data.metode_bayar}
                                onChange={(e) => txForm.setData('metode_bayar', e.target.value)}
                            >
                                {Object.entries(metodeOptions).map(([k, v]) => (
                                    <option key={k} value={k}>
                                        {v}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Pihak Terkait" error={txForm.errors.pihak_terkait}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={txForm.data.pihak_terkait}
                                onChange={(e) => txForm.setData('pihak_terkait', e.target.value)}
                            />
                        </FormField>
                    </div>
                </form>
            </Modal>

            {/* Modal COA */}
            <Modal
                open={showCoaModal}
                onClose={() => !coaForm.processing && setShowCoaModal(false)}
                title={coaForm.data.id ? 'Edit Akun COA' : 'Tambah Akun COA'}
                size="md"
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setShowCoaModal(false)} disabled={coaForm.processing}>
                            Batal
                        </Button>
                        <Button type="submit" form="form-coa" variant="primary" loading={coaForm.processing}>
                            Simpan COA
                        </Button>
                    </>
                }
            >
                <form id="form-coa" onSubmit={submitCoa} className="space-y-3">
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Kode Akun *" error={coaForm.errors.kode}>
                            <input
                                type="text"
                                className={`${riltInputClass} font-mono`}
                                value={coaForm.data.kode}
                                onChange={(e) => coaForm.setData('kode', e.target.value)}
                                placeholder="Mis. 5-102"
                                required
                            />
                        </FormField>
                        <FormField label="Tipe *" error={coaForm.errors.tipe}>
                            <select
                                className={riltInputClass}
                                value={coaForm.data.tipe}
                                onChange={(e) => coaForm.setData('tipe', e.target.value)}
                            >
                                {Object.entries(tipeOptions).map(([k, v]) => (
                                    <option key={k} value={k}>
                                        {v}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                    </div>
                    <FormField label="Nama Akun *" error={coaForm.errors.nama}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={coaForm.data.nama}
                            onChange={(e) => coaForm.setData('nama', e.target.value)}
                            required
                        />
                    </FormField>
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Kategori" error={coaForm.errors.kategori}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={coaForm.data.kategori}
                                onChange={(e) => coaForm.setData('kategori', e.target.value)}
                            />
                        </FormField>
                        <FormField label="Saldo Awal (Rp)" error={coaForm.errors.saldo_awal}>
                            <input
                                type="number"
                                min={0}
                                className={`${riltInputClass} font-mono`}
                                value={coaForm.data.saldo_awal}
                                onChange={(e) => coaForm.setData('saldo_awal', Number(e.target.value))}
                            />
                        </FormField>
                    </div>
                    <FormField label="Keterangan" error={coaForm.errors.keterangan}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={coaForm.data.keterangan}
                            onChange={(e) => coaForm.setData('keterangan', e.target.value)}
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
                        <Button type="submit" form="form-pelunasan-mgmt" variant="primary" loading={pelunasanForm.processing}>
                            Simpan Pelunasan
                        </Button>
                    </>
                }
            >
                <form id="form-pelunasan-mgmt" onSubmit={submitPelunasan} className="space-y-3">
                    <FormField label="Sisa Piutang">
                        <input
                            type="text"
                            readOnly
                            className={`${riltInputClass} bg-slate-100 font-mono font-semibold dark:bg-slate-800`}
                            value={rp(pelunasanTarget?.sisa_piutang ?? 0)}
                        />
                    </FormField>
                    <FormField label="Nominal Pelunasan (Rp) *" error={pelunasanForm.errors.nominal}>
                        <input
                            type="number"
                            min={1}
                            className={`${riltInputClass} font-mono`}
                            value={pelunasanForm.data.nominal}
                            onChange={(e) => pelunasanForm.setData('nominal', Number(e.target.value))}
                            required
                        />
                    </FormField>
                    <FormField label="Metode Pembayaran *" error={pelunasanForm.errors.metode}>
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

            <ConfirmDialog
                open={Boolean(batalTarget)}
                onClose={() => !batalBusy && setBatalTarget(null)}
                onConfirm={confirmBatalTx}
                loading={batalBusy}
                variant="danger"
                title="Batalkan Transaksi Jurnal?"
                confirmLabel="Ya, Batalkan"
                message={
                    batalTarget ? (
                        <p>
                            Transaksi <strong className="font-mono">{batalTarget.no_bukti}</strong> ({batalTarget.deskripsi}) akan dibatalkan.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
