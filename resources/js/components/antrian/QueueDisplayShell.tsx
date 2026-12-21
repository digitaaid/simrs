import { Head, Link } from '@inertiajs/react';
import { type CSSProperties, type ReactNode, type RefObject, useEffect, useState } from 'react';

export interface DisplayTheme {
    key?: string;
    label?: string;
    primary_dark: string;
    primary: string;
    mid: string;
    accent: string;
    accent_dark: string;
    bg_start: string;
    bg_end: string;
    border: string;
    border_accent: string;
    shadow_rgb: string;
    accent_shadow_rgb: string;
    accent_soft: string;
    soft: string;
}

export interface DisplayBaseProps {
    clinicTitle: string;
    logoUrl: string;
    infoImageUrl: string;
    videoUrl: string;
    mjknImageUrl: string;
    rekamanBaseUrl: string;
    theme: DisplayTheme;
    displayUrl: string;
    updateUrl: string;
}

export interface CarouselSlide {
    image: string;
    alt: string;
    title: string;
    subtitle: string;
}

export interface InfoStepItem {
    small: string;
    strong: string;
    tone: 'primary' | 'info' | 'success';
    icon: ReactNode;
}

interface QueueDisplayShellProps {
    pageTitle: string;
    clinicTitle: string;
    logoUrl: string;
    subtitle: string;
    videoUrl: string;
    rekamanBaseUrl: string;
    theme: DisplayTheme;
    stat1Label: string;
    stat1Value: number;
    stat2Label: string;
    stat2Value: number;
    isConnected: boolean;
    soundEnabled: boolean;
    onToggleSound: () => void;
    onUnlockAudio: () => void;
    audioBannerText: string;
    bellRef: RefObject<HTMLAudioElement | null>;
    column1: ReactNode;
    column2: ReactNode;
    carouselSlides: CarouselSlide[];
    infoCardTitle: string;
    infoCardIcon: ReactNode;
    infoItems: InfoStepItem[];
    infoTip: string;
    tickerLabel: string;
    tickerMessages: string[];
}

const HARI_LIST = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const BULAN_LIST = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

export function formatQueueNumber(huruf?: string | null, angka?: string | number | null): string {
    if (angka === undefined || angka === null || angka === '' || angka === '-') {
        return '-';
    }
    if (huruf && huruf !== '-') {
        return `${huruf}${angka}`;
    }
    return String(angka);
}

export function QueueHeroCard({
    title,
    icon,
    numberLabel,
    displayNumber,
    metaItems,
    isCalling,
    variant,
}: {
    title: string;
    icon: ReactNode;
    numberLabel: string;
    displayNumber: string;
    metaItems: { icon: ReactNode; label: string; bold?: boolean }[];
    isCalling: boolean;
    variant: 'accent' | 'primary';
}) {
    const isAccent = variant === 'accent';
    const headerBg = isAccent
        ? 'linear-gradient(135deg, var(--ks-blue-dark), var(--ks-blue))'
        : 'linear-gradient(135deg, var(--ks-green-dark), var(--ks-green))';
    const numberColor = isAccent ? 'var(--pendaftaran-color)' : 'var(--poli-color)';
    const badgeTextColor = isAccent ? 'var(--ks-blue-dark)' : 'var(--ks-green-dark)';
    const callingBorder = isAccent ? 'var(--pendaftaran-color)' : 'var(--poli-color)';
    const callingShadow = isAccent
        ? '0 0 28px rgba(var(--ks-accent-shadow-rgb), 0.35)'
        : '0 0 28px rgba(var(--ks-shadow-rgb), 0.35)';

    return (
        <div
            className={`shrink-0 overflow-hidden rounded-2xl border-2 bg-white transition-all duration-200 ${isCalling ? 'animate-queue-pulse' : ''}`}
            style={{
                borderColor: isCalling ? callingBorder : '#e2e8f0',
                boxShadow: isCalling ? callingShadow : '0 6px 20px rgba(var(--ks-accent-shadow-rgb), 0.08)',
            }}
        >
            <div
                className="flex items-center justify-between px-4 py-2.5 text-sm font-bold tracking-wide text-white"
                style={{ background: headerBg }}
            >
                <span className="flex items-center gap-2">
                    {icon}
                    <span>{title}</span>
                </span>
                {isCalling && (
                    <span
                        className="rounded-md bg-white px-2 py-0.5 text-[11px] font-extrabold"
                        style={{ color: badgeTextColor }}
                    >
                        SEDANG DIPANGGIL
                    </span>
                )}
            </div>
            <div className="bg-white px-3.5 pb-3.5 pt-4 text-center">
                <div className="mb-0.5 text-xs font-bold tracking-[1.5px] text-slate-500">{numberLabel}</div>
                <div
                    className="my-1 text-[clamp(3rem,4.3vw,4.5rem)] font-black leading-[1.05] tabular-nums"
                    style={{ color: numberColor }}
                >
                    {displayNumber}
                </div>
                <div className="flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 border-t border-slate-100 pt-2 text-xs text-slate-600">
                    {metaItems.map((meta, idx) => (
                        <span key={idx} className="inline-flex items-center gap-1">
                            {meta.icon}
                            {meta.bold ? <strong className="text-slate-900">{meta.label}</strong> : <span>{meta.label}</span>}
                        </span>
                    ))}
                </div>
            </div>
        </div>
    );
}

