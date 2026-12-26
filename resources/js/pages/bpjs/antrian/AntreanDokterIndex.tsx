import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { Combobox, type ComboboxOption } from '@/components/ui/Combobox';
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

type DokterItem = {
    kodedokter?: string | number;
    namadokter?: string;
};

type JadwalDokterRef = {
    kodepoli?: string;
    kodesubspesialis?: string;
    kodedokter?: string | number;
    hari?: string | number;
    namahari?: string;
    jampraktek?: string;
    kapasitas?: number;
    libur?: boolean;
};

type AntrianItem = {
    kodebooking?: string;
    tanggal?: string;
    noantrean?: string;
    norekammedis?: string;
    nokapst?: string;
    sumberdata?: string;
    status?: string;
};

type Props = {
    filters: {
        kodepoli: string;
        kodedokter: string;
        hari: string;
        jampraktek: string;
    };
    polikliniks?: PoliItem[];
    dokters?: DokterItem[];
    jadwalDokters?: JadwalDokterRef[];
    antrians: AntrianItem[];
    errorMsg: string | null;
};

const HARI_OPTIONS: ComboboxOption[] = [
    { value: '1', label: '1 - Senin' },
    { value: '2', label: '2 - Selasa' },
    { value: '3', label: '3 - Rabu' },
    { value: '4', label: '4 - Kamis' },
    { value: '5', label: '5 - Jumat' },
    { value: '6', label: '6 - Sabtu' },
    { value: '7', label: '7 - Minggu' },
    { value: '8', label: '8 - Hari Libur Nasional' },
];

