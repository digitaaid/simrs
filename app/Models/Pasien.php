<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $norm
 * @property string $nama
 * @property string|null $nomorkartu
 * @property string|null $nik
 * @property string $jenis_identitas
 * @property string|null $no_paspor
 * @property string|null $nik_ibu
 * @property string|null $idpatient
 * @property string|null $nohp
 * @property string|null $no_telp_rumah
 * @property string|null $email
 * @property string|null $gender
 * @property string $bahasa
 * @property string|null $status_pernikahan
 * @property string|null $tempat_lahir
 * @property Carbon|null $tgl_lahir
 * @property string|null $jam_lahir
 * @property int $multiple_birth
 * @property string|null $hakkelas
 * @property string|null $jenispeserta
 * @property string|null $fktp
 * @property string|null $desa_id
 * @property string|null $kecamatan_id
 * @property string|null $kabupaten_id
 * @property string|null $provinsi_id
 * @property string|null $alamat
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $kode_pos
 * @property string $negara
 * @property string|null $nama_ibu_kandung
 * @property string|null $nama_kontak
 * @property string|null $no_hp_kontak
 * @property string|null $hubungan_kontak
 * @property string $status
 * @property bool $is_meninggal
 * @property Carbon|null $tgl_meninggal
 * @property string|null $keterangan
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Pasien extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tgl_meninggal' => 'datetime',
        'is_meninggal' => 'boolean',
        'multiple_birth' => 'integer',
    ];

    public function antrians()
    {
        return $this->hasMany(Antrian::class, 'norm', 'norm');
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'norm', 'norm');
    }
}
