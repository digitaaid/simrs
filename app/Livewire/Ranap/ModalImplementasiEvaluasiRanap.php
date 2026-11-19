<?php

namespace App\Livewire\Ranap;

use App\Models\ImplementasiEvaluasiRanap;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalImplementasiEvaluasiRanap extends Component
{
    public $kunjungan;
    public $items = [];
    public $itemId;
    public $tgl_jam;
    public $implementasi_evaluasi;
    public $nama_perawat;
    public $showModal = false;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->loadData();
    }

    public function loadData()
    {
        $this->items = Schema::hasTable('implementasi_evaluasi_ranaps')
            ? ImplementasiEvaluasiRanap::where('kunjungan_id', $this->kunjungan->id)
                ->orderBy('tgl_jam')
                ->get()
            : collect();
    }

    public function tambah()
    {
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->tgl_jam = now()->format('Y-m-d\TH:i');
        $this->nama_perawat = Auth::user()?->name;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $row = ImplementasiEvaluasiRanap::findOrFail($id);
        $this->itemId = $row->id;
        $this->tgl_jam = $row->tgl_jam ? $row->tgl_jam->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->implementasi_evaluasi = $row->implementasi_evaluasi;
        $this->nama_perawat = $row->nama_perawat ?: $row->pic;
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpan()
    {
        $this->validate([
            'tgl_jam' => 'required|date',
            'implementasi_evaluasi' => 'required|string',
        ], [
            'tgl_jam.required' => 'Tanggal dan jam wajib diisi.',
            'implementasi_evaluasi.required' => 'Catatan implementasi dan evaluasi wajib diisi.',
        ]);

        ImplementasiEvaluasiRanap::updateOrCreate(
            ['id' => $this->itemId],
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
                'norm' => $this->kunjungan->norm,
                'tgl_jam' => $this->tgl_jam,
                'implementasi_evaluasi' => $this->implementasi_evaluasi,
                'nama_perawat' => $this->nama_perawat ?: Auth::user()?->name,
                'user' => Auth::id(),
                'pic' => Auth::user()?->name,
            ]
        );

        $this->showModal = false;
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Implementasi & Evaluasi Keperawatan berhasil disimpan.', 'success');
    }

    public function hapus($id)
    {
        $row = ImplementasiEvaluasiRanap::find($id);
        if ($row) {
            $row->delete();
        }
        $this->showModal = false;
        $this->reset(['itemId', 'tgl_jam', 'implementasi_evaluasi', 'nama_perawat']);
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Implementasi & Evaluasi Keperawatan berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-implementasi-evaluasi-ranap');
    }
}
