<?php

namespace App\Livewire\Ranap;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\SuratPerintahRawatInap;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalSpri extends Component
{
    public $kunjungan;
    public $antrian;
    public $asal;
    public $contextMode = 'RANAP'; // IGD | POLIKLINIK | RANAP

    public $spri;
    public $showModal = false;
    public $pendingLinkFromAsal = false;

    public $dokters = [];
    public $polikliniks = [];

    // Form fields
    public $asal_masuk = 'POLIKLINIK';
    public $nomor_surat;
    public $nama;
    public $norm;
    public $umur;
    public $jenis_kelamin;
    public $alamat;
    public $diagnosa;
    public $nama_poliklinik;
    public $terapi_igd;
    public $dokter_merawat;
    public $dokter_pengirim;
    public $dokter_pengirim_sip;
    public $tanggal_surat;
    public $catatan;

    public function mount($kunjungan = null, $antrian = null, $asal = null)
    {
        $this->kunjungan = $kunjungan;
        $this->antrian = $antrian;
        $this->asal = $asal;

        if ($asal) {
            $this->contextMode = strtoupper($asal);
        } elseif ($kunjungan?->jeniskunjungan == 5) {
            $this->contextMode = 'IGD';
        } elseif ($antrian && $kunjungan?->jeniskunjungan != 6) {
            $this->contextMode = 'POLIKLINIK';
        } else {
            $this->contextMode = 'RANAP';
        }

        $this->dokters = Dokter::orderBy('nama')->get(['nama', 'kode', 'sip'])->toArray();
        $this->polikliniks = Unit::where('jenis', 'Pelayanan Rawat Jalan')
            ->orderBy('nama')
            ->pluck('nama', 'nama')
            ->toArray();

        $this->loadSpri();
    }

    /**
     * Resolve pasangan kunjungan asal (IGD/Poli) dan kunjungan Ranap dalam 1 episode.
     *
     * @return array{0: ?Kunjungan, 1: ?Kunjungan} [$kunjunganAsal, $kunjunganRanap]
     */
    protected function resolveEpisodeKunjungan(): array
    {
        if (!$this->kunjungan) {
            return [null, null];
        }

        if ($this->contextMode === 'RANAP') {
            $kunjunganRanap = $this->kunjungan;
            $kunjunganAsal = $kunjunganRanap->kode
                ? Kunjungan::where('kode_transfer', $kunjunganRanap->kode)->first()
                : null;

            if (!$kunjunganAsal && $kunjunganRanap->norm && $kunjunganRanap->counter) {
                $kunjunganAsal = Kunjungan::where('norm', $kunjunganRanap->norm)
                    ->where('counter', $kunjunganRanap->counter)
                    ->where('id', '!=', $kunjunganRanap->id)
                    ->where('jeniskunjungan', '!=', 6)
                    ->latest('id')
                    ->first();
            }

            return [$kunjunganAsal, $kunjunganRanap];
        }

        $kunjunganAsal = $this->kunjungan;
        $kunjunganRanap = $kunjunganAsal->kode_transfer
            ? Kunjungan::where('kode', $kunjunganAsal->kode_transfer)->first()
            : null;

        if (!$kunjunganRanap && $kunjunganAsal->norm && $kunjunganAsal->counter) {
            $kunjunganRanap = Kunjungan::where('norm', $kunjunganAsal->norm)
                ->where('counter', $kunjunganAsal->counter)
                ->where('jeniskunjungan', 6)
                ->latest('id')
                ->first();
        }

        return [$kunjunganAsal, $kunjunganRanap];
    }

