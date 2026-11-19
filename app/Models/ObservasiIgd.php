<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property \Illuminate\Support\Carbon|null $waktu_observasi
 * @property string|null $tensi
 * @property string|null $nadi
 * @property string|null $suhu
 * @property string|null $pernafasan
 * @property string|null $keadaan_umum
 * @property string|null $gcs
 * @property string|null $tindakan
 * @property string|null $lateralisasi
 * @property string|null $keterangan
 * @property string|null $ttd_nama
 * @property string|null $pic
 * @property int|null $user
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ObservasiIgd extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'waktu_observasi' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
