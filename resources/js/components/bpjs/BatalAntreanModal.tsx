import { FormEvent, useEffect, useState } from 'react';
import {
    riltButtonDangerClass,
    riltButtonSecondaryClass,
    riltInputClass,
} from '@/components/ui/FormField';
import { showRiltToast } from '@/lib/toast';

type Props = {
    open: boolean;
    kodebooking: string;
    labelPasien?: string;
    onClose: () => void;
    onSuccess: () => void;
};

function csrfHeaders(): Record<string, string> {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': token,
    };
}

export function BatalAntreanModal({ open, kodebooking, labelPasien, onClose, onSuccess }: Props) {
    const [keterangan, setKeterangan] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const [errorMsg, setErrorMsg] = useState<string | null>(null);

    useEffect(() => {
        if (open) {
            setKeterangan('');
            setErrorMsg(null);
        }
    }, [open, kodebooking]);

    if (!open) {
        return null;
    }

    const submit = async (e: FormEvent) => {
        e.preventDefault();
        setErrorMsg(null);

        const reason = keterangan.trim();
        if (reason.length < 3) {
            setErrorMsg('Alasan pembatalan wajib diisi minimal 3 karakter.');
            return;
        }

        setSubmitting(true);
        try {
            const response = await fetch('/bpjs/antrian/batal', {
                method: 'POST',
                headers: csrfHeaders(),
                body: JSON.stringify({
                    kodebooking,
                    keterangan: reason,
                }),
            });
            const data = (await response.json()) as {
                ok?: boolean;
                message?: string;
                errors?: Record<string, string[]>;
            };
            if (!response.ok || !data.ok) {
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : undefined;
                const msg = firstErr ?? data.message ?? 'Gagal membatalkan antrean di BPJS.';
                setErrorMsg(msg);
                showRiltToast('error', msg);
                return;
            }

            showRiltToast('success', data.message ?? 'Antrean berhasil dibatalkan.');
            onClose();
            onSuccess();
        } catch {
            const msg = 'Terjadi kesalahan jaringan saat menghubungi server.';
            setErrorMsg(msg);
            showRiltToast('error', msg);
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="batal-antrean-modal-title"
        >
            <div className="w-full max-w-md rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                <div className="flex items-center justify-between border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                    <div>
                        <h3 id="batal-antrean-modal-title" className="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            Batal Antrean BPJS
                        </h3>
                        <p className="font-mono text-xs text-slate-500 dark:text-slate-400">
                            {kodebooking}
                            {labelPasien ? ` · ${labelPasien}` : ''}
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="rounded-md px-2 py-1 text-xs text-slate-500 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800"
                    >
                        Tutup
                    </button>
                </div>

                <form onSubmit={submit} className="space-y-4 p-4">
                    <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[11px] text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200">
                        Tindakan ini akan mengirim pembatalan ke server BPJS (<code>POST /antrean/batal</code>) dan mengubah status antrean lokal menjadi batal (Task ID 99).
                    </div>

                    {errorMsg && (
                        <div className="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
                            {errorMsg}
                        </div>
                    )}

                    <label className="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Alasan Pembatalan
                        <textarea
                            rows={3}
                            className={`${riltInputClass} mt-1 font-normal`}
                            value={keterangan}
                            onChange={(e) => setKeterangan(e.target.value)}
                            placeholder="Contoh: Terjadi perubahan jadwal dokter, silakan daftar kembali."
                            required
                        />
                    </label>

                    <div className="flex items-center justify-end gap-2 border-t border-slate-200 pt-3 dark:border-slate-800">
                        <button type="button" onClick={onClose} className={riltButtonSecondaryClass}>
                            Kembali
                        </button>
                        <button type="submit" disabled={submitting} className={riltButtonDangerClass}>
                            {submitting ? 'Membatalkan…' : 'Ya, Batalkan Antrean'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
