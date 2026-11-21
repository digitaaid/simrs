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
}
