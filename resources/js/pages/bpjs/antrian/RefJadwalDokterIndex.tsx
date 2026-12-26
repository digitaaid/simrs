import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { Combobox, type ComboboxOption } from '@/components/ui/Combobox';
import { DateInput } from '@/components/ui/DateInput';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type JadwalFormRow = {
    hari: string;
    buka: string;
    tutup: string;
};

const HARI_OPTIONS = [
    { value: '1', label: '1 - Senin' },
    { value: '2', label: '2 - Selasa' },
    { value: '3', label: '3 - Rabu' },
    { value: '4', label: '4 - Kamis' },
    { value: '5', label: '5 - Jumat' },
    { value: '6', label: '6 - Sabtu' },
    { value: '7', label: '7 - Minggu' },
    { value: '8', label: '8 - Hari Libur Nasional' },
];

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function parseJadwalRange(raw?: string): { buka: string; tutup: string } {
    const match = String(raw ?? '').match(/(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})/);
    if (match) {
        return { buka: match[1], tutup: match[2] };
    }
    return { buka: '08:00', tutup: '12:00' };
}

type PoliItem = {
    kdpoli?: string;
    nmpoli?: string;
    kdsubspesialis?: string;
    nmsubspesialis?: string;
};

type JadwalItem = {
    kodesubspesialis?: string;
    hari?: number;
    kapasitaspasien?: number;
    libur?: number;
    namahari?: string;
    jadwal?: string;
    namasubspesialis?: string;
    namadokter?: string;
    kodepoli?: string;
    namapoli?: string;
    kodedokter?: number | string;
};

type Props = {
    polikliniks: PoliItem[];
    jadwals: JadwalItem[];
    filters: {
        kodepoli: string;
        tanggal: string;
    };
    errorMsg: string | null;
};

