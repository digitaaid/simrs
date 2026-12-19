import { Link, router } from '@inertiajs/react';
import React, { FormEvent, useMemo, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable, ResponsiveTableColumn } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface SurkonInfo {
    type: 'dibuat' | 'tidak_kontrol' | 'belum';
    label: string;
    detail: string | null;
}

interface AntrianKeperawatanRow {
    id: number;
    kodebooking: string;
    nomorantrean: string | null;
    angkaantrean: number | null;
    tanggalperiksa: string | null;
    tanggalperiksa_formatted: string | null;
    method: string | null;
    nama: string | null;
    norm: string | null;
    nik: string | null;
    nomorkartu: string | null;
    jenispasien: string | null;
    poli_nama: string | null;
    dokter_nama: string | null;
    taskid: number;
    status: number;
    bisa_proses: boolean;
    sudah_asesmen: boolean;
    pic_perawat: string | null;
    surkon: SurkonInfo | null;
    layanans_total: number;
    layanans_count: number;
}

interface JadwalOption {
    id: number;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    libur: boolean;
}

interface KeperawatanRajalIndexProps {
    filters: {
        tanggalperiksa: string | null;
        tanggalLabel: string | null;
        jadwal: string | null;
        search: string;
    };
    stats: {
        total: number;
        sudah_asesmen: number;
        belum_asesmen: number;
        belum_kunjungan: number;
    };
    jadwals: JadwalOption[];
    antrians: AntrianKeperawatanRow[];
}

type StatusFilterKey = 'all' | 'sudah_asesmen' | 'belum_asesmen' | 'belum_kunjungan';

