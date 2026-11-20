<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $kemasan
 * @property int $konversi_satuan
 * @property string|null $satuan
 * @property string|null $stok_minimum
 * @property string|null $stok_buffer
 * @property string|null $zat_aktif
 * @property string|null $kode_kfa_zat_aktif
 * @property string|null $kekuatan
 * @property string|null $dosis_numerator_nilai
 * @property string|null $dosis_numerator_satuan
 * @property string|null $dosis_denominator_nilai
 * @property string|null $dosis_denominator_satuan
 * @property string $jenisobat
 * @property string|null $tipeobat
 * @property float $harga_beli
 * @property float $diskon_beli
 * @property float $harga_jual
 * @property float $harga_klinik
 * @property float $harga_bpjs
 * @property string|null $merk
 * @property string|null $distributor
 * @property string|null $bpom
 * @property string|null $barcode
 * @property string|null $kode_kfa
 * @property string|null $nama_kfa
 * @property string|null $bentuk_sediaan_kode
 * @property string|null $bentuk_sediaan_nama
 * @property string|null $rute_kode
 * @property string|null $rute_nama
 * @property string $user
 * @property string $pic
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Obat extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function reseps()
    {
        return $this->hasMany(ResepFarmasiDetail::class, 'obat_id', 'id');
    }
    public function stoks()
    {
        return $this->hasMany(StokObat::class, 'obat_id', 'id');
    }
    public function getRealStokAttribute()
    {
        if (array_key_exists('stoks_sum_jumlah_satuan', $this->attributes)) {
            $obatmasuk = (int) ($this->attributes['stoks_sum_jumlah_satuan'] ?? 0);
        } elseif ($this->relationLoaded('stoks')) {
            $obatmasuk = (int) $this->stoks->sum('jumlah_satuan');
        } else {
            $obatmasuk = (int) $this->stoks()->sum('jumlah_satuan');
        }

        if (array_key_exists('reseps_sum_jumlah', $this->attributes)) {
            $resepkeluar = (int) ($this->attributes['reseps_sum_jumlah'] ?? 0);
        } elseif ($this->relationLoaded('reseps')) {
            $resepkeluar = (int) $this->reseps->sum('jumlah');
        } else {
            $resepkeluar = (int) $this->reseps()->sum('jumlah');
        }

        return $obatmasuk - $resepkeluar;
    }
}
