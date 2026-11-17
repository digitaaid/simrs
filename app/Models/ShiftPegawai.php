<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $user_id
 * @property string $shift_id
 * @property \Illuminate\Support\Carbon $tanggal
 * @property string|null $nama_shift
 * @property string|null $jam_masuk
 * @property string|null $jam_pulang
 * @property \Illuminate\Support\Carbon|null $absensi_masuk
 * @property string|null $telat
 * @property string|null $lat_masuk
 * @property string|null $long_masuk
 * @property string|null $jarak_masuk
 * @property string|null $foto_absensi_masuk
 * @property \Illuminate\Support\Carbon|null $absensi_pulang
 * @property string|null $pulang_cepat
 * @property string|null $lat_pulang
 * @property string|null $long_pulang
 * @property string|null $jarak_pulang
 * @property string|null $foto_absensi_pulang
 * @property string|null $status_absen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ShiftPegawai extends Model
{
    use HasFactory;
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
