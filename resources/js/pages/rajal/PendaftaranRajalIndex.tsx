import { Link, router } from '@inertiajs/react';
import React, { FormEvent, useMemo, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable, ResponsiveTableColumn } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface AntrianRow {
    id: number;
    kodebooking: string;
    nomorantrean: string | null;
    angkaantrean: number | null;
    method: string | null;
    tanggalperiksa: string | null;
    tanggalperiksa_formatted: string | null;
    estimasidilayani_formatted: string | null;
    nama: string | null;
    norm: string | null;
    nik: string | null;
    nomorkartu: string | null;
    nohp: string | null;
    poli_nama: string | null;
    dokter_nama: string | null;
    jampraktek: string | null;
    jenispasien: string | null;
    sep: string | null;
    taskid: number;
    status: number;
    pic_name: string | null;
    kunjungan_id: number | null;
    kunjungan_kode: string | null;
    frista: boolean;
    fingerprint: boolean;
    kessan: boolean;
    surkon: {
        type: 'dibuat' | 'tidak_kontrol' | 'antrian';
        label: string;
        tgl: string | null;
    } | null;
    layanans_count: number;
    layanans_total: number;
}

interface JadwalOption {
    id: number;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    libur: boolean;
}

interface LaporanDokterItem {
    key: string;
    nama: string;
    jampraktek: string;
    total: number;
    bpjs: number;
    umum: number;
    frista: number;
    finger: number;
    mjkn: number;
    prb: number;
    srb: number;
    skdp: number;
    rujuk_rs: number;
    rujuk_igd: number;
    rujuk_faskes: number;
    tindakan: number;
    post_ranap: number;
    iterasi: number;
    kessan: number;
}

interface LaporanWaResponse {
    hari: string;
    tanggal: string;
    jadwal_label: string | null;
    total: number;
    bpjs: number;
    umum: number;
    admin_jaga_default: string;
    perawat_jaga_default: string;
    dokters: LaporanDokterItem[];
}

interface PendaftaranRajalIndexProps {
    filters: {
        tanggalperiksa: string | null;
        tanggalLabel: string | null;
        jadwal: string | null;
        search: string;
        filterJenis: string;
        filterStatus: string;
        sortBy: string;
        sortDirection: string;
    };
    stats: {
        total: number;
        jkn: number;
        non_jkn: number;
        mjkn_total: number;
        mjkn_selesai: number;
        pemanfaatan: string;
        belum_proses: number;
        belum_sep: number;
    };
    jadwals: JadwalOption[];
    antrians: AntrianRow[];
}

