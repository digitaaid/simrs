import { Link } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { SearchIcon, XIcon } from '@/components/layout/Icons';
import { Badge, type BadgeVariant } from '@/components/ui/Badge';
import {
    riltButtonDangerClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';

export type AntrianBpjsItem = {
    kodebooking?: string;
    nama?: string;
    tanggal?: string;
    kodepoli?: string;
    kodedokter?: number | string;
    jampraktek?: string;
    nik?: string;
    nokapst?: string;
    nohp?: string;
    norekammedis?: string;
    jeniskunjungan?: number | string;
    nomorreferensi?: string;
    sumberdata?: string;
    ispeserta?: number;
    noantrean?: string;
    estimasidilayani?: number;
    status?: string;
};

export type PoliRefItem = {
    kdpoli?: string;
    nmpoli?: string;
    kdsubspesialis?: string;
    nmsubspesialis?: string;
};

export type DokterRefItem = {
    kodedokter?: string | number;
    namadokter?: string;
};

type Props = {
    antrians: AntrianBpjsItem[];
    polikliniks?: PoliRefItem[];
    dokters?: DokterRefItem[];
    showTanggal?: boolean;
    showSumber?: boolean;
    emptyMessage?: string;
    onBatal?: (item: AntrianBpjsItem) => void;
};

function getStatusVariant(status?: string): BadgeVariant {
    const s = (status ?? '').trim().toLowerCase();
    if (!s) return 'neutral';
    if (s.includes('selesai')) return 'success';
    if (s.includes('batal')) return 'danger';
    if (s.includes('sedang') || s.includes('proses') || s.includes('layani poli')) return 'info';
    if (s.includes('belum')) return 'warning';
    return 'neutral';
}

function getSumberVariant(sumber?: string): BadgeVariant {
    const s = (sumber ?? '').trim().toLowerCase();
    if (s.includes('jkn') || s.includes('mobile')) return 'info';
    if (s.includes('onsite') || s.includes('admisi')) return 'neutral';
    return 'brand';
}

function formatTanggalId(iso?: string): string {
    if (!iso) return '-';
    const parts = iso.split('-');
    if (parts.length !== 3) return iso;
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

export function AntrianBpjsTable({
    antrians,
    polikliniks = [],
    dokters = [],
    showTanggal = false,
    showSumber = false,
    emptyMessage = 'Tidak ada data antrean.',
    onBatal,
}: Props) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState<string>('');
    const [copiedKode, setCopiedKode] = useState<string | null>(null);

    const poliMap = useMemo(() => {
        const map = new Map<string, string>();
        for (const p of polikliniks) {
            const kdpoli = (p.kdpoli ?? '').trim();
            const kdsub = (p.kdsubspesialis ?? '').trim();
            const nmpoli = (p.nmpoli ?? '').trim();
            const nmsub = (p.nmsubspesialis ?? '').trim();
            if (kdpoli && nmpoli && !map.has(kdpoli)) {
                map.set(kdpoli, nmpoli);
            }
            if (kdsub && (nmsub || nmpoli) && !map.has(kdsub)) {
                map.set(kdsub, nmsub || nmpoli);
            }
        }
        return map;
    }, [polikliniks]);

    const dokterMap = useMemo(() => {
        const map = new Map<string, string>();
        for (const d of dokters) {
            const kode = String(d.kodedokter ?? '').trim();
            const nama = (d.namadokter ?? '').trim();
            if (kode && nama && !map.has(kode)) {
                map.set(kode, nama);
            }
        }
        return map;
    }, [dokters]);

    const statusOptions = useMemo(() => {
        const counts = new Map<string, number>();
        for (const item of antrians) {
            const key = (item.status ?? '').trim() || 'Tanpa Status';
            counts.set(key, (counts.get(key) ?? 0) + 1);
        }
        return Array.from(counts.entries()).sort((a, b) => b[1] - a[1]);
    }, [antrians]);

    const filteredAntrians = useMemo(() => {
        const q = search.trim().toLowerCase();
        return antrians.filter((item) => {
            const itemStatus = (item.status ?? '').trim() || 'Tanpa Status';
            if (statusFilter && itemStatus !== statusFilter) {
                return false;
            }
            if (!q) {
                return true;
            }
            const kodePoli = (item.kodepoli ?? '').trim();
            const namaPoli = poliMap.get(kodePoli) ?? '';
            const kodeDokter = String(item.kodedokter ?? '').trim();
            const namaDokter = dokterMap.get(kodeDokter) ?? '';
            const haystack = [
                item.kodebooking,
                item.nama,
                item.noantrean,
                item.tanggal,
                kodePoli,
                namaPoli,
                kodeDokter,
                namaDokter,
                item.jampraktek,
                item.norekammedis,
                item.nokapst,
                item.sumberdata,
                item.status,
            ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();
            return haystack.includes(q);
        });
    }, [antrians, search, statusFilter, poliMap, dokterMap]);

    const hasActiveFilter = Boolean(search.trim() || statusFilter);

    const handleCopy = async (kode: string) => {
        try {
            await navigator.clipboard.writeText(kode);
            setCopiedKode(kode);
            window.setTimeout(() => {
                setCopiedKode((current) => (current === kode ? null : current));
            }, 1500);
        } catch {
            // Abaikan jika browser memblokir clipboard API
        }
    };

    const resetFilter = () => {
        setSearch('');
        setStatusFilter('');
    };

    const colCount = 6 + (showTanggal ? 1 : 0) + (showSumber ? 1 : 0);

    return (
        <div className="space-y-3">
            {/* Search & Status Filter Bar */}
            <div className="flex flex-col gap-2.5 rounded-lg border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <div className="relative min-w-[240px] flex-1 max-w-md">
                        <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama pasien, kodebooking, no antrean, poli, dokter, RM..."
                            aria-label="Cari antrean"
                            className={`${riltInputClass} pr-8 pl-8`}
                        />
                        {search && (
                            <button
                                type="button"
                                onClick={() => setSearch('')}
                                aria-label="Hapus pencarian"
                                className="absolute top-1/2 right-2 -translate-y-1/2 rounded p-0.5 text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </button>
                        )}
                    </div>

                    <div className="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                        <span>
                            Menampilkan <strong className="text-slate-900 dark:text-white">{filteredAntrians.length}</strong> dari{' '}
                            <strong className="text-slate-900 dark:text-white">{antrians.length}</strong> antrean
                        </span>
                        {hasActiveFilter && (
                            <button
                                type="button"
                                onClick={resetFilter}
                                className="rounded px-2 py-0.5 text-[11px] font-semibold text-teal-700 hover:bg-teal-50 dark:text-teal-400 dark:hover:bg-teal-950/50"
                            >
                                Reset filter
                            </button>
                        )}
                    </div>
                </div>

                {statusOptions.length > 1 && (
                    <div className="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            onClick={() => setStatusFilter('')}
                            className={`cursor-pointer rounded-full px-2.5 py-1 text-[11px] font-semibold transition ${
                                !statusFilter
                                    ? 'bg-teal-600 text-white shadow-sm'
                                    : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700 dark:hover:bg-slate-800'
                            }`}
                        >
                            Semua ({antrians.length})
                        </button>
                        {statusOptions.map(([statusLabel, count]) => {
                            const active = statusFilter === statusLabel;
                            return (
                                <button
                                    key={statusLabel}
                                    type="button"
                                    onClick={() => setStatusFilter(active ? '' : statusLabel)}
                                    className={`cursor-pointer rounded-full px-2.5 py-1 text-[11px] font-semibold transition ${
                                        active
                                            ? 'bg-teal-600 text-white shadow-sm'
                                            : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700 dark:hover:bg-slate-800'
                                    }`}
                                >
                                    {statusLabel} ({count})
                                </button>
                            );
                        })}
                    </div>
                )}
            </div>

            {/* Table */}
            <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                <table className="w-full min-w-[820px] text-left text-xs">
                    <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <tr>
                            <th className="w-10 border-b border-slate-200 px-3 py-2.5 text-center font-semibold dark:border-slate-700">#</th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">No Antrean</th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Kodebooking</th>
                            {showTanggal && (
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Tanggal</th>
                            )}
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Poli & Dokter</th>
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Pasien</th>
                            {showSumber && (
                                <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Sumber</th>
                            )}
                            <th className="border-b border-slate-200 px-3 py-2.5 font-semibold dark:border-slate-700">Status</th>
                            <th className="border-b border-slate-200 px-3 py-2.5 text-center font-semibold dark:border-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                        {filteredAntrians.map((item, idx) => {
                            const kode = String(item.kodebooking ?? '').trim();
                            const kodePoli = (item.kodepoli ?? '').trim();
                            const namaPoli = poliMap.get(kodePoli);
                            const kodeDokter = String(item.kodedokter ?? '').trim();
                            const namaDokter = dokterMap.get(kodeDokter);

                            return (
                                <tr
                                    key={`${kode}-${idx}`}
                                    className="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                >
                                    <td className="px-3 py-2.5 text-center text-slate-400">{idx + 1}</td>
                                    <td className="px-3 py-2.5 whitespace-nowrap">
                                        <span className="inline-flex min-w-[2.5rem] items-center justify-center rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-bold text-slate-800 dark:bg-slate-800 dark:text-slate-100">
                                            {item.noantrean ?? '-'}
                                        </span>
                                    </td>
                                    <td className="px-3 py-2.5 whitespace-nowrap">
                                        <div className="flex items-center gap-1.5">
                                            <Link
                                                href={`/rilt/bpjs/antrian/antreankodebooking/${encodeURIComponent(kode)}`}
                                                className="font-mono font-semibold text-teal-700 hover:underline dark:text-teal-400"
                                            >
                                                {kode || '-'}
                                            </Link>
                                            {kode && (
                                                <button
                                                    type="button"
                                                    onClick={() => handleCopy(kode)}
                                                    title="Salin kodebooking"
                                                    className="cursor-pointer rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] font-medium text-slate-500 transition hover:border-teal-300 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-teal-600 dark:hover:text-teal-300"
                                                >
                                                    {copiedKode === kode ? 'Tersalin' : 'Salin'}
                                                </button>
                                            )}
                                        </div>
                                    </td>
                                    {showTanggal && (
                                        <td className="px-3 py-2.5 whitespace-nowrap text-slate-700 dark:text-slate-200">
                                            {formatTanggalId(item.tanggal)}
                                        </td>
                                    )}
                                    <td className="px-3 py-2.5">
                                        <div className="flex flex-wrap items-center gap-1.5">
                                            <span className="font-semibold text-slate-800 dark:text-slate-100">
                                                {namaPoli || kodePoli || '-'}
                                            </span>
                                            {kodePoli && (
                                                <span className="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                    {kodePoli}
                                                </span>
                                            )}
                                        </div>
                                        <div className="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                            {namaDokter ? (
                                                <>
                                                    {namaDokter}{' '}
                                                    {kodeDokter && <span className="font-mono text-[10px]">({kodeDokter})</span>}
                                                </>
                                            ) : (
                                                <span>Dokter {kodeDokter || '-'}</span>
                                            )}
                                            {item.jampraktek && (
                                                <span className="ml-1.5 font-medium text-slate-600 dark:text-slate-300">
                                                    · {item.jampraktek}
                                                </span>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-3 py-2.5 whitespace-nowrap">
                                        <div className="font-semibold text-slate-800 dark:text-slate-100">
                                            {item.nama?.trim() || <span className="font-normal text-slate-400">Nama belum tersedia</span>}
                                        </div>
                                        <div className="mt-0.5 flex flex-wrap items-center gap-x-2.5 text-[11px] text-slate-500 dark:text-slate-400">
                                            <span>
                                                <span className="text-slate-400">RM:</span>{' '}
                                                <span className="font-mono font-medium text-slate-700 dark:text-slate-200">
                                                    {item.norekammedis || '-'}
                                                </span>
                                            </span>
                                            <span>
                                                <span className="text-slate-400">BPJS:</span>{' '}
                                                <span className="font-mono">{item.nokapst || '-'}</span>
                                            </span>
                                        </div>
                                    </td>
                                    {showSumber && (
                                        <td className="px-3 py-2.5 whitespace-nowrap">
                                            {item.sumberdata ? (
                                                <Badge variant={getSumberVariant(item.sumberdata)}>{item.sumberdata}</Badge>
                                            ) : (
                                                <span className="text-slate-400">-</span>
                                            )}
                                        </td>
                                    )}
                                    <td className="px-3 py-2.5 whitespace-nowrap">
                                        <Badge variant={getStatusVariant(item.status)}>
                                            {item.status || 'Tanpa Status'}
                                        </Badge>
                                    </td>
                                    <td className="px-3 py-2.5 text-center whitespace-nowrap">
                                        <div className="flex items-center justify-center gap-1.5">
                                            <Link
                                                href={`/rilt/bpjs/antrian/antreankodebooking/${encodeURIComponent(kode)}`}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Detail
                                            </Link>
                                            {onBatal &&
                                                kode &&
                                                !String(item.status ?? '').toLowerCase().includes('batal') &&
                                                !String(item.status ?? '').toLowerCase().includes('selesai') && (
                                                    <button
                                                        type="button"
                                                        onClick={() => onBatal(item)}
                                                        className={riltButtonDangerClass}
                                                    >
                                                        Batal
                                                    </button>
                                                )}
                                        </div>
                                    </td>
                                </tr>
                            );
                        })}

                        {filteredAntrians.length === 0 && (
                            <tr>
                                <td colSpan={colCount} className="p-8 text-center">
                                    <p className="text-xs font-medium text-slate-600 dark:text-slate-300">
                                        {antrians.length > 0
                                            ? 'Tidak ada antrean yang cocok dengan pencarian atau filter status.'
                                            : emptyMessage}
                                    </p>
                                    {hasActiveFilter && antrians.length > 0 && (
                                        <button
                                            type="button"
                                            onClick={resetFilter}
                                            className={`${riltButtonSecondaryClass} mt-2.5`}
                                        >
                                            Reset Filter
                                        </button>
                                    )}
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
