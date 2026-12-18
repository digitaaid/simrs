<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $kodebooking
 * @property string|null $kunjungan_id
 * @property string|null $kodekunjungan
 * @property string $jenispasien
 * @property string $nomorkartu
 * @property string $nik
 * @property string $norm
 * @property string $nohp
 * @property string $kodepoli
 * @property string|null $namapoli
 * @property string $pasienbaru
 * @property \Illuminate\Support\Carbon $tanggalperiksa
 * @property string $kodedokter
 * @property string|null $namadokter
 * @property string|null $jampraktek
 * @property string $jeniskunjungan
 * @property string|null $nomorreferensi
 * @property string $nomorantrean
 * @property string $angkaantrean
 * @property string|null $keterangan
 * @property string|null $jenisresep
 * @property string|null $catatan
 * @property string $nama
 * @property string|null $sep_id
 * @property string|null $sep
 * @property string|null $nomorrujukan
 * @property string|null $nomorsuratkontrol
 * @property string|null $perujuk
 * @property string|null $estimasidilayani
 * @property string $jadwal_id
 * @property string $method
 * @property int $taskid
 * @property bool $status
 * @property string $bridgingantrian
 * @property bool $sync_antrian
 * @property bool $sync_inacbg
 * @property bool $panggil
 * @property \Illuminate\Support\Carbon|null $taskid1
 * @property \Illuminate\Support\Carbon|null $taskid2
 * @property \Illuminate\Support\Carbon|null $taskid3
 * @property \Illuminate\Support\Carbon|null $taskid4
 * @property \Illuminate\Support\Carbon|null $taskid5
 * @property \Illuminate\Support\Carbon|null $taskid6
 * @property \Illuminate\Support\Carbon|null $taskid7
 * @property string|null $user1
 * @property string|null $user2
 * @property string|null $user3
 * @property string|null $user4
 * @property string|null $user5
 * @property string|null $user6
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Antrian extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kodebooking', 'kode');
    }

    public function dokters()
    {
        return $this->hasOne(Dokter::class, 'kode', 'kodedokter');
    }

    public function units()
    {
        return $this->hasOne(Unit::class, 'kode', 'kodepoli');
    }

    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }

    public function resepobat()
    {
        return $this->hasOne(ResepObat::class, 'kodebooking', 'kodebooking');
    }

    public function resepobatdetails()
    {
        return $this->hasMany(ResepObatDetail::class, 'antrian_id', 'id');
    }

    public function resepfarmasi()
    {
        return $this->hasOne(ResepFarmasi::class, 'kodebooking', 'kodebooking');
    }

    public function resepfarmasidetails()
    {
        return $this->hasMany(ResepFarmasiDetail::class, 'koderesep', 'kodebooking');
    }

    public function asesmenrajal()
    {
        return $this->hasOne(AsesmenRajal::class);
    }

    public function spri()
    {
        return $this->hasOne(SuratPerintahRawatInap::class, 'antrian_id');
    }

    public function pic1()
    {
        return $this->hasOne(User::class, 'id', 'user1');
    }

    public function pic2()
    {
        return $this->hasOne(User::class, 'id', 'user2');
    }

    public function pic3()
    {
        return $this->hasOne(User::class, 'id', 'user3');
    }

    public function pic4()
    {
        return $this->hasOne(User::class, 'id', 'user4');
    }

    public function pic5()
    {
        return $this->hasOne(User::class, 'id', 'user5');
    }

    public function pic6()
    {
        return $this->hasOne(User::class, 'id', 'user6');
    }

    /**
     * Filter antrian berdasarkan nama, no RM, NIK, no kartu, kodebooking/kunjungan, atau SEP.
     */
    public function scopeFilterSearchKeyword($query, ?string $keyword)
    {
        $keyword = trim((string) $keyword);
        if ($keyword === '') {
            return $query;
        }

        $search = '%'.$keyword.'%';

        return $query->where(function ($sub) use ($search) {
            $sub->where('antrians.nama', 'like', $search)
                ->orWhere('antrians.norm', 'like', $search)
                ->orWhere('antrians.nik', 'like', $search)
                ->orWhere('antrians.nomorkartu', 'like', $search)
                ->orWhere('antrians.kodebooking', 'like', $search)
                ->orWhere('antrians.kodekunjungan', 'like', $search)
                ->orWhere('antrians.sep', 'like', $search)
                ->orWhereHas('kunjungan', function ($kunjunganQuery) use ($search) {
                    $kunjunganQuery->where('kode', 'like', $search);
                });
        });
    }

    /**
     * Hitung nomor antrean poli & angka antrean harian berikutnya secara aman
     * berdasarkan nilai maksimum yang sudah pernah diterbitkan pada tanggal tersebut
     * (termasuk antrean yang sudah selesai taskid >= 6, batal taskid 99, maupun soft-deleted).
     *
     * @return array{nomorantrean: string, angkaantrean: int, nomor_poli: int}
     */
    public static function nextNomorAntrean(string $tanggalperiksa, JadwalDokter $jadwal, bool $lock = false): array
    {
        $tglKey = Carbon::parse($tanggalperiksa)->format('Y-m-d');
        $prefix = trim((string) $jadwal->huruf);

        $query = static::withTrashed()
            ->where('tanggalperiksa', $tglKey);

        if ($lock) {
            $query->lockForUpdate();
        }

        $rows = $query->get(['jadwal_id', 'nomorantrean', 'angkaantrean']);

        $maxAngka = 0;
        $maxPoli = 0;

        foreach ($rows as $row) {
            if (is_numeric($row->angkaantrean)) {
                $angka = (int) $row->angkaantrean;
                if ($angka > $maxAngka) {
                    $maxAngka = $angka;
                }
            }

            $no = trim((string) $row->nomorantrean);
            if ($no === '') {
                continue;
            }

            if ($prefix !== '') {
                if (preg_match('/^'.preg_quote($prefix, '/').'(\d+)$/i', $no, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxPoli) {
                        $maxPoli = $num;
                    }
                }
            } elseif ((string) $row->jadwal_id === (string) $jadwal->id && preg_match('/(\d+)$/', $no, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxPoli) {
                    $maxPoli = $num;
                }
            }
        }

        $nextPoli = $maxPoli + 1;
        $nextAngka = $maxAngka + 1;

        return [
            'nomorantrean' => $prefix.$nextPoli,
            'angkaantrean' => $nextAngka,
            'nomor_poli' => $nextPoli,
        ];
    }

    /**
     * Buat record Antrian baru dengan nomorantrean & angkaantrean yang dijamin unik per tanggal
     * menggunakan Cache::lock + DB::transaction + lockForUpdate.
     *
     * @param  callable(array{nomorantrean: string, angkaantrean: int, nomor_poli: int}): array  $attributesBuilder
     */
    public static function createWithNomorAntrean(string $tanggalperiksa, JadwalDokter $jadwal, callable $attributesBuilder): self
    {
        $tglKey = Carbon::parse($tanggalperiksa)->format('Y-m-d');

        return Cache::lock("antrian_seq_{$tglKey}", 10)->block(5, function () use ($tglKey, $jadwal, $attributesBuilder) {
            return DB::transaction(function () use ($tglKey, $jadwal, $attributesBuilder) {
                JadwalDokter::whereKey($jadwal->id)->lockForUpdate()->first();

                $numbers = static::nextNomorAntrean($tglKey, $jadwal, true);
                $attributes = $attributesBuilder($numbers);
                $attributes['nomorantrean'] = $numbers['nomorantrean'];
                $attributes['angkaantrean'] = $numbers['angkaantrean'];

                return static::create($attributes);
            });
        });
    }
}
