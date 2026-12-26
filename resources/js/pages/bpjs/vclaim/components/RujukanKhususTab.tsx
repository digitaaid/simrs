import { FormEvent, useState } from 'react';
import { SearchIcon, Trash2Icon, XIcon } from '@/components/layout/Icons';
import { Button } from '@/components/ui/Button';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { EmptyState } from '@/components/ui/EmptyState';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { BULAN_OPTIONS, CopyButton, postJson } from './SepShared';

type Props = {
    onFeedback: (feedback: { type: 'success' | 'error'; text: string } | null) => void;
};

export function RujukanKhususTab({ onFeedback }: Props) {
    const now = new Date();
    const [bulan, setBulan] = useState(String(now.getMonth() + 1));
    const [tahun, setTahun] = useState(String(now.getFullYear()));
    const [items, setItems] = useState<Record<string, unknown>[]>([]);
    const [loading, setLoading] = useState(false);
    const [hasSearched, setHasSearched] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    // Insert modal state
    const [insertOpen, setInsertOpen] = useState(false);
    const [noRujukan, setNoRujukan] = useState('');
    const [diagnosas, setDiagnosas] = useState<string[]>(['P;N18']);
    const [procedures, setProcedures] = useState<string[]>(['39.95']);
    const [inserting, setInserting] = useState(false);
    const [insertError, setInsertError] = useState<string | null>(null);

    // Delete state
    const [deleteTarget, setDeleteTarget] = useState<Record<string, unknown> | null>(null);
    const [deleting, setDeleting] = useState(false);

    const fetchList = async () => {
        setLoading(true);
        setErrorMsg(null);
        setHasSearched(true);
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                items?: Record<string, unknown>[];
            }>('/bpjs/vclaim/rujukan/khusus/list', {
                bulan: Number(bulan),
                tahun: Number(tahun),
            });
            if (!ok || !data.ok) {
                setItems([]);
                setErrorMsg(data.message ?? 'Gagal memuat daftar rujukan khusus.');
                return;
            }
            setItems(data.items ?? []);
        } catch {
            setItems([]);
            setErrorMsg('Terjadi kesalahan jaringan saat memuat rujukan khusus.');
        } finally {
            setLoading(false);
        }
    };

    const handleSearch = (e: FormEvent) => {
        e.preventDefault();
        void fetchList();
    };

    const handleInsert = async (e: FormEvent) => {
        e.preventDefault();
        setInsertError(null);

        const cleanDiag = diagnosas.map((d) => d.trim()).filter(Boolean);
        const cleanProc = procedures.map((p) => p.trim()).filter(Boolean);

        if (cleanDiag.length === 0) {
            setInsertError('Minimal 1 kode diagnosa wajib diisi (mis. P;N18 atau S;N18.1).');
            return;
        }

        setInserting(true);
        try {
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(
                '/bpjs/vclaim/rujukan/khusus/insert',
                {
                    noRujukan: noRujukan.trim(),
                    diagnosa: cleanDiag.map((kode) => ({ kode })),
                    procedure: cleanProc.map((kode) => ({ kode })),
                },
            );
            if (!ok || !data.ok) {
                setInsertError(data.message ?? 'Gagal membuat rujukan khusus.');
                return;
            }
            onFeedback({ type: 'success', text: data.message ?? 'Rujukan khusus berhasil dibuat.' });
            setInsertOpen(false);
            setNoRujukan('');
            setDiagnosas(['P;N18']);
            setProcedures(['39.95']);
            void fetchList();
        } catch {
            setInsertError('Terjadi kesalahan jaringan saat menyimpan rujukan khusus.');
        } finally {
            setInserting(false);
        }
    };

    const handleDelete = async () => {
        if (!deleteTarget) return;
        const idRujukan = String(deleteTarget.idrujukan ?? deleteTarget.idRujukan ?? '');
        const norujukan = String(deleteTarget.norujukan ?? deleteTarget.noRujukan ?? '');
        if (!idRujukan || !norujukan) {
            onFeedback({ type: 'error', text: 'ID Rujukan atau No. Rujukan tidak valid.' });
            setDeleteTarget(null);
            return;
        }

        setDeleting(true);
        try {
            const { ok, data } = await postJson<{ ok?: boolean; message?: string }>(
                '/bpjs/vclaim/rujukan/khusus',
                { idRujukan, noRujukan: norujukan },
                'DELETE',
            );
            if (!ok || !data.ok) {
                onFeedback({ type: 'error', text: data.message ?? 'Gagal menghapus rujukan khusus.' });
                return;
            }
            onFeedback({ type: 'success', text: data.message ?? 'Rujukan khusus berhasil dihapus.' });
            setDeleteTarget(null);
            void fetchList();
        } catch {
            onFeedback({ type: 'error', text: 'Terjadi kesalahan jaringan saat menghapus rujukan khusus.' });
        } finally {
            setDeleting(false);
        }
    };

    return (
        <div className="space-y-4">
            <form
                onSubmit={handleSearch}
                className="flex flex-wrap items-end justify-between gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40"
            >
                <div className="flex flex-wrap items-end gap-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Bulan
                        <select
                            className={`${riltInputClass} mt-1 min-w-[140px]`}
                            value={bulan}
                            onChange={(e) => setBulan(e.target.value)}
                        >
                            {BULAN_OPTIONS.map((opt) => (
                                <option key={opt.value} value={opt.value}>
                                    {opt.label}
                                </option>
                            ))}
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tahun
                        <input
                            type="number"
                            min={2000}
                            max={2100}
                            className={`${riltInputClass} mt-1 w-28`}
                            value={tahun}
                            onChange={(e) => setTahun(e.target.value)}
                            required
                        />
                    </label>
                    <Button type="submit" disabled={loading}>
                        <SearchIcon className="h-3.5 w-3.5" />
                        {loading ? 'Memuat...' : 'Muat List'}
                    </Button>
                </div>

                <Button
                    type="button"
                    variant="secondary"
                    onClick={() => {
                        setInsertError(null);
                        setInsertOpen(true);
                    }}
                >
                    <span className="text-sm leading-none">+</span>
                    Insert Rujukan Khusus
                </Button>
            </form>

            {errorMsg && (
                <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                    {errorMsg}
                </div>
            )}

            <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                <table className="w-full min-w-[760px] text-left text-xs">
                    <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <tr>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                ID Rujukan
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                No. Rujukan
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                Peserta
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                Diagnosa PPK
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">
                                Masa Berlaku
                            </th>
                            <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {items.map((item, idx) => {
                            const idRuj = String(item.idrujukan ?? item.idRujukan ?? '-');
                            const noRuj = String(item.norujukan ?? item.noRujukan ?? '-');
                            const nama = String(item.nmpst ?? item.nama ?? '-');
                            const noKartu = String(item.nokapst ?? item.noKartu ?? '-');
                            const diag = String(item.diagppk ?? item.diagnosa ?? '-');
                            const awal = String(item.tglrujukan_awal ?? item.tglRujukanAwal ?? '-');
                            const akhir = String(item.tglrujukan_berakhir ?? item.tglRujukanBerakhir ?? '-');

                            return (
                                <tr key={`${idRuj}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-slate-700 dark:border-slate-800 dark:text-slate-300">
                                        {idRuj}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="flex items-center gap-1.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                            <span>{noRuj}</span>
                                            {noRuj !== '-' && <CopyButton value={noRuj} label="No. Rujukan" />}
                                        </div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-medium text-slate-800 dark:text-slate-100">{nama}</div>
                                        <div className="font-mono text-[11px] text-slate-500">{noKartu}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {diag}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-[11px] dark:border-slate-800">
                                        {awal} s/d {akhir}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        <Button
                                            type="button"
                                            size="sm"
                                            variant="danger"
                                            onClick={() => setDeleteTarget(item)}
                                        >
                                            <Trash2Icon className="h-3.5 w-3.5" />
                                            Hapus
                                        </Button>
                                    </td>
                                </tr>
                            );
                        })}
                        {items.length === 0 && (
                            <tr>
                                <td colSpan={6} className="p-6">
                                    <EmptyState
                                        title={
                                            hasSearched
                                                ? 'Tidak ada rujukan khusus'
                                                : 'Belum memuat daftar rujukan khusus'
                                        }
                                        description={
                                            hasSearched
                                                ? 'Tidak ditemukan data rujukan khusus pada bulan dan tahun yang dipilih.'
                                                : 'Pilih bulan dan tahun lalu klik "Muat List" untuk menampilkan data dari BPJS VClaim.'
                                        }
                                    />
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            <Modal
                open={insertOpen}
                onClose={() => setInsertOpen(false)}
                title="Insert Rujukan Khusus (HD / Thalasemia)"
                subtitle="Endpoint: POST /Rujukan/Khusus/insert"
                size="md"
            >
                <form onSubmit={handleInsert} className="space-y-4">
                    {insertError && (
                        <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                            {insertError}
                        </div>
                    )}

                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        No. Rujukan <span className="text-rose-500">*</span>
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={noRujukan}
                            onChange={(e) => setNoRujukan(e.target.value)}
                            placeholder="Contoh: 0301U0331019P003283"
                            required
                        />
                    </label>

                    <div className="space-y-2">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Diagnosa <span className="text-rose-500">*</span>{' '}
                                <span className="font-normal text-slate-500">(Format: P;KODE atau S;KODE)</span>
                            </span>
                            <button
                                type="button"
                                className="cursor-pointer text-[11px] font-semibold text-teal-600 hover:text-teal-700 dark:text-teal-400"
                                onClick={() => setDiagnosas((prev) => [...prev, ''])}
                            >
                                + Tambah Diagnosa
                            </button>
                        </div>
                        {diagnosas.map((diag, idx) => (
                            <div key={idx} className="flex items-center gap-2">
                                <input
                                    className={`${riltInputClass} font-mono`}
                                    value={diag}
                                    onChange={(e) =>
                                        setDiagnosas((prev) =>
                                            prev.map((item, i) => (i === idx ? e.target.value : item)),
                                        )
                                    }
                                    placeholder={idx === 0 ? 'P;N18' : 'S;N18.1'}
                                    required={idx === 0}
                                />
                                {diagnosas.length > 1 && (
                                    <button
                                        type="button"
                                        className="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded border border-slate-200 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:border-slate-700"
                                        onClick={() => setDiagnosas((prev) => prev.filter((_, i) => i !== idx))}
                                        aria-label="Hapus diagnosa"
                                    >
                                        <XIcon className="h-3.5 w-3.5" />
                                    </button>
                                )}
                            </div>
                        ))}
                    </div>

                    <div className="space-y-2">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Procedure ICD-9{' '}
                                <span className="font-normal text-slate-500">(Opsional, mis. 39.95)</span>
                            </span>
                            <button
                                type="button"
                                className="cursor-pointer text-[11px] font-semibold text-teal-600 hover:text-teal-700 dark:text-teal-400"
                                onClick={() => setProcedures((prev) => [...prev, ''])}
                            >
                                + Tambah Procedure
                            </button>
                        </div>
                        {procedures.map((proc, idx) => (
                            <div key={idx} className="flex items-center gap-2">
                                <input
                                    className={`${riltInputClass} font-mono`}
                                    value={proc}
                                    onChange={(e) =>
                                        setProcedures((prev) =>
                                            prev.map((item, i) => (i === idx ? e.target.value : item)),
                                        )
                                    }
                                    placeholder="39.95"
                                />
                                <button
                                    type="button"
                                    className="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded border border-slate-200 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:border-slate-700"
                                    onClick={() => setProcedures((prev) => prev.filter((_, i) => i !== idx))}
                                    aria-label="Hapus procedure"
                                >
                                    <XIcon className="h-3.5 w-3.5" />
                                </button>
                            </div>
                        ))}
                    </div>

                    <div className="flex items-center justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-700">
                        <Button type="button" variant="secondary" onClick={() => setInsertOpen(false)}>
                            Batal
                        </Button>
                        <Button type="submit" disabled={inserting}>
                            {inserting ? 'Menyimpan...' : 'Simpan Rujukan Khusus'}
                        </Button>
                    </div>
                </form>
            </Modal>

            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => setDeleteTarget(null)}
                onConfirm={handleDelete}
                loading={deleting}
                title="Hapus Rujukan Khusus?"
                description={`Rujukan khusus ${String(deleteTarget?.norujukan ?? deleteTarget?.noRujukan ?? '')} (ID: ${String(deleteTarget?.idrujukan ?? deleteTarget?.idRujukan ?? '')}) akan dihapus dari BPJS VClaim.`}
                confirmLabel="Hapus"
                variant="danger"
            />
        </div>
    );
}
