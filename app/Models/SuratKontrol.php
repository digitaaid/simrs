<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $noSuratKontrol
 * @property string $noSepAsalKontrol
 * @property \Illuminate\Support\Carbon $tglRencanaKontrol
 * @property \Illuminate\Support\Carbon $tglTerbitKontrol
 * @property string $nomorkartu
 * @property string|null $norm
 * @property string|null $nama
 * @property string|null $nohp
 * @property string|null $kelamin
 * @property string|null $tglLahir
 * @property string $poliKontrol
 * @property string|null $namaPoliTujuan
 * @property string $kodeDokter
 * @property string|null $namaDokter
 * @property string|null $catatan
 * @property string $user
 * @property string|null $kodebooking
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class SuratKontrol extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
}
