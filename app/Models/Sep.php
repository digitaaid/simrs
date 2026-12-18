<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $noSep
 * @property Carbon $tglSep
 * @property string $jnsPelayanan
 * @property string $kelasRawat
 * @property string $noRujukan
 * @property string $noSurat
 * @property string $nomorkartu
 * @property string $nama
 * @property string $norm
 * @property string $nohp
 * @property Carbon $tglLahir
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
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Sep extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
