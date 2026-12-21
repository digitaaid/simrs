import { Head, router } from '@inertiajs/react';
import {
    riltButtonPrimaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface LaporanRow {
    id: number;
    tanggal: string;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    absensi_masuk: string | null;
    absensi_pulang: string | null;
    telat: number | null;
    pulang_cepat: number | null;
    status_absen: string | null;
}

interface Props {
    rows: {
        data: LaporanRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        user_id: number;
        bulan: string;
    };
    users: { id: number; name: string }[];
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
                title={`Laporan Absensi (${rows.total})`}
                actions={
                    <a
                        href={`/rilt/print-laporan-absensi?user=${filters.user_id}`}
                        target="_blank"
                        rel="noreferrer"
                        className={riltButtonPrimaryClass}
                    >
                        Cetak PDF
                    </a>
                }
            >
                <div className="mb-4 flex flex-wrap gap-3">
                    <select
                        value={filters.user_id}
                        onChange={(e) => visit({ user_id: Number(e.target.value) })}
                        className={`${riltInputClass} max-w-xs`}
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
                        className={`${riltInputClass} max-w-[180px]`}
                    />
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">Tanggal</th>
                                <th className="p-2">Shift</th>
                                <th className="p-2">Absen Masuk</th>
                                <th className="p-2">Telat (dtk)</th>
                                <th className="p-2">Absen Pulang</th>
                                <th className="p-2">Pulang Cepat (dtk)</th>
                                <th className="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.data.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="p-6 text-center text-slate-500">
                                        Tidak ada data absensi.
                                    </td>
                                </tr>
                            ) : (
                                rows.data.map((row) => (
                                    <tr key={row.id} className="border-b">
                                        <td className="p-2 font-mono text-xs">{row.tanggal}</td>
                                        <td className="p-2">
                                            <div>{row.nama_shift}</div>
                                            <div className="text-xs text-slate-500">
                                                {row.jam_masuk} - {row.jam_pulang}
                                            </div>
                                        </td>
                                        <td className="p-2 font-mono text-xs">{row.absensi_masuk || '—'}</td>
                                        <td className="p-2 text-xs">{row.telat ?? '—'}</td>
                                        <td className="p-2 font-mono text-xs">{row.absensi_pulang || '—'}</td>
                                        <td className="p-2 text-xs">{row.pulang_cepat ?? '—'}</td>
                                        <td className="p-2 text-xs">{row.status_absen || 'Terjadwal'}</td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {rows.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap gap-1">
                        {rows.links.map((link, idx) => (
                            <button
                                key={idx}
                                type="button"
                                disabled={!link.url}
                                onClick={() =>
                                    link.url &&
                                    router.get(link.url, {}, { preserveState: true, preserveScroll: true })
                                }
                                className={`rounded border px-3 py-1 text-xs ${
                                    link.active
                                        ? 'border-blue-600 bg-blue-600 text-white'
                                        : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40'
                                }`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
