import { useState } from 'react';
import { CheckIcon, CopyIcon } from '@/components/layout/Icons';

export type SepItem = {
    noSep?: string | null;
    tglSep?: string | null;
    tglPlgSep?: string | null;
    noKartu?: string | null;
    nama?: string | null;
    poli?: string | null;
    poliNama?: string | null;
    diagnosa?: string | null;
    jnsPelayanan?: string | null;
    kelasRawat?: string | null;
    noRujukan?: string | null;
};

export function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export async function postJson<T = Record<string, unknown>>(
    url: string,
    body: Record<string, unknown>,
    method: 'POST' | 'DELETE' = 'POST',
): Promise<{ ok: boolean; status: number; data: T }> {
    const res = await fetch(url, {
        method,
        headers: csrfHeaders(),
        body: JSON.stringify(body),
    });
    const data = (await res.json().catch(() => ({}))) as T;
    return { ok: res.ok, status: res.status, data };
}

export function getNestedString(obj: Record<string, unknown>, path: string): string | null {
    const parts = path.split('.');
    let current: unknown = obj;
    for (const part of parts) {
        if (current && typeof current === 'object' && part in (current as Record<string, unknown>)) {
            current = (current as Record<string, unknown>)[part];
        } else {
            return null;
        }
    }
    if (current === null || current === undefined) return null;
    const str = String(current).trim();
    return str === '' ? null : str;
}

export function isPulang(tglPlgSep?: string | null): boolean {
    if (!tglPlgSep) return false;
    const v = tglPlgSep.trim();
    return v !== '' && v !== '-' && v !== '0000-00-00';
}

export function formatKelasRawat(kelas?: string | null): string | null {
    if (!kelas) return null;
    const v = kelas.trim();
    if (!v || v === '-') return null;
    if (/^kelas/i.test(v)) return v;
    return `Kelas ${v}`;
}

export function isRawatInap(jns?: string | null, fallback?: string): boolean {
    const v = (jns ?? fallback ?? '').toLowerCase();
    return v === '1' || v.includes('inap');
}

export function CopyButton({ value, label }: { value: string; label: string }) {
    const [copied, setCopied] = useState(false);

    const handleCopy = async () => {
        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(value);
            } else {
                const ta = document.createElement('textarea');
                ta.value = value;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            setCopied(true);
            window.setTimeout(() => setCopied(false), 1500);
        } catch {
            // Abaikan bila izin clipboard ditolak browser
        }
    };

    return (
        <button
            type="button"
            onClick={handleCopy}
            title={copied ? 'Tersalin!' : `Salin ${label}`}
            aria-label={copied ? `${label} tersalin` : `Salin ${label}`}
            className="inline-flex h-5 w-5 shrink-0 cursor-pointer items-center justify-center rounded text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            {copied ? (
                <CheckIcon className="h-3 w-3 text-emerald-600 dark:text-emerald-400" />
            ) : (
                <CopyIcon className="h-3 w-3" />
            )}
        </button>
    );
}

export function DetailRow({
    label,
    value,
    mono = false,
}: {
    label: string;
    value?: string | null;
    mono?: boolean;
}) {
    return (
        <div className="flex flex-col gap-0.5 rounded-lg border border-slate-100 bg-slate-50/70 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/40">
            <span className="text-[10px] font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500">
                {label}
            </span>
            <span
                className={`text-xs font-medium text-slate-800 dark:text-slate-100 ${
                    mono ? 'font-mono' : ''
                } ${!value ? 'italic text-slate-400 dark:text-slate-500' : 'break-words'}`}
            >
                {value ?? '-'}
            </span>
        </div>
    );
}

export const BULAN_OPTIONS = [
    { value: '1', label: 'Januari' },
    { value: '2', label: 'Februari' },
    { value: '3', label: 'Maret' },
    { value: '4', label: 'April' },
    { value: '5', label: 'Mei' },
    { value: '6', label: 'Juni' },
    { value: '7', label: 'Juli' },
    { value: '8', label: 'Agustus' },
    { value: '9', label: 'September' },
    { value: '10', label: 'Oktober' },
    { value: '11', label: 'November' },
    { value: '12', label: 'Desember' },
];
