<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use App\Models\Lembur;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AbsensiExtraRiltController extends Controller
{
    public function lembur(Request $request): Response
    {
        return $this->renderLembur($request, false);
    }

    public function lemburPegawai(Request $request): Response
    {
        return $this->renderLembur($request, true);
    }

    public function storeLembur(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'alasan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'tanggal.required' => 'Tanggal lembur wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'alasan.required' => 'Alasan lembur wajib diisi.',
            'alasan.min' => 'Alasan lembur minimal 5 karakter.',
        ]);

        $mulai = Carbon::createFromFormat('Y-m-d H:i', $validated['tanggal'].' '.$validated['jam_mulai']);
        $selesai = Carbon::createFromFormat('Y-m-d H:i', $validated['tanggal'].' '.$validated['jam_selesai']);

        // Mendukung lembur lintas tengah malam (misal 22:00 - 02:00)
        if ($selesai->lessThanOrEqualTo($mulai)) {
            $selesai->addDay();
        }

        $durasiMenit = (int) $mulai->diffInMinutes($selesai);

        if ($durasiMenit <= 0 || $durasiMenit > 1440) {
            return back()->with('error', 'Durasi lembur tidak valid (maksimal 24 jam).');
        }

        Lembur::create([
            'user_id' => $request->user()->id,
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'].':00',
            'jam_selesai' => $validated['jam_selesai'].':00',
            'durasi_menit' => $durasiMenit,
            'alasan' => trim($validated['alasan']),
            'status' => Lembur::STATUS_MENUNGGU,
        ]);

        return back()->with('success', 'Pengajuan lembur berhasil dikirim dan menunggu persetujuan.');
    }

    public function destroyLembur(Request $request, Lembur $lembur): RedirectResponse
    {
        $user = $request->user();
        $isOwner = $lembur->user_id === $user->id;
        $isAdmin = $user->checkPermissionTo('data-absensi');

        if (! $isOwner && ! $isAdmin) {
            abort(403, 'Anda tidak berhak membatalkan pengajuan lembur ini.');
        }

        if ($lembur->status !== Lembur::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pengajuan lembur berstatus MENUNGGU yang dapat dibatalkan.');
        }

        $lembur->delete();

        return back()->with('success', 'Pengajuan lembur berhasil dibatalkan.');
    }

    public function approveLembur(Request $request, Lembur $lembur): RedirectResponse
    {
        return $this->decideLembur($request, $lembur, Lembur::STATUS_DISETUJUI);
    }

    public function rejectLembur(Request $request, Lembur $lembur): RedirectResponse
    {
        return $this->decideLembur($request, $lembur, Lembur::STATUS_DITOLAK);
    }

    public function cuti(Request $request): Response
    {
        return $this->renderCuti($request, false);
    }

    public function cutiPegawai(Request $request): Response
    {
        return $this->renderCuti($request, true);
    }

    public function storeCuti(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_cuti' => ['required', Rule::in(array_keys(Cuti::JENIS_OPTIONS))],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'alasan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'jenis_cuti.required' => 'Jenis cuti wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'alasan.required' => 'Alasan cuti wajib diisi.',
            'alasan.min' => 'Alasan cuti minimal 5 karakter.',
        ]);

        $mulai = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $selesai = Carbon::parse($validated['tanggal_selesai'])->startOfDay();
        $jumlahHari = (int) $mulai->diffInDays($selesai) + 1;

        if ($jumlahHari > 90) {
            return back()->with('error', 'Durasi pengajuan cuti maksimal 90 hari dalam satu pengajuan.');
        }

        // Cek apakah ada pengajuan cuti aktif yang tumpang tindih
        $hasOverlap = Cuti::where('user_id', $request->user()->id)
            ->whereIn('status', [Cuti::STATUS_MENUNGGU, Cuti::STATUS_DISETUJUI])
            ->where(function ($query) use ($validated): void {
                $query->whereBetween('tanggal_mulai', [$validated['tanggal_mulai'], $validated['tanggal_selesai']])
                    ->orWhereBetween('tanggal_selesai', [$validated['tanggal_mulai'], $validated['tanggal_selesai']])
                    ->orWhere(function ($q) use ($validated): void {
                        $q->where('tanggal_mulai', '<=', $validated['tanggal_mulai'])
                            ->where('tanggal_selesai', '>=', $validated['tanggal_selesai']);
                    });
            })
            ->exists();

        if ($hasOverlap) {
            return back()->with('error', 'Terdapat pengajuan cuti lain yang tumpang tindih pada rentang tanggal tersebut.');
        }

        Cuti::create([
            'user_id' => $request->user()->id,
            'jenis_cuti' => $validated['jenis_cuti'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'jumlah_hari' => $jumlahHari,
            'alasan' => trim($validated['alasan']),
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        return back()->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
    }

    public function destroyCuti(Request $request, Cuti $cuti): RedirectResponse
    {
        $user = $request->user();
        $isOwner = $cuti->user_id === $user->id;
        $isAdmin = $user->checkPermissionTo('data-absensi');

        if (! $isOwner && ! $isAdmin) {
            abort(403, 'Anda tidak berhak membatalkan pengajuan cuti ini.');
        }

        if ($cuti->status !== Cuti::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pengajuan cuti berstatus MENUNGGU yang dapat dibatalkan.');
        }

        $cuti->delete();

        return back()->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    }

    public function approveCuti(Request $request, Cuti $cuti): RedirectResponse
    {
        return $this->decideCuti($request, $cuti, Cuti::STATUS_DISETUJUI);
    }

    public function rejectCuti(Request $request, Cuti $cuti): RedirectResponse
    {
        return $this->decideCuti($request, $cuti, Cuti::STATUS_DITOLAK);
    }

    private function renderLembur(Request $request, bool $isAdmin): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtoupper(trim((string) $request->query('status', '')));
        $bulan = trim((string) $request->query('bulan', ''));

        $baseQuery = Lembur::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $request->user()->id));

        $summary = [
            'menunggu' => (clone $baseQuery)->where('status', Lembur::STATUS_MENUNGGU)->count(),
            'disetujui' => (clone $baseQuery)->where('status', Lembur::STATUS_DISETUJUI)->count(),
            'ditolak' => (clone $baseQuery)->where('status', Lembur::STATUS_DITOLAK)->count(),
            'totalMenitDisetujui' => (int) (clone $baseQuery)
                ->where('status', Lembur::STATUS_DISETUJUI)
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('durasi_menit'),
        ];

        $items = (clone $baseQuery)
            ->with(['user:id,name,username', 'approver:id,name'])
            ->when($status !== '' && in_array($status, [Lembur::STATUS_MENUNGGU, Lembur::STATUS_DISETUJUI, Lembur::STATUS_DITOLAK], true), fn ($q) => $q->where('status', $status))
            ->when($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan) === 1, function ($q) use ($bulan): void {
                [$year, $month] = explode('-', $bulan);
                $q->whereYear('tanggal', (int) $year)->whereMonth('tanggal', (int) $month);
            })
            ->when($search !== '', function ($q) use ($search, $isAdmin): void {
                $q->where(function ($sub) use ($search, $isAdmin): void {
                    $sub->where('alasan', 'like', "%{$search}%");
                    if ($isAdmin) {
                        $sub->orWhereHas('user', function ($u) use ($search): void {
                            $u->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                    }
                });
            })
            ->orderByRaw("FIELD(status, 'MENUNGGU', 'DISETUJUI', 'DITOLAK')")
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Lembur $item): array => [
                'id' => $item->id,
                'user_name' => $item->user?->name ?? '-',
                'user_username' => $item->user?->username ?? '-',
                'tanggal' => $item->tanggal?->format('Y-m-d') ?? '-',
                'jam_mulai' => substr((string) $item->jam_mulai, 0, 5),
                'jam_selesai' => substr((string) $item->jam_selesai, 0, 5),
                'durasi_menit' => (int) $item->durasi_menit,
                'alasan' => $item->alasan,
                'status' => $item->status,
                'approver_name' => $item->approver?->name,
                'approved_at' => $item->approved_at?->format('d/m/Y H:i'),
                'catatan_approval' => $item->catatan_approval,
                'created_at' => $item->created_at?->format('d/m/Y H:i'),
            ]);

        return Inertia::render('absensi/LemburIndex', [
            'isAdmin' => $isAdmin,
            'items' => $items,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'bulan' => $bulan,
            ],
        ]);
    }

    private function renderCuti(Request $request, bool $isAdmin): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtoupper(trim((string) $request->query('status', '')));
        $jenis = strtoupper(trim((string) $request->query('jenis_cuti', '')));
        $bulan = trim((string) $request->query('bulan', ''));

        $baseQuery = Cuti::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $request->user()->id));

        $summary = [
            'menunggu' => (clone $baseQuery)->where('status', Cuti::STATUS_MENUNGGU)->count(),
            'disetujui' => (clone $baseQuery)->where('status', Cuti::STATUS_DISETUJUI)->count(),
            'ditolak' => (clone $baseQuery)->where('status', Cuti::STATUS_DITOLAK)->count(),
            'totalHariTahunIni' => (int) (clone $baseQuery)
                ->where('status', Cuti::STATUS_DISETUJUI)
                ->whereYear('tanggal_mulai', now()->year)
                ->sum('jumlah_hari'),
        ];

        $items = (clone $baseQuery)
            ->with(['user:id,name,username', 'approver:id,name'])
            ->when($status !== '' && in_array($status, [Cuti::STATUS_MENUNGGU, Cuti::STATUS_DISETUJUI, Cuti::STATUS_DITOLAK], true), fn ($q) => $q->where('status', $status))
            ->when($jenis !== '' && array_key_exists($jenis, Cuti::JENIS_OPTIONS), fn ($q) => $q->where('jenis_cuti', $jenis))
            ->when($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan) === 1, function ($q) use ($bulan): void {
                [$year, $month] = explode('-', $bulan);
                $q->whereYear('tanggal_mulai', (int) $year)->whereMonth('tanggal_mulai', (int) $month);
            })
            ->when($search !== '', function ($q) use ($search, $isAdmin): void {
                $q->where(function ($sub) use ($search, $isAdmin): void {
                    $sub->where('alasan', 'like', "%{$search}%");
                    if ($isAdmin) {
                        $sub->orWhereHas('user', function ($u) use ($search): void {
                            $u->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                    }
                });
            })
            ->orderByRaw("FIELD(status, 'MENUNGGU', 'DISETUJUI', 'DITOLAK')")
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Cuti $item): array => [
                'id' => $item->id,
                'user_name' => $item->user?->name ?? '-',
                'user_username' => $item->user?->username ?? '-',
                'jenis_cuti' => $item->jenis_cuti,
                'jenis_label' => Cuti::JENIS_OPTIONS[$item->jenis_cuti] ?? $item->jenis_cuti,
                'tanggal_mulai' => $item->tanggal_mulai?->format('Y-m-d') ?? '-',
                'tanggal_selesai' => $item->tanggal_selesai?->format('Y-m-d') ?? '-',
                'jumlah_hari' => (int) $item->jumlah_hari,
                'alasan' => $item->alasan,
                'status' => $item->status,
                'approver_name' => $item->approver?->name,
                'approved_at' => $item->approved_at?->format('d/m/Y H:i'),
                'catatan_approval' => $item->catatan_approval,
                'created_at' => $item->created_at?->format('d/m/Y H:i'),
            ]);

        return Inertia::render('absensi/CutiIndex', [
            'isAdmin' => $isAdmin,
            'items' => $items,
            'summary' => $summary,
            'jenisOptions' => Cuti::JENIS_OPTIONS,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'jenis_cuti' => $jenis,
                'bulan' => $bulan,
            ],
        ]);
    }

    private function decideLembur(Request $request, Lembur $lembur, string $targetStatus): RedirectResponse
    {
        if ($lembur->status !== Lembur::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengajuan lembur ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'catatan_approval' => ['nullable', 'string', 'max:500'],
        ]);

        $lembur->update([
            'status' => $targetStatus,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'catatan_approval' => isset($validated['catatan_approval']) ? trim($validated['catatan_approval']) : null,
        ]);

        $label = $targetStatus === Lembur::STATUS_DISETUJUI ? 'disetujui' : 'ditolak';

        return back()->with('success', "Pengajuan lembur berhasil {$label}.");
    }

    private function decideCuti(Request $request, Cuti $cuti, string $targetStatus): RedirectResponse
    {
        if ($cuti->status !== Cuti::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengajuan cuti ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'catatan_approval' => ['nullable', 'string', 'max:500'],
        ]);

        $cuti->update([
            'status' => $targetStatus,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'catatan_approval' => isset($validated['catatan_approval']) ? trim($validated['catatan_approval']) : null,
        ]);

        $label = $targetStatus === Cuti::STATUS_DISETUJUI ? 'disetujui' : 'ditolak';

        return back()->with('success', "Pengajuan cuti berhasil {$label}.");
    }
}
