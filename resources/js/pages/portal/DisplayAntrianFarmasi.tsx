import { useCallback, useEffect, useRef, useState } from 'react';
import {
    type DisplayBaseProps,
    formatQueueNumber,
    QueueDisplayShell,
    QueueHeroCard,
    QueueWaitingCard,
} from '@/components/antrian/QueueDisplayShell';
import { useQueueAudio } from '@/hooks/useQueueAudio';

interface QueueListItem {
    kodebooking?: string;
    nomorantrean?: string;
    nama?: string;
    namapoli?: string;
}

interface DisplayNomorFarmasiPayload {
    farmasi?: string;
    farmasihuruf?: string;
    farmasinama?: string;
    farmasipoli?: string;
    farmasistatus?: string | number;
    farmasikodebooking?: string;
    farmasimenunggu?: number;
    farmasiselanjutnya?: QueueListItem[] | Record<string, QueueListItem>;
    poliklinik?: string;
    poliklinikhuruf?: string;
    poliklinikkode?: string;
    polikliniknama?: string;
    poliklinikpasien?: string;
    poliklinikkodebooking?: string;
    poliklinikstatus?: string | number;
    poliklinikmenunggu?: number;
    poliklinikselanjutnya?: QueueListItem[] | Record<string, QueueListItem>;
}

const POLL_INTERVAL_MS = 3000;
const AUTO_RELOAD_MS = 1000 * 60 * 3;
const MAX_CONSECUTIVE_ERRORS = 3;

