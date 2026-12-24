import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { Badge, PageCard } from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';

interface CutiItem {
    id: number;
    user_name: string;
    user_username: string;
    jenis_cuti: string;
    jenis_label: string;
    tanggal_mulai: string;
    tanggal_selesai: string;
    jumlah_hari: number;
    alasan: string;
    status: 'MENUNGGU' | 'DISETUJUI' | 'DITOLAK';
    approver_name: string | null;
    approved_at: string | null;
    catatan_approval: string | null;
    created_at: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    isAdmin: boolean;
    items: {
        data: CutiItem[];
        links: PaginationLink[];
        total: number;
        from: number | null;
        to: number | null;
    };
    summary: {
        menunggu: number;
        disetujui: number;
        ditolak: number;
        totalHariTahunIni: number;
    };
    jenisOptions: Record<string, string>;
    filters: {
        search: string;
        status: string;
        jenis_cuti: string;
        bulan: string;
    };
}

function formatTanggalId(dateStr: string): string {
    if (!dateStr || dateStr === '-') return '-';
    const [y, m, d] = dateStr.split('-');
    if (!y || !m || !d) return dateStr;
    return `${d}-${m}-${y}`;
}

function statusBadge(status: CutiItem['status']) {
    if (status === 'DISETUJUI') return <Badge variant="success">Disetujui</Badge>;
    if (status === 'DITOLAK') return <Badge variant="danger">Ditolak</Badge>;
    return <Badge variant="warning">Menunggu</Badge>;
}

