import { Head, useForm } from '@inertiajs/react';
import React, { useState } from 'react';
import {
    Button,
    ConfirmDialog,
    FormField,
    PageCard,
    riltInputClass,
} from '@/components/ui';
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
    const [showConfirm, setShowConfirm] = useState(false);
    const { data, setData, post, processing, errors } = useForm({
        latitude: lokasi.latitude,
        longitude: lokasi.longitude,
        radius: lokasi.radius,
    });

    const fillCurrentGps = () => {
        if (!navigator.geolocation) {
            showRiltToast('error', 'Browser tidak mendukung Geolocation.');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setData((prev) => ({
                    ...prev,
                    latitude: pos.coords.latitude.toFixed(6),
                    longitude: pos.coords.longitude.toFixed(6),
                }));
                showRiltToast('success', 'Koordinat GPS berhasil diisi.');
            },
            (err) => showRiltToast('error', `Gagal mengambil lokasi: ${err.message}`),
            { enableHighAccuracy: true },
        );
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        setShowConfirm(true);
    };

    const confirmSave = () => {
        setShowConfirm(false);
        post('/rilt/lokasi-absensi', {
            preserveScroll: true,
            onSuccess: () => showRiltToast('success', 'Lokasi absensi kantor berhasil disimpan.'),
            onError: () => showRiltToast('error', 'Periksa kembali koordinat dan radius.'),
        });
    };

    const latNum = Number(data.latitude);
    const lngNum = Number(data.longitude);
    const hasValidCoords =
        !Number.isNaN(latNum) &&
        !Number.isNaN(lngNum) &&
        data.latitude.trim() !== '' &&
        data.longitude.trim() !== '' &&
        latNum >= -90 &&
        latNum <= 90 &&
        lngNum >= -180 &&
        lngNum <= 180;

    const delta = 0.004;
    const osmSrc = hasValidCoords
        ? `https://www.openstreetmap.org/export/embed.html?bbox=${lngNum - delta}%2C${latNum - delta}%2C${lngNum + delta}%2C${latNum + delta}&layer=mapnik&marker=${latNum}%2C${lngNum}`
        : null;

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

            <div className="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <PageCard
                    title="Pengaturan Titik Lokasi Kantor"
                    subtitle="Tentukan koordinat GPS dan radius maksimal absensi pegawai."
                    className="lg:col-span-5"
                    actions={
                        <Button size="sm" variant="secondary" onClick={fillCurrentGps}>
                            Ambil GPS
                        </Button>
                    }
                >
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <FormField label="Latitude *" error={errors.latitude}>
                            <input
                                type="text"
                                className={`${riltInputClass} font-mono`}
                                value={data.latitude}
                                onChange={(e) => setData('latitude', e.target.value)}
                                placeholder="-6.923600"
                                required
                            />
                        </FormField>

                        <FormField label="Longitude *" error={errors.longitude}>
                            <input
                                type="text"
                                className={`${riltInputClass} font-mono`}
                                value={data.longitude}
                                onChange={(e) => setData('longitude', e.target.value)}
                                placeholder="107.771900"
                                required
                            />
                        </FormField>

                        <FormField label="Radius Maksimal (meter) *" error={errors.radius}>
                            <input
                                type="number"
                                min={1}
                                className={`${riltInputClass} font-mono`}
                                value={data.radius}
                                onChange={(e) => setData('radius', e.target.value)}
                                required
                            />
                        </FormField>

                        <div className="flex items-center justify-between pt-2">
                            {hasValidCoords ? (
                                <a
                                    href={`https://www.google.com/maps?q=${latNum},${lngNum}`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="text-xs font-medium text-brand hover:underline"
                                >
                                    Buka di Google Maps ↗
                                </a>
                            ) : (
                                <span />
                            )}
                            <Button type="submit" variant="primary" loading={processing}>
                                {processing ? 'Menyimpan...' : 'Simpan Lokasi'}
                            </Button>
                        </div>
                    </form>
                </PageCard>

                <PageCard title="Pratinjau Peta Kantor" noPadding className="lg:col-span-7">
                    {osmSrc ? (
                        <iframe
                            src={osmSrc}
                            title="Pratinjau lokasi kantor"
                            className="h-[360px] w-full bg-slate-100"
                        />
                    ) : (
                        <div className="flex h-[360px] items-center justify-center p-6 text-center text-xs text-slate-500">
                            Masukkan koordinat Latitude &amp; Longitude yang valid untuk melihat pratinjau peta.
                        </div>
                    )}
                </PageCard>
            </div>

            <ConfirmDialog
                open={showConfirm}
                onClose={() => setShowConfirm(false)}
                onConfirm={confirmSave}
                variant="primary"
                title="Simpan Lokasi Kantor?"
                confirmLabel="Ya, Simpan"
                message={
                    <p>
                        Titik absensi kantor akan diperbarui ke{' '}
                        <span className="font-mono font-semibold">
                            {data.latitude}, {data.longitude}
                        </span>{' '}
                        dengan radius <strong>{data.radius} meter</strong>.
                    </p>
                }
            />
        </AppLayout>
    );
}
