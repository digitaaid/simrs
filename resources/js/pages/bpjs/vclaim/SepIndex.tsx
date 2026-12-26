import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    BedDoubleIcon,
    CalendarIcon,
    CheckCircle2Icon,
    ExternalLinkIcon,
    EyeIcon,
    PencilIcon,
    PrinterIcon,
    SearchIcon,
    SearchXIcon,
    StethoscopeIcon,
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
import { SepFingerPrintTab } from './components/SepFingerPrintTab';
import { SepFormModal, SepFormMode } from './components/SepFormModal';
import { SepJasaRaharjaTab } from './components/SepJasaRaharjaTab';
import { SepListPulangTab } from './components/SepListPulangTab';
import { SepPersetujuanTab } from './components/SepPersetujuanTab';
import {
    CopyButton,
    DetailRow,
    formatKelasRawat,
    getNestedString,
    isPulang,
    isRawatInap,
    postJson,
    SepItem,
} from './components/SepShared';

type Props = {
    filters: { tanggal: string; jenispelayanan: string };
    kunjungans: SepItem[];
    errorMsg: string | null;
    defaultPpkPelayanan?: string;
};

type MainTab = 'daftar' | 'persetujuan' | 'list_pulang' | 'jasa_raharja' | 'fingerprint';
type DetailTab = 'ringkasan' | 'internal' | 'inacbg' | 'json';
type StatusFilter = 'semua' | 'belum_pulang' | 'sudah_pulang';
type SortKey = 'noSep' | 'tglSep' | 'nama' | 'tglPlgSep' | 'poli';
type SortDir = 'asc' | 'desc';

const MAIN_TABS: { key: MainTab; label: string }[] = [
    { key: 'daftar', label: 'Daftar SEP' },
    { key: 'persetujuan', label: 'Pengajuan & Persetujuan' },
    { key: 'list_pulang', label: 'List Tgl Pulang' },
    { key: 'jasa_raharja', label: 'Jasa Raharja & KLL' },
    { key: 'fingerprint', label: 'Finger Print' },
];

