import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    PencilIcon,
    PillIcon,
    SearchIcon,
    Trash2Icon,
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
import { PrbFormModal, PrbFormMode } from './components/PrbFormModal';
import {
    BULAN_OPTIONS,
    CopyButton,
    DetailRow,
    getNestedString,
    postJson,
} from './components/SepShared';

type PrbObatItem = {
    kdObat?: string;
    nmObat?: string;
    signa1?: string;
    signa2?: string;
    jmlObat?: string;
};

type PrbItem = {
    noSRB?: string;
    noSEP?: string;
    tglSRB?: string;
    peserta?: { noKartu?: string; nama?: string; alamat?: string; email?: string };
    programPRB?: { kode?: string; nama?: string };
    DPJP?: { kode?: string; nama?: string };
    keterangan?: string;
    saran?: string;
    obat?: { obat?: PrbObatItem[] } | PrbObatItem[];
};

type PotensiPrbItem = Record<string, unknown>;

type Props = {
    filters: { tglMulai: string; tglAkhir: string };
    prbList: PrbItem[];
    errorMsg: string | null;
};

type MainTab = 'tanggal' | 'nomor' | 'potensi';

const MAIN_TABS: { key: MainTab; label: string; badge?: string }[] = [
    { key: 'tanggal', label: 'Daftar SRB (by Tanggal)' },
    { key: 'nomor', label: 'Cari by No. SRB & SEP' },
    { key: 'potensi', label: 'Rekap Potensi PRB', badge: 'New' },
];

function extractDetailObat(detail: Record<string, unknown>): PrbObatItem[] {
    const raw =
        detail.obat && typeof detail.obat === 'object' && 'obat' in (detail.obat as Record<string, unknown>)
            ? (detail.obat as Record<string, unknown>).obat
            : detail.obat;
    return Array.isArray(raw) ? (raw as PrbObatItem[]) : [];
}

