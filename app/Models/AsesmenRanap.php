<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsesmenRanap extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_ttd' => 'date',
        'pemeriksaan_organ' => 'array',
        'discharge_perawatan_lanjutan' => 'array',
    ];

    public const ORGAN_KIRI = [
        'kepala' => 'KEPALA',
        'mata' => 'MATA',
        'telinga' => 'TELINGA',
        'hidung' => 'HIDUNG',
        'rongga_mulut_gigi' => 'RONGGA MULUT, GIGI',
        'tenggorokan' => 'TENGGOROKAN',
        'leher' => 'LEHER',
        'dada' => 'DADA',
    ];

    public const ORGAN_KANAN = [
        'payudara' => 'PAYUDARA',
        'jantung' => 'JANTUNG',
        'paru' => 'PARU',
        'abdomen' => 'ABDOMEN',
        'anogenital' => 'ANOGENITAL',
        'kulit' => 'KULIT',
        'ekstrimitas' => 'EKSTRIMITAS',
        'motorik' => 'MOTORIK',
    ];

    public const DISCHARGE_OPTIONS = [
        'Perawatan Diri (mandi, BAK/BAB)',
        'Pantauan Pemberian Obat',
        'Pemberian Obat',
        'Perawatan Luka',
        'Bantuan Aktifitas (Makan, Berjalan)',
        'Diet',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
