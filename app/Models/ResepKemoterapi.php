<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResepKemoterapi extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $table = 'resep_kemoterapis';

    protected $guarded = ['id'];

    protected $casts = [
        'waktu' => 'datetime',
        'stok_dipotong_at' => 'datetime',
    ];

    public const STATUS_LABELS = [
        '1' => 'Order / Draft',
        '2' => 'Disiapkan Farmasi',
        '3' => 'Selesai Diberikan',
        '99' => 'Dibatalkan',
    ];

    public const STATUS_BADGES = [
        '1' => 'warning',
        '2' => 'info',
        '3' => 'success',
        '99' => 'danger',
    ];

    public function details()
    {
        return $this->hasMany(ResepKemoterapiDetail::class, 'resep_kemoterapi_id');
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[(string) $this->status] ?? (string) $this->status;
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGES[(string) $this->status] ?? 'secondary';
    }

    public static function hitungBsa(?string $beratBadan, ?string $tinggiBadan): ?string
    {
        $bb = is_numeric(str_replace(',', '.', (string) $beratBadan))
            ? (float) str_replace(',', '.', (string) $beratBadan)
            : 0.0;
        $tb = is_numeric(str_replace(',', '.', (string) $tinggiBadan))
            ? (float) str_replace(',', '.', (string) $tinggiBadan)
            : 0.0;

        if ($bb <= 0 || $tb <= 0) {
            return null;
        }

        return number_format(sqrt(($tb * $bb) / 3600), 2, '.', '');
    }

    public static function generateKode(): string
    {
        $prefix = 'KEMO'.now()->format('ymd');
        $last = static::withTrashed()
            ->where('kode', 'like', $prefix.'%')
            ->orderByDesc('kode')
            ->value('kode');

        $seq = 1;
        if (is_string($last) && strlen($last) > strlen($prefix)) {
            $seq = ((int) substr($last, strlen($prefix))) + 1;
        }

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
