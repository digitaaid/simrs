import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';

interface SurkonInfo {
    type: 'dibuat' | 'tidak_kontrol' | 'belum';
    label: string;
    detail: string | null;
}

interface KeperawatanRajalProsesProps {
    antrian: {
        id: number;
        kodebooking: string;
        nomorantrean: string | null;
        angkaantrean: number | null;
        tanggalperiksa: string | null;
        tanggalperiksa_formatted: string | null;
        jadwal_id: number | null;
        namapoli: string | null;
        namadokter: string | null;
        jenispasien: string | null;
        method: string | null;
        taskid: number;
        bisa_proses: boolean;
        norm: string | null;
        nama: string | null;
        nik: string | null;
        nomorkartu: string | null;
        nohp: string | null;
        pic_perawat: string | null;
    };
    pasien: {
        norm: string;
        nama: string;
        nik: string | null;
        nomorkartu: string | null;
        nohp: string | null;
        tgl_lahir: string | null;
        umur: number | null;
        tempat_lahir: string | null;
        gender: string | null;
        gender_label: string;
        hakkelas: string | null;
        jenispeserta: string | null;
        alamat: string | null;
        alamat_lengkap: string | null;
    } | null;
    kunjungan: {
        id: number;
        kode: string;
        counter: number | null;
        status: string;
        tgl_masuk: string | null;
        unit_nama: string | null;
        dokter_nama: string | null;
        jaminan_nama: string | null;
        cara_masuk: string | null;
        diagnosa_awal: string | null;
    } | null;
    asesmen: {
        ada: boolean;
        sudah: boolean;
        pic_perawat: string | null;
        waktu: string | null;
        keluhan_utama: string | null;
        riwayat_alergi: string | null;
        sistole: string | number | null;
        distole: string | number | null;
        denyut_jantung: string | number | null;
        pernapasan: string | number | null;
        suhu: string | number | null;
        spo2: string | number | null;
        berat_badan: string | number | null;
        tinggi_badan: string | number | null;
        tingkat_kesadaran: string | null;
        skala_nyeri: string | number | null;
        resiko_jatuh: string | null;
        diagnosa_keperawatan: string | null;
    };
    berkasBpjs: {
        sep: string | null;
        surkon: SurkonInfo | null;
        surkon_dibuat: boolean;
        surkon_tidak_kontrol: boolean;
    };
    riwayatKunjungans: {
        id: number;
        kode: string;
        counter: number | null;
        tgl_masuk: string | null;
        unit_nama: string | null;
        dokter_nama: string | null;
        jaminan_nama: string | null;
        sep: string | null;
        diagnosa_awal: string | null;
        is_current: boolean;
    }[];
    summary: {
        kunjungan_count: number;
        layanan_count: number;
        bmhp_count: number;
    };
    bmhp: {
        id: number;
        nama: string;
        jumlah: number;
        harga: number;
        subtotal: number;
    }[];
    links: {
        livewire: string;
        print_asesmen: string;
    };
}

const rp = (n: number) => `Rp ${Math.round(n).toLocaleString('id-ID')}`;

