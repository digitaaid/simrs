<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $antrian_id
 * @property string $resep_id
 * @property string $koderesep
 * @property string $jaminan
 * @property string|null $nama
 * @property int $jumlah
 * @property string|null $frekuensi
 * @property string|null $waktu
 * @property string|null $keterangan
 * @property string|null $obat_id
 * @property float|null $harga
 * @property float $diskon
 * @property float|null $subtotal
 * @property string|null $klasifikasi
 * @property string|null $pic
 * @property string|null $user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class ResepObatDetail extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'is_racikan' => 'boolean',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id', 'id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'id');
    }

    public function resep()
    {
        return $this->belongsTo(ResepObat::class, 'resep_id', 'id');
    }
}
