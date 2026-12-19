import React from 'react';
import { Link, router } from '@inertiajs/react';
import AppLayout from '@/layouts/AppLayout';
import { PageCard } from '@/components/ui/PageCard';
import { ExternalLinkIcon, SparklesIcon } from '@/components/layout/Icons';

interface RiltComingSoonProps {
    modulePath: string;
    livewireUrl: string;
}

export default function RiltComingSoon({
    modulePath,
    livewireUrl,
}: RiltComingSoonProps) {
    const handleOpenLivewire = () => {
        router.post('/ui-mode/switch', {
            mode: 'livewire',
            from: `/rilt/${modulePath}`,
        });
    };

    return (
        <AppLayout
            title="Modul dalam Migrasi RILT"
            subtitle={`Halaman /rilt/${modulePath} sedang disiapkan untuk migrasi bertahap dari Livewire ke RILT.`}
            breadcrumbs={[
                { label: 'RILT Base', href: '/rilt' },
                { label: modulePath },
            ]}
        >
            <PageCard
                title="Fitur Belum Dimigrasi ke Mode RILT"
                description="Struktur menu RILT sudah aktif, namun halaman modul ini masih berjalan di Mode Livewire (AdminLTE)."
            >
                <div className="space-y-4">
                    <div className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                        <p className="font-medium">
                            Path RILT: <code className="font-mono">/rilt/{modulePath}</code>
                        </p>
                        <p className="mt-1 text-xs opacity-90">
                            Anda dapat membuka fitur ini di Mode Livewire sekarang, atau kembali ke beranda RILT.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            onClick={handleOpenLivewire}
                            className="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-teal-700"
                        >
                            <ExternalLinkIcon className="h-4 w-4" />
                            Buka di Mode Livewire ({livewireUrl})
                        </button>

                        <Link
                            href="/rilt"
                            className="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            <SparklesIcon className="h-4 w-4" />
                            Kembali ke RILT Base
                        </Link>
                    </div>
                </div>
            </PageCard>
        </AppLayout>
    );
}
