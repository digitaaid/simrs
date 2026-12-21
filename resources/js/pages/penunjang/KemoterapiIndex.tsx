import { Head, Link, router } from '@inertiajs/react';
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

interface DetailRow {
    id?: number;
    obat_id: number;
    nama: string;
    satuan: string | null;
    jumlah: number;
    harga?: number;
    subtotal?: number;
    depo: string;
    keterangan: string | null;
}

interface ResepRow {
    id: number;
    kode: string;
    waktu: string | null;
    waktu_label: string | null;
    norm: string;
    nama: string;
    kunjungan_id: number | null;
    kodekunjungan: string | null;
    unit_nama: string | null;
    diagnosa: string | null;
    diagnosa_icd10: string | null;
    regimen: string | null;
    siklus_ke: string | null;
    berat_badan: string | null;
    tinggi_badan: string | null;
    bsa: string | null;
    premedikasi: string | null;
    protokol_obat: string | null;
    instruksi_pemberian: string | null;
    catatan: string | null;
    dpjp: string | null;
    status: string;
    status_label: string;
    stok_dipotong_at: string | null;
    satusehat_synced_at: string | null;
    apoteker: string | null;
    pic: string | null;
    details: DetailRow[];
}

interface ObatMaster {
    id: number;
    nama: string;
    satuan: string | null;
    stok_aktual: number | null;
    jenisobat?: string | null;
}

