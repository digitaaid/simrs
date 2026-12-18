<?php

namespace App\Livewire\Igd;

use App\Models\AsesmenIgd;
use App\Models\Dokter;
use App\Models\KunjunganLokasiHistory;
use App\Models\TriaseIgd;
use App\Models\Unit;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalTriaseIgd extends Component
{
    use WithActionNotification;
    public $kunjungan;
    public $triase;
    public $showModal = false;

    public $keluhan_utama;
    public $level_triase;
    public $ats_items = [];

    // Tanda-Tanda Vital
    public $tekanan_darah, $sistole, $diastole, $nadi, $pernafasan, $suhu, $spo2;
    public $gcs_e, $gcs_v, $gcs_m;
    public $pupil_kanan, $pupil_kiri, $refleks_cahaya, $akral;
    public $tinggi_badan, $berat_badan;

    // Alergi & Golongan Darah
    public $alergi_obat, $alergi_makanan, $alergi_lainnya;
    public $golongan_darah, $rhesus;

    // Data Kedatangan SatuSehat IGD
    public $transportasi, $rujukan_igd, $kondisi_datang;

    // Petugas & Waktu Asesmen
    public $dokter_igd, $perawat_igd, $waktu_asesmen;
    public $dokters = [];

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();

        $asesmen = Schema::hasTable('asesmen_igds')
            ? AsesmenIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;
        $this->transportasi = $asesmen?->transportasi;
        $this->rujukan_igd = $asesmen?->rujukan_igd;
        $this->kondisi_datang = $asesmen?->kondisi_datang;

        $this->triase = Schema::hasTable('triase_igds')
            ? TriaseIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        if ($this->triase) {
            $this->keluhan_utama = $this->triase->keluhan_utama;
            $this->level_triase = $this->triase->level_triase;
            $this->ats_items = $this->triase->ats_items ?? [];
            $this->tekanan_darah = $this->triase->tekanan_darah;
            $this->sistole = $this->triase->sistole;
            $this->diastole = $this->triase->diastole;
            if (!$this->sistole && !$this->diastole && $this->tekanan_darah && str_contains($this->tekanan_darah, '/')) {
                [$this->sistole, $this->diastole] = array_pad(explode('/', $this->tekanan_darah, 2), 2, null);
            }
            $this->nadi = $this->triase->nadi;
            $this->pernafasan = $this->triase->pernafasan;
            $this->suhu = $this->triase->suhu;
            $this->spo2 = $this->triase->spo2;
            $this->gcs_e = $this->triase->gcs_e;
            $this->gcs_v = $this->triase->gcs_v;
            $this->gcs_m = $this->triase->gcs_m;
            $this->pupil_kanan = $this->triase->pupil_kanan;
            $this->pupil_kiri = $this->triase->pupil_kiri;
            $this->refleks_cahaya = $this->triase->refleks_cahaya;
            $this->akral = $this->triase->akral;
            $this->tinggi_badan = $this->triase->tinggi_badan;
            $this->berat_badan = $this->triase->berat_badan;
            $this->alergi_obat = $this->triase->alergi_obat;
            $this->alergi_makanan = $this->triase->alergi_makanan;
            $this->alergi_lainnya = $this->triase->alergi_lainnya;
            $this->golongan_darah = $this->triase->golongan_darah;
            $this->rhesus = $this->triase->rhesus;
            $this->dokter_igd = $this->triase->dokter_igd;
            $this->perawat_igd = $this->triase->perawat_igd;
            $this->waktu_asesmen = $this->triase->waktu_asesmen
                ? $this->triase->waktu_asesmen->format('Y-m-d\TH:i')
                : now()->format('Y-m-d\TH:i');
        } else {
            $this->dokter_igd = $kunjungan->dokters?->nama;
            $this->perawat_igd = Auth::user()?->name;
            $this->waktu_asesmen = now()->format('Y-m-d\TH:i');
        }
    }

    public function updatedAtsItems()
    {
        $this->level_triase = $this->detectHighestLevel();
    }

    protected function detectHighestLevel(): ?int
    {
        $selectedLevels = [];
        foreach ($this->ats_items as $key => $checked) {
            if ($checked && preg_match('/^cat_[a-e]_l([1-5])_/', $key, $matches)) {
                $selectedLevels[] = (int) $matches[1];
            }
        }

        return empty($selectedLevels) ? $this->level_triase : min($selectedLevels);
    }

    public function getLevelMetaProperty(): array
    {
        return TriaseIgd::levelMeta();
    }

    public function getAtsMatrixProperty(): array
    {
        return TriaseIgd::atsMatrix();
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpanTriase()
    {
        $this->validateWithNotify([
            'keluhan_utama' => 'required|string',
        ], [
            'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
        ]);

        if (!Schema::hasTable('triase_igds')) {
            return $this->notifyError('Tabel triase_igds belum dimigrasi. Silakan jalankan: php artisan migrate', 'Gagal Menyimpan');
        }

        $filteredAts = array_filter($this->ats_items, fn ($val) => (bool) $val);
        $level = $this->level_triase ?: $this->detectHighestLevel();
        $tekananDarah = ($this->sistole || $this->diastole)
            ? trim("{$this->sistole}/{$this->diastole}", '/')
            : $this->tekanan_darah;

        try {
            $this->triase = TriaseIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'keluhan_utama' => $this->keluhan_utama,
                    'level_triase' => $level,
                    'ats_items' => $filteredAts,
                    'tekanan_darah' => $tekananDarah,
                    'sistole' => $this->sistole,
                    'diastole' => $this->diastole,
                    'nadi' => $this->nadi,
                    'pernafasan' => $this->pernafasan,
                    'suhu' => $this->suhu,
                    'spo2' => $this->spo2,
                    'gcs_e' => $this->gcs_e,
                    'gcs_v' => $this->gcs_v,
                    'gcs_m' => $this->gcs_m,
                    'pupil_kanan' => $this->pupil_kanan,
                    'pupil_kiri' => $this->pupil_kiri,
                    'refleks_cahaya' => $this->refleks_cahaya,
                    'akral' => $this->akral,
                    'tinggi_badan' => $this->tinggi_badan,
                    'berat_badan' => $this->berat_badan,
                    'alergi_obat' => $this->alergi_obat,
                    'alergi_makanan' => $this->alergi_makanan,
                    'alergi_lainnya' => $this->alergi_lainnya,
                    'golongan_darah' => $this->golongan_darah,
                    'rhesus' => $this->rhesus,
                    'dokter_igd' => $this->dokter_igd,
                    'perawat_igd' => $this->perawat_igd,
                    'waktu_asesmen' => $this->waktu_asesmen ?: now(),
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );

            $this->level_triase = $level;

            if (Schema::hasTable('asesmen_igds')) {
                AsesmenIgd::updateOrCreate(
                    ['kunjungan_id' => $this->kunjungan->id],
                    array_filter([
                        'kodekunjungan' => $this->kunjungan->kode,
                        'transportasi' => $this->transportasi,
                        'rujukan_igd' => $this->rujukan_igd,
                        'kondisi_datang' => $this->kondisi_datang,
                        'triaseigd' => $level ? (string) $level : null,
                        'user_triaseigd' => Auth::user()?->name,
                        'time_triaseigd' => $this->waktu_asesmen ?: now(),
                    ], fn ($v) => $v !== null)
                );
            }

            if (Schema::hasTable('kunjungan_lokasi_histories')) {
                $waktuTriase = $this->waktu_asesmen ? Carbon::parse($this->waktu_asesmen) : now();
                KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)
                    ->where('status_encounter', 'arrived')
                    ->whereNull('waktu_selesai')
                    ->update(['waktu_selesai' => $waktuTriase]);

                if (!KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)->where('status_encounter', 'triaged')->exists()) {
                    $triaseUnit = Unit::where('satusehat_location_type', 'TRIASE')->first()
                        ?? $this->kunjungan->units;
                    KunjunganLokasiHistory::create([
                        'kunjungan_id' => $this->kunjungan->id,
                        'kodekunjungan' => $this->kunjungan->kode,
                        'unit_id' => $triaseUnit?->id,
                        'id_location' => $triaseUnit?->idlocation,
                        'nama_lokasi' => $triaseUnit?->nama ?? 'Ruangan Triase IGD',
                        'status_encounter' => 'triaged',
                        'waktu_mulai' => $waktuTriase,
                        'user_id' => Auth::id(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan data triase IGD: ' . $e->getMessage(), 'Gagal Menyimpan');
        }

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return $this->notifySuccess('Data triase IGD berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.igd.modal-triase-igd');
    }
}
