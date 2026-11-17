<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $kodekunjungan
 * @property string|null $kunjungan_id
 * @property string|null $kodebooking
 * @property string|null $antrian_id
 * @property string|null $nama
 * @property string|null $tarif_id
 * @property string|null $kode_icd9
 * @property string|null $kode_snomed
 * @property float $harga
 * @property int $jumlah
 * @property int $diskon
 * @property float $subtotal
 * @property string $klasifikasi
 * @property string $jaminan
 * @property string $status
 * @property string|null $id_procedure
 * @property string $pic
 * @property string $user
 * @property string|null $pelaksana
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $tgl_input
 * @property \Illuminate\Support\Carbon|null $waktu_mulai
 * @property \Illuminate\Support\Carbon|null $waktu_selesai
 * @property \Illuminate\Support\Carbon|null $tgl_transaksi
 * @property \Illuminate\Support\Carbon|null $tgl_verifikasi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Layanan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function pic()
    {
        return $this->hasOne(User::class,  'id', 'user');
    }
    public function jaminans()
    {
        return $this->hasOne(Jaminan::class, 'kode', 'jaminan');
    }
}
