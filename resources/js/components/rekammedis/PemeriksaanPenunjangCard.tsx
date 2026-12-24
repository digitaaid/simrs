import React, { FormEvent, useCallback, useEffect, useRef, useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import { showRiltToast } from '@/lib/toast';
import type {
    PenunjangBerkasItem,
    PenunjangExpertiseData,
    PenunjangHasilItem,
    PenunjangItem,
} from './types';

type PenunjangTab = 'berkas' | 'laboratorium' | 'radiologi' | 'penunjang';
type HasilJenis = 'laboratorium' | 'radiologi' | 'penunjang';

interface PemeriksaanPenunjangCardProps {
    kodebooking: string;
    initialBerkas: PenunjangBerkasItem[];
    initialExpertise: PenunjangExpertiseData;
    penunjangOrders?: PenunjangItem[];
    onBerkasCountChange?: (count: number) => void;
}

interface HasilMeta {
    current_page: number;
    last_page: number;
    total: number;
}

interface HasilDefaults {
    norm: string;
    nama: string;
    nik: string;
    nomorkartu: string;
}

const LABEL_SUGGESTIONS = [
    'Hasil Laboratorium',
    'Hasil Radiologi',
    'Penunjang Lainnya',
    'Resume Medis',
    'Surat Rujukan',
    'Surat Kontrol',
];

function getCsrf(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

function getTabLabel(jenis: HasilJenis): string {
    if (jenis === 'laboratorium') return 'Laboratorium';
    if (jenis === 'radiologi') return 'Radiologi';
    return 'Penunjang Lainnya';
}

function getUploadButtonLabel(jenis: HasilJenis): string {
    if (jenis === 'laboratorium') return 'Upload Laboratorium';
    if (jenis === 'radiologi') return 'Upload Radiologi';
    return 'Upload Penunjang';
}

function formatFirstError(json: any, fallback: string): string {
    if (json?.errors && typeof json.errors === 'object') {
        const firstVal = Object.values(json.errors)[0];
        if (Array.isArray(firstVal) && typeof firstVal[0] === 'string') {
            return firstVal[0];
        }
    }
    if (typeof json?.message === 'string' && json.message.trim() !== '') {
        return json.message;
    }
    return fallback;
}

export function PemeriksaanPenunjangCard({
    kodebooking,
    initialBerkas,
    initialExpertise,
    penunjangOrders = [],
    onBerkasCountChange,
}: PemeriksaanPenunjangCardProps) {
    const [activeTab, setActiveTab] = useState<PenunjangTab>('berkas');

    // Berkas upload state
    const [berkasList, setBerkasList] = useState<PenunjangBerkasItem[]>(initialBerkas);
    const [uploadNama, setUploadNama] = useState('');
    const [uploadLabel, setUploadLabel] = useState('');
    const [uploadFile, setUploadFile] = useState<File | null>(null);
    const [uploadingBerkas, setUploadingBerkas] = useState(false);
    const [berkasErrors, setBerkasErrors] = useState<Record<string, string>>({});
    const [previewBerkasId, setPreviewBerkasId] = useState<number | null>(null);
    const [berkasToDelete, setBerkasToDelete] = useState<PenunjangBerkasItem | null>(null);
    const [deletingBerkas, setDeletingBerkas] = useState(false);
    const berkasFileInputRef = useRef<HTMLInputElement | null>(null);

    // Expertise state
    const [expertise, setExpertise] = useState<PenunjangExpertiseData>(initialExpertise);
    const [labText, setLabText] = useState(initialExpertise.pemeriksaan_lab);
    const [radText, setRadText] = useState(initialExpertise.pemeriksaan_rad);
    const [penunjangText, setPenunjangText] = useState(initialExpertise.pemeriksaan_penunjang);
    const [terisiDariRiwayat, setTerisiDariRiwayat] = useState(initialExpertise.terisi_dari_riwayat);
    const [savingExpertise, setSavingExpertise] = useState(false);
    const [confirmRiwayatAction, setConfirmRiwayatAction] = useState<'muat' | 'kosongkan' | null>(null);

    // Hasil Lab / Radiologi / Penunjang Lainnya state
    const [hasilItems, setHasilItems] = useState<Record<HasilJenis, PenunjangHasilItem[]>>({
        laboratorium: [],
        radiologi: [],
        penunjang: [],
    });
    const [hasilMeta, setHasilMeta] = useState<Record<HasilJenis, HasilMeta>>({
        laboratorium: { current_page: 1, last_page: 1, total: 0 },
        radiologi: { current_page: 1, last_page: 1, total: 0 },
        penunjang: { current_page: 1, last_page: 1, total: 0 },
    });
    const [hasilDefaults, setHasilDefaults] = useState<HasilDefaults>({
        norm: '',
        nama: '',
        nik: '',
        nomorkartu: '',
    });
    const [hasilLoaded, setHasilLoaded] = useState<Record<HasilJenis, boolean>>({
        laboratorium: false,
        radiologi: false,
        penunjang: false,
    });
    const [loadingHasil, setLoadingHasil] = useState(false);

    // Form state for active hasil tab
    const [showHasilForm, setShowHasilForm] = useState(false);
    const [editingHasilId, setEditingHasilId] = useState<number | null>(null);
    const [hasilTanggal, setHasilTanggal] = useState(() => new Date().toISOString().slice(0, 10));
    const [hasilNorm, setHasilNorm] = useState('');
    const [hasilNama, setHasilNama] = useState('');
    const [hasilNik, setHasilNik] = useState('');
    const [hasilNomorkartu, setHasilNomorkartu] = useState('');
    const [hasilPemeriksaan, setHasilPemeriksaan] = useState('');
    const [hasilValue, setHasilValue] = useState('');
    const [hasilFile, setHasilFile] = useState<File | null>(null);
    const [savingHasil, setSavingHasil] = useState(false);
    const [previewHasilId, setPreviewHasilId] = useState<number | null>(null);
    const [hasilToDelete, setHasilToDelete] = useState<{ jenis: HasilJenis; item: PenunjangHasilItem } | null>(null);
    const [deletingHasil, setDeletingHasil] = useState(false);
    const hasilFileInputRef = useRef<HTMLInputElement | null>(null);

    const updateBerkasList = useCallback(
        (items: PenunjangBerkasItem[]) => {
            setBerkasList(items);
            onBerkasCountChange?.(items.length);
        },
        [onBerkasCountChange],
    );

    const fetchHasilTab = useCallback(
        async (jenis: HasilJenis, page = 1) => {
            setLoadingHasil(true);
            try {
                const res = await fetch(
                    `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/hasil/${jenis}?page=${page}`,
                    { headers: { Accept: 'application/json' } },
                );
                const json = await res.json();
                if (res.ok && json.ok) {
                    setHasilItems((prev) => ({ ...prev, [jenis]: json.items || [] }));
                    setHasilMeta((prev) => ({
                        ...prev,
                        [jenis]: json.meta || { current_page: 1, last_page: 1, total: 0 },
                    }));
                    if (json.defaults) {
                        setHasilDefaults(json.defaults);
                    }
                    setHasilLoaded((prev) => ({ ...prev, [jenis]: true }));
                } else {
                    showRiltToast('error', formatFirstError(json, `Gagal memuat data ${getTabLabel(jenis)}.`));
                }
            } catch {
                showRiltToast('error', `Terjadi kesalahan jaringan saat memuat data ${getTabLabel(jenis)}.`);
            } finally {
                setLoadingHasil(false);
            }
        },
        [kodebooking],
    );

    useEffect(() => {
        if (activeTab !== 'berkas' && !hasilLoaded[activeTab]) {
            void fetchHasilTab(activeTab, 1);
        }
    }, [activeTab, hasilLoaded, fetchHasilTab]);

    const handleSwitchTab = (tab: PenunjangTab) => {
        setActiveTab(tab);
        setShowHasilForm(false);
        setEditingHasilId(null);
        setPreviewHasilId(null);
    };

    // Upload Berkas handlers
    const handleUploadBerkas = async (e: FormEvent) => {
        e.preventDefault();
        setBerkasErrors({});

        const localErrors: Record<string, string> = {};
        if (!uploadNama.trim()) localErrors.nama = 'Nama berkas wajib diisi.';
        if (!uploadFile) localErrors.file = 'File berkas wajib dipilih.';
        if (Object.keys(localErrors).length > 0) {
            setBerkasErrors(localErrors);
            showRiltToast('warning', Object.values(localErrors)[0]);
            return;
        }

        const formData = new FormData();
        formData.append('nama', uploadNama.trim());
        formData.append('label', uploadLabel.trim());
        if (uploadFile) {
            formData.append('file', uploadFile);
        }

        setUploadingBerkas(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/berkas`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: formData,
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                updateBerkasList(json.berkas_pasiens || []);
                setUploadNama('');
                setUploadLabel('');
                setUploadFile(null);
                if (berkasFileInputRef.current) {
                    berkasFileInputRef.current.value = '';
                }
                showRiltToast('success', json.message || 'Berkas penunjang pasien berhasil diunggah.');
            } else {
                if (json?.errors) {
                    const mapped: Record<string, string> = {};
                    Object.entries(json.errors).forEach(([k, v]) => {
                        if (Array.isArray(v) && typeof v[0] === 'string') {
                            mapped[k] = v[0];
                        }
                    });
                    setBerkasErrors(mapped);
                }
                showRiltToast('error', formatFirstError(json, 'Gagal mengunggah berkas pasien.'));
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat mengunggah berkas.');
        } finally {
            setUploadingBerkas(false);
        }
    };

    const handleConfirmDeleteBerkas = async () => {
        if (!berkasToDelete) return;
        setDeletingBerkas(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/berkas/${berkasToDelete.id}`,
                {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                updateBerkasList(json.berkas_pasiens || []);
                if (previewBerkasId === berkasToDelete.id) {
                    setPreviewBerkasId(null);
                }
                showRiltToast('success', json.message || 'Berkas pasien berhasil dihapus.');
            } else {
                showRiltToast('error', formatFirstError(json, 'Gagal menghapus berkas pasien.'));
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menghapus berkas.');
        } finally {
            setDeletingBerkas(false);
            setBerkasToDelete(null);
        }
    };

    // Hasil Lab / Radiologi / Penunjang handlers
    const openCreateHasil = () => {
        if (showHasilForm && editingHasilId === null) {
            setShowHasilForm(false);
            return;
        }
        setEditingHasilId(null);
        setHasilTanggal(new Date().toISOString().slice(0, 10));
        setHasilNorm(hasilDefaults.norm);
        setHasilNama(hasilDefaults.nama);
        setHasilNik(hasilDefaults.nik);
        setHasilNomorkartu(hasilDefaults.nomorkartu);
        setHasilPemeriksaan('');
        setHasilValue('');
        setHasilFile(null);
        if (hasilFileInputRef.current) {
            hasilFileInputRef.current.value = '';
        }
        setShowHasilForm(true);
    };

    const openEditHasil = (item: PenunjangHasilItem) => {
        if (showHasilForm && editingHasilId === item.id) {
            setShowHasilForm(false);
            return;
        }
        setEditingHasilId(item.id);
        setHasilTanggal(item.tanggal || new Date().toISOString().slice(0, 10));
        setHasilNorm(item.norm || hasilDefaults.norm);
        setHasilNama(item.nama || hasilDefaults.nama);
        setHasilNik(item.nik || hasilDefaults.nik);
        setHasilNomorkartu(item.nomorkartu || hasilDefaults.nomorkartu);
        setHasilPemeriksaan(item.pemeriksaan || '');
        setHasilValue(item.hasil || '');
        setHasilFile(null);
        if (hasilFileInputRef.current) {
            hasilFileInputRef.current.value = '';
        }
        setShowHasilForm(true);
    };

    const handleSaveHasil = async (e: FormEvent, jenis: HasilJenis) => {
        e.preventDefault();
        if (!hasilTanggal || !hasilPemeriksaan.trim() || !hasilValue.trim()) {
            showRiltToast('warning', 'Tanggal periksa, pemeriksaan, dan hasil/expertise wajib diisi.');
            return;
        }

        const formData = new FormData();
        if (editingHasilId) {
            formData.append('id', String(editingHasilId));
        }
        formData.append('tanggal', hasilTanggal);
        formData.append('norm', hasilNorm);
        formData.append('nama', hasilNama);
        formData.append('nik', hasilNik);
        formData.append('nomorkartu', hasilNomorkartu);
        formData.append('pemeriksaan', hasilPemeriksaan.trim());
        formData.append('hasil', hasilValue.trim());
        if (hasilFile) {
            formData.append('file', hasilFile);
        }

        setSavingHasil(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/hasil/${jenis}`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: formData,
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setShowHasilForm(false);
                setEditingHasilId(null);
                setHasilFile(null);
                if (hasilFileInputRef.current) {
                    hasilFileInputRef.current.value = '';
                }
                showRiltToast('success', json.message || 'Data berhasil disimpan.');
                await fetchHasilTab(jenis, hasilMeta[jenis].current_page || 1);
            } else {
                showRiltToast('error', formatFirstError(json, 'Gagal menyimpan data.'));
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menyimpan data.');
        } finally {
            setSavingHasil(false);
        }
    };

    const handleConfirmDeleteHasil = async () => {
        if (!hasilToDelete) return;
        const { jenis, item } = hasilToDelete;
        setDeletingHasil(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/hasil/${jenis}/${item.id}`,
                {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                if (previewHasilId === item.id) {
                    setPreviewHasilId(null);
                }
                showRiltToast('success', json.message || 'Data berhasil dihapus.');
                await fetchHasilTab(jenis, hasilMeta[jenis].current_page || 1);
            } else {
                showRiltToast('error', formatFirstError(json, 'Gagal menghapus data.'));
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menghapus data.');
        } finally {
            setDeletingHasil(false);
            setHasilToDelete(null);
        }
    };

    // Expertise handlers
    const handleMuatDariRiwayat = () => {
        const riwayat = expertise.riwayat_expertise;
        if (!riwayat) {
            showRiltToast('warning', 'Pasien belum memiliki riwayat expertise penunjang sebelumnya.');
            setConfirmRiwayatAction(null);
            return;
        }
        setLabText(riwayat.pemeriksaan_lab || '');
        setRadText(riwayat.pemeriksaan_rad || '');
        setPenunjangText(riwayat.pemeriksaan_penunjang || '');
        setTerisiDariRiwayat(true);
        setConfirmRiwayatAction(null);
        showRiltToast('info', 'Expertise penunjang diisi dari riwayat kunjungan sebelumnya. Silakan sesuaikan lalu simpan.');
    };

    const handleKosongkanExpertise = () => {
        setLabText('');
        setRadText('');
        setPenunjangText('');
        setTerisiDariRiwayat(false);
        setConfirmRiwayatAction(null);
        showRiltToast('info', 'Isian expertise penunjang telah dikosongkan.');
    };

    const handleSimpanExpertise = async () => {
        setSavingExpertise(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/penunjang/expertise`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({
                        pemeriksaan_lab: labText,
                        pemeriksaan_rad: radText,
                        pemeriksaan_penunjang: penunjangText,
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                if (json.expertise) {
                    setExpertise(json.expertise);
                    setLabText(json.expertise.pemeriksaan_lab || '');
                    setRadText(json.expertise.pemeriksaan_rad || '');
                    setPenunjangText(json.expertise.pemeriksaan_penunjang || '');
                    setTerisiDariRiwayat(Boolean(json.expertise.terisi_dari_riwayat));
                }
                showRiltToast(
                    'success',
                    json.message || 'Expertise laboratorium, radiologi, & penunjang lainnya berhasil disimpan.',
                );
            } else {
                showRiltToast('error', formatFirstError(json, 'Gagal menyimpan expertise penunjang.'));
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat menyimpan expertise penunjang.');
        } finally {
            setSavingExpertise(false);
        }
    };

    const tabButtonClass = (tab: PenunjangTab) =>
        `inline-flex items-center gap-1.5 rounded-t-md px-3 py-2 text-xs font-medium transition ${
            activeTab === tab
                ? 'bg-white text-brand shadow-sm dark:bg-slate-900'
                : 'text-white/90 hover:bg-white/10 hover:text-white'
        }`;

    const renderHasilTab = (jenis: HasilJenis) => {
        const items = hasilItems[jenis];
        const meta = hasilMeta[jenis];

        return (
            <div className="space-y-3">
                {showHasilForm && (
                    <form
                        onSubmit={(e) => void handleSaveHasil(e, jenis)}
                        className="rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/50"
                    >
                        <div className="mb-2 flex items-center justify-between">
                            <div className="text-xs font-semibold text-brand">
                                {editingHasilId
                                    ? `Edit Hasil ${getTabLabel(jenis)}`
                                    : getUploadButtonLabel(jenis)}
                            </div>
                        </div>
                        <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-2">
                            <div className="space-y-2">
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Tanggal Periksa <span className="text-red-500">*</span>
                                    </span>
                                    <input
                                        type="date"
                                        value={hasilTanggal}
                                        onChange={(e) => setHasilTanggal(e.target.value)}
                                        className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                        required
                                    />
                                </label>
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        No RM
                                    </span>
                                    <input
                                        type="text"
                                        value={hasilNorm}
                                        readOnly
                                        className="w-full rounded border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-xs text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                                    />
                                </label>
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Nama
                                    </span>
                                    <input
                                        type="text"
                                        value={hasilNama}
                                        onChange={(e) => setHasilNama(e.target.value)}
                                        className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                    />
                                </label>
                                <div className="grid grid-cols-2 gap-2">
                                    <label className="block">
                                        <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                            NIK
                                        </span>
                                        <input
                                            type="text"
                                            value={hasilNik}
                                            onChange={(e) => setHasilNik(e.target.value)}
                                            className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                        />
                                    </label>
                                    <label className="block">
                                        <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                            No Kartu
                                        </span>
                                        <input
                                            type="text"
                                            value={hasilNomorkartu}
                                            onChange={(e) => setHasilNomorkartu(e.target.value)}
                                            className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                        />
                                    </label>
                                </div>
                            </div>
                            <div className="space-y-2">
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        File {getTabLabel(jenis)}
                                    </span>
                                    <input
                                        ref={hasilFileInputRef}
                                        type="file"
                                        onChange={(e) => setHasilFile(e.target.files?.[0] ?? null)}
                                        className="w-full rounded border border-slate-300 bg-white px-2 py-1 text-xs file:mr-2 file:rounded file:border-0 file:bg-brand-soft file:px-2 file:py-1 file:text-xs file:font-medium file:text-brand dark:border-slate-600 dark:bg-slate-900"
                                    />
                                    <span className="mt-0.5 block text-[11px] text-slate-500">
                                        Maksimal 10 MB (opsional saat edit).
                                    </span>
                                </label>
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Pemeriksaan <span className="text-red-500">*</span>
                                    </span>
                                    <textarea
                                        rows={2}
                                        value={hasilPemeriksaan}
                                        onChange={(e) => setHasilPemeriksaan(e.target.value)}
                                        className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                        required
                                    />
                                </label>
                                <label className="block">
                                    <span className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Hasil / Expertise <span className="text-red-500">*</span>
                                    </span>
                                    <textarea
                                        rows={4}
                                        value={hasilValue}
                                        onChange={(e) => setHasilValue(e.target.value)}
                                        className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                        required
                                    />
                                </label>
                            </div>
                        </div>
                        <div className="mt-3 flex items-center gap-2">
                            <button
                                type="submit"
                                disabled={savingHasil}
                                className="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
                            >
                                {savingHasil ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <button
                                type="button"
                                onClick={() => setShowHasilForm(false)}
                                className="rounded bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700"
                            >
                                Tutup
                            </button>
                        </div>
                    </form>
                )}

                <div className="flex flex-wrap items-center justify-between gap-2">
                    <button
                        type="button"
                        onClick={openCreateHasil}
                        className="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700"
                    >
                        {showHasilForm && editingHasilId === null
                            ? 'Tutup Form'
                            : `+ ${getUploadButtonLabel(jenis)}`}
                    </button>
                    {loadingHasil && (
                        <span className="inline-flex items-center gap-1.5 text-xs text-brand">
                            <span className="h-3.5 w-3.5 animate-spin rounded-full border-2 border-brand border-t-transparent" />
                            Memuat data...
                        </span>
                    )}
                </div>

                <ResponsiveTable>
                    <table className="w-full text-left text-xs">
                        <thead>
                            <tr className="border-b bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                <th className="p-2 whitespace-nowrap">Tanggal</th>
                                <th className="p-2">Pemeriksaan</th>
                                <th className="p-2">Hasil/Expertise</th>
                                <th className="p-2 text-center whitespace-nowrap">Aksi</th>
                                <th className="p-2 whitespace-nowrap">PIC</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="p-4 text-center text-slate-500">
                                        {loadingHasil
                                            ? `Memuat data ${getTabLabel(jenis).toLowerCase()}...`
                                            : `Belum ada data ${getTabLabel(jenis).toLowerCase()} untuk pasien ini.`}
                                    </td>
                                </tr>
                            ) : (
                                items.map((item) => (
                                    <React.Fragment key={item.id}>
                                        <tr className="border-b hover:bg-slate-50/70 dark:border-slate-700 dark:hover:bg-slate-800/40">
                                            <td className="p-2 align-top whitespace-nowrap">{item.tanggal || '-'}</td>
                                            <td className="p-2 align-top font-medium">{item.pemeriksaan || '-'}</td>
                                            <td className="p-2 align-top">
                                                <pre className="whitespace-pre-wrap font-sans text-xs text-slate-700 dark:text-slate-200">
                                                    {item.hasil || '-'}
                                                </pre>
                                            </td>
                                            <td className="p-2 text-center align-top whitespace-nowrap">
                                                <div className="inline-flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setPreviewHasilId((prev) =>
                                                                prev === item.id ? null : item.id,
                                                            )
                                                        }
                                                        className={`rounded px-2 py-1 text-[11px] font-medium text-white ${
                                                            previewHasilId === item.id
                                                                ? 'bg-brand'
                                                                : 'bg-emerald-600 hover:bg-emerald-700'
                                                        }`}
                                                    >
                                                        Lihat
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => openEditHasil(item)}
                                                        className="rounded bg-amber-500 px-2 py-1 text-[11px] font-medium text-white hover:bg-amber-600"
                                                    >
                                                        Edit
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => setHasilToDelete({ jenis, item })}
                                                        className="rounded bg-red-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-red-700"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                            <td className="p-2 align-top whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                {item.pic || '-'}
                                            </td>
                                        </tr>
                                        {previewHasilId === item.id && (
                                            <tr className="border-b bg-slate-50 dark:border-slate-700 dark:bg-slate-800/40">
                                                <td colSpan={5} className="p-2">
                                                    <div className="overflow-hidden rounded border border-sky-200 bg-white dark:border-sky-800 dark:bg-slate-900">
                                                        <div className="flex items-center justify-between border-b border-sky-100 bg-sky-50 px-3 py-1.5 text-xs dark:border-sky-900 dark:bg-sky-950/40">
                                                            <span className="font-semibold text-sky-700 dark:text-sky-300">
                                                                Preview: {item.pemeriksaan || item.filename || 'Berkas'}
                                                            </span>
                                                            <div className="flex items-center gap-1.5">
                                                                {item.fileurl && (
                                                                    <a
                                                                        href={item.fileurl}
                                                                        target="_blank"
                                                                        rel="noreferrer"
                                                                        className="rounded border border-brand bg-white px-2 py-0.5 text-[11px] font-medium text-brand hover:bg-brand-soft"
                                                                    >
                                                                        Tab Baru
                                                                    </a>
                                                                )}
                                                                <button
                                                                    type="button"
                                                                    onClick={() => setPreviewHasilId(null)}
                                                                    className="rounded border border-slate-300 bg-white px-2 py-0.5 text-[11px] font-medium text-slate-600 hover:bg-slate-100"
                                                                >
                                                                    Tutup
                                                                </button>
                                                            </div>
                                                        </div>
                                                        {!item.fileurl ? (
                                                            <div className="p-4 text-center text-xs text-slate-500">
                                                                Tidak ada file lampiran untuk data ini.
                                                            </div>
                                                        ) : item.is_image ? (
                                                            <div className="flex justify-center bg-slate-100 p-2 dark:bg-slate-950">
                                                                <img
                                                                    src={item.fileurl}
                                                                    alt={item.pemeriksaan || 'Preview Hasil'}
                                                                    className="max-h-[520px] rounded object-contain"
                                                                />
                                                            </div>
                                                        ) : (
                                                            <iframe
                                                                src={item.fileurl}
                                                                title={`Preview ${item.pemeriksaan}`}
                                                                className="h-[520px] w-full border-0 bg-white"
                                                            />
                                                        )}
                                                    </div>
                                                </td>
                                            </tr>
                                        )}
                                    </React.Fragment>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {meta.last_page > 1 && (
                    <div className="flex items-center justify-between pt-1 text-xs text-slate-600">
                        <span>
                            Halaman {meta.current_page} dari {meta.last_page} ({meta.total} data)
                        </span>
                        <div className="flex items-center gap-1.5">
                            <button
                                type="button"
                                disabled={loadingHasil || meta.current_page <= 1}
                                onClick={() => void fetchHasilTab(jenis, meta.current_page - 1)}
                                className={riltButtonSecondaryClass}
                            >
                                Sebelumnya
                            </button>
                            <button
                                type="button"
                                disabled={loadingHasil || meta.current_page >= meta.last_page}
                                onClick={() => void fetchHasilTab(jenis, meta.current_page + 1)}
                                className={riltButtonSecondaryClass}
                            >
                                Berikutnya
                            </button>
                        </div>
                    </div>
                )}
            </div>
        );
    };

    return (
        <div className="overflow-hidden rounded-lg border border-brand-soft-border bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">
            {/* Header Tabs matching Livewire card-primary card-tabs */}
            <div className="flex flex-wrap items-center justify-between gap-2 bg-brand px-3 pt-2 text-white">
                <div className="flex flex-wrap items-center gap-1">
                    <h3 className="mr-3 pb-2 text-sm font-semibold">Pemeriksaan Penunjang</h3>
                    <button
                        type="button"
                        onClick={() => handleSwitchTab('berkas')}
                        className={tabButtonClass('berkas')}
                    >
                        <span>Upload Berkas</span>
                        {berkasList.length > 0 && (
                            <span
                                className={`rounded-full px-1.5 py-0.5 text-[10px] font-bold ${
                                    activeTab === 'berkas'
                                        ? 'bg-sky-100 text-sky-700'
                                        : 'bg-sky-400/30 text-white'
                                }`}
                            >
                                {berkasList.length}
                            </span>
                        )}
                    </button>
                    <button
                        type="button"
                        onClick={() => handleSwitchTab('laboratorium')}
                        className={tabButtonClass('laboratorium')}
                    >
                        Laboratorium
                    </button>
                    <button
                        type="button"
                        onClick={() => handleSwitchTab('radiologi')}
                        className={tabButtonClass('radiologi')}
                    >
                        Radiologi
                    </button>
                    <button
                        type="button"
                        onClick={() => handleSwitchTab('penunjang')}
                        className={tabButtonClass('penunjang')}
                    >
                        Penunjang Lainnya
                    </button>
                </div>

                <div className="flex items-center gap-2 pb-2 text-[11px]">
                    {expertise.sudah_diisi ? (
                        <>
                            <span className="rounded bg-emerald-500 px-2 py-0.5 font-semibold text-white">
                                Sudah Diisi
                            </span>
                            {(expertise.pic_simpan || expertise.waktu_simpan) && (
                                <span className="hidden text-white/90 md:inline">
                                    {expertise.pic_simpan || 'Petugas'}
                                    {expertise.waktu_simpan ? ` • ${expertise.waktu_simpan}` : ''}
                                </span>
                            )}
                        </>
                    ) : (
                        <span className="rounded bg-white/90 px-2 py-0.5 font-semibold text-slate-600">
                            Belum Diisi
                        </span>
                    )}
                </div>
            </div>

            {/* Body */}
            <div className="space-y-4 p-4">
                {activeTab === 'berkas' && (
                    <div className="space-y-3">
                        {/* Form Upload Berkas Pasien */}
                        <form
                            onSubmit={(e) => void handleUploadBerkas(e)}
                            className="rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-800/50"
                        >
                            <div className="mb-2 text-xs font-semibold text-brand">
                                Unggah Berkas Penunjang Pasien
                            </div>
                            <div className="grid grid-cols-1 gap-2.5 text-xs md:grid-cols-12 md:items-end">
                                <div className="md:col-span-4">
                                    <label className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Nama Berkas <span className="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        value={uploadNama}
                                        onChange={(e) => setUploadNama(e.target.value)}
                                        placeholder="Mis. Hasil Lab / Foto Thorax / EKG"
                                        className={`w-full rounded border bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:bg-slate-900 ${
                                            berkasErrors.nama ? 'border-red-500' : 'border-slate-300 dark:border-slate-600'
                                        }`}
                                    />
                                    {berkasErrors.nama && (
                                        <p className="mt-0.5 text-[11px] text-red-600">{berkasErrors.nama}</p>
                                    )}
                                </div>
                                <div className="md:col-span-3">
                                    <label className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        Label / Kategori
                                    </label>
                                    <input
                                        type="text"
                                        list="penunjangLabelSuggestions"
                                        value={uploadLabel}
                                        onChange={(e) => setUploadLabel(e.target.value)}
                                        placeholder="Pilih atau ketik label..."
                                        className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                                    />
                                    <datalist id="penunjangLabelSuggestions">
                                        {LABEL_SUGGESTIONS.map((s) => (
                                            <option key={s} value={s} />
                                        ))}
                                    </datalist>
                                </div>
                                <div className="md:col-span-3">
                                    <label className="mb-1 block font-medium text-slate-700 dark:text-slate-200">
                                        File Berkas <span className="text-red-500">*</span>
                                    </label>
                                    <input
                                        ref={berkasFileInputRef}
                                        type="file"
                                        accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                        onChange={(e) => setUploadFile(e.target.files?.[0] ?? null)}
                                        className={`w-full rounded border bg-white px-2 py-1 text-xs file:mr-2 file:rounded file:border-0 file:bg-brand-soft file:px-2 file:py-0.5 file:text-xs file:font-medium file:text-brand dark:bg-slate-900 ${
                                            berkasErrors.file ? 'border-red-500' : 'border-slate-300 dark:border-slate-600'
                                        }`}
                                    />
                                    <span className="mt-0.5 block text-[10px] text-slate-500">
                                        PDF/JPG/PNG/WEBP/DOCX, maks. 10 MB.
                                    </span>
                                    {berkasErrors.file && (
                                        <p className="mt-0.5 text-[11px] text-red-600">{berkasErrors.file}</p>
                                    )}
                                </div>
                                <div className="md:col-span-2">
                                    <button
                                        type="submit"
                                        disabled={uploadingBerkas}
                                        className={`${riltButtonPrimaryClass} w-full justify-center`}
                                    >
                                        {uploadingBerkas ? 'Proses...' : 'Upload'}
                                    </button>
                                </div>
                            </div>
                        </form>

                        {/* Daftar Berkas Pasien */}
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                        <th className="w-10 p-2 text-center">#</th>
                                        <th className="p-2">Nama Berkas</th>
                                        <th className="p-2">Label</th>
                                        <th className="w-20 p-2 text-center">Tipe</th>
                                        <th className="p-2 whitespace-nowrap">Kunjungan</th>
                                        <th className="p-2 whitespace-nowrap">Tanggal Upload</th>
                                        <th className="w-28 p-2 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {berkasList.length === 0 ? (
                                        <tr>
                                            <td colSpan={7} className="p-4 text-center text-slate-500">
                                                Belum ada berkas pasien yang diunggah.
                                            </td>
                                        </tr>
                                    ) : (
                                        berkasList.map((berkas, idx) => (
                                            <React.Fragment key={berkas.id}>
                                                <tr className="border-b hover:bg-slate-50/70 dark:border-slate-700 dark:hover:bg-slate-800/40">
                                                    <td className="p-2 text-center text-slate-500">{idx + 1}</td>
                                                    <td className="p-2 font-medium text-slate-800 dark:text-slate-100">
                                                        {berkas.nama}
                                                        {berkas.is_kunjungan_ini && (
                                                            <span className="ml-1.5 rounded bg-brand px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                                                Kunjungan Ini
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="p-2">
                                                        {berkas.label ? (
                                                            <span className="rounded bg-sky-100 px-1.5 py-0.5 text-[10px] font-semibold text-sky-700 dark:bg-sky-900/40 dark:text-sky-300">
                                                                {berkas.label}
                                                            </span>
                                                        ) : (
                                                            <span className="text-slate-400">-</span>
                                                        )}
                                                    </td>
                                                    <td className="p-2 text-center">
                                                        <span
                                                            className={`rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase text-white ${
                                                                berkas.is_pdf
                                                                    ? 'bg-red-600'
                                                                    : berkas.is_image
                                                                      ? 'bg-emerald-600'
                                                                      : 'bg-slate-500'
                                                            }`}
                                                        >
                                                            {berkas.type}
                                                        </span>
                                                    </td>
                                                    <td className="p-2 font-mono text-[11px] whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                        {berkas.kode_kunjungan || '-'}
                                                    </td>
                                                    <td className="p-2 text-[11px] whitespace-nowrap text-slate-600 dark:text-slate-300">
                                                        {berkas.created_at || '-'}
                                                    </td>
                                                    <td className="p-2 text-center whitespace-nowrap">
                                                        <div className="inline-flex items-center gap-1">
                                                            {berkas.fileurl && (
                                                                <button
                                                                    type="button"
                                                                    onClick={() =>
                                                                        setPreviewBerkasId((prev) =>
                                                                            prev === berkas.id ? null : berkas.id,
                                                                        )
                                                                    }
                                                                    className={`rounded px-2 py-1 text-[11px] font-medium text-white ${
                                                                        previewBerkasId === berkas.id
                                                                            ? 'bg-brand'
                                                                            : 'bg-sky-600 hover:bg-sky-700'
                                                                    }`}
                                                                    title={
                                                                        previewBerkasId === berkas.id
                                                                            ? 'Tutup Preview'
                                                                            : 'Lihat Berkas'
                                                                    }
                                                                >
                                                                    Lihat
                                                                </button>
                                                            )}
                                                            <button
                                                                type="button"
                                                                onClick={() => setBerkasToDelete(berkas)}
                                                                className="rounded bg-red-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-red-700"
                                                                title="Hapus Berkas"
                                                            >
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                {previewBerkasId === berkas.id && berkas.fileurl && (
                                                    <tr className="border-b bg-slate-50 dark:border-slate-700 dark:bg-slate-800/40">
                                                        <td colSpan={7} className="p-2">
                                                            <div className="overflow-hidden rounded border border-sky-200 bg-white dark:border-sky-800 dark:bg-slate-900">
                                                                <div className="flex items-center justify-between border-b border-sky-100 bg-sky-50 px-3 py-1.5 text-xs dark:border-sky-900 dark:bg-sky-950/40">
                                                                    <span className="font-semibold text-sky-700 dark:text-sky-300">
                                                                        Preview: {berkas.nama}
                                                                    </span>
                                                                    <div className="flex items-center gap-1.5">
                                                                        <a
                                                                            href={berkas.fileurl}
                                                                            target="_blank"
                                                                            rel="noreferrer"
                                                                            className="rounded border border-brand bg-white px-2 py-0.5 text-[11px] font-medium text-brand hover:bg-brand-soft"
                                                                        >
                                                                            Tab Baru
                                                                        </a>
                                                                        <button
                                                                            type="button"
                                                                            onClick={() => setPreviewBerkasId(null)}
                                                                            className="rounded border border-slate-300 bg-white px-2 py-0.5 text-[11px] font-medium text-slate-600 hover:bg-slate-100"
                                                                        >
                                                                            Tutup
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                {berkas.is_image ? (
                                                                    <div className="flex justify-center bg-slate-100 p-2 dark:bg-slate-950">
                                                                        <img
                                                                            src={berkas.fileurl}
                                                                            alt={berkas.nama}
                                                                            className="max-h-[550px] rounded object-contain"
                                                                        />
                                                                    </div>
                                                                ) : (
                                                                    <iframe
                                                                        src={berkas.fileurl}
                                                                        title={`Preview ${berkas.nama}`}
                                                                        className="h-[550px] w-full border-0 bg-white"
                                                                    />
                                                                )}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                )}
                                            </React.Fragment>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </div>
                )}

                {activeTab === 'laboratorium' && renderHasilTab('laboratorium')}
                {activeTab === 'radiologi' && renderHasilTab('radiologi')}
                {activeTab === 'penunjang' && renderHasilTab('penunjang')}

                {/* Order Penunjang (jika ada dari modul order) */}
                {penunjangOrders.length > 0 && (
                    <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                        <div className="mb-2 text-xs font-semibold text-slate-700 dark:text-slate-200">
                            Order Pemeriksaan Penunjang ({penunjangOrders.length})
                        </div>
                        <ResponsiveTable>
                            <table className="w-full text-left text-xs">
                                <thead>
                                    <tr className="border-b bg-slate-50 text-slate-600 dark:border-slate-700 dark:bg-slate-800">
                                        <th className="p-2">Jenis</th>
                                        <th className="p-2">Nama Pemeriksaan</th>
                                        <th className="p-2">Hasil</th>
                                        <th className="p-2">Interpretasi</th>
                                        <th className="p-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {penunjangOrders.map((p) => (
                                        <tr key={p.id} className="border-b dark:border-slate-700">
                                            <td className="p-2 uppercase">{p.jenis}</td>
                                            <td className="p-2 font-medium">{p.nama_pemeriksaan}</td>
                                            <td className="p-2">{p.nilai_hasil || '-'}</td>
                                            <td className="p-2">{p.interpretasi || '-'}</td>
                                            <td className="p-2">{p.status || '-'}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </ResponsiveTable>
                    </div>
                )}

                <hr className="border-slate-200 dark:border-slate-700" />

                {/* Expertise Section matching Livewire ModalPemeriksaanPenunjang */}
                <div className="space-y-3">
                    <h4 className="text-xs font-bold text-brand">
                        Expertise Laboratorium, Radiologi, &amp; Penunjang Lainnya
                    </h4>

                    {terisiDariRiwayat ? (
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-sky-300 bg-sky-50 px-3 py-2 text-xs text-sky-900 dark:border-sky-800 dark:bg-sky-950/40 dark:text-sky-200">
                            <div>
                                <strong>Terisi Otomatis dari Riwayat Sebelumnya</strong>
                                {expertise.riwayat_sumber_tanggal && (
                                    <span>
                                        {' '}
                                        ({expertise.riwayat_sumber_tanggal}
                                        {expertise.riwayat_sumber_petugas
                                            ? ` — ${expertise.riwayat_sumber_petugas}`
                                            : ''}
                                        )
                                    </span>
                                )}
                                . Silakan periksa dan sesuaikan sebelum menyimpan.
                            </div>
                            <button
                                type="button"
                                onClick={() => setConfirmRiwayatAction('kosongkan')}
                                className="rounded border border-sky-400 bg-white px-2.5 py-1 text-[11px] font-medium text-sky-700 hover:bg-sky-100"
                            >
                                Kosongkan Form
                            </button>
                        </div>
                    ) : expertise.last_asesmen_id ? (
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 dark:border-slate-700 dark:bg-slate-800/40 dark:text-slate-300">
                            <div>
                                Pasien memiliki riwayat expertise penunjang sebelumnya
                                {expertise.riwayat_sumber_tanggal && (
                                    <span>
                                        {' '}
                                        (terakhir: <strong>{expertise.riwayat_sumber_tanggal}</strong>
                                        {expertise.riwayat_sumber_petugas
                                            ? `, ${expertise.riwayat_sumber_petugas}`
                                            : ''}
                                        )
                                    </span>
                                )}
                                .
                            </div>
                            <button
                                type="button"
                                onClick={() => setConfirmRiwayatAction('muat')}
                                className="rounded border border-sky-400 bg-white px-2.5 py-1 text-[11px] font-medium text-sky-700 hover:bg-sky-50"
                            >
                                Isi dari Riwayat Sebelumnya
                            </button>
                        </div>
                    ) : null}

                    <div className="grid grid-cols-1 gap-3 text-xs md:grid-cols-3">
                        <label className="block">
                            <span className="mb-1 block font-semibold text-slate-700 dark:text-slate-200">
                                Hasil Pemeriksaan Laboratorium
                            </span>
                            <textarea
                                rows={3}
                                value={labText}
                                onChange={(e) => setLabText(e.target.value)}
                                placeholder="Ringkasan hasil lab (mis. Hb, Leukosit, GDS, dll)..."
                                className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                            />
                        </label>
                        <label className="block">
                            <span className="mb-1 block font-semibold text-slate-700 dark:text-slate-200">
                                Hasil Pemeriksaan Radiologi
                            </span>
                            <textarea
                                rows={3}
                                value={radText}
                                onChange={(e) => setRadText(e.target.value)}
                                placeholder="Ringkasan hasil radiologi (mis. Ro Thorax, USG, CT-Scan)..."
                                className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                            />
                        </label>
                        <label className="block">
                            <span className="mb-1 block font-semibold text-slate-700 dark:text-slate-200">
                                Hasil Pemeriksaan Penunjang Lainnya
                            </span>
                            <textarea
                                rows={3}
                                value={penunjangText}
                                onChange={(e) => setPenunjangText(e.target.value)}
                                placeholder="Hasil penunjang lain (mis. EKG, Spirometri, Echo)..."
                                className="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand focus:outline-none dark:border-slate-600 dark:bg-slate-900"
                            />
                        </label>
                    </div>
                </div>
            </div>

            {/* Footer */}
            <div className="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 px-4 py-2.5 text-xs dark:border-slate-700 dark:bg-slate-800/50">
                <div className="text-slate-600 dark:text-slate-300">
                    {expertise.sudah_diisi && (expertise.pic_simpan || expertise.waktu_simpan) ? (
                        <span>
                            Terakhir disimpan oleh{' '}
                            <strong>{expertise.pic_simpan || 'Petugas'}</strong>
                            {expertise.waktu_simpan ? ` pada ${expertise.waktu_simpan}` : ''}
                        </span>
                    ) : (
                        <span>Belum ada expertise penunjang yang tersimpan pada kunjungan ini.</span>
                    )}
                </div>
                <button
                    type="button"
                    disabled={savingExpertise}
                    onClick={() => void handleSimpanExpertise()}
                    className="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
                >
                    {savingExpertise ? 'Menyimpan ...' : 'Simpan Expertise Penunjang'}
                </button>
            </div>

            <ConfirmDialog
                open={berkasToDelete !== null}
                title="Hapus Berkas Pasien"
                message={`Yakin ingin menghapus berkas '${berkasToDelete?.nama ?? ''}'?`}
                confirmLabel="Ya, Hapus"
                variant="danger"
                loading={deletingBerkas}
                onConfirm={() => void handleConfirmDeleteBerkas()}
                onClose={() => setBerkasToDelete(null)}
            />
            <ConfirmDialog
                open={hasilToDelete !== null}
                title="Hapus Hasil Penunjang"
                message={`Apakah anda yakin akan menghapus hasil ${hasilToDelete ? getTabLabel(hasilToDelete.jenis) : ''} '${hasilToDelete?.item.pemeriksaan ?? ''}'?`}
                confirmLabel="Ya, Hapus"
                variant="danger"
                loading={deletingHasil}
                onConfirm={() => void handleConfirmDeleteHasil()}
                onClose={() => setHasilToDelete(null)}
            />
            <ConfirmDialog
                open={confirmRiwayatAction === 'kosongkan'}
                title="Kosongkan Form Expertise"
                message="Kosongkan seluruh isian expertise penunjang?"
                confirmLabel="Ya, Kosongkan"
                variant="danger"
                onConfirm={handleKosongkanExpertise}
                onClose={() => setConfirmRiwayatAction(null)}
            />
            <ConfirmDialog
                open={confirmRiwayatAction === 'muat'}
                title="Isi dari Riwayat Sebelumnya"
                message="Isian expertise saat ini akan diisi ulang dari riwayat kunjungan sebelumnya. Lanjutkan?"
                confirmLabel="Ya, Isi Ulang"
                variant="primary"
                onConfirm={handleMuatDariRiwayat}
                onClose={() => setConfirmRiwayatAction(null)}
            />
        </div>
    );
}
