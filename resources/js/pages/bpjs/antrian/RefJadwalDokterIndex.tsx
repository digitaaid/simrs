import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { Combobox, type ComboboxOption } from '@/components/ui/Combobox';
import { DateInput } from '@/components/ui/DateInput';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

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

            <PageCard title="Jadwal Dokter HFIS BPJS" subtitle="Pilih poliklinik dan tanggal periksa">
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
        </AppLayout>
    );
}
