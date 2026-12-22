import React, { useEffect, useState } from 'react';
import { riltInputClass } from '@/components/ui/FormField';
import { showRiltToast } from '@/lib/toast';
import type { RegPatientDefaults, WilayahOption } from './types';

interface RegisterPatientSatuSehatFormProps {
    kodebooking: string;
    provinsis: WilayahOption[];
    defaults: RegPatientDefaults;
    onClose: () => void;
    onSuccess: (patientId: string) => void;
}

export function RegisterPatientSatuSehatForm({
    kodebooking,
    provinsis,
    defaults,
    onClose,
    onSuccess,
}: RegisterPatientSatuSehatFormProps) {
    const [regData, setRegData] = useState<RegPatientDefaults>(defaults);
    const [submitting, setSubmitting] = useState(false);
    const [cities, setCities] = useState<WilayahOption[]>([]);
    const [districts, setDistricts] = useState<WilayahOption[]>([]);
    const [villages, setVillages] = useState<WilayahOption[]>([]);

    const fetchWilayah = async (type: 'city' | 'district' | 'village', parent: string) => {
        if (!parent) {
            return [] as WilayahOption[];
        }
        try {
            const res = await fetch(
                `/rilt/rekam-medis/rajal/wilayah?type=${encodeURIComponent(type)}&parent=${encodeURIComponent(parent)}`,
                { headers: { Accept: 'application/json' } },
            );
            return (await res.json()) as WilayahOption[];
        } catch {
            return [] as WilayahOption[];
        }
    };

    useEffect(() => {
        let active = true;
        if (regData.province_code) {
            fetchWilayah('city', regData.province_code).then((items) => {
                if (active) setCities(items);
            });
        } else {
            setCities([]);
        }
        return () => {
            active = false;
        };
    }, [regData.province_code]);

    useEffect(() => {
        let active = true;
        if (regData.city_code) {
            fetchWilayah('district', regData.city_code).then((items) => {
                if (active) setDistricts(items);
            });
        } else {
            setDistricts([]);
        }
        return () => {
            active = false;
        };
    }, [regData.city_code]);

    useEffect(() => {
        let active = true;
        if (regData.district_code) {
            fetchWilayah('village', regData.district_code).then((items) => {
                if (active) setVillages(items);
            });
        } else {
            setVillages([]);
        }
        return () => {
            active = false;
        };
    }, [regData.district_code]);

    const handleSubmit = async () => {
        setSubmitting(true);
        try {
            const csrf = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/register-patient-satusehat`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(regData),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok) {
                showRiltToast('success', json.message || 'Pasien berhasil didaftarkan ke SatuSehat.');
                onSuccess(json.patient_id || '');
            } else {
                const firstErr =
                    json.errors && typeof json.errors === 'object'
                        ? (Object.values(json.errors)[0] as string[] | undefined)?.[0]
                        : undefined;
                showRiltToast('error', firstErr || json.message || 'Gagal mendaftarkan pasien ke SatuSehat.');
            }
        } catch {
            showRiltToast('error', 'Terjadi kesalahan jaringan saat mendaftarkan pasien ke SatuSehat.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="mt-3 rounded border border-emerald-200 bg-emerald-50/40 p-3">
            <div className="mb-2 flex items-center justify-between gap-2">
                <h5 className="text-xs font-bold text-emerald-700">
                    Lengkapi Data &amp; Wilayah Pasien untuk Pendaftaran SatuSehat
                </h5>
                <button
                    type="button"
                    onClick={onClose}
                    className="rounded border border-slate-300 bg-white px-2 py-0.5 text-[11px] text-slate-600 hover:bg-slate-50"
                >
                    Tutup
                </button>
            </div>
            <div className="grid grid-cols-1 gap-2.5 text-xs md:grid-cols-4">
                <div>
                    <label className="mb-1 block font-semibold">
                        NIK <span className="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        value={regData.nik}
                        onChange={(e) => setRegData((p) => ({ ...p, nik: e.target.value }))}
                        className={riltInputClass}
                    />
                </div>
                <div className="md:col-span-2">
                    <label className="mb-1 block font-semibold">
                        Nama Pasien <span className="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        value={regData.nama}
                        onChange={(e) => setRegData((p) => ({ ...p, nama: e.target.value }))}
                        className={riltInputClass}
                    />
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Gender <span className="text-red-500">*</span>
                    </label>
                    <select
                        value={regData.gender}
                        onChange={(e) => setRegData((p) => ({ ...p, gender: e.target.value }))}
                        className={riltInputClass}
                    >
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Tanggal Lahir <span className="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        value={regData.tgl_lahir}
                        onChange={(e) => setRegData((p) => ({ ...p, tgl_lahir: e.target.value }))}
                        className={riltInputClass}
                    />
                </div>
                <div className="md:col-span-3">
                    <label className="mb-1 block font-semibold">
                        Alamat Lengkap <span className="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        value={regData.alamat}
                        onChange={(e) => setRegData((p) => ({ ...p, alamat: e.target.value }))}
                        className={riltInputClass}
                        placeholder="Alamat domisili pasien"
                    />
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Provinsi <span className="text-red-500">*</span>
                    </label>
                    <select
                        value={regData.province_code}
                        onChange={(e) =>
                            setRegData((p) => ({
                                ...p,
                                province_code: e.target.value,
                                city_code: '',
                                district_code: '',
                                village_code: '',
                            }))
                        }
                        className={riltInputClass}
                    >
                        <option value="">-- Pilih Provinsi --</option>
                        {provinsis.map((prov) => (
                            <option key={prov.code} value={prov.code}>
                                {prov.name}
                            </option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Kabupaten/Kota <span className="text-red-500">*</span>
                    </label>
                    <select
                        value={regData.city_code}
                        onChange={(e) =>
                            setRegData((p) => ({
                                ...p,
                                city_code: e.target.value,
                                district_code: '',
                                village_code: '',
                            }))
                        }
                        className={riltInputClass}
                    >
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                        {cities.map((c) => (
                            <option key={c.code} value={c.code}>
                                {c.name}
                            </option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Kecamatan <span className="text-red-500">*</span>
                    </label>
                    <select
                        value={regData.district_code}
                        onChange={(e) =>
                            setRegData((p) => ({
                                ...p,
                                district_code: e.target.value,
                                village_code: '',
                            }))
                        }
                        className={riltInputClass}
                    >
                        <option value="">-- Pilih Kecamatan --</option>
                        {districts.map((d) => (
                            <option key={d.code} value={d.code}>
                                {d.name}
                            </option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="mb-1 block font-semibold">
                        Kelurahan/Desa <span className="text-red-500">*</span>
                    </label>
                    <select
                        value={regData.village_code}
                        onChange={(e) => setRegData((p) => ({ ...p, village_code: e.target.value }))}
                        className={riltInputClass}
                    >
                        <option value="">-- Pilih Kelurahan/Desa --</option>
                        {villages.map((v) => (
                            <option key={v.code} value={v.code}>
                                {v.name}
                            </option>
                        ))}
                    </select>
                </div>
            </div>
            <div className="mt-3 flex justify-end">
                <button
                    type="button"
                    onClick={handleSubmit}
                    disabled={submitting}
                    className="rounded bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
                >
                    {submitting ? 'Mendaftarkan...' : 'Daftarkan Pasien ke SatuSehat'}
                </button>
            </div>
        </div>
    );
}
