<?php

namespace App\Livewire\Igd;

use App\Http\Controllers\VclaimController;
use App\Models\AsesmenIgd;
use App\Models\Dokter;
use App\Models\ResumeMedisIgd;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalResumeMedisIgd extends Component
{
    use WithActionNotification;

    public $kunjungan;
    public $resume;
    public $dokters = [];
    public $showModal = false;

    public $tgl_pemeriksaan;
    public $anamnesa;
    public $pemeriksaan_fisik;
    public $diagnosa;

    // ICD-10 (Primer & Sekunder) & ICD-9 Procedure (pencarian VClaim BPJS + x-search-table)
    public $icd = [];
    public $icd1;
    public $icd2 = [];
    public $icd9 = [];

    public $searchingIcd1 = false;
    public $searchingIcd2 = [];
    public $icd2Results = [];
    public $searchingIcd9 = [];
    public $icd9Results = [];

    public $therapie_masuk;
    public $tgl_masuk;
    public $keterangan;
    public $tanggal_ttd;
    public $dokter;

    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
        $this->dokters = Dokter::orderBy('nama')->pluck('nama', 'nama')->toArray();

        $this->resume = Schema::hasTable('resume_medis_igds')
            ? ResumeMedisIgd::where('kunjungan_id', $kunjungan->id)->first()
            : null;

        if ($this->resume) {
            $this->tgl_pemeriksaan = $this->resume->tgl_pemeriksaan?->format('Y-m-d');
            $this->anamnesa = $this->resume->anamnesa;
            $this->pemeriksaan_fisik = $this->resume->pemeriksaan_fisik;
            $this->diagnosa = $this->resume->diagnosa;

            $icd10List = $this->resume->kode_icd_x
                ? array_values(array_filter(explode(';', $this->resume->kode_icd_x)))
                : [];
            $this->icd1 = $icd10List[0] ?? null;
            $this->icd2 = count($icd10List) > 1 ? array_slice($icd10List, 1) : [''];

            $this->icd9 = $this->resume->kode_icd_9_cm
                ? array_values(array_filter(explode(';', $this->resume->kode_icd_9_cm)))
                : [''];

            $this->therapie_masuk = $this->resume->therapie_masuk;
            $this->tgl_masuk = $this->resume->tgl_masuk?->format('Y-m-d');
            $this->keterangan = $this->resume->keterangan;
            $this->tanggal_ttd = $this->resume->tanggal_ttd?->format('Y-m-d') ?? now()->format('Y-m-d');
            $this->dokter = $this->resume->dokter;
        } else {
            $tglMasuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d')
                : now()->format('Y-m-d');

            $this->tgl_masuk = $tglMasuk;
            $this->tgl_pemeriksaan = $tglMasuk;
            $this->tanggal_ttd = now()->format('Y-m-d');
            $this->dokter = $kunjungan->dokters?->nama;
            $this->icd2 = [''];
            $this->icd9 = [''];

            // Pre-fill dari Asesmen Awal Medis IGD (RM3-IGD) bila tersedia
            if (Schema::hasTable('asesmen_igds')) {
                $asesmen = AsesmenIgd::where('kunjungan_id', $kunjungan->id)->first();
                if ($asesmen) {
                    $this->anamnesa = trim(implode("\n", array_filter([
                        $asesmen->keluhan_utama,
                        $asesmen->subjektif,
                    ])));

                    $ttvParts = array_filter([
                        $asesmen->tekanan_darah ? "TD: {$asesmen->tekanan_darah} mmHg" : null,
                        $asesmen->nadi ? "Nadi: {$asesmen->nadi} x/mnt" : null,
                        $asesmen->pernafasan ? "RR: {$asesmen->pernafasan} x/mnt" : null,
                        $asesmen->suhu ? "Suhu: {$asesmen->suhu} °C" : null,
                        $asesmen->spo2 ? "SpO2: {$asesmen->spo2}%" : null,
                    ]);
                    $this->pemeriksaan_fisik = trim(implode("\n", array_filter([
                        !empty($ttvParts) ? implode(', ', $ttvParts) : null,
                        $asesmen->objektif,
                        $asesmen->pemeriksaan_fisik_catatan,
                    ])));

                    $this->diagnosa = $asesmen->diagnosa_kerja;
                    $this->therapie_masuk = trim(implode("\n", array_filter([
                        $asesmen->instruksi,
                        $asesmen->terapi_pulang ? "Terapi Pulang: {$asesmen->terapi_pulang}" : null,
                    ])));
                    if ($asesmen->dokter_jaga) {
                        $this->dokter = $asesmen->dokter_jaga;
                    }
                }
            }
        }
    }

    public function pilihDiagnosaIcd($item)
    {
        $this->icd1 = $item['nama'];
        $this->searchingIcd1 = false;
        $this->icd = [];
        $this->resetValidation('icd1');
    }

    public function cariDiagnosaIcd()
    {
        $keyword = trim((string) $this->icd1);
        $this->resetValidation('icd1');

        if ($keyword === '') {
            $this->icd = [];
            $this->searchingIcd1 = false;
            return;
        }

        if (mb_strlen($keyword) < 3) {
            $this->icd = [];
            $this->searchingIcd1 = false;
            $this->addError('icd1', 'Masukkan minimal 3 huruf untuk mencari ICD-10.');
            return;
        }

        $this->searchingIcd1 = true;
        $this->icd = [];
        try {
            $api = new VclaimController();
            $request = new Request([
                'diagnosa' => $keyword,
            ]);
            $res = $api->ref_diagnosa($request);
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->diagnosa ?? []) as $value) {
                    $this->icd[] = [
                        'kode' => $value->kode,
                        'nama' => $value->nama,
                    ];
                }
                $this->searchingIcd1 = !empty($this->icd);
                if (empty($this->icd)) {
                    $this->addError('icd1', 'ICD-10 tidak ditemukan. Periksa kembali kode atau nama diagnosis.');
                }
            } else {
                $this->searchingIcd1 = false;
                $this->addError('icd1', $res->metadata->message ?? 'Pencarian ICD-10 gagal.');
                return flash($res->metadata->message ?? 'Pencarian ICD-10 gagal.', 'danger');
            }
        } catch (\Throwable $th) {
            $this->icd = [];
            $this->searchingIcd1 = false;
            $this->addError('icd1', 'Pencarian ICD-10 gagal. Silakan coba lagi.');
            return flash($th->getMessage(), 'danger');
        }
    }

    public function cariDiagnosaIcd2($index)
    {
        $keyword = trim((string) ($this->icd2[$index] ?? ''));
        $errorKey = "icd2.{$index}";
        $this->resetValidation($errorKey);

        if ($keyword === '') {
            $this->icd2Results[$index] = [];
            $this->searchingIcd2[$index] = false;
            return;
        }

        if (mb_strlen($keyword) < 3) {
            $this->icd2Results[$index] = [];
            $this->searchingIcd2[$index] = false;
            $this->addError($errorKey, 'Masukkan minimal 3 huruf untuk mencari ICD-10.');
            return;
        }

        $this->searchingIcd2[$index] = true;
        $this->icd2Results[$index] = [];
        try {
            $api = new VclaimController();
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->diagnosa ?? []) as $diagnosis) {
                    $this->icd2Results[$index][] = [
                        'kode' => $diagnosis->kode,
                        'nama' => $diagnosis->nama,
                    ];
                }
                $this->searchingIcd2[$index] = !empty($this->icd2Results[$index]);
                if (empty($this->icd2Results[$index])) {
                    $this->addError($errorKey, 'ICD-10 tidak ditemukan. Periksa kembali kode atau nama diagnosis.');
                }
            } else {
                $this->searchingIcd2[$index] = false;
                $this->addError($errorKey, $res->metadata->message ?? 'Pencarian ICD-10 gagal.');
            }
        } catch (\Throwable $th) {
            $this->icd2Results[$index] = [];
            $this->searchingIcd2[$index] = false;
            $this->addError($errorKey, 'Pencarian ICD-10 gagal. Silakan coba lagi.');
            return flash($th->getMessage(), 'danger');
        }
    }

    public function pilihDiagnosaIcd2($item, $index)
    {
        $this->icd2[$index] = $item['nama'];
        $this->searchingIcd2[$index] = false;
        $this->icd2Results[$index] = [];
        $this->resetValidation("icd2.{$index}");
    }

    public function addIcd2()
    {
        $this->icd2[] = '';
    }

    public function removeIcd2($index)
    {
        unset($this->icd2[$index]);
        $this->icd2 = array_values($this->icd2);
        $this->searchingIcd2 = [];
        $this->icd2Results = [];
        $this->resetValidation();
    }

    public function cariProsedurIcd9($index)
    {
        $keyword = trim((string) ($this->icd9[$index] ?? ''));
        $errorKey = "icd9.{$index}";
        $this->resetValidation($errorKey);

        if ($keyword === '') {
            $this->icd9Results[$index] = [];
            $this->searchingIcd9[$index] = false;
            return;
        }

        if (mb_strlen($keyword) < 3) {
            $this->icd9Results[$index] = [];
            $this->searchingIcd9[$index] = false;
            $this->addError($errorKey, 'Masukkan minimal 3 huruf untuk mencari prosedur ICD-9.');
            return;
        }

        $this->searchingIcd9[$index] = true;
        $this->icd9Results[$index] = [];
        try {
            $api = new VclaimController();
            $res = $api->ref_procedure(new Request(['procedure' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                foreach (($res->response->procedure ?? []) as $procedure) {
                    $this->icd9Results[$index][] = [
                        'kode' => $procedure->kode,
                        'nama' => $procedure->nama,
                    ];
                }
                $this->searchingIcd9[$index] = !empty($this->icd9Results[$index]);
                if (empty($this->icd9Results[$index])) {
                    $this->addError($errorKey, 'Prosedur ICD-9 tidak ditemukan. Periksa kembali kode atau nama prosedur.');
                }
            } else {
                $this->searchingIcd9[$index] = false;
                $this->addError($errorKey, $res->metadata->message ?? 'Pencarian prosedur ICD-9 gagal.');
            }
        } catch (\Throwable $th) {
            $this->icd9Results[$index] = [];
            $this->searchingIcd9[$index] = false;
            $this->addError($errorKey, 'Pencarian prosedur ICD-9 gagal. Silakan coba lagi.');
            return flash($th->getMessage(), 'danger');
        }
    }

    public function pilihProsedurIcd9($item, $index)
    {
        $this->icd9[$index] = $item['nama'];
        $this->searchingIcd9[$index] = false;
        $this->icd9Results[$index] = [];
        $this->resetValidation("icd9.{$index}");
    }

    public function addIcd9()
    {
        $this->icd9[] = '';
    }

    public function removeIcd9($index)
    {
        unset($this->icd9[$index]);
        $this->icd9 = array_values($this->icd9);
        $this->searchingIcd9 = [];
        $this->icd9Results = [];
        $this->resetValidation();
    }

    public function bukaModal()
    {
        $this->showModal = true;
    }

    public function tutupModal()
    {
        $this->showModal = false;
    }

    public function simpanResumeMedis()
    {
        if (!Schema::hasTable('resume_medis_igds')) {
            return $this->notifyError('Tabel resume_medis_igds belum dimigrasi. Silakan jalankan: php artisan migrate');
        }

        $icd10Filtered = array_values(array_filter(
            array_merge([$this->icd1], $this->icd2 ?? []),
            fn ($v) => trim((string) $v) !== ''
        ));
        $icd9Filtered = array_values(array_filter(
            $this->icd9 ?? [],
            fn ($v) => trim((string) $v) !== ''
        ));

        try {
            $this->resume = ResumeMedisIgd::updateOrCreate(
                ['kunjungan_id' => $this->kunjungan->id],
                [
                    'kodekunjungan' => $this->kunjungan->kode,
                    'tgl_pemeriksaan' => $this->tgl_pemeriksaan ?: null,
                    'anamnesa' => $this->anamnesa,
                    'pemeriksaan_fisik' => $this->pemeriksaan_fisik,
                    'diagnosa' => $this->diagnosa,
                    'kode_icd_x' => implode(';', $icd10Filtered),
                    'kode_icd_9_cm' => implode(';', $icd9Filtered),
                    'therapie_masuk' => $this->therapie_masuk,
                    'tgl_masuk' => $this->tgl_masuk ?: null,
                    'keterangan' => $this->keterangan,
                    'tanggal_ttd' => $this->tanggal_ttd ?: now()->format('Y-m-d'),
                    'dokter' => $this->dokter,
                    'pic' => Auth::user()?->name,
                    'user' => Auth::id(),
                ]
            );
        } catch (\Throwable $e) {
            return $this->notifyError('Gagal menyimpan Resume Medis IGD (RM8-IGD): ' . $e->getMessage());
        }

        $this->showModal = false;
        $this->dispatch('refreshPage');
        return $this->notifySuccess('Data Resume Medis IGD (RM8-IGD) berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.igd.modal-resume-medis-igd');
    }
}
