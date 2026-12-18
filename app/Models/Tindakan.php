<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string $klasifikasi
 * @property string|null $kode_icd9
 * @property string|null $nama_icd9
 * @property string|null $kode_snomed
 * @property string $jenispasien
 * @property string $jasa_pelayanan
 * @property string $jasa_dokter
 * @property string $jasa_rs
 * @property string $harga
 * @property string $user
 * @property string $pic
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Tindakan extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];
}
