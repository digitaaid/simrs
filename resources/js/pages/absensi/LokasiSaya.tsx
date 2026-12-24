import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { Badge, Button, PageCard } from '@/components/ui';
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
    const [loading, setLoading] = useState(false);

    const refresh = () => {
        if (!navigator.geolocation) {
            setError('Browser tidak mendukung Geolocation.');
            return;
        }
        setError(null);
        setLoading(true);
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setCoords({ lat: pos.coords.latitude, lng: pos.coords.longitude });
                setLoading(false);
            },
            (err) => {
                setError(`Gagal mendapatkan lokasi: ${err.message}`);
                setLoading(false);
            },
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

    const mapLat = coords?.lat ?? kantor.latitude;
    const mapLng = coords?.lng ?? kantor.longitude;
    const delta = 0.004;
    const osmSrc = `https://www.openstreetmap.org/export/embed.html?bbox=${mapLng - delta}%2C${mapLat - delta}%2C${mapLng + delta}%2C${mapLat + delta}&layer=mapnik&marker=${mapLat}%2C${mapLng}`;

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

            <div className="space-y-4">
                <PageCard
                    title="Informasi Koordinat GPS Saya"
                    subtitle="Periksa apakah posisi GPS Anda saat ini berada dalam radius absensi kantor."
                    actions={
                        <Button size="sm" variant="secondary" loading={loading} onClick={refresh}>
                            Refresh GPS
                        </Button>
                    }
                >
                    <div className="grid grid-cols-1 gap-4 text-xs md:grid-cols-2">
                        <div className="space-y-2 rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                            <div className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Lokasi Kantor
                            </div>
                            <div>Latitude: <span className="font-mono">{kantor.latitude}</span></div>
                            <div>Longitude: <span className="font-mono">{kantor.longitude}</span></div>
                            <div>Radius Maksimal: <span className="font-semibold">{kantor.radius} meter</span></div>
                            <a
                                href={`https://www.google.com/maps?q=${kantor.latitude},${kantor.longitude}`}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-block pt-1 font-medium text-brand hover:underline"
                            >
                                Lihat Kantor di Google Maps ↗
                            </a>
                        </div>

                        <div className="space-y-2 rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <div className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                Lokasi Anda Saat Ini
                            </div>
                            {error ? (
                                <p className="text-rose-600 dark:text-rose-400">{error}</p>
                            ) : coords ? (
                                <>
                                    <div>Latitude: <span className="font-mono">{coords.lat.toFixed(6)}</span></div>
                                    <div>Longitude: <span className="font-mono">{coords.lng.toFixed(6)}</span></div>
                                    <div>
                                        Jarak ke Kantor: <span className="font-semibold">{distance} meter</span>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2 pt-1">
                                        <Badge variant={inside ? 'success' : 'danger'}>
                                            {inside ? 'Dalam Radius Absensi' : 'Di Luar Radius Absensi'}
                                        </Badge>
                                        <a
                                            href={`https://www.google.com/maps?q=${coords.lat},${coords.lng}`}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="font-medium text-brand hover:underline"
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

                <PageCard title="Peta Lokasi" noPadding>
                    <iframe
                        src={osmSrc}
                        title="Peta lokasi absensi"
                        className="h-[380px] w-full bg-slate-100"
                    />
                </PageCard>
            </div>
        </AppLayout>
    );
}
