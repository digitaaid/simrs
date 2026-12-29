import { Link } from '@inertiajs/react';
import { useState } from 'react';
import { AnjunganInfoCard, AnjunganShell } from '@/components/antrian/AnjunganShell';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

interface Props {
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    qrImageUrl: string;
    infoImageUrl: string;
    theme: DisplayTheme;
    tanggal: string;
    urls: {
        home: string;
        baru: string;
        lama: string;
    };
}

export default function AnjunganAntrianUmum(props: Props) {
    const [loadingMessage, setLoadingMessage] = useState<string | null>(null);

    return (
        <AnjunganShell
            title="Pasien Umum (Non-JKN)"
            clinicTitle={props.clinicTitle}
            tagline={props.tagline}
            logoUrl={props.logoUrl}
            theme={props.theme}
            tanggal={props.tanggal}
            loadingMessage={loadingMessage}
        >
            <div className="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-12">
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
                            background: 'linear-gradient(135deg, var(--ks-blue-dark) 0%, var(--ks-blue) 100%)',
                        }}
                    >
                        <span className="text-base font-bold md:text-lg">Pasien Umum (Non-JKN)</span>
                        <span
                            className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide"
                            style={{ color: 'var(--ks-blue-dark)' }}
                        >
                            PILIH KATEGORI
                        </span>
                    </div>

                    <div className="flex flex-1 flex-col justify-center gap-4 p-5">
                        <div>
                            <h2
                                className="text-xl font-extrabold md:text-2xl"
                                style={{ color: 'var(--ks-blue-dark)' }}
                            >
                                Apakah Anda Pasien Baru atau Lama?
                            </h2>
                            <p className="mt-1 text-sm text-slate-600">
                                Silakan pilih sesuai riwayat kunjungan Anda di fasilitas kesehatan kami.
                            </p>
                        </div>

                        <Link
                            href={props.urls.baru}
                            onClick={() => setLoadingMessage('Membuka jadwal dokter...')}
                            className="group flex w-full items-center gap-4 rounded-2xl px-6 py-6 text-white transition-all duration-150 hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.985]"
                            style={{
                                background: 'linear-gradient(135deg, var(--ks-green) 0%, var(--ks-blue) 100%)',
                                boxShadow: '0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18)',
                            }}
                        >
                            <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-[14px] bg-white/20 text-2xl font-extrabold">
                                +
                            </div>
                            <div className="min-w-0 flex-1">
                                <div className="text-lg font-extrabold tracking-wide md:text-2xl">
                                    PASIEN UMUM BARU
                                </div>
                                <div className="mt-1 text-xs text-white/90 md:text-sm">
                                    Belum pernah berobat / belum memiliki nomor rekam medis
                                </div>
                            </div>
                            <span className="text-2xl opacity-80 transition-transform group-hover:translate-x-1">
                                &rsaquo;
                            </span>
                        </Link>

                        <Link
                            href={props.urls.lama}
                            onClick={() => setLoadingMessage('Membuka jadwal dokter...')}
                            className="group flex w-full items-center gap-4 rounded-2xl px-6 py-6 text-white transition-all duration-150 hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.985]"
                            style={{
                                background: 'linear-gradient(135deg, var(--ks-blue) 0%, var(--ks-blue-dark) 100%)',
                                boxShadow: '0 8px 20px rgba(var(--ks-accent-shadow-rgb), 0.18)',
                            }}
                        >
                            <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-[14px] bg-white/20 text-2xl font-extrabold">
                                &#10003;
                            </div>
                            <div className="min-w-0 flex-1">
                                <div className="text-lg font-extrabold tracking-wide md:text-2xl">
                                    PASIEN UMUM LAMA
                                </div>
                                <div className="mt-1 text-xs text-white/90 md:text-sm">
                                    Sudah pernah berobat / sudah memiliki kartu berobat
                                </div>
                            </div>
                            <span className="text-2xl opacity-80 transition-transform group-hover:translate-x-1">
                                &rsaquo;
                            </span>
                        </Link>
                    </div>

                    <div className="flex items-center justify-between border-t border-slate-200 bg-slate-50 px-5 py-3.5">
                        <Link
                            href={props.urls.home}
                            onClick={() => setLoadingMessage('Kembali ke menu utama...')}
                            className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-red-700"
                        >
                            &larr; Kembali ke Menu Utama
                        </Link>
                    </div>
                </section>

                <AnjunganInfoCard
                    clinicTitle={props.clinicTitle}
                    qrImageUrl={props.qrImageUrl}
                    infoImageUrl={props.infoImageUrl}
                />
            </div>
        </AnjunganShell>
    );
}
