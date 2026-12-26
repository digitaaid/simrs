import { FormEvent, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    SearchIcon,
    SearchXIcon,
    ShieldCheckIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { BULAN_OPTIONS, CopyButton, postJson } from './SepShared';

type Props = {
    defaultTanggal: string;
};

type PersetujuanItem = Record<string, unknown>;

export function SepPersetujuanTab({ defaultTanggal }: Props) {
    const now = defaultTanggal ? new Date(defaultTanggal) : new Date();
    const [bulan, setBulan] = useState(String(now.getMonth() + 1));
    const [tahun, setTahun] = useState(String(now.getFullYear()));
    const [items, setItems] = useState<PersetujuanItem[]>([]);
    const [loadingList, setLoadingList] = useState(false);

    const [noKartu, setNoKartu] = useState('');
    const [tglSep, setTglSep] = useState(defaultTanggal);
    const [jnsPelayanan, setJnsPelayanan] = useState('2');
    const [jnsPengajuan, setJnsPengajuan] = useState('2');
    const [keterangan, setKeterangan] = useState('');
    const [submitting, setSubmitting] = useState<'pengajuan' | 'approval' | null>(null);
    const [feedback, setFeedback] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    const loadList = async (e?: FormEvent) => {
        e?.preventDefault();
        setFeedback(null);
        setLoadingList(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: PersetujuanItem[];
            }>('/bpjs/vclaim/sep/persetujuan/list', {
                bulan: Number(bulan),
                tahun: Number(tahun),
            });
            if (data.ok) {
                setItems(data.items ?? []);
            } else {
                setItems([]);
                setFeedback({ type: 'error', text: data.message ?? 'Data persetujuan SEP tidak ditemukan.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Gagal memuat daftar persetujuan SEP.' });
        } finally {
            setLoadingList(false);
        }
    };

    const submitAction = async (kind: 'pengajuan' | 'approval') => {
        if (!noKartu.trim() || !tglSep || !keterangan.trim()) {
            setFeedback({ type: 'error', text: 'No Kartu, Tanggal SEP, dan Keterangan wajib diisi.' });
            return;
        }
        setFeedback(null);
        setSubmitting(kind);
        try {
            const url =
                kind === 'pengajuan'
                    ? '/bpjs/vclaim/sep/persetujuan/pengajuan'
                    : '/bpjs/vclaim/sep/persetujuan/approval';
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(url, {
                noKartu: noKartu.trim(),
                tglSep,
                jnsPelayanan,
                jnsPengajuan,
                keterangan: keterangan.trim(),
            });
            if (ok && data.ok) {
                setFeedback({
                    type: 'success',
                    text:
                        data.message ??
                        (kind === 'pengajuan'
                            ? 'Pengajuan SEP berhasil dikirim.'
                            : 'Approval SEP berhasil diproses.'),
                });
                void loadList();
            } else {
                setFeedback({ type: 'error', text: data.message ?? 'Permintaan ditolak BPJS VClaim.' });
            }
        } catch {
            setFeedback({ type: 'error', text: 'Terjadi kesalahan jaringan.' });
        } finally {
            setSubmitting(null);
        }
    };

    return (
        <div className="space-y-4">
            {feedback && (
                <div
                    className={`flex items-start gap-2 rounded-xl border px-3.5 py-2.5 text-xs ${
                        feedback.type === 'success'
                            ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                            : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                    }`}
                >
                    {feedback.type === 'success' ? (
                        <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                    ) : (
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                    )}
                    <span>{feedback.text}</span>
                </div>
            )}

            {/* Form Pengajuan & Approval */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700 dark:bg-slate-800/40">
                <div className="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 className="text-xs font-bold text-slate-800 dark:text-slate-100">
                            Pengajuan &amp; Approval SEP (Backdate / Finger Print)
                        </h3>
                        <p className="text-[11px] text-slate-500 dark:text-slate-400">
                            Catatan BPJS: Rumah Sakit hanya dapat approve jenis pengajuan{' '}
                            <strong>2 (Finger Print)</strong>; pengajuan Backdate di-approve KC BPJS.
                        </p>
                    </div>
                </div>
                <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        No Kartu BPJS *
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={noKartu}
                            onChange={(e) => setNoKartu(e.target.value)}
                            placeholder="13 digit no kartu"
                        />
                    </label>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="pengajuan-tgl">Tanggal SEP *</label>
                        <DateInput
                            id="pengajuan-tgl"
                            className="mt-1 font-normal"
                            value={tglSep}
                            onChange={setTglSep}
                            clearable={false}
                        />
                    </div>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan
                        <select
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={jnsPelayanan}
                            onChange={(e) => setJnsPelayanan(e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pengajuan
                        <select
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={jnsPengajuan}
                            onChange={(e) => setJnsPengajuan(e.target.value)}
                        >
                            <option value="2">2 - Finger Print</option>
                            <option value="1">1 - Backdate</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Keterangan *
                        <input
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={keterangan}
                            onChange={(e) => setKeterangan(e.target.value)}
                            placeholder="Alasan pengajuan..."
                        />
                    </label>
                </div>
                <div className="mt-3 flex flex-wrap justify-end gap-2">
                    <Button
                        variant="secondary"
                        loading={submitting === 'pengajuan'}
                        disabled={submitting !== null}
                        onClick={() => void submitAction('pengajuan')}
                    >
                        Kirim Pengajuan SEP
                    </Button>
                    <Button
                        variant="primary"
                        icon={<ShieldCheckIcon className="h-3.5 w-3.5" />}
                        loading={submitting === 'approval'}
                        disabled={submitting !== null}
                        onClick={() => void submitAction('approval')}
                    >
                        Approve Pengajuan SEP
                    </Button>
                </div>
            </div>

            {/* Filter List Persetujuan */}
            <form
                onSubmit={loadList}
                className="grid gap-3 rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900 sm:grid-cols-4"
            >
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Bulan
                    <select
                        className={`${riltInputClass} mt-1 font-normal`}
                        value={bulan}
                        onChange={(e) => setBulan(e.target.value)}
                    >
                        {BULAN_OPTIONS.map((b) => (
                            <option key={b.value} value={b.value}>
                                {b.label}
                            </option>
                        ))}
                    </select>
                </label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Tahun
                    <input
                        type="number"
                        className={`${riltInputClass} mt-1 font-normal`}
                        value={tahun}
                        min={2015}
                        max={2100}
                        onChange={(e) => setTahun(e.target.value)}
                    />
                </label>
                <div className="flex items-end sm:col-span-2">
                    <Button
                        type="submit"
                        loading={loadingList}
                        icon={<SearchIcon className="h-3.5 w-3.5" />}
                    >
                        Muat List Persetujuan SEP
                    </Button>
                </div>
            </form>

            {/* Tabel List Persetujuan */}
            <div className="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                <table className="w-full min-w-[780px] text-left text-xs">
                    <thead className="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Peserta
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Tgl SEP
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Pelayanan
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Status / Persetujuan
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">
                                Keterangan
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                        {items.map((item, idx) => {
                            const noka = String(item.noKartu ?? '');
                            const tgl = String(item.tglsep ?? item.tglSep ?? '');
                            const status = String(item.status ?? item.persetujuan ?? '-');
                            return (
                                <tr key={`${noka}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="px-3 py-2.5">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">
                                            {String(item.nama ?? '-')}
                                        </div>
                                        <div className="mt-0.5 flex items-center gap-1 font-mono text-[11px] text-slate-500">
                                            {noka || '-'}
                                            {noka && <CopyButton value={noka} label="No Kartu" />}
                                        </div>
                                    </td>
                                    <td className="whitespace-nowrap px-3 py-2.5">
                                        {tgl ? formatTanggalIndonesia(tgl) : '-'}
                                    </td>
                                    <td className="whitespace-nowrap px-3 py-2.5">
                                        <Badge variant="neutral">{String(item.jnspelayanan ?? item.jnsPelayanan ?? '-')}</Badge>
                                    </td>
                                    <td className="px-3 py-2.5">
                                        <Badge variant={status.toLowerCase().includes('setuju') ? 'success' : 'warning'}>
                                            {status}
                                        </Badge>
                                    </td>
                                    <td className="px-3 py-2.5 text-slate-600 dark:text-slate-300">
                                        {String(item.keterangan ?? '-')}
                                    </td>
                                </tr>
                            );
                        })}
                        {items.length === 0 && (
                            <tr>
                                <td colSpan={5} className="p-2">
                                    <EmptyState
                                        icon={<SearchXIcon className="h-5 w-5" />}
                                        title="Belum ada data persetujuan SEP"
                                        description="Pilih bulan dan tahun lalu klik Muat List Persetujuan SEP."
                                    />
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
