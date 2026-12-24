import { Head, router, usePage } from '@inertiajs/react';
import React, { useEffect, useRef, useState } from 'react';
import { Badge, Button, EmptyState, PageCard } from '@/components/ui';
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
    lat_masuk: string | null;
    long_masuk: string | null;
    jarak_masuk: number | null;
    foto_absensi_masuk: string | null;
    lat_pulang: string | null;
    long_pulang: string | null;
    jarak_pulang: number | null;
    foto_absensi_pulang: string | null;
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

function formatDuration(seconds: number | null): string {
    if (seconds === null || seconds === undefined) return '—';
    const abs = Math.abs(seconds);
    if (abs === 0) return 'Tepat waktu';
    const h = Math.floor(abs / 3600);
    const m = Math.floor((abs % 3600) / 60);
    if (h > 0) return `${h} jam ${m} mnt`;
    if (m > 0) return `${m} mnt`;
    return `${abs} dtk`;
}

export default function AbsensiProses({ shift, kantor, warning }: Props) {
    const page = usePage<{ flash?: { error?: string; success?: string } }>();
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
            showRiltToast('error', 'Pastikan lokasi GPS dan foto absensi sudah siap.');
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
                onSuccess: (nextPage) => {
                    const flash = (nextPage.props as { flash?: { error?: string; success?: string } })?.flash;
                    if (flash?.error) {
                        showRiltToast('error', flash.error);
                        return;
                    }
                    setPhoto(null);
                    showRiltToast(
                        'success',
                        flash?.success ||
                            (type === 'masuk' ? 'Absensi masuk berhasil.' : 'Absensi pulang berhasil.'),
                    );
                },
                onError: () => showRiltToast('error', 'Validasi absensi gagal. Periksa GPS dan foto.'),
                onFinish: () => setBusy(false),
            },
        );
    };

    const serverError = page.props.flash?.error;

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
                    <div className="rounded-xl border border-amber-300 bg-amber-50 p-3 text-xs text-amber-800 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
                        {warning}
                    </div>
                )}

                {serverError && (
                    <div className="rounded-xl border border-rose-300 bg-rose-50 p-3 text-xs text-rose-800 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200">
                        {serverError}
                    </div>
                )}

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <PageCard title="Informasi Shift & Lokasi">
                        {shift ? (
                            <div className="space-y-4 text-xs">
                                <div className="grid grid-cols-2 gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                                    <div>
                                        <div className="text-slate-500">Tanggal</div>
                                        <div className="font-semibold text-slate-900 dark:text-slate-100">
                                            {shift.tanggal}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Shift</div>
                                        <div className="font-semibold text-slate-900 dark:text-slate-100">
                                            {shift.nama_shift} ({shift.jam_masuk} - {shift.jam_pulang})
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Status Absensi</div>
                                        <div className="mt-0.5">
                                            <Badge
                                                variant={
                                                    shift.absensi_masuk && shift.absensi_pulang
                                                        ? 'success'
                                                        : shift.absensi_masuk
                                                          ? 'info'
                                                          : 'warning'
                                                }
                                            >
                                                {shift.absensi_masuk && shift.absensi_pulang
                                                    ? 'Lengkap'
                                                    : shift.absensi_masuk
                                                      ? 'Sudah Masuk'
                                                      : 'Belum Absen'}
                                            </Badge>
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-slate-500">Radius Kantor</div>
                                        <div className="font-semibold">{kantor.radius} meter</div>
                                    </div>
                                </div>

                                <div className="space-y-2 rounded-xl border border-slate-200 p-3.5 dark:border-slate-800">
                                    <div className="flex items-center justify-between">
                                        <span className="font-semibold text-slate-800 dark:text-slate-100">
                                            Status GPS
                                        </span>
                                        <Button size="sm" variant="secondary" onClick={requestLocation}>
                                            Refresh Lokasi
                                        </Button>
                                    </div>
                                    {geoError ? (
                                        <p className="text-rose-600 dark:text-rose-400">{geoError}</p>
                                    ) : coords ? (
                                        <div className="space-y-1.5">
                                            <div>
                                                Koordinat Anda:{' '}
                                                <span className="font-mono">
                                                    {coords.lat.toFixed(6)}, {coords.lng.toFixed(6)}
                                                </span>
                                            </div>
                                            <div>
                                                Jarak ke Kantor:{' '}
                                                <span className="font-semibold">{distance} m</span> (Maks:{' '}
                                                {kantor.radius} m)
                                            </div>
                                            <div className="flex flex-wrap items-center gap-2">
                                                <Badge variant={withinRadius ? 'success' : 'danger'}>
                                                    {withinRadius
                                                        ? 'Dalam Radius Kantor'
                                                        : 'Di Luar Radius Kantor'}
                                                </Badge>
                                                <a
                                                    href={`https://www.google.com/maps?q=${coords.lat},${coords.lng}`}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="font-medium text-brand hover:underline"
                                                >
                                                    Buka Peta ↗
                                                </a>
                                            </div>
                                        </div>
                                    ) : (
                                        <p className="text-slate-500">Mengambil lokasi GPS...</p>
                                    )}
                                </div>

                                <div className="flex flex-wrap items-center gap-2 pt-1">
                                    {!shift.absensi_masuk && (
                                        <Button
                                            variant="primary"
                                            loading={busy}
                                            disabled={busy || !coords || !photo || !withinRadius}
                                            onClick={() => submitAttendance('masuk')}
                                        >
                                            {busy ? 'Memproses...' : 'Absen Masuk'}
                                        </Button>
                                    )}
                                    {shift.absensi_masuk && !shift.absensi_pulang && (
                                        <Button
                                            variant="primary"
                                            loading={busy}
                                            disabled={busy || !coords || !photo || !withinRadius}
                                            onClick={() => submitAttendance('pulang')}
                                        >
                                            {busy ? 'Memproses...' : 'Absen Pulang'}
                                        </Button>
                                    )}
                                    {shift.absensi_masuk && shift.absensi_pulang && (
                                        <Badge variant="success">Absensi hari ini sudah lengkap</Badge>
                                    )}
                                </div>
                            </div>
                        ) : (
                            <EmptyState
                                title="Tidak ada jadwal shift"
                                description="Anda tidak memiliki jadwal shift untuk hari ini."
                            />
                        )}
                    </PageCard>

                    <PageCard title="Kamera / Foto Absensi">
                        <div className="space-y-3">
                            {photo ? (
                                <div className="space-y-2">
                                    <img
                                        src={photo}
                                        alt="Preview Foto Absensi"
                                        className="max-h-72 w-full rounded-xl border border-slate-200 object-cover dark:border-slate-700"
                                    />
                                    <Button variant="secondary" onClick={() => setPhoto(null)}>
                                        Ambil Ulang Foto
                                    </Button>
                                </div>
                            ) : (
                                <>
                                    <video
                                        ref={videoRef}
                                        autoPlay
                                        playsInline
                                        muted
                                        className={`max-h-72 w-full rounded-xl border border-slate-200 bg-black object-cover dark:border-slate-700 ${
                                            cameraReady ? '' : 'hidden'
                                        }`}
                                    />
                                    <canvas ref={canvasRef} className="hidden" />
                                    {cameraReady ? (
                                        <Button variant="primary" onClick={capturePhoto}>
                                            Ambil Foto
                                        </Button>
                                    ) : (
                                        <div className="space-y-2 rounded-xl border border-dashed border-slate-300 p-4 text-xs dark:border-slate-700">
                                            <p className="text-slate-500">
                                                Kamera tidak tersedia/diizinkan. Pilih foto dari perangkat:
                                            </p>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                capture="user"
                                                onChange={handleFileFallback}
                                                className="block w-full text-xs"
                                            />
                                        </div>
                                    )}
                                </>
                            )}
                        </div>
                    </PageCard>
                </div>

                {/* Recorded Attendance Cards (Masuk & Pulang) */}
                {shift && (shift.absensi_masuk || shift.absensi_pulang) && (
                    <div className="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <PageCard
                            title="Rekam Absensi Masuk"
                            badge={
                                shift.absensi_masuk ? (
                                    <Badge variant={(shift.telat ?? 0) > 0 ? 'warning' : 'success'}>
                                        {(shift.telat ?? 0) > 0
                                            ? `Telat ${formatDuration(shift.telat)}`
                                            : 'Tepat waktu'}
                                    </Badge>
                                ) : undefined
                            }
                        >
                            {shift.absensi_masuk ? (
                                <div className="flex flex-col gap-3 text-xs sm:flex-row">
                                    {shift.foto_absensi_masuk && (
                                        <img
                                            src={shift.foto_absensi_masuk}
                                            alt="Foto absensi masuk"
                                            className="h-28 w-28 shrink-0 rounded-lg border border-slate-200 object-cover dark:border-slate-700"
                                        />
                                    )}
                                    <div className="space-y-1">
                                        <div>Waktu: <strong className="font-mono">{shift.absensi_masuk}</strong></div>
                                        <div>Jarak: <strong>{shift.jarak_masuk !== null ? `${Math.round(shift.jarak_masuk)} m` : '—'}</strong></div>
                                        <div>
                                            Koordinat:{' '}
                                            <span className="font-mono">
                                                {shift.lat_masuk || '—'}, {shift.long_masuk || '—'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <p className="text-xs text-slate-500">Belum tercatat.</p>
                            )}
                        </PageCard>

                        <PageCard
                            title="Rekam Absensi Pulang"
                            badge={
                                shift.absensi_pulang ? (
                                    <Badge variant={(shift.pulang_cepat ?? 0) < 0 ? 'warning' : 'success'}>
                                        {(shift.pulang_cepat ?? 0) < 0
                                            ? `Lebih cepat ${formatDuration(shift.pulang_cepat)}`
                                            : 'Tepat waktu'}
                                    </Badge>
                                ) : undefined
                            }
                        >
                            {shift.absensi_pulang ? (
                                <div className="flex flex-col gap-3 text-xs sm:flex-row">
                                    {shift.foto_absensi_pulang && (
                                        <img
                                            src={shift.foto_absensi_pulang}
                                            alt="Foto absensi pulang"
                                            className="h-28 w-28 shrink-0 rounded-lg border border-slate-200 object-cover dark:border-slate-700"
                                        />
                                    )}
                                    <div className="space-y-1">
                                        <div>Waktu: <strong className="font-mono">{shift.absensi_pulang}</strong></div>
                                        <div>Jarak: <strong>{shift.jarak_pulang !== null ? `${Math.round(shift.jarak_pulang)} m` : '—'}</strong></div>
                                        <div>
                                            Koordinat:{' '}
                                            <span className="font-mono">
                                                {shift.lat_pulang || '—'}, {shift.long_pulang || '—'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <p className="text-xs text-slate-500">Belum tercatat.</p>
                            )}
                        </PageCard>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
