import { Head, Link, useForm } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    Badge,
    Button,
    FormField,
    PageCard,
    riltInputClass,
} from '@/components/ui';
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
    const [searchQuery, setSearchQuery] = useState(kunjungan?.norm ?? '');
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
        const keyword = (searchQuery || data.norm).trim();
        if (!keyword) {
            showRiltToast('warning', 'Masukkan No RM, NIK, Nama, atau No Kartu BPJS.');
            return;
        }
        setSearching(true);
        try {
            const res = await fetch(
                `/rilt/kunjungan-pasien/cari-pasien?q=${encodeURIComponent(keyword)}`,
            );
            const items: PasienSearchItem[] = res.ok ? await res.json() : [];
            if (items.length === 1) {
                pilihPasien(items[0]);
            } else if (items.length > 1) {
                setSearchResults(items);
            } else {
                setSearchResults([]);
                showRiltToast('warning', `Pasien dengan kata kunci "${keyword}" tidak ditemukan.`);
            }
        } catch {
            showRiltToast('error', 'Gagal mencari data pasien.');
        } finally {
            setSearching(false);
        }
    };

    const pilihPasien = (p: PasienSearchItem) => {
        setSearchQuery(p.norm);
        setData((prev) => ({
            ...prev,
            norm: p.norm,
            nama: p.nama,
            nomorkartu: p.nomorkartu || '-',
            tgl_lahir: p.tgl_lahir,
            gender: p.gender || 'L',
            kelas: p.kelas || '3',
            penjamin: p.penjamin || '-',
            counter: isEdit ? prev.counter : p.next_counter,
        }));
        setSearchResults([]);
        showRiltToast('success', `Pasien ${p.nama} (${p.norm}) dimuat.`);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/rilt/kunjungan-pasien', {
            onSuccess: () => showRiltToast('success', 'Data kunjungan berhasil disimpan.'),
            onError: () =>
                showRiltToast('error', 'Periksa kembali kolom yang masih kosong atau belum valid.'),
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
                subtitle={
                    isEdit
                        ? 'Perbarui detail kunjungan, unit/dokter, diagnosa, atau status kepulangan pasien.'
                        : 'Cari pasien berdasarkan No RM, NIK, atau nama untuk mengisi data otomatis.'
                }
                actions={
                    <Link
                        href="/rilt/kunjungan-pasien"
                        className="inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-7"
                    >
                        Kembali ke Daftar
                    </Link>
                }
            >
                <form onSubmit={handleSubmit} className="space-y-6">
                    {/* Quick Patient Search */}
                    <section className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                        <div className="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <h3 className="text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                                1. Identitas Pasien
                            </h3>
                            {data.norm && data.nama && (
                                <Badge variant="success">
                                    Terpilih: {data.nama} ({data.norm})
                                </Badge>
                            )}
                        </div>

                        <div className="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end">
                            <div className="flex-1">
                                <label
                                    htmlFor="cari-pasien-input"
                                    className="mb-1 block text-xs font-medium text-slate-600 dark:text-slate-300"
                                >
                                    Cari Cepat Pasien (No RM / NIK / Nama / No Kartu BPJS)
                                </label>
                                <input
                                    id="cari-pasien-input"
                                    type="search"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter') {
                                            e.preventDefault();
                                            void handleCariPasien();
                                        }
                                    }}
                                    placeholder="Ketik lalu tekan Enter atau klik Cari..."
                                    className={riltInputClass}
                                />
                            </div>
                            <Button
                                type="button"
                                variant="secondary"
                                loading={searching}
                                onClick={handleCariPasien}
                                className="shrink-0"
                            >
                                {searching ? 'Mencari...' : 'Cari Pasien'}
                            </Button>
                        </div>

                        {searchResults.length > 0 && (
                            <div className="mb-4 overflow-hidden rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                                <div className="flex items-center justify-between border-b border-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 dark:border-slate-800 dark:text-slate-300">
                                    <span>Ditemukan {searchResults.length} pasien — klik untuk memilih</span>
                                    <button
                                        type="button"
                                        onClick={() => setSearchResults([])}
                                        className="cursor-pointer text-[11px] font-normal text-slate-400 hover:text-slate-600"
                                    >
                                        Tutup
                                    </button>
                                </div>
                                <div className="divide-y divide-slate-100 dark:divide-slate-800">
                                    {searchResults.map((p) => (
                                        <button
                                            key={p.id}
                                            type="button"
                                            onClick={() => pilihPasien(p)}
                                            className="flex w-full cursor-pointer flex-col gap-0.5 px-3 py-2 text-left text-xs transition hover:bg-brand-soft/60 sm:flex-row sm:items-center sm:justify-between"
                                        >
                                            <div>
                                                <span className="font-semibold text-slate-900 dark:text-slate-100">
                                                    {p.nama}
                                                </span>{' '}
                                                <span className="font-mono text-slate-500">({p.norm})</span>
                                            </div>
                                            <div className="text-[11px] text-slate-500 dark:text-slate-400">
                                                {p.gender === 'P' ? 'Perempuan' : 'Laki-laki'} &bull;{' '}
                                                {p.tgl_lahir || '—'} &bull; BPJS: {p.nomorkartu}
                                            </div>
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}

                        <div className="grid grid-cols-1 gap-4 md:grid-cols-4">
                            <FormField label="No RM *" error={errors.norm}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.norm}
                                    onChange={(e) => setData('norm', e.target.value)}
                                    required
                                />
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

                            <FormField label="Tanggal Lahir *" error={errors.tgl_lahir}>
                                <input
                                    type="date"
                                    className={riltInputClass}
                                    value={data.tgl_lahir}
                                    onChange={(e) => setData('tgl_lahir', e.target.value)}
                                    required
                                />
                            </FormField>

                            <FormField label="Jenis Kelamin *" error={errors.gender}>
                                <select
                                    className={riltInputClass}
                                    value={data.gender}
                                    onChange={(e) => setData('gender', e.target.value)}
                                    required
                                >
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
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

                            <FormField label="No Kartu / BPJS *" error={errors.nomorkartu}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.nomorkartu}
                                    onChange={(e) => setData('nomorkartu', e.target.value)}
                                    placeholder="- jika tidak ada"
                                    required
                                />
                            </FormField>

                            <FormField label="Kelas Hak / Rawat *" error={errors.kelas}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.kelas}
                                    onChange={(e) => setData('kelas', e.target.value)}
                                    required
                                />
                            </FormField>

                            <FormField label="Penjamin *" error={errors.penjamin}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.penjamin}
                                    onChange={(e) => setData('penjamin', e.target.value)}
                                    placeholder="- jika umum"
                                    required
                                />
                            </FormField>
                        </div>
                    </section>

                    {/* Visit Information */}
                    <section className="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                        <h3 className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                            2. Informasi Kunjungan
                        </h3>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <FormField label="Kode Kunjungan (otomatis jika kosong)" error={errors.kode}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.kode}
                                    onChange={(e) => setData('kode', e.target.value)}
                                    placeholder="Otomatis KJ..."
                                />
                            </FormField>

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

                            <FormField label="Unit / Poliklinik *" error={errors.unit}>
                                <select
                                    className={riltInputClass}
                                    value={data.unit}
                                    onChange={(e) => setData('unit', e.target.value)}
                                    required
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
                                    required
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
                                    required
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
                                    required
                                >
                                    <option value="1">1 - Rujukan FKTP</option>
                                    <option value="2">2 - Rujukan Internal</option>
                                    <option value="3">3 - Kontrol</option>
                                    <option value="4">4 - Rujukan Antar RS</option>
                                    <option value="5">5 - Rawat Inap</option>
                                    <option value="6">6 - Gawat Darurat</option>
                                </select>
                            </FormField>

                            <FormField label="Cara Masuk *" error={errors.cara_masuk}>
                                <select
                                    className={riltInputClass}
                                    value={data.cara_masuk}
                                    onChange={(e) => setData('cara_masuk', e.target.value)}
                                    required
                                >
                                    <option value="gp">Rujukan FKTP / Dokter (gp)</option>
                                    <option value="hosp">Rujukan RS Lain (hosp)</option>
                                    <option value="emd">Gawat Darurat (emd)</option>
                                    <option value="outp">Rawat Jalan (outp)</option>
                                    <option value="inp">Rawat Inap (inp)</option>
                                    <option value="born">Lahir di RS (born)</option>
                                    <option value="other">Lainnya (other)</option>
                                </select>
                            </FormField>

                            <FormField label="Status Kunjungan *" error={errors.status}>
                                <select
                                    className={riltInputClass}
                                    value={data.status}
                                    onChange={(e) => setData('status', e.target.value)}
                                    required
                                >
                                    <option value="1">Aktif / Proses</option>
                                    <option value="2">Selesai</option>
                                    <option value="99">Batal</option>
                                </select>
                            </FormField>

                            <FormField label="No Referensi / Rujukan" error={errors.nomorreferensi}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.nomorreferensi}
                                    onChange={(e) => setData('nomorreferensi', e.target.value)}
                                />
                            </FormField>

                            <FormField label="No SEP" error={errors.sep}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.sep}
                                    onChange={(e) => setData('sep', e.target.value)}
                                />
                            </FormField>
                        </div>
                    </section>

                    {/* Diagnosis & Notes */}
                    <section className="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                        <h3 className="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-700 dark:text-slate-200">
                            3. Diagnosa, Kepulangan &amp; Catatan
                        </h3>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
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

                            <FormField label="Status Pulang" error={errors.status_pulang}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.status_pulang}
                                    onChange={(e) => setData('status_pulang', e.target.value)}
                                    placeholder="Mis. Sembuh, Kontrol, Rujuk"
                                />
                            </FormField>

                            <FormField label="Alasan Pulang" error={errors.alasan_pulang}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.alasan_pulang}
                                    onChange={(e) => setData('alasan_pulang', e.target.value)}
                                />
                            </FormField>

                            <FormField label="Keterangan" error={errors.keterangan}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.keterangan}
                                    onChange={(e) => setData('keterangan', e.target.value)}
                                />
                            </FormField>

                            <div className="md:col-span-3">
                                <FormField label="Catatan Tambahan" error={errors.catatan}>
                                    <textarea
                                        rows={2}
                                        className={riltInputClass}
                                        value={data.catatan}
                                        onChange={(e) => setData('catatan', e.target.value)}
                                        placeholder="Catatan opsional terkait kunjungan..."
                                    />
                                </FormField>
                            </div>
                        </div>
                    </section>

                    <div className="flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                        <Link
                            href="/rilt/kunjungan-pasien"
                            className="inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Batal
                        </Link>
                        <Button type="submit" variant="primary" loading={processing}>
                            {processing ? 'Menyimpan...' : isEdit ? 'Simpan Perubahan' : 'Simpan Kunjungan'}
                        </Button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
