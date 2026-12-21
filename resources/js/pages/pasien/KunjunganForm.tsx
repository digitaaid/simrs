import { Head, Link, useForm } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface OptionItem {
    kode: string;
    nama: string;
}

interface PasienSearchItem {
    id: number;
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string;
    tgl_lahir: string;
    gender: string;
    kelas: string;
    penjamin: string;
    next_counter: number;
}

interface KunjunganData {
    id: number;
    kode: string;
    counter: number;
    tgl_masuk: string;
    tgl_pulang: string;
    jaminan: string;
    nomorkartu: string;
    norm: string;
    nama: string;
    tgl_lahir: string;
    gender: string;
    kelas: string;
    penjamin: string;
    unit: string;
    dokter: string;
    jeniskunjungan: string;
    cara_masuk: string;
    nomorreferensi: string;
    sep: string;
    diagnosa_awal: string;
    diagnosa1: string;
    diagnosa2: string;
    status: string;
    status_pulang: string;
    alasan_pulang: string;
    keterangan: string;
    catatan: string;
}

interface Props {
    kunjungan: KunjunganData | null;
    units: OptionItem[];
    dokters: OptionItem[];
    jaminans: OptionItem[];
    defaultTglMasuk: string;
}

export default function KunjunganForm({
    kunjungan,
    units,
    dokters,
    jaminans,
    defaultTglMasuk,
}: Props) {
    const isEdit = kunjungan !== null;
    const [searchResults, setSearchResults] = useState<PasienSearchItem[]>([]);
    const [searching, setSearching] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        id: kunjungan?.id ?? null,
        kode: kunjungan?.kode ?? '',
        counter: kunjungan?.counter ?? 1,
        tgl_masuk: kunjungan?.tgl_masuk ?? defaultTglMasuk,
        tgl_pulang: kunjungan?.tgl_pulang ?? '',
        jaminan: kunjungan?.jaminan ?? jaminans[0]?.kode ?? '00001',
        nomorkartu: kunjungan?.nomorkartu ?? '-',
        norm: kunjungan?.norm ?? '',
        nama: kunjungan?.nama ?? '',
        tgl_lahir: kunjungan?.tgl_lahir ?? '',
        gender: kunjungan?.gender ?? 'L',
        kelas: kunjungan?.kelas ?? '3',
        penjamin: kunjungan?.penjamin ?? '-',
        unit: kunjungan?.unit ?? units[0]?.kode ?? '',
        dokter: kunjungan?.dokter ?? dokters[0]?.kode ?? '',
        jeniskunjungan: kunjungan?.jeniskunjungan ?? '2',
        cara_masuk: kunjungan?.cara_masuk ?? 'gp',
        nomorreferensi: kunjungan?.nomorreferensi ?? '',
        sep: kunjungan?.sep ?? '',
        diagnosa_awal: kunjungan?.diagnosa_awal ?? '',
        diagnosa1: kunjungan?.diagnosa1 ?? '',
        diagnosa2: kunjungan?.diagnosa2 ?? '',
        status: kunjungan?.status ?? '1',
        status_pulang: kunjungan?.status_pulang ?? '',
        alasan_pulang: kunjungan?.alasan_pulang ?? '',
        keterangan: kunjungan?.keterangan ?? '',
        catatan: kunjungan?.catatan ?? '',
    });

    const handleCariPasien = async () => {
        if (!data.norm.trim()) {
            showRiltToast('Masukkan No RM, NIK, atau Nama pasien.', 'error');
            return;
        }
        setSearching(true);
        try {
            const res = await fetch(
                `/rilt/kunjungan-pasien/cari-pasien?q=${encodeURIComponent(data.norm.trim())}`,
            );
            const items: PasienSearchItem[] = res.ok ? await res.json() : [];
            if (items.length === 1) {
                pilihPasien(items[0]);
            } else if (items.length > 1) {
                setSearchResults(items);
            } else {
                setSearchResults([]);
                showRiltToast('Pasien tidak ditemukan.', 'error');
            }
        } finally {
            setSearching(false);
        }
    };

    const pilihPasien = (p: PasienSearchItem) => {
        setData((prev) => ({
            ...prev,
            norm: p.norm,
            nama: p.nama,
            nomorkartu: p.nomorkartu,
            tgl_lahir: p.tgl_lahir,
            gender: p.gender,
            kelas: p.kelas,
            penjamin: p.penjamin,
            counter: isEdit ? prev.counter : p.next_counter,
        }));
        setSearchResults([]);
        showRiltToast(`Pasien ${p.nama} (${p.norm}) dimuat.`, 'success');
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/rilt/kunjungan-pasien', {
            onSuccess: () => showRiltToast('Data kunjungan berhasil disimpan.', 'success'),
        });
    };

    const title = isEdit ? `Edit Kunjungan: ${kunjungan.kode}` : 'Tambah Kunjungan Pasien';

    return (
        <AppLayout
            title={title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: 'Kunjungan', href: '/rilt/kunjungan-pasien' },
                { label: isEdit ? 'Edit' : 'Tambah' },
            ]}
        >
            <Head title={title} />
            <PageCard
                title={title}
                actions={
                    <Link href="/rilt/kunjungan-pasien" className={riltButtonSecondaryClass}>
                        Kembali
                    </Link>
                }
            >
                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <FormField label="No RM *" error={errors.norm}>
                            <div className="flex gap-1.5">
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.norm}
                                    onChange={(e) => setData('norm', e.target.value)}
                                    required
                                />
                                <button
                                    type="button"
                                    disabled={searching}
                                    onClick={handleCariPasien}
                                    className={`${riltButtonSecondaryClass} shrink-0`}
                                >
                                    {searching ? '...' : 'Cari'}
                                </button>
                            </div>
                        </FormField>

                        <FormField label="Nama Pasien *" error={errors.nama}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.nama}
                                onChange={(e) => setData('nama', e.target.value)}
                                required
                            />
                        </FormField>

                        <FormField label="Counter Kunjungan *" error={errors.counter}>
                            <input
                                type="number"
                                min={1}
                                className={riltInputClass}
                                value={data.counter}
                                onChange={(e) => setData('counter', Number(e.target.value))}
                                required
                            />
                        </FormField>
                    </div>

                    {searchResults.length > 0 && (
                        <div className="rounded border bg-slate-50 p-3 dark:bg-slate-800">
                            <div className="mb-2 text-xs font-semibold">Pilih Pasien:</div>
                            <div className="flex flex-wrap gap-2">
                                {searchResults.map((p) => (
                                    <button
                                        key={p.id}
                                        type="button"
                                        onClick={() => pilihPasien(p)}
                                        className="rounded border bg-white px-2.5 py-1 text-xs hover:bg-blue-50 dark:bg-slate-900"
                                    >
                                        {p.norm} — {p.nama}
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <FormField label="Tanggal Masuk *" error={errors.tgl_masuk}>
                            <input
                                type="datetime-local"
                                className={riltInputClass}
                                value={data.tgl_masuk}
                                onChange={(e) => setData('tgl_masuk', e.target.value)}
                                required
                            />
                        </FormField>

                        <FormField label="Tanggal Pulang" error={errors.tgl_pulang}>
                            <input
                                type="datetime-local"
                                className={riltInputClass}
                                value={data.tgl_pulang}
                                onChange={(e) => setData('tgl_pulang', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Tanggal Lahir *" error={errors.tgl_lahir}>
                            <input
                                type="date"
                                className={riltInputClass}
                                value={data.tgl_lahir}
                                onChange={(e) => setData('tgl_lahir', e.target.value)}
                                required
                            />
                        </FormField>

                        <FormField label="Unit / Poliklinik *" error={errors.unit}>
                            <select
                                className={riltInputClass}
                                value={data.unit}
                                onChange={(e) => setData('unit', e.target.value)}
                            >
                                {units.map((u) => (
                                    <option key={u.kode} value={u.kode}>
                                        {u.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Dokter *" error={errors.dokter}>
                            <select
                                className={riltInputClass}
                                value={data.dokter}
                                onChange={(e) => setData('dokter', e.target.value)}
                            >
                                {dokters.map((d) => (
                                    <option key={d.kode} value={d.kode}>
                                        {d.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Jaminan *" error={errors.jaminan}>
                            <select
                                className={riltInputClass}
                                value={data.jaminan}
                                onChange={(e) => setData('jaminan', e.target.value)}
                            >
                                {jaminans.map((j) => (
                                    <option key={j.kode} value={j.kode}>
                                        {j.nama}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Jenis Kunjungan *" error={errors.jeniskunjungan}>
                            <select
                                className={riltInputClass}
                                value={data.jeniskunjungan}
                                onChange={(e) => setData('jeniskunjungan', e.target.value)}
                            >
                                <option value="1">1 - Rujukan FKTP</option>
                                <option value="2">2 - Rujukan Internal</option>
                                <option value="3">3 - Kontrol</option>
                                <option value="4">4 - Rujukan Antar RS</option>
                                <option value="5">5 - Rawat Inap</option>
                                <option value="6">6 - Gawat Darurat</option>
                            </select>
                        </FormField>

                        <FormField label="Status Kunjungan *" error={errors.status}>
                            <select
                                className={riltInputClass}
                                value={data.status}
                                onChange={(e) => setData('status', e.target.value)}
                            >
                                <option value="1">Aktif / Proses</option>
                                <option value="2">Selesai</option>
                                <option value="99">Batal</option>
                            </select>
                        </FormField>

                        <FormField label="No SEP" error={errors.sep}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.sep}
                                onChange={(e) => setData('sep', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Diagnosa Awal" error={errors.diagnosa_awal}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.diagnosa_awal}
                                onChange={(e) => setData('diagnosa_awal', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Diagnosa Utama (ICD-10)" error={errors.diagnosa1}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.diagnosa1}
                                onChange={(e) => setData('diagnosa1', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Diagnosa Sekunder" error={errors.diagnosa2}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.diagnosa2}
                                onChange={(e) => setData('diagnosa2', e.target.value)}
                            />
                        </FormField>
                    </div>

                    <div className="flex justify-end gap-2 border-t pt-4">
                        <Link href="/rilt/kunjungan-pasien" className={riltButtonSecondaryClass}>
                            Batal
                        </Link>
                        <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                            {processing ? 'Menyimpan...' : 'Simpan Kunjungan'}
                        </button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
