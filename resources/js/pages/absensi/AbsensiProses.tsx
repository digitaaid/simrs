import { Head, router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface ShiftInfo {
    id: number;
    tanggal: string;
    nama_shift: string;
    jam_masuk: string;
    jam_pulang: string;
    absensi_masuk: string | null;
    absensi_pulang: string | null;
    status_absen: string | null;
    telat: number | null;
    pulang_cepat: number | null;
}

interface Props {
    shift: ShiftInfo | null;
    kantor: { latitude: number; longitude: number; radius: number };
    warning: string | null;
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

export default function AbsensiProses({ shift, kantor, warning }: Props) {
    const videoRef = useRef<HTMLVideoElement | null>(null);
    const canvasRef = useRef<HTMLCanvasElement | null>(null);
    const [coords, setCoords] = useState<{ lat: number; lng: number } | null>(null);
    const [geoError, setGeoError] = useState<string | null>(null);
    const [photo, setPhoto] = useState<string | null>(null);
    const [cameraReady, setCameraReady] = useState(false);
    const [busy, setBusy] = useState(false);

    const requestLocation = () => {
        if (!navigator.geolocation) {
            setGeoError('Browser tidak mendukung Geolocation.');
            return;
        }
        setGeoError(null);
        navigator.geolocation.getCurrentPosition(
            (pos) => setCoords({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            (err) => setGeoError(`Gagal mendapatkan lokasi: ${err.message}`),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    };

    useEffect(() => {
        requestLocation();

        let stream: MediaStream | null = null;
        if (navigator.mediaDevices?.getUserMedia) {
            navigator.mediaDevices
                .getUserMedia({ video: { facingMode: 'user' } })
                .then((s) => {
                    stream = s;
                    if (videoRef.current) {
                        videoRef.current.srcObject = s;
                        setCameraReady(true);
                    }
                })
                .catch(() => setCameraReady(false));
        }

        return () => {
            stream?.getTracks().forEach((t) => t.stop());
        };
    }, []);

    const capturePhoto = () => {
        if (!videoRef.current || !canvasRef.current) return;
        const video = videoRef.current;
        const canvas = canvasRef.current;
        canvas.width = video.videoWidth || 480;
        canvas.height = video.videoHeight || 360;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        setPhoto(canvas.toDataURL('image/png'));
    };

    const handleFileFallback = (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => setPhoto(typeof reader.result === 'string' ? reader.result : null);
        reader.readAsDataURL(file);
    };

    const distance = coords
        ? Math.round(haversineMeters(coords.lat, coords.lng, kantor.latitude, kantor.longitude))
        : null;
    const withinRadius = distance !== null && distance <= kantor.radius;

    const submitAttendance = (type: 'masuk' | 'pulang') => {
        if (!shift || !coords || !photo) {
            showRiltToast('Pastikan lokasi GPS dan foto absensi sudah siap.', 'error');
            return;
        }
        setBusy(true);
        router.post(
            `/rilt/absensi-proses/${shift.id}/${type}`,
            {
                latitude: coords.lat,
                longitude: coords.lng,
                foto_absensi: photo,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setPhoto(null);
                    showRiltToast(
                        type === 'masuk' ? 'Absensi masuk berhasil.' : 'Absensi pulang berhasil.',
                        'success',
                    );
                },
                onFinish: () => setBusy(false),
            },
        );
    };

    return (
        <AppLayout
            title="Proses Absensi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Absensi' },
                { label: 'Proses Absensi' },
            ]}
        >
            <Head title="Proses Absensi" />
            <div className="space-y-4">
                {warning && (
                    <div className="rounded border border-amber-300 bg-amber-50 p-3 text-sm text-amber-800">
                        {warning}
                    </div>
                )}

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title="Informasi Shift & Lokasi">
                        {shift ? (
                            <div className="space-y-3 text-sm">
                                <div className="grid grid-cols-2 gap-2 rounded border bg-slate-50 p-3 dark:bg-slate-800">
                                    <div>
                                        <div className="text-xs text-slate-500">Tanggal</div>
                                        <div className="font-semibold">{shift.tanggal}</div>
                                    </div>
                                    <div>
                                        <div className="text-xs text-slate-500">Shift</div>
                                        <div className="font-semibold">
                                            {shift.nama_shift} ({shift.jam_masuk} - {shift.jam_pulang})
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-xs text-slate-500">Absen Masuk</div>
                                        <div className="font-mono text-xs">{shift.absensi_masuk || 'Belum'}</div>
                                    </div>
                                    <div>
                                        <div className="text-xs text-slate-500">Absen Pulang</div>
                                        <div className="font-mono text-xs">{shift.absensi_pulang || 'Belum'}</div>
                                    </div>
                                </div>

                                <div className="rounded border p-3">
                                    <div className="mb-2 flex items-center justify-between">
                                        <span className="font-medium">Status GPS</span>
                                        <button
                                            type="button"
                                            onClick={requestLocation}
                                            className={riltButtonSecondaryClass}
                                        >
                                            Refresh Lokasi
                                        </button>
                                    </div>
                                    {geoError ? (
                                        <p className="text-xs text-red-600">{geoError}</p>
                                    ) : coords ? (
                                        <div className="space-y-1 text-xs">
                                            <div>
                                                Koordinat Anda: <span className="font-mono">{coords.lat.toFixed(6)}, {coords.lng.toFixed(6)}</span>
                                            </div>
                                            <div>
                                                Jarak ke Kantor: <span className="font-semibold">{distance} m</span> (Maks: {kantor.radius} m)
                                            </div>
                                            <div>
                                                Status:{' '}
                                                <span
                                                    className={`font-semibold ${
                                                        withinRadius ? 'text-emerald-600' : 'text-red-600'
                                                    }`}
                                                >
                                                    {withinRadius ? 'Dalam Radius Kantor' : 'Di Luar Radius Kantor'}
                                                </span>
                                            </div>
                                        </div>
                                    ) : (
                                        <p className="text-xs text-slate-500">Mengambil lokasi GPS...</p>
                                    )}
                                </div>

                                <div className="flex flex-wrap gap-2 pt-2">
                                    {!shift.absensi_masuk && (
                                        <button
                                            type="button"
                                            disabled={busy || !coords || !photo || !withinRadius}
                                            onClick={() => submitAttendance('masuk')}
                                            className={riltButtonPrimaryClass}
                                        >
                                            {busy ? 'Memproses...' : 'Absen Masuk'}
                                        </button>
                                    )}
                                    {shift.absensi_masuk && !shift.absensi_pulang && (
                                        <button
                                            type="button"
                                            disabled={busy || !coords || !photo || !withinRadius}
                                            onClick={() => submitAttendance('pulang')}
                                            className={riltButtonPrimaryClass}
                                        >
                                            {busy ? 'Memproses...' : 'Absen Pulang'}
                                        </button>
                                    )}
                                    {shift.absensi_masuk && shift.absensi_pulang && (
                                        <span className="rounded bg-emerald-100 px-3 py-1.5 text-xs font-medium text-emerald-700">
                                            Absensi hari ini sudah lengkap.
                                        </span>
                                    )}
                                </div>
                            </div>
                        ) : (
                            <p className="text-sm text-slate-500">
                                Anda tidak memiliki jadwal shift untuk hari ini.
                            </p>
                        )}
                    </PageCard>

                    <PageCard title="Kamera / Foto Absensi">
                        <div className="space-y-3">
                            {photo ? (
                                <div className="space-y-2">
                                    <img
                                        src={photo}
                                        alt="Preview Foto Absensi"
                                        className="max-h-72 w-full rounded border object-cover"
                                    />
                                    <button
                                        type="button"
                                        onClick={() => setPhoto(null)}
                                        className={riltButtonSecondaryClass}
                                    >
                                        Ambil Ulang Foto
                                    </button>
                                </div>
                            ) : (
                                <>
                                    <video
                                        ref={videoRef}
                                        autoPlay
                                        playsInline
                                        muted
                                        className={`max-h-72 w-full rounded border bg-black object-cover ${
                                            cameraReady ? '' : 'hidden'
                                        }`}
                                    />
                                    <canvas ref={canvasRef} className="hidden" />
                                    {cameraReady ? (
                                        <button
                                            type="button"
                                            onClick={capturePhoto}
                                            className={riltButtonPrimaryClass}
                                        >
                                            Ambil Foto
                                        </button>
                                    ) : (
                                        <div className="space-y-2">
                                            <p className="text-xs text-slate-500">
                                                Kamera tidak tersedia/diizinkan. Pilih foto dari perangkat:
                                            </p>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                capture="user"
                                                onChange={handleFileFallback}
                                                className="block w-full text-sm"
                                            />
                                        </div>
                                    )}
                                </>
                            )}
                        </div>
                    </PageCard>
                </div>
            </div>
        </AppLayout>
    );
}
