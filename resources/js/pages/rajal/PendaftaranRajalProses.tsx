import { Link, router, useForm } from '@inertiajs/react';
import React, { FormEvent, useEffect, useMemo, useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface AntrianDetail {
    id: number;
    kodebooking: string;
    nomorantrean: string | null;
    angkaantrean: number | null;
    method: string | null;
    tanggalperiksa: string | null;
    kodepoli: string | null;
    namapoli: string | null;
    kodedokter: string | null;
    namadokter: string | null;
    jampraktek: string | null;
    jenispasien: string | null;
    jeniskunjungan: number | null;
    nomorreferensi: string | null;
    nomorrujukan: string | null;
    nomorsuratkontrol: string | null;
    sep: string | null;
    taskid: number;
    status: number;
    bridgingantrian: boolean;
    sync_antrian: boolean;
    pasienbaru: boolean;
    norm: string | null;
    nama: string | null;
    nik: string | null;
    nomorkartu: string | null;
    nohp: string | null;
    keterangan: string | null;
    pic_name: string | null;
}

interface PasienDetail {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    nohp: string | null;
    tgl_lahir: string | null;
    tempat_lahir: string | null;
    gender: string | null;
    hakkelas: string | null;
    jenispeserta: string | null;
    alamat: string | null;
    id_patient: string | null;
    status: number;
}

interface KunjunganDetail {
    id: number;
    kode: string;
    counter: number | null;
    tgl_masuk: string | null;
    jaminan: string | null;
    jaminan_nama: string | null;
    unit: string | null;
    unit_nama: string | null;
    dokter: string | null;
    dokter_nama: string | null;
    diagnosa_awal: string | null;
    cara_masuk: string | null;
    sep: string | null;
    status: number;
    frista: boolean;
    fingerprint: boolean;
    kessan: boolean;
    nota_url: string;
    layanans: Array<{
        id: number;
        nama: string;
        klasifikasi: string | null;
        jumlah: number;
        harga: number;
        subtotal: number;
    }>;
}

interface ProsesProps {
    antrian: AntrianDetail;
    pasien: PasienDetail | null;
    kunjungan: KunjunganDetail | null;
    asesmenRajal: {
        id: number;
        keluhan_utama: string | null;
        diagnosa: string | null;
        icd10: string | null;
        icd9: string | null;
        tindakan_medis: string | null;
        pic_perawat: string | null;
        pic_dokter: string | null;
    } | null;
    berkasBpjsSummary: {
        sep: string | null;
        surkon: string | null;
        surkon_tidak_kontrol: boolean;
        surkon_alasan: string | null;
    };
    riwayatKunjungans: Array<{
        id: number;
        kode: string;
        counter: number | null;
        tgl_masuk: string | null;
        unit_nama: string | null;
        dokter_nama: string | null;
        jaminan_nama: string | null;
        sep: string | null;
        diagnosa_awal: string | null;
        status: number;
    }>;
    master: {
        pasiencount: number;
        polikliniks: Array<{ kode: string; kodejkn: string | null; nama: string }>;
        dokters: Array<{ kode: string; kodejkn: string | null; nama: string }>;
        jaminans: Array<{ kode: string; nama: string }>;
    };
}

function formatRupiah(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}

const CARA_MASUK_OPTIONS = [
    { value: 'gp', label: 'Rujukan FKTP (gp)' },
    { value: 'hosp-trans', label: 'Rujukan FKRTL / RS Lain (hosp-trans)' },
    { value: 'mp', label: 'Datang Sendiri / Mandiri (mp)' },
    { value: 'outp', label: 'Dari Poli Lain (outp)' },
    { value: 'inp', label: 'Post Rawat Inap (inp)' },
    { value: 'emd', label: 'Dari IGD (emd)' },
    { value: 'other', label: 'Lainnya (other)' },
];

export default function PendaftaranRajalProses({
    antrian,
    pasien,
    kunjungan,
    asesmenRajal,
    berkasBpjsSummary,
    riwayatKunjungans,
    master,
}: ProsesProps) {
    // Mobile tab navigation state
    const [activeMobileTab, setActiveMobileTab] = useState<string>(pasien ? 'antrian' : 'datapasien');

    // Search & Create Pasien state
    const [pasienQuery, setPasienQuery] = useState('');
    const [pasienResults, setPasienResults] = useState<PasienDetail[]>([]);
    const [searchingPasien, setSearchingPasien] = useState(false);
    const [pasienModalOpen, setPasienModalOpen] = useState(false);

    // Batal modal state
    const [batalModalOpen, setBatalModalOpen] = useState(false);
    const [alasanBatal, setAlasanBatal] = useState('Dibatalkan admin pendaftaran');

    // VClaim helper states
    const [pesertaBpjs, setPesertaBpjs] = useState<Record<string, string> | null>(null);
    const [loadingPeserta, setLoadingPeserta] = useState(false);
    const [diagnosaResults, setDiagnosaResults] = useState<Array<{ kode: string; nama: string }>>([]);
    const [searchingDiagnosa, setSearchingDiagnosa] = useState(false);
    const [rujukanResults, setRujukanResults] = useState<Array<Record<string, string>>>([]);
    const [searchingRujukan, setSearchingRujukan] = useState(false);
    const [surkonResults, setSurkonResults] = useState<Array<Record<string, string>>>([]);
    const [searchingSurkon, setSearchingSurkon] = useState(false);
    const [jadwalInfo, setJadwalInfo] = useState<{
        checked?: boolean;
        aman?: boolean;
        pesan?: string;
        jadwals?: Array<{ id: number; jampraktek: string; kapasitaspasien: number; libur: boolean }>;
    } | null>(null);

    const kunjunganForm = useForm({
        nomorkartu: pasien?.nomorkartu || antrian.nomorkartu || '',
        nik: pasien?.nik || antrian.nik || '',
        norm: pasien?.norm || antrian.norm || '',
        nama: pasien?.nama || antrian.nama || '',
        nohp: pasien?.nohp || antrian.nohp || '',
        tgl_lahir: pasien?.tgl_lahir || '',
        gender: pasien?.gender || 'L',
        hakkelas: pasien?.hakkelas || '3',
        jenispeserta: pasien?.jenispeserta || (antrian.jenispasien === 'JKN' ? 'BPJS' : 'UMUM'),
        tgl_masuk: kunjungan?.tgl_masuk || antrian.tanggalperiksa || new Date().toISOString().slice(0, 10),
        jenispasien: (antrian.jenispasien === 'JKN' ? 'JKN' : 'NON-JKN') as 'JKN' | 'NON-JKN',
        jaminan: kunjungan?.jaminan || (antrian.jenispasien === 'JKN' ? '00003' : '00001'),
        kodepoli: kunjungan?.unit || antrian.kodepoli || '',
        kodedokter: kunjungan?.dokter || antrian.kodedokter || '',
        jampraktek: antrian.jampraktek || '',
        caramasuk: kunjungan?.cara_masuk || 'gp',
        diagnosa: kunjungan?.diagnosa_awal || '',
        sep: kunjungan?.sep || antrian.sep || '',
        sumber_referensi: (antrian.nomorsuratkontrol ? 'surat_kontrol' : 'rujukan') as
            | 'rujukan'
            | 'surat_kontrol',
        asal_rujukan: '1',
        no_rujukan: antrian.nomorrujukan || (antrian.jeniskunjungan !== 3 ? antrian.nomorreferensi || '' : ''),
        no_surat: antrian.nomorsuratkontrol || (antrian.jeniskunjungan === 3 ? antrian.nomorreferensi || '' : ''),
        frista: kunjungan?.frista ?? false,
        fingerprint: kunjungan?.fingerprint ?? false,
        kessan: kunjungan?.kessan ?? false,
        buat_sep: false,
        sep_tujuan_kunj: '0',
        sep_flag_procedure: '',
        sep_kd_penunjang: '',
        sep_assesment_pel: '',
        sep_eksekutif: '0',
        sep_catatan: 'Pembuatan SEP Rawat Jalan',
    });

    const pasienForm = useForm({
        norm: pasien?.norm || '',
        nama: pasien?.nama || antrian.nama || '',
        nik: pasien?.nik || antrian.nik || '',
        nomorkartu: pasien?.nomorkartu || antrian.nomorkartu || '',
        nohp: pasien?.nohp || antrian.nohp || '',
        tgl_lahir: pasien?.tgl_lahir || '',
        tempat_lahir: pasien?.tempat_lahir || '',
        gender: (pasien?.gender === 'P' ? 'P' : 'L') as 'L' | 'P',
        alamat: pasien?.alamat || '',
        hakkelas: pasien?.hakkelas || '3',
        jenispeserta: pasien?.jenispeserta || 'NON-JKN',
        kodebooking: antrian.kodebooking,
    });

    useEffect(() => {
        if (!kunjunganForm.data.tgl_masuk || !kunjunganForm.data.kodepoli || !kunjunganForm.data.kodedokter) {
            return;
        }
        const params = new URLSearchParams({
            tanggalperiksa: kunjunganForm.data.tgl_masuk,
            kodepoli: kunjunganForm.data.kodepoli,
            kodedokter: kunjunganForm.data.kodedokter,
            jampraktek: kunjunganForm.data.jampraktek,
        });
        fetch(`/rilt/rajal/pendaftaran/api/jadwal-kuota?${params.toString()}`, {
            headers: { Accept: 'application/json' },
        })
            .then((r) => r.json())
            .then((json) => setJadwalInfo(json))
            .catch(() => setJadwalInfo(null));
    }, [
        kunjunganForm.data.tgl_masuk,
        kunjunganForm.data.kodepoli,
        kunjunganForm.data.kodedokter,
        kunjunganForm.data.jampraktek,
    ]);

    const whatsappBatalUrl = useMemo(() => {
        const raw = (kunjunganForm.data.nohp || antrian.nohp || pasien?.nohp || '').replace(/\D+/g, '');
        let phone = raw;
        if (phone.startsWith('0')) phone = `62${phone.slice(1)}`;
        else if (phone.startsWith('8')) phone = `62${phone}`;

        const msg = [
            `Halo Bapak/Ibu *${kunjunganForm.data.nama || antrian.nama || 'Pasien'}*,`,
            '',
            'Kami menginformasikan bahwa pendaftaran Anda *dibatalkan* dengan rincian berikut:',
            `• Kode Booking: ${antrian.kodebooking}`,
            `• Tanggal Periksa: ${antrian.tanggalperiksa || '-'}`,
            `• Poliklinik: ${antrian.namapoli || antrian.kodepoli || '-'}`,
            `• Dokter: ${antrian.namadokter || antrian.kodedokter || '-'}`,
            `• Alasan Pembatalan: ${alasanBatal || 'Dibatalkan admin pendaftaran'}`,
            '',
            'Terima kasih.',
        ].join('\n');

        return phone ? `https://wa.me/${phone}?text=${encodeURIComponent(msg)}` : `https://wa.me/?text=${encodeURIComponent(msg)}`;
    }, [antrian, pasien, kunjunganForm.data.nohp, kunjunganForm.data.nama, alasanBatal]);

    const handleActionPost = (url: string, label: string) => {
        router.post(
            url,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `${label} diproses.`),
                onError: () => showRiltToast('error', `Gagal memproses ${label}.`),
            },
        );
    };

    const handleCariPasien = async (e: FormEvent) => {
        e.preventDefault();
        if (!pasienQuery.trim()) return;
        setSearchingPasien(true);
        try {
            const res = await fetch(
                `/rilt/rajal/pendaftaran/api/pasien?q=${encodeURIComponent(pasienQuery.trim())}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setPasienResults(json.items ?? []);
        } catch {
            showRiltToast('error', 'Gagal mencari data pasien.');
        } finally {
            setSearchingPasien(false);
        }
    };

    const handleCekPesertaBpjs = async () => {
        setLoadingPeserta(true);
        try {
            const params = new URLSearchParams({
                nomorkartu: kunjunganForm.data.nomorkartu,
                nik: kunjunganForm.data.nik,
                tanggal: kunjunganForm.data.tgl_masuk,
            });
            const res = await fetch(`/rilt/rajal/pendaftaran/api/peserta-bpjs?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const json = await res.json();
            if (json.ok && json.peserta) {
                setPesertaBpjs(json.peserta);
                kunjunganForm.setData((prev) => ({
                    ...prev,
                    nomorkartu: json.peserta.noKartu || prev.nomorkartu,
                    nik: json.peserta.nik || prev.nik,
                    nama: json.peserta.nama || prev.nama,
                    tgl_lahir: json.peserta.tglLahir || prev.tgl_lahir,
                    gender: json.peserta.sex || prev.gender,
                    hakkelas: json.peserta.hakKelasKode || prev.hakkelas,
                    jenispeserta: json.peserta.jenisPeserta || prev.jenispeserta,
                }));
                showRiltToast('success', `Peserta BPJS ditemukan: ${json.peserta.statusPeserta}`);
            } else {
                showRiltToast('warning', json.message || 'Data peserta BPJS tidak ditemukan.');
            }
        } catch {
            showRiltToast('error', 'Gagal memeriksa kepesertaan BPJS.');
        } finally {
            setLoadingPeserta(false);
        }
    };

    const handleCariDiagnosa = async () => {
        if (kunjunganForm.data.diagnosa.trim().length < 3) {
            showRiltToast('warning', 'Ketik minimal 3 huruf kode atau nama diagnosa.');
            return;
        }
        setSearchingDiagnosa(true);
        try {
            const res = await fetch(
                `/rilt/rajal/pendaftaran/api/diagnosa?q=${encodeURIComponent(kunjunganForm.data.diagnosa.trim())}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setDiagnosaResults(json.items ?? []);
        } catch {
            showRiltToast('error', 'Gagal mencari diagnosa ICD-10.');
        } finally {
            setSearchingDiagnosa(false);
        }
    };

    const handleCariRujukan = async () => {
        setSearchingRujukan(true);
        try {
            const params = new URLSearchParams({
                nomorkartu: kunjunganForm.data.nomorkartu,
                asal: kunjunganForm.data.asal_rujukan,
            });
            const res = await fetch(`/rilt/rajal/pendaftaran/api/rujukan?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const json = await res.json();
            setRujukanResults(json.items ?? []);
            if ((json.items ?? []).length === 0) {
                showRiltToast('info', json.message || 'Rujukan tidak ditemukan.');
            }
        } catch {
            showRiltToast('error', 'Gagal mencari rujukan VClaim.');
        } finally {
            setSearchingRujukan(false);
        }
    };

    const handleCariSurkon = async () => {
        setSearchingSurkon(true);
        try {
            const params = new URLSearchParams({
                nomorkartu: kunjunganForm.data.nomorkartu,
                tanggal: kunjunganForm.data.tgl_masuk,
            });
            const res = await fetch(`/rilt/rajal/pendaftaran/api/surat-kontrol?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const json = await res.json();
            setSurkonResults(json.items ?? []);
            if ((json.items ?? []).length === 0) {
                showRiltToast('info', json.message || 'Surat Kontrol tidak ditemukan.');
            }
        } catch {
            showRiltToast('error', 'Gagal mencari Surat Kontrol VClaim.');
        } finally {
            setSearchingSurkon(false);
        }
    };

    const handleSubmitKunjungan = (e: FormEvent) => {
        e.preventDefault();
        kunjunganForm.post(`/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/simpan-kunjungan`, {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Data antrian & kunjungan berhasil disimpan.'),
            onError: () => showRiltToast('error', 'Periksa kembali input pendaftaran.'),
        });
    };

    const handleSubmitPasienBaru = (e: FormEvent) => {
        e.preventDefault();
        pasienForm.post('/rilt/rajal/pendaftaran/api/pasien', {
            preserveScroll: true,
            onSuccess: () => {
                setPasienModalOpen(false);
                showRiltToast('success', 'Data pasien berhasil disimpan & ditautkan.');
            },
            onError: () => showRiltToast('error', 'Gagal menyimpan data pasien.'),
        });
    };

    return (
        <AppLayout
            title={`Proses Pendaftaran: ${antrian.kodebooking}`}
            subtitle={`${antrian.nama || 'Pasien'} • Antrian ${antrian.nomorantrean || '-'} • ${antrian.namapoli || antrian.kodepoli || '-'}`}
            breadcrumbs={[
                { label: 'RILT Base', href: '/rilt' },
                { label: 'Pendaftaran Rajal', href: '/rilt/rajal/pendaftaran' },
                { label: antrian.kodebooking },
            ]}
        >
            {/* Mobile Header Info & Tab Navigation (Distinct Zones) */}
            <div className="mb-3 space-y-2.5 lg:hidden">
                {/* Zona 1: Ringkasan Pasien (Kontras Gelap/Teal) */}
                <div className="rounded-xl border border-teal-700/30 bg-slate-900 px-3.5 py-2.5 text-white shadow-xs dark:border-slate-700 dark:bg-slate-800">
                    <div className="flex items-center justify-between gap-2">
                        <div className="flex min-w-0 items-center gap-2">
                            <span className="shrink-0 rounded-md bg-teal-500 px-2 py-0.5 font-mono text-xs font-bold text-slate-950">
                                {antrian.nomorantrean || '-'}
                            </span>
                            <span className="truncate text-sm font-semibold">
                                {antrian.nama || 'Pasien Belum Ditautkan'}
                            </span>
                        </div>
                        <span className="shrink-0 rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold text-teal-200">
                            Task {antrian.taskid}
                        </span>
                    </div>
                    <div className="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 font-mono text-[11px] text-slate-300">
                        <span>RM: {pasien?.norm || antrian.norm || '-'}</span>
                        <span>•</span>
                        <span>{antrian.jenispasien || '-'}</span>
                        {berkasBpjsSummary.sep && (
                            <>
                                <span>•</span>
                                <span className="text-emerald-300">SEP: {berkasBpjsSummary.sep}</span>
                            </>
                        )}
                    </div>
                </div>

                {/* Zona 2: Navigasi Tab Bagian (Terpisah dengan background abu-abu & tanpa scrollbar kasar) */}
                <div className="rounded-xl border border-slate-200 bg-slate-100/90 p-1.5 dark:border-slate-800 dark:bg-slate-800/70">
                    <div className="mb-1 px-1 text-[10px] font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400">
                        Navigasi Bagian
                    </div>
                    <div className="flex gap-1.5 overflow-x-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        {[
                            { key: 'datapasien', label: '1. Pasien' },
                            { key: 'identitas', label: '2. Identitas' },
                            { key: 'riwayatkunjungan', label: `3. Riwayat (${riwayatKunjungans.length})` },
                            { key: 'berkasbpjs', label: '4. BPJS' },
                            { key: 'antrian', label: '5. Kunjungan' },
                            ...(kunjungan
                                ? [
                                      { key: 'cppt', label: '6. CPPT' },
                                      { key: 'layanan', label: `7. Layanan (${kunjungan.layanans.length})` },
                                      { key: 'nota', label: '8. Nota' },
                                  ]
                                : []),
                        ].map((tab) => {
                            const isActive = activeMobileTab === tab.key;
                            return (
                                <button
                                    key={tab.key}
                                    type="button"
                                    onClick={() => setActiveMobileTab(tab.key)}
                                    className={`shrink-0 cursor-pointer rounded-lg px-3 py-1.5 text-xs font-medium transition ${
                                        isActive
                                            ? 'bg-teal-600 text-white shadow-xs'
                                            : 'bg-white text-slate-700 hover:bg-slate-50 dark:bg-slate-900 dark:text-slate-200'
                                    }`}
                                >
                                    {tab.label}
                                </button>
                            );
                        })}
                    </div>
                </div>
            </div>

            <div className="grid grid-cols-1 gap-4 pb-20 lg:grid-cols-12 lg:pb-0">
                {/* Left Sticky Sidebar (Desktop) */}
                <div className="hidden space-y-4 lg:col-span-4 lg:block xl:col-span-3">
                    <div className="space-y-3 lg:sticky lg:top-20">
                        <section className="overflow-hidden rounded-xl border border-slate-200 bg-white p-3 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <div className="flex items-start justify-between gap-2 border-b border-slate-100 pb-2 dark:border-slate-800">
                                <div className="min-w-0">
                                    <div className="flex items-center gap-1.5">
                                        <h2 className="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">
                                            {antrian.nama || 'Pasien Belum Ditautkan'}
                                        </h2>
                                        <span className="shrink-0 rounded bg-slate-800 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-white">
                                            {antrian.nomorantrean || '-'}
                                        </span>
                                    </div>
                                    <p className="mt-0.5 truncate font-mono text-[11px] text-slate-500 dark:text-slate-400">
                                        {antrian.kodebooking} • RM {pasien?.norm || antrian.norm || '-'}
                                    </p>
                                </div>
                                <span className="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    Task {antrian.taskid}
                                </span>
                            </div>

                            <div className="mt-2 space-y-1 text-[11px]">
                                <div className="flex items-center justify-between gap-2">
                                    <span className="text-slate-500">Penjamin</span>
                                    <span className="font-semibold text-slate-800 dark:text-slate-200">
                                        {antrian.jenispasien || '-'}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between gap-2">
                                    <span className="text-slate-500">SEP</span>
                                    <span className="truncate font-mono font-semibold text-emerald-600 dark:text-emerald-400">
                                        {berkasBpjsSummary.sep || 'Belum ada'}
                                    </span>
                                </div>
                                <div className="flex items-center justify-between gap-2">
                                    <span className="text-slate-500">Surkon</span>
                                    <span className="truncate font-semibold text-slate-800 dark:text-slate-200">
                                        {berkasBpjsSummary.surkon ||
                                            (berkasBpjsSummary.surkon_tidak_kontrol
                                                ? berkasBpjsSummary.surkon_alasan || 'Tidak Kontrol'
                                                : 'Belum ada')}
                                    </span>
                                </div>
                            </div>

                            {/* Compact Action Buttons */}
                            <div className="mt-2.5 flex flex-wrap gap-1.5 border-t border-slate-100 pt-2.5 dark:border-slate-800">
                                <Link
                                    href={`/rilt/rajal/pendaftaran?tanggalperiksa=${antrian.tanggalperiksa || ''}`}
                                    className="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[11px] font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                >
                                    Kembali
                                </Link>

                                {antrian.taskid === 0 && (
                                    <button
                                        type="button"
                                        onClick={() =>
                                            handleActionPost(
                                                `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/checkin`,
                                                'Check-in / Hadir',
                                            )
                                        }
                                        className="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg bg-teal-600 px-2.5 py-1.5 text-[11px] font-medium text-white transition hover:bg-teal-500"
                                    >
                                        Check-in
                                    </button>
                                )}

                                {(antrian.taskid === 1 || antrian.taskid === 2) && (
                                    <button
                                        type="button"
                                        onClick={() =>
                                            handleActionPost(
                                                `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/panggil`,
                                                'Panggil Pendaftaran',
                                            )
                                        }
                                        className="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg bg-teal-600 px-2.5 py-1.5 text-[11px] font-medium text-white transition hover:bg-teal-500"
                                    >
                                        Panggil
                                    </button>
                                )}

                                {antrian.taskid === 2 && kunjungan && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            if (window.confirm('Selesaikan pendaftaran dan kirim Task ID 3?')) {
                                                handleActionPost(
                                                    `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/selesai`,
                                                    'Selesai Pendaftaran',
                                                );
                                            }
                                        }}
                                        className="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg bg-emerald-600 px-2.5 py-1.5 text-[11px] font-medium text-white transition hover:bg-emerald-500"
                                    >
                                        Selesai
                                    </button>
                                )}

                                {antrian.taskid !== 99 && (
                                    <button
                                        type="button"
                                        onClick={() => setBatalModalOpen(true)}
                                        className="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1.5 text-[11px] font-medium text-rose-700 transition hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200"
                                    >
                                        Batal
                                    </button>
                                )}
                            </div>
                        </section>

                        {/* Section Nav */}
                        <PageCard title="Navigasi Bagian" noPadding>
                            <nav className="divide-y divide-slate-100 text-xs dark:divide-slate-800">
                                {[
                                    { href: '#datapasien', label: `Data Pasien (${master.pasiencount})` },
                                    { href: '#identitas', label: 'Identitas Pasien' },
                                    { href: '#riwayatkunjungan', label: `Riwayat Kunjungan (${riwayatKunjungans.length})` },
                                    { href: '#berkasbpjs', label: 'Berkas BPJS & Kepesertaan' },
                                    { href: '#antrian', label: 'Form Antrian & Kunjungan' },
                                    ...(kunjungan
                                        ? [
                                              { href: '#cppt', label: 'CPPT / Asesmen Rajal' },
                                              { href: '#layanan', label: `Layanan & Tindakan (${kunjungan.layanans.length})` },
                                              { href: '#nota', label: 'Nota Pembayaran' },
                                          ]
                                        : []),
                                ].map((item) => (
                                    <a
                                        key={item.href}
                                        href={item.href}
                                        className="block px-3.5 py-2 font-medium text-slate-700 transition hover:bg-slate-50 hover:text-teal-600 dark:text-slate-300 dark:hover:bg-slate-800/50"
                                    >
                                        {item.label}
                                    </a>
                                ))}
                            </nav>
                        </PageCard>
                    </div>
                </div>

                {/* Right Content */}
                <div className="space-y-4 lg:col-span-8 xl:col-span-9">
                    {/* 1. Data & Cari Pasien */}
                    <div id="datapasien" className={activeMobileTab === 'datapasien' ? 'block' : 'hidden lg:block'}>
                        <PageCard
                            title="1. Data & Pencarian Pasien"
                            subtitle="Cari pasien lama berdasarkan No RM / NIK / Nama / No BPJS atau daftarkan pasien baru."
                            actions={
                                <button
                                    type="button"
                                    onClick={() => setPasienModalOpen(true)}
                                    className={riltButtonPrimaryClass}
                                >
                                    {pasien ? 'Edit Data Pasien' : 'Tambah Pasien Baru'}
                                </button>
                            }
                        >
                            <form onSubmit={handleCariPasien} className="flex flex-wrap gap-2">
                                <input
                                    type="text"
                                    value={pasienQuery}
                                    onChange={(e) => setPasienQuery(e.target.value)}
                                    placeholder="Ketik No RM, NIK, No Kartu BPJS, atau Nama Pasien..."
                                    className={`${riltInputClass} flex-1`}
                                />
                                <button type="submit" disabled={searchingPasien} className={riltButtonSecondaryClass}>
                                    {searchingPasien ? 'Mencari...' : 'Cari Pasien'}
                                </button>
                            </form>

                            {pasienResults.length > 0 && (
                                <div className="mt-3 max-h-56 overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-800">
                                    <table className="w-full text-left text-xs">
                                        <thead className="bg-slate-50 text-[11px] uppercase dark:bg-slate-800">
                                            <tr>
                                                <th className="px-3 py-2">No RM</th>
                                                <th className="px-3 py-2">Nama</th>
                                                <th className="px-3 py-2">NIK / BPJS</th>
                                                <th className="px-3 py-2 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {pasienResults.map((p) => (
                                                <tr key={p.id}>
                                                    <td className="px-3 py-2 font-mono font-semibold">{p.norm}</td>
                                                    <td className="px-3 py-2">{p.nama}</td>
                                                    <td className="px-3 py-2 text-[11px] text-slate-500">
                                                        NIK: {p.nik || '-'} | BPJS: {p.nomorkartu || '-'}
                                                    </td>
                                                    <td className="px-3 py-2 text-right">
                                                        <button
                                                            type="button"
                                                            onClick={() =>
                                                                router.post(
                                                                    `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/tautkan-pasien`,
                                                                    { norm: p.norm },
                                                                    {
                                                                        preserveScroll: true,
                                                                        onSuccess: () => {
                                                                            setPasienResults([]);
                                                                            showRiltToast('success', 'Pasien ditautkan.');
                                                                        },
                                                                    },
                                                                )
                                                            }
                                                            className={riltButtonPrimaryClass}
                                                        >
                                                            Pilih
                                                        </button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </PageCard>
                    </div>

                    {/* 2. Identitas Pasien */}
                    <div id="identitas" className={activeMobileTab === 'identitas' ? 'block' : 'hidden lg:block'}>
                        <PageCard title="2. Identitas Pasien">
                            {pasien ? (
                                <div className="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2 md:grid-cols-3">
                                    <div>
                                        <div className="text-slate-500">No Rekam Medis</div>
                                        <div className="font-mono font-semibold">{pasien.norm}</div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Nama Lengkap</div>
                                        <div className="font-semibold">{pasien.nama}</div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">NIK / No BPJS</div>
                                        <div>
                                            {pasien.nik || '-'} / {pasien.nomorkartu || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Tempat, Tgl Lahir</div>
                                        <div>
                                            {pasien.tempat_lahir || '-'}, {pasien.tgl_lahir || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Gender &amp; No HP</div>
                                        <div>
                                            {pasien.gender === 'P' ? 'Perempuan' : 'Laki-laki'} • {pasien.nohp || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Alamat</div>
                                        <div>{pasien.alamat || '-'}</div>
                                    </div>
                                </div>
                            ) : (
                                <p className="text-xs text-amber-600 dark:text-amber-400">
                                    Pasien belum tertaut dengan master data RM. Silakan cari dan pilih pasien di bagian atas atau tambah pasien baru.
                                </p>
                            )}
                        </PageCard>
                    </div>

                    {/* 3. Riwayat Kunjungan */}
                    <div id="riwayatkunjungan" className={activeMobileTab === 'riwayatkunjungan' ? 'block' : 'hidden lg:block'}>
                        <PageCard title="3. Riwayat Kunjungan Pasien">
                            {riwayatKunjungans.length === 0 ? (
                                <p className="text-xs text-slate-500">Belum ada riwayat kunjungan tercatat.</p>
                            ) : (
                                <div className="max-h-56 overflow-y-auto">
                                    <table className="w-full text-left text-xs">
                                        <thead className="border-b border-slate-200 bg-slate-50 text-[11px] uppercase dark:border-slate-800 dark:bg-slate-800">
                                            <tr>
                                                <th className="px-3 py-2">Tanggal</th>
                                                <th className="px-3 py-2">Poliklinik &amp; Dokter</th>
                                                <th className="px-3 py-2">Jaminan &amp; SEP</th>
                                                <th className="px-3 py-2">Diagnosa</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                            {riwayatKunjungans.map((rk) => (
                                                <tr key={rk.id}>
                                                    <td className="px-3 py-2 whitespace-nowrap">{rk.tgl_masuk || '-'}</td>
                                                    <td className="px-3 py-2">
                                                        <div className="font-medium">{rk.unit_nama || '-'}</div>
                                                        <div className="text-[11px] text-slate-500">{rk.dokter_nama || '-'}</div>
                                                    </td>
                                                    <td className="px-3 py-2">
                                                        <div>{rk.jaminan_nama || '-'}</div>
                                                        {rk.sep && <div className="font-mono text-[11px] text-emerald-600">{rk.sep}</div>}
                                                    </td>
                                                    <td className="px-3 py-2">{rk.diagnosa_awal || '-'}</td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </PageCard>
                    </div>

                    {/* 4. Berkas BPJS */}
                    <div id="berkasbpjs" className={activeMobileTab === 'berkasbpjs' ? 'block' : 'hidden lg:block'}>
                        <PageCard
                            title="4. Berkas BPJS & Kepesertaan"
                            actions={
                                <button
                                    type="button"
                                    onClick={handleCekPesertaBpjs}
                                    disabled={loadingPeserta}
                                    className={riltButtonSecondaryClass}
                                >
                                    {loadingPeserta ? 'Mengecek...' : 'Cek Kepesertaan BPJS'}
                                </button>
                            }
                        >
                            <div className="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                                <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-800">
                                    <div className="text-slate-500">Nomor SEP Aktif</div>
                                    <div className="mt-1 font-mono text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                                        {berkasBpjsSummary.sep || 'Belum Terbit'}
                                    </div>
                                </div>
                                <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-800">
                                    <div className="text-slate-500">Surat Kontrol / Rencana Tindak Lanjut</div>
                                    <div className="mt-1 text-sm font-semibold">
                                        {berkasBpjsSummary.surkon ||
                                            (berkasBpjsSummary.surkon_tidak_kontrol
                                                ? berkasBpjsSummary.surkon_alasan || 'Tidak Kontrol'
                                                : 'Belum Ada')}
                                    </div>
                                </div>
                            </div>

                            {pesertaBpjs && (
                                <div className="mt-3 rounded-lg border border-teal-200 bg-teal-50/70 p-3 text-xs dark:border-teal-900 dark:bg-teal-950/30">
                                    <div className="font-semibold text-teal-900 dark:text-teal-100">
                                        Hasil VClaim: {pesertaBpjs.nama} ({pesertaBpjs.statusPeserta})
                                    </div>
                                    <div className="mt-1 text-teal-800 dark:text-teal-200">
                                        Kelas {pesertaBpjs.hakKelasKet} • {pesertaBpjs.jenisPeserta} • Faskes: {pesertaBpjs.faskes}
                                    </div>
                                </div>
                            )}
                        </PageCard>
                    </div>

                    {/* 5. Form Antrian & Kunjungan */}
                    <div id="antrian" className={activeMobileTab === 'antrian' ? 'block' : 'hidden lg:block'}>
                        <PageCard
                            title="5. Form Antrian & Pendaftaran Kunjungan"
                            subtitle="Lengkapi data kunjungan, referensi JKN/SEP, dan simpan untuk sinkronisasi ke Antrian."
                        >
                            <form onSubmit={handleSubmitKunjungan} className="space-y-4">
                                {jadwalInfo?.checked && (
                                    <div
                                        className={`rounded-lg border p-3 text-xs ${
                                            jadwalInfo.aman
                                                ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/30 dark:text-emerald-200'
                                                : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900 dark:bg-rose-950/30 dark:text-rose-200'
                                        }`}
                                    >
                                        {jadwalInfo.pesan}
                                    </div>
                                )}

                                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    <FormField label="No RM" required error={kunjunganForm.errors.norm}>
                                        <input
                                            type="text"
                                            value={kunjunganForm.data.norm}
                                            onChange={(e) => kunjunganForm.setData('norm', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="Nama Pasien" required error={kunjunganForm.errors.nama}>
                                        <input
                                            type="text"
                                            value={kunjunganForm.data.nama}
                                            onChange={(e) => kunjunganForm.setData('nama', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="NIK (16 Digit)" required error={kunjunganForm.errors.nik}>
                                        <input
                                            type="text"
                                            value={kunjunganForm.data.nik}
                                            onChange={(e) => kunjunganForm.setData('nik', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="No Kartu BPJS / Identitas" required error={kunjunganForm.errors.nomorkartu}>
                                        <input
                                            type="text"
                                            value={kunjunganForm.data.nomorkartu}
                                            onChange={(e) => kunjunganForm.setData('nomorkartu', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="No HP" required error={kunjunganForm.errors.nohp}>
                                        <input
                                            type="text"
                                            value={kunjunganForm.data.nohp}
                                            onChange={(e) => kunjunganForm.setData('nohp', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="Tanggal Lahir" required error={kunjunganForm.errors.tgl_lahir}>
                                        <input
                                            type="date"
                                            value={kunjunganForm.data.tgl_lahir}
                                            onChange={(e) => kunjunganForm.setData('tgl_lahir', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="Tanggal Masuk" required error={kunjunganForm.errors.tgl_masuk}>
                                        <input
                                            type="date"
                                            value={kunjunganForm.data.tgl_masuk}
                                            onChange={(e) => kunjunganForm.setData('tgl_masuk', e.target.value)}
                                            className={riltInputClass}
                                        />
                                    </FormField>
                                    <FormField label="Jenis Pasien" required>
                                        <select
                                            value={kunjunganForm.data.jenispasien}
                                            onChange={(e) => {
                                                const val = e.target.value as 'JKN' | 'NON-JKN';
                                                kunjunganForm.setData((prev) => ({
                                                    ...prev,
                                                    jenispasien: val,
                                                    jaminan: val === 'JKN' ? '00003' : '00001',
                                                    buat_sep: val === 'NON-JKN' ? false : prev.buat_sep,
                                                }));
                                            }}
                                            className={riltInputClass}
                                        >
                                            <option value="JKN">JKN (BPJS)</option>
                                            <option value="NON-JKN">NON-JKN (Umum / Asuransi Lain)</option>
                                        </select>
                                    </FormField>
                                    <FormField label="Jaminan" required error={kunjunganForm.errors.jaminan}>
                                        <select
                                            value={kunjunganForm.data.jaminan}
                                            onChange={(e) => kunjunganForm.setData('jaminan', e.target.value)}
                                            className={riltInputClass}
                                        >
                                            {master.jaminans.map((j) => (
                                                <option key={j.kode} value={j.kode}>
                                                    {j.nama}
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>
                                    <FormField label="Poliklinik" required error={kunjunganForm.errors.kodepoli}>
                                        <select
                                            value={kunjunganForm.data.kodepoli}
                                            onChange={(e) => kunjunganForm.setData('kodepoli', e.target.value)}
                                            className={riltInputClass}
                                        >
                                            <option value="">-- Pilih Poliklinik --</option>
                                            {master.polikliniks.map((u) => (
                                                <option key={u.kode} value={u.kode}>
                                                    {u.nama} ({u.kode})
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>
                                    <FormField label="Dokter" required error={kunjunganForm.errors.kodedokter}>
                                        <select
                                            value={kunjunganForm.data.kodedokter}
                                            onChange={(e) => kunjunganForm.setData('kodedokter', e.target.value)}
                                            className={riltInputClass}
                                        >
                                            <option value="">-- Pilih Dokter --</option>
                                            {master.dokters.map((d) => (
                                                <option key={d.kode} value={d.kode}>
                                                    {d.nama} ({d.kode})
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>
                                    <FormField label="Cara Masuk" required error={kunjunganForm.errors.caramasuk}>
                                        <select
                                            value={kunjunganForm.data.caramasuk}
                                            onChange={(e) => kunjunganForm.setData('caramasuk', e.target.value)}
                                            className={riltInputClass}
                                        >
                                            {CARA_MASUK_OPTIONS.map((opt) => (
                                                <option key={opt.value} value={opt.value}>
                                                    {opt.label}
                                                </option>
                                            ))}
                                        </select>
                                    </FormField>
                                </div>

                                {/* JKN Reference & SEP */}
                                {kunjunganForm.data.jenispasien === 'JKN' && (
                                    <div className="space-y-3 rounded-lg border border-slate-200 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                                        <div className="flex flex-wrap items-center gap-4 text-xs font-semibold">
                                            <label className="flex cursor-pointer items-center gap-1.5">
                                                <input
                                                    type="radio"
                                                    checked={kunjunganForm.data.sumber_referensi === 'rujukan'}
                                                    onChange={() =>
                                                        kunjunganForm.setData('sumber_referensi', 'rujukan')
                                                    }
                                                />
                                                Pakai Nomor Rujukan
                                            </label>
                                            <label className="flex cursor-pointer items-center gap-1.5">
                                                <input
                                                    type="radio"
                                                    checked={kunjunganForm.data.sumber_referensi === 'surat_kontrol'}
                                                    onChange={() =>
                                                        kunjunganForm.setData('sumber_referensi', 'surat_kontrol')
                                                    }
                                                />
                                                Pakai Surat Kontrol / SPRI
                                            </label>
                                        </div>

                                        {kunjunganForm.data.sumber_referensi === 'rujukan' ? (
                                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                                <FormField label="Asal Rujukan">
                                                    <select
                                                        value={kunjunganForm.data.asal_rujukan}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('asal_rujukan', e.target.value)
                                                        }
                                                        className={riltInputClass}
                                                    >
                                                        <option value="1">Faskes 1 (Puskesmas/Klinik)</option>
                                                        <option value="2">Faskes 2 (RS Lain)</option>
                                                    </select>
                                                </FormField>
                                                <div className="sm:col-span-2">
                                                    <FormField label="Nomor Rujukan" error={kunjunganForm.errors.no_rujukan}>
                                                        <div className="flex gap-1.5">
                                                            <input
                                                                type="text"
                                                                value={kunjunganForm.data.no_rujukan}
                                                                onChange={(e) =>
                                                                    kunjunganForm.setData('no_rujukan', e.target.value)
                                                                }
                                                                className={riltInputClass}
                                                            />
                                                            <button
                                                                type="button"
                                                                onClick={handleCariRujukan}
                                                                disabled={searchingRujukan}
                                                                className={riltButtonSecondaryClass}
                                                            >
                                                                {searchingRujukan ? '...' : 'Cari VClaim'}
                                                            </button>
                                                        </div>
                                                    </FormField>
                                                </div>
                                            </div>
                                        ) : (
                                            <FormField label="Nomor Surat Kontrol / SPRI" error={kunjunganForm.errors.no_surat}>
                                                <div className="flex gap-1.5">
                                                    <input
                                                        type="text"
                                                        value={kunjunganForm.data.no_surat}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('no_surat', e.target.value)
                                                        }
                                                        className={riltInputClass}
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={handleCariSurkon}
                                                        disabled={searchingSurkon}
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        {searchingSurkon ? '...' : 'Cari Surkon'}
                                                    </button>
                                                </div>
                                            </FormField>
                                        )}

                                        {rujukanResults.length > 0 && (
                                            <div className="space-y-1 rounded border border-slate-200 bg-white p-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                                {rujukanResults.map((r, idx) => (
                                                    <button
                                                        key={idx}
                                                        type="button"
                                                        onClick={() => {
                                                            kunjunganForm.setData((prev) => ({
                                                                ...prev,
                                                                no_rujukan: r.noKunjungan,
                                                                diagnosa: prev.diagnosa || r.diagnosaKode,
                                                            }));
                                                            setRujukanResults([]);
                                                        }}
                                                        className="block w-full cursor-pointer rounded p-1.5 text-left hover:bg-teal-50 dark:hover:bg-teal-950/30"
                                                    >
                                                        <span className="font-mono font-semibold">{r.noKunjungan}</span> •{' '}
                                                        {r.tglKunjungan} • {r.poliNama} ({r.ppkNama})
                                                    </button>
                                                ))}
                                            </div>
                                        )}

                                        {surkonResults.length > 0 && (
                                            <div className="space-y-1 rounded border border-slate-200 bg-white p-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                                {surkonResults.map((s, idx) => (
                                                    <button
                                                        key={idx}
                                                        type="button"
                                                        onClick={() => {
                                                            kunjunganForm.setData('no_surat', s.noSuratKontrol);
                                                            setSurkonResults([]);
                                                        }}
                                                        className="block w-full cursor-pointer rounded p-1.5 text-left hover:bg-teal-50 dark:hover:bg-teal-950/30"
                                                    >
                                                        <span className="font-mono font-semibold">{s.noSuratKontrol}</span> •{' '}
                                                        {s.tglRencanaKontrol} • {s.namaPoliTujuan} ({s.namaDokter})
                                                    </button>
                                                ))}
                                            </div>
                                        )}

                                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <FormField label="Diagnosa Awal (ICD-10)" error={kunjunganForm.errors.diagnosa}>
                                                <div className="flex gap-1.5">
                                                    <input
                                                        type="text"
                                                        value={kunjunganForm.data.diagnosa}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('diagnosa', e.target.value)
                                                        }
                                                        placeholder="Ketik kode/nama diagnosa..."
                                                        className={riltInputClass}
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={handleCariDiagnosa}
                                                        disabled={searchingDiagnosa}
                                                        className={riltButtonSecondaryClass}
                                                    >
                                                        {searchingDiagnosa ? '...' : 'ICD-10'}
                                                    </button>
                                                </div>
                                            </FormField>
                                            <FormField label="Nomor SEP" error={kunjunganForm.errors.sep}>
                                                <input
                                                    type="text"
                                                    value={kunjunganForm.data.sep}
                                                    onChange={(e) => kunjunganForm.setData('sep', e.target.value)}
                                                    placeholder="Otomatis terisi jika Buat SEP dicentang"
                                                    className={riltInputClass}
                                                />
                                            </FormField>
                                        </div>

                                        {diagnosaResults.length > 0 && (
                                            <div className="max-h-40 overflow-y-auto rounded border border-slate-200 bg-white p-2 text-xs dark:border-slate-700 dark:bg-slate-900">
                                                {diagnosaResults.map((d) => (
                                                    <button
                                                        key={d.kode}
                                                        type="button"
                                                        onClick={() => {
                                                            kunjunganForm.setData('diagnosa', d.kode);
                                                            setDiagnosaResults([]);
                                                        }}
                                                        className="block w-full cursor-pointer rounded p-1.5 text-left hover:bg-teal-50 dark:hover:bg-teal-950/30"
                                                    >
                                                        <span className="font-mono font-semibold">{d.kode}</span> — {d.nama}
                                                    </button>
                                                ))}
                                            </div>
                                        )}

                                        <label className="flex cursor-pointer items-center gap-2 text-xs font-semibold text-teal-700 dark:text-teal-300">
                                            <input
                                                type="checkbox"
                                                checked={kunjunganForm.data.buat_sep}
                                                onChange={(e) =>
                                                    kunjunganForm.setData('buat_sep', e.target.checked)
                                                }
                                            />
                                            Buat SEP Baru Sekaligus di VClaim saat Simpan
                                        </label>

                                        {kunjunganForm.data.buat_sep && (
                                            <div className="grid grid-cols-1 gap-3 border-t border-slate-200 pt-3 sm:grid-cols-3 dark:border-slate-700">
                                                <FormField label="Tujuan Kunjungan">
                                                    <select
                                                        value={kunjunganForm.data.sep_tujuan_kunj}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('sep_tujuan_kunj', e.target.value)
                                                        }
                                                        className={riltInputClass}
                                                    >
                                                        <option value="0">0 - Normal</option>
                                                        <option value="1">1 - Prosedur</option>
                                                        <option value="2">2 - Konsul Dokter</option>
                                                    </select>
                                                </FormField>
                                                <FormField label="Assesment Pelayanan">
                                                    <select
                                                        value={kunjunganForm.data.sep_assesment_pel}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('sep_assesment_pel', e.target.value)
                                                        }
                                                        className={riltInputClass}
                                                    >
                                                        <option value="">Kosong (Normal)</option>
                                                        <option value="1">1 - Poli spesialis tidak tersedia</option>
                                                        <option value="2">2 - Jam poli telah berakhir</option>
                                                        <option value="3">3 - Dokter tidak praktek</option>
                                                        <option value="4">4 - Atas instruksi RS</option>
                                                        <option value="5">5 - Tujuan Kontrol</option>
                                                    </select>
                                                </FormField>
                                                <FormField label="Catatan SEP">
                                                    <input
                                                        type="text"
                                                        value={kunjunganForm.data.sep_catatan}
                                                        onChange={(e) =>
                                                            kunjunganForm.setData('sep_catatan', e.target.value)
                                                        }
                                                        className={riltInputClass}
                                                    />
                                                </FormField>
                                            </div>
                                        )}
                                    </div>
                                )}

                                {/* Flags & Submit */}
                                <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-3 dark:border-slate-800">
                                    <div className="flex flex-wrap items-center gap-4 text-xs font-medium">
                                        <label className="flex cursor-pointer items-center gap-1.5">
                                            <input
                                                type="checkbox"
                                                checked={kunjunganForm.data.frista}
                                                onChange={(e) => kunjunganForm.setData('frista', e.target.checked)}
                                            />
                                            Frista
                                        </label>
                                        <label className="flex cursor-pointer items-center gap-1.5">
                                            <input
                                                type="checkbox"
                                                checked={kunjunganForm.data.fingerprint}
                                                onChange={(e) =>
                                                    kunjunganForm.setData('fingerprint', e.target.checked)
                                                }
                                            />
                                            Fingerprint
                                        </label>
                                        <label className="flex cursor-pointer items-center gap-1.5">
                                            <input
                                                type="checkbox"
                                                checked={kunjunganForm.data.kessan}
                                                onChange={(e) => kunjunganForm.setData('kessan', e.target.checked)}
                                            />
                                            KESSAN
                                        </label>
                                    </div>

                                    <button
                                        type="submit"
                                        disabled={kunjunganForm.processing}
                                        className={riltButtonPrimaryClass}
                                    >
                                        {kunjunganForm.processing
                                            ? 'Menyimpan...'
                                            : kunjungan
                                              ? 'Perbarui Antrian & Kunjungan'
                                              : 'Simpan & Daftarkan Kunjungan'}
                                    </button>
                                </div>
                            </form>
                        </PageCard>
                    </div>

                    {/* 6, 7, 8: CPPT, Layanan, Nota (when kunjungan exists) */}
                    {kunjungan && (
                        <>
                            <div id="cppt" className={activeMobileTab === 'cppt' ? 'block' : 'hidden lg:block'}>
                                <PageCard title="6. Ringkasan CPPT / Asesmen Rajal">
                                    {asesmenRajal ? (
                                        <div className="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                                            <div>
                                                <div className="text-slate-500">Keluhan Utama</div>
                                                <div>{asesmenRajal.keluhan_utama || '-'}</div>
                                            </div>
                                            <div>
                                                <div className="text-slate-500">Diagnosa (ICD-10)</div>
                                                <div>
                                                    {asesmenRajal.diagnosa || '-'} ({asesmenRajal.icd10 || '-'})
                                                </div>
                                            </div>
                                            <div>
                                                <div className="text-slate-500">Tindakan (ICD-9)</div>
                                                <div>
                                                    {asesmenRajal.tindakan_medis || '-'} ({asesmenRajal.icd9 || '-'})
                                                </div>
                                            </div>
                                            <div>
                                                <div className="text-slate-500">PIC Perawat / Dokter</div>
                                                <div>
                                                    {asesmenRajal.pic_perawat || '-'} / {asesmenRajal.pic_dokter || '-'}
                                                </div>
                                            </div>
                                        </div>
                                    ) : (
                                        <p className="text-xs text-slate-500">Belum ada data asesmen rajal.</p>
                                    )}
                                </PageCard>
                            </div>

                            <div id="layanan" className={activeMobileTab === 'layanan' ? 'block' : 'hidden lg:block'}>
                                <PageCard title="7. Layanan & Tindakan">
                                    {kunjungan.layanans.length === 0 ? (
                                        <p className="text-xs text-slate-500">Belum ada layanan/tindakan tercatat.</p>
                                    ) : (
                                        <table className="w-full text-left text-xs">
                                            <thead className="border-b border-slate-200 bg-slate-50 text-[11px] uppercase dark:border-slate-800 dark:bg-slate-800">
                                                <tr>
                                                    <th className="px-3 py-2">Nama Layanan</th>
                                                    <th className="px-3 py-2">Klasifikasi</th>
                                                    <th className="px-3 py-2 text-right">Qty</th>
                                                    <th className="px-3 py-2 text-right">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                                {kunjungan.layanans.map((l) => (
                                                    <tr key={l.id}>
                                                        <td className="px-3 py-2 font-medium">{l.nama}</td>
                                                        <td className="px-3 py-2 text-slate-500">{l.klasifikasi || '-'}</td>
                                                        <td className="px-3 py-2 text-right">{l.jumlah}</td>
                                                        <td className="px-3 py-2 text-right font-semibold">
                                                            {formatRupiah(l.subtotal)}
                                                        </td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    )}
                                </PageCard>
                            </div>

                            <div id="nota" className={activeMobileTab === 'nota' ? 'block' : 'hidden lg:block'}>
                                <PageCard
                                    title="8. Nota Pembayaran Pasien"
                                    actions={
                                        <a
                                            href={kunjungan.nota_url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className={riltButtonSecondaryClass}
                                        >
                                            Buka di Tab Baru
                                        </a>
                                    }
                                >
                                    <iframe
                                        src={kunjungan.nota_url}
                                        title="Nota Pembayaran"
                                        className="h-[460px] w-full rounded-lg border border-slate-200 dark:border-slate-800"
                                    />
                                </PageCard>
                            </div>
                        </>
                    )}
                </div>
            </div>

            {/* Mobile Sticky Bottom Action Bar */}
            <div className="fixed inset-x-0 bottom-0 z-30 flex items-center gap-2 border-t-2 border-slate-200 bg-white/95 px-3 pt-2.5 pb-[max(0.625rem,env(safe-area-inset-bottom))] shadow-[0_-4px_12px_rgba(15,23,42,0.08)] backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900/95 lg:hidden">
                <Link
                    href={`/rilt/rajal/pendaftaran?tanggalperiksa=${antrian.tanggalperiksa || ''}`}
                    className="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                >
                    Kembali
                </Link>

                {antrian.taskid === 0 && (
                    <button
                        type="button"
                        onClick={() =>
                            handleActionPost(
                                `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/checkin`,
                                'Check-in / Hadir',
                            )
                        }
                        className="inline-flex min-h-10 flex-1 cursor-pointer items-center justify-center rounded-lg bg-teal-600 px-3 text-xs font-medium text-white"
                    >
                        Check-in
                    </button>
                )}

                {(antrian.taskid === 1 || antrian.taskid === 2) && (
                    <button
                        type="button"
                        onClick={() =>
                            handleActionPost(
                                `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/panggil`,
                                'Panggil Pendaftaran',
                            )
                        }
                        className="inline-flex min-h-10 flex-1 cursor-pointer items-center justify-center rounded-lg bg-teal-600 px-3 text-xs font-medium text-white"
                    >
                        Panggil
                    </button>
                )}

                {antrian.taskid === 2 && kunjungan && (
                    <button
                        type="button"
                        onClick={() => {
                            if (window.confirm('Selesaikan pendaftaran dan kirim Task ID 3?')) {
                                handleActionPost(
                                    `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/selesai`,
                                    'Selesai Pendaftaran',
                                );
                            }
                        }}
                        className="inline-flex min-h-10 flex-1 cursor-pointer items-center justify-center rounded-lg bg-emerald-600 px-3 text-xs font-medium text-white"
                    >
                        Selesai
                    </button>
                )}

                {antrian.taskid !== 99 && (
                    <button
                        type="button"
                        onClick={() => setBatalModalOpen(true)}
                        className="inline-flex min-h-10 flex-1 cursor-pointer items-center justify-center rounded-lg border border-rose-300 bg-rose-50 px-3 text-xs font-medium text-rose-700 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200"
                    >
                        Batal
                    </button>
                )}
            </div>

            {/* Modal Tambah / Edit Pasien */}
            <Modal
                open={pasienModalOpen}
                onClose={() => setPasienModalOpen(false)}
                title={pasien ? `Edit Pasien (${pasien.norm})` : 'Tambah Pasien Baru'}
                size="lg"
                footer={
                    <>
                        <button
                            type="button"
                            onClick={() => setPasienModalOpen(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            onClick={handleSubmitPasienBaru}
                            disabled={pasienForm.processing}
                            className={riltButtonPrimaryClass}
                        >
                            {pasienForm.processing ? 'Menyimpan...' : 'Simpan Pasien'}
                        </button>
                    </>
                }
            >
                <form onSubmit={handleSubmitPasienBaru} className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <FormField label="No RM (kosongkan untuk otomatis)" error={pasienForm.errors.norm}>
                        <input
                            type="text"
                            value={pasienForm.data.norm}
                            onChange={(e) => pasienForm.setData('norm', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="Nama Lengkap" required error={pasienForm.errors.nama}>
                        <input
                            type="text"
                            value={pasienForm.data.nama}
                            onChange={(e) => pasienForm.setData('nama', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="NIK (16 digit)" error={pasienForm.errors.nik}>
                        <input
                            type="text"
                            value={pasienForm.data.nik}
                            onChange={(e) => pasienForm.setData('nik', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="No Kartu BPJS" error={pasienForm.errors.nomorkartu}>
                        <input
                            type="text"
                            value={pasienForm.data.nomorkartu}
                            onChange={(e) => pasienForm.setData('nomorkartu', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="Tanggal Lahir" required error={pasienForm.errors.tgl_lahir}>
                        <input
                            type="date"
                            value={pasienForm.data.tgl_lahir}
                            onChange={(e) => pasienForm.setData('tgl_lahir', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="Jenis Kelamin" required error={kunjunganForm.errors.gender}>
                        <select
                            value={pasienForm.data.gender}
                            onChange={(e) => pasienForm.setData('gender', e.target.value as 'L' | 'P')}
                            className={riltInputClass}
                        >
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </FormField>
                    <FormField label="No HP" error={pasienForm.errors.nohp}>
                        <input
                            type="text"
                            value={pasienForm.data.nohp}
                            onChange={(e) => pasienForm.setData('nohp', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                    <FormField label="Alamat" error={pasienForm.errors.alamat}>
                        <input
                            type="text"
                            value={pasienForm.data.alamat}
                            onChange={(e) => pasienForm.setData('alamat', e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                </form>
            </Modal>

            {/* Modal Konfirmasi Batal */}
            <Modal
                open={batalModalOpen}
                onClose={() => setBatalModalOpen(false)}
                title="Konfirmasi Pembatalan Antrian"
                subtitle={`Kodebooking: ${antrian.kodebooking}`}
                size="md"
                footer={
                    <>
                        <button
                            type="button"
                            onClick={() => setBatalModalOpen(false)}
                            className={riltButtonSecondaryClass}
                        >
                            Tutup
                        </button>
                        <a
                            href={whatsappBatalUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className={riltButtonSecondaryClass}
                        >
                            Kirim Info WA
                        </a>
                        <button
                            type="button"
                            onClick={() =>
                                router.post(
                                    `/rilt/rajal/pendaftaran/proses/${antrian.kodebooking}/batal`,
                                    { alasan_batal: alasanBatal },
                                    {
                                        onSuccess: () => {
                                            setBatalModalOpen(false);
                                            showRiltToast('success', 'Antrian berhasil dibatalkan.');
                                        },
                                    },
                                )
                            }
                            className="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-rose-500"
                        >
                            Ya, Batalkan Antrian
                        </button>
                    </>
                }
            >
                <div className="space-y-3 text-xs">
                    <div className="rounded-lg border border-rose-200 bg-rose-50 p-3 text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        Status Antrian {kunjungan ? 'dan Kunjungan' : ''} akan diubah menjadi{' '}
                        <strong>Batal (99)</strong>
                        {antrian.bridgingantrian ? ' serta dikirim pembatalan ke Antrean BPJS' : ''}.
                    </div>
                    <FormField label="Alasan Pembatalan">
                        <textarea
                            rows={3}
                            value={alasanBatal}
                            onChange={(e) => setAlasanBatal(e.target.value)}
                            className={riltInputClass}
                        />
                    </FormField>
                </div>
            </Modal>
        </AppLayout>
    );
}
