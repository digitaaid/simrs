<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $user_id
 * @property string $shift_id
 * @property Carbon $tanggal
 * @property string|null $nama_shift
 * @property string|null $jam_masuk
 * @property string|null $jam_pulang
 * @property Carbon|null $absensi_masuk
 * @property string|null $telat
 * @property string|null $lat_masuk
 * @property string|null $long_masuk
 * @property string|null $jarak_masuk
 * @property string|null $foto_absensi_masuk
 * @property Carbon|null $absensi_pulang
 * @property string|null $pulang_cepat
 * @property string|null $lat_pulang
 * @property string|null $long_pulang
 * @property string|null $jarak_pulang
 * @property string|null $foto_absensi_pulang
 * @property string|null $status_absen
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ShiftPegawai extends Model
{
    use HasFactory, LogsSimrsActivity;

    protected $guarded = ['id'];

    public function shift_absensi()
    {
        return $this->belongsTo(ShiftAbsensi::class, 'shift_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
