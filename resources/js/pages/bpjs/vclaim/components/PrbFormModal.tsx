import { FormEvent, useEffect, useState } from 'react';
import { AlertTriangleIcon, PillIcon, SearchIcon, Trash2Icon } from '@/components/layout/Icons';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { getNestedString, postJson } from './SepShared';

export type PrbFormMode = 'insert' | 'update';

type PrbObatRow = {
    kdObat: string;
    nmObat: string;
    signa1: string;
    signa2: string;
    jmlObat: string;
};

type RefItem = {
    kode?: string;
    nama?: string;
};

type Props = {
    open: boolean;
    mode: PrbFormMode;
    initialData?: Record<string, unknown> | null;
    onClose: () => void;
    onSuccess: (message: string, result?: Record<string, unknown> | null) => void;
};

function extractObatRows(data: Record<string, unknown> | null | undefined): PrbObatRow[] {
    if (!data) {
        return [{ kdObat: '', nmObat: '', signa1: '1', signa2: '1', jmlObat: '30' }];
    }
    const rawObat =
        (data.obat && typeof data.obat === 'object' && 'obat' in (data.obat as Record<string, unknown>)
            ? (data.obat as Record<string, unknown>).obat
            : data.obat) ?? [];
    if (Array.isArray(rawObat) && rawObat.length > 0) {
        return rawObat.map((row) => {
            const item = (row ?? {}) as Record<string, unknown>;
            return {
                kdObat: String(item.kdObat ?? ''),
                nmObat: String(item.nmObat ?? ''),
                signa1: String(item.signa1 ?? '1'),
                signa2: String(item.signa2 ?? '1'),
                jmlObat: String(item.jmlObat ?? '30'),
            };
        });
    }
    return [{ kdObat: '', nmObat: '', signa1: '1', signa2: '1', jmlObat: '30' }];
}

const DEFAULT_PROGRAM_PRB: RefItem[] = [
    { kode: '01', nama: 'Diabetes Melitus' },
    { kode: '02', nama: 'Hipertensi' },
    { kode: '03', nama: 'Astma' },
    { kode: '04', nama: 'Penyakit Jantung' },
    { kode: '05', nama: 'PPOK' },
    { kode: '06', nama: 'Skizofrenia' },
    { kode: '07', nama: 'Stroke' },
    { kode: '08', nama: 'Epilepsi' },
    { kode: '09', nama: 'SLE (Systemic Lupus Erythematosus)' },
];