function PrbSummaryBody({ detail }: { detail: Record<string, unknown> }) {
    const obatList = extractDetailObat(detail);
    return (
        <div className="space-y-4">
            <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                <DetailRow label="No. SRB" value={getNestedString(detail, 'noSRB')} mono />
                <DetailRow label="No. SEP" value={getNestedString(detail, 'noSEP')} mono />
                <DetailRow
                    label="Tanggal SRB"
                    value={
                        getNestedString(detail, 'tglSRB')
                            ? formatTanggalIndonesia(getNestedString(detail, 'tglSRB') ?? '')
                            : null
                    }
                />
                <DetailRow label="Nama Peserta" value={getNestedString(detail, 'peserta.nama')} />
                <DetailRow label="No. Kartu BPJS" value={getNestedString(detail, 'peserta.noKartu')} mono />
                <DetailRow
                    label="Program PRB"
                    value={
                        [getNestedString(detail, 'programPRB.kode'), getNestedString(detail, 'programPRB.nama')]
                            .filter(Boolean)
                            .join(' - ') || null
                    }
                />
                <DetailRow
                    label="DPJP"
                    value={
                        [getNestedString(detail, 'DPJP.kode'), getNestedString(detail, 'DPJP.nama')]
                            .filter(Boolean)
                            .join(' - ') || null
                    }
                />
                <DetailRow label="Email" value={getNestedString(detail, 'peserta.email')} />
                <DetailRow label="Alamat" value={getNestedString(detail, 'peserta.alamat')} />
            </div>

            <div className="grid gap-2 sm:grid-cols-2">
                <DetailRow label="Keterangan" value={getNestedString(detail, 'keterangan')} />
                <DetailRow label="Saran" value={getNestedString(detail, 'saran')} />
            </div>

            <div>
                <div className="mb-2 flex items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <PillIcon className="h-4 w-4 text-teal-600 dark:text-teal-400" />
                    <span>Daftar Obat PRB ({obatList.length})</span>
                </div>
                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-1.5 font-semibold dark:border-slate-700">
                                    Kode Obat
                                </th>
                                <th className="border-b border-slate-200 px-3 py-1.5 font-semibold dark:border-slate-700">
                                    Nama Obat
                                </th>
                                <th className="border-b border-slate-200 px-3 py-1.5 text-center font-semibold dark:border-slate-700">
                                    Signa
                                </th>
                                <th className="border-b border-slate-200 px-3 py-1.5 text-right font-semibold dark:border-slate-700">
                                    Jumlah
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {obatList.map((o, idx) => (
                                <tr key={`${o.kdObat}-${idx}`} className="border-b border-slate-100 last:border-b-0 dark:border-slate-800">
                                    <td className="px-3 py-1.5 font-mono text-[11px]">{o.kdObat ?? '-'}</td>
                                    <td className="px-3 py-1.5">{o.nmObat ?? '-'}</td>
                                    <td className="px-3 py-1.5 text-center font-mono">
                                        {o.signa1 ?? '-'} x {o.signa2 ?? '-'}
                                    </td>
                                    <td className="px-3 py-1.5 text-right font-mono">{o.jmlObat ?? '-'}</td>
                                </tr>
                            ))}
                            {obatList.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="px-3 py-4 text-center text-slate-500">
                                        Tidak ada data obat pada detail SRB.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}

export default function PrbIndex({ filters, prbList, errorMsg }: Props) {
    const [activeTab, setActiveTab] = useState<MainTab>('tanggal');

    // Tab 1: by Tanggal
    const [tglMulai, setTglMulai] = useState(filters.tglMulai);
    const [tglAkhir, setTglAkhir] = useState(filters.tglAkhir);

    // Tab 2: by No. SRB & No. SEP
    const [searchNoSrb, setSearchNoSrb] = useState('');
    const [searchNoSep, setSearchNoSep] = useState('');
    const [searchingNomor, setSearchingNomor] = useState(false);
    const [nomorResult, setNomorResult] = useState<Record<string, unknown> | null>(null);
    const [nomorTab, setNomorTab] = useState<'ringkasan' | 'json'>('ringkasan');

    // Tab 3: Potensi PRB
    const now = new Date();
    const [potensiTahun, setPotensiTahun] = useState(String(now.getFullYear()));
    const [potensiBulan, setPotensiBulan] = useState(String(now.getMonth() + 1));
    const [potensiList, setPotensiList] = useState<PotensiPrbItem[]>([]);
    const [loadingPotensi, setLoadingPotensi] = useState(false);
    const [potensiLoaded, setPotensiLoaded] = useState(false);

    // Feedback & modals
    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);
    const [detailModal, setDetailModal] = useState<Record<string, unknown> | null>(null);
    const [detailTab, setDetailTab] = useState<'ringkasan' | 'json'>('ringkasan');
    const [loadingDetailKey, setLoadingDetailKey] = useState<string | null>(null);

    const [formOpen, setFormOpen] = useState(false);
    const [formMode, setFormMode] = useState<PrbFormMode>('insert');
    const [formData, setFormData] = useState<Record<string, unknown> | null>(null);

    const [deleteTarget, setDeleteTarget] = useState<{ noSrb: string; noSep: string } | null>(null);
    const [deleting, setDeleting] = useState(false);

    const reloadTanggal = () => {
        if (!tglMulai || !tglAkhir) return;
        router.get(
            '/vclaim/prb',
            { tglMulai, tglAkhir },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const submitTanggal = (e: FormEvent) => {
        e.preventDefault();
        setFeedback(null);
        reloadTanggal();
    };

    const submitNomor = async (e: FormEvent) => {
        e.preventDefault();
        if (!searchNoSrb.trim() || !searchNoSep.trim()) {
            setFeedback({ type: 'error', text: 'No. SRB dan No. SEP wajib diisi.' });
            return;
        }
        setFeedback(null);
        setSearchingNomor(true);
        setNomorResult(null);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/vclaim/prb/action', {
                action: 'detail',
                noSrb: searchNoSrb.trim(),
                noSep: searchNoSep.trim(),
            });
            if (data.ok && data.detail) {
                setNomorResult(data.detail);
                setNomorTab('ringkasan');
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'Detail PRB tidak ditemukan.' });
            }
        } finally {
            setSearchingNomor(false);
        }
    };

    const submitPotensi = async (e: FormEvent) => {
        e.preventDefault();
        setFeedback(null);
        setLoadingPotensi(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                list?: PotensiPrbItem[];
            }>('/vclaim/prb/action', {
                action: 'potensi',
                tahun: potensiTahun.trim(),
                bulan: potensiBulan,
            });
            setPotensiLoaded(true);
            if (data.ok) {
                setPotensiList(Array.isArray(data.list) ? data.list : []);
                if (!data.list || data.list.length === 0) {
                    setFeedback({ type: 'success', text: data.message ?? 'Tidak ada peserta potensi PRB pada periode ini.' });
                }
            } else {
                setPotensiList([]);
                setFeedback({ type: 'error', text: data.message ?? 'Gagal memuat rekap potensi PRB.' });
            }
        } finally {
            setLoadingPotensi(false);
        }
    };

    const fetchDetail = async (noSrb: string, noSep: string, openAs: 'view' | 'edit') => {
        setFeedback(null);
        setLoadingDetailKey(`${openAs}:${noSrb}`);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                detail?: Record<string, unknown> | null;
            }>('/vclaim/prb/action', { action: 'detail', noSrb, noSep });
            if (data.ok && data.detail) {
                if (openAs === 'edit') {
                    setFormMode('update');
                    setFormData(data.detail);
                    setFormOpen(true);
                } else {
                    setDetailTab('ringkasan');
                    setDetailModal(data.detail);
                }
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'Detail PRB tidak ditemukan.' });
            }
        } finally {
            setLoadingDetailKey(null);
        }
    };

    const confirmDelete = async () => {
        if (!deleteTarget) return;
        setDeleting(true);
        setFeedback(null);
        try {
            const { data } = await postJson<{ ok?: boolean; message?: string }>('/vclaim/prb/action', {
                action: 'delete',
                noSrb: deleteTarget.noSrb,
                noSep: deleteTarget.noSep,
            });
            setFeedback({
                type: data.ok ? 'success' : 'error',
                text: data.message ?? (data.ok ? 'PRB berhasil dihapus.' : 'Gagal menghapus PRB.'),
            });
            if (data.ok) {
                setDetailModal(null);
                if (nomorResult && getNestedString(nomorResult, 'noSRB') === deleteTarget.noSrb) {
                    setNomorResult(null);
                }
                reloadTanggal();
            }
        } finally {
            setDeleting(false);
            setDeleteTarget(null);
        }
    };

    const potensiColumns =
        potensiList.length > 0
            ? Array.from(new Set(potensiList.flatMap((row) => Object.keys(row))))
            : [];

    return (
        <AppLayout
            title="PRB (Program Rujuk Balik) VClaim"
            subtitle="Kelola Surat Rujuk Balik (SRB) dan pantau potensi peserta PRB BPJS Kesehatan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'PRB' },
            ]}
            actions={
                <Button
                    onClick={() => {
                        setFormMode('insert');
                        setFormData(null);
                        setFormOpen(true);
                    }}
                >
                    + Buat SRB (PRB)
                </Button>
            }
        >
            <Head title="PRB VClaim BPJS" />

            <div className="mb-4 flex flex-wrap gap-1.5 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                {MAIN_TABS.map((tab) => {
                    const active = activeTab === tab.key;
                    return (
                        <button
                            key={tab.key}
                            type="button"
                            onClick={() => {
                                setActiveTab(tab.key);
                                setFeedback(null);
                            }}
                            className={`inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                                active
                                    ? 'bg-brand text-white shadow-sm'
                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white'
                            }`}
                        >
                            <span>{tab.label}</span>
                            {tab.badge && (
                                <Badge variant={active ? 'neutral' : 'info'} className="px-1.5 py-0 text-[10px]">
                                    {tab.badge}
                                </Badge>
                            )}
                        </button>
                    );
                })}
            </div>

            {(errorMsg || feedback) && (
                <div
                    className={`mb-4 flex items-start gap-2 rounded-lg border px-3 py-2 text-xs ${
                        errorMsg || feedback?.type === 'error'
                            ? 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200'
                            : 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-200'
                    }`}
                >
                    {errorMsg || feedback?.type === 'error' ? (
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    ) : (
                        <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                    )}
                    <span>{errorMsg ?? feedback?.text}</span>
                </div>
            )}

            {activeTab === 'tanggal' && (
                <PageCard
                    title="Data SRB PRB per Tanggal"
                    subtitle={`${prbList.length} data SRB ditemukan (GET /prb/tglMulai/.../tglAkhir/...)`}
                >
                    <form
                        onSubmit={submitTanggal}
                        className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                    >
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-tgl-mulai">Tanggal Mulai</label>
                            <DateInput
                                id="prb-tgl-mulai"
                                name="tglMulai"
                                className="mt-1 font-normal"
                                value={tglMulai}
                                max={tglAkhir || undefined}
                                onChange={setTglMulai}
                                clearable={false}
                                placeholder="Pilih tanggal mulai"
                            />
                        </div>
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-tgl-akhir">Tanggal Akhir</label>
                            <DateInput
                                id="prb-tgl-akhir"
                                name="tglAkhir"
                                className="mt-1 font-normal"
                                value={tglAkhir}
                                min={tglMulai || undefined}
                                onChange={setTglAkhir}
                                clearable={false}
                                placeholder="Pilih tanggal akhir"
                            />
                        </div>
                        <div className="flex items-end">
                            <Button type="submit" icon={<SearchIcon className="h-3.5 w-3.5" />}>
                                Cari Data PRB
                            </Button>
                        </div>
                    </form>

                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                        <table className="w-full min-w-[780px] text-left text-xs">
                            <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <tr>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SRB / Tgl</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Program PRB</th>
                                    <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">DPJP</th>
                                    <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {prbList.map((item, idx) => {
                                    const noSrb = item.noSRB ?? '';
                                    const noSep = item.noSEP ?? '';
                                    return (
                                        <tr
                                            key={`${noSrb}-${idx}`}
                                            className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                <div className="flex items-center gap-1">
                                                    <span className="font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                        {noSrb || '-'}
                                                    </span>
                                                    {noSrb && <CopyButton value={noSrb} label="No. SRB" />}
                                                </div>
                                                <div className="text-[10px] text-slate-500">
                                                    {item.tglSRB ? formatTanggalIndonesia(item.tglSRB) : '-'}
                                                </div>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                                <div className="flex items-center gap-1">
                                                    <span>{noSep || '-'}</span>
                                                    {noSep && <CopyButton value={noSep} label="No. SEP" />}
                                                </div>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                <div className="font-semibold">{item.peserta?.nama ?? '-'}</div>
                                                <div className="flex items-center gap-1 font-mono text-[10px] text-slate-500">
                                                    <span>{item.peserta?.noKartu ?? '-'}</span>
                                                    {item.peserta?.noKartu && (
                                                        <CopyButton value={item.peserta.noKartu} label="No. Kartu" />
                                                    )}
                                                </div>
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {item.programPRB?.nama ?? '-'}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                                {item.DPJP?.nama ?? '-'}
                                            </td>
                                            <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                                <div className="inline-flex gap-1.5">
                                                    <Button
                                                        variant="secondary"
                                                        size="xs"
                                                        loading={loadingDetailKey === `view:${noSrb}`}
                                                        icon={<EyeIcon className="h-3 w-3" />}
                                                        onClick={() => fetchDetail(noSrb, noSep, 'view')}
                                                    >
                                                        Detail
                                                    </Button>
                                                    <Button
                                                        variant="outline"
                                                        size="xs"
                                                        loading={loadingDetailKey === `edit:${noSrb}`}
                                                        icon={<PencilIcon className="h-3 w-3" />}
                                                        onClick={() => fetchDetail(noSrb, noSep, 'edit')}
                                                    >
                                                        Edit
                                                    </Button>
                                                    <Button
                                                        variant="danger"
                                                        size="xs"
                                                        icon={<Trash2Icon className="h-3 w-3" />}
                                                        onClick={() => setDeleteTarget({ noSrb, noSep })}
                                                    >
                                                        Hapus
                                                    </Button>
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })}
                                {prbList.length === 0 && (
                                    <tr>
                                        <td colSpan={6} className="p-6">
                                            <EmptyState
                                                title="Belum ada data SRB PRB"
                                                description="Pilih rentang tanggal lalu klik Cari Data PRB untuk memuat daftar Surat Rujuk Balik dari VClaim BPJS."
                                            />
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </PageCard>
            )}

            {activeTab === 'nomor' && (
                <PageCard
                    title="Pencarian SRB PRB by No. SRB & No. SEP"
                    subtitle="Endpoint VClaim: GET /prb/{noSRB}/nosep/{noSep}"
                >
                    <form
                        onSubmit={submitNomor}
                        className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                    >
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-search-nosrb">No. SRB</label>
                            <input
                                id="prb-search-nosrb"
                                type="text"
                                required
                                value={searchNoSrb}
                                onChange={(e) => setSearchNoSrb(e.target.value)}
                                placeholder="Contoh: 91141924"
                                className={`${riltInputClass} mt-1 font-mono font-normal`}
                            />
                        </div>
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-search-nosep">No. SEP</label>
                            <input
                                id="prb-search-nosep"
                                type="text"
                                required
                                value={searchNoSep}
                                onChange={(e) => setSearchNoSep(e.target.value)}
                                placeholder="Contoh: 0301R0011117V000008"
                                className={`${riltInputClass} mt-1 font-mono font-normal`}
                            />
                        </div>
                        <div className="flex items-end">
                            <Button
                                type="submit"
                                loading={searchingNomor}
                                icon={<SearchIcon className="h-3.5 w-3.5" />}
                            >
                                Cari SRB
                            </Button>
                        </div>
                    </form>

                    {nomorResult ? (
                        <div className="space-y-4">
                            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2 dark:border-slate-700">
                                <div className="flex gap-1.5">
                                    <button
                                        type="button"
                                        onClick={() => setNomorTab('ringkasan')}
                                        className={`cursor-pointer rounded-md px-2.5 py-1 text-xs font-semibold ${
                                            nomorTab === 'ringkasan'
                                                ? 'bg-brand-soft text-brand-soft-text'
                                                : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        Ringkasan
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setNomorTab('json')}
                                        className={`cursor-pointer rounded-md px-2.5 py-1 text-xs font-semibold ${
                                            nomorTab === 'json'
                                                ? 'bg-brand-soft text-brand-soft-text'
                                                : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        JSON Raw
                                    </button>
                                </div>
                                <div className="flex gap-2">
                                    <Button
                                        variant="outline"
                                        size="xs"
                                        icon={<PencilIcon className="h-3 w-3" />}
                                        onClick={() => {
                                            setFormMode('update');
                                            setFormData(nomorResult);
                                            setFormOpen(true);
                                        }}
                                    >
                                        Edit SRB
                                    </Button>
                                    <Button
                                        variant="danger"
                                        size="xs"
                                        icon={<Trash2Icon className="h-3 w-3" />}
                                        onClick={() =>
                                            setDeleteTarget({
                                                noSrb: getNestedString(nomorResult, 'noSRB') ?? searchNoSrb.trim(),
                                                noSep: getNestedString(nomorResult, 'noSEP') ?? searchNoSep.trim(),
                                            })
                                        }
                                    >
                                        Hapus SRB
                                    </Button>
                                </div>
                            </div>

                            {nomorTab === 'ringkasan' ? (
                                <PrbSummaryBody detail={nomorResult} />
                            ) : (
                                <pre className="max-h-96 overflow-auto whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                    {JSON.stringify(nomorResult, null, 2)}
                                </pre>
                            )}
                        </div>
                    ) : (
                        <EmptyState
                            title="Masukkan No. SRB dan No. SEP"
                            description="Gunakan form di atas untuk mencari detail satu Surat Rujuk Balik langsung dari VClaim BPJS."
                        />
                    )}
                </PageCard>
            )}

            {activeTab === 'potensi' && (
                <PageCard
                    title="Rekap Data Peserta Potensi PRB"
                    subtitle="Endpoint VClaim: GET /prbpotensi/tahun/{tahun}/bulan/{bulan}"
                >
                    <form
                        onSubmit={submitPotensi}
                        className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                    >
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-potensi-tahun">Tahun</label>
                            <input
                                id="prb-potensi-tahun"
                                type="number"
                                min={2020}
                                max={2035}
                                required
                                value={potensiTahun}
                                onChange={(e) => setPotensiTahun(e.target.value)}
                                className={`${riltInputClass} mt-1 font-mono font-normal`}
                            />
                        </div>
                        <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <label htmlFor="prb-potensi-bulan">Bulan</label>
                            <select
                                id="prb-potensi-bulan"
                                value={potensiBulan}
                                onChange={(e) => setPotensiBulan(e.target.value)}
                                className={`${riltInputClass} mt-1 font-normal`}
                            >
                                {BULAN_OPTIONS.map((b) => (
                                    <option key={b.value} value={b.value}>
                                        {b.label}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="flex items-end">
                            <Button
                                type="submit"
                                loading={loadingPotensi}
                                icon={<SearchIcon className="h-3.5 w-3.5" />}
                            >
                                Tampilkan Rekap
                            </Button>
                        </div>
                    </form>

                    {potensiList.length > 0 ? (
                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[680px] text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                            #
                                        </th>
                                        {potensiColumns.map((col) => (
                                            <th
                                                key={col}
                                                className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700"
                                            >
                                                {col}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody>
                                    {potensiList.map((row, idx) => (
                                        <tr
                                            key={idx}
                                            className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="border-b border-slate-100 px-3 py-2 text-slate-500 dark:border-slate-800">
                                                {idx + 1}
                                            </td>
                                            {potensiColumns.map((col) => {
                                                const val = row[col];
                                                return (
                                                    <td
                                                        key={col}
                                                        className="border-b border-slate-100 px-3 py-2 dark:border-slate-800"
                                                    >
                                                        {val === null || val === undefined || val === ''
                                                            ? '-'
                                                            : typeof val === 'object'
                                                              ? JSON.stringify(val)
                                                              : String(val)}
                                                    </td>
                                                );
                                            })}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <EmptyState
                            title={
                                potensiLoaded
                                    ? 'Tidak ada data potensi PRB'
                                    : 'Belum memuat rekap potensi PRB'
                            }
                            description="Pilih tahun dan bulan lalu klik Tampilkan Rekap untuk melihat peserta berpotensi PRB dari BPJS."
                        />
                    )}
                </PageCard>
            )}

            <Modal
                open={Boolean(detailModal)}
                onClose={() => setDetailModal(null)}
                title={`Detail SRB PRB ${detailModal ? (getNestedString(detailModal, 'noSRB') ?? '') : ''}`}
                subtitle="Endpoint VClaim: GET /prb/{noSRB}/nosep/{noSep}"
                size="xl"
                footer={
                    detailModal ? (
                        <>
                            <Button
                                variant="danger"
                                size="sm"
                                icon={<Trash2Icon className="h-3.5 w-3.5" />}
                                onClick={() =>
                                    setDeleteTarget({
                                        noSrb: getNestedString(detailModal, 'noSRB') ?? '',
                                        noSep: getNestedString(detailModal, 'noSEP') ?? '',
                                    })
                                }
                            >
                                Hapus
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                icon={<PencilIcon className="h-3.5 w-3.5" />}
                                onClick={() => {
                                    setFormMode('update');
                                    setFormData(detailModal);
                                    setDetailModal(null);
                                    setFormOpen(true);
                                }}
                            >
                                Edit SRB
                            </Button>
                            <Button variant="secondary" size="sm" onClick={() => setDetailModal(null)}>
                                Tutup
                            </Button>
                        </>
                    ) : undefined
                }
            >
                {detailModal && (
                    <div className="space-y-3">
                        <div className="flex gap-1.5 border-b border-slate-200 pb-2 dark:border-slate-700">
                            <button
                                type="button"
                                onClick={() => setDetailTab('ringkasan')}
                                className={`cursor-pointer rounded-md px-2.5 py-1 text-xs font-semibold ${
                                    detailTab === 'ringkasan'
                                        ? 'bg-brand-soft text-brand-soft-text'
                                        : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'
                                }`}
                            >
                                Ringkasan
                            </button>
                            <button
                                type="button"
                                onClick={() => setDetailTab('json')}
                                className={`cursor-pointer rounded-md px-2.5 py-1 text-xs font-semibold ${
                                    detailTab === 'json'
                                        ? 'bg-brand-soft text-brand-soft-text'
                                        : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'
                                }`}
                            >
                                JSON Raw
                            </button>
                        </div>

                        {detailTab === 'ringkasan' ? (
                            <PrbSummaryBody detail={detailModal} />
                        ) : (
                            <pre className="max-h-[60vh] overflow-auto whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 font-mono text-xs text-slate-800 dark:bg-slate-950 dark:text-slate-200">
                                {JSON.stringify(detailModal, null, 2)}
                            </pre>
                        )}
                    </div>
                )}
            </Modal>

            <PrbFormModal
                open={formOpen}
                mode={formMode}
                initialData={formData}
                onClose={() => setFormOpen(false)}
                onSuccess={(message) => {
                    setFeedback({ type: 'success', text: message });
                    reloadTanggal();
                }}
            />

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleting}
                title="Hapus SRB PRB"
                message={
                    deleteTarget ? (
                        <span>
                            Yakin ingin menghapus Surat Rujuk Balik{' '}
                            <strong className="font-mono">{deleteTarget.noSrb}</strong> dengan No. SEP{' '}
                            <strong className="font-mono">{deleteTarget.noSep}</strong> dari VClaim BPJS?
                        </span>
                    ) : null
                }
                confirmLabel="Ya, Hapus SRB"
            />
        </AppLayout>
    );
}
