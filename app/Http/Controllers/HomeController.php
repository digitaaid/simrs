<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pengaturan;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function landingpage()
    {
        if (! Pengaturan::current()->isLandingPageAktif()) {
            return Auth::check()
                ? redirect()->route('home')
                : redirect()->route('login');
        }

        $dokters = Dokter::where('status', 1)->get();
        $jadwals = JadwalDokter::with(['dokter', 'unit'])
            ->orderBy('hari')
            ->orderBy('jampraktek')
            ->get();
        $units = Unit::where('status', 1)->get();

        return view('landingpage', compact('dokters', 'jadwals', 'units'));
    }
}
