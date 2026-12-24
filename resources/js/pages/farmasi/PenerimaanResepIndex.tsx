import { Head, router } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface ResepRow {
    id: number;
    kode: string;
    kodebooking: string | null;
    waktu: string | null;
    tgl_masuk: string | null;
    norm: string;
    nama: string;
    unit: string;
    unit_jenis: string;
    jaminan: string;
    sep: string;
    dokter: string;
    status: string;
    jenis_resep: string;
    iterasi: number;
    iterasi_ke: number;
    iterasi_terpakai: number;
    taskid: number | null;
    items_count: number;
    tebus_luar_count: number;
    sebagian_count: number;
    total_biaya_obat: number;
    is_verified: boolean;
    is_tertelaah: boolean;
    satusehat_synced: boolean;
    status_telaah: string | null;
    pio_diberikan: boolean;
    pic: string;
}

interface KemoterapiRow {
    id: number;
    kode: string;
    waktu: string | null;
    norm: string;
    nama: string;
    regimen: string | null;
    siklus_ke: number | null;
    status: string;
    status_label: string;
    stok_dipotong: boolean;
    satusehat_synced: boolean;
    items: string[];
}

interface BmhpRow {
    id: number;
    waktu: string | null;
    norm: string;
    nama_pasien: string;
    unit: string;
    depo: string;
    nama: string;
    jumlah: number;
    subtotal: number;
    obat_id: number | null;
    ditelaah: boolean;
    ditelaah_oleh: string | null;
    pelaksana: string | null;
}

interface AntrianRow {
    id: number;
    nomorantrean: string;
    kodebooking: string;
    norm: string;
    nama: string;
    taskid: number;
    poli: string;
    dokter: string;
    jenispasien: string;
    has_kunjungan: boolean;
    resep_kode: string | null;
}

interface ObatItem {
    id: number | string | null;
    nama: string;
    frekuensi: string;
    waktu: string;
    harga: number;
    jumlah: number;
    jumlah_diminta?: number;
    status_serah?: string;
    keterangan: string;
    alasan_tidak_diberikan?: string;
    is_racikan: boolean;
    kelompok_racikan: string;
    nama_racikan: string;
    bentuk_racikan: string;
    jumlah_racikan: string | number;
}

interface TelaahData {
    status_telaah: string;
    adm_kejelasan_tulisan: boolean;
    adm_identitas_pasien: boolean;
    adm_identitas_dokter: boolean;
    adm_tanggal_resep: boolean;
    far_bentuk_sediaan: boolean;
    far_kekuatan_dosis: boolean;
    far_jumlah_obat: boolean;
    far_stabilitas_kompatibilitas: boolean;
    kli_tepat_indikasi: boolean;
    kli_tepat_dosis: boolean;
    kli_aturan_penggunaan: boolean;
    kli_duplikasi_obat: boolean;
    kli_alergi_obat: boolean;
    kli_interaksi_obat: boolean;
    kli_kontraindikasi: boolean;
    catatan_telaah: string;
    pio_diberikan: boolean;
    pio_materi: string;
}

interface Props {
    rows: {
        data: ResepRow[];
        total: number;
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        links: { url: string | null; label: string; active: boolean }[];
    };
    summary: { belum: number; proses: number; sudah: number; synced: number };
    kemoterapis: KemoterapiRow[];
    bmhps: BmhpRow[];
    antrianRajals: AntrianRow[];
    alertResepBaru: { id: number; kode: string; nama: string; dokter: string; waktu: string | null } | null;
    apotekers: { id: number; nama: string; idpractitioner: string | null }[];
    frekuensiOptions: string[];
    waktuOptions: string[];
    filters: {
        tanggalperiksa: string;
        unitType: string;
        status: string;
        jenis_resep: string;
        satusehat: string;
        search: string;
        per_page: number;
        tab: string;
        all_time: boolean;
    };
}

const rp = (n: number) => `Rp ${Math.round(n || 0).toLocaleString('id-ID')}`;

const defaultTelaah = (): TelaahData => ({
    status_telaah: 'Sesuai',
    adm_kejelasan_tulisan: true,
    adm_identitas_pasien: true,
    adm_identitas_dokter: true,
    adm_tanggal_resep: true,
    far_bentuk_sediaan: true,
    far_kekuatan_dosis: true,
    far_jumlah_obat: true,
    far_stabilitas_kompatibilitas: true,
    kli_tepat_indikasi: true,
    kli_tepat_dosis: true,
    kli_aturan_penggunaan: true,
    kli_duplikasi_obat: true,
    kli_alergi_obat: true,
    kli_interaksi_obat: true,
    kli_kontraindikasi: true,
    catatan_telaah: '',
    pio_diberikan: false,
    pio_materi: '',
});

const emptyObatItem = (): ObatItem => ({
    id: null,
    nama: '',
    frekuensi: '',
    waktu: '',
    harga: 0,
    jumlah: 1,
    jumlah_diminta: 1,
    status_serah: 'diberikan',
    keterangan: '',
    alasan_tidak_diberikan: '',
    is_racikan: false,
    kelompok_racikan: '',
    nama_racikan: '',
    bentuk_racikan: 'Puyer',
    jumlah_racikan: '',
});

const TASKID_LABELS: Record<number, [string, string]> = {
    0: ['0. Belum Checkin', 'bg-slate-200 text-slate-700'],
    1: ['1. Menunggu Daftar', 'bg-amber-100 text-amber-800'],
    2: ['2. Proses Daftar', 'bg-sky-100 text-sky-800'],
    3: ['3. Menunggu Poli', 'bg-amber-100 text-amber-800'],
    4: ['4. Pelayanan Poli', 'bg-sky-100 text-sky-800'],
    5: ['5. Tunggu Farmasi', 'bg-amber-100 text-amber-800'],
    6: ['6. Racik Obat', 'bg-indigo-100 text-indigo-800'],
    7: ['7. Selesai', 'bg-emerald-100 text-emerald-800'],
};

const ADM_FIELDS: [keyof TelaahData, string][] = [
    ['adm_kejelasan_tulisan', 'Kejelasan tulisan resep'],
    ['adm_identitas_pasien', 'Identitas pasien lengkap'],
    ['adm_identitas_dokter', 'Identitas & SIP dokter'],
    ['adm_tanggal_resep', 'Tanggal resep'],
];

const FAR_FIELDS: [keyof TelaahData, string][] = [
    ['far_bentuk_sediaan', 'Bentuk sediaan'],
    ['far_kekuatan_dosis', 'Kekuatan & dosis'],
    ['far_jumlah_obat', 'Jumlah obat'],
    ['far_stabilitas_kompatibilitas', 'Stabilitas & kompatibilitas'],
];

const KLI_FIELDS: [keyof TelaahData, string][] = [
    ['kli_tepat_indikasi', 'Tepat indikasi'],
    ['kli_tepat_dosis', 'Tepat dosis'],
    ['kli_aturan_penggunaan', 'Aturan & cara pakai'],
    ['kli_duplikasi_obat', 'Bebas duplikasi obat'],
    ['kli_alergi_obat', 'Bebas alergi obat'],
    ['kli_interaksi_obat', 'Bebas interaksi obat'],
    ['kli_kontraindikasi', 'Bebas kontraindikasi'],
];

