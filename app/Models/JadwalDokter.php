<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $hari
 * @property string $namahari
 * @property string $kodepoli
 * @property string $kodesubspesialis
 * @property string $namapoli
 * @property string $namasubspesialis
 * @property string $kodedokter
 * @property string $namadokter
 * @property string $jampraktek
 * @property string $kapasitas
 * @property int|null $kuota_jkn
 * @property int|null $kuota_nonjkn
 * @property string $huruf
 * @property bool $libur
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class JadwalDokter extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function dokter()
    {
        return $this->hasOne(Dokter::class, 'kode', 'kodedokter');
    }
    public function unit()
    {
        return $this->hasOne(Unit::class, 'kode', 'kodepoli');
    }
    public function antrians()
    {
        return $this->hasMany(Antrian::class, 'jadwal_id', 'id');
    }

    /**
     * Total kapasitas efektif (kuota JKN + Non-JKN jika tersedia, atau fallback ke kapasitas).
     */
    public function getEffectiveKapasitas(): int
    {
        if ($this->kuota_jkn !== null && $this->kuota_nonjkn !== null) {
            return (int) $this->kuota_jkn + (int) $this->kuota_nonjkn;
        }

        return (int) $this->kapasitas;
    }

    /**
     * Kuota JKN efektif (fallback 80% dari kapasitas jika belum diatur).
     */
    public function getEffectiveKuotaJkn(): int
    {
        if ($this->kuota_jkn !== null) {
            return (int) $this->kuota_jkn;
        }

        return (int) round(((int) $this->kapasitas) * 80 / 100);
    }

    /**
     * Kuota Non-JKN efektif (fallback 20% dari kapasitas jika belum diatur).
     */
    public function getEffectiveKuotaNonJkn(): int
    {
        if ($this->kuota_nonjkn !== null) {
            return (int) $this->kuota_nonjkn;
        }

        return (int) round(((int) $this->kapasitas) * 20 / 100);
    }
}
