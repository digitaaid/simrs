<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class KasirShift extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $table = 'kasir_shifts';

    protected $fillable = [
        'kode_shift',
        'user_id',
        'nama_kasir',
        'status',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'catatan_buka',
        'catatan_tutup',
        'closed_by',
    ];

    protected $casts = [
        'waktu_buka' => 'datetime',
        'waktu_tutup' => 'datetime',
        'modal_awal' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function laporan(): HasOne
    {
        return $this->hasOne(KasirLaporan::class, 'kasir_shift_id');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'kasir_shift_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(KeuanganPembayaran::class, 'kasir_shift_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'OPEN';
    }

    public static function generateKodeShift(): string
    {
        $prefix = 'SHF-'.now()->format('Ymd').'-';
        $count = static::withTrashed()->where('kode_shift', 'like', $prefix.'%')->count() + 1;

        do {
            $kode = $prefix.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $exists = static::withTrashed()->where('kode_shift', $kode)->exists();
            $count++;
        } while ($exists);

        return $kode;
    }
}
