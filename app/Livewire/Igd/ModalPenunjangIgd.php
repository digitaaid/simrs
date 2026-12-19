<?php

namespace App\Livewire\Igd;

use App\Models\Dokter;
use App\Models\PenunjangOrder;
use App\Traits\WithActionNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalPenunjangIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $orders = [];
    public $dokters = [];

    public $jenis = 'LAB';
    public $nama_pemeriksaan;
    public $kode_loinc;
    public $prioritas = 'routine';
    public $dokter_pengirim;
    public $diagnosa_klinis;
    public $catatan;
    public $status_puasa;
    public $alergi_kontras;
    public $status_kehamilan;
    public $modalitas;
    public $ae_title;
    public $nilai_hasil;
    public $nilai_rujukan;
    public $interpretasi;
    public $is_kritis = false;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();
        $this->dokter_pengirim = $kunjungan->dokters?->nama;
        $this->loadOrders();
    }

    public function loadOrders()
    {
        if (Schema::hasTable('penunjang_orders') && $this->kunjungan) {
            $this->orders = PenunjangOrder::where('kunjungan_id', $this->kunjungan->id)
                ->orderByDesc('created_at')
                ->get()
                ->toArray();
        }
    }

    public function tambahOrder()
    {
        $this->validateWithNotify([
            'jenis' => 'required|in:LAB,RAD',
            'nama_pemeriksaan' => 'required|string',
        ], [
            'nama_pemeriksaan.required' => 'Nama pemeriksaan wajib diisi.',
        ]);

        if (!Schema::hasTable('penunjang_orders')) {
            return $this->notifyError('Tabel penunjang_orders belum dimigrasi.');
        }

        try {
            PenunjangOrder::create([
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
                'jenis' => $this->jenis,
                'no_permintaan' => $this->jenis . '-' . strtoupper(substr(uniqid(), -6)),
                'kode_loinc' => $this->kode_loinc,
                'nama_pemeriksaan' => $this->nama_pemeriksaan,
                'prioritas' => $this->prioritas,
                'dokter_pengirim' => $this->dokter_pengirim,
                'diagnosa_klinis' => $this->diagnosa_klinis,
                'catatan' => $this->catatan,
                'status_puasa' => $this->status_puasa,
                'alergi_kontras' => $this->jenis === 'RAD' ? $this->alergi_kontras : null,
                'status_kehamilan' => $this->jenis === 'RAD' ? $this->status_kehamilan : null,
                'modalitas' => $this->jenis === 'RAD' ? $this->modalitas : null,
                'ae_title' => $this->jenis === 'RAD' ? $this->ae_title : null,
                'nilai_hasil' => $this->nilai_hasil,
                'nilai_rujukan' => $this->nilai_rujukan,
                'interpretasi' => $this->interpretasi,
                'is_kritis' => (bool) $this->is_kritis,
                'waktu_permintaan' => now(),
                'waktu_hasil' => $this->nilai_hasil ? now() : null,
                'user_id' => Auth::id(),
            ]);
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menambah permintaan penunjang: ' . $e->getMessage());
        }

        $this->reset(['nama_pemeriksaan', 'kode_loinc', 'catatan', 'nilai_hasil', 'nilai_rujukan', 'interpretasi', 'is_kritis']);
        $this->loadOrders();
        return $this->notifySuccess('Permintaan pemeriksaan penunjang berhasil ditambahkan.');
    }

    public function hapusOrder(int $id)
    {
        PenunjangOrder::where('id', $id)
            ->where('kunjungan_id', $this->kunjungan->id)
            ->delete();
        $this->loadOrders();
        return $this->notifyWarning('Permintaan penunjang dihapus.');
    }

    public function render()
    {
        return view('livewire.igd.modal-penunjang-igd');
    }
}
