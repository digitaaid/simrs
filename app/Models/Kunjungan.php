<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $kode
 * @property int $counter
 * @property \Illuminate\Support\Carbon $tgl_masuk
 * @property \Illuminate\Support\Carbon|null $tgl_pulang
 * @property string $jaminan
 * @property string $nomorkartu
 * @property string $norm
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tgl_lahir
 * @property string $gender
 * @property string $kelas
 * @property string $penjamin
 * @property string $unit
 * @property string $dokter
 * @property string|null $kode_transfer
 * @property string|null $kamar_id
 * @property string|null $bed_id
 * @property string|null $status_pulang
 * @property \Illuminate\Support\Carbon|null $tgl_meninggal
 * @property string|null $noSuratMeninggal
 * @property string|null $noLPManual
 * @property string $jeniskunjungan
 * @property string|null $nomorreferensi
 * @property string|null $sep
 * @property string|null $diagnosa_awal
 * @property string|null $diagnosa1
 * @property string|null $diagnosa2
 * @property string $cara_masuk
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
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Kunjungan extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function antrian()
    {
        return $this->belongsTo(Antrian::class,  'kode', 'kodebooking');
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
        return $this->hasOne(Unit::class,  'kode', 'unit');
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
    public function resolveEpisodeKunjunganIds()
    {
        $episodeIds = collect([$this->id]);

        if ($this->kode_transfer) {
            $ranap = static::where('kode', $this->kode_transfer)->first();
            if ($ranap) {
                $episodeIds->push($ranap->id);
            }
        }

        if ($this->kode) {
            $asal = static::where('kode_transfer', $this->kode)->first();
            if ($asal) {
                $episodeIds->push($asal->id);
            }
        }

        if ($this->norm && $this->counter) {
            $sameCounterIds = static::where('norm', $this->norm)
                ->where('counter', $this->counter)
                ->pluck('id');
            $episodeIds = $episodeIds->merge($sameCounterIds);
        }

        return $episodeIds->filter()->unique()->values();
    }

    public function episodeLayanans()
    {
        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        return Layanan::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $ids)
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

        return ResepFarmasiDetail::with(['kunjungan.units'])
            ->whereIn('kunjungan_id', $ids)
            ->orderBy('koderesep')
            ->orderBy('id')
            ->get();
    }
    public function getHandOverEpisodeAttribute()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('hand_over_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = \Illuminate\Support\Facades\Schema::hasColumn('hand_over_ranaps', 'kunjungan_asal_id')
            && \Illuminate\Support\Facades\Schema::hasColumn('hand_over_ranaps', 'kunjungan_ranap_id');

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
        if (!\Illuminate\Support\Facades\Schema::hasTable('implementasi_evaluasi_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = \Illuminate\Support\Facades\Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_asal_id')
            && \Illuminate\Support\Facades\Schema::hasColumn('implementasi_evaluasi_ranaps', 'kunjungan_ranap_id');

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
        if (!\Illuminate\Support\Facades\Schema::hasTable('perintah_lisan_ranaps')) {
            return collect();
        }

        $ids = $this->resolveEpisodeKunjunganIds();
        if ($ids->isEmpty()) {
            return collect();
        }

        $hasEpisodeCols = \Illuminate\Support\Facades\Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_asal_id')
            && \Illuminate\Support\Facades\Schema::hasColumn('perintah_lisan_ranaps', 'kunjungan_ranap_id');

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
        if (!\Illuminate\Support\Facades\Schema::hasTable('grafik_ranaps')) {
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
        return $this->hasOne(Bed::class,  'id', 'bed_id');
    }
    public function jaminans()
    {
        return $this->hasOne(Jaminan::class,  'kode', 'jaminan');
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
        return $this->hasOne(User::class,  'id', 'user1');
    }
    public function pic2()
    {
        return $this->hasOne(User::class,  'id', 'user2');
    }
    public function pic3()
    {
        return $this->hasOne(User::class,  'id', 'user3');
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
        if (!\Illuminate\Support\Facades\Schema::hasTable('surat_perintah_rawat_inaps')) {
            return null;
        }

        if ($this->spriRanap) {
            return $this->spriRanap;
        }

        if ($this->spriAsal) {
            return $this->spriAsal;
        }

        if ($this->kode_transfer) {
            $ranap = static::where('kode', $this->kode_transfer)->first();
            if ($ranap) {
                $spri = SuratPerintahRawatInap::where('kunjungan_ranap_id', $ranap->id)->first();
                if ($spri) {
                    return $spri;
                }
            }
        }

        if ($this->kode) {
            $asal = static::where('kode_transfer', $this->kode)->first();
            if ($asal) {
                $spri = SuratPerintahRawatInap::where('kunjungan_asal_id', $asal->id)->first();
                if ($spri) {
                    return $spri;
                }
            }
        }

        if ($this->norm && $this->counter) {
            $episodeIds = static::where('norm', $this->norm)
                ->where('counter', $this->counter)
                ->pluck('id');

            if ($episodeIds->isNotEmpty()) {
                return SuratPerintahRawatInap::where(function ($q) use ($episodeIds) {
                    $q->whereIn('kunjungan_asal_id', $episodeIds)
                        ->orWhereIn('kunjungan_ranap_id', $episodeIds);
                })->first();
            }
        }

        return null;
    }
    public function pic4()
    {
        return $this->hasOne(User::class,  'id', 'user4');
    }
}
