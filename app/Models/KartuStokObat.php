<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $obat_id
 * @property int|null $stok_obat_id
 * @property string $depo
 * @property Carbon|string $tgl_transaksi
 * @property string $jenis_mutasi
 * @property string|null $referensi_tipe
 * @property int|null $referensi_id
 * @property string|null $referensi_kode
 * @property string|null $no_batch
 * @property Carbon|string|null $tgl_expire
 * @property int $stok_awal
 * @property int $masuk
 * @property int $keluar
 * @property int $stok_akhir
 * @property string|null $keterangan
 * @property string|null $user
 * @property string|null $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class KartuStokObat extends Model
{
    use HasFactory;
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
