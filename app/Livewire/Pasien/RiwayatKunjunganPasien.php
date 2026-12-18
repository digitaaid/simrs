<?php

namespace App\Livewire\Pasien;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RiwayatKunjunganPasien extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public mixed $pasien = null;
    public ?string $norm = null;
    public string $statusFilter = '';

    public function mount($pasien = null, ?string $norm = null): void
    {
        $this->pasien = $pasien;
        $this->norm = trim((string) ($norm ?: $pasien?->norm)) ?: null;

        if (!$this->pasien && $this->norm) {
            $this->pasien = Pasien::where('norm', $this->norm)->first();
        }
    }

    #[On('pilihPasien')]
    public function onPilihPasien(string $norm): void
    {
        $this->norm = trim($norm) ?: null;
        $this->pasien = $this->norm ? Pasien::where('norm', $this->norm)->first() : null;
        $this->statusFilter = '';
        $this->resetPage('riwayatPage');
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage('riwayatPage');
    }

    public function render()
    {
        $kunjungans = collect();
        $totalKunjungan = 0;

        if ($this->norm) {
            $totalKunjungan = Kunjungan::where('norm', $this->norm)->count();

            $query = Kunjungan::with(['units', 'dokters', 'jaminans', 'suratKontrol', 'asesmenrajal'])
                ->where('norm', $this->norm);

            if ($this->statusFilter !== '') {
                $query->where('status', $this->statusFilter);
            }

            $kunjungans = $query->orderByDesc('tgl_masuk')
                ->orderByDesc('id')
                ->paginate(5, ['*'], 'riwayatPage');
        }

        return view('livewire.pasien.riwayat-kunjungan-pasien', [
            'kunjungans' => $kunjungans,
            'totalKunjungan' => $totalKunjungan,
        ]);
    }
}
