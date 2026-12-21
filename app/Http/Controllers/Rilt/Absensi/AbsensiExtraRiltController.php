<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Absensi;

use App\Http\Controllers\Controller;
use App\Models\LokasiAbsensi;
use App\Models\ShiftPegawai;
use Inertia\Inertia;
use Inertia\Response;

class AbsensiExtraRiltController extends Controller
{
    public function lembur(): Response
    {
        return $this->renderModule(
            'lembur',
            'Pengajuan & Rekap Lembur',
            'Pengelolaan data lembur pegawai'
        );
    }

    public function lokasiPegawai(): Response
    {
        return $this->renderModule(
            'lembur-cuti-pegawai',
            'Lembur & Cuti Pegawai',
            'Monitoring lembur dan cuti seluruh pegawai'
        );
    }

    public function cuti(): Response
    {
        return $this->renderModule(
            'cuti',
            'Pengajuan Cuti',
            'Pengelolaan permohonan cuti pegawai'
        );
    }

    private function renderModule(string $mode, string $title, string $subtitle): Response
    {
        return Inertia::render('absensi/LemburCutiIndex', [
            'mode' => $mode,
            'title' => $title,
            'subtitle' => $subtitle,
            'stats' => [
                'lokasiCount' => LokasiAbsensi::count(),
                'shiftBulanIni' => ShiftPegawai::whereYear('tanggal', now()->year)
                    ->whereMonth('tanggal', now()->month)
                    ->count(),
            ],
        ]);
    }
}
