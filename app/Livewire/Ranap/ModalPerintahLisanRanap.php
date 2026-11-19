<?php

namespace App\Livewire\Ranap;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\PerintahLisanRanap;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalPerintahLisanRanap extends Component
{
    public $kunjungan;
    public $items = [];
    public $dokters = [];
    public $showModal = false;

    public $itemId;
    public $tgl_jam;
    public $jenis_komunikasi = 'Melalui Telepon';

    // SBAR
    public $situation;
    public $background;
    public $assessment;
    public $recommendation;

    // Isi Perintah / Hasil Kritis
    public $isi_perintah;

    // TBAK
    public $tbak_tulis = true;
    public $tbak_baca = false;
    public $tbak_konfirmasi = false;
    public $waktu_konfirmasi;

    // Pemberi & Penerima
    public $pemberi_perintah;
    public $penerima_perintah;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->loadData();
    }

    public function loadData()
    {
        $this->items = Schema::hasTable('perintah_lisan_ranaps')
            ? PerintahLisanRanap::where('kunjungan_id', $this->kunjungan->id)
                ->orderBy('tgl_jam')
                ->get()
            : collect();
    }

    public function tambah()
    {
        $this->reset([
            'itemId',
            'tgl_jam',
            'jenis_komunikasi',
            'situation',
            'background',
            'assessment',
            'recommendation',
            'isi_perintah',
            'tbak_tulis',
            'tbak_baca',
            'tbak_konfirmasi',
            'waktu_konfirmasi',
            'pemberi_perintah',
            'penerima_perintah',
        ]);
        $this->tgl_jam = now()->format('Y-m-d\TH:i');
        $this->jenis_komunikasi = 'Melalui Telepon';
        $this->tbak_tulis = true;
        $this->pemberi_perintah = $this->kunjungan->dokters->nama ?? null;
        $this->penerima_perintah = Auth::user()?->name;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $row = PerintahLisanRanap::findOrFail($id);
        $this->itemId = $row->id;
        $this->tgl_jam = $row->tgl_jam ? $row->tgl_jam->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i');
        $this->jenis_komunikasi = $row->jenis_komunikasi ?: 'Melalui Telepon';
        $this->situation = $row->situation;
        $this->background = $row->background;
        $this->assessment = $row->assessment;
        $this->recommendation = $row->recommendation;
        $this->isi_perintah = $row->isi_perintah;
        $this->tbak_tulis = (bool) $row->tbak_tulis;
        $this->tbak_baca = (bool) $row->tbak_baca;
        $this->tbak_konfirmasi = (bool) $row->tbak_konfirmasi;
        $this->waktu_konfirmasi = $row->waktu_konfirmasi ? $row->waktu_konfirmasi->format('Y-m-d\TH:i') : null;
        $this->pemberi_perintah = $row->pemberi_perintah;
        $this->penerima_perintah = $row->penerima_perintah ?: $row->pic;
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
            'jenis_komunikasi' => 'required|string',
            'isi_perintah' => 'required|string',
        ], [
            'tgl_jam.required' => 'Tanggal dan jam wajib diisi.',
            'isi_perintah.required' => 'Isi perintah / hasil pemeriksaan kritis wajib diisi.',
        ]);

        PerintahLisanRanap::updateOrCreate(
            ['id' => $this->itemId],
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
                'norm' => $this->kunjungan->norm,
                'tgl_jam' => $this->tgl_jam,
                'jenis_komunikasi' => $this->jenis_komunikasi,
                'situation' => $this->situation,
                'background' => $this->background,
                'assessment' => $this->assessment,
                'recommendation' => $this->recommendation,
                'isi_perintah' => $this->isi_perintah,
                'tbak_tulis' => (bool) $this->tbak_tulis,
                'tbak_baca' => (bool) $this->tbak_baca,
                'tbak_konfirmasi' => (bool) $this->tbak_konfirmasi,
                'waktu_konfirmasi' => $this->tbak_konfirmasi ? ($this->waktu_konfirmasi ?: now()) : null,
                'pemberi_perintah' => $this->pemberi_perintah,
                'penerima_perintah' => $this->penerima_perintah ?: Auth::user()?->name,
                'user' => Auth::id(),
                'pic' => Auth::user()?->name,
            ]
        );

        $this->showModal = false;
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Perintah Lisan / SBAR-TBAK (RM2.1-RI) berhasil disimpan.', 'success');
    }

    public function hapus($id)
    {
        $row = PerintahLisanRanap::find($id);
        if ($row) {
            $row->delete();
        }
        $this->showModal = false;
        $this->loadData();
        $this->dispatch('refreshPage');
        flash('Catatan Perintah Lisan / SBAR-TBAK berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-perintah-lisan-ranap');
    }
}
