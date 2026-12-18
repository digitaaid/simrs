<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResumeKeperawatanRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_keluar' => 'date',
        'tgl_penyerahan' => 'date',
        'diet_nutrisi' => 'array',
        'bab' => 'array',
        'bak' => 'array',
        'luka_operasi' => 'array',
        'transfer_mobilisasi' => 'array',
        'alat_bantu' => 'array',
        'vulva' => 'array',
        'edukasi' => 'array',
        'diagnosa_keperawatan' => 'array',
        'anjuran_perawatan' => 'array',
        'barang_diserahkan' => 'array',
        'rencana_kontrol' => 'array',
    ];

    public const EDUKASI_OPTIONS = [
        'Penyakit dan Pengobatannya',
        'Perawatan dirumah',
        'Perawatan Ibu dan bayi',
        'Mengatasi Nyeri',
        'Perawatan Luka',
        'Nasehat Keluarga Berencana',
        'Persiapan Lingkungan dan fasilitas Untuk Perawatan dirumah',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
