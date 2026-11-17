<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property string $norm
 * @property \Illuminate\Support\Carbon $tgl_resume
 * @property string|null $diagnosis_masuk
 * @property string|null $anamnesis
 * @property string|null $riwayat_alergi
 * @property string|null $pemeriksaan_fisik
 * @property string|null $alasan_dirawat
 * @property string|null $pemeriksaan_penunjang
 * @property string|null $diagnosis_primer
 * @property string|null $diagnosis_sekunder
 * @property string|null $tindakan_operasi
 * @property string|null $pengobatan
 * @property string|null $kondisi_pulang
 * @property string|null $cara_pulang
 * @property string|null $dirujukke
 * @property string|null $noSuratMeninggal
 * @property string|null $di_rujuk
 * @property \Illuminate\Support\Carbon|null $tgl_kontrol
 * @property string|null $ttd_pasien
 * @property string|null $ttd_dokter
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ResumeRanap extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
}
