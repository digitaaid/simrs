import { useCallback, useEffect, useRef, useState } from 'react';
import {
    type DisplayBaseProps,
    formatQueueNumber,
    QueueDisplayShell,
    QueueHeroCard,
    QueueWaitingCard,
} from '@/components/antrian/QueueDisplayShell';
import { useQueueAudio } from '@/hooks/useQueueAudio';

interface PoliklinikQueueItem {
    kodebooking?: string;
    nomorantrean?: string;
    nama?: string;
    namapoli?: string;
}

interface DisplayNomorPayload {
    pendaftaran?: string;
    pendaftaranhuruf?: string;
    pendaftarankodebooking?: string;
    pendaftaranstatus?: string | number;
    pendaftaranpoli?: string;
    pendaftaranmenunggu?: number;
    pendaftaranselanjutnya?: Record<string, string>;
    poliklinik?: string;
    poliklinikhuruf?: string;
    poliklinikkode?: string;
    polikliniknama?: string;
    poliklinikpoli?: string;
    poliklinikkodebooking?: string;
    poliklinikstatus?: string | number;
    poliklinikmenunggu?: number;
    poliklinikselanjutnya?: PoliklinikQueueItem[] | Record<string, PoliklinikQueueItem>;
    totalantrian?: number;
    selesaiantrian?: number;
}

const POLL_INTERVAL_MS = 3000;
const AUTO_RELOAD_MS = 1000 * 60 * 3;
const MAX_CONSECUTIVE_ERRORS = 3;

