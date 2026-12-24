import { Head, Link, router } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface RajalRow {
    id: number;
    kodebooking: string;
    nomorantrean: string | null;
    angkaantrean: number | string | null;
    tanggalperiksa: string;
    norm: string;
    nama: string;
    jenispasien: string;
    sep: string | null;
    unit: string | null;
    dokter: string | null;
    jampraktek: string | null;
    taskid: number;
    sync_antrian: boolean;
    asesmen_perawat: string | null;
    asesmen_dokter: string | null;
    icd1: string | null;
    total_layanan: number;
    pic1_name: string;
    has_resep: boolean;
    print_rm_url: string;
    taskid1: string;
    taskid2: string;
    taskid3: string;
    taskid4: string;
    taskid5: string;
    taskid6: string;
    taskid7: string;
    keterangan: string;
}

interface JadwalOption {
    id: string;
    label: string;
}

interface ResepDokterDetail {
    nama: string;
    frekuensi: string;
    waktu: string;
    jumlah: number;
    is_racikan: boolean;
    kelompok_racikan: string;
    nama_racikan: string;
    bentuk_racikan: string | null;
    jumlah_racikan: string | number | null;
    keterangan: string;
}

interface ResepFarmasiDetailItem {
    nama: string;
    status_serah: string;
    frekuensi: string;
    waktu: string;
    harga: number;
    jumlah: number;
    jumlah_diminta: number | null;
    subtotal: number;
    is_racikan: boolean;
    kelompok_racikan: string;
    nama_racikan: string;
    alasan_tidak_diberikan: string | null;
    keterangan: string;
    is_adjusted: boolean;
}

interface ResepPreviewData {
    kode: string;
    kodebooking: string;
    norm: string;
    nama: string;
    waktu: string;
    unit: string;
    dokter: string;
    jaminan: string | null;
    jenis_resep: string;
    iterasi: number;
    iterasi_ke: number | string | null;
    status: string;
    catatan_resep: string | null;
    ada_penyesuaian_farmasi: boolean;
    dokter_details: ResepDokterDetail[];
    farmasi_info: {
        nama_apoteker: string;
        waktu_serah: string | null;
        penerima_obat: string | null;
        catatan_pio: string | null;
    };
    farmasi_details: ResepFarmasiDetailItem[];
    total_farmasi: number;
    has_copy_resep: boolean;
    print_urls: {
        etiket_dokter: string;
        resep_dokter: string;
        etiket_farmasi: string;
        resep_farmasi: string;
        copy_resep: string;
        nota: string;
        berkas_rajal: string;
    };
}

interface AuditEntry {
    user_name?: string;
    role?: string;
    bagian?: string;
    changed_fields?: string[];
    waktu?: string;
}

interface TaskMonitorData {
    info: {
        id: number;
        kodebooking: string;
        norm: string;
        nama: string;
        tanggalperiksa: string;
        poli: string;
        dokter: string;
        nomorantrean: string;
        method: string;
        bridgingantrian: boolean;
        jenisresep: string;
        sync_antrian: boolean;
        taskid: number;
        kodekunjungan: string;
        kunjungan_id: number | null;
        counter: string | number;
        jenispasien: string;
        nomorkartu: string;
        sep: string;
        nomorreferensi: string | null;
    };
    stages: {
        pendaftaran: { done: boolean; pic: string; method: string; waktu: string };
        keperawatan: { done: boolean; pic: string; waktu: string };
        dokter: {
            done: boolean;
            pic: string;
            waktu: string;
            icd1: string | null;
            resep_kode: string | null;
            resep_waktu: string | null;
        };
        farmasi: { status: string; pic: string; waktu_terima: string; waktu_serah: string };
        kasir: {
            done: boolean;
            pic: string;
            jumlah_tindakan: number;
            total_layanan: number;
            tgl_pulang: string | null;
        };
        rekammedis: {
            synced: boolean;
            teraudit: boolean;
            pic: string;
            sync_by: string;
            updated_at: string;
            audit_history: AuditEntry[];
        };
    };
    task_form: {
        taskid: number;
        taskid1: string;
        taskid2: string;
        taskid3: string;
        taskid4: string;
        taskid5: string;
        taskid6: string;
        taskid7: string;
        keterangan: string;
    };
    anchors: {
        resep_waktu: string;
        tgl_masuk: string;
    };
}

interface BpjsTaskItem {
    taskid?: number | string;
    taskname?: string;
    wakturs?: string;
    waktu?: string;
    kodebooking?: string;
}

interface Props {
    rows: {
        data: RajalRow[];
        total: number;
        from: number | null;
        to: number | null;
        links: { url: string | null; label: string; active: boolean }[];
    };
    summary: {
        total: number;
        jkn: number;
        non_jkn: number;
        synced: number;
    };
    jadwals: JadwalOption[];
    filters: {
        tanggalperiksa: string;
        search: string;
        jenispasien: string;
        sync: string;
        taskid: string;
        jadwal_id: string;
        per_page: number;
    };
}

const TASK_LABELS: { num: 1 | 2 | 3 | 4 | 5 | 6 | 7; label: string }[] = [
    { num: 1, label: 'TaskId 1 — Mulai Waktu Tunggu Admisi' },
    { num: 2, label: 'TaskId 2 — Akhir Tunggu / Mulai Layan Admisi' },
    { num: 3, label: 'TaskId 3 — Akhir Admisi / Mulai Tunggu Poli' },
    { num: 4, label: 'TaskId 4 — Akhir Tunggu Poli / Mulai Layan Poli' },
    { num: 5, label: 'TaskId 5 — Akhir Layan Poli / Mulai Tunggu Farmasi' },
    { num: 6, label: 'TaskId 6 — Mulai Layan / Racik Farmasi' },
    { num: 7, label: 'TaskId 7 — Akhir Layan Farmasi / Selesai' },
];

function csrfHeaders(): HeadersInit {
    const token = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
    return {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': token,
    };
}

function formatRupiah(amount: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount || 0);
}

function formatLocalDateTime(date: Date): string {
    const pad = (n: number) => String(n).padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
}

function parseLocalDateTime(val: string): Date | null {
    const trimmed = val.trim();
    if (!trimmed) return null;
    const d = new Date(trimmed);
    return Number.isNaN(d.getTime()) ? null : d;
}

function openPopupWindow(url: string, name: string) {
    window.open(url, name, 'width=950,height=720,scrollbars=yes,resizable=yes');
}

