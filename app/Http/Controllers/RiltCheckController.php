<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RiltCheckController extends Controller
{
    /**
     * Tampilkan halaman pengecekan fitur Laravel RILT.
     */
    public function index(): Response
    {
        $dbConnected = false;
        $dbDriver = config('database.default');

        try {
            DB::connection()->getPdo();
            $dbConnected = true;
        } catch (\Throwable) {
            $dbConnected = false;
        }

        $cacheWorking = false;
        try {
            Cache::put('rilt_health_check', 'ok', 10);
            $cacheWorking = Cache::get('rilt_health_check') === 'ok';
        } catch (\Throwable) {
            $cacheWorking = false;
        }

        return Inertia::render('RiltFeatureCheck', [
            'environment' => [
                'phpVersion' => PHP_VERSION,
                'laravelVersion' => app()->version(),
                'appEnv' => (string) config('app.env'),
                'dbConnected' => $dbConnected,
                'dbDriver' => (string) $dbDriver,
                'cacheWorking' => $cacheWorking,
                'cacheDriver' => (string) config('cache.default'),
            ],
            'pingTimestamp' => now()->format('H:i:s.u'),
            'deferredStats' => Inertia::defer(fn (): array => [
                'loadedAt' => now()->format('H:i:s'),
                'timezone' => (string) config('app.timezone'),
                'memoryMb' => round(memory_get_usage(true) / 1024 / 1024, 2),
            ]),
        ]);
    }

    /**
     * Uji submit form Inertia + validasi Laravel + flash message.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama wajib diisi untuk menguji validasi Laravel.',
            'nama.min' => 'Nama minimal 3 karakter.',
        ]);

        return back()->with(
            'success',
            "RILT Form & Flash berhasil! Data diterima untuk: {$validated['nama']}"
        );
    }
}
