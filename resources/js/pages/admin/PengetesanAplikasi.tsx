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

type ServerCheck = {
    name: string;
    status: CheckStatus;
    detail: string;
};

type BridgingKey = 'vclaim' | 'antrian' | 'aplicares' | 'satusehat' | 'kodemedis' | 'whatsapp';

type BridgingCheck = {
    key: BridgingKey;
    label: string;
    status: CheckStatus;
    detail: string;
    duration_ms: number | null;
};

type SidebarAuditItem = {
    label: string;
    url: string;
    can: string[];
    status: string;
    missing_permissions?: string[];
    roles?: string[];
    allowed_in_simulation?: boolean;
};

type SidebarAudit = {
    summary: {
        total_menu_items: number;
        complete_items: number;
        missing_db_count: number;
        unassigned_role_count: number;
        without_can_count: number;
        unique_sidebar_permissions: number;
        db_permissions: number;
        total_roles: number;
        total_users: number;
        users_without_role: number;
        unused_in_sidebar_count: number;
    };
    items: SidebarAuditItem[];
    missing_permissions: string[];
    unused_in_sidebar: string[];
    simulation_label: string | null;
    error?: string;
};

type Props = {
    serverChecks: ServerCheck[];
    sidebarAudit: SidebarAudit;
    simulateRole: string;
    simulateUserId: number | null;
    availableRoles: string[];
    availableUsers: { id: number; name: string; username: string; roles: string[] }[];
    lastRunAt: string;
};

