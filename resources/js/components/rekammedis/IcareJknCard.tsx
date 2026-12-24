import { useState } from 'react';
import {
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import { PageCard } from '@/components/ui/PageCard';
import { showRiltToast } from '@/lib/toast';

interface IcareJknCardProps {
    kodebooking: string;
    jenispasien: string;
    nomorkartu: string | null;
    kodedokter: string | null;
}

export function IcareJknCard({
    kodebooking,
    jenispasien,
    nomorkartu,
    kodedokter,
}: IcareJknCardProps) {
    const [loading, setLoading] = useState(false);
    const [iframeUrl, setIframeUrl] = useState<string | null>(null);
    const [errorMessage, setErrorMessage] = useState<string | null>(null);
    const [cached, setCached] = useState(false);

    const isJkn = jenispasien === 'JKN';

    const fetchIcareUrl = async (force = false) => {
        setLoading(true);
        setErrorMessage(null);
        try {
            const csrf =
                document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
            const res = await fetch(
                `/rilt/rekam-medis/rajal/${encodeURIComponent(kodebooking)}/icare`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ force }),
                },
            );
            const json = await res.json();
            if (res.ok && json.ok && json.url) {
                setIframeUrl(json.url);
                setCached(Boolean(json.cached));
                showRiltToast(
                    'success',
                    json.cached
                        ? 'URL I-Care JKN dimuat dari cache.'
                        : 'Validasi I-Care JKN berhasil.',
                );
            } else {
                const msg = json.message || 'Gagal memuat I-Care JKN.';
                setErrorMessage(msg);
                setIframeUrl(null);
                showRiltToast('error', msg);
            }
        } catch {
            const msg = 'Terjadi kesalahan jaringan saat menghubungi layanan I-Care JKN.';
            setErrorMessage(msg);
            showRiltToast('error', msg);
        } finally {
            setLoading(false);
        }
    };

    return (
        <PageCard
            title="I-Care JKN"
            actions={
                isJkn ? (
                    <div className="flex flex-wrap items-center gap-2">
                        {iframeUrl && (
                            <>
                                <a
                                    href={iframeUrl}
                                    target="_blank"
                                    rel="noreferrer"
                                    className={riltButtonSecondaryClass}
                                >
                                    Buka Tab Baru
                                </a>
                                <button
                                    type="button"
                                    onClick={() => fetchIcareUrl(true)}
                                    disabled={loading}
                                    className={riltButtonSecondaryClass}
                                >
                                    {loading ? 'Memuat...' : 'Refresh'}
                                </button>
                            </>
                        )}
                        <button
                            type="button"
                            onClick={() => fetchIcareUrl(false)}
                            disabled={loading}
                            className={riltButtonPrimaryClass}
                        >
                            {loading
                                ? 'Memvalidasi...'
                                : iframeUrl
                                  ? 'Muat Ulang I-Care'
                                  : 'Validasi & Buka I-Care JKN'}
                        </button>
                    </div>
                ) : undefined
            }
        >
            <div className="space-y-3 text-xs text-slate-600">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        Riwayat pelayanan pasien BPJS (I-Care JKN). No Kartu:{' '}
                        <span className="font-mono font-semibold text-slate-800">
                            {nomorkartu || '-'}
                        </span>
                        <span className="mx-2 text-slate-300">|</span>
                        Kode Dokter BPJS:{' '}
                        <span className="font-mono font-semibold text-slate-800">
                            {kodedokter || '-'}
                        </span>
                    </div>
                    {isJkn ? (
                        <span className="rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                            Pasien JKN
                        </span>
                    ) : (
                        <span className="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                            Non-JKN
                        </span>
                    )}
                </div>

                {!isJkn && (
                    <div className="rounded border border-slate-200 bg-slate-50 p-3 text-slate-600">
                        I-Care JKN hanya tersedia untuk kunjungan pasien dengan jenis jaminan{' '}
                        <strong>JKN</strong>.
                    </div>
                )}

                {errorMessage && (
                    <div className="rounded border border-red-200 bg-red-50 p-3 text-red-700">
                        {errorMessage}
                    </div>
                )}

                {iframeUrl && (
                    <div className="space-y-1.5">
                        {cached && (
                            <div className="text-[11px] text-slate-500">
                                Menampilkan tautan aktif dari cache (berlaku 5 menit).
                            </div>
                        )}
                        <iframe
                            src={iframeUrl}
                            title="I-Care JKN"
                            className="h-[520px] w-full rounded border border-slate-200 bg-white"
                        />
                    </div>
                )}
            </div>
        </PageCard>
    );
}
