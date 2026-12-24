import { Head, Link, router, useForm } from '@inertiajs/react';
import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    Badge,
    Button,
    Combobox,
    ConfirmDialog,
    EmptyState,
    FormField,
    MaskedSensitiveValue,
    Modal,
    PageCard,
    Pagination,
    ResponsiveTable,
    riltInputClass,
    type PaginationLinkItem,
    type ResponsiveTableColumn,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface WilayahItem {
    code: string;
    name: string;
}

interface PasienRow {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    jenis_identitas: string;
    no_paspor: string | null;
    nik_ibu: string | null;
    idpatient: string | null;
    gender: string | null;
    bahasa: string;
    status_pernikahan: string | null;
    tempat_lahir: string | null;
    tgl_lahir: string | null;
    multiple_birth: number;
    nohp: string | null;
    no_telp_rumah: string | null;
    email: string | null;
    hakkelas: string | null;
    jenispeserta: string | null;
    fktp: string | null;
    provinsi_id: string | null;
    kabupaten_id: string | null;
    kecamatan_id: string | null;
    desa_id: string | null;
    provinsi_nama: string | null;
    kabupaten_nama: string | null;
    kecamatan_nama: string | null;
    desa_nama: string | null;
    alamat: string | null;
    rt: string | null;
    rw: string | null;
    kode_pos: string | null;
    negara: string;
    nama_ibu_kandung: string | null;
    nama_kontak: string | null;
    no_hp_kontak: string | null;
    hubungan_kontak: string;
    status: number;
    is_meninggal: boolean;
    tgl_meninggal: string | null;
    keterangan: string | null;
    pic: string | null;
    updated_at: string | null;
}

interface Filters {
    search: string;
    sort: string;
    direction: 'asc' | 'desc';
    status: 'all' | 'aktif' | 'nonaktif' | 'meninggal';
    satusehat: 'all' | 'synced' | 'unsynced';
    per_page: number;
}

interface Props {
    pasiens: {
        data: PasienRow[];
        total: number;
        from: number | null;
        to: number | null;
        per_page: number;
        current_page: number;
        last_page: number;
        links: PaginationLinkItem[];
    };
    provinsis: WilayahItem[];
    filters: Filters;
}

const SORT_OPTIONS: { value: string; label: string }[] = [
    { value: 'norm', label: 'No RM' },
    { value: 'nama', label: 'Nama' },
    { value: 'nik', label: 'NIK' },
    { value: 'nomorkartu', label: 'No Kartu BPJS' },
    { value: 'tgl_lahir', label: 'Tanggal Lahir' },
    { value: 'updated_at', label: 'Terakhir Diperbarui' },
];

const PER_PAGE_OPTIONS = [15, 25, 50, 100];

const BULAN_ID = [
    'Jan',
    'Feb',
    'Mar',
    'Apr',
    'Mei',
    'Jun',
    'Jul',
    'Agu',
    'Sep',
    'Okt',
    'Nov',
    'Des',
];

function formatTanggalId(iso: string | null): string {
    if (!iso) return '—';
    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
    if (!match) return iso;
    const [, y, m, d] = match;
    const monthIdx = Number(m) - 1;
    const bulan = BULAN_ID[monthIdx] ?? m;
    return `${Number(d)} ${bulan} ${y}`;
}

function hitungUsia(iso: string | null): string | null {
    if (!iso) return null;
    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
    if (!match) return null;
    const birth = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
    if (Number.isNaN(birth.getTime())) return null;
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const mDiff = today.getMonth() - birth.getMonth();
    if (mDiff < 0 || (mDiff === 0 && today.getDate() < birth.getDate())) {
        age -= 1;
    }
    if (age < 0) return null;
    if (age === 0) {
        let months =
            (today.getFullYear() - birth.getFullYear()) * 12 +
            (today.getMonth() - birth.getMonth());
        if (today.getDate() < birth.getDate()) months -= 1;
        return months > 0 ? `${months} bln` : '< 1 bln';
    }
    return `${age} thn`;
}

