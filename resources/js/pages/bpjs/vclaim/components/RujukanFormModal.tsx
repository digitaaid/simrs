import { FormEvent, useEffect, useState } from 'react';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { getNestedString, postJson } from './SepShared';

export type RujukanFormMode = 'insert' | 'update';

type Props = {
    open: boolean;
    mode: RujukanFormMode;
    initialData?: Record<string, unknown> | null;
    defaultDate: string;
    onClose: () => void;
    onSuccess: (message: string, responseData?: Record<string, unknown> | null) => void;
};

type FormState = {
    noSep: string;
    noRujukan: string;
    tglRujukan: string;
    tglRencanaKunjungan: string;
    ppkDirujuk: string;
    jnsPelayanan: string;
    tipeRujukan: string;
    poliRujukan: string;
    diagRujukan: string;
    catatan: string;
};

function buildInitialState(
    mode: RujukanFormMode,
    data: Record<string, unknown> | null | undefined,
    defaultDate: string,
): FormState {
    if (mode === 'update' && data) {
        const tipe = getNestedString(data, 'tipeRujukan') ?? '0';
        return {
            noSep: getNestedString(data, 'noSep') ?? '',
            noRujukan: getNestedString(data, 'noRujukan') ?? '',
            tglRujukan: getNestedString(data, 'tglRujukan') ?? defaultDate,
            tglRencanaKunjungan: getNestedString(data, 'tglRencanaKunjungan') ?? defaultDate,
            ppkDirujuk: getNestedString(data, 'ppkDirujuk') ?? getNestedString(data, 'ppkDirujuk.kode') ?? '',
            jnsPelayanan: getNestedString(data, 'jnsPelayanan') ?? '2',
            tipeRujukan: ['0', '1', '2'].includes(tipe) ? tipe : '0',
            poliRujukan:
                tipe === '2'
                    ? ''
                    : (getNestedString(data, 'poliRujukan.kode') ?? getNestedString(data, 'poliRujukan') ?? ''),
            diagRujukan:
                getNestedString(data, 'diagRujukan.kode') ?? getNestedString(data, 'diagRujukan') ?? '',
            catatan: getNestedString(data, 'catatan') ?? '',
        };
    }

    return {
        noSep: '',
        noRujukan: '',
        tglRujukan: defaultDate,
        tglRencanaKunjungan: defaultDate,
        ppkDirujuk: '',
        jnsPelayanan: '2',
        tipeRujukan: '0',
        poliRujukan: '',
        diagRujukan: '',
        catatan: '',
    };
}

