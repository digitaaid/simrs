import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type Pager = { url: string | null; label: string; active: boolean };
type CheckResult = { name: string; label: string; status: string; short_summary: string | null; notification_message: string | null };
type HistoryRow = { id: number; check_label: string; check_name: string; status: string; short_summary: string | null; notification_message: string | null; ended_at: string | null };
type Props = { filters: { filterStatus: string; filterCheck: string; perPage: number }; lastRanAt: string | null; summary: { total: number; ok: number; warning: number; failed: number; skipped: number }; checkResults: CheckResult[]; checkNames: { check_name: string; check_label: string }[]; historyItems: { data: HistoryRow[]; links: Pager[]; from: number | null; to: number | null; total: number } };

const statusStyle: Record<string, string> = {
    ok: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300',
    warning: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300',
    failed: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    crashed: 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300',
    skipped: 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

function StatusBadge({ status }: { status: string }) {
    return <span className={`inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold uppercase ${statusStyle[status] ?? 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-300'}`}>{status}</span>;
}

export default function HealthCheck({ filters, lastRanAt, summary, checkResults, checkNames, historyItems }: Props) {
    const [form, setForm] = useState(filters);
    const [running, setRunning] = useState(false);
    const set = (key: keyof typeof filters, value: string | number) => setForm((current) => ({ ...current, [key]: value }));
    const apply = (event: FormEvent) => { event.preventDefault(); router.get('/rilt/health-check', form, { preserveState: true, preserveScroll: true, replace: true }); };
    const reset = () => { const empty = { filterStatus: '', filterCheck: '', perPage: 15 }; setForm(empty); router.get('/rilt/health-check', empty, { replace: true }); };
    const run = () => router.post('/rilt/health-check/run', {}, { preserveScroll: true, onStart: () => setRunning(true), onFinish: () => setRunning(false) });

    return <AppLayout title="Health Check Sistem" subtitle="Status layanan, infrastruktur, dan pemeriksaan sistem" breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Pengaturan' }, { label: 'Health Check' }]}>
        <Head title="Health Check Sistem" />
        <div className="mb-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            {[[summary.total, 'Total pemeriksaan', 'text-sky-700'], [summary.ok, 'Status sehat (OK)', 'text-emerald-700'], [summary.warning, 'Peringatan', summary.warning ? 'text-amber-600' : 'text-slate-700'], [summary.failed, 'Gagal / bermasalah', summary.failed ? 'text-rose-600' : 'text-slate-700']].map(([value, label, color]) => <div key={String(label)} className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900"><div className={`text-2xl font-bold ${color}`}>{Number(value).toLocaleString('id-ID')}</div><div className="mt-1 text-xs text-slate-500">{label}</div></div>)}
        </div>

        <PageCard title="Status Kesehatan Sistem Saat Ini" subtitle={lastRanAt ? `Pemeriksaan terakhir: ${lastRanAt}` : 'Belum ada pemeriksaan yang dijalankan'} actions={<button type="button" onClick={run} disabled={running} className={riltButtonPrimaryClass}>{running ? 'Menjalankan pemeriksaan…' : 'Jalankan Pengecekan'}</button>}>
            {checkResults.length === 0 ? <div className="rounded-lg border border-sky-200 bg-sky-50 p-4 text-xs text-sky-900 dark:border-sky-900 dark:bg-sky-950/30 dark:text-sky-200">Belum ada hasil. Tekan <strong>Jalankan Pengecekan</strong> untuk memulai pemeriksaan kesehatan sistem.</div> : <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">{checkResults.map((result) => <article key={result.name} className="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"><div className="flex items-start justify-between gap-3"><div className="min-w-0"><h3 className="text-sm font-semibold text-slate-800 dark:text-slate-100">{result.label}</h3><p className="mt-0.5 break-all text-[10px] text-slate-500">{result.name}</p></div><StatusBadge status={result.status} /></div>{result.short_summary && <p className="mt-3 rounded-md bg-slate-50 px-2 py-1 text-[11px] text-slate-700 dark:bg-slate-800 dark:text-slate-300">Ringkasan: {result.short_summary}</p>}<p className="mt-2 whitespace-pre-wrap text-xs text-slate-600 dark:text-slate-400">{result.notification_message || 'Berjalan normal tanpa kendala.'}</p></article>)}</div>}
        </PageCard>

        <PageCard title="Riwayat Pemeriksaan Kesehatan" subtitle={`${historyItems.total.toLocaleString('id-ID')} data riwayat`} className="mt-4">
            <form onSubmit={apply} className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4">
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">Komponen pemeriksaan<select className={`${riltInputClass} mt-1`} value={form.filterCheck} onChange={(e) => set('filterCheck', e.target.value)}><option value="">Semua pemeriksaan</option>{checkNames.map((check) => <option key={check.check_name} value={check.check_name}>{check.check_label} ({check.check_name})</option>)}</select></label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">Status<select className={`${riltInputClass} mt-1`} value={form.filterStatus} onChange={(e) => set('filterStatus', e.target.value)}><option value="">Semua status</option>{['ok', 'warning', 'failed', 'crashed', 'skipped'].map((status) => <option key={status} value={status}>{status.toUpperCase()}</option>)}</select></label>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">Baris per halaman<select className={`${riltInputClass} mt-1`} value={form.perPage} onChange={(e) => set('perPage', Number(e.target.value))}>{[15, 30, 50, 100].map((n) => <option key={n} value={n}>{n} baris</option>)}</select></label>
                <div className="flex items-end gap-2"><button type="submit" className={riltButtonPrimaryClass}>Terapkan filter</button><button type="button" onClick={reset} className={riltButtonSecondaryClass}>Reset</button></div>
            </form>
            <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700"><table className="w-full min-w-[760px] text-left text-xs"><thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300"><tr>{['Waktu', 'Pemeriksaan', 'Status', 'Ringkasan', 'Keterangan'].map((heading) => <th key={heading} className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">{heading}</th>)}</tr></thead><tbody>{historyItems.data.map((item) => <tr key={item.id} className="align-top hover:bg-slate-50/70 dark:hover:bg-slate-800/40"><td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.ended_at || '—'}</td><td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800"><div className="font-semibold text-slate-800 dark:text-slate-100">{item.check_label}</div><div className="text-[10px] text-slate-500">{item.check_name}</div></td><td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800"><StatusBadge status={item.status} /></td><td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{item.short_summary || '—'}</td><td className="border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-400">{item.notification_message || 'Normal'}</td></tr>)}{historyItems.data.length === 0 && <tr><td colSpan={5} className="p-8 text-center text-slate-500">Tidak ada riwayat pemeriksaan yang sesuai filter.</td></tr>}</tbody></table></div>
            <div className="mt-3 flex flex-col gap-2 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between"><span>Menampilkan {historyItems.from ?? 0}–{historyItems.to ?? 0} dari {historyItems.total.toLocaleString('id-ID')}</span><nav className="flex flex-wrap gap-1" aria-label="Pagination">{historyItems.links.map((page, index) => page.url ? <Link key={`${page.label}-${index}`} href={page.url} preserveScroll className={`rounded-md border px-2.5 py-1 ${page.active ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'}`} dangerouslySetInnerHTML={{ __html: page.label }} /> : <span key={`${page.label}-${index}`} className="rounded-md border border-slate-200 px-2.5 py-1 text-slate-400 dark:border-slate-800" dangerouslySetInnerHTML={{ __html: page.label }} />)}</nav></div>
        </PageCard>
    </AppLayout>;
}
