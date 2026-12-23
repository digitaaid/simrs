import { Head, router } from '@inertiajs/react';
import { FormEvent, useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    AlertTriangleIcon,
    CheckCircle2Icon,
    EyeIcon,
    PencilIcon,
    SearchIcon,
    SearchXIcon,
    XCircleIcon,
    XIcon,
} from '@/components/layout/Icons';
import { Badge } from '@/components/ui/Badge';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    FormField,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { Modal } from '@/components/ui/Modal';
import { PageCard } from '@/components/ui/PageCard';
import { Pagination, type PaginationLinkItem } from '@/components/ui/Pagination';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type UnitRow = {
    id: number;
    kode: string;
    nama: string;
    idorganization: string | null;
    idlocation: string | null;
};

type Props = {
    units: {
        data: UnitRow[];
        links: PaginationLinkItem[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: { search: string; filterSync: string };
    stats: { total: number; synced: number; unsynced: number };
};

type SyncResponse = {
    ok: boolean;
    code?: number;
    message: string;
    idlocation?: string | null;
};

type EditLocationForm = {
    unit_id: number;
    id: string;
    organization_id: string;
    identifier: string;
    name: string;
    description: string;
    status: 'active' | 'suspended' | 'inactive';
    physical_type_code: string;
    physical_type_display: string;
    phone: string;
    email: string;
    url: string;
    address: string;
    postalCode: string;
    province: string;
    city: string;
    district: string;
    village: string;
    rt: string;
    rw: string;
    longitude: number;
    latitude: number;
    altitude: number;
};

type UpdateLocationResponse = {
    ok?: boolean;
    code?: number;
    message?: string;
    errors?: Record<string, string[]>;
};

const PHYSICAL_TYPES = [
    { code: 'ro', display: 'Room' },
    { code: 'wa', display: 'Ward' },
    { code: 'bd', display: 'Bed' },
    { code: 'bu', display: 'Building' },
    { code: 'wi', display: 'Wing' },
    { code: 'lvl', display: 'Level' },
    { code: 'si', display: 'Site' },
] as const;

type LookupType = 'name' | 'id' | 'organization';

type LookupResponse = {
    ok: boolean;
    message: string;
    data: unknown;
};

type ParsedFhirLocation = {
    id: string;
    name: string;
    description: string | null;
    status: string | null;
    physicalType: string | null;
    organization: string | null;
    address: string | null;
    longitude: number | null;
    latitude: number | null;
    altitude: number | null;
};

type StatusFilter = 'all' | 'synced' | 'unsynced';

function isValidMapCoordinate(lat: number | null | undefined, lng: number | null | undefined): boolean {
    if (typeof lat !== 'number' || typeof lng !== 'number') {
        return false;
    }
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
        return false;
    }
    if (lat === 0 && lng === 0) {
        return false;
    }
    return lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180;
}

type LeafletMap = {
    setView: (latlng: [number, number], zoom?: number) => LeafletMap;
    on: (event: string, handler: (e: { latlng: { lat: number; lng: number } }) => void) => void;
    remove: () => void;
    invalidateSize: () => void;
};

type LeafletMarker = {
    setLatLng: (latlng: [number, number]) => LeafletMarker;
    on: (event: string, handler: () => void) => void;
    getLatLng: () => { lat: number; lng: number };
};

type LeafletLib = {
    map: (container: HTMLElement, options: { center: [number, number]; zoom: number }) => LeafletMap;
    tileLayer: (url: string, options: { attribution: string; maxZoom: number }) => { addTo: (map: LeafletMap) => void };
    marker: (latlng: [number, number], options: { draggable: boolean }) => LeafletMarker & { addTo: (map: LeafletMap) => LeafletMarker };
};

let leafletLoadPromise: Promise<LeafletLib> | null = null;

function ensureLeafletLoaded(): Promise<LeafletLib> {
    const win = window as unknown as { L?: LeafletLib };
    if (win.L) {
        return Promise.resolve(win.L);
    }

    if (leafletLoadPromise) {
        return leafletLoadPromise;
    }

    leafletLoadPromise = new Promise<LeafletLib>((resolve, reject) => {
        if (!document.getElementById('leaflet-css')) {
            const link = document.createElement('link');
            link.id = 'leaflet-css';
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(link);
        }

        const existingScript = document.getElementById('leaflet-js') as HTMLScriptElement | null;
        if (existingScript) {
            existingScript.addEventListener('load', () => {
                if (win.L) {
                    resolve(win.L);
                } else {
                    reject(new Error('Leaflet tidak tersedia.'));
                }
            });
            existingScript.addEventListener('error', () => reject(new Error('Gagal memuat Leaflet.')));
            return;
        }

        const script = document.createElement('script');
        script.id = 'leaflet-js';
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.async = true;
        script.onload = () => {
            if (win.L) {
                resolve(win.L);
            } else {
                reject(new Error('Leaflet tidak tersedia setelah dimuat.'));
            }
        };
        script.onerror = () => {
            leafletLoadPromise = null;
            reject(new Error('Gagal memuat peta interaktif Leaflet.'));
        };
        document.body.appendChild(script);
    });

    return leafletLoadPromise;
}

function LocationMapPreview({
    latitude,
    longitude,
    altitude,
    onChangeCoords,
    onUseMyLocation,
}: {
    latitude: number | null | undefined;
    longitude: number | null | undefined;
    altitude?: number | null | undefined;
    onChangeCoords?: (coords: { latitude: number; longitude: number }) => void;
    onUseMyLocation?: (coords: { latitude: number; longitude: number; altitude: number }) => void;
}) {
    const valid = isValidMapCoordinate(latitude, longitude);
    const [locating, setLocating] = useState(false);
    const [mapFailed, setMapFailed] = useState(false);
    const mapContainerRef = useRef<HTMLDivElement | null>(null);
    const mapInstanceRef = useRef<LeafletMap | null>(null);
    const markerRef = useRef<LeafletMarker | null>(null);
    const onChangeCoordsRef = useRef(onChangeCoords);
    onChangeCoordsRef.current = onChangeCoords;

    const looksSwapped =
        !valid &&
        typeof latitude === 'number' &&
        typeof longitude === 'number' &&
        Math.abs(latitude) > 90 &&
        Math.abs(longitude) <= 90;

    // Jika masih 0,0 atau belum diset, tampilkan peta default Indonesia (Jakarta)
    const displayLat = valid ? latitude! : looksSwapped ? longitude! : -6.2088;
    const displayLng = valid ? longitude! : looksSwapped ? latitude! : 106.8456;
    const delta = valid ? 0.004 : 0.08;
    const bbox = `${displayLng - delta}%2C${displayLat - delta}%2C${displayLng + delta}%2C${displayLat + delta}`;
    const osmUrl = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${displayLat}%2C${displayLng}`;
    const googleMapsUrl = `https://www.google.com/maps?q=${displayLat},${displayLng}`;
    const isInteractive = Boolean(onChangeCoords);

    useEffect(() => {
        if (!isInteractive || mapFailed || !mapContainerRef.current) {
            return;
        }

        let cancelled = false;
        void ensureLeafletLoaded()
            .then((L) => {
                if (cancelled || !mapContainerRef.current) {
                    return;
                }

                if (mapInstanceRef.current) {
                    return;
                }

                const initialZoom = valid ? 16 : 11;
                const map = L.map(mapContainerRef.current, {
                    center: [displayLat, displayLng],
                    zoom: initialZoom,
                });

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap',
                    maxZoom: 19,
                }).addTo(map);

                const marker = L.marker([displayLat, displayLng], { draggable: true }).addTo(map);

                marker.on('dragend', () => {
                    const pos = marker.getLatLng();
                    onChangeCoordsRef.current?.({
                        latitude: Number(pos.lat.toFixed(6)),
                        longitude: Number(pos.lng.toFixed(6)),
                    });
                });

                map.on('click', (e) => {
                    marker.setLatLng([e.latlng.lat, e.latlng.lng]);
                    onChangeCoordsRef.current?.({
                        latitude: Number(e.latlng.lat.toFixed(6)),
                        longitude: Number(e.latlng.lng.toFixed(6)),
                    });
                });

                mapInstanceRef.current = map;
                markerRef.current = marker;

                window.setTimeout(() => {
                    map.invalidateSize();
                }, 150);
            })
            .catch(() => {
                if (!cancelled) {
                    setMapFailed(true);
                }
            });

        return () => {
            cancelled = true;
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [isInteractive, mapFailed]);

    useEffect(() => {
        return () => {
            if (mapInstanceRef.current) {
                mapInstanceRef.current.remove();
                mapInstanceRef.current = null;
                markerRef.current = null;
            }
        };
    }, []);

    useEffect(() => {
        if (!mapInstanceRef.current || !markerRef.current) {
            return;
        }
        markerRef.current.setLatLng([displayLat, displayLng]);
        mapInstanceRef.current.setView([displayLat, displayLng]);
    }, [displayLat, displayLng]);

    const handleGetGps = () => {
        if (!onUseMyLocation || typeof navigator === 'undefined' || !navigator.geolocation) {
            showRiltToast('warning', 'Browser tidak mendukung pengambilan lokasi GPS.');
            return;
        }

        setLocating(true);
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                onUseMyLocation({
                    latitude: Number(pos.coords.latitude.toFixed(6)),
                    longitude: Number(pos.coords.longitude.toFixed(6)),
                    altitude: typeof pos.coords.altitude === 'number' ? Number(pos.coords.altitude.toFixed(1)) : 0,
                });
                showRiltToast('success', 'Koordinat lokasi saat ini berhasil diisi.');
                setLocating(false);
            },
            () => {
                showRiltToast('error', 'Gagal mengambil lokasi GPS. Pastikan izin lokasi browser aktif.');
                setLocating(false);
            },
            { enableHighAccuracy: true, timeout: 10000 },
        );
    };

    return (
        <div className="mt-3 overflow-hidden rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50/80 px-3 py-2 text-[11px] dark:border-slate-700 dark:bg-slate-800/60">
                <div className="flex flex-wrap items-center gap-2 font-mono text-slate-700 dark:text-slate-200">
                    <span className="inline-flex items-center gap-1 font-sans font-semibold text-teal-700 dark:text-teal-400">
                        <MapPinIcon className="h-3.5 w-3.5" />
                        Titik Peta
                    </span>
                    <span>Lat: {displayLat}</span>
                    <span className="text-slate-400">•</span>
                    <span>Lng: {displayLng}</span>
                    {typeof altitude === 'number' && Number.isFinite(altitude) && (
                        <>
                            <span className="text-slate-400">•</span>
                            <span>Alt: {altitude} m</span>
                        </>
                    )}
                </div>
                <div className="flex items-center gap-2.5 font-sans">
                    {onUseMyLocation && (
                        <button
                            type="button"
                            onClick={handleGetGps}
                            disabled={locating}
                            className="cursor-pointer font-medium text-teal-700 hover:underline disabled:opacity-50 dark:text-teal-400"
                        >
                            {locating ? 'Mengambil GPS...' : 'Gunakan Lokasi Saya'}
                        </button>
                    )}
                    <a
                        href={googleMapsUrl}
                        target="_blank"
                        rel="noreferrer"
                        className="font-medium text-brand hover:underline"
                    >
                        Buka di Google Maps ↗
                    </a>
                </div>
            </div>

            {isInteractive && !mapFailed && (
                <div className="border-b border-slate-200 bg-sky-50/70 px-3 py-1.5 text-[11px] text-sky-800 dark:border-slate-700 dark:bg-sky-950/30 dark:text-sky-300">
                    Geser tanda pin atau klik pada peta untuk mengubah Latitude & Longitude secara otomatis.
                </div>
            )}

            {!valid && (
                <div className="border-b border-amber-200 bg-amber-50/90 px-3 py-1.5 text-[11px] text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                    {looksSwapped
                        ? 'Koordinat tampak tertukar (Latitude harus -90 s/d 90, Longitude -180 s/d 180). Peta ditampilkan dengan posisi terkoreksi.'
                        : 'Koordinat tersimpan masih 0, 0 — peta menampilkan pin default (Jakarta). Geser pin, isi koordinat, atau klik "Gunakan Lokasi Saya".'}
                </div>
            )}

            {isInteractive && !mapFailed ? (
                <div ref={mapContainerRef} className="z-0 h-60 w-full" />
            ) : (
                <iframe
                    title={`Peta lokasi ${displayLat}, ${displayLng}`}
                    src={osmUrl}
                    className="h-56 w-full border-0"
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                />
            )}
        </div>
    );
}

