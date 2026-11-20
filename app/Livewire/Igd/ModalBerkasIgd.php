<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use App\Models\SuratPerintahRawatInap;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalBerkasIgd extends Component
{
    public $kunjungan;

    #[On('refreshPage')]
    public function refreshComponent()
    {
        // Trigger re-render
    }

    public function placeholder()
    {
        return view('components.placeholder.placeholder-text');
    }

    private function resolveKunjunganIgd(): ?Kunjungan
    {
        if (!$this->kunjungan) {
            return null;
        }

        $relations = [
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'observasiigds',
            'dischargeplanningigd',
            'resumemedisigd',
            'units',
        ];

        $current = Kunjungan::with($relations)->find($this->kunjungan->id ?? $this->kunjungan);
        if (!$current) {
            return null;
        }

        // Jika kunjungan saat ini adalah kunjungan IGD atau sudah memiliki data berkas IGD
        if ($this->isKunjunganIgd($current)) {
            return $current;
        }

        // Jika kunjungan saat ini adalah Rawat Inap, cari kunjungan IGD asal dalam 1 episode
        // 1. Cek via SuratPerintahRawatInap (kunjungan_ranap_id -> kunjungan_asal_id)
        if (Schema::hasTable('surat_perintah_rawat_inaps')) {
            $spri = SuratPerintahRawatInap::where('kunjungan_ranap_id', $current->id)->first();
            if ($spri?->kunjungan_asal_id) {
                $asal = Kunjungan::with($relations)->find($spri->kunjungan_asal_id);
                if ($asal && $this->isKunjunganIgd($asal)) {
                    return $asal;
                }
            }
        }

        // 2. Cek via kode_transfer (kunjungan IGD memiliki kode_transfer = kode kunjungan ranap)
        if ($current->kode) {
            $asal = Kunjungan::with($relations)->where('kode_transfer', $current->kode)->first();
            if ($asal && $this->isKunjunganIgd($asal)) {
                return $asal;
            }
        }

        // 3. Cek via norm & counter yang sama (1 episode)
        if ($current->norm && $current->counter) {
            $kandidats = Kunjungan::with($relations)
                ->where('norm', $current->norm)
                ->where('counter', $current->counter)
                ->where('id', '!=', $current->id)
                ->orderBy('id')
                ->get();

            foreach ($kandidats as $kandidat) {
                if ($this->isKunjunganIgd($kandidat)) {
                    return $kandidat;
                }
            }
        }

        return null;
    }

    private function isKunjunganIgd(Kunjungan $kunjungan): bool
    {
        if (
            $kunjungan->triaseigd ||
            $kunjungan->asesmenigd ||
            $kunjungan->asesmenkeperawatanigd ||
            $kunjungan->observasiigds->isNotEmpty() ||
            $kunjungan->dischargeplanningigd ||
            $kunjungan->resumemedisigd
        ) {
            return true;
        }

        if (
            strtoupper((string) $kunjungan->jeniskunjungan) === 'IGD' ||
            strtoupper((string) $kunjungan->unit) === 'IGD' ||
            str_contains(strtoupper((string) $kunjungan->kode), 'IGD') ||
            strtoupper((string) $kunjungan->units?->jenis) === 'IGD'
        ) {
            return true;
        }

        return false;
    }

    private function buildBerkasList(?Kunjungan $kunjunganIgd): array
    {
        if (!$kunjunganIgd) {
            return [];
        }

        $triase = $kunjunganIgd->triaseigd;
        $asesmenMedis = $kunjunganIgd->asesmenigd;
        $asesmenMedisFilled = (bool) ($asesmenMedis?->jam_asesmen || $asesmenMedis?->keluhan_utama);
        $asesmenKep = $kunjunganIgd->asesmenkeperawatanigd;
        $observasis = $kunjunganIgd->observasiigds;
        $discharge = $kunjunganIgd->dischargeplanningigd;
        $resume = $kunjunganIgd->resumemedisigd;
        $spri = $kunjunganIgd->spri_episode;

        return [
            [
                'no' => 1,
                'kode' => 'RM2-IGD',
                'nama' => 'Triase Gawat Darurat',
                'sudah' => (bool) $triase,
                'keterangan' => $triase
                    ? $this->formatInfoPengisian($triase->updated_at, $triase->pic ?? null)
                    : 'Belum ada data triase yang diisi.',
                'url' => route('print.triase.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 2,
                'kode' => 'RM3-IGD',
                'nama' => 'Asesmen Awal Medis IGD',
                'sudah' => $asesmenMedisFilled,
                'keterangan' => $asesmenMedisFilled
                    ? $this->formatInfoPengisian($asesmenMedis->updated_at, $asesmenMedis->pic ?? null)
                    : 'Belum ada data asesmen awal medis yang diisi.',
                'url' => route('print.asesmen.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 3,
                'kode' => 'Askep IGD',
                'nama' => 'Asesmen Keperawatan IGD',
                'sudah' => (bool) $asesmenKep,
                'keterangan' => $asesmenKep
                    ? $this->formatInfoPengisian($asesmenKep->updated_at, $asesmenKep->pic ?? null)
                    : 'Belum ada data asesmen keperawatan yang diisi.',
                'url' => route('print.asesmen.keperawatan.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 4,
                'kode' => 'RM6-IGD',
                'nama' => 'Observasi IGD',
                'sudah' => $observasis->isNotEmpty(),
                'keterangan' => $observasis->isNotEmpty()
                    ? $observasis->count() . ' catatan observasi (' . $this->formatInfoPengisian($observasis->last()->updated_at, $observasis->last()->pic ?? null) . ')'
                    : 'Belum ada catatan observasi IGD.',
                'url' => route('print.observasi.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 5,
                'kode' => 'RM7-IGD',
                'nama' => 'Discharge Planning IGD',
                'sudah' => (bool) $discharge,
                'keterangan' => $discharge
                    ? $this->formatInfoPengisian($discharge->updated_at, $discharge->pic ?? null)
                    : 'Belum ada data discharge planning yang diisi.',
                'url' => route('print.discharge.planning.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 6,
                'kode' => 'RM8-IGD',
                'nama' => 'Resume Medis IGD',
                'sudah' => (bool) $resume,
                'keterangan' => $resume
                    ? $this->formatInfoPengisian($resume->updated_at, $resume->pic ?? null)
                    : 'Belum ada data resume medis IGD yang diisi.',
                'url' => route('print.resume.medis.igd', $kunjunganIgd->kode),
            ],
            [
                'no' => 7,
                'kode' => $spri?->kode_rm ?: 'SPRI',
                'nama' => 'Surat Perintah Rawat Inap (SPRI)',
                'sudah' => (bool) $spri,
                'keterangan' => $spri
                    ? ($spri->no_surat ? 'No: ' . $spri->no_surat . ' — ' : '') . $this->formatInfoPengisian($spri->updated_at, $spri->pic ?? null)
                    : 'Belum ada Surat Perintah Rawat Inap yang diisi.',
                'url' => $spri ? route('print.spri.ranap', $spri->id) : null,
            ],
        ];
    }

    private function formatInfoPengisian($updatedAt, ?string $pic = null): string
    {
        $parts = [];
        if ($updatedAt) {
            $parts[] = 'Diperbarui ' . \Carbon\Carbon::parse($updatedAt)->format('d/m/Y H:i');
        }
        if ($pic) {
            $parts[] = 'oleh ' . $pic;
        }

        return $parts ? implode(' ', $parts) : 'Sudah diisi';
    }

    public function render()
    {
        $kunjunganIgd = $this->resolveKunjunganIgd();
        $berkasList = $this->buildBerkasList($kunjunganIgd);
        $isRanapEpisode = $kunjunganIgd && $this->kunjungan && ($kunjunganIgd->id !== ($this->kunjungan->id ?? $this->kunjungan));

        return view('livewire.igd.modal-berkas-igd', compact('kunjunganIgd', 'berkasList', 'isRanapEpisode'));
    }
}
