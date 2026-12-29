import { Head } from '@inertiajs/react';
import { type CSSProperties, type ReactNode, useEffect, useState } from 'react';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

export interface AnjunganShellProps {
    title: string;
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    qrImageUrl?: string;
    infoImageUrl?: string;
    theme: DisplayTheme;
    tanggal: string;
    children: ReactNode;
    loadingMessage?: string | null;
}

export function buildAnjunganThemeStyle(theme: DisplayTheme): CSSProperties {
    return {
        '--ks-green-dark': theme.primary_dark,
        '--ks-green': theme.primary,
        '--ks-teal': theme.teal,
        '--ks-blue': theme.blue,
        '--ks-blue-dark': theme.blue_dark,
        '--ks-bg': theme.bg_start,
        '--ks-bg-end': theme.bg_end,
        '--ks-border-blue': theme.border,
        '--ks-shadow-rgb': theme.shadow_rgb,
        '--ks-accent-shadow-rgb': theme.accent_shadow_rgb,
    } as CSSProperties;
}

export function AnjunganShell({
    title,
    clinicTitle,
    tagline,
    logoUrl,
    theme,
    tanggal,
    children,
    loadingMessage,
}: AnjunganShellProps) {
    const [clockTime, setClockTime] = useState('--:--:--');
    const [clockDate, setClockDate] = useState(tanggal);

    useEffect(() => {
        const updateClock = () => {
            const now = new Date();
            setClockTime(
                now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }),
            );
            setClockDate(
                now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                }),
            );
        };
        updateClock();
        const timer = window.setInterval(updateClock, 1000);
        return () => window.clearInterval(timer);
    }, []);

    return (
        <div
            style={{
                ...buildAnjunganThemeStyle(theme),
                background: 'radial-gradient(circle at top right, var(--ks-bg) 0%, var(--ks-bg-end) 50%, #f8fafc 100%)',
            }}
            className="min-h-screen w-full overflow-x-hidden text-slate-900 select-none"
        >
            <Head title={`${title} - ${clinicTitle}`} />

            <div className="mx-auto flex min-h-screen max-w-[1440px] flex-col px-3 py-3 md:px-5 md:py-4">
                <header
                    className="mb-4 rounded-[18px] px-5 py-4 text-white md:px-6"
                    style={{
                        background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 48%, var(--ks-blue) 100%)',
                        boxShadow: '0 10px 28px rgba(var(--ks-shadow-rgb), 0.22)',
                    }}
                >
                    <div className="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div className="flex items-center gap-4">
                            <div className="inline-flex shrink-0 items-center justify-center rounded-[14px] bg-white px-2.5 py-1.5 shadow-md">
                                <img
                                    src={logoUrl}
                                    alt={`Logo ${clinicTitle}`}
                                    className="h-[54px] w-auto object-contain md:h-[60px]"
                                />
                            </div>
                            <div>
                                <h1 className="text-xl font-extrabold tracking-wide md:text-2xl">
                                    ANJUNGAN ANTRIAN MANDIRI
                                </h1>
                                <p className="text-sm text-white/95 md:text-base">
                                    {clinicTitle} &bull; {tagline}
                                </p>
                            </div>
                        </div>

                        <div className="rounded-xl border border-white/30 bg-white/15 px-4 py-2 text-left backdrop-blur-md md:text-right">
                            <div className="font-mono text-2xl font-extrabold leading-tight tracking-wide tabular-nums">
                                {clockTime}
                            </div>
                            <div className="mt-0.5 text-sm text-white/95">{clockDate}</div>
                        </div>
                    </div>
                </header>

                <main className="flex flex-1 flex-col">{children}</main>
            </div>

            {loadingMessage && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
                    <div className="flex items-center gap-3 rounded-2xl bg-white px-6 py-4 shadow-2xl">
                        <span
                            className="h-6 w-6 animate-spin rounded-full border-4 border-slate-200"
                            style={{ borderTopColor: 'var(--ks-green-dark)' }}
                        />
                        <span className="text-sm font-bold text-slate-800">{loadingMessage}</span>
                    </div>
                </div>
            )}
        </div>
    );
}

export function AnjunganInfoCard({
    clinicTitle,
    qrImageUrl,
    infoImageUrl,
}: {
    clinicTitle: string;
    qrImageUrl: string;
    infoImageUrl: string;
}) {
    return (
        <aside
            className="flex flex-col overflow-hidden rounded-[18px] bg-white lg:col-span-5"
            style={{
                border: '1px solid var(--ks-border-blue)',
                boxShadow: '0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08)',
            }}
        >
            <div
                className="flex items-center justify-between gap-2 px-5 py-3.5 text-white"
                style={{
                    background: 'linear-gradient(135deg, var(--ks-blue-dark) 0%, var(--ks-teal) 100%)',
                }}
            >
                <span className="text-base font-bold md:text-lg">Informasi &amp; Panduan</span>
                <span className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide text-slate-800">
                    MJKN
                </span>
            </div>

            <div className="flex flex-1 flex-col gap-4 p-4">
                <div className="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img
                        src={infoImageUrl}
                        alt={`Informasi ${clinicTitle}`}
                        className="h-48 w-full object-cover md:h-56"
                    />
                </div>

                <div className="flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <img
                        src={qrImageUrl}
                        alt="QR Antrian Mobile JKN"
                        className="h-24 w-24 shrink-0 rounded-lg border border-slate-200 bg-white p-1 object-contain"
                    />
                    <div className="text-xs leading-relaxed text-slate-600 md:text-sm">
                        <div className="mb-1 text-sm font-extrabold text-slate-800">
                            Scan QR Mobile JKN
                        </div>
                        <p>
                            Gunakan aplikasi <strong>Mobile JKN</strong> untuk mengambil antrian
                            online atau melakukan check-in langsung di anjungan ini.
                        </p>
                    </div>
                </div>
            </div>
        </aside>
    );
}
