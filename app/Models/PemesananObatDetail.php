<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $pemesanan_obat_id
 * @property int $obat_id
 * @property string $nama
 * @property string $kekuatan
 * @property string $zat_aktif
 * @property string $satuan
 * @property string $kemasan
 * @property int $jumlah
 * @property float $harga
 * @property float $total
 * @property bool $status
 * @property string $pic
 * @property string $user
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class PemesananObatDetail extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = ['id'];

}