export default function KeperawatanRajalProses({
    antrian,
    pasien,
    kunjungan,
    asesmen,
    berkasBpjs,
    riwayatKunjungans,
    summary,
    bmhp,
    links,
}: KeperawatanRajalProsesProps) {
    const [submitting, setSubmitting] = useState(false);

    const handleSelesai = () => {
        setSubmitting(true);
        router.post(
            `/rilt/rajal/keperawatan/proses/${antrian.kodebooking}/selesai`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
            },
        );
    };

    return (
        <AppLayout
            title={`Keperawatan Rajal - ${antrian.kodebooking}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Keperawatan Rajal', href: '/rilt/rajal/keperawatan' },
                { label: antrian.kodebooking },
            ]}
        >
            <Head title={`Keperawatan Rajal - ${antrian.kodebooking}`} />

            <div className="space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <Link
                        href="/rilt/rajal/keperawatan"
                        className={riltButtonSecondaryClass}
                    >
                        Kembali ke Antrian
                    </Link>

                    <div className="flex flex-wrap items-center gap-2">
                        <a
                            href={links.print_asesmen}
                            target="_blank"
                            rel="noreferrer"
                            className={riltButtonSecondaryClass}
                        >
                            Cetak Asesmen
                        </a>
                        <a
                            href={links.livewire}
                            className={riltButtonSecondaryClass}
                        >
                            Buka Mode Livewire
                        </a>
                        <button
                            type="button"
                            disabled={submitting || !antrian.bisa_proses}
                            onClick={handleSelesai}
                            className={riltButtonPrimaryClass}
                        >
                            {submitting ? 'Memproses...' : 'Selesai Perawat'}
                        </button>
                    </div>
                </div>

                <div className="grid gap-4 lg:grid-cols-2">
                    <PageCard title="Informasi Pasien & Antrian">
                        <dl className="grid grid-cols-1 gap-x-4 gap-y-2 text-xs sm:grid-cols-2">
                            <div>
                                <dt className="text-slate-500">Kode Booking / Antrian</dt>
                                <dd className="font-mono font-semibold">
                                    {antrian.kodebooking} ({antrian.nomorantrean || '-'})
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Tanggal Periksa</dt>
                                <dd>{antrian.tanggalperiksa_formatted || antrian.tanggalperiksa || '-'}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Nama Pasien</dt>
                                <dd className="font-semibold">{pasien?.nama || antrian.nama || '-'}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">No. RM / NIK</dt>
                                <dd className="font-mono">
                                    {pasien?.norm || antrian.norm || '-'} / {pasien?.nik || antrian.nik || '-'}
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Jenis Kelamin / Umur</dt>
                                <dd>
                                    {pasien?.gender_label || '-'}
                                    {pasien?.umur !== null && pasien?.umur !== undefined
                                        ? ` (${pasien.umur} th)`
                                        : ''}
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Poli / Dokter</dt>
                                <dd>
                                    {antrian.namapoli || '-'} — {antrian.namadokter || '-'}
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Jaminan / SEP</dt>
                                <dd>
                                    {kunjungan?.jaminan_nama || antrian.jenispasien || '-'}
                                    {berkasBpjs.sep ? ` (${berkasBpjs.sep})` : ''}
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Surat Kontrol</dt>
                                <dd>
                                    {berkasBpjs.surkon
                                        ? `${berkasBpjs.surkon.label}${berkasBpjs.surkon.detail ? ` — ${berkasBpjs.surkon.detail}` : ''}`
                                        : '-'}
                                </dd>
                            </div>
                            <div className="sm:col-span-2">
                                <dt className="text-slate-500">Alamat</dt>
                                <dd>{pasien?.alamat_lengkap || pasien?.alamat || '-'}</dd>
                            </div>
                        </dl>
                    </PageCard>

                    <PageCard
                        title={`Asesmen Keperawatan (${asesmen.sudah ? 'Sudah' : asesmen.ada ? 'Draft' : 'Belum Diisi'})`}
                    >
                        <dl className="grid grid-cols-2 gap-x-4 gap-y-2 text-xs sm:grid-cols-3">
                            <div>
                                <dt className="text-slate-500">Tekanan Darah</dt>
                                <dd className="font-mono font-medium">
                                    {asesmen.sistole || '-'}/{asesmen.distole || '-'} mmHg
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Nadi</dt>
                                <dd className="font-mono font-medium">
                                    {asesmen.denyut_jantung || '-'} x/mnt
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Pernapasan</dt>
                                <dd className="font-mono font-medium">
                                    {asesmen.pernapasan || '-'} x/mnt
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Suhu</dt>
                                <dd className="font-mono font-medium">{asesmen.suhu || '-'} °C</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">SpO2</dt>
                                <dd className="font-mono font-medium">{asesmen.spo2 || '-'} %</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">BB / TB</dt>
                                <dd className="font-mono font-medium">
                                    {asesmen.berat_badan || '-'} kg / {asesmen.tinggi_badan || '-'} cm
                                </dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Kesadaran</dt>
                                <dd>{asesmen.tingkat_kesadaran || '-'}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Skala Nyeri</dt>
                                <dd>{asesmen.skala_nyeri ?? '-'}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500">Risiko Jatuh</dt>
                                <dd>{asesmen.resiko_jatuh || '-'}</dd>
                            </div>
                            <div className="col-span-2 sm:col-span-3">
                                <dt className="text-slate-500">Keluhan Utama</dt>
                                <dd>{asesmen.keluhan_utama || '-'}</dd>
                            </div>
                            <div className="col-span-2 sm:col-span-3">
                                <dt className="text-slate-500">Riwayat Alergi</dt>
                                <dd>{asesmen.riwayat_alergi || '-'}</dd>
                            </div>
                            <div className="col-span-2 sm:col-span-3">
                                <dt className="text-slate-500">Diagnosa Keperawatan</dt>
                                <dd>{asesmen.diagnosa_keperawatan || '-'}</dd>
                            </div>
                            <div className="col-span-2 sm:col-span-3 text-slate-500">
                                PIC Perawat: {asesmen.pic_perawat || antrian.pic_perawat || '-'} | Waktu:{' '}
                                {asesmen.waktu || '-'}
                            </div>
                        </dl>
                    </PageCard>
                </div>

                <PageCard title={`Pemakaian BMHP (${summary.bmhp_count})`}>
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Nama BMHP</th>
                                    <th className="p-2 text-right">Jumlah</th>
                                    <th className="p-2 text-right">Harga</th>
                                    <th className="p-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                {bmhp.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="p-3 text-center text-xs text-slate-500">
                                            Belum ada pemakaian BMHP.
                                        </td>
                                    </tr>
                                ) : (
                                    bmhp.map((item) => (
                                        <tr key={item.id} className="border-b text-xs">
                                            <td className="p-2 font-medium">{item.nama}</td>
                                            <td className="p-2 text-right font-mono">{item.jumlah}</td>
                                            <td className="p-2 text-right font-mono">{rp(item.harga)}</td>
                                            <td className="p-2 text-right font-mono">{rp(item.subtotal)}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>

                <PageCard title={`Riwayat Kunjungan (${summary.kunjungan_count})`}>
                    <ResponsiveTable>
                        <table className="w-full text-left text-sm">
                            <thead>
                                <tr className="border-b bg-slate-50 text-xs uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                    <th className="p-2">Kode / Tanggal</th>
                                    <th className="p-2">Unit / Dokter</th>
                                    <th className="p-2">Jaminan / SEP</th>
                                    <th className="p-2">Diagnosa Awal</th>
                                </tr>
                            </thead>
                            <tbody>
                                {riwayatKunjungans.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="p-3 text-center text-xs text-slate-500">
                                            Belum ada riwayat kunjungan.
                                        </td>
                                    </tr>
                                ) : (
                                    riwayatKunjungans.map((rk) => (
                                        <tr
                                            key={rk.id}
                                            className={`border-b text-xs ${
                                                rk.is_current ? 'bg-sky-50/60 dark:bg-sky-950/30' : ''
                                            }`}
                                        >
                                            <td className="p-2">
                                                <div className="font-mono font-medium">
                                                    {rk.kode} (#{rk.counter ?? 1})
                                                </div>
                                                <div className="text-slate-500">{rk.tgl_masuk || '-'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div>{rk.unit_nama || '-'}</div>
                                                <div className="text-slate-500">{rk.dokter_nama || '-'}</div>
                                            </td>
                                            <td className="p-2">
                                                <div>{rk.jaminan_nama || '-'}</div>
                                                <div className="font-mono text-slate-500">{rk.sep || '-'}</div>
                                            </td>
                                            <td className="p-2">{rk.diagnosa_awal || '-'}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                </PageCard>
            </div>
        </AppLayout>
    );
}