export default function RefJadwalDokterIndex({ polikliniks, jadwals, filters, errorMsg }: Props) {
    const [kodepoli, setKodepoli] = useState(filters.kodepoli);
    const [tanggal, setTanggal] = useState(filters.tanggal);
    const [poliError, setPoliError] = useState<string | null>(null);
    const [tanggalError, setTanggalError] = useState<string | null>(null);
    const [loading, setLoading] = useState(false);

    const [modalOpen, setModalOpen] = useState(false);
    const [savingHfis, setSavingHfis] = useState(false);
    const [hfisError, setHfisError] = useState<string | null>(null);
    const [hfisForm, setHfisForm] = useState<{
        kodepoli: string;
        kodesubspesialis: string;
        kodedokter: string;
        namadokter: string;
        jadwal: JadwalFormRow[];
    }>({
        kodepoli: filters.kodepoli,
        kodesubspesialis: filters.kodepoli,
        kodedokter: '',
        namadokter: '',
        jadwal: [{ hari: '1', buka: '08:00', tutup: '12:00' }],
    });

    const openUpdateModal = (row?: JadwalItem) => {
        setHfisError(null);
        if (row) {
            const range = parseJadwalRange(row.jadwal);
            const poli = String(row.kodepoli ?? kodepoli ?? '').trim();
            setHfisForm({
                kodepoli: poli,
                kodesubspesialis: String(row.kodesubspesialis ?? poli).trim(),
                kodedokter: String(row.kodedokter ?? '').trim(),
                namadokter: String(row.namadokter ?? '').trim(),
                jadwal: [
                    {
                        hari: String(row.hari ?? '1'),
                        buka: range.buka,
                        tutup: range.tutup,
                    },
                ],
            });
        } else {
            const defaultPoli = kodepoli.trim();
            setHfisForm({
                kodepoli: defaultPoli,
                kodesubspesialis: defaultPoli,
                kodedokter: '',
                namadokter: '',
                jadwal: [{ hari: '1', buka: '08:00', tutup: '12:00' }],
            });
        }
        setModalOpen(true);
    };

    const updateJadwalRow = (index: number, patch: Partial<JadwalFormRow>) => {
        setHfisForm((prev) => ({
            ...prev,
            jadwal: prev.jadwal.map((item, i) => (i === index ? { ...item, ...patch } : item)),
        }));
    };

    const addJadwalRow = () => {
        setHfisForm((prev) => ({
            ...prev,
            jadwal: [...prev.jadwal, { hari: '1', buka: '08:00', tutup: '12:00' }],
        }));
    };

    const removeJadwalRow = (index: number) => {
        setHfisForm((prev) => ({
            ...prev,
            jadwal: prev.jadwal.length > 1 ? prev.jadwal.filter((_, i) => i !== index) : prev.jadwal,
        }));
    };

    const submitHfis = async (e: FormEvent) => {
        e.preventDefault();
        setHfisError(null);

        if (!hfisForm.kodepoli.trim() || !hfisForm.kodesubspesialis.trim() || !hfisForm.kodedokter.trim()) {
            setHfisError('Kode poli, kode subspesialis, dan kode dokter wajib diisi.');
            return;
        }

        setSavingHfis(true);
        try {
            const response = await fetch('/bpjs/antrian/refjadwaldokter/update', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    kodepoli: hfisForm.kodepoli.trim(),
                    kodesubspesialis: hfisForm.kodesubspesialis.trim(),
                    kodedokter: Number(hfisForm.kodedokter),
                    jadwal: hfisForm.jadwal,
                }),
            });
            const data = (await response.json()) as {
                ok?: boolean;
                message?: string;
                errors?: Record<string, string[]>;
            };
            if (!response.ok || !data.ok) {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : undefined;
                const msg = firstErr ?? data.message ?? 'Gagal mengirim update jadwal dokter ke HFIS BPJS.';
                setHfisError(msg);
                showRiltToast('error', msg);
                return;
            }

            showRiltToast('success', data.message ?? 'Pengajuan update jadwal dokter HFIS berhasil dikirim.');
            setModalOpen(false);
            if (kodepoli.trim() && tanggal.trim()) {
                router.reload({ only: ['jadwals', 'errorMsg'] });
            }
        } catch {
            const msg = 'Terjadi kesalahan jaringan saat menghubungi server.';
            setHfisError(msg);
            showRiltToast('error', msg);
        } finally {
            setSavingHfis(false);
        }
    };

    const poliOptions = useMemo<ComboboxOption[]>(() => {
        const grouped = new Map<string, { label: string; subs: Set<string>; nmpoli: string }>();
        for (const p of polikliniks) {
            const code = (p.kdpoli ?? '').trim();
            if (!code) continue;
            const nmpoli = (p.nmpoli ?? '').trim();
            const sub = (p.nmsubspesialis ?? '').trim();
            const existing = grouped.get(code);
            if (!existing) {
                grouped.set(code, {
                    label: nmpoli ? `${code} - ${nmpoli}` : sub ? `${code} - ${sub}` : code,
                    nmpoli,
                    subs: new Set(sub ? [sub] : []),
                });
            } else if (sub) {
                existing.subs.add(sub);
            }
        }
        return Array.from(grouped.entries()).map(([code, info]) => {
            const subList = Array.from(info.subs).filter((s) => s !== info.nmpoli);
            return {
                value: code,
                label: info.label,
                description: subList.length > 0 ? subList.join(', ') : undefined,
            };
        });
    }, [polikliniks]);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        let valid = true;
        if (!kodepoli.trim()) {
            setPoliError('Poliklinik wajib dipilih.');
            valid = false;
        } else {
            setPoliError(null);
        }
        if (!tanggal.trim()) {
            setTanggalError('Tanggal periksa wajib dipilih.');
            valid = false;
        } else {
            setTanggalError(null);
        }
        if (!valid) return;

        router.get(
            '/bpjs/antrian/refjadwaldokter',
            { kodepoli, tanggal },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onSuccess: (page) => {
                    const nextError = (page.props.errorMsg as string | null | undefined) ?? null;
                    if (nextError) {
                        showRiltToast('error', nextError);
                        return;
                    }
                    const rows = (page.props.jadwals as JadwalItem[] | undefined) ?? [];
                    showRiltToast(
                        rows.length > 0 ? 'success' : 'info',
                        rows.length > 0
                            ? `Jadwal dokter berhasil dimuat (${rows.length} jadwal).`
                            : 'Proses selesai, tidak ada jadwal dokter ditemukan.',
                    );
                },
                onError: () => showRiltToast('error', 'Gagal memuat jadwal dokter dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    return (
        <AppLayout
            title="Referensi Jadwal Dokter BPJS"
            subtitle="Cek jadwal praktik dokter HFIS per poliklinik dan tanggal"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Jadwal Dokter' },
            ]}
        >
            <Head title="Referensi Jadwal Dokter BPJS" />

            <PageCard
                title="Jadwal Dokter HFIS BPJS"
                subtitle="Pilih poliklinik dan tanggal periksa"
                actions={
                    <button type="button" onClick={() => openUpdateModal()} className={riltButtonPrimaryClass}>
                        Update Jadwal HFIS
                    </button>
                }
            >
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-3"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="kodepoli-select" className="block">
                            Poliklinik (Kode / Subspesialis)
                        </label>
                        <Combobox
                            id="kodepoli-select"
                            className="mt-1 font-normal"
                            value={kodepoli}
                            options={poliOptions}
                            onChange={(val) => {
                                setKodepoli(val);
                                if (val) setPoliError(null);
                            }}
                            placeholder="Pilih poliklinik..."
                            searchPlaceholder="Cari kode atau nama poli..."
                            emptyText="Poliklinik tidak ditemukan."
                            hasError={Boolean(poliError)}
                        />
                        {poliError && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {poliError}
                            </p>
                        )}
                    </div>

                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="tanggal-periksa" className="block">
                            Tanggal Periksa
                        </label>
                        <DateInput
                            id="tanggal-periksa"
                            className="mt-1 font-normal"
                            value={tanggal}
                            onChange={(iso) => {
                                setTanggal(iso);
                                if (iso) setTanggalError(null);
                            }}
                            clearable={false}
                            placeholder="Pilih tanggal periksa..."
                            hasError={Boolean(tanggalError)}
                        />
                        {tanggalError && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {tanggalError}
                            </p>
                        )}
                    </div>

                    <div className="flex items-end">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari Jadwal'}
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[720px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Dokter</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Poli</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Hari / Jam</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Kapasitas</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Status</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {jadwals.map((j, idx) => (
                                <tr key={`${j.kodedokter}-${j.jadwal}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">{j.namadokter}</div>
                                        <div className="font-mono text-[10px] text-slate-500">Kode: {j.kodedokter}</div>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {j.namapoli} ({j.kodepoli})
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {j.namahari} · <span className="font-semibold">{j.jadwal}</span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {j.kapasitaspasien ?? 0}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <span
                                            className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold ${
                                                j.libur === 1
                                                    ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300'
                                                    : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300'
                                            }`}
                                        >
                                            {j.libur === 1 ? 'LIBUR' : 'AKTIF'}
                                        </span>
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <div className="flex flex-wrap items-center justify-center gap-1.5">
                                            <button
                                                type="button"
                                                onClick={() => openUpdateModal(j)}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Update HFIS
                                            </button>
                                            <Link
                                                href={`/bpjs/antrian/antreandokter?kodepoli=${encodeURIComponent(
                                                    String(j.kodepoli ?? kodepoli),
                                                )}&kodedokter=${encodeURIComponent(
                                                    String(j.kodedokter ?? ''),
                                                )}&hari=${encodeURIComponent(String(j.hari ?? ''))}&jampraktek=${encodeURIComponent(
                                                    String(j.jadwal ?? ''),
                                                )}`}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Lihat Antrean
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {jadwals.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Pilih poliklinik dan tanggal lalu klik Cari Jadwal.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {modalOpen && (
                <div
                    className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="hfis-modal-title"
                >
                    <div className="w-full max-w-2xl rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                            <div>
                                <h3 id="hfis-modal-title" className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    Update Jadwal Dokter HFIS BPJS
                                </h3>
                                <p className="text-xs text-slate-500 dark:text-slate-400">
                                    {hfisForm.namadokter
                                        ? `${hfisForm.namadokter} (${hfisForm.kodedokter})`
                                        : 'Ajukan perubahan jadwal praktik dokter ke aplikasi HFIS'}
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setModalOpen(false)}
                                className="rounded-md px-2 py-1 text-xs text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800"
                            >
                                Tutup
                            </button>
                        </div>

                        <form onSubmit={submitHfis} className="space-y-4 p-4">
                            <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                                Pengajuan perubahan jadwal oleh RS: <strong>00.00 – 20.00</strong>. Approve manual cabang BPJS: <strong>20.01 – 00.00</strong>. Jika lewat 00.00 belum di-approve, sistem akan auto-approve dan berlaku <strong>H+1</strong>.
                            </div>

                            {hfisError && (
                                <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                                    {hfisError}
                                </div>
                            )}

                            <div className="grid gap-3 sm:grid-cols-3">
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode Poli BPJS
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono font-normal`}
                                        value={hfisForm.kodepoli}
                                        placeholder="Contoh: ANA"
                                        onChange={(e) => setHfisForm((p) => ({ ...p, kodepoli: e.target.value.toUpperCase() }))}
                                        required
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode Subspesialis
                                    <input
                                        className={`${riltInputClass} mt-1 font-mono font-normal`}
                                        value={hfisForm.kodesubspesialis}
                                        placeholder="Contoh: ANA"
                                        onChange={(e) => setHfisForm((p) => ({ ...p, kodesubspesialis: e.target.value.toUpperCase() }))}
                                        required
                                    />
                                </label>
                                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Kode Dokter BPJS
                                    <input
                                        type="number"
                                        className={`${riltInputClass} mt-1 font-mono font-normal`}
                                        value={hfisForm.kodedokter}
                                        placeholder="Contoh: 12346"
                                        onChange={(e) => setHfisForm((p) => ({ ...p, kodedokter: e.target.value }))}
                                        required
                                    />
                                </label>
                            </div>

                            <div className="space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        Daftar Jadwal Praktik
                                    </span>
                                    <button type="button" onClick={addJadwalRow} className={riltButtonSecondaryClass}>
                                        + Tambah Hari
                                    </button>
                                </div>

                                <div className="space-y-2">
                                    {hfisForm.jadwal.map((row, idx) => (
                                        <div
                                            key={idx}
                                            className="grid items-end gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-12"
                                        >
                                            <label className="text-[11px] font-semibold text-slate-600 dark:text-slate-300 sm:col-span-5">
                                                Hari
                                                <select
                                                    className={`${riltInputClass} mt-1 font-normal`}
                                                    value={row.hari}
                                                    onChange={(e) => updateJadwalRow(idx, { hari: e.target.value })}
                                                >
                                                    {HARI_OPTIONS.map((opt) => (
                                                        <option key={opt.value} value={opt.value}>
                                                            {opt.label}
                                                        </option>
                                                    ))}
                                                </select>
                                            </label>
                                            <label className="text-[11px] font-semibold text-slate-600 dark:text-slate-300 sm:col-span-3">
                                                Jam Buka
                                                <input
                                                    type="time"
                                                    className={`${riltInputClass} mt-1 font-normal`}
                                                    value={row.buka}
                                                    onChange={(e) => updateJadwalRow(idx, { buka: e.target.value })}
                                                    required
                                                />
                                            </label>
                                            <label className="text-[11px] font-semibold text-slate-600 dark:text-slate-300 sm:col-span-3">
                                                Jam Tutup
                                                <input
                                                    type="time"
                                                    className={`${riltInputClass} mt-1 font-normal`}
                                                    value={row.tutup}
                                                    onChange={(e) => updateJadwalRow(idx, { tutup: e.target.value })}
                                                    required
                                                />
                                            </label>
                                            <div className="sm:col-span-1">
                                                <button
                                                    type="button"
                                                    onClick={() => removeJadwalRow(idx)}
                                                    disabled={hfisForm.jadwal.length <= 1}
                                                    className={`${riltButtonDangerClass} w-full px-2 py-1.5 text-[11px] disabled:opacity-40`}
                                                    title="Hapus baris"
                                                >
                                                    ×
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="flex items-center justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                                <button
                                    type="button"
                                    onClick={() => setModalOpen(false)}
                                    className={riltButtonSecondaryClass}
                                >
                                    Batal
                                </button>
                                <button type="submit" disabled={savingHfis} className={riltButtonPrimaryClass}>
                                    {savingHfis ? 'Mengirim…' : 'Kirim ke HFIS'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
