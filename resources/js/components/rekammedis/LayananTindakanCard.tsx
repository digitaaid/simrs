import { useEffect, useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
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

interface LayananTindakanCardProps {
    kodebooking: string;
    initialLayanans: LayananItem[];
}

function formatRupiah(value: number): string {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
}

function getCsrf(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

export function LayananTindakanCard({
    kodebooking,
    initialLayanans,
}: LayananTindakanCardProps) {
    const [layanans, setLayanans] = useState<LayananItem[]>(initialLayanans);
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

    // Search & Add Tindakan
    const [showAddTindakan, setShowAddTindakan] = useState(false);
    const [tindakanQuery, setTindakanQuery] = useState('');
    const [tindakanResults, setTindakanResults] = useState<TindakanOption[]>([]);
    const [searchingTindakan, setSearchingTindakan] = useState(false);
    const [manualNama, setManualNama] = useState('');
    const [manualKlasifikasi, setManualKlasifikasi] = useState('Prosedur Non Bedah');
    const [manualHarga, setManualHarga] = useState('0');
    const [manualJumlah, setManualJumlah] = useState('1');
    const [submitting, setSubmitting] = useState(false);

    // Add BMHP
    const [showAddBmhp, setShowAddBmhp] = useState(false);
    const [bmhpQuery, setBmhpQuery] = useState('');
    const [bmhpOptions, setBmhpOptions] = useState<BmhpOption[]>([]);
    const [bmhpObatId, setBmhpObatId] = useState('');
    const [bmhpJumlah, setBmhpJumlah] = useState('1');
    const [bmhpDepo, setBmhpDepo] = useState('FARMASI UTAMA');

    // Inline row edits
    const [editingId, setEditingId] = useState<number | null>(null);
    const [editForm, setEditForm] = useState<{
        nama: string;
        klasifikasi: string;
        kode_icd9: string;
        harga: string;
        jumlah: string;
        diskon: string;
        pelaksana_key: string;
    }>({
        nama: '',
        klasifikasi: 'Prosedur Non Bedah',
        kode_icd9: '',
        harga: '0',
        jumlah: '1',
        diskon: '0',
        pelaksana_key: '',
    });

    const [deleteTarget, setDeleteTarget] = useState<LayananItem | null>(null);
    const [deleting, setDeleting] = useState(false);

    const loadLayanans = async () => {
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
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

    useEffect(() => {
        loadLayanans();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [kodebooking]);

    const searchTindakan = async (q: string) => {
        setTindakanQuery(q);
        if (q.trim().length < 2) {
            setTindakanResults([]);
            return;
        }
        setSearchingTindakan(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/cari-tindakan?q=${encodeURIComponent(q)}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setTindakanResults(json.items || []);
        } catch {
            setTindakanResults([]);
        } finally {
            setSearchingTindakan(false);
        }
    };

    const loadBmhpOptions = async (q = '') => {
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/cari-bmhp?q=${encodeURIComponent(q)}`,
                { headers: { Accept: 'application/json' } },
            );
            const json = await res.json();
            setBmhpOptions(json.items || []);
        } catch {
            setBmhpOptions([]);
        }
    };

    const addTindakanFromMaster = async (t: TindakanOption) => {
        setSubmitting(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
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
                        jumlah: 1,
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                setTindakanQuery('');
                setTindakanResults([]);
                showRiltToast('success', json.message || 'Tindakan ditambahkan.');
            } else {
                showRiltToast('error', json.message || 'Gagal menambahkan tindakan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSubmitting(false);
        }
    };

    const addManualTindakan = async () => {
        if (!manualNama.trim()) {
            showRiltToast('error', 'Nama layanan wajib diisi.');
            return;
        }
        setSubmitting(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrf(),
                    },
                    body: JSON.stringify({
                        jenis: 'tindakan',
                        nama: manualNama.trim(),
                        klasifikasi: manualKlasifikasi,
                        harga: Number(manualHarga || 0),
                        jumlah: Math.max(1, Number(manualJumlah || 1)),
                    }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                setLayanans(json.layanans || []);
                setManualNama('');
                setManualHarga('0');
                setManualJumlah('1');
                showRiltToast('success', json.message || 'Layanan ditambahkan.');
            } else {
                showRiltToast('error', json.message || 'Gagal menambahkan layanan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSubmitting(false);
        }
    };

    const addBmhp = async () => {
        if (!bmhpObatId) {
            showRiltToast('error', 'Pilih item BMHP terlebih dahulu.');
            return;
        }
        setSubmitting(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan`,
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
                showRiltToast('success', json.message || 'BMHP berhasil dicatat.');
            } else {
                showRiltToast('error', json.message || 'Gagal mencatat BMHP.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSubmitting(false);
        }
    };

    const startEdit = (item: LayananItem) => {
        setEditingId(item.id);
        setEditForm({
            nama: item.nama || '',
            klasifikasi: item.klasifikasi || 'Prosedur Non Bedah',
            kode_icd9: item.kode_icd9 || '',
            harga: String(item.tarif ?? 0),
            jumlah: String(item.jumlah ?? 1),
            diskon: String(item.diskon ?? 0),
            pelaksana_key: item.pelaksana_key || '',
        });
    };

    const saveEdit = async (id: number) => {
        setSubmitting(true);
        try {
            const payload: Record<string, unknown> = {
                nama: editForm.nama,
                klasifikasi: editForm.klasifikasi,
                kode_icd9: editForm.kode_icd9,
                jumlah: Math.max(1, Number(editForm.jumlah || 1)),
                diskon: Math.min(100, Math.max(0, Number(editForm.diskon || 0))),
                pelaksana_key: editForm.pelaksana_key,
            };
            if (canEditKeuangan) {
                payload.harga = Math.max(0, Number(editForm.harga || 0));
            }
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/${id}`,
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
                setEditingId(null);
                showRiltToast('success', json.message || 'Layanan diperbarui.');
            } else {
                showRiltToast('error', json.message || 'Gagal memperbarui layanan.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan.');
        } finally {
            setSubmitting(false);
        }
    };

    const confirmDelete = async () => {
        if (!deleteTarget) {
            return;
        }
        setDeleting(true);
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/layanan/${deleteTarget.id}`,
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

    const totalLayanan = layanans.reduce((acc, item) => acc + Number(item.subtotal || 0), 0);

    return (
        <PageCard
            title={`Layanan & Tindakan (${layanans.length})`}
            actions={
                <div className="flex flex-wrap gap-2">
                    <button
                        type="button"
                        onClick={() => {
                            setShowAddTindakan((v) => !v);
                            setShowAddBmhp(false);
                        }}
                        className={riltButtonPrimaryClass}
                    >
                        {showAddTindakan ? 'Tutup Form Tindakan' : '+ Tambah Tindakan'}
                    </button>
                    <button
                        type="button"
                        onClick={() => {
                            const next = !showAddBmhp;
                            setShowAddBmhp(next);
                            setShowAddTindakan(false);
                            if (next && bmhpOptions.length === 0) {
                                loadBmhpOptions('');
                            }
                        }}
                        className={riltButtonSecondaryClass}
                    >
                        {showAddBmhp ? 'Tutup Form BMHP' : '+ Tambah BMHP'}
                    </button>
                </div>
            }
        >
            <div className="space-y-3">
                {showAddTindakan && (
                    <div className="space-y-3 rounded border border-brand-soft-border bg-brand-soft p-3 text-xs">
                        <div>
                            <label className="mb-1 block font-semibold text-slate-700">
                                Cari dari Master Tindakan / Tarif
                            </label>
                            <input
                                type="search"
                                value={tindakanQuery}
                                onChange={(e) => searchTindakan(e.target.value)}
                                placeholder="Ketik minimal 2 huruf nama tindakan..."
                                className={riltInputClass}
                            />
                            {searchingTindakan && (
                                <div className="mt-1 text-[11px] text-slate-500">Mencari...</div>
                            )}
                            {tindakanResults.length > 0 && (
                                <div className="mt-2 max-h-48 overflow-y-auto rounded border border-slate-200 bg-white">
                                    {tindakanResults.map((t) => (
                                        <button
                                            key={t.id}
                                            type="button"
                                            disabled={submitting}
                                            onClick={() => addTindakanFromMaster(t)}
                                            className="flex w-full items-center justify-between border-b px-3 py-2 text-left text-xs hover:bg-brand-soft last:border-b-0"
                                        >
                                            <div>
                                                <div className="font-medium text-slate-800">
                                                    {t.nama}
                                                </div>
                                                <div className="text-[11px] text-slate-500">
                                                    {t.klasifikasi}
                                                    {t.kode_icd9 ? ` • ICD-9: ${t.kode_icd9}` : ''}
                                                    {t.jenispasien ? ` • ${t.jenispasien}` : ''}
                                                </div>
                                            </div>
                                            <span className="font-semibold text-brand-soft-text">
                                                {formatRupiah(t.harga)}
                                            </span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="border-t border-brand-soft-border pt-2">
                            <div className="mb-1.5 font-semibold text-slate-700">
                                Atau Tambah Layanan Manual
                            </div>
                            <div className="grid grid-cols-1 gap-2 md:grid-cols-12">
                                <input
                                    type="text"
                                    value={manualNama}
                                    onChange={(e) => setManualNama(e.target.value)}
                                    placeholder="Nama tindakan / layanan"
                                    className={`${riltInputClass} md:col-span-4`}
                                />
                                <select
                                    value={manualKlasifikasi}
                                    onChange={(e) => setManualKlasifikasi(e.target.value)}
                                    className={`${riltInputClass} md:col-span-3`}
                                >
                                    {klasifikasiOptions.map((opt) => (
                                        <option key={opt} value={opt}>
                                            {opt}
                                        </option>
                                    ))}
                                </select>
                                {canEditKeuangan && (
                                    <input
                                        type="number"
                                        min="0"
                                        value={manualHarga}
                                        onChange={(e) => setManualHarga(e.target.value)}
                                        placeholder="Harga"
                                        className={`${riltInputClass} md:col-span-2`}
                                    />
                                )}
                                <input
                                    type="number"
                                    min="1"
                                    value={manualJumlah}
                                    onChange={(e) => setManualJumlah(e.target.value)}
                                    placeholder="Qty"
                                    className={`${riltInputClass} md:col-span-1`}
                                />
                                <button
                                    type="button"
                                    onClick={addManualTindakan}
                                    disabled={submitting}
                                    className={`${riltButtonPrimaryClass} ${canEditKeuangan ? 'md:col-span-2' : 'md:col-span-4'}`}
                                >
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                )}

                {showAddBmhp && (
                    <div className="space-y-2 rounded border border-emerald-200 bg-emerald-50/40 p-3 text-xs">
                        <div className="font-semibold text-slate-700">
                            Catat Pemakaian BMHP / Alkes (dikirim ke Farmasi untuk ditelaah)
                        </div>
                        <div className="grid grid-cols-1 gap-2 md:grid-cols-12">
                            <input
                                type="search"
                                value={bmhpQuery}
                                onChange={(e) => {
                                    setBmhpQuery(e.target.value);
                                    loadBmhpOptions(e.target.value);
                                }}
                                placeholder="Filter nama BMHP..."
                                className={`${riltInputClass} md:col-span-3`}
                            />
                            <select
                                value={bmhpObatId}
                                onChange={(e) => setBmhpObatId(e.target.value)}
                                className={`${riltInputClass} md:col-span-4`}
                            >
                                <option value="">-- Pilih Item BMHP --</option>
                                {bmhpOptions.map((o) => (
                                    <option key={o.id} value={o.id}>
                                        {o.nama} (Stok: {o.stok_aktual} {o.satuan})
                                    </option>
                                ))}
                            </select>
                            <input
                                type="number"
                                min="1"
                                value={bmhpJumlah}
                                onChange={(e) => setBmhpJumlah(e.target.value)}
                                placeholder="Qty"
                                className={`${riltInputClass} md:col-span-1`}
                            />
                            <select
                                value={bmhpDepo}
                                onChange={(e) => setBmhpDepo(e.target.value)}
                                className={`${riltInputClass} md:col-span-2`}
                            >
                                <option value="FARMASI UTAMA">FARMASI UTAMA</option>
                                <option value="DEPO RAJAL">DEPO RAJAL</option>
                                <option value="DEPO IGD">DEPO IGD</option>
                                <option value="DEPO RANAP">DEPO RANAP</option>
                            </select>
                            <button
                                type="button"
                                onClick={addBmhp}
                                disabled={submitting}
                                className={`${riltButtonPrimaryClass} md:col-span-2`}
                            >
                                Catat BMHP
                            </button>
                        </div>
                    </div>
                )}

                <ResponsiveTable>
                    <table className="w-full text-left text-xs">
                        <thead>
                            <tr className="border-b bg-slate-50 text-slate-600">
                                <th className="p-2">Nama Layanan</th>
                                <th className="p-2">Klasifikasi / ICD-9</th>
                                <th className="p-2">Pelaksana</th>
                                <th className="p-2 text-center">Qty</th>
                                <th className="p-2 text-right">Tarif</th>
                                <th className="p-2 text-right">Diskon</th>
                                <th className="p-2 text-right">Subtotal</th>
                                <th className="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {layanans.length === 0 ? (
                                <tr>
                                    <td colSpan={8} className="p-3 text-center text-slate-500">
                                        Belum ada layanan/tindakan.
                                    </td>
                                </tr>
                            ) : (
                                layanans.map((l) => {
                                    const isEditing = editingId === l.id;
                                    const canEdit = l.can_edit !== false;
                                    return (
                                        <tr key={l.id} className="border-b align-top">
                                            <td className="p-2">
                                                {isEditing ? (
                                                    <input
                                                        type="text"
                                                        value={editForm.nama}
                                                        onChange={(e) =>
                                                            setEditForm((f) => ({
                                                                ...f,
                                                                nama: e.target.value,
                                                            }))
                                                        }
                                                        className={riltInputClass}
                                                    />
                                                ) : (
                                                    <div>
                                                        <div className="font-medium text-slate-800">
                                                            {l.nama}
                                                        </div>
                                                        <div className="text-[11px] text-slate-500">
                                                            PIC: {l.pic || '-'}
                                                            {l.asal_unit
                                                                ? ` • ${l.asal_unit}`
                                                                : ''}
                                                            {l.bmhp_ditelaah && (
                                                                <span className="ml-1 rounded bg-emerald-100 px-1 text-[10px] font-semibold text-emerald-700">
                                                                    Ditelaah
                                                                </span>
                                                            )}
                                                        </div>
                                                    </div>
                                                )}
                                            </td>
                                            <td className="p-2">
                                                {isEditing ? (
                                                    <div className="space-y-1">
                                                        <select
                                                            value={editForm.klasifikasi}
                                                            onChange={(e) =>
                                                                setEditForm((f) => ({
                                                                    ...f,
                                                                    klasifikasi: e.target.value,
                                                                }))
                                                            }
                                                            className={riltInputClass}
                                                        >
                                                            {klasifikasiOptions.map((opt) => (
                                                                <option key={opt} value={opt}>
                                                                    {opt}
                                                                </option>
                                                            ))}
                                                        </select>
                                                        <input
                                                            type="text"
                                                            value={editForm.kode_icd9}
                                                            onChange={(e) =>
                                                                setEditForm((f) => ({
                                                                    ...f,
                                                                    kode_icd9: e.target.value,
                                                                }))
                                                            }
                                                            placeholder="Kode ICD-9"
                                                            className={riltInputClass}
                                                        />
                                                    </div>
                                                ) : (
                                                    <div className="text-slate-600">
                                                        <div>{l.klasifikasi || '-'}</div>
                                                        {l.kode_icd9 && (
                                                            <div className="font-mono text-[11px] text-brand-soft-text">
                                                                ICD-9: {l.kode_icd9}
                                                            </div>
                                                        )}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="p-2">
                                                {isEditing ? (
                                                    <select
                                                        value={editForm.pelaksana_key}
                                                        onChange={(e) =>
                                                            setEditForm((f) => ({
                                                                ...f,
                                                                pelaksana_key: e.target.value,
                                                            }))
                                                        }
                                                        className={riltInputClass}
                                                    >
                                                        <option value="">-- Pelaksana --</option>
                                                        {pelaksanaOptions.map((p) => (
                                                            <option key={p.value} value={p.value}>
                                                                {p.group}: {p.label}
                                                            </option>
                                                        ))}
                                                    </select>
                                                ) : (
                                                    <span className="text-slate-600">
                                                        {l.pelaksana || l.pic || '-'}
                                                    </span>
                                                )}
                                            </td>
                                            <td className="p-2 text-center">
                                                {isEditing ? (
                                                    <input
                                                        type="number"
                                                        min="1"
                                                        value={editForm.jumlah}
                                                        onChange={(e) =>
                                                            setEditForm((f) => ({
                                                                ...f,
                                                                jumlah: e.target.value,
                                                            }))
                                                        }
                                                        className={`${riltInputClass} w-16 text-center`}
                                                    />
                                                ) : (
                                                    l.jumlah
                                                )}
                                            </td>
                                            <td className="p-2 text-right">
                                                {isEditing && canEditKeuangan ? (
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        value={editForm.harga}
                                                        onChange={(e) =>
                                                            setEditForm((f) => ({
                                                                ...f,
                                                                harga: e.target.value,
                                                            }))
                                                        }
                                                        className={`${riltInputClass} w-28 text-right`}
                                                    />
                                                ) : (
                                                    formatRupiah(l.tarif)
                                                )}
                                            </td>
                                            <td className="p-2 text-right">
                                                {isEditing ? (
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        max="100"
                                                        value={editForm.diskon}
                                                        onChange={(e) =>
                                                            setEditForm((f) => ({
                                                                ...f,
                                                                diskon: e.target.value,
                                                            }))
                                                        }
                                                        className={`${riltInputClass} w-16 text-right`}
                                                    />
                                                ) : (
                                                    `${l.diskon ?? 0}%`
                                                )}
                                            </td>
                                            <td className="p-2 text-right font-medium text-slate-800">
                                                {formatRupiah(l.subtotal)}
                                            </td>
                                            <td className="p-2 text-right whitespace-nowrap">
                                                {isEditing ? (
                                                    <div className="flex justify-end gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => saveEdit(l.id)}
                                                            disabled={submitting}
                                                            className={riltButtonPrimaryClass}
                                                        >
                                                            Simpan
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setEditingId(null)}
                                                            className={riltButtonSecondaryClass}
                                                        >
                                                            Batal
                                                        </button>
                                                    </div>
                                                ) : canEdit ? (
                                                    <div className="flex justify-end gap-1">
                                                        <button
                                                            type="button"
                                                            onClick={() => startEdit(l)}
                                                            className={riltButtonSecondaryClass}
                                                        >
                                                            Edit
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(l)}
                                                            className={riltButtonDangerClass}
                                                        >
                                                            Hapus
                                                        </button>
                                                    </div>
                                                ) : (
                                                    <span className="text-[11px] text-slate-400">
                                                        Terkunci
                                                    </span>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })
                            )}
                        </tbody>
                        {layanans.length > 0 && (
                            <tfoot>
                                <tr className="bg-slate-50 font-semibold">
                                    <td colSpan={6} className="p-2 text-right">
                                        Total
                                    </td>
                                    <td className="p-2 text-right text-brand-soft-text">
                                        {formatRupiah(totalLayanan)}
                                    </td>
                                    <td />
                                </tr>
                            </tfoot>
                        )}
                    </table>
                </ResponsiveTable>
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
