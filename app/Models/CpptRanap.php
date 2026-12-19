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
 * @property Carbon $tgl_input
 * @property string $profesi
 * @property string|null $subjective
 * @property string|null $objective
 * @property string|null $assessment
 * @property string|null $plan
 * @property string|null $instruksi
 * @property string|null $dokter_dpjp
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class CpptRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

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
