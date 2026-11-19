<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kodebooking
 * @property string|null $kunjungan_id
 * @property string|null $kodekunjungan
 * @property string $jenispasien
 * @property string $nomorkartu
 * @property string $nik
 * @property string $norm
 * @property string $nohp
 * @property string $kodepoli
 * @property string|null $namapoli
 * @property string $pasienbaru
 * @property \Illuminate\Support\Carbon $tanggalperiksa
 * @property string $kodedokter
 * @property string|null $namadokter
 * @property string|null $jampraktek
 * @property string $jeniskunjungan
 * @property string|null $nomorreferensi
 * @property string $nomorantrean
 * @property string $angkaantrean
 * @property string|null $keterangan
 * @property string|null $jenisresep
 * @property string|null $catatan
 * @property string $nama
 * @property string|null $sep_id
 * @property string|null $sep
 * @property string|null $nomorrujukan
 * @property string|null $nomorsuratkontrol
 * @property string|null $perujuk
 * @property string|null $estimasidilayani
 * @property string $jadwal_id
 * @property string $method
 * @property int $taskid
 * @property bool $status
 * @property string $bridgingantrian
 * @property bool $sync_antrian
 * @property bool $sync_inacbg
 * @property bool $panggil
 * @property \Illuminate\Support\Carbon|null $taskid1
 * @property \Illuminate\Support\Carbon|null $taskid2
 * @property \Illuminate\Support\Carbon|null $taskid3
 * @property \Illuminate\Support\Carbon|null $taskid4
 * @property \Illuminate\Support\Carbon|null $taskid5
 * @property \Illuminate\Support\Carbon|null $taskid6
 * @property \Illuminate\Support\Carbon|null $taskid7
 * @property string|null $user1
 * @property string|null $user2
 * @property string|null $user3
 * @property string|null $user4
 * @property string|null $user5
 * @property string|null $user6
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Antrian extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kodebooking', 'kode');
    }
    public function dokters()
    {
        return $this->hasOne(Dokter::class, 'kode', 'kodedokter');
    }
    public function units()
    {
        return $this->hasOne(Unit::class,  'kode', 'kodepoli');
    }
    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }
    public function resepobat()
    {
        return $this->hasOne(ResepObat::class);
    }
    public function resepobatdetails()
    {
        return $this->hasMany(ResepObatDetail::class);
    }
    public function resepfarmasi()
    {
        return $this->hasOne(ResepFarmasi::class);
    }
    public function resepfarmasidetails()
    {
        return $this->hasMany(ResepFarmasiDetail::class);
    }
    public function asesmenrajal()
    {
        return $this->hasOne(AsesmenRajal::class);
    }
    public function spri()
    {
        return $this->hasOne(SuratPerintahRawatInap::class, 'antrian_id');
    }
    public function pic1()
    {
        return $this->hasOne(User::class,  'id', 'user1');
    }
    public function pic2()
    {
        return $this->hasOne(User::class,  'id', 'user2');
    }
    public function pic3()
    {
        return $this->hasOne(User::class,  'id', 'user3');
    }
    public function pic4()
    {
        return $this->hasOne(User::class,  'id', 'user4');
    }
}