export default function AntreanDokterIndex({
    filters,
    polikliniks = [],
    dokters = [],
    jadwalDokters = [],
    antrians,
    errorMsg,
}: Props) {
    const [form, setForm] = useState(filters);
    const [fieldErrors, setFieldErrors] = useState<{
        kodepoli?: string;
        kodedokter?: string;
        hari?: string;
        jampraktek?: string;
    }>({});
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
        const list: ComboboxOption[] = Array.from(grouped.entries()).map(([code, info]) => {
            const subList = Array.from(info.subs).filter((s) => s !== info.nmpoli);
            return {
                value: code,
                label: info.label,
                description: subList.length > 0 ? subList.join(', ') : undefined,
            };
        });
        const current = form.kodepoli.trim();
        if (current && !list.some((opt) => String(opt.value) === current)) {
            list.unshift({ value: current, label: current });
        }
        return list;
    }, [polikliniks, form.kodepoli]);

    const dokterOptions = useMemo<ComboboxOption[]>(() => {
        const seen = new Set<string>();
        const list: ComboboxOption[] = [];
        for (const d of dokters) {
            const code = String(d.kodedokter ?? '').trim();
            if (!code || seen.has(code)) continue;
            seen.add(code);
            const name = (d.namadokter ?? '').trim();
            list.push({
                value: code,
                label: name ? `${code} - ${name}` : code,
            });
        }
        const current = form.kodedokter.trim();
        if (current && !seen.has(current)) {
            list.unshift({ value: current, label: current });
        }
        return list;
    }, [dokters, form.kodedokter]);

    const poliEquivalentCodes = useMemo(() => {
        const map = new Map<string, Set<string>>();
        for (const p of polikliniks) {
            const kdpoli = (p.kdpoli ?? '').trim().toLowerCase();
            const kdsub = (p.kdsubspesialis ?? '').trim().toLowerCase();
            if (kdpoli) {
                if (!map.has(kdpoli)) {
                    map.set(kdpoli, new Set([kdpoli]));
                }
                if (kdsub) {
                    map.get(kdpoli)!.add(kdsub);
                }
            }
            if (kdsub) {
                if (!map.has(kdsub)) {
                    map.set(kdsub, new Set([kdsub]));
                }
                if (kdpoli) {
                    map.get(kdsub)!.add(kdpoli);
                }
            }
        }
        return map;
    }, [polikliniks]);

    const getMatchingJadwals = (kodepoli: string, kodedokter: string, hari: string) => {
        const p = kodepoli.trim().toLowerCase();
        const d = kodedokter.trim();
        const h = hari.trim();
        const acceptedPolis = p ? (poliEquivalentCodes.get(p) ?? new Set([p])) : null;
        return jadwalDokters.filter((j) => {
            if (acceptedPolis) {
                const jPoli = (j.kodepoli ?? '').trim().toLowerCase();
                const jSub = (j.kodesubspesialis ?? '').trim().toLowerCase();
                if (!acceptedPolis.has(jPoli) && !acceptedPolis.has(jSub)) {
                    return false;
                }
            }
            if (d && String(j.kodedokter ?? '').trim() !== d) {
                return false;
            }
            if (h && String(j.hari ?? '').trim() !== h) {
                return false;
            }
            return Boolean((j.jampraktek ?? '').trim());
        });
    };

    const jamPraktekOptions = useMemo<ComboboxOption[]>(() => {
        const matched = getMatchingJadwals(form.kodepoli, form.kodedokter, form.hari);
        const byJam = new Map<string, { days: Set<string>; kapasitas: number; libur: boolean }>();

        for (const j of matched) {
            const jam = (j.jampraktek ?? '').trim();
            if (!jam) continue;
            const existing = byJam.get(jam);
            const hariLabel = (j.namahari ?? '').trim();
            if (!existing) {
                byJam.set(jam, {
                    days: new Set(hariLabel ? [hariLabel] : []),
                    kapasitas: j.kapasitas ?? 0,
                    libur: Boolean(j.libur),
                });
            } else {
                if (hariLabel) existing.days.add(hariLabel);
                if (!existing.kapasitas && j.kapasitas) existing.kapasitas = j.kapasitas;
                if (j.libur) existing.libur = true;
            }
        }

        const list: ComboboxOption[] = Array.from(byJam.entries()).map(([jam, info]) => {
            const parts: string[] = [];
            if (info.days.size > 0 && !form.hari.trim()) {
                parts.push(Array.from(info.days).join(', '));
            }
            if (info.kapasitas > 0 && form.kodepoli.trim() && form.kodedokter.trim()) {
                parts.push(`Kapasitas ${info.kapasitas}`);
            }
            if (info.libur) {
                parts.push('LIBUR');
            }
            return {
                value: jam,
                label: jam,
                description: parts.length > 0 ? parts.join(' · ') : undefined,
            };
        });

        const current = form.jampraktek.trim();
        if (current && !byJam.has(current)) {
            list.unshift({ value: current, label: current });
        }
        return list;
    }, [jadwalDokters, form.kodepoli, form.kodedokter, form.hari, form.jampraktek, poliEquivalentCodes]);

    const updateFilterAndSyncJam = (patch: Partial<typeof form>) => {
        setForm((prev) => {
            const next = { ...prev, ...patch };
            const matched = getMatchingJadwals(next.kodepoli, next.kodedokter, next.hari);
            const uniqueJams = Array.from(
                new Set(matched.map((j) => (j.jampraktek ?? '').trim()).filter(Boolean)),
            );

            if (next.kodepoli.trim() && next.kodedokter.trim() && next.hari.trim()) {
                if (uniqueJams.length === 1) {
                    next.jampraktek = uniqueJams[0];
                    setFieldErrors((err) => ({ ...err, jampraktek: undefined }));
                } else if (next.jampraktek.trim() && uniqueJams.length > 0 && !uniqueJams.includes(next.jampraktek.trim())) {
                    next.jampraktek = '';
                }
            }
            return next;
        });
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        const nextErrors: typeof fieldErrors = {};
        if (!form.kodepoli.trim()) {
            nextErrors.kodepoli = 'Kode poli wajib dipilih.';
        }
        if (!form.kodedokter.trim()) {
            nextErrors.kodedokter = 'Kode dokter wajib dipilih.';
        }
        if (!form.hari.trim()) {
            nextErrors.hari = 'Hari wajib dipilih.';
        }
        if (!form.jampraktek.trim()) {
            nextErrors.jampraktek = 'Jam praktek wajib diisi.';
        }
        setFieldErrors(nextErrors);
        if (Object.keys(nextErrors).length > 0) {
            return;
        }

        router.get('/bpjs/antrian/antreandokter', form, {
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
                const rows = (page.props.antrians as AntrianItem[] | undefined) ?? [];
                showRiltToast(
                    rows.length > 0 ? 'success' : 'info',
                    rows.length > 0
                        ? `Antrian dokter berhasil dimuat (${rows.length} antrean).`
                        : 'Proses selesai, tidak ada antrean dokter ditemukan.',
                );
            },
            onError: () => showRiltToast('error', 'Gagal memuat antrian dokter dari BPJS.'),
            onFinish: () => setLoading(false),
        });
    };

    return (
        <AppLayout
            title="Antrian Per Dokter BPJS"
            subtitle="Monitoring antrean per poliklinik, dokter, hari, dan jam praktik"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Dokter' },
            ]}
        >
            <Head title="Antrian Per Dokter BPJS" />

            <PageCard title="Antrian Dokter Poliklinik" subtitle={`${antrians.length} antrean ditemukan`}>
                <form
                    onSubmit={submit}
                    className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-5"
                >
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="kodepoli-select" className="block">
                            Kode Poli
                        </label>
                        <Combobox
                            id="kodepoli-select"
                            className="mt-1 font-normal"
                            value={form.kodepoli}
                            options={poliOptions}
                            onChange={(val) => {
                                updateFilterAndSyncJam({ kodepoli: val });
                                if (val) setFieldErrors((err) => ({ ...err, kodepoli: undefined }));
                            }}
                            placeholder="Pilih poli..."
                            searchPlaceholder="Cari kode atau nama poli..."
                            emptyText="Poliklinik tidak ditemukan."
                            hasError={Boolean(fieldErrors.kodepoli)}
                        />
                        {fieldErrors.kodepoli && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {fieldErrors.kodepoli}
                            </p>
                        )}
                    </div>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="kodedokter-select" className="block">
                            Kode Dokter
                        </label>
                        <Combobox
                            id="kodedokter-select"
                            className="mt-1 font-normal"
                            value={form.kodedokter}
                            options={dokterOptions}
                            onChange={(val) => {
                                updateFilterAndSyncJam({ kodedokter: val });
                                if (val) setFieldErrors((err) => ({ ...err, kodedokter: undefined }));
                            }}
                            placeholder="Pilih dokter..."
                            searchPlaceholder="Cari kode atau nama dokter..."
                            emptyText="Dokter tidak ditemukan."
                            hasError={Boolean(fieldErrors.kodedokter)}
                        />
                        {fieldErrors.kodedokter && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {fieldErrors.kodedokter}
                            </p>
                        )}
                    </div>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="hari-select" className="block">
                            Hari (1-7)
                        </label>
                        <Combobox
                            id="hari-select"
                            className="mt-1 font-normal"
                            value={form.hari}
                            options={HARI_OPTIONS}
                            onChange={(val) => {
                                updateFilterAndSyncJam({ hari: val });
                                if (val) setFieldErrors((err) => ({ ...err, hari: undefined }));
                            }}
                            placeholder="Pilih hari..."
                            searchPlaceholder="Cari hari..."
                            emptyText="Hari tidak ditemukan."
                            hasError={Boolean(fieldErrors.hari)}
                        />
                        {fieldErrors.hari && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {fieldErrors.hari}
                            </p>
                        )}
                    </div>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="jampraktek-select" className="block">
                            Jam Praktek
                        </label>
                        <Combobox
                            id="jampraktek-select"
                            className="mt-1 font-normal"
                            value={form.jampraktek}
                            options={jamPraktekOptions}
                            onChange={(val) => {
                                setForm((c) => ({ ...c, jampraktek: val }));
                                if (val) setFieldErrors((err) => ({ ...err, jampraktek: undefined }));
                            }}
                            placeholder="Pilih jam praktek..."
                            searchPlaceholder="Cari jam praktek..."
                            emptyText="Tidak ada jadwal praktek yang cocok."
                            hasError={Boolean(fieldErrors.jampraktek)}
                        />
                        {fieldErrors.jampraktek && (
                            <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                {fieldErrors.jampraktek}
                            </p>
                        )}
                    </div>
                    <div className="flex items-end">
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari Antrean'}
                        </button>
                    </div>
                </form>

                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[680px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kodebooking</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tanggal</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No Antrean</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No RM / Noka</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {antrians.map((item, idx) => (
                                <tr key={`${item.kodebooking}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono font-semibold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.kodebooking}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.tanggal ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                        {item.noantrean ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.norekammedis ?? '-'} / {item.nokapst ?? '-'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.status ?? '-'}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <Link
                                            href={`/bpjs/antrian/antreankodebooking/${encodeURIComponent(String(item.kodebooking ?? ''))}`}
                                            className={riltButtonSecondaryClass}
                                        >
                                            Detail
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {antrians.length === 0 && (
                                <tr>
                                    <td colSpan={6} className="p-8 text-center text-slate-500">
                                        Isi parameter poli, dokter, hari, dan jam praktik lalu klik Cari Antrean.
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
