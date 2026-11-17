<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
 * @property string|null $rute_kode
 * @property string|null $dosis_nilai
 * @property string|null $dosis_unit
 * @property string|null $keterangan
 * @property string|null $obat_id
 * @property string|null $kode_kfa
 * @property float|null $harga
 * @property float $diskon
 * @property float|null $subtotal
 * @property string|null $klasifikasi
 * @property string|null $id_medication
 * @property string|null $id_medication_request
 * @property string|null $id_medication_dispense
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ResepFarmasiDetail extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }
    public function resep()
    {
        return $this->belongsTo(ResepFarmasi::class);
    }
}
