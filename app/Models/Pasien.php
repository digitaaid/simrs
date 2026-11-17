<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $norm
 * @property string $nama
 * @property string|null $nomorkartu
 * @property string|null $nik
 * @property string|null $idpatient
 * @property string|null $nohp
 * @property string|null $gender
 * @property string|null $tempat_lahir
 * @property \Illuminate\Support\Carbon|null $tgl_lahir
 * @property string|null $hakkelas
 * @property string|null $jenispeserta
 * @property string|null $fktp
 * @property string|null $desa_id
 * @property string|null $kecamatan_id
 * @property string|null $kabupaten_id
 * @property string|null $provinsi_id
 * @property string|null $alamat
 * @property string $status
 * @property string|null $keterangan
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Pasien extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function antrians()
    {
        return $this->hasMany(Antrian::class, 'norm', 'norm');
    }
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'norm', 'norm');
    }
}
