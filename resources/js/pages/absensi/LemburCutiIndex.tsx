import { Head, Link } from '@inertiajs/react';
import { Badge, PageCard } from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    mode: 'lembur' | 'cuti' | 'lembur-cuti-pegawai';
    title: string;
    subtitle: string;
    stats: {
        lokasiCount: number;
        shiftBulanIni: number;
    };
}

export default function LemburCutiIndex({ title, subtitle, stats }: Props) {
    return (
        <AppLayout
            title={title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: title },
            ]}
        >
            <Head title={title} />

            <div className="space-y-4">
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div className="rounded-xl border border-slate-200 bg-surface p-4 dark:border-slate-800">
                        <div className="text-xs text-slate-500">Titik Lokasi Absensi Terdaftar</div>
                        <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-slate-100">
                            {stats.lokasiCount}
                        </div>
                    </div>
                    <div className="rounded-xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/60 dark:bg-sky-950/30">
                        <div className="text-xs text-sky-700 dark:text-sky-300">Jadwal Shift Bulan Ini</div>
                        <div className="mt-1 text-2xl font-bold text-sky-900 dark:text-sky-100">
                            {stats.shiftBulanIni.toLocaleString('id-ID')}
                        </div>
                    </div>
                </div>

                <PageCard
                    title={title}
                    subtitle={subtitle}
                    badge={<Badge variant="warning">Dalam Pengembangan</Badge>}
                >
                    <div className="space-y-4 text-xs">
                        <div className="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-100">
                            <p className="font-semibold">Modul database lembur &amp; cuti belum tersedia</p>
                            <p className="mt-1 leading-relaxed text-amber-800/90 dark:text-amber-200/90">
                                Pada versi Livewire maupun skema database saat ini belum terdapat tabel khusus
                                untuk pengajuan lembur dan cuti pegawai. Anda tetap dapat mengelola absensi harian,
                                jadwal shift, dan laporan melalui menu cepat di bawah ini.
                            </p>
                        </div>

                        <div className="flex flex-wrap gap-2">
                            <Link
                                href="/rilt/absensi-proses"
                                className="inline-flex min-h-8 items-center rounded-lg bg-brand px-3 py-1.5 font-medium text-white hover:bg-brand-hover"
                            >
                                Proses Absensi
                            </Link>
                            <Link
                                href="/rilt/shift-pegawai"
                                className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 bg-surface px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Absensi Pegawai
                            </Link>
                            <Link
                                href="/rilt/laporan-absensi"
                                className="inline-flex min-h-8 items-center rounded-lg border border-slate-300 bg-surface px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                            >
                                Laporan Absensi
                            </Link>
                        </div>
                    </div>
                </PageCard>
            </div>
        </AppLayout>
    );
}
