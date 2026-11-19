<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kode
 * @property int $counter
 * @property \Illuminate\Support\Carbon $tgl_masuk
 * @property \Illuminate\Support\Carbon|null $tgl_pulang
 * @property string $jaminan
 * @property string $nomorkartu
 * @property string $norm
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tgl_lahir
 * @property string $gender
 * @property string $kelas
 * @property string $penjamin
 * @property string $unit
 * @property string $dokter
 * @property string|null $kode_transfer
 * @property string|null $kamar_id
 * @property string|null $bed_id
 * @property string|null $status_pulang
 * @property \Illuminate\Support\Carbon|null $tgl_meninggal
 * @property string|null $noSuratMeninggal
 * @property string|null $noLPManual
 * @property string $jeniskunjungan
 * @property string|null $nomorreferensi
 * @property string|null $sep
 * @property string|null $diagnosa_awal
 * @property string|null $diagnosa1
 * @property string|null $diagnosa2
 * @property string $cara_masuk
 * @property string|null $alasan_pulang
 * @property string|null $keterangan
 * @property string|null $catatan
 * @property string $status
 * @property string|null $idencounter
 * @property string|null $idconditition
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
class Kunjungan extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function antrian()
    {
        return $this->belongsTo(Antrian::class,  'kode', 'kodebooking');
    }
    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }
    public function dokters()
    {
        return $this->hasOne(Dokter::class, 'kode', 'dokter');
    }
    public function units()
    {
        return $this->hasOne(Unit::class,  'kode', 'unit');
    }
    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }
    public function cppt_ranap()
    {
        return $this->hasMany(CpptRanap::class);
    }
    public function resume_ranap()
    {
        return $this->hasOne(ResumeRanap::class);
    }
    public function beds()
    {
        return $this->hasOne(Bed::class,  'id', 'bed_id');
    }
    public function jaminans()
    {
        return $this->hasOne(Jaminan::class,  'kode', 'jaminan');
    }
    public function asesmenrajal()
    {
        return $this->hasOne(AsesmenRajal::class);
    }
    public function asesmenigd()
    {
        return $this->hasOne(AsesmenIgd::class);
    }
    public function triaseigd()
    {
        return $this->hasOne(TriaseIgd::class);
    }
    public function asesmenkeperawatanigd()
    {
        return $this->hasOne(AsesmenKeperawatanIgd::class);
    }
    public function observasiigd()
    {
        return $this->hasOne(ObservasiIgd::class)->latestOfMany();
    }
    public function observasiigds()
    {
        return $this->hasMany(ObservasiIgd::class)->orderBy('waktu_observasi');
    }
    public function dischargeplanningigd()
    {
        return $this->hasOne(DischargePlanningIgd::class);
    }
    public function resumemedisigd()
    {
        return $this->hasOne(ResumeMedisIgd::class);
    }
    public function diagnosas()
    {
        return $this->hasMany(KunjunganDiagnosa::class);
    }
    public function lokasiHistories()
    {
        return $this->hasMany(KunjunganLokasiHistory::class)->orderBy('waktu_mulai');
    }
    public function penunjangOrders()
    {
        return $this->hasMany(PenunjangOrder::class);
    }
    public function satusehatLogs()
    {
        return $this->hasMany(SatusehatLog::class);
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
    public function riwayatobat()
    {
        return $this->hasOne(RiwayatObat::class);
    }
    public function riwayatobatdetails()
    {
        return $this->hasMany(RiwayatObatDetail::class);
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
