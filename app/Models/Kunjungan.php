<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;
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
    public function dischargeplanningigd()
    {
        return $this->hasOne(DischargePlanningIgd::class);
    }
    public function resumemedisigd()
    {
        return $this->hasOne(ResumeMedisIgd::class);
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