export default function SepIndex({
    filters,
    kunjungans,
    errorMsg,
    defaultPpkPelayanan = '',
}: Props) {
    const [activeTab, setActiveTab] = useState<MainTab>('daftar');
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState<StatusFilter>('semua');
    const [sortKey, setSortKey] = useState<SortKey>('noSep');
    const [sortDir, setSortDir] = useState<SortDir>('asc');
    const [cariNoSep, setCariNoSep] = useState('');
    const [cariNoRujukan, setCariNoRujukan] = useState('');
    const [loadingList, setLoadingList] = useState(false);
    const [loadingDetailSep, setLoadingDetailSep] = useState<string | null>(null);
    const [loadingRujukan, setLoadingRujukan] = useState(false);
    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    // Detail modal state
    const [detailModal, setDetailModal] = useState<Record<string, unknown> | null>(null);
    const [detailTab, setDetailTab] = useState<DetailTab>('ringkasan');
    const [internalItems, setInternalItems] = useState<Record<string, unknown>[]>([]);
    const [internalLoading, setInternalLoading] = useState(false);
    const [internalError, setInternalError] = useState<string | null>(null);
    const [deletingInternalKey, setDeletingInternalKey] = useState<string | null>(null);
    const [inacbgData, setInacbgData] = useState<Record<string, unknown> | null>(null);
    const [inacbgLoading, setInacbgLoading] = useState(false);
    const [inacbgError, setInacbgError] = useState<string | null>(null);

    // Insert/Update modal state
    const [sepFormOpen, setSepFormOpen] = useState(false);
    const [sepFormMode, setSepFormMode] = useState<SepFormMode>('insert');
    const [sepFormDetail, setSepFormDetail] = useState<Record<string, unknown> | null>(null);

    // Pulang modal state
    const [pulangModal, setPulangModal] = useState(false);

    // Delete confirm state
    const [deleteTarget, setDeleteTarget] = useState<SepItem | null>(null);
    const [deleting, setDeleting] = useState(false);

    const pulangForm = useForm({
        noSep: '',
        statusPulang: '1',
        tglPulang: filters.tanggal,
        noSuratMeninggal: '',
        tglMeninggal: '',
        noLPManual: '',
    });

    const stats = useMemo(() => {
        const total = kunjungans.length;
        const sudahPulang = kunjungans.filter((k) => isPulang(k.tglPlgSep)).length;
        const belumPulang = total - sudahPulang;
        return { total, sudahPulang, belumPulang };
    }, [kunjungans]);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        const rows = kunjungans.filter((k) => {
            if (statusFilter === 'sudah_pulang' && !isPulang(k.tglPlgSep)) return false;
            if (statusFilter === 'belum_pulang' && isPulang(k.tglPlgSep)) return false;
            if (!q) return true;
            return `${k.noSep ?? ''} ${k.noKartu ?? ''} ${k.nama ?? ''} ${k.poli ?? ''} ${k.poliNama ?? ''} ${k.diagnosa ?? ''} ${k.noRujukan ?? ''}`
                .toLowerCase()
                .includes(q);
        });

        return [...rows].sort((a, b) => {
            const valA = String(sortKey === 'poli' ? (a.poliNama ?? a.poli ?? '') : (a[sortKey] ?? '')).toLowerCase();
            const valB = String(sortKey === 'poli' ? (b.poliNama ?? b.poli ?? '') : (b[sortKey] ?? '')).toLowerCase();
            if (valA === valB) return 0;
            const cmp = valA.localeCompare(valB, 'id');
            return sortDir === 'asc' ? cmp : -cmp;
        });
    }, [kunjungans, search, statusFilter, sortKey, sortDir]);

    const hasLocalFilter = search.trim() !== '' || statusFilter !== 'semua';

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

    const submit = (e: FormEvent) => {
        e.preventDefault();
        if (!tanggal) return;
        setFeedback(null);
        setLoadingList(true);
        router.get(
            '/bpjs/vclaim/sep',
            { tanggal, jenispelayanan },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => setLoadingList(false),
            },
        );
    };

    const openDetailWithData = (detail: Record<string, unknown>, initialTab: DetailTab = 'ringkasan') => {
        setDetailModal(detail);
        setDetailTab(initialTab);
        setInternalItems([]);
        setInternalError(null);
        setInacbgData(null);
        setInacbgError(null);
    };

    const viewDetail = async (noSep: string, openEditAfter = false) => {
        const trimmed = noSep.trim();
        if (!trimmed) {
            setFeedback({ type: 'error', text: 'Masukkan nomor SEP yang ingin dicek.' });
            return;
        }

        setFeedback(null);
        setLoadingDetailSep(trimmed);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/detail', { noSep: trimmed });

            if (data.ok && data.detail) {
                if (openEditAfter) {
                    setSepFormMode('update');
                    setSepFormDetail(data.detail);
                    setSepFormOpen(true);
                } else {
                    openDetailWithData(data.detail, 'ringkasan');
                }
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'Detail SEP tidak ditemukan.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal memuat detail SEP dari server. Silakan coba lagi.' });
        } finally {
            setLoadingDetailSep(null);
        }
    };

    const cekLastByRujukan = async (e: FormEvent) => {
        e.preventDefault();
        const trimmed = cariNoRujukan.trim();
        if (!trimmed) {
            setFeedback({ type: 'error', text: 'Masukkan nomor rujukan terlebih dahulu.' });
            return;
        }
        setFeedback(null);
        setLoadingRujukan(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/last-by-rujukan', { noRujukan: trimmed });
            if (data.ok && data.detail) {
                openDetailWithData(data.detail, 'ringkasan');
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'SEP terakhir untuk rujukan tersebut tidak ditemukan.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal mencari SEP terakhir berdasarkan nomor rujukan.' });
        } finally {
            setLoadingRujukan(false);
        }
    };

    const loadInternal = async (noSep: string) => {
        setInternalLoading(true);
        setInternalError(null);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/sep/internal', { noSep });
            if (data.ok) {
                setInternalItems(data.items ?? []);
            } else {
                setInternalItems([]);
                setInternalError(data.message ?? 'Data SEP Internal tidak ditemukan.');
            }
        } catch {
            setInternalError('Gagal memuat data SEP Internal.');
        } finally {
            setInternalLoading(false);
        }
    };

    const deleteInternal = async (noSep: string, item: Record<string, unknown>) => {
        const noSurat = String(item.nosurat ?? item.noSurat ?? '');
        const tglRujukanInternal = String(item.tglrujukaninternal ?? item.tglRujukanInternal ?? '');
        const kdPoliTuj = String(item.kdpolituj ?? item.kdPoliTuj ?? '');
        if (!noSurat || !tglRujukanInternal || !kdPoliTuj) {
            setInternalError('Data SEP Internal tidak lengkap untuk dihapus.');
            return;
        }
        const key = `${noSurat}-${kdPoliTuj}`;
        setDeletingInternalKey(key);
        setInternalError(null);
        try {
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(
                '/bpjs/vclaim/sep/internal',
                { noSep, noSurat, tglRujukanInternal, kdPoliTuj },
                'DELETE',
            );
            if (ok && data.ok) {
                await loadInternal(noSep);
            } else {
                setInternalError(data.message ?? 'Gagal menghapus SEP Internal.');
            }
        } catch {
            setInternalError('Gagal menghapus SEP Internal.');
        } finally {
            setDeletingInternalKey(null);
        }
    };

    const loadInacbg = async (noSep: string) => {
        setInacbgLoading(true);
        setInacbgError(null);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/sep/inacbg', { noSep });
            if (data.ok && data.data) {
                setInacbgData(data.data);
            } else {
                setInacbgData(null);
                setInacbgError(data.message ?? 'Data integrasi INACBG 4.1 tidak ditemukan.');
            }
        } catch {
            setInacbgError('Gagal memuat data integrasi INACBG 4.1.');
        } finally {
            setInacbgLoading(false);
        }
    };

    const switchDetailTab = (tab: DetailTab) => {
        setDetailTab(tab);
        const noSep = detailModal ? getNestedString(detailModal, 'noSep') : null;
        if (!noSep) return;
        if (tab === 'internal' && internalItems.length === 0 && !internalLoading && !internalError) {
            void loadInternal(noSep);
        }
        if (tab === 'inacbg' && !inacbgData && !inacbgLoading && !inacbgError) {
            void loadInacbg(noSep);
        }
    };

    const openInsertModal = () => {
        setSepFormMode('insert');
        setSepFormDetail(null);
        setSepFormOpen(true);
    };

    const openPulang = (item: SepItem) => {
        if (!item.noSep) return;
        pulangForm.clearErrors();
        pulangForm.setData({
            noSep: item.noSep,
            statusPulang: '1',
            tglPulang: isPulang(item.tglPlgSep) ? String(item.tglPlgSep) : tanggal,
            noSuratMeninggal: '',
            tglMeninggal: '',
            noLPManual: '',
        });
        setPulangModal(true);
    };

    const submitPulang = (e: FormEvent) => {
        e.preventDefault();
        pulangForm.post('/bpjs/vclaim/sep/update-pulang', {
            preserveScroll: true,
            onSuccess: () => setPulangModal(false),
        });
    };

    const confirmDelete = () => {
        if (!deleteTarget?.noSep) return;
        setDeleting(true);
        router.delete('/bpjs/vclaim/sep', {
            data: { noSep: deleteTarget.noSep },
            preserveScroll: true,
            onFinish: () => {
                setDeleting(false);
                setDeleteTarget(null);
            },
        });
    };

    const activeServiceLabel = filters.jenispelayanan === '1' ? 'Rawat Inap' : 'Rawat Jalan';

    const detailNoSep = detailModal ? getNestedString(detailModal, 'noSep') : null;
    const detailTglSep = detailModal ? getNestedString(detailModal, 'tglSep') : null;
    const detailJnsPelayanan = detailModal ? getNestedString(detailModal, 'jnsPelayanan') : null;
    const detailKelasRawat = detailModal ? getNestedString(detailModal, 'kelasRawat') : null;

    return (
        <AppLayout
            title="Manajemen SEP VClaim BPJS"
            subtitle="Fitur lengkap bridging SEP VClaim 2.0: Monitoring, Insert/Update/Delete, Internal, INACBG, Persetujuan, Tgl Pulang, Jasa Raharja & Finger Print"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'SEP' },
            ]}
        >
            <Head title="SEP VClaim BPJS" />

            <PageCard
                title="SEP VClaim BPJS 2.0"
                subtitle={
                    activeTab === 'daftar'
                        ? `${activeServiceLabel} · ${formatTanggalIndonesia(filters.tanggal)} · ${filtered.length} dari ${kunjungans.length} SEP ditampilkan`
                        : 'Referensi Bridging VClaim BPJS Kesehatan v2.0'
                }
                actions={
                    <Button size="sm" onClick={openInsertModal}>
                        + Buat SEP 2.0
                    </Button>
                }
            >
                {/* Navigasi Tab Modul SEP */}
                <div className="mb-4 flex gap-1.5 overflow-x-auto border-b border-slate-200 pb-2 dark:border-slate-700">
                    {MAIN_TABS.map((tab) => {
                        const active = activeTab === tab.key;
                        return (
                            <button
                                key={tab.key}
                                type="button"
                                onClick={() => setActiveTab(tab.key)}
                                className={`shrink-0 cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                                    active
                                        ? 'bg-teal-600 text-white shadow-xs dark:bg-teal-500'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white'
                                }`}
                            >
                                {tab.label}
                            </button>
                        );
                    })}
                </div>

                {/* Tab 1: Daftar SEP */}
                {activeTab === 'daftar' && (
                    <>
                        {/* Filter Utama, Cek No SEP & Cek Last SEP by Rujukan */}
                        <div className="mb-4 grid gap-3 xl:grid-cols-12">
                            <form
                                onSubmit={submit}
                                className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3 xl:col-span-6"
                            >
                                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    <label htmlFor="sep-tanggal">Tanggal SEP</label>
                                    <DateInput
                                        id="sep-tanggal"
                                        name="tanggal"
                                        className="mt-1 font-normal"
                                        value={tanggal}
                                        onChange={setTanggal}
                                        clearable={false}
                                        placeholder="Pilih tanggal SEP"
                                    />
                                </div>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Jenis Pelayanan
                                    <select
                                        className={`${riltInputClass} mt-1 font-normal`}
                                        value={jenispelayanan}
                                        onChange={(e) => setJenispelayanan(e.target.value)}
                                    >
                                        <option value="2">Rawat Jalan (2)</option>
                                        <option value="1">Rawat Inap (1)</option>
                                    </select>
                                </label>
                                <div className="flex items-end">
                                    <Button
                                        type="submit"
                                        loading={loadingList}
                                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                                        className="w-full"
                                    >
                                        Muat Daftar SEP
                                    </Button>
                                </div>
                            </form>

                            <form
                                onSubmit={(e) => {
                                    e.preventDefault();
                                    void viewDetail(cariNoSep);
                                }}
                                className="flex flex-col justify-end rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 xl:col-span-3"
                            >
                                <label
                                    htmlFor="cek-no-sep"
                                    className="text-xs font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    Cek Langsung No SEP
                                </label>
                                <div className="mt-1 flex gap-2">
                                    <input
                                        id="cek-no-sep"
                                        className={`${riltInputClass} font-mono`}
                                        value={cariNoSep}
                                        placeholder="No SEP..."
                                        onChange={(e) => setCariNoSep(e.target.value)}
                                    />
                                    <Button
                                        type="submit"
                                        variant="secondary"
                                        loading={loadingDetailSep !== null && loadingDetailSep === cariNoSep.trim()}
                                        icon={<EyeIcon className="h-3.5 w-3.5" />}
                                        className="shrink-0"
                                    >
                                        Cek
                                    </Button>
                                </div>
                            </form>

                            <form
                                onSubmit={cekLastByRujukan}
                                className="flex flex-col justify-end rounded-xl border border-slate-200 bg-slate-50/80 p-3 dark:border-slate-700 dark:bg-slate-800/40 xl:col-span-3"
                            >
                                <label
                                    htmlFor="cek-no-rujukan"
                                    className="text-xs font-semibold text-slate-700 dark:text-slate-200"
                                >
                                    SEP Terakhir by Rujukan
                                </label>
                                <div className="mt-1 flex gap-2">
                                    <input
                                        id="cek-no-rujukan"
                                        className={`${riltInputClass} font-mono`}
                                        value={cariNoRujukan}
                                        placeholder="No Rujukan..."
                                        onChange={(e) => setCariNoRujukan(e.target.value)}
                                    />
                                    <Button
                                        type="submit"
                                        variant="secondary"
                                        loading={loadingRujukan}
                                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                                        className="shrink-0"
                                    >
                                        Cari
                                    </Button>
                                </div>
                            </form>
                        </div>

                        {/* Feedback / Error Banners */}
                        {(errorMsg || feedback) && (
                            <div
                                role="alert"
                                className={`mb-4 flex items-start justify-between gap-3 rounded-xl border px-3.5 py-2.5 text-xs ${
                                    feedback?.type === 'success' && !errorMsg
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/70 dark:bg-emerald-950/40 dark:text-emerald-200'
                                        : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/70 dark:bg-rose-950/40 dark:text-rose-200'
                                }`}
                            >
                                <div className="flex items-start gap-2">
                                    {feedback?.type === 'success' && !errorMsg ? (
                                        <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
                                    ) : (
                                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                                    )}
                                    <span>{errorMsg ?? feedback?.text}</span>
                                </div>
                                {feedback && !errorMsg && (
                                    <button
                                        type="button"
                                        onClick={() => setFeedback(null)}
                                        aria-label="Tutup pesan"
                                        className="cursor-pointer rounded p-0.5 opacity-70 hover:opacity-100"
                                    >
                                        <XIcon className="h-3.5 w-3.5" />
                                    </button>
                                )}
                            </div>
                        )}

                        {/* Ringkasan KPI + Filter Cepat + Pencarian Lokal */}
                        {kunjungans.length > 0 && (
                            <div className="mb-3 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                                <div className="flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        onClick={() => setStatusFilter('semua')}
                                        className={`inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-medium transition ${
                                            statusFilter === 'semua'
                                                ? 'border-teal-500 bg-teal-50 text-teal-800 shadow-xs dark:border-teal-500/70 dark:bg-teal-950/50 dark:text-teal-200'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        <span>Semua SEP</span>
                                        <span className="rounded-full bg-slate-200/80 px-1.5 py-0.5 text-[10px] font-bold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                            {stats.total}
                                        </span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setStatusFilter('belum_pulang')}
                                        className={`inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-medium transition ${
                                            statusFilter === 'belum_pulang'
                                                ? 'border-amber-500 bg-amber-50 text-amber-800 shadow-xs dark:border-amber-500/70 dark:bg-amber-950/50 dark:text-amber-200'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        <span className="h-1.5 w-1.5 rounded-full bg-amber-500" />
                                        <span>Belum Pulang</span>
                                        <span className="rounded-full bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-900/60 dark:text-amber-300">
                                            {stats.belumPulang}
                                        </span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setStatusFilter('sudah_pulang')}
                                        className={`inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-medium transition ${
                                            statusFilter === 'sudah_pulang'
                                                ? 'border-emerald-500 bg-emerald-50 text-emerald-800 shadow-xs dark:border-emerald-500/70 dark:bg-emerald-950/50 dark:text-emerald-200'
                                                : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        <CheckCircle2Icon className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" />
                                        <span>Sudah Pulang</span>
                                        <span className="rounded-full bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">
                                            {stats.sudahPulang}
                                        </span>
                                    </button>
                                </div>

                                <div className="relative w-full lg:max-w-xs">
                                    <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                    <input
                                        className={`${riltInputClass} pl-8 ${search ? 'pr-8' : ''}`}
                                        value={search}
                                        placeholder="Saring SEP, nama, noka, poli, diagnosa..."
                                        onChange={(e) => setSearch(e.target.value)}
                                        aria-label="Saring data SEP di tabel"
                                    />
                                    {search && (
                                        <button
                                            type="button"
                                            onClick={() => setSearch('')}
                                            aria-label="Hapus kata kunci pencarian"
                                            className="absolute top-1/2 right-2 -translate-y-1/2 cursor-pointer rounded p-0.5 text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                        >
                                            <XIcon className="h-3.5 w-3.5" />
                                        </button>
                                    )}
                                </div>
                            </div>
                        )}

                        {/* Tabel SEP */}
                        <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[1040px] text-left text-xs">
                                <thead className="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                    <tr>
                                        <th className="w-10 border-b border-slate-200 px-2.5 py-2 text-center font-semibold dark:border-slate-700">
                                            No
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            <button
                                                type="button"
                                                onClick={() => toggleSort('noSep')}
                                                className="inline-flex cursor-pointer items-center uppercase hover:text-slate-800 dark:hover:text-slate-200"
                                            >
                                                No SEP
                                                {renderSortIndicator('noSep')}
                                            </button>
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            <button
                                                type="button"
                                                onClick={() => toggleSort('tglSep')}
                                                className="inline-flex cursor-pointer items-center uppercase hover:text-slate-800 dark:hover:text-slate-200"
                                            >
                                                Tgl SEP
                                                {renderSortIndicator('tglSep')}
                                            </button>
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            <button
                                                type="button"
                                                onClick={() => toggleSort('tglPlgSep')}
                                                className="inline-flex cursor-pointer items-center uppercase hover:text-slate-800 dark:hover:text-slate-200"
                                            >
                                                Tgl Pulang
                                                {renderSortIndicator('tglPlgSep')}
                                            </button>
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            <button
                                                type="button"
                                                onClick={() => toggleSort('nama')}
                                                className="inline-flex cursor-pointer items-center uppercase hover:text-slate-800 dark:hover:text-slate-200"
                                            >
                                                Nama Peserta
                                                {renderSortIndicator('nama')}
                                            </button>
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            No Kartu
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            Layanan / Kelas
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            <button
                                                type="button"
                                                onClick={() => toggleSort('poli')}
                                                className="inline-flex cursor-pointer items-center uppercase hover:text-slate-800 dark:hover:text-slate-200"
                                            >
                                                Poli
                                                {renderSortIndicator('poli')}
                                            </button>
                                        </th>
                                        <th className="border-b border-slate-200 px-2.5 py-2 font-semibold dark:border-slate-700">
                                            Diagnosa
                                        </th>
                                        <th className="w-[172px] border-b border-slate-200 px-2.5 py-2 text-center font-semibold dark:border-slate-700">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                    {filtered.map((item, idx) => {
                                        const ranap = isRawatInap(item.jnsPelayanan, filters.jenispelayanan);
                                        const kelasLabel = formatKelasRawat(item.kelasRawat);
                                        const pulang = isPulang(item.tglPlgSep);
                                        const isLoadingRow = Boolean(item.noSep && loadingDetailSep === item.noSep);

                                        return (
                                            <tr
                                                key={`${item.noSep ?? 'row'}-${idx}`}
                                                className="align-middle transition-colors hover:bg-slate-50/90 dark:hover:bg-slate-800/40"
                                            >
                                                <td className="px-2.5 py-2 text-center font-medium text-slate-400 dark:text-slate-500">
                                                    {idx + 1}
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2">
                                                    <div className="flex items-center gap-1">
                                                        <span className="font-mono text-[11px] font-semibold text-teal-700 dark:text-teal-400">
                                                            {item.noSep ?? '-'}
                                                        </span>
                                                        {item.noSep && <CopyButton value={item.noSep} label="No SEP" />}
                                                    </div>
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2 text-[11px] text-slate-700 dark:text-slate-200">
                                                    {item.tglSep ? formatTanggalIndonesia(item.tglSep) : '-'}
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2">
                                                    {pulang ? (
                                                        <Badge variant="success">
                                                            {formatTanggalIndonesia(item.tglPlgSep)}
                                                        </Badge>
                                                    ) : (
                                                        <Badge variant="warning">Belum pulang</Badge>
                                                    )}
                                                </td>
                                                <td className="max-w-[180px] truncate px-2.5 py-2 font-medium text-slate-800 dark:text-slate-100" title={item.nama ?? undefined}>
                                                    {item.nama ?? '-'}
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2">
                                                    <div className="flex items-center gap-1">
                                                        <span className="font-mono text-[11px] text-slate-600 dark:text-slate-300">
                                                            {item.noKartu ?? '-'}
                                                        </span>
                                                        {item.noKartu && (
                                                            <CopyButton value={item.noKartu} label="No Kartu" />
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2">
                                                    <div className="inline-flex items-center gap-1">
                                                        <Badge variant={ranap ? 'warning' : 'info'}>
                                                            {ranap ? (
                                                                <BedDoubleIcon className="h-3 w-3" />
                                                            ) : (
                                                                <StethoscopeIcon className="h-3 w-3" />
                                                            )}
                                                            {ranap ? 'RI' : 'RJ'}
                                                        </Badge>
                                                        {kelasLabel && (
                                                            <Badge variant="neutral">
                                                                {kelasLabel.replace(/^Kelas\s+/i, 'K')}
                                                            </Badge>
                                                        )}
                                                    </div>
                                                </td>
                                                <td
                                                    className="max-w-[160px] truncate px-2.5 py-2 text-[11px] text-slate-700 dark:text-slate-300"
                                                    title={
                                                        item.poliNama
                                                            ? `${item.poliNama}${item.poli ? ` (${item.poli})` : ''}`
                                                            : (item.poli ?? undefined)
                                                    }
                                                >
                                                    {item.poliNama && item.poliNama.trim() !== ''
                                                        ? item.poliNama
                                                        : item.poli && item.poli.trim() !== ''
                                                          ? item.poli
                                                          : '-'}
                                                </td>
                                                <td className="max-w-[200px] truncate px-2.5 py-2 text-[11px] text-slate-600 dark:text-slate-300" title={item.diagnosa ?? undefined}>
                                                    {item.diagnosa && item.diagnosa.trim() !== '' ? item.diagnosa : '-'}
                                                </td>
                                                <td className="whitespace-nowrap px-2.5 py-2 text-center">
                                                    {item.noSep ? (
                                                        <div className="inline-flex flex-nowrap items-center justify-center gap-1">
                                                            <button
                                                                type="button"
                                                                disabled={isLoadingRow}
                                                                onClick={() => void viewDetail(item.noSep!)}
                                                                title="Lihat Detail SEP"
                                                                aria-label={`Detail SEP ${item.noSep}`}
                                                                className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-sky-200/80 bg-sky-50 text-sky-700 transition hover:bg-sky-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-300 dark:hover:bg-sky-900/50"
                                                            >
                                                                {isLoadingRow ? (
                                                                    <span className="h-3.5 w-3.5 animate-spin rounded-full border-2 border-current border-t-transparent" />
                                                                ) : (
                                                                    <EyeIcon className="h-3.5 w-3.5" />
                                                                )}
                                                            </button>
                                                            <a
                                                                href={`/bpjs/vclaim/sep_print?noSep=${encodeURIComponent(item.noSep)}`}
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                title={`Cetak PDF SEP ${item.noSep}`}
                                                                aria-label={`Cetak PDF SEP ${item.noSep}`}
                                                                className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-teal-200/80 bg-teal-50 text-teal-700 transition hover:bg-teal-100 dark:border-teal-800/60 dark:bg-teal-950/40 dark:text-teal-300 dark:hover:bg-teal-900/50"
                                                            >
                                                                <PrinterIcon className="h-3.5 w-3.5" />
                                                            </a>
                                                            <button
                                                                type="button"
                                                                disabled={isLoadingRow}
                                                                onClick={() => void viewDetail(item.noSep!, true)}
                                                                title="Edit / Update SEP 2.0"
                                                                aria-label={`Edit SEP ${item.noSep}`}
                                                                className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-indigo-200/80 bg-indigo-50 text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-indigo-800/60 dark:bg-indigo-950/40 dark:text-indigo-300 dark:hover:bg-indigo-900/50"
                                                            >
                                                                <PencilIcon className="h-3.5 w-3.5" />
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => openPulang(item)}
                                                                title={
                                                                    pulang
                                                                        ? 'Ubah tanggal pulang SEP'
                                                                        : 'Input tanggal pulang SEP'
                                                                }
                                                                aria-label={`Tanggal pulang SEP ${item.noSep}`}
                                                                className={`inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border transition ${
                                                                    pulang
                                                                        ? 'border-emerald-200/80 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/50'
                                                                        : 'border-amber-200/80 bg-amber-50 text-amber-700 hover:bg-amber-100 dark:border-amber-800/60 dark:bg-amber-950/40 dark:text-amber-300 dark:hover:bg-amber-900/50'
                                                                }`}
                                                            >
                                                                <CalendarIcon className="h-3.5 w-3.5" />
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(item)}
                                                                title={`Hapus SEP ${item.noSep}`}
                                                                aria-label={`Hapus SEP ${item.noSep}`}
                                                                className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-rose-200/80 bg-rose-50 text-rose-700 transition hover:bg-rose-100 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                            >
                                                                <Trash2Icon className="h-3.5 w-3.5" />
                                                            </button>
                                                        </div>
                                                    ) : (
                                                        <span className="text-slate-400">-</span>
                                                    )}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                    {filtered.length === 0 && (
                                        <tr>
                                            <td colSpan={10} className="p-2">
                                                <EmptyState
                                                    icon={<SearchXIcon className="h-5 w-5" />}
                                                    title={
                                                        hasLocalFilter
                                                            ? 'Tidak ada SEP yang cocok dengan filter'
                                                            : 'Belum ada data SEP'
                                                    }
                                                    description={
                                                        hasLocalFilter
                                                            ? 'Coba ubah kata kunci pencarian atau pilih tab status lainnya.'
                                                            : `Tidak ditemukan data SEP ${activeServiceLabel} pada ${formatTanggalIndonesia(filters.tanggal)}.`
                                                    }
                                                    action={
                                                        hasLocalFilter ? (
                                                            <Button
                                                                variant="secondary"
                                                                size="sm"
                                                                onClick={() => {
                                                                    setSearch('');
                                                                    setStatusFilter('semua');
                                                                }}
                                                            >
                                                                Reset Filter Lokal
                                                            </Button>
                                                        ) : undefined
                                                    }
                                                />
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>

                        {filtered.length > 0 && (
                            <div className="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 dark:text-slate-400">
                                <span>
                                    Menampilkan{' '}
                                    <strong className="text-slate-700 dark:text-slate-200">{filtered.length}</strong>{' '}
                                    dari{' '}
                                    <strong className="text-slate-700 dark:text-slate-200">{kunjungans.length}</strong>{' '}
                                    SEP
                                </span>
                                <span className="hidden sm:inline">
                                    Klik judul kolom untuk mengurutkan · Klik Detail untuk lihat SEP Internal &amp; INACBG 4.1
                                </span>
                            </div>
                        )}
                    </>
                )}

                {activeTab === 'persetujuan' && <SepPersetujuanTab defaultTanggal={filters.tanggal} />}
                {activeTab === 'list_pulang' && <SepListPulangTab defaultTanggal={filters.tanggal} />}
                {activeTab === 'jasa_raharja' && <SepJasaRaharjaTab defaultTanggal={filters.tanggal} />}
                {activeTab === 'fingerprint' && (
                    <SepFingerPrintTab
                        defaultTanggal={filters.tanggal}
                        defaultPpkPelayanan={defaultPpkPelayanan}
                    />
                )}
            </PageCard>

            {/* Modal Detail SEP (Ringkasan / Internal / INACBG / JSON) */}
            <Modal
                open={detailModal !== null}
                onClose={() => setDetailModal(null)}
                title="Detail SEP VClaim BPJS"
                subtitle={
                    detailNoSep
                        ? `${detailNoSep}${detailTglSep ? ` · ${formatTanggalIndonesia(detailTglSep)}` : ''}`
                        : undefined
                }
                size="xl"
                footer={
                    <>
                        {detailModal && detailNoSep && (
                            <>
                                <Button
                                    variant="secondary"
                                    icon={<PencilIcon className="h-3.5 w-3.5" />}
                                    onClick={() => {
                                        const snapshot = detailModal;
                                        setDetailModal(null);
                                        setSepFormMode('update');
                                        setSepFormDetail(snapshot);
                                        setSepFormOpen(true);
                                    }}
                                >
                                    Update SEP 2.0
                                </Button>
                                <a
                                    href={`/bpjs/vclaim/sep_print?noSep=${encodeURIComponent(detailNoSep)}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg border border-teal-600 px-2.5 py-1 text-xs font-medium text-teal-700 transition hover:bg-teal-50 dark:border-teal-500 dark:text-teal-300 dark:hover:bg-teal-950/50 sm:min-h-7"
                                >
                                    <ExternalLinkIcon className="h-3.5 w-3.5" />
                                    Cetak SEP
                                </a>
                            </>
                        )}
                        <Button variant="secondary" onClick={() => setDetailModal(null)}>
                            Tutup
                        </Button>
                    </>
                }
            >
                {detailModal && (
                    <div className="space-y-4">
                        <div className="flex flex-wrap gap-1.5 border-b border-slate-200 pb-2 dark:border-slate-800">
                            {(
                                [
                                    ['ringkasan', 'Ringkasan'],
                                    ['internal', 'SEP Internal'],
                                    ['inacbg', 'INACBG 4.1'],
                                    ['json', 'JSON Mentah'],
                                ] as [DetailTab, string][]
                            ).map(([key, label]) => (
                                <button
                                    key={key}
                                    type="button"
                                    onClick={() => switchDetailTab(key)}
                                    className={`cursor-pointer rounded-lg px-2.5 py-1 text-xs font-semibold transition ${
                                        detailTab === key
                                            ? 'bg-teal-600 text-white dark:bg-teal-500'
                                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
                                    }`}
                                >
                                    {label}
                                </button>
                            ))}
                        </div>

                        {detailTab === 'ringkasan' && (
                            <div className="space-y-4">
                                <div className="flex flex-wrap items-center gap-2">
                                    {detailJnsPelayanan && (
                                        <Badge variant={isRawatInap(detailJnsPelayanan) ? 'warning' : 'info'}>
                                            {detailJnsPelayanan}
                                        </Badge>
                                    )}
                                    {detailKelasRawat && (
                                        <Badge variant="neutral">
                                            {formatKelasRawat(detailKelasRawat) ?? detailKelasRawat}
                                        </Badge>
                                    )}
                                    {getNestedString(detailModal, 'peserta.jnsPeserta') && (
                                        <Badge variant="brand">
                                            {getNestedString(detailModal, 'peserta.jnsPeserta')}
                                        </Badge>
                                    )}
                                </div>

                                <div>
                                    <h4 className="mb-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Informasi Peserta
                                    </h4>
                                    <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                        <DetailRow
                                            label="Nama Peserta"
                                            value={getNestedString(detailModal, 'peserta.nama')}
                                        />
                                        <DetailRow
                                            label="No Kartu BPJS"
                                            value={getNestedString(detailModal, 'peserta.noKartu')}
                                            mono
                                        />
                                        <DetailRow
                                            label="No Rekam Medis"
                                            value={getNestedString(detailModal, 'peserta.noMr')}
                                            mono
                                        />
                                        <DetailRow
                                            label="Tanggal Lahir"
                                            value={
                                                getNestedString(detailModal, 'peserta.tglLahir')
                                                    ? formatTanggalIndonesia(
                                                          getNestedString(detailModal, 'peserta.tglLahir'),
                                                      )
                                                    : null
                                            }
                                        />
                                        <DetailRow
                                            label="Jenis Kelamin"
                                            value={
                                                getNestedString(detailModal, 'peserta.kelamin') === 'L'
                                                    ? 'Laki-laki'
                                                    : getNestedString(detailModal, 'peserta.kelamin') === 'P'
                                                      ? 'Perempuan'
                                                      : getNestedString(detailModal, 'peserta.kelamin')
                                            }
                                        />
                                        <DetailRow
                                            label="Hak Kelas"
                                            value={getNestedString(detailModal, 'peserta.hakKelas')}
                                        />
                                    </div>
                                </div>

                                <div>
                                    <h4 className="mb-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                                        Informasi Pelayanan &amp; Rujukan
                                    </h4>
                                    <div className="grid gap-2 sm:grid-cols-2">
                                        <DetailRow label="No SEP" value={detailNoSep} mono />
                                        <DetailRow
                                            label="No Rujukan"
                                            value={getNestedString(detailModal, 'noRujukan')}
                                            mono
                                        />
                                        <DetailRow
                                            label="Poli / Spesialis"
                                            value={getNestedString(detailModal, 'poli')}
                                        />
                                        <DetailRow
                                            label="DPJP"
                                            value={getNestedString(detailModal, 'dpjp.nmDPJP')}
                                        />
                                        <div className="sm:col-span-2">
                                            <DetailRow
                                                label="Diagnosa"
                                                value={getNestedString(detailModal, 'diagnosa')}
                                            />
                                        </div>
                                        <DetailRow
                                            label="Penjamin / KLL"
                                            value={getNestedString(detailModal, 'penjamin')}
                                        />
                                        <DetailRow
                                            label="No Kontrol / SPRI"
                                            value={getNestedString(detailModal, 'kontrol.noSurat')}
                                            mono
                                        />
                                        <div className="sm:col-span-2">
                                            <DetailRow
                                                label="Catatan"
                                                value={getNestedString(detailModal, 'catatan')}
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {detailTab === 'internal' && (
                            <div className="space-y-3">
                                <div className="flex items-center justify-between">
                                    <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Daftar SEP Internal ({internalItems.length})
                                    </span>
                                    {detailNoSep && (
                                        <Button
                                            size="sm"
                                            variant="secondary"
                                            loading={internalLoading}
                                            onClick={() => void loadInternal(detailNoSep)}
                                        >
                                            Muat Ulang
                                        </Button>
                                    )}
                                </div>
                                {internalError && (
                                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                        {internalError}
                                    </div>
                                )}
                                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                    <table className="w-full text-left text-xs">
                                        <thead className="bg-slate-50 text-[10px] uppercase text-slate-500 dark:bg-slate-800">
                                            <tr>
                                                <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-700">
                                                    No Surat
                                                </th>
                                                <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-700">
                                                    Poli Tujuan / Asal
                                                </th>
                                                <th className="border-b border-slate-200 px-3 py-2 dark:border-slate-700">
                                                    Tgl Rujukan
                                                </th>
                                                <th className="border-b border-slate-200 px-3 py-2 text-center dark:border-slate-700">
                                                    Aksi
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                            {internalItems.map((it, i) => {
                                                const noSurat = String(it.nosurat ?? it.noSurat ?? '-');
                                                const kdPoli = String(it.kdpolituj ?? it.kdPoliTuj ?? '');
                                                const key = `${noSurat}-${kdPoli}`;
                                                return (
                                                    <tr key={`${key}-${i}`}>
                                                        <td className="font-mono px-3 py-2 font-semibold">
                                                            {noSurat}
                                                        </td>
                                                        <td className="px-3 py-2">
                                                            <div>{String(it.nmpolituj ?? kdPoli)}</div>
                                                            <div className="text-[10px] text-slate-500">
                                                                Asal: {String(it.nmpoliasal ?? it.kdpoliasal ?? '-')}
                                                            </div>
                                                        </td>
                                                        <td className="whitespace-nowrap px-3 py-2">
                                                            {String(it.tglrujukaninternal ?? it.tglRujukanInternal ?? '-')}
                                                        </td>
                                                        <td className="px-3 py-2 text-center">
                                                            {detailNoSep && (
                                                                <Button
                                                                    variant="danger"
                                                                    size="xs"
                                                                    loading={deletingInternalKey === key}
                                                                    onClick={() => void deleteInternal(detailNoSep, it)}
                                                                >
                                                                    Hapus
                                                                </Button>
                                                            )}
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                            {internalItems.length === 0 && !internalLoading && (
                                                <tr>
                                                    <td colSpan={4} className="p-4 text-center text-slate-500">
                                                        Tidak ada data SEP Internal.
                                                    </td>
                                                </tr>
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        )}

                        {detailTab === 'inacbg' && (
                            <div className="space-y-3">
                                <div className="flex items-center justify-between">
                                    <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Integrasi SEP dengan INACBG 4.1
                                    </span>
                                    {detailNoSep && (
                                        <Button
                                            size="sm"
                                            variant="secondary"
                                            loading={inacbgLoading}
                                            onClick={() => void loadInacbg(detailNoSep)}
                                        >
                                            Muat Ulang
                                        </Button>
                                    )}
                                </div>
                                {inacbgError && (
                                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                        {inacbgError}
                                    </div>
                                )}
                                {inacbgData ? (
                                    <pre className="max-h-72 overflow-auto whitespace-pre-wrap break-words rounded-lg border border-slate-200 bg-slate-50 p-3 font-mono text-[11px] text-slate-800 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                                        {JSON.stringify(inacbgData, null, 2)}
                                    </pre>
                                ) : (
                                    !inacbgLoading &&
                                    !inacbgError && (
                                        <div className="rounded-lg border border-slate-200 p-4 text-center text-xs text-slate-500 dark:border-slate-700">
                                            Belum ada data INACBG 4.1 untuk SEP ini.
                                        </div>
                                    )
                                )}
                            </div>
                        )}

                        {detailTab === 'json' && (
                            <pre className="max-h-96 overflow-auto whitespace-pre-wrap break-words rounded-lg border border-slate-200 bg-slate-50 p-3 font-mono text-[11px] text-slate-800 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(detailModal, null, 2)}
                            </pre>
                        )}
                    </div>
                )}
            </Modal>

            {/* Modal Insert / Update SEP 2.0 */}
            <SepFormModal
                open={sepFormOpen}
                mode={sepFormMode}
                defaultTanggal={filters.tanggal}
                defaultPpkPelayanan={defaultPpkPelayanan}
                defaultJnsPelayanan={filters.jenispelayanan}
                initialDetail={sepFormDetail}
                onClose={() => setSepFormOpen(false)}
                onSuccess={(message) => {
                    setFeedback({ type: 'success', text: message });
                    router.reload({ only: ['kunjungans'] });
                }}
            />

            {/* Modal Update Tanggal Pulang */}
            <Modal
                open={pulangModal}
                onClose={() => {
                    if (!pulangForm.processing) setPulangModal(false);
                }}
                title="Update Tanggal Pulang SEP"
                subtitle={pulangForm.data.noSep || undefined}
                size="sm"
                footer={
                    <>
                        <Button
                            variant="secondary"
                            onClick={() => setPulangModal(false)}
                            disabled={pulangForm.processing}
                        >
                            Batal
                        </Button>
                        <Button type="submit" form="form-update-pulang" loading={pulangForm.processing}>
                            Simpan Tanggal Pulang
                        </Button>
                    </>
                }
            >
                <form id="form-update-pulang" onSubmit={submitPulang} className="space-y-3">
                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        No SEP
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            readOnly
                            value={pulangForm.data.noSep}
                        />
                    </label>
                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Status Pulang
                        <select
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={pulangForm.data.statusPulang}
                            onChange={(e) => pulangForm.setData('statusPulang', e.target.value)}
                        >
                            <option value="1">Atas Persetujuan Dokter (1)</option>
                            <option value="3">Atas Permintaan Sendiri (3)</option>
                            <option value="4">Meninggal (4)</option>
                            <option value="5">Lain-lain (5)</option>
                        </select>
                    </label>
                    <div className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="pulang-tgl">Tanggal Pulang</label>
                        <DateInput
                            id="pulang-tgl"
                            name="tglPulang"
                            className="mt-1 font-normal"
                            value={pulangForm.data.tglPulang}
                            onChange={(val) => pulangForm.setData('tglPulang', val)}
                            clearable={false}
                            hasError={Boolean(pulangForm.errors.tglPulang)}
                            placeholder="Pilih tanggal pulang"
                        />
                    </div>
                    {pulangForm.data.statusPulang === '4' && (
                        <>
                            <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No Surat Meninggal
                                <input
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={pulangForm.data.noSuratMeninggal}
                                    onChange={(e) => pulangForm.setData('noSuratMeninggal', e.target.value)}
                                    required
                                />
                            </label>
                            <div className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                <label htmlFor="pulang-tgl-meninggal">Tanggal Meninggal</label>
                                <DateInput
                                    id="pulang-tgl-meninggal"
                                    name="tglMeninggal"
                                    className="mt-1 font-normal"
                                    value={pulangForm.data.tglMeninggal}
                                    onChange={(val) => pulangForm.setData('tglMeninggal', val)}
                                    clearable={false}
                                    hasError={Boolean(pulangForm.errors.tglMeninggal)}
                                    placeholder="Pilih tanggal meninggal"
                                />
                            </div>
                        </>
                    )}
                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        No LP Manual (Opsional)
                        <input
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={pulangForm.data.noLPManual}
                            onChange={(e) => pulangForm.setData('noLPManual', e.target.value)}
                            placeholder="Diisi jika SEP adalah KLL (min 5 karakter)"
                        />
                    </label>
                </form>
            </Modal>

            {/* Dialog Konfirmasi Hapus SEP */}
            <ConfirmDialog
                open={deleteTarget !== null}
                onClose={() => setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleting}
                variant="danger"
                title="Hapus SEP dari VClaim BPJS"
                confirmLabel="Ya, Hapus SEP"
                message={
                    deleteTarget ? (
                        <div className="space-y-2">
                            <p>Apakah Anda yakin ingin menghapus SEP berikut dari VClaim BPJS?</p>
                            <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs dark:border-rose-900/60 dark:bg-rose-950/40">
                                <div className="font-mono font-bold text-rose-700 dark:text-rose-300">
                                    {deleteTarget.noSep}
                                </div>
                                {deleteTarget.nama && (
                                    <div className="mt-0.5 text-slate-700 dark:text-slate-200">
                                        {deleteTarget.nama}
                                    </div>
                                )}
                            </div>
                            <p className="text-[11px] text-slate-500 dark:text-slate-400">
                                Tindakan ini langsung mengirim permintaan penghapusan ke server BPJS VClaim.
                            </p>
                        </div>
                    ) : null
                }
            />
        </AppLayout>
    );
}