export default function DisplayAntrianFarmasi({
    clinicTitle,
    logoUrl,
    infoImageUrl,
    videoUrl,
    rekamanBaseUrl,
    theme,
    displayUrl,
    updateUrl,
}: DisplayBaseProps) {
    const [data, setData] = useState<DisplayNomorFarmasiPayload>({});
    const [isConnected, setIsConnected] = useState(true);
    const [callingFarmasi, setCallingFarmasi] = useState(false);
    const [callingPoliklinik, setCallingPoliklinik] = useState(false);

    const lastFarmasiRef = useRef<string | null>(null);
    const lastPoliklinikRef = useRef<string | null>(null);
    const consecutiveErrorsRef = useRef(0);
    const farmasiTimerRef = useRef<number | null>(null);
    const poliklinikTimerRef = useRef<number | null>(null);

    const { bellRef, soundEnabled, unlockAudio, toggleSound, enqueueCall } = useQueueAudio(
        rekamanBaseUrl,
        'display_antrian_farmasi_sound_simrs',
    );

    const triggerPulse = useCallback((target: 'farmasi' | 'poliklinik') => {
        if (target === 'farmasi') {
            setCallingFarmasi(false);
            window.requestAnimationFrame(() => setCallingFarmasi(true));
            if (farmasiTimerRef.current) {
                window.clearTimeout(farmasiTimerRef.current);
            }
            farmasiTimerRef.current = window.setTimeout(() => setCallingFarmasi(false), 6000);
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
        (kodebooking: string, huruf: string | undefined, angka: string | undefined, tujuan: 'farmasi' | 'poliklinik', kodepoli?: string) => {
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
                const json = (await res.json()) as { response?: DisplayNomorFarmasiPayload };
                if (!isMounted) {
                    return;
                }

                consecutiveErrorsRef.current = 0;
                setIsConnected(true);

                const d = json.response ?? {};
                setData(d);

                const farmasiNum = formatQueueNumber(d.farmasihuruf, d.farmasi);
                const poliklinikNum = formatQueueNumber(d.poliklinikhuruf, d.poliklinik);

                if (Number(d.farmasistatus) === 0 && d.farmasikodebooking && d.farmasikodebooking !== '-') {
                    markCalledAndAnnounce(d.farmasikodebooking, d.farmasihuruf, d.farmasi, 'farmasi');
                } else if (lastFarmasiRef.current !== null && farmasiNum !== lastFarmasiRef.current && farmasiNum !== '-') {
                    triggerPulse('farmasi');
                }
                lastFarmasiRef.current = farmasiNum;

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
            if (farmasiTimerRef.current) {
                window.clearTimeout(farmasiTimerRef.current);
            }
            if (poliklinikTimerRef.current) {
                window.clearTimeout(poliklinikTimerRef.current);
            }
        };
    }, [displayUrl, markCalledAndAnnounce, triggerPulse]);

    const farmasiNum = formatQueueNumber(data.farmasihuruf, data.farmasi);
    const poliklinikNum = formatQueueNumber(data.poliklinikhuruf, data.poliklinik);

    const farmasiList: QueueListItem[] = (
        Array.isArray(data.farmasiselanjutnya)
            ? data.farmasiselanjutnya
            : Object.values(data.farmasiselanjutnya ?? {})
    ).slice(0, 6);

    const poliklinikList: QueueListItem[] = (
        Array.isArray(data.poliklinikselanjutnya)
            ? data.poliklinikselanjutnya
            : Object.values(data.poliklinikselanjutnya ?? {})
    ).slice(0, 6);

    return (
        <QueueDisplayShell
            pageTitle="Display Antrian Farmasi"
            clinicTitle={clinicTitle}
            logoUrl={logoUrl}
            subtitle="Layanan Kesehatan Terpadu • Display Antrian Farmasi & Poliklinik"
            videoUrl={videoUrl}
            rekamanBaseUrl={rekamanBaseUrl}
            theme={theme}
            stat1Label="Antrian Farmasi"
            stat1Value={data.farmasimenunggu ?? 0}
            stat2Label="Antrian Poli"
            stat2Value={data.poliklinikmenunggu ?? 0}
            isConnected={isConnected}
            soundEnabled={soundEnabled}
            onToggleSound={toggleSound}
            onUnlockAudio={unlockAudio}
            audioBannerText="suara panggilan obat & antrian terdengar"
            bellRef={bellRef}
            column1={
                <>
                    <QueueHeroCard
                        title="LOKET FARMASI"
                        variant="accent"
                        isCalling={callingFarmasi}
                        numberLabel="NOMOR ANTRIAN OBAT"
                        displayNumber={farmasiNum}
                        icon={
                            <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        }
                        metaItems={[
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                ),
                                label: data.farmasinama || '-',
                                bold: true,
                            },
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                ),
                                label: data.farmasipoli || '-',
                            },
                        ]}
                    />

                    <QueueWaitingCard
                        title="Antrian Penyiapan Obat"
                        waitingCount={data.farmasimenunggu ?? 0}
                        badgeColor="accent"
                        icon={
                            <svg className="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        }
                    >
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-slate-100 bg-slate-50 text-[11px] uppercase text-slate-500">
                                <tr>
                                    <th className="px-3.5 py-2">No. Antrian</th>
                                    <th className="px-3.5 py-2 text-right">Pasien</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {farmasiList.length === 0 ? (
                                    <tr>
                                        <td colSpan={2} className="px-3.5 py-6 text-center text-slate-400">
                                            Tidak ada antrian farmasi
                                        </td>
                                    </tr>
                                ) : (
                                    farmasiList.map((item, idx) => (
                                        <tr key={item.kodebooking ?? idx} className="hover:bg-slate-50">
                                            <td className="px-3.5 py-2">
                                                <span
                                                    className="inline-block rounded-md px-2 py-0.5 font-mono text-xs font-bold"
                                                    style={{
                                                        backgroundColor: 'var(--pendaftaran-soft)',
                                                        color: 'var(--ks-blue-dark)',
                                                    }}
                                                >
                                                    {item.nomorantrean || '-'}
                                                </span>
                                            </td>
                                            <td className="px-3.5 py-2 text-right font-bold text-slate-800">
                                                {item.nama || '-'}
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
                                label: data.poliklinikpasien || '-',
                                bold: true,
                            },
                            {
                                icon: (
                                    <svg className="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                ),
                                label: data.polikliniknama || '-',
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
                    title: 'Pelayanan Farmasi Terpadu',
                    subtitle: 'Penyiapan obat akurat dengan konseling apoteker',
                },
                {
                    image: infoImageUrl,
                    alt: 'Fasilitas Klinik',
                    title: 'Fasilitas Nyaman & Bersih',
                    subtitle: 'Mengutamakan kenyamanan dan keselamatan pasien',
                },
                {
                    image: infoImageUrl,
                    alt: 'Ruang Dokter',
                    title: 'Layanan Kesehatan Profesional',
                    subtitle: 'Didukung tenaga medis dan apoteker berpengalaman',
                },
                {
                    image: infoImageUrl,
                    alt: 'Pendaftaran',
                    title: 'Pendaftaran Mudah & Tertib',
                    subtitle: 'Tersedia anjungan antrian mandiri & Mobile JKN',
                },
            ]}
            infoCardTitle="Alur Pengambilan Obat"
            infoCardIcon={
                <svg className="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            }
            infoItems={[
                {
                    small: '1. Resep Diterima',
                    strong: 'Resep otomatis diproses dari Poli',
                    tone: 'primary',
                    icon: (
                        <svg className="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    ),
                },
                {
                    small: '2. Estimasi Penyiapan',
                    strong: 'Non-Racikan ±10 mnt • Racikan ±20 mnt',
                    tone: 'info',
                    icon: (
                        <svg className="h-4 w-4 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    ),
                },
                {
                    small: '3. Pengambilan Obat',
                    strong: 'Tunjukkan nomor antrian / kode booking',
                    tone: 'success',
                    icon: (
                        <svg className="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                            <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    ),
                },
            ]}
            infoTip="Mohon menunggu dengan tertib hingga nomor antrian Anda dipanggil."
            tickerLabel="INFO FARMASI"
            tickerMessages={[
                `Selamat Datang di Instalasi Farmasi ${clinicTitle}.`,
                'Mohon perhatikan nomor antrian dan status penyiapan obat Anda pada layar monitor.',
                'Pastikan Anda mendapatkan informasi aturan pakai obat dari petugas farmasi saat penyerahan obat.',
                'Terima kasih atas kesabaran Anda, semoga lekas sembuh.',
            ]}
        />
    );
}
