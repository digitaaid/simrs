import { Link } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface WelcomeRiltProps {
    appName?: string;
    laravelVersion: string;
    phpVersion: string;
    auth?: {
        user: {
            id: number;
            name: string;
        } | null;
    };
}

export default function WelcomeRilt({
    appName = 'SIMRS',
    laravelVersion,
    phpVersion,
    auth,
}: WelcomeRiltProps) {
    const [count, setCount] = useState(0);

    const handleTestInteraction = () => {
        const next = count + 1;
        setCount(next);
        showRiltToast('success', `Interaksi React berhasil (${next}x)`);
    };

    return (
        <AppLayout
            title="RILT Base Layout"
            subtitle={`Template AdminLTE untuk React + Inertia.js + Laravel + Tailwind CSS (${appName})`}
            breadcrumbs={[{ label: 'Dashboard', href: '/home' }, { label: 'RILT Base' }]}
        >
            <div className="space-y-4">
                {/* Summary Boxes (AdminLTE small-box style) */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {[
                        {
                            title: 'React',
                            value: 'v19',
                            desc: 'TypeScript (.tsx)',
                            accent: 'border-l-teal-500',
                        },
                        {
                            title: 'Inertia.js',
                            value: 'v3',
                            desc: 'Root: inertia.blade.php',
                            accent: 'border-l-sky-500',
                        },
                        {
                            title: 'Laravel',
                            value: `v${laravelVersion}`,
                            desc: `PHP ${phpVersion}`,
                            accent: 'border-l-emerald-500',
                        },
                        {
                            title: 'Tailwind CSS',
                            value: 'v4',
                            desc: 'Entry: rilt.css',
                            accent: 'border-l-amber-500',
                        },
                    ].map((item) => (
                        <div
                            key={item.title}
                            className={`rounded-xl border border-slate-200 border-l-4 ${item.accent} bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900`}
                        >
                            <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                                {item.title}
                            </div>
                            <div className="mt-1 text-xl font-bold text-slate-900 dark:text-white">
                                {item.value}
                            </div>
                            <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                                {item.desc}
                            </div>
                        </div>
                    ))}
                </div>

                {/* Main Card (AdminLTE card style) */}
                <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50/70 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/50">
                        <h2 className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            Status Integrasi RILT &amp; AdminLTE Layout
                        </h2>
                        <span className="inline-flex items-center rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-medium text-teal-700 ring-1 ring-inset ring-teal-600/20 dark:bg-teal-950/60 dark:text-teal-300">
                            Siap Digunakan
                        </span>
                    </div>

                    <div className="p-4 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        <p>
                            Layout aplikasi <strong className="text-slate-900 dark:text-white">AppLayout</strong> kini
                            sudah mengadopsi pola AdminLTE (sidebar gelap collapsible/mini, pencarian menu dengan
                            navigasi keyboard, navbar atas dengan mode gelap &amp; fullscreen, header konten,
                            flash alert, toast notifikasi, dan footer) berdampingan dengan halaman Livewire
                            &amp; AdminLTE yang sudah ada.
                        </p>

                        <div className="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                            <div>
                                {auth?.user ? (
                                    <span>
                                        Login sebagai{' '}
                                        <strong className="text-slate-900 dark:text-white">
                                            {auth.user.name}
                                        </strong>
                                    </span>
                                ) : (
                                    <span>Status sesi: Guest (publik)</span>
                                )}
                            </div>

                            <div className="flex flex-wrap items-center gap-2">
                                <Link
                                    href="/rilt/check"
                                    prefetch
                                    className="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-teal-600 bg-white px-3.5 py-2 text-xs font-semibold text-teal-700 shadow-xs transition hover:bg-teal-50 dark:border-teal-500 dark:bg-slate-900 dark:text-teal-300 dark:hover:bg-slate-800 sm:min-h-9 sm:py-1.5"
                                >
                                    Buka Halaman Cek Fitur RILT
                                </Link>

                                <button
                                    type="button"
                                    onClick={handleTestInteraction}
                                    className="inline-flex min-h-10 cursor-pointer items-center justify-center gap-2 rounded-lg bg-teal-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-teal-500 active:bg-teal-700 sm:min-h-9 sm:py-1.5"
                                >
                                    <span>Uji Interaksi &amp; Toast</span>
                                    <span className="rounded bg-teal-700/80 px-1.5 py-0.5 font-mono text-[11px]">
                                        {count}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
