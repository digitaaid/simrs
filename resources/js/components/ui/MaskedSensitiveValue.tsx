import { useState } from 'react';
import {
    logSensitiveAccess,
    maskSensitiveValue,
    type SensitiveAccessSource,
    type SensitiveField,
} from '@/lib/sensitive';
import { showRiltToast } from '@/lib/toast';

export interface MaskedSensitiveValueProps {
    value: string;
    label?: string;
    auditSource?: SensitiveAccessSource;
    auditField?: SensitiveField;
    auditNorm?: string;
    auditEndpoint?: string;
    className?: string;
}

/**
 * Komponen reusable pola Click-to-Reveal untuk data sensitif (mis. NIK / KTP).
 * Nilai default ter-masking, diklik untuk menampilkan/menyembunyikan,
 * disertai toast notifikasi dan pencatatan ActivityLog.
 */
export function MaskedSensitiveValue({
    value,
    label = 'NIK',
    auditSource,
    auditField = 'nik',
    auditNorm,
    auditEndpoint,
    className = '',
}: MaskedSensitiveValueProps) {
    const [visible, setVisible] = useState(false);

    const handleToggle = () => {
        setVisible((prev) => {
            const next = !prev;
            if (next) {
                if (auditSource) {
                    logSensitiveAccess('reveal', auditSource, auditField, auditNorm, auditEndpoint);
                }
                showRiltToast(
                    'info',
                    `${label} ditampilkan. Aktivitas ini tercatat di log aktifitas.`,
                );
            } else {
                showRiltToast('info', `${label} disembunyikan kembali.`);
            }
            return next;
        });
    };

    return (
        <button
            type="button"
            onClick={handleToggle}
            title={
                visible
                    ? `Klik untuk menyembunyikan ${label}`
                    : `Klik untuk menampilkan ${label} (tercatat di log aktifitas)`
            }
            aria-label={visible ? `Sembunyikan ${label}` : `Tampilkan ${label}`}
            className={`inline-flex cursor-pointer items-center rounded px-1 py-0.5 font-mono tracking-wide transition hover:bg-slate-200/70 focus-visible:ring-2 focus-visible:ring-brand-ring focus-visible:outline-none dark:hover:bg-slate-700/70 ${className}`}
        >
            {visible ? value : maskSensitiveValue(value)}
        </button>
    );
}
