import { Deferred, Link, router, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface RiltFeatureCheckProps {
    environment: {
        phpVersion: string;
        laravelVersion: string;
        appEnv: string;
        dbConnected: boolean;
        dbDriver: string;
        cacheWorking: boolean;
        cacheDriver: string;
    };
    pingTimestamp: string;
    deferredStats?: {
        loadedAt: string;
        timezone: string;
        memoryMb: number;
    };
}

export default function RiltFeatureCheck({
    environment,
    pingTimestamp,
    deferredStats,
}: RiltFeatureCheckProps) {
    const [reloadingPing, setReloadingPing] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        nama: '',
        catatan: '',
    });

    const handlePartialReload = () => {
        setReloadingPing(true);
        router.reload({
            only: ['pingTimestamp'],
            onSuccess: () => {
                showRiltToast('info', 'Partial reload berhasil memperbarui timestamp.');
            },
            onFinish: () => {
                setReloadingPing(false);
            },
        });
    };

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post('/rilt/check', {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', 'Form Inertia & validasi Laravel berhasil!');
                reset();
            },
            onError: () => {
                showRiltToast('error', 'Validasi gagal. Periksa input form.');
            },
        });
    };

    const checks = [
        {
            label: 'PHP Runtime',
            value: `v${environment.phpVersion}`,
            ok: true,
            note: `ENV: ${environment.appEnv}`,
        },
        {
            label: 'Laravel Framework',
            value: `v${environment.laravelVersion}`,
            ok: true,
            note: 'Routing & Controller aktif',
        },
        {
            label: `Database (${environment.dbDriver})`,
            value: environment.dbConnected ? 'Terhubung' : 'Gagal',
            ok: environment.dbConnected,
            note: environment.dbConnected ? 'PDO aktif' : 'Periksa koneksi DB',
        },
        {
            label: `Cache (${environment.cacheDriver})`,
            value: environment.cacheWorking ? 'Aktif' : 'Gagal',
            ok: environment.cacheWorking,
            note: environment.cacheWorking ? 'Read/Write OK' : 'Periksa driver cache',
        },
    ];

    return (
        <AppLayout
            title="Cek Fitur Laravel RILT"
            subtitle="Verifikasi React 19 + Inertia.js v3 + Laravel 13 + Tailwind CSS v4"
            breadcrumbs={[
                { label: 'Dashboard', href: '/home' },
                { label: 'RILT Base', href: '/rilt' },
                { label: 'Cek Fitur RILT' },
            ]}
        >
            <div className="space-y-4">
                {/* Baris Status Stack */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {checks.map((item) => (
                        <div
                            key={item.label}
                            className={`rounded-xl border border-slate-200 border-l-4 ${
                                item.ok ? 'border-l-emerald-500' : 'border-l-rose-500'
                            } bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900`}
                        >
                            <div className="flex items-center justify-between gap-2">
                                <span className="text-xs font-medium text-slate-500 dark:text-slate-400">
                                    {item.label}
                                </span>
                                <span
                                    className={`inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                                        item.ok
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                            : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                    }`}
                                >
                                    {item.ok ? 'OK' : 'Error'}
                                </span>
                            </div>
                            <div className="mt-1 text-lg font-bold text-slate-900 dark:text-white">
                                {item.value}
                            </div>
                            <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                {item.note}
                            </div>
                        </div>
                    ))}
                </div>

                {/* Panel Uji Fitur Inertia v3: Partial Reload & Deferred Props */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    {/* Partial Reload & Navigation */}
                    <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 pb-3 dark:border-slate-800">
                            <h2 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                1. Partial Reload &amp; Navigasi SPA
                            </h2>
                            <span className="rounded-full bg-sky-50 px-2 py-0.5 text-[11px] font-medium text-sky-700 dark:bg-sky-950/60 dark:text-sky-300">
                                router.reload
                            </span>
                        </div>
                        <div className="mt-3 space-y-3 text-xs text-slate-600 dark:text-slate-300">
                            <p>
                                Timestamp server saat ini:{' '}
                                <code className="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-900 dark:bg-slate-800 dark:text-slate-100">
                                    {pingTimestamp}
                                </code>
                            </p>
                            <div className="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    onClick={handlePartialReload}
                                    disabled={reloadingPing}
                                    className="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-sky-500 disabled:opacity-60"
                                >
                                    {reloadingPing ? 'Memuat...' : 'Uji Partial Reload'}
                                </button>
                                <Link
                                    href="/rilt"
                                    prefetch
                                    className="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    Kembali ke RILT Base (&lt;Link prefetch&gt;)
                                </Link>
                            </div>
                        </div>
                    </div>

                    {/* Deferred Props */}
                    <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="flex items-center justify-between border-b border-slate-200 pb-3 dark:border-slate-800">
                            <h2 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                2. Inertia v3 Deferred Props
                            </h2>
                            <span className="rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-medium text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                                Inertia::defer
                            </span>
                        </div>
                        <div className="mt-3 text-xs text-slate-600 dark:text-slate-300">
                            <Deferred
                                data="deferredStats"
                                fallback={
                                    <div className="animate-pulse space-y-2">
                                        <div className="h-3 w-3/4 rounded bg-slate-200 dark:bg-slate-700" />
                                        <div className="h-3 w-1/2 rounded bg-slate-200 dark:bg-slate-700" />
                                    </div>
                                }
                            >
                                {deferredStats ? (
                                    <ul className="space-y-1.5">
                                        <li>
                                            Dimuat async pada:{' '}
                                            <strong className="font-mono text-slate-900 dark:text-white">
                                                {deferredStats.loadedAt}
                                            </strong>
                                        </li>
                                        <li>
                                            Timezone:{' '}
                                            <strong className="font-mono text-slate-900 dark:text-white">
                                                {deferredStats.timezone}
                                            </strong>
                                        </li>
                                        <li>
                                            Memory Usage:{' '}
                                            <strong className="font-mono text-slate-900 dark:text-white">
                                                {deferredStats.memoryMb} MB
                                            </strong>
                                        </li>
                                    </ul>
                                ) : null}
                            </Deferred>
                        </div>
                    </div>
                </div>

                {/* Panel Uji Form + Validasi Laravel + Flash */}
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="flex items-center justify-between border-b border-slate-200 pb-3 dark:border-slate-800">
                        <h2 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            3. Uji Form Inertia (useForm), Validasi Laravel &amp; Flash Message
                        </h2>
                        <span className="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                            POST /rilt/check
                        </span>
                    </div>

                    <form onSubmit={handleSubmit} className="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label
                                htmlFor="rilt-nama"
                                className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Nama Penguji <span className="text-rose-500">*</span>
                            </label>
                            <input
                                id="rilt-nama"
                                type="text"
                                value={data.nama}
                                onChange={(e) => setData('nama', e.target.value)}
                                placeholder="Kosongkan untuk uji validasi error"
                                className={`w-full rounded-lg border px-3 py-2 text-xs outline-none transition dark:bg-slate-800 dark:text-white ${
                                    errors.nama
                                        ? 'border-rose-500 focus:ring-2 focus:ring-rose-500/20'
                                        : 'border-slate-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-slate-700'
                                }`}
                            />
                            {errors.nama && (
                                <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                    {errors.nama}
                                </p>
                            )}
                        </div>

                        <div>
                            <label
                                htmlFor="rilt-catatan"
                                className="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Catatan (Opsional)
                            </label>
                            <input
                                id="rilt-catatan"
                                type="text"
                                value={data.catatan}
                                onChange={(e) => setData('catatan', e.target.value)}
                                placeholder="Contoh: Cek RILT di produksi"
                                className="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            />
                            {errors.catatan && (
                                <p className="mt-1 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                                    {errors.catatan}
                                </p>
                            )}
                        </div>

                        <div className="flex flex-wrap items-center gap-2 md:col-span-2">
                            <button
                                type="submit"
                                disabled={processing}
                                className="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-teal-500 disabled:opacity-60"
                            >
                                {processing ? 'Mengirim...' : 'Kirim Uji Form'}
                            </button>
                            <button
                                type="button"
                                onClick={() => showRiltToast('warning', 'Contoh notifikasi toast Tailwind/React.')}
                                className="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                            >
                                Uji Toast Lokal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