const statusBadge: Record<CheckStatus, string> = {
    pass: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300',
    warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300',
    fail: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    idle: 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

const INITIAL_BRIDGING: BridgingCheck[] = [
    { key: 'vclaim', label: 'BPJS VClaim (Referensi Provinsi)', status: 'idle', detail: 'Belum dites', duration_ms: null },
    { key: 'antrian', label: 'BPJS Antrian RS (Referensi Poli)', status: 'idle', detail: 'Belum dites', duration_ms: null },
    { key: 'aplicares', label: 'BPJS Aplicares (Referensi Kamar)', status: 'idle', detail: 'Belum dites', duration_ms: null },
    { key: 'satusehat', label: 'SatuSehat Kemenkes (OAuth2 Token)', status: 'idle', detail: 'Belum dites', duration_ms: null },
    { key: 'kodemedis', label: 'Kodemedis (Token Faskes)', status: 'idle', detail: 'Belum dites', duration_ms: null },
    { key: 'whatsapp', label: 'Gateway WhatsApp', status: 'idle', detail: 'Belum dites', duration_ms: null },
];

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export default function PengetesanAplikasi({
    serverChecks,
    sidebarAudit,
    simulateRole,
    simulateUserId,
    availableRoles,
    availableUsers,
    lastRunAt,
}: Props) {
    const [bridging, setBridging] = useState<BridgingCheck[]>(INITIAL_BRIDGING);
    const [pdfCheck, setPdfCheck] = useState<{ status: CheckStatus; detail: string; duration_ms: number | null }>({
        status: 'idle',
        detail: 'Belum dites',
        duration_ms: null,
    });
    const [runningKey, setRunningKey] = useState<string | null>(null);
    const [sidebarFilter, setSidebarFilter] = useState<string>('all');
    const [sidebarSearch, setSidebarSearch] = useState<string>('');
    const [ranAt, setRanAt] = useState<string>(lastRunAt);

    const summary = useMemo(() => {
        const all: { status: CheckStatus }[] = [...serverChecks, ...bridging, pdfCheck];
        return {
            pass: all.filter((i) => i.status === 'pass').length,
            warning: all.filter((i) => i.status === 'warning').length,
            fail: all.filter((i) => i.status === 'fail').length,
            idle: all.filter((i) => i.status === 'idle').length,
        };
    }, [serverChecks, bridging, pdfCheck]);

    const filteredSidebarItems = useMemo(() => {
        const q = sidebarSearch.trim().toLowerCase();
        return (sidebarAudit.items ?? []).filter((item) => {
            if (sidebarFilter !== 'all' && item.status !== sidebarFilter) return false;
            if (q !== '') {
                const haystack = `${item.label} ${item.url} ${(item.can ?? []).join(' ')}`.toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            return true;
        });
    }, [sidebarAudit.items, sidebarFilter, sidebarSearch]);

    const runBridging = async (target: BridgingKey | 'all') => {
        setRunningKey(`bridging:${target}`);
        try {
            const res = await fetch('/rilt/pengetesan-aplikasi/test-bridging', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ target }),
            });
            const data = await res.json();
            if (data.results) {
                setBridging((cur) =>
                    cur.map((item) =>
                        data.results[item.key]
                            ? {
                                  ...item,
                                  status: data.results[item.key].status,
                                  detail: data.results[item.key].detail,
                                  duration_ms: data.results[item.key].duration_ms,
                              }
                            : item,
                    ),
                );
            }
            if (data.ran_at) setRanAt(data.ran_at);
        } finally {
            setRunningKey(null);
        }
    };

    const runPdf = async () => {
        setRunningKey('pdf');
        try {
            const res = await fetch('/rilt/pengetesan-aplikasi/test-pdf', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({}),
            });
            const data = await res.json();
            setPdfCheck({
                status: data.status ?? 'fail',
                detail: data.detail ?? 'Selesai.',
                duration_ms: data.duration_ms ?? null,
            });
        } finally {
            setRunningKey(null);
        }
    };

    const runAll = async () => {
        router.reload({ only: ['serverChecks', 'sidebarAudit', 'lastRunAt'] });
        await runBridging('all');
        await runPdf();
    };

    const updateSimulation = (nextRole: string, nextUserId: string) => {
        router.get(
            '/rilt/pengetesan-aplikasi',
            {
                simulate_role: nextRole || undefined,
                simulate_user_id: nextUserId || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const syncPermissions = () => {
        router.post('/rilt/pengetesan-aplikasi/sync-permissions', {}, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Pengetesan Aplikasi"
            subtitle="Diagnostik server, uji bridging eksternal, render PDF, dan audit permission sidebar"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pengaturan' },
                { label: 'Pengetesan Aplikasi' },
            ]}
        >
            <Head title="Pengetesan Aplikasi" />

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
                    <div className="text-2xl font-bold text-slate-600 dark:text-slate-300">{summary.idle}</div>
                    <div className="mt-1 text-xs text-slate-500">Belum Dites (IDLE)</div>
                </div>
            </div>

            <PageCard
                title="Diagnostik Server & Environment"
                subtitle={`Pemeriksaan terakhir: ${ranAt}`}
                actions={
                    <button
                        type="button"
                        disabled={runningKey !== null}
                        onClick={runAll}
                        className={riltButtonPrimaryClass}
                    >
                        {runningKey ? 'Menjalankan…' : 'Jalankan Semua Tes'}
                    </button>
                }
            >
                <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    {serverChecks.map((check) => (
                        <div
                            key={check.name}
                            className="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"
                        >
                            <div className="flex items-start justify-between gap-2">
                                <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">{check.name}</h3>
                                <span
                                    className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusBadge[check.status]}`}
                                >
                                    {check.status}
                                </span>
                            </div>
                            <p className="mt-2 text-xs text-slate-600 dark:text-slate-400">{check.detail}</p>
                        </div>
                    ))}
                </div>
            </PageCard>

            <PageCard
                title="Uji Koneksi Bridging Eksternal & Cetak PDF"
                subtitle="Tes koneksi langsung ke BPJS, SatuSehat, Kodemedis, WhatsApp, dan DomPDF"
                className="mt-4"
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            disabled={runningKey !== null}
                            onClick={() => runBridging('all')}
                            className={riltButtonPrimaryClass}
                        >
                            {runningKey === 'bridging:all' ? 'Menguji…' : 'Tes Semua Bridging'}
                        </button>
                        <button
                            type="button"
                            disabled={runningKey !== null}
                            onClick={runPdf}
                            className={riltButtonSecondaryClass}
                        >
                            {runningKey === 'pdf' ? 'Merender…' : 'Tes Render PDF'}
                        </button>
                    </div>
                }
            >
                <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    {bridging.map((item) => (
                        <div
                            key={item.key}
                            className="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"
                        >
                            <div>
                                <div className="flex items-start justify-between gap-2">
                                    <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        {item.label}
                                    </h3>
                                    <span
                                        className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusBadge[item.status]}`}
                                    >
                                        {item.status}
                                    </span>
                                </div>
                                <p className="mt-2 text-xs text-slate-600 dark:text-slate-400">{item.detail}</p>
                            </div>
                            <div className="mt-3 flex items-center justify-between border-t border-slate-100 pt-2 dark:border-slate-800">
                                <span className="text-[11px] text-slate-400">
                                    {item.duration_ms !== null ? `${item.duration_ms} ms` : '—'}
                                </span>
                                <button
                                    type="button"
                                    disabled={runningKey !== null}
                                    onClick={() => runBridging(item.key)}
                                    className="text-xs font-semibold text-teal-700 hover:underline disabled:opacity-50 dark:text-teal-400"
                                >
                                    {runningKey === `bridging:${item.key}` ? 'Menguji…' : 'Jalankan Tes'}
                                </button>
                            </div>
                        </div>
                    ))}

                    <div className="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        <div>
                            <div className="flex items-start justify-between gap-2">
                                <h3 className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                    Uji Render Cetak PDF (DomPDF)
                                </h3>
                                <span
                                    className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusBadge[pdfCheck.status]}`}
                                >
                                    {pdfCheck.status}
                                </span>
                            </div>
                            <p className="mt-2 text-xs text-slate-600 dark:text-slate-400">{pdfCheck.detail}</p>
                        </div>
                        <div className="mt-3 flex items-center justify-between border-t border-slate-100 pt-2 dark:border-slate-800">
                            <span className="text-[11px] text-slate-400">
                                {pdfCheck.duration_ms !== null ? `${pdfCheck.duration_ms} ms` : '—'}
                            </span>
                            <button
                                type="button"
                                disabled={runningKey !== null}
                                onClick={runPdf}
                                className="text-xs font-semibold text-teal-700 hover:underline disabled:opacity-50 dark:text-teal-400"
                            >
                                {runningKey === 'pdf' ? 'Merender…' : 'Jalankan Tes'}
                            </button>
                        </div>
                    </div>
                </div>
            </PageCard>

            <PageCard
                title="Audit Permission Menu Sidebar"
                subtitle={`${sidebarAudit.summary.complete_items}/${sidebarAudit.summary.total_menu_items} item lengkap · ${sidebarAudit.summary.missing_db_count} permission belum ada di DB`}
                className="mt-4"
                actions={
                    sidebarAudit.summary.missing_db_count > 0 ? (
                        <button type="button" onClick={syncPermissions} className={riltButtonPrimaryClass}>
                            Sinkronkan {sidebarAudit.summary.missing_db_count} Permission ke DB
                        </button>
                    ) : null
                }
            >
                <div className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Cari Menu / Permission
                        <input
                            className={`${riltInputClass} mt-1`}
                            value={sidebarSearch}
                            placeholder="Nama menu, URL, atau permission..."
                            onChange={(e) => setSidebarSearch(e.target.value)}
                        />
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Filter Status Audit
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={sidebarFilter}
                            onChange={(e) => setSidebarFilter(e.target.value)}
                        >
                            <option value="all">Semua status</option>
                            <option value="ok">Lengkap (OK)</option>
                            <option value="missing_db">Belum ada di DB</option>
                            <option value="unassigned">Belum punya Role</option>
                            <option value="no_can">Tanpa can</option>
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Simulasi Role
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={simulateRole}
                            onChange={(e) => updateSimulation(e.target.value, '')}
                        >
                            <option value="">— Tanpa simulasi role —</option>
                            {availableRoles.map((r) => (
                                <option key={r} value={r}>
                                    {r}
                                </option>
                            ))}
                        </select>
                    </label>
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Simulasi User
                        <select
                            className={`${riltInputClass} mt-1`}
                            value={simulateUserId ?? ''}
                            onChange={(e) => updateSimulation('', e.target.value)}
                        >
                            <option value="">— Tanpa simulasi user —</option>
                            {availableUsers.map((u) => (
                                <option key={u.id} value={u.id}>
                                    {u.name} ({u.username})
                                </option>
                            ))}
                        </select>
                    </label>
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Menu</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">URL</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Permission (can)</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {filteredSidebarItems.slice(0, 120).map((item, idx) => (
                                <tr key={`${item.url}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-medium text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                        {item.label}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono text-[11px] text-slate-500 dark:border-slate-800">
                                        {item.url || '—'}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {(item.can ?? []).length > 0 ? (
                                            <div className="flex flex-wrap gap-1">
                                                {item.can.map((p) => (
                                                    <code
                                                        key={p}
                                                        className="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] dark:bg-slate-800"
                                                    >
                                                        {p}
                                                    </code>
                                                ))}
                                            </div>
                                        ) : (
                                            <span className="text-slate-400">Publik / Login</span>
                                        )}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        <span className="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {item.status}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                            {filteredSidebarItems.length === 0 && (
                                <tr>
                                    <td colSpan={4} className="p-8 text-center text-slate-500">
                                        Tidak ada item sidebar yang sesuai filter.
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
