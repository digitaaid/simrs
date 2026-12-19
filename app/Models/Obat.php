<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $kemasan
 * @property int $konversi_satuan
 * @property string|null $satuan
 * @property string|null $stok_minimum
 * @property string|null $stok_buffer
 * @property string|null $zat_aktif
 * @property string|null $kode_kfa_zat_aktif
 * @property string|null $kekuatan
 * @property string|null $dosis_numerator_nilai
 * @property string|null $dosis_numerator_satuan
 * @property string|null $dosis_denominator_nilai
 * @property string|null $dosis_denominator_satuan
 * @property string $jenisobat
 * @property string|null $tipeobat
 * @property float $harga_beli
 * @property float $diskon_beli
 * @property float $ppn
 * @property bool $is_double_ppn
 * @property float $margin
 * @property float $harga_jual
 * @property float $harga_klinik
 * @property float $harga_bpjs
 * @property string|null $merk
 * @property string|null $distributor
 * @property string|null $bpom
 * @property string|null $barcode
 * @property string|null $kode_kfa
 * @property string|null $nama_kfa
 * @property string|null $bentuk_sediaan_kode
 * @property string|null $bentuk_sediaan_nama
 * @property string|null $rute_kode
 * @property string|null $rute_nama
 * @property string $user
 * @property string $pic
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Obat extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'is_double_ppn' => 'boolean',
    ];

    public function reseps()
    {
        return $this->hasMany(ResepFarmasiDetail::class, 'obat_id', 'id');
    }

    public function stoks()
    {
        return $this->hasMany(StokObat::class, 'obat_id', 'id');
    }

    public function kartuStoks()
    {
        return $this->hasMany(KartuStokObat::class, 'obat_id', 'id');
    }

    public function stokOpnames()
    {
        return $this->hasMany(StokOpnameObat::class, 'obat_id', 'id');
    }

    public function getRealStokAttribute(): int
    {
        if (array_key_exists('stok_aktual', $this->attributes)) {
            return (int) ($this->attributes['stok_aktual'] ?? 0);
        }

        if (array_key_exists('stoks_sum_jumlah_satuan', $this->attributes)) {
            $obatmasuk = (int) ($this->attributes['stoks_sum_jumlah_satuan'] ?? 0);
        } elseif ($this->relationLoaded('stoks')) {
            $obatmasuk = (int) $this->stoks->sum('jumlah_satuan');
        } else {
            $obatmasuk = (int) $this->stoks()->sum('jumlah_satuan');
        }

        if (array_key_exists('reseps_sum_jumlah', $this->attributes)) {
            $resepkeluar = (int) ($this->attributes['reseps_sum_jumlah'] ?? 0);
        } elseif ($this->relationLoaded('reseps')) {
            $resepkeluar = (int) $this->reseps->sum('jumlah');
        } else {
            $resepkeluar = (int) $this->reseps()->sum('jumlah');
        }

        return $obatmasuk - $resepkeluar;
    }

    public function getStokByDepo(string $depo = StokObat::DEPO_FARMASI): int
    {
        $normalized = StokObat::normalizeDepo($depo);
        $aliases = StokObat::depoAliases($depo);

        $masuk = (int) StokObat::where('obat_id', $this->id)
            ->where(function ($q) use ($normalized, $aliases) {
                $q->whereIn('depo', $aliases);
                if ($normalized === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('depo')->orWhere('depo', '');
                }
            })
            ->sum('jumlah_satuan');

        $keluar = (int) ResepFarmasiDetail::where('obat_id', $this->id)
            ->where(function ($q) use ($normalized, $aliases) {
                $q->whereIn('depo', $aliases);
                if ($normalized === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('depo')->orWhere('depo', '');
                }
            })
            ->sum('jumlah');

        return $masuk - $keluar;
    }

    /**
     * Batch hitung stok tersedia per obat untuk 1 depo tertentu (bebas N+1).
     *
     * @param  array<int, int|string>  $obatIds
     * @return array<int, int>
     */
    public static function stokMapByDepo(array $obatIds, string $depo = StokObat::DEPO_FARMASI): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $obatIds))));
        if ($ids === []) {
            return [];
        }

        $normalized = StokObat::normalizeDepo($depo);
        $aliases = StokObat::depoAliases($depo);

        $masukRows = StokObat::query()
            ->whereIn('obat_id', $ids)
            ->where(function ($q) use ($normalized, $aliases) {
                $q->whereIn('depo', $aliases);
                if ($normalized === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('depo')->orWhere('depo', '');
                }
            })
            ->selectRaw('obat_id, COALESCE(SUM(jumlah_satuan), 0) AS total_masuk')
            ->groupBy('obat_id')
            ->pluck('total_masuk', 'obat_id');

        $keluarRows = ResepFarmasiDetail::query()
            ->whereIn('obat_id', $ids)
            ->where(function ($q) use ($normalized, $aliases) {
                $q->whereIn('depo', $aliases);
                if ($normalized === StokObat::DEPO_FARMASI) {
                    $q->orWhereNull('depo')->orWhere('depo', '');
                }
            })
            ->selectRaw('obat_id, COALESCE(SUM(jumlah), 0) AS total_keluar')
            ->groupBy('obat_id')
            ->pluck('total_keluar', 'obat_id');

        $map = [];
        foreach ($ids as $id) {
            $map[$id] = (int) ($masukRows[$id] ?? 0) - (int) ($keluarRows[$id] ?? 0);
        }

        return $map;
    }
}
