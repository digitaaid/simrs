import { Head, router } from '@inertiajs/react';
import {
    Badge,
    EmptyState,
    PageCard,
    Pagination,
    riltInputClass,
    type PaginationLinkItem,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';

interface LaporanRow {
    id: number;
    tanggal: string;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    absensi_masuk: string | null;
    absensi_pulang: string | null;
    jarak_masuk: number | null;
    jarak_pulang: number | null;
    foto_absensi_masuk: string | null;
    foto_absensi_pulang: string | null;
    telat: number | null;
    pulang_cepat: number | null;
    status_absen: string | null;
}

interface Props {
    rows: {
        data: LaporanRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: PaginationLinkItem[];
    };
    filters: {
        user_id: number;
        bulan: string;
    };
    users: { id: number; name: string }[];
}

function formatDuration(seconds: number | null): string {
    if (seconds === null || seconds === undefined) return '—';
    const abs = Math.abs(seconds);
    if (abs === 0) return '0 mnt';
    const h = Math.floor(abs / 3600);
    const m = Math.floor((abs % 3600) / 60);
    if (h > 0) return `${h}j ${m}m`;
    if (m > 0) return `${m}m`;
    return `${abs}d`;
}

export default function LaporanAbsensi({ rows, filters, users }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/rilt/laporan-absensi',
            {
                user_id: merged.user_id,
                bulan: merged.bulan || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const printHref = `/rilt/print-laporan-absensi?user=${filters.user_id}${
        filters.bulan ? `&bulan=${encodeURIComponent(filters.bulan)}` : ''
    }`;

    return (
        <AppLayout
            title="Laporan Absensi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Laporan Absensi' },
            ]}
        >
            <Head title="Laporan Absensi" />

            <PageCard
                title="Laporan Riwayat Absensi Pegawai"
                badge={<Badge variant="brand">{rows.total} baris</Badge>}
                noPadding
                actions={
                    <a
                        href={printHref}
                        target="_blank"
                        rel="noreferrer"
                        className="inline-flex min-h-7 items-center rounded-lg bg-brand px-3 py-1 text-[11px] font-medium text-white hover:bg-brand-hover"
                    >
                        Cetak PDF
                    </a>
                }
            >
                <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4 dark:border-slate-800">
                    <select
                        value={filters.user_id}
                        onChange={(e) => visit({ user_id: Number(e.target.value) })}
                        className={`${riltInputClass} w-auto min-w-[200px]`}
                    >
                        {users.map((u) => (
                            <option key={u.id} value={u.id}>
                                {u.name}
                            </option>
                        ))}
                    </select>
                    <input
                        type="month"
                        value={filters.bulan}
                        onChange={(e) => visit({ bulan: e.target.value })}
                        className={`${riltInputClass} w-auto`}
                    />
                    {filters.bulan && (
                        <button
                            type="button"
                            onClick={() => visit({ bulan: '' })}
                            className="cursor-pointer text-xs font-medium text-brand hover:underline"
                        >
                            Semua bulan
                        </button>
                    )}
                </div>

                {rows.data.length === 0 ? (
                    <EmptyState
                        title="Tidak ada riwayat absensi"
                        description="Belum ada data absensi untuk pegawai atau bulan yang dipilih."
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold uppercase text-slate-600 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th className="px-3 py-2.5">#</th>
                                    <th className="px-3 py-2.5">Tanggal / Shift</th>
                                    <th className="px-3 py-2.5">Masuk</th>
                                    <th className="px-3 py-2.5 text-center">Foto</th>
                                    <th className="px-3 py-2.5">Telat</th>
                                    <th className="px-3 py-2.5">Pulang</th>
                                    <th className="px-3 py-2.5 text-center">Foto</th>
                                    <th className="px-3 py-2.5">Pulang Cepat</th>
                                    <th className="px-3 py-2.5">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                {rows.data.map((r, idx) => (
                                    <tr key={r.id}>
                                        <td className="px-3 py-2.5 font-mono text-slate-400">
                                            {(rows.from ?? 1) + idx}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="font-mono font-semibold">{r.tanggal}</div>
                                            <div className="text-[11px] text-slate-500">
                                                {r.nama_shift} ({r.jam_masuk}-{r.jam_pulang})
                                            </div>
                                        </td>
                                        <td className="px-3 py-2.5 text-[11px]">
                                            <div className="font-mono">{r.absensi_masuk || '—'}</div>
                                            {r.jarak_masuk !== null && (
                                                <div className="text-slate-500">{Math.round(r.jarak_masuk)} m</div>
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5 text-center">
                                            {r.foto_absensi_masuk ? (
                                                <a href={r.foto_absensi_masuk} target="_blank" rel="noreferrer">
                                                    <img
                                                        src={r.foto_absensi_masuk}
                                                        alt="Masuk"
                                                        className="mx-auto h-8 w-8 rounded object-cover"
                                                    />
                                                </a>
                                            ) : (
                                                '—'
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            {(r.telat ?? 0) > 0 ? (
                                                <Badge variant="warning">{formatDuration(r.telat)}</Badge>
                                            ) : r.absensi_masuk ? (
                                                <Badge variant="success">Tepat</Badge>
                                            ) : (
                                                '—'
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5 text-[11px]">
                                            <div className="font-mono">{r.absensi_pulang || '—'}</div>
                                            {r.jarak_pulang !== null && (
                                                <div className="text-slate-500">{Math.round(r.jarak_pulang)} m</div>
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5 text-center">
                                            {r.foto_absensi_pulang ? (
                                                <a href={r.foto_absensi_pulang} target="_blank" rel="noreferrer">
                                                    <img
                                                        src={r.foto_absensi_pulang}
                                                        alt="Pulang"
                                                        className="mx-auto h-8 w-8 rounded object-cover"
                                                    />
                                                </a>
                                            ) : (
                                                '—'
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            {(r.pulang_cepat ?? 0) < 0 ? (
                                                <Badge variant="warning">{formatDuration(r.pulang_cepat)}</Badge>
                                            ) : r.absensi_pulang ? (
                                                <Badge variant="success">Normal</Badge>
                                            ) : (
                                                '—'
                                            )}
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <Badge
                                                variant={
                                                    r.status_absen === 'Pulang'
                                                        ? 'success'
                                                        : r.status_absen === 'Masuk'
                                                          ? 'warning'
                                                          : 'neutral'
                                                }
                                            >
                                                {r.status_absen || 'Belum'}
                                            </Badge>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                <Pagination
                    links={rows.links}
                    from={rows.from}
                    to={rows.to}
                    total={rows.total}
                    onNavigate={(url) => router.get(url, {}, { preserveState: true, preserveScroll: true })}
                />
            </PageCard>
        </AppLayout>
    );
}
