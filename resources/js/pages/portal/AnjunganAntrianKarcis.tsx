import { Head, Link } from '@inertiajs/react';
import { useEffect } from 'react';

interface AntrianTicket {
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
    estimasi: string | null;
}

interface Props {
    logoUrl: string;
    clinicTitle: string;
    antrian: AntrianTicket;
    printedAt: string;
    homeUrl: string;
}

function getJenisKunjunganLabel(jenis: number | null): string | null {
    switch (jenis) {
        case 1:
            return 'RUJUKAN FKTP';
        case 2:
            return 'RUJUKAN INTERNAL';
        case 3:
            return 'SURAT KONTROL';
        case 4:
            return 'RUJUKAN ANTAR RS';
        default:
            return null;
    }
}

export default function AnjunganAntrianKarcis({ logoUrl, clinicTitle, antrian, printedAt, homeUrl }: Props) {
    useEffect(() => {
        const printTimer = window.setTimeout(() => {
            window.print();
        }, 250);

        const redirectTimer = window.setTimeout(() => {
            window.location.href = homeUrl;
        }, 4000);

        return () => {
            window.clearTimeout(printTimer);
            window.clearTimeout(redirectTimer);
        };
    }, [homeUrl]);

    const jenisLabel = getJenisKunjunganLabel(antrian.jeniskunjungan);

    return (
        <div className="flex min-h-screen flex-col items-center justify-start bg-slate-100 p-4 print:bg-white print:p-0">
            <Head title={`Karcis Antrian ${antrian.nomorantrean} - ${clinicTitle}`} />

            <div
                className="w-[80mm] bg-white p-3 text-center font-sans text-slate-900 shadow print:shadow-none"
                style={{ maxWidth: '80mm' }}
            >
                <img src={logoUrl} alt={clinicTitle} className="mx-auto mb-1 h-10 object-contain" />
                <hr className="my-1 border-slate-400" />
                <div className="text-xs font-bold">Nomor Karcis Antrian</div>
                <div className="my-1 text-[50px] font-extrabold leading-none">{antrian.nomorantrean}</div>
                <div className="text-xs font-bold">
                    PASIEN {antrian.pasienbaru ? 'BARU' : 'LAMA'}{' '}
                    {antrian.jenispasien === 'JKN' ? 'BPJS' : 'UMUM'}
                </div>

                {jenisLabel && (
                    <div className="mt-2 text-[10px] leading-tight">
                        <div className="font-semibold">{jenisLabel}</div>
                        {antrian.jeniskunjungan !== 2 && <div>{antrian.nomorreferensi || '-'}</div>}
                        <div className="mt-1 font-semibold">SEP</div>
                        <div>{antrian.sep || 'Belum Cetak SEP'}</div>
                    </div>
                )}

                <div className="mt-2 text-[10px] leading-tight">
                    {antrian.nama && <div className="font-bold">{antrian.nama}</div>}
                    {antrian.nomorkartu_masked && <div>{antrian.nomorkartu_masked}</div>}
                    <div>{antrian.namapoli}</div>
                    <div>{antrian.namadokter}</div>
                    <div>Jam Praktek {antrian.jampraktek}</div>
                    {antrian.estimasi && (
                        <>
                            <div className="mt-1">Estimasi Dilayani</div>
                            <div>{antrian.estimasi}</div>
                        </>
                    )}
                </div>

                <hr className="my-2 border-slate-400" />
                <div className="text-[8px] leading-tight text-slate-600">
                    <div>{printedAt}</div>
                    <div>Semoga selalu diberikan kesembuhan dan kesehatan. Terimakasih.</div>
                </div>
            </div>

            <div className="mt-4 flex gap-2 print:hidden">
                <button
                    type="button"
                    onClick={() => window.print()}
                    className="rounded-lg bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700"
                >
                    Cetak Ulang
                </button>
                <Link
                    href={homeUrl}
                    className="rounded-lg bg-slate-700 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800"
                >
                    Kembali ke Anjungan
                </Link>
            </div>
        </div>
    );
}
