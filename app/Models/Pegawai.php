<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $user_id
 * @property string|null $nik
 * @property string $nohp
 * @property \Illuminate\Support\Carbon|null $awal_kerja
 * @property string|null $avatar
 * @property string|null $avatar_original
 * @property string|null $alamat
 * @property string|null $provinsi
 * @property string|null $kabupaten
 * @property string|null $kecamatan
 * @property string|null $desa
 * @property string|null $departemen
 * @property string|null $pendidikan
 * @property string|null $sekolah
 * @property string|null $jurusan
 * @property string|null $ijazah
 * @property string|null $sip
 * @property string|null $str
 * @property string|null $sip_expire
 * @property string $status
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Pegawai extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