export function PrbFormModal({ open, mode, initialData, onClose, onSuccess }: Props) {
    const [noSrb, setNoSrb] = useState('');
    const [noSep, setNoSep] = useState('');
    const [noKartu, setNoKartu] = useState('');
    const [alamat, setAlamat] = useState('');
    const [email, setEmail] = useState('');
    const [programPRB, setProgramPRB] = useState('');
    const [kodeDPJP, setKodeDPJP] = useState('');
    const [namaDPJP, setNamaDPJP] = useState('');
    const [keterangan, setKeterangan] = useState('');
    const [saran, setSaran] = useState('');
    const [obatRows, setObatRows] = useState<PrbObatRow[]>([
        { kdObat: '', nmObat: '', signa1: '1', signa2: '1', jmlObat: '30' },
    ]);

    // Referensi program PRB
    const [programOptions, setProgramOptions] = useState<RefItem[]>(DEFAULT_PROGRAM_PRB);
    const [loadingProgram, setLoadingProgram] = useState(false);

    // Lookup DPJP
    const [showDpjpLookup, setShowDpjpLookup] = useState(false);
    const [dpjpSpesialis, setDpjpSpesialis] = useState('INT');
    const [dpjpTanggal, setDpjpTanggal] = useState(() => new Date().toISOString().slice(0, 10));
    const [dpjpResults, setDpjpResults] = useState<RefItem[]>([]);
    const [loadingDpjp, setLoadingDpjp] = useState(false);

    // Lookup Obat PRB
    const [obatSearchRowIdx, setObatSearchRowIdx] = useState<number | null>(null);
    const [obatKeyword, setObatKeyword] = useState('');
    const [obatResults, setObatResults] = useState<RefItem[]>([]);
    const [loadingObat, setLoadingObat] = useState(false);
    const [obatError, setObatError] = useState<string | null>(null);

    const [submitting, setSubmitting] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    useEffect(() => {
        if (!open) return;
        setErrorMsg(null);
        setObatError(null);
        setObatSearchRowIdx(null);
        setObatResults([]);
        setShowDpjpLookup(false);
        setDpjpResults([]);

        if (mode === 'update' && initialData) {
            setNoSrb(getNestedString(initialData, 'noSRB') ?? getNestedString(initialData, 'noSrb') ?? '');
            setNoSep(getNestedString(initialData, 'noSEP') ?? getNestedString(initialData, 'noSep') ?? '');
            setNoKartu(
                getNestedString(initialData, 'peserta.noKartu') ?? getNestedString(initialData, 'noKartu') ?? '',
            );
            setAlamat(getNestedString(initialData, 'peserta.alamat') ?? getNestedString(initialData, 'alamat') ?? '');
            setEmail(getNestedString(initialData, 'peserta.email') ?? getNestedString(initialData, 'email') ?? '');
            setProgramPRB(
                getNestedString(initialData, 'programPRB.kode') ?? getNestedString(initialData, 'programPRB') ?? '',
            );
            setKodeDPJP(getNestedString(initialData, 'DPJP.kode') ?? getNestedString(initialData, 'kodeDPJP') ?? '');
            setNamaDPJP(getNestedString(initialData, 'DPJP.nama') ?? '');
            setKeterangan(getNestedString(initialData, 'keterangan') ?? '');
            setSaran(getNestedString(initialData, 'saran') ?? '');
            setObatRows(extractObatRows(initialData));
        } else {
            setNoSrb('');
            setNoSep('');
            setNoKartu('');
            setAlamat('');
            setEmail('');
            setProgramPRB('01');
            setKodeDPJP('');
            setNamaDPJP('');
            setKeterangan('');
            setSaran('');
            setObatRows([{ kdObat: '', nmObat: '', signa1: '1', signa2: '1', jmlObat: '30' }]);
        }

        // Load referensi diagnosa PRB dari BPJS (fallback tetap tersedia)
        if (mode === 'insert') {
            setLoadingProgram(true);
            postJson<{ ok?: boolean; items?: RefItem[] }>('/bpjs/vclaim/referensi/search', {
                type: 'diagnosaprb',
                q: '',
            })
                .then(({ data }) => {
                    if (data.ok && Array.isArray(data.items) && data.items.length > 0) {
                        setProgramOptions(data.items);
                    }
                })
                .catch(() => {
                    // Tetap gunakan DEFAULT_PROGRAM_PRB
                })
                .finally(() => setLoadingProgram(false));
        }
    }, [open, mode, initialData]);

    const searchDpjp = async () => {
        if (!dpjpSpesialis.trim() || !dpjpTanggal) return;
        setLoadingDpjp(true);
        setDpjpResults([]);
        try {
            const { data } = await postJson<{ ok?: boolean; items?: RefItem[]; message?: string }>(
                '/bpjs/vclaim/referensi/search',
                {
                    type: 'dokter',
                    q: dpjpSpesialis.trim(),
                    extra: { jenispelayanan: '2', tanggal: dpjpTanggal },
                },
            );
            if (data.ok && Array.isArray(data.items)) {
                setDpjpResults(data.items);
            } else {
                setErrorMsg(data.message ?? 'Data DPJP tidak ditemukan.');
            }
        } finally {
            setLoadingDpjp(false);
        }
    };

    const searchObat = async (rowIdx: number) => {
        const kw = obatKeyword.trim();
        if (kw.length < 3) {
            setObatError('Masukkan minimal 3 karakter nama obat generik PRB.');
            return;
        }
        setObatError(null);
        setLoadingObat(true);
        setObatResults([]);
        setObatSearchRowIdx(rowIdx);
        try {
            const { data } = await postJson<{ ok?: boolean; items?: RefItem[]; message?: string }>(
                '/bpjs/vclaim/referensi/search',
                { type: 'obatprb', q: kw },
            );
            if (data.ok && Array.isArray(data.items)) {
                setObatResults(data.items);
                if (data.items.length === 0) {
                    setObatError('Obat PRB tidak ditemukan.');
                }
            } else {
                setObatError(data.message ?? 'Gagal mencari obat PRB.');
            }
        } finally {
            setLoadingObat(false);
        }
    };

    const updateObatRow = (idx: number, patch: Partial<PrbObatRow>) => {
        setObatRows((prev) => prev.map((row, i) => (i === idx ? { ...row, ...patch } : row)));
    };

    const addObatRow = () => {
        setObatRows((prev) => [...prev, { kdObat: '', nmObat: '', signa1: '1', signa2: '1', jmlObat: '30' }]);
    };

    const removeObatRow = (idx: number) => {
        setObatRows((prev) => (prev.length <= 1 ? prev : prev.filter((_, i) => i !== idx)));
        if (obatSearchRowIdx === idx) {
            setObatSearchRowIdx(null);
            setObatResults([]);
        }
    };

    const handleSubmit = async (e: FormEvent) => {
        e.preventDefault();
        setErrorMsg(null);

        const cleanObat = obatRows
            .filter((r) => r.kdObat.trim() !== '')
            .map((r) => ({
                kdObat: r.kdObat.trim(),
                signa1: r.signa1.trim() || '1',
                signa2: r.signa2.trim() || '1',
                jmlObat: r.jmlObat.trim() || '1',
            }));

        if (cleanObat.length === 0) {
            setErrorMsg('Minimal 1 obat PRB wajib diisi (gunakan kode obat BPJS).');
            return;
        }

        const payload: Record<string, unknown> =
            mode === 'insert'
                ? {
                      action: 'insert',
                      noSep: noSep.trim(),
                      noKartu: noKartu.trim(),
                      alamat: alamat.trim(),
                      email: email.trim(),
                      programPRB: programPRB.trim(),
                      kodeDPJP: kodeDPJP.trim(),
                      keterangan: keterangan.trim(),
                      saran: saran.trim(),
                      obat: cleanObat,
                  }
                : {
                      action: 'update',
                      noSrb: noSrb.trim(),
                      noSep: noSep.trim(),
                      alamat: alamat.trim(),
                      email: email.trim(),
                      kodeDPJP: kodeDPJP.trim(),
                      keterangan: keterangan.trim(),
                      saran: saran.trim(),
                      obat: cleanObat,
                  };

        setSubmitting(true);
        try {
            const { data } = await postJson<{
                ok?: boolean;
                message?: string;
                errors?: Record<string, string[]>;
                data?: Record<string, unknown> | null;
            }>('/vclaim/prb/action', payload);

            if (data.ok) {
                onSuccess(data.message ?? 'SRB PRB berhasil disimpan.', data.data ?? null);
                onClose();
            } else {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                setErrorMsg(firstErr ?? data.message ?? 'Gagal menyimpan data PRB.');
            }
        } catch {
            setErrorMsg('Terjadi kesalahan jaringan saat menghubungi server.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <Modal
            open={open}
            onClose={submitting ? () => {} : onClose}
            title={mode === 'insert' ? 'Buat SRB (PRB) Baru' : `Ubah SRB PRB ${noSrb}`}
            subtitle={
                mode === 'insert'
                    ? 'Endpoint VClaim: POST /PRB/insert'
                    : 'Endpoint VClaim: PUT /PRB/Update'
            }
            size="xl"
            footer={
                <>
                    <Button variant="secondary" onClick={onClose} disabled={submitting}>
                        Batal
                    </Button>
                    <Button type="submit" form="prb-form-modal" loading={submitting}>
                        {mode === 'insert' ? 'Simpan PRB' : 'Simpan Perubahan'}
                    </Button>
                </>
            }
        >
            <form id="prb-form-modal" onSubmit={handleSubmit} className="space-y-4">
                {errorMsg && (
                    <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200">
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{errorMsg}</span>
                    </div>
                )}

                <div className="grid gap-3 sm:grid-cols-2">
                    {mode === 'update' && (
                        <div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No. SRB
                            </label>
                            <input
                                type="text"
                                value={noSrb}
                                readOnly
                                className={`${riltInputClass} mt-1 bg-slate-100 font-mono dark:bg-slate-800`}
                            />
                        </div>
                    )}
                    <div>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            No. SEP <span className="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            required
                            value={noSep}
                            readOnly={mode === 'update'}
                            onChange={(e) => setNoSep(e.target.value)}
                            placeholder="Contoh: 0301R0011117V000008"
                            className={`${riltInputClass} mt-1 font-mono ${mode === 'update' ? 'bg-slate-100 dark:bg-slate-800' : ''}`}
                        />
                    </div>
                    {mode === 'insert' && (
                        <div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No. Kartu BPJS <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                value={noKartu}
                                onChange={(e) => setNoKartu(e.target.value)}
                                placeholder="13 digit nomor kartu peserta"
                                className={`${riltInputClass} mt-1 font-mono`}
                            />
                        </div>
                    )}
                    <div>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Email Peserta <span className="text-rose-500">*</span>
                        </label>
                        <input
                            type="email"
                            required
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="email@peserta.id"
                            className={`${riltInputClass} mt-1`}
                        />
                    </div>
                    {mode === 'insert' && (
                        <div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Program PRB <span className="text-rose-500">*</span>
                                {loadingProgram && (
                                    <span className="ml-2 text-[10px] font-normal text-slate-400">
                                        Memuat referensi...
                                    </span>
                                )}
                            </label>
                            <select
                                required
                                value={programPRB}
                                onChange={(e) => setProgramPRB(e.target.value)}
                                className={`${riltInputClass} mt-1`}
                            >
                                <option value="">Pilih program PRB</option>
                                {programOptions.map((opt) => (
                                    <option key={opt.kode} value={opt.kode ?? ''}>
                                        {opt.kode} - {opt.nama}
                                    </option>
                                ))}
                            </select>
                        </div>
                    )}
                    <div className="sm:col-span-2">
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Alamat Peserta <span className="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            required
                            value={alamat}
                            onChange={(e) => setAlamat(e.target.value)}
                            placeholder="Alamat lengkap peserta"
                            className={`${riltInputClass} mt-1`}
                        />
                    </div>
                </div>

                {/* DPJP Section */}
                <div className="rounded-lg border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                    <div className="flex flex-wrap items-end gap-3">
                        <div className="min-w-[180px] flex-1">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode DPJP <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                required
                                value={kodeDPJP}
                                onChange={(e) => setKodeDPJP(e.target.value)}
                                placeholder="Kode dokter DPJP BPJS"
                                className={`${riltInputClass} mt-1 font-mono`}
                            />
                        </div>
                        {namaDPJP && (
                            <div className="pb-1.5 text-xs text-slate-600 dark:text-slate-300">
                                Dipilih: <span className="font-semibold">{namaDPJP}</span>
                            </div>
                        )}
                        <Button
                            variant="secondary"
                            size="sm"
                            icon={<SearchIcon className="h-3.5 w-3.5" />}
                            onClick={() => setShowDpjpLookup((v) => !v)}
                        >
                            {showDpjpLookup ? 'Tutup Cari DPJP' : 'Cari DPJP'}
                        </Button>
                    </div>

                    {showDpjpLookup && (
                        <div className="mt-3 space-y-2 border-t border-slate-200 pt-3 dark:border-slate-700">
                            <div className="grid gap-2 sm:grid-cols-3">
                                <input
                                    type="text"
                                    value={dpjpSpesialis}
                                    onChange={(e) => setDpjpSpesialis(e.target.value)}
                                    placeholder="Kode Spesialis (mis. INT, JAN)"
                                    className={riltInputClass}
                                />
                                <DateInput
                                    value={dpjpTanggal}
                                    onChange={setDpjpTanggal}
                                    clearable={false}
                                    placeholder="Tanggal pelayanan"
                                />
                                <Button
                                    variant="outline"
                                    size="sm"
                                    loading={loadingDpjp}
                                    onClick={searchDpjp}
                                >
                                    Ambil Daftar DPJP
                                </Button>
                            </div>
                            {dpjpResults.length > 0 && (
                                <div className="max-h-40 overflow-y-auto rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                                    {dpjpResults.map((d) => (
                                        <button
                                            key={d.kode}
                                            type="button"
                                            onClick={() => {
                                                setKodeDPJP(d.kode ?? '');
                                                setNamaDPJP(d.nama ?? '');
                                                setShowDpjpLookup(false);
                                            }}
                                            className="flex w-full cursor-pointer items-center justify-between border-b border-slate-100 px-3 py-1.5 text-left text-xs hover:bg-slate-50 last:border-b-0 dark:border-slate-800 dark:hover:bg-slate-800"
                                        >
                                            <span className="font-medium text-slate-800 dark:text-slate-100">
                                                {d.nama}
                                            </span>
                                            <span className="font-mono text-[11px] text-slate-500">
                                                {d.kode}
                                            </span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>
                    )}
                </div>

                {/* Keterangan & Saran */}
                <div className="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Keterangan <span className="text-rose-500">*</span>
                        </label>
                        <textarea
                            required
                            rows={2}
                            value={keterangan}
                            onChange={(e) => setKeterangan(e.target.value)}
                            placeholder="Contoh: Kecukupan obat 30 hari"
                            className={`${riltInputClass} mt-1`}
                        />
                    </div>
                    <div>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Saran <span className="text-rose-500">*</span>
                        </label>
                        <textarea
                            required
                            rows={2}
                            value={saran}
                            onChange={(e) => setSaran(e.target.value)}
                            placeholder="Contoh: Pasien kontrol rutin ke FKTP"
                            className={`${riltInputClass} mt-1`}
                        />
                    </div>
                </div>

                {/* Daftar Obat PRB */}
                <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                    <div className="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div className="flex items-center gap-1.5 text-xs font-semibold text-slate-800 dark:text-slate-100">
                            <PillIcon className="h-4 w-4 text-teal-600 dark:text-teal-400" />
                            <span>Daftar Obat Generik PRB</span>
                        </div>
                        <Button variant="outline" size="xs" onClick={addObatRow}>
                            + Tambah Obat
                        </Button>
                    </div>

                    <div className="mb-3 flex flex-wrap items-center gap-2 rounded-lg bg-slate-50 p-2 dark:bg-slate-800/50">
                        <input
                            type="text"
                            value={obatKeyword}
                            onChange={(e) => setObatKeyword(e.target.value)}
                            placeholder="Cari referensi obat PRB (min. 3 huruf, mis. metformin)"
                            className={`${riltInputClass} min-w-[200px] flex-1`}
                        />
                        <Button
                            variant="secondary"
                            size="sm"
                            loading={loadingObat}
                            icon={<SearchIcon className="h-3.5 w-3.5" />}
                            onClick={() => searchObat(obatSearchRowIdx ?? obatRows.length - 1)}
                        >
                            Cari Obat
                        </Button>
                    </div>

                    {obatError && (
                        <div className="mb-2 text-[11px] text-amber-700 dark:text-amber-300">
                            {obatError}
                        </div>
                    )}

                    {obatResults.length > 0 && (
                        <div className="mb-3 max-h-40 overflow-y-auto rounded-lg border border-teal-200 bg-white dark:border-teal-900 dark:bg-slate-900">
                            {obatResults.map((item) => (
                                <button
                                    key={item.kode}
                                    type="button"
                                    onClick={() => {
                                        const targetIdx =
                                            obatSearchRowIdx !== null && obatRows[obatSearchRowIdx]
                                                ? obatSearchRowIdx
                                                : obatRows.length - 1;
                                        updateObatRow(targetIdx, {
                                            kdObat: item.kode ?? '',
                                            nmObat: item.nama ?? '',
                                        });
                                        setObatResults([]);
                                        setObatSearchRowIdx(null);
                                    }}
                                    className="flex w-full cursor-pointer items-center justify-between border-b border-slate-100 px-3 py-1.5 text-left text-xs hover:bg-teal-50/70 last:border-b-0 dark:border-slate-800 dark:hover:bg-teal-950/30"
                                >
                                    <span className="font-medium text-slate-800 dark:text-slate-100">
                                        {item.nama}
                                    </span>
                                    <span className="font-mono text-[11px] text-teal-700 dark:text-teal-400">
                                        {item.kode}
                                    </span>
                                </button>
                            ))}
                        </div>
                    )}

                    <div className="space-y-2">
                        {obatRows.map((row, idx) => (
                            <div
                                key={idx}
                                className="grid items-end gap-2 rounded-lg border border-slate-100 bg-slate-50/50 p-2 sm:grid-cols-12 dark:border-slate-800 dark:bg-slate-800/30"
                            >
                                <div className="sm:col-span-4">
                                    <label className="text-[10px] font-semibold uppercase text-slate-500">
                                        Kode Obat *
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={row.kdObat}
                                        onFocus={() => setObatSearchRowIdx(idx)}
                                        onChange={(e) => updateObatRow(idx, { kdObat: e.target.value })}
                                        placeholder="Kode obat BPJS"
                                        className={`${riltInputClass} mt-0.5 font-mono`}
                                    />
                                    {row.nmObat && (
                                        <div className="mt-0.5 truncate text-[10px] text-teal-700 dark:text-teal-400">
                                            {row.nmObat}
                                        </div>
                                    )}
                                </div>
                                <div className="sm:col-span-2">
                                    <label className="text-[10px] font-semibold uppercase text-slate-500">
                                        Signa 1 *
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={row.signa1}
                                        onChange={(e) => updateObatRow(idx, { signa1: e.target.value })}
                                        className={`${riltInputClass} mt-0.5`}
                                    />
                                </div>
                                <div className="sm:col-span-2">
                                    <label className="text-[10px] font-semibold uppercase text-slate-500">
                                        Signa 2 *
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={row.signa2}
                                        onChange={(e) => updateObatRow(idx, { signa2: e.target.value })}
                                        className={`${riltInputClass} mt-0.5`}
                                    />
                                </div>
                                <div className="sm:col-span-3">
                                    <label className="text-[10px] font-semibold uppercase text-slate-500">
                                        Jumlah Obat *
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={row.jmlObat}
                                        onChange={(e) => updateObatRow(idx, { jmlObat: e.target.value })}
                                        className={`${riltInputClass} mt-0.5`}
                                    />
                                </div>
                                <div className="flex justify-end sm:col-span-1">
                                    <button
                                        type="button"
                                        disabled={obatRows.length <= 1}
                                        onClick={() => removeObatRow(idx)}
                                        aria-label="Hapus baris obat"
                                        className="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-rose-500 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-40 dark:hover:bg-rose-950/40"
                                    >
                                        <Trash2Icon className="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </form>
        </Modal>
    );
}
