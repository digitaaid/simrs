import { Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { AnjunganShell } from '@/components/antrian/AnjunganShell';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

interface JadwalItem {
    id: number;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    libur?: number | boolean | null;
    kapasitas?: number | null;
    kuota_jkn?: number | null;
    kuota_nonjkn?: number | null;
}

interface Props {
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    theme: DisplayTheme;
    tanggal: string;
    pasienbaru: number;
    jenispasien: string;
    tanggalperiksa: string;
    jadwals: JadwalItem[];
    urls: {
        home: string;
        ambil: string;
    };
}

export default function AnjunganAntrianCreate(props: Props) {
    const { flash } = usePage<{ flash?: { error?: string; success?: string } }>().props;
    const [loadingMessage, setLoadingMessage] = useState<string | null>(null);
    const [processingId, setProcessingId] = useState<number | null>(null);

    const handleAmbil = (jadwal: JadwalItem) => {
        if (jadwal.libur || processingId !== null) {
            return;
        }
        setProcessingId(jadwal.id);
        setLoadingMessage('Memproses nomor antrian...');
        router.post(
            props.urls.ambil,
            {
                jadwal_id: jadwal.id,
                jenispasien: props.jenispasien,
                pasienbaru: props.pasienbaru,
                tanggalperiksa: props.tanggalperiksa,
            },
            {
                onFinish: () => {
                    setProcessingId(null);
                    setLoadingMessage(null);
                },
            },
        );
    };

    const labelPasien = `${props.pasienbaru ? 'Pasien Baru' : 'Pasien Lama'} • ${props.jenispasien === 'JKN' ? 'BPJS (JKN)' : 'Umum (Non-JKN)'}`;

    return (
        <AnjunganShell
            title={`Pilih Jadwal Dokter (${props.jenispasien})`}
            clinicTitle={props.clinicTitle}
            tagline={props.tagline}
            logoUrl={props.logoUrl}
            theme={props.theme}
            tanggal={props.tanggal}
            loadingMessage={loadingMessage}
        >
            <section
                className="flex flex-1 flex-col overflow-hidden rounded-[18px] bg-white"
                style={{
                    border: '1px solid var(--ks-border-blue)',
                    boxShadow: '0 8px 24px rgba(var(--ks-accent-shadow-rgb), 0.08)',
                }}
            >
                <div
                    className="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5 text-white"
                    style={{
                        background: 'linear-gradient(135deg, var(--ks-green-dark) 0%, var(--ks-blue) 100%)',
                    }}
                >
                    <div>
                        <span className="text-base font-bold md:text-lg">
                            Pilih Jadwal Dokter ({props.jenispasien})
                        </span>
                        <span className="ml-2 rounded bg-white/20 px-2 py-0.5 text-xs font-semibold">
                            {labelPasien}
                        </span>
                    </div>
                    <span
                        className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide"
                        style={{ color: 'var(--ks-green-dark)' }}
                    >
                        SENTUH JADWAL UNTUK AMBIL ANTRIAN
                    </span>
                </div>

                <div className="flex-1 p-5">
                    {flash?.error && (
                        <div className="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                            {flash.error}
                        </div>
                    )}

                    {props.jadwals.length === 0 ? (
                        <div className="rounded-xl border border-amber-200 bg-amber-50 px-6 py-10 text-center text-amber-800">
                            <div className="text-lg font-extrabold">
                                Tidak ada jadwal dokter tersedia untuk hari ini.
                            </div>
                            <p className="mt-1 text-sm">
                                Silakan kembali ke menu utama atau hubungi petugas pendaftaran.
                            </p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                            {props.jadwals.map((item) => {
                                const isLibur = Boolean(item.libur);
                                return (
                                    <button
                                        key={item.id}
                                        type="button"
                                        disabled={isLibur || processingId !== null}
                                        onClick={() => handleAmbil(item)}
                                        className={`flex flex-col rounded-2xl border p-4 text-left transition-all duration-150 ${
                                            isLibur
                                                ? 'cursor-not-allowed border-red-200 bg-red-50/70 opacity-80'
                                                : 'cursor-pointer border-slate-200 bg-white shadow-sm hover:-translate-y-0.5 hover:border-emerald-500 hover:shadow-md active:scale-[0.985]'
                                        }`}
                                    >
                                        <div className="mb-2.5 flex items-start justify-between gap-2">
                                            <span
                                                className={`rounded-md px-2 py-0.5 text-[11px] font-extrabold tracking-wide ${
                                                    isLibur
                                                        ? 'bg-red-600 text-white'
                                                        : 'bg-emerald-600 text-white'
                                                }`}
                                            >
                                                {isLibur ? 'DOKTER LIBUR' : 'TERSEDIA'}
                                            </span>
                                            <span className="rounded-md bg-sky-100 px-2 py-0.5 font-mono text-xs font-bold text-sky-800">
                                                {item.jampraktek}
                                            </span>
                                        </div>

                                        <h3
                                            className={`text-base font-extrabold leading-snug ${
                                                isLibur ? 'text-red-700' : ''
                                            }`}
                                            style={!isLibur ? { color: 'var(--ks-blue-dark)' } : undefined}
                                        >
                                            {item.namapoli}
                                        </h3>
                                        <div className="mt-1 text-sm font-semibold text-slate-800">
                                            {item.namadokter}
                                        </div>

                                        {(item.kapasitas || item.kuota_jkn || item.kuota_nonjkn) ? (
                                            <div className="mt-3 flex flex-wrap gap-2 border-t border-slate-100 pt-2.5 text-[11px] font-semibold text-slate-500">
                                                {item.kapasitas != null && <span>Kapasitas: {item.kapasitas}</span>}
                                                {item.kuota_jkn != null && <span>JKN: {item.kuota_jkn}</span>}
                                                {item.kuota_nonjkn != null && <span>Umum: {item.kuota_nonjkn}</span>}
                                            </div>
                                        ) : null}
                                    </button>
                                );
                            })}
                        </div>
                    )}
                </div>

                <div className="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-5 py-3.5">
                    <Link
                        href={props.urls.home}
                        onClick={() => setLoadingMessage('Kembali ke menu utama...')}
                        className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-red-700"
                    >
                        &larr; Kembali ke Menu Utama
                    </Link>
                    {processingId !== null && (
                        <span className="text-sm font-bold text-blue-700">
                            Memproses antrian...
                        </span>
                    )}
                </div>
            </section>
        </AnjunganShell>
    );
}
