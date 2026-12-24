import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface CasemixRow {
    id: number;
    kodebooking: string;
    nomorantrean: string;
    tanggalperiksa: string;
    jenispasien: string;
    norm: string;
    nama: string;
    unit: string | null;
    dokter: string | null;
    sep: string | null;
    icd1: string | null;
    diagnosa_dokter: string | null;
    taskid: number;
    sync_antrian: boolean;
    asesmen_perawat: string | null;
    asesmen_dokter: string | null;
    layanans_count: number;
    is_lengkap: boolean;
    print_berkas_url: string;
    print_nota_url: string;
    print_rm_url: string;
}

interface Props {
    rows: CasemixRow[];
    summary: {
        total: number;
        jkn: number;
        has_sep: number;
        synced: number;
        asesmen_dokter: number;
        lengkap: number;
    };
    filters: { tanggalperiksa: string; search: string; status: string };
    livewireUrl: string;
}

export default function CasemixIndex({ rows, summary, filters, livewireUrl }: Props) {
    const [search, setSearch] = useState(filters.search);
    const firstRender = useRef(true);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...filters, ...next };
        router.get(
            '/casemix',
            {
                tanggalperiksa: merged.tanggalperiksa || undefined,
                search: merged.search || undefined,
                status: merged.status && merged.status !== 'semua' ? merged.status : undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(() => visit({ search }), 300);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const handleSync = (kodebooking: string) => {
        router.post(`/casemix/${encodeURIComponent(kodebooking)}/sync`, {}, { preserveScroll: true });
    };

    const statusTabs = [
        { key: 'semua', label: 'Semua', count: summary.total },
        { key: 'lengkap', label: 'Lengkap Klaim', count: summary.lengkap },
        { key: 'belum_sep', label: 'JKN Belum SEP', count: Math.max(0, summary.jkn - summary.has_sep) },
        { key: 'belum_asesmen', label: 'Belum Asesmen Dokter', count: Math.max(0, summary.total - summary.asesmen_dokter) },
        { key: 'belum_sync', label: 'Belum Sync BPJS', count: Math.max(0, summary.total - summary.synced) },
    ];

    return (
        <AppLayout
            title="Data Casemix"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis & Casemix' },
                { label: 'Data Casemix' },
            ]}
        >
            <Head title="Data Casemix" />

            <div className="space-y-4">
                <div className="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
                    {[
                        { label: 'Total Kunjungan', value: summary.total, cls: 'border-brand-soft-border bg-brand-soft text-brand-soft-text' },
                        { label: 'Pasien JKN', value: summary.jkn, cls: 'border-slate-200 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100' },
                        { label: 'Memiliki SEP', value: summary.has_sep, cls: 'border-emerald-200 bg-emerald-50 text-emerald-800' },
                        { label: 'Asesmen Dokter', value: summary.asesmen_dokter, cls: 'border-sky-200 bg-sky-50 text-sky-800' },
                        { label: 'Synced BPJS', value: summary.synced, cls: 'border-emerald-200 bg-emerald-50 text-emerald-800' },
                        { label: 'Siap / Lengkap', value: summary.lengkap, cls: 'border-brand-soft-border bg-brand-soft text-brand-soft-text' },
                    ].map((card) => (
                        <div key={card.label} className={`rounded-lg border p-3 ${card.cls}`}>
                            <div className="text-[11px] font-medium opacity-80">{card.label}</div>
                            <div className="mt-0.5 text-xl font-bold">{card.value}</div>
                        </div>
                    ))}
                </div>

                <PageCard
                    title={`Data Casemix (${rows.length})`}
                    actions={
                        <a href={livewireUrl} className={riltButtonSecondaryClass}>
                            Versi Livewire
                        </a>
                    }
                >
                    <div className="mb-3 flex flex-wrap items-center gap-2">
                        <input
                            type="date"
                            value={filters.tanggalperiksa}
                            onChange={(e) => visit({ tanggalperiksa: e.target.value })}
                            className={`${riltInputClass} max-w-[180px]`}
                        />
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari nama, No RM, atau kodebooking..."
                            className={`${riltInputClass} max-w-sm`}
                        />
                        <select
                            value={filters.status || 'semua'}
                            onChange={(e) => visit({ status: e.target.value })}
                            className={`${riltInputClass} max-w-[200px]`}
                        >
                            {statusTabs.map((t) => (
                                <option key={t.key} value={t.key}>
                                    {t.label} ({t.count})
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="mb-3 flex flex-wrap gap-1.5">
                        {statusTabs.map((t) => {
                            const active = (filters.status || 'semua') === t.key;
                            return (
                                <button
                                    key={t.key}
                                    type="button"
                                    onClick={() => visit({ status: t.key })}
                                    className={`cursor-pointer rounded-full border px-2.5 py-1 text-[11px] font-medium transition ${
                                        active
                                            ? 'border-brand bg-brand text-white'
                                            : 'border-slate-200 bg-white text-slate-600 hover:bg-brand-soft hover:text-brand-soft-text dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200'
                                    }`}
                                >
                                    {t.label}{' '}
                                    <span className={active ? 'opacity-90' : 'text-slate-400'}>
                                        ({t.count})
                                    </span>
                                </button>
                            );
                        })}
                    </div>

                    <ResponsiveTable>
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="border-b bg-slate-50 uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Antrian / Kode</th>
                                    <th className="p-2">Pasien &amp; SEP</th>
                                    <th className="p-2">Poli / Dokter</th>
                                    <th className="p-2">Diagnosa / ICD-10</th>
                                    <th className="p-2">Kelengkapan</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rows.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="p-6 text-center text-slate-500">
                                            Tidak ada data casemix.
                                        </td>
                                    </tr>
                                ) : (
                                    rows.map((row) => (
                                        <tr key={row.id} className="border-b align-top">
                                            <td className="p-2">
                                                <div className="font-mono font-semibold">{row.nomorantrean}</div>
                                                <div className="font-mono text-[11px] text-slate-500">{row.kodebooking}</div>
                                                <span className="mt-0.5 inline-block rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">
                                                    {row.jenispasien}
                                                </span>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-semibold text-slate-800 dark:text-slate-100">{row.nama}</div>
                                                <div className="font-mono text-[11px] text-slate-500">
                                                    RM: {row.norm}
                                                </div>
                                                <div className="font-mono text-[11px]">
                                                    SEP:{' '}
                                                    {row.sep ? (
                                                        <span className="font-semibold text-emerald-700">{row.sep}</span>
                                                    ) : (
                                                        <span className="text-rose-600">—</span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="p-2">
                                                <div>{row.unit || '—'}</div>
                                                <div className="text-slate-500">{row.dokter || '—'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-mono text-[11px] font-semibold text-brand-soft-text">
                                                    {row.icd1 || '—'}
                                                </div>
                                                <div className="line-clamp-2 text-[11px] text-slate-600">
                                                    {row.diagnosa_dokter || '—'}
                                                </div>
                                            </td>
                                            <td className="p-2">
                                                <div className="flex flex-wrap gap-1">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-semibold ${
                                                            row.asesmen_perawat
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-slate-100 text-slate-500'
                                                        }`}
                                                    >
                                                        Askep
                                                    </span>
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-semibold ${
                                                            row.asesmen_dokter
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-rose-100 text-rose-700'
                                                        }`}
                                                    >
                                                        Dokter
                                                    </span>
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-semibold ${
                                                            row.sync_antrian
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-amber-100 text-amber-700'
                                                        }`}
                                                    >
                                                        {row.sync_antrian ? 'Synced' : 'Belum Sync'}
                                                    </span>
                                                    <span className="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] text-slate-600">
                                                        {row.layanans_count} Layanan
                                                    </span>
                                                </div>
                                            </td>
                                            <td className="p-2 text-right">
                                                <div className="inline-flex flex-wrap justify-end gap-1">
                                                    <a
                                                        href={row.print_berkas_url}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className={riltButtonPrimaryClass}
                                                    >
                                                        Berkas
                                                    </a>
                                                    <a
                                                        href={row.print_nota_url}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        Nota
                                                    </a>
                                                    <button
                                                        type="button"
                                                        onClick={() => handleSync(row.kodebooking)}
                                                        className="cursor-pointer rounded-lg border border-emerald-200 bg-white px-2 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50"
                                                    >
                                                        Sync
                                                    </button>
                                                    <Link
                                                        href={`/rekam-medis/rajal/edit/${encodeURIComponent(row.kodebooking)}`}
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        Detail
                                                    </Link>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>
        </AppLayout>
    );
}