export default function CutiIndex({ isAdmin, items, summary, jenisOptions, filters }: Props) {
    const title = isAdmin ? 'Cuti Pegawai' : 'Pengajuan Cuti';
    const baseUrl = isAdmin ? '/cuti-pegawai' : '/cuti-index';

    const [search, setSearch] = useState(filters.search);
    const [status, setStatus] = useState(filters.status);
    const [jenisCuti, setJenisCuti] = useState(filters.jenis_cuti);
    const [bulan, setBulan] = useState(filters.bulan);
    const [showCreate, setShowCreate] = useState(false);

    const [decisionItem, setDecisionItem] = useState<{ item: CutiItem; action: 'approve' | 'reject' } | null>(null);
    const [catatanApproval, setCatatanApproval] = useState('');
    const [processingDecision, setProcessingDecision] = useState(false);

    const today = new Date().toISOString().slice(0, 10);
    const form = useForm({
        jenis_cuti: 'TAHUNAN',
        tanggal_mulai: today,
        tanggal_selesai: today,
        alasan: '',
    });

    const applyFilter = (next?: { search?: string; status?: string; jenis_cuti?: string; bulan?: string }) => {
        const s = next?.search ?? search;
        const st = next?.status ?? status;
        const jc = next?.jenis_cuti ?? jenisCuti;
        const b = next?.bulan ?? bulan;
        router.get(
            baseUrl,
            {
                ...(s ? { search: s } : {}),
                ...(st ? { status: st } : {}),
                ...(jc ? { jenis_cuti: jc } : {}),
                ...(b ? { bulan: b } : {}),
            },
            { preserveState: true, replace: true }
        );
    };

    const submitCreate = (e: FormEvent) => {
        e.preventDefault();
        form.post('/cuti-index', {
            preserveScroll: true,
            onSuccess: () => {
                form.reset('alasan');
                setShowCreate(false);
            },
        });
    };

    const handleCancel = (item: CutiItem) => {
        if (!confirm(`Batalkan pengajuan cuti tanggal ${formatTanggalId(item.tanggal_mulai)}?`)) return;
        router.delete(`/cuti-index/${item.id}`, { preserveScroll: true });
    };

    const submitDecision = (e: FormEvent) => {
        e.preventDefault();
        if (!decisionItem) return;
        setProcessingDecision(true);
        const url = `/cuti-pegawai/${decisionItem.item.id}/${decisionItem.action}`;
        router.post(
            url,
            { catatan_approval: catatanApproval },
            {
                preserveScroll: true,
                onFinish: () => setProcessingDecision(false),
                onSuccess: () => {
                    setDecisionItem(null);
                    setCatatanApproval('');
                },
            }
        );
    };

    return (
        <AppLayout
            title={title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: title },
            ]}
        >
            <Head title={title} />

            <div className="space-y-4">
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                        <div className="text-xs text-amber-700 dark:text-amber-300">Menunggu Persetujuan</div>
                        <div className="mt-1 text-2xl font-bold text-amber-900 dark:text-amber-100">{summary.menunggu}</div>
                    </div>
                    <div className="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                        <div className="text-xs text-emerald-700 dark:text-emerald-300">Disetujui</div>
                        <div className="mt-1 text-2xl font-bold text-emerald-900 dark:text-emerald-100">{summary.disetujui}</div>
                    </div>
                    <div className="rounded-xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/60 dark:bg-rose-950/30">
                        <div className="text-xs text-rose-700 dark:text-rose-300">Ditolak</div>
                        <div className="mt-1 text-2xl font-bold text-rose-900 dark:text-rose-100">{summary.ditolak}</div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Total Hari Disetujui (Thn Ini)</div>
                        <div className="mt-1 text-2xl font-bold text-sky-900 dark:text-sky-100">
                            {summary.totalHariTahunIni} hari
                        </div>
                    </div>
                </div>

                {!isAdmin && showCreate && (
                    <PageCard title="Form Pengajuan Cuti" subtitle="Ajukan cuti/izin Anda untuk disetujui atasan/HRD">
                        <form onSubmit={submitCreate} className="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div>
                                <label className="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Jenis Cuti
                                </label>
                                <select
                                    value={form.data.jenis_cuti}
                                    onChange={(e) => form.setData('jenis_cuti', e.target.value)}
                                    className="w-full rounded-lg border border-slate-300 bg-surface px-3 py-2 text-xs dark:border-slate-700"
                                >
                                    {Object.entries(jenisOptions).map(([key, label]) => (
                                        <option key={key} value={key}>
                                            {label}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.jenis_cuti && <p className="mt-1 text-[11px] text-rose-600">{form.errors.jenis_cuti}</p>}
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Tanggal Mulai
                                </label>
                                <input
                                    type="date"
                                    value={form.data.tanggal_mulai}
                                    onChange={(e) => form.setData('tanggal_mulai', e.target.value)}
                                    className="w-full rounded-lg border border-slate-300 bg-surface px-3 py-2 text-xs dark:border-slate-700"
                                    required
                                />
                                {form.errors.tanggal_mulai && <p className="mt-1 text-[11px] text-rose-600">{form.errors.tanggal_mulai}</p>}
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Tanggal Selesai
                                </label>
                                <input
                                    type="date"
                                    value={form.data.tanggal_selesai}
                                    onChange={(e) => form.setData('tanggal_selesai', e.target.value)}
                                    className="w-full rounded-lg border border-slate-300 bg-surface px-3 py-2 text-xs dark:border-slate-700"
                                    required
                                />
                                {form.errors.tanggal_selesai && <p className="mt-1 text-[11px] text-rose-600">{form.errors.tanggal_selesai}</p>}
                            </div>
                            <div className="md:col-span-3">
                                <label className="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Alasan Cuti / Izin
                                </label>
                                <textarea
                                    rows={3}
                                    value={form.data.alasan}
                                    onChange={(e) => form.setData('alasan', e.target.value)}
                                    placeholder="Jelaskan keperluan cuti/izin Anda..."
                                    className="w-full rounded-lg border border-slate-300 bg-surface px-3 py-2 text-xs dark:border-slate-700"
                                    required
                                />
                                {form.errors.alasan && <p className="mt-1 text-[11px] text-rose-600">{form.errors.alasan}</p>}
                            </div>
                            <div className="flex items-center gap-2 md:col-span-3">
                                <button
                                    type="submit"
                                    disabled={form.processing}
                                    className="inline-flex min-h-8 items-center rounded-lg bg-brand px-4 py-1.5 text-xs font-medium text-white hover:bg-brand-hover disabled:opacity-60"
                                >
                                    {form.processing ? 'Mengirim...' : 'Kirim Pengajuan'}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setShowCreate(false)}
                                    className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    Batal
                                </button>
                            </div>
                        </form>
                    </PageCard>
                )}

                <PageCard
                    title={isAdmin ? 'Daftar Pengajuan Cuti Pegawai' : 'Riwayat Pengajuan Cuti Saya'}
                    subtitle={isAdmin ? 'Kelola persetujuan cuti seluruh pegawai' : 'Ajukan dan pantau status cuti Anda'}
                    actions={
                        !isAdmin && (
                            <button
                                type="button"
                                onClick={() => setShowCreate((prev) => !prev)}
                                className="inline-flex min-h-8 items-center rounded-lg bg-brand px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-hover"
                            >
                                {showCreate ? 'Tutup Form' : '+ Ajukan Cuti'}
                            </button>
                        )
                    }
                >
                    <div className="mb-4 grid grid-cols-1 gap-2 md:grid-cols-5">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            onKeyDown={(e) => e.key === 'Enter' && applyFilter()}
                            placeholder={isAdmin ? 'Cari nama / alasan...' : 'Cari alasan...'}
                            className="rounded-lg border border-slate-300 bg-surface px-3 py-1.5 text-xs dark:border-slate-700"
                        />
                        <select
                            value={jenisCuti}
                            onChange={(e) => {
                                setJenisCuti(e.target.value);
                                applyFilter({ jenis_cuti: e.target.value });
                            }}
                            className="rounded-lg border border-slate-300 bg-surface px-3 py-1.5 text-xs dark:border-slate-700"
                        >
                            <option value="">Semua Jenis</option>
                            {Object.entries(jenisOptions).map(([key, label]) => (
                                <option key={key} value={key}>
                                    {label}
                                </option>
                            ))}
                        </select>
                        <select
                            value={status}
                            onChange={(e) => {
                                setStatus(e.target.value);
                                applyFilter({ status: e.target.value });
                            }}
                            className="rounded-lg border border-slate-300 bg-surface px-3 py-1.5 text-xs dark:border-slate-700"
                        >
                            <option value="">Semua Status</option>
                            <option value="MENUNGGU">Menunggu</option>
                            <option value="DISETUJUI">Disetujui</option>
                            <option value="DITOLAK">Ditolak</option>
                        </select>
                        <input
                            type="month"
                            value={bulan}
                            onChange={(e) => {
                                setBulan(e.target.value);
                                applyFilter({ bulan: e.target.value });
                            }}
                            className="rounded-lg border border-slate-300 bg-surface px-3 py-1.5 text-xs dark:border-slate-700"
                        />
                        <div className="flex gap-2">
                            <button
                                type="button"
                                onClick={() => applyFilter()}
                                className="inline-flex min-h-8 flex-1 items-center justify-center rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-700 dark:bg-slate-200 dark:text-slate-900"
                            >
                                Filter
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    setSearch('');
                                    setStatus('');
                                    setJenisCuti('');
                                    setBulan('');
                                    router.get(baseUrl, {}, { preserveState: true, replace: true });
                                }}
                                className="inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Reset
                            </button>
                        </div>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-y border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-400">
                                <tr>
                                    {isAdmin && <th className="px-3 py-2.5">Pegawai</th>}
                                    <th className="px-3 py-2.5">Jenis</th>
                                    <th className="px-3 py-2.5">Periode</th>
                                    <th className="px-3 py-2.5">Durasi</th>
                                    <th className="px-3 py-2.5">Alasan</th>
                                    <th className="px-3 py-2.5">Status</th>
                                    <th className="px-3 py-2.5">Catatan / Approver</th>
                                    <th className="px-3 py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {items.data.length === 0 ? (
                                    <tr>
                                        <td colSpan={isAdmin ? 8 : 7} className="px-3 py-8 text-center text-slate-500">
                                            Belum ada data pengajuan cuti.
                                        </td>
                                    </tr>
                                ) : (
                                    items.data.map((item) => (
                                        <tr key={item.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-900/40">
                                            {isAdmin && (
                                                <td className="px-3 py-2.5">
                                                    <div className="font-medium text-slate-900 dark:text-slate-100">{item.user_name}</div>
                                                    <div className="text-[11px] text-slate-500">@{item.user_username}</div>
                                                </td>
                                            )}
                                            <td className="whitespace-nowrap px-3 py-2.5 font-medium">{item.jenis_label}</td>
                                            <td className="whitespace-nowrap px-3 py-2.5">
                                                {formatTanggalId(item.tanggal_mulai)} s.d. {formatTanggalId(item.tanggal_selesai)}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-2.5 font-semibold text-sky-700 dark:text-sky-300">
                                                {item.jumlah_hari} hari
                                            </td>
                                            <td className="max-w-xs px-3 py-2.5 text-slate-700 dark:text-slate-300">{item.alasan}</td>
                                            <td className="whitespace-nowrap px-3 py-2.5">{statusBadge(item.status)}</td>
                                            <td className="max-w-xs px-3 py-2.5 text-[11px] text-slate-600 dark:text-slate-400">
                                                {item.approver_name ? (
                                                    <>
                                                        <div className="font-medium text-slate-700 dark:text-slate-300">{item.approver_name}</div>
                                                        {item.approved_at && <div>{item.approved_at}</div>}
                                                        {item.catatan_approval && <div className="italic">"{item.catatan_approval}"</div>}
                                                    </>
                                                ) : (
                                                    '-'
                                                )}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-2.5 text-right">
                                                {item.status === 'MENUNGGU' ? (
                                                    <div className="inline-flex items-center gap-1.5">
                                                        {isAdmin ? (
                                                            <>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setCatatanApproval('');
                                                                        setDecisionItem({ item, action: 'approve' });
                                                                    }}
                                                                    className="rounded-md bg-emerald-600 px-2.5 py-1 text-[11px] font-medium text-white hover:bg-emerald-700"
                                                                >
                                                                    Setujui
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setCatatanApproval('');
                                                                        setDecisionItem({ item, action: 'reject' });
                                                                    }}
                                                                    className="rounded-md bg-rose-600 px-2.5 py-1 text-[11px] font-medium text-white hover:bg-rose-700"
                                                                >
                                                                    Tolak
                                                                </button>
                                                            </>
                                                        ) : (
                                                            <button
                                                                type="button"
                                                                onClick={() => handleCancel(item)}
                                                                className="rounded-md border border-rose-300 px-2.5 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-300 dark:hover:bg-rose-950/40"
                                                            >
                                                                Batalkan
                                                            </button>
                                                        )}
                                                    </div>
                                                ) : (
                                                    <span className="text-[11px] text-slate-400">Selesai</span>
                                                )}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {items.links.length > 3 && (
                        <div className="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div className="text-slate-500">
                                Menampilkan {items.from ?? 0}–{items.to ?? 0} dari {items.total} data
                            </div>
                            <div className="flex flex-wrap gap-1">
                                {items.links.map((link, idx) => (
                                    <button
                                        key={idx}
                                        type="button"
                                        disabled={!link.url}
                                        onClick={() => link.url && router.visit(link.url, { preserveState: true })}
                                        className={`rounded-md border px-2.5 py-1 text-[11px] ${
                                            link.active
                                                ? 'border-brand bg-brand text-white'
                                                : 'border-slate-300 bg-surface text-slate-700 hover:bg-slate-100 disabled:opacity-40 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800'
                                        }`}
                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                    />
                                ))}
                            </div>
                        </div>
                    )}
                </PageCard>
            </div>

            {decisionItem && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
                    <div className="w-full max-w-md rounded-xl border border-slate-200 bg-surface p-5 shadow-xl dark:border-slate-700">
                        <h3 className="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {decisionItem.action === 'approve' ? 'Setujui Pengajuan Cuti' : 'Tolak Pengajuan Cuti'}
                        </h3>
                        <p className="mt-1 text-xs text-slate-500">
                            {decisionItem.item.user_name} • {decisionItem.item.jenis_label} (
                            {formatTanggalId(decisionItem.item.tanggal_mulai)} s.d.{' '}
                            {formatTanggalId(decisionItem.item.tanggal_selesai)})
                        </p>
                        <form onSubmit={submitDecision} className="mt-3 space-y-3">
                            <div>
                                <label className="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">
                                    Catatan (opsional)
                                </label>
                                <textarea
                                    rows={3}
                                    value={catatanApproval}
                                    onChange={(e) => setCatatanApproval(e.target.value)}
                                    placeholder="Tambahkan catatan persetujuan/penolakan..."
                                    className="w-full rounded-lg border border-slate-300 bg-surface px-3 py-2 text-xs dark:border-slate-700"
                                />
                            </div>
                            <div className="flex justify-end gap-2">
                                <button
                                    type="button"
                                    onClick={() => setDecisionItem(null)}
                                    className="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={processingDecision}
                                    className={`rounded-lg px-3 py-1.5 text-xs font-medium text-white disabled:opacity-60 ${
                                        decisionItem.action === 'approve'
                                            ? 'bg-emerald-600 hover:bg-emerald-700'
                                            : 'bg-rose-600 hover:bg-rose-700'
                                    }`}
                                >
                                    {processingDecision
                                        ? 'Memproses...'
                                        : decisionItem.action === 'approve'
                                          ? 'Ya, Setujui'
                                          : 'Ya, Tolak'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
