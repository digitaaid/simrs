<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $kunjungan_id
 * @property string $kodekunjungan
 * @property \Illuminate\Support\Carbon|null $tgl_pemeriksaan
 * @property string|null $anamnesa
 * @property string|null $pemeriksaan_fisik
 * @property string|null $diagnosa
 * @property string|null $kode_icd_x
 * @property string|null $kode_icd_9_cm
 * @property string|null $therapie_masuk
 * @property \Illuminate\Support\Carbon|null $tgl_masuk
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $tanggal_ttd
 * @property string|null $dokter
 * @property string|null $pic
 * @property int|null $user
 * @property string|null $id_composition
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ResumeMedisIgd extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_pemeriksaan' => 'date',
        'tgl_masuk' => 'date',
        'tanggal_ttd' => 'date',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
