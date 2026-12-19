<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $kunjungan_id
 * @property int|null $antrian_id
 * @property string $status
 * @property string|null $alasan_tidak_kontrol
 * @property string|null $noSuratKontrol
 * @property string|null $noSepAsalKontrol
 * @property Carbon|null $tglRencanaKontrol
 * @property Carbon|null $tglTerbitKontrol
 * @property string|null $nomorkartu
 * @property string|null $norm
 * @property string|null $nama
 * @property string|null $nohp
 * @property string|null $kelamin
 * @property string|null $tglLahir
 * @property string|null $poliKontrol
 * @property string|null $namaPoliTujuan
 * @property string|null $kodeDokter
 * @property string|null $namaDokter
 * @property string|null $catatan
 * @property string|null $user
 * @property int|null $user_id
 * @property string|null $kodebooking
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class SuratKontrol extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    public const STATUS_DIBUAT = 'dibuat';

    public const STATUS_TIDAK_KONTROL = 'tidak_kontrol';

    public const ALASAN_TIDAK_KONTROL_OPTIONS = [
        'Sembuh / Selesai Pengobatan',
        'Rujuk Balik (PRB)',
        'Dirujuk ke RS Lain',
        'Dirawat Inap',
        'Atas Permintaan Pasien / Keluarga',
        'Lainnya',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'tglRencanaKontrol' => 'date',
        'tglTerbitKontrol' => 'date',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'antrian_id');
    }

    public function userPetugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isDibuat(): bool
    {
        return $this->status === self::STATUS_DIBUAT;
    }

    public function isTidakKontrol(): bool
    {
        return $this->status === self::STATUS_TIDAK_KONTROL;
    }
}
