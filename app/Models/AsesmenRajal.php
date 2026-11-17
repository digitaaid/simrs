<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string|null $sumber_data
 * @property string|null $keluhan_utama
 * @property string|null $riwayat_penyakit
 * @property string|null $riwayat_penyakit_keluarga
 * @property string|null $riwayat_alergi
 * @property string|null $pernah_berobat
 * @property string|null $riwayat_pengobatan
 * @property string|null $skala_nyeri
 * @property string|null $keluhan_nyeri
 * @property string|null $respon_buka_mata
 * @property string|null $respon_verbal
 * @property string|null $respon_motorik
 * @property string|null $resiko_jatuh
 * @property string|null $alat_bantu
 * @property string|null $alat_bantu_text
 * @property string|null $cacat_fisik
 * @property string|null $cacat_fisik_text
 * @property string|null $status_psikologi
 * @property string|null $tinggal_dengan
 * @property string|null $hubungan_keluarga
 * @property string|null $ekonomi
 * @property string|null $edukasi
 * @property string|null $penurunan_berat_badan
 * @property string|null $asupan_berkurang
 * @property string|null $apakah_diagnosa_khusus
 * @property string|null $denyut_jantung
 * @property string|null $pernapasan
 * @property string|null $sistole
 * @property string|null $distole
 * @property string|null $suhu
 * @property string|null $berat_badan
 * @property string|null $tinggi_badan
 * @property string|null $bsa
 * @property string|null $bmi
 * @property string|null $tingkat_kesadaran
 * @property string|null $pemeriksaan_fisik_perawat
 * @property string|null $pemeriksaan_lab
 * @property string|null $pemeriksaan_rad
 * @property string|null $pemeriksaan_penunjang
 * @property string|null $diagnosa_keperawatan
 * @property string|null $rencana_keperawatan
 * @property string|null $tindakan_keperawatan
 * @property string|null $evaluasi_keperawatan
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property string $antrian_id
 * @property string $kodebooking
 * @property string $counter
 * @property string $norm
 * @property string $nama
 * @property string $tgl_lahir
 * @property string $gender
 * @property \Illuminate\Support\Carbon|null $waktu_asesmen_perawat
 * @property string $status_asesmen_perawat
 * @property string|null $pic_perawat
 * @property string|null $user_perawat
 * @property string|null $pemeriksaan_fisik_dokter
 * @property string|null $diagnosa_dokter
 * @property string|null $diagnosa
 * @property string|null $icd1
 * @property string|null $idc1_text
 * @property string|null $icd2
 * @property string|null $icd2_text
 * @property string|null $icd9
 * @property string|null $icd9_text
 * @property string|null $rencana_medis
 * @property string|null $tindakan_medis
 * @property string|null $instruksi_medis
 * @property \Illuminate\Support\Carbon|null $waktu_asesmen_dokter
 * @property string $status_asesmen_dokter
 * @property string|null $pic_dokter
 * @property string|null $user_dokter
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class AsesmenRajal extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
}
