<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrafikRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'jam_slot' => 'integer',
        'nadi' => 'integer',
        'suhu' => 'float',
        'pernafasan' => 'integer',
        'tekanan_darah_sistole' => 'integer',
        'tekanan_darah_diastole' => 'integer',
        'berat_badan' => 'float',
        'tinggi_badan' => 'float',
        'cairan_masuk_oral' => 'integer',
        'cairan_masuk_enteral' => 'integer',
        'cairan_masuk_lainnya' => 'integer',
        'cairan_keluar_kemih' => 'integer',
        'cairan_keluar_muntah' => 'integer',
        'cairan_keluar_lainnya' => 'integer',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function kunjunganAsal()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_asal_id');
    }

    public function kunjunganRanap()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_ranap_id');
    }
}
