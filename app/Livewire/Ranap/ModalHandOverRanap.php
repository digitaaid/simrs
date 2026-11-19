<?php

namespace App\Livewire\Ranap;

use App\Models\HandOverRanap;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ModalHandOverRanap extends Component
{
    public $kunjungan;
    public $items;
    public $showModal = false;

    public $handOverId;
    public $waktu_serah_terima;
    public $hal_kritikal;
    public $yang_menyerahkan;
    public $yang_menerima;
    public $mengetahui_pasien_keluarga;
    public $evaluasi;
    public $evaluasi_waktu;
    public $verifikasi_karu_ppja;
    public $status_verifikasi = false;

    protected $listeners = ['refreshPage' => 'loadData'];

    public function mount(Kunjungan $kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->loadData();
    }

    public function loadData()
    {
        if (!Schema::hasTable('hand_over_ranaps')) {
            $this->items = collect();
            return;
        }

        $this->items = HandOverRanap::where('kunjungan_id', $this->kunjungan->id)
            ->orderBy('waktu_serah_terima', 'asc')
            ->get();
    }

    public function bukaModalTambah()
    {
        $this->resetForm();
        $this->waktu_serah_terima = now()->format('Y-m-d\TH:i');
        $this->yang_menyerahkan = Auth::user()?->name;
        $this->showModal = true;
    }

    public function bukaModalEdit($id)
    {
        $this->resetForm();
        $row = HandOverRanap::findOrFail($id);
        $this->handOverId = $row->id;
        $this->waktu_serah_terima = $row->waktu_serah_terima
            ? Carbon::parse($row->waktu_serah_terima)->format('Y-m-d\TH:i')
            : null;
        $this->hal_kritikal = $row->hal_kritikal;
        $this->yang_menyerahkan = $row->yang_menyerahkan;
        $this->yang_menerima = $row->yang_menerima;
        $this->mengetahui_pasien_keluarga = $row->mengetahui_pasien_keluarga;
        $this->evaluasi = $row->evaluasi;
        $this->evaluasi_waktu = $row->evaluasi_waktu
            ? Carbon::parse($row->evaluasi_waktu)->format('Y-m-d\TH:i')
            : null;
        $this->verifikasi_karu_ppja = $row->verifikasi_karu_ppja;
        $this->status_verifikasi = (bool) $row->status_verifikasi;
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->reset([
            'handOverId',
            'waktu_serah_terima',
            'hal_kritikal',
            'yang_menyerahkan',
            'yang_menerima',
            'mengetahui_pasien_keluarga',
            'evaluasi',
            'evaluasi_waktu',
            'verifikasi_karu_ppja',
            'status_verifikasi',
        ]);
        $this->resetValidation();
    }

    public function simpan()
    {
        $this->validate([
            'waktu_serah_terima' => 'required',
            'hal_kritikal' => 'required|string',
            'yang_menyerahkan' => 'required|string',
        ], [
            'waktu_serah_terima.required' => 'Tanggal & Jam serah terima wajib diisi.',
            'hal_kritikal.required' => 'Hal-hal kritikal yang dikomunikasikan wajib diisi.',
            'yang_menyerahkan.required' => 'Nama yang menyerahkan wajib diisi.',
        ]);

        if (!Schema::hasTable('hand_over_ranaps')) {
            return flash('Tabel hand_over_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        HandOverRanap::updateOrCreate(
            ['id' => $this->handOverId],
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
                'norm' => $this->kunjungan->norm,
                'waktu_serah_terima' => Carbon::parse($this->waktu_serah_terima)->format('Y-m-d H:i:s'),
                'hal_kritikal' => $this->hal_kritikal,
                'yang_menyerahkan' => $this->yang_menyerahkan,
                'yang_menerima' => $this->yang_menerima,
                'mengetahui_pasien_keluarga' => $this->mengetahui_pasien_keluarga,
                'evaluasi' => $this->evaluasi,
                'evaluasi_waktu' => $this->evaluasi_waktu
                    ? Carbon::parse($this->evaluasi_waktu)->format('Y-m-d H:i:s')
                    : null,
                'verifikasi_karu_ppja' => $this->verifikasi_karu_ppja,
                'status_verifikasi' => (bool) ($this->status_verifikasi || trim((string) $this->verifikasi_karu_ppja) !== ''),
                'user' => Auth::id() ?? '0',
                'pic' => Auth::user()?->name ?? 'System',
            ]
        );

        $this->showModal = false;
        $this->resetForm();
        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('Data Hand Over Pasien (RM3.1-RI) berhasil disimpan.', 'success');
    }

    public function verifikasiKaru($id)
    {
        if (!Schema::hasTable('hand_over_ranaps')) {
            return flash('Tabel hand_over_ranaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        $row = HandOverRanap::findOrFail($id);
        $row->update([
            'verifikasi_karu_ppja' => $row->verifikasi_karu_ppja ?: Auth::user()?->name,
            'status_verifikasi' => true,
        ]);

        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('Hand Over berhasil diverifikasi oleh KARU / PPJA.', 'success');
    }

    public function hapus($id)
    {
        $row = HandOverRanap::findOrFail($id);
        $row->delete();
        $this->loadData();
        $this->dispatch('refreshPage');
        return flash('Data Hand Over Pasien berhasil dihapus.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-hand-over-ranap');
    }
}