function parseLocationResource(resource: Record<string, unknown>): ParsedFhirLocation | null {
    if (resource.resourceType !== 'Location' && typeof resource.id !== 'string') {
        return null;
    }

    const physicalObj = (resource.physicalType ?? null) as Record<string, unknown> | null;
    const codings = Array.isArray(physicalObj?.coding) ? physicalObj.coding : [];
    const firstCoding = (codings[0] ?? {}) as Record<string, unknown>;
    const physicalLabel =
        (typeof firstCoding.display === 'string' && firstCoding.display) ||
        (typeof firstCoding.code === 'string' && firstCoding.code) ||
        null;

    const managingObj = (resource.managingOrganization ?? null) as Record<string, unknown> | null;
    const managingRef = typeof managingObj?.reference === 'string' ? managingObj.reference : null;

    const addrObj = (resource.address ?? null) as Record<string, unknown> | null;
    const addrLines = Array.isArray(addrObj?.line)
        ? addrObj.line.filter((item): item is string => typeof item === 'string')
        : [];
    const city = typeof addrObj?.city === 'string' ? addrObj.city : '';
    const addressText = [...addrLines, city].filter(Boolean).join(', ') || null;

    const posObj = (resource.position ?? null) as Record<string, unknown> | null;

    return {
        id: typeof resource.id === 'string' ? resource.id : '-',
        name: typeof resource.name === 'string' ? resource.name : 'Nama tidak tersedia',
        description: typeof resource.description === 'string' ? resource.description : null,
        status: typeof resource.status === 'string' ? resource.status : null,
        physicalType: physicalLabel,
        organization: managingRef,
        address: addressText,
        longitude: typeof posObj?.longitude === 'number' ? posObj.longitude : null,
        latitude: typeof posObj?.latitude === 'number' ? posObj.latitude : null,
        altitude: typeof posObj?.altitude === 'number' ? posObj.altitude : null,
    };
}

