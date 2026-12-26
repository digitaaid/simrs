import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';
import {
    AlertTriangleIcon,
    CalendarIcon,
    CheckCircle2Icon,
    InfoIcon,
    SearchIcon,
    SearchXIcon,
    UsersIcon,
} from '@/components/layout/Icons';
import { BatalAntreanModal } from '@/components/bpjs/BatalAntreanModal';
import { Badge, type BadgeVariant } from '@/components/ui/Badge';
import { formatTanggalIndonesia, formatTanggalWaktuIndonesia } from '@/components/ui/DateInput';
import { EmptyState } from '@/components/ui/EmptyState';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

type Props = {
    kodebooking: string;
    antrian: Record<string, unknown> | null;
    taskid: Record<string, unknown>[];
    errorMsg: string | null;
};

const KNOWN_KEYS = new Set([
    'kodebooking',
    'noantrean',
    'tanggal',
    'jampraktek',
    'kodepoli',
    'kodedokter',
    'jeniskunjungan',
    'nomorreferensi',
    'norekammedis',
    'nik',
    'nokapst',
    'nohp',
    'sumberdata',
    'estimasidilayani',
    'createdtime',
    'ispeserta',
    'status',
]);

const JENIS_KUNJUNGAN_MAP: Record<string, string> = {
    '1': 'Rujukan FKTP',
    '2': 'Rujukan Internal',
    '3': 'Kontrol',
    '4': 'Rujukan Antar RS',
};

function asText(val: unknown): string {
    if (val === null || val === undefined || String(val).trim() === '') return '-';
    return String(val);
}

function formatEpochOrDateTime(val: unknown): string {
    if (val === null || val === undefined || String(val).trim() === '') return '-';

    const str = String(val).trim();
    if (/^\d{10,13}$/.test(str)) {
        const ms = str.length === 10 ? Number(str) * 1000 : Number(str);
        const date = new Date(ms);
        if (!Number.isNaN(date.getTime())) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            const hh = String(date.getHours()).padStart(2, '0');
            const mm = String(date.getMinutes()).padStart(2, '0');
            const ss = String(date.getSeconds()).padStart(2, '0');
            return `${formatTanggalIndonesia(`${y}-${m}-${d}`)}, ${hh}:${mm}:${ss} WIB`;
        }
    }

    // Handle "dd-mm-yyyy HH:mm:ss WIB" or ISO string from BPJS taskid
    const isoMatch = str.match(/^(\d{4})-(\d{2})-(\d{2})[T\s](\d{2}:\d{2})(?::(\d{2}))?/);
    if (isoMatch) {
        const formatted = formatTanggalWaktuIndonesia(`${isoMatch[1]}-${isoMatch[2]}-${isoMatch[3]} ${isoMatch[4]}`);
        return isoMatch[5] ? `${formatted}:${isoMatch[5]}` : formatted;
    }

    const dmyMatch = str.match(/^(\d{2})-(\d{2})-(\d{4})\s+(\d{2}:\d{2}(?::\d{2})?)(?:\s*(.*))?$/);
    if (dmyMatch) {
        const datePart = formatTanggalIndonesia(`${dmyMatch[3]}-${dmyMatch[2]}-${dmyMatch[1]}`);
        const tz = dmyMatch[5] ? ` ${dmyMatch[5]}` : '';
        return `${datePart}, ${dmyMatch[4]}${tz}`;
    }

    return str;
}

function getStatusVariant(status?: string): BadgeVariant {
    const s = (status ?? '').toLowerCase();
    if (s.includes('selesai')) return 'success';
    if (s.includes('batal')) return 'danger';
    if (s.includes('sedang') || s.includes('dilayani') || s.includes('checkin')) {
        return s.includes('belum') ? 'warning' : 'info';
    }
    if (s.includes('belum')) return 'warning';
    return 'neutral';
}

function getJenisKunjunganLabel(val: unknown): string {
    const raw = asText(val);
    if (raw === '-') return '-';
    return JENIS_KUNJUNGAN_MAP[raw] ? `${raw} — ${JENIS_KUNJUNGAN_MAP[raw]}` : raw;
}

