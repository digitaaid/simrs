import { FormEvent, useEffect, useState } from 'react';
import { AlertTriangleIcon, SearchIcon } from '@/components/layout/Icons';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { getNestedString, postJson } from './SepShared';
import {
    JadwalDokterItem,
    PoliSpesialistikItem,
    PRB_FIELDS_BY_STATUS,
    PRB_STATUS_OPTIONS,
    SuratKontrolItem,
} from './SuratKontrolShared';

export type SuratKontrolFormMode = 'sk_insert' | 'sk_update' | 'spri_insert' | 'spri_update';

type Props = {
    open: boolean;
    mode: SuratKontrolFormMode;
    initialItem: SuratKontrolItem | null;
    defaultDate: string;
    onClose: () => void;
    onSaved: (message: string, result?: Record<string, unknown> | null) => void;
};

export function SuratKontrolFormModal({
    open,
    mode,
    initialItem,
    defaultDate,
    onClose,
    onSaved,
}: Props) {
    const isSpri = mode === 'spri_insert' || mode === 'spri_update';
    const isUpdate = mode === 'sk_update' || mode === 'spri_update';
    const jenisKontrol = isSpri ? '1' : '2';

    const [noSuratKontrol, setNoSuratKontrol] = useState('');
    const [noSEP, setNoSEP] = useState('');
    const [noKartu, setNoKartu] = useState('');
    const [tglRencanaKontrol, setTglRencanaKontrol] = useState(defaultDate);
    const [poliKontrol, setPoliKontrol] = useState('');
    const [kodeDokter, setKodeDokter] = useState('');

    // Lookup state
    const [sepPreview, setSepPreview] = useState<Record<string, unknown> | null>(null);
    const [loadingSep, setLoadingSep] = useState(false);
    const [polis, setPolis] = useState<PoliSpesialistikItem[]>([]);
    const [loadingPoli, setLoadingPoli] = useState(false);
    const [dokters, setDokters] = useState<JadwalDokterItem[]>([]);
    const [loadingDokter, setLoadingDokter] = useState(false);

    // v2 Form PRB state (only for Surat Kontrol)
    const [usePrb, setUsePrb] = useState(false);
    const [kdStatusPRB, setKdStatusPRB] = useState('');
    const [prbValues, setPrbValues] = useState<Record<string, string | boolean>>({});

    const [submitting, setSubmitting] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    useEffect(() => {
        if (!open) return;
        setErrorMsg(null);
        setSepPreview(null);
        setPolis([]);
        setDokters([]);
        setUsePrb(false);
        setKdStatusPRB('');
        setPrbValues({});

        if (isUpdate && initialItem) {
            setNoSuratKontrol(initialItem.noSuratKontrol ?? '');
            setNoSEP(initialItem.noSepAsalKontrol ?? '');
            setNoKartu(initialItem.noKartu ?? '');
            setTglRencanaKontrol(initialItem.tglRencanaKontrol ?? defaultDate);
            setPoliKontrol(initialItem.poliTujuan ?? '');
            setKodeDokter(initialItem.kodeDokter ?? '');
        } else {
            setNoSuratKontrol('');
            setNoSEP(initialItem?.noSepAsalKontrol ?? '');
            setNoKartu(initialItem?.noKartu ?? '');
            setTglRencanaKontrol(defaultDate);
            setPoliKontrol('');
            setKodeDokter('');
        }
    }, [open, mode, initialItem, defaultDate, isUpdate]);

    const handleCariSep = async () => {
        const nomor = noSEP.trim();
        if (!nomor) {
            setErrorMsg('Isi No. SEP terlebih dahulu untuk memeriksa SEP.');
            return;
        }
        setLoadingSep(true);
        setErrorMsg(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>('/bpjs/vclaim/surat-kontrol/cari-sep', { noSep: nomor });
            if (res.ok && res.data.ok && res.data.data) {
                setSepPreview(res.data.data);
                const noka = getNestedString(res.data.data, 'peserta.noKartu');
                if (noka) setNoKartu(noka);
            } else {
                setSepPreview(null);
                setErrorMsg(res.data.message ?? 'SEP tidak ditemukan di VClaim BPJS.');
            }
        } catch {
            setErrorMsg('Gagal menghubungi server untuk mencari SEP.');
        } finally {
            setLoadingSep(false);
        }
    };

    const handleLoadPoli = async () => {
        const nomor = (isSpri ? noKartu : noSEP).trim();
        if (!nomor || !tglRencanaKontrol) {
            setErrorMsg(
                isSpri
                    ? 'Isi No. Kartu dan Tanggal Rencana terlebih dahulu.'
                    : 'Isi No. SEP dan Tanggal Rencana Kontrol terlebih dahulu.',
            );
            return;
        }
        setLoadingPoli(true);
        setErrorMsg(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: PoliSpesialistikItem[];
            }>('/bpjs/vclaim/surat-kontrol/poli', {
                jenisKontrol,
                nomor,
                tglRencanaKontrol,
            });
            if (res.ok && res.data.ok) {
                setPolis(res.data.data ?? []);
                if ((res.data.data ?? []).length === 0) {
                    setErrorMsg('Tidak ada poli spesialistik tersedia untuk tanggal tersebut.');
                }
            } else {
                setPolis([]);
                setErrorMsg(res.data.message ?? 'Gagal memuat daftar poli spesialistik.');
            }
        } catch {
            setErrorMsg('Gagal menghubungi server untuk memuat poli spesialistik.');
        } finally {
            setLoadingPoli(false);
        }
    };

    const handleLoadDokter = async (overridePoli?: string) => {
        const kdPoli = (overridePoli ?? poliKontrol).trim();
        if (!kdPoli || !tglRencanaKontrol) {
            setErrorMsg('Isi Kode Poli dan Tanggal Rencana terlebih dahulu.');
            return;
        }
        setLoadingDokter(true);
        setErrorMsg(null);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: JadwalDokterItem[];
            }>('/bpjs/vclaim/surat-kontrol/dokter', {
                jenisKontrol,
                kodePoli: kdPoli,
                tglRencanaKontrol,
            });
            if (res.ok && res.data.ok) {
                setDokters(res.data.data ?? []);
                if ((res.data.data ?? []).length === 0) {
                    setErrorMsg('Tidak ada jadwal praktek dokter pada tanggal tersebut.');
                }
            } else {
                setDokters([]);
                setErrorMsg(res.data.message ?? 'Gagal memuat jadwal dokter.');
            }
        } catch {
            setErrorMsg('Gagal menghubungi server untuk memuat jadwal dokter.');
        } finally {
            setLoadingDokter(false);
        }
    };

    const buildFormPRB = () => {
        if (isSpri || !usePrb || !kdStatusPRB) return null;
        const fields = PRB_FIELDS_BY_STATUS[kdStatusPRB] ?? [];
        const data: Record<string, string | number | null> = {};
        for (const f of fields) {
            const raw = prbValues[f.key];
            if (f.type === 'checkbox') {
                data[f.key] = raw ? 1 : 0;
            } else {
                const str = String(raw ?? '').trim();
                data[f.key] = str === '' ? null : str;
            }
        }
        return {
            kdStatusPRB,
            data,
        };
    };

    const handleSubmit = async (e: FormEvent) => {
        e.preventDefault();
        setErrorMsg(null);

        if (isSpri) {
            if (!isUpdate && !noKartu.trim()) {
                setErrorMsg('No. Kartu BPJS wajib diisi untuk membuat SPRI.');
                return;
            }
            if (isUpdate && !noSuratKontrol.trim()) {
                setErrorMsg('No. SPRI wajib diisi.');
                return;
            }
        } else {
            if (isUpdate && !noSuratKontrol.trim()) {
                setErrorMsg('No. Surat Kontrol wajib diisi.');
                return;
            }
            if (!noSEP.trim()) {
                setErrorMsg('No. SEP Asal wajib diisi.');
                return;
            }
        }
        if (!tglRencanaKontrol || !poliKontrol.trim() || !kodeDokter.trim()) {
            setErrorMsg('Tanggal rencana, kode poli, dan kode dokter wajib diisi.');
            return;
        }
        if (!isSpri && usePrb && !kdStatusPRB) {
            setErrorMsg('Pilih Kategori PRB jika mengaktifkan Form PRB (v2).');
            return;
        }

        const endpointMap: Record<SuratKontrolFormMode, string> = {
            sk_insert: '/bpjs/vclaim/surat-kontrol/insert',
            sk_update: '/bpjs/vclaim/surat-kontrol/update',
            spri_insert: '/bpjs/vclaim/surat-kontrol/spri/insert',
            spri_update: '/bpjs/vclaim/surat-kontrol/spri/update',
        };

        const formPRB = buildFormPRB();
        const payload: Record<string, unknown> = isSpri
            ? isUpdate
                ? {
                      noSPRI: noSuratKontrol.trim(),
                      poliKontrol: poliKontrol.trim(),
                      kodeDokter: kodeDokter.trim(),
                      tglRencanaKontrol,
                  }
                : {
                      noKartu: noKartu.trim(),
                      poliKontrol: poliKontrol.trim(),
                      kodeDokter: kodeDokter.trim(),
                      tglRencanaKontrol,
                  }
            : {
                  ...(isUpdate ? { noSuratKontrol: noSuratKontrol.trim() } : {}),
                  noSEP: noSEP.trim(),
                  poliKontrol: poliKontrol.trim(),
                  kodeDokter: kodeDokter.trim(),
                  tglRencanaKontrol,
                  useV2: usePrb && formPRB !== null,
                  ...(formPRB ? { formPRB } : {}),
              };

        setSubmitting(true);
        try {
            const res = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>(endpointMap[mode], payload);
            if (res.ok && res.data.ok) {
                onSaved(res.data.message ?? 'Data berhasil disimpan ke VClaim BPJS.', res.data.data ?? null);
                onClose();
            } else {
                setErrorMsg(res.data.message ?? 'Gagal menyimpan data ke VClaim BPJS.');
            }
        } catch {
            setErrorMsg('Terjadi kesalahan jaringan saat menyimpan data.');
        } finally {
            setSubmitting(false);
        }
    };

    const titleMap: Record<SuratKontrolFormMode, string> = {
        sk_insert: 'Buat Surat Kontrol Baru',
        sk_update: 'Edit Surat Kontrol',
        spri_insert: 'Buat SPRI (Rawat Inap)',
        spri_update: 'Edit SPRI (Rawat Inap)',
    };

    const prbFields = kdStatusPRB ? (PRB_FIELDS_BY_STATUS[kdStatusPRB] ?? []) : [];

    return (
        <Modal
            open={open}
            onClose={onClose}
            title={titleMap[mode]}
            size="lg"
            footer={
                <>
                    <Button type="button" variant="secondary" size="sm" onClick={onClose} disabled={submitting}>
                        Batal
                    </Button>
                    <Button
                        type="submit"
                        form="surat-kontrol-form"
                        variant="primary"
                        size="sm"
                        loading={submitting}
                    >
                        {isUpdate ? 'Simpan Perubahan' : isSpri ? 'Buat SPRI' : usePrb ? 'Buat Surat Kontrol (v2)' : 'Buat Surat Kontrol'}
                    </Button>
                </>
            }
        >
            <form id="surat-kontrol-form" onSubmit={handleSubmit} className="space-y-4">
                {errorMsg && (
                    <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                        <span>{errorMsg}</span>
                    </div>
                )}

                {isSpri && (
                    <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
                        SPRI menggunakan <strong>No. Kartu BPJS</strong> (bukan No. SEP). Tanggal rencana rawat inap sebaiknya dalam rentang maksimal 1 bulan.
                    </div>
                )}

                <div className="grid gap-3 sm:grid-cols-2">
                    {isUpdate && (
                        <div className="sm:col-span-2">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                {isSpri ? 'No. SPRI' : 'No. Surat Kontrol'}
                            </label>
                            <input
                                type="text"
                                className={`${riltInputClass} mt-1 bg-slate-100 font-mono dark:bg-slate-800`}
                                value={noSuratKontrol}
                                readOnly
                            />
                        </div>
                    )}

                    {isSpri && !isUpdate ? (
                        <div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No. Kartu BPJS <span className="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={noKartu}
                                onChange={(e) => setNoKartu(e.target.value)}
                                placeholder="0001234567890"
                                required
                            />
                        </div>
                    ) : !isSpri ? (
                        <div className="sm:col-span-2">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No. SEP Asal <span className="text-rose-500">*</span>
                            </label>
                            <div className="mt-1 flex gap-2">
                                <input
                                    type="text"
                                    className={`${riltInputClass} flex-1 font-mono`}
                                    value={noSEP}
                                    onChange={(e) => setNoSEP(e.target.value)}
                                    placeholder="Masukkan 19 digit No. SEP asal"
                                    required
                                />
                                <Button
                                    type="button"
                                    variant="secondary"
                                    size="sm"
                                    loading={loadingSep}
                                    onClick={handleCariSep}
                                >
                                    <SearchIcon className="h-3.5 w-3.5" />
                                    Cek SEP
                                </Button>
                            </div>
                        </div>
                    ) : null}

                    <div>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            {isSpri ? 'Tanggal Rencana Rawat Inap' : 'Tanggal Rencana Kontrol'}{' '}
                            <span className="text-rose-500">*</span>
                        </label>
                        <div className="mt-1">
                            <DateInput
                                value={tglRencanaKontrol}
                                onChange={setTglRencanaKontrol}
                                required
                            />
                        </div>
                    </div>

                    {isSpri && isUpdate && (
                        <div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No. Kartu (Opsional untuk ambil poli)
                            </label>
                            <input
                                type="text"
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={noKartu}
                                onChange={(e) => setNoKartu(e.target.value)}
                                placeholder="0001234567890"
                            />
                        </div>
                    )}
                </div>

                {sepPreview && (
                    <div className="grid gap-2 rounded-lg border border-teal-200 bg-teal-50/70 p-3 text-xs dark:border-teal-900 dark:bg-teal-950/30 sm:grid-cols-3">
                        <div>
                            <div className="text-[10px] font-semibold uppercase text-teal-700 dark:text-teal-400">Pasien</div>
                            <div className="font-semibold text-slate-800 dark:text-slate-100">
                                {getNestedString(sepPreview, 'peserta.nama') ?? '-'}
                            </div>
                            <div className="font-mono text-[10px] text-slate-500">
                                {getNestedString(sepPreview, 'peserta.noKartu') ?? '-'}
                            </div>
                        </div>
                        <div>
                            <div className="text-[10px] font-semibold uppercase text-teal-700 dark:text-teal-400">Tgl / Poli SEP</div>
                            <div>{getNestedString(sepPreview, 'tglSep') ?? '-'}</div>
                            <div className="text-[10px] text-slate-500">{getNestedString(sepPreview, 'poli') ?? '-'}</div>
                        </div>
                        <div>
                            <div className="text-[10px] font-semibold uppercase text-teal-700 dark:text-teal-400">Diagnosa</div>
                            <div className="line-clamp-2">{getNestedString(sepPreview, 'diagnosa') ?? '-'}</div>
                        </div>
                    </div>
                )}

                <div className="grid gap-3 rounded-lg border border-slate-200 bg-slate-50/60 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2">
                    <div>
                        <div className="flex items-center justify-between gap-2">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode Poli Tujuan <span className="text-rose-500">*</span>
                            </label>
                            <button
                                type="button"
                                onClick={handleLoadPoli}
                                disabled={loadingPoli}
                                className="cursor-pointer text-[11px] font-semibold text-teal-600 hover:underline disabled:opacity-50 dark:text-teal-400"
                            >
                                {loadingPoli ? 'Memuat...' : 'Ambil List Poli'}
                            </button>
                        </div>
                        {polis.length > 0 ? (
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={poliKontrol}
                                onChange={(e) => {
                                    const v = e.target.value;
                                    setPoliKontrol(v);
                                    if (v) void handleLoadDokter(v);
                                }}
                                required
                            >
                                <option value="">-- Pilih Poli Spesialistik --</option>
                                {polis.map((p, idx) => (
                                    <option key={`${p.kodePoli}-${idx}`} value={p.kodePoli ?? ''}>
                                        {p.kodePoli} - {p.namaPoli} (Terisi {p.jmlRencanaKontroldanRujukan ?? 0}/{p.kapasitas ?? 0})
                                    </option>
                                ))}
                            </select>
                        ) : (
                            <input
                                type="text"
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={poliKontrol}
                                onChange={(e) => setPoliKontrol(e.target.value.toUpperCase())}
                                placeholder="mis. INT, ANA, BED"
                                required
                            />
                        )}
                    </div>

                    <div>
                        <div className="flex items-center justify-between gap-2">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode Dokter (DPJP) <span className="text-rose-500">*</span>
                            </label>
                            <button
                                type="button"
                                onClick={() => void handleLoadDokter()}
                                disabled={loadingDokter}
                                className="cursor-pointer text-[11px] font-semibold text-teal-600 hover:underline disabled:opacity-50 dark:text-teal-400"
                            >
                                {loadingDokter ? 'Memuat...' : 'Ambil Jadwal Dokter'}
                            </button>
                        </div>
                        {dokters.length > 0 ? (
                            <select
                                className={`${riltInputClass} mt-1`}
                                value={kodeDokter}
                                onChange={(e) => setKodeDokter(e.target.value)}
                                required
                            >
                                <option value="">-- Pilih Dokter --</option>
                                {dokters.map((d, idx) => (
                                    <option key={`${d.kodeDokter}-${idx}`} value={String(d.kodeDokter ?? '')}>
                                        {d.namaDokter} ({d.jadwalPraktek ?? '-'}, Kap. {d.kapasitas ?? 0})
                                    </option>
                                ))}
                            </select>
                        ) : (
                            <input
                                type="text"
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={kodeDokter}
                                onChange={(e) => setKodeDokter(e.target.value)}
                                placeholder="Kode dokter BPJS"
                                required
                            />
                        )}
                    </div>
                </div>

                {!isSpri && (
                    <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                        <label className="flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-200">
                            <input
                                type="checkbox"
                                className="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                checked={usePrb}
                                onChange={(e) => {
                                    setUsePrb(e.target.checked);
                                    if (!e.target.checked) {
                                        setKdStatusPRB('');
                                        setPrbValues({});
                                    }
                                }}
                            />
                            Gunakan Endpoint v2 (Sertakan Form PRB)
                        </label>
                        {usePrb && (
                            <div className="mt-3 space-y-3">
                                <div>
                                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Kategori PRB <span className="text-rose-500">*</span>
                                    </label>
                                    <select
                                        className={`${riltInputClass} mt-1`}
                                        value={kdStatusPRB}
                                        onChange={(e) => {
                                            setKdStatusPRB(e.target.value);
                                            setPrbValues({});
                                        }}
                                        required
                                    >
                                        <option value="">-- Pilih Kategori PRB --</option>
                                        {PRB_STATUS_OPTIONS.map((opt) => (
                                            <option key={opt.value} value={opt.value}>
                                                {opt.label}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                {prbFields.length > 0 && (
                                    <div className="grid gap-2.5 sm:grid-cols-2">
                                        {prbFields.map((field) =>
                                            field.type === 'checkbox' ? (
                                                <label
                                                    key={field.key}
                                                    className="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-700 dark:border-slate-700 dark:text-slate-200"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        className="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                                        checked={Boolean(prbValues[field.key])}
                                                        onChange={(e) =>
                                                            setPrbValues((prev) => ({
                                                                ...prev,
                                                                [field.key]: e.target.checked,
                                                            }))
                                                        }
                                                    />
                                                    {field.label}
                                                </label>
                                            ) : (
                                                <label
                                                    key={field.key}
                                                    className="text-xs font-medium text-slate-700 dark:text-slate-200"
                                                >
                                                    {field.label}
                                                    <input
                                                        type="number"
                                                        step={field.step}
                                                        min={field.min}
                                                        max={field.max}
                                                        className={`${riltInputClass} mt-1`}
                                                        value={String(prbValues[field.key] ?? '')}
                                                        onChange={(e) =>
                                                            setPrbValues((prev) => ({
                                                                ...prev,
                                                                [field.key]: e.target.value,
                                                            }))
                                                        }
                                                    />
                                                </label>
                                            ),
                                        )}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                )}
            </form>
        </Modal>
    );
}
