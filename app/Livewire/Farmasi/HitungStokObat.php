<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\StokObat;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy(bundle: true)]
class HitungStokObat extends Component
{
    public $stokminus = 0;
    public $stokterbatas = 0;
    public $obataktif = 0;
    public $nearExpired = 0;
    public $sudahExpired = 0;

    #[On('refreshStokWidget')]
    public function loadStats(): void
    {
        // Membaca langsung dari obats.stok_aktual (O(1)) tanpa agregasi tabel resep
        $summary = DB::table('obats')
            ->whereNull('obats.deleted_at')
            ->selectRaw('SUM(CASE WHEN obats.status = 1 THEN 1 ELSE 0 END) AS obat_aktif')
            ->selectRaw('SUM(CASE WHEN obats.status = 1 AND COALESCE(obats.stok_aktual, 0) < 0 THEN 1 ELSE 0 END) AS stok_minus')
            ->selectRaw('SUM(CASE WHEN obats.status = 1 AND COALESCE(obats.stok_aktual, 0) < COALESCE(obats.stok_minimum, 0) THEN 1 ELSE 0 END) AS stok_terbatas')
            ->first();

        $this->obataktif = (int) ($summary->obat_aktif ?? 0);
        $this->stokminus = (int) ($summary->stok_minus ?? 0);
        $this->stokterbatas = (int) ($summary->stok_terbatas ?? 0);

        $today = now()->format('Y-m-d');
        $threeMonths = now()->addDays(90)->format('Y-m-d');

        $edSummary = StokObat::query()
            ->whereNotNull('tgl_expire')
            ->where('sisa_stok', '>', 0)
            ->selectRaw('SUM(CASE WHEN DATE(tgl_expire) < ? THEN 1 ELSE 0 END) AS sudah_expired', [$today])
            ->selectRaw('SUM(CASE WHEN DATE(tgl_expire) >= ? AND DATE(tgl_expire) <= ? THEN 1 ELSE 0 END) AS near_expired', [$today, $threeMonths])
            ->first();

        $this->sudahExpired = (int) ($edSummary->sudah_expired ?? 0);
        $this->nearExpired = (int) ($edSummary->near_expired ?? 0);
    }

    public function mount(): void
    {
        $this->loadStats();
    }

    public function render()
    {
        return view('livewire.farmasi.hitung-stok-obat');
    }
}