function getPesertaInfo(val: unknown): { label: string; variant: BadgeVariant } {
    if (val === 1 || val === '1' || val === true) {
        return { label: 'Peserta BPJS', variant: 'success' };
    }
    if (val === 0 || val === '0' || val === false) {
        return { label: 'Non-JKN / Umum', variant: 'neutral' };
    }
    return { label: asText(val), variant: 'neutral' };
}

function InfoItem({
    label,
    value,
    mono = false,
    onCopy,
    copied = false,
}: {
    label: string;
    value: string;
    mono?: boolean;
    onCopy?: () => void;
    copied?: boolean;
}) {
    return (
        <div className="min-w-0">
            <dt className="text-[11px] font-medium text-slate-500 dark:text-slate-400">{label}</dt>
            <dd className="mt-0.5 flex items-center gap-1.5">
                <span
                    className={`break-all text-xs font-semibold text-slate-800 dark:text-slate-100 ${
                        mono ? 'font-mono' : ''
                    }`}
                >
                    {value}
                </span>
                {onCopy && value !== '-' && (
                    <button
                        type="button"
                        onClick={onCopy}
                        className="shrink-0 cursor-pointer rounded border border-slate-200 px-1.5 py-0.5 text-[10px] font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-100"
                    >
                        {copied ? 'Tersalin' : 'Salin'}
                    </button>
                )}
            </dd>
        </div>
    );
}

