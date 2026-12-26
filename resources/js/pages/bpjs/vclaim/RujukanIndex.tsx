import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    PencilIcon,
    PrinterIcon,
    SearchIcon,
    Trash2Icon,
    XIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { DateInput } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { RujukanFormModal, RujukanFormMode } from './components/RujukanFormModal';
import { RujukanKhususTab } from './components/RujukanKhususTab';
import { RujukanReferensiTab } from './components/RujukanReferensiTab';
import { CopyButton, DetailRow, getNestedString, postJson } from './components/SepShared';

type Props = {
    filters: {
        asalFaskes: string;
        mode: string;
        query: string;
        tglMulai: string;
        tglAkhir: string;
    };
    rujukans: Record<string, unknown>[];
    rujukanKeluars: Record<string, unknown>[];
    errorMsg: string | null;
};

type MainTab = 'masuk' | 'keluar' | 'khusus' | 'referensi';

const MAIN_TABS: { key: MainTab; label: string }[] = [
    { key: 'masuk', label: 'Rujukan Masuk (FKTP / RS)' },
    { key: 'keluar', label: 'Rujukan Keluar RS' },
    { key: 'khusus', label: 'Rujukan Khusus' },
    { key: 'referensi', label: 'Spesialistik & Sarana' },
];

