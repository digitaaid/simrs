<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property string $obat_id
 * @property string $nama
 * @property int $jumlah_kemasan
 * @property int $jumlah_satuan
 * @property int $harga_beli
 * @property int $pajak_ppn
 * @property int $diskon_beli
 * @property int $harga_pajak
 * @property int $total_harga
 * @property Carbon|null $tgl_input
 * @property Carbon|null $tgl_expire
 * @property string|null $keterangan
 * @property string $status
 * @property string $user
 * @property string $pic
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class StokObat extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    public const DEPO_FARMASI = 'FARMASI';

    public const DEPO_IGD = 'IGD';

    public const DEPO_RANAP = 'RANAP';

    public const DEPO_GUDANG = 'GUDANG FARMASI';

    public const DEPOS = [
        self::DEPO_FARMASI => 'Depo Farmasi Utama',
        self::DEPO_IGD => 'Depo Farmasi IGD',
        self::DEPO_RANAP => 'Depo Farmasi Rawat Inap',
        self::DEPO_GUDANG => 'Gudang Farmasi',
    ];

    protected $guarded = ['id'];

    public static function normalizeDepo(?string $depo): string
    {
        $key = strtoupper(trim((string) $depo));

        return match ($key) {
            '', 'FARMASI', 'FARMASI UTAMA' => self::DEPO_FARMASI,
            'IGD', 'DEPO IGD' => self::DEPO_IGD,
            'RANAP', 'DEPO RAWAT INAP' => self::DEPO_RANAP,
            'GUDANG', 'GUDANG FARMASI' => self::DEPO_GUDANG,
            default => $key,
        };
    }

    /**
     * @return array<int, string>
     */
    public static function depoAliases(?string $depo): array
    {
        return match (self::normalizeDepo($depo)) {
            self::DEPO_FARMASI => ['FARMASI', 'FARMASI UTAMA'],
            self::DEPO_IGD => ['IGD', 'DEPO IGD'],
            self::DEPO_RANAP => ['RANAP', 'DEPO RAWAT INAP'],
            self::DEPO_GUDANG => ['GUDANG FARMASI', 'GUDANG'],
            default => [strtoupper(trim((string) $depo))],
        };
    }

    public static function depoLabel(?string $depo): string
    {
        $normalized = self::normalizeDepo($depo);

        return self::DEPOS[$normalized] ?? ($normalized !== '' ? $normalized : self::DEPOS[self::DEPO_FARMASI]);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'id');
    }

    public function pemesananObat()
    {
        return $this->belongsTo(PemesananObat::class, 'pemesanan_obat_id', 'id');
    }

    public function stokOpname()
    {
        return $this->hasOne(StokOpnameObat::class, 'stok_obat_id', 'id');
    }
}
