<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property string $jenis
 * @property string|null $no_permintaan
 * @property string|null $kode_loinc
 * @property string $nama_pemeriksaan
 * @property string $prioritas
 * @property string|null $dokter_pengirim
 * @property string|null $diagnosa_klinis
 * @property string|null $catatan
 * @property string|null $status_puasa
 * @property string|null $alergi_kontras
 * @property string|null $status_kehamilan
 * @property string|null $modalitas
 * @property string|null $ae_title
 * @property array|null $spesimen_data
 * @property array|null $hasil_data
 * @property string|null $nilai_hasil
 * @property string|null $nilai_rujukan
 * @property string|null $interpretasi
 * @property bool $is_kritis
 * @property Carbon|null $waktu_permintaan
 * @property Carbon|null $waktu_hasil
 * @property string|null $id_servicerequest
 * @property string|null $id_specimen
 * @property string|null $id_observation
 * @property string|null $id_imaging_study
 * @property int|null $user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class PenunjangOrder extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'spesimen_data' => 'array',
        'hasil_data' => 'array',
        'is_kritis' => 'boolean',
        'waktu_permintaan' => 'datetime',
        'waktu_hasil' => 'datetime',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