const TASKID_BADGE: Record<number, { label: string; className: string }> = {
    0: { label: '0. Belum Checkin', className: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' },
    1: { label: '1. Menunggu Pendaftaran', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' },
    2: { label: '2. Proses Pendaftaran', className: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200' },
    3: { label: '3. Menunggu Poliklinik', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' },
    4: { label: '4. Pelayanan Poliklinik', className: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200' },
    5: { label: '5. Tunggu Farmasi', className: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200' },
    6: { label: '6. Racik Obat', className: 'bg-fuchsia-100 text-fuchsia-800 dark:bg-fuchsia-900/50 dark:text-fuchsia-200' },
    7: { label: '7. Selesai', className: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' },
    99: { label: '99. Batal', className: 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200' },
};

function formatRupiah(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}

function shiftDate(dateStr: string | null, deltaDays: number): string {
    const base = dateStr ? new Date(`${dateStr}T00:00:00`) : new Date();
    base.setDate(base.getDate() + deltaDays);
    return base.toISOString().slice(0, 10);
}

function todayIso(): string {
    return new Date().toISOString().slice(0, 10);
}

export default function KeperawatanRajalIndex({
    filters,
    stats,
    jadwals,
    antrians,
}: KeperawatanRajalIndexProps) {
    const [searchInput, setSearchInput] = useState(filters.search ?? '');
    const [statusFilter, setStatusFilter] = useState<StatusFilterKey>('all');

    const visitWithFilters = (overrides: Record<string, string | null | undefined>) => {
        const next = {
            tanggalperiksa: filters.tanggalperiksa ?? '',
            jadwal: filters.jadwal ?? '',
            search: searchInput,
            ...overrides,
        };

        const cleaned: Record<string, string> = {};
        Object.entries(next).forEach(([key, val]) => {
            if (val !== undefined && val !== null && val !== '') {
                cleaned[key] = String(val);
            } else if (key === 'tanggalperiksa' && val === '' && (next.search ?? '').trim() !== '') {
                cleaned[key] = '';
            }
        });

        router.get('/rilt/rajal/keperawatan', cleaned, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSearchSubmit = (e: FormEvent) => {
        e.preventDefault();
        const trimmed = searchInput.trim();
        if (trimmed !== '') {
            visitWithFilters({ search: trimmed, tanggalperiksa: '', jadwal: '' });
        } else {
            visitWithFilters({
                search: '',
                tanggalperiksa: filters.tanggalperiksa || todayIso(),
            });
        }
    };

    const handleReset = () => {
        setSearchInput('');
        setStatusFilter('all');
        router.get(
            '/rilt/rajal/keperawatan',
            { tanggalperiksa: todayIso() },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const filteredAntrians = useMemo(() => {
        if (statusFilter === 'all') {
            return antrians;
        }
        if (statusFilter === 'sudah_asesmen') {
            return antrians.filter((row) => row.sudah_asesmen);
        }
        if (statusFilter === 'belum_asesmen') {
            return antrians.filter((row) => row.bisa_proses && !row.sudah_asesmen);
        }
        return antrians.filter((row) => !row.bisa_proses);
    }, [antrians, statusFilter]);

    const kpiCards: {
        key: StatusFilterKey;
        label: string;
        value: number;
        activeClass: string;
    }[] = [
        {
            key: 'all',
            label: 'Total Antrian (TaskID 0-7)',
            value: stats.total,
            activeClass: 'border-emerald-500/50 bg-emerald-50/70 text-emerald-900 dark:bg-emerald-950/30 dark:text-emerald-100',
        },
        {
            key: 'sudah_asesmen',
            label: 'Sudah Asesmen',
            value: stats.sudah_asesmen,
            activeClass: 'border-amber-500/50 bg-amber-50/70 text-amber-900 dark:bg-amber-950/30 dark:text-amber-100',
        },
        {
            key: 'belum_asesmen',
            label: 'Belum Asesmen',
            value: stats.belum_asesmen,
            activeClass: 'border-rose-500/50 bg-rose-50/70 text-rose-900 dark:bg-rose-950/30 dark:text-rose-100',
        },
        {
            key: 'belum_kunjungan',
            label: 'Belum Kunjungan / Check-in',
            value: stats.belum_kunjungan,
            activeClass: 'border-slate-500/50 bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-slate-100',
        },
    ];

    const columns: ResponsiveTableColumn<AntrianKeperawatanRow>[] = [
        {
            key: 'antrian',
            header: 'Antrian',
            isPrimaryMobile: true,
            render: (row) => (
                <div className={`space-y-1 ${row.bisa_proses ? '' : 'opacity-65'}`}>
                    <div className="flex items-center gap-1.5">
                        <span className="inline-flex rounded bg-slate-800 px-2 py-0.5 font-mono text-[11px] font-semibold text-white dark:bg-slate-700">
                            {row.nomorantrean || '-'}
                        </span>
                        {row.angkaantrean !== null && (
                            <span className="text-[11px] text-slate-400">#{row.angkaantrean}</span>
                        )}
                    </div>
                    {row.method && (
                        <span
                            className={`inline-flex rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                row.method === 'Mobile JKN'
                                    ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200'
                                    : 'border border-slate-200 bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                            }`}
                        >
                            {row.method}
                        </span>
                    )}
                </div>
            ),
        },
        {
            key: 'kodebooking',
            header: 'Kodebooking',
            render: (row) => (
                <div className={`space-y-0.5 ${row.bisa_proses ? '' : 'opacity-65'}`}>
                    <div className="font-mono text-xs font-semibold text-slate-900 dark:text-slate-100">
                        {row.kodebooking}
                    </div>
                    {row.tanggalperiksa_formatted && (
                        <div className="text-[11px] text-slate-500 dark:text-slate-400">
                            {row.tanggalperiksa_formatted}
                        </div>
                    )}
                </div>
            ),
        },
        {
            key: 'aksi',
            header: 'Aksi',
            hideOnMobile: true,
            render: (row) => {
                if (!row.bisa_proses) {
                    return (
                        <span
                            title="Hanya untuk pantau estimasi pasien (belum memiliki kunjungan / masih di pendaftaran)"
                            className="inline-flex rounded-lg border border-slate-300 bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                        >
                            Pantau
                        </span>
                    );
                }

                return (
                    <Link
                        href={`/rilt/rajal/keperawatan/proses/${row.kodebooking}`}
                        prefetch
                        className={`inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-white transition ${
                            row.sudah_asesmen
                                ? 'bg-emerald-600 hover:bg-emerald-500'
                                : 'bg-teal-600 hover:bg-teal-500'
                        }`}
                    >
                        {row.sudah_asesmen ? 'Lihat' : 'Proses'}
                    </Link>
                );
            },
        },
        {
            key: 'asesmen',
            header: 'Asesmen Perawat',
            render: (row) => {
                if (!row.bisa_proses) {
                    return (
                        <span className="inline-flex rounded px-2 py-0.5 text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            Belum Kunjungan
                        </span>
                    );
                }
                if (row.sudah_asesmen) {
                    return (
                        <span className="inline-flex rounded px-2 py-0.5 text-[10px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">
                            1. Sudah
                        </span>
                    );
                }
                return (
                    <span className="inline-flex rounded px-2 py-0.5 text-[10px] font-semibold bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200">
                        0. Belum
                    </span>
                );
            },
        },
        {
            key: 'pasien',
            header: 'Pasien',
            render: (row) => (
                <div className={`space-y-0.5 ${row.bisa_proses ? '' : 'opacity-65'}`}>
                    <div className="font-semibold text-slate-900 dark:text-slate-100">
                        {row.nama || '-'}
                    </div>
                    <div className="flex flex-wrap gap-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                        <span className="rounded border border-slate-200 bg-slate-50 px-1.5 py-0.2 dark:border-slate-700 dark:bg-slate-800">
                            RM: {row.norm || '-'}
                        </span>
                        {row.nik && <span>NIK: {row.nik}</span>}
                        {row.nomorkartu && <span>BPJS: {row.nomorkartu}</span>}
                    </div>
                </div>
            ),
        },
        {
            key: 'taskid',
            header: 'Taskid',
            render: (row) => {
                const badge = TASKID_BADGE[row.taskid] ?? {
                    label: String(row.taskid),
                    className: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                };
                return (
                    <span className={`inline-flex rounded px-2 py-0.5 text-[10px] font-semibold whitespace-nowrap ${badge.className}`}>
                        {badge.label}
                    </span>
                );
            },
        },
        {
            key: 'penjamin',
            header: 'Penjamin & Surkon',
            render: (row) => (
                <div className={`space-y-1 ${row.bisa_proses ? '' : 'opacity-65'}`}>
                    <span
                        className={`inline-flex rounded px-1.5 py-0.5 text-[10px] font-semibold ${
                            row.jenispasien === 'JKN'
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200'
                                : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200'
                        }`}
                    >
                        {row.jenispasien || '-'}
                    </span>
                    {row.surkon && (
                        <div>
                            <span
                                className={`inline-flex rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                    row.surkon.type === 'dibuat'
                                        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200'
                                        : row.surkon.type === 'tidak_kontrol'
                                          ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200'
                                          : 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200'
                                }`}
                            >
                                {row.surkon.label}
                            </span>
                            {row.surkon.detail && (
                                <div className="mt-0.5 text-[10px] text-slate-500 dark:text-slate-400">
                                    {row.surkon.detail}
                                </div>
                            )}
                        </div>
                    )}
                </div>
            ),
        },
        {
            key: 'poli',
            header: 'Poli & Dokter',
            render: (row) => (
                <div className={row.bisa_proses ? '' : 'opacity-65'}>
                    <div className="font-medium text-slate-800 dark:text-slate-100">
                        {row.poli_nama || '-'}
                    </div>
                    <div className="text-[11px] text-slate-500 dark:text-slate-400">
                        {row.dokter_nama || '-'}
                    </div>
                </div>
            ),
        },
        {
            key: 'layanan',
            header: 'Layanan',
            className: 'text-right',
            headerClassName: 'text-right',
            render: (row) => (
                <div className={`text-right ${row.bisa_proses ? '' : 'opacity-65'}`}>
                    <div className="font-semibold text-slate-800 dark:text-slate-100">
                        {formatRupiah(row.layanans_total)}
                    </div>
                    <div className="text-[10px] text-slate-500">{row.layanans_count} item</div>
                </div>
            ),
        },
        {
            key: 'pic',
            header: 'PIC Perawat',
            render: (row) => (
                <span className={`text-xs ${row.pic_perawat ? 'font-medium text-slate-700 dark:text-slate-200' : 'text-slate-400'}`}>
                    {row.pic_perawat || 'Belum Diperiksa'}
                </span>
            ),
        },
    ];

    return (
        <AppLayout
            title="Pemeriksaan Perawat Rajal"
            subtitle="Kelola antrian dan asesmen keperawatan pasien Rawat Jalan."
            breadcrumbs={[
                { label: 'RILT Base', href: '/rilt' },
                { label: 'Keperawatan Rajal' },
            ]}
        >
            <div className="space-y-4">
                {/* KPI Cards */}
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    {kpiCards.map((card) => {
                        const active = statusFilter === card.key;
                        return (
                            <button
                                key={card.key}
                                type="button"
                                onClick={() => setStatusFilter(active ? 'all' : card.key)}
                                className={`cursor-pointer rounded-xl border p-3.5 text-left transition hover:shadow-sm ${
                                    active
                                        ? `${card.activeClass} ring-2 ring-teal-500/40`
                                        : 'border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900'
                                }`}
                            >
                                <div className="text-2xl font-bold text-slate-900 dark:text-slate-100">
                                    {card.value}
                                </div>
                                <div className="mt-0.5 text-xs font-medium text-slate-600 dark:text-slate-400">
                                    {card.label}
                                </div>
                            </button>
                        );
                    })}
                </div>

                {/* Main Card */}
                <PageCard
                    title="Data Antrian Keperawatan"
                    badge={
                        <span className="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            {filteredAntrians.length} Antrian
                        </span>
                    }
                    actions={
                        <>
                            <button
                                type="button"
                                onClick={() =>
                                    visitWithFilters({
                                        tanggalperiksa: todayIso(),
                                        jadwal: '',
                                    })
                                }
                                className={riltButtonSecondaryClass}
                            >
                                Hari Ini
                            </button>
                            <button
                                type="button"
                                onClick={handleReset}
                                className={riltButtonSecondaryClass}
                            >
                                Reset
                            </button>
                        </>
                    }
                >
                    <div className="space-y-4">
                        {/* Filter Row */}
                        <div className="grid grid-cols-1 gap-3 md:grid-cols-12">
                            <div className="md:col-span-4">
                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Tanggal Periksa
                                </label>
                                <div className="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onClick={() =>
                                            visitWithFilters({
                                                tanggalperiksa: shiftDate(filters.tanggalperiksa, -1),
                                                jadwal: '',
                                            })
                                        }
                                        className={`${riltButtonSecondaryClass} px-2.5`}
                                        title="Hari sebelumnya"
                                    >
                                        &lt;
                                    </button>
                                    <input
                                        type="date"
                                        value={filters.tanggalperiksa ?? ''}
                                        onChange={(e) =>
                                            visitWithFilters({
                                                tanggalperiksa: e.target.value,
                                                jadwal: '',
                                            })
                                        }
                                        className={riltInputClass}
                                    />
                                    <button
                                        type="button"
                                        onClick={() =>
                                            visitWithFilters({
                                                tanggalperiksa: shiftDate(filters.tanggalperiksa, 1),
                                                jadwal: '',
                                            })
                                        }
                                        className={`${riltButtonSecondaryClass} px-2.5`}
                                        title="Hari berikutnya"
                                    >
                                        &gt;
                                    </button>
                                </div>
                                <p className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                    {filters.tanggalLabel
                                        ? filters.tanggalLabel
                                        : 'Pencarian lintas tanggal (maks. 100 data)'}
                                </p>
                            </div>

                            <div className="md:col-span-4">
                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Jadwal Dokter &amp; Poliklinik
                                </label>
                                <select
                                    value={filters.jadwal ?? ''}
                                    onChange={(e) => visitWithFilters({ jadwal: e.target.value })}
                                    disabled={!filters.tanggalperiksa}
                                    className={riltInputClass}
                                >
                                    <option value="">Semua Jadwal</option>
                                    {jadwals.map((j) => (
                                        <option key={j.id} value={String(j.id)}>
                                            {j.namadokter} — {j.namapoli} ({j.jampraktek})
                                            {j.libur ? ' [LIBUR]' : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="md:col-span-4">
                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Cari Pasien / Kodebooking
                                </label>
                                <form onSubmit={handleSearchSubmit} className="flex gap-1.5">
                                    <input
                                        type="text"
                                        value={searchInput}
                                        onChange={(e) => setSearchInput(e.target.value)}
                                        placeholder="Nama / No RM / NIK / No Kartu / Kode Booking"
                                        className={riltInputClass}
                                    />
                                    <button type="submit" className={riltButtonPrimaryClass}>
                                        Cari
                                    </button>
                                </form>
                            </div>
                        </div>

                        {!filters.tanggalperiksa && filters.search !== '' && (
                            <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-900 dark:border-sky-900/60 dark:bg-sky-950/40 dark:text-sky-100">
                                <span>
                                    Menampilkan riwayat kunjungan pasien semua waktu (maks. 100 data terbaru) untuk pencarian:{' '}
                                    <strong>{filters.search}</strong>
                                </span>
                                <button
                                    type="button"
                                    onClick={handleReset}
                                    className="cursor-pointer rounded border border-sky-300 bg-white px-2.5 py-1 text-[11px] font-medium text-sky-800 hover:bg-sky-100 dark:border-sky-700 dark:bg-slate-900 dark:text-sky-200"
                                >
                                    Kembali ke Hari Ini
                                </button>
                            </div>
                        )}

                        <ResponsiveTable
                            columns={columns}
                            data={filteredAntrians}
                            keyExtractor={(row) => row.id}
                            emptyMessage="Tidak ada data antrian keperawatan."
                            renderMobileActions={(row) =>
                                row.bisa_proses ? (
                                    <Link
                                        href={`/rilt/rajal/keperawatan/proses/${row.kodebooking}`}
                                        className={riltButtonPrimaryClass}
                                    >
                                        {row.sudah_asesmen ? 'Lihat Asesmen' : 'Proses Keperawatan'}
                                    </Link>
                                ) : (
                                    <span className="rounded border border-slate-300 px-2.5 py-1 text-xs text-slate-500 dark:border-slate-700">
                                        Pantau (Belum Kunjungan)
                                    </span>
                                )
                            }
                        />
                    </div>
                </PageCard>
            </div>
        </AppLayout>
    );
}
