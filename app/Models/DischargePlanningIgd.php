<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DischargePlanningIgd extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_keluar' => 'date',
        'kontrol_tanggal' => 'date',
        'tanggal_ttd' => 'date',
        'obat_pulang' => 'array',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function keadaanPulangOptions(): array
    {
        return [
            'Sembuh',
            'Meneruskan berobat jalan',
            'Rujuk',
            'Pulang paksa',
            'Lari',
            'Meninggal',
        ];
    }
}
