import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import { Combobox } from '@/components/ui/Combobox';
import { DateInput } from '@/components/ui/DateInput';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type LogRow = {
    id: number;
    created_at: string | null;
    created_human: string | null;
    causer: string;
    log_name: string;
    event: string | null;
    description: string;
    changed: string[];
    ip_address: string | null;
    browser: string | null;
    platform: string | null;
};
type Pager = { url: string | null; label: string; active: boolean };
type Props = {
    logs: { data: LogRow[]; links: Pager[]; from: number | null; to: number | null; total: number; current_page: number; last_page: number };
    activityList: string[];
    userList: { id: number; name: string; username: string }[];
    filters: { search: string; user: string; activity: string; status: string; mulai: string; akhir: string; per_page: number };
};

export default function LogAktifitasIndex({ logs, activityList, userList, filters }: Props) {
    const [form, setForm] = useState(filters);
    const [exportOpen, setExportOpen] = useState(false);
    const [exportFormat, setExportFormat] = useState<'xlsx' | 'csv'>('xlsx');
    const [exportMulai, setExportMulai] = useState(filters.mulai);
    const [exportAkhir, setExportAkhir] = useState(filters.akhir);
    const set = (key: keyof typeof filters, value: string | number) => setForm((current) => ({ ...current, [key]: value }));
    const userOptions = useMemo(
        () => [
            { value: '0', label: 'Sistem / Anonim' },
            ...userList.map((user) => ({ value: String(user.id), label: `${user.name} (${user.username})` })),
        ],
        [userList],
    );
    const activityOptions = useMemo(
        () => [
            { value: 'AUTH', label: 'Autentikasi' },
            { value: 'DB', label: 'Database' },
            { value: 'MJKN', label: 'MJKN' },
            ...activityList
                .filter((item) => !['AUTH', 'DB', 'MJKN'].includes(item))
                .map((item) => ({ value: item, label: item })),
        ],
        [activityList],
    );
    const statusOptions = useMemo(
        () => [
            { value: 'berhasil', label: 'Berhasil' },
            { value: 'gagal', label: 'Gagal' },
        ],
        [],
    );
    const submit = (event: FormEvent) => {
        event.preventDefault();
        router.get('/log-aktifitas', form, { preserveState: true, preserveScroll: true, replace: true });
    };
    const reset = () => {
        const empty = { search: '', user: '', activity: '', status: '', mulai: '', akhir: '', per_page: 20 };
        setForm(empty);
        router.get('/log-aktifitas', empty, { replace: true });
    };
    const formatIsoDate = (date: Date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    };
    const openExportModal = () => {
        setExportMulai(form.mulai);
        setExportAkhir(form.akhir);
        setExportOpen(true);
    };
    const setExportPreset = (days: number | null) => {
        if (days === null) {
            setExportMulai('');
            setExportAkhir('');
            return;
        }
        const end = new Date();
        const start = new Date();
        start.setDate(end.getDate() - days);
        setExportMulai(formatIsoDate(start));
        setExportAkhir(formatIsoDate(end));
    };
    const exportDateInvalid = Boolean(exportMulai && exportAkhir && exportMulai > exportAkhir);
    const hasExtraFilters = Boolean(form.search || form.user || form.activity || form.status);
    const buildExportUrl = () => {
        const params = new URLSearchParams();
        params.set('format', exportFormat);
        if (form.search) params.set('search', form.search);
        if (form.user) params.set('user', form.user);
        if (form.activity) params.set('activity', form.activity);
        if (form.status) params.set('status', form.status);
        if (exportMulai) params.set('mulai', exportMulai);
        if (exportAkhir) params.set('akhir', exportAkhir);

        return `/log-aktifitas/export?${params.toString()}`;
    };
    const handleExportDownload = () => {
        if (exportDateInvalid) {
            return;
        }
        window.location.href = buildExportUrl();
        setExportOpen(false);
    };

    return <AppLayout title="Log Aktifitas" subtitle="Riwayat aktivitas pengguna dan sistem" breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Pengaturan' }, { label: 'Log Aktifitas' }]}>
        <Head title="Log Aktifitas" />
        <PageCard
            title="Log Aktifitas"
            subtitle="Filter berdasarkan pengguna, kategori, status, atau rentang tanggal"
            badge={<span className="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">{logs.total.toLocaleString('id-ID')} catatan</span>}
            actions={
                <button type="button" onClick={openExportModal} className={riltButtonPrimaryClass}>
                    Ekspor
                </button>
            }
        >
            <form onSubmit={submit} className="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4">
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">Cari<input className={`${riltInputClass} mt-1`} value={form.search} placeholder="Deskripsi, pengguna, IP..." onChange={(e) => set('search', e.target.value)} /></label>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200"><label htmlFor="log-user">Pengguna</label><Combobox id="log-user" className="mt-1 font-normal" value={form.user} options={userOptions} onChange={(value) => set('user', value)} placeholder="Semua pengguna" searchPlaceholder="Cari nama atau username..." emptyText="Pengguna tidak ditemukan." /></div>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200"><label htmlFor="log-activity">Kategori</label><Combobox id="log-activity" className="mt-1 font-normal" value={form.activity} options={activityOptions} onChange={(value) => set('activity', value)} placeholder="Semua kategori" searchPlaceholder="Cari kategori..." emptyText="Kategori tidak ditemukan." /></div>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200"><label htmlFor="log-status">Status</label><Combobox id="log-status" className="mt-1 font-normal" value={form.status} options={statusOptions} onChange={(value) => set('status', value)} placeholder="Semua status" searchPlaceholder="Cari status..." emptyText="Status tidak ditemukan." /></div>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200"><label htmlFor="log-mulai">Tanggal mulai</label><DateInput id="log-mulai" className="mt-1 font-normal" value={form.mulai} max={form.akhir || undefined} onChange={(value) => set('mulai', value)} placeholder="Pilih tanggal mulai" /></div>
                <div className="text-xs font-semibold text-slate-700 dark:text-slate-200"><label htmlFor="log-akhir">Tanggal akhir</label><DateInput id="log-akhir" className="mt-1 font-normal" value={form.akhir} min={form.mulai || undefined} onChange={(value) => set('akhir', value)} placeholder="Pilih tanggal akhir" /></div>
                <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">Baris per halaman<select className={`${riltInputClass} mt-1`} value={form.per_page} onChange={(e) => set('per_page', Number(e.target.value))}>{[10, 20, 50, 100].map((count) => <option key={count} value={count}>{count}</option>)}</select></label>
                <div className="flex items-end gap-2"><button type="submit" className={riltButtonSecondaryClass}>Terapkan Filter</button><button type="button" onClick={reset} className={riltButtonSecondaryClass}>Reset</button></div>
            </form>
            <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                <table className="w-full min-w-[900px] text-left text-xs">
                    <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300"><tr>{['Waktu', 'Pengguna', 'Kategori / Event', 'Deskripsi', 'Perubahan', 'IP / Perangkat'].map((heading) => <th key={heading} className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">{heading}</th>)}</tr></thead>
                    <tbody>{logs.data.map((log) => <tr key={log.id} className="align-top hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800"><div className="font-medium text-slate-800 dark:text-slate-100">{log.created_at ?? '—'}</div><div className="text-[10px] text-slate-500">{log.created_human}</div></td>
                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.causer}</td>
                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800"><span className="rounded bg-sky-100 px-2 py-0.5 font-semibold text-sky-800 dark:bg-sky-950 dark:text-sky-200">{log.log_name}</span>{log.event && <div className="mt-1 text-slate-500">{log.event}</div>}</td>
                        <td className="max-w-lg border-b border-slate-100 px-3 py-2 text-slate-700 dark:border-slate-800 dark:text-slate-300">{log.description}</td>
                        <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.changed.length ? <div className="flex max-w-56 flex-wrap gap-1">{log.changed.map((field) => <code key={field} className="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] dark:bg-slate-800">{field}</code>)}</div> : <span className="text-slate-400">—</span>}</td>
                        <td className="border-b border-slate-100 px-3 py-2 text-slate-600 dark:border-slate-800 dark:text-slate-400"><div>{log.ip_address ?? '—'}</div><div>{[log.browser, log.platform].filter(Boolean).join(' · ') || '—'}</div></td>
                    </tr>)}{logs.data.length === 0 && <tr><td colSpan={6} className="p-8 text-center text-slate-500"><div className="font-medium">Tidak ada log yang cocok.</div><button type="button" onClick={reset} className="mt-2 text-teal-700 underline dark:text-teal-400">Hapus filter</button></td></tr>}</tbody>
                </table>
            </div>
            <div className="mt-3 flex flex-col gap-2 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <span>Menampilkan {logs.from ?? 0}–{logs.to ?? 0} dari {logs.total.toLocaleString('id-ID')}</span>
                <nav className="flex flex-wrap gap-1" aria-label="Pagination">{logs.links.map((page, index) => page.url ? <Link key={`${page.label}-${index}`} href={page.url} preserveScroll className={`rounded-md border px-2.5 py-1 ${page.active ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200'}`} dangerouslySetInnerHTML={{ __html: page.label }} /> : <span key={`${page.label}-${index}`} className="rounded-md border border-slate-200 px-2.5 py-1 text-slate-400 dark:border-slate-800" dangerouslySetInnerHTML={{ __html: page.label }} />)}</nav>
            </div>
        </PageCard>
        <Modal
            open={exportOpen}
            onClose={() => setExportOpen(false)}
            title="Ekspor Log Aktifitas"
            subtitle="Pilih rentang tanggal dan format file yang akan diunduh"
            size="md"
            footer={
                <div className="flex justify-end gap-2">
                    <button type="button" onClick={() => setExportOpen(false)} className={riltButtonSecondaryClass}>
                        Batal
                    </button>
                    <button
                        type="button"
                        onClick={handleExportDownload}
                        disabled={exportDateInvalid}
                        className={`${riltButtonPrimaryClass} disabled:cursor-not-allowed disabled:opacity-50`}
                    >
                        Unduh {exportFormat === 'xlsx' ? 'Excel' : 'CSV'}
                    </button>
                </div>
            }
        >
            <div className="space-y-4">
                <div>
                    <div className="mb-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200">Pilihan Cepat</div>
                    <div className="flex flex-wrap gap-1.5">
                        <button type="button" onClick={() => setExportPreset(0)} className={riltButtonSecondaryClass}>Hari Ini</button>
                        <button type="button" onClick={() => setExportPreset(6)} className={riltButtonSecondaryClass}>7 Hari Terakhir</button>
                        <button type="button" onClick={() => setExportPreset(29)} className={riltButtonSecondaryClass}>30 Hari Terakhir</button>
                        <button type="button" onClick={() => setExportPreset(null)} className={riltButtonSecondaryClass}>Semua Waktu</button>
                    </div>
                </div>

                <div className="grid gap-3 sm:grid-cols-2">
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="export-mulai">Tanggal Awal</label>
                        <DateInput
                            id="export-mulai"
                            className="mt-1 font-normal"
                            value={exportMulai}
                            max={exportAkhir || undefined}
                            onChange={setExportMulai}
                            placeholder="Pilih tanggal awal"
                        />
                    </div>
                    <div className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        <label htmlFor="export-akhir">Tanggal Akhir</label>
                        <DateInput
                            id="export-akhir"
                            className="mt-1 font-normal"
                            value={exportAkhir}
                            min={exportMulai || undefined}
                            onChange={setExportAkhir}
                            placeholder="Pilih tanggal akhir"
                        />
                    </div>
                </div>

                {exportDateInvalid && (
                    <div className="rounded-md border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                        Tanggal akhir harus sama atau setelah tanggal awal.
                    </div>
                )}

                <div>
                    <div className="mb-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200">Format File</div>
                    <div className="grid grid-cols-2 gap-2">
                        <label className={`flex cursor-pointer items-center gap-2 rounded-lg border px-3 py-2 text-xs font-medium ${exportFormat === 'xlsx' ? 'border-teal-600 bg-teal-50 text-teal-800 dark:border-teal-500 dark:bg-teal-950/40 dark:text-teal-200' : 'border-slate-200 text-slate-700 dark:border-slate-700 dark:text-slate-300'}`}>
                            <input
                                type="radio"
                                name="export-format"
                                value="xlsx"
                                checked={exportFormat === 'xlsx'}
                                onChange={() => setExportFormat('xlsx')}
                            />
                            Excel (.xlsx)
                        </label>
                        <label className={`flex cursor-pointer items-center gap-2 rounded-lg border px-3 py-2 text-xs font-medium ${exportFormat === 'csv' ? 'border-teal-600 bg-teal-50 text-teal-800 dark:border-teal-500 dark:bg-teal-950/40 dark:text-teal-200' : 'border-slate-200 text-slate-700 dark:border-slate-700 dark:text-slate-300'}`}>
                            <input
                                type="radio"
                                name="export-format"
                                value="csv"
                                checked={exportFormat === 'csv'}
                                onChange={() => setExportFormat('csv')}
                            />
                            CSV (.csv)
                        </label>
                    </div>
                </div>

                {hasExtraFilters && (
                    <div className="rounded-md border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
                        Filter aktif (pencarian, pengguna, kategori, atau status) akan ikut diterapkan pada hasil ekspor.
                    </div>
                )}
            </div>
        </Modal>
    </AppLayout>;
}
