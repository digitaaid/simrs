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
 * @property string $kodekunjungan
 * @property string $antrian_id
 * @property string $kodebooking
 * @property string $counter
 * @property string $norm
 * @property string $nama
 * @property string $tgl_lahir
 * @property string $gender
 * @property string|null $berat_badan
 * @property string|null $tinggi_badan
 * @property string|null $bsa
 * @property string $kode
 * @property Carbon $waktu
 * @property string|null $dokter
 * @property string|null $namadokter
 * @property string|null $unit
 * @property string|null $namaunit
 * @property string|null $user
 * @property string|null $pic
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class ResepObat extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'kodebooking', 'kodebooking');
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id', 'id');
    }

    public function resepobatdetails()
    {
        return $this->hasMany(ResepObatDetail::class, 'resep_id', 'id');
    }

    public function telaahResep()
    {
        return $this->hasOne(TelaahResep::class, 'resep_obat_id', 'id');
    }

    public function resepfarmasi()
    {
        return $this->hasOne(ResepFarmasi::class, 'kode', 'kode');
    }

    public function resepfarmasidetails()
    {
        return $this->hasMany(ResepFarmasiDetail::class, 'koderesep', 'kode');
    }

    public function parentResep()
    {
        return $this->belongsTo(self::class, 'parent_resep_id', 'id');
    }

    public function iterasiReseps()
    {
        return $this->hasMany(self::class, 'parent_resep_id', 'id')->orderBy('iterasi_ke');
    }

    public function getSisaIterasiAttribute(): int
    {
        return max(0, ((int) ($this->iterasi ?? 0)) - ((int) ($this->iterasi_terpakai ?? 0)));
    }
}
