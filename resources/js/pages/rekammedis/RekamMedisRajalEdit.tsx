import { Head, Link, router, useForm } from '@inertiajs/react';
import React, { FormEvent, useEffect, useState } from 'react';
import { AsesmenRekamMedisRajalCard } from '@/components/rekammedis/AsesmenRekamMedisRajalCard';
import type {
    AntrianData,
    AsesmenData,
    AsesmenFormData,
    BerkasBpjsData,
    CpptItem,
    EncounterData,
    KunjunganData,
    LayananItem,
    PasienData,
    PenunjangItem,
    RegPatientDefaults,
    ResepInfo,
    ResepItem,
    SpriData,
    WilayahOption,
} from '@/components/rekammedis/types';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    pasiencount: number;
    antrian: AntrianData;
    pasien: PasienData | null;
    kunjungan: KunjunganData | null;
    berkasBpjs: BerkasBpjsData;
    cppts: CpptItem[];
    layanans: LayananItem[];
    penunjangs: PenunjangItem[];
    reseps: ResepItem[];
    resepInfo: ResepInfo | null;
    spri: SpriData | null;
    asesmen: AsesmenData;
    encounter: EncounterData;
    provinsis: WilayahOption[];
    regPatient: RegPatientDefaults;
    urls: {
        back: string;
        print_nota: string;
        print_asesmen_medis: string;
        print_rm: string;
        livewire: string;
    };
}

function getTaskBadge(taskid: number): { label: string; cls: string } {
    switch (taskid) {
        case 0:
            return { label: '0. Belum Checkin', cls: 'bg-slate-500 text-white' };
        case 1:
            return { label: '1. Tunggu Pendaftaran', cls: 'bg-amber-500 text-white' };
        case 2:
            return { label: '2. Proses Pendaftaran', cls: 'bg-blue-600 text-white' };
        case 3:
            return { label: '3. Tunggu Dokter', cls: 'bg-amber-500 text-white' };
        case 4:
            return { label: '4. Pelayanan Dokter', cls: 'bg-blue-600 text-white' };
        case 5:
            return { label: '5. Tunggu Farmasi', cls: 'bg-amber-500 text-white' };
        case 6:
            return { label: '6. Pelayanan Farmasi', cls: 'bg-blue-600 text-white' };
        case 7:
            return { label: '7. Selesai', cls: 'bg-emerald-600 text-white' };
        case 99:
            return { label: '99. Batal', cls: 'bg-red-600 text-white' };
        default:
            return { label: `${taskid}`, cls: 'bg-slate-400 text-white' };
    }
}

function formatRupiah(value: number): string {
    return `Rp ${Math.round(value).toLocaleString('id-ID')}`;
}

