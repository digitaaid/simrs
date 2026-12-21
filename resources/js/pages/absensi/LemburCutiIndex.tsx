import { Head, Link } from '@inertiajs/react';
import React from 'react';
import { riltButtonPrimaryClass, riltButtonSecondaryClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    mode: string;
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
            subtitle={subtitle}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: title },
            ]}
        >
            <Head title={title} />

            <div className="space-y-4">
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div className="rounded-xl border border-slate-200 border-l-4 border-l-teal-500 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500 dark:text-slate-400">Lokasi Absensi Terdaftar</div>
                        <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{stats.lokasiCount}</div>
                    </div>
                    <div className="rounded-xl border border-slate-200 border-l-4 border-l-sky-500 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                        <div className="text-xs text-slate-500 dark:text-slate-400">Jadwal Shift Bulan Ini</div>
                        <div className="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
                            {stats.shiftBulanIni}
                        </div>
                    </div>
                </div>

                <PageCard title={title}>
                    <div className="space-y-4">
                        <div className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                            <p className="font-semibold">Halaman RILT {title} Aktif</p>
                            <p className="mt-1 opacity-90">
                                Skema tabel khusus pengajuan lembur &amp; cuti belum didefinisikan di database. Untuk
                                pengelolaan jadwal shift dan rekap kehadiran pegawai saat ini, gunakan menu Absensi
                                Pegawai atau Laporan Absensi.
                            </p>
                        </div>

                        <div className="flex flex-wrap gap-2">
                            <Link href="/rilt/absensi-proses" className={riltButtonPrimaryClass}>
                                Proses Absensi
                            </Link>
                            <Link href="/rilt/shift-pegawai" className={riltButtonSecondaryClass}>
                                Absensi Pegawai
                            </Link>
                            <Link href="/rilt/laporan-absensi" className={riltButtonSecondaryClass}>
                                Laporan Absensi
                            </Link>
                        </div>
                    </div>
                </PageCard>
            </div>
        </AppLayout>
    );
}
