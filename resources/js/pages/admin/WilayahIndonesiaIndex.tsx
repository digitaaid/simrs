import { Head } from '@inertiajs/react';
import React, { useMemo, useState } from 'react';
import { FormField, riltButtonSecondaryClass, riltInputClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface WilayahItem {
    code: string;
    name: string;
}

interface Props {
    provinsis: WilayahItem[];
}

export default function WilayahIndonesiaIndex({ provinsis }: Props) {
    const [provinceCode, setProvinceCode] = useState('');
    const [kabupatens, setKabupatens] = useState<WilayahItem[]>([]);
    const [cityCode, setCityCode] = useState('');
    const [kecamatans, setKecamatans] = useState<WilayahItem[]>([]);
    const [districtCode, setDistrictCode] = useState('');
    const [kelurahans, setKelurahans] = useState<WilayahItem[]>([]);
    const [villageCode, setVillageCode] = useState('');
    const [loadingLevel, setLoadingLevel] = useState<string | null>(null);

    const selectedProvinsi = useMemo(
        () => provinsis.find((p) => p.code === provinceCode) || null,
        [provinsis, provinceCode],
    );
    const selectedKabupaten = useMemo(
        () => kabupatens.find((k) => k.code === cityCode) || null,
        [kabupatens, cityCode],
    );
    const selectedKecamatan = useMemo(
        () => kecamatans.find((k) => k.code === districtCode) || null,
        [kecamatans, districtCode],
    );
    const selectedKelurahan = useMemo(
        () => kelurahans.find((k) => k.code === villageCode) || null,
        [kelurahans, villageCode],
    );

    const handleProvinsiChange = async (code: string) => {
        setProvinceCode(code);
        setCityCode('');
        setDistrictCode('');
        setVillageCode('');
        setKabupatens([]);
        setKecamatans([]);
        setKelurahans([]);

        if (!code) return;
        setLoadingLevel('kabupaten');
        try {
            const res = await fetch(`/rilt/wilayah-indonesia/api/kabupaten?province_code=${encodeURIComponent(code)}`);
            const json = await res.json();
            setKabupatens(json.items || []);
        } finally {
            setLoadingLevel(null);
        }
    };

    const handleKabupatenChange = async (code: string) => {
        setCityCode(code);
        setDistrictCode('');
        setVillageCode('');
        setKecamatans([]);
        setKelurahans([]);

        if (!code) return;
        setLoadingLevel('kecamatan');
        try {
            const res = await fetch(`/rilt/wilayah-indonesia/api/kecamatan?city_code=${encodeURIComponent(code)}`);
            const json = await res.json();
            setKecamatans(json.items || []);
        } finally {
            setLoadingLevel(null);
        }
    };

    const handleKecamatanChange = async (code: string) => {
        setDistrictCode(code);
        setVillageCode('');
        setKelurahans([]);

        if (!code) return;
        setLoadingLevel('kelurahan');
        try {
            const res = await fetch(`/rilt/wilayah-indonesia/api/kelurahan?district_code=${encodeURIComponent(code)}`);
            const json = await res.json();
            setKelurahans(json.items || []);
        } finally {
            setLoadingLevel(null);
        }
    };

    const resetAll = () => {
        setProvinceCode('');
        setCityCode('');
        setDistrictCode('');
        setVillageCode('');
        setKabupatens([]);
        setKecamatans([]);
        setKelurahans([]);
    };

    return (
        <AppLayout
            title="Wilayah Indonesia"
            subtitle="Referensi berjenjang Provinsi, Kabupaten/Kota, Kecamatan, dan Kelurahan/Desa"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pelayanan Rawat Jalan' },
                { label: 'Wilayah Indonesia' },
            ]}
        >
            <Head title="Wilayah Indonesia" />

            <PageCard
                title="Pencarian Wilayah Administrasi Indonesia"
                actions={
                    <button type="button" onClick={resetAll} className={riltButtonSecondaryClass}>
                        Reset Pilihan
                    </button>
                }
            >
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <FormField label="Provinsi">
                        <select
                            value={provinceCode}
                            onChange={(e) => handleProvinsiChange(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">-- Pilih Provinsi --</option>
                            {provinsis.map((p) => (
                                <option key={p.code} value={p.code}>
                                    {p.code} - {p.name}
                                </option>
                            ))}
                        </select>
                    </FormField>

                    <FormField label={loadingLevel === 'kabupaten' ? 'Kabupaten/Kota (memuat...)' : 'Kabupaten / Kota'}>
                        <select
                            value={cityCode}
                            disabled={!provinceCode || loadingLevel === 'kabupaten'}
                            onChange={(e) => handleKabupatenChange(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">-- Pilih Kabupaten/Kota --</option>
                            {kabupatens.map((k) => (
                                <option key={k.code} value={k.code}>
                                    {k.code} - {k.name}
                                </option>
                            ))}
                        </select>
                    </FormField>

                    <FormField label={loadingLevel === 'kecamatan' ? 'Kecamatan (memuat...)' : 'Kecamatan'}>
                        <select
                            value={districtCode}
                            disabled={!cityCode || loadingLevel === 'kecamatan'}
                            onChange={(e) => handleKecamatanChange(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">-- Pilih Kecamatan --</option>
                            {kecamatans.map((k) => (
                                <option key={k.code} value={k.code}>
                                    {k.code} - {k.name}
                                </option>
                            ))}
                        </select>
                    </FormField>

                    <FormField label={loadingLevel === 'kelurahan' ? 'Kelurahan/Desa (memuat...)' : 'Kelurahan / Desa'}>
                        <select
                            value={villageCode}
                            disabled={!districtCode || loadingLevel === 'kelurahan'}
                            onChange={(e) => setVillageCode(e.target.value)}
                            className={riltInputClass}
                        >
                            <option value="">-- Pilih Kelurahan/Desa --</option>
                            {kelurahans.map((k) => (
                                <option key={k.code} value={k.code}>
                                    {k.code} - {k.name}
                                </option>
                            ))}
                        </select>
                    </FormField>
                </div>

                {/* Ringkasan Kode Wilayah Terpilih */}
                <div className="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    {[
                        { label: 'Provinsi', item: selectedProvinsi },
                        { label: 'Kabupaten / Kota', item: selectedKabupaten },
                        { label: 'Kecamatan', item: selectedKecamatan },
                        { label: 'Kelurahan / Desa', item: selectedKelurahan },
                    ].map((row) => (
                        <div
                            key={row.label}
                            className="rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-800/50"
                        >
                            <div className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                {row.label}
                            </div>
                            <div className="mt-1 text-xs font-semibold text-slate-900 dark:text-white">
                                {row.item ? row.item.name : '-'}
                            </div>
                            <div className="mt-0.5 font-mono text-[11px] text-teal-600 dark:text-teal-400">
                                Kode: {row.item ? row.item.code : '-'}
                            </div>
                        </div>
                    ))}
                </div>
            </PageCard>
        </AppLayout>
    );
}
