import { Head, router } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type CheckStatus = 'pass' | 'warning' | 'fail' | 'idle';

type CheckItem = {
    name: string;
    status: CheckStatus;
    detail: string;
};

type KunjunganStat = {
    tgl_masuk: string;
    unit: string;
    namaunit: string;
    total: number;
    aktif: number;
};

type TableInfo = {
    name: string;
    engine: string;
    rows: number;
    size_kb: number;
    status: 'populated' | 'empty';
};

type Props = {
    databaseChecks: CheckItem[];
    masterChecks: CheckItem[];
    clinicalChecks: CheckItem[];
    kunjunganByDateUnit: KunjunganStat[];
    databaseTables: TableInfo[];
    databaseSummary: {
        database: string;
        total_tables: number;
        populated_tables: number;
        empty_tables: number;
        total_size_mb: string;
    };
    lastRunAt: string;
};

const statusBadge: Record<CheckStatus, string> = {
    pass: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300',
    warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300',
    fail: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    idle: 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PengetesanDatabase({
    databaseChecks,
    masterChecks,
    clinicalChecks,
    kunjunganByDateUnit,
    databaseTables,
    databaseSummary,
    lastRunAt,
}: Props) {
    const [sandbox, setSandbox] = useState<{ status: CheckStatus; detail: string; duration_ms: number | null }>({
        status: 'idle',
        detail: 'Belum dites',
        duration_ms: null,
    });
    const [testingRollback, setTestingRollback] = useState(false);
    const [tableSearch, setTableSearch] = useState('');
    const [tableFilter, setTableFilter] = useState<'all' | 'populated' | 'empty'>('all');

    const summary = useMemo(() => {
        const all: { status: CheckStatus }[] = [...databaseChecks, ...masterChecks, ...clinicalChecks, sandbox];
        return {
            pass: all.filter((i) => i.status === 'pass').length,
            warning: all.filter((i) => i.status === 'warning').length,
            fail: all.filter((i) => i.status === 'fail').length,
            idle: all.filter((i) => i.status === 'idle').length,
        };
    }, [databaseChecks, masterChecks, clinicalChecks, sandbox]);

    const filteredTables = useMemo(() => {
        const q = tableSearch.trim().toLowerCase();
        return databaseTables.filter((tbl) => {
            if (tableFilter !== 'all' && tbl.status !== tableFilter) return false;
            if (q !== '' && !tbl.name.toLowerCase().includes(q)) return false;
            return true;
        });
    }, [databaseTables, tableFilter, tableSearch]);

    const runRollbackTest = async () => {
        setTestingRollback(true);
        try {
            const res = await fetch('/rilt/pengetesan-database/test-rollback', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const data = await res.json();
            setSandbox({
                status: data.status ?? 'fail',
                detail: data.detail ?? 'Selesai.',
                duration_ms: data.duration_ms ?? null,
            });
        } finally {
            setTestingRollback(false);
        }
    };

    const renderCards = (items: CheckItem[]) => (
        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {items.map((item) => (
                <div
                    key={item.name}
                    className="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div className="flex items-start justify-between gap-2">
                        <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">{item.name}</h3>
                        <span
                            className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusBadge[item.status]}`}
                        >
                            {item.status}
                        </span>
                    </div>
                    <p className="mt-2 text-xs text-slate-600 dark:text-slate-400">{item.detail}</p>
                </div>
            ))}
        </div>
    );

    return (
        <AppLayout
            title="Pengetesan Database"
            subtitle="Audit integritas data master, transaksi klinis, kapasitas tabel, dan simulasi rollback"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pengaturan' },
                { label: 'Pengetesan Database' },
            ]}
        >
            <Head title="Pengetesan Database" />

            <div className="mb-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-emerald-700 dark:text-emerald-400">{summary.pass}</div>
                    <div className="mt-1 text-xs text-slate-500">Lolos (PASS)</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-amber-600 dark:text-amber-400">{summary.warning}</div>
                    <div className="mt-1 text-xs text-slate-500">Peringatan (WARNING)</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-rose-600 dark:text-rose-400">{summary.fail}</div>
                    <div className="mt-1 text-xs text-slate-500">Gagal (FAIL)</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-sky-700 dark:text-sky-400">
                        {databaseSummary.total_tables}
                    </div>
                    <div className="mt-1 text-xs text-slate-500">
                        Tabel ({databaseSummary.total_size_mb} MB)
                    </div>
                </div>
            </div>

            <PageCard
                title="Koneksi Database & Simulasi Rollback"
                subtitle={`Database: ${databaseSummary.database} · Diperiksa: ${lastRunAt}`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => router.reload()}
                            className={riltButtonSecondaryClass}
                        >
                            Muat Ulang Audit
                        </button>
                        <button
                            type="button"
                            disabled={testingRollback}
                            onClick={runRollbackTest}
                            className={riltButtonPrimaryClass}
                        >
                            {testingRollback ? 'Menjalankan Simulasi…' : 'Uji Simulasi Rollback'}
                        </button>
                    </div>
                }
            >
                {renderCards(databaseChecks)}
                <div className="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                Simulasi Alur Transaksi (DB Rollback Aman)
                            </h3>
                            <p className="mt-1 text-xs text-slate-600 dark:text-slate-400">{sandbox.detail}</p>
                        </div>
                        <div className="flex items-center gap-2">
                            {sandbox.duration_ms !== null && (
                                <span className="text-[11px] text-slate-500">{sandbox.duration_ms} ms</span>
                            )}
                            <span
                                className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusBadge[sandbox.status]}`}
                            >
                                {sandbox.status}
                            </span>
                        </div>
                    </div>
                </div>
            </PageCard>

            <PageCard title="Audit Data Master" subtitle="Kesiapan referensi, SDM, tarif, obat, dan kamar" className="mt-4">
                {renderCards(masterChecks)}
            </PageCard>

            <PageCard title="Audit Data Klinis & Transaksi" subtitle="Integritas antrian, kunjungan, dan resep obat" className="mt-4">
                {renderCards(clinicalChecks)}
            </PageCard>

            <PageCard
                title="Ringkasan Kunjungan per Tanggal & Unit"
                subtitle="25 kelompok terbaru berdasarkan tanggal masuk dan unit"
                className="mt-4"
            >
                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[540px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Tanggal</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Unit</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Unit</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Total</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            {kunjunganByDateUnit.map((row, idx) => (
                                <tr key={`${row.tgl_masuk}-${row.unit}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{row.tgl_masuk}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-[11px] dark:border-slate-800">
                                        {row.unit}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{row.namaunit}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-semibold dark:border-slate-800">
                                        {row.total.toLocaleString('id-ID')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {row.aktif.toLocaleString('id-ID')}
                                    </td>
                                </tr>
                            ))}
                            {kunjunganByDateUnit.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-6 text-center text-slate-500">
                                        Belum ada data kunjungan.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            <PageCard
                title="Daftar Seluruh Tabel Database"
                subtitle={`${databaseSummary.populated_tables} terisi · ${databaseSummary.empty_tables} kosong`}
                className="mt-4"
            >
                <div className="mb-3 flex flex-wrap gap-3">
                    <input
                        className={`${riltInputClass} max-w-xs`}
                        value={tableSearch}
                        placeholder="Cari nama tabel..."
                        onChange={(e) => setTableSearch(e.target.value)}
                    />
                    <select
                        className={`${riltInputClass} max-w-48`}
                        value={tableFilter}
                        onChange={(e) => setTableFilter(e.target.value as 'all' | 'populated' | 'empty')}
                    >
                        <option value="all">Semua tabel ({databaseTables.length})</option>
                        <option value="populated">Terisi ({databaseSummary.populated_tables})</option>
                        <option value="empty">Kosong ({databaseSummary.empty_tables})</option>
                    </select>
                </div>

                <div className="max-h-96 overflow-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[540px] text-left text-xs">
                        <thead className="sticky top-0 bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Tabel</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Engine</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Perkiraan Baris</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Ukuran (KB)</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filteredTables.map((tbl) => (
                                <tr key={tbl.name} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-1.5 font-mono text-[11px] dark:border-slate-800">
                                        {tbl.name}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-1.5 dark:border-slate-800">{tbl.engine}</td>
                                    <td className="border-b border-slate-100 px-3 py-1.5 text-right dark:border-slate-800">
                                        {tbl.rows.toLocaleString('id-ID')}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-1.5 text-right dark:border-slate-800">
                                        {tbl.size_kb.toLocaleString('id-ID')}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </PageCard>
        </AppLayout>
    );
}
