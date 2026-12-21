<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;

class WilayahIndonesiaRiltController extends Controller
{
    public function index(): Response
    {
        $provinsis = Provinsi::orderBy('name')->get(['code', 'name']);

        return Inertia::render('admin/WilayahIndonesiaIndex', [
            'provinsis' => $provinsis,
        ]);
    }

    public function kabupatens(Request $request): JsonResponse
    {
        $provinceCode = (string) $request->query('province_code', '');
        if ($provinceCode === '') {
            return response()->json(['items' => []]);
        }

        $items = Kabupaten::where('province_code', $provinceCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json(['items' => $items]);
    }

    public function kecamatans(Request $request): JsonResponse
    {
        $cityCode = (string) $request->query('city_code', '');
        if ($cityCode === '') {
            return response()->json(['items' => []]);
        }

        $items = Kecamatan::where('city_code', $cityCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json(['items' => $items]);
    }

    public function kelurahans(Request $request): JsonResponse
    {
        $districtCode = (string) $request->query('district_code', '');
        if ($districtCode === '') {
            return response()->json(['items' => []]);
        }

        $items = Kelurahan::where('district_code', $districtCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json(['items' => $items]);
    }
}
