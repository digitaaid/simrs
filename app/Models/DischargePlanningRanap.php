<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DischargePlanningRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_ttd' => 'date',
        'bantuan_diperlukan' => 'array',
    ];

    public const BANTUAN_OPTIONS = [
        'Menyiapkan Makanan',
        'Makan',
        'Diet',
        'Menyiapkan Obat',
        'Minum Obat',
        'Mandi',
        'Berpakaian',
        'Transportasi',
        'Edukasi Kesehatan',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
