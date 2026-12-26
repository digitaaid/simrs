import { FormEvent, useEffect, useState } from 'react';
import { AlertTriangleIcon } from '@/components/layout/Icons';
import { Button } from '@/components/ui/Button';
import { DateInput } from '@/components/ui/DateInput';
import { riltInputClass } from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { getNestedString, postJson } from './SepShared';

export type SepFormMode = 'insert' | 'update';

type Props = {
    open: boolean;
    mode: SepFormMode;
    defaultTanggal: string;
    defaultPpkPelayanan: string;
    defaultJnsPelayanan: string;
    initialDetail?: Record<string, unknown> | null;
    onClose: () => void;
    onSuccess: (message: string, createdSep?: Record<string, unknown> | null) => void;
};

type FormState = {
    noSep: string;
    noKartu: string;
    tglSep: string;
    ppkPelayanan: string;
    jnsPelayanan: string;
    klsRawatHak: string;
    klsRawatNaik: string;
    pembiayaan: string;
    penanggungJawab: string;
    noMR: string;
    asalRujukan: string;
    tglRujukan: string;
    noRujukan: string;
    ppkRujukan: string;
    catatan: string;
    diagAwal: string;
    tujuan: string;
    eksekutif: string;
    cob: string;
    katarak: string;
    lakaLantas: string;
    noLP: string;
    tglKejadian: string;
    keteranganLaka: string;
    suplesi: string;
    noSepSuplesi: string;
    kdPropinsi: string;
    kdKabupaten: string;
    kdKecamatan: string;
    tujuanKunj: string;
    flagProcedure: string;
    kdPenunjang: string;
    assesmentPel: string;
    noSurat: string;
    kodeDPJP: string;
    dpjpLayan: string;
    noTelp: string;
};

function makeEmptyState(tanggal: string, ppk: string, jns: string): FormState {
    return {
        noSep: '',
        noKartu: '',
        tglSep: tanggal,
        ppkPelayanan: ppk,
        jnsPelayanan: jns === '1' ? '1' : '2',
        klsRawatHak: '3',
        klsRawatNaik: '',
        pembiayaan: '',
        penanggungJawab: '',
        noMR: '',
        asalRujukan: jns === '1' ? '2' : '1',
        tglRujukan: tanggal,
        noRujukan: '',
        ppkRujukan: ppk,
        catatan: '-',
        diagAwal: '',
        tujuan: '',
        eksekutif: '0',
        cob: '0',
        katarak: '0',
        lakaLantas: '0',
        noLP: '',
        tglKejadian: '',
        keteranganLaka: '',
        suplesi: '0',
        noSepSuplesi: '',
        kdPropinsi: '',
        kdKabupaten: '',
        kdKecamatan: '',
        tujuanKunj: '0',
        flagProcedure: '',
        kdPenunjang: '',
        assesmentPel: '',
        noSurat: '',
        kodeDPJP: '',
        dpjpLayan: '',
        noTelp: '',
    };
}

