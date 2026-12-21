import { Head, Link } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    userName: string;
    stats: {
        antrian_hari_ini: number;
        kunjungan_hari_ini: number;
        ranap_aktif: number;
        total_pasien: number;
    };
}

export default function HomeIndex({ userName, stats }: Props) {
    const shortcuts = [
        { label: 'Pendaftaran Rajal', href: '/rilt/rajal/pendaftaran' },
        { label: 'Pendaftaran IGD', href: '/rilt/igd/pendaftaran' },
        { label: 'Pendaftaran Ranap', href: '/rilt/ranap/pendaftaran' },
        { label: 'Pelayanan Kasir', href: '/rilt/pelayanan-kasir' },
        { label: 'Penerimaan Resep', href: '/rilt/farmasi/penerimaan-resep' },
        { label: 'Data Pasien', href: '/rilt/pasien' },
        { label: 'Dashboard Rajal', href: '/rilt/dashboard' },
        { label: 'Proses Absensi', href: '/rilt/absensi-proses' },
    ];

    return (
        <AppLayout title="Dashboard Utama" breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Dashboard Utama' }]}>
            <Head title="Dashboard Utama" />
            <div className="space-y-4">
                <PageCard title={`Selamat Datang, ${userName}`}>
                    <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                        <div className="rounded border p-4">
                            <div className="text-xs text-slate-500">Antrian Hari Ini</div>
                            <div className="text-2xl font-bold text-blue-600">{stats.antrian_hari_ini}</div>
                        </div>
                        <div className="rounded border p-4">
                            <div className="text-xs text-slate-500">Kunjungan Hari Ini</div>
                            <div className="text-2xl font-bold text-emerald-600">{stats.kunjungan_hari_ini}</div>
                        </div>
                        <div className="rounded border p-4">
                            <div className="text-xs text-slate-500">Rawat Inap Aktif</div>
                            <div className="text-2xl font-bold text-amber-600">{stats.ranap_aktif}</div>
                        </div>
                        <div className="rounded border p-4">
                            <div className="text-xs text-slate-500">Total Pasien Terdaftar</div>
                            <div className="text-2xl font-bold">{stats.total_pasien.toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                </PageCard>

                <PageCard title="Akses Cepat Modul RILT">
                    <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                        {shortcuts.map((s) => (
                            <Link
                                key={s.href}
                                href={s.href}
                                className="rounded border bg-slate-50 p-3 text-center text-sm font-medium text-slate-700 hover:border-blue-400 hover:bg-blue-50 dark:bg-slate-800 dark:text-slate-200"
                            >
                                {s.label}
                            </Link>
                        ))}
                    </div>
                </PageCard>
            </div>
        </AppLayout>
    );
}