function extractFhirLocations(payload: unknown): ParsedFhirLocation[] {
    if (!payload || typeof payload !== 'object') {
        return [];
    }

    const obj = payload as Record<string, unknown>;
    if (obj.resourceType === 'Location') {
        const parsed = parseLocationResource(obj);
        return parsed ? [parsed] : [];
    }

    if (obj.resourceType === 'Bundle' && Array.isArray(obj.entry)) {
        return obj.entry
            .map((entry) => {
                if (!entry || typeof entry !== 'object') {
                    return null;
                }
                const resource = (entry as Record<string, unknown>).resource;
                if (!resource || typeof resource !== 'object') {
                    return null;
                }
                return parseLocationResource(resource as Record<string, unknown>);
            })
            .filter((item): item is ParsedFhirLocation => item !== null);
    }

    return [];
}

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

function MapPinIcon({ className = 'h-5 w-5' }: { className?: string }) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={1.75}
            strokeLinecap="round"
            strokeLinejoin="round"
            className={className}
            aria-hidden="true"
        >
            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
            <circle cx="12" cy="10" r="3" />
        </svg>
    );
}

function SpinnerIcon({ className = 'h-3.5 w-3.5' }: { className?: string }) {
    return (
        <svg
            className={`animate-spin ${className}`}
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
            <path
                className="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"
            />
        </svg>
    );
}

function SyncIcon({ className = 'h-3.5 w-3.5' }: { className?: string }) {
    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={1.75}
            strokeLinecap="round"
            strokeLinejoin="round"
            className={className}
            aria-hidden="true"
        >
            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
            <path d="M16 16h5v5" />
        </svg>
    );
}

