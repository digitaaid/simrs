<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesmenIgd extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tgl_keluar' => 'datetime',
        'jam_asesmen' => 'datetime',
        'jenis_kasus' => 'array',
        'gangguan_perilaku' => 'array',
        'pemeriksaan_fisik_gambar' => 'array',
        'tindak_lanjut' => 'array',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public static function jenisKasusOptions(): array
    {
        return [
            'Bedah' => 'Bedah',
            'Trauma' => 'Trauma',
            'Interna' => 'Interna',
            'Anak' => 'Anak',
            'Mata' => 'Mata',
            'Jantung' => 'Jantung',
            'Lainnya' => 'Lainnya',
        ];
    }

    public static function gangguanPerilakuOptions(): array
    {
        return [
            'Tidak terganggu' => 'Tidak terganggu',
            'Tidak Membahayakan' => 'Tidak Membahayakan',
            'Ada gangguan jiwa' => 'Ada gangguan jiwa',
            'Membahayakan diri sendiri / orang lain' => 'Membahayakan diri sendiri / orang lain',
        ];
    }

    public static function kodeGambarOptions(): array
    {
        return [
            'A' => ['label' => 'Abrasi', 'color' => '#e83e8c'],
            'B' => ['label' => 'Combustio', 'color' => '#fd7e14'],
            'VA' => ['label' => 'Vulnus Appertum', 'color' => '#dc3545'],
            'O' => ['label' => 'Deformitus', 'color' => '#6f42c1'],
            'VL' => ['label' => 'Vulnus Laceratum', 'color' => '#c82333'],
            'U' => ['label' => 'Ulkus', 'color' => '#795548'],
            'H' => ['label' => 'Hematoma', 'color' => '#007bff'],
            'K' => ['label' => 'Lain-Lain (Beri Keterangan)', 'color' => '#20c997'],
            'N' => ['label' => 'Nyeri', 'color' => '#ffc107'],
        ];
    }
}
