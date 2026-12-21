import { Head, useForm } from '@inertiajs/react';
import React from 'react';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface Props {
    lokasi: {
        latitude: string;
        longitude: string;
        radius: string;
    };
}

export default function LokasiAbsensi({ lokasi }: Props) {
    const { data, setData, post, processing, errors } = useForm({
        latitude: lokasi.latitude,
        longitude: lokasi.longitude,
        radius: lokasi.radius,
    });

    const fillCurrentGps = () => {
        if (!navigator.geolocation) {
            showRiltToast('Browser tidak mendukung Geolocation.', 'error');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setData((prev) => ({
                    ...prev,
                    latitude: pos.coords.latitude.toFixed(6),
                    longitude: pos.coords.longitude.toFixed(6),
                }));
                showRiltToast('Koordinat GPS berhasil diisi.', 'success');
            },
            (err) => showRiltToast(`Gagal mengambil lokasi: ${err.message}`, 'error'),
            { enableHighAccuracy: true },
        );
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/rilt/lokasi-absensi', {
            preserveScroll: true,
            onSuccess: () => showRiltToast('Lokasi absensi berhasil disimpan.', 'success'),
        });
    };

    return (
        <AppLayout
            title="Lokasi Absensi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Lokasi Absensi' },
            ]}
        >
            <Head title="Lokasi Absensi" />
            <PageCard
                title="Pengaturan Titik Lokasi Kantor"
                actions={
                    <button type="button" onClick={fillCurrentGps} className={riltButtonSecondaryClass}>
                        Ambil dari GPS Saat Ini
                    </button>
                }
            >
                <form onSubmit={handleSubmit} className="max-w-xl space-y-4">
                    <FormField label="Latitude *" error={errors.latitude}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={data.latitude}
                            onChange={(e) => setData('latitude', e.target.value)}
                            placeholder="-6.923600"
                            required
                        />
                    </FormField>

                    <FormField label="Longitude *" error={errors.longitude}>
                        <input
                            type="text"
                            className={riltInputClass}
                            value={data.longitude}
                            onChange={(e) => setData('longitude', e.target.value)}
                            placeholder="107.771900"
                            required
                        />
                    </FormField>

                    <FormField label="Radius (meter) *" error={errors.radius}>
                        <input
                            type="number"
                            min={1}
                            className={riltInputClass}
                            value={data.radius}
                            onChange={(e) => setData('radius', e.target.value)}
                            required
                        />
                    </FormField>

                    <div className="pt-2">
                        <button type="submit" disabled={processing} className={riltButtonPrimaryClass}>
                            {processing ? 'Menyimpan...' : 'Simpan Lokasi'}
                        </button>
                    </div>
                </form>
            </PageCard>
        </AppLayout>
    );
}
