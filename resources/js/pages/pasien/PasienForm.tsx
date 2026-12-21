import { Head, Link, useForm } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface WilayahItem {
    code: string;
    name: string;
}

interface PasienData {
    id: number;
    norm: string;
    nama: string;
    nomorkartu: string;
    nik: string;
    jenis_identitas: string;
    no_paspor: string;
    nik_ibu: string;
    idpatient: string;
    nohp: string;
    no_telp_rumah: string;
    email: string;
    gender: string;
    bahasa: string;
    status_pernikahan: string;
    tempat_lahir: string;
    tgl_lahir: string;
    multiple_birth: number;
    hakkelas: string;
    jenispeserta: string;
    fktp: string;
    provinsi_id: string;
    kabupaten_id: string;
    kecamatan_id: string;
    desa_id: string;
    alamat: string;
    rt: string;
    rw: string;
    kode_pos: string;
    negara: string;
    nama_ibu_kandung: string;
    nama_kontak: string;
    no_hp_kontak: string;
    hubungan_kontak: string;
    status: number;
    is_meninggal: boolean;
    tgl_meninggal: string;
    keterangan: string;
}

interface Props {
    pasien: PasienData | null;
    provinsis: WilayahItem[];
}

export default function PasienForm({ pasien, provinsis }: Props) {
    const isEdit = pasien !== null;
    const [kabupatens, setKabupatens] = useState<WilayahItem[]>([]);
    const [kecamatans, setKecamatans] = useState<WilayahItem[]>([]);
    const [desas, setDesas] = useState<WilayahItem[]>([]);
    const [lookupBusy, setLookupBusy] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        id: pasien?.id ?? null,
        norm: pasien?.norm ?? '',
        nama: pasien?.nama ?? '',
        nomorkartu: pasien?.nomorkartu ?? '',
        nik: pasien?.nik ?? '',
        jenis_identitas: pasien?.jenis_identitas ?? 'NIK',
        no_paspor: pasien?.no_paspor ?? '',
        nik_ibu: pasien?.nik_ibu ?? '',
        idpatient: pasien?.idpatient ?? '',
        nohp: pasien?.nohp ?? '',
        no_telp_rumah: pasien?.no_telp_rumah ?? '',
        email: pasien?.email ?? '',
        gender: pasien?.gender ?? 'L',
        bahasa: pasien?.bahasa ?? 'id-ID',
        status_pernikahan: pasien?.status_pernikahan ?? '',
        tempat_lahir: pasien?.tempat_lahir ?? '',
        tgl_lahir: pasien?.tgl_lahir ?? '',
        multiple_birth: pasien?.multiple_birth ?? 0,
        hakkelas: pasien?.hakkelas ?? '',
        jenispeserta: pasien?.jenispeserta ?? '',
        fktp: pasien?.fktp ?? '',
        provinsi_id: pasien?.provinsi_id ?? '',
        kabupaten_id: pasien?.kabupaten_id ?? '',
        kecamatan_id: pasien?.kecamatan_id ?? '',
        desa_id: pasien?.desa_id ?? '',
        alamat: pasien?.alamat ?? '',
        rt: pasien?.rt ?? '',
        rw: pasien?.rw ?? '',
        kode_pos: pasien?.kode_pos ?? '',
        negara: pasien?.negara ?? 'ID',
        nama_ibu_kandung: pasien?.nama_ibu_kandung ?? '',
        nama_kontak: pasien?.nama_kontak ?? '',
        no_hp_kontak: pasien?.no_hp_kontak ?? '',
        hubungan_kontak: pasien?.hubungan_kontak ?? 'C',
        status: pasien?.status ?? 1,
        is_meninggal: pasien?.is_meninggal ?? false,
        tgl_meninggal: pasien?.tgl_meninggal ?? '',
        keterangan: pasien?.keterangan ?? '',
    });

    const loadWilayah = async (level: string, parent: string): Promise<WilayahItem[]> => {
        if (!parent) return [];
        const res = await fetch(
            `/rilt/pasien/wilayah?level=${encodeURIComponent(level)}&parent=${encodeURIComponent(parent)}`,
        );
        return res.ok ? await res.json() : [];
    };

    useEffect(() => {
        if (data.provinsi_id) {
            loadWilayah('kabupaten', data.provinsi_id).then(setKabupatens);
        } else {
            setKabupatens([]);
        }
    }, [data.provinsi_id]);

    useEffect(() => {
        if (data.kabupaten_id) {
            loadWilayah('kecamatan', data.kabupaten_id).then(setKecamatans);
        } else {
            setKecamatans([]);
        }
    }, [data.kabupaten_id]);

    useEffect(() => {
        if (data.kecamatan_id) {
            loadWilayah('desa', data.kecamatan_id).then(setDesas);
        } else {
            setDesas([]);
        }
    }, [data.kecamatan_id]);

    const csrfToken = () =>
        document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';

    const handleLookupBpjs = async (type: 'nik' | 'nomorkartu') => {
        const value = type === 'nik' ? data.nik : data.nomorkartu;
        if (!value.trim()) {
            showRiltToast(`Isi ${type === 'nik' ? 'NIK' : 'No Kartu BPJS'} terlebih dahulu.`, 'error');
            return;
        }
        setLookupBusy(true);
        try {
            const res = await fetch('/rilt/pasien/lookup-bpjs', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    Accept: 'application/json',
                },
                body: JSON.stringify({ type, value: value.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast(json.message || 'Peserta BPJS tidak ditemukan.', 'error');
                return;
            }
            const p = json.peserta;
            setData((prev) => ({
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
            showRiltToast('Data peserta BPJS berhasil dimuat.', 'success');
        } catch {
            showRiltToast('Gagal menghubungi endpoint BPJS.', 'error');
        } finally {
            setLookupBusy(false);
        }
    };

    const handleLookupSatuSehat = async () => {
        if (!data.nik.trim()) {
            showRiltToast('NIK wajib diisi untuk mencari ID SatuSehat.', 'error');
            return;
        }
        setLookupBusy(true);
        try {
            const res = await fetch('/rilt/pasien/lookup-satusehat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    Accept: 'application/json',
                },
                body: JSON.stringify({ nik: data.nik.trim() }),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) {
                showRiltToast(json.message || 'ID Patient tidak ditemukan.', 'error');
                return;
            }
            setData('idpatient', json.idpatient);
            showRiltToast(`ID SatuSehat ditemukan: ${json.idpatient}`, 'success');
        } catch {
            showRiltToast('Gagal menghubungi endpoint SatuSehat.', 'error');
        } finally {
            setLookupBusy(false);
        }
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/rilt/pasien', {
            onSuccess: () => showRiltToast('Data pasien berhasil disimpan.', 'success'),
        });
    };

    const title = isEdit ? `Edit Pasien: ${pasien.nama}` : 'Tambah Pasien';

    return (
        <AppLayout
            title={title}
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: isEdit ? 'Edit' : 'Tambah' },
            ]}
        >
            <Head title={title} />
            <PageCard
                title={title}
                actions={
                    <Link href="/rilt/pasien" className={riltButtonSecondaryClass}>
                        Kembali
                    </Link>
                }
            >
                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <FormField label="No RM" error={errors.norm}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.norm}
                                onChange={(e) => setData('norm', e.target.value)}
                                placeholder="Otomatis jika kosong"
                            />
                        </FormField>

                        <FormField label="NIK" error={errors.nik}>
                            <div className="flex gap-1.5">
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.nik}
                                    onChange={(e) => setData('nik', e.target.value)}
                                />
                                <button
                                    type="button"
                                    disabled={lookupBusy}
                                    onClick={() => handleLookupBpjs('nik')}
                                    className={`${riltButtonSecondaryClass} shrink-0`}
                                >
                                    BPJS
                                </button>
                                <button
                                    type="button"
                                    disabled={lookupBusy}
                                    onClick={handleLookupSatuSehat}
                                    className={`${riltButtonSecondaryClass} shrink-0`}
                                >
                                    SS
                                </button>
                            </div>
                        </FormField>

                        <FormField label="No Kartu BPJS" error={errors.nomorkartu}>
                            <div className="flex gap-1.5">
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.nomorkartu}
                                    onChange={(e) => setData('nomorkartu', e.target.value)}
                                />
                                <button
                                    type="button"
                                    disabled={lookupBusy}
                                    onClick={() => handleLookupBpjs('nomorkartu')}
                                    className={`${riltButtonSecondaryClass} shrink-0`}
                                >
                                    Cek
                                </button>
                            </div>
                        </FormField>

                        <FormField label="Nama Lengkap *" error={errors.nama}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.nama}
                                onChange={(e) => setData('nama', e.target.value)}
                                required
                            />
                        </FormField>

                        <FormField label="Jenis Kelamin *" error={errors.gender}>
                            <select
                                className={riltInputClass}
                                value={data.gender}
                                onChange={(e) => setData('gender', e.target.value)}
                            >
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </FormField>

                        <FormField label="ID Patient SatuSehat" error={errors.idpatient}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.idpatient}
                                onChange={(e) => setData('idpatient', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Tempat Lahir *" error={errors.tempat_lahir}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.tempat_lahir}
                                onChange={(e) => setData('tempat_lahir', e.target.value)}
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

                        <FormField label="No HP *" error={errors.nohp}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.nohp}
                                onChange={(e) => setData('nohp', e.target.value)}
                                required
                            />
                        </FormField>

                        <FormField label="Email" error={errors.email}>
                            <input
                                type="email"
                                className={riltInputClass}
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Hak Kelas BPJS" error={errors.hakkelas}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.hakkelas}
                                onChange={(e) => setData('hakkelas', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Jenis Peserta" error={errors.jenispeserta}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.jenispeserta}
                                onChange={(e) => setData('jenispeserta', e.target.value)}
                            />
                        </FormField>

                        <FormField label="FKTP" error={errors.fktp}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.fktp}
                                onChange={(e) => setData('fktp', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Provinsi" error={errors.provinsi_id}>
                            <select
                                className={riltInputClass}
                                value={data.provinsi_id}
                                onChange={(e) =>
                                    setData((prev) => ({
                                        ...prev,
                                        provinsi_id: e.target.value,
                                        kabupaten_id: '',
                                        kecamatan_id: '',
                                        desa_id: '',
                                    }))
                                }
                            >
                                <option value="">-- Pilih Provinsi --</option>
                                {provinsis.map((p) => (
                                    <option key={p.code} value={p.code}>
                                        {p.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Kabupaten / Kota" error={errors.kabupaten_id}>
                            <select
                                className={riltInputClass}
                                value={data.kabupaten_id}
                                onChange={(e) =>
                                    setData((prev) => ({
                                        ...prev,
                                        kabupaten_id: e.target.value,
                                        kecamatan_id: '',
                                        desa_id: '',
                                    }))
                                }
                            >
                                <option value="">-- Pilih Kabupaten --</option>
                                {kabupatens.map((k) => (
                                    <option key={k.code} value={k.code}>
                                        {k.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Kecamatan" error={errors.kecamatan_id}>
                            <select
                                className={riltInputClass}
                                value={data.kecamatan_id}
                                onChange={(e) =>
                                    setData((prev) => ({
                                        ...prev,
                                        kecamatan_id: e.target.value,
                                        desa_id: '',
                                    }))
                                }
                            >
                                <option value="">-- Pilih Kecamatan --</option>
                                {kecamatans.map((k) => (
                                    <option key={k.code} value={k.code}>
                                        {k.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField label="Kelurahan / Desa" error={errors.desa_id}>
                            <select
                                className={riltInputClass}
                                value={data.desa_id}
                                onChange={(e) => setData('desa_id', e.target.value)}
                            >
                                <option value="">-- Pilih Kelurahan --</option>
                                {desas.map((d) => (
                                    <option key={d.code} value={d.code}>
                                        {d.name}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <div className="grid grid-cols-3 gap-2">
                            <FormField label="RT" error={errors.rt}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.rt}
                                    onChange={(e) => setData('rt', e.target.value)}
                                />
                            </FormField>
                            <FormField label="RW" error={errors.rw}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.rw}
                                    onChange={(e) => setData('rw', e.target.value)}
                                />
                            </FormField>
                            <FormField label="Kode Pos" error={errors.kode_pos}>
                                <input
                                    type="text"
                                    className={riltInputClass}
                                    value={data.kode_pos}
                                    onChange={(e) => setData('kode_pos', e.target.value)}
                                />
                            </FormField>
                        </div>

                        <div className="md:col-span-3">
                            <FormField label="Alamat Lengkap *" error={errors.alamat}>
                                <textarea
                                    rows={2}
                                    className={riltInputClass}
                                    value={data.alamat}
                                    onChange={(e) => setData('alamat', e.target.value)}
                                    required
                                />
                            </FormField>
                        </div>

                        <FormField label="Nama Ibu Kandung" error={errors.nama_ibu_kandung}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.nama_ibu_kandung}
                                onChange={(e) => setData('nama_ibu_kandung', e.target.value)}
                            />
                        </FormField>

                        <FormField label="Nama Kontak Darurat" error={errors.nama_kontak}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.nama_kontak}
                                onChange={(e) => setData('nama_kontak', e.target.value)}
                            />
                        </FormField>

                        <FormField label="No HP Kontak Darurat" error={errors.no_hp_kontak}>
                            <input
                                type="text"
                                className={riltInputClass}
                                value={data.no_hp_kontak}
                                onChange={(e) => setData('no_hp_kontak', e.target.value)}
                            />
                        </FormField>
                    </div>

                    <div className="flex justify-end gap-2 border-t pt-4">
                        <Link href="/rilt/pasien" className={riltButtonSecondaryClass}>
                            Batal
                        </Link>
                        <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                            {processing ? 'Menyimpan...' : 'Simpan Pasien'}
                        </button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
