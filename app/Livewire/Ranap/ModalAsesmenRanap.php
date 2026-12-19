<?php

namespace App\Livewire\Ranap;

use App\Models\AsesmenRanap;
use App\Models\Dokter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalAsesmenRanap extends Component
{
    public $kunjungan;
    public $asesmen;
    public $dokters = [];
    public $showModal = false;

    // Header RM2-RI
    public $tgl_masuk;
    public $jam_asesmen;
    public $ruang_rawat;
    public $dokter_dpjp;

    // Anamnesis
    public $keluhan_utama;
    public $riwayat_penyakit_sekarang;
    public $status_pengobatan = 'Tidak Ada';
    public $riwayat_pengobatan;
    public $status_penyakit_dahulu = 'Tidak Ada';
    public $riwayat_penyakit_terdahulu;
    public $status_penyakit_keluarga = 'Tidak Ada';
    public $riwayat_penyakit_keluarga;
    public $status_alergi = 'Tidak Ada';
    public $alergi_keterangan;

    // Pemeriksaan Fisik & Vital Sign
    public $keadaan_umum;
    public $gcs_e;
    public $gcs_v;
    public $gcs_m;
    public $berat_badan;
    public $tinggi_badan;
    public $kesadaran = 'CM';
    public $sistole;
    public $diastole;
    public $nadi;
    public $pernafasan;
    public $suhu;
    public $spo2;

    // Pemeriksaan Sistem Organ (Normal / Ada Kelainan)
    public $pemeriksaan_organ = [];
    public $pemeriksaan_fisik; // Bila terdapat kelainan / temuan

    // Lanjutan RM2-RI: Status Lokalis & Asesmen Nyeri
    public $status_lokalis;
    public $nyeri_ada = 'Tidak';
    public $nyeri_skala;
    public $nyeri_frekuensi;
    public $nyeri_lama;
    public $nyeri_menjalar = 'Tidak';
    public $nyeri_menjalar_ke;
    public $nyeri_kualitas;

    // Rencana Pemeriksaan Penunjang
    public $penunjang_lab;
    public $penunjang_rad;
    public $penunjang_lainnya;

    // Diagnosa & Rencana Asuhan Medis
    public $diagnosa_masuk; // Diagnosa Kerja
    public $diagnosa_banding;
    public $rencana_operatif;
    public $rencana_non_operatif;
    public $rencana_terapi; // Pengobatan/Terapi

    // Perencanaan Pulang / Discharge Planning
    public $discharge_info_lama_rawat = 'Ya';
    public $discharge_perawatan_lanjutan = [];

    // Tanda Tangan
    public $tgl_ttd;
    public $jam_ttd;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();

        $this->asesmen = Schema::hasTable('asesmen_ranaps')
            ? AsesmenRanap::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        $this->loadFromModel();
    }

    protected function defaultOrganValues(): array
    {
        $all = array_merge(array_keys(AsesmenRanap::ORGAN_KIRI), array_keys(AsesmenRanap::ORGAN_KANAN));
        $result = [];
        foreach ($all as $key) {
            $result[$key] = '';
        }
        return $result;
    }

    protected function loadFromModel(): void
    {
        $defaultRuang = trim(
            ($this->kunjungan->beds->namaruang ?? $this->kunjungan->units->nama ?? '') .
            ($this->kunjungan->beds?->nomorbed ? ' - ' . $this->kunjungan->beds->nomorbed : '')
        );

        if ($this->asesmen) {
            $this->tgl_masuk = $this->asesmen->tgl_masuk
                ? $this->asesmen->tgl_masuk->format('Y-m-d')
                : ($this->kunjungan->tgl_masuk ? Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d'));
            $this->jam_asesmen = $this->asesmen->jam_asesmen;
            $this->ruang_rawat = $this->asesmen->ruang_rawat ?: $defaultRuang;
            $this->dokter_dpjp = $this->asesmen->dokter_dpjp ?: ($this->kunjungan->dokters->nama ?? null);

            $this->keluhan_utama = $this->asesmen->keluhan_utama;
            $this->riwayat_penyakit_sekarang = $this->asesmen->riwayat_penyakit_sekarang;
            $this->status_pengobatan = $this->asesmen->status_pengobatan ?: ($this->asesmen->riwayat_pengobatan ? 'Ada' : 'Tidak Ada');
            $this->riwayat_pengobatan = $this->asesmen->riwayat_pengobatan;
            $this->status_penyakit_dahulu = $this->asesmen->status_penyakit_dahulu ?: ($this->asesmen->riwayat_penyakit_terdahulu ? 'Ada' : 'Tidak Ada');
            $this->riwayat_penyakit_terdahulu = $this->asesmen->riwayat_penyakit_terdahulu;
            $this->status_penyakit_keluarga = $this->asesmen->status_penyakit_keluarga ?: ($this->asesmen->riwayat_penyakit_keluarga ? 'Ada' : 'Tidak Ada');
            $this->riwayat_penyakit_keluarga = $this->asesmen->riwayat_penyakit_keluarga;
            $this->status_alergi = $this->asesmen->status_alergi ?: ($this->asesmen->alergi_keterangan ? 'Ada' : 'Tidak Ada');
            $this->alergi_keterangan = $this->asesmen->alergi_keterangan;

            $this->keadaan_umum = $this->asesmen->keadaan_umum;
            $this->gcs_e = $this->asesmen->gcs_e;
            $this->gcs_v = $this->asesmen->gcs_v;
            $this->gcs_m = $this->asesmen->gcs_m;
            $this->berat_badan = $this->asesmen->berat_badan;
            $this->tinggi_badan = $this->asesmen->tinggi_badan;
            $this->kesadaran = $this->asesmen->kesadaran ?: 'CM';
            $this->sistole = $this->asesmen->sistole;
            $this->diastole = $this->asesmen->diastole;
            $this->nadi = $this->asesmen->nadi;
            $this->pernafasan = $this->asesmen->pernafasan;
            $this->suhu = $this->asesmen->suhu;
            $this->spo2 = $this->asesmen->spo2;

            $this->pemeriksaan_organ = array_merge($this->defaultOrganValues(), $this->asesmen->pemeriksaan_organ ?? []);
            $this->pemeriksaan_fisik = $this->asesmen->pemeriksaan_fisik;

            $this->status_lokalis = $this->asesmen->status_lokalis;
            $this->nyeri_ada = $this->asesmen->nyeri_ada ?: 'Tidak';
            $this->nyeri_skala = $this->asesmen->nyeri_skala;
            $this->nyeri_frekuensi = $this->asesmen->nyeri_frekuensi;
            $this->nyeri_lama = $this->asesmen->nyeri_lama;
            $this->nyeri_menjalar = $this->asesmen->nyeri_menjalar ?: 'Tidak';
            $this->nyeri_menjalar_ke = $this->asesmen->nyeri_menjalar_ke;
            $this->nyeri_kualitas = $this->asesmen->nyeri_kualitas;

            $this->penunjang_lab = $this->asesmen->penunjang_lab;
            $this->penunjang_rad = $this->asesmen->penunjang_rad;
            $this->penunjang_lainnya = $this->asesmen->penunjang_lainnya;

            $this->diagnosa_masuk = $this->asesmen->diagnosa_masuk;
            $this->diagnosa_banding = $this->asesmen->diagnosa_banding;
            $this->rencana_operatif = $this->asesmen->rencana_operatif;
            $this->rencana_non_operatif = $this->asesmen->rencana_non_operatif;
            $this->rencana_terapi = $this->asesmen->rencana_terapi;

            $this->discharge_info_lama_rawat = $this->asesmen->discharge_info_lama_rawat ?: 'Ya';
            $this->discharge_perawatan_lanjutan = $this->asesmen->discharge_perawatan_lanjutan ?? [];

            $this->tgl_ttd = $this->asesmen->tgl_ttd ? $this->asesmen->tgl_ttd->format('Y-m-d') : now()->format('Y-m-d');
            $this->jam_ttd = $this->asesmen->jam_ttd ?: now()->format('H:i');
        } else {
            $this->tgl_masuk = $this->kunjungan->tgl_masuk
                ? Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->jam_asesmen = now()->format('H:i');
            $this->ruang_rawat = $defaultRuang;
            $this->dokter_dpjp = $this->kunjungan->dokters->nama ?? null;
            $this->diagnosa_masuk = $this->kunjungan->diagnosa_awal ?? null;
            $this->pemeriksaan_organ = $this->defaultOrganValues();
            $this->tgl_ttd = now()->format('Y-m-d');
            $this->jam_ttd = now()->format('H:i');
        }
    }

    public function setAllOrganNormal()
    {
        foreach (array_keys($this->defaultOrganValues()) as $key) {
            $this->pemeriksaan_organ[$key] = 'Normal';
        }
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpan()
    {
        $this->validate([
            'tgl_masuk' => 'required|date',
            'keluhan_utama' => 'required|string',
        ], [
            'tgl_masuk.required' => 'Tanggal masuk wajib diisi.',
            'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
        ]);

        $this->asesmen = AsesmenRanap::updateOrCreate(
            [
                'kunjungan_id' => $this->kunjungan->id,
                'kodekunjungan' => $this->kunjungan->kode,
            ],
            [
                'norm' => $this->kunjungan->norm,
                'tgl_masuk' => $this->tgl_masuk,
                'jam_asesmen' => $this->jam_asesmen,
                'ruang_rawat' => $this->ruang_rawat,
                'dokter_dpjp' => $this->dokter_dpjp,

                'keluhan_utama' => $this->keluhan_utama,
                'riwayat_penyakit_sekarang' => $this->riwayat_penyakit_sekarang,
                'status_pengobatan' => $this->status_pengobatan,
                'riwayat_pengobatan' => $this->status_pengobatan === 'Ada' ? $this->riwayat_pengobatan : null,
                'status_penyakit_dahulu' => $this->status_penyakit_dahulu,
                'riwayat_penyakit_terdahulu' => $this->status_penyakit_dahulu === 'Ada' ? $this->riwayat_penyakit_terdahulu : null,
                'status_penyakit_keluarga' => $this->status_penyakit_keluarga,
                'riwayat_penyakit_keluarga' => $this->status_penyakit_keluarga === 'Ada' ? $this->riwayat_penyakit_keluarga : null,
                'status_alergi' => $this->status_alergi,
                'alergi_keterangan' => $this->status_alergi === 'Ada' ? $this->alergi_keterangan : null,

                'keadaan_umum' => $this->keadaan_umum,
                'gcs_e' => $this->gcs_e,
                'gcs_v' => $this->gcs_v,
                'gcs_m' => $this->gcs_m,
                'berat_badan' => $this->berat_badan,
                'tinggi_badan' => $this->tinggi_badan,
                'kesadaran' => $this->kesadaran,
                'sistole' => $this->sistole,
                'diastole' => $this->diastole,
                'nadi' => $this->nadi,
                'pernafasan' => $this->pernafasan,
                'suhu' => $this->suhu,
                'spo2' => $this->spo2,

                'pemeriksaan_organ' => $this->pemeriksaan_organ,
                'pemeriksaan_fisik' => $this->pemeriksaan_fisik,

                'status_lokalis' => $this->status_lokalis,
                'nyeri_ada' => $this->nyeri_ada,
                'nyeri_skala' => $this->nyeri_ada === 'Ada' ? $this->nyeri_skala : null,
                'nyeri_frekuensi' => $this->nyeri_ada === 'Ada' ? $this->nyeri_frekuensi : null,
                'nyeri_lama' => $this->nyeri_ada === 'Ada' ? $this->nyeri_lama : null,
                'nyeri_menjalar' => $this->nyeri_ada === 'Ada' ? $this->nyeri_menjalar : null,
                'nyeri_menjalar_ke' => ($this->nyeri_ada === 'Ada' && $this->nyeri_menjalar === 'Ya') ? $this->nyeri_menjalar_ke : null,
                'nyeri_kualitas' => $this->nyeri_ada === 'Ada' ? $this->nyeri_kualitas : null,

                'penunjang_lab' => $this->penunjang_lab,
                'penunjang_rad' => $this->penunjang_rad,
                'penunjang_lainnya' => $this->penunjang_lainnya,

                'diagnosa_masuk' => $this->diagnosa_masuk,
                'diagnosa_banding' => $this->diagnosa_banding,
                'rencana_operatif' => $this->rencana_operatif,
                'rencana_non_operatif' => $this->rencana_non_operatif,
                'rencana_terapi' => $this->rencana_terapi,

                'discharge_info_lama_rawat' => $this->discharge_info_lama_rawat,
                'discharge_perawatan_lanjutan' => $this->discharge_perawatan_lanjutan,

                'tgl_ttd' => $this->tgl_ttd,
                'jam_ttd' => $this->jam_ttd,
                'pic' => Auth::user()?->name,
                'user' => Auth::id(),
            ]
        );

        $this->showModal = false;
        $this->dispatch('refreshPage');
        flash('Asesmen Awal Medis Rawat Inap (RM2-RI) berhasil disimpan.', 'success');
    }

    public function render()
    {
        return view('livewire.ranap.modal-asesmen-ranap', [
            'organKiri' => AsesmenRanap::ORGAN_KIRI,
            'organKanan' => AsesmenRanap::ORGAN_KANAN,
            'dischargeOptions' => AsesmenRanap::DISCHARGE_OPTIONS,
        ]);
    }
}