function formatFileSize(bytes: number): string {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

function genderLabel(gender: string | null): { text: string; variant: 'info' | 'danger' | 'neutral' } {
    if (gender === 'L') return { text: 'Laki-laki', variant: 'info' };
    if (gender === 'P') return { text: 'Perempuan', variant: 'danger' };
    return { text: '—', variant: 'neutral' };
}

function CopyButton({ value, label }: { value: string; label: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = async (e: React.MouseEvent) => {
        e.stopPropagation();
        try {
            await navigator.clipboard.writeText(value);
            setCopied(true);
            showRiltToast('success', `${label} disalin ke clipboard.`);
            setTimeout(() => setCopied(false), 1500);
        } catch {
            showRiltToast('error', `Gagal menyalin ${label}.`);
        }
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={`Salin ${label}`}
            aria-label={`Salin ${label}`}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? (
                <svg className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            ) : (
                <svg className="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
            )}
        </button>
    );
}

function SortIcon({ active, direction }: { active: boolean; direction: 'asc' | 'desc' }) {
    if (!active) {
        return (
            <svg className="h-3 w-3 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m7 15 5 5 5-5" />
                <path d="m7 9 5-5 5 5" />
            </svg>
        );
    }
    return direction === 'asc' ? (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m7 14 5-5 5 5" />
        </svg>
    ) : (
        <svg className="h-3 w-3 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.25} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m7 10 5 5 5-5" />
        </svg>
    );
}

export default function PasienIndex({ pasiens, provinsis, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [isFetching, setIsFetching] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [importFile, setImportFile] = useState<File | null>(null);
    const [importError, setImportError] = useState<string | null>(null);
    const [importBusy, setImportBusy] = useState(false);
    const [deleteTarget, setDeleteTarget] = useState<PasienRow | null>(null);
    const [deleteBusy, setDeleteBusy] = useState(false);
    const [editTarget, setEditTarget] = useState<PasienRow | null>(null);
    const [lookupBusy, setLookupBusy] = useState<'bpjs' | 'satusehat' | null>(null);
    const [kabupatens, setKabupatens] = useState<WilayahItem[]>([]);
    const [kecamatans, setKecamatans] = useState<WilayahItem[]>([]);
    const [desas, setDesas] = useState<WilayahItem[]>([]);
    const firstRender = useRef(true);
    const fileInputRef = useRef<HTMLInputElement | null>(null);

    const editForm = useForm({
        id: null as number | null,
        norm: '',
        nama: '',
        nomorkartu: '',
        nik: '',
        jenis_identitas: 'NIK',
        no_paspor: '',
        nik_ibu: '',
        idpatient: '',
        nohp: '',
        no_telp_rumah: '',
        email: '',
        gender: 'L',
        bahasa: 'id-ID',
        status_pernikahan: '',
        tempat_lahir: '',
        tgl_lahir: '',
        multiple_birth: 0,
        hakkelas: '',
        jenispeserta: '',
        fktp: '',
        provinsi_id: '',
        kabupaten_id: '',
        kecamatan_id: '',
        desa_id: '',
        alamat: '',
        rt: '',
        rw: '',
        kode_pos: '',
        negara: 'ID',
        nama_ibu_kandung: '',
        nama_kontak: '',
        no_hp_kontak: '',
        hubungan_kontak: 'C',
        status: 1,
        is_meninggal: false,
        tgl_meninggal: '',
        keterangan: '',
    });

    const loadWilayah = useCallback(
        async (level: 'kabupaten' | 'kecamatan' | 'desa', parent: string) => {
            if (!parent) return [] as WilayahItem[];
            try {
                const res = await fetch(
                    `/rilt/pasien/wilayah?level=${encodeURIComponent(level)}&parent=${encodeURIComponent(parent)}`,
                );
                return res.ok ? ((await res.json()) as WilayahItem[]) : [];
            } catch {
                return [] as WilayahItem[];
            }
        },
        [],
    );

    const openEditModal = useCallback(
        (row: PasienRow) => {
            editForm.clearErrors();
            editForm.setData({
                id: row.id,
                norm: row.norm ?? '',
                nama: row.nama ?? '',
                nomorkartu: row.nomorkartu ?? '',
                nik: row.nik ?? '',
                jenis_identitas: row.jenis_identitas || 'NIK',
                no_paspor: row.no_paspor ?? '',
                nik_ibu: row.nik_ibu ?? '',
                idpatient: row.idpatient ?? '',
                nohp: row.nohp ?? '',
                no_telp_rumah: row.no_telp_rumah ?? '',
                email: row.email ?? '',
                gender: row.gender || 'L',
                bahasa: row.bahasa || 'id-ID',
                status_pernikahan: row.status_pernikahan ?? '',
                tempat_lahir: row.tempat_lahir ?? '',
                tgl_lahir: row.tgl_lahir ?? '',
                multiple_birth: row.multiple_birth ?? 0,
                hakkelas: row.hakkelas ?? '',
                jenispeserta: row.jenispeserta ?? '',
                fktp: row.fktp ?? '',
                provinsi_id: row.provinsi_id ?? '',
                kabupaten_id: row.kabupaten_id ?? '',
                kecamatan_id: row.kecamatan_id ?? '',
                desa_id: row.desa_id ?? '',
                alamat: row.alamat ?? '',
                rt: row.rt ?? '',
                rw: row.rw ?? '',
                kode_pos: row.kode_pos ?? '',
                negara: row.negara || 'ID',
                nama_ibu_kandung: row.nama_ibu_kandung ?? '',
                nama_kontak: row.nama_kontak ?? '',
                no_hp_kontak: row.no_hp_kontak ?? '',
                hubungan_kontak: row.hubungan_kontak || 'C',
                status: row.status ?? 1,
                is_meninggal: Boolean(row.is_meninggal),
                tgl_meninggal: row.tgl_meninggal ?? '',
                keterangan: row.keterangan ?? '',
            });
            setEditTarget(row);
            setKabupatens([]);
            setKecamatans([]);
            setDesas([]);
            if (row.provinsi_id) {
                void loadWilayah('kabupaten', row.provinsi_id).then(setKabupatens);
            }
            if (row.kabupaten_id) {
                void loadWilayah('kecamatan', row.kabupaten_id).then(setKecamatans);
            }
            if (row.kecamatan_id) {
                void loadWilayah('desa', row.kecamatan_id).then(setDesas);
            }
        },
        // eslint-disable-next-line react-hooks/exhaustive-deps
        [loadWilayah],
    );

    const submitEdit = (e: React.FormEvent) => {
        e.preventDefault();
        editForm.post('/rilt/pasien', {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                setEditTarget(null);
                showRiltToast('success', 'Data pasien berhasil diperbarui.');
            },
            onError: () =>
                showRiltToast('error', 'Periksa kembali kolom yang masih kosong atau belum valid.'),
        });
    };

    const handleLookupBpjs = async () => {
        const nik = editForm.data.nik.trim();
        const noka = editForm.data.nomorkartu.trim();
        if (!nik && !noka) {
            showRiltToast('warning', 'Isi NIK atau No Kartu BPJS terlebih dahulu.');
            return;
        }
        setLookupBusy('bpjs');
        try {
            const csrf =
                document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch('/rilt/pasien/lookup-bpjs', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    Accept: 'application/json',
                },
                body: JSON.stringify(
                    nik ? { type: 'nik', value: nik } : { type: 'nomorkartu', value: noka },
                ),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast('error', json.message || 'Peserta BPJS tidak ditemukan.');
                return;
            }
            const p = json.peserta;
            editForm.setData((prev) => ({
                ...prev,
                nama: p.nama || prev.nama,
                nomorkartu: p.nomorkartu || prev.nomorkartu,
                nik: p.nik || prev.nik,
                tgl_lahir: p.tgl_lahir || prev.tgl_lahir,
                fktp: p.fktp || prev.fktp,
                jenispeserta: p.jenispeserta || prev.jenispeserta,
                hakkelas: p.hakkelas || prev.hakkelas,
                gender: p.gender || prev.gender,
            }));
            showRiltToast('success', 'Data peserta BPJS berhasil dimuat.');
        } catch {
            showRiltToast('error', 'Gagal menghubungi layanan BPJS.');
        } finally {
            setLookupBusy(null);
        }
    };

    const handleLookupSatuSehat = async () => {
        const nik = editForm.data.nik.trim();
        if (!nik) {
            showRiltToast('warning', 'Isi NIK terlebih dahulu untuk mencari ID SatuSehat.');
            return;
        }
        setLookupBusy('satusehat');
        try {
            const csrf =
                document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch('/rilt/pasien/lookup-satusehat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ nik }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast('error', json.message || 'ID Patient tidak ditemukan di SatuSehat.');
                return;
            }
            editForm.setData('idpatient', json.idpatient ?? '');
            showRiltToast('success', `ID Patient ditemukan: ${json.idpatient}`);
        } catch {
            showRiltToast('error', 'Gagal menghubungi layanan SatuSehat.');
        } finally {
            setLookupBusy(null);
        }
    };

    const visit = useCallback(
        (params: Partial<Filters>) => {
            const next: Filters = { ...filters, ...params };
            router.get(
                '/rilt/pasien',
                {
                    search: next.search || undefined,
                    sort: next.sort,
                    direction: next.direction,
                    status: next.status !== 'all' ? next.status : undefined,
                    satusehat: next.satusehat !== 'all' ? next.satusehat : undefined,
                    per_page: next.per_page !== 15 ? next.per_page : undefined,
                },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace: true,
                    onStart: () => setIsFetching(true),
                    onFinish: () => setIsFetching(false),
                },
            );
        },
        [filters],
    );

    // Sync local search input when Inertia props change externally (e.g. Reset or back/forward)
    useEffect(() => {
        setSearch(filters.search);
    }, [filters.search]);

    // Debounced search
    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        if (search === filters.search) {
            return;
        }
        const t = setTimeout(() => visit({ search }), 320);
        return () => clearTimeout(t);
    }, [search, filters.search, visit]);

    const handleSort = useCallback(
        (field: string) => {
            visit({
                sort: field,
                direction: filters.sort === field && filters.direction === 'asc' ? 'desc' : 'asc',
            });
        },
        [filters.direction, filters.sort, visit],
    );

    const hasActiveFilters =
        Boolean(filters.search) || filters.status !== 'all' || filters.satusehat !== 'all';

    const resetFilters = () => {
        setSearch('');
        visit({
            search: '',
            status: 'all',
            satusehat: 'all',
        });
    };

    const confirmDelete = () => {
        if (!deleteTarget) return;
        setDeleteBusy(true);
        router.delete(`/rilt/pasien/${deleteTarget.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                showRiltToast('success', `Data pasien ${deleteTarget.nama} berhasil dihapus.`);
                setDeleteTarget(null);
            },
            onError: () => {
                showRiltToast('error', 'Gagal menghapus data pasien.');
            },
            onFinish: () => setDeleteBusy(false),
        });
    };

    const handleImport = (e: React.FormEvent) => {
        e.preventDefault();
        if (!importFile) {
            setImportError('Silakan pilih file Excel (.xlsx) terlebih dahulu.');
            return;
        }
        setImportError(null);
        setImportBusy(true);
        router.post(
            '/rilt/pasien/import',
            { file: importFile },
            {
                forceFormData: true,
                onSuccess: () => {
                    setShowImport(false);
                    setImportFile(null);
                    setImportError(null);
                    showRiltToast('success', 'Import data pasien berhasil.');
                },
                onError: (errors) => {
                    setImportError(errors.file || 'Gagal mengimport file. Pastikan format .xlsx valid.');
                    showRiltToast('error', 'Import data pasien gagal.');
                },
                onFinish: () => setImportBusy(false),
            },
        );
    };

    const closeImportModal = () => {
        if (importBusy) return;
        setShowImport(false);
        setImportFile(null);
        setImportError(null);
    };

    const renderSortHeader = (field: string, label: string) => {
        const active = filters.sort === field;
        return (
            <button
                type="button"
                onClick={() => handleSort(field)}
                className="inline-flex cursor-pointer items-center gap-1 font-semibold uppercase transition hover:text-brand focus-visible:outline-none"
                title={`Urutkan berdasarkan ${label}`}
            >
                <span>{label}</span>
                <SortIcon active={active} direction={filters.direction} />
            </button>
        );
    };

    const openPrintLabel = useCallback((norm: string) => {
        const url = `/rilt/pasien/print-label?norm=${encodeURIComponent(norm)}`;
        window.open(
            url,
            'printLabelPasien',
            'width=760,height=640,scrollbars=yes,resizable=yes,noopener,noreferrer',
        );
    }, []);

    const columns: ResponsiveTableColumn<PasienRow>[] = useMemo(
        () => [
            {
                key: 'norm',
                header: 'No RM',
                isPrimaryMobile: true,
                render: (row) => (
                    <div className="flex flex-col gap-1 md:items-start">
                        <div className="inline-flex items-center gap-1">
                            <span className="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-800 dark:bg-slate-800 dark:text-slate-100">
                                {row.norm}
                            </span>
                            <CopyButton value={row.norm} label="No RM" />
                        </div>
                        {/* Shown only on mobile card header */}
                        <div className="flex flex-wrap items-center gap-1.5 md:hidden">
                            <span className="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {row.nama}
                            </span>
                            {row.is_meninggal && <Badge variant="danger">Meninggal</Badge>}
                            {!row.is_meninggal && row.status !== 1 && (
                                <Badge variant="warning">Nonaktif</Badge>
                            )}
                        </div>
                    </div>
                ),
            },
            {
                key: 'nama',
                header: 'Nama Pasien',
                hideOnMobile: true,
                render: (row) => (
                    <div className="min-w-[180px] space-y-1">
                        <button
                            type="button"
                            onClick={() => openEditModal(row)}
                            className="cursor-pointer text-left font-semibold text-slate-900 transition hover:text-brand dark:text-slate-100 dark:hover:text-brand"
                        >
                            {row.nama}
                        </button>
                        <div className="flex flex-wrap items-center gap-1.5">
                            {row.is_meninggal ? (
                                <Badge variant="danger">Meninggal</Badge>
                            ) : row.status !== 1 ? (
                                <Badge variant="warning">Nonaktif</Badge>
                            ) : null}
                        </div>
                    </div>
                ),
            },
            {
                key: 'identitas',
                header: 'NIK / BPJS',
                render: (row) => (
                    <div className="space-y-0.5 font-mono text-[11px]">
                        <div className="flex items-center justify-end gap-1 md:justify-start">
                            <span className="font-sans text-slate-400">NIK:</span>
                            {row.nik ? (
                                <>
                                    <MaskedSensitiveValue
                                        value={row.nik}
                                        label="NIK"
                                        auditSource="table"
                                        auditField="nik"
                                        auditNorm={row.norm}
                                    />
                                    <CopyButton value={row.nik} label="NIK" />
                                </>
                            ) : (
                                <span className="text-slate-400">—</span>
                            )}
                        </div>
                        <div className="flex items-center justify-end gap-1 md:justify-start">
                            <span className="font-sans text-slate-400">BPJS:</span>
                            {row.nomorkartu ? (
                                <>
                                    <MaskedSensitiveValue
                                        value={row.nomorkartu}
                                        label="No Kartu BPJS"
                                    />
                                    <CopyButton value={row.nomorkartu} label="No Kartu BPJS" />
                                </>
                            ) : (
                                <span className="text-slate-400">—</span>
                            )}
                        </div>
                    </div>
                ),
            },
            {
                key: 'aksi',
                header: 'Aksi',
                hideOnMobile: true,
                className: 'whitespace-nowrap',
                render: (row) => (
                    <div className="inline-flex items-center gap-1">
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => openPrintLabel(row.norm)}
                            title="Cetak label pasien"
                            aria-label={`Cetak label ${row.nama}`}
                            className="h-7 w-7 border border-sky-200 bg-sky-50 px-0 text-sky-700 hover:bg-sky-100 focus-visible:ring-sky-400 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-300 dark:hover:bg-sky-900/50"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                <rect x="6" y="14" width="12" height="8" rx="1" />
                            </svg>
                        </Button>
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => openEditModal(row)}
                            title="Edit data pasien"
                            aria-label={`Edit ${row.nama}`}
                            className="h-7 w-7 border border-brand-soft-border bg-brand-soft px-0 text-brand-soft-text hover:opacity-85 focus-visible:ring-brand-ring"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
                            </svg>
                        </Button>
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={() => setDeleteTarget(row)}
                            title="Hapus data pasien"
                            aria-label={`Hapus ${row.nama}`}
                            className="h-7 w-7 border border-rose-200 bg-rose-50 px-0 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-400 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M3 6h18" />
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                            </svg>
                        </Button>
                    </div>
                ),
            },
            {
                key: 'tgl_lahir',
                header: 'Tgl Lahir / JK',
                render: (row) => {
                    const usia = hitungUsia(row.tgl_lahir);
                    const g = genderLabel(row.gender);
                    return (
                        <div className="space-y-1 text-xs">
                            <div className="whitespace-nowrap text-slate-700 dark:text-slate-200">
                                {formatTanggalId(row.tgl_lahir)}
                                {usia && (
                                    <span className="ml-1 text-[11px] text-slate-500 dark:text-slate-400">
                                        ({usia})
                                    </span>
                                )}
                            </div>
                            <div className="flex justify-end md:justify-start">
                                <Badge variant={g.variant}>{g.text}</Badge>
                            </div>
                        </div>
                    );
                },
            },
            {
                key: 'kontak',
                header: 'Kontak / Alamat',
                render: (row) => {
                    const wilayahParts = [
                        row.desa_nama,
                        row.kecamatan_nama,
                        row.kabupaten_nama,
                        row.provinsi_nama,
                    ].filter(Boolean);
                    const wilayahText = wilayahParts.join(', ');
                    const fullTitle = [row.alamat, wilayahText].filter(Boolean).join(', ');

                    return (
                        <div className="max-w-[260px] space-y-0.5 text-xs">
                            {row.nohp ? (
                                <div className="flex items-center justify-end gap-1 md:justify-start">
                                    <a
                                        href={`tel:${row.nohp}`}
                                        className="font-medium text-slate-700 hover:text-brand dark:text-slate-200"
                                    >
                                        {row.nohp}
                                    </a>
                                    <CopyButton value={row.nohp} label="No HP" />
                                </div>
                            ) : (
                                <div className="text-slate-400">—</div>
                            )}
                            <div
                                className="truncate text-[11px] text-slate-600 dark:text-slate-300"
                                title={fullTitle || undefined}
                            >
                                {row.alamat || '—'}
                            </div>
                            {wilayahText && (
                                <div
                                    className="line-clamp-2 text-[10px] leading-snug text-slate-400 dark:text-slate-500"
                                    title={wilayahText}
                                >
                                    {wilayahText}
                                </div>
                            )}
                        </div>
                    );
                },
            },
            {
                key: 'satusehat',
                header: 'SatuSehat',
                render: (row) =>
                    row.idpatient ? (
                        <div className="inline-flex items-center gap-1">
                            <Badge variant="success">
                                <span className="font-mono" title={row.idpatient}>
                                    {row.idpatient}
                                </span>
                            </Badge>
                            <CopyButton value={row.idpatient} label="ID SatuSehat" />
                        </div>
                    ) : (
                        <Badge variant="neutral">Belum sinkron</Badge>
                    ),
            },
            {
                key: 'pic',
                header: 'PIC / Diperbarui',
                render: (row) => (
                    <div className="space-y-0.5 text-[11px] whitespace-nowrap">
                        <div className="font-medium text-slate-700 dark:text-slate-200">
                            {row.pic || '—'}
                        </div>
                        <div className="font-mono text-[10px] text-slate-400 dark:text-slate-500">
                            {row.updated_at || '—'}
                        </div>
                    </div>
                ),
            },
        ],
        [openPrintLabel, openEditModal],
    );

    const desktopHeaderSortMap: Record<string, { field: string; label: string }> = {
        norm: { field: 'norm', label: 'No RM' },
        nama: { field: 'nama', label: 'Nama Pasien' },
        identitas: { field: 'nik', label: 'NIK / BPJS' },
        tgl_lahir: { field: 'tgl_lahir', label: 'Tgl Lahir / JK' },
    };

    const tableColumns = useMemo(
        () =>
            columns.map((col) => {
                const sortMeta = desktopHeaderSortMap[col.key];
                if (!sortMeta) return col;
                return {
                    ...col,
                    header: col.header,
                    renderHeader: sortMeta,
                };
            }),
        // eslint-disable-next-line react-hooks/exhaustive-deps
        [columns, filters.sort, filters.direction],
    );

    return (
        <AppLayout
            title="Data Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien' },
                { label: 'Data Pasien' },
            ]}
        >
            <Head title="Data Pasien" />

            <PageCard
                title="Data Pasien"
                subtitle="Kelola master identitas pasien, pencarian cepat, cetak label, serta sinkronisasi SatuSehat."
                badge={
                    <Badge variant="brand">
                        {pasiens.total.toLocaleString('id-ID')} pasien
                    </Badge>
                }
                noPadding
                actions={
                    <>
                        <Button
                            variant="secondary"
                            size="md"
                            onClick={() => setShowImport(true)}
                            icon={
                                <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" x2="12" y1="3" y2="15" />
                                </svg>
                            }
                        >
                            Import Excel
                        </Button>
                        <a
                            href="/rilt/pasien/export"
                            className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-surface px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-1 focus-visible:outline-none dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-7"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" x2="12" y1="15" y2="3" />
                            </svg>
                            Export Excel
                        </a>
                        <Link
                            href="/rilt/pasien/create"
                            className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg border border-transparent bg-brand px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-hover focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:ring-offset-1 focus-visible:outline-none sm:min-h-7"
                        >
                            <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>
                            Tambah Pasien
                        </Link>
                    </>
                }
            >
                {/* Search & Filter Toolbar */}
                <div className="space-y-3 border-b border-slate-200 bg-surface p-4 dark:border-slate-800">
                    <div className="flex flex-col gap-2.5 lg:flex-row lg:items-center">
                        {/* Search Input */}
                        <div className="relative flex-1">
                            <svg
                                className="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth={2}
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input
                                type="search"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari No RM, nama, NIK, No Kartu BPJS, No HP, atau alamat..."
                                aria-label="Cari pasien"
                                className={`${riltInputClass} pr-9 pl-9`}
                            />
                            {search && (
                                <button
                                    type="button"
                                    onClick={() => setSearch('')}
                                    aria-label="Bersihkan pencarian"
                                    title="Bersihkan pencarian"
                                    className="absolute top-1/2 right-2.5 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                >
                                    <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            )}
                        </div>

                        {/* Filters */}
                        <div className="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                            <select
                                aria-label="Filter status pasien"
                                value={filters.status}
                                onChange={(e) =>
                                    visit({ status: e.target.value as Filters['status'] })
                                }
                                className={`${riltInputClass} w-full sm:w-auto sm:min-w-[130px]`}
                            >
                                <option value="all">Semua status</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                                <option value="meninggal">Meninggal</option>
                            </select>

                            <select
                                aria-label="Filter status SatuSehat"
                                value={filters.satusehat}
                                onChange={(e) =>
                                    visit({ satusehat: e.target.value as Filters['satusehat'] })
                                }
                                className={`${riltInputClass} w-full sm:w-auto sm:min-w-[155px]`}
                            >
                                <option value="all">Semua SatuSehat</option>
                                <option value="synced">Tersinkron</option>
                                <option value="unsynced">Belum sinkron</option>
                            </select>

                            <select
                                aria-label="Urutkan berdasarkan"
                                value={filters.sort}
                                onChange={(e) => visit({ sort: e.target.value })}
                                className={`${riltInputClass} w-full sm:w-auto sm:min-w-[140px]`}
                            >
                                {SORT_OPTIONS.map((opt) => (
                                    <option key={opt.value} value={opt.value}>
                                        Urut: {opt.label}
                                    </option>
                                ))}
                            </select>

                            <Button
                                variant="secondary"
                                size="md"
                                onClick={() =>
                                    visit({
                                        direction: filters.direction === 'asc' ? 'desc' : 'asc',
                                    })
                                }
                                title={
                                    filters.direction === 'asc'
                                        ? 'Urutan menaik (klik untuk menurun)'
                                        : 'Urutan menurun (klik untuk menaik)'
                                }
                                className="w-full sm:w-auto"
                            >
                                {filters.direction === 'asc' ? '↑ Naik' : '↓ Turun'}
                            </Button>

                            <select
                                aria-label="Jumlah data per halaman"
                                value={filters.per_page}
                                onChange={(e) =>
                                    visit({ per_page: Number(e.target.value) })
                                }
                                className={`${riltInputClass} col-span-2 w-full sm:w-auto sm:min-w-[100px]`}
                            >
                                {PER_PAGE_OPTIONS.map((opt) => (
                                    <option key={opt} value={opt}>
                                        {opt} / hal
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>

                    {/* Active Filter & Loading Bar */}
                    {(hasActiveFilters || isFetching) && (
                        <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div className="flex flex-wrap items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                {filters.search && (
                                    <Badge variant="info">Pencarian: &ldquo;{filters.search}&rdquo;</Badge>
                                )}
                                {filters.status !== 'all' && (
                                    <Badge variant="warning">Status: {filters.status}</Badge>
                                )}
                                {filters.satusehat !== 'all' && (
                                    <Badge variant={filters.satusehat === 'synced' ? 'success' : 'neutral'}>
                                        SatuSehat: {filters.satusehat === 'synced' ? 'Tersinkron' : 'Belum sinkron'}
                                    </Badge>
                                )}
                                {hasActiveFilters && (
                                    <button
                                        type="button"
                                        onClick={resetFilters}
                                        className="ml-1 cursor-pointer font-medium text-brand hover:underline"
                                    >
                                        Reset semua filter
                                    </button>
                                )}
                            </div>
                            {isFetching && (
                                <span className="inline-flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                    <span className="h-3 w-3 animate-spin rounded-full border-2 border-brand border-t-transparent" />
                                    Memuat data...
                                </span>
                            )}
                        </div>
                    )}
                </div>

                {/* Data Table (Desktop) / Cards (Mobile) */}
                {pasiens.data.length === 0 ? (
                    <EmptyState
                        title={
                            hasActiveFilters
                                ? 'Tidak ada pasien yang cocok'
                                : 'Belum ada data pasien'
                        }
                        description={
                            hasActiveFilters
                                ? 'Coba ubah kata kunci pencarian atau reset filter untuk melihat semua data pasien.'
                                : 'Mulai tambahkan data pasien baru atau import dari file Excel (.xlsx).'
                        }
                        icon={
                            <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <line x1="17" x2="22" y1="8" y2="13" />
                                <line x1="22" x2="17" y1="8" y2="13" />
                            </svg>
                        }
                        action={
                            hasActiveFilters ? (
                                <Button variant="secondary" onClick={resetFilters}>
                                    Reset Filter
                                </Button>
                            ) : (
                                <Link
                                    href="/rilt/pasien/create"
                                    className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg bg-brand px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-hover"
                                >
                                    + Tambah Pasien Pertama
                                </Link>
                            )
                        }
                    />
                ) : (
                    <>
                        {/* Desktop Table with sortable headers */}
                        <div className={`touch-scroll-x hidden transition-opacity md:block ${isFetching ? 'opacity-60' : ''}`}>
                            <table className="w-full border-collapse text-left text-xs">
                                <thead className="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        {tableColumns.map((col) => (
                                            <th
                                                key={col.key}
                                                aria-sort={
                                                    col.renderHeader && filters.sort === col.renderHeader.field
                                                        ? filters.direction === 'asc'
                                                            ? 'ascending'
                                                            : 'descending'
                                                        : undefined
                                                }
                                                className={`px-3.5 py-2.5 whitespace-nowrap ${col.headerClassName ?? ''}`}
                                            >
                                                {col.renderHeader
                                                    ? renderSortHeader(col.renderHeader.field, col.renderHeader.label)
                                                    : col.header}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                                    {pasiens.data.map((row) => (
                                        <tr
                                            key={row.id}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            {tableColumns.map((col) => (
                                                <td
                                                    key={col.key}
                                                    className={`px-3.5 py-2.5 text-slate-700 dark:text-slate-200 ${col.className ?? ''}`}
                                                >
                                                    {col.render(row)}
                                                </td>
                                            ))}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        {/* Mobile Card List using shared ResponsiveTable */}
                        <div className={`md:hidden ${isFetching ? 'opacity-60' : ''}`}>
                            <ResponsiveTable
                                columns={columns}
                                data={pasiens.data}
                                keyExtractor={(row) => row.id}
                                renderMobileActions={(row) => (
                                    <>
                                        <Button
                                            variant="ghost"
                                            size="md"
                                            onClick={() => openPrintLabel(row.norm)}
                                            title="Cetak label pasien"
                                            aria-label={`Cetak label ${row.nama}`}
                                            className="h-8 w-8 border border-sky-200 bg-sky-50 px-0 text-sky-700 hover:bg-sky-100 focus-visible:ring-sky-400 dark:border-sky-800/60 dark:bg-sky-950/40 dark:text-sky-300 dark:hover:bg-sky-900/50"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                                <rect x="6" y="14" width="12" height="8" rx="1" />
                                            </svg>
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="md"
                                            onClick={() => openEditModal(row)}
                                            title="Edit data pasien"
                                            aria-label={`Edit ${row.nama}`}
                                            className="h-8 w-8 border border-brand-soft-border bg-brand-soft px-0 text-brand-soft-text hover:opacity-85 focus-visible:ring-brand-ring"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M12 20h9" />
                                                <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z" />
                                            </svg>
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="md"
                                            onClick={() => setDeleteTarget(row)}
                                            title="Hapus data pasien"
                                            aria-label={`Hapus ${row.nama}`}
                                            className="h-8 w-8 border border-rose-200 bg-rose-50 px-0 text-rose-700 hover:bg-rose-100 focus-visible:ring-rose-400 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                        >
                                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </Button>
                                    </>
                                )}
                            />
                        </div>
                    </>
                )}

                {/* Pagination Footer */}
                <Pagination
                    links={pasiens.links}
                    from={pasiens.from}
                    to={pasiens.to}
                    total={pasiens.total}
                    onNavigate={(url) =>
                        router.get(
                            url,
                            {},
                            {
                                preserveState: true,
                                preserveScroll: true,
                                onStart: () => setIsFetching(true),
                                onFinish: () => setIsFetching(false),
                            },
                        )
                    }
                />
            </PageCard>

            {/* Edit Pasien Modal */}
            <Modal
                open={Boolean(editTarget)}
                onClose={() => !editForm.processing && setEditTarget(null)}
                title={
                    editTarget ? `Edit Data Pasien: ${editTarget.nama} (${editTarget.norm})` : 'Edit Data Pasien'
                }
                size="xl"
                footer={
                    <>
                        <Button
                            variant="secondary"
                            onClick={() => setEditTarget(null)}
                            disabled={editForm.processing}
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            form="form-edit-pasien"
                            variant="primary"
                            loading={editForm.processing}
                        >
                            {editForm.processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </Button>
                    </>
                }
            >
                <form id="form-edit-pasien" onSubmit={submitEdit} className="space-y-5">
                    <section className="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div className="mb-2.5 flex flex-wrap items-center justify-between gap-2">
                            <h3 className="text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                1. Identitas, BPJS &amp; SatuSehat
                            </h3>
                            <div className="flex flex-wrap gap-1.5">
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="secondary"
                                    loading={lookupBusy === 'bpjs'}
                                    onClick={handleLookupBpjs}
                                >
                                    Cek BPJS
                                </Button>
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="outline"
                                    loading={lookupBusy === 'satusehat'}
                                    onClick={handleLookupSatuSehat}
                                >
                                    Cek SatuSehat
                                </Button>
                            </div>
                        </div>
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <FormField label="No RM" error={editForm.errors.norm}>
                                <input
                                    type="text"
                                    className={`${riltInputClass} font-mono`}
                                    value={editForm.data.norm}
                                    onChange={(e) => editForm.setData('norm', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Nama Lengkap *" error={editForm.errors.nama}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.nama}
                                    onChange={(e) => editForm.setData('nama', e.target.value)}
                                    required
                                />
                            </FormField>
                            <FormField label="NIK" error={editForm.errors.nik}>
                                <input
                                    type="text"
                                    maxLength={20}
                                    className={`${riltInputClass} font-mono`}
                                    value={editForm.data.nik}
                                    onChange={(e) => editForm.setData('nik', e.target.value)}
                                />
                            </FormField>
                            <FormField label="No Kartu BPJS" error={editForm.errors.nomorkartu}>
                                <input
                                    type="text"
                                    className={`${riltInputClass} font-mono`}
                                    value={editForm.data.nomorkartu}
                                    onChange={(e) => editForm.setData('nomorkartu', e.target.value)}
                                />
                            </FormField>
                            <FormField label="ID Patient SatuSehat" error={editForm.errors.idpatient}>
                                <input
                                    type="text"
                                    className={`${riltInputClass} font-mono`}
                                    value={editForm.data.idpatient}
                                    onChange={(e) => editForm.setData('idpatient', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Jenis Kelamin *" error={editForm.errors.gender}>
                                <select
                                    className={riltInputClass}
                                    value={editForm.data.gender}
                                    onChange={(e) => editForm.setData('gender', e.target.value)}
                                    required
                                >
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </FormField>
                            <FormField label="Tempat Lahir *" error={editForm.errors.tempat_lahir}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.tempat_lahir}
                                    onChange={(e) => editForm.setData('tempat_lahir', e.target.value)}
                                    required
                                />
                            </FormField>
                            <FormField label="Tanggal Lahir *" error={editForm.errors.tgl_lahir}>
                                <input
                                    type="date"
                                    className={riltInputClass}
                                    value={editForm.data.tgl_lahir}
                                    onChange={(e) => editForm.setData('tgl_lahir', e.target.value)}
                                    required
                                />
                            </FormField>
                            <FormField label="Status Pernikahan" error={editForm.errors.status_pernikahan}>
                                <select
                                    className={riltInputClass}
                                    value={editForm.data.status_pernikahan}
                                    onChange={(e) => editForm.setData('status_pernikahan', e.target.value)}
                                >
                                    <option value="">— Pilih —</option>
                                    <option value="U">Belum Menikah</option>
                                    <option value="M">Menikah</option>
                                    <option value="D">Cerai Hidup</option>
                                    <option value="W">Cerai Mati</option>
                                </select>
                            </FormField>
                        </div>
                    </section>

                    <section className="rounded-xl border border-slate-200 p-3.5 dark:border-slate-800">
                        <h3 className="mb-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            2. Kontak &amp; Alamat
                        </h3>
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <FormField label="No HP *" error={editForm.errors.nohp}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.nohp}
                                    onChange={(e) => editForm.setData('nohp', e.target.value)}
                                    required
                                />
                            </FormField>
                            <FormField label="No Telp Rumah" error={editForm.errors.no_telp_rumah}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.no_telp_rumah}
                                    onChange={(e) => editForm.setData('no_telp_rumah', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Email" error={editForm.errors.email}>
                                <input
                                    type="email"
                                    className={riltInputClass}
                                    value={editForm.data.email}
                                    onChange={(e) => editForm.setData('email', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Provinsi" error={editForm.errors.provinsi_id}>
                                <Combobox
                                    value={editForm.data.provinsi_id}
                                    options={provinsis.map((p) => ({ value: p.code, label: p.name }))}
                                    placeholder="— Pilih Provinsi —"
                                    searchPlaceholder="Cari provinsi..."
                                    emptyText="Provinsi tidak ditemukan."
                                    hasError={Boolean(editForm.errors.provinsi_id)}
                                    onChange={async (val) => {
                                        editForm.setData((prev) => ({
                                            ...prev,
                                            provinsi_id: val,
                                            kabupaten_id: '',
                                            kecamatan_id: '',
                                            desa_id: '',
                                        }));
                                        setKabupatens(val ? await loadWilayah('kabupaten', val) : []);
                                        setKecamatans([]);
                                        setDesas([]);
                                    }}
                                />
                            </FormField>
                            <FormField label="Kabupaten / Kota" error={editForm.errors.kabupaten_id}>
                                <Combobox
                                    value={editForm.data.kabupaten_id}
                                    options={kabupatens.map((k) => ({ value: k.code, label: k.name }))}
                                    placeholder={editForm.data.provinsi_id ? '— Pilih Kabupaten —' : 'Pilih provinsi dulu'}
                                    searchPlaceholder="Cari kabupaten / kota..."
                                    emptyText="Kabupaten / kota tidak ditemukan."
                                    disabled={!editForm.data.provinsi_id}
                                    hasError={Boolean(editForm.errors.kabupaten_id)}
                                    onChange={async (val) => {
                                        editForm.setData((prev) => ({
                                            ...prev,
                                            kabupaten_id: val,
                                            kecamatan_id: '',
                                            desa_id: '',
                                        }));
                                        setKecamatans(val ? await loadWilayah('kecamatan', val) : []);
                                        setDesas([]);
                                    }}
                                />
                            </FormField>
                            <FormField label="Kecamatan" error={editForm.errors.kecamatan_id}>
                                <Combobox
                                    value={editForm.data.kecamatan_id}
                                    options={kecamatans.map((k) => ({ value: k.code, label: k.name }))}
                                    placeholder={editForm.data.kabupaten_id ? '— Pilih Kecamatan —' : 'Pilih kabupaten dulu'}
                                    searchPlaceholder="Cari kecamatan..."
                                    emptyText="Kecamatan tidak ditemukan."
                                    disabled={!editForm.data.kabupaten_id}
                                    hasError={Boolean(editForm.errors.kecamatan_id)}
                                    onChange={async (val) => {
                                        editForm.setData((prev) => ({
                                            ...prev,
                                            kecamatan_id: val,
                                            desa_id: '',
                                        }));
                                        setDesas(val ? await loadWilayah('desa', val) : []);
                                    }}
                                />
                            </FormField>
                            <FormField label="Desa / Kelurahan" error={editForm.errors.desa_id}>
                                <Combobox
                                    value={editForm.data.desa_id}
                                    options={desas.map((d) => ({ value: d.code, label: d.name }))}
                                    placeholder={editForm.data.kecamatan_id ? '— Pilih Desa —' : 'Pilih kecamatan dulu'}
                                    searchPlaceholder="Cari desa / kelurahan..."
                                    emptyText="Desa / kelurahan tidak ditemukan."
                                    disabled={!editForm.data.kecamatan_id}
                                    hasError={Boolean(editForm.errors.desa_id)}
                                    onChange={(val) => editForm.setData('desa_id', val)}
                                />
                            </FormField>
                            <div className="grid grid-cols-3 gap-2">
                                <FormField label="RT" error={editForm.errors.rt}>
                                    <input
                                        type="text"
                                        className={riltInputClass}
                                        value={editForm.data.rt}
                                        onChange={(e) => editForm.setData('rt', e.target.value)}
                                    />
                                </FormField>
                                <FormField label="RW" error={editForm.errors.rw}>
                                    <input
                                        type="text"
                                        className={riltInputClass}
                                        value={editForm.data.rw}
                                        onChange={(e) => editForm.setData('rw', e.target.value)}
                                    />
                                </FormField>
                                <FormField label="Kode Pos" error={editForm.errors.kode_pos}>
                                    <input
                                        type="text"
                                        className={riltInputClass}
                                        value={editForm.data.kode_pos}
                                        onChange={(e) => editForm.setData('kode_pos', e.target.value)}
                                    />
                                </FormField>
                            </div>
                            <div className="sm:col-span-2 lg:col-span-3">
                                <FormField label="Alamat Lengkap *" error={editForm.errors.alamat}>
                                    <textarea
                                        rows={2}
                                        className={riltInputClass}
                                        value={editForm.data.alamat}
                                        onChange={(e) => editForm.setData('alamat', e.target.value)}
                                        required
                                    />
                                </FormField>
                            </div>
                        </div>
                    </section>

                    <section className="rounded-xl border border-slate-200 p-3.5 dark:border-slate-800">
                        <h3 className="mb-2.5 text-[11px] font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            3. Keluarga, Jaminan &amp; Status
                        </h3>
                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <FormField label="Hak Kelas" error={editForm.errors.hakkelas}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.hakkelas}
                                    onChange={(e) => editForm.setData('hakkelas', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Jenis Peserta" error={editForm.errors.jenispeserta}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.jenispeserta}
                                    onChange={(e) => editForm.setData('jenispeserta', e.target.value)}
                                />
                            </FormField>
                            <FormField label="FKTP" error={editForm.errors.fktp}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.fktp}
                                    onChange={(e) => editForm.setData('fktp', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Nama Ibu Kandung" error={editForm.errors.nama_ibu_kandung}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.nama_ibu_kandung}
                                    onChange={(e) => editForm.setData('nama_ibu_kandung', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Nama Kontak Darurat" error={editForm.errors.nama_kontak}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.nama_kontak}
                                    onChange={(e) => editForm.setData('nama_kontak', e.target.value)}
                                />
                            </FormField>
                            <FormField label="No HP Kontak" error={editForm.errors.no_hp_kontak}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={editForm.data.no_hp_kontak}
                                    onChange={(e) => editForm.setData('no_hp_kontak', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Status Pasien" error={editForm.errors.status}>
                                <select
                                    className={riltInputClass}
                                    value={editForm.data.status}
                                    onChange={(e) => editForm.setData('status', Number(e.target.value))}
                                >
                                    <option value={1}>Aktif</option>
                                    <option value={0}>Nonaktif</option>
                                </select>
                            </FormField>
                            <div className="flex items-end pb-1">
                                <label className="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200">
                                    <input
                                        type="checkbox"
                                        checked={editForm.data.is_meninggal}
                                        onChange={(e) =>
                                            editForm.setData('is_meninggal', e.target.checked)
                                        }
                                        className="rounded border-slate-300"
                                    />
                                    Pasien Meninggal
                                </label>
                            </div>
                            {editForm.data.is_meninggal && (
                                <FormField label="Tanggal Meninggal" error={editForm.errors.tgl_meninggal}>
                                    <input
                                        type="datetime-local"
                                        className={riltInputClass}
                                        value={editForm.data.tgl_meninggal}
                                        onChange={(e) => editForm.setData('tgl_meninggal', e.target.value)}
                                    />
                                </FormField>
                            )}
                            <div className="sm:col-span-2 lg:col-span-3">
                                <FormField label="Keterangan" error={editForm.errors.keterangan}>
                                    <textarea
                                        rows={2}
                                        className={riltInputClass}
                                        value={editForm.data.keterangan}
                                        onChange={(e) => editForm.setData('keterangan', e.target.value)}
                                    />
                                </FormField>
                            </div>
                        </div>
                    </section>
                </form>
            </Modal>

            {/* Import Excel Modal */}
            <Modal
                open={showImport}
                onClose={closeImportModal}
                title="Import Data Pasien (.xlsx)"
                size="md"
                footer={
                    <>
                        <Button
                            variant="secondary"
                            onClick={closeImportModal}
                            disabled={importBusy}
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            form="form-import-pasien"
                            variant="primary"
                            loading={importBusy}
                            disabled={!importFile}
                        >
                            {importBusy ? 'Mengimport...' : 'Mulai Import'}
                        </Button>
                    </>
                }
            >
                <form id="form-import-pasien" onSubmit={handleImport} className="space-y-4">
                    <p className="text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                        Unggah file Excel berformat <strong>.xlsx</strong> (maks. 10 MB). Anda dapat
                        mengunduh data saat ini melalui tombol <strong>Export Excel</strong> sebagai
                        acuan struktur kolom.
                    </p>

                    <div
                        onClick={() => fileInputRef.current?.click()}
                        className="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/60 px-4 py-6 text-center transition hover:border-brand hover:bg-brand-soft/30 dark:border-slate-700 dark:bg-slate-800/40"
                    >
                        <input
                            ref={fileInputRef}
                            type="file"
                            accept=".xlsx"
                            className="hidden"
                            onChange={(e) => {
                                const file = e.target.files?.[0] ?? null;
                                setImportFile(file);
                                setImportError(null);
                            }}
                        />
                        <svg className="mb-2 h-8 w-8 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.6} strokeLinecap="round" strokeLinejoin="round">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                            <polyline points="14 2 14 8 20 8" />
                            <path d="M12 18v-6" />
                            <path d="m9 15 3-3 3 3" />
                        </svg>
                        {importFile ? (
                            <div className="space-y-0.5">
                                <p className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                    {importFile.name}
                                </p>
                                <p className="text-[11px] text-slate-500 dark:text-slate-400">
                                    {formatFileSize(importFile.size)} &bull; Klik untuk mengganti file
                                </p>
                            </div>
                        ) : (
                            <div className="space-y-0.5">
                                <p className="text-xs font-medium text-slate-700 dark:text-slate-200">
                                    Klik untuk memilih file .xlsx
                                </p>
                                <p className="text-[11px] text-slate-500 dark:text-slate-400">
                                    Maksimal ukuran file 10 MB
                                </p>
                            </div>
                        )}
                    </div>

                    {importError && (
                        <p className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                            {importError}
                        </p>
                    )}
                </form>
            </Modal>

            {/* Delete Confirmation Dialog */}
            <ConfirmDialog
                open={Boolean(deleteTarget)}
                onClose={() => !deleteBusy && setDeleteTarget(null)}
                onConfirm={confirmDelete}
                loading={deleteBusy}
                variant="danger"
                title="Hapus Data Pasien?"
                confirmLabel="Ya, Hapus"
                message={
                    deleteTarget ? (
                        <p>
                            Data pasien <strong>{deleteTarget.nama}</strong> (No RM:{' '}
                            <span className="font-mono font-semibold">{deleteTarget.norm}</span>)
                            akan dihapus. Pastikan tidak ada transaksi aktif yang masih memerlukan
                            data ini.
                        </p>
                    ) : null
                }
            />
        </AppLayout>
    );
}
