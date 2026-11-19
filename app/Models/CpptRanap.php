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
 * @property \Illuminate\Support\Carbon $tgl_input
 * @property string $profesi
 * @property string|null $subjective
 * @property string|null $objective
 * @property string|null $assessment
 * @property string|null $plan
 * @property string|null $instruksi
 * @property string|null $dokter_dpjp
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class CpptRanap extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    protected $casts = [
        'tgl_input' => 'datetime',
        'verifikasi_dpjp_tgl' => 'datetime',
        'status_verifikasi' => 'boolean',
    ];

    public const PROFESI_OPTIONS = [
        'Dokter',
        'Perawat',
        'Bidan',
        'Farmasi',
        'Gizi',
        'Fisioterapis',
        'Lainnya',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
