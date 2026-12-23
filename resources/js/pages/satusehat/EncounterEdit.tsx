import { Head, Link, router } from '@inertiajs/react';
import { PageCard } from '@/components/ui/PageCard';
import { riltButtonPrimaryClass, riltButtonSecondaryClass } from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type LogRow = {
    id: number;
    resource_type?: string;
    status?: string;
    created_at?: string;
    message?: string | null;
    error_message?: string | null;
};

type KunjunganDetail = {
    kode: string;
    norm: string;
    nama: string;
    tgl_masuk: string;
    idencounter: string;
    pasien?: { idpatient?: string | null; nik?: string | null };
    units?: { nama?: string | null; idorganization?: string | null; idlocation?: string | null };
    dokters?: { nama?: string | null; idpractitioner?: string | null };
    asesmenrajal?: { icd1?: string | null };
    satusehat_logs?: LogRow[];
};

type Props = {
    idencounter: string;
    kunjungan: KunjunganDetail | null;
};

export default function EncounterEdit({ idencounter, kunjungan }: Props) {
    return (
        <AppLayout
            title={`Detail Encounter ${idencounter}`}
            subtitle="Informasi kunjungan dan riwayat sinkronisasi resource Satu Sehat"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Satu Sehat' },
                { label: 'Encounter', href: '/rilt/satusehat/encounter' },
                { label: idencounter },
            ]}
        >
            <Head title={`Encounter ${idencounter}`} />

            <PageCard
                title={`Encounter ID: ${idencounter}`}
                subtitle={kunjungan ? `Kunjungan ${kunjungan.kode} · ${kunjungan.nama}` : 'Data kunjungan tidak ditemukan'}
                actions={
                    <div className="flex gap-2">
                        <Link href="/rilt/satusehat/encounter" className={riltButtonSecondaryClass}>
                            Kembali
                        </Link>
                        {kunjungan && (
                            <button
                                type="button"
                                onClick={() => router.post('/rilt/satusehat/condition/create', { kode: kunjungan.kode }, { preserveScroll: true })}
                                className={riltButtonPrimaryClass}
                            >
                                Kirim Condition
                            </button>
                        )}
                    </div>
                }
            >
                {kunjungan ? (
                    <div className="space-y-4">
                        <div className="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs dark:border-slate-700 dark:bg-slate-800/40 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <div className="text-slate-500">Pasien / No RM</div>
                                <div className="font-semibold">
                                    {kunjungan.nama} ({kunjungan.norm})
                                </div>
                            </div>
                            <div>
                                <div className="text-slate-500">Patient IHS</div>
                                <div className="font-mono font-semibold text-teal-700 dark:text-teal-400">
                                    {kunjungan.pasien?.idpatient || '—'}
                                </div>
                            </div>
                            <div>
                                <div className="text-slate-500">Poliklinik / Dokter</div>
                                <div className="font-semibold">
                                    {kunjungan.units?.nama ?? '-'} / {kunjungan.dokters?.nama ?? '-'}
                                </div>
                            </div>
                            <div>
                                <div className="text-slate-500">Diagnosa ICD-10 (Asesmen)</div>
                                <div className="font-semibold">{kunjungan.asesmenrajal?.icd1 || 'Belum diisi'}</div>
                            </div>
                        </div>

                        <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                            <table className="w-full min-w-[540px] text-left text-xs">
                                <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <tr>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Resource</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Status</th>
                                        <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Pesan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {(kunjungan.satusehat_logs ?? []).map((log) => (
                                        <tr key={log.id}>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.created_at ?? '-'}</td>
                                            <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                                {log.resource_type ?? '-'}
                                            </td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.status ?? '-'}</td>
                                            <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{log.error_message || log.message || '-'}</td>
                                        </tr>
                                    ))}
                                    {(kunjungan.satusehat_logs ?? []).length === 0 && (
                                        <tr>
                                            <td colSpan={4} className="p-6 text-center text-slate-500">
                                                Belum ada log sinkronisasi Satu Sehat untuk kunjungan ini.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                ) : (
                    <div className="p-6 text-center text-xs text-slate-500">
                        Data kunjungan dengan Encounter ID tersebut tidak ditemukan di database SIMRS.
                    </div>
                )}
            </PageCard>
        </AppLayout>
    );
}
