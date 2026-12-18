<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property string $norm
 * @property Carbon $tgl_resume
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
 * @property Carbon|null $tgl_kontrol
 * @property string|null $ttd_pasien
 * @property string|null $ttd_dokter
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class ResumeRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_resume' => 'date',
        'tgl_masuk' => 'date',
        'tgl_keluar' => 'date',
        'tgl_kontrol' => 'datetime',
        'diagnosis_sekunder_list' => 'array',
        'tindakan_list' => 'array',
        'obat_pulang' => 'array',
    ];

    public const KONDISI_PULANG_OPTIONS = [
        '1' => 'Sembuh',
        '2' => 'Membaik',
        '3' => 'Belum Sembuh',
        '4' => 'Mati < 48 Jam',
        '5' => 'Mati > 48 Jam',
    ];

    public const CARA_PULANG_OPTIONS = [
        '1' => 'Diijinkan Pulang',
        '2' => 'Pulang Paksa',
        '3' => 'Dirujuk Ke',
        '4' => 'Lari',
        '5' => 'Pindah',
        '6' => 'Lain-lain',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