export default function AntreanKodebookingIndex({ kodebooking, antrian, taskid, errorMsg }: Props) {
    const [kode, setKode] = useState(kodebooking);
    const [copiedField, setCopiedField] = useState<string | null>(null);
    const [loading, setLoading] = useState(false);
    const [batalOpen, setBatalOpen] = useState(false);

    const copyText = (field: string, text: string) => {
        if (!text || text === '-') return;
        navigator.clipboard?.writeText(text).then(() => {
            setCopiedField(field);
            window.setTimeout(() => {
                setCopiedField((prev) => (prev === field ? null : prev));
            }, 1500);
        });
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();
        const trimmed = kode.trim();
        if (!trimmed) return;
        router.get(
            `/bpjs/antrian/antreankodebooking/${encodeURIComponent(trimmed)}`,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setLoading(true),
                onSuccess: (page) => {
                    const nextError = (page.props.errorMsg as string | null | undefined) ?? null;
                    if (nextError) {
                        showRiltToast('error', nextError);
                        return;
                    }
                    const nextAntrian = page.props.antrian as Props['antrian'];
                    if (nextAntrian) {
                        showRiltToast('success', 'Detail antrian kodebooking berhasil dimuat.');
                    } else {
                        showRiltToast('info', 'Proses selesai, data antrian tidak ditemukan.');
                    }
                },
                onError: () => showRiltToast('error', 'Gagal memuat detail antrian dari BPJS.'),
                onFinish: () => setLoading(false),
            },
        );
    };

    const extraEntries = useMemo(() => {
        if (!antrian) return [];
        return Object.entries(antrian).filter(([key]) => !KNOWN_KEYS.has(key));
    }, [antrian]);

    const tanggalRaw = antrian ? asText(antrian.tanggal) : '';
    const backToTanggalHref =
        tanggalRaw && /^\d{4}-\d{2}-\d{2}$/.test(tanggalRaw)
            ? `/bpjs/antrian/antreantanggal?tanggal=${encodeURIComponent(tanggalRaw)}`
            : '/bpjs/antrian/antreantanggal';

    const pesertaInfo = antrian ? getPesertaInfo(antrian.ispeserta) : null;
    const statusText = antrian ? asText(antrian.status) : '-';

    return (
        <AppLayout
            title="Antrian Per Kodebooking BPJS"
            subtitle="Detail informasi antrean dan riwayat Task ID berdasarkan kodebooking"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Antrian BPJS' },
                { label: 'Antrian Per Tanggal', href: backToTanggalHref },
                { label: 'Detail Kodebooking' },
            ]}
        >
            <Head title="Antrian Per Kodebooking BPJS" />

            <div className="space-y-4">
                <PageCard
                    title="Cari Antrian Per Kodebooking"
                    subtitle="Masukkan kodebooking untuk melihat detail antrean dan riwayat waktu layanan di server BPJS"
                    actions={
                        <Link href={backToTanggalHref} className={riltButtonSecondaryClass}>
                            Kembali ke Antrian Per Tanggal
                        </Link>
                    }
                >
                    <form onSubmit={submit} className="flex flex-wrap items-end gap-3">
                        <div className="min-w-0 flex-1 sm:max-w-sm">
                            <label
                                htmlFor="input-kodebooking"
                                className="block text-xs font-semibold text-slate-700 dark:text-slate-200"
                            >
                                Kodebooking
                            </label>
                            <div className="relative mt-1">
                                <SearchIcon className="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" />
                                <input
                                    id="input-kodebooking"
                                    className={`${riltInputClass} pl-8 font-mono`}
                                    value={kode}
                                    placeholder="Contoh: 6B209D9932EA0"
                                    onChange={(e) => setKode(e.target.value)}
                                    required
                                />
                            </div>
                        </div>
                        <button type="submit" disabled={loading} className={riltButtonPrimaryClass}>
                            {loading ? 'Mencari…' : 'Cari Antrian'}
                        </button>
                    </form>

                    {errorMsg && (
                        <div className="mt-4 flex items-start gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                            <AlertTriangleIcon className="mt-0.5 h-4 w-4 shrink-0" />
                            <span>{errorMsg}</span>
                        </div>
                    )}
                </PageCard>

                {!antrian && !errorMsg && (
                    <PageCard>
                        <EmptyState
                            icon={kodebooking ? <SearchXIcon className="h-5 w-5" /> : <SearchIcon className="h-5 w-5" />}
                            title={kodebooking ? 'Antrian tidak ditemukan' : 'Belum ada kodebooking dipilih'}
                            description={
                                kodebooking
                                    ? `Data antrean dengan kodebooking "${kodebooking}" tidak ditemukan di server BPJS.`
                                    : 'Masukkan kodebooking di kolom pencarian di atas untuk melihat rincian antrean dan riwayat Task ID.'
                            }
                        />
                    </PageCard>
                )}

                {antrian && (
                    <>
                        {/* Summary Header Card */}
                        <div className="overflow-hidden rounded-xl border border-line bg-surface shadow-xs">
                            <div className="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div className="flex items-start gap-3">
                                    <div className="flex h-14 min-w-14 shrink-0 flex-col items-center justify-center rounded-xl border border-brand-soft-border bg-brand-soft px-2.5 text-center">
                                        <span className="text-[10px] font-medium uppercase tracking-wide text-brand-soft-text opacity-80">
                                            Antrean
                                        </span>
                                        <span className="text-base font-extrabold leading-tight text-brand-soft-text">
                                            {asText(antrian.noantrean)}
                                        </span>
                                    </div>
                                    <div className="min-w-0">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <span className="font-mono text-base font-bold text-slate-900 dark:text-slate-100">
                                                {asText(antrian.kodebooking)}
                                            </span>
                                            <button
                                                type="button"
                                                onClick={() => copyText('header-kodebooking', asText(antrian.kodebooking))}
                                                className="cursor-pointer rounded-md border border-slate-200 px-2 py-0.5 text-[11px] font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                            >
                                                {copiedField === 'header-kodebooking' ? 'Tersalin!' : 'Salin'}
                                            </button>
                                            <Link
                                                href={`/bpjs/antrian/listtaskid?kodebooking=${encodeURIComponent(asText(antrian.kodebooking))}`}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Kelola Task ID
                                            </Link>
                                            {!statusText.toLowerCase().includes('batal') &&
                                                !statusText.toLowerCase().includes('selesai') && (
                                                    <button
                                                        type="button"
                                                        onClick={() => setBatalOpen(true)}
                                                        className={riltButtonDangerClass}
                                                    >
                                                        Batal Antrean
                                                    </button>
                                                )}
                                        </div>
                                        <div className="mt-1.5 flex flex-wrap items-center gap-2">
                                            <Badge variant={getStatusVariant(statusText)}>{statusText}</Badge>
                                            {pesertaInfo && (
                                                <Badge variant={pesertaInfo.variant}>{pesertaInfo.label}</Badge>
                                            )}
                                            {asText(antrian.sumberdata) !== '-' && (
                                                <Badge variant="info">{asText(antrian.sumberdata)}</Badge>
                                            )}
                                        </div>
                                    </div>
                                </div>

                                <div className="flex flex-wrap gap-4 border-t border-line pt-3 text-xs sm:border-t-0 sm:border-l sm:pt-0 sm:pl-4">
                                    <div>
                                        <div className="text-[11px] text-slate-500 dark:text-slate-400">
                                            Tanggal Periksa
                                        </div>
                                        <div className="mt-0.5 font-semibold text-slate-800 dark:text-slate-100">
                                            {formatTanggalIndonesia(tanggalRaw) || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <div className="text-[11px] text-slate-500 dark:text-slate-400">
                                            Jam Praktek
                                        </div>
                                        <div className="mt-0.5 font-mono font-semibold text-slate-800 dark:text-slate-100">
                                            {asText(antrian.jampraktek)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Grouped Detail Cards */}
                        <div className="grid gap-4 lg:grid-cols-2">
                            <PageCard
                                title={
                                    <span className="inline-flex items-center gap-1.5">
                                        <CalendarIcon className="h-4 w-4 text-teal-600 dark:text-teal-400" />
                                        Informasi Kunjungan
                                    </span>
                                }
                            >
                                <dl className="grid gap-x-4 gap-y-3 sm:grid-cols-2">
                                    <InfoItem label="Kode Poli" value={asText(antrian.kodepoli)} mono />
                                    <InfoItem label="Kode Dokter" value={asText(antrian.kodedokter)} mono />
                                    <InfoItem
                                        label="Tanggal Periksa"
                                        value={formatTanggalIndonesia(tanggalRaw) || '-'}
                                    />
                                    <InfoItem label="Jam Praktek" value={asText(antrian.jampraktek)} mono />
                                    <InfoItem
                                        label="Jenis Kunjungan"
                                        value={getJenisKunjunganLabel(antrian.jeniskunjungan)}
                                    />
                                    <InfoItem
                                        label="No. Referensi"
                                        value={asText(antrian.nomorreferensi)}
                                        mono
                                        onCopy={() => copyText('nomorreferensi', asText(antrian.nomorreferensi))}
                                        copied={copiedField === 'nomorreferensi'}
                                    />
                                    <InfoItem label="Sumber Data" value={asText(antrian.sumberdata)} />
                                    <InfoItem
                                        label="Estimasi Dilayani"
                                        value={formatEpochOrDateTime(antrian.estimasidilayani)}
                                    />
                                    <InfoItem
                                        label="Waktu Dibuat (Created)"
                                        value={formatEpochOrDateTime(antrian.createdtime)}
                                    />
                                </dl>
                            </PageCard>

                            <PageCard
                                title={
                                    <span className="inline-flex items-center gap-1.5">
                                        <UsersIcon className="h-4 w-4 text-teal-600 dark:text-teal-400" />
                                        Data Peserta &amp; Pasien
                                    </span>
                                }
                            >
                                <dl className="grid gap-x-4 gap-y-3 sm:grid-cols-2">
                                    <InfoItem
                                        label="No. Rekam Medis"
                                        value={asText(antrian.norekammedis)}
                                        mono
                                        onCopy={() => copyText('norekammedis', asText(antrian.norekammedis))}
                                        copied={copiedField === 'norekammedis'}
                                    />
                                    <InfoItem
                                        label="NIK"
                                        value={asText(antrian.nik)}
                                        mono
                                        onCopy={() => copyText('nik', asText(antrian.nik))}
                                        copied={copiedField === 'nik'}
                                    />
                                    <InfoItem
                                        label="No. Kartu BPJS"
                                        value={asText(antrian.nokapst)}
                                        mono
                                        onCopy={() => copyText('nokapst', asText(antrian.nokapst))}
                                        copied={copiedField === 'nokapst'}
                                    />
                                    <InfoItem label="No. HP" value={asText(antrian.nohp)} mono />
                                    <div className="sm:col-span-2">
                                        <dt className="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                            Status Kepesertaan
                                        </dt>
                                        <dd className="mt-1">
                                            {pesertaInfo && (
                                                <Badge variant={pesertaInfo.variant}>{pesertaInfo.label}</Badge>
                                            )}
                                        </dd>
                                    </div>
                                </dl>
                            </PageCard>
                        </div>

                        {/* Task ID Timeline */}
                        <PageCard
                            title="Riwayat Task ID (BPJS)"
                            subtitle={
                                taskid.length > 0
                                    ? `${taskid.length} tahapan waktu tercatat di server BPJS`
                                    : 'Belum ada riwayat Task ID yang tercatat'
                            }
                        >
                            {taskid.length === 0 ? (
                                <EmptyState
                                    icon={<InfoIcon className="h-5 w-5" />}
                                    title="Belum ada Task ID"
                                    description="Server BPJS belum mengembalikan catatan Task ID untuk kodebooking ini."
                                    className="py-6"
                                />
                            ) : (
                                <ol className="relative ml-3 space-y-4 border-l-2 border-slate-200 pl-6 dark:border-slate-700">
                                    {taskid.map((t, idx) => {
                                        const idStr = asText(t.taskid);
                                        const isCancel = idStr === '99';
                                        return (
                                            <li key={`${idStr}-${idx}`} className="relative">
                                                <span
                                                    className={`absolute -left-[35px] flex h-6 w-6 items-center justify-center rounded-full border-2 border-surface text-[10px] font-bold text-white shadow-xs ${
                                                        isCancel
                                                            ? 'bg-rose-500'
                                                            : 'bg-teal-600 dark:bg-teal-500'
                                                    }`}
                                                >
                                                    {idStr}
                                                </span>

                                                <div className="flex flex-col gap-2 rounded-lg border border-slate-200 bg-slate-50/70 p-3 dark:border-slate-700 dark:bg-slate-800/40 sm:flex-row sm:items-center sm:justify-between">
                                                    <div className="min-w-0">
                                                        <div className="flex items-center gap-2">
                                                            <span className="text-xs font-semibold text-slate-800 dark:text-slate-100">
                                                                {asText(t.taskname)}
                                                            </span>
                                                            {isCancel ? (
                                                                <Badge variant="danger">Dibatalkan</Badge>
                                                            ) : (
                                                                <CheckCircle2Icon className="h-3.5 w-3.5 shrink-0 text-emerald-500" />
                                                            )}
                                                        </div>
                                                    </div>

                                                    <div className="grid shrink-0 grid-cols-1 gap-x-6 gap-y-1.5 text-xs sm:grid-cols-2">
                                                        <div>
                                                            <div className="text-[10px] font-medium uppercase tracking-wide text-slate-400">
                                                                Waktu RS
                                                            </div>
                                                            <div className="font-mono font-medium text-slate-700 dark:text-slate-200">
                                                                {formatEpochOrDateTime(t.wakturs)}
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div className="text-[10px] font-medium uppercase tracking-wide text-slate-400">
                                                                Waktu BPJS
                                                            </div>
                                                            <div className="font-mono font-medium text-slate-700 dark:text-slate-200">
                                                                {formatEpochOrDateTime(t.waktu)}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        );
                                    })}
                                </ol>
                            )}
                        </PageCard>

                        {/* Extra raw fields fallback (if BPJS returns new/unlisted keys) */}
                        {extraEntries.length > 0 && (
                            <details className="rounded-xl border border-line bg-surface p-4 text-xs shadow-xs">
                                <summary className="cursor-pointer font-semibold text-slate-700 dark:text-slate-200">
                                    Data Teknis Lainnya ({extraEntries.length})
                                </summary>
                                <dl className="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                    {extraEntries.map(([key, val]) => (
                                        <InfoItem key={key} label={key} value={asText(val)} mono />
                                    ))}
                                </dl>
                            </details>
                        )}

                        <BatalAntreanModal
                            open={batalOpen}
                            kodebooking={asText(antrian.kodebooking)}
                            onClose={() => setBatalOpen(false)}
                            onSuccess={() => router.reload({ only: ['antrian', 'taskid', 'errorMsg'] })}
                        />
                    </>
                )}
            </div>
        </AppLayout>
    );
}
