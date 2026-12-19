<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property int $obat_id
 * @property string $nama_obat
 * @property string|null $satuan
 * @property string $depo
 * @property Carbon|string $tgl_opname
 * @property string|null $no_batch
 * @property Carbon|string|null $tgl_expire
 * @property int $stok_sistem
 * @property int $stok_fisik
 * @property int $selisih
 * @property float $harga_satuan
 * @property float $nilai_selisih
 * @property string|null $alasan
 * @property string|null $keterangan
 * @property int|null $stok_obat_id
 * @property string $status
 * @property string|null $user
 * @property string|null $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class StokOpnameObat extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'id');
    }

    public function stokObat()
    {
        return $this->belongsTo(StokObat::class, 'stok_obat_id', 'id');
    }
}
