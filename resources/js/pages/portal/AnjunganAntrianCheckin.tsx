import { Link, router, usePage } from '@inertiajs/react';
import { type FormEvent, useState } from 'react';
import { AnjunganInfoCard, AnjunganShell } from '@/components/antrian/AnjunganShell';
import { type DisplayTheme } from '@/components/antrian/QueueDisplayShell';

interface AntrianDetail {
    kodebooking: string;
    nomorantrean: string;
    pasienbaru: boolean;
    jenispasien: string;
    jeniskunjungan: number | null;
    nomorreferensi: string | null;
    sep: string | null;
    nama: string | null;
    nomorkartu_masked: string | null;
    namapoli: string;
    namadokter: string;
    jampraktek: string;
    tanggalperiksa: string;
    taskid: number;
    estimasi: string | null;
    printUrl: string;
}

interface Props {
    clinicTitle: string;
    tagline: string;
    logoUrl: string;
    qrImageUrl: string;
    infoImageUrl: string;
    theme: DisplayTheme;
    tanggal: string;
    kodebooking: string;
    antrian: AntrianDetail | null;
    notFound: boolean;
    urls: {
        home: string;
        checkin: string;
        proses: string;
    };
}

export default function AnjunganAntrianCheckin(props: Props) {
    const { flash } = usePage<{ flash?: { error?: string } }>().props;
    const [kode, setKode] = useState(props.kodebooking);
    const [loadingMessage, setLoadingMessage] = useState<string | null>(null);

    const handleSearch = (e: FormEvent) => {
        e.preventDefault();
        const trimmed = kode.trim();
        if (!trimmed) {
            return;
        }
        setLoadingMessage('Mencari kode booking...');
        router.get(
            props.urls.checkin,
            { kodebooking: trimmed },
            { onFinish: () => setLoadingMessage(null) },
        );
    };

    const handleProsesCheckin = () => {
        if (!props.antrian) {
            return;
        }
        setLoadingMessage('Memproses check-in & membuka karcis...');
        router.post(
            props.urls.proses,
            { kodebooking: props.antrian.kodebooking },
            { onFinish: () => setLoadingMessage(null) },
        );
    };

    return (
        <AnjunganShell
            title="Check-in Kode Booking"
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
                            background: 'linear-gradient(135deg, var(--ks-blue-dark) 0%, var(--ks-teal) 100%)',
                        }}
                    >
                        <span className="text-base font-bold md:text-lg">Check-in Kode Booking</span>
                        <span className="rounded bg-white px-2 py-0.5 text-[11px] font-bold tracking-wide text-slate-800">
                            SCAN QR / INPUT
                        </span>
                    </div>

                    <div className="flex-1 space-y-4 p-5">
                        {flash?.error && (
                            <div className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                                {flash.error}
                            </div>
                        )}

                        <form onSubmit={handleSearch} className="flex flex-col gap-2 sm:flex-row">
                            <input
                                type="text"
                                value={kode}
                                onChange={(e) => setKode(e.target.value)}
                                placeholder="Masukkan atau scan kode booking..."
                                autoFocus
                                className="flex-1 rounded-xl border border-slate-300 px-4 py-3 font-mono text-lg font-bold uppercase tracking-wider text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                            <button
                                type="submit"
                                className="rounded-xl bg-blue-600 px-6 py-3 text-sm font-extrabold text-white shadow hover:bg-blue-700"
                            >
                                Cari Booking
                            </button>
                        </form>

                        {props.notFound && (
                            <div className="rounded-xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-800">
                                <strong>Kode Booking Tidak Ditemukan.</strong> Pastikan kode booking yang dimasukkan
                                atau dipindai sudah benar.
                            </div>
                        )}

                        {props.antrian && (
                            <div className="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                                <div className="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-200 pb-3">
                                    <div>
                                        <div className="text-xs font-bold uppercase tracking-wide text-emerald-700">
                                            Nomor Antrian
                                        </div>
                                        <div className="font-mono text-4xl font-extrabold text-emerald-900">
                                            {props.antrian.nomorantrean}
                                        </div>
                                    </div>
                                    <div className="text-right">
                                        <span className="inline-block rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-bold text-white">
                                            {props.antrian.jenispasien === 'JKN' ? 'BPJS (JKN)' : 'UMUM (NON-JKN)'}
                                        </span>
                                        <div className="mt-1 font-mono text-xs font-bold text-slate-600">
                                            Kode: {props.antrian.kodebooking}
                                        </div>
                                    </div>
                                </div>

                                <div className="mt-3 grid grid-cols-1 gap-2 text-sm text-slate-800 sm:grid-cols-2">
                                    <div>
                                        <span className="text-xs text-slate-500">Pasien</span>
                                        <div className="font-bold">{props.antrian.nama || '-'}</div>
                                    </div>
                                    <div>
                                        <span className="text-xs text-slate-500">No Kartu BPJS</span>
                                        <div className="font-mono font-semibold">
                                            {props.antrian.nomorkartu_masked || '-'}
                                        </div>
                                    </div>
                                    <div>
                                        <span className="text-xs text-slate-500">Poliklinik</span>
                                        <div className="font-bold">{props.antrian.namapoli}</div>
                                    </div>
                                    <div>
                                        <span className="text-xs text-slate-500">Dokter</span>
                                        <div className="font-bold">{props.antrian.namadokter}</div>
                                    </div>
                                    <div>
                                        <span className="text-xs text-slate-500">Tanggal / Jam Praktek</span>
                                        <div className="font-semibold">
                                            {props.antrian.tanggalperiksa} ({props.antrian.jampraktek})
                                        </div>
                                    </div>
                                    <div>
                                        <span className="text-xs text-slate-500">Estimasi Dilayani</span>
                                        <div className="font-semibold">{props.antrian.estimasi || '-'}</div>
                                    </div>
                                </div>

                                <div className="mt-4 flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        onClick={handleProsesCheckin}
                                        className="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-extrabold text-white shadow hover:bg-emerald-700"
                                    >
                                        Check-in &amp; Cetak Karcis
                                    </button>
                                </div>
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
