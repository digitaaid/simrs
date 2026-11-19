<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Kunjungan;
use App\Models\AsesmenIgd;
use App\Models\AsesmenKeperawatanIgd;
use App\Models\DischargePlanningIgd;
use App\Models\ResumeMedisIgd;
use App\Models\TriaseIgd;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RekamMedisController extends Controller
{
    public function resumerajal($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        if ($antrian?->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $antrian->kunjungan->dokters->nama . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($antrian->kunjungan->dokters->nama . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);

        $qrurl = QrCode::format('png')->size(150)->generate(route('resume.rajal', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobatdetails = $antrian->resepobatdetails;
        // return view('print.pdf_resumerajal',  compact('antrian','ttddokter','url'));
        $pdf = Pdf::loadView('print.pdf_resumerajal', compact('antrian', 'ttddokter', 'url', 'resepobatdetails'));
        return $pdf->stream('resumerajal.pdf');
    }
    public function resumerajalf($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        if ($antrian?->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $antrian->kunjungan->dokters->nama . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($antrian->kunjungan->dokters->nama . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);

        $qrurl = QrCode::format('png')->size(150)->generate(route('resume.rajal', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobatdetails = $antrian->resepfarmasidetails;
        // return view('print.pdf_resumerajal',  compact('antrian','ttddokter','url'));
        $pdf = Pdf::loadView('print.pdf_resumerajal', compact('antrian', 'ttddokter', 'url', 'resepobatdetails'));
        return $pdf->stream('resumerajal.pdf');
    }
    public function rajal_print($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        // ttd dokter
        if ($antrian?->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $antrian->kunjungan->dokters->nama . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($antrian->kunjungan->dokters->nama . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);
        // ttd d pasien
        $qrttdpasien = QrCode::format('png')->size(150)->generate($antrian->nama);
        $ttdpasien = "data:image/png;base64," . base64_encode($qrttdpasien);
        // ttd petugas
        $ttdpetugas = QrCode::format('png')->size(150)->generate($antrian->pic4->name ?? auth()->user()->name);
        $ttdpetugas = "data:image/png;base64," . base64_encode($ttdpetugas);
        // url
        $qrurl = QrCode::format('png')->size(150)->generate(route('rekammedis.rajal.print', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobat = $antrian->resepobat;
        $resepobatdetails = $antrian->resepobatdetails;
        $kunjungan = $antrian->kunjungan;
        // return view('print.pdf_rekammedis_rajal',  compact('antrian','ttddokter','url'));
        $pdf = Pdf::loadView('print.pdf_rekammedis_rajal', compact('antrian', 'kunjungan', 'resepobat', 'resepobatdetails', 'ttddokter', 'ttdpasien', 'ttdpetugas', 'url'));
        return $pdf->stream('resumerajal.pdf');
    }
    public function rajal_printf($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        // ttd dokter
        if ($antrian?->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $antrian->kunjungan->dokters->nama . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($antrian->kunjungan->dokters->nama . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);
        // ttd pasien
        $qrttdpasien = QrCode::format('png')->size(150)->generate($antrian->nama);
        $ttdpasien = "data:image/png;base64," . base64_encode($qrttdpasien);
        // ttd petugas
        $ttdpetugas = QrCode::format('png')->size(150)->generate($antrian->pic4->name ?? auth()->user()->name);
        $ttdpetugas = "data:image/png;base64," . base64_encode($ttdpetugas);
        // url
        $qrurl = QrCode::format('png')->size(150)->generate(route('rekammedis.rajal.print', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobat = $antrian->resepobat;
        $kunjungan = $antrian->kunjungan;
        $resepobatdetails = $kunjungan->resepfarmasidetails;
        // return view('print.pdf_rekammedis_rajal',  compact('antrian','ttddokter','url'));
        $pdf = Pdf::loadView('print.pdf_rekammedis_rajal', compact('antrian', 'kunjungan', 'resepobat', 'resepobatdetails', 'ttddokter', 'ttdpasien', 'ttdpetugas', 'url'));
        return $pdf->stream('resumerajal.pdf');
    }
    public function print_cpptranap(Request $request)
    {
        $kunjungan = Kunjungan::where('kode', $request->kode)->first();
        $inputs = $kunjungan->cppt_ranap;
        $qrurl = QrCode::format('png')->size(150)->generate(route('print.cpptranap') . "?kode=" . $kunjungan->kode);
        $url = "data:image/png;base64," . base64_encode($qrurl);
        // return view('print.pdf_cpptranap',  compact('kunjungan', 'inputs', 'url'));
        $pdf = Pdf::loadView('print.pdf_cpptranap', compact('kunjungan', 'inputs', 'url'));
        return $pdf->stream('pdf_cpptranap.pdf');
    }
    public function print_resumeranap(Request $request)
    {
        $kunjungan = Kunjungan::where('kode', $request->kode)->first();
        $resume = $kunjungan->resume_ranap;
        $qrurl = QrCode::format('png')->size(150)->generate(route('print.resumeranap') . "?kode=" . $kunjungan->kode);
        $url = "data:image/png;base64," . base64_encode($qrurl);
        // return view('print.pdf_resumeranap',  compact('kunjungan', 'resume', 'url'));
        $pdf = Pdf::loadView('print.pdf_resumeranap', compact('kunjungan', 'resume', 'url'));
        return $pdf->stream('pdf_resumeranap.pdf');
    }
    public function print_triase_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'triaseigd'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $triase = $kunjungan->triaseigd;
        $atsMatrix = TriaseIgd::atsMatrix();
        $levelMeta = TriaseIgd::levelMeta();

        $pdf = Pdf::loadView('print.pdf_triase_igd', compact('kunjungan', 'triase', 'atsMatrix', 'levelMeta'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Triase-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_asesmen_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'asesmenigd'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $asesmen = $kunjungan->asesmenigd;
        $jenisKasusOptions = AsesmenIgd::jenisKasusOptions();
        $gangguanPerilakuOptions = AsesmenIgd::gangguanPerilakuOptions();
        $kodeGambarOptions = AsesmenIgd::kodeGambarOptions();

        $pdf = Pdf::loadView('print.pdf_asesmen_igd', compact(
            'kunjungan',
            'asesmen',
            'jenisKasusOptions',
            'gangguanPerilakuOptions',
            'kodeGambarOptions'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Asesmen-Awal-Medis-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_asesmen_keperawatan_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'asesmenkeperawatanigd'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $asesmen = $kunjungan->asesmenkeperawatanigd;
        $masalahOptions = AsesmenKeperawatanIgd::masalahKeperawatanOptions();
        $implementasiOptions = AsesmenKeperawatanIgd::implementasiOptions();
        $tindakanOptions = AsesmenKeperawatanIgd::tindakanKolaborasiOptions();

        $pdf = Pdf::loadView('print.pdf_asesmen_keperawatan_igd', compact(
            'kunjungan',
            'asesmen',
            'masalahOptions',
            'implementasiOptions',
            'tindakanOptions'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Asesmen-Keperawatan-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_observasi_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'observasiigds'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $observasis = $kunjungan->observasiigds;

        $pdf = Pdf::loadView('print.pdf_observasi_igd', compact('kunjungan', 'observasis'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Observasi-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_discharge_planning_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'dischargeplanningigd'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $discharge = $kunjungan->dischargeplanningigd;
        $keadaanPulangOptions = DischargePlanningIgd::keadaanPulangOptions();

        $pdf = Pdf::loadView('print.pdf_discharge_planning_igd', compact(
            'kunjungan',
            'discharge',
            'keadaanPulangOptions'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Discharge-Planning-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_resume_medis_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'resumemedisigd'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $resume = $kunjungan->resumemedisigd;

        $pdf = Pdf::loadView('print.pdf_resume_medis_igd', compact('kunjungan', 'resume'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Resume-Medis-IGD-' . $kunjungan->kode . '.pdf');
    }

    public function print_berkas_igd($kodebooking)
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'dokters',
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'observasiigds',
            'dischargeplanningigd',
            'resumemedisigd',
        ])->where('kode', $kodebooking)->firstOrFail();

        $triase = $kunjungan->triaseigd;
        $atsMatrix = TriaseIgd::atsMatrix();
        $levelMeta = TriaseIgd::levelMeta();

        $asesmen = $kunjungan->asesmenigd;
        $jenisKasusOptions = AsesmenIgd::jenisKasusOptions();
        $gangguanPerilakuOptions = AsesmenIgd::gangguanPerilakuOptions();
        $kodeGambarOptions = AsesmenIgd::kodeGambarOptions();

        $asesmenKep = $kunjungan->asesmenkeperawatanigd;
        $masalahOptions = AsesmenKeperawatanIgd::masalahKeperawatanOptions();
        $implementasiOptions = AsesmenKeperawatanIgd::implementasiOptions();
        $tindakanOptions = AsesmenKeperawatanIgd::tindakanKolaborasiOptions();

        $observasis = $kunjungan->observasiigds;

        $discharge = $kunjungan->dischargeplanningigd;
        $keadaanPulangOptions = DischargePlanningIgd::keadaanPulangOptions();

        $resume = $kunjungan->resumemedisigd;

        $pdf = Pdf::loadView('print.pdf_berkas_igd', compact(
            'kunjungan',
            'triase',
            'atsMatrix',
            'levelMeta',
            'asesmen',
            'jenisKasusOptions',
            'gangguanPerilakuOptions',
            'kodeGambarOptions',
            'asesmenKep',
            'masalahOptions',
            'implementasiOptions',
            'tindakanOptions',
            'observasis',
            'discharge',
            'keadaanPulangOptions',
            'resume'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Berkas-IGD-' . $kunjungan->kode . '.pdf');
    }
}
