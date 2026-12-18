<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property string $nomor
 * @property Carbon $tgl_pemesanan
 * @property Carbon|null $tgl_kedatangan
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class PemesananObat extends Model
{
    use HasFactory;
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $guarded = ['id'];

    public function pemesananobatdetails()
    {
        return $this->hasMany(PemesananObatDetail::class);
    }
}
