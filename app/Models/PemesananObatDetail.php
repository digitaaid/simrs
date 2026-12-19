<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class PemesananObatDetail extends Model
{
    use HasFactory;
    use LogsSimrsActivity;
    use SoftDeletes;

    protected $guarded = ['id'];
}
