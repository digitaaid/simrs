<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
 */
class RiwayatObat extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
