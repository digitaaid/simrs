import { Head, Link } from '@inertiajs/react';
import { useEffect } from 'react';

interface Props {
    logoUrl: string;
    clinicTitle: string;
    printedAt: string;
    homeUrl: string;
}

export default function AnjunganAntrianTest({ logoUrl, clinicTitle, printedAt, homeUrl }: Props) {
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

    return (
        <div className="flex min-h-screen flex-col items-center justify-start bg-slate-100 p-4 print:bg-white print:p-0">
            <Head title={`Test Print Anjungan - ${clinicTitle}`} />

            <div
                className="w-[80mm] bg-white p-3 text-center font-sans text-slate-900 shadow print:shadow-none"
                style={{ maxWidth: '80mm' }}
            >
                <img src={logoUrl} alt={clinicTitle} className="mx-auto mb-1 h-10 object-contain" />
                <hr className="my-1 border-slate-400" />
                <div className="text-xs font-bold">Nomor Karcis Antrian</div>
                <div className="my-1 text-[50px] font-extrabold leading-none">TEST</div>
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
