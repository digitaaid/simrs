<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $kodekunjungan
 * @property string $antrian_id
 * @property string $kodebooking
 * @property string $counter
 * @property string $norm
 * @property string $nama
 * @property string $tgl_lahir
 * @property string $gender
 * @property string|null $berat_badan
 * @property string|null $tinggi_badan
 * @property string|null $bsa
 * @property string $kode
 * @property \Illuminate\Support\Carbon $waktu
 * @property string|null $dokter
 * @property string|null $namadokter
 * @property string|null $unit
 * @property string|null $namaunit
 * @property string|null $user
 * @property string|null $pic
 * @property string $status
 * @property array|null $pengkajian_resep
 * @property string|null $id_questionnaire_response
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ResepFarmasi extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    protected $casts = [
        'pengkajian_resep' => 'array',
    ];
    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'kodebooking', 'kodebooking');
    }
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id', 'id');
    }
    public function resepfarmasidetails()
    {
        return $this->hasMany(ResepFarmasiDetail::class, 'resep_id', 'id');
    }
}
