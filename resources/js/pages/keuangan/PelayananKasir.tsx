import { Head, Link, router } from '@inertiajs/react';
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

interface KunjunganRow {
    id: number;
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string | null;
    unit: string | null;
    dokter: string | null;
    jaminan: string | null;
    total_layanan: number;
    total_farmasi: number;
    verifikasi: boolean;
    kasir_pic: string | null;
}

interface ShiftRow {
    id: number;
    kode_shift: string;
    status: string;
    waktu_buka: string | null;
    waktu_tutup: string | null;
    modal_awal: number;
    saldo_aktual: number;
    petugas: string | null;
    laporan_id: number | null;
    kode_laporan: string | null;
}

interface Props {
    activeShift: {
        id: number;
        kode_shift: string;
        waktu_buka: string | null;
        modal_awal: number;
        summary: { saldo_sistem?: number; total_tunai?: number; total_non_tunai?: number } | null;
    } | null;
    kunjungans: {
        data: KunjunganRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    kpi: { total: number; belum: number; sudah: number };
    shifts: ShiftRow[];
    filters: { tanggal: string; unit: string; status: string; search: string };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function PelayananKasir({ activeShift, kunjungans, kpi, shifts, filters }: Props) {
    const [tab, setTab] = useState<'pelayanan' | 'laporan'>('pelayanan');
    const [search, setSearch] = useState(filters.search);
    const [showOpen, setShowOpen] = useState(false);
    const [showClose, setShowClose] = useState(false);
    const [modalAwal, setModalAwal] = useState('0');
    const [saldoAktual, setSaldoAktual] = useState(String(activeShift?.summary?.saldo_sistem ?? 0));
    const [catatan, setCatatan] = useState('');
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/pelayanan-kasir',
            {
                tanggal: merged.tanggal || undefined,
                unit: merged.unit || undefined,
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
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const submitOpen = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/pelayanan-kasir/open',
            { modal_awal: Number(modalAwal), catatan },
            {
                onSuccess: () => {
                    setShowOpen(false);
                    setCatatan('');
                    showRiltToast('Shift kasir dibuka.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const submitClose = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        router.post(
            '/rilt/pelayanan-kasir/close',
            { saldo_aktual: Number(saldoAktual), catatan },
            {
                onSuccess: () => {
                    setShowClose(false);
                    setCatatan('');
                    setTab('laporan');
                    showRiltToast('Shift kasir ditutup.', 'success');
                },
                onFinish: () => setBusy(false),
            },
        );
    };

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
                <div className="flex flex-wrap items-center justify-between gap-3 rounded border bg-white p-4 dark:bg-slate-900">
                    <div className="text-sm">
                        {activeShift ? (
                            <div>
                                <span className="mr-2 rounded bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">
                                    KASIR OPEN
                                </span>
                                <span className="font-mono font-semibold">{activeShift.kode_shift}</span> • Modal:{' '}
                                {rp(activeShift.modal_awal)} • Saldo Sistem:{' '}
                                <span className="font-semibold">{rp(activeShift.summary?.saldo_sistem ?? 0)}</span>
                            </div>
                        ) : (
                            <div>
                                <span className="mr-2 rounded bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">
                                    KASIR CLOSED
                                </span>
                                <span className="text-slate-500">Buka shift kasir sebelum verifikasi pembayaran.</span>
                            </div>
                        )}
                    </div>
                    <div className="flex gap-2">
                        {!activeShift ? (
                            <button type="button" onClick={() => setShowOpen(true)} className={riltButtonPrimaryClass}>
                                Open Kasir
                            </button>
                        ) : (
                            <button
                                type="button"
                                onClick={() => {
                                    setSaldoAktual(String(activeShift.summary?.saldo_sistem ?? 0));
                                    setShowClose(true);
                                }}
                                className="rounded bg-amber-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-amber-700"
                            >
                                Close Kasir
                            </button>
                        )}
                    </div>
                </div>

                <div className="grid grid-cols-3 gap-3 text-center text-sm">
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Total Kunjungan</div>
                        <div className="text-lg font-bold">{kpi.total}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Belum Verifikasi</div>
                        <div className="text-lg font-bold text-amber-600">{kpi.belum}</div>
                    </div>
                    <div className="rounded border bg-white p-3 dark:bg-slate-900">
                        <div className="text-xs text-slate-500">Sudah Verifikasi</div>
                        <div className="text-lg font-bold text-emerald-600">{kpi.sudah}</div>
                    </div>
                </div>

                <div className="flex gap-2">
                    <button
                        type="button"
                        onClick={() => setTab('pelayanan')}
                        className={tab === 'pelayanan' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Antrean Pelayanan
                    </button>
                    <button
                        type="button"
                        onClick={() => setTab('laporan')}
                        className={tab === 'laporan' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Riwayat Shift & Laporan
                    </button>
                </div>

                {tab === 'pelayanan' ? (
                    <PageCard title={`Antrean Kasir (${kunjungans.total})`}>
                        <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-4">
                            <input
                                type="date"
                                value={filters.tanggal}
                                onChange={(e) => visit({ tanggal: e.target.value })}
                                className={riltInputClass}
                            />
                            <select
                                value={filters.unit}
                                onChange={(e) => visit({ unit: e.target.value })}
                                className={riltInputClass}
                            >
                                <option value="">Semua Unit</option>
                                <option value="rajal">Rawat Jalan</option>
                                <option value="igd">IGD</option>
                                <option value="ranap">Rawat Inap</option>
                            </select>
                            <select
                                value={filters.status}
                                onChange={(e) => visit({ status: e.target.value })}
                                className={riltInputClass}
                            >
                                <option value="">Semua Status</option>
                                <option value="belum">Belum Verifikasi</option>
                                <option value="sudah">Sudah Verifikasi</option>
                            </select>
                            <input
                                type="search"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari nama, No RM, kode, SEP..."
                                className={riltInputClass}
                            />
                        </div>

                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kode / Masuk</th>
                                        <th className="p-2">Pasien</th>
                                        <th className="p-2">Unit / Jaminan</th>
                                        <th className="p-2 text-right">Total Tagihan</th>
                                        <th className="p-2">Status</th>
                                        <th className="p-2 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {kunjungans.data.map((row) => (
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
                                                <div>{row.unit || '—'}</div>
                                                <div className="text-slate-500">{row.jaminan || '—'}</div>
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs">
                                                {rp(row.total_layanan + row.total_farmasi)}
                                            </td>
                                            <td className="p-2 text-xs">
                                                <span
                                                    className={`rounded-full px-2 py-0.5 font-medium ${
                                                        row.verifikasi
                                                            ? 'bg-emerald-100 text-emerald-700'
                                                            : 'bg-amber-100 text-amber-700'
                                                    }`}
                                                >
                                                    {row.verifikasi ? 'Terverifikasi' : 'Belum'}
                                                </span>
                                            </td>
                                            <td className="p-2 text-right">
                                                <Link
                                                    href={`/rilt/pelayanan-kasir/proses/${encodeURIComponent(row.kode)}`}
                                                    className="rounded border border-blue-200 px-2.5 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50"
                                                >
                                                    Proses Billing
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                ) : (
                    <PageCard title="Riwayat Shift Kasir">
                        <ResponsiveTable>
                            <table className="w-full text-left text-sm">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <th className="p-2">Kode Shift</th>
                                        <th className="p-2">Waktu Buka / Tutup</th>
                                        <th className="p-2 text-right">Modal Awal</th>
                                        <th className="p-2 text-right">Saldo Aktual</th>
                                        <th className="p-2">Status</th>
                                        <th className="p-2 text-right">Laporan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {shifts.map((s) => (
                                        <tr key={s.id} className="border-b">
                                            <td className="p-2 font-mono text-xs font-semibold">{s.kode_shift}</td>
                                            <td className="p-2 text-xs">
                                                <div>Buka: {s.waktu_buka || '—'}</div>
                                                <div className="text-slate-500">Tutup: {s.waktu_tutup || '—'}</div>
                                            </td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(s.modal_awal)}</td>
                                            <td className="p-2 text-right font-mono text-xs">{rp(s.saldo_aktual)}</td>
                                            <td className="p-2 text-xs">{s.status}</td>
                                            <td className="p-2 text-right">
                                                {s.laporan_id ? (
                                                    <a
                                                        href={`/pelayanan-kasir/laporan/print/${s.laporan_id}`}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="rounded border border-blue-200 px-2 py-1 text-xs text-blue-600 hover:bg-blue-50"
                                                    >
                                                        Cetak {s.kode_laporan}
                                                    </a>
                                                ) : (
                                                    '—'
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </PageCard>
                )}
            </div>

            <Modal open={showOpen} onClose={() => setShowOpen(false)} title="Buka Shift Kasir">
                <form onSubmit={submitOpen} className="space-y-3">
                    <FormField label="Modal Awal (Rp)">
                        <input
                            type="number"
                            min={0}
                            className={riltInputClass}
                            value={modalAwal}
                            onChange={(e) => setModalAwal(e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Catatan">
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={catatan}
                            onChange={(e) => setCatatan(e.target.value)}
                        />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowOpen(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Membuka...' : 'Buka Kasir'}
                        </button>
                    </div>
                </form>
            </Modal>

            <Modal open={showClose} onClose={() => setShowClose(false)} title="Tutup Shift Kasir">
                <form onSubmit={submitClose} className="space-y-3">
                    <FormField label="Saldo Aktual Kas (Rp)">
                        <input
                            type="number"
                            min={0}
                            className={riltInputClass}
                            value={saldoAktual}
                            onChange={(e) => setSaldoAktual(e.target.value)}
                            required
                        />
                    </FormField>
                    <FormField label="Catatan Tutup">
                        <textarea
                            rows={2}
                            className={riltInputClass}
                            value={catatan}
                            onChange={(e) => setCatatan(e.target.value)}
                        />
                    </FormField>
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowClose(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menutup...' : 'Tutup Kasir'}
                        </button>
                    </div>
                </form>
            </Modal>
        </AppLayout>
    );
}