    public function loadSpri(): void
    {
        $this->pendingLinkFromAsal = false;
        $this->spri = null;

        if (!Schema::hasTable('surat_perintah_rawat_inaps')) {
            $this->prefillDefaults();
            return;
        }

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();

        if ($this->contextMode === 'RANAP' && $kunjunganRanap) {
            $this->spri = SuratPerintahRawatInap::query()
                ->where('kunjungan_ranap_id', $kunjunganRanap->id)
                ->when($kunjunganAsal, fn($q) => $q->orWhere('kunjungan_asal_id', $kunjunganAsal->id))
                ->first();

            if ($this->spri) {
                $sync = [];
                if (!$this->spri->kunjungan_ranap_id) {
                    $sync['kunjungan_ranap_id'] = $kunjunganRanap->id;
                    $sync['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
                }
                if ($kunjunganAsal && !$this->spri->kunjungan_asal_id) {
                    $sync['kunjungan_asal_id'] = $kunjunganAsal->id;
                    $sync['kode_kunjungan_asal'] = $kunjunganAsal->kode;
                }
                if (!empty($sync)) {
                    $this->spri->update($sync);
                }
            }

            if (!$this->spri && $kunjunganRanap->norm) {
                $unlinked = SuratPerintahRawatInap::where('norm', $kunjunganRanap->norm)
                    ->whereNull('kunjungan_ranap_id')
                    ->latest()
                    ->first();

                if ($unlinked) {
                    $this->spri = $unlinked;
                    $this->pendingLinkFromAsal = true;
                }
            }
        } elseif ($this->contextMode === 'IGD' && $kunjunganAsal) {
            $this->spri = SuratPerintahRawatInap::query()
                ->where('kunjungan_asal_id', $kunjunganAsal->id)
                ->when($kunjunganRanap, fn($q) => $q->orWhere('kunjungan_ranap_id', $kunjunganRanap->id))
                ->first();

            if ($this->spri) {
                $sync = [];
                if (!$this->spri->kunjungan_asal_id) {
                    $sync['kunjungan_asal_id'] = $kunjunganAsal->id;
                    $sync['kode_kunjungan_asal'] = $kunjunganAsal->kode;
                }
                if ($kunjunganRanap && !$this->spri->kunjungan_ranap_id) {
                    $sync['kunjungan_ranap_id'] = $kunjunganRanap->id;
                    $sync['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
                }
                if (!empty($sync)) {
                    $this->spri->update($sync);
                }
            }
        } elseif ($this->contextMode === 'POLIKLINIK') {
            $this->spri = SuratPerintahRawatInap::query()
                ->when($kunjunganAsal?->id, fn($q) => $q->where('kunjungan_asal_id', $kunjunganAsal->id))
                ->when($kunjunganRanap?->id, fn($q) => $q->orWhere('kunjungan_ranap_id', $kunjunganRanap->id))
                ->when(!$kunjunganAsal?->id && $this->antrian?->id, fn($q) => $q->where('antrian_id', $this->antrian->id))
                ->first();

            if (!$this->spri && $this->antrian?->id) {
                $this->spri = SuratPerintahRawatInap::where('antrian_id', $this->antrian->id)->first();
            }
        }

        if ($this->spri) {
            $this->fillFromModel($this->spri);
        } else {
            $this->prefillDefaults();
        }
    }

    protected function fillFromModel(SuratPerintahRawatInap $spri): void
    {
        $this->asal_masuk = $spri->asal_masuk ?: 'POLIKLINIK';
        $this->nomor_surat = $spri->nomor_surat;
        $this->nama = $spri->nama;
        $this->norm = $spri->norm;
        $this->umur = $spri->umur;
        $this->jenis_kelamin = $spri->jenis_kelamin;
        $this->alamat = $spri->alamat;
        $this->diagnosa = $spri->diagnosa;
        $this->nama_poliklinik = $spri->nama_poliklinik;
        $this->terapi_igd = $spri->terapi_igd;
        $this->dokter_merawat = $spri->dokter_merawat;
        $this->dokter_pengirim = $spri->dokter_pengirim;
        $this->dokter_pengirim_sip = $spri->dokter_pengirim_sip;
        $this->tanggal_surat = $spri->tanggal_surat?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->catatan = $spri->catatan;
    }

    protected function prefillDefaults(): void
    {
        $pasien = $this->kunjungan?->pasien ?? $this->antrian?->pasien;
        $this->norm = $this->kunjungan?->norm ?? $this->antrian?->norm ?? $pasien?->norm;
        $this->nama = $this->kunjungan?->nama ?? $this->antrian?->nama ?? $pasien?->nama;
        $this->alamat = $pasien?->alamat;

        $tglLahir = $this->kunjungan?->tgl_lahir ?? $pasien?->tgl_lahir;
        if ($tglLahir) {
            $lahir = Carbon::parse($tglLahir);
            $tahun = $lahir->age;
            if ($tahun >= 1) {
                $this->umur = $tahun . ' tahun';
            } else {
                $bulan = $lahir->diffInMonths(now());
                $this->umur = $bulan >= 1 ? $bulan . ' bulan' : $lahir->diffInDays(now()) . ' hari';
            }
        }

        $rawGender = strtoupper((string) ($this->kunjungan?->gender ?? $pasien?->gender ?? ''));
        if (in_array($rawGender, ['L', 'M', 'LAKI-LAKI', 'PRIA'])) {
            $this->jenis_kelamin = 'Laki-laki';
        } elseif (in_array($rawGender, ['P', 'F', 'PEREMPUAN', 'WANITA'])) {
            $this->jenis_kelamin = 'Perempuan';
        } else {
            $this->jenis_kelamin = $this->kunjungan?->gender ?? $pasien?->gender;
        }

        $this->tanggal_surat = now()->format('Y-m-d');

        if ($this->contextMode === 'IGD') {
            $this->asal_masuk = SuratPerintahRawatInap::ASAL_IGD;
            $asesmenIgd = $this->kunjungan?->asesmenigd;
            $resumeIgd = $this->kunjungan?->resumemedisigd;
            $this->diagnosa = $asesmenIgd?->diagnosa_kerja ?? $this->kunjungan?->diagnosa_awal;
            $this->terapi_igd = $resumeIgd?->tindakan_terapi ?? $asesmenIgd?->rencana_asuhan;
            $this->dokter_pengirim = $asesmenIgd?->dokter_jaga ?? $this->kunjungan?->dokters?->nama;
            $this->dokter_merawat = $this->kunjungan?->dokters?->nama;
        } elseif ($this->contextMode === 'POLIKLINIK') {
            $this->asal_masuk = SuratPerintahRawatInap::ASAL_POLIKLINIK;
            $asesmenRajal = $this->antrian?->asesmenrajal ?? $this->kunjungan?->asesmenrajal;
            $this->nama_poliklinik = $this->kunjungan?->units?->nama
                ?? $this->antrian?->units?->nama
                ?? $this->antrian?->namapoli;
            $this->diagnosa = $asesmenRajal?->diagnosa
                ?? $asesmenRajal?->diagnosa_dokter
                ?? $this->kunjungan?->diagnosa_awal;
            $this->dokter_pengirim = $this->kunjungan?->dokters?->nama
                ?? $this->antrian?->dokters?->nama
                ?? $this->antrian?->namadokter;
        } else {
            // RANAP (menyusul diisi di Rawat Inap)
            $this->asal_masuk = $this->kunjungan?->cara_masuk === 'emd'
                ? SuratPerintahRawatInap::ASAL_IGD
                : SuratPerintahRawatInap::ASAL_POLIKLINIK;
            $this->diagnosa = $this->kunjungan?->diagnosa_awal;
            $this->dokter_merawat = $this->kunjungan?->dokters?->nama;
            $this->dokter_pengirim = $this->kunjungan?->dokters?->nama;
        }

        $this->syncDokterSip($this->dokter_pengirim);
    }

    public function updatedDokterPengirim($value): void
    {
        $this->syncDokterSip($value);
    }

    protected function syncDokterSip(?string $namaDokter): void
    {
        if (!$namaDokter) {
            return;
        }
        $found = collect($this->dokters)->firstWhere('nama', $namaDokter);
        if ($found && !empty($found['sip'])) {
            $this->dokter_pengirim_sip = $found['sip'];
        }
    }

    public function bukaModal(): void
    {
        $this->showModal = true;
    }

    public function tutupModal(): void
    {
        $this->showModal = false;
    }

    public function tautkanRanap(): void
    {
        if (!Schema::hasTable('surat_perintah_rawat_inaps')) {
            flash('Tabel surat_perintah_rawat_inaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
            return;
        }

        if ($this->spri && $this->kunjungan && $this->contextMode === 'RANAP') {
            $this->spri->update([
                'kunjungan_ranap_id' => $this->kunjungan->id,
                'kode_kunjungan_ranap' => $this->kunjungan->kode,
            ]);
            $this->pendingLinkFromAsal = false;
            flash('Surat Perintah Rawat Inap berhasil ditautkan ke kunjungan Rawat Inap ini.', 'success');
            $this->dispatch('refreshPage');
        }
    }

    public function simpanSpri()
    {
        if (!Schema::hasTable('surat_perintah_rawat_inaps')) {
            return flash('Tabel surat_perintah_rawat_inaps belum dimigrasi. Silakan jalankan: php artisan migrate', 'danger');
        }

        $this->validate([
            'asal_masuk' => 'required|in:POLIKLINIK,IGD',
            'nama' => 'required|string',
            'norm' => 'required|string',
            'diagnosa' => 'required|string',
            'tanggal_surat' => 'required|date',
            'dokter_pengirim' => 'required|string',
            'nama_poliklinik' => 'required_if:asal_masuk,POLIKLINIK|nullable|string',
            'terapi_igd' => 'required_if:asal_masuk,IGD|nullable|string',
        ], [
            'nama.required' => 'Nama pasien wajib diisi.',
            'norm.required' => 'No. RM wajib diisi.',
            'diagnosa.required' => 'Diagnosa wajib diisi.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'dokter_pengirim.required' => 'Dokter pengirim wajib diisi.',
            'nama_poliklinik.required_if' => 'Nama poliklinik wajib diisi untuk surat dari Poliklinik.',
            'terapi_igd.required_if' => 'Terapi IGD wajib diisi untuk surat dari IGD.',
        ]);

        $data = [
            'norm' => $this->norm,
            'asal_masuk' => $this->asal_masuk,
            'nomor_surat' => $this->nomor_surat ?: ($this->spri?->nomor_surat ?? ('SPRI-' . now()->format('YmdHis'))),
            'nama' => $this->nama,
            'umur' => $this->umur,
            'jenis_kelamin' => $this->jenis_kelamin,
            'alamat' => $this->alamat,
            'diagnosa' => $this->diagnosa,
            'nama_poliklinik' => $this->asal_masuk === SuratPerintahRawatInap::ASAL_POLIKLINIK ? $this->nama_poliklinik : null,
            'terapi_igd' => $this->asal_masuk === SuratPerintahRawatInap::ASAL_IGD ? $this->terapi_igd : null,
            'dokter_merawat' => $this->asal_masuk === SuratPerintahRawatInap::ASAL_IGD ? $this->dokter_merawat : null,
            'dokter_pengirim' => $this->dokter_pengirim,
            'dokter_pengirim_sip' => $this->dokter_pengirim_sip,
            'tanggal_surat' => $this->tanggal_surat,
            'catatan' => $this->catatan,
            'pic' => Auth::user()?->name,
            'user_id' => Auth::id(),
        ];

        [$kunjunganAsal, $kunjunganRanap] = $this->resolveEpisodeKunjungan();

        if ($kunjunganRanap) {
            $data['kunjungan_ranap_id'] = $kunjunganRanap->id;
            $data['kode_kunjungan_ranap'] = $kunjunganRanap->kode;
        }
        if ($kunjunganAsal) {
            $data['kunjungan_asal_id'] = $kunjunganAsal->id;
            $data['kode_kunjungan_asal'] = $kunjunganAsal->kode;
        }
        if ($this->antrian) {
            $data['antrian_id'] = $this->antrian->id;
            $data['kode_kunjungan_asal'] = $data['kode_kunjungan_asal'] ?? $this->antrian->kodebooking;
        }

        // Pastikan hanya ada 1 SPRI per episode (cek ulang sebelum create)
        if (!$this->spri) {
            $this->spri = SuratPerintahRawatInap::query()
                ->when($kunjunganRanap?->id, fn($q) => $q->where('kunjungan_ranap_id', $kunjunganRanap->id))
                ->when($kunjunganAsal?->id, fn($q) => $q->orWhere('kunjungan_asal_id', $kunjunganAsal->id))
                ->first();
        }

        if ($this->spri) {
            $this->spri->update($data);
        } else {
            $this->spri = SuratPerintahRawatInap::create($data);
        }

        $this->pendingLinkFromAsal = false;
        $this->showModal = false;

        flash('Surat Perintah Rawat Inap (' . $this->spri->kode_rm . ') berhasil disimpan.', 'success');
        $this->dispatch('refreshPage');
    }

    public function hapusSpri(): void
    {
        if ($this->spri) {
            $this->spri->delete();
            $this->spri = null;
            $this->prefillDefaults();
            $this->showModal = false;
            flash('Surat Perintah Rawat Inap berhasil dihapus.', 'warning');
            $this->dispatch('refreshPage');
        }
    }

    public function render()
    {
        return view('livewire.ranap.modal-spri');
    }
}
