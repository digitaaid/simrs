<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $kode
 * @property string $obat_id
 * @property string $nama
 * @property int $jumlah_kemasan
 * @property int $jumlah_satuan
 * @property int $harga_beli
 * @property int $pajak_ppn
 * @property int $diskon_beli
 * @property int $harga_pajak
 * @property int $total_harga
 * @property \Illuminate\Support\Carbon|null $tgl_input
 * @property \Illuminate\Support\Carbon|null $tgl_expire
 * @property string|null $keterangan
 * @property string $status
 * @property string $user
 * @property string $pic
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class StokObat extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

}
