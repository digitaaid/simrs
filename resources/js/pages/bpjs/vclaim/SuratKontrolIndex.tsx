import { Head, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CalendarIcon,
    CheckCircle2Icon,
    EyeIcon,
    PencilIcon,
    PrinterIcon,
    SearchIcon,
    SearchXIcon,
    Trash2Icon,
    XIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { CopyButton, DetailRow, getNestedString, postJson } from './components/SepShared';
import { SuratKontrolFormModal, SuratKontrolFormMode } from './components/SuratKontrolFormModal';
import { SuratKontrolJadwalTab } from './components/SuratKontrolJadwalTab';
import { SuratKontrolPesertaTab } from './components/SuratKontrolPesertaTab';
import { isSpriItem, isTerbitSep, SuratKontrolItem } from './components/SuratKontrolShared';

type Props = {
    filters: { formatfilter: string; tanggalAwal: string; tanggalAkhir: string };
    suratkontrols: SuratKontrolItem[];
    errorMsg: string | null;
};

type MainTab = 'daftar' | 'peserta' | 'jadwal';
type JenisFilter = 'semua' | 'sk' | 'spri' | 'terbit';
type DetailTab = 'ringkasan' | 'json';
type SortKey = 'noSuratKontrol' | 'tglRencanaKontrol' | 'nama' | 'namaPoliTujuan' | 'noSepAsalKontrol';
type SortDir = 'asc' | 'desc';

const MAIN_TABS: { key: MainTab; label: string }[] = [
    { key: 'daftar', label: 'Daftar per Tanggal' },
    { key: 'peserta', label: 'Cari per No. Kartu' },
    { key: 'jadwal', label: 'Cek Poli & Jadwal Dokter' },
];

export default function SuratKontrolIndex({ filters, suratkontrols, errorMsg }: Props) {
    const [activeTab, setActiveTab] = useState<MainTab>('daftar');
    const [formatfilter, setFormatfilter] = useState(filters.formatfilter);
    const [tanggalAwal, setTanggalAwal] = useState(filters.tanggalAwal);
    const [tanggalAkhir, setTanggalAkhir] = useState(filters.tanggalAkhir);
    const [loadingList, setLoadingList] = useState(false);

    // Local filter & sort
    const [search, setSearch] = useState('');
    const [jenisFilter, setJenisFilter] = useState<JenisFilter>('semua');
    const [sortKey, setSortKey] = useState<SortKey>('tglRencanaKontrol');
    const [sortDir, setSortDir] = useState<SortDir>('desc');

    // Quick lookup
    const [cariNoSurat, setCariNoSurat] = useState('');
    const [loadingDetail, setLoadingDetail] = useState<string | null>(null);
    const [cariNoSep, setCariNoSep] = useState('');
    const [loadingCariSep, setLoadingCariSep] = useState(false);
    const [sepModalData, setSepModalData] = useState<Record<string, unknown> | null>(null);

    // Feedback
    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    // Detail modal
    const [detailModal, setDetailModal] = useState<Record<string, unknown> | null>(null);
    const [detailTab, setDetailTab] = useState<DetailTab>('ringkasan');

    // Form modal
    const [formOpen, setFormOpen] = useState(false);
    const [formMode, setFormMode] = useState<SuratKontrolFormMode>('sk_insert');
    const [formItem, setFormItem] = useState<SuratKontrolItem | null>(null);

    // Delete confirm
    const [deleteTarget, setDeleteTarget] = useState<SuratKontrolItem | null>(null);
    const [deleting, setDeleting] = useState(false);

    const stats = useMemo(() => {
        const total = suratkontrols.length;
        const spri = suratkontrols.filter((item) => isSpriItem(item)).length;
        const sk = total - spri;
        const terbit = suratkontrols.filter((item) => isTerbitSep(item.terbitSEP)).length;
        return { total, sk, spri, terbit };
    }, [suratkontrols]);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        const rows = suratkontrols.filter((item) => {
            const spri = isSpriItem(item);
            const terbit = isTerbitSep(item.terbitSEP);
            if (jenisFilter === 'sk' && spri) return false;
            if (jenisFilter === 'spri' && !spri) return false;
            if (jenisFilter === 'terbit' && !terbit) return false;
            if (!q) return true;
            return `${item.noSuratKontrol ?? ''} ${item.noKartu ?? ''} ${item.nama ?? ''} ${item.namaPoliTujuan ?? ''} ${item.poliTujuan ?? ''} ${item.namaDokter ?? ''} ${item.noSepAsalKontrol ?? ''}`
                .toLowerCase()
                .includes(q);
        });

        return [...rows].sort((a, b) => {
            const valA = String(a[sortKey] ?? '').toLowerCase();
            const valB = String(b[sortKey] ?? '').toLowerCase();
            if (valA === valB) return 0;
            const cmp = valA.localeCompare(valB, 'id');
            return sortDir === 'asc' ? cmp : -cmp;
        });
    }, [suratkontrols, search, jenisFilter, sortKey, sortDir]);

    const hasLocalFilter = search.trim() !== '' || jenisFilter !== 'semua';

    const toggleSort = (key: SortKey) => {
        if (sortKey === key) {
            setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortKey(key);
            setSortDir('asc');
        }
    };

    const renderSortIndicator = (key: SortKey) => {
        if (sortKey !== key) {
            return <span className="ml-1 text-[10px] text-slate-300 dark:text-slate-600">↕</span>;
        }
        return (
            <span className="ml-1 text-[10px] text-teal-600 dark:text-teal-400">
                {sortDir === 'asc' ? '↑' : '↓'}
            </span>
        );
    };

    const reloadList = () => {
        setLoadingList(true);
        router.get(
            '/bpjs/vclaim/surat-kontrol',
            { formatfilter, tanggalAwal, tanggalAkhir },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => setLoadingList(false),
            },
        );
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        if (!tanggalAwal || !tanggalAkhir) return;
        setFeedback(null);
        reloadList();
    };

    const openDetail = async (noSuratKontrol: string) => {
        const nomor = noSuratKontrol.trim();
        if (!nomor) return;
        setLoadingDetail(nomor);
        setFeedback(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/surat-kontrol/detail', { noSuratKontrol: nomor });
            if (res.ok && res.data.ok && res.data.data) {
                setDetailTab('ringkasan');
                setDetailModal(res.data.data);
            } else {
                setFeedback({
                    type: 'error',
                    text: res.data.message ?? `Surat Kontrol / SPRI ${nomor} tidak ditemukan.`,
                });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal menghubungi server untuk melihat detail.' });
        } finally {
            setLoadingDetail(null);
        }
    };

    const handleCariSep = async (e: FormEvent) => {
        e.preventDefault();
        const nomor = cariNoSep.trim();
        if (!nomor) return;
        setLoadingCariSep(true);
        setFeedback(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/surat-kontrol/cari-sep', { noSep: nomor });
            if (res.ok && res.data.ok && res.data.data) {
                setSepModalData(res.data.data);
            } else {
                setFeedback({
                    type: 'error',
                    text: res.data.message ?? `SEP ${nomor} tidak ditemukan.`,
                });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal menghubungi server untuk mencari SEP.' });
        } finally {
            setLoadingCariSep(false);
        }
    };

    const openCreateSk = (noSepAsal?: string) => {
        setFormMode('sk_insert');
        setFormItem(noSepAsal ? { noSepAsalKontrol: noSepAsal } : null);
        setFormOpen(true);
    };

    const openCreateSpri = () => {
        setFormMode('spri_insert');
        setFormItem(null);
        setFormOpen(true);
    };

    const openEdit = (item: SuratKontrolItem) => {
        if (isTerbitSep(item.terbitSEP)) {
            setFeedback({
                type: 'error',
                text: 'Surat Kontrol / SPRI yang sudah dipakai menerbitkan SEP tidak dapat diubah.',
            });
            return;
        }
        setFormMode(isSpriItem(item) ? 'spri_update' : 'sk_update');
        setFormItem(item);
        setFormOpen(true);
    };

    const handlePrint = (item: SuratKontrolItem) => {
        if (!item.noSuratKontrol) return;
        const no = encodeURIComponent(item.noSuratKontrol);
        if (isSpriItem(item)) {
            const noka = encodeURIComponent(item.noKartu ?? '');
            window.open(`/bpjs/vclaim/spri_print?noSuratKontrol=${no}&noKartu=${noka}`, '_blank', 'noopener');
        } else {
            window.open(`/bpjs/vclaim/suratkontrol_print?noSuratKontrol=${no}`, '_blank', 'noopener');
        }
    };

    const confirmDelete = () => {
        if (!deleteTarget?.noSuratKontrol) return;
        setDeleting(true);
        const nomor = deleteTarget.noSuratKontrol;
        router.delete('/bpjs/vclaim/surat-kontrol', {
            data: { noSuratKontrol: nomor },
            preserveScroll: true,
            onSuccess: () => {
                setDeleteTarget(null);
                setFeedback({ type: 'success', text: `Permintaan hapus ${nomor} telah diproses.` });
            },
            onError: () => {
                setFeedback({ type: 'error', text: `Gagal menghapus ${nomor}.` });
            },
            onFinish: () => setDeleting(false),
        });
    };

    const detailNoSurat = detailModal ? getNestedString(detailModal, 'noSuratKontrol') : null;
    const detailJnsKontrol = detailModal ? getNestedString(detailModal, 'jnsKontrol') : null;
    const detailIsSpri = detailJnsKontrol === '1';

    return (
        <AppLayout
            title="Surat Kontrol & SPRI VClaim"
            subtitle="Kelola Rencana Kontrol (v1 & v2 Form PRB), SPRI Rawat Inap, pencarian peserta, dan jadwal praktek dokter"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Surat Kontrol & SPRI' },
            ]}
        >
            <Head title="Surat Kontrol & SPRI" />

            <div className="space-y-4">
                {feedback && (
                    <div
                        className={`flex items-start justify-between gap-2 rounded-lg border px-3 py-2 text-xs ${
                            feedback.type === 'success'
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                        }`}
                    >
                        <div className="flex items-start gap-2">
                            {feedback.type === 'success' ? (
                                <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                            ) : (
                                <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                            )}
                            <span>{feedback.text}</span>
                        </div>
                        <button
                            type="button"
                            onClick={() => setFeedback(null)}
                            className="cursor-pointer rounded p-0.5 hover:bg-black/5 dark:hover:bg-white/10"
                            aria-label="Tutup pesan"
                        >
                            <XIcon className="h-3.5 w-3.5" />
                        </button>
                    </div>
                )}

                <PageCard
                    title="Manajemen Surat Kontrol & SPRI"
                    subtitle={
                        activeTab === 'daftar'
                            ? `${filtered.length} dari ${suratkontrols.length} surat ditampilkan`
                            : 'Bridging VClaim BPJS RencanaKontrol'
                    }
                    actions={
                        <div className="flex flex-wrap items-center gap-2">
                            <div className="flex flex-wrap gap-1 rounded-lg border border-slate-200 bg-slate-100 p-0.5 dark:border-slate-700 dark:bg-slate-800">
                                {MAIN_TABS.map((tab) => (
                                    <button
                                        key={tab.key}
                                        type="button"
                                        onClick={() => setActiveTab(tab.key)}
                                        className={`cursor-pointer rounded-md px-3 py-1.5 text-xs font-semibold transition ${
                                            activeTab === tab.key
                                                ? 'bg-white text-teal-700 shadow-sm dark:bg-slate-900 dark:text-teal-400'
                                                : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100'
                                        }`}
                                    >
                                        {tab.label}
                                    </button>
                                ))}
                            </div>
                            <Button type="button" variant="primary" size="sm" onClick={() => openCreateSk()}>
                                + Buat Surat Kontrol
                            </Button>
                            <Button type="button" variant="secondary" size="sm" onClick={openCreateSpri}>
                                + Buat SPRI
                            </Button>
                        </div>
                    }
                >
                    {activeTab === 'daftar' && (
                        <div className="space-y-4">
                            {/* KPI Summary */}
                            <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                                <button
                                    type="button"
                                    onClick={() => setJenisFilter('semua')}
                                    className={`cursor-pointer rounded-lg border p-3 text-left transition ${
                                        jenisFilter === 'semua'
                                            ? 'border-teal-500 bg-teal-50/70 ring-1 ring-teal-500 dark:border-teal-500 dark:bg-teal-950/30'
                                            : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-900/40'
                                    }`}
                                >
                                    <div className="text-[10px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                        Total Surat
                                    </div>
                                    <div className="mt-1 text-xl font-bold text-slate-900 dark:text-slate-100">
                                        {stats.total}
                                    </div>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setJenisFilter('sk')}
                                    className={`cursor-pointer rounded-lg border p-3 text-left transition ${
                                        jenisFilter === 'sk'
                                            ? 'border-sky-500 bg-sky-50/70 ring-1 ring-sky-500 dark:border-sky-500 dark:bg-sky-950/30'
                                            : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-900/40'
                                    }`}
                                >
                                    <div className="text-[10px] font-semibold uppercase tracking-wide text-sky-600 dark:text-sky-400">
                                        Surat Kontrol
                                    </div>
                                    <div className="mt-1 text-xl font-bold text-sky-700 dark:text-sky-300">
                                        {stats.sk}
                                    </div>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setJenisFilter('spri')}
                                    className={`cursor-pointer rounded-lg border p-3 text-left transition ${
                                        jenisFilter === 'spri'
                                            ? 'border-amber-500 bg-amber-50/70 ring-1 ring-amber-500 dark:border-amber-500 dark:bg-amber-950/30'
                                            : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-900/40'
                                    }`}
                                >
                                    <div className="text-[10px] font-semibold uppercase tracking-wide text-amber-600 dark:text-amber-400">
                                        SPRI (Ranap)
                                    </div>
                                    <div className="mt-1 text-xl font-bold text-amber-700 dark:text-amber-300">
                                        {stats.spri}
                                    </div>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setJenisFilter('terbit')}
                                    className={`cursor-pointer rounded-lg border p-3 text-left transition ${
                                        jenisFilter === 'terbit'
                                            ? 'border-emerald-500 bg-emerald-50/70 ring-1 ring-emerald-500 dark:border-emerald-500 dark:bg-emerald-950/30'
                                            : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-900/40'
                                    }`}
                                >
                                    <div className="text-[10px] font-semibold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">
                                        Sudah Terbit SEP
                                    </div>
                                    <div className="mt-1 text-xl font-bold text-emerald-700 dark:text-emerald-300">
                                        {stats.terbit}
                                    </div>
                                </button>
                            </div>

                            {/* Filter Tanggal */}
                            <form
                                onSubmit={submit}
                                className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4"
                            >
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Filter Tanggal
                                    <select
                                        className={`${riltInputClass} mt-1`}
                                        value={formatfilter}
                                        onChange={(e) => setFormatfilter(e.target.value)}
                                    >
                                        <option value="2">Tanggal Rencana Kontrol (2)</option>
                                        <option value="1">Tanggal Entri (1)</option>
                                    </select>
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tanggal Awal
                                    <div className="mt-1">
                                        <DateInput value={tanggalAwal} onChange={setTanggalAwal} required />
                                    </div>
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tanggal Akhir
                                    <div className="mt-1">
                                        <DateInput value={tanggalAkhir} onChange={setTanggalAkhir} required />
                                    </div>
                                </label>
                                <div className="flex items-end">
                                    <Button type="submit" variant="primary" loading={loadingList} className="w-full">
                                        <CalendarIcon className="h-3.5 w-3.5" />
                                        Tampilkan Data
                                    </Button>
                                </div>
                            </form>

                            {/* Quick Lookups */}
                            <div className="grid gap-3 lg:grid-cols-3">
                                <form
                                    onSubmit={(e) => {
                                        e.preventDefault();
                                        void openDetail(cariNoSurat);
                                    }}
                                    className="flex gap-2"
                                >
                                    <input
                                        type="text"
                                        className={`${riltInputClass} flex-1 font-mono`}
                                        value={cariNoSurat}
                                        onChange={(e) => setCariNoSurat(e.target.value)}
                                        placeholder="Cari No. Surat Kontrol / SPRI..."
                                    />
                                    <Button
                                        type="submit"
                                        variant="secondary"
                                        size="sm"
                                        loading={loadingDetail !== null && loadingDetail === cariNoSurat.trim()}
                                    >
                                        <SearchIcon className="h-3.5 w-3.5" />
                                        Detail
                                    </Button>
                                </form>

                                <form onSubmit={handleCariSep} className="flex gap-2">
                                    <input
                                        type="text"
                                        className={`${riltInputClass} flex-1 font-mono`}
                                        value={cariNoSep}
                                        onChange={(e) => setCariNoSep(e.target.value)}
                                        placeholder="Cek No. SEP untuk Rencana Kontrol..."
                                    />
                                    <Button type="submit" variant="secondary" size="sm" loading={loadingCariSep}>
                                        <SearchIcon className="h-3.5 w-3.5" />
                                        Cek SEP
                                    </Button>
                                </form>

                                <div className="flex gap-2">
                                    <input
                                        type="search"
                                        className={`${riltInputClass} flex-1`}
                                        value={search}
                                        onChange={(e) => setSearch(e.target.value)}
                                        placeholder="Saring nama / noka / poli / dokter..."
                                    />
                                    {hasLocalFilter && (
                                        <Button
                                            type="button"
                                            variant="secondary"
                                            size="sm"
                                            onClick={() => {
                                                setSearch('');
                                                setJenisFilter('semua');
                                            }}
                                        >
                                            Reset
                                        </Button>
                                    )}
                                </div>
                            </div>

                            {errorMsg && (
                                <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                    <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                                    <span>{errorMsg}</span>
                                </div>
                            )}

                            {/* Table */}
                            <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                <table className="w-full min-w-[900px] text-left text-xs">
                                    <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        <tr>
                                            <th
                                                className="cursor-pointer border-b border-slate-200 px-3 py-2 font-semibold select-none dark:border-slate-700"
                                                onClick={() => toggleSort('noSuratKontrol')}
                                            >
                                                No. Surat / Jenis {renderSortIndicator('noSuratKontrol')}
                                            </th>
                                            <th
                                                className="cursor-pointer border-b border-slate-200 px-3 py-2 font-semibold select-none dark:border-slate-700"
                                                onClick={() => toggleSort('tglRencanaKontrol')}
                                            >
                                                Tgl Rencana {renderSortIndicator('tglRencanaKontrol')}
                                            </th>
                                            <th
                                                className="cursor-pointer border-b border-slate-200 px-3 py-2 font-semibold select-none dark:border-slate-700"
                                                onClick={() => toggleSort('nama')}
                                            >
                                                Peserta {renderSortIndicator('nama')}
                                            </th>
                                            <th
                                                className="cursor-pointer border-b border-slate-200 px-3 py-2 font-semibold select-none dark:border-slate-700"
                                                onClick={() => toggleSort('namaPoliTujuan')}
                                            >
                                                Poli / Dokter {renderSortIndicator('namaPoliTujuan')}
                                            </th>
                                            <th
                                                className="cursor-pointer border-b border-slate-200 px-3 py-2 font-semibold select-none dark:border-slate-700"
                                                onClick={() => toggleSort('noSepAsalKontrol')}
                                            >
                                                SEP Asal {renderSortIndicator('noSepAsalKontrol')}
                                            </th>
                                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                                Status SEP
                                            </th>
                                            <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {filtered.map((item, idx) => {
                                            const spri = isSpriItem(item);
                                            const terbit = isTerbitSep(item.terbitSEP);
                                            return (
                                                <tr
                                                    key={`${item.noSuratKontrol}-${idx}`}
                                                    className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                                >
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        <div className="flex items-center gap-1">
                                                            <span className="font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                                {item.noSuratKontrol ?? '-'}
                                                            </span>
                                                            {item.noSuratKontrol && (
                                                                <CopyButton value={item.noSuratKontrol} label="No. Surat" />
                                                            )}
                                                        </div>
                                                        <Badge variant={spri ? 'warning' : 'info'} className="mt-0.5">
                                                            {spri ? 'SPRI' : 'Surat Kontrol'}
                                                        </Badge>
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        <div>
                                                            {item.tglRencanaKontrol
                                                                ? formatTanggalIndonesia(item.tglRencanaKontrol)
                                                                : '-'}
                                                        </div>
                                                        {item.tglTerbitKontrol && (
                                                            <div className="text-[10px] text-slate-400">
                                                                Terbit: {formatTanggalIndonesia(item.tglTerbitKontrol)}
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        <div className="font-semibold text-slate-800 dark:text-slate-100">
                                                            {item.nama ?? '-'}
                                                        </div>
                                                        <div className="font-mono text-[10px] text-slate-500">
                                                            {item.noKartu ?? '-'}
                                                        </div>
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        <div>{item.namaPoliTujuan ?? item.poliTujuan ?? '-'}</div>
                                                        <div className="text-[10px] text-slate-500">
                                                            {item.namaDokter ?? '-'}
                                                        </div>
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                                        <div className="flex items-center gap-1">
                                                            <span>{item.noSepAsalKontrol ?? '-'}</span>
                                                            {item.noSepAsalKontrol && (
                                                                <CopyButton value={item.noSepAsalKontrol} label="No. SEP" />
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        <Badge variant={terbit ? 'success' : 'neutral'}>
                                                            {terbit ? 'Sudah Terbit SEP' : 'Belum'}
                                                        </Badge>
                                                    </td>
                                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                        {item.noSuratKontrol && (
                                                            <div className="flex items-center justify-center gap-1">
                                                                <Button
                                                                    type="button"
                                                                    size="xs"
                                                                    variant="secondary"
                                                                    loading={loadingDetail === item.noSuratKontrol}
                                                                    onClick={() => void openDetail(item.noSuratKontrol!)}
                                                                    title="Lihat Detail"
                                                                >
                                                                    <EyeIcon className="h-3.5 w-3.5" />
                                                                </Button>
                                                                <Button
                                                                    type="button"
                                                                    size="xs"
                                                                    variant="secondary"
                                                                    onClick={() => openEdit(item)}
                                                                    disabled={terbit}
                                                                    title={
                                                                        terbit
                                                                            ? 'Tidak dapat diubah karena sudah terbit SEP'
                                                                            : 'Edit'
                                                                    }
                                                                >
                                                                    <PencilIcon className="h-3.5 w-3.5" />
                                                                </Button>
                                                                <Button
                                                                    type="button"
                                                                    size="xs"
                                                                    variant="secondary"
                                                                    onClick={() => handlePrint(item)}
                                                                    title="Cetak PDF"
                                                                >
                                                                    <PrinterIcon className="h-3.5 w-3.5" />
                                                                </Button>
                                                                <Button
                                                                    type="button"
                                                                    size="xs"
                                                                    variant="danger"
                                                                    onClick={() => setDeleteTarget(item)}
                                                                    disabled={terbit}
                                                                    title={
                                                                        terbit
                                                                            ? 'Tidak dapat dihapus karena sudah terbit SEP'
                                                                            : 'Hapus'
                                                                    }
                                                                >
                                                                    <Trash2Icon className="h-3.5 w-3.5" />
                                                                </Button>
                                                            </div>
                                                        )}
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                        {filtered.length === 0 && (
                                            <tr>
                                                <td colSpan={7} className="p-4">
                                                    <EmptyState
                                                        icon={<SearchXIcon className="h-5 w-5" />}
                                                        title={
                                                            hasLocalFilter
                                                                ? 'Tidak ada data sesuai filter lokal'
                                                                : 'Belum ada data Surat Kontrol / SPRI'
                                                        }
                                                        description={
                                                            hasLocalFilter
                                                                ? 'Ubah kata kunci pencarian atau reset filter jenis.'
                                                                : 'Pilih rentang tanggal lalu klik Tampilkan Data untuk memuat dari VClaim BPJS.'
                                                        }
                                                    />
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {activeTab === 'peserta' && (
                        <SuratKontrolPesertaTab
                            onDetail={(item) => item.noSuratKontrol && void openDetail(item.noSuratKontrol)}
                            onEdit={openEdit}
                            onDelete={(item) => setDeleteTarget(item)}
                            onPrint={handlePrint}
                        />
                    )}

                    {activeTab === 'jadwal' && <SuratKontrolJadwalTab defaultDate={tanggalAwal} />}
                </PageCard>
            </div>

            {/* Detail Modal */}
            <Modal
                open={detailModal !== null}
                onClose={() => setDetailModal(null)}
                title={
                    detailIsSpri
                        ? `Detail SPRI ${detailNoSurat ?? ''}`
                        : `Detail Surat Kontrol ${detailNoSurat ?? ''}`
                }
                size="lg"
                footer={
                    <>
                        {detailNoSurat && (
                            <Button
                                type="button"
                                variant="secondary"
                                size="sm"
                                onClick={() =>
                                    handlePrint({
                                        noSuratKontrol: detailNoSurat,
                                        jnsKontrol: detailJnsKontrol,
                                        noKartu: getNestedString(detailModal!, 'sep.peserta.noKartu'),
                                    })
                                }
                            >
                                <PrinterIcon className="h-3.5 w-3.5" />
                                Cetak PDF
                            </Button>
                        )}
                        <Button type="button" variant="primary" size="sm" onClick={() => setDetailModal(null)}>
                            Tutup
                        </Button>
                    </>
                }
            >
                {detailModal && (
                    <div className="space-y-4">
                        <div className="flex gap-1 rounded-lg border border-slate-200 bg-slate-100 p-0.5 dark:border-slate-700 dark:bg-slate-800">
                            <button
                                type="button"
                                onClick={() => setDetailTab('ringkasan')}
                                className={`flex-1 cursor-pointer rounded-md px-3 py-1.5 text-xs font-semibold ${
                                    detailTab === 'ringkasan'
                                        ? 'bg-white text-teal-700 shadow-sm dark:bg-slate-900 dark:text-teal-400'
                                        : 'text-slate-600 dark:text-slate-400'
                                }`}
                            >
                                Ringkasan
                            </button>
                            <button
                                type="button"
                                onClick={() => setDetailTab('json')}
                                className={`flex-1 cursor-pointer rounded-md px-3 py-1.5 text-xs font-semibold ${
                                    detailTab === 'json'
                                        ? 'bg-white text-teal-700 shadow-sm dark:bg-slate-900 dark:text-teal-400'
                                        : 'text-slate-600 dark:text-slate-400'
                                }`}
                            >
                                JSON Mentah
                            </button>
                        </div>

                        {detailTab === 'ringkasan' ? (
                            <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                                <DetailRow label="No. Surat Kontrol / SPRI" value={getNestedString(detailModal, 'noSuratKontrol')} mono />
                                <DetailRow label="Jenis Kontrol" value={getNestedString(detailModal, 'namaJnsKontrol') ?? (detailIsSpri ? 'SPRI' : 'Surat Kontrol')} />
                                <DetailRow label="Tgl Rencana Kontrol" value={getNestedString(detailModal, 'tglRencanaKontrol')} />
                                <DetailRow label="Tgl Terbit" value={getNestedString(detailModal, 'tglTerbit')} />
                                <DetailRow label="Poli Tujuan" value={getNestedString(detailModal, 'namaPoliTujuan')} />
                                <DetailRow label="Dokter Tujuan" value={getNestedString(detailModal, 'namaDokter')} />
                                <DetailRow label="Dokter Pembuat" value={getNestedString(detailModal, 'namaDokterPembuat')} />
                                <DetailRow label="No. SEP Asal" value={getNestedString(detailModal, 'sep.noSep')} mono />
                                <DetailRow label="Tgl SEP Asal" value={getNestedString(detailModal, 'sep.tglSep')} />
                                <DetailRow label="Diagnosa SEP" value={getNestedString(detailModal, 'sep.diagnosa')} />
                                <DetailRow label="Nama Peserta" value={getNestedString(detailModal, 'sep.peserta.nama')} />
                                <DetailRow label="No. Kartu BPJS" value={getNestedString(detailModal, 'sep.peserta.noKartu')} mono />
                            </div>
                        ) : (
                            <pre className="max-h-96 overflow-auto rounded-lg border border-slate-200 bg-slate-950 p-3 text-[11px] text-emerald-300 dark:border-slate-700">
                                {JSON.stringify(detailModal, null, 2)}
                            </pre>
                        )}
                    </div>
                )}
            </Modal>

            {/* Cek SEP Modal */}
            <Modal
                open={sepModalData !== null}
                onClose={() => setSepModalData(null)}
                title={`Info SEP untuk Rencana Kontrol`}
                size="lg"
                footer={
                    <>
                        {sepModalData && getNestedString(sepModalData, 'noSep') && (
                            <Button
                                type="button"
                                variant="primary"
                                size="sm"
                                onClick={() => {
                                    const noSep = getNestedString(sepModalData, 'noSep') ?? '';
                                    setSepModalData(null);
                                    openCreateSk(noSep);
                                }}
                            >
                                + Buat Surat Kontrol dari SEP Ini
                            </Button>
                        )}
                        <Button type="button" variant="secondary" size="sm" onClick={() => setSepModalData(null)}>
                            Tutup
                        </Button>
                    </>
                }
            >
                {sepModalData && (
                    <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                        <DetailRow label="No. SEP" value={getNestedString(sepModalData, 'noSep')} mono />
                        <DetailRow label="Tgl SEP" value={getNestedString(sepModalData, 'tglSep')} />
                        <DetailRow label="Jenis Pelayanan" value={getNestedString(sepModalData, 'jnsPelayanan')} />
                        <DetailRow label="Poli" value={getNestedString(sepModalData, 'poli')} />
                        <DetailRow label="Diagnosa" value={getNestedString(sepModalData, 'diagnosa')} />
                        <DetailRow label="Nama Peserta" value={getNestedString(sepModalData, 'peserta.nama')} />
                        <DetailRow label="No. Kartu BPJS" value={getNestedString(sepModalData, 'peserta.noKartu')} mono />
                        <DetailRow label="Tgl Lahir" value={getNestedString(sepModalData, 'peserta.tglLahir')} />
                        <DetailRow label="Jenis Kelamin" value={getNestedString(sepModalData, 'peserta.kelamin')} />
                        <DetailRow label="Hak Kelas" value={getNestedString(sepModalData, 'peserta.hakKelas')} />
                        <DetailRow label="Asal Faskes / Perujuk" value={getNestedString(sepModalData, 'provPerujuk.nmProviderPerujuk')} />
                        <DetailRow label="No. Rujukan" value={getNestedString(sepModalData, 'provPerujuk.noRujukan')} mono />
                    </div>
                )}
            </Modal>

            {/* Form Insert / Update Modal */}
            <SuratKontrolFormModal
                open={formOpen}
                mode={formMode}
                initialItem={formItem}
                defaultDate={tanggalAwal}
                onClose={() => setFormOpen(false)}
                onSaved={(message) => {
                    setFeedback({ type: 'success', text: message });
                    if (activeTab === 'daftar') {
                        reloadList();
                    }
                }}
            />

            {/* Delete Confirm */}
            <ConfirmDialog
                open={deleteTarget !== null}
                onClose={() => !deleting && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleting}
                variant="danger"
                title="Hapus Surat Kontrol / SPRI?"
                description={`Surat ${deleteTarget?.noSuratKontrol ?? ''} akan dihapus dari VClaim BPJS. Pastikan surat ini belum digunakan untuk menerbitkan SEP.`}
                confirmLabel="Ya, Hapus"
            />
        </AppLayout>
    );
}
