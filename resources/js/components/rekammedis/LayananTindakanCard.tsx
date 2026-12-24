import { useEffect, useMemo, useRef, useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { PageCard } from '@/components/ui/PageCard';
import { ResponsiveTable } from '@/components/ui/ResponsiveTable';
import { showRiltToast } from '@/lib/toast';

export interface LayananItem {
    id: number;
    kode?: string | null;
    kunjungan_id?: number;
    asal_unit?: string;
    nama: string;
    tarif_id?: number | null;
    klasifikasi: string | null;
    kode_icd9?: string | null;
    tarif: number;
    jumlah: number;
    diskon?: number;
    subtotal: number;
    pelaksana?: string | null;
    pelaksana_key?: string;
    pic: string | null;
    bmhp_ditelaah?: boolean;
    can_edit?: boolean;
    can_edit_keuangan?: boolean;
}

interface PelaksanaOption {
    value: string;
    label: string;
    group: string;
}

interface TindakanOption {
    id: number;
    nama: string;
    klasifikasi: string;
    jenispasien: string;
    harga: number;
    kode_icd9: string;
}

interface BmhpOption {
    id: number;
    nama: string;
    satuan: string;
    stok_aktual: number;
    harga_jual: number;
    harga_bpjs: number;
}

interface DraftRow {
    tempId: string;
    nama: string;
    klasifikasi: string;
    kode_icd9: string;
    harga: string;
    diskon: string;
    jumlah: string;
}

interface LayananTindakanCardProps {
    kodebooking: string;
    initialLayanans: LayananItem[];
    onCountChange?: (count: number) => void;
}

function formatNumber(value: number): string {
    return Number(value || 0).toLocaleString('id-ID');
}

function formatRupiah(value: number): string {
    return `Rp ${formatNumber(value)}`;
}

function getCsrf(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

const cellInputClass =
    'w-full rounded border border-slate-300 bg-white px-2 py-1 text-xs text-slate-800 focus:border-brand focus:outline-none disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:disabled:bg-slate-800/60';

export function LayananTindakanCard({
    kodebooking,
    initialLayanans,
    onCountChange,
}: LayananTindakanCardProps) {
    const [layanans, setLayanans] = useState<LayananItem[]>(initialLayanans);
    const [draftRows, setDraftRows] = useState<DraftRow[]>([]);
    const [klasifikasiOptions, setKlasifikasiOptions] = useState<string[]>([
        'Prosedur Non Bedah',
        'Prosedur Bedah',
        'Konsultasi',
        'Keperawatan',
        'Penunjang',
        'Radiologi',
        'Laboratorium',
        'BMHP',
    ]);
    const [pelaksanaOptions, setPelaksanaOptions] = useState<PelaksanaOption[]>([]);
    const [canEditKeuangan, setCanEditKeuangan] = useState(false);

    // Search autocomplete per row key (`row-{id}` or `draft-{tempId}`)
    const [activeSearchKey, setActiveSearchKey] = useState<string | null>(null);
    const [tindakanResults, setTindakanResults] = useState<TindakanOption[]>([]);
    const [searchingTindakan, setSearchingTindakan] = useState(false);
    const searchTimerRef = useRef<number | null>(null);

    // Saving / busy states
    const [savingKey, setSavingKey] = useState<string | null>(null);
    const [deleteTarget, setDeleteTarget] = useState<LayananItem | null>(null);
    const [deleting, setDeleting] = useState(false);

    // BMHP section (always visible below table like Livewire)
    const [bmhpOptions, setBmhpOptions] = useState<BmhpOption[]>([]);
    const [bmhpObatId, setBmhpObatId] = useState('');
    const [bmhpDepo, setBmhpDepo] = useState('FARMASI UTAMA');
    const [bmhpJumlah, setBmhpJumlah] = useState('1');
    const [submittingBmhp, setSubmittingBmhp] = useState(false);

    const dokterOptions = useMemo(
        () => pelaksanaOptions.filter((p) => p.group.toLowerCase().includes('dokter')),
        [pelaksanaOptions],
    );
    const perawatOptions = useMemo(
        () => pelaksanaOptions.filter((p) => p.group.toLowerCase().includes('perawat')),
        [pelaksanaOptions],
    );

    const loadLayanans = async () => {
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                if (Array.isArray(json.klasifikasiOptions)) {
                    setKlasifikasiOptions(json.klasifikasiOptions);
                }
                if (Array.isArray(json.pelaksanaOptions)) {
                    setPelaksanaOptions(json.pelaksanaOptions);
                }
                setCanEditKeuangan(Boolean(json.canEditKeuangan));
            }
        } catch {
            // Keep initial data if fetch fails
        }
    };

    const loadBmhpOptions = async (q = '') => {
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/cari-bmhp?q=${encodeURIComponent(q)}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setBmhpOptions(json.items || []);
        } catch {
            setBmhpOptions([]);
        }
    };

    useEffect(() => {
        loadLayanans();
        loadBmhpOptions('');
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [kodebooking]);

    useEffect(() => {
        onCountChange?.(layanans.length);
    }, [layanans.length, onCountChange]);

    const scheduleTindakanSearch = (rowKey: string, query: string) => {
        if (searchTimerRef.current) {
            window.clearTimeout(searchTimerRef.current);
        }
        setActiveSearchKey(rowKey);
        if (query.trim().length < 2) {
            setTindakanResults([]);
            setSearchingTindakan(false);
            return;
        }
        setSearchingTindakan(true);
        searchTimerRef.current = window.setTimeout(async () => {
            try {
                const res = await fetch(
                    `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/cari-tindakan?q=${encodeURIComponent(query)}`,
                    { headers: { Accept: 'application/json' } },
                );
                const json = await res.json();
                setTindakanResults(json.items || []);
            } catch {
                setTindakanResults([]);
            } finally {
                setSearchingTindakan(false);
            }
        }, 350);
    };

    const patchRow = async (
        id: number,
        payload: Record<string, unknown>,
        silent = false,
    ) => {
        setSavingKey(`row-${id}`);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/${id}`,
                {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify(payload),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                if (!silent) {
                    showRiltToast('success', json.message || 'Layanan diperbarui.');
                }
            } else {
                showRiltToast('error', json.message || 'Gagal memperbarui layanan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSavingKey(null);
        }
    };

    const updateLocalRow = (id: number, patch: Partial<LayananItem>) => {
        setLayanans((prev) =>
            prev.map((row) => {
                if (row.id !== id) {
                    return row;
                }
                const next = { ...row, ...patch };
                const harga = Number(next.tarif ?? 0);
                const qty = Math.max(1, Number(next.jumlah ?? 1));
                const disc = Math.min(100, Math.max(0, Number(next.diskon ?? 0)));
                next.subtotal = harga * qty * (1 - disc / 100);
                return next;
            }),
        );
    };

    const addDraftRow = () => {
        const tempId = `${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;
        setDraftRows((prev) => [
            ...prev,
            {
                tempId,
                nama: '',
                klasifikasi: 'Prosedur Non Bedah',
                kode_icd9: '',
                harga: '0',
                diskon: '0',
                jumlah: '1',
            },
        ]);
        setActiveSearchKey(`draft-${tempId}`);
        setTindakanResults([]);
    };

    const updateDraftRow = (tempId: string, patch: Partial<DraftRow>) => {
        setDraftRows((prev) =>
            prev.map((d) => (d.tempId === tempId ? { ...d, ...patch } : d)),
        );
    };

    const removeDraftRow = (tempId: string) => {
        setDraftRows((prev) => prev.filter((d) => d.tempId !== tempId));
        if (activeSearchKey === `draft-${tempId}`) {
            setActiveSearchKey(null);
            setTindakanResults([]);
        }
    };

    const saveDraftFromMaster = async (tempId: string, t: TindakanOption) => {
        setSavingKey(`draft-${tempId}`);
        try {
            const draft = draftRows.find((d) => d.tempId === tempId);
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({
                        jenis: 'tindakan',
                        tarif_id: t.id,
                        jumlah: Math.max(1, Number(draft?.jumlah || 1)),
                        diskon: Math.min(100, Math.max(0, Number(draft?.diskon || 0))),
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                removeDraftRow(tempId);
                showRiltToast('success', json.message || 'Tindakan ditambahkan.');
            } else {
                showRiltToast('error', json.message || 'Gagal menambahkan tindakan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSavingKey(null);
        }
    };

    const saveDraftManual = async (draft: DraftRow) => {
        if (!draft.nama.trim()) {
            return;
        }
        setSavingKey(`draft-${draft.tempId}`);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({
                        jenis: 'tindakan',
                        nama: draft.nama.trim(),
                        klasifikasi: draft.klasifikasi,
                        kode_icd9: draft.kode_icd9.trim() || null,
                        harga: Number(draft.harga || 0),
                        jumlah: Math.max(1, Number(draft.jumlah || 1)),
                        diskon: Math.min(100, Math.max(0, Number(draft.diskon || 0))),
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                removeDraftRow(draft.tempId);
                showRiltToast('success', json.message || 'Layanan ditambahkan.');
            } else {
                showRiltToast('error', json.message || 'Gagal menambahkan layanan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSavingKey(null);
        }
    };

    const selectTindakanForExistingRow = async (row: LayananItem, t: TindakanOption) => {
        setActiveSearchKey(null);
        setTindakanResults([]);
        const payload: Record<string, unknown> = {
            nama: t.nama,
            klasifikasi: t.klasifikasi || row.klasifikasi || 'Prosedur Non Bedah',
            kode_icd9: t.kode_icd9 || row.kode_icd9 || '',
        };
        if (canEditKeuangan) {
            payload.harga = t.harga;
        }
        await patchRow(row.id, payload);
    };

    const confirmDelete = async () => {
        if (!deleteTarget) {
            return;
        }
        setDeleting(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/${deleteTarget.id}`,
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
                setLayanans(json.layanans || []);
                showRiltToast('success', json.message || 'Layanan berhasil dihapus.');
                setDeleteTarget(null);
            } else {
                showRiltToast('error', json.message || 'Gagal menghapus layanan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setDeleting(false);
        }
    };

    const handleTambahBmhp = async () => {
        if (!bmhpObatId) {
            showRiltToast('error', 'Pilih item BMHP / Alkes terlebih dahulu.');
            return;
        }
        setSubmittingBmhp(true);
        try {
            const res = await fetch(
                `/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({
                        jenis: 'bmhp',
                        obat_id: Number(bmhpObatId),
                        jumlah: Math.max(1, Number(bmhpJumlah || 1)),
                        depo: bmhpDepo,
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                setBmhpObatId('');
                setBmhpJumlah('1');
                showRiltToast(
                    'success',
                    json.message || 'BMHP berhasil dicatat & dikirim ke Farmasi.',
                );
            } else {
                showRiltToast('error', json.message || 'Gagal mencatat BMHP.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSubmittingBmhp(false);
        }
    };

    const draftTotal = draftRows.reduce((acc, d) => {
        const h = Number(d.harga || 0);
        const q = Math.max(1, Number(d.jumlah || 1));
        const disc = Math.min(100, Math.max(0, Number(d.diskon || 0)));
        return acc + h * q * (1 - disc / 100);
    }, 0);

    const grandTotal =
        layanans.reduce((acc, item) => acc + Number(item.subtotal || 0), 0) + draftTotal;

    const renderSearchDropdown = (
        rowKey: string,
        onSelect: (t: TindakanOption) => void,
    ) => {
        if (activeSearchKey !== rowKey) {
            return null;
        }
        if (searchingTindakan) {
            return (
                <div className="absolute left-0 right-0 z-30 mt-1 rounded border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] text-slate-500 shadow-lg">
                    Mencari tindakan...
                </div>
            );
        }
        if (tindakanResults.length === 0) {
            return null;
        }
        return (
            <div className="absolute left-0 z-30 mt-1 max-h-52 w-[460px] max-w-[90vw] overflow-auto rounded border border-slate-300 bg-white shadow-xl dark:border-slate-600 dark:bg-slate-800">
                <table className="w-full border-collapse text-left text-[11px]">
                    <thead>
                        <tr className="border-b bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-200">
                            <th className="px-2 py-1">ID</th>
                            <th className="px-2 py-1">Tindakan/Layanan</th>
                            <th className="px-2 py-1">Pasien</th>
                            <th className="px-2 py-1">Klasifikasi</th>
                            <th className="px-2 py-1 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        {tindakanResults.map((t) => (
                            <tr
                                key={t.id}
                                onMouseDown={(e) => {
                                    e.preventDefault();
                                    onSelect(t);
                                }}
                                className="cursor-pointer border-b border-slate-100 hover:bg-brand-soft last:border-b-0 dark:border-slate-700"
                            >
                                <td className="px-2 py-1 font-mono text-slate-500">{t.id}</td>
                                <td className="px-2 py-1 font-medium text-slate-800 dark:text-slate-100">
                                    {t.nama}
                                    {t.kode_icd9 && (
                                        <span className="ml-1 font-mono text-[10px] text-slate-500">
                                            ({t.kode_icd9})
                                        </span>
                                    )}
                                </td>
                                <td className="px-2 py-1 text-slate-600 dark:text-slate-300">
                                    {t.jenispasien || '-'}
                                </td>
                                <td className="px-2 py-1 text-slate-600 dark:text-slate-300">
                                    {t.klasifikasi || '-'}
                                </td>
                                <td className="px-2 py-1 text-right font-semibold text-brand-soft-text">
                                    {formatRupiah(t.harga)}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        );
    };

    return (
        <PageCard title="Layanan & Tindakan">
            <ResponsiveTable>
                <table className="w-full min-w-[1150px] border-collapse border border-slate-200 text-left text-xs dark:border-slate-700">
                    <thead className="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <tr>
                            <th className="w-[40px] border border-slate-200 p-1.5 text-center align-middle dark:border-slate-700">
                                <button
                                    type="button"
                                    onClick={addDraftRow}
                                    title="Tambah Layanan"
                                    className="inline-flex h-6 w-6 items-center justify-center rounded bg-emerald-600 text-sm font-bold leading-none text-white hover:bg-emerald-700"
                                >
                                    +
                                </button>
                            </th>
                            <th className="w-[32px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                #
                            </th>
                            <th className="border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Asal Unit
                            </th>
                            <th className="min-w-[200px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Layanan / Tindakan
                            </th>
                            <th className="min-w-[155px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Kategori E-Klaim
                            </th>
                            <th className="min-w-[110px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                ICD-9
                            </th>
                            <th className="min-w-[210px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Pelaksana (Dokter / Perawat)
                            </th>
                            <th className="min-w-[100px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Harga
                            </th>
                            <th className="w-[65px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Disc
                            </th>
                            <th className="w-[65px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Jumlah
                            </th>
                            <th className="min-w-[105px] border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                Subtotal
                            </th>
                            <th className="border border-slate-200 px-2 py-1.5 align-middle dark:border-slate-700">
                                PIC
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {layanans.length === 0 && draftRows.length === 0 && (
                            <tr>
                                <td
                                    colSpan={12}
                                    className="border border-slate-200 px-3 py-4 text-center text-slate-500 dark:border-slate-700"
                                >
                                    Belum ada layanan/tindakan. Klik tombol <strong>+</strong> di
                                    pojok kiri atas tabel untuk menambah.
                                </td>
                            </tr>
                        )}

                        {layanans.map((item, idx) => {
                            const canEdit = item.can_edit !== false;
                            const rowCanEditKeuangan =
                                item.can_edit_keuangan !== undefined
                                    ? item.can_edit_keuangan
                                    : canEditKeuangan;
                            const rowKey = `row-${item.id}`;
                            const isSaving = savingKey === rowKey;
                            const hasNonStandardKlasifikasi =
                                Boolean(item.klasifikasi) &&
                                !klasifikasiOptions.includes(item.klasifikasi as string);

                            return (
                                <tr
                                    key={item.id}
                                    className={`align-middle hover:bg-slate-50 dark:hover:bg-slate-800/50 ${
                                        isSaving ? 'opacity-70' : ''
                                    }`}
                                >
                                    <td className="border border-slate-200 p-1.5 text-center dark:border-slate-700">
                                        {canEdit ? (
                                            <button
                                                type="button"
                                                onClick={() => setDeleteTarget(item)}
                                                title="Hapus Layanan"
                                                className="inline-flex h-6 w-6 items-center justify-center rounded bg-red-600 text-[11px] font-bold text-white hover:bg-red-700"
                                            >
                                                &times;
                                            </button>
                                        ) : (
                                            <span
                                                title={`Hanya dapat diubah/dihapus oleh ${item.pic || '-'}, Admin Super, Casemix, atau Rekam Medis`}
                                                className="inline-block rounded bg-slate-500 px-1.5 py-0.5 text-[10px] text-white"
                                            >
                                                Lock
                                            </span>
                                        )}
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 text-center text-slate-600 dark:border-slate-700">
                                        {idx + 1}
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 whitespace-nowrap dark:border-slate-700">
                                        <span className="inline-block rounded bg-sky-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                            {item.asal_unit || '-'}
                                        </span>
                                        {item.bmhp_ditelaah && (
                                            <span className="ml-1 inline-block rounded bg-emerald-100 px-1 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                Ditelaah
                                            </span>
                                        )}
                                    </td>
                                    <td className="relative border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            value={item.nama}
                                            disabled={!canEdit}
                                            placeholder="Cari Nama Layanan / Tindakan"
                                            onChange={(e) => {
                                                updateLocalRow(item.id, { nama: e.target.value });
                                                scheduleTindakanSearch(rowKey, e.target.value);
                                            }}
                                            onBlur={() => {
                                                window.setTimeout(() => {
                                                    if (activeSearchKey === rowKey) {
                                                        setActiveSearchKey(null);
                                                    }
                                                }, 150);
                                                if (canEdit && item.nama.trim()) {
                                                    patchRow(
                                                        item.id,
                                                        { nama: item.nama.trim() },
                                                        true,
                                                    );
                                                }
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && canEdit && item.nama.trim()) {
                                                    e.preventDefault();
                                                    setActiveSearchKey(null);
                                                    patchRow(item.id, { nama: item.nama.trim() });
                                                }
                                            }}
                                            className={cellInputClass}
                                        />
                                        {canEdit &&
                                            renderSearchDropdown(rowKey, (t) =>
                                                selectTindakanForExistingRow(item, t),
                                            )}
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <select
                                            value={item.klasifikasi || 'Prosedur Non Bedah'}
                                            disabled={!rowCanEditKeuangan}
                                            onChange={(e) => {
                                                const val = e.target.value;
                                                updateLocalRow(item.id, { klasifikasi: val });
                                                patchRow(item.id, { klasifikasi: val });
                                            }}
                                            className={cellInputClass}
                                        >
                                            {hasNonStandardKlasifikasi && (
                                                <option value={item.klasifikasi || ''}>
                                                    {item.klasifikasi} (Non-Standar)
                                                </option>
                                            )}
                                            {klasifikasiOptions.map((opt) => (
                                                <option key={opt} value={opt}>
                                                    {opt}
                                                </option>
                                            ))}
                                        </select>
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            value={item.kode_icd9 || ''}
                                            disabled={!canEdit}
                                            placeholder="ICD-9"
                                            onChange={(e) =>
                                                updateLocalRow(item.id, {
                                                    kode_icd9: e.target.value,
                                                })
                                            }
                                            onBlur={() => {
                                                if (canEdit) {
                                                    patchRow(
                                                        item.id,
                                                        { kode_icd9: item.kode_icd9 || '' },
                                                        true,
                                                    );
                                                }
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && canEdit) {
                                                    e.preventDefault();
                                                    patchRow(item.id, {
                                                        kode_icd9: item.kode_icd9 || '',
                                                    });
                                                }
                                            }}
                                            className={`${cellInputClass} font-mono`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <select
                                            value={item.pelaksana_key || ''}
                                            disabled={!canEdit}
                                            onChange={(e) => {
                                                const val = e.target.value;
                                                updateLocalRow(item.id, { pelaksana_key: val });
                                                patchRow(item.id, { pelaksana_key: val });
                                            }}
                                            className={cellInputClass}
                                        >
                                            <option value="">-- Pilih Dokter / Perawat --</option>
                                            {!item.pelaksana_key && item.pelaksana && (
                                                <option value="" disabled>
                                                    {item.pelaksana} (Tersimpan)
                                                </option>
                                            )}
                                            {dokterOptions.length > 0 && (
                                                <optgroup label="Dokter">
                                                    {dokterOptions.map((d) => (
                                                        <option key={d.value} value={d.value}>
                                                            {d.label}
                                                        </option>
                                                    ))}
                                                </optgroup>
                                            )}
                                            {perawatOptions.length > 0 && (
                                                <optgroup label="Perawat">
                                                    {perawatOptions.map((p) => (
                                                        <option key={p.value} value={p.value}>
                                                            {p.label}
                                                        </option>
                                                    ))}
                                                </optgroup>
                                            )}
                                        </select>
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="0"
                                            value={item.tarif ?? 0}
                                            disabled={!rowCanEditKeuangan}
                                            onChange={(e) =>
                                                updateLocalRow(item.id, {
                                                    tarif: Number(e.target.value || 0),
                                                })
                                            }
                                            onBlur={() => {
                                                if (rowCanEditKeuangan) {
                                                    patchRow(
                                                        item.id,
                                                        { harga: Math.max(0, Number(item.tarif || 0)) },
                                                        true,
                                                    );
                                                }
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && rowCanEditKeuangan) {
                                                    e.preventDefault();
                                                    patchRow(item.id, {
                                                        harga: Math.max(0, Number(item.tarif || 0)),
                                                    });
                                                }
                                            }}
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="0"
                                            max="100"
                                            value={item.diskon ?? 0}
                                            disabled={!canEdit}
                                            onChange={(e) =>
                                                updateLocalRow(item.id, {
                                                    diskon: Number(e.target.value || 0),
                                                })
                                            }
                                            onBlur={() => {
                                                if (canEdit) {
                                                    patchRow(
                                                        item.id,
                                                        {
                                                            diskon: Math.min(
                                                                100,
                                                                Math.max(0, Number(item.diskon || 0)),
                                                            ),
                                                        },
                                                        true,
                                                    );
                                                }
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && canEdit) {
                                                    e.preventDefault();
                                                    patchRow(item.id, {
                                                        diskon: Math.min(
                                                            100,
                                                            Math.max(0, Number(item.diskon || 0)),
                                                        ),
                                                    });
                                                }
                                            }}
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="1"
                                            value={item.jumlah ?? 1}
                                            disabled={!canEdit}
                                            onChange={(e) =>
                                                updateLocalRow(item.id, {
                                                    jumlah: Math.max(1, Number(e.target.value || 1)),
                                                })
                                            }
                                            onBlur={() => {
                                                if (canEdit) {
                                                    patchRow(
                                                        item.id,
                                                        {
                                                            jumlah: Math.max(
                                                                1,
                                                                Number(item.jumlah || 1),
                                                            ),
                                                        },
                                                        true,
                                                    );
                                                }
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && canEdit) {
                                                    e.preventDefault();
                                                    patchRow(item.id, {
                                                        jumlah: Math.max(1, Number(item.jumlah || 1)),
                                                    });
                                                }
                                            }}
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            disabled
                                            value={formatNumber(item.subtotal)}
                                            className={`${cellInputClass} text-right font-medium`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 whitespace-nowrap dark:border-slate-700">
                                        <span className="inline-block rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-medium text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                            {item.pic || '-'}
                                        </span>
                                    </td>
                                </tr>
                            );
                        })}

                        {/* Draft new rows triggered by clicking `+` */}
                        {draftRows.map((draft, dIdx) => {
                            const draftKey = `draft-${draft.tempId}`;
                            const isSaving = savingKey === draftKey;
                            const subtotal =
                                Number(draft.harga || 0) *
                                Math.max(1, Number(draft.jumlah || 1)) *
                                (1 - Math.min(100, Math.max(0, Number(draft.diskon || 0))) / 100);

                            return (
                                <tr
                                    key={draft.tempId}
                                    className="bg-emerald-50/50 align-middle dark:bg-emerald-950/20"
                                >
                                    <td className="border border-slate-200 p-1.5 text-center dark:border-slate-700">
                                        <button
                                            type="button"
                                            onClick={() => removeDraftRow(draft.tempId)}
                                            title="Batalkan Baris Baru"
                                            className="inline-flex h-6 w-6 items-center justify-center rounded bg-slate-500 text-[11px] font-bold text-white hover:bg-slate-600"
                                        >
                                            &times;
                                        </button>
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 text-center text-emerald-700 dark:border-slate-700">
                                        {layanans.length + dIdx + 1}
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 whitespace-nowrap dark:border-slate-700">
                                        <span className="inline-block rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                            BARU
                                        </span>
                                    </td>
                                    <td className="relative border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            autoFocus
                                            value={draft.nama}
                                            placeholder="Cari Nama Layanan / Tindakan..."
                                            onChange={(e) => {
                                                updateDraftRow(draft.tempId, {
                                                    nama: e.target.value,
                                                });
                                                scheduleTindakanSearch(draftKey, e.target.value);
                                            }}
                                            onKeyDown={(e) => {
                                                if (e.key === 'Enter' && draft.nama.trim()) {
                                                    e.preventDefault();
                                                    saveDraftManual(draft);
                                                }
                                            }}
                                            onBlur={() => {
                                                window.setTimeout(() => {
                                                    if (activeSearchKey === draftKey) {
                                                        setActiveSearchKey(null);
                                                    }
                                                }, 150);
                                            }}
                                            className={cellInputClass}
                                        />
                                        {renderSearchDropdown(draftKey, (t) =>
                                            saveDraftFromMaster(draft.tempId, t),
                                        )}
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <select
                                            value={draft.klasifikasi}
                                            onChange={(e) =>
                                                updateDraftRow(draft.tempId, {
                                                    klasifikasi: e.target.value,
                                                })
                                            }
                                            className={cellInputClass}
                                        >
                                            {klasifikasiOptions.map((opt) => (
                                                <option key={opt} value={opt}>
                                                    {opt}
                                                </option>
                                            ))}
                                        </select>
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            value={draft.kode_icd9}
                                            placeholder="ICD-9"
                                            onChange={(e) =>
                                                updateDraftRow(draft.tempId, {
                                                    kode_icd9: e.target.value,
                                                })
                                            }
                                            className={`${cellInputClass} font-mono`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 px-2 py-1.5 text-[11px] text-slate-500 dark:border-slate-700">
                                        Otomatis saat disimpan
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="0"
                                            disabled={!canEditKeuangan}
                                            value={draft.harga}
                                            onChange={(e) =>
                                                updateDraftRow(draft.tempId, {
                                                    harga: e.target.value,
                                                })
                                            }
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="0"
                                            max="100"
                                            value={draft.diskon}
                                            onChange={(e) =>
                                                updateDraftRow(draft.tempId, {
                                                    diskon: e.target.value,
                                                })
                                            }
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="number"
                                            min="1"
                                            value={draft.jumlah}
                                            onChange={(e) =>
                                                updateDraftRow(draft.tempId, {
                                                    jumlah: e.target.value,
                                                })
                                            }
                                            className={`${cellInputClass} text-right`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 dark:border-slate-700">
                                        <input
                                            type="text"
                                            disabled
                                            value={formatNumber(subtotal)}
                                            className={`${cellInputClass} text-right font-medium`}
                                        />
                                    </td>
                                    <td className="border border-slate-200 p-1 text-center dark:border-slate-700">
                                        <button
                                            type="button"
                                            disabled={isSaving || !draft.nama.trim()}
                                            onClick={() => saveDraftManual(draft)}
                                            className="rounded bg-brand px-2 py-1 text-[11px] font-medium text-white hover:bg-brand-hover disabled:opacity-50"
                                        >
                                            {isSaving ? '...' : 'Simpan'}
                                        </button>
                                    </td>
                                </tr>
                            );
                        })}
                    </tbody>
                    <tfoot>
                        <tr className="bg-slate-100 dark:bg-slate-800">
                            <th
                                colSpan={10}
                                className="border border-slate-200 px-2 py-1.5 text-right font-semibold text-slate-700 dark:border-slate-700 dark:text-slate-200"
                            >
                                Grand Total
                            </th>
                            <th className="border border-slate-200 p-1 dark:border-slate-700">
                                <input
                                    type="text"
                                    disabled
                                    value={formatNumber(grandTotal)}
                                    className={`${cellInputClass} text-right font-bold`}
                                />
                            </th>
                            <th className="border border-slate-200 dark:border-slate-700" />
                        </tr>
                    </tfoot>
                </table>
            </ResponsiveTable>

            {/* Input Pemakaian BMHP oleh Perawat (selalu terlihat seperti Livewire) */}
            <div
                id="bmhp-section"
                className="mt-3 rounded border border-slate-200 bg-slate-50 p-2.5 dark:border-slate-700 dark:bg-slate-800/50"
            >
                <div className="mb-1.5 text-xs font-bold text-brand">
                    Pemakaian BMHP / Alkes Perawat (Otomatis Potong Stok &amp; Masuk Billing)
                </div>
                <div className="grid grid-cols-1 items-end gap-2 md:grid-cols-12">
                    <div className="md:col-span-5">
                        <label className="mb-0.5 block text-[11px] font-medium text-slate-700 dark:text-slate-300">
                            Item BMHP / Alkes
                        </label>
                        <select
                            value={bmhpObatId}
                            onChange={(e) => setBmhpObatId(e.target.value)}
                            className={cellInputClass}
                        >
                            <option value="">-- Pilih BMHP / Alkes --</option>
                            {bmhpOptions.map((bmhp) => (
                                <option key={bmhp.id} value={bmhp.id}>
                                    {bmhp.nama} (Stok: {bmhp.stok_aktual} {bmhp.satuan} | Rp{' '}
                                    {formatNumber(bmhp.harga_jual)})
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="md:col-span-3">
                        <label className="mb-0.5 block text-[11px] font-medium text-slate-700 dark:text-slate-300">
                            Depo Asal
                        </label>
                        <select
                            value={bmhpDepo}
                            onChange={(e) => setBmhpDepo(e.target.value)}
                            className={cellInputClass}
                        >
                            <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                            <option value="DEPO IGD">DEPO IGD</option>
                            <option value="DEPO RAWAT INAP">DEPO RAWAT INAP</option>
                            <option value="GUDANG FARMASI">GUDANG FARMASI</option>
                        </select>
                    </div>
                    <div className="md:col-span-2">
                        <label className="mb-0.5 block text-[11px] font-medium text-slate-700 dark:text-slate-300">
                            Jumlah
                        </label>
                        <input
                            type="number"
                            min="1"
                            value={bmhpJumlah}
                            onChange={(e) => setBmhpJumlah(e.target.value)}
                            className={cellInputClass}
                        />
                    </div>
                    <div className="md:col-span-2">
                        <button
                            type="button"
                            disabled={submittingBmhp}
                            onClick={handleTambahBmhp}
                            className="w-full rounded bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 disabled:opacity-60"
                        >
                            {submittingBmhp ? 'Proses...' : '+ Pakai BMHP'}
                        </button>
                    </div>
                </div>
            </div>

            <ConfirmDialog
                open={deleteTarget !== null}
                title="Hapus Layanan / Tindakan"
                message={`Hapus "${deleteTarget?.nama ?? ''}" dari kunjungan ini? Jika BMHP sudah ditelaah, stok akan dikoreksi otomatis.`}
                confirmLabel="Ya, Hapus"
                variant="danger"
                loading={deleting}
                onConfirm={confirmDelete}
                onClose={() => setDeleteTarget(null)}
            />
        </PageCard>
    );
}
