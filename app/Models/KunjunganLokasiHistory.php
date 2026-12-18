<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property int|null $unit_id
 * @property string|null $id_location
 * @property string $nama_lokasi
 * @property string $status_encounter
 * @property Carbon $waktu_mulai
 * @property Carbon|null $waktu_selesai
 * @property int|null $user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class KunjunganLokasiHistory extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
