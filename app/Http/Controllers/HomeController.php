<?php

namespace App\Http\Controllers;

use App\Models\Dokter;

class HomeController extends Controller
{
    public function landingpage()
    {
        $dokters = Dokter::where('status', 1)->get();
        return view('kitasehat', compact('dokters'));
    }
}
