<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratPerintahRawatInap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public const ASAL_POLIKLINIK = 'POLIKLINIK';

    public const ASAL_IGD = 'IGD';

    public function kunjunganAsal()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_asal_id');
    }

    public function kunjunganRanap()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_ranap_id');
    }

    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'antrian_id');
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'norm', 'norm');
    }

    public function getKodeRmAttribute(): string
    {
        return $this->asal_masuk === self::ASAL_IGD ? 'RM10-IGD' : 'RM 3-RJ';
    }

    public function getJudulSuratAttribute(): string
    {
        return $this->asal_masuk === self::ASAL_IGD
            ? 'SURAT PERMINTAAN RAWAT INAP'
            : 'SURAT PENGANTAR RAWAT INAP';
    }
}
