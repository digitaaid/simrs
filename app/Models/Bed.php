<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Bed extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    // Tambahkan properti appends
    protected $appends = ['terisi'];
    // Accessor untuk mengecek apakah bed memiliki kunjungan aktif
    public function getTerisiAttribute()
    {
        return Kunjungan::where('bed_id', $this->id)
            ->where('status', 1)
            ->exists();
    }
}