export default function RujukanIndex({ filters, rujukans, rujukanKeluars, errorMsg }: Props) {
    const [activeTab, setActiveTab] = useState<MainTab>(filters.mode === 'keluar' ? 'keluar' : 'masuk');
    const [asalFaskes, setAsalFaskes] = useState(filters.asalFaskes);
    const [mode, setMode] = useState(filters.mode === 'keluar' ? 'nomor' : filters.mode);
    const [query, setQuery] = useState(filters.query);
    const [tglMulai, setTglMulai] = useState(filters.tglMulai);
    const [tglAkhir, setTglAkhir] = useState(filters.tglAkhir);
    const [cariDetailKeluar, setCariDetailKeluar] = useState('');
    const [loadingDetailKeluar, setLoadingDetailKeluar] = useState(false);

    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    // Detail modal state
    const [detailModal, setDetailModal] = useState<{
        title: string;
        data: Record<string, unknown>;
        type: 'masuk' | 'keluar';
        jenisRujukan?: string;
    } | null>(null);
    const [detailTab, setDetailTab] = useState<'ringkasan' | 'json'>('ringkasan');

    // Jumlah SEP & SEP Terakhir state (inside detail modal)
    const [jumlahSepResult, setJumlahSepResult] = useState<string | null>(null);
    const [jumlahSepLoading, setJumlahSepLoading] = useState(false);
    const [lastSepResult, setLastSepResult] = useState<Record<string, unknown> | null>(null);
    const [lastSepLoading, setLastSepLoading] = useState(false);
    const [lastSepError, setLastSepError] = useState<string | null>(null);

    // Form Rujukan 2.0 modal state
    const [formOpen, setFormOpen] = useState(false);
    const [formMode, setFormMode] = useState<RujukanFormMode>('insert');
    const [formData, setFormData] = useState<Record<string, unknown> | null>(null);

    // Delete rujukan state
    const [deleteTarget, setDeleteTarget] = useState<Record<string, unknown> | null>(null);
    const [deleting, setDeleting] = useState(false);

    const reloadKeluar = () => {
        router.get(
            '/bpjs/vclaim/rujukan',
            { asalFaskes, mode: 'keluar', query: '', tglMulai, tglAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const submitMasuk = (e: FormEvent) => {
        e.preventDefault();
        setFeedback(null);
        router.get(
            '/bpjs/vclaim/rujukan',
            { asalFaskes, mode, query: query.trim(), tglMulai, tglAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const submitKeluar = (e: FormEvent) => {
        e.preventDefault();
        setFeedback(null);
        reloadKeluar();
    };

    const openDetail = (
        title: string,
        data: Record<string, unknown>,
        type: 'masuk' | 'keluar',
        jenisRujukan?: string,
    ) => {
        setDetailTab('ringkasan');
        setJumlahSepResult(null);
        setLastSepResult(null);
        setLastSepError(null);
        setDetailModal({ title, data, type, jenisRujukan });
    };

    const handleCariDetailKeluar = async (e: FormEvent) => {
        e.preventDefault();
        const noRujukan = cariDetailKeluar.trim();
        if (!noRujukan) return;

        setLoadingDetailKeluar(true);
        setFeedback(null);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/rujukan/keluar/detail', { noRujukan });

            if (!ok || !data.ok || !data.detail) {
                setFeedback({ type: 'error', text: data.message ?? 'Detail rujukan keluar tidak ditemukan.' });
                return;
            }
            openDetail(`Detail Rujukan Keluar: ${noRujukan}`, data.detail, 'keluar');
        } catch {
            setFeedback({ type: 'error', text: 'Gagal menghubungi server untuk detail rujukan keluar.' });
        } finally {
            setLoadingDetailKeluar(false);
        }
    };

    const handleEditKeluar = async (row: Record<string, unknown>) => {
        const noRujukan = getNestedString(row, 'noRujukan');
        if (!noRujukan) return;

        setLoadingDetailKeluar(true);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                detail?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/rujukan/keluar/detail', { noRujukan });

            setFormMode('update');
            setFormData(ok && data.ok && data.detail ? data.detail : row);
            setFormOpen(true);
        } catch {
            setFormMode('update');
            setFormData(row);
            setFormOpen(true);
        } finally {
            setLoadingDetailKeluar(false);
        }
    };

    const handleDeleteRujukan = async () => {
        if (!deleteTarget) return;
        const noRujukan = getNestedString(deleteTarget, 'noRujukan');
        if (!noRujukan) return;

        setDeleting(true);
        try {
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(
                '/bpjs/vclaim/rujukan',
                { noRujukan },
                'DELETE',
            );
            if (!ok || !data.ok) {
                setFeedback({ type: 'error', text: data.message ?? 'Gagal menghapus rujukan.' });
                return;
            }
            setFeedback({ type: 'success', text: data.message ?? 'Rujukan berhasil dihapus.' });
            setDeleteTarget(null);
            reloadKeluar();
        } catch {
            setFeedback({ type: 'error', text: 'Terjadi kesalahan jaringan saat menghapus rujukan.' });
        } finally {
            setDeleting(false);
        }
    };

    const handleCekJumlahSep = async (noRujukan: string, jenisRujukan: string) => {
        setJumlahSepLoading(true);
        setJumlahSepResult(null);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/rujukan/jumlah-sep', {
                jenisRujukan,
                nomorRujukan: noRujukan,
            });
            if (!ok || !data.ok) {
                setJumlahSepResult(`Gagal: ${data.message ?? 'tidak diketahui'}`);
                return;
            }
            const jumlah = getNestedString(data.data ?? {}, 'jumlahSEP') ?? '0';
            setJumlahSepResult(`${jumlah} SEP terbentuk`);
        } catch {
            setJumlahSepResult('Gagal menghubungi server.');
        } finally {
            setJumlahSepLoading(false);
        }
    };

    const handleCekLastSep = async (noRujukan: string) => {
        setLastSepLoading(true);
        setLastSepResult(null);
        setLastSepError(null);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/last-by-rujukan', { noRujukan });

            if (!ok || !data.ok || !data.detail) {
                setLastSepError(data.message ?? 'SEP terakhir tidak ditemukan.');
                return;
            }
            setLastSepResult(data.detail);
        } catch {
            setLastSepError('Gagal menghubungi server.');
        } finally {
            setLastSepLoading(false);
        }
    };

    const detailNoRujukan = detailModal
        ? (getNestedString(detailModal.data, 'noKunjungan') ??
          getNestedString(detailModal.data, 'noRujukan') ??
          '')
        : '';

    return (
        <AppLayout
            title="Rujukan VClaim BPJS"
            subtitle="Pencarian rujukan FKTP/RS, pembuatan/update/hapus rujukan keluar 2.0, rujukan khusus, serta cek spesialistik & sarana"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Rujukan' },
            ]}
        >
            <Head title="Rujukan VClaim BPJS" />

            <PageCard
                title="Bridging Rujukan VClaim 2.0"
                subtitle="Katalog lengkap modul Rujukan sesuai Pedoman Bridging VClaim 2.0 BPJS Kesehatan"
                actions={
                    <Button
                        type="button"
                        onClick={() => {
                            setFormMode('insert');
                            setFormData(null);
                            setFormOpen(true);
                        }}
                    >
                        <span className="text-sm leading-none">+</span>
                        Buat Rujukan 2.0
                    </Button>
                }
            >
                {feedback && (
                    <div
                        className={`mb-4 flex items-center justify-between gap-2 rounded-lg border px-3 py-2 text-xs ${
                            feedback.type === 'success'
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                        }`}
                    >
                        <div className="flex items-center gap-2">
                            {feedback.type === 'success' ? (
                                <CheckCircle2Icon className="h-4 w-4 shrink-0" />
                            ) : (
                                <AlertTriangleIcon className="h-4 w-4 shrink-0" />
                            )}
                            <span>{feedback.text}</span>
                        </div>
                        <button
                            type="button"
                            onClick={() => setFeedback(null)}
                            className="cursor-pointer opacity-70 hover:opacity-100"
                            aria-label="Tutup notifikasi"
                        >
                            <XIcon className="h-3.5 w-3.5" />
                        </button>
                    </div>
                )}

                {/* Navigation Tabs */}
                <div className="mb-4 flex flex-wrap gap-1 border-b border-slate-200 dark:border-slate-700">
                    {MAIN_TABS.map((tab) => {
                        const active = activeTab === tab.key;
                        return (
                            <button
                                key={tab.key}
                                type="button"
                                onClick={() => setActiveTab(tab.key)}
                                className={`cursor-pointer border-b-2 px-3 py-2 text-xs font-semibold transition ${
                                    active
                                        ? 'border-teal-600 text-teal-700 dark:border-teal-400 dark:text-teal-300'
                                        : 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'
                                }`}
                            >
                                {tab.label}
                            </button>
                        );
                    })}
                </div>

                {/* TAB 1: RUJUKAN MASUK */}
                {activeTab === 'masuk' && (
                    <div className="space-y-4">
                        <form
                            onSubmit={submitMasuk}
                            className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                        >
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Mode Pencarian
                                <select
                                    className={`${riltInputClass} mt-1`}
                                    value={mode}
                                    onChange={(e) => setMode(e.target.value)}
                                >
                                    <option value="nomor">By Nomor Rujukan</option>
                                    <option value="kartu">By No. Kartu (Multi Record)</option>
                                    <option value="kartu_single">By No. Kartu (1 Record)</option>
                                </select>
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Asal Faskes
                                <select
                                    className={`${riltInputClass} mt-1`}
                                    value={asalFaskes}
                                    onChange={(e) => setAsalFaskes(e.target.value)}
                                >
                                    <option value="1">FKTP / Puskesmas (1)</option>
                                    <option value="2">RS / FKRTL (2)</option>
                                </select>
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 lg:col-span-2">
                                {mode === 'nomor' ? 'Nomor Rujukan' : 'Nomor Kartu Peserta (13 digit)'}
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={query}
                                    placeholder={
                                        mode === 'nomor'
                                            ? 'Masukkan No. Rujukan...'
                                            : 'Masukkan 13 digit No. Kartu BPJS...'
                                    }
                                    onChange={(e) => setQuery(e.target.value)}
                                    required
                                />
                            </label>

                            <div className="flex items-end">
                                <Button type="submit" className="w-full justify-center">
                                    <SearchIcon className="h-3.5 w-3.5" />
                                    Cari Rujukan
                                </Button>
                            </div>
                        </form>

                        {errorMsg && filters.mode !== 'keluar' && (
                            <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                {errorMsg}
                            </div>
                        )}

                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[780px] text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            No. Kunjungan / Rujukan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Tgl Kunjungan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Peserta
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Poli Rujukan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Diagnosa
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {rujukans.map((r, idx) => {
                                        const noKunj = String(r.noKunjungan ?? '-');
                                        const peserta = (r.peserta as Record<string, unknown>) ?? {};
                                        const poli = (r.poliRujukan as Record<string, unknown>) ?? {};
                                        const diag = (r.diagnosa as Record<string, unknown>) ?? {};
                                        return (
                                            <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    <div className="flex items-center gap-1.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                        <span>{noKunj}</span>
                                                        {noKunj !== '-' && (
                                                            <CopyButton value={noKunj} label="No. Rujukan" />
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                                    {String(r.tglKunjungan ?? '-')}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    <div className="font-medium text-slate-800 dark:text-slate-100">
                                                        {String(peserta.nama ?? '-')}
                                                    </div>
                                                    <div className="font-mono text-[11px] text-slate-500">
                                                        {String(peserta.noKartu ?? '-')}
                                                    </div>
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    {String(poli.nama ?? '-')} ({String(poli.kode ?? '-')})
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    {String(diag.kode ?? '-')} - {String(diag.nama ?? '-')}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="secondary"
                                                        onClick={() =>
                                                            openDetail(
                                                                `Detail Rujukan: ${noKunj}`,
                                                                r,
                                                                'masuk',
                                                                asalFaskes,
                                                            )
                                                        }
                                                    >
                                                        <EyeIcon className="h-3.5 w-3.5" />
                                                        Detail
                                                    </Button>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                    {rujukans.length === 0 && (
                                        <tr>
                                            <td colSpan={6} className="p-6">
                                                <EmptyState
                                                    title="Belum ada data rujukan masuk"
                                                    description="Pilih mode pencarian, asal faskes, lalu masukkan Nomor Rujukan atau Nomor Kartu Peserta."
                                                />
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {/* TAB 2: RUJUKAN KELUAR RS */}
                {activeTab === 'keluar' && (
                    <div className="space-y-4">
                        <div className="grid gap-3 lg:grid-cols-2">
                            <form
                                onSubmit={submitKeluar}
                                className="flex flex-wrap items-end gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40"
                            >
                                <label className="min-w-[140px] flex-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tanggal Mulai
                                    <DateInput
                                        className="mt-1"
                                        value={tglMulai}
                                        onChange={setTglMulai}
                                        required
                                    />
                                </label>
                                <label className="min-w-[140px] flex-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tanggal Akhir
                                    <DateInput
                                        className="mt-1"
                                        value={tglAkhir}
                                        onChange={setTglAkhir}
                                        required
                                    />
                                </label>
                                <Button type="submit">
                                    <SearchIcon className="h-3.5 w-3.5" />
                                    Muat Daftar
                                </Button>
                            </form>

                            <form
                                onSubmit={handleCariDetailKeluar}
                                className="flex flex-wrap items-end gap-2 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40"
                            >
                                <label className="min-w-[180px] flex-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Cari Detail Rujukan Keluar by No. Rujukan
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={cariDetailKeluar}
                                        onChange={(e) => setCariDetailKeluar(e.target.value)}
                                        placeholder="Masukkan No. Rujukan Keluar..."
                                        required
                                    />
                                </label>
                                <Button type="submit" variant="secondary" disabled={loadingDetailKeluar}>
                                    <EyeIcon className="h-3.5 w-3.5" />
                                    {loadingDetailKeluar ? 'Mencari...' : 'Lihat Detail'}
                                </Button>
                            </form>
                        </div>

                        {errorMsg && filters.mode === 'keluar' && (
                            <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                {errorMsg}
                            </div>
                        )}

                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[780px] text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            No. Rujukan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Tgl Rujukan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            No. SEP
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Peserta
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            Faskes Tujuan
                                        </th>
                                        <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {rujukanKeluars.map((r, idx) => {
                                        const noRuj = String(r.noRujukan ?? '-');
                                        const noSep = String(r.noSep ?? '-');
                                        return (
                                            <tr key={idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    <div className="flex items-center gap-1.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                        <span>{noRuj}</span>
                                                        {noRuj !== '-' && (
                                                            <CopyButton value={noRuj} label="No. Rujukan" />
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                                    {String(r.tglRujukan ?? '-')}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 font-mono text-[11px] dark:border-slate-800">
                                                    {noSep}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    <div className="font-medium text-slate-800 dark:text-slate-100">
                                                        {String(r.nama ?? '-')}
                                                    </div>
                                                    <div className="font-mono text-[11px] text-slate-500">
                                                        {String(r.noKartu ?? '-')}
                                                    </div>
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                    {String(r.namaPpkDirujuk ?? r.ppkDirujuk ?? '-')}
                                                </td>
                                                <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                                    <div className="flex items-center justify-end gap-1.5">
                                                        <Button
                                                            type="button"
                                                            size="sm"
                                                            variant="secondary"
                                                            onClick={() =>
                                                                openDetail(
                                                                    `Detail Rujukan Keluar: ${noRuj}`,
                                                                    r,
                                                                    'keluar',
                                                                )
                                                            }
                                                            title="Lihat Detail"
                                                        >
                                                            <EyeIcon className="h-3.5 w-3.5" />
                                                        </Button>
                                                        {noRuj !== '-' && (
                                                            <a
                                                                href={`/bpjs/vclaim/rujukan/keluar/${encodeURIComponent(noRuj)}/print`}
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                title="Print Rujukan Keluar RS"
                                                                className="inline-flex h-7 items-center justify-center rounded-md border border-slate-300 bg-white px-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                            >
                                                                <PrinterIcon className="h-3.5 w-3.5" />
                                                            </a>
                                                        )}
                                                        <Button
                                                            type="button"
                                                            size="sm"
                                                            variant="secondary"
                                                            disabled={loadingDetailKeluar}
                                                            onClick={() => void handleEditKeluar(r)}
                                                            title="Edit Rujukan 2.0"
                                                        >
                                                            <PencilIcon className="h-3.5 w-3.5" />
                                                        </Button>
                                                        <Button
                                                            type="button"
                                                            size="sm"
                                                            variant="danger"
                                                            onClick={() => setDeleteTarget(r)}
                                                            title="Hapus Rujukan"
                                                        >
                                                            <Trash2Icon className="h-3.5 w-3.5" />
                                                        </Button>
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })}
                                    {rujukanKeluars.length === 0 && (
                                        <tr>
                                            <td colSpan={6} className="p-6">
                                                <EmptyState
                                                    title="Belum ada data rujukan keluar"
                                                    description='Pilih rentang tanggal lalu klik "Muat Daftar", atau buat rujukan baru dengan tombol "Buat Rujukan 2.0".'
                                                />
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {/* TAB 3: RUJUKAN KHUSUS */}
                {activeTab === 'khusus' && <RujukanKhususTab onFeedback={setFeedback} />}

                {/* TAB 4: SPESIALISTIK & SARANA */}
                {activeTab === 'referensi' && <RujukanReferensiTab defaultDate={filters.tglAkhir} />}
            </PageCard>

            {/* Detail Modal */}
            <Modal
                open={Boolean(detailModal)}
                onClose={() => setDetailModal(null)}
                title={detailModal?.title ?? 'Detail Rujukan'}
                size="lg"
            >
                {detailModal && (
                    <div className="space-y-4">
                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2 dark:border-slate-700">
                            <div className="flex gap-1">
                                <button
                                    type="button"
                                    onClick={() => setDetailTab('ringkasan')}
                                    className={`cursor-pointer rounded px-2.5 py-1 text-xs font-semibold ${
                                        detailTab === 'ringkasan'
                                            ? 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300'
                                            : 'text-slate-500 hover:text-slate-700'
                                    }`}
                                >
                                    Ringkasan
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setDetailTab('json')}
                                    className={`cursor-pointer rounded px-2.5 py-1 text-xs font-semibold ${
                                        detailTab === 'json'
                                            ? 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300'
                                            : 'text-slate-500 hover:text-slate-700'
                                    }`}
                                >
                                    Raw JSON
                                </button>
                            </div>

                            {detailNoRujukan && (
                                <div className="flex flex-wrap items-center gap-2">
                                    {detailModal.type === 'keluar' && (
                                        <a
                                            href={`/bpjs/vclaim/rujukan/keluar/${encodeURIComponent(detailNoRujukan)}/print`}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="inline-flex h-7 items-center gap-1.5 rounded-md bg-teal-600 px-2.5 text-xs font-semibold text-white transition hover:bg-teal-700"
                                        >
                                            <PrinterIcon className="h-3.5 w-3.5" />
                                            Print PDF
                                        </a>
                                    )}
                                    <Button
                                        type="button"
                                        size="sm"
                                        variant="secondary"
                                        disabled={jumlahSepLoading}
                                        onClick={() =>
                                            void handleCekJumlahSep(
                                                detailNoRujukan,
                                                detailModal.jenisRujukan ??
                                                    (detailModal.type === 'keluar' ? '2' : '1'),
                                            )
                                        }
                                    >
                                        {jumlahSepLoading ? 'Mengecek...' : 'Cek Jumlah SEP'}
                                    </Button>
                                    <Button
                                        type="button"
                                        size="sm"
                                        variant="secondary"
                                        disabled={lastSepLoading}
                                        onClick={() => void handleCekLastSep(detailNoRujukan)}
                                    >
                                        {lastSepLoading ? 'Mencari...' : 'Cek SEP Terakhir'}
                                    </Button>
                                </div>
                            )}
                        </div>

                        {jumlahSepResult && (
                            <div className="flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
                                <Badge variant="info">Jumlah SEP</Badge>
                                <span className="font-semibold">{jumlahSepResult}</span>
                            </div>
                        )}

                        {lastSepError && (
                            <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                SEP Terakhir: {lastSepError}
                            </div>
                        )}

                        {lastSepResult && (
                            <div className="space-y-2 rounded-lg border border-emerald-200 bg-emerald-50/70 p-3 dark:border-emerald-900 dark:bg-emerald-950/30">
                                <div className="text-xs font-semibold text-emerald-800 dark:text-emerald-200">
                                    SEP Terakhir dari Rujukan Ini
                                </div>
                                <div className="grid gap-2 sm:grid-cols-3">
                                    <DetailRow
                                        label="No. SEP"
                                        value={getNestedString(lastSepResult, 'noSep')}
                                        mono
                                    />
                                    <DetailRow
                                        label="Tgl SEP"
                                        value={getNestedString(lastSepResult, 'tglSep')}
                                        mono
                                    />
                                    <DetailRow
                                        label="Poli"
                                        value={getNestedString(lastSepResult, 'poli')}
                                    />
                                </div>
                            </div>
                        )}

                        {detailTab === 'ringkasan' ? (
                            <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                <DetailRow
                                    label="No. Rujukan / Kunjungan"
                                    value={detailNoRujukan || null}
                                    mono
                                />
                                <DetailRow
                                    label="Tgl Rujukan / Kunjungan"
                                    value={
                                        getNestedString(detailModal.data, 'tglKunjungan') ??
                                        getNestedString(detailModal.data, 'tglRujukan')
                                    }
                                    mono
                                />
                                <DetailRow
                                    label="Tgl Rencana Kunjungan"
                                    value={getNestedString(detailModal.data, 'tglRencanaKunjungan')}
                                    mono
                                />
                                <DetailRow
                                    label="Nama Peserta"
                                    value={
                                        getNestedString(detailModal.data, 'peserta.nama') ??
                                        getNestedString(detailModal.data, 'nama')
                                    }
                                />
                                <DetailRow
                                    label="No. Kartu BPJS"
                                    value={
                                        getNestedString(detailModal.data, 'peserta.noKartu') ??
                                        getNestedString(detailModal.data, 'noKartu')
                                    }
                                    mono
                                />
                                <DetailRow
                                    label="No. SEP Asal"
                                    value={getNestedString(detailModal.data, 'noSep')}
                                    mono
                                />
                                <DetailRow
                                    label="Faskes Perujuk / Tujuan"
                                    value={
                                        getNestedString(detailModal.data, 'provPerujuk.nama') ??
                                        getNestedString(detailModal.data, 'namaPpkDirujuk') ??
                                        getNestedString(detailModal.data, 'ppkDirujuk')
                                    }
                                />
                                <DetailRow
                                    label="Poli Rujukan"
                                    value={
                                        getNestedString(detailModal.data, 'poliRujukan.nama') ??
                                        getNestedString(detailModal.data, 'namaPoliRujukan') ??
                                        getNestedString(detailModal.data, 'poliRujukan')
                                    }
                                />
                                <DetailRow
                                    label="Diagnosa"
                                    value={
                                        getNestedString(detailModal.data, 'diagnosa.nama') ??
                                        getNestedString(detailModal.data, 'namaDiagRujukan') ??
                                        getNestedString(detailModal.data, 'diagRujukan')
                                    }
                                />
                                <DetailRow
                                    label="Tipe Rujukan"
                                    value={
                                        getNestedString(detailModal.data, 'namaTipeRujukan') ??
                                        getNestedString(detailModal.data, 'tipeRujukan')
                                    }
                                />
                                <DetailRow
                                    label="Pelayanan"
                                    value={
                                        getNestedString(detailModal.data, 'pelayanan.nama') ??
                                        getNestedString(detailModal.data, 'jnsPelayanan')
                                    }
                                />
                                <DetailRow
                                    label="Catatan / Keluhan"
                                    value={
                                        getNestedString(detailModal.data, 'catatan') ??
                                        getNestedString(detailModal.data, 'keluhan')
                                    }
                                />
                            </div>
                        ) : (
                            <pre className="max-h-96 overflow-auto rounded-lg border border-slate-200 bg-slate-950 p-3 font-mono text-[11px] text-slate-100 dark:border-slate-700">
                                {JSON.stringify(detailModal.data, null, 2)}
                            </pre>
                        )}
                    </div>
                )}
            </Modal>

            {/* Form Insert/Update Rujukan 2.0 Modal */}
            <RujukanFormModal
                open={formOpen}
                mode={formMode}
                initialData={formData}
                defaultDate={filters.tglAkhir}
                onClose={() => setFormOpen(false)}
                onSuccess={(msg) => {
                    setFeedback({ type: 'success', text: msg });
                    if (activeTab === 'keluar') {
                        reloadKeluar();
                    }
                }}
            />

            {/* Confirm Delete Rujukan Keluar */}
            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => setDeleteTarget(null)}
                onConfirm={handleDeleteRujukan}
                loading={deleting}
                title="Hapus Rujukan Keluar?"
                description={`Rujukan ${getNestedString(deleteTarget ?? {}, 'noRujukan') ?? ''} akan dihapus dari BPJS VClaim. Tindakan ini akan gagal jika rujukan sudah digunakan untuk menerbitkan SEP.`}
                confirmLabel="Hapus Rujukan"
                variant="danger"
            />
        </AppLayout>
    );
}