export default function LocationIndex({ units, filters, stats }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [filterSync, setFilterSync] = useState<StatusFilter>(
        filters.filterSync === 'synced' || filters.filterSync === 'unsynced' ? filters.filterSync : 'all',
    );
    const [isFiltering, setIsFiltering] = useState(false);
    const [syncingId, setSyncingId] = useState<number | null>(null);
    const [syncedIds, setSyncedIds] = useState<Record<number, string>>({});

    const [lookupType, setLookupType] = useState<LookupType>('name');
    const [lookupValue, setLookupValue] = useState('');
    const [lookupLoading, setLookupLoading] = useState(false);
    const [lookupError, setLookupError] = useState<string | null>(null);
    const [lookupResult, setLookupResult] = useState<{
        type: LookupType;
        query: string;
        response: LookupResponse;
    } | null>(null);

    const parsedLocations = useMemo(
        () => (lookupResult ? extractFhirLocations(lookupResult.response.data) : []),
        [lookupResult],
    );

    const [editModalOpen, setEditModalOpen] = useState(false);
    const [editLoading, setEditLoading] = useState(false);
    const [editSubmitting, setEditSubmitting] = useState(false);
    const [editError, setEditError] = useState<string | null>(null);
    const [editForm, setEditForm] = useState<EditLocationForm | null>(null);

    const syncPercent = stats.total > 0 ? Math.round((stats.synced / stats.total) * 1000) / 10 : 0;
    const hasActiveFilter = search.trim() !== '' || filterSync !== 'all';

    const applyFilter = useCallback((nextSearch: string, nextStatus: StatusFilter) => {
        router.get(
            '/rilt/satusehat/location',
            { search: nextSearch.trim(), filterSync: nextStatus },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setIsFiltering(true),
                onFinish: () => setIsFiltering(false),
            },
        );
    }, []);

    const handleFilterSubmit = (e: FormEvent) => {
        e.preventDefault();
        applyFilter(search, filterSync);
    };

    const handleStatusChange = (nextStatus: StatusFilter) => {
        setFilterSync(nextStatus);
        applyFilter(search, nextStatus);
    };

    const handleResetFilter = () => {
        setSearch('');
        setFilterSync('all');
        applyFilter('', 'all');
    };

    const performLookup = async (type: LookupType, rawValue: string) => {
        const value = rawValue.trim();
        if (type !== 'organization' && !value) {
            setLookupError(
                type === 'id'
                    ? 'Masukkan Location ID terlebih dahulu.'
                    : 'Masukkan nama ruangan / Location terlebih dahulu.',
            );
            return;
        }

        setLookupError(null);
        setLookupLoading(true);
        try {
            const res = await fetch('/rilt/satusehat/location/lookup', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ type, value }),
            });
            const data = (await res.json()) as LookupResponse;
            setLookupResult({ type, query: value || 'Organization Induk RS', response: data });
        } catch {
            setLookupError('Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setLookupLoading(false);
        }
    };

    const handleLookupSubmit = (e: FormEvent) => {
        e.preventDefault();
        void performLookup(lookupType, lookupValue);
    };

    const handleRowLookup = (unit: UnitRow) => {
        const effectiveId = syncedIds[unit.id] || unit.idlocation;
        if (effectiveId) {
            setLookupType('id');
            setLookupValue(effectiveId);
            void performLookup('id', effectiveId);
        } else {
            setLookupType('name');
            setLookupValue(unit.nama);
            void performLookup('name', unit.nama);
        }
    };

    const openEditModal = async (unit: UnitRow) => {
        setEditModalOpen(true);
        setEditLoading(true);
        setEditError(null);
        setEditForm(null);

        try {
            const res = await fetch(
                `/rilt/satusehat/location/edit-payload?id=${encodeURIComponent(String(unit.id))}`,
                {
                    headers: { Accept: 'application/json' },
                },
            );
            const payload = (await res.json()) as {
                ok?: boolean;
                message?: string;
                data?: EditLocationForm;
            };

            if (!res.ok || !payload.ok || !payload.data) {
                const msg = payload.message || 'Gagal memuat data Location.';
                setEditError(msg);
                showRiltToast('error', msg);
                return;
            }

            setEditForm(payload.data);
        } catch {
            const msg = 'Gagal menghubungi server untuk memuat data Location.';
            setEditError(msg);
            showRiltToast('error', msg);
        } finally {
            setEditLoading(false);
        }
    };

    const updateEditField = <K extends keyof EditLocationForm>(
        key: K,
        value: EditLocationForm[K],
    ) => {
        setEditForm((prev) => (prev ? { ...prev, [key]: value } : prev));
        if (editError) {
            setEditError(null);
        }
    };

    const handleEditSubmit = async (e: FormEvent) => {
        e.preventDefault();
        if (!editForm) {
            return;
        }

        setEditSubmitting(true);
        setEditError(null);
        try {
            const res = await fetch('/rilt/satusehat/location/update', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify(editForm),
            });
            const data = (await res.json()) as UpdateLocationResponse;

            if (res.ok && data.ok) {
                setEditModalOpen(false);
                setEditForm(null);
                showRiltToast(
                    'success',
                    data.message || `Location ${editForm.name} berhasil diperbarui.`,
                );
                router.reload({ only: ['units', 'stats'] });
                return;
            }

            const firstValidationError = data.errors
                ? Object.values(data.errors).flat()[0]
                : undefined;
            const msg =
                firstValidationError ||
                data.message ||
                'Gagal memperbarui Location di Satu Sehat.';
            setEditError(msg);
            showRiltToast('error', msg);
        } catch {
            const msg = 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.';
            setEditError(msg);
            showRiltToast('error', msg);
        } finally {
            setEditSubmitting(false);
        }
    };

    const syncLoc = async (unit: UnitRow) => {
        setSyncingId(unit.id);
        try {
            const res = await fetch('/rilt/satusehat/location/sync', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({ id: unit.id }),
            });
            const data = (await res.json()) as SyncResponse;

            if (data.ok) {
                if (data.idlocation) {
                    const newId = data.idlocation;
                    setSyncedIds((prev) => ({ ...prev, [unit.id]: newId }));
                }
                showRiltToast(
                    'success',
                    data.message || `Location unit ${unit.nama} berhasil disinkronkan.`,
                );
                router.reload({ only: ['units', 'stats'] });
                return;
            }

            showRiltToast('error', data.message || 'Gagal sinkronisasi Location.');
        } catch {
            showRiltToast('error', 'Gagal menghubungi server. Periksa koneksi jaringan lalu coba lagi.');
        } finally {
            setSyncingId(null);
        }
    };

    return (
        <AppLayout
            title="Satu Sehat - Location"
            subtitle="Sinkronisasi Location Unit / Ruangan ke Satu Sehat Kemenkes"
            breadcrumbs={[{ label: 'RILT', href: '/rilt' }, { label: 'Satu Sehat' }, { label: 'Location' }]}
        >
            <Head title="Satu Sehat - Location" />

            {/* Stat Cards (clickable quick filters) */}
            <div className="mb-4 grid gap-3 sm:grid-cols-3">
                <button
                    type="button"
                    onClick={() => handleStatusChange('all')}
                    className={`group flex cursor-pointer items-center justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'all'
                            ? 'border-brand bg-brand-soft/40 ring-1 ring-brand/30'
                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/70 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700'
                    }`}
                >
                    <div>
                        <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                            Total Unit
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
                            {stats.total.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Klik untuk tampilkan semua
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-200/80 dark:bg-slate-800 dark:text-slate-300">
                        <MapPinIcon className="h-5 w-5" />
                    </div>
                </button>

                <button
                    type="button"
                    onClick={() => handleStatusChange('synced')}
                    className={`group flex cursor-pointer flex-col justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'synced'
                            ? 'border-emerald-500 bg-emerald-50/70 ring-1 ring-emerald-500/30 dark:bg-emerald-950/30'
                            : 'border-slate-200 bg-white hover:border-emerald-300 hover:bg-emerald-50/30 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-800'
                    }`}
                >
                    <div className="flex w-full items-center justify-between gap-2">
                        <div>
                            <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                                Sudah Sync Location
                            </div>
                            <div className="mt-1 text-2xl font-bold tracking-tight text-emerald-700 dark:text-emerald-400">
                                {stats.synced.toLocaleString('id-ID')}
                            </div>
                        </div>
                        <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400">
                            <CheckCircle2Icon className="h-5 w-5" />
                        </div>
                    </div>
                    <div className="mt-2.5 w-full">
                        <div className="mb-1 flex items-center justify-between text-[11px]">
                            <span className="text-slate-500 dark:text-slate-400">Cakupan Sinkronisasi</span>
                            <span className="font-semibold text-emerald-700 dark:text-emerald-400">
                                {syncPercent.toLocaleString('id-ID')}%
                            </span>
                        </div>
                        <div className="h-1.5 w-full overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950/70">
                            <div
                                className="h-full rounded-full bg-emerald-600 transition-all duration-500 dark:bg-emerald-500"
                                style={{ width: `${Math.min(100, syncPercent)}%` }}
                            />
                        </div>
                    </div>
                </button>

                <button
                    type="button"
                    onClick={() => handleStatusChange('unsynced')}
                    className={`group flex cursor-pointer items-center justify-between rounded-xl border p-4 text-left shadow-xs transition ${
                        filterSync === 'unsynced'
                            ? 'border-amber-500 bg-amber-50/70 ring-1 ring-amber-500/30 dark:bg-amber-950/30'
                            : 'border-slate-200 bg-white hover:border-amber-300 hover:bg-amber-50/30 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-800'
                    }`}
                >
                    <div>
                        <div className="text-xs font-medium text-slate-500 dark:text-slate-400">
                            Belum Sync
                        </div>
                        <div className="mt-1 text-2xl font-bold tracking-tight text-amber-600 dark:text-amber-400">
                            {stats.unsynced.toLocaleString('id-ID')}
                        </div>
                        <div className="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                            Perlu pembuatan Location ID
                        </div>
                    </div>
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400">
                        <AlertTriangleIcon className="h-5 w-5" />
                    </div>
                </button>
            </div>

            {/* Quick Direct Lookup Card */}
            <PageCard
                className="mb-4"
                title="Cek Langsung ke Satu Sehat"
                subtitle="Lookup Location berdasarkan nama, Location ID, atau Organization ID"
                badge={<Badge variant="info">Live API</Badge>}
            >
                <form onSubmit={handleLookupSubmit} className="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <select
                        aria-label="Metode lookup Location"
                        className={`${riltInputClass} sm:w-52`}
                        value={lookupType}
                        onChange={(e) => {
                            setLookupType(e.target.value as LookupType);
                            setLookupError(null);
                        }}
                    >
                        <option value="name">Berdasarkan Nama</option>
                        <option value="id">Berdasarkan Location ID</option>
                        <option value="organization">Berdasarkan Organization ID</option>
                    </select>

                    <div className="relative flex-1 sm:max-w-sm">
                        <input
                            aria-label={
                                lookupType === 'id'
                                    ? 'Location ID'
                                    : lookupType === 'organization'
                                      ? 'Organization ID'
                                      : 'Nama Location'
                            }
                            className={`${riltInputClass} pr-8 ${lookupType !== 'name' ? 'font-mono' : ''}`}
                            value={lookupValue}
                            placeholder={
                                lookupType === 'id'
                                    ? 'Contoh: dc01c797-547a-4e4d-...'
                                    : lookupType === 'organization'
                                      ? 'Kosongkan untuk pakai Organization Induk RS'
                                      : 'Contoh: Ruang / Poliklinik'
                            }
                            onChange={(e) => {
                                setLookupValue(e.target.value);
                                if (lookupError) {
                                    setLookupError(null);
                                }
                            }}
                        />
                        {lookupValue && (
                            <button
                                type="button"
                                onClick={() => {
                                    setLookupValue('');
                                    setLookupError(null);
                                }}
                                aria-label="Bersihkan input lookup"
                                className="absolute top-1/2 right-2 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </button>
                        )}
                    </div>

                    <button type="submit" disabled={lookupLoading} className={riltButtonPrimaryClass}>
                        {lookupLoading ? <SpinnerIcon /> : <SearchIcon className="h-3.5 w-3.5" />}
                        {lookupLoading ? 'Mencari...' : 'Cek Satu Sehat'}
                    </button>
                </form>

                {lookupError && (
                    <div className="mt-2.5 flex items-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                        <XCircleIcon className="h-4 w-4 shrink-0" />
                        <span>{lookupError}</span>
                    </div>
                )}
            </PageCard>

            {/* Table Card */}
            <PageCard
                title="Data Location Unit"
                subtitle={`Menampilkan ${units.total.toLocaleString('id-ID')} unit sesuai filter`}
                noPadding
                actions={
                    <div className="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 dark:border-slate-700 dark:bg-slate-900">
                        {(
                            [
                                { value: 'all', label: 'Semua' },
                                { value: 'synced', label: 'Sudah Sync' },
                                { value: 'unsynced', label: 'Belum Sync' },
                            ] as const
                        ).map((tab) => (
                            <button
                                key={tab.value}
                                type="button"
                                onClick={() => handleStatusChange(tab.value)}
                                className={`cursor-pointer rounded-md px-2.5 py-1 text-[11px] font-medium transition ${
                                    filterSync === tab.value
                                        ? 'bg-brand text-white shadow-xs'
                                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
                                }`}
                            >
                                {tab.label}
                            </button>
                        ))}
                    </div>
                }
            >
                {/* Search Bar */}
                <form
                    onSubmit={handleFilterSubmit}
                    className="flex flex-wrap items-center gap-2 border-b border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div className="relative flex-1 sm:max-w-md">
                        <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                        <input
                            aria-label="Cari unit location"
                            className={`${riltInputClass} pl-8 pr-8`}
                            value={search}
                            placeholder="Cari kode unit, nama unit, atau Location ID..."
                            onChange={(e) => setSearch(e.target.value)}
                        />
                        {search && (
                            <button
                                type="button"
                                onClick={() => {
                                    setSearch('');
                                    applyFilter('', filterSync);
                                }}
                                aria-label="Hapus kata kunci pencarian"
                                className="absolute top-1/2 right-2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <XIcon className="h-3.5 w-3.5" />
                            </button>
                        )}
                    </div>

                    <button type="submit" disabled={isFiltering} className={riltButtonPrimaryClass}>
                        {isFiltering ? <SpinnerIcon /> : <SearchIcon className="h-3.5 w-3.5" />}
                        Cari
                    </button>

                    {hasActiveFilter && (
                        <button type="button" onClick={handleResetFilter} className={riltButtonSecondaryClass}>
                            Reset Filter
                        </button>
                    )}
                </form>

                {/* Table / Empty State */}
                {units.data.length === 0 ? (
                    <EmptyState
                        icon={<SearchXIcon className="h-5 w-5" />}
                        title="Unit tidak ditemukan"
                        description={
                            hasActiveFilter
                                ? 'Tidak ada data unit yang cocok dengan pencarian atau filter status saat ini.'
                                : 'Belum ada data unit yang tersimpan.'
                        }
                        action={
                            hasActiveFilter ? (
                                <button
                                    type="button"
                                    onClick={handleResetFilter}
                                    className={riltButtonSecondaryClass}
                                >
                                    Tampilkan Semua Unit
                                </button>
                            ) : undefined
                        }
                    />
                ) : (
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[760px] text-left text-xs">
                            <thead className="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 dark:bg-slate-800/70 dark:text-slate-400">
                                <tr>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Kode Unit
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Nama Unit
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Organization ID
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Aksi
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 font-semibold dark:border-slate-700">
                                        Location ID
                                    </th>
                                    <th className="border-b border-slate-200 px-4 py-2.5 text-center font-semibold dark:border-slate-700">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                                {units.data.map((u) => {
                                    const hasOrg = Boolean(u.idorganization && u.idorganization.trim() !== '');
                                    const effectiveId = syncedIds[u.id] || u.idlocation;
                                    const isSynced = Boolean(effectiveId && effectiveId.trim() !== '');
                                    const isRowSyncing = syncingId === u.id;

                                    return (
                                        <tr
                                            key={u.id}
                                            className="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40"
                                        >
                                            <td className="px-4 py-3 font-mono font-semibold text-slate-800 dark:text-slate-100">
                                                {u.kode}
                                            </td>
                                            <td className="px-4 py-3 font-semibold text-slate-800 dark:text-slate-100">
                                                {u.nama}
                                            </td>
                                            <td className="px-4 py-3">
                                                {hasOrg ? (
                                                    <span className="font-mono text-[11px] text-slate-600 dark:text-slate-300">
                                                        {u.idorganization}
                                                    </span>
                                                ) : (
                                                    <span className="text-[11px] text-rose-600 dark:text-rose-400">
                                                        Belum ada Org ID
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex items-center justify-start gap-1.5">
                                                    <button
                                                        type="button"
                                                        onClick={() => handleRowLookup(u)}
                                                        title={
                                                            isSynced
                                                                ? 'Lihat detail Location di Satu Sehat berdasarkan ID'
                                                                : 'Cari Location ini di Satu Sehat berdasarkan nama'
                                                        }
                                                        aria-label={
                                                            isSynced
                                                                ? 'Lihat detail Location di Satu Sehat berdasarkan ID'
                                                                : 'Cari Location ini di Satu Sehat berdasarkan nama'
                                                        }
                                                        className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                    >
                                                        <EyeIcon className="h-3.5 w-3.5" />
                                                    </button>
                                                    {isSynced && (
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                void openEditModal(u);
                                                            }}
                                                            title="Edit Location di Satu Sehat (PUT /Location/:id)"
                                                            aria-label="Edit Location di Satu Sehat"
                                                            className="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-sky-200 bg-sky-50 text-sky-700 transition hover:bg-sky-100 focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:outline-none dark:border-sky-800/70 dark:bg-sky-950/50 dark:text-sky-300 dark:hover:bg-sky-900/60"
                                                        >
                                                            <PencilIcon className="h-3.5 w-3.5" />
                                                        </button>
                                                    )}
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            void syncLoc(u);
                                                        }}
                                                        disabled={!hasOrg || isRowSyncing}
                                                        title={
                                                            hasOrg
                                                                ? isSynced
                                                                    ? 'Sinkronisasi ulang Location ID ke Satu Sehat'
                                                                    : 'Sinkronkan / Buat Location ID di Satu Sehat'
                                                                : 'Sinkronkan Organization ID terlebih dahulu sebelum membuat Location ID'
                                                        }
                                                        aria-label={
                                                            hasOrg
                                                                ? isSynced
                                                                    ? 'Sinkronisasi ulang Location ID ke Satu Sehat'
                                                                    : 'Sinkronkan / Buat Location ID di Satu Sehat'
                                                                : 'Sinkronkan Organization ID terlebih dahulu'
                                                        }
                                                        className={
                                                            isSynced
                                                                ? 'inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md border border-teal-200 bg-teal-50 text-teal-700 transition hover:bg-teal-100 focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 dark:border-teal-800/70 dark:bg-teal-950/50 dark:text-teal-300 dark:hover:bg-teal-900/60'
                                                                : 'inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-md bg-brand text-white transition hover:bg-brand-hover focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50'
                                                        }
                                                    >
                                                        {isRowSyncing ? (
                                                            <SpinnerIcon className="h-3.5 w-3.5" />
                                                        ) : (
                                                            <SyncIcon className="h-3.5 w-3.5" />
                                                        )}
                                                    </button>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {isSynced ? (
                                                    <div className="inline-flex items-center rounded-md border border-teal-200/80 bg-teal-50/70 px-2 py-0.5 font-mono text-[11px] font-medium text-teal-800 dark:border-teal-800/70 dark:bg-teal-950/40 dark:text-teal-300">
                                                        {effectiveId}
                                                    </div>
                                                ) : (
                                                    <span className="text-slate-400">—</span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-center">
                                                {isSynced ? (
                                                    <Badge variant="success">
                                                        <CheckCircle2Icon className="h-3 w-3" />
                                                        Tersinkron
                                                    </Badge>
                                                ) : hasOrg ? (
                                                    <Badge variant="warning">Belum Sync</Badge>
                                                ) : (
                                                    <Badge variant="danger">Butuh Org ID</Badge>
                                                )}
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                )}

                <Pagination
                    links={units.links}
                    from={units.from}
                    to={units.to}
                    total={units.total}
                />
            </PageCard>

            {/* Lookup Result Modal */}
            <Modal
                open={lookupResult !== null}
                onClose={() => setLookupResult(null)}
                title="Hasil Cek Location Satu Sehat"
                subtitle={
                    lookupResult
                        ? `${lookupResult.type === 'id' ? 'Location ID' : lookupResult.type === 'organization' ? 'Organization ID' : 'Nama'}: ${lookupResult.query}`
                        : undefined
                }
                size="lg"
                footer={
                    <button
                        type="button"
                        onClick={() => setLookupResult(null)}
                        className={riltButtonSecondaryClass}
                    >
                        Tutup
                    </button>
                }
            >
                {lookupResult && (
                    <div className="space-y-4">
                        <div
                            className={`flex items-start gap-2.5 rounded-lg border px-3.5 py-2.5 text-xs ${
                                lookupResult.response.ok
                                    ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300'
                                    : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300'
                            }`}
                        >
                            {lookupResult.response.ok ? (
                                <CheckCircle2Icon className="mt-0.5 h-4 w-4 shrink-0" />
                            ) : (
                                <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                            )}
                            <div>
                                <div className="font-semibold">
                                    {lookupResult.response.ok
                                        ? 'Koneksi & Lookup Berhasil'
                                        : 'Lookup Tidak Berhasil'}
                                </div>
                                <div className="mt-0.5">{lookupResult.response.message}</div>
                            </div>
                        </div>

                        {parsedLocations.length > 0 ? (
                            <div className="space-y-3">
                                {parsedLocations.map((loc, idx) => (
                                    <div
                                        key={`${loc.id}-${idx}`}
                                        className="rounded-xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700 dark:bg-slate-800/40"
                                    >
                                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2.5 dark:border-slate-700">
                                            <div>
                                                <div className="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                                    Location Satu Sehat
                                                </div>
                                                <div className="mt-0.5 text-sm font-bold text-slate-900 dark:text-slate-100">
                                                    {loc.name}
                                                </div>
                                            </div>
                                            {loc.status && (
                                                <Badge
                                                    variant={
                                                        loc.status === 'active'
                                                            ? 'success'
                                                            : loc.status === 'suspended'
                                                              ? 'warning'
                                                              : 'neutral'
                                                    }
                                                >
                                                    {loc.status}
                                                </Badge>
                                            )}
                                        </div>

                                        <dl className="mt-3 grid gap-3 text-xs sm:grid-cols-2">
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Location ID
                                                </dt>
                                                <dd className="mt-0.5 font-mono font-semibold text-teal-700 dark:text-teal-400">
                                                    {loc.id}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Tipe Fisik
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {loc.physicalType ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Managing Organization
                                                </dt>
                                                <dd className="mt-0.5 font-mono text-slate-800 dark:text-slate-200">
                                                    {loc.organization ?? '-'}
                                                </dd>
                                            </div>
                                            <div>
                                                <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                    Alamat
                                                </dt>
                                                <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                    {loc.address ?? '-'}
                                                </dd>
                                            </div>
                                            {loc.description && (
                                                <div className="sm:col-span-2">
                                                    <dt className="text-[11px] text-slate-500 dark:text-slate-400">
                                                        Deskripsi
                                                    </dt>
                                                    <dd className="mt-0.5 text-slate-800 dark:text-slate-200">
                                                        {loc.description}
                                                    </dd>
                                                </div>
                                            )}
                                        </dl>

                                        {isValidMapCoordinate(loc.latitude, loc.longitude) && (
                                            <LocationMapPreview
                                                latitude={loc.latitude}
                                                longitude={loc.longitude}
                                                altitude={loc.altitude}
                                            />
                                        )}
                                    </div>
                                ))}
                            </div>
                        ) : lookupResult.response.ok ? (
                            <EmptyState
                                className="rounded-lg border border-dashed border-slate-300 py-6 dark:border-slate-700"
                                title="Data location tidak ditemukan"
                                description="Server Satu Sehat tidak mengembalikan record location yang cocok."
                            />
                        ) : null}

                        <details className="rounded-lg border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
                            <summary className="cursor-pointer px-3.5 py-2 text-xs font-medium text-slate-600 select-none hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100">
                                Lihat Respon JSON Mentah (untuk kebutuhan teknis)
                            </summary>
                            <div className="border-t border-slate-200 p-3 dark:border-slate-700">
                                <pre className="max-h-72 overflow-auto rounded-lg bg-slate-50 p-3 font-mono text-[11px] break-words whitespace-pre-wrap text-slate-700 dark:bg-slate-950 dark:text-slate-300">
                                    {JSON.stringify(lookupResult.response, null, 2)}
                                </pre>
                            </div>
                        </details>
                    </div>
                )}
            </Modal>

            {/* Edit Location Modal */}
            <Modal
                open={editModalOpen}
                onClose={() => {
                    if (!editSubmitting) {
                        setEditModalOpen(false);
                        setEditError(null);
                    }
                }}
                title="Edit Location Satu Sehat"
                subtitle={
                    editForm
                        ? `PUT /Location/${editForm.id}`
                        : 'Memuat data Location dari Satu Sehat...'
                }
                size="xl"
                footer={
                    <>
                        <button
                            type="button"
                            disabled={editSubmitting}
                            onClick={() => {
                                setEditModalOpen(false);
                                setEditError(null);
                            }}
                            className={riltButtonSecondaryClass}
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="edit-satusehat-loc-form"
                            disabled={editLoading || editSubmitting || !editForm}
                            className={riltButtonPrimaryClass}
                        >
                            {editSubmitting ? (
                                <SpinnerIcon className="h-3.5 w-3.5" />
                            ) : (
                                <PencilIcon className="h-3.5 w-3.5" />
                            )}
                            {editSubmitting ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </button>
                    </>
                }
            >
                {editLoading ? (
                    <div className="flex flex-col items-center justify-center gap-2 py-10 text-xs text-slate-500 dark:text-slate-400">
                        <SpinnerIcon className="h-6 w-6 text-brand" />
                        <span>Memuat detail Location dari Satu Sehat...</span>
                    </div>
                ) : (
                    <form
                        id="edit-satusehat-loc-form"
                        onSubmit={(e) => {
                            void handleEditSubmit(e);
                        }}
                        className="space-y-4"
                    >
                        {editError && (
                            <div className="flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                                <XCircleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                                <span>{editError}</span>
                            </div>
                        )}

                        {editForm && (
                            <>
                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Informasi Utama Location
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                        <FormField label="Nama Ruangan / Location" htmlFor="loc-name" required>
                                            <input
                                                id="loc-name"
                                                className={riltInputClass}
                                                value={editForm.name}
                                                onChange={(e) => updateEditField('name', e.target.value)}
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Identifier" htmlFor="loc-identifier" required>
                                            <input
                                                id="loc-identifier"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.identifier}
                                                onChange={(e) => updateEditField('identifier', e.target.value)}
                                                required
                                            />
                                        </FormField>

                                        <FormField label="Status" htmlFor="loc-status" required>
                                            <select
                                                id="loc-status"
                                                className={riltInputClass}
                                                value={editForm.status}
                                                onChange={(e) =>
                                                    updateEditField(
                                                        'status',
                                                        e.target.value as EditLocationForm['status'],
                                                    )
                                                }
                                            >
                                                <option value="active">Active</option>
                                                <option value="suspended">Suspended</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </FormField>

                                        <div className="sm:col-span-2">
                                            <FormField label="Deskripsi" htmlFor="loc-description" required>
                                                <input
                                                    id="loc-description"
                                                    className={riltInputClass}
                                                    value={editForm.description}
                                                    onChange={(e) =>
                                                        updateEditField('description', e.target.value)
                                                    }
                                                    required
                                                />
                                            </FormField>
                                        </div>

                                        <FormField label="Tipe Fisik" htmlFor="loc-physical-type" required>
                                            <select
                                                id="loc-physical-type"
                                                className={riltInputClass}
                                                value={editForm.physical_type_code}
                                                onChange={(e) => {
                                                    const selected = PHYSICAL_TYPES.find(
                                                        (t) => t.code === e.target.value,
                                                    );
                                                    setEditForm((prev) =>
                                                        prev
                                                            ? {
                                                                  ...prev,
                                                                  physical_type_code: e.target.value,
                                                                  physical_type_display:
                                                                      selected?.display ?? e.target.value,
                                                              }
                                                            : prev,
                                                    );
                                                }}
                                            >
                                                {PHYSICAL_TYPES.map((t) => (
                                                    <option key={t.code} value={t.code}>
                                                        {t.display} ({t.code})
                                                    </option>
                                                ))}
                                            </select>
                                        </FormField>

                                        <div className="sm:col-span-2 lg:col-span-3">
                                            <FormField
                                                label="Managing Organization ID"
                                                htmlFor="loc-org-id"
                                                required
                                            >
                                                <input
                                                    id="loc-org-id"
                                                    className={`${riltInputClass} font-mono`}
                                                    value={editForm.organization_id}
                                                    onChange={(e) =>
                                                        updateEditField('organization_id', e.target.value)
                                                    }
                                                    required
                                                />
                                            </FormField>
                                        </div>
                                    </div>
                                </div>

                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Kontak (Telecom) & Koordinat (Position)
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-3">
                                        <FormField label="Telepon" htmlFor="loc-phone" required>
                                            <input
                                                id="loc-phone"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.phone}
                                                onChange={(e) => updateEditField('phone', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Email" htmlFor="loc-email" required>
                                            <input
                                                id="loc-email"
                                                type="email"
                                                className={riltInputClass}
                                                value={editForm.email}
                                                onChange={(e) => updateEditField('email', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Website / URL" htmlFor="loc-url" required>
                                            <input
                                                id="loc-url"
                                                className={riltInputClass}
                                                value={editForm.url}
                                                onChange={(e) => updateEditField('url', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Longitude" htmlFor="loc-lng">
                                            <input
                                                id="loc-lng"
                                                type="number"
                                                step="any"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.longitude}
                                                onChange={(e) =>
                                                    updateEditField('longitude', Number(e.target.value) || 0)
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Latitude" htmlFor="loc-lat">
                                            <input
                                                id="loc-lat"
                                                type="number"
                                                step="any"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.latitude}
                                                onChange={(e) =>
                                                    updateEditField('latitude', Number(e.target.value) || 0)
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Altitude" htmlFor="loc-alt">
                                            <input
                                                id="loc-alt"
                                                type="number"
                                                step="any"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.altitude}
                                                onChange={(e) =>
                                                    updateEditField('altitude', Number(e.target.value) || 0)
                                                }
                                            />
                                        </FormField>
                                    </div>

                                    <LocationMapPreview
                                        latitude={editForm.latitude}
                                        longitude={editForm.longitude}
                                        altitude={editForm.altitude}
                                        onChangeCoords={({ latitude, longitude }) => {
                                            setEditForm((prev) =>
                                                prev ? { ...prev, latitude, longitude } : prev,
                                            );
                                        }}
                                        onUseMyLocation={({ latitude, longitude, altitude }) => {
                                            setEditForm((prev) =>
                                                prev
                                                    ? { ...prev, latitude, longitude, altitude }
                                                    : prev,
                                            );
                                        }}
                                    />
                                </div>

                                <div className="rounded-xl border border-slate-200 bg-slate-50/60 p-3.5 dark:border-slate-700 dark:bg-slate-800/30">
                                    <h4 className="mb-3 text-xs font-semibold text-slate-800 dark:text-slate-100">
                                        Alamat & Kode Wilayah Kemendagri
                                    </h4>
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        <div className="sm:col-span-2 lg:col-span-3">
                                            <FormField label="Alamat" htmlFor="loc-address" required>
                                                <input
                                                    id="loc-address"
                                                    className={riltInputClass}
                                                    value={editForm.address}
                                                    onChange={(e) =>
                                                        updateEditField('address', e.target.value)
                                                    }
                                                    required
                                                />
                                            </FormField>
                                        </div>
                                        <FormField label="Kode Pos" htmlFor="loc-postal" required>
                                            <input
                                                id="loc-postal"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.postalCode}
                                                onChange={(e) =>
                                                    updateEditField('postalCode', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Provinsi" htmlFor="loc-province" required>
                                            <input
                                                id="loc-province"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.province}
                                                onChange={(e) =>
                                                    updateEditField('province', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kab/Kota" htmlFor="loc-city" required>
                                            <input
                                                id="loc-city"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.city}
                                                onChange={(e) => updateEditField('city', e.target.value)}
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kecamatan" htmlFor="loc-district" required>
                                            <input
                                                id="loc-district"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.district}
                                                onChange={(e) =>
                                                    updateEditField('district', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                        <FormField label="Kode Kel/Desa" htmlFor="loc-village" required>
                                            <input
                                                id="loc-village"
                                                className={`${riltInputClass} font-mono`}
                                                value={editForm.village}
                                                onChange={(e) =>
                                                    updateEditField('village', e.target.value)
                                                }
                                                required
                                            />
                                        </FormField>
                                    </div>
                                </div>
                            </>
                        )}
                    </form>
                )}
            </Modal>
        </AppLayout>
    );
}
