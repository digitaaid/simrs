import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { riltButtonSecondaryClass } from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';

interface Props {
    kantor: { latitude: number; longitude: number; radius: number };
}

function haversineMeters(lat1: number, lon1: number, lat2: number, lon2: number): number {
    const R = 6371000;
    const dLat = ((lat2 - lat1) * Math.PI) / 180;
    const dLon = ((lon2 - lon1) * Math.PI) / 180;
    const a =
        Math.sin(dLat / 2) ** 2 +
        Math.cos((lat1 * Math.PI) / 180) *
            Math.cos((lat2 * Math.PI) / 180) *
            Math.sin(dLon / 2) ** 2;
    return 2 * R * Math.asin(Math.min(1, Math.sqrt(a)));
}

export default function LokasiSaya({ kantor }: Props) {
    const [coords, setCoords] = useState<{ lat: number; lng: number } | null>(null);
    const [error, setError] = useState<string | null>(null);

    const refresh = () => {
        if (!navigator.geolocation) {
            setError('Browser tidak mendukung Geolocation.');
            return;
        }
        setError(null);
        navigator.geolocation.getCurrentPosition(
            (pos) => setCoords({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            (err) => setError(`Gagal mendapatkan lokasi: ${err.message}`),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    };

    useEffect(() => {
        refresh();
    }, []);

    const distance = coords
        ? Math.round(haversineMeters(coords.lat, coords.lng, kantor.latitude, kantor.longitude))
        : null;
    const inside = distance !== null && distance <= kantor.radius;

    return (
        <AppLayout
            title="Lokasi Saya"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Lokasi Saya' },
            ]}
        >
            <Head title="Lokasi Saya" />
            <PageCard
                title="Informasi Koordinat GPS Saya"
                actions={
                    <button type="button" onClick={refresh} className={riltButtonSecondaryClass}>
                        Refresh GPS
                    </button>
                }
            >
                <div className="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                    <div className="space-y-2 rounded border p-4">
                        <div className="font-semibold text-slate-700 dark:text-slate-200">Lokasi Kantor</div>
                        <div>Latitude: <span className="font-mono">{kantor.latitude}</span></div>
                        <div>Longitude: <span className="font-mono">{kantor.longitude}</span></div>
                        <div>Radius Maksimal: <span className="font-semibold">{kantor.radius} meter</span></div>
                    </div>

                    <div className="space-y-2 rounded border p-4">
                        <div className="font-semibold text-slate-700 dark:text-slate-200">Lokasi Anda Saat Ini</div>
                        {error ? (
                            <p className="text-red-600">{error}</p>
                        ) : coords ? (
                            <>
                                <div>Latitude: <span className="font-mono">{coords.lat.toFixed(6)}</span></div>
                                <div>Longitude: <span className="font-mono">{coords.lng.toFixed(6)}</span></div>
                                <div>Jarak ke Kantor: <span className="font-semibold">{distance} meter</span></div>
                                <div>
                                    Status:{' '}
                                    <span
                                        className={`inline-flex rounded-full px-2 py-0.5 text-xs font-medium ${
                                            inside
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-red-100 text-red-700'
                                        }`}
                                    >
                                        {inside ? 'Dalam Radius Absensi' : 'Di Luar Radius Absensi'}
                                    </span>
                                </div>
                                <div className="pt-2">
                                    <a
                                        href={`https://www.google.com/maps?q=${coords.lat},${coords.lng}`}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="text-xs font-medium text-blue-600 hover:underline"
                                    >
                                        Buka di Google Maps ↗
                                    </a>
                                </div>
                            </>
                        ) : (
                            <p className="text-slate-500">Memuat koordinat GPS...</p>
                        )}
                    </div>
                </div>
            </PageCard>
        </AppLayout>
    );
}
