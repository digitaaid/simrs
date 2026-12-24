import { Head, Link, router } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import {
    Badge,
    Button,
    EmptyState,
    MaskedSensitiveValue,
    PageCard,
    riltInputClass,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout';
import { showRiltToast } from '@/lib/toast';

interface PasienInfo {
    norm: string;
    nama: string;
    nik: string | null;
    nomorkartu: string | null;
    tgl_lahir: string | null;
    gender: string | null;
    alamat: string | null;
}

interface Props {
    identitas: string;
    noidentitas: string;
    pasien: PasienInfo | null;
}

const IDENTITY_META: Record<string, { label: string; placeholder: string }> = {
    norm: { label: 'No RM', placeholder: 'Contoh: 000004468' },
    nik: { label: 'NIK', placeholder: 'Masukkan 16 digit NIK...' },
    noka: { label: 'No Kartu BPJS', placeholder: 'Masukkan 13 digit No Kartu BPJS...' },
};

const BULAN_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

function formatTanggalId(iso: string | null): string {
    if (!iso) return '—';
    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
    if (!match) return iso;
    const [, y, m, d] = match;
    const bulan = BULAN_ID[Number(m) - 1] ?? m;
    return `${Number(d)} ${bulan} ${y}`;
}

function hitungUsia(iso: string | null): string | null {
    if (!iso) return null;
    const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
    if (!match) return null;
    const birth = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
    if (Number.isNaN(birth.getTime())) return null;
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const mDiff = today.getMonth() - birth.getMonth();
    if (mDiff < 0 || (mDiff === 0 && today.getDate() < birth.getDate())) {
        age -= 1;
    }
    if (age < 0) return null;
    if (age === 0) {
        let months =
            (today.getFullYear() - birth.getFullYear()) * 12 +
            (today.getMonth() - birth.getMonth());
        if (today.getDate() < birth.getDate()) months -= 1;
        return months > 0 ? `${months} bln` : '< 1 bln';
    }
    return `${age} thn`;
}

function CopyButton({ value, label }: { value: string; label: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = async () => {
        try {
            await navigator.clipboard.writeText(value);
            setCopied(true);
            showRiltToast('success', `${label} disalin ke clipboard.`);
            setTimeout(() => setCopied(false), 1500);
        } catch {
            showRiltToast('error', `Gagal menyalin ${label}.`);
        }
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={`Salin ${label}`}
            aria-label={`Salin ${label}`}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? (
                <svg className="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            ) : (
                <svg className="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
            )}
        </button>
    );
}

export default function PasienLabel({ identitas, noidentitas, pasien }: Props) {
    const [type, setType] = useState(identitas || 'norm');
    const [value, setValue] = useState(noidentitas || '');
    const [isSearching, setIsSearching] = useState(false);
    const [showPdfPreview, setShowPdfPreview] = useState(false);

    useEffect(() => {
        setType(identitas || 'norm');
    }, [identitas]);

    useEffect(() => {
        setValue(noidentitas || '');
        setShowPdfPreview(false);
    }, [noidentitas]);

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        const trimmed = value.trim();
        if (!trimmed) {
            showRiltToast('warning', 'Masukkan nomor identitas pasien terlebih dahulu.');
            return;
        }
        router.get(
            '/rilt/label-pasien',
            { identitas: type, noidentitas: trimmed },
            {
                preserveState: true,
                preserveScroll: true,
                onStart: () => setIsSearching(true),
                onFinish: () => setIsSearching(false),
            },
        );
    };

    const handleReset = () => {
        setValue('');
        setShowPdfPreview(false);
        router.get(
            '/rilt/label-pasien',
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => setIsSearching(true),
                onFinish: () => setIsSearching(false),
            },
        );
    };

    const printUrl = pasien
        ? `/rilt/pasien/print-label?norm=${encodeURIComponent(pasien.norm)}`
        : '';

    const activeMeta = IDENTITY_META[type] ?? IDENTITY_META.norm;
    const searchedLabel = IDENTITY_META[identitas]?.label ?? identitas.toUpperCase();
    const usia = pasien ? hitungUsia(pasien.tgl_lahir) : null;
    const genderText =
        pasien?.gender === 'L' ? 'Laki-laki' : pasien?.gender === 'P' ? 'Perempuan' : '—';

    return (
        <AppLayout
            title="Label Pasien"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pasien', href: '/rilt/pasien' },
                { label: 'Label Pasien' },
            ]}
        >
            <Head title="Label Pasien" />

            <div className="space-y-4">
                {/* Search Card */}
                <PageCard
                    title="Cari Pasien untuk Cetak Label"
                    subtitle="Pilih jenis identitas lalu masukkan nomor pasien untuk melihat pratinjau dan mencetak label."
                    actions={
                        <Link
                            href="/rilt/pasien"
                            className="inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-7"
                        >
                            Daftar Pasien
                        </Link>
                    }
                >
                    <form onSubmit={handleSearch} className="space-y-3">
                        {/* Segmented Identity Selector */}
                        <div className="flex flex-wrap items-center gap-1.5">
                            {Object.entries(IDENTITY_META).map(([key, meta]) => {
                                const active = type === key;
                                return (
                                    <button
                                        key={key}
                                        type="button"
                                        onClick={() => setType(key)}
                                        className={`cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-medium transition ${
                                            active
                                                ? 'border-brand bg-brand text-white shadow-xs'
                                                : 'border-slate-200 bg-surface text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800'
                                        }`}
                                    >
                                        {meta.label}
                                    </button>
                                );
                            })}
                        </div>

                        <div className="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <div className="relative max-w-md flex-1">
                                <svg
                                    className="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    strokeWidth={2}
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                                <input
                                    type="text"
                                    value={value}
                                    onChange={(e) => setValue(e.target.value)}
                                    placeholder={activeMeta.placeholder}
                                    aria-label={`Nomor ${activeMeta.label}`}
                                    className={`${riltInputClass} pr-9 pl-9 font-mono`}
                                    required
                                />
                                {value && (
                                    <button
                                        type="button"
                                        onClick={() => setValue('')}
                                        aria-label="Bersihkan input"
                                        title="Bersihkan input"
                                        className="absolute top-1/2 right-2.5 inline-flex h-5 w-5 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-slate-400 hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                                    >
                                        <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </button>
                                )}
                            </div>

                            <div className="flex items-center gap-2">
                                <Button
                                    type="submit"
                                    variant="primary"
                                    size="md"
                                    loading={isSearching}
                                >
                                    {isSearching ? 'Mencari...' : 'Cari Pasien'}
                                </Button>
                                {noidentitas && (
                                    <Button
                                        type="button"
                                        variant="secondary"
                                        size="md"
                                        onClick={handleReset}
                                        disabled={isSearching}
                                    >
                                        Reset
                                    </Button>
                                )}
                            </div>
                        </div>
                    </form>
                </PageCard>

                {/* Result / Empty State */}
                {!noidentitas ? (
                    <PageCard title="Pratinjau & Cetak Label">
                        <EmptyState
                            title="Belum ada pasien dipilih"
                            description="Masukkan No RM, NIK, atau No Kartu BPJS pada kolom pencarian di atas untuk menampilkan detail dan mencetak label pasien."
                            icon={
                                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round">
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                    <rect x="6" y="14" width="12" height="8" rx="1" />
                                </svg>
                            }
                        />
                    </PageCard>
                ) : pasien ? (
                    <PageCard
                        title="Hasil Pencarian Label"
                        badge={<Badge variant="success">Pasien ditemukan</Badge>}
                        actions={
                            <>
                                <Link
                                    href={`/rilt/pasien/edit/${encodeURIComponent(pasien.norm)}`}
                                    className="inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 bg-surface px-3 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-7"
                                >
                                    Edit Pasien
                                </Link>
                                <Button
                                    variant="secondary"
                                    size="md"
                                    onClick={() => setShowPdfPreview((prev) => !prev)}
                                >
                                    {showPdfPreview ? 'Sembunyikan PDF' : 'Pratinjau PDF'}
                                </Button>
                                <a
                                    href={printUrl}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex min-h-8 items-center justify-center gap-1.5 rounded-lg border border-transparent bg-brand px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-hover sm:min-h-7"
                                >
                                    <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                        <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                        <rect x="6" y="14" width="12" height="8" rx="1" />
                                    </svg>
                                    Cetak Label PDF
                                </a>
                            </>
                        }
                    >
                        <div className="grid grid-cols-1 gap-5 lg:grid-cols-12">
                            {/* Left: Patient Info */}
                            <div className="space-y-3 lg:col-span-7">
                                <div className="flex flex-wrap items-center gap-2">
                                    <h3 className="text-base font-bold text-slate-900 dark:text-slate-100">
                                        {pasien.nama}
                                    </h3>
                                    <Badge variant={pasien.gender === 'P' ? 'danger' : pasien.gender === 'L' ? 'info' : 'neutral'}>
                                        {genderText}
                                    </Badge>
                                </div>

                                <dl className="divide-y divide-slate-100 rounded-xl border border-slate-200 px-3.5 dark:divide-slate-800 dark:border-slate-800">
                                    <div className="flex items-center justify-between gap-4 py-2.5 text-xs">
                                        <dt className="text-slate-500 dark:text-slate-400">No Rekam Medis</dt>
                                        <dd className="flex items-center gap-1 font-mono font-semibold text-slate-900 dark:text-slate-100">
                                            <span>{pasien.norm}</span>
                                            <CopyButton value={pasien.norm} label="No RM" />
                                        </dd>
                                    </div>
                                    <div className="flex items-center justify-between gap-4 py-2.5 text-xs">
                                        <dt className="text-slate-500 dark:text-slate-400">NIK</dt>
                                        <dd className="flex items-center gap-1 font-mono text-slate-800 dark:text-slate-200">
                                            {pasien.nik ? (
                                                <>
                                                    <MaskedSensitiveValue
                                                        value={pasien.nik}
                                                        label="NIK"
                                                        auditSource="detail"
                                                        auditField="nik"
                                                        auditNorm={pasien.norm}
                                                    />
                                                    <CopyButton value={pasien.nik} label="NIK" />
                                                </>
                                            ) : (
                                                <span>—</span>
                                            )}
                                        </dd>
                                    </div>
                                    <div className="flex items-center justify-between gap-4 py-2.5 text-xs">
                                        <dt className="text-slate-500 dark:text-slate-400">No Kartu BPJS</dt>
                                        <dd className="flex items-center gap-1 font-mono text-slate-800 dark:text-slate-200">
                                            {pasien.nomorkartu ? (
                                                <>
                                                    <MaskedSensitiveValue
                                                        value={pasien.nomorkartu}
                                                        label="No Kartu BPJS"
                                                    />
                                                    <CopyButton value={pasien.nomorkartu} label="No Kartu BPJS" />
                                                </>
                                            ) : (
                                                <span>—</span>
                                            )}
                                        </dd>
                                    </div>
                                    <div className="flex items-center justify-between gap-4 py-2.5 text-xs">
                                        <dt className="text-slate-500 dark:text-slate-400">Tanggal Lahir / Usia</dt>
                                        <dd className="font-medium text-slate-800 dark:text-slate-200">
                                            {formatTanggalId(pasien.tgl_lahir)}
                                            {usia && (
                                                <span className="ml-1.5 text-slate-500 dark:text-slate-400">
                                                    ({usia})
                                                </span>
                                            )}
                                        </dd>
                                    </div>
                                    <div className="flex flex-col gap-0.5 py-2.5 text-xs sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                        <dt className="shrink-0 text-slate-500 dark:text-slate-400">Alamat</dt>
                                        <dd className="text-slate-700 sm:text-right dark:text-slate-300">
                                            {pasien.alamat || '—'}
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            {/* Right: Sticker Label Preview */}
                            <div className="space-y-2 lg:col-span-5">
                                <div className="text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                    Simulasi Stiker Label
                                </div>
                                <div className="rounded-xl border-2 border-dashed border-slate-300 bg-white p-4 text-slate-900 shadow-xs dark:border-slate-600 dark:bg-slate-50">
                                    <div className="flex items-start justify-between gap-2 border-b border-slate-200 pb-2">
                                        <div>
                                            <div className="text-[10px] font-semibold uppercase tracking-wider text-slate-500">
                                                No. RM
                                            </div>
                                            <div className="font-mono text-lg leading-tight font-bold tracking-wider text-slate-900">
                                                {pasien.norm}
                                            </div>
                                        </div>
                                        <span className="rounded border border-slate-300 px-1.5 py-0.5 font-mono text-[10px] font-bold">
                                            {pasien.gender || '-'}
                                        </span>
                                    </div>
                                    <div className="mt-2 space-y-1 text-xs leading-snug">
                                        <div className="text-sm font-bold uppercase text-slate-900">
                                            {pasien.nama}
                                        </div>
                                        <div className="text-[11px] text-slate-700">
                                            Tgl Lahir: <span className="font-semibold">{formatTanggalId(pasien.tgl_lahir)}</span>
                                            {usia ? ` (${usia})` : ''}
                                        </div>
                                        <div className="font-mono text-[10px] text-slate-600">
                                            NIK:{' '}
                                            {pasien.nik ? (
                                                <MaskedSensitiveValue value={pasien.nik} label="NIK" />
                                            ) : (
                                                '—'
                                            )}
                                        </div>
                                        <div className="font-mono text-[10px] text-slate-600">
                                            BPJS:{' '}
                                            {pasien.nomorkartu ? (
                                                <MaskedSensitiveValue
                                                    value={pasien.nomorkartu}
                                                    label="No Kartu BPJS"
                                                />
                                            ) : (
                                                '—'
                                            )}
                                        </div>
                                        <div className="line-clamp-2 pt-0.5 text-[10px] text-slate-500">
                                            {pasien.alamat || '—'}
                                        </div>
                                    </div>
                                </div>
                                <p className="text-[11px] text-slate-400 dark:text-slate-500">
                                    * Pratinjau ini hanya simulasi tata letak. Hasil akhir mengikuti format PDF cetak label.
                                </p>
                            </div>
                        </div>

                        {/* Optional Inline PDF Preview */}
                        {showPdfPreview && (
                            <div className="mt-5 overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
                                <div className="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-medium text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-200">
                                    <span>Pratinjau Dokumen PDF Label</span>
                                    <a
                                        href={printUrl}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="font-medium text-brand hover:underline"
                                    >
                                        Buka di tab baru ↗
                                    </a>
                                </div>
                                <iframe
                                    src={printUrl}
                                    title={`Pratinjau Label PDF ${pasien.norm}`}
                                    className="h-[420px] w-full bg-slate-100"
                                />
                            </div>
                        )}
                    </PageCard>
                ) : (
                    <PageCard
                        title="Hasil Pencarian Label"
                        badge={<Badge variant="danger">Tidak ditemukan</Badge>}
                    >
                        <EmptyState
                            title="Data pasien tidak ditemukan"
                            description={`Tidak ditemukan pasien dengan ${searchedLabel} "${noidentitas}". Periksa kembali nomor yang dimasukkan atau coba jenis identitas lainnya.`}
                            icon={
                                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.8} strokeLinecap="round" strokeLinejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                    <line x1="8" x2="14" y1="11" y2="11" />
                                </svg>
                            }
                            action={
                                <Button variant="secondary" onClick={handleReset}>
                                    Reset Pencarian
                                </Button>
                            }
                        />
                    </PageCard>
                )}
            </div>
        </AppLayout>
    );
}