interface Props {
    reseps: {
        data: ResepRow[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: {
        search: string;
        tanggal_mulai: string;
        tanggal_selesai: string;
        status: string;
    };
    statusLabels: Record<string, string>;
    dokters: string[];
    obatKemoterapi: ObatMaster[];
    penunjangKemoterapi: ObatMaster[];
    bmhpKemoterapi: ObatMaster[];
}

const STATUS_BADGE_CLASSES: Record<string, string> = {
    '1': 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-950/60 dark:text-amber-300',
    '2': 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-950/60 dark:text-sky-300',
    '3': 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/60 dark:text-emerald-300',
    '99': 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-950/60 dark:text-rose-300',
};

const nowInputValue = () => {
    const d = new Date();
    const pad = (n: number) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
};

const calcBsa = (bbRaw: string, tbRaw: string): string => {
    const bb = parseFloat(bbRaw.replace(',', '.'));
    const tb = parseFloat(tbRaw.replace(',', '.'));
    if (!Number.isFinite(bb) || !Number.isFinite(tb) || bb <= 0 || tb <= 0) return '';
    return Math.sqrt((tb * bb) / 3600).toFixed(2);
};

const emptyForm = () => ({
    id: null as number | null,
    kode: '',
    waktu: nowInputValue(),
    kunjungan_id: null as number | null,
    kodekunjungan: '',
    norm: '',
    nama: '',
    diagnosa: '',
    diagnosa_icd10: '',
    regimen: '',
    siklus_ke: '',
    berat_badan: '',
    tinggi_badan: '',
    bsa: '',
    dpjp: '',
    status: '1',
    premedikasi: '',
    protokol_obat: '',
    instruksi_pemberian: '',
    catatan: '',
    stok_dipotong_at: null as string | null,
});

export default function KemoterapiIndex({
    reseps,
    filters,
    statusLabels,
    dokters,
    obatKemoterapi,
    penunjangKemoterapi,
    bmhpKemoterapi,
}: Props) {
    const [search, setSearch] = useState(filters.search);
    const [tanggalMulai, setTanggalMulai] = useState(filters.tanggal_mulai);
    const [tanggalSelesai, setTanggalSelesai] = useState(filters.tanggal_selesai);
    const [status, setStatus] = useState(filters.status);

    const [showForm, setShowForm] = useState(false);
    const [form, setForm] = useState(emptyForm);
    const [jumlahObat, setJumlahObat] = useState<Record<number, number>>({});
    const [obatItems, setObatItems] = useState<DetailRow[]>([]);
    const [formErrors, setFormErrors] = useState<Record<string, string>>({});

    const [kunjunganQuery, setKunjunganQuery] = useState('');
    const [kunjunganList, setKunjunganList] = useState<
        { id: number; kode: string; norm: string; nama: string; unit_nama: string | null; dokter_nama: string | null }[]
    >([]);
    const [pasienQuery, setPasienQuery] = useState('');
    const [pasienList, setPasienList] = useState<{ id: number; norm: string; nama: string; nik: string | null }[]>([]);
    const [icdQuery, setIcdQuery] = useState('');
    const [icdList, setIcdList] = useState<{ kode: string; nama: string }[]>([]);
    const [obatQuery, setObatQuery] = useState('');
    const [obatSearchList, setObatSearchList] = useState<ObatMaster[]>([]);

    const [deleteRow, setDeleteRow] = useState<ResepRow | null>(null);
    const [busy, setBusy] = useState(false);
    const firstRender = useRef(true);

    const quickObatIds = new Set([
        ...obatKemoterapi.map((o) => o.id),
        ...penunjangKemoterapi.map((o) => o.id),
        ...bmhpKemoterapi.map((o) => o.id),
    ]);

    const visit = (params: Partial<Props['filters']>) => {
        const next = { ...filters, ...params };
        router.get(
            '/rilt/kemoterapi',
            {
                search: next.search || undefined,
                tanggal_mulai: next.tanggal_mulai || undefined,
                tanggal_selesai: next.tanggal_selesai || undefined,
                status: next.status || undefined,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    useEffect(() => {
        if (firstRender.current) {
            firstRender.current = false;
            return;
        }
        const t = setTimeout(
            () =>
                visit({
                    search,
                    tanggal_mulai: tanggalMulai,
                    tanggal_selesai: tanggalSelesai,
                    status,
                }),
            300,
        );
        return () => clearTimeout(t);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [search, tanggalMulai, tanggalSelesai, status]);

    const openCreate = () => {
        setForm(emptyForm());
        setJumlahObat({});
        setObatItems([]);
        setFormErrors({});
        setKunjunganList([]);
        setPasienList([]);
        setIcdList([]);
        setObatSearchList([]);
        setShowForm(true);
    };

    const openEdit = (row: ResepRow) => {
        setForm({
            id: row.id,
            kode: row.kode,
            waktu: row.waktu || nowInputValue(),
            kunjungan_id: row.kunjungan_id,
            kodekunjungan: row.kodekunjungan || '',
            norm: row.norm || '',
            nama: row.nama || '',
            diagnosa: row.diagnosa || '',
            diagnosa_icd10: row.diagnosa_icd10 || '',
            regimen: row.regimen || '',
            siklus_ke: row.siklus_ke || '',
            berat_badan: row.berat_badan || '',
            tinggi_badan: row.tinggi_badan || '',
            bsa: row.bsa || '',
            dpjp: row.dpjp || '',
            status: row.status || '1',
            premedikasi: row.premedikasi || '',
            protokol_obat: row.protokol_obat || '',
            instruksi_pemberian: row.instruksi_pemberian || '',
            catatan: row.catatan || '',
            stok_dipotong_at: row.stok_dipotong_at,
        });

        const quickQty: Record<number, number> = {};
        const extra: DetailRow[] = [];
        row.details.forEach((d) => {
            if (quickObatIds.has(d.obat_id)) {
                quickQty[d.obat_id] = d.jumlah;
            } else {
                extra.push({ ...d });
            }
        });
        setJumlahObat(quickQty);
        setObatItems(extra);
        setFormErrors({});
        setShowForm(true);
    };

    const searchKunjungan = async () => {
        const res = await fetch(`/rilt/kemoterapi/api/kunjungan?q=${encodeURIComponent(kunjunganQuery)}`);
        const json = await res.json();
        setKunjunganList(json.items || []);
    };

    const searchPasien = async () => {
        if (!pasienQuery.trim()) return;
        const res = await fetch(`/rilt/kemoterapi/api/pasien?q=${encodeURIComponent(pasienQuery.trim())}`);
        const json = await res.json();
        setPasienList(json.items || []);
    };

    const searchIcd10 = async () => {
        if (icdQuery.trim().length < 2) {
            showRiltToast('warning', 'Masukkan minimal 2 karakter diagnosa ICD-10.');
            return;
        }
        const res = await fetch(`/rilt/kemoterapi/api/icd10?q=${encodeURIComponent(icdQuery.trim())}`);
        const json = await res.json();
        setIcdList(json.items || []);
    };

    const searchObatExtra = async () => {
        const res = await fetch(`/rilt/kemoterapi/api/obat?q=${encodeURIComponent(obatQuery.trim())}`);
        const json = await res.json();
        setObatSearchList(json.items || []);
    };

    const addExtraObat = (o: ObatMaster) => {
        if (obatItems.some((item) => item.obat_id === o.id) || jumlahObat[o.id]) {
            showRiltToast('warning', `Obat ${o.nama} sudah ada dalam daftar.`);
            return;
        }
        setObatItems((prev) => [
            ...prev,
            {
                obat_id: o.id,
                nama: o.nama,
                satuan: o.satuan,
                jumlah: 1,
                depo: 'FARMASI UTAMA',
                keterangan: o.jenisobat || '',
            },
        ]);
        setObatSearchList([]);
        setObatQuery('');
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setBusy(true);
        setFormErrors({});

        const url = form.id ? `/rilt/kemoterapi/${form.id}` : '/rilt/kemoterapi';
        router.post(
            url,
            {
                ...form,
                jumlah_obat: jumlahObat,
                obat_items: obatItems,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setShowForm(false);
                    showRiltToast('success', 'Resep kemoterapi berhasil disimpan.');
                },
                onError: (errors) => {
                    setFormErrors(errors as Record<string, string>);
                    const first = Object.values(errors)[0];
                    if (first) showRiltToast('error', String(first));
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    const handleStatusChange = (row: ResepRow, nextStatus: string) => {
        router.patch(
            `/rilt/kemoterapi/${row.id}/status`,
            { status: nextStatus },
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Status resep ${row.kode} diperbarui.`),
            },
        );
    };

    const handleSerahkanObat = (row: ResepRow) => {
        if (!confirm(`Serahkan obat & potong stok farmasi untuk resep ${row.kode}?`)) return;
        router.post(
            `/rilt/kemoterapi/${row.id}/serahkan-obat`,
            {},
            {
                preserveScroll: true,
                onSuccess: () => showRiltToast('success', `Obat resep ${row.kode} berhasil diserahkan.`),
            },
        );
    };

    const handleSyncSatusehat = (row: ResepRow) => {
        router.post(
            `/rilt/kemoterapi/${row.id}/sync-satusehat`,
            {},
            {
                preserveScroll: true,
            },
        );
    };

    const handleDelete = () => {
        if (!deleteRow) return;
        setBusy(true);
        router.delete(`/rilt/kemoterapi/${deleteRow.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setDeleteRow(null);
                showRiltToast('success', 'Resep kemoterapi berhasil dihapus.');
            },
            onFinish: () => setBusy(false),
        });
    };

    const renderQuickObatSection = (title: string, list: ObatMaster[]) => (
        <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-800">
            <div className="mb-2 text-xs font-semibold text-slate-800 dark:text-slate-100">{title}</div>
            {list.length === 0 ? (
                <div className="text-[11px] text-slate-400">Tidak ada master obat untuk kategori ini.</div>
            ) : (
                <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    {list.map((o) => (
                        <div
                            key={o.id}
                            className="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-slate-50/70 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800/50"
                        >
                            <div className="min-w-0">
                                <div className="truncate font-medium text-slate-800 dark:text-slate-200">{o.nama}</div>
                                <div className="text-[10px] text-slate-500">
                                    Stok: {o.stok_aktual ?? 0} {o.satuan || ''}
                                </div>
                            </div>
                            <input
                                type="number"
                                min={0}
                                value={jumlahObat[o.id] ?? ''}
                                onChange={(e) => {
                                    const val = parseInt(e.target.value, 10);
                                    setJumlahObat((prev) => ({
                                        ...prev,
                                        [o.id]: Number.isFinite(val) && val > 0 ? val : 0,
                                    }));
                                }}
                                placeholder="0"
                                className="w-16 rounded border border-slate-300 bg-white px-2 py-1 text-right text-xs dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                            />
                        </div>
                    ))}
                </div>
            )}
        </div>
    );

    return (
        <AppLayout
            title="Pelayanan Kemoterapi"
            subtitle="Pengelolaan resep kemoterapi, perhitungan BSA, penyerahan obat & billing"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Penunjang' },
                { label: 'Kemoterapi' },
            ]}
        >
            <Head title="Pelayanan Kemoterapi" />

            <PageCard
                title={`Resep Kemoterapi (${reseps.total})`}
                actions={
                    <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                        + Buat Resep Kemoterapi
                    </button>
                }
            >
                <div className="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                    <div className="sm:col-span-4">
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari Kode, No RM, Nama, Regimen, DPJP..."
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-2">
                        <input
                            type="date"
                            value={tanggalMulai}
                            onChange={(e) => setTanggalMulai(e.target.value)}
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-2">
                        <input
                            type="date"
                            value={tanggalSelesai}
                            onChange={(e) => setTanggalSelesai(e.target.value)}
                            className={riltInputClass}
                        />
                    </div>
                    <div className="sm:col-span-2">
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">Semua Status</option>
                            {Object.entries(statusLabels).map(([k, v]) => (
                                <option key={k} value={k}>
                                    {v}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="sm:col-span-2">
                        <button
                            type="button"
                            onClick={() => {
                                setSearch('');
                                setStatus('');
                                visit({ search: '', status: '' });
                            }}
                            className={`${riltButtonSecondaryClass} w-full`}
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <ResponsiveTable>
                    <table className="min-w-full divide-y divide-slate-200 text-xs dark:divide-slate-800">
                        <thead className="bg-slate-50 text-left font-semibold text-slate-600 dark:bg-slate-800/60 dark:text-slate-300">
                            <tr>
                                <th className="px-3 py-2.5">Kode / Waktu</th>
                                <th className="px-3 py-2.5">Pasien</th>
                                <th className="px-3 py-2.5">Regimen / Diagnosa</th>
                                <th className="px-3 py-2.5">BSA / DPJP</th>
                                <th className="px-3 py-2.5">Obat &amp; Status</th>
                                <th className="px-3 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200 dark:divide-slate-800">
                            {reseps.data.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="px-3 py-8 text-center text-slate-500">
                                        Belum ada data resep kemoterapi.
                                    </td>
                                </tr>
                            ) : (
                                reseps.data.map((row) => (
                                    <tr key={row.id} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                        <td className="whitespace-nowrap px-3 py-2.5">
                                            <div className="font-semibold text-teal-700 dark:text-teal-400">
                                                {row.kode}
                                            </div>
                                            <div className="text-[11px] text-slate-500">{row.waktu_label || '-'}</div>
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="font-semibold text-slate-900 dark:text-white">
                                                {row.nama}
                                            </div>
                                            <div className="text-[11px] text-slate-500">
                                                RM: {row.norm}
                                                {row.kodekunjungan ? ` • ${row.kodekunjungan}` : ''}
                                            </div>
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="font-medium text-slate-800 dark:text-slate-200">
                                                {row.regimen || '-'} {row.siklus_ke ? `(Siklus ${row.siklus_ke})` : ''}
                                            </div>
                                            <div className="text-[11px] text-slate-500">
                                                {row.diagnosa_icd10 ? `[${row.diagnosa_icd10}] ` : ''}
                                                {row.diagnosa || '-'}
                                            </div>
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5">
                                            <div className="text-slate-800 dark:text-slate-200">
                                                BSA: <strong>{row.bsa || '-'}</strong> m²
                                            </div>
                                            <div className="text-[11px] text-slate-500">{row.dpjp || '-'}</div>
                                        </td>
                                        <td className="px-3 py-2.5">
                                            <div className="flex flex-wrap items-center gap-1.5">
                                                <span
                                                    className={`inline-flex rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset ${
                                                        STATUS_BADGE_CLASSES[row.status] ??
                                                        'bg-slate-100 text-slate-700 ring-slate-300'
                                                    }`}
                                                >
                                                    {row.status_label}
                                                </span>
                                                <span className="text-[11px] text-slate-500">
                                                    ({row.details.length} item)
                                                </span>
                                            </div>
                                            <div className="mt-1 flex flex-wrap gap-1.5 text-[10px]">
                                                {row.stok_dipotong_at && (
                                                    <span className="rounded bg-emerald-100 px-1.5 py-0.5 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                        Stok Terpotong
                                                    </span>
                                                )}
                                                {row.satusehat_synced_at && (
                                                    <span className="rounded bg-sky-100 px-1.5 py-0.5 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                                                        SatuSehat OK
                                                    </span>
                                                )}
                                            </div>
                                        </td>
                                        <td className="whitespace-nowrap px-3 py-2.5 text-right">
                                            <div className="inline-flex flex-wrap items-center justify-end gap-1">
                                                <select
                                                    value={row.status}
                                                    onChange={(e) => handleStatusChange(row, e.target.value)}
                                                    className="rounded border border-slate-300 bg-white px-1.5 py-1 text-[11px] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                                                >
                                                    {Object.entries(statusLabels).map(([k, v]) => (
                                                        <option key={k} value={k}>
                                                            {v}
                                                        </option>
                                                    ))}
                                                </select>
                                                {!row.stok_dipotong_at && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleSerahkanObat(row)}
                                                        className="cursor-pointer rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300"
                                                    >
                                                        Serahkan
                                                    </button>
                                                )}
                                                <button
                                                    type="button"
                                                    onClick={() => handleSyncSatusehat(row)}
                                                    className="cursor-pointer rounded-md bg-sky-50 px-2 py-1 text-[11px] font-medium text-sky-700 hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300"
                                                >
                                                    SatuSehat
                                                </button>
                                                <a
                                                    href={`/kemoterapi/print/${row.kode}`}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="rounded-md border border-slate-300 px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200"
                                                >
                                                    Print
                                                </a>
                                                <button
                                                    type="button"
                                                    onClick={() => openEdit(row)}
                                                    className="cursor-pointer rounded-md border border-slate-300 px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200"
                                                >
                                                    Edit
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => setDeleteRow(row)}
                                                    className="cursor-pointer rounded-md border border-rose-200 bg-rose-50 px-2 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </ResponsiveTable>

                {reseps.links.length > 3 && (
                    <div className="mt-4 flex flex-wrap items-center justify-end gap-1">
                        {reseps.links.map((link, idx) =>
                            link.url ? (
                                <Link
                                    key={idx}
                                    href={link.url}
                                    preserveScroll
                                    preserveState
                                    className={`rounded-md px-2.5 py-1 text-xs ${
                                        link.active
                                            ? 'bg-teal-600 font-semibold text-white'
                                            : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'
                                    }`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ) : (
                                <span
                                    key={idx}
                                    className="rounded-md px-2.5 py-1 text-xs text-slate-400"
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ),
                        )}
                    </div>
                )}
            </PageCard>

            {/* Modal Form Kemoterapi */}
            <Modal
                open={showForm}
                onClose={() => setShowForm(false)}
                title={form.id ? `Edit Resep Kemoterapi (${form.kode})` : 'Buat Resep Kemoterapi'}
                size="xl"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setShowForm(false)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button type="submit" form="kemoterapi-form" disabled={busy} className={riltButtonPrimaryClass}>
                            {busy ? 'Menyimpan...' : 'Simpan Resep'}
                        </button>
                    </div>
                }
            >
                <form id="kemoterapi-form" onSubmit={handleSubmit} className="space-y-4">
                    {/* Pencarian Kunjungan & Pasien */}
                    <div className="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-800 dark:bg-slate-800/40 sm:grid-cols-2">
                        <FormField label="Cari Kunjungan (Opsional)">
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    value={kunjunganQuery}
                                    onChange={(e) => setKunjunganQuery(e.target.value)}
                                    placeholder="Kode kunjungan / RM / Nama"
                                    className={riltInputClass}
                                />
                                <button type="button" onClick={searchKunjungan} className={riltButtonSecondaryClass}>
                                    Cari
                                </button>
                            </div>
                            {kunjunganList.length > 0 && (
                                <div className="mt-1.5 max-h-32 space-y-1 overflow-y-auto rounded border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-900">
                                    {kunjunganList.map((k) => (
                                        <button
                                            key={k.id}
                                            type="button"
                                            onClick={() => {
                                                setForm((prev) => ({
                                                    ...prev,
                                                    kunjungan_id: k.id,
                                                    kodekunjungan: k.kode,
                                                    norm: k.norm,
                                                    nama: k.nama,
                                                    dpjp: prev.dpjp || k.dokter_nama || '',
                                                }));
                                                setKunjunganList([]);
                                            }}
                                            className="block w-full cursor-pointer rounded px-2 py-1 text-left text-[11px] hover:bg-teal-50 dark:hover:bg-slate-800"
                                        >
                                            {k.kode} — {k.nama} ({k.norm}) • {k.unit_nama}
                                        </button>
                                    ))}
                                </div>
                            )}
                        </FormField>

                        <FormField label="Cari Pasien via No RM / Nama">
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    value={pasienQuery}
                                    onChange={(e) => setPasienQuery(e.target.value)}
                                    placeholder="No RM / Nama / NIK"
                                    className={riltInputClass}
                                />
                                <button type="button" onClick={searchPasien} className={riltButtonSecondaryClass}>
                                    Cari
                                </button>
                            </div>
                            {pasienList.length > 0 && (
                                <div className="mt-1.5 max-h-32 space-y-1 overflow-y-auto rounded border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-900">
                                    {pasienList.map((p) => (
                                        <button
                                            key={p.id}
                                            type="button"
                                            onClick={() => {
                                                setForm((prev) => ({ ...prev, norm: p.norm, nama: p.nama }));
                                                setPasienList([]);
                                            }}
                                            className="block w-full cursor-pointer rounded px-2 py-1 text-left text-[11px] hover:bg-teal-50 dark:hover:bg-slate-800"
                                        >
                                            {p.norm} — {p.nama}
                                        </button>
                                    ))}
                                </div>
                            )}
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-4">
                        <FormField label="Waktu Resep" required error={formErrors.waktu}>
                            <input
                                type="datetime-local"
                                value={form.waktu}
                                onChange={(e) => setForm({ ...form, waktu: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="No RM" required error={formErrors.norm}>
                            <input
                                type="text"
                                value={form.norm}
                                onChange={(e) => setForm({ ...form, norm: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Nama Pasien" required error={formErrors.nama}>
                            <input
                                type="text"
                                value={form.nama}
                                onChange={(e) => setForm({ ...form, nama: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Status" required error={formErrors.status}>
                            <select
                                value={form.status}
                                onChange={(e) => setForm({ ...form, status: e.target.value })}
                                className={riltInputClass}
                            >
                                {Object.entries(statusLabels).map(([k, v]) => (
                                    <option key={k} value={k}>
                                        {v}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-4">
                        <FormField label="Regimen" error={formErrors.regimen}>
                            <input
                                type="text"
                                value={form.regimen}
                                onChange={(e) => setForm({ ...form, regimen: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Siklus Ke" error={formErrors.siklus_ke}>
                            <input
                                type="text"
                                value={form.siklus_ke}
                                onChange={(e) => setForm({ ...form, siklus_ke: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="DPJP" error={formErrors.dpjp}>
                            <select
                                value={form.dpjp}
                                onChange={(e) => setForm({ ...form, dpjp: e.target.value })}
                                className={riltInputClass}
                            >
                                <option value="">-- Pilih DPJP --</option>
                                {dokters.map((d) => (
                                    <option key={d} value={d}>
                                        {d}
                                    </option>
                                ))}
                            </select>
                        </FormField>
                        <FormField label="Kode Kunjungan">
                            <input
                                type="text"
                                value={form.kodekunjungan}
                                onChange={(e) => setForm({ ...form, kodekunjungan: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <FormField label="Berat Badan (kg)">
                            <input
                                type="text"
                                value={form.berat_badan}
                                onChange={(e) => {
                                    const bb = e.target.value;
                                    const bsa = calcBsa(bb, form.tinggi_badan);
                                    setForm((prev) => ({
                                        ...prev,
                                        berat_badan: bb,
                                        bsa: bsa || prev.bsa,
                                    }));
                                }}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Tinggi Badan (cm)">
                            <input
                                type="text"
                                value={form.tinggi_badan}
                                onChange={(e) => {
                                    const tb = e.target.value;
                                    const bsa = calcBsa(form.berat_badan, tb);
                                    setForm((prev) => ({
                                        ...prev,
                                        tinggi_badan: tb,
                                        bsa: bsa || prev.bsa,
                                    }));
                                }}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="BSA (m²)">
                            <input
                                type="text"
                                value={form.bsa}
                                onChange={(e) => setForm({ ...form, bsa: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Diagnosa ICD-10">
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    value={icdQuery}
                                    onChange={(e) => setIcdQuery(e.target.value)}
                                    placeholder="Cari ICD-10 BPJS..."
                                    className={riltInputClass}
                                />
                                <button type="button" onClick={searchIcd10} className={riltButtonSecondaryClass}>
                                    Cari
                                </button>
                            </div>
                            {icdList.length > 0 && (
                                <div className="mt-1.5 max-h-32 space-y-1 overflow-y-auto rounded border border-slate-200 bg-white p-1 dark:border-slate-700 dark:bg-slate-900">
                                    {icdList.map((d) => (
                                        <button
                                            key={d.kode}
                                            type="button"
                                            onClick={() => {
                                                setForm((prev) => ({
                                                    ...prev,
                                                    diagnosa_icd10: d.kode,
                                                    diagnosa: d.nama,
                                                }));
                                                setIcdList([]);
                                            }}
                                            className="block w-full cursor-pointer rounded px-2 py-1 text-left text-[11px] hover:bg-teal-50 dark:hover:bg-slate-800"
                                        >
                                            <strong>{d.kode}</strong> — {d.nama}
                                        </button>
                                    ))}
                                </div>
                            )}
                            <input
                                type="text"
                                value={form.diagnosa_icd10}
                                onChange={(e) => setForm({ ...form, diagnosa_icd10: e.target.value })}
                                placeholder="Kode ICD-10"
                                className={`${riltInputClass} mt-1.5`}
                            />
                        </FormField>
                        <FormField label="Nama Diagnosa">
                            <textarea
                                rows={3}
                                value={form.diagnosa}
                                onChange={(e) => setForm({ ...form, diagnosa: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <FormField label="Premedikasi">
                            <textarea
                                rows={2}
                                value={form.premedikasi}
                                onChange={(e) => setForm({ ...form, premedikasi: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Protokol Obat">
                            <textarea
                                rows={2}
                                value={form.protokol_obat}
                                onChange={(e) => setForm({ ...form, protokol_obat: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Instruksi Pemberian">
                            <textarea
                                rows={2}
                                value={form.instruksi_pemberian}
                                onChange={(e) => setForm({ ...form, instruksi_pemberian: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                        <FormField label="Catatan">
                            <textarea
                                rows={2}
                                value={form.catatan}
                                onChange={(e) => setForm({ ...form, catatan: e.target.value })}
                                className={riltInputClass}
                            />
                        </FormField>
                    </div>

                    {/* Daftar Obat Cepat */}
                    {renderQuickObatSection('Obat Kemoterapi', obatKemoterapi)}
                    {renderQuickObatSection('Penunjang Kemoterapi', penunjangKemoterapi)}
                    {renderQuickObatSection('BMHP Kemoterapi', bmhpKemoterapi)}

                    {/* Obat Tambahan */}
                    <div className="rounded-lg border border-slate-200 p-3 dark:border-slate-800">
                        <div className="mb-2 text-xs font-semibold text-slate-800 dark:text-slate-100">
                            Obat / BMHP Tambahan
                        </div>
                        <div className="flex gap-2">
                            <input
                                type="text"
                                value={obatQuery}
                                onChange={(e) => setObatQuery(e.target.value)}
                                placeholder="Cari nama obat di master farmasi..."
                                className={riltInputClass}
                            />
                            <button type="button" onClick={searchObatExtra} className={riltButtonSecondaryClass}>
                                Cari Obat
                            </button>
                        </div>
                        {obatSearchList.length > 0 && (
                            <div className="mt-2 max-h-36 space-y-1 overflow-y-auto rounded border border-slate-200 bg-slate-50 p-1.5 dark:border-slate-700 dark:bg-slate-800/60">
                                {obatSearchList.map((o) => (
                                    <button
                                        key={o.id}
                                        type="button"
                                        onClick={() => addExtraObat(o)}
                                        className="flex w-full cursor-pointer items-center justify-between rounded px-2.5 py-1 text-left text-xs hover:bg-teal-50 dark:hover:bg-slate-700"
                                    >
                                        <span>{o.nama}</span>
                                        <span className="text-[11px] text-slate-500">
                                            Stok: {o.stok_aktual ?? 0} {o.satuan || ''}
                                        </span>
                                    </button>
                                ))}
                            </div>
                        )}

                        {obatItems.length > 0 && (
                            <div className="mt-3 space-y-2">
                                {obatItems.map((item, idx) => (
                                    <div
                                        key={item.obat_id}
                                        className="grid grid-cols-1 gap-2 rounded-md border border-slate-200 p-2 text-xs dark:border-slate-700 sm:grid-cols-12"
                                    >
                                        <div className="font-medium text-slate-800 dark:text-slate-100 sm:col-span-5">
                                            {item.nama} ({item.satuan || '-'})
                                        </div>
                                        <div className="sm:col-span-2">
                                            <input
                                                type="number"
                                                min={1}
                                                value={item.jumlah}
                                                onChange={(e) => {
                                                    const val = parseInt(e.target.value, 10) || 1;
                                                    setObatItems((prev) =>
                                                        prev.map((row, i) => (i === idx ? { ...row, jumlah: val } : row)),
                                                    );
                                                }}
                                                className={riltInputClass}
                                            />
                                        </div>
                                        <div className="sm:col-span-4">
                                            <input
                                                type="text"
                                                value={item.keterangan || ''}
                                                onChange={(e) => {
                                                    const val = e.target.value;
                                                    setObatItems((prev) =>
                                                        prev.map((row, i) =>
                                                            i === idx ? { ...row, keterangan: val } : row,
                                                        ),
                                                    );
                                                }}
                                                placeholder="Keterangan"
                                                className={riltInputClass}
                                            />
                                        </div>
                                        <div className="flex items-center justify-end sm:col-span-1">
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setObatItems((prev) => prev.filter((_, i) => i !== idx))
                                                }
                                                className="cursor-pointer text-rose-600 hover:underline"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </form>
            </Modal>

            {/* Modal Hapus */}
            <Modal
                open={!!deleteRow}
                onClose={() => setDeleteRow(null)}
                title="Hapus Resep Kemoterapi"
                size="sm"
                footer={
                    <div className="flex justify-end gap-2">
                        <button type="button" onClick={() => setDeleteRow(null)} className={riltButtonSecondaryClass}>
                            Batal
                        </button>
                        <button
                            type="button"
                            disabled={busy}
                            onClick={handleDelete}
                            className="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs font-medium text-white hover:bg-rose-500 disabled:opacity-60"
                        >
                            {busy ? 'Menghapus...' : 'Ya, Hapus'}
                        </button>
                    </div>
                }
            >
                <p className="text-xs text-slate-600 dark:text-slate-300">
                    Yakin ingin menghapus resep kemoterapi <strong>{deleteRow?.kode}</strong> atas nama{' '}
                    <strong>{deleteRow?.nama}</strong>?
                    {deleteRow?.stok_dipotong_at &&
                        ' Stok farmasi yang sudah terpotong dan billing terkait akan dikembalikan.'}
                </p>
            </Modal>
        </AppLayout>
    );
}
