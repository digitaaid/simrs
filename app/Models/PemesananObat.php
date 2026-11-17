<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kode
 * @property string $nomor
 * @property \Illuminate\Support\Carbon $tgl_pemesanan
 * @property \Illuminate\Support\Carbon|null $tgl_kedatangan
 * @property string|null $jenis_obat
 * @property string|null $keterangan
 * @property string $penanggungjawab
 * @property string $jabatan
 * @property string $sipa
 * @property int $supplier_id
 * @property string $nama_supplier
 * @property string $alamat_supplier
 * @property string $nohp_supplier
 * @property string $nama_sarana
 * @property string $alamat_sarana
 * @property string $no_izin_sarana
 * @property string $apoteker
 * @property string $status
 * @property string $pic
 * @property string $user
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class PemesananObat extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = ['id'];

    public function pemesananobatdetails()
    {
        return $this->hasMany(PemesananObatDetail::class);
    }
}
