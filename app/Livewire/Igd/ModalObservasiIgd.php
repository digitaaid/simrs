<?php

namespace App\Livewire\Igd;

use App\Models\ObservasiIgd;
use App\Traits\WithActionNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalObservasiIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $observasis = [];
    public $editingId = null;
    public $showModal = false;

    public $waktu_observasi;
    public $tensi;
    public $nadi;
    public $suhu;
    public $pernafasan;
    public $keadaan_umum;
    public $gcs;
    public $tindakan;
    public $lateralisasi;
    public $keterangan;
    public $ttd_nama;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->resetForm();
        $this->loadObservasis();
    }

    public function loadObservasis()
    {
        if (!Schema::hasTable('observasi_igds')) {
            $this->observasis = [];
            return;
        }

        $this->observasis = ObservasiIgd::where('kunjungan_id', $this->kunjungan->id)
            ->orderBy('waktu_observasi')
            ->orderBy('id')
            ->get();
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->waktu_observasi = now()->format('Y-m-d\TH:i');
        $this->tensi = null;
        $this->nadi = null;
        $this->suhu = null;
        $this->pernafasan = null;
        $this->keadaan_umum = null;
        $this->gcs = null;
        $this->tindakan = null;
        $this->lateralisasi = null;
        $this->keterangan = null;
        $this->ttd_nama = Auth::user()?->name;
    }

    public function tambahObservasi()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function simpanObservasi()
    {
        if (!Schema::hasTable('observasi_igds')) {
            return $this->notifyError('Tabel observasi_igds belum dimigrasi. Silakan jalankan: php artisan migrate');
        }

        $this->validateWithNotify([
            'waktu_observasi' => 'required|date',
        ], [
            'waktu_observasi.required' => 'Tanggal & Jam observasi wajib diisi.',
        ]);

        try {
            ObservasiIgd::updateOrCreate(
                ['id' => $this->editingId],
                [
                    'kunjungan_id' => $this->kunjungan->id,
                    'kodekunjungan' => $this->kunjungan->kode,
                    'waktu_observasi' => $this->waktu_observasi,
                    'tensi' => $this->tensi,
                    'nadi' => $this->nadi,
                    'suhu' => $this->suhu,
                    'pernafasan' => $this->pernafasan,
                    'keadaan_umum' => $this->keadaan_umum,
                    'gcs' => $this->gcs,
                    'tindakan' => $this->tindakan,
                    'lateralisasi' => $this->lateralisasi,
                    'keterangan' => $this->keterangan,
                    'ttd_nama' => $this->ttd_nama ?: Auth::user()?->name,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan catatan observasi IGD: ' . $e->getMessage());
        }

        $isEdit = !is_null($this->editingId);
        $this->showModal = false;
        $this->resetForm();
        $this->loadObservasis();
        $this->dispatch('refreshPage');

        return $this->notifySuccess(
            $isEdit ? 'Catatan observasi IGD berhasil diperbarui.' : 'Catatan observasi IGD (RM6-IGD) berhasil ditambahkan.'
        );
    }

    public function editObservasi($id)
    {
        $row = ObservasiIgd::where('kunjungan_id', $this->kunjungan->id)->find($id);
        if (!$row) {
            return;
        }

        $this->editingId = $row->id;
        $this->waktu_observasi = $row->waktu_observasi?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i');
        $this->tensi = $row->tensi;
        $this->nadi = $row->nadi;
        $this->suhu = $row->suhu;
        $this->pernafasan = $row->pernafasan;
        $this->keadaan_umum = $row->keadaan_umum;
        $this->gcs = $row->gcs;
        $this->tindakan = $row->tindakan;
        $this->lateralisasi = $row->lateralisasi;
        $this->keterangan = $row->keterangan;
        $this->ttd_nama = $row->ttd_nama;
        $this->showModal = true;
    }

    public function batalEdit()
    {
        $this->resetForm();
    }

    public function hapusObservasi($id)
    {
        if (!Schema::hasTable('observasi_igds')) {
            return;
        }

        ObservasiIgd::where('kunjungan_id', $this->kunjungan->id)
            ->where('id', $id)
            ->delete();

        if ((int) $this->editingId === (int) $id) {
            $this->resetForm();
        }

        $this->loadObservasis();
        $this->dispatch('refreshPage');

        return $this->notifySuccess('Catatan observasi IGD berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.igd.modal-observasi-igd');
    }
}
