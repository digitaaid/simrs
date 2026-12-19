<?php

namespace App\Livewire\Igd;

use App\Models\AsesmenKeperawatanIgd;
use App\Models\TriaseIgd;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalAsesmenKeperawatanIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $asesmen;
    public $showModal = false;

    public $tgl_masuk;
    public $jam_asesmen;
    public $perawat_igd;

    public $header_kedatangan = [];
    public $riwayat_penyakit = [];
    public $pengkajian_fisik = [];
    public $doa = [];
    public $skrining_gizi = [];
    public $skrining_batuk = [];
    public $risiko_decubitus;
    public $bsa_anak;
    public $asesmen_nyeri = [];
    public $risiko_jatuh = [];
    public $asesmen_anak = [];
    public $psikososial_spiritual = [];
    public $asesmen_fungsional = [];
    public $edukasi = [];
    public $masalah_keperawatan = [];
    public $implementasi_keperawatan = [];
    public $tindakan_kolaborasi_obat = [];
    public $tindakan_kolaborasi_tindakan = [];
    public $kondisi_pulang = [];

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;

        $this->asesmen = Schema::hasTable('asesmen_keperawatan_igds')
            ? AsesmenKeperawatanIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        if ($this->asesmen) {
            $this->tgl_masuk = $this->asesmen->tgl_masuk
                ? $this->asesmen->tgl_masuk->format('Y-m-d')
                : ($kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d'));
            $this->jam_asesmen = $this->asesmen->jam_asesmen
                ? $this->asesmen->jam_asesmen->format('Y-m-d\TH:i')
                : now()->format('Y-m-d\TH:i');
            $this->perawat_igd = $this->asesmen->perawat_igd ?: Auth::user()?->name;

            $this->header_kedatangan = $this->asesmen->header_kedatangan ?? [];
            $this->riwayat_penyakit = $this->asesmen->riwayat_penyakit ?? [];
            $this->pengkajian_fisik = $this->asesmen->pengkajian_fisik ?? [];
            $this->doa = $this->asesmen->doa ?? [];
            $this->skrining_gizi = $this->asesmen->skrining_gizi ?? [];
            $this->skrining_batuk = $this->asesmen->skrining_batuk ?? [];
            $this->risiko_decubitus = $this->asesmen->risiko_decubitus === null ? '' : ($this->asesmen->risiko_decubitus ? '1' : '0');
            $this->bsa_anak = $this->asesmen->bsa_anak;
            $this->asesmen_nyeri = $this->asesmen->asesmen_nyeri ?? [];
            $this->risiko_jatuh = $this->asesmen->risiko_jatuh ?? [];
            $this->asesmen_anak = $this->asesmen->asesmen_anak ?? [];
            $this->psikososial_spiritual = $this->asesmen->psikososial_spiritual ?? [];
            $this->asesmen_fungsional = $this->asesmen->asesmen_fungsional ?? [];
            $this->edukasi = $this->asesmen->edukasi ?? [];
            $this->masalah_keperawatan = $this->asesmen->masalah_keperawatan ?? [];
            $this->implementasi_keperawatan = $this->asesmen->implementasi_keperawatan ?? [];
            $this->tindakan_kolaborasi_obat = $this->asesmen->tindakan_kolaborasi_obat ?? [];
            $this->tindakan_kolaborasi_tindakan = $this->asesmen->tindakan_kolaborasi_tindakan ?? [];
            $this->kondisi_pulang = $this->asesmen->kondisi_pulang ?? [];
        } else {
            $this->tgl_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->jam_asesmen = now()->format('Y-m-d\TH:i');
            $this->perawat_igd = Auth::user()?->name;

            $this->initDefaults();

            // Pre-fill TTV & Alergi dari Triase IGD (RM2-IGD) bila tersedia
            $triase = Schema::hasTable('triase_igds')
                ? TriaseIgd::where('kunjungan_id', $kunjungan->id)->first()
                : null;
            if ($triase) {
                $this->pengkajian_fisik['td'] = $triase->tekanan_darah;
                $this->pengkajian_fisik['nadi'] = $triase->nadi;
                $this->pengkajian_fisik['rr'] = $triase->pernafasan;
                $this->pengkajian_fisik['suhu'] = $triase->suhu;
                $this->pengkajian_fisik['spo2'] = $triase->spo2;
                $this->pengkajian_fisik['gcs_e'] = $triase->gcs_e;
                $this->pengkajian_fisik['gcs_v'] = $triase->gcs_v;
                $this->pengkajian_fisik['gcs_m'] = $triase->gcs_m;
                $this->pengkajian_fisik['reflek_cahaya'] = $triase->refleks_cahaya;
                $this->pengkajian_fisik['akral'] = $triase->akral;
                $this->skrining_gizi['bb'] = $triase->berat_badan;
                $this->skrining_gizi['tb'] = $triase->tinggi_badan;
                $this->hitungImt();

                $alergiParts = array_filter([
                    $triase->alergi_obat ? "Obat: {$triase->alergi_obat}" : null,
                    $triase->alergi_makanan ? "Makanan: {$triase->alergi_makanan}" : null,
                    $triase->alergi_lainnya ? "Lainnya: {$triase->alergi_lainnya}" : null,
                ]);
                if (!empty($alergiParts)) {
                    $this->riwayat_penyakit['alergi'] = 'Ada';
                    $this->riwayat_penyakit['alergi_ket'] = implode('; ', $alergiParts);
                }
            }
        }

        if (empty($this->tindakan_kolaborasi_obat)) {
            $this->tindakan_kolaborasi_obat = [
                ['jam' => '', 'nama_obat' => '', 'dosis' => '', 'rute' => '', 'diperiksa_oleh' => '', 'diberikan_oleh' => ''],
            ];
        }
    }

    protected function initDefaults(): void
    {
        $this->header_kedatangan = [
            'informasi_dari' => [],
            'transportasi' => [],
            'cara_masuk' => [],
        ];
        $this->riwayat_penyakit = [
            'penyakit_dahulu' => 'Tidak Ada',
            'alergi' => 'Tidak Ada',
            'pengobatan_sebelumnya' => 'Tidak Ada',
        ];
        $this->pengkajian_fisik = [
            'airway' => [],
            'pola_napas' => [],
            'suara_napas' => [],
            'edema_lokasi' => [],
            'bunyi_dada' => [],
            'denyut_jantung' => [],
            'fraktur_tipe' => [],
            'luka_jenis' => [],
            'abdomen' => [],
            'bab' => [],
            'bak' => [],
        ];
        $this->doa = ['tanda_kehidupan' => []];
        $this->skrining_batuk = [
            'demam' => 'Tidak',
            'keringat_malam' => 'Tidak',
            'daerah_wabah' => 'Tidak',
            'obat_jangka_panjang' => 'Tidak',
            'bb_turun' => 'Tidak',
        ];
        $this->risiko_decubitus = '';
        $this->asesmen_nyeri = [
            'nyeri' => 'Tidak',
            'provokasi' => [],
            'quality' => [],
            'treatment' => [],
            'understanding' => [],
            'value' => [],
        ];
        $this->asesmen_anak = ['imunisasi' => []];
        $this->psikososial_spiritual = ['psikologis' => []];
        $this->asesmen_fungsional = [
            'penglihatan' => [],
            'pendengaran' => [],
            'kognitif' => [],
        ];
        $this->edukasi = [
            'bahasa' => [],
            'hambatan_list' => [],
            'cara_edukasi' => [],
            'kebutuhan_edukasi' => [],
        ];
        $this->tindakan_kolaborasi_tindakan = [
            'items' => [],
        ];
        $this->kondisi_pulang = [
            'tindakan_lanjutan' => [],
        ];
    }

    public function updatedSkriningGizi($value, $key)
    {
        if (in_array($key, ['bb', 'tb'], true)) {
            $this->hitungImt();
        }
        if (in_array($key, ['a', 'b', 'c'], true)) {
            $adaYa = ($this->skrining_gizi['a'] ?? '') === 'Ya'
                || ($this->skrining_gizi['b'] ?? '') === 'Ya'
                || ($this->skrining_gizi['c'] ?? '') === 'Ya';
            $this->skrining_gizi['hasil'] = $adaYa ? 'Konsultasi Gizi (Ada jawaban Ya)' : 'Tidak berisiko malnutrisi';
        }
    }

    protected function hitungImt(): void
    {
        $bb = (float) ($this->skrining_gizi['bb'] ?? 0);
        $tbCm = (float) ($this->skrining_gizi['tb'] ?? 0);
        if ($bb > 0 && $tbCm > 0) {
            $tbM = $tbCm / 100;
            $this->skrining_gizi['imt'] = number_format($bb / ($tbM * $tbM), 2, '.', '');
            $this->bsa_anak = number_format(sqrt(($tbCm * $bb) / 3600), 2, '.', '');
        }
    }

    public function updatedRisikoJatuh()
    {
        $tinggi = ($this->risiko_jatuh['dewasa_a'] ?? '') === 'Ya'
            || ($this->risiko_jatuh['dewasa_b'] ?? '') === 'Ya'
            || ($this->risiko_jatuh['anak_a'] ?? '') === 'Ya'
            || ($this->risiko_jatuh['anak_b'] ?? '') === 'Ya';

        $adaIsian = !empty($this->risiko_jatuh['dewasa_a'])
            || !empty($this->risiko_jatuh['dewasa_b'])
            || !empty($this->risiko_jatuh['anak_a'])
            || !empty($this->risiko_jatuh['anak_b']);

        if ($adaIsian) {
            $this->risiko_jatuh['kesimpulan'] = $tinggi ? 'Resiko Tinggi' : 'Resiko Rendah';
        }
    }

    public function tambahBarisObat()
    {
        $this->tindakan_kolaborasi_obat[] = [
            'jam' => '',
            'nama_obat' => '',
            'dosis' => '',
            'rute' => '',
            'diperiksa_oleh' => '',
            'diberikan_oleh' => '',
        ];
    }

    public function hapusBarisObat(int $index)
    {
        if (isset($this->tindakan_kolaborasi_obat[$index])) {
            unset($this->tindakan_kolaborasi_obat[$index]);
            $this->tindakan_kolaborasi_obat = array_values($this->tindakan_kolaborasi_obat);
        }
    }

    public function getMasalahOptionsProperty(): array
    {
        return AsesmenKeperawatanIgd::masalahKeperawatanOptions();
    }

    public function getImplementasiOptionsProperty(): array
    {
        return AsesmenKeperawatanIgd::implementasiOptions();
    }

    public function getTindakanKolaborasiOptionsProperty(): array
    {
        return AsesmenKeperawatanIgd::tindakanKolaborasiOptions();
    }

    public function getFlaccOptionsProperty(): array
    {
        return AsesmenKeperawatanIgd::flaccOptions();
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpanAsesmenKeperawatan()
    {
        if (!Schema::hasTable('asesmen_keperawatan_igds')) {
            return $this->notifyError('Tabel asesmen_keperawatan_igds belum dimigrasi. Silakan jalankan: php artisan migrate');
        }

        $obatFiltered = array_values(array_filter($this->tindakan_kolaborasi_obat ?? [], function ($row) {
            return !empty($row['jam']) || !empty($row['nama_obat']) || !empty($row['dosis']);
        }));

        try {
            $this->asesmen = AsesmenKeperawatanIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'tgl_masuk' => $this->tgl_masuk ?: now()->format('Y-m-d'),
                    'jam_asesmen' => $this->jam_asesmen ?: now(),
                    'header_kedatangan' => $this->header_kedatangan,
                    'riwayat_penyakit' => $this->riwayat_penyakit,
                    'pengkajian_fisik' => $this->pengkajian_fisik,
                    'doa' => $this->doa,
                    'skrining_gizi' => $this->skrining_gizi,
                    'skrining_batuk' => $this->skrining_batuk,
                    'risiko_decubitus' => $this->risiko_decubitus === '' || $this->risiko_decubitus === null ? null : (bool) $this->risiko_decubitus,
                    'bsa_anak' => $this->bsa_anak,
                    'asesmen_nyeri' => $this->asesmen_nyeri,
                    'risiko_jatuh' => $this->risiko_jatuh,
                    'asesmen_anak' => $this->asesmen_anak,
                    'psikososial_spiritual' => $this->psikososial_spiritual,
                    'asesmen_fungsional' => $this->asesmen_fungsional,
                    'edukasi' => $this->edukasi,
                    'masalah_keperawatan' => array_values($this->masalah_keperawatan ?? []),
                    'implementasi_keperawatan' => $this->implementasi_keperawatan,
                    'tindakan_kolaborasi_obat' => $obatFiltered,
                    'tindakan_kolaborasi_tindakan' => $this->tindakan_kolaborasi_tindakan,
                    'kondisi_pulang' => $this->kondisi_pulang,
                    'perawat_igd' => $this->perawat_igd,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan Asesmen Keperawatan IGD: ' . $e->getMessage());
        }

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return $this->notifySuccess('Data Asesmen Keperawatan IGD berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.igd.modal-asesmen-keperawatan-igd');
    }
}
