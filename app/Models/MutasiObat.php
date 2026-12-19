<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MutasiObat extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    public const STATUS_REQUEST = 'REQUEST';

    public const STATUS_SELESAI = 'SELESAI';

    public const STATUS_DITOLAK = 'DITOLAK';

    public const STATUS_LABELS = [
        self::STATUS_REQUEST => 'Menunggu Approval',
        self::STATUS_SELESAI => 'Selesai Dimutasi',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    public const STATUS_BADGES = [
        self::STATUS_REQUEST => 'warning',
        self::STATUS_SELESAI => 'success',
        self::STATUS_DITOLAK => 'danger',
    ];

    protected $table = 'mutasi_obats';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_request' => 'datetime',
        'tanggal_approve' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(MutasiObatDetail::class, 'mutasi_obat_id');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? (string) $this->status;
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'secondary';
    }

    public static function generateKode(): string
    {
        $prefix = 'MUT'.now()->format('ymd');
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
