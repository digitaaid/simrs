<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nomorbed
 * @property string $koderuang
 * @property string $namaruang
 * @property string $kamar_id
 * @property string $unit_id
 * @property string $bedpria
 * @property string $bedwanita
 * @property string $status
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Bed extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    public function kunjunganAktif()
    {
        return $this->hasOne(Kunjungan::class, 'bed_id', 'id')->where('status', 1);
    }

    // Accessor untuk mengecek apakah bed memiliki kunjungan aktif
    public function getTerisiAttribute()
    {
        if (array_key_exists('kunjungan_aktif_exists', $this->attributes)) {
            return (bool) $this->attributes['kunjungan_aktif_exists'];
        }
        if ($this->relationLoaded('kunjunganAktif')) {
            return $this->kunjunganAktif !== null;
        }

        return $this->kunjunganAktif()->exists();
    }
}
