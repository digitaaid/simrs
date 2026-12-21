import { Head, Link } from '@inertiajs/react';
import React from 'react';
import { riltButtonPrimaryClass, riltButtonSecondaryClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

export default function BankDarahIndex() {
    return (
        <AppLayout
            title="Bank Darah"
            subtitle="Modul Pelayanan Bank Darah (UTD / Crossmatch & Transfusi)"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Penunjang' },
                { label: 'Bank Darah' },
            ]}
        >
            <Head title="Bank Darah" />

            <PageCard title="Pelayanan Bank Darah">
                <div className="space-y-4">
                    <div className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200">
                        <p className="font-semibold">Modul Bank Darah Siap Dikembangkan</p>
                        <p className="mt-1 opacity-90">
                            Halaman RILT untuk Bank Darah sudah aktif. Saat ini tabel transaksi khusus Bank Darah
                            (stok kantong darah, uji silang serasi / crossmatch, dan transfusi) belum didefinisikan di
                            skema database. Untuk pencatatan hasil penunjang sementara, Anda dapat menggunakan modul
                            Penunjang Lainnya atau Upload Berkas Pasien.
                        </p>
                    </div>

                    <div className="flex flex-wrap gap-2">
                        <Link href="/rilt/penunjang-lainnya" className={riltButtonPrimaryClass}>
                            Buka Penunjang Lainnya
                        </Link>
                        <Link href="/rilt/upload-berkas" className={riltButtonSecondaryClass}>
                            Upload Berkas Pasien
                        </Link>
                        <Link href="/rilt/laboratorium" className={riltButtonSecondaryClass}>
                            Laboratorium
                        </Link>
                    </div>
                </div>
            </PageCard>
        </AppLayout>
    );
}
