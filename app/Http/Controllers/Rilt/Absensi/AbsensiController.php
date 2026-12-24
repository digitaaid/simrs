<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Absensi;

use App\Exports\JadwalAbsensiExport;
use App\Http\Controllers\Controller;
use App\Imports\JadwalAbsensiImport;
use App\Models\LokasiAbsensi;
use App\Models\ShiftAbsensi;
use App\Models\ShiftPegawai;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AbsensiController extends Controller
{
    /**
     * Halaman proses absensi masuk/pulang pegawai aktif.
     */
    public function proses(Request $request): Response
    {
        $user = $request->user();
        $yesterday = now()->subDay()->format('Y-m-d');
        $today = now()->format('Y-m-d');

        $shiftYesterday = ShiftPegawai::where('user_id', $user->id)
            ->where('tanggal', $yesterday)
            ->first();
        $shiftToday = ShiftPegawai::where('user_id', $user->id)
            ->where('tanggal', $today)
            ->first();

        $warning = null;
        if ($shiftYesterday && ! $shiftYesterday->absensi_pulang) {
            $activeShift = $shiftYesterday;
            $warning = 'Anda memiliki absensi hari kemarin yang belum diselesaikan.';
        } else {
            $activeShift = $shiftToday;
        }

        $lokasi = LokasiAbsensi::first();

        return Inertia::render('absensi/AbsensiProses', [
            'shift' => $activeShift ? [
                'id' => $activeShift->id,
                'tanggal' => $this->formatDateOnly($activeShift->tanggal),
                'nama_shift' => $activeShift->nama_shift,
                'jam_masuk' => $activeShift->jam_masuk,
                'jam_pulang' => $activeShift->jam_pulang,
                'absensi_masuk' => $this->formatDateTime($activeShift->absensi_masuk),
                'absensi_pulang' => $this->formatDateTime($activeShift->absensi_pulang),
                'status_absen' => $activeShift->status_absen,
                'telat' => $activeShift->telat !== null ? (int) $activeShift->telat : null,
                'pulang_cepat' => $activeShift->pulang_cepat !== null ? (int) $activeShift->pulang_cepat : null,
                'lat_masuk' => $activeShift->lat_masuk,
                'long_masuk' => $activeShift->long_masuk,
                'jarak_masuk' => $activeShift->jarak_masuk !== null ? (float) $activeShift->jarak_masuk : null,
                'foto_absensi_masuk' => $this->fotoUrl($activeShift->foto_absensi_masuk),
                'lat_pulang' => $activeShift->lat_pulang,
                'long_pulang' => $activeShift->long_pulang,
                'jarak_pulang' => $activeShift->jarak_pulang !== null ? (float) $activeShift->jarak_pulang : null,
                'foto_absensi_pulang' => $this->fotoUrl($activeShift->foto_absensi_pulang),
            ] : null,
            'kantor' => [
                'latitude' => (float) ($lokasi->latitude ?? 0),
                'longitude' => (float) ($lokasi->longitude ?? 0),
                'radius' => (float) ($lokasi->radius ?? 100),
            ],
            'warning' => $warning,
        ]);
    }

    /**
     * Rekam absensi masuk pegawai.
     */
    public function absenMasuk(Request $request, ShiftPegawai $shiftPegawai): RedirectResponse
    {
        return $this->processAttendance($request, $shiftPegawai, 'masuk');
    }

    /**
     * Rekam absensi pulang pegawai.
     */
    public function absenPulang(Request $request, ShiftPegawai $shiftPegawai): RedirectResponse
    {
        return $this->processAttendance($request, $shiftPegawai, 'pulang');
    }

    /**
     * Halaman cek koordinat lokasi saya terhadap radius kantor.
     */
    public function lokasiSaya(): Response
    {
        $lokasi = LokasiAbsensi::first();

        return Inertia::render('absensi/LokasiSaya', [
            'kantor' => [
                'latitude' => (float) ($lokasi->latitude ?? -6.9236),
                'longitude' => (float) ($lokasi->longitude ?? 107.7719),
                'radius' => (float) ($lokasi->radius ?? 100),
            ],
        ]);
    }

    /**
     * Halaman pengaturan lokasi kantor & radius absensi.
     */
    public function lokasiAbsensi(): Response
    {
        $lokasi = LokasiAbsensi::first();

        return Inertia::render('absensi/LokasiAbsensi', [
            'lokasi' => [
                'latitude' => (string) ($lokasi->latitude ?? ''),
                'longitude' => (string) ($lokasi->longitude ?? ''),
                'radius' => (string) ($lokasi->radius ?? '100'),
            ],
        ]);
    }

    /**
     * Simpan koordinat & radius lokasi kantor.
     */
    public function saveLokasiAbsensi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius' => ['required', 'numeric', 'min:1'],
        ]);

        $lokasi = LokasiAbsensi::first() ?? new LokasiAbsensi;
        $lokasi->latitude = (string) $data['latitude'];
        $lokasi->longitude = (string) $data['longitude'];
        $lokasi->radius = (string) $data['radius'];
        $lokasi->save();

        return back()->with('success', 'Lokasi absensi kantor berhasil disimpan.');
    }

    /**
     * Halaman master jadwal shift absensi.
     */
    public function shiftAbsensi(): Response
    {
        $shifts = ShiftAbsensi::orderBy('nama')->get()->map(fn (ShiftAbsensi $s) => [
            'id' => $s->id,
            'nama' => $s->nama,
            'slug' => $s->slug,
            'jam_masuk' => $s->jam_masuk,
            'jam_pulang' => $s->jam_pulang,
            'pic' => $s->pic,
        ]);

        return Inertia::render('absensi/ShiftAbsensi', [
            'shifts' => $shifts,
        ]);
    }

    /**
     * Simpan atau perbarui master shift absensi.
     */
    public function saveShiftAbsensi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:shift_absensis,id'],
            'nama' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:50'],
            'jam_masuk' => ['required', 'string', 'max:20'],
            'jam_pulang' => ['required', 'string', 'max:20'],
        ]);

        $actor = $request->user();
        $shift = ! empty($data['id']) ? ShiftAbsensi::findOrFail($data['id']) : new ShiftAbsensi;
        $shift->nama = trim($data['nama']);
        $shift->slug = trim($data['slug']);
        $shift->jam_masuk = trim($data['jam_masuk']);
        $shift->jam_pulang = trim($data['jam_pulang']);
        $shift->user = (string) $actor->id;
        $shift->pic = $actor->name;
        $shift->save();

        return back()->with('success', "Jadwal shift {$shift->nama} berhasil disimpan.");
    }

    /**
     * Hapus master shift absensi.
     */
    public function destroyShiftAbsensi(ShiftAbsensi $shift): RedirectResponse
    {
        $nama = $shift->nama;
        $shift->delete();

        return back()->with('success', "Jadwal shift {$nama} berhasil dihapus.");
    }

    /**
     * Import master shift absensi dari Excel (.xlsx).
     */
    public function importShiftAbsensi(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'mimes:xlsx', 'max:10240'],
        ]);

        Excel::import(new JadwalAbsensiImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import jadwal shift absensi berhasil.');
    }

    /**
     * Export master shift absensi ke Excel (.xlsx).
     */
    public function exportShiftAbsensi(): BinaryFileResponse
    {
        return Excel::download(new JadwalAbsensiExport, 'jadwalabsensi_backup_'.now()->format('Y-m-d').'.xlsx');
    }

    /**
     * Halaman matriks jadwal shift pegawai per bulan.
     */
    public function shiftPegawai(Request $request): Response
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $search = trim((string) $request->query('search', ''));

        $parsed = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $daysInMonth = $parsed->daysInMonth;
        $tanggals = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $tanggals[] = $parsed->copy()->day($i)->format('Y-m-d');
        }

        $users = User::query()
            ->whereNotNull('email_verified_at')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get(['id', 'name']);

        $records = ShiftPegawai::whereYear('tanggal', $parsed->year)
            ->whereMonth('tanggal', $parsed->month)
            ->get();

        $matrix = [];
        foreach ($records as $item) {
            $tgl = $item->tanggal instanceof Carbon ? $item->tanggal->format('Y-m-d') : (string) $item->tanggal;
            $matrix[$item->user_id][$tgl] = [
                'id' => $item->id,
                'shift_id' => (int) $item->shift_id,
                'nama_shift' => $item->nama_shift,
                'jam_masuk' => $item->jam_masuk,
                'jam_pulang' => $item->jam_pulang,
                'status_absen' => $item->status_absen,
            ];
        }

        return Inertia::render('absensi/ShiftPegawai', [
            'bulan' => $bulan,
            'search' => $search,
            'tanggals' => $tanggals,
            'users' => $users->map(fn (User $u) => ['id' => $u->id, 'name' => $u->name])->values(),
            'shifts' => ShiftAbsensi::orderBy('nama')->get(['id', 'nama', 'slug', 'jam_masuk', 'jam_pulang']),
            'matrix' => $matrix,
        ]);
    }

    /**
     * Simpan atau perbarui jadwal shift satu sel tanggal pegawai.
     */
    public function saveShiftPegawai(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:shift_pegawais,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date'],
            'shift_id' => ['required', 'integer', 'exists:shift_absensis,id'],
        ]);

        $masterShift = ShiftAbsensi::findOrFail($data['shift_id']);

        if (! empty($data['id'])) {
            $record = ShiftPegawai::findOrFail($data['id']);
            $record->update([
                'shift_id' => $masterShift->id,
                'tanggal' => $data['tanggal'],
                'nama_shift' => $masterShift->nama,
                'jam_masuk' => $masterShift->jam_masuk,
                'jam_pulang' => $masterShift->jam_pulang,
            ]);
        } else {
            ShiftPegawai::updateOrCreate(
                [
                    'tanggal' => $data['tanggal'],
                    'user_id' => $data['user_id'],
                ],
                [
                    'shift_id' => $masterShift->id,
                    'nama_shift' => $masterShift->nama,
                    'jam_masuk' => $masterShift->jam_masuk,
                    'jam_pulang' => $masterShift->jam_pulang,
                ]
            );
        }

        return back()->with('success', 'Jadwal shift pegawai berhasil disimpan.');
    }

    /**
     * Halaman detail & edit jadwal shift per pegawai.
     */
    public function shiftPegawaiEdit(Request $request): Response
    {
        $userId = (int) $request->query('kode', $request->user()->id);
        $targetUser = User::findOrFail($userId);

        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $parsed = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();

        $records = ShiftPegawai::where('user_id', $targetUser->id)
            ->whereYear('tanggal', $parsed->year)
            ->whereMonth('tanggal', $parsed->month)
            ->orderBy('tanggal')
            ->get()
            ->map(fn (ShiftPegawai $item) => [
                'id' => $item->id,
                'shift_id' => (int) $item->shift_id,
                'tanggal' => $this->formatDateOnly($item->tanggal),
                'nama_shift' => $item->nama_shift,
                'jam_masuk' => $item->jam_masuk,
                'jam_pulang' => $item->jam_pulang,
                'absensi_masuk' => $this->formatDateTime($item->absensi_masuk),
                'absensi_pulang' => $this->formatDateTime($item->absensi_pulang),
                'jarak_masuk' => $item->jarak_masuk !== null ? (float) $item->jarak_masuk : null,
                'jarak_pulang' => $item->jarak_pulang !== null ? (float) $item->jarak_pulang : null,
                'foto_absensi_masuk' => $this->fotoUrl($item->foto_absensi_masuk),
                'foto_absensi_pulang' => $this->fotoUrl($item->foto_absensi_pulang),
                'telat' => $item->telat !== null ? (int) $item->telat : null,
                'pulang_cepat' => $item->pulang_cepat !== null ? (int) $item->pulang_cepat : null,
                'status_absen' => $item->status_absen,
            ]);

        return Inertia::render('absensi/ShiftPegawaiEdit', [
            'pegawai' => ['id' => $targetUser->id, 'name' => $targetUser->name, 'email' => $targetUser->email],
            'bulan' => $bulan,
            'records' => $records,
            'shifts' => ShiftAbsensi::orderBy('nama')->get(['id', 'nama', 'slug', 'jam_masuk', 'jam_pulang']),
            'users' => User::whereNotNull('email_verified_at')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Simpan jadwal shift massal berdasarkan rentang tanggal untuk seorang pegawai.
     */
    public function saveShiftPegawaiBulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'shift_id' => ['required', 'integer', 'exists:shift_absensis,id'],
            'tgl_awal' => ['required', 'date'],
            'tgl_akhir' => ['required', 'date', 'after_or_equal:tgl_awal'],
        ]);

        $masterShift = ShiftAbsensi::findOrFail($data['shift_id']);
        $cursor = Carbon::parse($data['tgl_awal']);
        $end = Carbon::parse($data['tgl_akhir']);

        while ($cursor->lte($end)) {
            ShiftPegawai::updateOrCreate(
                [
                    'tanggal' => $cursor->toDateString(),
                    'user_id' => $data['user_id'],
                ],
                [
                    'shift_id' => $masterShift->id,
                    'nama_shift' => $masterShift->nama,
                    'jam_masuk' => $masterShift->jam_masuk,
                    'jam_pulang' => $masterShift->jam_pulang,
                ]
            );
            $cursor->addDay();
        }

        return back()->with('success', 'Jadwal shift rentang tanggal berhasil disimpan.');
    }

    /**
     * Reset data absensi masuk pegawai.
     */
    public function resetMasuk(ShiftPegawai $shiftPegawai): RedirectResponse
    {
        $shiftPegawai->update([
            'absensi_masuk' => null,
            'telat' => null,
            'lat_masuk' => null,
            'long_masuk' => null,
            'jarak_masuk' => null,
            'foto_absensi_masuk' => null,
            'status_absen' => null,
        ]);

        return back()->with('success', 'Absensi masuk berhasil direset.');
    }

    /**
     * Reset data absensi pulang pegawai.
     */
    public function resetPulang(ShiftPegawai $shiftPegawai): RedirectResponse
    {
        $shiftPegawai->update([
            'absensi_pulang' => null,
            'pulang_cepat' => null,
            'lat_pulang' => null,
            'long_pulang' => null,
            'jarak_pulang' => null,
            'foto_absensi_pulang' => null,
            'status_absen' => 'Masuk',
        ]);

        return back()->with('success', 'Absensi pulang berhasil direset.');
    }

    /**
     * Hapus jadwal shift pegawai jika belum ada absensi masuk.
     */
    public function destroyShiftPegawai(ShiftPegawai $shiftPegawai): RedirectResponse
    {
        if ($shiftPegawai->absensi_masuk) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena pegawai sudah absen masuk.');
        }

        $shiftPegawai->delete();

        return back()->with('success', 'Jadwal shift pegawai berhasil dihapus.');
    }

    /**
     * Halaman laporan riwayat absensi pegawai.
     */
    public function laporan(Request $request): Response
    {
        $userId = (int) $request->query('user_id', $request->user()->id);
        $bulan = (string) $request->query('bulan', '');

        $rows = ShiftPegawai::where('user_id', $userId)
            ->when(preg_match('/^\d{4}-\d{2}$/', $bulan) === 1, function ($q) use ($bulan) {
                $parsed = Carbon::createFromFormat('Y-m', $bulan);
                $q->whereYear('tanggal', $parsed->year)->whereMonth('tanggal', $parsed->month);
            })
            ->orderByDesc('tanggal')
            ->paginate(31)
            ->withQueryString()
            ->through(fn (ShiftPegawai $item) => [
                'id' => $item->id,
                'tanggal' => $this->formatDateOnly($item->tanggal),
                'nama_shift' => $item->nama_shift,
                'jam_masuk' => $item->jam_masuk,
                'jam_pulang' => $item->jam_pulang,
                'absensi_masuk' => $this->formatDateTime($item->absensi_masuk),
                'absensi_pulang' => $this->formatDateTime($item->absensi_pulang),
                'jarak_masuk' => $item->jarak_masuk !== null ? (float) $item->jarak_masuk : null,
                'jarak_pulang' => $item->jarak_pulang !== null ? (float) $item->jarak_pulang : null,
                'foto_absensi_masuk' => $this->fotoUrl($item->foto_absensi_masuk),
                'foto_absensi_pulang' => $this->fotoUrl($item->foto_absensi_pulang),
                'telat' => $item->telat !== null ? (int) $item->telat : null,
                'pulang_cepat' => $item->pulang_cepat !== null ? (int) $item->pulang_cepat : null,
                'status_absen' => $item->status_absen,
            ]);

        return Inertia::render('absensi/LaporanAbsensi', [
            'rows' => $rows,
            'filters' => [
                'user_id' => $userId,
                'bulan' => $bulan,
            ],
            'users' => User::whereNotNull('email_verified_at')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Cetak PDF laporan absensi pegawai.
     */
    public function printLaporan(Request $request): HttpResponse
    {
        $userId = (int) $request->query('user', $request->user()->id);
        $bulan = (string) $request->query('bulan', '');
        $user = User::findOrFail($userId);
        $absensis = ShiftPegawai::where('user_id', $user->id)
            ->when(preg_match('/^\d{4}-\d{2}$/', $bulan) === 1, function ($q) use ($bulan) {
                $parsed = Carbon::createFromFormat('Y-m', $bulan);
                $q->whereYear('tanggal', $parsed->year)->whereMonth('tanggal', $parsed->month);
            })
            ->orderBy('tanggal')
            ->get();

        $pdf = Pdf::loadView('print.pdf_laporan_absensi', compact('absensis', 'user'));

        return $pdf->stream('laporan_absensi.pdf');
    }

    private function formatDateOnly(mixed $value): string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return $value ? substr((string) $value, 0, 10) : '';
    }

    private function formatDateTime(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        return (string) $value;
    }

    private function fotoUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::url($path);
    }

    /**
     * Helper seragam untuk memproses absensi masuk atau pulang beserta validasi radius dan foto.
     */
    private function processAttendance(Request $request, ShiftPegawai $shiftPegawai, string $type): RedirectResponse
    {
        if ((int) $shiftPegawai->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak berhak memproses absensi pegawai lain.');
        }

        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'foto_absensi' => ['required', 'string'],
        ]);

        $lokasi = LokasiAbsensi::first();
        if (! $lokasi) {
            return back()->with('error', 'Lokasi kantor belum diatur.');
        }

        $jarakMeter = $this->haversineMeters(
            (float) $data['latitude'],
            (float) $data['longitude'],
            (float) $lokasi->latitude,
            (float) $lokasi->longitude
        );

        if ($jarakMeter > (float) $lokasi->radius) {
            return back()->with('error', 'Lokasi Anda berada di luar radius kantor ('.round($jarakMeter).' m > '.$lokasi->radius.' m).');
        }

        if ($type === 'masuk' && $shiftPegawai->absensi_masuk !== null) {
            return back()->with('error', 'Absensi masuk untuk shift ini sudah tercatat.');
        }

        if ($type === 'pulang' && $shiftPegawai->absensi_masuk === null) {
            return back()->with('error', 'Silakan lakukan absensi masuk terlebih dahulu sebelum absensi pulang.');
        }

        if ($type === 'pulang' && $shiftPegawai->absensi_pulang !== null) {
            return back()->with('error', 'Absensi pulang untuk shift ini sudah tercatat.');
        }

        $parts = explode(';base64,', $data['foto_absensi'], 2);
        if (count($parts) !== 2) {
            return back()->with('error', 'Format foto absensi tidak valid.');
        }
        $allowedPrefixes = ['data:image/png', 'data:image/jpeg', 'data:image/jpg', 'data:image/webp'];
        if (! in_array(strtolower(trim($parts[0])), $allowedPrefixes, true)) {
            return back()->with('error', 'Tipe file foto absensi harus PNG, JPEG, atau WEBP.');
        }
        $decoded = base64_decode($parts[1], true);
        if ($decoded === false || strlen($decoded) > 5 * 1024 * 1024) {
            return back()->with('error', 'Data foto absensi tidak valid atau melebihi 5 MB.');
        }

        $folder = $type === 'masuk' ? 'foto_absensi_masuk' : 'foto_absensi_pulang';
        $fileName = $folder.'/'.uniqid('', true).'.png';
        Storage::put($fileName, $decoded);

        $now = now();
        $tanggalShift = $shiftPegawai->tanggal instanceof Carbon
            ? $shiftPegawai->tanggal->format('Y-m-d')
            : (string) $shiftPegawai->tanggal;

        $jadwalMasuk = strtotime($tanggalShift.' '.$shiftPegawai->jam_masuk);
        $jadwalPulang = strtotime($tanggalShift.' '.$shiftPegawai->jam_pulang);
        // Mendukung shift lintas tengah malam (misal 22:00 - 06:00)
        if ($jadwalPulang <= $jadwalMasuk) {
            $jadwalPulang = strtotime('+1 day', $jadwalPulang);
        }

        if ($type === 'masuk') {
            $diff = $now->timestamp - $jadwalMasuk;
            $shiftPegawai->update([
                'lat_masuk' => (string) $data['latitude'],
                'long_masuk' => (string) $data['longitude'],
                'jarak_masuk' => (string) round($jarakMeter, 2),
                'foto_absensi_masuk' => $fileName,
                'status_absen' => 'Masuk',
                'absensi_masuk' => $now->format('Y-m-d H:i:s'),
                'telat' => (string) max(0, $diff),
            ]);

            return back()->with('success', 'Berhasil melakukan absensi masuk.');
        }

        $diff = $now->timestamp - $jadwalPulang;
        $shiftPegawai->update([
            'lat_pulang' => (string) $data['latitude'],
            'long_pulang' => (string) $data['longitude'],
            'jarak_pulang' => (string) round($jarakMeter, 2),
            'foto_absensi_pulang' => $fileName,
            'status_absen' => 'Pulang',
            'absensi_pulang' => $now->format('Y-m-d H:i:s'),
            'pulang_cepat' => (string) ($diff >= 0 ? 0 : $diff),
        ]);

        return back()->with('success', 'Berhasil melakukan absensi pulang.');
    }

    /**
     * Hitung jarak antar dua koordinat dalam meter menggunakan rumus Haversine.
     */
    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 2 * $earthRadius * asin(min(1.0, sqrt($a)));
    }
}