export function QueueWaitingCard({
    title,
    icon,
    waitingCount,
    badgeColor,
    children,
}: {
    title: string;
    icon: ReactNode;
    waitingCount: number;
    badgeColor: 'accent' | 'primary';
    children: ReactNode;
}) {
    return (
        <div className="flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div className="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-2.5">
                <span className="flex items-center gap-2 text-sm font-bold text-slate-800">
                    {icon}
                    <span>{title}</span>
                </span>
                <span
                    className="rounded-full px-2.5 py-0.5 text-xs font-bold text-white"
                    style={{
                        backgroundColor: badgeColor === 'accent' ? 'var(--pendaftaran-color)' : 'var(--poli-color)',
                    }}
                >
                    {waitingCount} Menunggu
                </span>
            </div>
            <div className="min-h-0 flex-1 overflow-hidden">{children}</div>
        </div>
    );
}

export function QueueDisplayShell({
    pageTitle,
    clinicTitle,
    logoUrl,
    subtitle,
    videoUrl,
    rekamanBaseUrl,
    theme,
    stat1Label,
    stat1Value,
    stat2Label,
    stat2Value,
    isConnected,
    soundEnabled,
    onToggleSound,
    onUnlockAudio,
    audioBannerText,
    bellRef,
    column1,
    column2,
    carouselSlides,
    infoCardTitle,
    infoCardIcon,
    infoItems,
    infoTip,
    tickerLabel,
    tickerMessages,
}: QueueDisplayShellProps) {
    const [clockTime, setClockTime] = useState('--:--:--');
    const [clockDate, setClockDate] = useState('Memuat tanggal...');
    const [isFullscreen, setIsFullscreen] = useState(false);
    const [activeSlide, setActiveSlide] = useState(0);

    useEffect(() => {
        const updateClock = () => {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            const ss = String(now.getSeconds()).padStart(2, '0');
            setClockTime(`${hh}:${mm}:${ss} WIB`);
            setClockDate(
                `${HARI_LIST[now.getDay()]}, ${now.getDate()} ${BULAN_LIST[now.getMonth()]} ${now.getFullYear()}`,
            );
        };
        updateClock();
        const timer = window.setInterval(updateClock, 1000);
        return () => window.clearInterval(timer);
    }, []);

    useEffect(() => {
        if (carouselSlides.length <= 1) {
            return undefined;
        }
        const timer = window.setInterval(() => {
            setActiveSlide((prev) => (prev + 1) % carouselSlides.length);
        }, 5000);
        return () => window.clearInterval(timer);
    }, [carouselSlides.length]);

    useEffect(() => {
        const handleFsChange = () => {
            setIsFullscreen(Boolean(document.fullscreenElement));
        };
        document.addEventListener('fullscreenchange', handleFsChange);
        return () => document.removeEventListener('fullscreenchange', handleFsChange);
    }, []);

    const toggleFullscreen = () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(() => {});
        } else {
            document.exitFullscreen().catch(() => {});
        }
    };

    const themeVars = {
        '--ks-green-dark': theme.primary_dark,
        '--ks-green': theme.primary,
        '--ks-teal': theme.mid,
        '--ks-blue': theme.accent,
        '--ks-blue-dark': theme.accent_dark,
        '--ks-bg': theme.bg_start,
        '--ks-bg-end': theme.bg_end,
        '--ks-border': theme.border,
        '--ks-border-accent': theme.border_accent,
        '--ks-shadow-rgb': theme.shadow_rgb,
        '--ks-accent-shadow-rgb': theme.accent_shadow_rgb,
        '--pendaftaran-color': theme.accent,
        '--pendaftaran-soft': theme.accent_soft,
        '--poli-color': theme.primary,
        '--poli-soft': theme.soft,
    } as CSSProperties;

    return (
        <div
            className="flex h-screen max-h-screen flex-col overflow-hidden text-slate-900 select-none"
            style={{
                ...themeVars,
                background: 'linear-gradient(180deg, var(--ks-bg) 0%, #f8fafc 50%, var(--ks-bg-end) 100%)',
            }}
        >
            <Head title={`${pageTitle} - ${clinicTitle}`} />

            <style>{`
                @keyframes pulseCall {
                    0%, 100% { transform: scale(1); }
                    50% { transform: scale(1.02); }
                }
                .animate-queue-pulse {
                    animation: pulseCall 1.1s ease-in-out 5;
                }
                @keyframes tickerScroll {
                    0% { transform: translateX(0); }
                    100% { transform: translateX(-100%); }
                }
                .animate-ticker {
                    animation: tickerScroll 32s linear infinite;
                }
            `}</style>

            {/* Top Header */}
            <header
                className="flex shrink-0 flex-wrap items-center justify-between gap-4 px-5 py-2.5 text-white"
                style={{
                    background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 45%, var(--ks-blue) 100%)',
                    boxShadow: '0 4px 14px rgba(var(--ks-shadow-rgb), 0.25)',
                }}
            >
                <div className="flex items-center gap-3.5">
                    <img
                        src={logoUrl}
                        alt={`Logo ${clinicTitle}`}
                        className="h-12 w-auto rounded-xl bg-white px-2 py-1 shadow-md"
                    />
                    <div>
                        <h1 className="m-0 text-xl font-extrabold leading-tight tracking-wide md:text-2xl">
                            {clinicTitle}
                        </h1>
                        <p className="m-0 text-xs opacity-90 md:text-sm">{subtitle}</p>
                    </div>
                </div>

                <div className="hidden items-center gap-2.5 xl:flex">
                    <div className="flex items-center gap-2 rounded-xl border border-white/25 bg-white/15 px-3.5 py-1.5 text-sm">
                        <span className="opacity-90">{stat1Label}</span>
                        <span className="text-base font-extrabold tabular-nums">{stat1Value}</span>
                    </div>
                    <div className="flex items-center gap-2 rounded-xl border border-white/25 bg-white/15 px-3.5 py-1.5 text-sm">
                        <span className="opacity-90">{stat2Label}</span>
                        <span className="text-base font-extrabold tabular-nums">{stat2Value}</span>
                    </div>
                    <div className="flex items-center gap-2 rounded-xl border border-white/25 bg-white/15 px-3.5 py-1.5 text-sm">
                        <span
                            className="inline-block h-2.5 w-2.5 rounded-full"
                            style={{
                                backgroundColor: isConnected ? '#4ade80' : '#ef4444',
                                boxShadow: isConnected ? '0 0 8px #4ade80' : '0 0 8px #ef4444',
                            }}
                        />
                        <span>{isConnected ? 'Terhubung' : 'Koneksi Terputus'}</span>
                    </div>
                </div>

                <div className="flex items-center gap-3.5">
                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            onClick={(e) => {
                                e.stopPropagation();
                                onToggleSound();
                            }}
                            title="Aktifkan/Matikan Suara Panggilan"
                            className="inline-flex cursor-pointer items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition"
                            style={
                                soundEnabled
                                    ? { backgroundColor: '#ffffff', color: 'var(--ks-green-dark)' }
                                    : { backgroundColor: '#f59e0b', color: '#1f2937' }
                            }
                        >
                            {soundEnabled ? (
                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                </svg>
                            ) : (
                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
                                </svg>
                            )}
                            <span>{soundEnabled ? 'Suara Aktif' : 'Aktifkan Suara'}</span>
                        </button>

                        <button
                            type="button"
                            onClick={toggleFullscreen}
                            title="Layar Penuh (Fullscreen)"
                            className="inline-flex cursor-pointer items-center justify-center rounded-lg border border-white/30 bg-white/15 p-1.5 text-white transition hover:bg-white/30"
                        >
                            {isFullscreen ? (
                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 9L4 4m0 0v4m0-4h4m7 5l5-5m0 0v4m0-4h-4M9 15l-5 5m0 0v-4m0 4h4m7-5l5 5m0 0v-4m0 4h-4" />
                                </svg>
                            ) : (
                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5" />
                                </svg>
                            )}
                        </button>

                        <Link
                            href="/rilt/home"
                            title="Kembali ke Menu RILT"
                            className="inline-flex items-center justify-center rounded-lg border border-white/30 bg-white/15 p-1.5 text-white transition hover:bg-white/30"
                        >
                            <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                <path strokeLinecap="round" strokeLinejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </Link>
                    </div>

                    <div className="min-w-[150px] text-right leading-tight">
                        <div className="text-xl font-extrabold tabular-nums tracking-wide">{clockTime}</div>
                        <div className="text-xs opacity-90">{clockDate}</div>
                    </div>
                </div>
            </header>

            {/* Audio Permission Banner */}
            {!soundEnabled && (
                <div
                    onClick={onUnlockAudio}
                    className="shrink-0 cursor-pointer border-b px-5 py-1.5 text-center text-xs md:text-sm"
                    style={{
                        backgroundColor: 'var(--pendaftaran-soft)',
                        color: 'var(--ks-blue-dark)',
                        borderColor: 'var(--ks-border-accent)',
                    }}
                >
                    <span>
                        Klik di mana saja atau tekan tombol <strong>Aktifkan Suara</strong> di pojok kanan atas agar {audioBannerText}.
                    </span>
                </div>
            )}

            {/* Main Content */}
            <main className="min-h-0 flex-1 overflow-hidden px-4 py-3">
                <div className="grid h-full min-h-0 grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-12">
                    {/* Column 1 */}
                    <div className="flex h-full min-h-0 flex-col gap-3 xl:col-span-3">{column1}</div>

                    {/* Column 2 */}
                    <div className="flex h-full min-h-0 flex-col gap-3 xl:col-span-3">{column2}</div>

                    {/* Column 3: Media & Info */}
                    <div className="flex h-full min-h-0 flex-col gap-3 md:col-span-2 xl:col-span-6">
                        {/* Video Edukasi */}
                        <div className="flex shrink-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div className="flex items-center justify-between border-b border-slate-100 px-4 py-2 text-sm font-bold text-slate-800">
                                <span className="flex items-center gap-2">
                                    <svg className="h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clipRule="evenodd" />
                                    </svg>
                                    <span>Informasi &amp; Edukasi Kesehatan</span>
                                </span>
                                <span className="text-xs font-normal text-slate-500">{clinicTitle}</span>
                            </div>
                            <div className="aspect-video max-h-[clamp(160px,34vh,300px)] w-full bg-black">
                                <video className="h-full w-full object-contain" autoPlay muted loop playsInline controls>
                                    <source src={videoUrl} type="video/mp4" />
                                </video>
                            </div>
                        </div>

                        {/* Carousel + Info */}
                        <div className="grid min-h-0 flex-1 grid-cols-1 gap-3 md:grid-cols-12">
                            {/* Carousel */}
                            <div className="relative min-h-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:col-span-7">
                                <div className="relative h-[clamp(140px,26vh,220px)] w-full md:h-full">
                                    {carouselSlides.map((slide, idx) => (
                                        <div
                                            key={idx}
                                            className={`absolute inset-0 transition-opacity duration-500 ${
                                                idx === activeSlide ? 'opacity-100' : 'pointer-events-none opacity-0'
                                            }`}
                                        >
                                            <img
                                                src={slide.image}
                                                alt={slide.alt}
                                                className="h-full w-full object-cover"
                                            />
                                            <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/85 via-slate-900/45 to-transparent px-4 pb-3 pt-6 text-white">
                                                <div className="text-sm font-bold">{slide.title}</div>
                                                <div className="text-xs opacity-90">{slide.subtitle}</div>
                                            </div>
                                        </div>
                                    ))}

                                    {carouselSlides.length > 1 && (
                                        <>
                                            <button
                                                type="button"
                                                aria-label="Sebelumnya"
                                                onClick={() =>
                                                    setActiveSlide(
                                                        (prev) => (prev - 1 + carouselSlides.length) % carouselSlides.length,
                                                    )
                                                }
                                                className="absolute left-2 top-1/2 -translate-y-1/2 cursor-pointer rounded-full bg-black/35 p-1.5 text-white hover:bg-black/60"
                                            >
                                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                aria-label="Berikutnya"
                                                onClick={() => setActiveSlide((prev) => (prev + 1) % carouselSlides.length)}
                                                className="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer rounded-full bg-black/35 p-1.5 text-white hover:bg-black/60"
                                            >
                                                <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                            <div className="absolute right-3 top-2.5 flex gap-1.5">
                                                {carouselSlides.map((_, idx) => (
                                                    <button
                                                        key={idx}
                                                        type="button"
                                                        aria-label={`Slide ${idx + 1}`}
                                                        onClick={() => setActiveSlide(idx)}
                                                        className={`h-1.5 rounded-full transition-all ${
                                                            idx === activeSlide ? 'w-4 bg-white' : 'w-1.5 bg-white/50'
                                                        }`}
                                                    />
                                                ))}
                                            </div>
                                        </>
                                    )}
                                </div>
                            </div>

                            {/* Info Panduan */}
                            <div className="flex min-h-0 flex-col justify-between rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm md:col-span-5">
                                <div>
                                    <h6 className="mb-2.5 flex items-center gap-2 text-sm font-bold text-slate-800">
                                        {infoCardIcon}
                                        <span>{infoCardTitle}</span>
                                    </h6>
                                    <ul className="space-y-2.5">
                                        {infoItems.map((item, idx) => (
                                            <li key={idx} className="flex items-start gap-2.5">
                                                <span className="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center">
                                                    {item.icon}
                                                </span>
                                                <div className="leading-tight">
                                                    <small className="block text-[11px] text-slate-500">{item.small}</small>
                                                    <strong className="text-xs font-semibold text-slate-900">{item.strong}</strong>
                                                </div>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                                <div
                                    className="mt-2.5 rounded-lg border px-2.5 py-2 text-[11px] leading-snug"
                                    style={{
                                        backgroundColor: 'var(--poli-soft)',
                                        borderColor: 'var(--ks-border)',
                                        color: 'var(--ks-green-dark)',
                                    }}
                                >
                                    {infoTip}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            {/* Bottom Running Text */}
            <footer
                className="flex h-10 shrink-0 items-center overflow-hidden text-white"
                style={{
                    background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue-dark) 100%)',
                    boxShadow: '0 -2px 10px rgba(0, 0, 0, 0.12)',
                }}
            >
                <div
                    className="z-10 flex h-full shrink-0 items-center gap-2 whitespace-nowrap bg-white px-4 text-xs font-extrabold"
                    style={{ color: 'var(--ks-green-dark)' }}
                >
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                        <path strokeLinecap="round" strokeLinejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    <span>{tickerLabel}</span>
                </div>
                <div className="flex-1 overflow-hidden whitespace-nowrap">
                    <div className="animate-ticker inline-flex items-center gap-6 pl-[100%] text-sm">
                        {tickerMessages.map((msg, idx) => (
                            <span key={idx} className="inline-flex items-center gap-6">
                                <span>{msg}</span>
                                {idx < tickerMessages.length - 1 && <span>&bull;</span>}
                            </span>
                        ))}
                    </div>
                </div>
            </footer>

            {/* Audio unlock helper element */}
            <audio ref={bellRef} preload="auto" src={`${rekamanBaseUrl}/Airport_Bell.mp3`} />
        </div>
    );
}
