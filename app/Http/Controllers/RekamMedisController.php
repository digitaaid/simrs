<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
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
        $antrian = Antrian::with(['pasien', 'kunjungan.units', 'kunjungan.dokters', 'units', 'dokters', 'asesmenrajal', 'resepobatdetails'])
            ->where('kodebooking', $kodebooking)
            ->firstOrFail();
        $namaDokter = $antrian->kunjungan?->dokters?->nama ?? $antrian->dokters?->nama ?? $antrian->namadokter ?? '-';
        if ($antrian->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $namaDokter . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($namaDokter . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);

        $qrurl = QrCode::format('png')->size(150)->generate(route('resume.rajal', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobatdetails = $antrian->resepobatdetails ?? collect();
        $pdf = Pdf::loadView('print.pdf_resumerajal', compact('antrian', 'ttddokter', 'url', 'resepobatdetails'));
        return $pdf->stream('resumerajal.pdf');
    }
    public function resumerajalf($kodebooking)
    {
        $antrian = Antrian::with(['pasien', 'kunjungan.units', 'kunjungan.dokters', 'units', 'dokters', 'asesmenrajal', 'resepobatdetails', 'resepfarmasidetails'])
            ->where('kodebooking', $kodebooking)
            ->firstOrFail();
        $namaDokter = $antrian->kunjungan?->dokters?->nama ?? $antrian->dokters?->nama ?? $antrian->namadokter ?? '-';
        if ($antrian->asesmenrajal?->waktu_asesmen_dokter) {
            $qrttddokter = QrCode::format('png')->size(150)->generate('E-Sign ' . $namaDokter . ' waktu ' . $antrian->asesmenrajal->waktu_asesmen_dokter);
        } else {
            $qrttddokter = QrCode::format('png')->size(150)->generate($namaDokter . ' belum melakukan E-Sign pada resume rawat jalan ini');
        }
        $ttddokter = "data:image/png;base64," . base64_encode($qrttddokter);

        $qrurl = QrCode::format('png')->size(150)->generate(route('resume.rajal', $antrian->kodebooking));
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $resepobatdetails = ($antrian->resepfarmasidetails && $antrian->resepfarmasidetails->count())
            ? $antrian->resepfarmasidetails
            : ($antrian->resepobatdetails ?? collect());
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
        $kunjungan = Kunjungan::with([
            'pasien',
            'units',
            'beds',
            'dokters',
            'asesmenranap',
            'cppt_ranap' => fn ($q) => $q->orderBy('tgl_input', 'asc'),
        ])->where('kode', $request->kode)->firstOrFail();

        $inputs = $kunjungan->cppt_ranap;
        $qrurl = QrCode::format('png')->size(150)->generate(route('print.cpptranap') . "?kode=" . $kunjungan->kode);
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $pdf = Pdf::loadView('print.pdf_cpptranap', compact('kunjungan', 'inputs', 'url'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('CPPT-Ranap-RM6-RI-' . $kunjungan->kode . '.pdf');
    }
    public function print_handover_ranap(Request $request)
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'units',
            'beds',
            'dokters',
            'asesmenranap',
            'hand_over_ranap' => fn ($q) => $q->orderBy('waktu_serah_terima', 'asc'),
        ])->where('kode', $request->kode)->firstOrFail();

        $items = $kunjungan->hand_over_episode;
        $pdf = Pdf::loadView('print.pdf_handover_ranap', compact('kunjungan', 'items'))
            ->setPaper('a4', 'landscape');
        return $pdf->stream('Hand-Over-Ranap-RM3.1-RI-' . $kunjungan->kode . '.pdf');
    }
    public function print_discharge_planning_ranap(Request $request)
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'units',
            'beds',
            'dokters',
            'asesmenranap',
            'discharge_planning_ranap',
        ])->where('kode', $request->kode)->firstOrFail();

        $planning = $kunjungan->discharge_planning_ranap;
        $pdf = Pdf::loadView('print.pdf_discharge_planning_ranap', compact('kunjungan', 'planning'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('Discharge-Planning-Ranap-RM11-RI-' . $kunjungan->kode . '.pdf');
    }
    public function print_resumeranap(Request $request)
    {
        $kunjungan = Kunjungan::with(['pasien', 'units', 'beds', 'dokters', 'resume_ranap'])
            ->where('kode', $request->kode)
            ->firstOrFail();
        $resume = $kunjungan->resume_ranap;
        $dokterDpjp = null;
        if ($resume?->dokter_dpjp) {
            $dokterDpjp = Dokter::where('nama', $resume->dokter_dpjp)->first();
        }
        $dokterDpjp = $dokterDpjp ?? $kunjungan->dokters;

        $qrurl = QrCode::format('png')->size(150)->generate(route('print.resumeranap') . "?kode=" . $kunjungan->kode);
        $url = "data:image/png;base64," . base64_encode($qrurl);
        $pdf = Pdf::loadView('print.pdf_resumeranap', compact('kunjungan', 'resume', 'dokterDpjp', 'url'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('Resume-Medis-Ranap-' . $kunjungan->kode . '.pdf');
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

    public function print_asesmen_keperawatan_rajal($kodebooking)
    {
        $antrian = Antrian::with(['pasien', 'kunjungan', 'dokters', 'units', 'asesmenrajal'])
            ->where('kodebooking', $kodebooking)
            ->firstOrFail();

        $asesmen = $antrian->asesmenrajal;
        $kunjungan = $antrian->kunjungan;

        $pdf = Pdf::loadView('print.pdf_asesmen_keperawatan_rajal', compact(
            'antrian',
            'kunjungan',
            'asesmen'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Asesmen-Keperawatan-Rajal-' . $antrian->kodebooking . '.pdf');
    }

    public function print_asesmen_medis_rajal($kodebooking)
    {
        $antrian = Antrian::with(['pasien', 'kunjungan', 'dokters', 'units', 'asesmenrajal', 'resepobatdetails'])
            ->where('kodebooking', $kodebooking)
            ->firstOrFail();

        $asesmen = $antrian->asesmenrajal;
        $kunjungan = $antrian->kunjungan;
        $resepDetails = $antrian->resepobatdetails ?? collect();

        $pdf = Pdf::loadView('print.pdf_asesmen_medis_rajal', compact(
            'antrian',
            'kunjungan',
            'asesmen',
            'resepDetails'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Asesmen-Medis-Rajal-' . $antrian->kodebooking . '.pdf');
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

    public function print_spri_ranap($id)
    {
        $spri = \App\Models\SuratPerintahRawatInap::findOrFail($id);
        $pdf = Pdf::loadView('print.pdf_spri_ranap', compact('spri'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream($spri->kode_rm . '-' . ($spri->norm ?? $spri->id) . '.pdf');
    }

    public function print_asesmen_ranap($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'asesmenranap'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $asesmen = $kunjungan->asesmenranap;
        $organKiri = \App\Models\AsesmenRanap::ORGAN_KIRI;
        $organKanan = \App\Models\AsesmenRanap::ORGAN_KANAN;
        $dischargeOptions = \App\Models\AsesmenRanap::DISCHARGE_OPTIONS;

        $pdf = Pdf::loadView('print.pdf_asesmen_ranap', compact(
            'kunjungan',
            'asesmen',
            'organKiri',
            'organKanan',
            'dischargeOptions'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('RM2-RI-Asesmen-Medis-Ranap-' . $kodebooking . '.pdf');
    }

    public function print_implementasi_evaluasi_ranap($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'units', 'beds', 'implementasi_evaluasi_ranap'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $items = $kunjungan->implementasi_evaluasi_episode;
        $pdf = Pdf::loadView('print.pdf_implementasi_evaluasi_ranap', compact('kunjungan', 'items'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('RM7-RI-Implementasi-Evaluasi-Ranap-' . $kodebooking . '.pdf');
    }

    public function print_grafik_ranap($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'units', 'beds', 'grafik_ranap'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $items = $kunjungan->grafik_episode;
        $sheets = \App\Services\GrafikChartService::buildSheets($items, $kunjungan);
        foreach ($sheets as &$sheet) {
            $sheet['chartPng'] = \App\Services\GrafikChartService::renderChartPngBase64($sheet['days'], $sheet['slotMap']);
        }
        unset($sheet);

        $pdf = Pdf::loadView('print.pdf_grafik_ranap', compact('kunjungan', 'items', 'sheets'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('RM7.22-RI-Grafik-' . $kodebooking . '.pdf');
    }

    public function print_perintah_lisan_ranap($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'units', 'beds', 'perintah_lisan_ranap'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $items = $kunjungan->perintah_lisan_episode;
        $pdf = Pdf::loadView('print.pdf_perintah_lisan_ranap', compact('kunjungan', 'items'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('RM2.1-RI-Perintah-Lisan-SBAR-TBAK-' . $kodebooking . '.pdf');
    }

    public function print_resume_keperawatan_ranap($kodebooking)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokters', 'units', 'beds', 'resume_keperawatan_ranap'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $resume = $kunjungan->resume_keperawatan_ranap;
        $edukasiOptions = \App\Models\ResumeKeperawatanRanap::EDUKASI_OPTIONS;
        $pdf = Pdf::loadView('print.pdf_resume_keperawatan_ranap', compact('kunjungan', 'resume', 'edukasiOptions'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('RM12-RI-Resume-Keperawatan-Ranap-' . $kodebooking . '.pdf');
    }
}