export default function DisplayAntrian({
    clinicTitle,
    logoUrl,
    infoImageUrl,
    videoUrl,
    mjknImageUrl,
    rekamanBaseUrl,
    theme,
    displayUrl,
    updateUrl,
}: DisplayBaseProps) {
    const [data, setData] = useState<DisplayNomorPayload>({});
    const [isConnected, setIsConnected] = useState(true);
    const [callingPendaftaran, setCallingPendaftaran] = useState(false);
    const [callingPoliklinik, setCallingPoliklinik] = useState(false);

    const lastPendaftaranRef = useRef<string | null>(null);
    const lastPoliklinikRef = useRef<string | null>(null);
    const consecutiveErrorsRef = useRef(0);
    const pendaftaranTimerRef = useRef<number | null>(null);
    const poliklinikTimerRef = useRef<number | null>(null);

    const { bellRef, soundEnabled, unlockAudio, toggleSound, enqueueCall } = useQueueAudio(
        rekamanBaseUrl,
        'display_antrian_sound_simrs',
    );

    const triggerPulse = useCallback((target: 'pendaftaran' | 'poliklinik') => {
        if (target === 'pendaftaran') {
            setCallingPendaftaran(false);
            window.requestAnimationFrame(() => setCallingPendaftaran(true));
            if (pendaftaranTimerRef.current) {
                window.clearTimeout(pendaftaranTimerRef.current);
            }
            pendaftaranTimerRef.current = window.setTimeout(() => setCallingPendaftaran(false), 6000);
        } else {
            setCallingPoliklinik(false);
            window.requestAnimationFrame(() => setCallingPoliklinik(true));
            if (poliklinikTimerRef.current) {
                window.clearTimeout(poliklinikTimerRef.current);
            }
            poliklinikTimerRef.current = window.setTimeout(() => setCallingPoliklinik(false), 6000);
        }
    }, []);

    const markCalledAndAnnounce = useCallback(
        (kodebooking: string, huruf: string | undefined, angka: string | undefined, tujuan: 'pendaftaran' | 'poliklinik', kodepoli?: string) => {
            const url = new URL(updateUrl, window.location.origin);
            url.searchParams.set('kodebooking', kodebooking);
            fetch(url.toString(), { headers: { Accept: 'application/json' } })
                .then((res) => {
                    if (!res.ok) {
                        return;
                    }
                    triggerPulse(tujuan);
                    if (angka && angka !== '-') {
                        enqueueCall({
                            huruf: huruf ?? null,
                            angka,
                            tujuan,
                            kodepoli: kodepoli ?? null,
                        });
                    }
                })
                .catch(() => {});
        },
        [enqueueCall, triggerPulse, updateUrl],
    );

    useEffect(() => {
        let isMounted = true;

        const fetchData = async () => {
            const controller = new AbortController();
            const timeoutId = window.setTimeout(() => controller.abort(), 5000);
            try {
                const res = await fetch(displayUrl, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                const json = (await res.json()) as { response?: DisplayNomorPayload };
                if (!isMounted) {
                    return;
                }

                consecutiveErrorsRef.current = 0;
                setIsConnected(true);

                const d = json.response ?? {};
                setData(d);

                const pendaftaranNum = formatQueueNumber(d.pendaftaranhuruf, d.pendaftaran);
                const poliklinikNum = formatQueueNumber(d.poliklinikhuruf, d.poliklinik);

                if (
                    Number(d.pendaftaranstatus) === 0 &&
                    d.pendaftarankodebooking &&
                    d.pendaftarankodebooking !== '-'
                ) {
                    markCalledAndAnnounce(
                        d.pendaftarankodebooking,
                        d.pendaftaranhuruf,
                        d.pendaftaran,
                        'pendaftaran',
                    );
                } else if (
                    lastPendaftaranRef.current !== null &&
                    pendaftaranNum !== lastPendaftaranRef.current &&
                    pendaftaranNum !== '-'
                ) {
                    triggerPulse('pendaftaran');
                }
                lastPendaftaranRef.current = pendaftaranNum;

                if (
                    Number(d.poliklinikstatus) === 0 &&
                    d.poliklinikkodebooking &&
                    d.poliklinikkodebooking !== '-'
                ) {
                    markCalledAndAnnounce(
                        d.poliklinikkodebooking,
                        d.poliklinikhuruf,
                        d.poliklinik,
                        'poliklinik',
                        d.poliklinikkode,
                    );
                } else if (
                    lastPoliklinikRef.current !== null &&
                    poliklinikNum !== lastPoliklinikRef.current &&
                    poliklinikNum !== '-'
                ) {
                    triggerPulse('poliklinik');
                }
                lastPoliklinikRef.current = poliklinikNum;
            } catch {
                if (!isMounted) {
                    return;
                }
                consecutiveErrorsRef.current += 1;
                setIsConnected(false);
                if (consecutiveErrorsRef.current >= MAX_CONSECUTIVE_ERRORS) {
                    window.setTimeout(() => window.location.reload(), 2000);
                }
            } finally {
                window.clearTimeout(timeoutId);
            }
        };

        void fetchData();
        const pollTimer = window.setInterval(() => {
            void fetchData();
        }, POLL_INTERVAL_MS);

        const reloadTimer = window.setTimeout(() => {
            window.location.reload();
        }, AUTO_RELOAD_MS);

        return () => {
            isMounted = false;
            window.clearInterval(pollTimer);
            window.clearTimeout(reloadTimer);
            if (pendaftaranTimerRef.current) {
                window.clearTimeout(pendaftaranTimerRef.current);
            }
            if (poliklinikTimerRef.current) {
                window.clearTimeout(poliklinikTimerRef.current);
            }
        };
    }, [displayUrl, markCalledAndAnnounce, triggerPulse]);

    const pendaftaranNum = formatQueueNumber(data.pendaftaranhuruf, data.pendaftaran);
    const poliklinikNum = formatQueueNumber(data.poliklinikhuruf, data.poliklinik);

    const pendaftaranEntries = Object.entries(data.pendaftaranselanjutnya ?? {}).slice(0, 6);
    const poliklinikList: PoliklinikQueueItem[] = (
        Array.isArray(data.poliklinikselanjutnya)
            ? data.poliklinikselanjutnya
            : Object.values(data.poliklinikselanjutnya ?? {})
    ).slice(0, 6);

    return (
        <QueueDisplayShell
            pageTitle="Display Antrian"
            clinicTitle={clinicTitle}
            logoUrl={logoUrl}
            subtitle="Layanan Kesehatan Terpadu • Antrian Pendaftaran & Poliklinik"
            videoUrl={videoUrl}
            rekamanBaseUrl={rekamanBaseUrl}
            theme={theme}
            stat1Label="Total Antrian"
            stat1Value={data.totalantrian ?? 0}
            stat2Label="Selesai"
            stat2Value={data.selesaiantrian ?? 0}
            isConnected={isConnected}
            soundEnabled={soundEnabled}
            onToggleSound={toggleSound}
            onUnlockAudio={unlockAudio}
            audioBannerText="suara panggilan antrian terdengar"
            bellRef={bellRef}
            column1={
                <>
                    <QueueHeroCard
                        title="LOKET PENDAFTARAN"
                        variant="accent"
                        isCalling={callingPendaftaran}
                        numberLabel="NOMOR ANTRIAN"
                        displayNumber={pendaftaranNum}
                        icon={
                            <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        }
                        metaItems={[
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                ),
                                label: `Kode: ${data.pendaftarankodebooking || '-'}`,
                                bold: true,
                            },
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                ),
                                label: data.pendaftaranpoli || '-',
                            },
                        ]}
                    />

                    <QueueWaitingCard
                        title="Antrian Pendaftaran"
                        waitingCount={data.pendaftaranmenunggu ?? 0}
                        badgeColor="accent"
                        icon={
                            <svg className="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                        }
                    >
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-100 bg-slate-50 text-[11px] uppercase text-slate-500">
                                <tr>
                                    <th className="px-3.5 py-2">No. Antrian</th>
                                    <th className="px-3.5 py-2 text-right">Kode Booking</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {pendaftaranEntries.length === 0 ? (
                                    <tr>
                                        <td colSpan={2} className="px-3.5 py-6 text-center text-slate-400">
                                            Tidak ada antrian menunggu
                                        </td>
                                    </tr>
                                ) : (
                                    pendaftaranEntries.map(([noAntrian, kodeBooking]) => (
                                        <tr key={noAntrian} className="hover:bg-slate-50">
                                            <td className="px-3.5 py-2">
                                                <span
                                                    className="inline-block rounded-md px-2 py-0.5 font-mono text-xs font-bold"
                                                    style={{
                                                        backgroundColor: 'var(--pendaftaran-soft)',
                                                        color: 'var(--ks-blue-dark)',
                                                    }}
                                                >
                                                    {noAntrian}
                                                </span>
                                            </td>
                                            <td className="px-3.5 py-2 text-right font-bold text-slate-800">
                                                {kodeBooking}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </QueueWaitingCard>
                </>
            }
            column2={
                <>
                    <QueueHeroCard
                        title="POLIKLINIK / DOKTER"
                        variant="primary"
                        isCalling={callingPoliklinik}
                        numberLabel="NOMOR ANTRIAN"
                        displayNumber={poliklinikNum}
                        icon={
                            <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        }
                        metaItems={[
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                ),
                                label: data.polikliniknama || '-',
                                bold: true,
                            },
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                ),
                                label: data.poliklinikpoli || '-',
                            },
                        ]}
                    />

                    <QueueWaitingCard
                        title="Antrian Poliklinik"
                        waitingCount={data.poliklinikmenunggu ?? 0}
                        badgeColor="primary"
                        icon={
                            <svg className="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                        }
                    >
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-100 bg-slate-50 text-[11px] uppercase text-slate-500">
                                <tr>
                                    <th className="px-3 py-2">No. Antrian</th>
                                    <th className="px-3 py-2">Pasien</th>
                                    <th className="px-3 py-2 text-right">Poli</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {poliklinikList.length === 0 ? (
                                    <tr>
                                        <td colSpan={3} className="px-3 py-6 text-center text-slate-400">
                                            Tidak ada antrian menunggu
                                        </td>
                                    </tr>
                                ) : (
                                    poliklinikList.map((item, idx) => (
                                        <tr key={item.kodebooking ?? idx} className="hover:bg-slate-50">
                                            <td className="px-3 py-2">
                                                <span
                                                    className="inline-block rounded-md px-2 py-0.5 font-mono text-xs font-bold"
                                                    style={{
                                                        backgroundColor: 'var(--poli-soft)',
                                                        color: 'var(--ks-green-dark)',
                                                    }}
                                                >
                                                    {item.nomorantrean || '-'}
                                                </span>
                                            </td>
                                            <td className="px-3 py-2 font-bold text-slate-800">{item.nama || '-'}</td>
                                            <td className="px-3 py-2 text-right text-slate-500">{item.namapoli || '-'}</td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </QueueWaitingCard>
                </>
            }
            carouselSlides={[
                {
                    image: infoImageUrl,
                    alt: clinicTitle,
                    title: clinicTitle,
                    subtitle: 'Pelayanan kesehatan ramah, cepat, dan terpercaya',
                },
                {
                    image: infoImageUrl,
                    alt: 'Pendaftaran',
                    title: 'Pendaftaran Mudah & Tertib',
                    subtitle: 'Tersedia anjungan antrian mandiri & Mobile JKN',
                },
                {
                    image: mjknImageUrl,
                    alt: 'Mobile JKN',
                    title: 'Peserta BPJS Kesehatan',
                    subtitle: 'Gunakan aplikasi Mobile JKN untuk antrian online',
                },
                {
                    image: infoImageUrl,
                    alt: 'Ruang Dokter',
                    title: 'Fasilitas Nyaman & Bersih',
                    subtitle: 'Mengutamakan kenyamanan dan keselamatan pasien',
                },
            ]}
            infoCardTitle="Informasi Layanan"
            infoCardIcon={
                <svg className="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            }
            infoItems={[
                {
                    small: 'Loket Pendaftaran',
                    strong: 'Siapkan KTP / Kartu BPJS',
                    tone: 'primary',
                    icon: (
                        <svg className="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    ),
                },
                {
                    small: 'Peserta BPJS Kesehatan',
                    strong: 'Gunakan Aplikasi Mobile JKN',
                    tone: 'success',
                    icon: (
                        <svg className="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    ),
                },
                {
                    small: 'Pelayanan Poliklinik',
                    strong: 'Sesuai Jadwal Dokter',
                    tone: 'info',
                    icon: (
                        <svg className="h-4 w-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    ),
                },
            ]}
            infoTip="Mohon menunggu dengan tertib hingga nomor antrian Anda dipanggil."
            tickerLabel="INFO KLINIK"
            tickerMessages={[
                `Selamat Datang di ${clinicTitle}.`,
                'Harap perhatikan nomor antrian Anda pada layar monitor dan dengarkan panggilan suara.',
                'Peserta BPJS Kesehatan dapat melakukan pendaftaran antrian melalui aplikasi Mobile JKN.',
                'Terima kasih atas kesabaran Anda, semoga lekas sembuh.',
            ]}
        />
    );
}
