import { Head, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { DateInput, formatTanggalIndonesia } from '@/components/ui/DateInput';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Props = {
    filters: { tanggal: string; jenispelayanan: string };
    lpks: Record<string, unknown>[];
    errorMsg: string | null;
};

type DiagnosaItem = {
    kode: string;
    level: '1' | '2';
};

type ProcedureItem = {
    kode: string;
};

type LpkFormState = {
    noSep: string;
    tglMasuk: string;
    tglKeluar: string;
    jaminan: string;
    poli: string;
    ruangRawat: string;
    kelasRawat: string;
    spesialistik: string;
    caraKeluar: string;
    kondisiPulang: string;
    diagnosa: DiagnosaItem[];
    procedure: ProcedureItem[];
    tindakLanjut: '1' | '2' | '3' | '4';
    kodePPK: string;
    tglKontrol: string;
    poliKontrol: string;
    DPJP: string;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function emptyForm(defaultDate: string): LpkFormState {
    return {
        noSep: '',
        tglMasuk: defaultDate,
        tglKeluar: defaultDate,
        jaminan: '1',
        poli: '',
        ruangRawat: '1',
        kelasRawat: '3',
        spesialistik: '1',
        caraKeluar: '1',
        kondisiPulang: '1',
        diagnosa: [{ kode: '', level: '1' }],
        procedure: [],
        tindakLanjut: '1',
        kodePPK: '',
        tglKontrol: '',
        poliKontrol: '',
        DPJP: '',
    };
}

function getKode(obj: unknown): string {
    if (obj && typeof obj === 'object' && 'kode' in obj) {
        return String((obj as Record<string, unknown>).kode ?? '');
    }
    return typeof obj === 'string' ? obj : '';
}

function mapItemToForm(item: Record<string, unknown>, defaultDate: string): LpkFormState {
    const perawatan = (item.perawatan as Record<string, unknown>) ?? {};
    const rencanaTL = (item.rencanaTL as Record<string, unknown>) ?? {};
    const dirujukKe = (rencanaTL.dirujukKe as Record<string, unknown>) ?? {};
    const kontrolKembali = (rencanaTL.kontrolKembali as Record<string, unknown>) ?? {};
    const poliObj = item.poli;
    const rawDiag = Array.isArray(item.diagnosa) ? item.diagnosa : [];
    const rawProc = Array.isArray(item.procedure) ? item.procedure : [];

    const diagnosa: DiagnosaItem[] =
        rawDiag.length > 0
            ? rawDiag.map((d) => {
                  const row = (d as Record<string, unknown>) ?? {};
                  return {
                      kode: getKode(row.list ?? row),
                      level: String(row.level ?? '1') === '2' ? '2' : '1',
                  };
              })
            : [{ kode: '', level: '1' }];

    const procedure: ProcedureItem[] = rawProc
        .map((p) => {
            const row = (p as Record<string, unknown>) ?? {};
            return { kode: getKode(row.list ?? row) };
        })
        .filter((p) => p.kode !== '');

    const tlRaw = String(rencanaTL.tindakLanjut ?? '1');
    const tindakLanjut: '1' | '2' | '3' | '4' =
        tlRaw === '2' || tlRaw === '3' || tlRaw === '4' ? tlRaw : '1';

    return {
        noSep: String(item.noSep ?? ''),
        tglMasuk: String(item.tglMasuk ?? defaultDate),
        tglKeluar: String(item.tglKeluar ?? defaultDate),
        jaminan: String(item.jaminan ?? '1'),
        poli: typeof poliObj === 'object' && poliObj !== null ? String((poliObj as Record<string, unknown>).poli ?? getKode(poliObj)) : String(poliObj ?? ''),
        ruangRawat: getKode(perawatan.ruangRawat) || '1',
        kelasRawat: getKode(perawatan.kelasRawat) || '3',
        spesialistik: getKode(perawatan.spesialistik) || '1',
        caraKeluar: getKode(perawatan.caraKeluar) || '1',
        kondisiPulang: getKode(perawatan.kondisiPulang) || '1',
        diagnosa,
        procedure,
        tindakLanjut,
        kodePPK: String(dirujukKe.kodePPK ?? ''),
        tglKontrol: String(kontrolKembali.tglKontrol ?? ''),
        poliKontrol: getKode(kontrolKembali.poli),
        DPJP: getKode(item.DPJP),
    };
}

export default function LpkIndex({ filters, lpks, errorMsg }: Props) {
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [jenispelayanan, setJenispelayanan] = useState(filters.jenispelayanan);

    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(false);
    const [form, setForm] = useState<LpkFormState>(() => emptyForm(filters.tanggal));
    const [submitting, setSubmitting] = useState(false);
    const [deletingSep, setDeletingSep] = useState<string | null>(null);
    const [feedback, setFeedback] = useState<{ ok: boolean; message: string } | null>(null);

    const reloadList = () => {
        router.get(
            '/lpk',
            { tanggal, jenispelayanan },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const submitFilter = (e: FormEvent) => {
        e.preventDefault();
        if (!tanggal) return;
        reloadList();
    };

    const openCreate = () => {
        setEditing(false);
        setForm(emptyForm(tanggal));
        setFeedback(null);
        setModalOpen(true);
    };

    const openEdit = (item: Record<string, unknown>) => {
        setEditing(true);
        setForm(mapItemToForm(item, tanggal));
        setFeedback(null);
        setModalOpen(true);
    };

    const submitForm = async (e: FormEvent) => {
        e.preventDefault();
        setSubmitting(true);
        setFeedback(null);
        try {
            const url = editing ? '/lpk/update' : '/lpk/insert';
            const res = await fetch(url, {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    ...form,
                    diagnosa: form.diagnosa.filter((d) => d.kode.trim() !== ''),
                    procedure: form.procedure.filter((p) => p.kode.trim() !== ''),
                }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                setFeedback({ ok: false, message: json.message ?? 'Gagal menyimpan LPK.' });
                return;
            }
            setFeedback({ ok: true, message: json.message ?? 'LPK berhasil disimpan.' });
            setModalOpen(false);
            reloadList();
        } catch {
            setFeedback({ ok: false, message: 'Gagal menghubungi server SIMRS.' });
        } finally {
            setSubmitting(false);
        }
    };

    const handleDelete = async (noSep: string) => {
        if (!noSep || !window.confirm(`Hapus LPK untuk No. SEP ${noSep}?`)) {
            return;
        }
        setDeletingSep(noSep);
        setFeedback(null);
        try {
            const res = await fetch('/lpk', {
                method: 'DELETE',
                headers: csrfHeaders(),
                body: JSON.stringify({ noSep }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                setFeedback({ ok: false, message: json.message ?? 'Gagal menghapus LPK.' });
                return;
            }
            setFeedback({ ok: true, message: json.message ?? `LPK ${noSep} berhasil dihapus.` });
            reloadList();
        } catch {
            setFeedback({ ok: false, message: 'Gagal menghubungi server SIMRS.' });
        } finally {
            setDeletingSep(null);
        }
    };

    const updateDiagnosa = (idx: number, patch: Partial<DiagnosaItem>) => {
        setForm((prev) => ({
            ...prev,
            diagnosa: prev.diagnosa.map((row, i) => (i === idx ? { ...row, ...patch } : row)),
        }));
    };

    const updateProcedure = (idx: number, kode: string) => {
        setForm((prev) => ({
            ...prev,
            procedure: prev.procedure.map((row, i) => (i === idx ? { kode } : row)),
        }));
    };

    return (
        <AppLayout
            title="Lembar Pengajuan Klaim (LPK)"
            subtitle="Kelola Lembar Pengajuan Klaim VClaim BPJS (Insert, Update, Delete, Cari)"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'VClaim BPJS' },
                { label: 'Lembar Pengajuan Klaim' },
            ]}
        >
            <Head title="Lembar Pengajuan Klaim (LPK)" />

            <PageCard
                title="Data Lembar Pengajuan Klaim (LPK)"
                subtitle={`${lpks.length} data ditemukan`}
                actions={
                    <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                        + Buat LPK
                    </button>
                }
            >
                <form
                    onSubmit={submitFilter}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="lpk-tanggal">Tanggal Masuk</label>
                        <DateInput
                            id="lpk-tanggal"
                            name="tanggal"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={setTanggal}
                            clearable={false}
                            placeholder="Pilih tanggal masuk"
                        />
                    </div>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Jenis Pelayanan
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={jenispelayanan}
                            onChange={(e) => setJenispelayanan(e.target.value)}
                        >
                            <option value="2">Rawat Jalan (2)</option>
                            <option value="1">Rawat Inap (1)</option>
                        </select>
                    </label>
                    <div className="flex items-end">
                        <button type="submit" className={riltButtonPrimaryClass}>
                            Cari LPK
                        </button>
                    </div>
                </form>

                {feedback && (
                    <div
                        className={`mb-4 rounded-lg border px-3 py-2 text-xs ${
                            feedback.ok
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200'
                                : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200'
                        }`}
                    >
                        {feedback.message}
                    </div>
                )}

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[760px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No SEP</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tgl Masuk / Keluar</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Peserta</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Ruang / Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">DPJP</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {lpks.map((item, idx) => {
                                const noSep = String(item.noSep ?? '');
                                const peserta = (item.peserta as Record<string, unknown>) ?? {};
                                const perawatan = (item.perawatan as Record<string, unknown>) ?? {};
                                const ruang = (perawatan.ruangRawat as Record<string, unknown>) ?? {};
                                const dpjp = (item.DPJP as Record<string, unknown>) ?? {};
                                return (
                                    <tr key={noSep || idx} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                            {noSep || '-'}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {item.tglMasuk ? formatTanggalIndonesia(String(item.tglMasuk)) : '-'} /{' '}
                                            {item.tglKeluar ? formatTanggalIndonesia(String(item.tglKeluar)) : '-'}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(peserta.nama ?? '-')} ({String(peserta.noKartu ?? '-')})
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(ruang.nama ?? item.poli ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                            {String(dpjp.nama ?? '-')}
                                        </td>
                                        <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(item)}
                                                    className={riltButtonSecondaryClass}
                                                >
                                                    Edit
                                                </button>
                                                <button
                                                    type="button"
                                                    disabled={deletingSep === noSep || !noSep}
                                                    onClick={() => void handleDelete(noSep)}
                                                    className={riltButtonDangerClass}
                                                >
                                                    {deletingSep === noSep ? 'Menghapus…' : 'Hapus'}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                );
                            })}
                            {lpks.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Belum ada data LPK.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {modalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
                    <div className="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="mb-4 flex items-center justify-between border-b border-slate-200 pb-3 dark:border-slate-700">
                            <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {editing ? `Edit LPK (${form.noSep})` : 'Buat Lembar Pengajuan Klaim (LPK)'}
                            </h3>
                            <button
                                type="button"
                                onClick={() => setModalOpen(false)}
                                className="text-xs font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-slate-200"
                            >
                                Tutup
                            </button>
                        </div>

                        <form onSubmit={submitForm} className="space-y-4">
                            <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    No. SEP *
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono`}
                                        value={form.noSep}
                                        disabled={editing}
                                        required
                                        onChange={(e) => setForm({ ...form, noSep: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tgl Masuk *
                                    <input
                                        type="date"
                                        className={`${riltInputClass} mt-1`}
                                        value={form.tglMasuk}
                                        required
                                        onChange={(e) => setForm({ ...form, tglMasuk: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tgl Keluar *
                                    <input
                                        type="date"
                                        className={`${riltInputClass} mt-1`}
                                        value={form.tglKeluar}
                                        required
                                        onChange={(e) => setForm({ ...form, tglKeluar: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Jaminan *
                                    <select
                                        className={`${riltInputClass} mt-1`}
                                        value={form.jaminan}
                                        onChange={(e) => setForm({ ...form, jaminan: e.target.value })}
                                    >
                                        <option value="1">1 - JKN</option>
                                    </select>
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode Poli
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="mis. INT"
                                        value={form.poli}
                                        onChange={(e) => setForm({ ...form, poli: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode DPJP *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode dokter BPJS"
                                        value={form.DPJP}
                                        required
                                        onChange={(e) => setForm({ ...form, DPJP: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Ruang Rawat *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode ref ruangrawat"
                                        value={form.ruangRawat}
                                        required
                                        onChange={(e) => setForm({ ...form, ruangRawat: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kelas Rawat *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode ref kelasrawat"
                                        value={form.kelasRawat}
                                        required
                                        onChange={(e) => setForm({ ...form, kelasRawat: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Spesialistik *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode ref spesialistik"
                                        value={form.spesialistik}
                                        required
                                        onChange={(e) => setForm({ ...form, spesialistik: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Cara Keluar *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode ref carakeluar"
                                        value={form.caraKeluar}
                                        required
                                        onChange={(e) => setForm({ ...form, caraKeluar: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kondisi Pulang *
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        placeholder="Kode ref pascapulang"
                                        value={form.kondisiPulang}
                                        required
                                        onChange={(e) => setForm({ ...form, kondisiPulang: e.target.value })}
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tindak Lanjut *
                                    <select
                                        className={`${riltInputClass} mt-1`}
                                        value={form.tindakLanjut}
                                        onChange={(e) =>
                                            setForm({
                                                ...form,
                                                tindakLanjut: e.target.value as '1' | '2' | '3' | '4',
                                            })
                                        }
                                    >
                                        <option value="1">1 - Diperbolehkan Pulang</option>
                                        <option value="2">2 - Pemeriksaan Penunjang</option>
                                        <option value="3">3 - Dirujuk Ke</option>
                                        <option value="4">4 - Kontrol Kembali</option>
                                    </select>
                                </label>
                            </div>

                            {form.tindakLanjut === '3' && (
                                <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode PPK Dirujuk
                                    <input
                                        className={`${riltInputClass} mt-1`}
                                        value={form.kodePPK}
                                        onChange={(e) => setForm({ ...form, kodePPK: e.target.value })}
                                    />
                                </label>
                            )}

                            {form.tindakLanjut === '4' && (
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Tanggal Kontrol Kembali
                                        <input
                                            type="date"
                                            className={`${riltInputClass} mt-1`}
                                            value={form.tglKontrol}
                                            onChange={(e) => setForm({ ...form, tglKontrol: e.target.value })}
                                        />
                                    </label>
                                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Kode Poli Kontrol
                                        <input
                                            className={`${riltInputClass} mt-1`}
                                            value={form.poliKontrol}
                                            onChange={(e) => setForm({ ...form, poliKontrol: e.target.value })}
                                        />
                                    </label>
                                </div>
                            )}

                            <div className="space-y-2 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                                <div className="flex items-center justify-between">
                                    <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Diagnosa (ICD-10) *
                                    </span>
                                    <button
                                        type="button"
                                        onClick={() =>
                                            setForm({
                                                ...form,
                                                diagnosa: [...form.diagnosa, { kode: '', level: '2' }],
                                            })
                                        }
                                        className={riltButtonSecondaryClass}
                                    >
                                        + Diagnosa
                                    </button>
                                </div>
                                {form.diagnosa.map((row, idx) => (
                                    <div key={idx} className="grid gap-2 sm:grid-cols-5">
                                        <input
                                            className={`${riltInputClass} sm:col-span-3`}
                                            placeholder="Kode ICD-10 (mis. A00.1)"
                                            value={row.kode}
                                            required={idx === 0}
                                            onChange={(e) => updateDiagnosa(idx, { kode: e.target.value })}
                                        />
                                        <select
                                            className={riltInputClass}
                                            value={row.level}
                                            onChange={(e) =>
                                                updateDiagnosa(idx, {
                                                    level: e.target.value === '2' ? '2' : '1',
                                                })
                                            }
                                        >
                                            <option value="1">Primer (1)</option>
                                            <option value="2">Sekunder (2)</option>
                                        </select>
                                        <button
                                            type="button"
                                            disabled={form.diagnosa.length <= 1}
                                            onClick={() =>
                                                setForm({
                                                    ...form,
                                                    diagnosa: form.diagnosa.filter((_, i) => i !== idx),
                                                })
                                            }
                                            className={riltButtonDangerClass}
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                ))}
                            </div>

                            <div className="space-y-2 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                                <div className="flex items-center justify-between">
                                    <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Procedure (ICD-9-CM) — Opsional
                                    </span>
                                    <button
                                        type="button"
                                        onClick={() =>
                                            setForm({
                                                ...form,
                                                procedure: [...form.procedure, { kode: '' }],
                                            })
                                        }
                                        className={riltButtonSecondaryClass}
                                    >
                                        + Procedure
                                    </button>
                                </div>
                                {form.procedure.map((row, idx) => (
                                    <div key={idx} className="grid gap-2 sm:grid-cols-5">
                                        <input
                                            className={`${riltInputClass} sm:col-span-4`}
                                            placeholder="Kode ICD-9 (mis. 00.82)"
                                            value={row.kode}
                                            onChange={(e) => updateProcedure(idx, e.target.value)}
                                        />
                                        <button
                                            type="button"
                                            onClick={() =>
                                                setForm({
                                                    ...form,
                                                    procedure: form.procedure.filter((_, i) => i !== idx),
                                                })
                                            }
                                            className={riltButtonDangerClass}
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                ))}
                            </div>

                            <div className="flex justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-700">
                                <button
                                    type="button"
                                    onClick={() => setModalOpen(false)}
                                    className={riltButtonSecondaryClass}
                                >
                                    Batal
                                </button>
                                <button type="submit" disabled={submitting} className={riltButtonPrimaryClass}>
                                    {submitting ? 'Menyimpan…' : editing ? 'Simpan Perubahan' : 'Simpan LPK'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
