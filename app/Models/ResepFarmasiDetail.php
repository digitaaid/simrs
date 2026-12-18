<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kunjungan_id
 * @property string $antrian_id
 * @property string $resep_id
 * @property string $koderesep
 * @property string $jaminan
 * @property string|null $nama
 * @property int $jumlah
 * @property string|null $frekuensi
 * @property string|null $waktu
 * @property string|null $rute_kode
 * @property string|null $dosis_nilai
 * @property string|null $dosis_unit
 * @property string|null $keterangan
 * @property string|null $obat_id
 * @property string|null $kode_kfa
 * @property float|null $harga
 * @property float $diskon
 * @property float|null $subtotal
 * @property string|null $klasifikasi
 * @property string|null $id_medication
 * @property string|null $id_medication_request
 * @property string|null $id_medication_dispense
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class ResepFarmasiDetail extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    public const STATUS_DIBERIKAN = 'diberikan';

    public const STATUS_SEBAGIAN = 'sebagian';

    public const STATUS_TEBUS_LUAR = 'tebus_luar';

    public const STATUS_SUBSTITUSI = 'substitusi';

    protected $guarded = ['id'];

    protected $casts = [
        'is_racikan' => 'boolean',
        'jumlah' => 'integer',
        'jumlah_diminta' => 'integer',
    ];

    /**
     * @return array<string, string>
     */
    public static function statusSerahOptions(): array
    {
        return [
            self::STATUS_DIBERIKAN => 'Diberikan (det)',
            self::STATUS_SEBAGIAN => 'Sebagian (det X)',
            self::STATUS_TEBUS_LUAR => 'Tebus Luar (ne det)',
            self::STATUS_SUBSTITUSI => 'Substitusi (det)',
        ];
    }

    public function isTebusLuar(): bool
    {
        return ($this->status_serah ?? self::STATUS_DIBERIKAN) === self::STATUS_TEBUS_LUAR
            || (int) $this->jumlah <= 0;
    }

    public function isPerluCopyResep(): bool
    {
        return in_array($this->status_serah ?? self::STATUS_DIBERIKAN, [
            self::STATUS_TEBUS_LUAR,
            self::STATUS_SEBAGIAN,
        ], true);
    }

    public function sisaBelumDiberikan(): int
    {
        $diminta = (int) ($this->jumlah_diminta ?: $this->jumlah);
        $diberikan = max(0, (int) $this->jumlah);

        return max(0, $diminta - $diberikan);
    }

    public function copyResepSigna(): string
    {
        $status = $this->status_serah ?? self::STATUS_DIBERIKAN;

        return match ($status) {
            self::STATUS_TEBUS_LUAR => 'ne det',
            self::STATUS_SEBAGIAN => 'det '.(int) $this->jumlah,
            self::STATUS_SUBSTITUSI => 'det (substitusi)',
            default => (int) $this->jumlah <= 0 ? 'ne det' : 'det',
        };
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }

    public function resep()
    {
        return $this->belongsTo(ResepFarmasi::class, 'resep_id', 'id');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'id');
    }

    public function stokObat()
    {
        return $this->belongsTo(StokObat::class, 'stok_obat_id', 'id');
    }
}
