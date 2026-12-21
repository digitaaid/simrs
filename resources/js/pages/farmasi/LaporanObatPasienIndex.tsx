import { Head, router } from '@inertiajs/react';
import { riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface ObatPasienRow {
    id: number;
    kode: string;
    kodebooking: string | null;
    norm: string;
    nama: string;
    waktu: string | null;
    namadokter: string | null;
    namaunit: string | null;
    status: string | number | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    rows: {
        data: ObatPasienRow[];
        total: number;
        current_page?: number;
        last_page?: number;
        links?: PaginationLink[];
    };
    filters: {
        tanggal: string;
        pencarian: string;
    };
}

export default function LaporanObatPasienIndex({ rows, filters }: Props) {
    const visit = (next: Partial<Props['filters']>) => {
        router.get(
            '/rilt/farmasi/laporan-obat-pasien',
            { ...filters, ...next },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const paginate = (url: string | null) => {
        if (!url) {
            return;
        }
        router.get(url, {}, { preserveState: true, preserveScroll: true });
    };

    return (
        <AppLayout
            title="Laporan Obat Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Farmasi' },
                { label: 'Laporan Obat Pasien' },
            ]}
        >
            <Head title="Laporan Obat Pasien" />
            <PageCard title={`Laporan Obat Pasien (${rows.total})`}>
                <div className="mb-4 flex flex-wrap items-center gap-2">
                    <input
                        type="date"
                        value={filters.tanggal}
                        onChange={(e) => visit({ tanggal: e.target.value })}
                        className={`${riltInputClass} max-w-[175px]`}
                    />
                    <input
                        type="search"
                        defaultValue={filters.pencarian}
                        onKeyDown={(e) =>
                            e.key === 'Enter' && visit({ pencarian: e.currentTarget.value })
                        }
                        placeholder="Cari nama, No RM, kode resep (Enter)..."
                        className={`${riltInputClass} max-w-sm`}
                    />
                    {filters.pencarian && (
                        <button
                            type="button"
                            onClick={() => visit({ pencarian: '' })}
                            className={riltButtonSecondaryClass}
                        >
                            Reset Cari
                        </button>
                    )}
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Kode / Waktu</th>
                                <th className="p-2">Kode Booking</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Unit / Dokter</th>
                                <th className="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.length === 0 ? (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="p-4 text-center text-xs text-slate-500"
                                    >
                                        Tidak ada data resep obat pasien untuk filter ini.
                                    </td>
                                </tr>
                            ) : (
                                rows.data.map((r) => (
                                    <tr key={r.id} className="border-b">
                                        <td className="p-2 text-xs">
                                            <div className="font-mono font-medium">{r.kode}</div>
                                            <div className="text-slate-500">{r.waktu || '—'}</div>
                                        </td>
                                        <td className="p-2 font-mono text-xs">
                                            {r.kodebooking || '—'}
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div className="font-medium">{r.nama}</div>
                                            <div className="font-mono text-slate-500">
                                                RM: {r.norm}
                                            </div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <div>{r.namaunit || '—'}</div>
                                            <div className="text-slate-500">
                                                {r.namadokter || '—'}
                                            </div>
                                        </td>
                                        <td className="p-2 text-xs">
                                            <span className="inline-flex rounded bg-slate-100 px-2 py-0.5 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                {r.status !== null && r.status !== ''
                                                    ? String(r.status)
                                                    : '—'}
                                            </span>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {rows.links && rows.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span className="text-slate-500">
                            Halaman {rows.current_page ?? 1} dari {rows.last_page ?? 1}
                        </span>
                        <div className="flex flex-wrap gap-1">
                            {rows.links.map((link, idx) => (
                                <button
                                    key={idx}
                                    type="button"
                                    disabled={!link.url || link.active}
                                    onClick={() => paginate(link.url)}
                                    className={`rounded border px-2.5 py-1 ${
                                        link.active
                                            ? 'border-sky-600 bg-sky-600 text-white'
                                            : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </div>
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
