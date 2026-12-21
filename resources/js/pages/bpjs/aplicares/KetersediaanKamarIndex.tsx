import { Head, router, useForm } from '@inertiajs/react';
import { FormEvent, useState } from 'react';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type KelasItem = {
    kodekelas?: string;
    namakelas?: string;
};

type RuanganItem = {
    kodekelas?: string;
    namakelas?: string;
    koderuang?: string;
    namaruang?: string;
    kapasitas?: number;
    tersedia?: number;
    tersediapria?: number;
    tersediawanita?: number;
    tersediapriawanita?: number;
    lastupdate?: string;
};

type Props = {
    kelas: KelasItem[];
    ruangan: RuanganItem[];
    filters: {
        kodeppk: string;
        start: number;
        limit: number;
    };
    errorMsg: string | null;
};

export default function KetersediaanKamarIndex({ kelas, ruangan, filters, errorMsg }: Props) {
    const [kodeppk, setKodeppk] = useState(filters.kodeppk);
    const [showModal, setShowModal] = useState(false);

    const form = useForm({
        is_edit: false,
        kodeppk: filters.kodeppk,
        kodekelas: '',
        koderuang: '',
        namaruang: '',
        kapasitas: 0,
        tersedia: 0,
        tersediapria: 0,
        tersediawanita: 0,
        tersediapriawanita: 0,
    });

    const reload = (e?: FormEvent) => {
        e?.preventDefault();
        router.get(
            '/rilt/bpjs/aplicare/ketersediaankamar',
            { kodeppk, start: filters.start, limit: filters.limit },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    };

    const openCreate = () => {
        form.setData({
            is_edit: false,
            kodeppk,
            kodekelas: kelas[0]?.kodekelas ?? '',
            koderuang: '',
            namaruang: '',
            kapasitas: 0,
            tersedia: 0,
            tersediapria: 0,
            tersediawanita: 0,
            tersediapriawanita: 0,
        });
        setShowModal(true);
    };

    const openEdit = (item: RuanganItem) => {
        form.setData({
            is_edit: true,
            kodeppk,
            kodekelas: String(item.kodekelas ?? ''),
            koderuang: String(item.koderuang ?? ''),
            namaruang: String(item.namaruang ?? ''),
            kapasitas: Number(item.kapasitas ?? 0),
            tersedia: Number(item.tersedia ?? 0),
            tersediapria: Number(item.tersediapria ?? 0),
            tersediawanita: Number(item.tersediawanita ?? 0),
            tersediapriawanita: Number(item.tersediapriawanita ?? 0),
        });
        setShowModal(true);
    };

    const submitForm = (e: FormEvent) => {
        e.preventDefault();
        form.post('/rilt/bpjs/aplicare/ketersediaankamar/save', {
            preserveScroll: true,
            onSuccess: () => setShowModal(false),
        });
    };

    const hapus = (item: RuanganItem) => {
        if (!window.confirm(`Hapus ruangan ${item.koderuang} (${item.kodekelas}) dari Aplicares?`)) {
            return;
        }
        router.delete('/rilt/bpjs/aplicare/ketersediaankamar', {
            data: {
                kodeppk,
                kodekelas: item.kodekelas ?? '',
                koderuang: item.koderuang ?? '',
            },
            preserveScroll: true,
        });
    };

    const syncBed = () => {
        router.post('/rilt/bpjs/aplicare/ketersediaankamar/sync-bed', { kodeppk }, { preserveScroll: true });
    };

    return (
        <AppLayout
            title="Ketersediaan Kamar Aplicares"
            subtitle="Monitoring, tambah, edit, hapus, dan sinkronisasi tempat tidur ke BPJS Aplicares"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Aplicares BPJS' },
                { label: 'Ketersediaan Kamar' },
            ]}
        >
            <Head title="Ketersediaan Kamar Aplicares" />

            <PageCard
                title="Data Ketersediaan Kamar Aplicares"
                subtitle={`${ruangan.length} ruangan terdaftar untuk PPK ${kodeppk || '-'}`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button type="button" onClick={syncBed} className={riltButtonSecondaryClass}>
                            Sinkron Bed SIMRS
                        </button>
                        <button type="button" onClick={openCreate} className={riltButtonPrimaryClass}>
                            Tambah Ruangan
                        </button>
                    </div>
                }
            >
                {errorMsg && (
                    <div className="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                        {errorMsg}
                    </div>
                )}

                <form onSubmit={reload} className="mb-4 flex flex-wrap items-end gap-3">
                    <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Kode PPK Faskes
                        <input
                            className={`${riltInputClass} mt-1 w-48`}
                            value={kodeppk}
                            onChange={(e) => setKodeppk(e.target.value)}
                        />
                    </label>
                    <button type="submit" className={riltButtonSecondaryClass}>
                        Muat Data
                    </button>
                </form>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[780px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kelas</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Kode Ruang</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama Ruang</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Kapasitas</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Tersedia</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">P / W / PW</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {ruangan.map((item, idx) => (
                                <tr key={`${item.kodekelas}-${item.koderuang}-${idx}`} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold dark:border-slate-800">
                                        {item.kodekelas} {item.namakelas ? `(${item.namakelas})` : ''}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-mono dark:border-slate-800">
                                        {item.koderuang}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {item.namaruang}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {item.kapasitas ?? 0}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right font-bold text-teal-700 dark:border-slate-800 dark:text-teal-400">
                                        {item.tersedia ?? 0}
                                    </td>
                                    <td className="border-b border-slate-100 px-3 py-2 text-right text-slate-500 dark:border-slate-800">
                                        {item.tersediapria ?? 0} / {item.tersediawanita ?? 0} / {item.tersediapriawanita ?? 0}
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <div className="inline-flex gap-2">
                                            <button type="button" onClick={() => openEdit(item)} className={riltButtonSecondaryClass}>
                                                Edit
                                            </button>
                                            <button type="button" onClick={() => hapus(item)} className={riltButtonDangerClass}>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {ruangan.length === 0 && (
                                <tr>
                                    <td colSpan={7} className="p-8 text-center text-slate-500">
                                        Belum ada data ruangan di Aplicares.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            {showModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                    <div className="w-full max-w-lg rounded-xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div className="mb-4 flex items-center justify-between">
                            <h3 className="text-sm font-bold text-slate-800 dark:text-slate-100">
                                {form.data.is_edit ? 'Edit Ketersediaan Kamar' : 'Tambah Ruangan Aplicares'}
                            </h3>
                            <button type="button" onClick={() => setShowModal(false)} className={riltButtonSecondaryClass}>
                                Tutup
                            </button>
                        </div>

                        <form onSubmit={submitForm} className="grid gap-3 sm:grid-cols-2">
                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kelas Kamar *
                                <select
                                    className={`${riltInputClass} mt-1`}
                                    disabled={form.data.is_edit}
                                    value={form.data.kodekelas}
                                    onChange={(e) => form.setData('kodekelas', e.target.value)}
                                >
                                    {kelas.map((k) => (
                                        <option key={k.kodekelas} value={k.kodekelas}>
                                            {k.kodekelas} - {k.namakelas}
                                        </option>
                                    ))}
                                </select>
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kode Ruang *
                                <input
                                    className={`${riltInputClass} mt-1`}
                                    readOnly={form.data.is_edit}
                                    value={form.data.koderuang}
                                    onChange={(e) => form.setData('koderuang', e.target.value)}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                                Nama Ruang *
                                <input
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.namaruang}
                                    onChange={(e) => form.setData('namaruang', e.target.value)}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Kapasitas *
                                <input
                                    type="number"
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.kapasitas}
                                    onChange={(e) => form.setData('kapasitas', Number(e.target.value))}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tersedia *
                                <input
                                    type="number"
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.tersedia}
                                    onChange={(e) => form.setData('tersedia', Number(e.target.value))}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tersedia Pria
                                <input
                                    type="number"
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.tersediapria}
                                    onChange={(e) => form.setData('tersediapria', Number(e.target.value))}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tersedia Wanita
                                <input
                                    type="number"
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.tersediawanita}
                                    onChange={(e) => form.setData('tersediawanita', Number(e.target.value))}
                                />
                            </label>

                            <label className="text-xs font-semibold text-slate-700 dark:text-slate-200 sm:col-span-2">
                                Tersedia Pria &amp; Wanita
                                <input
                                    type="number"
                                    className={`${riltInputClass} mt-1`}
                                    value={form.data.tersediapriawanita}
                                    onChange={(e) => form.setData('tersediapriawanita', Number(e.target.value))}
                                />
                            </label>

                            <div className="mt-2 flex justify-end gap-2 sm:col-span-2">
                                <button type="button" onClick={() => setShowModal(false)} className={riltButtonSecondaryClass}>
                                    Batal
                                </button>
                                <button type="submit" disabled={form.processing} className={riltButtonPrimaryClass}>
                                    {form.processing ? 'Menyimpan…' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AppLayout>
    );
}