function taskIdBadge(taskid: number): { label: string; className: string } {
    switch (taskid) {
        case 0:
            return { label: '0. Belum Checkin', className: 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200' };
        case 1:
            return { label: '1. Tunggu Pendaftaran', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' };
        case 2:
            return { label: '2. Proses Pendaftaran', className: 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200' };
        case 3:
            return { label: '3. Tunggu Poliklinik', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' };
        case 4:
            return { label: '4. Pelayanan Poliklinik', className: 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200' };
        case 5:
            return { label: '5. Tunggu Farmasi', className: 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' };
        case 6:
            return { label: '6. Racik Obat', className: 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/50 dark:text-cyan-200' };
        case 7:
            return { label: '7. Selesai', className: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' };
        case 99:
            return { label: '99. Batal', className: 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200' };
        default:
            return { label: String(taskid), className: 'bg-slate-100 text-slate-700 border border-slate-300' };
    }
}

function statusSerahBadge(status: string): { label: string; className: string } {
    switch (status) {
        case 'tebus_luar':
            return { label: 'Tebus Luar (ne det)', className: 'bg-rose-100 text-rose-700' };
        case 'sebagian':
            return { label: 'Sebagian (det)', className: 'bg-amber-100 text-amber-800' };
        case 'substitusi':
            return { label: 'Substitusi', className: 'bg-cyan-100 text-cyan-800' };
        default:
            return { label: 'Diberikan (det)', className: 'bg-emerald-100 text-emerald-700' };
    }
}

function statusResepBadge(status: string): { label: string; className: string } {
    switch (status) {
        case '1':
            return { label: '1. Order Baru', className: 'bg-amber-100 text-amber-800' };
        case '2':
            return { label: '2. Peracikan', className: 'bg-blue-100 text-blue-800' };
        case '3':
            return { label: '3. Selesai', className: 'bg-emerald-100 text-emerald-700' };
        default:
            return { label: `Status ${status || '-'}`, className: 'bg-slate-200 text-slate-700' };
    }
}

export default function RekamMedisRajal({
    rows = { data: [], total: 0, from: null, to: null, links: [] },
    summary = { total: 0, jkn: 0, non_jkn: 0, synced: 0 },
    jadwals = [],
    filters = {
        tanggalperiksa: '',
        search: '',
        jenispasien: '',
        sync: '',
        taskid: '',
        jadwal_id: '',
        per_page: 15,
    },
}: Props) {
    const safeRows = rows ?? { data: [], total: 0, from: null, to: null, links: [] };
    const safeRowsData = Array.isArray(safeRows.data) ? safeRows.data : [];
    const safeRowsLinks = Array.isArray(safeRows.links) ? safeRows.links : [];
    const safeSummary = summary ?? { total: 0, jkn: 0, non_jkn: 0, synced: 0 };
    const safeJadwals = Array.isArray(jadwals) ? jadwals : [];
    const safeFilters = {
        tanggalperiksa: filters?.tanggalperiksa ?? '',
        search: filters?.search ?? '',
        jenispasien: filters?.jenispasien ?? '',
        sync: filters?.sync ?? '',
        taskid: filters?.taskid ?? '',
        jadwal_id: filters?.jadwal_id ?? '',
        per_page: filters?.per_page ?? 15,
    };

    const [search, setSearch] = useState(safeFilters.search);
    const [loadingList, setLoadingList] = useState(false);
    const [syncingKode, setSyncingKode] = useState<string | null>(null);

    // State Modal Preview Resep
    const [resepModalOpen, setResepModalOpen] = useState(false);
    const [resepLoading, setResepLoading] = useState(false);
    const [resepData, setResepData] = useState<ResepPreviewData | null>(null);

    // State Modal Monitoring & Edit TaskId
    const [taskModalOpen, setTaskModalOpen] = useState(false);
    const [taskLoading, setTaskLoading] = useState(false);
    const [taskData, setTaskData] = useState<TaskMonitorData | null>(null);
    const [taskForm, setTaskForm] = useState<TaskMonitorData['task_form']>({
        taskid: 3,
        taskid1: '',
        taskid2: '',
        taskid3: '',
        taskid4: '',
        taskid5: '',
        taskid6: '',
        taskid7: '',
        keterangan: '',
    });
    const [savingTask, setSavingTask] = useState(false);
    const [checkingBpjs, setCheckingBpjs] = useState(false);
    const [bpjsTaskList, setBpjsTaskList] = useState<BpjsTaskItem[]>([]);
    const [bpjsTaskMessage, setBpjsTaskMessage] = useState<string | null>(null);
    const [bpjsTaskCode, setBpjsTaskCode] = useState<number | null>(null);

    useEffect(() => {
        setSearch(safeFilters.search);
    }, [safeFilters.search]);

    const visit = (next: Partial<Props['filters']>) => {
        const merged = { ...safeFilters, ...next };
        setLoadingList(true);
        router.get(
            '/rilt/rekam-medis/rajal',
            {
                // Preserve empty string so backend knows user intentionally cleared the date
                tanggalperiksa: merged.tanggalperiksa,
                search: merged.search || undefined,
                jenispasien: merged.jenispasien || undefined,
                sync: merged.sync || undefined,
                taskid: merged.taskid || undefined,
                jadwal_id: merged.jadwal_id || undefined,
                per_page: merged.per_page !== 15 ? merged.per_page : undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => setLoadingList(false),
            },
        );
    };

    useEffect(() => {
        if (search === safeFilters.search) {
            return;
        }
        const t = setTimeout(() => visit({ search }), 350);
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search]);

    const handleCariAllTime = () => {
        if (search.trim() !== '') {
            visit({ tanggalperiksa: '', jadwal_id: '', search });
        } else if (!safeFilters.tanggalperiksa) {
            const today = new Date();
            const pad = (n: number) => String(n).padStart(2, '0');
            visit({ tanggalperiksa: `${today.getFullYear()}-${pad(today.getMonth() + 1)}-${pad(today.getDate())}` });
        } else {
            visit({ search });
        }
    };

    const handleResetFilters = () => {
        const today = new Date();
        const pad = (n: number) => String(n).padStart(2, '0');
        const todayStr = `${today.getFullYear()}-${pad(today.getMonth() + 1)}-${pad(today.getDate())}`;
        setSearch('');
        visit({
            tanggalperiksa: safeFilters.tanggalperiksa || todayStr,
            search: '',
            jenispasien: '',
            sync: '',
            taskid: '',
            jadwal_id: '',
        });
    };

    const handleBackToToday = () => {
        const today = new Date();
        const pad = (n: number) => String(n).padStart(2, '0');
        const todayStr = `${today.getFullYear()}-${pad(today.getMonth() + 1)}-${pad(today.getDate())}`;
        setSearch('');
        visit({
            tanggalperiksa: todayStr,
            search: '',
            jenispasien: '',
            sync: '',
            taskid: '',
            jadwal_id: '',
        });
    };

    const handleSync = (kodebooking: string) => {
        setSyncingKode(kodebooking);
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/sync`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setSyncingKode(null),
            },
        );
    };

    const openResepModal = async (kodebooking: string) => {
        setResepModalOpen(true);
        setResepLoading(true);
        setResepData(null);
        try {
            const res = await fetch(`/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/resep-preview`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (!res.ok) {
                showRiltToast('warning', data.message || 'Gagal memuat detail resep.');
                setResepModalOpen(false);
                return;
            }
            setResepData(data);
        } catch {
            showRiltToast('error', 'Terjadi kesalahan saat memuat data resep.');
            setResepModalOpen(false);
        } finally {
            setResepLoading(false);
        }
    };

    const openTaskModal = async (kodebooking: string) => {
        setTaskModalOpen(true);
        setTaskLoading(true);
        setTaskData(null);
        setBpjsTaskList([]);
        setBpjsTaskMessage(null);
        setBpjsTaskCode(null);
        try {
            const res = await fetch(`/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/task-monitor`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data: TaskMonitorData & { message?: string } = await res.json();
            if (!res.ok) {
                showRiltToast('error', data.message || 'Data antrian tidak ditemukan.');
                setTaskModalOpen(false);
                return;
            }
            setTaskData(data);
            setTaskForm(data.task_form);
        } catch {
            showRiltToast('error', 'Gagal memuat data monitoring TaskId.');
            setTaskModalOpen(false);
        } finally {
            setTaskLoading(false);
        }
    };

    const handleAutoFillTaskIds = () => {
        if (!taskData) return;
        const times: Record<number, Date | null> = {};
        for (let i = 1; i <= 7; i++) {
            const key = `taskid${i}` as keyof TaskMonitorData['task_form'];
            times[i] = parseLocalDateTime(String(taskForm[key] || ''));
        }

        const resepWaktu = parseLocalDateTime(taskData.anchors.resep_waktu || '');
        if (!times[5] && resepWaktu) {
            const afterT3 = !times[3] || resepWaktu.getTime() > times[3].getTime();
            const beforeT6 = !times[6] || resepWaktu.getTime() < times[6].getTime();
            if (afterT3 && beforeT6) {
                times[5] = resepWaktu;
            }
        }

        let maxIdx = Math.max(3, Math.min(7, Number(taskForm.taskid || 0)));
        for (let i = 7; i >= 1; i--) {
            if (times[i]) {
                maxIdx = Math.max(maxIdx, i);
                break;
            }
        }

        let firstFilled: number | null = null;
        for (let i = 1; i <= maxIdx; i++) {
            if (times[i]) {
                firstFilled = i;
                break;
            }
        }

        if (firstFilled === null) {
            const base = parseLocalDateTime(taskData.anchors.tgl_masuk || '') ?? new Date();
            for (let i = 1; i <= maxIdx; i++) {
                times[i] = new Date(base.getTime() + (i - 1) * 120000);
            }
        } else {
            for (let i = firstFilled - 1; i >= 1; i--) {
                times[i] = new Date((times[i + 1] as Date).getTime() - 30000);
            }
            let i = 1;
            while (i <= maxIdx) {
                if (times[i]) {
                    i++;
                    continue;
                }
                const prevIdx = i - 1;
                let nextIdx = i;
                while (nextIdx <= maxIdx && !times[nextIdx]) {
                    nextIdx++;
                }
                const gapCount = nextIdx - prevIdx;
                const prevDate = times[prevIdx] as Date;
                const nextDate = nextIdx <= maxIdx ? times[nextIdx] : null;
                if (nextDate && nextDate.getTime() > prevDate.getTime()) {
                    const totalMs = nextDate.getTime() - prevDate.getTime();
                    const stepMs = Math.max(1000, Math.floor(totalMs / gapCount));
                    for (let k = prevIdx + 1; k < nextIdx; k++) {
                        times[k] = new Date(prevDate.getTime() + stepMs * (k - prevIdx));
                    }
                } else {
                    for (let k = prevIdx + 1; k <= Math.min(nextIdx - 1, maxIdx); k++) {
                        times[k] = new Date((times[k - 1] as Date).getTime() + 120000);
                    }
                }
                i = nextIdx;
            }
        }

        const updated = { ...taskForm };
        for (let i = 1; i <= 7; i++) {
            const key = `taskid${i}` as 'taskid1' | 'taskid2' | 'taskid3' | 'taskid4' | 'taskid5' | 'taskid6' | 'taskid7';
            if (times[i]) {
                updated[key] = formatLocalDateTime(times[i] as Date);
            }
        }
        setTaskForm(updated);
        showRiltToast(
            'success',
            'TaskId kosong berhasil diestimasi secara berurutan. Silakan periksa lalu klik "Simpan & Sync BPJS".',
        );
    };

    const handleCekListTaskBpjs = async () => {
        if (!taskData) return;
        setCheckingBpjs(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(taskData.info.kodebooking)}/taskid/cek-bpjs`,
                {
                    method: 'POST',
                    headers: csrfHeaders(),
                },
            );
            const data = await res.json();
            setBpjsTaskCode(data.code ?? 500);
            setBpjsTaskMessage(data.message ?? 'Tidak ada respons dari BPJS.');
            const list = Array.isArray(data.tasks) ? data.tasks : [];
            setBpjsTaskList(list);
            if (data.code === 200) {
                showRiltToast('success', `Berhasil mengambil ${list.length} data TaskId dari BPJS.`);
            } else {
                showRiltToast('warning', `BPJS merespons (${data.code}): ${data.message}`);
            }
        } catch {
            setBpjsTaskCode(500);
            setBpjsTaskMessage('Gagal menghubungi server.');
            setBpjsTaskList([]);
            showRiltToast('error', 'Gagal cek List TaskId BPJS.');
        } finally {
            setCheckingBpjs(false);
        }
    };

    const handleSaveTask = (syncAfter: boolean) => {
        if (!taskData) return;
        setSavingTask(true);
        const kodebooking = taskData.info.kodebooking;
        router.post(
            `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/taskid`,
            {
                taskid: taskForm.taskid,
                taskid1: taskForm.taskid1 || null,
                taskid2: taskForm.taskid2 || null,
                taskid3: taskForm.taskid3 || null,
                taskid4: taskForm.taskid4 || null,
                taskid5: taskForm.taskid5 || null,
                taskid6: taskForm.taskid6 || null,
                taskid7: taskForm.taskid7 || null,
                keterangan: taskForm.keterangan || null,
                sync_after: syncAfter,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    void openTaskModal(kodebooking);
                },
                onFinish: () => setSavingTask(false),
            },
        );
    };

    const isAllFilterCleared =
        safeFilters.jenispasien === '' && safeFilters.sync === '' && safeFilters.taskid === '' && safeFilters.jadwal_id === '';
    const hasActiveFilter =
        Boolean(search) || safeFilters.jenispasien !== '' || safeFilters.sync !== '' || safeFilters.taskid !== '' || safeFilters.jadwal_id !== '';

    return (
        <AppLayout
            title="Rekam Medis Rawat Jalan"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Rekam Medis & Casemix' },
                { label: 'Rekam Medis Rawat Jalan' },
            ]}
        >
            <Head title="Rekam Medis Rawat Jalan" />

            {/* 4 Kartu KPI Ringkasan (Klik untuk filter cepat) */}
            <div className="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
                <button
                    type="button"
                    onClick={handleResetFilters}
                    title="Klik untuk tampilkan semua pasien"
                    className={`cursor-pointer rounded-xl border p-3.5 text-left transition ${
                        isAllFilterCleared
                            ? 'border-slate-900 bg-slate-900 text-white shadow-sm dark:border-slate-100 dark:bg-slate-800'
                            : 'border-emerald-200 bg-emerald-50 text-emerald-900 hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-100'
                    }`}
                >
                    <div className="text-2xl font-bold">{safeSummary.total}</div>
                    <div className="text-xs opacity-90">Total Kunjungan Rajal</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ jenispasien: safeFilters.jenispasien === 'JKN' ? '' : 'JKN' })}
                    title="Klik untuk filter Pasien JKN"
                    className={`cursor-pointer rounded-xl border p-3.5 text-left transition ${
                        safeFilters.jenispasien === 'JKN'
                            ? 'border-slate-900 bg-slate-900 text-white shadow-sm dark:border-slate-100 dark:bg-slate-800'
                            : 'border-blue-200 bg-blue-50 text-blue-900 hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-950/40 dark:text-blue-100'
                    }`}
                >
                    <div className="text-2xl font-bold">{safeSummary.jkn}</div>
                    <div className="text-xs opacity-90">Pasien JKN / BPJS</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ jenispasien: safeFilters.jenispasien === 'NON-JKN' ? '' : 'NON-JKN' })}
                    title="Klik untuk filter Pasien NON-JKN"
                    className={`cursor-pointer rounded-xl border p-3.5 text-left transition ${
                        safeFilters.jenispasien === 'NON-JKN'
                            ? 'border-slate-900 bg-slate-900 text-white shadow-sm dark:border-slate-100 dark:bg-slate-800'
                            : 'border-cyan-200 bg-cyan-50 text-cyan-900 hover:bg-cyan-100 dark:border-cyan-800 dark:bg-cyan-950/40 dark:text-cyan-100'
                    }`}
                >
                    <div className="text-2xl font-bold">{safeSummary.non_jkn}</div>
                    <div className="text-xs opacity-90">Pasien NON-JKN / Umum</div>
                </button>
                <button
                    type="button"
                    onClick={() => visit({ sync: safeFilters.sync === 'synced' ? '' : 'synced' })}
                    title="Klik untuk filter Tersinkron BPJS"
                    className={`cursor-pointer rounded-xl border p-3.5 text-left transition ${
                        safeFilters.sync === 'synced'
                            ? 'border-slate-900 bg-slate-900 text-white shadow-sm dark:border-slate-100 dark:bg-slate-800'
                            : 'border-amber-200 bg-amber-50 text-amber-900 hover:bg-amber-100 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-100'
                    }`}
                >
                    <div className="text-2xl font-bold">{safeSummary.synced}</div>
                    <div className="text-xs opacity-90">Tersinkron Antrian BPJS</div>
                </button>
            </div>

            <PageCard title="Data Rekam Medis Rawat Jalan">
                {/* Baris Filter 1 */}
                <div className="mb-2 grid grid-cols-1 gap-2 md:grid-cols-12">
                    <div className="flex gap-1 md:col-span-2">
                        <input
                            type="date"
                            value={safeFilters.tanggalperiksa}
                            onChange={(e) => visit({ tanggalperiksa: e.target.value, jadwal_id: '' })}
                            title="Tanggal Periksa (kosongkan untuk cari semua tanggal)"
                            className={riltInputClass}
                        />
                        {safeFilters.tanggalperiksa && (
                            <button
                                type="button"
                                onClick={() => visit({ tanggalperiksa: '', jadwal_id: '' })}
                                title="Kosongkan tanggal (cari lintas tanggal)"
                                className="inline-flex min-h-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white px-2 text-xs text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 sm:min-h-7"
                            >
                                ×
                            </button>
                        )}
                    </div>
                    <div className="md:col-span-4">
                        <select
                            value={safeFilters.jadwal_id}
                            disabled={!safeFilters.tanggalperiksa}
                            onChange={(e) => visit({ jadwal_id: e.target.value })}
                            title="Filter Jadwal Dokter"
                            className={`${riltInputClass} disabled:opacity-60`}
                        >
                            <option value="">
                                {safeFilters.tanggalperiksa ? 'Semua Jadwal Dokter' : 'Pilih Tanggal untuk Jadwal'}
                            </option>
                            {safeJadwals.map((j) => (
                                <option key={j.id} value={j.id}>
                                    {j.label}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="md:col-span-2">
                        <select
                            value={safeFilters.jenispasien}
                            onChange={(e) => visit({ jenispasien: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua Penjamin</option>
                            <option value="JKN">JKN / BPJS</option>
                            <option value="NON-JKN">NON-JKN / Umum</option>
                        </select>
                    </div>
                    <div className="md:col-span-2">
                        <select
                            value={safeFilters.taskid}
                            onChange={(e) => visit({ taskid: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua TaskId</option>
                            <option value="proses">Proses (Task 3-6)</option>
                            <option value="7">Selesai (Task 7)</option>
                        </select>
                    </div>
                    <div className="md:col-span-2">
                        <select
                            value={safeFilters.sync}
                            onChange={(e) => visit({ sync: e.target.value })}
                            className={riltInputClass}
                        >
                            <option value="">Semua Sync</option>
                            <option value="synced">Sudah Sync</option>
                            <option value="unsynced">Belum Sync</option>
                        </select>
                    </div>
                </div>

                {/* Baris Filter 2 */}
                <div className="mb-3 grid grid-cols-1 items-center gap-2 md:grid-cols-12">
                    <div className="flex items-center gap-1.5 md:col-span-2">
                        <span className="text-xs text-slate-500">Tampil</span>
                        <select
                            value={safeFilters.per_page}
                            onChange={(e) => visit({ per_page: Number(e.target.value) })}
                            className={riltInputClass}
                        >
                            {[10, 15, 25, 50].map((n) => (
                                <option key={n} value={n}>
                                    {n}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="flex gap-1.5 md:col-span-5">
                        <input
                            type="search"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            onKeyDown={(e) => {
                                if (e.key === 'Enter') {
                                    e.preventDefault();
                                    handleCariAllTime();
                                }
                            }}
                            placeholder="Cari Nama / No RM / NIK / No Kartu / Kode Booking / SEP..."
                            className={riltInputClass}
                        />
                        {hasActiveFilter && (
                            <button
                                type="button"
                                onClick={handleResetFilters}
                                title="Reset Filter"
                                className="inline-flex min-h-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-rose-300 bg-white px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:bg-slate-800 dark:text-rose-300 sm:min-h-7"
                            >
                                Reset
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={handleCariAllTime}
                            disabled={loadingList}
                            title="Cari riwayat kunjungan semua waktu"
                            className={riltButtonPrimaryClass}
                        >
                            Cari
                        </button>
                    </div>
                    <div className="text-xs text-slate-500 dark:text-slate-400 md:col-span-5">
                        Menampilkan <b className="text-slate-700 dark:text-slate-200">{safeRows.from ?? 0}</b> -{' '}
                        <b className="text-slate-700 dark:text-slate-200">{safeRows.to ?? 0}</b> dari total{' '}
                        <b className="text-slate-700 dark:text-slate-200">{safeRows.total}</b> data rekam medis{' '}
                        {safeFilters.tanggalperiksa ? (
                            <>
                                pada tanggal <b className="text-slate-700 dark:text-slate-200">{safeFilters.tanggalperiksa}</b>
                            </>
                        ) : (
                            '(lintas tanggal / semua waktu)'
                        )}
                        {loadingList && <span className="ml-2 text-blue-600">Memuat...</span>}
                    </div>
                </div>

                {/* Banner Pencarian Lintas Tanggal */}
                {!safeFilters.tanggalperiksa && safeFilters.search.trim() !== '' && (
                    <div className="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-900 dark:border-sky-800 dark:bg-sky-950/40 dark:text-sky-100">
                        <span>
                            Menampilkan riwayat kunjungan pasien semua waktu untuk pencarian:{' '}
                            <strong>{safeFilters.search}</strong>
                        </span>
                        <button
                            type="button"
                            onClick={handleBackToToday}
                            className="cursor-pointer rounded-md border border-sky-300 bg-white px-2 py-1 text-[11px] font-medium text-sky-800 hover:bg-sky-100 dark:border-sky-700 dark:bg-slate-800 dark:text-sky-200"
                        >
                            Kembali ke Hari Ini
                        </button>
                    </div>
                )}

                <ResponsiveTable>
                    <table className="w-full whitespace-nowrap text-left text-xs">
                        <thead>
                            <tr className="border-b border-slate-200 bg-slate-50 text-[11px] uppercase text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                <th className="p-2">No</th>
                                <th className="p-2">Rekam Medis</th>
                                <th className="p-2">Sync BPJS</th>
                                <th className="p-2">Status / TaskId</th>
                                <th className="p-2">Asesmen / ICD-10</th>
                                <th className="p-2">Tanggal</th>
                                <th className="p-2">No RM</th>
                                <th className="p-2">Nama Pasien</th>
                                <th className="p-2">Unit / Dokter</th>
                                <th className="p-2">Penjamin / SEP</th>
                                <th className="p-2 text-right">Layanan</th>
                                <th className="p-2">PIC</th>
                            </tr>
                        </thead>
                        <tbody>
                            {safeRowsData.length === 0 ? (
                                <tr>
                                    <td colSpan={12} className="p-6 text-center text-slate-500">
                                        {!safeFilters.tanggalperiksa && safeFilters.search.trim() === ''
                                            ? 'Pilih tanggal periksa atau ketik Nama / No RM / SEP untuk mencari data rekam medis.'
                                            : 'Tidak ada data rekam medis rawat jalan untuk filter yang dipilih.'}
                                    </td>
                                </tr>
                            ) : (
                                safeRowsData.map((row, idx) => {
                                    const badge = taskIdBadge(row.taskid);
                                    const rowNumber = row.angkaantrean || (safeRows.from ?? 1) + idx;
                                    return (
                                        <tr
                                            key={row.id}
                                            className="border-b border-slate-100 hover:bg-slate-50/70 dark:border-slate-800 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="p-2 font-mono">{rowNumber}</td>
                                            <td className="p-2">
                                                <div className="inline-flex items-center gap-1">
                                                    <Link
                                                        href={`/rilt/rekam-medis/rajal/edit/${encodeURIComponent(row.kodebooking)}`}
                                                        title="Edit Rekam Medis Rawat Jalan"
                                                        className="rounded bg-amber-500 px-2 py-1 text-[11px] font-medium text-white hover:bg-amber-600"
                                                    >
                                                        Edit
                                                    </Link>
                                                    <a
                                                        href={row.print_rm_url}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="Cetak Berkas Rekam Medis & Nota Rawat Jalan"
                                                        className="rounded bg-blue-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-blue-700"
                                                    >
                                                        Cetak RM
                                                    </a>
                                                    {row.has_resep && (
                                                        <button
                                                            type="button"
                                                            onClick={() => void openResepModal(row.kodebooking)}
                                                            title="Detail & Cetak Resep (Etiket / Resep Dokter / Resep Farmasi / Copy Resep / Nota)"
                                                            className="cursor-pointer rounded bg-emerald-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-emerald-700"
                                                        >
                                                            Cetak Resep
                                                        </button>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="p-2">
                                                <div className="inline-flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        disabled={syncingKode === row.kodebooking}
                                                        onClick={() => handleSync(row.kodebooking)}
                                                        title="Kirim / Sinkronkan TaskId 3-7 ke BPJS"
                                                        className={`cursor-pointer rounded px-2 py-1 text-[11px] font-medium text-white disabled:opacity-60 ${
                                                            row.sync_antrian
                                                                ? 'bg-emerald-600 hover:bg-emerald-700'
                                                                : 'bg-amber-500 hover:bg-amber-600'
                                                        }`}
                                                    >
                                                        {syncingKode === row.kodebooking
                                                            ? 'Sync...'
                                                            : row.sync_antrian
                                                              ? 'Sudah Sync'
                                                              : 'Belum Sync'}
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => void openTaskModal(row.kodebooking)}
                                                        title="Pantau & Edit TaskId BPJS serta Riwayat Petugas (Pendaftaran → Farmasi → Kasir → RM)"
                                                        className="cursor-pointer rounded bg-cyan-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-cyan-700"
                                                    >
                                                        TaskId
                                                    </button>
                                                </div>
                                            </td>
                                            <td className="p-2">
                                                <span className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${badge.className}`}>
                                                    {badge.label}
                                                </span>
                                            </td>
                                            <td className="p-2">
                                                <div className="inline-flex flex-wrap items-center gap-1">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[11px] ${
                                                            row.asesmen_perawat
                                                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-200'
                                                                : 'border border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800'
                                                        }`}
                                                    >
                                                        Perawat: {row.asesmen_perawat ? 'OK' : '-'}
                                                    </span>
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[11px] ${
                                                            row.asesmen_dokter
                                                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-200'
                                                                : 'border border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800'
                                                        }`}
                                                    >
                                                        Dokter: {row.asesmen_dokter ? 'OK' : '-'}
                                                    </span>
                                                    {row.icd1 && (
                                                        <span className="rounded bg-cyan-100 px-1.5 py-0.5 text-[11px] font-medium text-cyan-800">
                                                            {row.icd1}
                                                        </span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="p-2 font-mono">{row.tanggalperiksa}</td>
                                            <td className="p-2 font-mono font-semibold">{row.norm}</td>
                                            <td className="p-2">
                                                <div className="font-semibold text-slate-900 dark:text-slate-100">{row.nama}</div>
                                                <div className="font-mono text-[11px] text-slate-500">{row.kodebooking}</div>
                                            </td>
                                            <td className="p-2">
                                                <div className="font-semibold">{row.unit || '—'}</div>
                                                <div className="text-[11px] text-slate-500">
                                                    {row.dokter || '—'}
                                                    {row.jampraktek && (
                                                        <span className="ml-1.5 rounded border border-slate-200 bg-slate-50 px-1 py-0.5 text-[10px] text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                            {row.jampraktek}
                                                        </span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="p-2">
                                                <span
                                                    className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${
                                                        row.jenispasien === 'JKN'
                                                            ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200'
                                                            : 'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200'
                                                    }`}
                                                >
                                                    {row.jenispasien}
                                                </span>
                                                {row.sep && (
                                                    <div className="mt-0.5 font-mono text-[11px] text-slate-500">{row.sep}</div>
                                                )}
                                            </td>
                                            <td className="p-2 text-right font-mono">{formatRupiah(row.total_layanan)}</td>
                                            <td className="p-2">{row.pic1_name}</td>
                                        </tr>
                                    );
                                })
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {safeRowsLinks.length > 3 && (
                    <div className="mt-4 flex flex-wrap justify-end gap-1">
                        {safeRowsLinks.map((link, idx) => (
                            <button
                                key={idx}
                                type="button"
                                disabled={!link.url}
                                onClick={() =>
                                    link.url &&
                                    router.get(link.url, {}, { preserveState: true, preserveScroll: true })
                                }
                                className={`cursor-pointer rounded border px-2.5 py-1 text-xs disabled:cursor-not-allowed ${
                                    link.active
                                        ? 'border-blue-600 bg-blue-600 text-white'
                                        : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200'
                                }`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                )}
            </PageCard>

            {/* Modal Preview & Cetak Resep (Dokter / Farmasi) */}
            <Modal
                open={resepModalOpen}
                onClose={() => setResepModalOpen(false)}
                title={resepData ? `Detail & Cetak Resep — ${resepData.nama} (${resepData.kode})` : 'Detail & Cetak Resep'}
                size="xl"
                footer={
                    <>
                        {resepData && (
                            <>
                                <a
                                    href={resepData.print_urls.berkas_rajal}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="rounded-lg bg-brand px-2.5 py-1.5 text-xs font-medium text-white hover:bg-brand-hover"
                                >
                                    Print Berkas Rajal
                                </a>
                                <button
                                    type="button"
                                    onClick={() => openPopupWindow(resepData.print_urls.copy_resep, 'PrintCopyResepWindow')}
                                    className={`cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-medium ${
                                        resepData.has_copy_resep
                                            ? 'bg-rose-600 text-white hover:bg-rose-700'
                                            : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100'
                                    }`}
                                >
                                    Print Copy Resep
                                </button>
                                <button
                                    type="button"
                                    onClick={() => openPopupWindow(resepData.print_urls.nota, 'PrintNotaWindow')}
                                    className="cursor-pointer rounded-lg bg-amber-500 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-amber-600"
                                >
                                    Print Nota
                                </button>
                            </>
                        )}
                        <button type="button" onClick={() => setResepModalOpen(false)} className={riltButtonSecondaryClass}>
                            Tutup
                        </button>
                    </>
                }
            >
                {resepLoading || !resepData ? (
                    <div className="py-8 text-center text-sm text-slate-500">Memuat data resep...</div>
                ) : (
                    <div className="space-y-4 text-xs">
                        {/* Header ringkas resep */}
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-700 dark:bg-slate-800/60">
                            <div className="flex flex-wrap items-center gap-1.5">
                                <strong className="text-blue-600">{resepData.kode}</strong>
                                <span className="text-slate-400">•</span>
                                <span>
                                    RM: <b>{resepData.norm}</b>
                                </span>
                                <span className="text-slate-400">•</span>
                                <span>
                                    Pasien: <b>{resepData.nama}</b>
                                </span>
                                <span className="text-slate-400">•</span>
                                <span>{resepData.waktu}</span>
                                <span className="text-slate-400">•</span>
                                <span>{resepData.unit}</span>
                                {resepData.jaminan && (
                                    <span className="rounded bg-slate-200 px-1.5 py-0.5 text-[11px] dark:bg-slate-700">
                                        {resepData.jaminan}
                                    </span>
                                )}
                            </div>
                            <div className="flex flex-wrap items-center gap-1.5">
                                <span
                                    className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${
                                        resepData.jenis_resep === 'Racikan'
                                            ? 'bg-amber-100 text-amber-800'
                                            : 'bg-cyan-100 text-cyan-800'
                                    }`}
                                >
                                    {resepData.jenis_resep}
                                </span>
                                {resepData.iterasi > 0 && (
                                    <span className="rounded bg-slate-200 px-1.5 py-0.5 text-[11px]">
                                        Iterasi {resepData.iterasi_ke ? `ke-${resepData.iterasi_ke}/` : ''}
                                        {resepData.iterasi}x
                                    </span>
                                )}
                                {resepData.ada_penyesuaian_farmasi && (
                                    <span className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] font-medium text-amber-800">
                                        Ada Penyesuaian Farmasi
                                    </span>
                                )}
                                <span
                                    className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${statusResepBadge(resepData.status).className}`}
                                >
                                    {statusResepBadge(resepData.status).label}
                                </span>
                            </div>
                        </div>

                        {/* 1. Resep Elektronik Dokter */}
                        <div>
                            <div className="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                                <strong className="text-sm text-blue-700 dark:text-blue-300">1. Resep Elektronik Dokter</strong>
                                <span className="text-slate-500">
                                    Dokter: <b className="text-slate-700 dark:text-slate-200">{resepData.dokter}</b>
                                </span>
                            </div>
                            <div className="max-h-56 overflow-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                <table className="w-full text-left text-xs">
                                    <thead className="bg-slate-50 dark:bg-slate-800">
                                        <tr className="border-b dark:border-slate-700">
                                            <th className="w-8 p-2 text-center">#</th>
                                            <th className="p-2">Nama Obat</th>
                                            <th className="p-2">Dosis / Frekuensi</th>
                                            <th className="p-2">Cara Pakai</th>
                                            <th className="p-2 text-center">Jumlah</th>
                                            <th className="p-2 text-center">Racikan</th>
                                            <th className="p-2">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {resepData.dokter_details.length === 0 ? (
                                            <tr>
                                                <td colSpan={7} className="p-4 text-center text-slate-500">
                                                    Tidak ada detail resep dokter.
                                                </td>
                                            </tr>
                                        ) : (
                                            resepData.dokter_details.map((d, i) => (
                                                <tr key={i} className="border-b dark:border-slate-800">
                                                    <td className="p-2 text-center">{i + 1}</td>
                                                    <td className="p-2 font-semibold">{d.nama}</td>
                                                    <td className="p-2">{d.frekuensi}</td>
                                                    <td className="p-2">{d.waktu}</td>
                                                    <td className="p-2 text-center font-bold">{d.jumlah}</td>
                                                    <td className="p-2 text-center">
                                                        {d.is_racikan ? (
                                                            <span className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] text-amber-800">
                                                                {d.kelompok_racikan} - {d.nama_racikan}
                                                                {(d.bentuk_racikan || d.jumlah_racikan) &&
                                                                    ` (${d.bentuk_racikan ?? ''}${d.jumlah_racikan ? ` / ${d.jumlah_racikan}` : ''})`}
                                                            </span>
                                                        ) : (
                                                            <span className="rounded border px-1.5 py-0.5 text-[11px]">Non</span>
                                                        )}
                                                    </td>
                                                    <td className="p-2">{d.keterangan}</td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                            {resepData.catatan_resep && (
                                <div className="mt-1.5 text-rose-600">
                                    <b>Catatan Resep Dokter:</b> {resepData.catatan_resep}
                                </div>
                            )}
                            <div className="mt-2 flex flex-wrap justify-end gap-2">
                                <button
                                    type="button"
                                    disabled={resepData.dokter_details.length === 0}
                                    onClick={() => openPopupWindow(resepData.print_urls.etiket_dokter, 'PrintEtiketWindow')}
                                    className="cursor-pointer rounded-lg bg-amber-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-amber-600 disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    Print Etiket Dokter
                                </button>
                                {resepData.dokter_details.length === 0 ? (
                                    <button
                                        type="button"
                                        disabled
                                        className="rounded-lg bg-slate-400 px-2.5 py-1 text-xs font-medium text-white opacity-60"
                                    >
                                        Print Resep Dokter
                                    </button>
                                ) : (
                                    <a
                                        href={resepData.print_urls.resep_dokter}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="rounded-lg bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                    >
                                        Print Resep Dokter
                                    </a>
                                )}
                            </div>
                        </div>

                        <hr className="border-slate-200 dark:border-slate-700" />

                        {/* 2. Dispensing / Penyerahan Obat Farmasi */}
                        <div>
                            <div className="mb-1 flex flex-wrap items-center justify-between gap-2">
                                <strong className="text-sm text-emerald-700 dark:text-emerald-300">
                                    2. Dispensing / Penyerahan Obat Farmasi
                                </strong>
                                <span className="text-slate-500">
                                    Apoteker:{' '}
                                    <b className="text-slate-700 dark:text-slate-200">
                                        {resepData.farmasi_info.nama_apoteker}
                                    </b>
                                    {resepData.farmasi_info.waktu_serah && ` (${resepData.farmasi_info.waktu_serah})`}
                                </span>
                            </div>
                            {(resepData.farmasi_info.penerima_obat || resepData.farmasi_info.catatan_pio) && (
                                <div className="mb-1.5 text-slate-600 dark:text-slate-300">
                                    {resepData.farmasi_info.penerima_obat && (
                                        <span>
                                            Penerima: <b>{resepData.farmasi_info.penerima_obat}</b>
                                        </span>
                                    )}
                                    {resepData.farmasi_info.penerima_obat && resepData.farmasi_info.catatan_pio && (
                                        <span className="mx-1.5">•</span>
                                    )}
                                    {resepData.farmasi_info.catatan_pio && (
                                        <span>PIO: {resepData.farmasi_info.catatan_pio}</span>
                                    )}
                                </div>
                            )}
                            <div className="max-h-56 overflow-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                <table className="w-full text-left text-xs">
                                    <thead className="bg-slate-50 dark:bg-slate-800">
                                        <tr className="border-b dark:border-slate-700">
                                            <th className="w-8 p-2 text-center">#</th>
                                            <th className="p-2">Nama Obat</th>
                                            <th className="p-2">Status Serah</th>
                                            <th className="p-2">Dosis</th>
                                            <th className="p-2">Cara Pakai</th>
                                            <th className="p-2 text-right">Harga Satuan</th>
                                            <th className="p-2 text-center">Jumlah</th>
                                            <th className="p-2 text-right">Subtotal</th>
                                            <th className="p-2 text-center">Racikan</th>
                                            <th className="p-2">Keterangan / Alasan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {resepData.farmasi_details.length === 0 ? (
                                            <tr>
                                                <td colSpan={10} className="p-4 text-center text-slate-500">
                                                    Belum ada realisasi resep farmasi.
                                                </td>
                                            </tr>
                                        ) : (
                                            resepData.farmasi_details.map((fd, i) => {
                                                const st = statusSerahBadge(fd.status_serah);
                                                return (
                                                    <tr
                                                        key={i}
                                                        className={`border-b dark:border-slate-800 ${
                                                            fd.is_adjusted ? 'bg-amber-50/70 dark:bg-amber-950/30' : ''
                                                        }`}
                                                    >
                                                        <td className="p-2 text-center">{i + 1}</td>
                                                        <td className="p-2 font-semibold">{fd.nama}</td>
                                                        <td className="p-2">
                                                            <span className={`rounded px-1.5 py-0.5 text-[11px] font-medium ${st.className}`}>
                                                                {st.label}
                                                            </span>
                                                        </td>
                                                        <td className="p-2">{fd.frekuensi}</td>
                                                        <td className="p-2">{fd.waktu}</td>
                                                        <td className="p-2 text-right font-mono">{formatRupiah(fd.harga)}</td>
                                                        <td className="p-2 text-center font-bold">
                                                            {fd.jumlah}
                                                            {fd.jumlah_diminta && fd.jumlah_diminta !== fd.jumlah && (
                                                                <span className="ml-0.5 font-normal text-slate-500">
                                                                    / {fd.jumlah_diminta}
                                                                </span>
                                                            )}
                                                        </td>
                                                        <td className="p-2 text-right font-mono font-bold">
                                                            {formatRupiah(fd.subtotal)}
                                                        </td>
                                                        <td className="p-2 text-center">
                                                            {fd.is_racikan ? (
                                                                <span className="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] text-amber-800">
                                                                    {fd.kelompok_racikan} - {fd.nama_racikan}
                                                                </span>
                                                            ) : (
                                                                <span className="rounded border px-1.5 py-0.5 text-[11px]">Non</span>
                                                            )}
                                                        </td>
                                                        <td className="p-2">
                                                            {fd.alasan_tidak_diberikan ? (
                                                                <span className="text-rose-600">{fd.alasan_tidak_diberikan}</span>
                                                            ) : (
                                                                fd.keterangan
                                                            )}
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                    {resepData.farmasi_details.length > 0 && (
                                        <tfoot className="bg-slate-50 font-semibold dark:bg-slate-800">
                                            <tr>
                                                <td colSpan={7} className="p-2 text-right">
                                                    Total Estimasi Obat Diserahkan:
                                                </td>
                                                <td className="p-2 text-right font-mono text-blue-600">
                                                    {formatRupiah(resepData.total_farmasi)}
                                                </td>
                                                <td colSpan={2} />
                                            </tr>
                                        </tfoot>
                                    )}
                                </table>
                            </div>
                            <div className="mt-2 flex flex-wrap items-center justify-end gap-2">
                                {resepData.farmasi_details.length === 0 ? (
                                    <>
                                        <span className="text-slate-500">
                                            Lakukan <b>Telaah Resep</b> terlebih dahulu sebelum mencetak Etiket / Resep Farmasi.
                                        </span>
                                        <button
                                            type="button"
                                            disabled
                                            className="rounded-lg bg-slate-400 px-2.5 py-1 text-xs font-medium text-white opacity-60"
                                        >
                                            Print Etiket Farmasi
                                        </button>
                                        <button
                                            type="button"
                                            disabled
                                            className="rounded-lg bg-slate-400 px-2.5 py-1 text-xs font-medium text-white opacity-60"
                                        >
                                            Print Resep Farmasi
                                        </button>
                                    </>
                                ) : (
                                    <>
                                        <button
                                            type="button"
                                            onClick={() => openPopupWindow(resepData.print_urls.etiket_farmasi, 'PrintEtiketWindow')}
                                            className="cursor-pointer rounded-lg bg-amber-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-amber-600"
                                        >
                                            Print Etiket Farmasi
                                        </button>
                                        <a
                                            href={resepData.print_urls.resep_farmasi}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-emerald-700"
                                        >
                                            Print Resep Farmasi
                                        </a>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                )}
            </Modal>

            {/* Modal Monitoring TaskId BPJS & Proses Pengisian */}
            <Modal
                open={taskModalOpen}
                onClose={() => setTaskModalOpen(false)}
                title={
                    taskData
                        ? `Monitoring TaskId BPJS & Proses Pengisian — ${taskData.info.nama} (${taskData.info.kodebooking})`
                        : 'Monitoring TaskId BPJS & Proses Pengisian'
                }
                size="xl"
                footer={
                    <div className="flex w-full flex-wrap items-center justify-between gap-2">
                        <button
                            type="button"
                            disabled={!taskData || checkingBpjs}
                            onClick={() => void handleCekListTaskBpjs()}
                            className="cursor-pointer rounded-lg bg-cyan-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-cyan-700 disabled:opacity-60"
                        >
                            {checkingBpjs ? 'Mengecek BPJS...' : 'Cek List TaskId BPJS'}
                        </button>
                        <div className="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                disabled={!taskData || savingTask}
                                onClick={() => handleSaveTask(false)}
                                className={riltButtonPrimaryClass}
                            >
                                {savingTask ? 'Menyimpan...' : 'Simpan TaskId'}
                            </button>
                            <button
                                type="button"
                                disabled={!taskData || savingTask}
                                onClick={() => handleSaveTask(true)}
                                className="cursor-pointer rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
                            >
                                {savingTask ? 'Proses...' : 'Simpan & Sync BPJS'}
                            </button>
                            <button type="button" onClick={() => setTaskModalOpen(false)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>
                    </div>
                }
            >
                {taskLoading || !taskData ? (
                    <div className="py-8 text-center text-sm text-slate-500">Memuat data monitoring TaskId...</div>
                ) : (
                    <div className="space-y-4 text-xs">
                        {/* Summary 3 Kolom */}
                        <div className="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/60 md:grid-cols-3">
                            <div className="space-y-0.5 md:border-r md:border-slate-200 md:pr-3 dark:md:border-slate-700">
                                <div className="font-bold text-blue-600 dark:text-blue-400">Pasien &amp; Poli</div>
                                <div>
                                    <b>No RM / Nama:</b> {taskData.info.norm} — <b>{taskData.info.nama}</b>
                                </div>
                                <div>
                                    <b>Tgl Periksa:</b> {taskData.info.tanggalperiksa} | <b>Poli:</b> {taskData.info.poli}
                                </div>
                                <div>
                                    <b>Dokter:</b> {taskData.info.dokter}
                                </div>
                            </div>
                            <div className="space-y-0.5 md:border-r md:border-slate-200 md:pr-3 dark:md:border-slate-700">
                                <div className="font-bold text-blue-600 dark:text-blue-400">Informasi Antrian</div>
                                <div>
                                    <b>Kode Booking:</b> <code className="font-bold">{taskData.info.kodebooking}</code>{' '}
                                    <span className="text-slate-500">(ID: #{taskData.info.id})</span>
                                </div>
                                <div>
                                    <b>No Antrean:</b> {taskData.info.nomorantrean} | <b>Method:</b> {taskData.info.method} |{' '}
                                    <b>Bridging:</b>{' '}
                                    <span
                                        className={`rounded px-1 py-0.5 text-[10px] ${
                                            taskData.info.bridgingantrian
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-slate-200 text-slate-700'
                                        }`}
                                    >
                                        {taskData.info.bridgingantrian ? 'Ya' : 'Tidak'}
                                    </span>
                                </div>
                                <div className="flex flex-wrap items-center gap-1">
                                    <span>
                                        <b>Jenis Resep:</b> {taskData.info.jenisresep} | <b>Sync:</b>
                                    </span>
                                    <span
                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                            taskData.info.sync_antrian
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-amber-100 text-amber-800'
                                        }`}
                                    >
                                        {taskData.info.sync_antrian ? 'Sudah Sync' : 'Belum Sync'}
                                    </span>
                                    <span className="rounded bg-cyan-100 px-1.5 py-0.5 text-[10px] font-medium text-cyan-800">
                                        TaskId: {taskData.info.taskid}
                                    </span>
                                </div>
                            </div>
                            <div className="space-y-0.5">
                                <div className="font-bold text-blue-600 dark:text-blue-400">Informasi Kunjungan</div>
                                <div>
                                    <b>Kode Kunjungan:</b> <code className="font-bold">{taskData.info.kodekunjungan}</code>{' '}
                                    {taskData.info.kunjungan_id && (
                                        <span className="text-slate-500">
                                            (ID: #{taskData.info.kunjungan_id} / Counter: {taskData.info.counter})
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <b>Penjamin:</b>{' '}
                                    <span
                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                            taskData.info.jenispasien === 'JKN'
                                                ? 'bg-blue-100 text-blue-800'
                                                : 'bg-slate-200 text-slate-700'
                                        }`}
                                    >
                                        {taskData.info.jenispasien}
                                    </span>{' '}
                                    | <b>No Kartu:</b> {taskData.info.nomorkartu}
                                </div>
                                <div>
                                    <b>No SEP:</b> <b>{taskData.info.sep}</b>
                                    {taskData.info.nomorreferensi && (
                                        <div className="text-slate-500">Ref: {taskData.info.nomorreferensi}</div>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* 2 Kolom: Tracking Petugas & Form Koreksi TaskId */}
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                            {/* Kolom Kiri: 6 Tahap Riwayat Proses */}
                            <div>
                                <h4 className="mb-2 text-xs font-bold text-blue-700 dark:text-blue-300">
                                    Riwayat Proses &amp; Petugas Pengisi
                                </h4>
                                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                    <table className="w-full text-left text-xs">
                                        <thead className="bg-slate-50 dark:bg-slate-800">
                                            <tr className="border-b dark:border-slate-700">
                                                <th className="w-28 p-2">Tahap</th>
                                                <th className="w-20 p-2">Status</th>
                                                <th className="p-2">Petugas / Waktu / Detail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr className="border-b dark:border-slate-800">
                                                <td className="p-2 font-semibold">1. Pendaftaran</td>
                                                <td className="p-2">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                                            taskData.stages.pendaftaran.done
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-slate-200 text-slate-600'
                                                        }`}
                                                    >
                                                        {taskData.stages.pendaftaran.done ? 'Selesai' : 'Belum'}
                                                    </span>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.pendaftaran.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        Method: {taskData.stages.pendaftaran.method} | Masuk:{' '}
                                                        {taskData.stages.pendaftaran.waktu}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr className="border-b dark:border-slate-800">
                                                <td className="p-2 font-semibold">2. Keperawatan</td>
                                                <td className="p-2">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                                            taskData.stages.keperawatan.done
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-amber-100 text-amber-800'
                                                        }`}
                                                    >
                                                        {taskData.stages.keperawatan.done ? 'Selesai' : 'Belum'}
                                                    </span>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.keperawatan.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        Waktu: {taskData.stages.keperawatan.waktu}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr className="border-b dark:border-slate-800">
                                                <td className="p-2 font-semibold">3. Dokter Poli</td>
                                                <td className="p-2">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                                            taskData.stages.dokter.done
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-amber-100 text-amber-800'
                                                        }`}
                                                    >
                                                        {taskData.stages.dokter.done ? 'Selesai' : 'Belum'}
                                                    </span>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.dokter.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        Waktu: {taskData.stages.dokter.waktu}
                                                        {taskData.stages.dokter.icd1 && (
                                                            <>
                                                                {' '}
                                                                | ICD-10: <b>{taskData.stages.dokter.icd1}</b>
                                                            </>
                                                        )}
                                                    </div>
                                                    {taskData.stages.dokter.resep_kode && (
                                                        <div className="text-[11px] text-cyan-700 dark:text-cyan-400">
                                                            e-Resep: <b>{taskData.stages.dokter.resep_kode}</b> (
                                                            {taskData.stages.dokter.resep_waktu})
                                                        </div>
                                                    )}
                                                </td>
                                            </tr>
                                            <tr className="border-b dark:border-slate-800">
                                                <td className="p-2 font-semibold">4. Farmasi</td>
                                                <td className="p-2">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                                            taskData.stages.farmasi.status === 'Diserahkan'
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : taskData.stages.farmasi.status === 'Proses'
                                                                  ? 'bg-blue-100 text-blue-800'
                                                                  : taskData.stages.farmasi.status === 'Order Baru'
                                                                    ? 'bg-amber-100 text-amber-800'
                                                                    : 'border border-slate-200 bg-slate-50 text-slate-500'
                                                        }`}
                                                    >
                                                        {taskData.stages.farmasi.status}
                                                    </span>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.farmasi.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        Terima: {taskData.stages.farmasi.waktu_terima}
                                                        <br />
                                                        Serah: {taskData.stages.farmasi.waktu_serah}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr className="border-b dark:border-slate-800">
                                                <td className="p-2 font-semibold">5. Kasir / Billing</td>
                                                <td className="p-2">
                                                    <span
                                                        className={`rounded px-1.5 py-0.5 text-[10px] font-medium ${
                                                            taskData.stages.kasir.done
                                                                ? 'bg-emerald-100 text-emerald-700'
                                                                : 'bg-amber-100 text-amber-800'
                                                        }`}
                                                    >
                                                        {taskData.stages.kasir.done ? 'Selesai' : 'Aktif'}
                                                    </span>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.kasir.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        {taskData.stages.kasir.jumlah_tindakan} tindakan (
                                                        {formatRupiah(taskData.stages.kasir.total_layanan)})
                                                        {taskData.stages.kasir.tgl_pulang &&
                                                            ` | Pulang: ${taskData.stages.kasir.tgl_pulang}`}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td className="p-2 font-semibold">6. Rekam Medis / Auditor</td>
                                                <td className="p-2">
                                                    <div className="flex flex-col gap-1">
                                                        <span
                                                            className={`rounded px-1.5 py-0.5 text-center text-[10px] font-medium ${
                                                                taskData.stages.rekammedis.synced
                                                                    ? 'bg-emerald-100 text-emerald-700'
                                                                    : 'bg-slate-200 text-slate-600'
                                                            }`}
                                                        >
                                                            {taskData.stages.rekammedis.synced ? 'Synced' : 'Pending'}
                                                        </span>
                                                        {taskData.stages.rekammedis.teraudit && (
                                                            <span className="rounded bg-cyan-100 px-1.5 py-0.5 text-center text-[10px] font-medium text-cyan-800">
                                                                Teraudit
                                                            </span>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="p-2">
                                                    <div className="font-semibold">{taskData.stages.rekammedis.pic}</div>
                                                    <div className="text-[11px] text-slate-500">
                                                        Sync BPJS: {taskData.stages.rekammedis.sync_by} | Update:{' '}
                                                        {taskData.stages.rekammedis.updated_at}
                                                    </div>
                                                    {taskData.stages.rekammedis.audit_history.length > 0 && (
                                                        <div className="mt-1.5 border-t border-slate-200 pt-1 text-[11px] dark:border-slate-700">
                                                            <b className="text-cyan-700">Riwayat Audit:</b>
                                                            {taskData.stages.rekammedis.audit_history.map((aud, i) => (
                                                                <div key={i} className="text-slate-500">
                                                                    • <b>{aud.user_name ?? '-'}</b> ({aud.role ?? 'Auditor'}) —{' '}
                                                                    {aud.bagian ?? 'dokter'}
                                                                    {aud.changed_fields && aud.changed_fields.length > 0 && (
                                                                        <>
                                                                            {' '}
                                                                            [<code>{aud.changed_fields.join(', ')}</code>]
                                                                        </>
                                                                    )}{' '}
                                                                    ({aud.waktu ?? '-'})
                                                                </div>
                                                            ))}
                                                        </div>
                                                    )}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {/* Kolom Kanan: Monitoring & Koreksi TaskId BPJS */}
                            <div className="space-y-2.5">
                                <div className="flex flex-wrap items-center justify-between gap-2">
                                    <h4 className="text-xs font-bold text-blue-700 dark:text-blue-300">
                                        Monitoring &amp; Koreksi TaskId BPJS
                                    </h4>
                                    <button
                                        type="button"
                                        onClick={handleAutoFillTaskIds}
                                        title="Lengkapi otomatis TaskId yang kosong berurutan menggunakan waktu pendaftaran, e-resep, & farmasi"
                                        className="cursor-pointer rounded-lg bg-amber-500 px-2 py-1 text-[11px] font-medium text-white hover:bg-amber-600"
                                    >
                                        Auto-Isi TaskId Kosong
                                    </button>
                                </div>

                                <div>
                                    <label className="mb-1 block font-semibold">Status TaskId Terakhir</label>
                                    <select
                                        value={taskForm.taskid}
                                        onChange={(e) => setTaskForm({ ...taskForm, taskid: Number(e.target.value) })}
                                        className={riltInputClass}
                                    >
                                        <option value={0}>0 - Belum Checkin</option>
                                        <option value={1}>1 - Tunggu Pendaftaran</option>
                                        <option value={2}>2 - Proses Pendaftaran</option>
                                        <option value={3}>3 - Tunggu Poliklinik</option>
                                        <option value={4}>4 - Pelayanan Poliklinik</option>
                                        <option value={5}>5 - Tunggu Farmasi</option>
                                        <option value={6}>6 - Racik Obat Farmasi</option>
                                        <option value={7}>7 - Selesai Pelayanan</option>
                                        <option value={99}>99 - Batal</option>
                                    </select>
                                </div>

                                <div className="space-y-1.5">
                                    {TASK_LABELS.map(({ num, label }) => {
                                        const key = `taskid${num}` as
                                            | 'taskid1'
                                            | 'taskid2'
                                            | 'taskid3'
                                            | 'taskid4'
                                            | 'taskid5'
                                            | 'taskid6'
                                            | 'taskid7';
                                        return (
                                            <div key={num} className="grid grid-cols-1 items-center gap-1 sm:grid-cols-2">
                                                <label className="text-[11px] text-slate-600 dark:text-slate-300">{label}</label>
                                                <input
                                                    type="datetime-local"
                                                    step="1"
                                                    value={taskForm[key]}
                                                    onChange={(e) => setTaskForm({ ...taskForm, [key]: e.target.value })}
                                                    className={riltInputClass}
                                                />
                                            </div>
                                        );
                                    })}
                                </div>

                                <div>
                                    <label className="mb-1 block font-semibold">Keterangan Antrian</label>
                                    <input
                                        type="text"
                                        value={taskForm.keterangan}
                                        onChange={(e) => setTaskForm({ ...taskForm, keterangan: e.target.value })}
                                        placeholder="Catatan / keterangan pelayanan..."
                                        className={riltInputClass}
                                    />
                                </div>
                            </div>
                        </div>

                        {/* Hasil Cek List TaskId Live dari Server BPJS */}
                        {bpjsTaskMessage !== null && (
                            <div className="border-t border-slate-200 pt-3 dark:border-slate-700">
                                <div className="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <h4 className="text-xs font-bold text-cyan-700 dark:text-cyan-300">
                                        Hasil Cek List TaskId BPJS (<code>antrean/getlisttask</code>)
                                    </h4>
                                    <span
                                        className={`rounded px-2 py-0.5 text-[11px] font-medium ${
                                            bpjsTaskCode === 200
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-amber-100 text-amber-800'
                                        }`}
                                    >
                                        HTTP/BPJS {bpjsTaskCode}: {bpjsTaskMessage}
                                    </span>
                                </div>
                                {bpjsTaskList.length > 0 ? (
                                    <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                                        <table className="w-full text-left text-xs">
                                            <thead className="bg-slate-50 dark:bg-slate-800">
                                                <tr className="border-b dark:border-slate-700">
                                                    <th className="p-2">TaskId</th>
                                                    <th className="p-2">Nama Task</th>
                                                    <th className="p-2">Waktu RS (Terkirim)</th>
                                                    <th className="p-2">Waktu Server BPJS</th>
                                                    <th className="p-2">Kode Booking</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {bpjsTaskList.map((bt, idx) => (
                                                    <tr key={idx} className="border-b dark:border-slate-800">
                                                        <td className="p-2">
                                                            <span className="rounded bg-blue-100 px-1.5 py-0.5 font-mono font-medium text-blue-800">
                                                                {bt.taskid ?? '-'}
                                                            </span>
                                                        </td>
                                                        <td className="p-2">{bt.taskname ?? '-'}</td>
                                                        <td className="p-2 font-semibold">{bt.wakturs ?? '-'}</td>
                                                        <td className="p-2">{bt.waktu ?? '-'}</td>
                                                        <td className="p-2 font-mono">{bt.kodebooking ?? taskData.info.kodebooking}</td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                ) : (
                                    <div className="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-slate-500 dark:border-slate-700 dark:bg-slate-800">
                                        Belum ada data TaskId yang tercatat di server BPJS untuk kode booking{' '}
                                        <code>{taskData.info.kodebooking}</code>.
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                )}
            </Modal>
        </AppLayout>
    );
}
