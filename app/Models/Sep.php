<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $noSep
 * @property \Illuminate\Support\Carbon $tglSep
 * @property string $jnsPelayanan
 * @property string $kelasRawat
 * @property string $noRujukan
 * @property string $noSurat
 * @property string $nomorkartu
 * @property string $nama
 * @property string $norm
 * @property string $nohp
 * @property \Illuminate\Support\Carbon $tglLahir
 * @property string $kelamin
 * @property string $jnsPeserta
 * @property string $hakKelas
 * @property string $kodepoli
 * @property string $namapoli
 * @property string $kodedokter
 * @property string $namadokter
 * @property string $diagnosa
 * @property string $tujuanKunj
 * @property string $assestmenPel
 * @property string $flagProcedure
 * @property string $kdPenunjang
 * @property string $eSEP
 * @property string $catatan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Sep extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
}