const TASKID_BADGE: Record<number, { label: string; className: string }> = {
    0: { label: '0 - Belum Checkin', className: 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' },
    1: { label: '1 - Checkin', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' },
    2: { label: '2 - Pendaftaran', className: 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-200' },
    3: { label: '3 - Tunggu Poli', className: 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200' },
    4: { label: '4 - Dilayani Poli', className: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200' },
    5: { label: '5 - Tunggu Farmasi', className: 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200' },
    6: { label: '6 - Dilayani Farmasi', className: 'bg-fuchsia-100 text-fuchsia-800 dark:bg-fuchsia-900/50 dark:text-fuchsia-200' },
    7: { label: '7 - Selesai', className: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' },
    99: { label: '99 - Batal', className: 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200' },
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

export default function PendaftaranRajalIndex({
    filters,
    stats,
    jadwals,
    antrians,
}: PendaftaranRajalIndexProps) {
    const [searchInput, setSearchInput] = useState(filters.search ?? '');
    const [laporanOpen, setLaporanOpen] = useState(false);
    const [laporanLoading, setLaporanLoading] = useState(false);
    const [laporanData, setLaporanData] = useState<LaporanWaResponse | null>(null);
    const [selectedDokters, setSelectedDokters] = useState<string[]>([]);
    const [analisaDokter, setAnalisaDokter] = useState<Record<string, string>>({});
    const [adminJaga, setAdminJaga] = useState('');
    const [perawatJaga, setPerawatJaga] = useState('');

    const visitWithFilters = (overrides: Record<string, string | null | undefined>) => {
        const next = {
            tanggalperiksa: filters.tanggalperiksa ?? '',
            jadwal: filters.jadwal ?? '',
            search: searchInput,
            filterJenis: filters.filterJenis ?? '',
            filterStatus: filters.filterStatus ?? '',
            sortBy: filters.sortBy ?? 'taskid',
            sortDirection: filters.sortDirection ?? 'asc',
            ...overrides,
        };

        const cleaned: Record<string, string> = {};
        Object.entries(next).forEach(([key, val]) => {
            if (val !== undefined && val !== null && val !== '') {
                cleaned[key] = String(val);
            } else if (key === 'tanggalperiksa' && val === '' && (next.search ?? '') !== '') {
                cleaned[key] = '';
            }
        });

        router.get('/rilt/rajal/pendaftaran', cleaned, {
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
                tanggalperiksa: filters.tanggalperiksa || new Date().toISOString().slice(0, 10),
            });
        }
    };

    const handleSort = (field: 'nomorantrean' | 'taskid') => {
        const nextDir =
            filters.sortBy === field && filters.sortDirection === 'asc' ? 'desc' : 'asc';
        visitWithFilters({ sortBy: field, sortDirection: nextDir });
    };

    const handleToggleFlag = (kunjunganId: number, field: 'frista' | 'fingerprint' | 'kessan') => {
        router.patch(
            `/rilt/rajal/pendaftaran/kunjungan/${kunjunganId}/flag`,
            { field },
            {
                preserveScroll: true,
                onSuccess: () => {
                    showRiltToast('success', `Status ${field.toUpperCase()} diperbarui.`);
                },
                onError: () => {
                    showRiltToast('error', `Gagal memperbarui status ${field}.`);
                },
            },
        );
    };

    const handleOpenLaporanWa = async () => {
        setLaporanOpen(true);
        setLaporanLoading(true);
        try {
            const params = new URLSearchParams();
            if (filters.tanggalperiksa) {
                params.set('tanggalperiksa', filters.tanggalperiksa);
            }
            if (filters.jadwal) {
                params.set('jadwal', filters.jadwal);
            }
            const res = await fetch(`/rilt/rajal/pendaftaran/laporan-wa?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const json: LaporanWaResponse = await res.json();
            setLaporanData(json);
            setSelectedDokters(json.dokters.map((d) => d.key));
            setAdminJaga((prev) => prev || json.admin_jaga_default || '');
            setPerawatJaga((prev) => prev || json.perawat_jaga_default || '');
        } catch {
            showRiltToast('error', 'Gagal memuat rekap laporan WA.');
        } finally {
            setLaporanLoading(false);
        }
    };

    const laporanText = useMemo(() => {
        if (!laporanData) {
            return '';
        }
        const fmt = (val: number) => (val > 0 ? String(val) : '-');
        const selectedSet = new Set(selectedDokters);
        const filteredDokters = laporanData.dokters.filter((d) => selectedSet.has(d.key));

        const total = filteredDokters.reduce((acc, d) => acc + d.total, 0);
        const bpjs = filteredDokters.reduce((acc, d) => acc + d.bpjs, 0);
        const umum = filteredDokters.reduce((acc, d) => acc + d.umum, 0);

        const lines: string[] = [
            'Laporan POLI RAJAL',
            '',
            `Hari     : ${laporanData.hari}`,
            `Tanggal  : ${laporanData.tanggal}`,
        ];

        if (laporanData.jadwal_label) {
            lines.push(`Jadwal   : ${laporanData.jadwal_label}`);
        }

        lines.push('', `TOTAL PASIEN : ${fmt(total)}`, `BPJS : ${fmt(bpjs)}`, `UMUM : ${fmt(umum)}`);

        filteredDokters.forEach((d) => {
            const analisa = (analisaDokter[d.key] ?? '').trim();
            lines.push('', d.nama);
            if (d.jampraktek) {
                lines.push(`Jam Praktek : ${d.jampraktek}`);
            }
            lines.push(
                `TOTAL PASIEN : ${fmt(d.total)}`,
                `BPJS : ${fmt(d.bpjs)}`,
                `UMUM : ${fmt(d.umum)}`,
                '',
                `1. Frista : ${fmt(d.frista)}`,
                `2. Finger : ${fmt(d.finger)}`,
                `3. Mjkn : ${fmt(d.mjkn)}`,
                `4. PRB : ${fmt(d.prb)}`,
                `5. SRB : ${fmt(d.srb)}`,
                `6. SKDP : ${fmt(d.skdp)}`,
                `7. RUJUK RS LAIN : ${fmt(d.rujuk_rs)}`,
                `8. RUJUK KE IGD : ${fmt(d.rujuk_igd)}`,
                `9. RUJUK FASKES : ${fmt(d.rujuk_faskes)}`,
                `10. Tindakan : ${fmt(d.tindakan)}`,
                `11. Post ranap : ${fmt(d.post_ranap)}`,
                `12. Iterasi : ${fmt(d.iterasi)}`,
                `13. KESSAN : ${fmt(d.kessan)}`,
                `14. Analisa : ${analisa !== '' ? analisa : '-'}`,
            );
        });

        lines.push(
            '',
            'Admin & Perawat Jaga:',
            `1. ${adminJaga.trim() || '-'}`,
            `2. ${perawatJaga.trim() || '-'}`,
            '',
            'Demikian disampaikan',
            'Terimakasih',
        );

        return lines.join('\n');
    }, [laporanData, selectedDokters, analisaDokter, adminJaga, perawatJaga]);

    const exportUrl = useMemo(() => {
        const params = new URLSearchParams();
        if (filters.tanggalperiksa) params.set('tanggalperiksa', filters.tanggalperiksa);
        if (filters.jadwal) params.set('jadwal', filters.jadwal);
        if (filters.search) params.set('search', filters.search);
        if (filters.filterJenis) params.set('filterJenis', filters.filterJenis);
        if (filters.filterStatus) params.set('filterStatus', filters.filterStatus);
        return `/rilt/rajal/pendaftaran/export?${params.toString()}`;
    }, [filters]);

    const columns: ResponsiveTableColumn<AntrianRow>[] = [
        {
            key: 'antrian',
            header: 'Antrian',
            isPrimaryMobile: true,
            render: (row) => (
                <div className="space-y-1">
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
                <div className="space-y-0.5">
                    <div className="font-mono text-xs font-semibold text-slate-900 dark:text-slate-100">
                        {row.kodebooking}
                    </div>
                    {!filters.tanggalperiksa && row.tanggalperiksa_formatted && (
                        <div className="text-[11px] font-medium text-teal-600 dark:text-teal-400">
                            {row.tanggalperiksa_formatted}
                        </div>
                    )}
                    {row.estimasidilayani_formatted && (
                        <div className="text-[11px] text-slate-500">
                            Est. {row.estimasidilayani_formatted}
                        </div>
                    )}
                </div>
            ),
        },
        {
            key: 'aksi',
            header: 'Aksi',
            hideOnMobile: true,
            render: (row) => (
                <Link
                    href={`/rilt/rajal/pendaftaran/proses/${row.kodebooking}`}
                    prefetch
                    className={`inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium transition ${
                        row.taskid === 99
                            ? 'border border-slate-300 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300'
                            : 'bg-teal-600 text-white hover:bg-teal-500'
                    }`}
                >
                    Proses
                </Link>
            ),
        },
        {
            key: 'pasien',
            header: 'Pasien',
            render: (row) => (
                <div className="space-y-0.5">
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
            key: 'poli',
            header: 'Poli & Dokter',
            render: (row) => (
                <div>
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
            key: 'penjamin',
            header: 'Penjamin & SEP',
            render: (row) => (
                <div className="space-y-1">
                    <span
                        className={`inline-flex rounded px-1.5 py-0.5 text-[10px] font-semibold ${
                            row.jenispasien === 'JKN'
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200'
                                : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200'
                        }`}
                    >
                        {row.jenispasien || '-'}
                    </span>
                    {row.jenispasien === 'JKN' && row.nomorkartu && (
                        <div>
                            {row.sep ? (
                                <span className="font-mono text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">
                                    {row.sep}
                                </span>
                            ) : (
                                <span className="inline-flex rounded bg-rose-100 px-1.5 py-0.5 text-[10px] font-semibold text-rose-700 dark:bg-rose-900/50 dark:text-rose-200">
                                    Belum Input SEP
                                </span>
                            )}
                        </div>
                    )}
                    {row.kunjungan_id && (
                        <div className="flex flex-wrap gap-1 pt-0.5">
                            {(['frista', 'fingerprint', 'kessan'] as const).map((flag) => {
                                const active = row[flag];
                                const label =
                                    flag === 'frista'
                                        ? 'Frista'
                                        : flag === 'fingerprint'
                                          ? 'Finger'
                                          : 'KESSAN';
                                return (
                                    <button
                                        key={flag}
                                        type="button"
                                        onClick={() => handleToggleFlag(row.kunjungan_id!, flag)}
                                        className={`cursor-pointer rounded px-1.5 py-0.5 text-[10px] font-medium transition ${
                                            active
                                                ? 'bg-teal-600 text-white'
                                                : 'border border-slate-300 bg-white text-slate-500 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400'
                                        }`}
                                    >
                                        {label}
                                    </button>
                                );
                            })}
                        </div>
                    )}
                </div>
            ),
        },
        {
            key: 'surkon',
            header: 'Surat Kontrol',
            render: (row) => {
                if (!row.surkon) {
                    return <span className="text-slate-400">-</span>;
                }
                const colorClass =
                    row.surkon.type === 'dibuat'
                        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200'
                        : row.surkon.type === 'tidak_kontrol'
                          ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200'
                          : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
                return (
                    <div className="space-y-0.5">
                        <span className={`inline-flex rounded px-1.5 py-0.5 text-[10px] font-medium ${colorClass}`}>
                            {row.surkon.label}
                        </span>
                        {row.surkon.tgl && (
                            <div className="text-[10px] text-slate-500">{row.surkon.tgl}</div>
                        )}
                    </div>
                );
            },
        },
        {
            key: 'status',
            header: 'Status & PIC',
            render: (row) => {
                const badge = TASKID_BADGE[row.taskid] ?? {
                    label: `Task ${row.taskid}`,
                    className: 'bg-slate-100 text-slate-700',
                };
                return (
                    <div className="space-y-0.5">
                        <span className={`inline-flex rounded px-2 py-0.5 text-[10px] font-semibold ${badge.className}`}>
                            {badge.label}
                        </span>
                        {row.pic_name && (
                            <div className="text-[11px] text-slate-500 dark:text-slate-400">
                                PIC: {row.pic_name}
                            </div>
                        )}
                    </div>
                );
            },
        },
        {
            key: 'layanan',
            header: 'Layanan',
            className: 'text-right',
            headerClassName: 'text-right',
            render: (row) => (
                <div className="text-right">
                    <div className="font-semibold text-slate-800 dark:text-slate-100">
                        {formatRupiah(row.layanans_total)}
                    </div>
                    <div className="text-[10px] text-slate-500">{row.layanans_count} item</div>
                </div>
            ),
        },
    ];

    const kpiCards = [
        {
            key: '',
            label: 'Total Pasien Aktif',
            value: stats.total,
            active: filters.filterJenis === '' && filters.filterStatus === '',
            color: 'border-teal-500/40 bg-teal-50/70 text-teal-900 dark:bg-teal-950/30 dark:text-teal-100',
        },
        {
            key: 'JKN',
            label: 'Pasien JKN',
            value: stats.jkn,
            active: filters.filterJenis === 'JKN',
            color: 'border-emerald-500/40 bg-emerald-50/70 text-emerald-900 dark:bg-emerald-950/30 dark:text-emerald-100',
        },
        {
            key: 'NON-JKN',
            label: 'Pasien NON-JKN',
            value: stats.non_jkn,
            active: filters.filterJenis === 'NON-JKN',
            color: 'border-amber-500/40 bg-amber-50/70 text-amber-900 dark:bg-amber-950/30 dark:text-amber-100',
        },
        {
            key: 'MJKN',
            label: `Mobile JKN (${stats.pemanfaatan}% Selesai)`,
            value: stats.mjkn_total,
            active: filters.filterJenis === 'MJKN',
            color: 'border-sky-500/40 bg-sky-50/70 text-sky-900 dark:bg-sky-950/30 dark:text-sky-100',
        },
    ];

    const statusPills = [
        { key: '', label: 'Semua Status' },
        { key: 'belum_proses', label: `Belum Diproses (${stats.belum_proses})` },
        { key: 'poli', label: 'Di Poli' },
        { key: 'farmasi', label: 'Di Farmasi' },
        { key: 'selesai', label: 'Selesai' },
        { key: 'batal', label: 'Batal' },
        ...(stats.belum_sep > 0 ? [{ key: 'belum_sep', label: `Belum Input SEP (${stats.belum_sep})` }] : []),
    ];

    return (
        <AppLayout
            title="Pendaftaran Rawat Jalan"
            subtitle="Kelola antrian, verifikasi SEP/Frista/Finger, dan proses pendaftaran pasien Rawat Jalan."
            breadcrumbs={[
                { label: 'RILT Base', href: '/rilt' },
                { label: 'Pendaftaran Rajal' },
            ]}
        >
            <div className="space-y-4">
                {/* KPI Cards */}
                <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    {kpiCards.map((card) => (
                        <button
                            key={card.key || 'all'}
                            type="button"
                            onClick={() =>
                                visitWithFilters({
                                    filterJenis: filters.filterJenis === card.key ? '' : card.key,
                                    filterStatus: card.key === '' ? '' : filters.filterStatus,
                                })
                            }
                            className={`cursor-pointer rounded-xl border p-3.5 text-left transition hover:shadow-sm ${
                                card.active
                                    ? `${card.color} ring-2 ring-teal-500/40`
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
                    ))}
                </div>

                {/* Main Card */}
                <PageCard
                    title="Data Antrian Pendaftaran Rawat Jalan"
                    badge={
                        <span className="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            {antrians.length} Antrian
                        </span>
                    }
                    actions={
                        <>
                            <button
                                type="button"
                                onClick={() =>
                                    visitWithFilters({
                                        tanggalperiksa: new Date().toISOString().slice(0, 10),
                                        jadwal: '',
                                    })
                                }
                                className={riltButtonSecondaryClass}
                            >
                                Hari Ini
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    setSearchInput('');
                                    visitWithFilters({
                                        tanggalperiksa: new Date().toISOString().slice(0, 10),
                                        jadwal: '',
                                        search: '',
                                        filterJenis: '',
                                        filterStatus: '',
                                        sortBy: 'taskid',
                                        sortDirection: 'asc',
                                    });
                                }}
                                className={riltButtonSecondaryClass}
                            >
                                Reset
                            </button>
                            <button
                                type="button"
                                onClick={handleOpenLaporanWa}
                                className={riltButtonPrimaryClass}
                            >
                                Laporan WA
                            </button>
                            <a href={exportUrl} className={riltButtonSecondaryClass}>
                                Export Excel
                            </a>
                        </>
                    }
                >
                    <div className="space-y-4">
                        {/* Filter Row */}
                        <div className="grid grid-cols-1 gap-3 md:grid-cols-12">
                            {/* Tanggal Periksa */}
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

                            {/* Jadwal Poliklinik & Dokter */}
                            <div className="md:col-span-4">
                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Poliklinik &amp; Dokter
                                </label>
                                <select
                                    value={filters.jadwal ?? ''}
                                    onChange={(e) => visitWithFilters({ jadwal: e.target.value })}
                                    className={riltInputClass}
                                >
                                    <option value="">Semua Jadwal Poliklinik</option>
                                    {jadwals.map((j) => (
                                        <option key={j.id} value={String(j.id)}>
                                            {j.namapoli} - {j.namadokter} ({j.jampraktek})
                                            {j.libur ? ' [LIBUR]' : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Pencarian */}
                            <div className="md:col-span-4">
                                <label className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    Cari Pasien / Kodebooking / SEP
                                </label>
                                <form onSubmit={handleSearchSubmit} className="flex gap-1.5">
                                    <input
                                        type="text"
                                        value={searchInput}
                                        onChange={(e) => setSearchInput(e.target.value)}
                                        placeholder="Nama, No RM, NIK, No BPJS, Kodebooking..."
                                        className={riltInputClass}
                                    />
                                    <button type="submit" className={riltButtonPrimaryClass}>
                                        Cari
                                    </button>
                                </form>
                            </div>
                        </div>

                        {/* Status Pills & Sorting */}
                        <div className="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                            <div className="flex flex-wrap items-center gap-1.5">
                                {statusPills.map((pill) => {
                                    const active = (filters.filterStatus ?? '') === pill.key;
                                    return (
                                        <button
                                            key={pill.key || 'all'}
                                            type="button"
                                            onClick={() =>
                                                visitWithFilters({
                                                    filterStatus: active ? '' : pill.key,
                                                })
                                            }
                                            className={`cursor-pointer rounded-full px-3 py-1 text-xs font-medium transition ${
                                                active
                                                    ? 'bg-teal-600 text-white'
                                                    : pill.key === 'belum_sep'
                                                      ? 'border border-rose-300 bg-rose-50 text-rose-700 hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200'
                                                      : 'border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                            }`}
                                        >
                                            {pill.label}
                                        </button>
                                    );
                                })}
                            </div>

                            <div className="flex items-center gap-1.5 text-xs">
                                <span className="text-slate-500">Urutkan:</span>
                                <button
                                    type="button"
                                    onClick={() => handleSort('nomorantrean')}
                                    className={`cursor-pointer rounded px-2 py-1 font-medium ${
                                        filters.sortBy === 'nomorantrean'
                                            ? 'bg-slate-200 text-slate-900 dark:bg-slate-700 dark:text-white'
                                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400'
                                    }`}
                                >
                                    No Antrean{' '}
                                    {filters.sortBy === 'nomorantrean'
                                        ? filters.sortDirection === 'asc'
                                            ? '↑'
                                            : '↓'
                                        : ''}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => handleSort('taskid')}
                                    className={`cursor-pointer rounded px-2 py-1 font-medium ${
                                        filters.sortBy === 'taskid'
                                            ? 'bg-slate-200 text-slate-900 dark:bg-slate-700 dark:text-white'
                                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400'
                                    }`}
                                >
                                    Task ID{' '}
                                    {filters.sortBy === 'taskid'
                                        ? filters.sortDirection === 'asc'
                                            ? '↑'
                                            : '↓'
                                        : ''}
                                </button>
                            </div>
                        </div>

                        {/* Table */}
                        <ResponsiveTable
                            columns={columns}
                            data={antrians}
                            keyExtractor={(row) => row.id}
                            emptyMessage="Tidak ada data antrian pada filter yang dipilih."
                            renderMobileActions={(row) => (
                                <Link
                                    href={`/rilt/rajal/pendaftaran/proses/${row.kodebooking}`}
                                    className={riltButtonPrimaryClass}
                                >
                                    Proses Pendaftaran
                                </Link>
                            )}
                        />
                    </div>
                </PageCard>
            </div>

            {/* Modal Laporan WA */}
            <Modal
                open={laporanOpen}
                onClose={() => setLaporanOpen(false)}
                title="Laporan Harian Poli Rajal (WhatsApp)"
                subtitle={
                    laporanData
                        ? `${laporanData.hari}, ${laporanData.tanggal}`
                        : 'Memuat ringkasan data...'
                }
                size="xl"
                footer={
                    <>
                        <button
                            type="button"
                            onClick={() => setLaporanOpen(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Tutup
                        </button>
                        <button
                            type="button"
                            disabled={!laporanText}
                            onClick={() => {
                                navigator.clipboard.writeText(laporanText);
                                showRiltToast('success', 'Teks laporan WA berhasil disalin.');
                            }}
                            className={riltButtonSecondaryClass}
                        >
                            Salin Teks
                        </button>
                        <a
                            href={`https://wa.me/?text=${encodeURIComponent(laporanText)}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className={riltButtonPrimaryClass}
                        >
                            Kirim ke WhatsApp
                        </a>
                    </>
                }
            >
                {laporanLoading || !laporanData ? (
                    <div className="py-8 text-center text-xs text-slate-500">
                        Menyiapkan data laporan harian...
                    </div>
                ) : (
                    <div className="space-y-4">
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label className="mb-1 block text-xs font-semibold">Admin Jaga</label>
                                <input
                                    type="text"
                                    value={adminJaga}
                                    onChange={(e) => setAdminJaga(e.target.value)}
                                    className={riltInputClass}
                                    placeholder="Nama admin jaga..."
                                />
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-semibold">Perawat Jaga</label>
                                <input
                                    type="text"
                                    value={perawatJaga}
                                    onChange={(e) => setPerawatJaga(e.target.value)}
                                    className={riltInputClass}
                                    placeholder="Nama perawat jaga..."
                                />
                            </div>
                        </div>

                        <div className="space-y-2">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-semibold">Pilih Dokter &amp; Analisa</span>
                                <div className="flex gap-2 text-xs">
                                    <button
                                        type="button"
                                        onClick={() =>
                                            setSelectedDokters(laporanData.dokters.map((d) => d.key))
                                        }
                                        className="cursor-pointer text-teal-600 hover:underline"
                                    >
                                        Pilih Semua
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setSelectedDokters([])}
                                        className="cursor-pointer text-slate-500 hover:underline"
                                    >
                                        Kosongkan
                                    </button>
                                </div>
                            </div>

                            <div className="max-h-56 space-y-2 overflow-y-auto rounded-lg border border-slate-200 p-2.5 dark:border-slate-800">
                                {laporanData.dokters.map((d) => {
                                    const checked = selectedDokters.includes(d.key);
                                    return (
                                        <div
                                            key={d.key}
                                            className="rounded-lg border border-slate-100 p-2 dark:border-slate-800"
                                        >
                                            <label className="flex cursor-pointer items-center justify-between gap-2 text-xs font-semibold">
                                                <span className="flex items-center gap-2">
                                                    <input
                                                        type="checkbox"
                                                        checked={checked}
                                                        onChange={(e) => {
                                                            if (e.target.checked) {
                                                                setSelectedDokters((prev) => [
                                                                    ...prev,
                                                                    d.key,
                                                                ]);
                                                            } else {
                                                                setSelectedDokters((prev) =>
                                                                    prev.filter((k) => k !== d.key),
                                                                );
                                                            }
                                                        }}
                                                    />
                                                    {d.key}
                                                </span>
                                                <span className="text-[11px] font-normal text-slate-500">
                                                    Total: {d.total} (BPJS: {d.bpjs}, Umum: {d.umum})
                                                </span>
                                            </label>
                                            {checked && (
                                                <input
                                                    type="text"
                                                    value={analisaDokter[d.key] ?? ''}
                                                    onChange={(e) =>
                                                        setAnalisaDokter((prev) => ({
                                                            ...prev,
                                                            [d.key]: e.target.value,
                                                        }))
                                                    }
                                                    placeholder="Catatan analisa (opsional)..."
                                                    className={`${riltInputClass} mt-1.5`}
                                                />
                                            )}
                                        </div>
                                    );
                                })}
                            </div>
                        </div>

                        <div>
                            <label className="mb-1 block text-xs font-semibold">Preview Pesan WhatsApp</label>
                            <textarea
                                readOnly
                                rows={8}
                                value={laporanText}
                                className={`${riltInputClass} font-mono text-[11px]`}
                            />
                        </div>
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
