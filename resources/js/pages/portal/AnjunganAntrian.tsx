import { Head, router } from '@inertiajs/react';
import { type CSSProperties, type FormEvent, useCallback, useEffect, useRef, useState } from 'react';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

function SvgIcon({
    className = 'h-5 w-5',
    children,
}: {
    className?: string;
    children: React.ReactNode;
}) {
    return (
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={2}
            strokeLinecap="round"
            strokeLinejoin="round"
            className={className}
            aria-hidden="true"
        >
            {children}
        </svg>
    );
}

const TicketIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
        <path d="M13 5v2" />
        <path d="M13 17v2" />
        <path d="M13 11v2" />
    </SvgIcon>
);

const IdCardIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <rect width="20" height="14" x="2" y="5" rx="2" />
        <circle cx="8" cy="12" r="2" />
        <path d="M14 10h4" />
        <path d="M14 14h4" />
    </SvgIcon>
);

const ClipboardPlusIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
        <path d="M12 11v6" />
        <path d="M9 14h6" />
    </SvgIcon>
);

const UserPlusIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <line x1="19" x2="19" y1="8" y2="14" />
        <line x1="22" x2="16" y1="11" y2="11" />
    </SvgIcon>
);

const ChevronRightIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="m9 18 6-6-6-6" />
    </SvgIcon>
);

const RefreshCwIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
        <path d="M21 3v5h-5" />
        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
        <path d="M8 16H3v5" />
    </SvgIcon>
);

const UsersIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
    </SvgIcon>
);

const PrinterIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
        <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
        <rect x="6" y="14" width="12" height="8" rx="1" />
    </SvgIcon>
);

const CalendarClockIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M21 7.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h3.5" />
        <path d="M16 2v4" />
        <path d="M8 2v4" />
        <path d="M3 10h5" />
        <circle cx="16" cy="16" r="6" />
        <path d="M16 14v2l1 1" />
    </SvgIcon>
);

const QrCodeIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <rect width="5" height="5" x="3" y="3" rx="1" />
        <rect width="5" height="5" x="16" y="3" rx="1" />
        <rect width="5" height="5" x="3" y="16" rx="1" />
        <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
        <path d="M21 21v.01" />
        <path d="M12 7v3a2 2 0 0 1-2 2H7" />
        <path d="M3 12h.01" />
        <path d="M12 3h.01" />
        <path d="M12 16v.01" />
        <path d="M16 12h1" />
        <path d="M21 12v.01" />
        <path d="M12 21v-1" />
    </SvgIcon>
);

const CheckCircle2Icon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <circle cx="12" cy="12" r="10" />
        <path d="m9 12 2 2 4-4" />
    </SvgIcon>
);

const XIcon = ({ className }: { className?: string }) => (
    <SvgIcon className={className}>
        <path d="M18 6 6 18" />
        <path d="m6 6 12 12" />
    </SvgIcon>
);

interface AnjunganTheme extends DisplayTheme {
    accent_light?: string;
}

interface JadwalRow {
    id: number;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    kapasitas: number;
    kuota_jkn: number;
    kuota_nonjkn: number;
}

interface AnjunganUrls {
    reload: string;
    mandiri: string;
    bpjs: string;
    umum: string;
    checkin: string;
    test: string;
}

interface Props {
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    qrImageUrl: string;
    infoImageUrl: string;
    theme: AnjunganTheme;
    tanggal: string;
    jadwals: JadwalRow[];
    urls: AnjunganUrls;
}

const HARI_LIST = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const BULAN_LIST = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

