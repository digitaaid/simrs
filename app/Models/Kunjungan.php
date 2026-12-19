<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * @property int $id
 * @property string $kode
 * @property int $counter
 * @property Carbon $tgl_masuk
 * @property Carbon|null $tgl_pulang
 * @property string $jaminan
 * @property string $nomorkartu
 * @property string $norm
 * @property string $nama
 * @property Carbon $tgl_lahir
 * @property string $gender
 * @property string $kelas
 * @property string $penjamin
 * @property string $unit
 * @property string $dokter
 * @property string|null $kode_transfer
 * @property string|null $kamar_id
 * @property string|null $bed_id
 * @property string|null $status_pulang
 * @property Carbon|null $tgl_meninggal
 * @property string|null $noSuratMeninggal
 * @property string|null $noLPManual
 * @property string $jeniskunjungan
 * @property string|null $nomorreferensi
 * @property string|null $sep
 * @property bool $frista
 * @property bool $fingerprint
 * @property bool $kessan
 * @property string|null $diagnosa_awal
 * @property string|null $diagnosa1
 * @property string|null $diagnosa2
 * @property string $cara_masuk
 * @property string|null $pengirim
 * @property string|null $alasan_pulang
 * @property string|null $keterangan
 * @property string|null $catatan
 * @property string $status
 * @property string|null $idencounter
 * @property string|null $idconditition
 * @property string|null $user1
 * @property string|null $user2
 * @property string|null $user3
 * @property string|null $user4
 * @property string|null $user5
 * @property string|null $user6
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Kunjungan extends Model
{
    use HasFactory, SoftDeletes;
    use LogsSimrsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'frista' => 'boolean',
        'fingerprint' => 'boolean',
        'kessan' => 'boolean',
    ];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class, 'kode', 'kodebooking');
    }

    public function pasien()
    {
        return $this->hasOne(Pasien::class, 'norm', 'norm');
    }

    public function dokters()
    {
        return $this->hasOne(Dokter::class, 'kode', 'dokter');
    }

    public function units()
    {
        return $this->hasOne(Unit::class, 'kode', 'unit');
    }

    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }

    public function cppt_ranap()
    {
        return $this->hasMany(CpptRanap::class);
    }

    public function hand_over_ranap()
    {
        return $this->hasMany(HandOverRanap::class);
    }

    public function handOverAsal()
    {
        return $this->hasMany(HandOverRanap::class, 'kunjungan_asal_id')->orderBy('waktu_serah_terima');
    }

    public function handOverRanap()
    {
        return $this->hasMany(HandOverRanap::class, 'kunjungan_ranap_id')->orderBy('waktu_serah_terima');
    }

    public function suratKontrols()
    {
        return $this->hasMany(SuratKontrol::class, 'kunjungan_id')->latest('id');
    }

    public function suratKontrol()
    {
        return $this->hasOne(SuratKontrol::class, 'kunjungan_id')->latestOfMany('id');
    }

    public static function nextCounter(?string $norm): int
    {
        if (empty($norm)) {
            return 1;
        }

        return ((int) static::withTrashed()->where('norm', $norm)->max('counter')) + 1;
    }

    /**
     * Resolve pasangan kunjungan asal (IGD/Rajal) dan kunjungan Rawat Inap dalam 1 episode alih rawat.
     *
     * @return array{0: ?self, 1: ?self} [$kunjunganAsal, $kunjunganRanap]
     */
    public function resolveEpisodePair(): array
    {
        $isRanap = (string) $this->jeniskunjungan === '6';

        if ($isRanap) {
            $kunjunganRanap = $this;
            $kunjunganAsal = null;

            // 1. Cek via kode_transfer (kunjungan asal menyimpan kode_transfer = kode ranap)
            if (! empty($kunjunganRanap->kode)) {
                $kunjunganAsal = static::where('kode_transfer', $kunjunganRanap->kode)->first();
            }

            // 2. Cek via SuratPerintahRawatInap
            if (! $kunjunganAsal && static::hasSpriTable()) {
                $spri = SuratPerintahRawatInap::where('kunjungan_ranap_id', $kunjunganRanap->id)
                    ->whereNotNull('kunjungan_asal_id')
                    ->first();
                if ($spri) {
                    $kunjunganAsal = static::find($spri->kunjungan_asal_id);
                }
            }

            // 3. Fallback via norm & counter yang sama:
            // Hanya ambil 1 kunjungan non-ranap terakhir sebelum Ranap (maksimal selisih 3 hari) yang belum terhubung ke kode_transfer lain
            if (! $kunjunganAsal && $kunjunganRanap->norm && $kunjunganRanap->counter) {
                $queryAsal = static::where('norm', $kunjunganRanap->norm)
                    ->where('counter', $kunjunganRanap->counter)
                    ->where('id', '!=', $kunjunganRanap->id)
                    ->where('jeniskunjungan', '!=', 6)
                    ->where('id', '<', $kunjunganRanap->id)
                    ->where(function ($q) use ($kunjunganRanap) {
                        $q->whereNull('kode_transfer')
                            ->orWhere('kode_transfer', '')
                            ->orWhere('kode_transfer', $kunjunganRanap->kode);
                    });

                if (! empty($kunjunganRanap->tgl_masuk)) {
                    $ranapMasuk = Carbon::parse($kunjunganRanap->tgl_masuk);
                    $queryAsal->whereBetween('tgl_masuk', [
                        $ranapMasuk->copy()->subDays(3)->startOfDay(),
                        $ranapMasuk->copy()->addDay()->endOfDay(),
                    ]);
                }

                $kunjunganAsal = $queryAsal->latest('id')->first();
            }

            return [$kunjunganAsal, $kunjunganRanap];
        }

        // Kunjungan saat ini adalah IGD / Rawat Jalan (jeniskunjungan != 6)
        $kunjunganAsal = $this;
        $kunjunganRanap = null;

        // 1. Cek via kode_transfer pada kunjungan asal
        if (! empty($kunjunganAsal->kode_transfer)) {
            $kunjunganRanap = static::where('kode', $kunjunganAsal->kode_transfer)->first();
        }

        // 2. Cek via SuratPerintahRawatInap
        if (! $kunjunganRanap && static::hasSpriTable()) {
            $spri = SuratPerintahRawatInap::where('kunjungan_asal_id', $kunjunganAsal->id)
                ->whereNotNull('kunjungan_ranap_id')
                ->first();
            if ($spri) {
                $kunjunganRanap = static::find($spri->kunjungan_ranap_id);
            }
        }

        // 3. Fallback via norm & counter yang sama:
        // Hanya pasangkan dengan kunjungan Ranap (jeniskunjungan = 6) jika kunjungan asal ini adalah
        // kunjungan non-ranap terdekat tepat sebelum Ranap tersebut (maksimal selisih 3 hari) dan belum terhubung ke kunjungan asal lain.
        if (! $kunjunganRanap && $kunjunganAsal->norm && $kunjunganAsal->counter) {
            $queryRanap = static::where('norm', $kunjunganAsal->norm)
                ->where('counter', $kunjunganAsal->counter)
                ->where('jeniskunjungan', 6)
                ->where('id', '>', $kunjunganAsal->id);

            if (! empty($kunjunganAsal->tgl_masuk)) {
                $asalMasuk = Carbon::parse($kunjunganAsal->tgl_masuk);
                $queryRanap->whereBetween('tgl_masuk', [
                    $asalMasuk->copy()->startOfDay(),
                    $asalMasuk->copy()->addDays(3)->endOfDay(),
                ]);
            }

            $candidateRanap = $queryRanap->orderBy('id')->first();

            if ($candidateRanap) {
                $linkedToOtherOrigin = ! empty($candidateRanap->kode)
                    && static::where('kode_transfer', $candidateRanap->kode)
                        ->where('id', '!=', $kunjunganAsal->id)
                        ->exists();

                if (! $linkedToOtherOrigin && static::hasSpriTable()) {
                    $linkedToOtherOrigin = SuratPerintahRawatInap::where('kunjungan_ranap_id', $candidateRanap->id)
                        ->whereNotNull('kunjungan_asal_id')
                        ->where('kunjungan_asal_id', '!=', $kunjunganAsal->id)
                        ->exists();
                }

                if (! $linkedToOtherOrigin) {
                    $closestOriginId = static::where('norm', $kunjunganAsal->norm)
                        ->where('counter', $kunjunganAsal->counter)
                        ->where('jeniskunjungan', '!=', 6)
                        ->where('id', '<', $candidateRanap->id)
                        ->where(function ($q) use ($candidateRanap) {
                            $q->whereNull('kode_transfer')
                                ->orWhere('kode_transfer', '')
                                ->orWhere('kode_transfer', $candidateRanap->kode);
                        })
                        ->max('id');

                    if ((int) $closestOriginId === (int) $kunjunganAsal->id) {
                        $kunjunganRanap = $candidateRanap;
                    }
                }
            }
        }

        return [$kunjunganAsal, $kunjunganRanap];
    }

    public function resolveEpisodeKunjunganIds()
    {
        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodePair();

        return collect([$this->id, $kunjunganAsal?->id, $kunjunganRanap?->id])
            ->filter()
            ->unique()
            ->values();
    }

    protected static ?bool $hasSpriTableCache = null;

    protected static function hasSpriTable(): bool
    {
        if (static::$hasSpriTableCache === null) {
            static::$hasSpriTableCache = Schema::hasTable('surat_perintah_rawat_inaps');
        }

        return static::$hasSpriTableCache;
    }

    public function episodeLayanans()
    {
        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $stringIds = $ids->map(fn ($id) => (string) $id)->all();

        return Layanan::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $stringIds)
            ->orderBy('tgl_input')
            ->orderBy('id')
            ->get();
    }

    public function episodeResepDetails()
    {
        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $stringIds = $ids->map(fn ($id) => (string) $id)->all();

        return ResepFarmasiDetail::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $stringIds)
            ->orderBy('koderesep')
            ->orderBy('id')
            ->get();
    }

    public function getHandOverEpisodeAttribute()
    {
        if (! Schema::hasTable('hand_over_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = Schema::hasColumn('hand_over_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('hand_over_ranaps', 'kunjungan_ranap_id');

        return HandOverRanap::query()
            ->where(function ($q) use ($ids, $hasEpisodeCols) {
                $q->whereIn('kunjungan_id', $ids);
                if ($hasEpisodeCols) {
                    $q->orWhereIn('kunjungan_asal_id', $ids)
                        ->orWhereIn('kunjungan_ranap_id', $ids);
                }
            })
            ->orderBy('waktu_serah_terima', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function discharge_planning_ranap()
    {
        return $this->hasOne(DischargePlanningRanap::class);
    }

    public function resume_ranap()
    {
        return $this->hasOne(ResumeRanap::class);
    }

    public function asesmenranap()
    {
        return $this->hasOne(AsesmenRanap::class);
    }

    public function implementasi_evaluasi_ranap()
    {
        return $this->hasMany(ImplementasiEvaluasiRanap::class)->orderBy('tgl_jam');
    }

    public function implementasiEvaluasiAsal()
    {
        return $this->hasMany(ImplementasiEvaluasiRanap::class, 'kunjungan_asal_id')->orderBy('tgl_jam');
    }

    public function implementasiEvaluasiRanap()
    {
        return $this->hasMany(ImplementasiEvaluasiRanap::class, 'kunjungan_ranap_id')->orderBy('tgl_jam');
    }

    public function getImplementasiEvaluasiEpisodeAttribute()
    {
        if (! Schema::hasTable('implementasi_evaluasi_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_ranap_id');

        return ImplementasiEvaluasiRanap::query()
            ->where(function ($q) use ($ids, $hasEpisodeCols) {
                $q->whereIn('kunjungan_id', $ids);
                if ($hasEpisodeCols) {
                    $q->orWhereIn('kunjungan_asal_id', $ids)
                        ->orWhereIn('kunjungan_ranap_id', $ids);
                }
            })
            ->orderBy('tgl_jam')
            ->orderBy('id')
            ->get();
    }

    public function perintah_lisan_ranap()
    {
        return $this->hasMany(PerintahLisanRanap::class)->orderBy('tgl_jam');
    }

    public function perintahLisanAsal()
    {
        return $this->hasMany(PerintahLisanRanap::class, 'kunjungan_asal_id')->orderBy('tgl_jam');
    }

    public function perintahLisanRanap()
    {
        return $this->hasMany(PerintahLisanRanap::class, 'kunjungan_ranap_id')->orderBy('tgl_jam');
    }

    public function getPerintahLisanEpisodeAttribute()
    {
        if (! Schema::hasTable('perintah_lisan_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_asal_id')
            && Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_ranap_id');

        return PerintahLisanRanap::query()
            ->where(function ($q) use ($ids, $hasEpisodeCols) {
                $q->whereIn('kunjungan_id', $ids);
                if ($hasEpisodeCols) {
                    $q->orWhereIn('kunjungan_asal_id', $ids)
                        ->orWhereIn('kunjungan_ranap_id', $ids);
                }
            })
            ->orderBy('tgl_jam')
            ->orderBy('id')
            ->get();
    }

    public function grafik_ranap()
    {
        return $this->hasMany(GrafikRanap::class)->orderBy('tanggal')->orderBy('jam_slot');
    }

    public function grafikAsal()
    {
        return $this->hasMany(GrafikRanap::class, 'kunjungan_asal_id')->orderBy('tanggal')->orderBy('jam_slot');
    }

    public function grafikRanap()
    {
        return $this->hasMany(GrafikRanap::class, 'kunjungan_ranap_id')->orderBy('tanggal')->orderBy('jam_slot');
    }

    public function getGrafikEpisodeAttribute()
    {
        if (! Schema::hasTable('grafik_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        return GrafikRanap::query()
            ->where(function ($q) use ($ids) {
                $q->whereIn('kunjungan_id', $ids)
                    ->orWhereIn('kunjungan_asal_id', $ids)
                    ->orWhereIn('kunjungan_ranap_id', $ids);
            })
            ->orderBy('tanggal')
            ->orderBy('jam_slot')
            ->orderBy('id')
            ->get();
    }

    public function resume_keperawatan_ranap()
    {
        return $this->hasOne(ResumeKeperawatanRanap::class);
    }

    public function beds()
    {
        return $this->hasOne(Bed::class, 'id', 'bed_id');
    }

    public function jaminans()
    {
        return $this->hasOne(Jaminan::class, 'kode', 'jaminan');
    }

    public function asesmenrajal()
    {
        return $this->hasOne(AsesmenRajal::class);
    }

    public function asesmenigd()
    {
        return $this->hasOne(AsesmenIgd::class);
    }

    public function triaseigd()
    {
        return $this->hasOne(TriaseIgd::class);
    }

    public function asesmenkeperawatanigd()
    {
        return $this->hasOne(AsesmenKeperawatanIgd::class);
    }

    public function observasiigd()
    {
        return $this->hasOne(ObservasiIgd::class)->latestOfMany();
    }

    public function observasiigds()
    {
        return $this->hasMany(ObservasiIgd::class)->orderBy('waktu_observasi');
    }

    public function dischargeplanningigd()
    {
        return $this->hasOne(DischargePlanningIgd::class);
    }

    public function resumemedisigd()
    {
        return $this->hasOne(ResumeMedisIgd::class);
    }

    public function diagnosas()
    {
        return $this->hasMany(KunjunganDiagnosa::class);
    }

    public function lokasiHistories()
    {
        return $this->hasMany(KunjunganLokasiHistory::class)->orderBy('waktu_mulai');
    }

    public function penunjangOrders()
    {
        return $this->hasMany(PenunjangOrder::class);
    }

    public function satusehatLogs()
    {
        return $this->hasMany(SatusehatLog::class);
    }

    public function resepobat()
    {
        return $this->hasOne(ResepObat::class);
    }

    public function resepobatdetails()
    {
        return $this->hasMany(ResepObatDetail::class);
    }

    public function resepfarmasi()
    {
        return $this->hasOne(ResepFarmasi::class);
    }

    public function resepfarmasidetails()
    {
        return $this->hasMany(ResepFarmasiDetail::class);
    }

    public function riwayatobat()
    {
        return $this->hasOne(RiwayatObat::class);
    }

    public function riwayatobatdetails()
    {
        return $this->hasMany(RiwayatObatDetail::class);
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

    public function spriAsal()
    {
        return $this->hasOne(SuratPerintahRawatInap::class, 'kunjungan_asal_id');
    }

    public function spriRanap()
    {
        return $this->hasOne(SuratPerintahRawatInap::class, 'kunjungan_ranap_id');
    }

    public function getSpriEpisodeAttribute(): ?SuratPerintahRawatInap
    {
        if (! static::hasSpriTable()) {
            return null;
        }

        if ($this->spriRanap) {
            return $this->spriRanap;
        }

        if ($this->spriAsal) {
            return $this->spriAsal;
        }

        $episodeIds = $this->resolveEpisodeKunjunganIds();
        if ($episodeIds->isNotEmpty()) {
            return SuratPerintahRawatInap::where(function ($q) use ($episodeIds) {
                $q->whereIn('kunjungan_asal_id', $episodeIds)
                    ->orWhereIn('kunjungan_ranap_id', $episodeIds);
            })->first();
        }

        return null;
    }

    public function pic4()
    {
        return $this->hasOne(User::class, 'id', 'user4');
    }
}