export default function PenerimaanResepIndex({
    rows,
    summary,
    kemoterapis,
    bmhps,
    antrianRajals,
    alertResepBaru: initialAlert,
    apotekers,
    frekuensiOptions,
    waktuOptions,
    filters,
}: Props) {
    const [audioMuted, setAudioMuted] = useState(false);
    const [alertResep, setAlertResep] = useState(initialAlert);
    const lastAlertIdRef = useRef<number | null>(initialAlert?.id ?? null);
    const audioRef = useRef<HTMLAudioElement | null>(null);
    const [showAntrian, setShowAntrian] = useState(false);

    // Search input local state
    const [searchText, setSearchText] = useState(filters.search);

    // Modal Print Preview
    const [printResep, setPrintResep] = useState<ResepRow | null>(null);

    // Modal Iterasi
    const [showIterasi, setShowIterasi] = useState(false);
    const [iterasiQuery, setIterasiQuery] = useState('');
    const [iterasiList, setIterasiList] = useState<any[]>([]);

    // Modal Riwayat Resep
    const [showRiwayat, setShowRiwayat] = useState(false);
    const [riwayatQuery, setRiwayatQuery] = useState('');
    const [riwayatList, setRiwayatList] = useState<any[]>([]);

    // Modal Mapping KFA
    const [showKfaModal, setShowKfaModal] = useState(false);
    const [kfaItems, setKfaItems] = useState<{
        obat_id: number;
        nama: string;
        kode_kfa: string;
        nama_kfa: string;
        bentuk_sediaan_kode: string;
        bentuk_sediaan_nama: string;
        searching?: boolean;
        error?: string | null;
        results?: { code: string; term: string; term_id: string; tag: string; dosage_form_code: string; dosage_form_name: string }[];
    }[]>([]);

    // Modal Verifikasi, Telaah & Penyerahan
    const [showEdit, setShowEdit] = useState(false);
    const [loadingDetail, setLoadingDetail] = useState(false);
    const [busy, setBusy] = useState(false);
    const [editHeader, setEditHeader] = useState<any>(null);
    const [apotekerId, setApotekerId] = useState<string | number>('');
    const [penerimaObat, setPenerimaObat] = useState('');
    const [catatanPio, setCatatanPio] = useState('');
    const [catatanResepDokter, setCatatanResepDokter] = useState('');
    const [skipPotongStok, setSkipPotongStok] = useState(false);
    const [dokterItems, setDokterItems] = useState<ObatItem[]>([]);
    const [dispenseItems, setDispenseItems] = useState<ObatItem[]>([]);
    const [telaah, setTelaah] = useState<TelaahData>(defaultTelaah());
    const [obatSuggestions, setObatSuggestions] = useState<{ idx: number; scope: 'dokter' | 'dispense'; items: any[] } | null>(null);

    useEffect(() => {
        setAlertResep(initialAlert);
    }, [initialAlert]);

    // Polling resep baru tiap 10 detik
    useEffect(() => {
        const timer = window.setInterval(async () => {
            if (showEdit || !filters.tanggalperiksa) return;
            try {
                const res = await fetch(`/rilt/farmasi/penerimaan-resep/poll?tanggal=${encodeURIComponent(filters.tanggalperiksa)}`);
                if (!res.ok) return;
                const data = await res.json();
                if (data.latest) {
                    setAlertResep(data.latest);
                    if (lastAlertIdRef.current !== null && data.latest.id !== lastAlertIdRef.current) {
                        if (!audioMuted && audioRef.current) {
                            audioRef.current.currentTime = 0;
                            audioRef.current.play().catch(() => {});
                        }
                        if ('Notification' in window && Notification.permission === 'granted') {
                            new Notification('Resep Obat Baru Masuk!', {
                                body: `Resep ${data.latest.kode} - ${data.latest.nama} dari ${data.latest.dokter}.`,
                                tag: `farmasi-resep-${data.latest.kode}`,
                            });
                        }
                        showRiltToast('info', `Resep baru masuk: ${data.latest.nama} (${data.latest.kode})`);
                    }
                    lastAlertIdRef.current = data.latest.id;
                } else {
                    setAlertResep(null);
                }
            } catch {
                // ignore transient network errors
            }
        }, 10000);
        return () => window.clearInterval(timer);
    }, [showEdit, audioMuted, filters.tanggalperiksa]);

    const visit = (next: Partial<Props['filters']>) => {
        router.get('/rilt/farmasi/penerimaan-resep', { ...filters, ...next }, { preserveState: true, preserveScroll: true, replace: true });
    };

    const enableDesktopNotif = () => {
        if (!('Notification' in window)) {
            showRiltToast('warning', `Browser tidak mendukung Notification API (secureContext: ${window.isSecureContext ? 'ya' : 'tidak'}).`);
            return;
        }
        if (Notification.permission === 'granted') {
            new Notification('Notifikasi Farmasi Aktif', {
                body: 'Notifikasi desktop untuk order resep baru sudah aktif.',
                tag: 'farmasi-notif-test',
            });
            showRiltToast('success', 'Notifikasi desktop aktif (test notifikasi dikirim).');
            return;
        }
        if (Notification.permission === 'denied') {
            showRiltToast('warning', `Status izin saat ini: denied (secureContext: ${window.isSecureContext ? 'ya' : 'tidak'}). Reset izin Notifications di pengaturan situs browser lalu muat ulang.`);
            return;
        }
        Notification.requestPermission().then((p) => {
            if (p === 'granted') {
                new Notification('Notifikasi Farmasi Aktif', {
                    body: 'Notifikasi desktop untuk order resep baru sudah aktif.',
                    tag: 'farmasi-notif-test',
                });
                showRiltToast('success', 'Notifikasi desktop diaktifkan.');
            } else {
                showRiltToast('warning', `Izin notifikasi: ${p} (secureContext: ${window.isSecureContext ? 'ya' : 'tidak'}). Pastikan HTTPS/flag aktif dan browser sudah di-relaunch.`);
            }
        }).catch(() => {
            showRiltToast('error', 'Gagal meminta izin notifikasi desktop.');
        });
    };

    const openEdit = async (row: ResepRow) => {
        setShowEdit(true);
        setLoadingDetail(true);
        setObatSuggestions(null);
        try {
            const res = await fetch(`/rilt/farmasi/penerimaan-resep/${row.id}/detail`);
            const data = await res.json();
            setEditHeader(data.header);
            setApotekerId(data.apoteker_id ?? '');
            setPenerimaObat(data.penerima_obat ?? row.nama);
            setCatatanPio(data.catatan_pio ?? '');
            setCatatanResepDokter(data.header.catatan_resep ?? '');
            setSkipPotongStok(false);
            setDokterItems(data.resepObatDokter?.length ? data.resepObatDokter : []);
            setDispenseItems(data.resepObat?.length ? data.resepObat : [emptyObatItem()]);
            setTelaah(data.telaah ? {
                ...defaultTelaah(),
                ...data.telaah,
                catatan_telaah: data.telaah.catatan_telaah ?? '',
                pio_materi: data.telaah.pio_materi ?? '',
            } : defaultTelaah());
        } catch {
            showRiltToast('error', 'Gagal memuat detail resep.');
            setShowEdit(false);
        } finally {
            setLoadingDetail(false);
        }
    };

    const searchObat = async (q: string, idx: number, scope: 'dokter' | 'dispense') => {
        if (q.trim().length < 2) {
            setObatSuggestions(null);
            return;
        }
        try {
            const res = await fetch(`/rilt/farmasi/cari-obat?q=${encodeURIComponent(q)}`);
            const items = await res.json();
            setObatSuggestions({ idx, scope, items });
        } catch {
            setObatSuggestions(null);
        }
    };

    const pickObat = (o: any, idx: number, scope: 'dokter' | 'dispense') => {
        const updater = (prev: ObatItem[]) => prev.map((it, i) => i === idx ? {
            ...it,
            id: o.id,
            nama: o.nama,
            harga: Number(o.harga_jual || 0),
        } : it);
        if (scope === 'dokter') setDokterItems(updater);
        else setDispenseItems(updater);
        setObatSuggestions(null);
    };

    const salinDokterKeDispensing = () => {
        if (dokterItems.length === 0) return;
        setDispenseItems(dokterItems.map((d) => ({
            ...d,
            jumlah_diminta: d.jumlah,
            status_serah: 'diberikan',
            alasan_tidak_diberikan: '',
        })));
        showRiltToast('success', 'Daftar resep dokter disalin ke dispensing farmasi.');
    };

    const submitVerifikasi = (e: React.FormEvent) => {
        e.preventDefault();
        if (!editHeader) return;
        setBusy(true);
        router.post(`/rilt/farmasi/penerimaan-resep/${editHeader.id}/simpan-verifikasi`, {
            apoteker_id: apotekerId ? Number(apotekerId) : null,
            penerima_obat: penerimaObat,
            catatan_pio: catatanPio,
            catatan_resep_dokter: catatanResepDokter,
            skipPotongStok,
            resepObatDokter: dokterItems,
            resepObat: dispenseItems,
            telaah,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                setShowEdit(false);
                showRiltToast('success', 'Verifikasi, dispensing & telaah resep tersimpan.');
            },
            onFinish: () => setBusy(false),
        });
    };

    const loadIterasi = async (q = '') => {
        setShowIterasi(true);
        const res = await fetch(`/rilt/farmasi/penerimaan-resep/iterasi?q=${encodeURIComponent(q)}`);
        setIterasiList(await res.json());
    };

    const prosesIterasi = (id: number, nama: string) => {
        if (!confirm(`Proses pengambilan obat iterasi untuk ${nama}?`)) return;
        router.post(`/rilt/farmasi/penerimaan-resep/iterasi/${id}`, {}, {
            preserveScroll: true,
            onSuccess: () => {
                setShowIterasi(false);
                showRiltToast('success', 'Resep iterasi berhasil dibuat.');
            },
        });
    };

    const loadRiwayat = async (norm: string, q = '') => {
        setShowRiwayat(true);
        const res = await fetch(`/rilt/farmasi/penerimaan-resep/riwayat/${encodeURIComponent(norm)}?q=${encodeURIComponent(q)}`);
        setRiwayatList(await res.json());
    };

    const openKfaModalFromDispense = () => {
        const list = dispenseItems
            .filter((it) => it.id && it.status_serah !== 'tebus_luar')
            .map((it) => ({
                obat_id: Number(it.id),
                nama: it.nama,
                kode_kfa: '',
                nama_kfa: it.nama,
                bentuk_sediaan_kode: '',
                bentuk_sediaan_nama: '',
                searching: false,
                error: null,
                results: [],
            }));
        if (list.length === 0) {
            showRiltToast('error', 'Pilih minimal 1 obat dari master terlebih dahulu.');
            return;
        }
        setKfaItems(list);
        setShowKfaModal(true);
    };

    const cariKfaItem = async (idx: number) => {
        const q = (kfaItems[idx]?.nama_kfa ?? '').trim();
        if (q.length < 3) {
            setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, error: 'Masukkan minimal 3 huruf pada Nama KFA.', results: [] } : r));
            return;
        }
        setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, searching: true, error: null, results: [] } : r));
        try {
            const res = await fetch(`/rilt/farmasi/penerimaan-resep/cari-kfa?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!res.ok || !data.ok) {
                setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, searching: false, error: data.message || 'Gagal mencari KFA.', results: [] } : r));
                return;
            }
            setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, searching: false, error: data.message || null, results: data.items || [] } : r));
        } catch {
            setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, searching: false, error: 'Gagal menghubungi API Terminologi KFA.', results: [] } : r));
        }
    };

    const pilihKfaResult = (idx: number, item: { code: string; term: string; dosage_form_code: string; dosage_form_name: string }) => {
        setKfaItems((p) => p.map((r, i) => i === idx ? {
            ...r,
            kode_kfa: item.code,
            nama_kfa: item.term,
            bentuk_sediaan_kode: item.dosage_form_code || '',
            bentuk_sediaan_nama: item.dosage_form_name || '',
            results: [],
            error: null,
        } : r));
    };

    const submitKfaMapping = (e: React.FormEvent) => {
        e.preventDefault();
        const valid = kfaItems
            .filter((k) => k.kode_kfa.trim() !== '')
            .map(({ obat_id, kode_kfa, nama_kfa, bentuk_sediaan_kode, bentuk_sediaan_nama }) => ({
                obat_id,
                kode_kfa,
                nama_kfa,
                bentuk_sediaan_kode,
                bentuk_sediaan_nama,
            }));
        if (valid.length === 0) {
            showRiltToast('error', 'Isi minimal 1 kode KFA.');
            return;
        }
        router.post('/rilt/farmasi/penerimaan-resep/mapping-kfa', { items: valid }, {
            preserveScroll: true,
            onSuccess: () => {
                setShowKfaModal(false);
                showRiltToast('success', 'Mapping kode KFA berhasil disimpan.');
            },
        });
    };

    const grandTotalDispense = dispenseItems.reduce((sum, it) => {
        if (it.status_serah === 'tebus_luar') return sum;
        return sum + (Number(it.harga || 0) * Number(it.jumlah || 0));
    }, 0);

    const antrianCounts = {
        total: antrianRajals.length,
        poli: antrianRajals.filter((a) => a.has_kunjungan && [3, 4].includes(a.taskid)).length,
        farmasi: antrianRajals.filter((a) => a.taskid >= 5).length,
        belum: antrianRajals.filter((a) => !a.has_kunjungan || a.taskid < 3).length,
    };

    return (
        <AppLayout
            title="Penerimaan Resep Obat"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Farmasi' }, { label: 'Penerimaan Resep' }]}
        >
            <Head title="Penerimaan Resep Obat" />
            <audio ref={audioRef} src="/rekaman/Airport_Bell.mp3" preload="none" />

            {/* 4 Kotak Ringkasan Filter Cepat */}
            <div className="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
                <button
                    type="button"
                    onClick={() => visit({ status: filters.status === '1' ? '' : '1' })}
                    className={`group rounded-xl border-l-4 p-4 text-left shadow-sm transition ${
                        filters.status === '1'
                            ? 'border-l-amber-500 bg-amber-600 text-white ring-2 ring-amber-400/60'
                            : 'border border-amber-200 border-l-amber-500 bg-white text-slate-800 hover:bg-amber-50/70 dark:border-slate-700 dark:border-l-amber-500 dark:bg-slate-900 dark:text-slate-100'
                    }`}
                >
                    <div className="flex items-center justify-between">
                        <span className={`text-xs font-semibold uppercase tracking-wide ${filters.status === '1' ? 'text-amber-100' : 'text-amber-700 dark:text-amber-400'}`}>1. Order Baru</span>
                        <span className={`rounded-full px-2 py-0.5 text-[10px] font-medium ${filters.status === '1' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300'}`}>Menunggu</span>
                    </div>
                    <div className="mt-1 text-3xl font-bold tabular-nums">{summary.belum}</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ status: filters.status === '2' ? '' : '2' })}
                    className={`group rounded-xl border-l-4 p-4 text-left shadow-sm transition ${
                        filters.status === '2'
                            ? 'border-l-sky-500 bg-sky-600 text-white ring-2 ring-sky-400/60'
                            : 'border border-sky-200 border-l-sky-500 bg-white text-slate-800 hover:bg-sky-50/70 dark:border-slate-700 dark:border-l-sky-500 dark:bg-slate-900 dark:text-slate-100'
                    }`}
                >
                    <div className="flex items-center justify-between">
                        <span className={`text-xs font-semibold uppercase tracking-wide ${filters.status === '2' ? 'text-sky-100' : 'text-sky-700 dark:text-sky-400'}`}>2. Telaah &amp; Racik</span>
                        <span className={`rounded-full px-2 py-0.5 text-[10px] font-medium ${filters.status === '2' ? 'bg-white/20 text-white' : 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-300'}`}>Proses</span>
                    </div>
                    <div className="mt-1 text-3xl font-bold tabular-nums">{summary.proses}</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ status: filters.status === '3' ? '' : '3' })}
                    className={`group rounded-xl border-l-4 p-4 text-left shadow-sm transition ${
                        filters.status === '3'
                            ? 'border-l-emerald-500 bg-emerald-600 text-white ring-2 ring-emerald-400/60'
                            : 'border border-emerald-200 border-l-emerald-500 bg-white text-slate-800 hover:bg-emerald-50/70 dark:border-slate-700 dark:border-l-emerald-500 dark:bg-slate-900 dark:text-slate-100'
                    }`}
                >
                    <div className="flex items-center justify-between">
                        <span className={`text-xs font-semibold uppercase tracking-wide ${filters.status === '3' ? 'text-emerald-100' : 'text-emerald-700 dark:text-emerald-400'}`}>3. Selesai</span>
                        <span className={`rounded-full px-2 py-0.5 text-[10px] font-medium ${filters.status === '3' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'}`}>Diserahkan</span>
                    </div>
                    <div className="mt-1 text-3xl font-bold tabular-nums">{summary.sudah}</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ satusehat: filters.satusehat === 'synced' ? '' : 'synced' })}
                    className={`group rounded-xl border-l-4 p-4 text-left shadow-sm transition ${
                        filters.satusehat === 'synced'
                            ? 'border-l-cyan-500 bg-cyan-600 text-white ring-2 ring-cyan-400/60'
                            : 'border border-cyan-200 border-l-cyan-500 bg-white text-slate-800 hover:bg-cyan-50/70 dark:border-slate-700 dark:border-l-cyan-500 dark:bg-slate-900 dark:text-slate-100'
                    }`}
                >
                    <div className="flex items-center justify-between">
                        <span className={`text-xs font-semibold uppercase tracking-wide ${filters.satusehat === 'synced' ? 'text-cyan-100' : 'text-cyan-700 dark:text-cyan-400'}`}>SatuSehat</span>
                        <span className={`rounded-full px-2 py-0.5 text-[10px] font-medium ${filters.satusehat === 'synced' ? 'bg-white/20 text-white' : 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950 dark:text-cyan-300'}`}>Terkirim</span>
                    </div>
                    <div className="mt-1 text-3xl font-bold tabular-nums">{summary.synced}</div>
                </button>
            </div>

            {/* Banner Notifikasi Resep Baru Masuk */}
            {alertResep && (
                <div className="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <div>
                        <strong className="mr-1">Order Resep Baru Masuk!</strong>
                        Resep atas nama <b>{alertResep.nama}</b> ({alertResep.kode}) dari <b>{alertResep.dokter}</b> pada {alertResep.waktu} menunggu diterima farmasi.
                    </div>
                    <button
                        type="button"
                        onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/${alertResep.id}/terima`, {}, { preserveScroll: true })}
                        className="rounded bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700"
                    >
                        Terima Resep Sekarang
                    </button>
                </div>
            )}

            <PageCard title="Data Penerimaan Resep Obat (Semua Unit)">
                {/* Tabs */}
                <div className="mb-3 flex flex-wrap gap-2 border-b pb-2">
                    <button
                        type="button"
                        onClick={() => visit({ tab: 'resep' })}
                        className={filters.tab === 'resep' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Resep Obat ({rows.total})
                    </button>
                    <button
                        type="button"
                        onClick={() => visit({ tab: 'kemoterapi' })}
                        className={filters.tab === 'kemoterapi' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Resep Kemoterapi ({kemoterapis.length})
                    </button>
                    <button
                        type="button"
                        onClick={() => visit({ tab: 'bmhp' })}
                        className={filters.tab === 'bmhp' ? riltButtonPrimaryClass : riltButtonSecondaryClass}
                    >
                        Pemakaian BMHP Perawat ({bmhps.length})
                    </button>
                </div>

                {/* Toolbar Filter 2 Baris (Lega & Mudah Dipakai) */}
                <div className="mb-4 space-y-2 rounded-lg border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-700 dark:bg-slate-800/40">
                    <div className="flex flex-col gap-2 sm:flex-row">
                        <input
                            type="search"
                            value={searchText}
                            onChange={(e) => setSearchText(e.target.value)}
                            onKeyDown={(e) => e.key === 'Enter' && visit({ search: searchText, all_time: searchText.trim() !== '' })}
                            placeholder="Cari Nama Pasien, No RM, NIK, No Kartu, Kode Booking, atau No Resep (tekan Enter)..."
                            className={`${riltInputClass} flex-1`}
                        />
                        <div className="flex shrink-0 gap-1.5">
                            <button type="button" onClick={() => visit({ search: searchText, all_time: searchText.trim() !== '' })} className={riltButtonPrimaryClass}>Cari</button>
                            <button type="button" onClick={enableDesktopNotif} title="Notifikasi Desktop" className={riltButtonSecondaryClass}>🔔</button>
                            <button type="button" onClick={() => setAudioMuted((m) => !m)} title={audioMuted ? 'Aktifkan Bel' : 'Matikan Bel'} className={riltButtonSecondaryClass}>
                                {audioMuted ? '🔇' : '🔊'}
                            </button>
                            {(filters.search || filters.status || filters.jenis_resep || filters.satusehat || filters.all_time) && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearchText('');
                                        visit({ search: '', status: '', jenis_resep: '', satusehat: '', all_time: false, tanggalperiksa: new Date().toISOString().slice(0, 10) });
                                    }}
                                    title="Reset Semua Filter"
                                    className="rounded-lg border border-red-200 bg-white px-3 text-xs font-medium text-red-600 hover:bg-red-50 dark:border-red-900 dark:bg-slate-900"
                                >
                                    Reset
                                </button>
                            )}
                        </div>
                    </div>
                    <div className="grid grid-cols-2 gap-2 md:grid-cols-5">
                        <input
                            type="date"
                            value={filters.tanggalperiksa}
                            onChange={(e) => visit({ tanggalperiksa: e.target.value, all_time: false })}
                            className={riltInputClass}
                        />
                        <select value={filters.unitType} onChange={(e) => visit({ unitType: e.target.value })} className={riltInputClass}>
                            <option value="all">Semua Unit</option>
                            <option value="rajal">Rawat Jalan</option>
                            <option value="igd">IGD</option>
                            <option value="ranap">Rawat Inap</option>
                        </select>
                        <select value={filters.status} onChange={(e) => visit({ status: e.target.value })} className={riltInputClass}>
                            <option value="">Semua Status</option>
                            <option value="1">1. Order Baru</option>
                            <option value="2">2. Peracikan</option>
                            <option value="3">3. Selesai</option>
                        </select>
                        <select value={filters.jenis_resep} onChange={(e) => visit({ jenis_resep: e.target.value })} className={riltInputClass}>
                            <option value="">Semua Jenis</option>
                            <option value="Non Racikan">Non Racikan</option>
                            <option value="Racikan">Racikan</option>
                        </select>
                        <select value={filters.satusehat} onChange={(e) => visit({ satusehat: e.target.value })} className={riltInputClass}>
                            <option value="">Semua SatuSehat</option>
                            <option value="synced">Sudah Sync</option>
                            <option value="unsynced">Belum Sync</option>
                        </select>
                    </div>
                </div>

                {/* Tab 1: Resep Obat */}
                {filters.tab === 'resep' && (
                    <>
                        <div className="mb-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-300">
                            <div className="flex items-center gap-2">
                                <span>Tampil:</span>
                                <select value={filters.per_page} onChange={(e) => visit({ per_page: Number(e.target.value) })} className="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs dark:border-slate-600 dark:bg-slate-800">
                                    <option value={10}>10</option>
                                    <option value={15}>15</option>
                                    <option value={25}>25</option>
                                    <option value={50}>50</option>
                                </select>
                                <span>
                                    Menampilkan <b>{rows.from ?? 0}</b>–<b>{rows.to ?? 0}</b> dari <b>{rows.total}</b> resep {filters.all_time ? '(semua waktu)' : `pada ${filters.tanggalperiksa}`}
                                </span>
                            </div>
                            <button type="button" onClick={() => loadIterasi()} className="rounded-lg bg-cyan-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-cyan-700">
                                ↻ Ambil Resep Iterasi
                            </button>
                        </div>

                        <ResponsiveTable>
                            <table className="w-full whitespace-nowrap text-left text-xs">
                                <thead>
                                    <tr className="border-b border-slate-200 bg-slate-100 text-[11px] font-semibold uppercase tracking-wide text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                        <th className="p-2.5 text-center">#</th>
                                        <th className="p-2.5">Status</th>
                                        <th className="p-2.5">Action Penyerahan</th>
                                        <th className="p-2.5">Print</th>
                                        <th className="p-2.5">No Resep</th>
                                        <th className="p-2.5">No RM</th>
                                        <th className="p-2.5">Nama Pasien</th>
                                        <th className="p-2.5">Item / Jenis</th>
                                        <th className="p-2.5">Jaminan</th>
                                        <th className="p-2.5">Unit</th>
                                        <th className="p-2.5">SEP</th>
                                        <th className="p-2.5">Waktu Resep</th>
                                        <th className="p-2.5 text-right">Rp. Obat</th>
                                        <th className="p-2.5">PIC</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-700">
                                    {rows.data.map((item, idx) => {
                                        const hasCopyResep = item.tebus_luar_count + item.sebagian_count > 0;
                                        return (
                                            <tr key={item.id} className="transition hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                                <td className="p-2.5 text-center tabular-nums text-slate-500">{(rows.from ?? 1) + idx}</td>
                                                <td className="p-2.5">
                                                    <div className="flex flex-wrap items-center gap-1">
                                                        {item.status === '1' && <span className="rounded bg-amber-100 px-1.5 py-0.5 font-semibold text-amber-800">1. Order</span>}
                                                        {item.status === '2' && <span className="rounded bg-sky-100 px-1.5 py-0.5 font-semibold text-sky-800">2. Peracikan</span>}
                                                        {item.status === '3' && <span className="rounded bg-emerald-100 px-1.5 py-0.5 font-semibold text-emerald-800">3. Selesai</span>}
                                                        {item.is_tertelaah ? (
                                                            <span className="rounded bg-cyan-100 px-1.5 py-0.5 font-medium text-cyan-800">Verifikasi &amp; Telaah</span>
                                                        ) : item.is_verified ? (
                                                            <span className="rounded bg-slate-200 px-1.5 py-0.5 text-slate-700">Terverifikasi</span>
                                                        ) : (
                                                            <span className="rounded border border-slate-200 px-1.5 py-0.5 text-slate-400">Belum Telaah</span>
                                                        )}
                                                        {item.taskid !== null ? (
                                                            <span className={`rounded px-1.5 py-0.5 font-medium ${item.taskid >= 7 ? 'bg-emerald-100 text-emerald-800' : item.taskid >= 6 ? 'bg-cyan-100 text-cyan-800' : 'bg-slate-100 text-slate-600'}`}>
                                                                TaskID {item.taskid}
                                                            </span>
                                                        ) : (
                                                            <span className="rounded border border-slate-200 px-1.5 py-0.5 text-slate-400">TaskID -</span>
                                                        )}
                                                        {item.satusehat_synced && (
                                                            <span className="rounded bg-emerald-50 px-1.5 py-0.5 font-medium text-emerald-700 ring-1 ring-emerald-200">SatuSehat</span>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="p-2.5">
                                                    <div className="inline-flex gap-1">
                                                        <button type="button" onClick={() => openEdit(item)} className="rounded bg-amber-500 px-2 py-1 font-medium text-white hover:bg-amber-600">
                                                            Telaah
                                                        </button>
                                                        {item.status === '3' || (item.taskid ?? 0) >= 7 ? (
                                                            <button
                                                                type="button"
                                                                onClick={() => confirm('Panggil ulang pasien?') && router.post(`/rilt/farmasi/penerimaan-resep/${item.id}/panggil`, {}, { preserveScroll: true })}
                                                                className="rounded bg-blue-600 px-2 py-1 font-medium text-white hover:bg-blue-700"
                                                            >
                                                                Panggil
                                                            </button>
                                                        ) : item.status === '2' || item.taskid === 6 ? (
                                                            <button
                                                                type="button"
                                                                onClick={() => confirm('Pasien sudah menerima obat & PIO?') && router.post(`/rilt/farmasi/penerimaan-resep/${item.id}/serahkan`, {}, { preserveScroll: true })}
                                                                className="rounded bg-emerald-600 px-2 py-1 font-medium text-white hover:bg-emerald-700"
                                                            >
                                                                Serahkan
                                                            </button>
                                                        ) : (
                                                            <button
                                                                type="button"
                                                                onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/${item.id}/terima`, {}, { preserveScroll: true })}
                                                                className="rounded bg-emerald-600 px-2 py-1 font-medium text-white hover:bg-emerald-700"
                                                            >
                                                                Terima
                                                            </button>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="p-2.5">
                                                    <div className="inline-flex gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => setPrintResep(item)}
                                                            className={`rounded px-2 py-1 font-medium text-white ${hasCopyResep ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700'}`}
                                                        >
                                                            Print
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/${item.id}/sync-satusehat`, {}, { preserveScroll: true })}
                                                            title={item.satusehat_synced ? 'Sudah terkirim ke SatuSehat (klik untuk kirim ulang)' : 'Kirim ke SatuSehat'}
                                                            className={`rounded border px-2 py-1 font-medium ${item.satusehat_synced ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-cyan-300 bg-cyan-50 text-cyan-700 hover:bg-cyan-100'}`}
                                                        >
                                                            SS
                                                        </button>
                                                    </div>
                                                </td>
                                                <td className="p-2.5 font-mono font-semibold text-slate-900 dark:text-slate-100">
                                                    {item.kode}
                                                    {item.iterasi_ke > 0 && (
                                                        <div className="font-sans text-[10px] font-medium text-cyan-700">Iterasi ke-{item.iterasi_ke}/{item.iterasi}</div>
                                                    )}
                                                    {item.iterasi_ke === 0 && item.iterasi > 0 && (
                                                        <div className="font-sans text-[10px] font-medium text-cyan-700">Iter: {item.iterasi_terpakai}/{item.iterasi} (Sisa {Math.max(0, item.iterasi - item.iterasi_terpakai)}x)</div>
                                                    )}
                                                </td>
                                                <td className="p-2.5 font-mono">{item.norm}</td>
                                                <td className="p-2.5 font-semibold text-slate-900 dark:text-slate-100">{item.nama}</td>
                                                <td className="p-2.5">
                                                    <div className="flex flex-wrap items-center gap-1">
                                                        <span className="rounded bg-slate-200 px-1.5 py-0.5 text-slate-700 dark:bg-slate-700 dark:text-slate-200">{item.items_count} item</span>
                                                        <span className={`rounded px-1.5 py-0.5 ${item.jenis_resep === 'Racikan' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800'}`}>
                                                            {item.jenis_resep}
                                                        </span>
                                                        {item.tebus_luar_count > 0 && <span className="rounded bg-red-100 px-1.5 py-0.5 text-red-700">Tebus Luar ({item.tebus_luar_count})</span>}
                                                        {item.sebagian_count > 0 && <span className="rounded bg-amber-100 px-1.5 py-0.5 text-amber-800">Sebagian ({item.sebagian_count})</span>}
                                                    </div>
                                                </td>
                                                <td className="p-2.5">{item.jaminan}</td>
                                                <td className="p-2.5">
                                                    <span className={`mr-1 rounded px-1.5 py-0.5 font-semibold ${item.unit_jenis === 'IGD' ? 'bg-red-100 text-red-700' : item.unit_jenis === 'Ranap' ? 'bg-blue-100 text-blue-700' : 'bg-sky-100 text-sky-700'}`}>
                                                        {item.unit_jenis}
                                                    </span>
                                                    {item.unit}
                                                </td>
                                                <td className="p-2.5 font-mono">{item.sep}</td>
                                                <td className="p-2.5">
                                                    <div>{item.waktu || '—'}</div>
                                                    {item.tgl_masuk && <div className="text-[10px] text-slate-400">Kunj: {item.tgl_masuk}</div>}
                                                </td>
                                                <td className="p-2.5 text-right font-mono font-semibold">{rp(item.total_biaya_obat)}</td>
                                                <td className="p-2.5">{item.pic}</td>
                                            </tr>
                                        );
                                    })}
                                    {rows.data.length === 0 && (
                                        <tr><td colSpan={14} className="p-8 text-center text-sm text-slate-500">Tidak ada data resep untuk tanggal &amp; filter yang dipilih.</td></tr>
                                    )}
                                </tbody>
                            </table>
                        </ResponsiveTable>

                        {rows.last_page > 1 && (
                            <div className="mt-3 flex flex-wrap justify-end gap-1">
                                {rows.links.map((l, i) => (
                                    <button
                                        key={i}
                                        type="button"
                                        disabled={!l.url}
                                        onClick={() => l.url && router.get(l.url, {}, { preserveState: true, preserveScroll: true })}
                                        className={`rounded border px-2.5 py-1 text-xs ${l.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300 bg-white text-slate-700 disabled:opacity-40'}`}
                                        dangerouslySetInnerHTML={{ __html: l.label }}
                                    />
                                ))}
                            </div>
                        )}
                    </>
                )}

                {/* Tab 2: Kemoterapi */}
                {filters.tab === 'kemoterapi' && (
                    <ResponsiveTable>
                        <table className="w-full whitespace-nowrap text-left text-xs">
                            <thead>
                                <tr className="border-b bg-slate-50 uppercase text-slate-600">
                                    <th className="p-2">Kode</th>
                                    <th className="p-2">Waktu</th>
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">Regimen / Siklus</th>
                                    <th className="p-2">Item Obat</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {kemoterapis.map((k) => (
                                    <tr key={k.id} className="border-b">
                                        <td className="p-2 font-mono font-semibold">{k.kode}</td>
                                        <td className="p-2">{k.waktu}</td>
                                        <td className="p-2"><div className="font-semibold">{k.nama}</div><div className="font-mono text-slate-500">{k.norm}</div></td>
                                        <td className="p-2">{k.regimen || '—'} {k.siklus_ke ? `(Siklus ${k.siklus_ke})` : ''}</td>
                                        <td className="p-2">{k.items.map((it, i) => <div key={i}>{it}</div>)}</td>
                                        <td className="p-2">
                                            <span className="rounded bg-sky-100 px-1.5 py-0.5 text-sky-800">{k.status_label}</span>
                                            {k.stok_dipotong && <div className="text-[10px] text-emerald-700">Stok terpotong</div>}
                                        </td>
                                        <td className="p-2 text-right">
                                            <div className="inline-flex gap-1">
                                                <a href={`/print/kemoterapi/${encodeURIComponent(k.kode)}`} target="_blank" rel="noreferrer" className="rounded bg-blue-600 px-2 py-1 text-white">Print</a>
                                                {k.status === '1' && <button type="button" onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/kemoterapi/${k.id}/aksi`, { aksi: 'terima' })} className="rounded bg-emerald-600 px-2 py-1 text-white">Terima</button>}
                                                {k.status === '2' && <button type="button" onClick={() => confirm('Serahkan obat kemoterapi & potong stok?') && router.post(`/rilt/farmasi/penerimaan-resep/kemoterapi/${k.id}/aksi`, { aksi: 'serahkan' })} className="rounded bg-emerald-600 px-2 py-1 text-white">Serahkan</button>}
                                                {k.status === '3' && <button type="button" onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/kemoterapi/${k.id}/aksi`, { aksi: 'panggil' })} className="rounded bg-blue-600 px-2 py-1 text-white">Panggil</button>}
                                                <button
                                                    type="button"
                                                    onClick={() => router.post(`/rilt/farmasi/penerimaan-resep/kemoterapi/${k.id}/sync-satusehat`, {}, { preserveScroll: true })}
                                                    className={`rounded border px-2 py-1 ${k.satusehat_synced ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-cyan-300 bg-cyan-50 text-cyan-700'}`}
                                                >
                                                    SatuSehat
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                                {kemoterapis.length === 0 && <tr><td colSpan={7} className="p-4 text-center text-slate-500">Tidak ada order resep kemoterapi.</td></tr>}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}

                {/* Tab 3: BMHP Perawat */}
                {filters.tab === 'bmhp' && (
                    <ResponsiveTable>
                        <table className="w-full whitespace-nowrap text-left text-xs">
                            <thead>
                                <tr className="border-b bg-slate-50 uppercase text-slate-600">
                                    <th className="p-2">Waktu</th>
                                    <th className="p-2">Pasien</th>
                                    <th className="p-2">Unit / Depo</th>
                                    <th className="p-2">Item BMHP</th>
                                    <th className="p-2 text-right">Qty</th>
                                    <th className="p-2 text-right">Subtotal</th>
                                    <th className="p-2">Status</th>
                                    <th className="p-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {bmhps.map((b) => (
                                    <tr key={b.id} className="border-b">
                                        <td className="p-2">{b.waktu}</td>
                                        <td className="p-2"><div className="font-semibold">{b.nama_pasien}</div><div className="font-mono text-slate-500">{b.norm}</div></td>
                                        <td className="p-2">{b.unit} / <span className="rounded bg-sky-100 px-1.5 py-0.5 text-sky-800">{b.depo}</span></td>
                                        <td className="p-2 font-medium">{b.nama}</td>
                                        <td className="p-2 text-right font-mono">{b.jumlah}</td>
                                        <td className="p-2 text-right font-mono">{rp(b.subtotal)}</td>
                                        <td className="p-2">
                                            {b.ditelaah ? <span className="rounded bg-emerald-100 px-1.5 py-0.5 text-emerald-800">Ditelaah</span> : <span className="rounded bg-amber-100 px-1.5 py-0.5 text-amber-800">Menunggu</span>}
                                        </td>
                                        <td className="p-2 text-right">
                                            {!b.ditelaah && b.obat_id ? (
                                                <button type="button" onClick={() => confirm(`Telaah BMHP ${b.nama} & potong stok?`) && router.post(`/rilt/farmasi/penerimaan-resep/bmhp/${b.id}/telaah`)} className="rounded bg-emerald-600 px-2 py-1 text-white">
                                                    Telaah &amp; Potong Stok
                                                </button>
                                            ) : (
                                                <span className="text-slate-400">{b.ditelaah_oleh || '—'}</span>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                                {bmhps.length === 0 && <tr><td colSpan={8} className="p-4 text-center text-slate-500">Belum ada pemakaian BMHP perawat.</td></tr>}
                            </tbody>
                        </table>
                    </ResponsiveTable>
                )}
            </PageCard>

            {/* Card Pantau Antrian Rawat Jalan (TaskID 0-7) */}
            {['rajal', 'all'].includes(filters.unitType) && (
                <div className="mt-4">
                    <PageCard
                        title={`Pantau Antrian Rawat Jalan (TaskID 0-7) — Total: ${antrianCounts.total}`}
                        actions={
                            <div className="flex flex-wrap items-center gap-1.5 text-[11px]">
                                <span className="rounded bg-amber-100 px-2 py-0.5 text-amber-800">Poli (T3-4): {antrianCounts.poli}</span>
                                <span className="rounded bg-emerald-100 px-2 py-0.5 text-emerald-800">Farmasi/Selesai (T5-7): {antrianCounts.farmasi}</span>
                                <span className="rounded bg-slate-200 px-2 py-0.5 text-slate-700">Belum Kunjungan (T0-2): {antrianCounts.belum}</span>
                                <button type="button" onClick={() => setShowAntrian((v) => !v)} className={riltButtonSecondaryClass}>
                                    {showAntrian ? 'Sembunyikan' : 'Tampilkan'}
                                </button>
                            </div>
                        }
                    >
                        {showAntrian && (
                            <ResponsiveTable>
                                <table className="w-full whitespace-nowrap text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50 uppercase text-slate-600">
                                            <th className="p-2">Antrian</th>
                                            <th className="p-2">Kodebooking</th>
                                            <th className="p-2">No RM / Pasien</th>
                                            <th className="p-2">TaskID</th>
                                            <th className="p-2">Poli / Dokter</th>
                                            <th className="p-2">Status Resep</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {antrianRajals.map((a) => {
                                            const [lbl, cls] = TASKID_LABELS[a.taskid] ?? [`T${a.taskid}`, 'bg-slate-100 text-slate-700'];
                                            return (
                                                <tr key={a.id} className="border-b">
                                                    <td className="p-2 font-bold">{a.nomorantrean}</td>
                                                    <td className="p-2 font-mono">{a.kodebooking}</td>
                                                    <td className="p-2"><b>{a.nama}</b> <span className="text-slate-500">({a.norm})</span></td>
                                                    <td className="p-2"><span className={`rounded px-1.5 py-0.5 ${cls}`}>{lbl}</span></td>
                                                    <td className="p-2">{a.poli} — {a.dokter}</td>
                                                    <td className="p-2">
                                                        {a.resep_kode ? <span className="rounded bg-emerald-100 px-1.5 py-0.5 text-emerald-800">Ada Resep ({a.resep_kode})</span> : a.has_kunjungan ? <span className="text-sky-700">Belum Resep</span> : <span className="text-slate-400">Belum Kunjungan</span>}
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                        )}
                    </PageCard>
                </div>
            )}

            {/* Modal Verifikasi, Telaah & Penyerahan Obat (Setara Livewire) */}
            <Modal open={showEdit} onClose={() => setShowEdit(false)} title={`Verifikasi, Telaah & Penyerahan Obat — ${editHeader?.nama ?? ''} (${editHeader?.kode ?? ''})`} size="xl">
                {loadingDetail || !editHeader ? (
                    <div className="p-8 text-center text-sm text-slate-500">Memuat detail resep...</div>
                ) : (
                    <form onSubmit={submitVerifikasi} className="space-y-4 text-xs">
                        {/* Identitas Pasien & Apoteker */}
                        <div className="grid grid-cols-1 gap-3 md:grid-cols-12">
                            <div className="rounded border bg-slate-50 p-2.5 md:col-span-5">
                                <div className="mb-1 flex justify-between border-b pb-1 font-semibold text-blue-700">
                                    <span>Identitas Pasien &amp; Resep</span>
                                    <span>{editHeader.jenis_resep}</span>
                                </div>
                                <div className="grid grid-cols-2 gap-x-2 gap-y-0.5 text-[11px]">
                                    <div>RM / Nama: <b>{editHeader.norm} - {editHeader.nama}</b></div>
                                    <div>Lahir: <b>{editHeader.tgl_lahir}</b></div>
                                    <div>JK / BB / TB: <b>{editHeader.gender} / {editHeader.bb} / {editHeader.tb}</b></div>
                                    <div>Tgl Resep: <b>{editHeader.waktu}</b></div>
                                    <div>Dokter: <b>{editHeader.dokter}</b></div>
                                    <div>Unit: <b>{editHeader.unit}</b></div>
                                    {editHeader.alergi && <div className="col-span-2 rounded bg-red-100 px-1.5 py-0.5 font-semibold text-red-700">⚠ Alergi: {editHeader.alergi}</div>}
                                    {editHeader.catatan_resep && <div className="col-span-2 text-red-600">Catatan: {editHeader.catatan_resep}</div>}
                                </div>
                            </div>

                            <div className="space-y-2 md:col-span-7">
                                <div className="grid grid-cols-1 gap-2 md:grid-cols-3">
                                    <FormField label="Apoteker (SatuSehat)">
                                        <select value={apotekerId} onChange={(e) => setApotekerId(e.target.value)} className={riltInputClass}>
                                            <option value="">-- Pilih Apoteker --</option>
                                            {apotekers.map((a) => <option key={a.id} value={a.id}>{a.nama}</option>)}
                                        </select>
                                    </FormField>
                                    <FormField label="Nama Penerima Obat">
                                        <input value={penerimaObat} onChange={(e) => setPenerimaObat(e.target.value)} className={riltInputClass} />
                                    </FormField>
                                    <FormField label="Catatan PIO / Konseling">
                                        <input value={catatanPio} onChange={(e) => setCatatanPio(e.target.value)} className={riltInputClass} />
                                    </FormField>
                                </div>
                                <div className="flex flex-wrap items-center justify-between gap-2">
                                    <button type="button" onClick={() => loadRiwayat(editHeader.norm)} className="rounded bg-cyan-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-cyan-700">
                                        ↺ Riwayat Resep Dokter &amp; Farmasi Terdahulu
                                    </button>
                                    <label className="flex items-center gap-1.5 text-[11px] text-slate-600">
                                        <input type="checkbox" checked={skipPotongStok} onChange={(e) => setSkipPotongStok(e.target.checked)} />
                                        <span>Lewati pemotongan stok (koreksi/administrasi)</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {/* 1. Resep Elektronik Dokter */}
                        <div className="rounded border p-2">
                            <div className="mb-2 flex items-center justify-between">
                                <h6 className="font-bold text-blue-700">1. Resep Elektronik Dokter</h6>
                                <div className="flex gap-1">
                                    <button type="button" onClick={() => setDokterItems((p) => [...p, emptyObatItem()])} className="rounded bg-emerald-600 px-2 py-1 text-white">+ Baris</button>
                                    <button type="button" onClick={salinDokterKeDispensing} className="rounded bg-cyan-600 px-2 py-1 text-white">Salin ke Dispensing</button>
                                </div>
                            </div>
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50">
                                            <th className="w-8 p-1"></th>
                                            <th className="p-1">Nama Obat</th>
                                            <th className="p-1">Dosis</th>
                                            <th className="p-1">Cara Pakai</th>
                                            <th className="w-20 p-1">Qty</th>
                                            <th className="p-1">Racik</th>
                                            <th className="p-1">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {dokterItems.map((it, idx) => (
                                            <tr key={idx} className="border-b">
                                                <td className="p-1"><button type="button" onClick={() => setDokterItems((p) => p.filter((_, i) => i !== idx))} className="text-red-600">✕</button></td>
                                                <td className="relative p-1">
                                                    <input value={it.nama} onChange={(e) => {
                                                        const v = e.target.value;
                                                        setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, nama: v } : r));
                                                        searchObat(v, idx, 'dokter');
                                                    }} className={riltInputClass} placeholder="Cari obat..." />
                                                    {obatSuggestions?.scope === 'dokter' && obatSuggestions.idx === idx && obatSuggestions.items.length > 0 && (
                                                        <div className="absolute z-20 mt-1 max-h-40 w-72 overflow-auto rounded border bg-white shadow-lg">
                                                            {obatSuggestions.items.map((o) => (
                                                                <button key={o.id} type="button" onClick={() => pickObat(o, idx, 'dokter')} className="block w-full border-b px-2 py-1 text-left hover:bg-blue-50">
                                                                    <b>{o.nama}</b> — Stok: {o.stok_aktual} ({rp(o.harga_jual)})
                                                                </button>
                                                            ))}
                                                        </div>
                                                    )}
                                                </td>
                                                <td className="p-1"><input value={it.frekuensi} onChange={(e) => setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, frekuensi: e.target.value } : r))} className={riltInputClass} /></td>
                                                <td className="p-1"><input value={it.waktu} onChange={(e) => setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, waktu: e.target.value } : r))} className={riltInputClass} /></td>
                                                <td className="p-1"><input type="number" min={1} value={it.jumlah} onChange={(e) => setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, jumlah: Number(e.target.value) } : r))} className={riltInputClass} /></td>
                                                <td className="p-1 text-center"><input type="checkbox" checked={it.is_racikan} onChange={(e) => setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, is_racikan: e.target.checked } : r))} /></td>
                                                <td className="p-1"><input value={it.keterangan} onChange={(e) => setDokterItems((p) => p.map((r, i) => i === idx ? { ...r, keterangan: e.target.value } : r))} className={riltInputClass} /></td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                            <input value={catatanResepDokter} onChange={(e) => setCatatanResepDokter(e.target.value)} placeholder="Catatan resep dokter..." className={`${riltInputClass} mt-2`} />
                        </div>

                        {/* 2. Dispensing / Penyerahan Obat Farmasi */}
                        <div className="rounded border p-2">
                            <div className="mb-2 flex items-center justify-between">
                                <h6 className="font-bold text-blue-700">2. Dispensing / Penyerahan Obat Farmasi (FEFO)</h6>
                                <button type="button" onClick={() => setDispenseItems((p) => [...p, emptyObatItem()])} className="rounded bg-emerald-600 px-2 py-1 text-white">+ Baris Obat</button>
                                <button type="button" onClick={openKfaModalFromDispense} className="ml-1 rounded border border-cyan-300 bg-cyan-50 px-2 py-1 text-cyan-800">Mapping KFA</button>
                            </div>
                            <ResponsiveTable>
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="border-b bg-slate-50">
                                            <th className="w-8 p-1"></th>
                                            <th className="p-1">Nama Obat</th>
                                            <th className="w-36 p-1">Status Serah</th>
                                            <th className="p-1">Dosis / Cara Pakai</th>
                                            <th className="w-24 p-1">Harga</th>
                                            <th className="w-20 p-1">Qty</th>
                                            <th className="p-1 text-right">Subtotal</th>
                                            <th className="p-1">Alasan / Ket</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {dispenseItems.map((it, idx) => {
                                            const isTebusLuar = it.status_serah === 'tebus_luar';
                                            const sub = isTebusLuar ? 0 : Number(it.harga || 0) * Number(it.jumlah || 0);
                                            return (
                                                <tr key={idx} className={`border-b ${isTebusLuar ? 'bg-red-50' : it.status_serah === 'sebagian' ? 'bg-amber-50' : ''}`}>
                                                    <td className="p-1"><button type="button" onClick={() => setDispenseItems((p) => p.filter((_, i) => i !== idx))} className="text-red-600">✕</button></td>
                                                    <td className="relative p-1">
                                                        <input value={it.nama} onChange={(e) => {
                                                            const v = e.target.value;
                                                            setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, nama: v } : r));
                                                            searchObat(v, idx, 'dispense');
                                                        }} className={riltInputClass} placeholder="Cari obat..." />
                                                        {obatSuggestions?.scope === 'dispense' && obatSuggestions.idx === idx && obatSuggestions.items.length > 0 && (
                                                            <div className="absolute z-20 mt-1 max-h-40 w-72 overflow-auto rounded border bg-white shadow-lg">
                                                                {obatSuggestions.items.map((o) => (
                                                                    <button key={o.id} type="button" onClick={() => pickObat(o, idx, 'dispense')} className="block w-full border-b px-2 py-1 text-left hover:bg-blue-50">
                                                                        <b>{o.nama}</b> — Stok: {o.stok_aktual} ({rp(o.harga_jual)})
                                                                    </button>
                                                                ))}
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td className="p-1">
                                                        <select value={it.status_serah || 'diberikan'} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, status_serah: e.target.value, jumlah: e.target.value === 'tebus_luar' ? 0 : Math.max(1, r.jumlah || r.jumlah_diminta || 1) } : r))} className={riltInputClass}>
                                                            <option value="diberikan">Diberikan (det)</option>
                                                            <option value="sebagian">Sebagian (det X)</option>
                                                            <option value="tebus_luar">Tebus Luar (ne det)</option>
                                                            <option value="substitusi">Substitusi</option>
                                                        </select>
                                                    </td>
                                                    <td className="p-1">
                                                        <div className="flex gap-1">
                                                            <input list="farmasi-frekuensi-list" placeholder="Dosis" value={it.frekuensi} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, frekuensi: e.target.value } : r))} className={riltInputClass} />
                                                            <input list="farmasi-waktu-list" placeholder="Pakai" value={it.waktu} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, waktu: e.target.value } : r))} className={riltInputClass} />
                                                        </div>
                                                        <div className="mt-1 flex flex-wrap items-center gap-1">
                                                            <label className="flex items-center gap-1 text-[10px]">
                                                                <input type="checkbox" checked={it.is_racikan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, is_racikan: e.target.checked } : r))} />
                                                                <span>Racik</span>
                                                            </label>
                                                            {it.is_racikan && (
                                                                <>
                                                                    <input placeholder="R1" value={it.kelompok_racikan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, kelompok_racikan: e.target.value } : r))} className="w-10 rounded border px-1 py-0.5 text-[10px]" />
                                                                    <input placeholder="Nama racik" value={it.nama_racikan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, nama_racikan: e.target.value } : r))} className="w-24 rounded border px-1 py-0.5 text-[10px]" />
                                                                    <input placeholder="Puyer" value={it.bentuk_racikan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, bentuk_racikan: e.target.value } : r))} className="w-16 rounded border px-1 py-0.5 text-[10px]" />
                                                                    <input type="number" min={1} placeholder="Bks" value={it.jumlah_racikan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, jumlah_racikan: e.target.value } : r))} className="w-12 rounded border px-1 py-0.5 text-[10px]" />
                                                                </>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="p-1"><input type="number" min={0} value={it.harga} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, harga: Number(e.target.value) } : r))} className={riltInputClass} /></td>
                                                    <td className="p-1"><input type="number" min={0} readOnly={isTebusLuar} value={isTebusLuar ? 0 : it.jumlah} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, jumlah: Number(e.target.value) } : r))} className={riltInputClass} /></td>
                                                    <td className="p-1 text-right font-mono font-semibold">{isTebusLuar ? <span className="text-red-600">Rp 0</span> : rp(sub)}</td>
                                                    <td className="p-1"><input value={it.alasan_tidak_diberikan || it.keterangan} onChange={(e) => setDispenseItems((p) => p.map((r, i) => i === idx ? { ...r, alasan_tidak_diberikan: e.target.value, keterangan: e.target.value } : r))} className={riltInputClass} /></td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </ResponsiveTable>
                            <div className="mt-2 text-right text-sm font-bold">Total Estimasi Obat: {rp(grandTotalDispense)}</div>
                        </div>

                        {/* 3. Checklist Telaah Resep */}
                        <div className="rounded border p-2.5">
                            <h6 className="mb-2 font-bold text-blue-700">3. Pengkajian / Telaah Resep (Administratif, Farmasetik, Klinis)</h6>
                            <div className="grid grid-cols-1 gap-3 md:grid-cols-3">
                                <div>
                                    <div className="mb-1 font-semibold">Administratif</div>
                                    {ADM_FIELDS.map(([k, lbl]) => (
                                        <label key={k} className="flex items-center gap-1.5">
                                            <input type="checkbox" checked={Boolean(telaah[k])} onChange={() => setTelaah((p) => ({ ...p, [k]: !p[k] }))} />
                                            <span>{lbl}</span>
                                        </label>
                                    ))}
                                </div>
                                <div>
                                    <div className="mb-1 font-semibold">Farmasetik</div>
                                    {FAR_FIELDS.map(([k, lbl]) => (
                                        <label key={k} className="flex items-center gap-1.5">
                                            <input type="checkbox" checked={Boolean(telaah[k])} onChange={() => setTelaah((p) => ({ ...p, [k]: !p[k] }))} />
                                            <span>{lbl}</span>
                                        </label>
                                    ))}
                                </div>
                                <div>
                                    <div className="mb-1 font-semibold">Klinis</div>
                                    {KLI_FIELDS.map(([k, lbl]) => (
                                        <label key={k} className="flex items-center gap-1.5">
                                            <input type="checkbox" checked={Boolean(telaah[k])} onChange={() => setTelaah((p) => ({ ...p, [k]: !p[k] }))} />
                                            <span>{lbl}</span>
                                        </label>
                                    ))}
                                </div>
                            </div>
                            <div className="mt-2 grid grid-cols-1 gap-2 md:grid-cols-3">
                                <select value={telaah.status_telaah} onChange={(e) => setTelaah((p) => ({ ...p, status_telaah: e.target.value }))} className={riltInputClass}>
                                    <option value="Sesuai">Sesuai</option>
                                    <option value="Perlu Konfirmasi">Perlu Konfirmasi Dokter</option>
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                </select>
                                <input placeholder="Catatan telaah..." value={telaah.catatan_telaah} onChange={(e) => setTelaah((p) => ({ ...p, catatan_telaah: e.target.value }))} className={riltInputClass} />
                                <label className="flex items-center gap-1.5">
                                    <input type="checkbox" checked={telaah.pio_diberikan} onChange={(e) => setTelaah((p) => ({ ...p, pio_diberikan: e.target.checked }))} />
                                    <span>PIO / Konseling diberikan</span>
                                </label>
                            </div>
                        </div>

                        <div className="flex justify-end gap-2 border-t pt-2">
                            <button type="button" onClick={() => setShowEdit(false)} className={riltButtonSecondaryClass}>Tutup</button>
                            <button type="submit" disabled={busy} className={riltButtonPrimaryClass}>
                                {busy ? 'Menyimpan...' : 'Simpan Verifikasi & Telaah'}
                            </button>
                        </div>
                    </form>
                )}
            </Modal>

            {/* Modal Pilihan Cetak (Etiket, Resep Dokter, Resep Farmasi, Copy Resep) */}
            <Modal open={printResep !== null} onClose={() => setPrintResep(null)} title={`Pilihan Cetak — ${printResep?.kode ?? ''}`}>
                {printResep && (
                    <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <a href={`/farmasi/print_etiket?kode=${encodeURIComponent(printResep.kode)}&sumber=farmasi`} target="_blank" rel="noreferrer" className="rounded border border-sky-200 bg-sky-50 p-3 text-center text-sm font-semibold text-sky-800 hover:bg-sky-100">
                            Cetak Etiket (Farmasi)
                        </a>
                        <a href={`/farmasi/print_etiket?kode=${encodeURIComponent(printResep.kode)}&sumber=dokter`} target="_blank" rel="noreferrer" className="rounded border border-indigo-200 bg-indigo-50 p-3 text-center text-sm font-semibold text-indigo-800 hover:bg-indigo-100">
                            Cetak Etiket (Resep Dokter)
                        </a>
                        <a href={`/farmasi/print_resep/${encodeURIComponent(printResep.kode)}`} target="_blank" rel="noreferrer" className="rounded border border-slate-200 bg-slate-50 p-3 text-center text-sm font-semibold text-slate-800 hover:bg-slate-100">
                            Print Resep Dokter
                        </a>
                        <a href={`/farmasi/print_resepfarmasi/${encodeURIComponent(printResep.kode)}`} target="_blank" rel="noreferrer" className="rounded border border-emerald-200 bg-emerald-50 p-3 text-center text-sm font-semibold text-emerald-800 hover:bg-emerald-100">
                            Print Resep Farmasi
                        </a>
                        <a href={`/farmasi/print_copy_resep/${encodeURIComponent(printResep.kode)}`} target="_blank" rel="noreferrer" className="rounded border border-red-200 bg-red-50 p-3 text-center text-sm font-semibold text-red-800 hover:bg-red-100 sm:col-span-2">
                            Print Copy Resep (ne det / det X)
                        </a>
                    </div>
                )}
            </Modal>

            {/* Modal Ambil Resep Iterasi */}
            <Modal open={showIterasi} onClose={() => setShowIterasi(false)} title="Ambil Resep Iterasi (Pengulangan Tanpa Periksa Dokter)" size="xl">
                <div className="mb-3 flex gap-2">
                    <input value={iterasiQuery} onChange={(e) => setIterasiQuery(e.target.value)} onKeyDown={(e) => e.key === 'Enter' && loadIterasi(iterasiQuery)} placeholder="Cari No RM / Nama / No Resep Asal..." className={riltInputClass} />
                    <button type="button" onClick={() => loadIterasi(iterasiQuery)} className={riltButtonPrimaryClass}>Cari</button>
                </div>
                <ResponsiveTable>
                    <table className="w-full text-left text-xs">
                        <thead>
                            <tr className="border-b bg-slate-50">
                                <th className="p-2">No Resep Asal</th>
                                <th className="p-2">Pasien</th>
                                <th className="p-2">Dokter</th>
                                <th className="p-2">Obat</th>
                                <th className="p-2 text-center">Kuota</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {iterasiList.map((it) => (
                                <tr key={it.id} className="border-b">
                                    <td className="p-2 font-mono font-semibold">{it.kode}</td>
                                    <td className="p-2"><b>{it.nama}</b><div className="text-slate-500">RM: {it.norm}</div></td>
                                    <td className="p-2">{it.dokter}</td>
                                    <td className="p-2">{it.items.join(', ')}</td>
                                    <td className="p-2 text-center">{it.iterasi_terpakai} / {it.iterasi}</td>
                                    <td className="p-2 text-right">
                                        <button type="button" onClick={() => prosesIterasi(it.id, it.nama)} className="rounded bg-emerald-600 px-2 py-1 text-white">
                                            Proses ke-{it.iterasi_terpakai + 1}
                                        </button>
                                    </td>
                                </tr>
                            ))}
                            {iterasiList.length === 0 && <tr><td colSpan={6} className="p-4 text-center text-slate-500">Tidak ditemukan resep dengan sisa kuota iterasi.</td></tr>}
                        </tbody>
                    </table>
                </ResponsiveTable>
            </Modal>

            {/* Modal Riwayat Resep Dokter & Farmasi Terdahulu */}
            <Modal open={showRiwayat} onClose={() => setShowRiwayat(false)} title="Riwayat Resep Dokter & Farmasi Terdahulu" size="xl">
                <div className="mb-3 flex gap-2">
                    <input
                        value={riwayatQuery}
                        onChange={(e) => setRiwayatQuery(e.target.value)}
                        onKeyDown={(e) => e.key === 'Enter' && editHeader?.norm && loadRiwayat(editHeader.norm, riwayatQuery)}
                        placeholder="Cari kode resep, dokter, atau nama obat..."
                        className={riltInputClass}
                    />
                    <button type="button" onClick={() => editHeader?.norm && loadRiwayat(editHeader.norm, riwayatQuery)} className={riltButtonPrimaryClass}>Cari</button>
                </div>
                <div className="max-h-[70vh] space-y-3 overflow-auto text-xs">
                    {riwayatList.map((h) => (
                        <div key={h.id} className="rounded border p-2.5">
                            <div className="mb-2 flex justify-between border-b pb-1">
                                <span><b>{h.kode}</b> • {h.waktu} • {h.unit} ({h.dokter})</span>
                                <span className="rounded bg-slate-100 px-2 py-0.5">{h.jenis_resep}</span>
                            </div>
                            <div className="grid grid-cols-1 gap-3 md:grid-cols-2">
                                <div>
                                    <div className="mb-1 font-semibold text-blue-700">Resep Dokter</div>
                                    {h.dokter_items?.map((d: any, i: number) => <div key={i}>• {d.nama} (x{d.jumlah}) {d.frekuensi} {d.waktu}</div>)}
                                </div>
                                <div>
                                    <div className="mb-1 font-semibold text-emerald-700">Penyerahan Farmasi</div>
                                    {h.farmasi_items?.length ? h.farmasi_items.map((f: any, i: number) => (
                                        <div key={i}>• {f.nama} (x{f.jumlah}) [{f.status_serah || 'diberikan'}]</div>
                                    )) : <div className="text-slate-400">Belum ada penyerahan farmasi.</div>}
                                </div>
                            </div>
                        </div>
                    ))}
                    {riwayatList.length === 0 && <div className="p-4 text-center text-slate-500">Belum ada riwayat resep terdahulu.</div>}
                </div>
            </Modal>

            {/* Modal Mapping Kode KFA Obat (Pencarian Terminologi KFA) */}
            <Modal open={showKfaModal} onClose={() => setShowKfaModal(false)} title="Mapping Kode KFA Obat (API Terminologi KFA)" size="xl">
                <form onSubmit={submitKfaMapping} className="space-y-3 text-xs">
                    {kfaItems.map((k, idx) => (
                        <div key={k.obat_id} className="space-y-2 rounded border p-2.5">
                            <div className="font-semibold text-slate-800">{k.nama}</div>
                            <div className="grid grid-cols-1 gap-2 md:grid-cols-12">
                                <input
                                    placeholder="Kode KFA (mis. 93001234)"
                                    value={k.kode_kfa}
                                    onChange={(e) => setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, kode_kfa: e.target.value } : r))}
                                    className={`${riltInputClass} md:col-span-3`}
                                />
                                <div className="flex gap-1 md:col-span-9">
                                    <input
                                        placeholder="Cari Nama KFA di Terminologi (min. 3 huruf)..."
                                        value={k.nama_kfa}
                                        onChange={(e) => setKfaItems((p) => p.map((r, i) => i === idx ? { ...r, nama_kfa: e.target.value } : r))}
                                        onKeyDown={(e) => {
                                            if (e.key === 'Enter') {
                                                e.preventDefault();
                                                cariKfaItem(idx);
                                            }
                                        }}
                                        className={riltInputClass}
                                    />
                                    <button
                                        type="button"
                                        disabled={Boolean(k.searching)}
                                        onClick={() => cariKfaItem(idx)}
                                        className={`${riltButtonPrimaryClass} whitespace-nowrap`}
                                    >
                                        {k.searching ? 'Mencari...' : 'Cari KFA'}
                                    </button>
                                </div>
                            </div>
                            {k.bentuk_sediaan_nama && (
                                <div className="text-[11px] text-slate-500">Bentuk sediaan: <b>{k.bentuk_sediaan_nama}</b> ({k.bentuk_sediaan_kode || '-'})</div>
                            )}
                            {k.error && (
                                <div className="rounded bg-amber-50 px-2 py-1 text-[11px] text-amber-800">{k.error}</div>
                            )}
                            {k.results && k.results.length > 0 && (
                                <div className="max-h-48 overflow-auto rounded border bg-white">
                                    {k.results.map((res, rIdx) => (
                                        <button
                                            key={`${res.code}-${rIdx}`}
                                            type="button"
                                            onClick={() => pilihKfaResult(idx, res)}
                                            className="flex w-full items-start justify-between gap-2 border-b px-2.5 py-1.5 text-left hover:bg-sky-50"
                                        >
                                            <div>
                                                <div className="font-semibold text-slate-800">
                                                    <span className="mr-1.5 font-mono text-sky-700">{res.code}</span>
                                                    {res.term}
                                                </div>
                                                {res.term_id && <div className="text-[11px] text-slate-500">{res.term_id}</div>}
                                            </div>
                                            <span className="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] text-slate-600">{res.tag}</span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>
                    ))}
                    <div className="flex justify-end gap-2 border-t pt-2">
                        <button type="button" onClick={() => setShowKfaModal(false)} className={riltButtonSecondaryClass}>Tutup</button>
                        <button type="submit" className={riltButtonPrimaryClass}>Simpan Mapping KFA</button>
                    </div>
                </form>
            </Modal>

            <datalist id="farmasi-frekuensi-list">
                {frekuensiOptions.map((f, i) => <option key={i} value={f} />)}
            </datalist>
            <datalist id="farmasi-waktu-list">
                {waktuOptions.map((w, i) => <option key={i} value={w} />)}
            </datalist>
        </AppLayout>
    );
}