export default function AnjunganAntrian({
    clinicTitle,
    tagline,
    logoUrl,
    qrImageUrl,
    infoImageUrl,
    theme,
    tanggal,
    jadwals,
    urls,
}: Props) {
    const [clockTime, setClockTime] = useState('--:--:-- WIB');
    const [clockDate, setClockDate] = useState(tanggal);
    const [kodebooking, setKodebooking] = useState('');
    const [warning, setWarning] = useState<string | null>(null);
    const [loadingMessage, setLoadingMessage] = useState<string | null>(null);
    const [showJadwalModal, setShowJadwalModal] = useState(false);

    const scanBufferRef = useRef('');
    const scanTimerRef = useRef<number | null>(null);

    const themeStyle = {
        '--ks-green-dark': theme.primary_dark,
        '--ks-green': theme.primary,
        '--ks-teal': theme.mid,
        '--ks-blue': theme.accent,
        '--ks-blue-dark': theme.accent_dark,
        '--ks-accent-light': theme.accent_light ?? theme.accent,
        '--ks-bg': theme.bg_start,
        '--ks-bg-end': theme.bg_end,
        '--ks-soft': theme.soft,
        '--ks-border': theme.border,
        '--ks-border-blue': theme.border_accent,
        '--ks-shadow-rgb': theme.shadow_rgb,
        '--ks-accent-shadow-rgb': theme.accent_shadow_rgb,
    } as CSSProperties;

    // Live WIB digital clock
    useEffect(() => {
        const updateClock = () => {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            const ss = String(now.getSeconds()).padStart(2, '0');
            setClockTime(`${hh}:${mm}:${ss} WIB`);
            setClockDate(`${HARI_LIST[now.getDay()]}, ${now.getDate()} ${BULAN_LIST[now.getMonth()]} ${now.getFullYear()}`);
        };

        updateClock();
        const interval = window.setInterval(updateClock, 1000);
        return () => window.clearInterval(interval);
    }, []);

    const navigateWithLoading = useCallback((href: string, message = 'Membuka halaman...') => {
        setLoadingMessage(message);
        window.location.href = href;
    }, []);

    const handleCheckin = useCallback(
        (rawCode?: string) => {
            const code = (rawCode ?? kodebooking).trim();
            if (!code) {
                setWarning('Silakan masukkan atau scan kode booking antrian terlebih dahulu.');
                return;
            }
            setWarning(null);
            const target = `${urls.checkin}?kodebooking=${encodeURIComponent(code)}`;
            navigateWithLoading(target, `Mencari kodebooking ${code}...`);
        },
        [kodebooking, navigateWithLoading, urls.checkin],
    );

    const handleCheckinSubmit = (e: FormEvent) => {
        e.preventDefault();
        handleCheckin();
    };

    const handleReload = () => {
        setLoadingMessage('Memuat ulang halaman...');
        router.reload({
            onFinish: () => setLoadingMessage(null),
        });
    };

    // Global keyboard barcode/QR scanner support (like onScan.js)
    useEffect(() => {
        const handleKeyDown = (e: KeyboardEvent) => {
            if (showJadwalModal && e.key === 'Escape') {
                setShowJadwalModal(false);
                return;
            }

            const target = e.target as HTMLElement | null;
            const isTypingInField =
                target &&
                (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.isContentEditable);
            if (isTypingInField || e.ctrlKey || e.altKey || e.metaKey) {
                return;
            }

            if (e.key === 'Enter') {
                const scanned = scanBufferRef.current.trim();
                scanBufferRef.current = '';
                if (scanTimerRef.current) {
                    window.clearTimeout(scanTimerRef.current);
                    scanTimerRef.current = null;
                }
                if (scanned.length >= 4) {
                    setKodebooking(scanned);
                    handleCheckin(scanned);
                }
                return;
            }

            if (e.key.length === 1) {
                scanBufferRef.current += e.key;
                if (scanTimerRef.current) {
                    window.clearTimeout(scanTimerRef.current);
                }
                scanTimerRef.current = window.setTimeout(() => {
                    scanBufferRef.current = '';
                }, 120);
            }
        };

        window.addEventListener('keydown', handleKeyDown);
        return () => {
            window.removeEventListener('keydown', handleKeyDown);
            if (scanTimerRef.current) {
                window.clearTimeout(scanTimerRef.current);
            }
        };
    }, [handleCheckin, showJadwalModal]);

    return (
        <div
            style={{
                ...themeStyle,
                background: 'radial-gradient(circle at top right, var(--ks-bg) 0%, var(--ks-bg-end) 50%, #f8fafc 100%)',
            }}
            className="min-h-screen w-full overflow-x-hidden text-slate-900 select-none"
        >
            <Head title={`Anjungan Antrian - ${clinicTitle}`} />

            <div className="mx-auto flex min-h-screen max-w-[1440px] flex-col px-3 py-3 md:px-5 md:py-4">
                {/* Header */}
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
                                <img src={logoUrl} alt={`Logo ${clinicTitle}`} className="h-[54px] w-auto object-contain md:h-[60px]" />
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

                {/* Main Grid */}
                <main className="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-12">
                    {/* Left Panel: Action Buttons */}
                    <section
                        className="flex flex-col overflow-hidden rounded-[18px] bg-white lg:col-span-7"
                        style={{
                            border: '1px solid var(--ks-border-blue)',
                            boxShadow: '0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08)',
                        }}
                    >
                        <div
                            className="flex items-center justify-between gap-2 px-5 py-3.5 text-white"
                            style={{
                                background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue) 100%)',
                            }}
                        >
                            <div className="flex items-center gap-2 text-base font-bold md:text-lg">
                                <TicketIcon className="h-5 w-5" />
                                <span>Pilih Layanan Karcis Antrian</span>
                            </div>
                            <span
                                className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide"
                                style={{ color: 'var(--ks-green-dark)' }}
                            >
                                SENTUH UNTUK MEMILIH
                            </span>
                        </div>

                        <div className="flex flex-1 flex-col justify-center gap-3.5 p-5">
                            <a
                                href={urls.mandiri}
                                onClick={() => setLoadingMessage('Membuka Anjungan Mandiri...')}
                                className="group flex w-full items-center gap-4 rounded-2xl px-5 py-5 text-white transition-all duration-150 hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.985] md:gap-5 md:px-6"
                                style={{
                                    background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-teal) 100%)',
                                    boxShadow: '0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18)',
                                }}
                            >
                                <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-[14px] bg-white/20 md:h-16 md:w-16">
                                    <IdCardIcon className="h-8 w-8" />
                                </div>
                                <div className="min-w-0 flex-1">
                                    <h2 className="text-lg font-extrabold leading-tight tracking-wide md:text-2xl">
                                        ANJUNGAN MANDIRI
                                    </h2>
                                    <p className="mt-1 text-xs text-white/90 md:text-sm">
                                        Pendaftaran mandiri dengan NIK / Nomor Kartu BPJS &amp; Rujukan
                                    </p>
                                </div>
                                <ChevronRightIcon className="h-6 w-6 shrink-0 opacity-85 transition-transform group-hover:translate-x-1" />
                            </a>

                            <a
                                href={urls.bpjs}
                                onClick={() => setLoadingMessage('Membuka Antrian BPJS...')}
                                className="group flex w-full items-center gap-4 rounded-2xl px-5 py-5 text-white transition-all duration-150 hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.985] md:gap-5 md:px-6"
                                style={{
                                    background: 'linear-gradient(135deg, var(--ks-green) 0%, var(--ks-blue) 100%)',
                                    boxShadow: '0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18)',
                                }}
                            >
                                <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-[14px] bg-white/20 md:h-16 md:w-16">
                                    <ClipboardPlusIcon className="h-8 w-8" />
                                </div>
                                <div className="min-w-0 flex-1">
                                    <h2 className="text-lg font-extrabold leading-tight tracking-wide md:text-2xl">
                                        PASIEN BPJS (JKN)
                                    </h2>
                                    <p className="mt-1 text-xs text-white/90 md:text-sm">
                                        Ambil nomor antrian pendaftaran pasien peserta BPJS Kesehatan
                                    </p>
                                </div>
                                <ChevronRightIcon className="h-6 w-6 shrink-0 opacity-85 transition-transform group-hover:translate-x-1" />
                            </a>

                            <a
                                href={urls.umum}
                                onClick={() => setLoadingMessage('Membuka Antrian Umum...')}
                                className="group flex w-full items-center gap-4 rounded-2xl px-5 py-5 text-white transition-all duration-150 hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.985] md:gap-5 md:px-6"
                                style={{
                                    background: 'linear-gradient(135deg, var(--ks-blue-dark) 0%, var(--ks-accent-light) 100%)',
                                    boxShadow: '0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18)',
                                }}
                            >
                                <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-[14px] bg-white/20 md:h-16 md:w-16">
                                    <UserPlusIcon className="h-8 w-8" />
                                </div>
                                <div className="min-w-0 flex-1">
                                    <h2 className="text-lg font-extrabold leading-tight tracking-wide md:text-2xl">
                                        PASIEN UMUM (NON-JKN)
                                    </h2>
                                    <p className="mt-1 text-xs text-white/90 md:text-sm">
                                        Ambil nomor antrian pendaftaran pasien umum / asuransi non-BPJS
                                    </p>
                                </div>
                                <ChevronRightIcon className="h-6 w-6 shrink-0 opacity-85 transition-transform group-hover:translate-x-1" />
                            </a>
                        </div>

                        <div className="flex flex-wrap items-center justify-between gap-2.5 border-t border-slate-200 bg-slate-50 px-5 py-3">
                            <div className="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    onClick={handleReload}
                                    className="inline-flex cursor-pointer items-center gap-1.5 rounded-[10px] px-4 py-2 text-sm font-bold text-white transition hover:brightness-105"
                                    style={{
                                        background: 'linear-gradient(135deg, var(--ks-green-dark), var(--ks-green))',
                                    }}
                                >
                                    <RefreshCwIcon className="h-4 w-4" />
                                    Reload
                                </button>
                                <a
                                    href={urls.bpjs}
                                    onClick={() => setLoadingMessage('Membuka Antrian BPJS...')}
                                    className="inline-flex items-center gap-1.5 rounded-[10px] bg-white px-4 py-2 text-sm font-bold transition hover:brightness-95"
                                    style={{
                                        border: '1.5px solid var(--ks-blue)',
                                        color: 'var(--ks-blue-dark)',
                                    }}
                                >
                                    <UsersIcon className="h-4 w-4" />
                                    Antrian BPJS
                                </a>
                                <a
                                    href={urls.test}
                                    className="inline-flex items-center gap-1.5 rounded-[10px] border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-100"
                                >
                                    <PrinterIcon className="h-4 w-4" />
                                    Test Printer
                                </a>
                                <button
                                    type="button"
                                    onClick={() => setShowJadwalModal(true)}
                                    className="inline-flex cursor-pointer items-center gap-1.5 rounded-[10px] border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-100"
                                >
                                    <CalendarClockIcon className="h-4 w-4" />
                                    Jadwal Hari Ini ({jadwals.length})
                                </button>
                            </div>
                            <span className="text-xs text-slate-500">
                                Butuh bantuan? Hubungi petugas di meja informasi.
                            </span>
                        </div>
                    </section>

                    {/* Right Panel: Check-In & Info */}
                    <section
                        className="flex flex-col overflow-hidden rounded-[18px] bg-white lg:col-span-5"
                        style={{
                            border: '1px solid var(--ks-border-blue)',
                            boxShadow: '0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08)',
                        }}
                    >
                        <div
                            className="flex items-center justify-between gap-2 px-5 py-3.5 text-white"
                            style={{
                                background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue) 100%)',
                            }}
                        >
                            <div className="flex items-center gap-2 text-base font-bold md:text-lg">
                                <QrCodeIcon className="h-5 w-5" />
                                <span>Check-In &amp; Informasi Antrian</span>
                            </div>
                            <span
                                className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide"
                                style={{ color: 'var(--ks-blue-dark)' }}
                            >
                                SCAN / INPUT
                            </span>
                        </div>

                        <div className="flex flex-1 flex-col justify-between gap-4 p-5">
                            <div>
                                <form onSubmit={handleCheckinSubmit}>
                                    <label
                                        htmlFor="kodebooking"
                                        className="mb-2 block text-[15px] font-bold text-slate-800"
                                    >
                                        Scan QR Code Antrian atau Masukkan Kode Booking
                                    </label>
                                    <div className="flex overflow-hidden rounded-xl border border-slate-300 bg-white focus-within:ring-2 focus-within:ring-emerald-500/40">
                                        <span
                                            className="flex items-center justify-center pl-3.5 pr-2"
                                            style={{ color: 'var(--ks-green)' }}
                                        >
                                            <QrCodeIcon className="h-5 w-5" />
                                        </span>
                                        <input
                                            id="kodebooking"
                                            name="kodebooking"
                                            type="text"
                                            value={kodebooking}
                                            onChange={(e) => {
                                                setKodebooking(e.target.value);
                                                if (warning) {
                                                    setWarning(null);
                                                }
                                            }}
                                            placeholder="Contoh: 20261118A001"
                                            autoComplete="off"
                                            className="min-w-0 flex-1 border-0 bg-transparent px-2 py-3 text-base text-slate-900 placeholder:text-slate-400 focus:outline-none select-text"
                                        />
                                        <button
                                            type="submit"
                                            className="inline-flex cursor-pointer items-center gap-1.5 px-5 py-3 text-sm font-bold text-white transition hover:brightness-105 md:text-base"
                                            style={{
                                                background: 'linear-gradient(135deg, var(--ks-green-dark), var(--ks-green))',
                                            }}
                                        >
                                            <CheckCircle2Icon className="h-4 w-4" />
                                            Check-In
                                        </button>
                                    </div>
                                </form>

                                {warning && (
                                    <div className="mt-2 rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800">
                                        {warning}
                                    </div>
                                )}

                                <div className="mt-4 grid grid-cols-2 items-center gap-3 py-1 text-center">
                                    <div className="flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
                                        <img
                                            src={qrImageUrl}
                                            alt="QR Antrian"
                                            className="max-h-[155px] w-auto rounded object-contain"
                                        />
                                    </div>
                                    <div className="flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
                                        <img
                                            src={infoImageUrl}
                                            alt="Informasi Klinik"
                                            className="max-h-[155px] w-auto rounded object-contain"
                                        />
                                    </div>
                                </div>
                            </div>

                            <ul className="space-y-2 text-sm text-slate-700">
                                <li
                                    className="flex items-start gap-2.5 rounded-[10px] px-3 py-2"
                                    style={{ background: 'var(--ks-soft)', border: '1px solid var(--ks-border)' }}
                                >
                                    <span
                                        className="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold text-white"
                                        style={{ background: 'linear-gradient(135deg, var(--ks-green), var(--ks-blue))' }}
                                    >
                                        1
                                    </span>
                                    <span>
                                        Pilih kategori pasien (<strong>Anjungan Mandiri</strong>,{' '}
                                        <strong>BPJS</strong>, atau <strong>Umum</strong>) di sebelah kiri.
                                    </span>
                                </li>
                                <li
                                    className="flex items-start gap-2.5 rounded-[10px] px-3 py-2"
                                    style={{ background: 'var(--ks-soft)', border: '1px solid var(--ks-border)' }}
                                >
                                    <span
                                        className="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold text-white"
                                        style={{ background: 'linear-gradient(135deg, var(--ks-green), var(--ks-blue))' }}
                                    >
                                        2
                                    </span>
                                    <span>
                                        Untuk peserta <strong>Mobile JKN</strong>, silakan langsung scan barcode atau
                                        masukkan kode booking di atas.
                                    </span>
                                </li>
                                <li
                                    className="flex items-start gap-2.5 rounded-[10px] px-3 py-2"
                                    style={{ background: 'var(--ks-soft)', border: '1px solid var(--ks-border)' }}
                                >
                                    <span
                                        className="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold text-white"
                                        style={{ background: 'linear-gradient(135deg, var(--ks-green), var(--ks-blue))' }}
                                    >
                                        3
                                    </span>
                                    <span>
                                        Ambil karcis antrian tercetak dan tunggu panggilan nomor Anda di ruang tunggu.
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </section>
                </main>
            </div>

            {/* Modal Jadwal Dokter Hari Ini */}
            {showJadwalModal && (
                <div
                    className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="jadwal-modal-title"
                    onClick={() => setShowJadwalModal(false)}
                >
                    <div
                        className="flex max-h-[85vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div
                            className="flex items-center justify-between px-5 py-4 text-white"
                            style={{
                                background: 'linear-gradient(135deg, var(--ks-green-dark), var(--ks-blue))',
                            }}
                        >
                            <div>
                                <h3 id="jadwal-modal-title" className="text-lg font-extrabold">
                                    Jadwal Praktik Dokter Hari Ini
                                </h3>
                                <p className="text-xs text-white/90">{clockDate}</p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setShowJadwalModal(false)}
                                className="cursor-pointer rounded-lg bg-white/15 p-2 text-white transition hover:bg-white/25"
                                aria-label="Tutup jadwal"
                            >
                                <XIcon className="h-5 w-5" />
                            </button>
                        </div>

                        <div className="overflow-y-auto p-5">
                            {jadwals.length === 0 ? (
                                <p className="py-8 text-center text-sm text-slate-500">
                                    Tidak ada jadwal poliklinik aktif hari ini.
                                </p>
                            ) : (
                                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    {jadwals.map((j) => (
                                        <div
                                            key={j.id}
                                            className="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-emerald-400 hover:bg-white"
                                        >
                                            <div className="text-sm font-extrabold" style={{ color: 'var(--ks-green-dark)' }}>
                                                {j.namapoli}
                                            </div>
                                            <div className="mt-0.5 text-sm font-semibold text-slate-800">
                                                {j.namadokter}
                                            </div>
                                            <div className="mt-1.5 font-mono text-xs text-slate-600">
                                                Jam: {j.jampraktek}
                                            </div>
                                            <div className="mt-2.5 flex flex-wrap gap-1.5 text-xs font-semibold">
                                                <span className="rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-800">
                                                    JKN: {j.kuota_jkn}
                                                </span>
                                                <span className="rounded-full bg-sky-100 px-2.5 py-0.5 text-sky-800">
                                                    Umum: {j.kuota_nonjkn}
                                                </span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            )}

            {/* Loading Overlay */}
            {loadingMessage && (
                <div className="fixed inset-0 z-[60] flex flex-col items-center justify-center bg-slate-900/45 text-white backdrop-blur-[2px]">
                    <div className="flex flex-col items-center gap-3 rounded-2xl bg-white px-8 py-6 text-slate-800 shadow-2xl">
                        <span style={{ color: 'var(--ks-green)' }}>
                            <RefreshCwIcon className="h-8 w-8 animate-spin" />
                        </span>
                        <p className="text-sm font-bold">{loadingMessage}</p>
                    </div>
                </div>
            )}
        </div>
    );
}