export default function RekamMedisRajalEdit({
    pasiencount,
    antrian,
    pasien,
    kunjungan,
    berkasBpjs,
    cppts,
    layanans,
    penunjangs,
    reseps,
    resepInfo,
    spri,
    asesmen,
    encounter,
    provinsis,
    regPatient,
    urls,
}: Props) {
    const taskBadge = getTaskBadge(antrian.taskid);
    const totalLayanan = layanans.reduce((acc, item) => acc + item.subtotal, 0);

    const [activeSection, setActiveSection] = useState<string>('identitas');
    const [confirmAction, setConfirmAction] = useState<'selesai' | 'batal' | 'bundle' | null>(null);
    const [actionLoading, setActionLoading] = useState(false);
    const [sendingBundle, setSendingBundle] = useState(false);
    const [bundleFeedback, setBundleFeedback] = useState<{
        type: 'success' | 'error';
        message: string;
    } | null>(null);
    const [expandedCpptId, setExpandedCpptId] = useState<number | null>(
        cppts.find((c) => c.is_current)?.id ?? cppts[0]?.id ?? null,
    );

    const form = useForm<AsesmenFormData>({
        sumber_data: asesmen.sumber_data,
        pernah_berobat: asesmen.pernah_berobat,
        keluhan_utama: asesmen.keluhan_utama,
        keluhan_utama_snomed_code: asesmen.keluhan_utama_snomed_code,
        keluhan_utama_snomed_term: asesmen.keluhan_utama_snomed_term,
        keluhan_penyerta_snomed_code: asesmen.keluhan_penyerta_snomed_code,
        keluhan_penyerta_snomed_term: asesmen.keluhan_penyerta_snomed_term,
        riwayat_perjalanan_penyakit: asesmen.riwayat_perjalanan_penyakit,
        riwayat_alergi: asesmen.riwayat_alergi,
        alergi_makanan: asesmen.alergi_makanan,
        alergi_makanan_snomed_code: asesmen.alergi_makanan_snomed_code,
        alergi_makanan_snomed_term: asesmen.alergi_makanan_snomed_term,
        alergi_makanan_reaksi: asesmen.alergi_makanan_reaksi,
        alergi_obat: asesmen.alergi_obat,
        alergi_obat_snomed_code: asesmen.alergi_obat_snomed_code,
        alergi_obat_snomed_term: asesmen.alergi_obat_snomed_term,
        alergi_obat_reaksi: asesmen.alergi_obat_reaksi,
        alergi_lingkungan: asesmen.alergi_lingkungan,
        alergi_lingkungan_snomed_code: asesmen.alergi_lingkungan_snomed_code,
        alergi_lingkungan_snomed_term: asesmen.alergi_lingkungan_snomed_term,
        alergi_lingkungan_reaksi: asesmen.alergi_lingkungan_reaksi,
        ada_riwayat_penyakit: asesmen.ada_riwayat_penyakit,
        riwayat_penyakit: asesmen.riwayat_penyakit,
        riwayat_penyakit_jenis: asesmen.riwayat_penyakit_jenis,
        riwayat_penyakit_snomed_code: asesmen.riwayat_penyakit_snomed_code,
        riwayat_penyakit_snomed_term: asesmen.riwayat_penyakit_snomed_term,
        ada_riwayat_penyakit_keluarga: asesmen.ada_riwayat_penyakit_keluarga,
        riwayat_penyakit_keluarga: asesmen.riwayat_penyakit_keluarga,
        riwayat_penyakit_keluarga_hubungan: asesmen.riwayat_penyakit_keluarga_hubungan,
        riwayat_penyakit_keluarga_snomed_code: asesmen.riwayat_penyakit_keluarga_snomed_code,
        riwayat_penyakit_keluarga_snomed_term: asesmen.riwayat_penyakit_keluarga_snomed_term,
        riwayat_pengobatan: asesmen.riwayat_pengobatan,
        ada_status_psikologis: asesmen.ada_status_psikologis,
        status_psikologi: asesmen.status_psikologi,
        status_psikologi_snomed_code: asesmen.status_psikologi_snomed_code,
        status_psikologi_snomed_term: asesmen.status_psikologi_snomed_term,
        tujuan_perawatan_status: asesmen.tujuan_perawatan_status,
        tujuan_perawatan_deskripsi: asesmen.tujuan_perawatan_deskripsi,
        sistole: asesmen.sistole,
        distole: asesmen.distole,
        denyut_jantung: asesmen.denyut_jantung,
        pernapasan: asesmen.pernapasan,
        spo2: asesmen.spo2,
        suhu: asesmen.suhu,
        berat_badan: asesmen.berat_badan,
        tinggi_badan: asesmen.tinggi_badan,
        bmi: asesmen.bmi,
        tingkat_kesadaran: asesmen.tingkat_kesadaran,
        pemeriksaan_fisik_dokter: asesmen.pemeriksaan_fisik_dokter,
        diagnosa_dokter: asesmen.diagnosa_dokter,
        icd1: asesmen.icd1,
        icd2: asesmen.icd2,
        icd9: asesmen.icd9,
        rasional_klinis: asesmen.rasional_klinis,
        prognosis: asesmen.prognosis,
        rencana_medis: asesmen.rencana_medis,
        rencana_keperawatan: asesmen.rencana_keperawatan,
        tindakan_medis: asesmen.tindakan_medis,
        instruksi_medis: asesmen.instruksi_medis,
        instruksi_keperawatan: asesmen.instruksi_keperawatan,
        ada_diet: asesmen.ada_diet,
        diet_snomed_code: asesmen.diet_snomed_code,
        diet_snomed_term: asesmen.diet_snomed_term,
        diet_instruksi: asesmen.diet_instruksi,
        ada_edukasi: asesmen.ada_edukasi,
        edukasi_snomed_code: asesmen.edukasi_snomed_code,
        edukasi_snomed_term: asesmen.edukasi_snomed_term,
        edukasi: asesmen.edukasi,
        ada_rencana_tindak_lanjut: asesmen.ada_rencana_tindak_lanjut,
        jadwal_kontrol: asesmen.jadwal_kontrol,
        uraian_tindak_lanjut: asesmen.uraian_tindak_lanjut,
        poli_tujuan_kontrol: asesmen.poli_tujuan_kontrol,
        instruksi_tindak_lanjut: asesmen.instruksi_tindak_lanjut,
        ada_rujukan_faskes: asesmen.ada_rujukan_faskes,
        rujukan_jenis_faskes: asesmen.rujukan_jenis_faskes,
        rujukan_snomed_code: asesmen.rujukan_snomed_code,
        rujukan_snomed_term: asesmen.rujukan_snomed_term,
        rujukan_uraian: asesmen.rujukan_uraian,
        rujukan_instruksi: asesmen.rujukan_instruksi,
        kondisi_saat_keluar: asesmen.kondisi_saat_keluar,
        waktu_pulang: asesmen.waktu_pulang,
        cara_pulang: asesmen.cara_pulang,
        keterangan_pulang: asesmen.keterangan_pulang,
        ss_patient_id: encounter.patient_id,
        ss_practitioner_id: encounter.practitioner_id,
        ss_location_id: encounter.location_id,
        ss_period_start: encounter.period_start,
        ss_period_end: encounter.period_end,
    });

    // Scroll spy matching Livewire onepage-nav active pill behavior
    useEffect(() => {
        const ids = [
            'identitas',
            'datapasien',
            'antrian',
            'berkasbpjs',
            'cppt',
            'layanan',
            'notaPembayaran',
            'icare',
            'pemeriksaanpenunjang',
            'pemeriksaanrekammedis',
            'spri',
            'resumerajal',
        ];
        const elements = ids
            .map((id) => document.getElementById(id))
            .filter((el): el is HTMLElement => el !== null);
        if (elements.length === 0) return;

        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible[0]?.target.id) {
                    setActiveSection(visible[0].target.id);
                }
            },
            { rootMargin: '-15% 0px -65% 0px', threshold: 0.01 },
        );

        elements.forEach((el) => observer.observe(el));
        return () => observer.disconnect();
    }, []);

    const scrollToSection = (e: React.MouseEvent<HTMLAnchorElement>, id: string) => {
        e.preventDefault();
        setActiveSection(id);
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.history.replaceState(null, '', `#${id}`);
        }
    };

    const runAction = (action: 'panggil' | 'selesai' | 'batal') => {
        setActionLoading(true);
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(antrian.kodebooking)}/action`,
            { action },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setConfirmAction(null);
                    showRiltToast('success', `Aksi ${action} berhasil dijalankan.`);
                },
                onError: () => {
                    showRiltToast('error', `Gagal menjalankan aksi ${action}.`);
                },
                onFinish: () => setActionLoading(false),
            },
        );
    };

    const handleSaveAsesmen = (e: FormEvent) => {
        e.preventDefault();
        form.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(antrian.kodebooking)}/asesmen`,
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', 'Asesmen Rekam Medis Rajal berhasil disimpan.'),
                onError: () => showRiltToast('error', 'Gagal menyimpan asesmen. Periksa kembali isian form.'),
            },
        );
    };

    const handleKirimBundle = () => {
        setSendingBundle(true);
        setBundleFeedback(null);
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(antrian.kodebooking)}/kirim-bundle-satusehat`,
            {},
            {
                preserveScroll: true,
                onSuccess: (page) => {
                    const flash = (page.props as { flash?: { success?: string; error?: string } })?.flash;
                    if (flash?.success) {
                        setBundleFeedback({ type: 'success', message: flash.success });
                        showRiltToast('success', flash.success);
                    } else if (flash?.error) {
                        setBundleFeedback({ type: 'error', message: flash.error });
                        showRiltToast('error', flash.error);
                    } else {
                        const msg = 'Permintaan kirim Bundle SatuSehat selesai diproses.';
                        setBundleFeedback({ type: 'success', message: msg });
                        showRiltToast('success', msg);
                    }
                },
                onError: (errors) => {
                    const firstErr = Object.values(errors)[0];
                    const msg =
                        typeof firstErr === 'string' && firstErr.trim()
                            ? firstErr
                            : 'Gagal mengirim Bundle SatuSehat. Periksa koneksi atau kelengkapan data.';
                    setBundleFeedback({ type: 'error', message: msg });
                    showRiltToast('error', msg);
                },
                onFinish: () => {
                    setSendingBundle(false);
                    setConfirmAction(null);
                },
            },
        );
    };

    const navItemClass = (id: string) =>
        `flex items-center justify-between gap-2 rounded px-3 py-2 text-xs font-medium transition ${
            activeSection === id
                ? 'bg-blue-600 text-white shadow-sm'
                : 'text-slate-700 hover:bg-slate-100 hover:text-blue-700'
        }`;

    return (
        <AppLayout
            title={`RM Rajal: ${antrian.nama}`}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis Rajal', href: urls.back },
                { label: antrian.kodebooking },
            ]}
        >
            <Head title={`RM Rajal: ${antrian.nama}`} />

            <div className="grid grid-cols-1 gap-4 lg:grid-cols-12">
                {/* LEFT STICKY SIDEBAR (matching Livewire col-md-3 onepage-nav) */}
                <aside className="space-y-3 lg:sticky lg:top-4 lg:col-span-3 lg:self-start">
                    {/* Label Pasien Ringkas */}
                    <div className="overflow-hidden rounded-lg border border-blue-200 bg-white shadow-sm">
                        <div className="bg-blue-600 px-3 py-2 text-white">
                            <div className="flex items-center justify-between gap-2">
                                <span className="font-mono text-xs font-semibold">
                                    RM: {antrian.norm || '-'}
                                </span>
                                <span className="rounded bg-white/20 px-1.5 py-0.5 text-[10px] font-bold">
                                    {antrian.jenispasien}
                                </span>
                            </div>
                            <div className="mt-1 truncate text-sm font-bold">{antrian.nama}</div>
                        </div>
                        <div className="space-y-1 px-3 py-2 text-xs text-slate-600">
                            <div className="flex justify-between gap-2">
                                <span>Antrean</span>
                                <span className="font-mono font-semibold text-slate-800">
                                    {antrian.nomorantrean || '-'}
                                </span>
                            </div>
                            <div className="flex justify-between gap-2">
                                <span>Tgl Periksa</span>
                                <span className="font-medium text-slate-800">
                                    {antrian.tanggalperiksa}
                                </span>
                            </div>
                            <div className="flex justify-between gap-2">
                                <span>Gender / Umur</span>
                                <span className="font-medium text-slate-800">
                                    {pasien?.gender === 'P'
                                        ? 'Perempuan'
                                        : pasien?.gender === 'L'
                                          ? 'Laki-laki'
                                          : '-'}{' '}
                                    / {pasien?.umur ?? '-'} th
                                </span>
                            </div>
                            <div className="truncate text-[11px] text-slate-500">
                                {antrian.unit || '-'} • {antrian.dokter || '-'}
                            </div>
                        </div>
                    </div>

                    {/* Kartu Navigasi */}
                    <div className="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <div className="border-b border-slate-200 bg-slate-600 px-3 py-2 text-xs font-semibold text-white">
                            Navigasi
                        </div>
                        <nav className="space-y-0.5 p-1.5">
                            <div className="flex items-center justify-between gap-2 border-b border-slate-100 px-3 py-2 text-xs font-medium text-slate-700">
                                <span>Status Antrian</span>
                                <span className={`rounded px-1.5 py-0.5 text-[10px] font-semibold ${taskBadge.cls}`}>
                                    {taskBadge.label}
                                </span>
                            </div>
                            <a
                                href="#identitas"
                                onClick={(e) => scrollToSection(e, 'identitas')}
                                className={navItemClass('identitas')}
                            >
                                <span>Identitas Pasien</span>
                            </a>
                            <a
                                href="#datapasien"
                                onClick={(e) => scrollToSection(e, 'datapasien')}
                                className={navItemClass('datapasien')}
                            >
                                <span>Data Pasien</span>
                                <span className="rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                    {pasiencount} Pasien
                                </span>
                            </a>
                            <a
                                href="#antrian"
                                onClick={(e) => scrollToSection(e, 'antrian')}
                                className={navItemClass('antrian')}
                            >
                                <span>Antrian &amp; Kunjungan</span>
                                {antrian.status && kunjungan ? (
                                    <span className="rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        Sudah Didaftarkan
                                    </span>
                                ) : antrian.status ? (
                                    <span className="rounded bg-amber-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        Belum Kunjungan
                                    </span>
                                ) : (
                                    <span className="rounded bg-red-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        Belum Didaftarkan
                                    </span>
                                )}
                            </a>
                            {antrian.jenispasien === 'JKN' && (
                                <a
                                    href="#berkasbpjs"
                                    onClick={(e) => scrollToSection(e, 'berkasbpjs')}
                                    className={navItemClass('berkasbpjs')}
                                >
                                    <span>Berkas BPJS</span>
                                    <span className="flex gap-1">
                                        <span
                                            className={`rounded px-1.5 py-0.5 text-[10px] font-semibold text-white ${
                                                berkasBpjs.sep ? 'bg-emerald-600' : 'bg-red-600'
                                            }`}
                                        >
                                            SEP
                                        </span>
                                        <span
                                            className={`rounded px-1.5 py-0.5 text-[10px] font-semibold text-white ${
                                                berkasBpjs.surkon_status === 'dibuat'
                                                    ? 'bg-emerald-600'
                                                    : berkasBpjs.surkon_status === 'tidak_kontrol'
                                                      ? 'bg-sky-600'
                                                      : 'bg-red-600'
                                            }`}
                                        >
                                            {berkasBpjs.surkon_label}
                                        </span>
                                    </span>
                                </a>
                            )}
                            {kunjungan && (
                                <>
                                    <a
                                        href="#cppt"
                                        onClick={(e) => scrollToSection(e, 'cppt')}
                                        className={navItemClass('cppt')}
                                    >
                                        <span>CPPT</span>
                                        <span className="rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                            {pasien?.kunjungans_count ?? cppts.length} Kunjungan
                                        </span>
                                    </a>
                                    <a
                                        href="#layanan"
                                        onClick={(e) => scrollToSection(e, 'layanan')}
                                        className={navItemClass('layanan')}
                                    >
                                        <span>Layanan &amp; Tindakan</span>
                                        <span className="rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                            {antrian.layanans_count} Layanan
                                        </span>
                                    </a>
                                    <a
                                        href="#notaPembayaran"
                                        onClick={(e) => scrollToSection(e, 'notaPembayaran')}
                                        className={navItemClass('notaPembayaran')}
                                    >
                                        <span>Nota Pembayaran</span>
                                    </a>
                                </>
                            )}
                            <a
                                href="#icare"
                                onClick={(e) => scrollToSection(e, 'icare')}
                                className={navItemClass('icare')}
                            >
                                <span>I-Care JKN</span>
                            </a>
                            <a
                                href="#pemeriksaanpenunjang"
                                onClick={(e) => scrollToSection(e, 'pemeriksaanpenunjang')}
                                className={navItemClass('pemeriksaanpenunjang')}
                            >
                                <span>Pemeriksaan Penunjang</span>
                                {penunjangs.length > 0 && (
                                    <span className="rounded bg-sky-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        {penunjangs.length}
                                    </span>
                                )}
                            </a>
                            <a
                                href="#pemeriksaanrekammedis"
                                onClick={(e) => scrollToSection(e, 'pemeriksaanrekammedis')}
                                className={navItemClass('pemeriksaanrekammedis')}
                            >
                                <span>Asesmen RM Rajal</span>
                                {asesmen.status_asesmen_dokter ? (
                                    <span className="max-w-[110px] truncate rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        {asesmen.pic_dokter || 'Sudah'}
                                    </span>
                                ) : asesmen.status_asesmen_perawat ? (
                                    <span className="max-w-[110px] truncate rounded bg-sky-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        {asesmen.pic_perawat || 'Perawat'}
                                    </span>
                                ) : (
                                    <span className="rounded bg-red-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        Belum Asesmen
                                    </span>
                                )}
                            </a>
                            <a
                                href="#spri"
                                onClick={(e) => scrollToSection(e, 'spri')}
                                className={navItemClass('spri')}
                            >
                                <span>Surat Pengantar Ranap</span>
                                <span
                                    className={`rounded px-1.5 py-0.5 text-[10px] font-semibold text-white ${
                                        spri ? 'bg-emerald-600' : 'bg-slate-400'
                                    }`}
                                >
                                    {spri ? 'Sudah' : 'Belum'}
                                </span>
                            </a>
                            <a
                                href="#resumerajal"
                                onClick={(e) => scrollToSection(e, 'resumerajal')}
                                className={navItemClass('resumerajal')}
                            >
                                <span>Resume Rawat Jalan</span>
                            </a>
                        </nav>

                        {/* Footer Aksi */}
                        <div className="flex flex-wrap items-center gap-1.5 border-t border-slate-200 bg-slate-50 p-2.5">
                            <Link
                                href={urls.back}
                                className="rounded bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700"
                            >
                                Kembali
                            </Link>
                            {(antrian.taskid === 1 || antrian.taskid === 2) && (
                                <button
                                    type="button"
                                    disabled={actionLoading}
                                    onClick={() => runAction('panggil')}
                                    className="rounded bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-60"
                                >
                                    Panggil Pendaftaran
                                </button>
                            )}
                            {antrian.taskid === 2 && Boolean(kunjungan?.status) && (
                                <button
                                    type="button"
                                    disabled={actionLoading}
                                    onClick={() => setConfirmAction('selesai')}
                                    className="rounded bg-emerald-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
                                >
                                    Selesai Pendaftaran
                                </button>
                            )}
                            {antrian.taskid !== 99 && (
                                <button
                                    type="button"
                                    disabled={actionLoading}
                                    onClick={() => setConfirmAction('batal')}
                                    className="rounded border border-red-300 bg-white px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50 disabled:opacity-60"
                                >
                                    Batal
                                </button>
                            )}
                            <a
                                href={urls.livewire}
                                className="rounded border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
                            >
                                Versi Livewire
                            </a>
                            {actionLoading && (
                                <span className="inline-flex items-center gap-1 text-[11px] text-blue-600">
                                    <span className="h-3 w-3 animate-spin rounded-full border-2 border-blue-600 border-t-transparent" />
                                    Loading...
                                </span>
                            )}
                        </div>
                    </div>
                </aside>

                {/* RIGHT MAIN CONTENT (matching Livewire col-md-9 onepage-content) */}
                <main className="space-y-4 lg:col-span-9">
                    <section id="identitas" className="scroll-mt-4">
                        <PageCard title="Identitas Pasien">
                            <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                                <div>
                                    <div className="text-slate-500">No RM</div>
                                    <div className="font-mono font-semibold text-slate-800">
                                        {pasien?.norm || antrian.norm || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Nama Pasien</div>
                                    <div className="font-semibold text-slate-800">
                                        {pasien?.nama || antrian.nama}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">NIK</div>
                                    <div className="font-mono text-slate-800">
                                        {pasien?.nik || antrian.nik || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">No Kartu BPJS</div>
                                    <div className="font-mono text-slate-800">
                                        {pasien?.nomorkartu || antrian.nomorkartu || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Tempat / Tanggal Lahir</div>
                                    <div className="text-slate-800">
                                        {pasien?.tempat_lahir || '-'}, {pasien?.tgl_lahir || '-'} (
                                        {pasien?.umur ?? '-'} th)
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">No HP</div>
                                    <div className="text-slate-800">
                                        {pasien?.nohp || antrian.nohp || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Hak Kelas / Jenis Peserta</div>
                                    <div className="text-slate-800">
                                        {pasien?.hakkelas || '-'} / {pasien?.jenispeserta || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">IHS Patient ID</div>
                                    <div className="font-mono text-slate-800">
                                        {form.data.ss_patient_id || (
                                            <span className="text-amber-600">Belum Sync</span>
                                        )}
                                    </div>
                                </div>
                                <div className="md:col-span-3">
                                    <div className="text-slate-500">Alamat</div>
                                    <div className="text-slate-800">{pasien?.alamat || '-'}</div>
                                </div>
                            </div>
                        </PageCard>
                    </section>

                    <section id="datapasien" className="scroll-mt-4">
                        <PageCard
                            title={`Data Pasien (${pasiencount} Pasien Terdaftar)`}
                            actions={
                                <Link
                                    href="/rilt/pasien"
                                    className="rounded border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                >
                                    Kelola Data Pasien
                                </Link>
                            }
                        >
                            <div className="text-xs text-slate-600">
                                Pasien aktif tertaut:{' '}
                                <span className="font-semibold text-slate-800">
                                    {pasien
                                        ? `${pasien.norm} - ${pasien.nama}`
                                        : 'Belum tertaut ke data master pasien'}
                                </span>
                                {pasien && (
                                    <span className="ml-2 rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-medium text-emerald-700">
                                        {pasien.kunjungans_count} total kunjungan
                                    </span>
                                )}
                            </div>
                        </PageCard>
                    </section>

                    <section id="antrian" className="scroll-mt-4">
                        <PageCard title="Antrian & Kunjungan">
                            <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                                <div>
                                    <div className="text-slate-500">Kode Booking</div>
                                    <div className="font-mono font-semibold text-slate-800">
                                        {antrian.kodebooking}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Nomor Antrean / Method</div>
                                    <div className="text-slate-800">
                                        <span className="font-mono font-semibold">
                                            {antrian.nomorantrean || '-'}
                                        </span>{' '}
                                        ({antrian.method || '-'})
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Tanggal Periksa</div>
                                    <div className="text-slate-800">{antrian.tanggalperiksa}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Kode Kunjungan / Counter</div>
                                    <div className="font-mono text-slate-800">
                                        {kunjungan?.kode || '-'} (#{kunjungan?.counter ?? '-'})
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Poliklinik / Unit</div>
                                    <div className="text-slate-800">
                                        {kunjungan?.unit || antrian.unit || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Dokter (DPJP)</div>
                                    <div className="text-slate-800">
                                        {kunjungan?.dokter || antrian.dokter || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Jaminan</div>
                                    <div className="text-slate-800">
                                        {kunjungan?.jaminan || antrian.jaminan || antrian.jenispasien}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Cara Masuk</div>
                                    <div className="text-slate-800">{kunjungan?.cara_masuk || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Diagnosa Awal</div>
                                    <div className="text-slate-800">{kunjungan?.diagnosa_awal || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Petugas Daftar</div>
                                    <div className="text-slate-800">{antrian.pic1_name || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Waktu Masuk / Pulang</div>
                                    <div className="text-slate-800">
                                        {kunjungan?.tgl_masuk || '-'} / {kunjungan?.tgl_pulang || '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Sync Antrian BPJS</div>
                                    <div className="text-slate-800">
                                        {antrian.sync_antrian ? (
                                            <span className="rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                                Sudah Sync
                                            </span>
                                        ) : (
                                            <span className="rounded bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                                                Belum Sync
                                            </span>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </PageCard>
                    </section>

                    {kunjungan && pasien && antrian.jenispasien === 'JKN' && (
                        <section id="berkasbpjs" className="scroll-mt-4">
                            <PageCard title="Berkas BPJS Kunjungan">
                                <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                                    <div>
                                        <div className="text-slate-500">No SEP</div>
                                        <div className="font-mono font-semibold text-slate-800">
                                            {berkasBpjs.sep || (
                                                <span className="text-red-600">Belum Ada SEP</span>
                                            )}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Nomor Referensi / Rujukan</div>
                                        <div className="font-mono text-slate-800">
                                            {berkasBpjs.nomorreferensi || berkasBpjs.nomorrujukan || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Surat Kontrol</div>
                                        <div>
                                            {berkasBpjs.surkon_status === 'dibuat' ? (
                                                <span className="rounded bg-emerald-100 px-2 py-0.5 font-semibold text-emerald-700">
                                                    {berkasBpjs.no_surat_kontrol || 'Dibuat'}{' '}
                                                    {berkasBpjs.tgl_rencana_kontrol
                                                        ? `(${berkasBpjs.tgl_rencana_kontrol})`
                                                        : ''}
                                                </span>
                                            ) : berkasBpjs.surkon_status === 'tidak_kontrol' ? (
                                                <span className="rounded bg-sky-100 px-2 py-0.5 font-semibold text-sky-700">
                                                    Tidak Kontrol
                                                    {berkasBpjs.alasan_tidak_kontrol
                                                        ? ` — ${berkasBpjs.alasan_tidak_kontrol}`
                                                        : ''}
                                                </span>
                                            ) : (
                                                <span className="rounded bg-red-100 px-2 py-0.5 font-semibold text-red-700">
                                                    Belum Ada Surat Kontrol
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </PageCard>
                        </section>
                    )}

                    {kunjungan && (
                        <section id="cppt" className="scroll-mt-4">
                            <PageCard title={`CPPT / Riwayat Kunjungan (${cppts.length})`}>
                                {cppts.length === 0 ? (
                                    <div className="text-center text-xs text-slate-500">
                                        Belum ada riwayat kunjungan.
                                    </div>
                                ) : (
                                    <div className="space-y-2">
                                        {cppts.map((c) => {
                                            const isOpen = expandedCpptId === c.id;
                                            return (
                                                <div
                                                    key={c.id}
                                                    className={`overflow-hidden rounded border text-xs ${
                                                        c.is_current
                                                            ? 'border-blue-300 bg-blue-50/30'
                                                            : 'border-slate-200 bg-white'
                                                    }`}
                                                >
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setExpandedCpptId(isOpen ? null : c.id)
                                                        }
                                                        className="flex w-full items-center justify-between gap-2 px-3 py-2 text-left hover:bg-slate-50"
                                                    >
                                                        <div className="flex flex-wrap items-center gap-2">
                                                            <span className="font-semibold text-slate-800">
                                                                {c.tgl_masuk}
                                                            </span>
                                                            <span className="font-mono text-[11px] text-slate-500">
                                                                {c.kode}
                                                            </span>
                                                            <span className="text-slate-600">
                                                                {c.unit} • {c.dokter}
                                                            </span>
                                                            {c.is_current && (
                                                                <span className="rounded bg-blue-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                                                    Kunjungan Ini
                                                                </span>
                                                            )}
                                                        </div>
                                                        <span className="text-[11px] text-slate-500">
                                                            {isOpen ? 'Tutup' : 'Detail'}
                                                        </span>
                                                    </button>
                                                    {isOpen && (
                                                        <div className="grid grid-cols-1 gap-2 border-t border-slate-200 bg-white px-3 py-2.5 md:grid-cols-3">
                                                            <div>
                                                                <div className="text-slate-500">
                                                                    Keluhan / Diagnosa
                                                                </div>
                                                                <div>
                                                                    <strong>S:</strong>{' '}
                                                                    {c.keluhan_utama || '-'}
                                                                </div>
                                                                <div>
                                                                    <strong>A:</strong>{' '}
                                                                    {c.diagnosa_dokter ||
                                                                        c.diagnosa_awal ||
                                                                        '-'}
                                                                </div>
                                                            </div>
                                                            <div className="font-mono text-[11px]">
                                                                <div className="font-sans text-slate-500">
                                                                    ICD-10 / ICD-9
                                                                </div>
                                                                <div>1: {c.icd1 || '-'}</div>
                                                                {c.icd2 && <div>2: {c.icd2}</div>}
                                                                {c.icd9 && <div>9: {c.icd9}</div>}
                                                            </div>
                                                            <div className="text-[11px] text-slate-600">
                                                                <div className="text-slate-500">
                                                                    PIC &amp; Berkas
                                                                </div>
                                                                <div>
                                                                    Perawat: {c.pic_perawat || '-'}
                                                                </div>
                                                                <div>
                                                                    Dokter: {c.pic_dokter || '-'}
                                                                </div>
                                                                {c.sep && (
                                                                    <div className="font-mono">
                                                                        SEP: {c.sep}
                                                                    </div>
                                                                )}
                                                            </div>
                                                        </div>
                                                    )}
                                                </div>
                                            );
                                        })}
                                    </div>
                                )}
                            </PageCard>
                        </section>
                    )}

                    {kunjungan && (
                        <section id="layanan" className="scroll-mt-4">
                            <PageCard title={`Layanan & Tindakan (${layanans.length})`}>
                                <ResponsiveTable>
                                    <table className="w-full text-left text-xs">
                                        <thead>
                                            <tr className="border-b bg-slate-50 text-slate-600">
                                                <th className="p-2">Nama Layanan</th>
                                                <th className="p-2">Klasifikasi</th>
                                                <th className="p-2">Qty</th>
                                                <th className="p-2 text-right">Tarif</th>
                                                <th className="p-2 text-right">Subtotal</th>
                                                <th className="p-2">PIC</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {layanans.length === 0 ? (
                                                <tr>
                                                    <td colSpan={6} className="p-3 text-center text-slate-500">
                                                        Belum ada layanan/tindakan.
                                                    </td>
                                                </tr>
                                            ) : (
                                                layanans.map((l) => (
                                                    <tr key={l.id} className="border-b">
                                                        <td className="p-2 font-medium">{l.nama}</td>
                                                        <td className="p-2 text-slate-500">
                                                            {l.klasifikasi || '-'}
                                                        </td>
                                                        <td className="p-2">{l.jumlah}</td>
                                                        <td className="p-2 text-right">
                                                            {formatRupiah(l.tarif)}
                                                        </td>
                                                        <td className="p-2 text-right font-medium">
                                                            {formatRupiah(l.subtotal)}
                                                        </td>
                                                        <td className="p-2 text-slate-500">
                                                            {l.pic || '-'}
                                                        </td>
                                                    </tr>
                                                ))
                                            )}
                                        </tbody>
                                        {layanans.length > 0 && (
                                            <tfoot>
                                                <tr className="bg-slate-50 font-semibold">
                                                    <td colSpan={4} className="p-2 text-right">
                                                        Total
                                                    </td>
                                                    <td className="p-2 text-right text-blue-700">
                                                        {formatRupiah(totalLayanan)}
                                                    </td>
                                                    <td />
                                                </tr>
                                            </tfoot>
                                        )}
                                    </table>
                                </ResponsiveTable>
                            </PageCard>
                        </section>
                    )}

                    {kunjungan && (
                        <section id="notaPembayaran" className="scroll-mt-4">
                            <PageCard
                                title="Nota Pembayaran Pasien"
                                actions={
                                    <a
                                        href={urls.print_nota}
                                        target="_blank"
                                        rel="noreferrer"
                                        className={riltButtonSecondaryClass}
                                    >
                                        Buka Tab Baru
                                    </a>
                                }
                            >
                                <iframe
                                    src={urls.print_nota}
                                    title="Nota Pembayaran Pasien"
                                    className="h-[500px] w-full rounded border border-slate-200 bg-white"
                                />
                            </PageCard>
                        </section>
                    )}

                    <section id="icare" className="scroll-mt-4">
                        <PageCard title="I-Care JKN">
                            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                                <div>
                                    Riwayat pelayanan pasien BPJS (I-Care JKN). No Kartu:{' '}
                                    <span className="font-mono font-semibold text-slate-800">
                                        {pasien?.nomorkartu || antrian.nomorkartu || '-'}
                                    </span>
                                </div>
                                <a
                                    href={urls.livewire + '#icare'}
                                    className="rounded border border-blue-300 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100"
                                >
                                    Buka Validasi I-Care di Livewire
                                </a>
                            </div>
                        </PageCard>
                    </section>

                    <section id="pemeriksaanpenunjang" className="scroll-mt-4">
                        <PageCard title={`Pemeriksaan Penunjang (${penunjangs.length})`}>
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50 text-slate-600">
                                            <th className="p-2">Jenis</th>
                                            <th className="p-2">Nama Pemeriksaan</th>
                                            <th className="p-2">Hasil</th>
                                            <th className="p-2">Interpretasi</th>
                                            <th className="p-2">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {penunjangs.length === 0 ? (
                                            <tr>
                                                <td colSpan={5} className="p-3 text-center text-slate-500">
                                                    Belum ada order pemeriksaan penunjang.
                                                </td>
                                            </tr>
                                        ) : (
                                            penunjangs.map((p) => (
                                                <tr key={p.id} className="border-b">
                                                    <td className="p-2 uppercase">{p.jenis}</td>
                                                    <td className="p-2 font-medium">{p.nama_pemeriksaan}</td>
                                                    <td className="p-2">{p.nilai_hasil || '-'}</td>
                                                    <td className="p-2">{p.interpretasi || '-'}</td>
                                                    <td className="p-2">{p.status || '-'}</td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        </PageCard>
                    </section>

                    {/* Modular Asesmen Rekam Medis Rajal Component */}
                    <section id="pemeriksaanrekammedis" className="scroll-mt-4">
                        <AsesmenRekamMedisRajalCard
                            kodebooking={antrian.kodebooking}
                            asesmen={asesmen}
                            encounter={encounter}
                            reseps={reseps}
                            resepInfo={resepInfo}
                            provinsis={provinsis}
                            regPatient={regPatient}
                            printAsesmenUrl={urls.print_asesmen_medis}
                            formData={form.data}
                            processing={form.processing}
                            sendingBundle={sendingBundle}
                            bundleFeedback={bundleFeedback}
                            onDismissBundleFeedback={() => setBundleFeedback(null)}
                            setData={form.setData}
                            onSubmit={handleSaveAsesmen}
                            onRequestBundle={() => setConfirmAction('bundle')}
                        />
                    </section>

                    <section id="spri" className="scroll-mt-4">
                        <PageCard title="Surat Pengantar Rawat Inap (SPRI)">
                            {spri ? (
                                <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                                    <div>
                                        <div className="text-slate-500">No SPRI</div>
                                        <div className="font-mono font-semibold text-slate-800">
                                            {spri.no_spri || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Tanggal</div>
                                        <div className="text-slate-800">{spri.tanggal || '-'}</div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Diagnosa</div>
                                        <div className="text-slate-800">{spri.diagnosa || '-'}</div>
                                    </div>
                                </div>
                            ) : (
                                <div className="text-xs text-slate-500">
                                    Belum ada Surat Pengantar Rawat Inap untuk kunjungan ini.
                                </div>
                            )}
                        </PageCard>
                    </section>

                    <section id="resumerajal" className="scroll-mt-4">
                        <PageCard
                            title="Resume Rawat Jalan"
                            actions={
                                <div className="flex flex-wrap gap-2">
                                    <a
                                        href={urls.print_asesmen_medis}
                                        target="_blank"
                                        rel="noreferrer"
                                        className={riltButtonSecondaryClass}
                                    >
                                        Print Asesmen Medis
                                    </a>
                                    <a
                                        href={urls.print_rm}
                                        target="_blank"
                                        rel="noreferrer"
                                        className={riltButtonPrimaryClass}
                                    >
                                        Print Rekam Medis
                                    </a>
                                </div>
                            }
                        >
                            <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                                <div>
                                    <div className="text-slate-500">Keluhan Utama</div>
                                    <div className="text-slate-800">{form.data.keluhan_utama || '-'}</div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Diagnosa Akhir / ICD-10</div>
                                    <div className="text-slate-800">
                                        {form.data.diagnosa_dokter || '-'}{' '}
                                        {form.data.icd1 ? `(${form.data.icd1})` : ''}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Prosedur / ICD-9</div>
                                    <div className="text-slate-800">
                                        {form.data.icd9.length > 0 ? form.data.icd9.join('; ') : '-'}
                                    </div>
                                </div>
                                <div>
                                    <div className="text-slate-500">Kondisi / Cara Pulang</div>
                                    <div className="text-slate-800">
                                        {form.data.kondisi_saat_keluar || '-'} /{' '}
                                        {form.data.cara_pulang || '-'}
                                    </div>
                                </div>
                            </div>
                        </PageCard>
                    </section>
                </main>
            </div>

            <ConfirmDialog
                open={confirmAction === 'selesai'}
                title="Selesai Pendaftaran"
                message={`Apakah anda yakin antrian ${antrian.nomorantrean || antrian.kodebooking} telah selesai pendaftaran?`}
                confirmLabel="Ya, Selesai"
                variant="primary"
                loading={actionLoading}
                onConfirm={() => runAction('selesai')}
                onClose={() => setConfirmAction(null)}
            />
            <ConfirmDialog
                open={confirmAction === 'batal'}
                title="Batalkan Antrian & Kunjungan"
                message={`Apakah anda yakin ingin membatalkan antrian dan kunjungan ${antrian.nama}?`}
                confirmLabel="Ya, Batalkan"
                variant="danger"
                loading={actionLoading}
                onConfirm={() => runAction('batal')}
                onClose={() => setConfirmAction(null)}
            />
            <ConfirmDialog
                open={confirmAction === 'bundle'}
                title="Kirim Bundle SatuSehat"
                message="Kirim Bundle Rawat Jalan ke SatuSehat? Pastikan data asesmen sudah disimpan terlebih dahulu."
                confirmLabel="Ya, Kirim"
                variant="primary"
                loading={sendingBundle}
                onConfirm={handleKirimBundle}
                onClose={() => setConfirmAction(null)}
            />
        </AppLayout>
    );
}
