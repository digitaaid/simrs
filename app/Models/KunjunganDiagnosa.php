<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property string $jenis
 * @property string $kode_icd10
 * @property string $nama_icd10
 * @property string $verification_status
 * @property string|null $id_condition
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class KunjunganDiagnosa extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
