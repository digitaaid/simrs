<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerintahLisanRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_jam' => 'datetime',
        'waktu_konfirmasi' => 'datetime',
        'tbak_tulis' => 'boolean',
        'tbak_baca' => 'boolean',
        'tbak_konfirmasi' => 'boolean',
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