export function RujukanFormModal({
    open,
    mode,
    initialData,
    defaultDate,
    onClose,
    onSuccess,
}: Props) {
    const [form, setForm] = useState<FormState>(() => buildInitialState(mode, initialData, defaultDate));
    const [submitting, setSubmitting] = useState(false);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        if (open) {
            setForm(buildInitialState(mode, initialData, defaultDate));
            setError(null);
        }
    }, [open, mode, initialData, defaultDate]);

    const isBalikPrb = form.tipeRujukan === '2';

    const updateField = <K extends keyof FormState>(key: K, value: FormState[K]) => {
        setForm((prev) => {
            const next = { ...prev, [key]: value };
            if (key === 'tipeRujukan' && value === '2') {
                next.poliRujukan = '';
            }
            return next;
        });
    };

    const handleSubmit = async (e: FormEvent) => {
        e.preventDefault();
        setError(null);

        if (!isBalikPrb && form.poliRujukan.trim() === '') {
            setError('Poli rujukan wajib diisi untuk tipe rujukan Penuh (0) atau Partial (1).');
            return;
        }

        setSubmitting(true);
        try {
            const endpoint = mode === 'insert' ? '/bpjs/vclaim/rujukan/insert' : '/bpjs/vclaim/rujukan/update';
            const payload =
                mode === 'insert'
                    ? {
                          noSep: form.noSep.trim(),
                          tglRujukan: form.tglRujukan,
                          tglRencanaKunjungan: form.tglRencanaKunjungan,
                          ppkDirujuk: form.ppkDirujuk.trim(),
                          jnsPelayanan: form.jnsPelayanan,
                          tipeRujukan: form.tipeRujukan,
                          poliRujukan: isBalikPrb ? '' : form.poliRujukan.trim(),
                          diagRujukan: form.diagRujukan.trim(),
                          catatan: form.catatan.trim(),
                      }
                    : {
                          noRujukan: form.noRujukan.trim(),
                          tglRujukan: form.tglRujukan,
                          tglRencanaKunjungan: form.tglRencanaKunjungan,
                          ppkDirujuk: form.ppkDirujuk.trim(),
                          jnsPelayanan: form.jnsPelayanan,
                          tipeRujukan: form.tipeRujukan,
                          poliRujukan: isBalikPrb ? '' : form.poliRujukan.trim(),
                          diagRujukan: form.diagRujukan.trim(),
                          catatan: form.catatan.trim(),
                      };

            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>(endpoint, payload);

            if (!ok || !data.ok) {
                setError(data.message ?? 'Gagal menyimpan rujukan VClaim 2.0.');
                return;
            }

            onSuccess(
                data.message ??
                    (mode === 'insert' ? 'Rujukan 2.0 berhasil dibuat.' : 'Rujukan 2.0 berhasil diperbarui.'),
                data.data ?? null,
            );
            onClose();
        } catch {
            setError('Terjadi kesalahan jaringan saat menyimpan rujukan.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <Modal
            open={open}
            onClose={onClose}
            size="lg"
            title={mode === 'insert' ? 'Buat Rujukan Keluar VClaim 2.0' : 'Edit Rujukan Keluar VClaim 2.0'}
            subtitle={
                mode === 'insert'
                    ? 'Endpoint: POST /Rujukan/2.0/insert'
                    : 'Endpoint: PUT /Rujukan/2.0/Update'
            }
        >
            <form onSubmit={handleSubmit} className="space-y-4">
                {error && (
                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {error}
                    </div>
                )}

                <div className="grid gap-3 sm:grid-cols-2">
                    {mode === 'insert' ? (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                            No. SEP <span className="text-rose-500">*</span>
                            <input
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={form.noSep}
                                onChange={(e) => updateField('noSep', e.target.value)}
                                placeholder="Contoh: 0301R0010321V000003"
                                required
                            />
                        </label>
                    ) : (
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                            No. Rujukan <span className="text-rose-500">*</span>
                            <input
                                className={`${riltInputClass} mt-1 bg-slate-100 font-mono dark:bg-slate-800`}
                                value={form.noRujukan}
                                readOnly
                                required
                            />
                        </label>
                    )}

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Rujukan <span className="text-rose-500">*</span>
                        <DateInput
                            className="mt-1"
                            value={form.tglRujukan}
                            onChange={(val) => updateField('tglRujukan', val)}
                            required
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tanggal Rencana Kunjungan <span className="text-rose-500">*</span>
                        <DateInput
                            className="mt-1"
                            value={form.tglRencanaKunjungan}
                            onChange={(val) => updateField('tglRencanaKunjungan', val)}
                            required
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode PPK Dirujuk <span className="text-rose-500">*</span>
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={form.ppkDirujuk}
                            onChange={(e) => updateField('ppkDirujuk', e.target.value)}
                            placeholder="Contoh: 03010402"
                            required
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan <span className="text-rose-500">*</span>
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={form.jnsPelayanan}
                            onChange={(e) => updateField('jnsPelayanan', e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Tipe Rujukan <span className="text-rose-500">*</span>
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={form.tipeRujukan}
                            onChange={(e) => updateField('tipeRujukan', e.target.value)}
                        >
                            <option value="0">Penuh (0)</option>
                            <option value="1">Partial (1)</option>
                            <option value="2">Balik PRB (2)</option>
                        </select>
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode Poli Rujukan {!isBalikPrb && <span className="text-rose-500">*</span>}
                        <input
                            className={`${riltInputClass} mt-1 font-mono disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400 dark:disabled:bg-slate-800`}
                            value={form.poliRujukan}
                            onChange={(e) => updateField('poliRujukan', e.target.value)}
                            placeholder={isBalikPrb ? 'Dikosongkan untuk Balik PRB' : 'Contoh: INT, BED, MAT'}
                            disabled={isBalikPrb}
                            required={!isBalikPrb}
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                        Kode Diagnosa Rujukan (ICD-10) <span className="text-rose-500">*</span>
                        <input
                            className={`${riltInputClass} mt-1 font-mono`}
                            value={form.diagRujukan}
                            onChange={(e) => updateField('diagRujukan', e.target.value)}
                            placeholder="Contoh: A15, E11.9"
                            required
                        />
                    </label>

                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                        Catatan
                        <textarea
                            className={`${riltInputClass} mt-1 min-h-[72px]`}
                            value={form.catatan}
                            onChange={(e) => updateField('catatan', e.target.value)}
                            placeholder="Catatan klinis atau keterangan rujukan..."
                            maxLength={500}
                        />
                    </label>
                </div>

                <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
                    Catatan VClaim 2.0: Untuk <strong>Tipe Rujukan 2 (Balik PRB)</strong>, Poli Rujukan harus kosong.
                    Rujukan Keluar RS tidak dapat diubah atau dihapus apabila sudah digunakan untuk menerbitkan SEP.
                </div>

                <div className="flex items-center justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-700">
                    <Button type="button" variant="secondary" onClick={onClose} disabled={submitting}>
                        Batal
                    </Button>
                    <Button type="submit" disabled={submitting}>
                        {submitting
                            ? 'Menyimpan...'
                            : mode === 'insert'
                              ? 'Simpan Rujukan 2.0'
                              : 'Perbarui Rujukan'}
                    </Button>
                </div>
            </form>
        </Modal>
    );
}
