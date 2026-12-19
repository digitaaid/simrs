<?php

namespace App\Livewire\Igd;

use App\Models\AsesmenIgd;
use App\Models\DischargePlanningIgd;
use App\Models\Dokter;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalDischargePlanningIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $discharge;
    public $dokters = [];
    public $showModal = false;

    public $tgl_masuk, $tgl_keluar;
    public $diagnosa_masuk, $diagnosa_keluar;
    public $keadaan_pulang;
    public $kriteria_pemulangan;
    public $kontrol_tanggal, $kontrol_waktu, $kontrol_unit, $kontak_darurat_instruksi;
    public $lanjutan_perawatan, $aturan_diet;
    public $obat_pulang = [];
    public $hasil_lab, $lain_lain;
    public $tanggal_ttd, $pasien_keluarga, $perawat, $dokter;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();

        $this->discharge = Schema::hasTable('discharge_planning_igds')
            ? DischargePlanningIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        if ($this->discharge) {
            $this->tgl_masuk = $this->discharge->tgl_masuk?->format('Y-m-d');
            $this->tgl_keluar = $this->discharge->tgl_keluar?->format('Y-m-d');
            $this->diagnosa_masuk = $this->discharge->diagnosa_masuk;
            $this->diagnosa_keluar = $this->discharge->diagnosa_keluar;
            $this->keadaan_pulang = $this->discharge->keadaan_pulang;
            $this->kriteria_pemulangan = $this->discharge->kriteria_pemulangan;
            $this->kontrol_tanggal = $this->discharge->kontrol_tanggal?->format('Y-m-d');
            $this->kontrol_waktu = $this->discharge->kontrol_waktu;
            $this->kontrol_unit = $this->discharge->kontrol_unit;
            $this->kontak_darurat_instruksi = $this->discharge->kontak_darurat_instruksi;
            $this->lanjutan_perawatan = $this->discharge->lanjutan_perawatan;
            $this->aturan_diet = $this->discharge->aturan_diet;
            $this->obat_pulang = $this->discharge->obat_pulang ?? [];
            $this->hasil_lab = $this->discharge->hasil_lab;
            $this->lain_lain = $this->discharge->lain_lain;
            $this->tanggal_ttd = $this->discharge->tanggal_ttd?->format('Y-m-d') ?? now()->format('Y-m-d');
            $this->pasien_keluarga = $this->discharge->pasien_keluarga;
            $this->perawat = $this->discharge->perawat;
            $this->dokter = $this->discharge->dokter;
        } else {
            $this->tgl_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->tgl_keluar = now()->format('Y-m-d');
            $this->tanggal_ttd = now()->format('Y-m-d');
            $this->perawat = Auth::user()?->name;
            $this->dokter = $kunjungan->dokters?->nama;

            // Pre-fill diagnosa dari Asesmen Awal Medis IGD bila sudah diisi
            if (Schema::hasTable('asesmen_igds')) {
                $asesmenMedis = AsesmenIgd::where('kunjungan_id', $kunjungan->id)->first();
                if ($asesmenMedis) {
                    $this->diagnosa_masuk = $asesmenMedis->diagnosa_kerja;
                    $this->diagnosa_keluar = $asesmenMedis->diagnosa_kerja;
                    $this->hasil_lab = $asesmenMedis->penunjang_laboratorium;
                }
            }
        }

        if (empty($this->obat_pulang)) {
            $this->obat_pulang = [
                ['nama_obat' => '', 'dosis' => '', 'efek_samping' => ''],
                ['nama_obat' => '', 'dosis' => '', 'efek_samping' => ''],
                ['nama_obat' => '', 'dosis' => '', 'efek_samping' => ''],
            ];
        }
    }

    public function tambahBarisObat()
    {
        $this->obat_pulang[] = ['nama_obat' => '', 'dosis' => '', 'efek_samping' => ''];
    }

    public function hapusBarisObat(int $index)
    {
        if (isset($this->obat_pulang[$index])) {
            unset($this->obat_pulang[$index]);
            $this->obat_pulang = array_values($this->obat_pulang);
        }
    }

    public function getKeadaanPulangOptionsProperty(): array
    {
        return DischargePlanningIgd::keadaanPulangOptions();
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpanDischargePlanning()
    {
        if (!Schema::hasTable('discharge_planning_igds')) {
            return $this->notifyError('Tabel discharge_planning_igds belum dimigrasi. Silakan jalankan: php artisan migrate');
        }

        $obatFiltered = array_values(array_filter($this->obat_pulang ?? [], function ($row) {
            return !empty($row['nama_obat']) || !empty($row['dosis']) || !empty($row['efek_samping']);
        }));

        try {
            $this->discharge = DischargePlanningIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'tgl_masuk' => $this->tgl_masuk ?: null,
                    'tgl_keluar' => $this->tgl_keluar ?: null,
                    'diagnosa_masuk' => $this->diagnosa_masuk,
                    'diagnosa_keluar' => $this->diagnosa_keluar,
                    'keadaan_pulang' => $this->keadaan_pulang,
                    'kriteria_pemulangan' => $this->kriteria_pemulangan,
                    'kontrol_tanggal' => $this->kontrol_tanggal ?: null,
                    'kontrol_waktu' => $this->kontrol_waktu,
                    'kontrol_unit' => $this->kontrol_unit,
                    'kontak_darurat_instruksi' => $this->kontak_darurat_instruksi,
                    'lanjutan_perawatan' => $this->lanjutan_perawatan,
                    'aturan_diet' => $this->aturan_diet,
                    'obat_pulang' => $obatFiltered,
                    'hasil_lab' => $this->hasil_lab,
                    'lain_lain' => $this->lain_lain,
                    'tanggal_ttd' => $this->tanggal_ttd ?: now()->format('Y-m-d'),
                    'pasien_keluarga' => $this->pasien_keluarga,
                    'perawat' => $this->perawat,
                    'dokter' => $this->dokter,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan Discharge Planning (RM7-IGD): ' . $e->getMessage());
        }

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return $this->notifySuccess('Data Lembar Discharge Planning (RM7-IGD) berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.igd.modal-discharge-planning-igd');
    }
}