export function SepFormModal({
    open,
    mode,
    defaultTanggal,
    defaultPpkPelayanan,
    defaultJnsPelayanan,
    initialDetail,
    onClose,
    onSuccess,
}: Props) {
    const [form, setForm] = useState<FormState>(() =>
        makeEmptyState(defaultTanggal, defaultPpkPelayanan, defaultJnsPelayanan),
    );
    const [submitting, setSubmitting] = useState(false);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        if (!open) return;
        setError(null);
        if (mode === 'update' && initialDetail) {
            const hak = getNestedString(initialDetail, 'klsRawat.klsRawatHak') ??
                getNestedString(initialDetail, 'kelasRawat')?.replace(/\D/g, '') ??
                '3';
            const diagRaw = getNestedString(initialDetail, 'diagnosa') ?? '';
            const diagCode = diagRaw.includes('-') ? diagRaw.split('-')[0].trim() : diagRaw;
            setForm({
                ...makeEmptyState(defaultTanggal, defaultPpkPelayanan, defaultJnsPelayanan),
                noSep: getNestedString(initialDetail, 'noSep') ?? '',
                noKartu: getNestedString(initialDetail, 'peserta.noKartu') ?? '',
                tglSep: getNestedString(initialDetail, 'tglSep') ?? defaultTanggal,
                klsRawatHak: ['1', '2', '3'].includes(hak) ? hak : '3',
                klsRawatNaik: getNestedString(initialDetail, 'klsRawat.klsRawatNaik') ?? '',
                pembiayaan: getNestedString(initialDetail, 'klsRawat.pembiayaan') ?? '',
                penanggungJawab: getNestedString(initialDetail, 'klsRawat.penanggungJawab') ?? '',
                noMR: getNestedString(initialDetail, 'peserta.noMr') ?? '',
                catatan: getNestedString(initialDetail, 'catatan') ?? '',
                diagAwal: diagCode,
                tujuan: getNestedString(initialDetail, 'poli') ?? '',
                eksekutif: getNestedString(initialDetail, 'poliEksekutif') === '1' ? '1' : '0',
                cob: getNestedString(initialDetail, 'cob') === '1' ? '1' : '0',
                katarak: getNestedString(initialDetail, 'katarak') === '1' ? '1' : '0',
                lakaLantas: getNestedString(initialDetail, 'kdStatusKecelakaan') ?? '0',
                dpjpLayan: getNestedString(initialDetail, 'dpjp.kdDPJP') ?? '',
                noTelp: getNestedString(initialDetail, 'noTelp') ?? '',
            });
        } else {
            setForm(makeEmptyState(defaultTanggal, defaultPpkPelayanan, defaultJnsPelayanan));
        }
    }, [open, mode, initialDetail, defaultTanggal, defaultPpkPelayanan, defaultJnsPelayanan]);

    const setField = <K extends keyof FormState>(key: K, value: FormState[K]) => {
        setForm((prev) => ({ ...prev, [key]: value }));
    };

    const handleSubmit = async (e: FormEvent) => {
        e.preventDefault();
        setError(null);
        setSubmitting(true);

        const url = mode === 'insert' ? '/bpjs/vclaim/sep/insert' : '/bpjs/vclaim/sep/update';
        try {
            const { ok, data } = await postJson<{
                ok?: boolean;
                message?: string;
                data?: Record<string, unknown> | null;
            }>(url, form);
            if (ok && data.ok) {
                onSuccess(
                    data.message ??
                        (mode === 'insert' ? 'SEP 2.0 berhasil dibuat.' : 'SEP 2.0 berhasil diperbarui.'),
                    data.data ?? null,
                );
                onClose();
            } else {
                setError(data.message ?? 'Permintaan ditolak oleh server / BPJS VClaim.');
            }
        } catch {
            setError('Terjadi kesalahan jaringan saat menghubungi server.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <Modal
            open={open}
            onClose={() => {
                if (!submitting) onClose();
            }}
            title={mode === 'insert' ? 'Insert SEP VClaim 2.0' : 'Update SEP VClaim 2.0'}
            subtitle={
                mode === 'insert'
                    ? 'POST /SEP/2.0/insert — Buat Surat Eligibilitas Peserta baru'
                    : `PUT /SEP/2.0/update — ${form.noSep}`
            }
            size="xl"
            footer={
                <>
                    <Button variant="secondary" onClick={onClose} disabled={submitting}>
                        Batal
                    </Button>
                    <Button type="submit" form="sep-v2-form" loading={submitting}>
                        {mode === 'insert' ? 'Buat SEP 2.0' : 'Simpan Perubahan'}
                    </Button>
                </>
            }
        >
            <form id="sep-v2-form" onSubmit={handleSubmit} className="space-y-4">
                {error && (
                    <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                        <span>{error}</span>
                    </div>
                )}

                {/* Peserta & Layanan */}
                <section className="space-y-2.5">
                    <h4 className="border-b border-slate-200 pb-1 text-xs font-bold text-slate-700 dark:border-slate-700 dark:text-slate-200">
                        1. Peserta &amp; Pelayanan
                    </h4>
                    <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                        {mode === 'update' ? (
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No SEP
                                <input className={`${riltInputClass} mt-1 font-mono`} readOnly value={form.noSep} />
                            </label>
                        ) : (
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No Kartu BPJS *
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={form.noKartu}
                                    onChange={(e) => setField('noKartu', e.target.value)}
                                    required
                                    placeholder="13 digit no kartu"
                                />
                            </label>
                        )}
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            No Rekam Medis (No MR) *
                            <input
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={form.noMR}
                                onChange={(e) => setField('noMR', e.target.value)}
                                required
                            />
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            No Telepon Peserta *
                            <input
                                className={`${riltInputClass} mt-1`}
                                value={form.noTelp}
                                onChange={(e) => setField('noTelp', e.target.value)}
                                required
                                placeholder="08xxxxxxxxxx"
                            />
                        </label>
                        {mode === 'insert' && (
                            <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                <label htmlFor="sep-form-tgl">Tanggal SEP *</label>
                                <DateInput
                                    id="sep-form-tgl"
                                    className="mt-1 font-normal"
                                    value={form.tglSep}
                                    onChange={(v) => setField('tglSep', v)}
                                    clearable={false}
                                />
                            </div>
                        )}
                        {mode === 'insert' && (
                            <>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    PPK Pelayanan *
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={form.ppkPelayanan}
                                        onChange={(e) => setField('ppkPelayanan', e.target.value)}
                                        required
                                        placeholder="Kode PPK RS"
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Jenis Pelayanan *
                                    <select
                                        className={`${riltInputClass} mt-1 font-normal`}
                                        value={form.jnsPelayanan}
                                        onChange={(e) => setField('jnsPelayanan', e.target.value)}
                                    >
                                        <option value="2">Rawat Jalan (2)</option>
                                        <option value="1">Rawat Inap (1)</option>
                                    </select>
                                </label>
                            </>
                        )}
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Kode Diagnosa Awal (ICD-10) *
                            <input
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={form.diagAwal}
                                onChange={(e) => setField('diagAwal', e.target.value)}
                                required
                                placeholder="Mis: E10"
                            />
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Poli Tujuan
                            <input
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={form.tujuan}
                                onChange={(e) => setField('tujuan', e.target.value)}
                                placeholder="Mis: INT / IGD (kosong utk Ranap)"
                            />
                        </label>
                    </div>
                </section>

                {/* Rujukan (only insert) */}
                {mode === 'insert' && (
                    <section className="space-y-2.5">
                        <h4 className="border-b border-slate-200 pb-1 text-xs font-bold text-slate-700 dark:border-slate-700 dark:text-slate-200">
                            2. Rujukan
                        </h4>
                        <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Asal Rujukan *
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={form.asalRujukan}
                                    onChange={(e) => setField('asalRujukan', e.target.value)}
                                >
                                    <option value="1">Faskes 1 (1)</option>
                                    <option value="2">Faskes 2 / RS (2)</option>
                                </select>
                            </label>
                            <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                <label htmlFor="sep-form-tgl-rujukan">Tanggal Rujukan *</label>
                                <DateInput
                                    id="sep-form-tgl-rujukan"
                                    className="mt-1 font-normal"
                                    value={form.tglRujukan}
                                    onChange={(v) => setField('tglRujukan', v)}
                                    clearable={false}
                                />
                            </div>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No Rujukan *
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={form.noRujukan}
                                    onChange={(e) => setField('noRujukan', e.target.value)}
                                    required
                                />
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                PPK Rujukan *
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={form.ppkRujukan}
                                    onChange={(e) => setField('ppkRujukan', e.target.value)}
                                    required
                                />
                            </label>
                        </div>
                    </section>
                )}

                {/* Kelas Rawat */}
                <section className="space-y-2.5">
                    <h4 className="border-b border-slate-200 pb-1 text-xs font-bold text-slate-700 dark:border-slate-700 dark:text-slate-200">
                        {mode === 'insert' ? '3.' : '2.'} Kelas Rawat &amp; Flag Layanan
                    </h4>
                    <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Kelas Rawat Hak *
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.klsRawatHak}
                                onChange={(e) => setField('klsRawatHak', e.target.value)}
                            >
                                <option value="1">Kelas 1</option>
                                <option value="2">Kelas 2</option>
                                <option value="3">Kelas 3</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Naik Kelas (Opsional)
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.klsRawatNaik}
                                onChange={(e) => setField('klsRawatNaik', e.target.value)}
                            >
                                <option value="">Tidak Naik Kelas</option>
                                <option value="1">1 - VVIP</option>
                                <option value="2">2 - VIP</option>
                                <option value="3">3 - Kelas 1</option>
                                <option value="4">4 - Kelas 2</option>
                                <option value="5">5 - Kelas 3</option>
                                <option value="6">6 - ICCU</option>
                                <option value="7">7 - ICU</option>
                                <option value="8">8 - Diatas Kelas 1</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Pembiayaan (Jika Naik)
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.pembiayaan}
                                onChange={(e) => setField('pembiayaan', e.target.value)}
                            >
                                <option value="">-</option>
                                <option value="1">1 - Pribadi</option>
                                <option value="2">2 - Pemberi Kerja</option>
                                <option value="3">3 - Asuransi Kesehatan Tambahan</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Penanggung Jawab
                            <input
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.penanggungJawab}
                                onChange={(e) => setField('penanggungJawab', e.target.value)}
                                placeholder="Mis: Pribadi"
                            />
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Poli Eksekutif
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.eksekutif}
                                onChange={(e) => setField('eksekutif', e.target.value)}
                            >
                                <option value="0">Tidak (0)</option>
                                <option value="1">Ya (1)</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            COB
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.cob}
                                onChange={(e) => setField('cob', e.target.value)}
                            >
                                <option value="0">Tidak (0)</option>
                                <option value="1">Ya (1)</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Katarak
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.katarak}
                                onChange={(e) => setField('katarak', e.target.value)}
                            >
                                <option value="0">Tidak (0)</option>
                                <option value="1">Ya (1)</option>
                            </select>
                        </label>
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            DPJP Layan
                            <input
                                className={`${riltInputClass} mt-1 font-mono`}
                                value={form.dpjpLayan}
                                onChange={(e) => setField('dpjpLayan', e.target.value)}
                                placeholder="Kode DPJP (kosong utk Ranap)"
                            />
                        </label>
                    </div>
                </section>

                {/* Tujuan Kunjungan & SKDP (only insert) */}
                {mode === 'insert' && (
                    <section className="space-y-2.5">
                        <h4 className="border-b border-slate-200 pb-1 text-xs font-bold text-slate-700 dark:border-slate-700 dark:text-slate-200">
                            4. Tujuan Kunjungan &amp; SKDP / SPRI
                        </h4>
                        <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tujuan Kunjungan *
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={form.tujuanKunj}
                                    onChange={(e) => setField('tujuanKunj', e.target.value)}
                                >
                                    <option value="0">0 - Normal</option>
                                    <option value="1">1 - Prosedur</option>
                                    <option value="2">2 - Konsul Dokter</option>
                                </select>
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Flag Procedure
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={form.flagProcedure}
                                    onChange={(e) => setField('flagProcedure', e.target.value)}
                                >
                                    <option value="">Kosong</option>
                                    <option value="0">0 - Tidak Berkelanjutan</option>
                                    <option value="1">1 - Berkelanjutan</option>
                                </select>
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode Penunjang
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={form.kdPenunjang}
                                    onChange={(e) => setField('kdPenunjang', e.target.value)}
                                >
                                    <option value="">Kosong</option>
                                    <option value="1">1 - Radioterapi</option>
                                    <option value="2">2 - Kemoterapi</option>
                                    <option value="3">3 - Rehab Medik</option>
                                    <option value="4">4 - Rehab Psikososial</option>
                                    <option value="5">5 - Transfusi Darah</option>
                                    <option value="6">6 - Pelayanan Gigi</option>
                                    <option value="7">7 - Laboratorium</option>
                                    <option value="8">8 - USG</option>
                                    <option value="9">9 - Farmasi</option>
                                    <option value="10">10 - Lain-lain</option>
                                    <option value="11">11 - MRI</option>
                                    <option value="12">12 - HEMODIALISA</option>
                                </select>
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Assessment Pelayanan
                                <select
                                    className={`${riltInputClass} mt-1 font-normal`}
                                    value={form.assesmentPel}
                                    onChange={(e) => setField('assesmentPel', e.target.value)}
                                >
                                    <option value="">Kosong</option>
                                    <option value="1">1 - Poli tdk tersedia hari sebelumnya</option>
                                    <option value="2">2 - Jam poli berakhir</option>
                                    <option value="3">3 - Dokter tdk praktek</option>
                                    <option value="4">4 - Atas Instruksi RS</option>
                                    <option value="5">5 - Tujuan Kontrol</option>
                                </select>
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                No Surat Kontrol / SPRI
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={form.noSurat}
                                    onChange={(e) => setField('noSurat', e.target.value)}
                                />
                            </label>
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode DPJP SKDP
                                <input
                                    className={`${riltInputClass} mt-1 font-mono`}
                                    value={form.kodeDPJP}
                                    onChange={(e) => setField('kodeDPJP', e.target.value)}
                                />
                            </label>
                        </div>
                    </section>
                )}

                {/* Jaminan / Laka Lantas */}
                <section className="space-y-2.5">
                    <h4 className="border-b border-slate-200 pb-1 text-xs font-bold text-slate-700 dark:border-slate-700 dark:text-slate-200">
                        {mode === 'insert' ? '5.' : '3.'} Jaminan Kecelakaan &amp; Catatan
                    </h4>
                    <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Status Laka Lantas
                            <select
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.lakaLantas}
                                onChange={(e) => setField('lakaLantas', e.target.value)}
                            >
                                <option value="0">0 - Bukan KLL (BKLL)</option>
                                <option value="1">1 - KLL Bukan KK</option>
                                <option value="2">2 - KLL dan KK</option>
                                <option value="3">3 - Kecelakaan Kerja (KK)</option>
                            </select>
                        </label>
                        {form.lakaLantas !== '0' && (
                            <>
                                {mode === 'insert' && (
                                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        No LP
                                        <input
                                            className={`${riltInputClass} mt-1 font-mono`}
                                            value={form.noLP}
                                            onChange={(e) => setField('noLP', e.target.value)}
                                        />
                                    </label>
                                )}
                                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    <label htmlFor="sep-form-tgl-kll">Tanggal Kejadian</label>
                                    <DateInput
                                        id="sep-form-tgl-kll"
                                        className="mt-1 font-normal"
                                        value={form.tglKejadian}
                                        onChange={(v) => setField('tglKejadian', v)}
                                    />
                                </div>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Suplesi
                                    <select
                                        className={`${riltInputClass} mt-1 font-normal`}
                                        value={form.suplesi}
                                        onChange={(e) => setField('suplesi', e.target.value)}
                                    >
                                        <option value="0">Tidak (0)</option>
                                        <option value="1">Ya (1)</option>
                                    </select>
                                </label>
                                {form.suplesi === '1' && (
                                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        No SEP Suplesi
                                        <input
                                            className={`${riltInputClass} mt-1 font-mono`}
                                            value={form.noSepSuplesi}
                                            onChange={(e) => setField('noSepSuplesi', e.target.value)}
                                        />
                                    </label>
                                )}
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kd Propinsi
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={form.kdPropinsi}
                                        onChange={(e) => setField('kdPropinsi', e.target.value)}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kd Kabupaten
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={form.kdKabupaten}
                                        onChange={(e) => setField('kdKabupaten', e.target.value)}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kd Kecamatan
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={form.kdKecamatan}
                                        onChange={(e) => setField('kdKecamatan', e.target.value)}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                                    Keterangan Laka
                                    <input
                                        className={`${riltInputClass} mt-1 font-normal`}
                                        value={form.keteranganLaka}
                                        onChange={(e) => setField('keteranganLaka', e.target.value)}
                                    />
                                </label>
                            </>
                        )}
                        <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2 lg:col-span-4">
                            Catatan *
                            <input
                                className={`${riltInputClass} mt-1 font-normal`}
                                value={form.catatan}
                                onChange={(e) => setField('catatan', e.target.value)}
                                required={mode === 'insert'}
                                placeholder="Catatan SEP"
                            />
                        </label>
                    </div>
                </section>
            </form>
        </Modal>
    );
}
