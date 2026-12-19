<?php

namespace App\Livewire\Igd;

use App\Models\AsesmenIgd;
use App\Models\Dokter;
use App\Models\KunjunganDiagnosa;
use App\Models\KunjunganLokasiHistory;
use App\Models\TriaseIgd;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalAsesmenIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $asesmen;
    public $dokters = [];
    public $showModal = false;
    public $showErrorModal = false;
    public $errorModalTitle = 'Gagal Menyimpan Asesmen Awal Medis IGD';
    public $errorModalMessage = '';
    public $errorModalDetails = [];

    // Halaman 1: Header, Waktu & Jenis Kasus
    public $tgl_masuk;
    public $jam_asesmen;
    public $jenis_kasus = [];
    public $jenis_kasus_lainnya;
    public $keluhan_utama;
    public $keluhan_penyerta;
    public $riwayat_penyakit_sekarang, $riwayat_penyakit_terdahulu, $riwayat_penyakit_keluarga;

    // Halaman 1: Tanda-tanda Vital
    public $gcs_e, $gcs_v, $gcs_m;
    public $sistole, $diastole, $tekanan_darah;
    public $nadi, $pernafasan, $suhu;
    public $berat_badan, $tinggi_badan;
    public $refleks_cahaya, $spo2;
    public $pupil_kanan, $pupil_kiri, $akral;

    // Halaman 1: Status Alergi & Gangguan Perilaku
    public $status_alergi = 'Tidak';
    public $alergi_keterangan;
    public $alergi_kategori = 'medication';
    public $alergi_kode;
    public $gangguan_perilaku = [];
    public $pengkajian_restrain;

    // Halaman 1: Pemeriksaan Fisik (Peta Tubuh)
    public $selected_kode_gambar = 'A';
    public $pemeriksaan_fisik_gambar = [];
    public $pemeriksaan_fisik_catatan;

    // Halaman 2: SOAP, Penunjang, Diagnosis, Asuhan & Tindak Lanjut
    public $subjektif, $objektif;
    public $penunjang_ekg, $penunjang_radiologi, $penunjang_laboratorium;
    public $diagnosa_kerja, $diagnosa_banding;
    public $diagnosa_list = [];
    public $rasional_klinis, $riwayat_perjalanan_penyakit, $penilaian_risiko;
    public $sasaran, $rencana_asuhan, $instruksi;
    public $konsul_spesialis, $jam_konsul;
    public $status_pulang;
    public $terapi_pulang;
    public $tindak_lanjut = [];
    public $rujuk_ke, $sarana_transportasi_rujuk, $alasan_rujuk, $edukasi_tindak_lanjut;
    public $dokter_jaga;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();

        $this->asesmen = Schema::hasTable('asesmen_igds')
            ? AsesmenIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        if ($this->asesmen) {
            $this->tgl_masuk = $this->asesmen->tgl_masuk
                ? $this->asesmen->tgl_masuk->format('Y-m-d')
                : ($kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d'));
            $this->jam_asesmen = $this->asesmen->jam_asesmen
                ? $this->asesmen->jam_asesmen->format('Y-m-d\TH:i')
                : now()->format('Y-m-d\TH:i');
            $this->jenis_kasus = $this->asesmen->jenis_kasus ?? [];
            $this->jenis_kasus_lainnya = $this->asesmen->jenis_kasus_lainnya;
            $this->keluhan_utama = $this->asesmen->keluhan_utama;
            $this->keluhan_penyerta = $this->asesmen->keluhan_penyerta;
            $this->riwayat_penyakit_sekarang = $this->asesmen->riwayat_penyakit_sekarang;
            $this->riwayat_penyakit_terdahulu = $this->asesmen->riwayat_penyakit_terdahulu;
            $this->riwayat_penyakit_keluarga = $this->asesmen->riwayat_penyakit_keluarga;

            $this->gcs_e = $this->asesmen->gcs_e;
            $this->gcs_v = $this->asesmen->gcs_v;
            $this->gcs_m = $this->asesmen->gcs_m;
            $this->sistole = $this->asesmen->sistole;
            $this->diastole = $this->asesmen->diastole;
            $this->tekanan_darah = $this->asesmen->tekanan_darah;
            if (!$this->sistole && !$this->diastole && $this->tekanan_darah && str_contains($this->tekanan_darah, '/')) {
                [$this->sistole, $this->diastole] = array_pad(explode('/', $this->tekanan_darah, 2), 2, null);
            }
            $this->nadi = $this->asesmen->nadi;
            $this->pernafasan = $this->asesmen->pernafasan;
            $this->suhu = $this->asesmen->suhu;
            $this->berat_badan = $this->asesmen->berat_badan;
            $this->tinggi_badan = $this->asesmen->tinggi_badan;
            $this->refleks_cahaya = $this->asesmen->refleks_cahaya;
            $this->spo2 = $this->asesmen->spo2;
            $this->pupil_kanan = $this->asesmen->pupil_kanan;
            $this->pupil_kiri = $this->asesmen->pupil_kiri;
            $this->akral = $this->asesmen->akral;

            $this->status_alergi = $this->asesmen->status_alergi ?: 'Tidak';
            $this->alergi_keterangan = $this->asesmen->alergi_keterangan;
            $this->alergi_kategori = $this->asesmen->alergi_kategori ?: 'medication';
            $this->alergi_kode = $this->asesmen->alergi_kode;
            $this->gangguan_perilaku = $this->asesmen->gangguan_perilaku ?? [];
            $this->pengkajian_restrain = $this->asesmen->pengkajian_restrain;

            $this->pemeriksaan_fisik_gambar = $this->asesmen->pemeriksaan_fisik_gambar ?? [];
            $this->pemeriksaan_fisik_catatan = $this->asesmen->pemeriksaan_fisik_catatan;

            $this->subjektif = $this->asesmen->subjektif;
            $this->objektif = $this->asesmen->objektif;
            $this->penunjang_ekg = $this->asesmen->penunjang_ekg;
            $this->penunjang_radiologi = $this->asesmen->penunjang_radiologi;
            $this->penunjang_laboratorium = $this->asesmen->penunjang_laboratorium;
            $this->diagnosa_kerja = $this->asesmen->diagnosa_kerja;
            $this->diagnosa_banding = $this->asesmen->diagnosa_banding;
            $this->rasional_klinis = $this->asesmen->rasional_klinis;
            $this->riwayat_perjalanan_penyakit = $this->asesmen->riwayat_perjalanan_penyakit;
            $this->penilaian_risiko = $this->asesmen->penilaian_risiko;
            $this->sasaran = $this->asesmen->sasaran;
            $this->rencana_asuhan = $this->asesmen->rencana_asuhan;
            $this->instruksi = $this->asesmen->instruksi;
            $this->konsul_spesialis = $this->asesmen->konsul_spesialis;
            $this->jam_konsul = $this->asesmen->jam_konsul;
            $this->status_pulang = $this->asesmen->status_pulang;
            $this->terapi_pulang = $this->asesmen->terapi_pulang;
            $this->tindak_lanjut = $this->asesmen->tindak_lanjut ?? [];
            $this->rujuk_ke = $this->asesmen->rujuk_ke;
            $this->sarana_transportasi_rujuk = $this->asesmen->sarana_transportasi_rujuk;
            $this->alasan_rujuk = $this->asesmen->alasan_rujuk;
            $this->edukasi_tindak_lanjut = $this->asesmen->edukasi_tindak_lanjut;
            $this->dokter_jaga = $this->asesmen->dokter_jaga ?: $kunjungan->dokters?->nama;
        } else {
            $this->tgl_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');
            $this->jam_asesmen = now()->format('Y-m-d\TH:i');
            $this->dokter_jaga = $kunjungan->dokters?->nama;

            // Pre-fill dari Triase IGD (RM2-IGD) bila sudah diisi
            $triase = Schema::hasTable('triase_igds')
                ? TriaseIgd::where('kunjungan_id', $kunjungan->id)->first()
                : null;
            if ($triase) {
                $this->keluhan_utama = $triase->keluhan_utama;
                $this->gcs_e = $triase->gcs_e;
                $this->gcs_v = $triase->gcs_v;
                $this->gcs_m = $triase->gcs_m;
                $this->sistole = $triase->sistole;
                $this->diastole = $triase->diastole;
                $this->tekanan_darah = $triase->tekanan_darah;
                $this->nadi = $triase->nadi;
                $this->pernafasan = $triase->pernafasan;
                $this->suhu = $triase->suhu;
                $this->berat_badan = $triase->berat_badan;
                $this->tinggi_badan = $triase->tinggi_badan;
                $this->refleks_cahaya = $triase->refleks_cahaya;
                $this->spo2 = $triase->spo2;
                $this->pupil_kanan = $triase->pupil_kanan;
                $this->pupil_kiri = $triase->pupil_kiri;
                $this->akral = $triase->akral;

                $alergiParts = array_filter([
                    $triase->alergi_obat ? "Obat: {$triase->alergi_obat}" : null,
                    $triase->alergi_makanan ? "Makanan: {$triase->alergi_makanan}" : null,
                    $triase->alergi_lainnya ? "Lainnya: {$triase->alergi_lainnya}" : null,
                ]);
                if (!empty($alergiParts)) {
                    $this->status_alergi = 'Ya';
                    $this->alergi_keterangan = implode('; ', $alergiParts);
                }
            }
        }

        if (Schema::hasTable('kunjungan_diagnosas')) {
            $existingDiag = KunjunganDiagnosa::where('kunjungan_id', $kunjungan->id)->get();
            if ($existingDiag->isNotEmpty()) {
                $this->diagnosa_list = $existingDiag->map(fn ($d) => [
                    'jenis' => $d->jenis,
                    'kode_icd10' => $d->kode_icd10,
                    'nama_icd10' => $d->nama_icd10,
                    'verification_status' => $d->verification_status,
                ])->toArray();
            }
        }
        if (empty($this->diagnosa_list)) {
            $this->diagnosa_list = [
                ['jenis' => 'kerja', 'kode_icd10' => '', 'nama_icd10' => $this->diagnosa_kerja ?? '', 'verification_status' => 'confirmed'],
            ];
        }
    }

    public function tambahDiagnosa()
    {
        $this->diagnosa_list[] = [
            'jenis' => 'kerja',
            'kode_icd10' => '',
            'nama_icd10' => '',
            'verification_status' => 'confirmed',
        ];
    }

    public function hapusDiagnosa(int $index)
    {
        if (isset($this->diagnosa_list[$index])) {
            unset($this->diagnosa_list[$index]);
            $this->diagnosa_list = array_values($this->diagnosa_list);
        }
    }

    public function addMarker(string $region, float $x, float $y)
    {
        $this->pemeriksaan_fisik_gambar[] = [
            'region' => $region,
            'x' => round($x, 1),
            'y' => round($y, 1),
            'kode' => $this->selected_kode_gambar ?: 'A',
            'keterangan' => '',
        ];
    }

    public function removeMarker(int $index)
    {
        if (isset($this->pemeriksaan_fisik_gambar[$index])) {
            unset($this->pemeriksaan_fisik_gambar[$index]);
            $this->pemeriksaan_fisik_gambar = array_values($this->pemeriksaan_fisik_gambar);
        }
    }

    public function clearMarkers()
    {
        $this->pemeriksaan_fisik_gambar = [];
    }

    public function getJenisKasusOptionsProperty(): array
    {
        return AsesmenIgd::jenisKasusOptions();
    }

    public function getGangguanPerilakuOptionsProperty(): array
    {
        return AsesmenIgd::gangguanPerilakuOptions();
    }

    public function getKodeGambarOptionsProperty(): array
    {
        return AsesmenIgd::kodeGambarOptions();
    }

    public function getPerluPengkajianRestrainProperty(): bool
    {
        return in_array('Ada gangguan jiwa', $this->gangguan_perilaku ?? [], true)
            || in_array('Membahayakan diri sendiri / orang lain', $this->gangguan_perilaku ?? [], true);
    }

    public function bukaModal()
    {
        $this->tutupErrorModal();
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->tutupErrorModal();
        $this->showModal = false;
    }

    public function tutupErrorModal()
    {
        $this->showErrorModal = false;
        $this->errorModalMessage = '';
        $this->errorModalDetails = [];
    }

    protected function tampilkanErrorModal(
        string $message,
        array $details = [],
        string $title = 'Gagal Menyimpan Asesmen Awal Medis IGD'
    ): void {
        $this->errorModalTitle = $title;
        $this->errorModalMessage = $message;
        $this->errorModalDetails = array_values(array_filter($details, fn ($item) => filled($item)));
        $this->showErrorModal = true;
    }

    protected function formatSaveException(\Throwable $e): array
    {
        if ($e instanceof QueryException) {
            $raw = $e->getMessage();
            $summary = match (true) {
                str_contains($raw, 'Data too long') || str_contains($raw, '1406') =>
                    'Salah satu isian melebihi batas panjang karakter yang diizinkan di database.',
                str_contains($raw, 'Incorrect datetime') || str_contains($raw, 'Incorrect date') || str_contains($raw, '1292') =>
                    'Format tanggal atau jam tidak sesuai dengan format database.',
                str_contains($raw, 'cannot be null') || str_contains($raw, '1048') =>
                    'Ada kolom wajib di database yang masih kosong (NULL).',
                str_contains($raw, 'foreign key constraint') || str_contains($raw, '1452') || str_contains($raw, '1451') =>
                    'Relasi data kunjungan atau referensi tidak valid di database.',
                str_contains($raw, 'Unknown column') || str_contains($raw, 'Base table or view not found') =>
                    'Struktur tabel atau kolom database belum sesuai (kemungkinan migrasi belum dijalankan).',
                default => 'Terjadi kesalahan pada database saat menyimpan data asesmen.',
            };

            return [$summary, ['Detail teknis: ' . $raw]];
        }

        if ($e instanceof InvalidFormatException) {
            return [
                'Format tanggal masuk atau jam asesmen tidak valid.',
                ['Detail teknis: ' . $e->getMessage()],
            ];
        }

        return [
            'Terjadi kesalahan sistem saat menyimpan data Asesmen Awal Medis IGD.',
            ['Detail teknis: ' . $e->getMessage()],
        ];
    }

    public function simpanAsesmen()
    {
        $this->tutupErrorModal();
        $this->resetValidation();

        try {
            $this->validate([
                'keluhan_utama' => 'required|string',
            ], [
                'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
            ]);
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());
            $this->tampilkanErrorModal(
                'Data belum lengkap atau tidak valid. Silakan periksa kembali isian berikut:',
                $e->validator->errors()->all(),
                'Validasi Asesmen Awal Medis IGD Gagal'
            );
            $this->notifyError(implode(' ', $e->validator->errors()->all()), 'Validasi Gagal');
            return;
        }

        if (!$this->kunjungan || !$this->kunjungan->id) {
            $msg = 'Data kunjungan pasien tidak ditemukan atau belum dimuat.';
            $this->tampilkanErrorModal($msg);
            return $this->notifyError($msg);
        }

        if (!Schema::hasTable('asesmen_igds') || !Schema::hasColumn('asesmen_igds', 'jam_asesmen')) {
            $msg = 'Kolom RM3-IGD pada tabel asesmen_igds belum dimigrasi. Silakan jalankan: php artisan migrate';
            $this->tampilkanErrorModal($msg);
            return $this->notifyError($msg);
        }

        try {
            DB::beginTransaction();

            $tekananDarah = ($this->sistole || $this->diastole)
                ? trim("{$this->sistole}/{$this->diastole}", '/')
                : $this->tekanan_darah;

            $this->asesmen = AsesmenIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'tgl_masuk' => $this->tgl_masuk ?: now(),
                    'jam_asesmen' => $this->jam_asesmen ?: now(),
                    'jenis_kasus' => array_values($this->jenis_kasus ?? []),
                    'jenis_kasus_lainnya' => in_array('Lainnya', $this->jenis_kasus ?? [], true) ? $this->jenis_kasus_lainnya : null,
                    'keluhan_utama' => $this->keluhan_utama,
                    'keluhan_penyerta' => $this->keluhan_penyerta,
                    'riwayat_penyakit_sekarang' => $this->riwayat_penyakit_sekarang,
                    'riwayat_penyakit_terdahulu' => $this->riwayat_penyakit_terdahulu,
                    'riwayat_penyakit_keluarga' => $this->riwayat_penyakit_keluarga,
                    'gcs_e' => $this->gcs_e,
                    'gcs_v' => $this->gcs_v,
                    'gcs_m' => $this->gcs_m,
                    'sistole' => $this->sistole,
                    'diastole' => $this->diastole,
                    'tekanan_darah' => $tekananDarah,
                    'nadi' => $this->nadi,
                    'pernafasan' => $this->pernafasan,
                    'suhu' => $this->suhu,
                    'berat_badan' => $this->berat_badan,
                    'tinggi_badan' => $this->tinggi_badan,
                    'refleks_cahaya' => $this->refleks_cahaya,
                    'spo2' => $this->spo2,
                    'pupil_kanan' => $this->pupil_kanan,
                    'pupil_kiri' => $this->pupil_kiri,
                    'akral' => $this->akral,
                    'status_alergi' => $this->status_alergi,
                    'alergi_keterangan' => $this->status_alergi === 'Ya' ? $this->alergi_keterangan : null,
                    'alergi_kategori' => $this->status_alergi === 'Ya' ? $this->alergi_kategori : null,
                    'alergi_kode' => $this->status_alergi === 'Ya' ? $this->alergi_kode : null,
                    'riwayat_alergi' => $this->status_alergi === 'Ya' ? $this->alergi_keterangan : 'Tidak',
                    'gangguan_perilaku' => array_values($this->gangguan_perilaku ?? []),
                    'pengkajian_restrain' => $this->perluPengkajianRestrain ? $this->pengkajian_restrain : null,
                    'pemeriksaan_fisik_gambar' => array_values($this->pemeriksaan_fisik_gambar ?? []),
                    'pemeriksaan_fisik_catatan' => $this->pemeriksaan_fisik_catatan,
                    'subjektif' => $this->subjektif,
                    'objektif' => $this->objektif,
                    'penunjang_ekg' => $this->penunjang_ekg,
                    'penunjang_radiologi' => $this->penunjang_radiologi,
                    'penunjang_laboratorium' => $this->penunjang_laboratorium,
                    'diagnosa_kerja' => $this->diagnosa_kerja,
                    'diagnosa_banding' => $this->diagnosa_banding,
                    'rasional_klinis' => $this->rasional_klinis,
                    'riwayat_perjalanan_penyakit' => $this->riwayat_perjalanan_penyakit,
                    'penilaian_risiko' => $this->penilaian_risiko,
                    'sasaran' => $this->sasaran,
                    'rencana_asuhan' => $this->rencana_asuhan,
                    'instruksi' => $this->instruksi,
                    'konsul_spesialis' => $this->konsul_spesialis,
                    'jam_konsul' => $this->jam_konsul,
                    'status_pulang' => $this->status_pulang,
                    'terapi_pulang' => $this->terapi_pulang,
                    'tindak_lanjut' => array_values($this->tindak_lanjut ?? []),
                    'rujuk_ke' => in_array('Rujuk', $this->tindak_lanjut ?? [], true) ? $this->rujuk_ke : null,
                    'sarana_transportasi_rujuk' => in_array('Rujuk', $this->tindak_lanjut ?? [], true) ? $this->sarana_transportasi_rujuk : null,
                    'alasan_rujuk' => in_array('Rujuk', $this->tindak_lanjut ?? [], true) ? $this->alasan_rujuk : null,
                    'edukasi_tindak_lanjut' => in_array('Edukasi', $this->tindak_lanjut ?? [], true) ? $this->edukasi_tindak_lanjut : null,
                    'dokter_jaga' => $this->dokter_jaga,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );

            if (Schema::hasTable('kunjungan_diagnosas')) {
                KunjunganDiagnosa::where('kunjungan_id', $this->kunjungan->id)->delete();
                foreach ($this->diagnosa_list ?? [] as $row) {
                    if (!empty($row['kode_icd10']) || !empty($row['nama_icd10'])) {
                        KunjunganDiagnosa::create([
                            'kunjungan_id' => $this->kunjungan->id,
                            'kodekunjungan' => $this->kunjungan->kode,
                            'jenis' => $row['jenis'] ?? 'kerja',
                            'kode_icd10' => strtoupper(trim($row['kode_icd10'] ?? '')),
                            'nama_icd10' => trim($row['nama_icd10'] ?? ''),
                            'verification_status' => $row['verification_status'] ?? 'confirmed',
                            'user_id' => Auth::id(),
                        ]);
                    }
                }
            }

            if (Schema::hasTable('kunjungan_lokasi_histories')) {
                $waktuAsesmen = $this->jam_asesmen ? Carbon::parse($this->jam_asesmen) : now();
                KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)
                    ->whereIn('status_encounter', ['arrived', 'triaged'])
                    ->whereNull('waktu_selesai')
                    ->update(['waktu_selesai' => $waktuAsesmen]);

                if (!KunjunganLokasiHistory::where('kunjungan_id', $this->kunjungan->id)->where('status_encounter', 'in-progress')->exists()) {
                    $unit = $this->kunjungan->units;
                    KunjunganLokasiHistory::create([
                        'kunjungan_id' => $this->kunjungan->id,
                        'kodekunjungan' => $this->kunjungan->kode,
                        'unit_id' => $unit?->id,
                        'id_location' => $unit?->idlocation,
                        'nama_lokasi' => $unit?->nama ?? 'Ruang Pemeriksaan IGD',
                        'status_encounter' => 'in-progress',
                        'waktu_mulai' => $waktuAsesmen,
                        'user_id' => Auth::id(),
                    ]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::error('Gagal menyimpan Asesmen Awal Medis IGD (RM3-IGD)', [
                'kunjungan_id' => $this->kunjungan?->id,
                'kodekunjungan' => $this->kunjungan?->kode,
                'user_id' => Auth::id(),
                'exception' => $e,
            ]);

            [$summary, $details] = $this->formatSaveException($e);
            $this->tampilkanErrorModal($summary, $details);

            return $this->notifyError($summary);
        }

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return $this->notifySuccess('Data Asesmen Awal Medis IGD (RM3-IGD) berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.igd.modal-asesmen-igd');
    }
}
