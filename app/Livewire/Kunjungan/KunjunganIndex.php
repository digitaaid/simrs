<?php

namespace App\Livewire\Kunjungan;

use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;

class KunjunganIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $filterTanggalMasuk = '';
    public $filterJenisKunjungan = '';
    public $filterStatus = '';
    public $filterUnit = '';
    public $sortBy = 'tgl_masuk';
    public $sortDirection = 'desc';

    public $deleteModal = false;
    public $deleteId, $deleteKode, $deleteNorm, $deleteNama;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterTanggalMasuk()
    {
        $this->resetPage();
    }

    public function updatingFilterJenisKunjungan()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterUnit()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset([
            'search',
            'filterTanggalMasuk',
            'filterJenisKunjungan',
            'filterStatus',
            'filterUnit',
        ]);
        $this->resetPage();
    }

    public function sort($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDelete($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $this->deleteId = $kunjungan->id;
        $this->deleteKode = $kunjungan->kode;
        $this->deleteNorm = $kunjungan->norm;
        $this->deleteNama = $kunjungan->nama;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteKode', 'deleteNorm', 'deleteNama']);
    }

    public function destroy()
    {
        $kunjungan = Kunjungan::findOrFail($this->deleteId);
        $kode = $kunjungan->kode;
        $nama = $kunjungan->nama;
        $kunjungan->delete();

        $this->closeDeleteModal();
        flash('Data kunjungan ' . $kode . ' (' . $nama . ') berhasil dihapus', 'success');
    }

    public function render()
    {
        $search = '%' . trim($this->search) . '%';

        $kunjungans = Kunjungan::with(['units', 'dokters'])
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode', 'like', $search)
                        ->orWhere('norm', 'like', $search)
                        ->orWhere('nama', 'like', $search)
                        ->orWhere('nomorkartu', 'like', $search)
                        ->orWhere('sep', 'like', $search)
                        ->orWhere('nomorreferensi', 'like', $search)
                        ->orWhere('diagnosa_awal', 'like', $search)
                        ->orWhere('diagnosa1', 'like', $search);
                });
            })
            ->when($this->filterTanggalMasuk !== '', function ($q) {
                $q->whereDate('tgl_masuk', $this->filterTanggalMasuk);
            })
            ->when($this->filterJenisKunjungan !== '', function ($q) {
                $q->where('jeniskunjungan', $this->filterJenisKunjungan);
            })
            ->when($this->filterStatus !== '', function ($q) {
                $q->where('status', $this->filterStatus);
            })
            ->when($this->filterUnit !== '', function ($q) {
                $q->where('unit', $this->filterUnit);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        $units = Unit::orderBy('nama')->pluck('nama', 'kode')->toArray();
        $jaminans = Jaminan::pluck('nama', 'kode')->toArray();

        return view('livewire.kunjungan.kunjungan-index', compact('kunjungans', 'units', 'jaminans'))
            ->title('Data Kunjungan Pasien');
    }
}
