<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\CondititionController;
use App\Http\Controllers\EncounterController;
use App\Http\Controllers\PatientController;
use App\Models\AsesmenRajal;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Services\SatusehatRajalBundleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class EncounterIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $tanggalperiksa;

    public $search = '';

    public $jenisPelayanan = '';

    public $filterSync = '';

    // Modal Kirim Encounter
    public $showSendModal = false;

    public $modalKunjunganSearch = '';

    public $selectedKode = '';

    public $modalPasienNama = '';

    public $modalNorm = '';

    public $modalJenisLabel = '';

    public $modalOrganizationId = '';

    public $modalPatientId = '';

    public $modalPractitionerId = '';

    public $modalPractitionerName = '';

    public $modalLocationId = '';

    public $modalLocationName = '';

    public $modalClassCode = 'AMB';

    public $modalEncounterStatus = 'arrived';

    public $modalStart = '';

    public $modalSendMode = 'bundle'; // 'bundle' | 'encounter'

    public $modalHasEncounter = false;

    // Ringkasan & Isian Asesmen Rajal untuk Bundle SatuSehat
    public $rajalKeluhanUtama = '';

    public $rajalKeluhanUtamaSnomedCode = '';

    public $rajalKeluhanUtamaSnomedTerm = '';

    public $rajalKeluhanPenyertaSnomedCode = '';

    public $rajalKeluhanPenyertaSnomedTerm = '';

    public $rajalRiwayatPenyakit = '';

    public $rajalRiwayatPenyakitSnomedCode = '';

    public $rajalRiwayatPenyakitSnomedTerm = '';

    public $rajalRiwayatAlergi = '';

    public $rajalRiwayatPengobatan = '';

    public $rajalStatusPsikologi = '';

    public $rajalTingkatKesadaran = '';

    public $rajalSistole = '';

    public $rajalDistole = '';

    public $rajalDenyutJantung = '';

    public $rajalPernapasan = '';

    public $rajalSuhu = '';

    public $rajalSpo2 = '';

    public $rajalBeratBadan = '';

    public $rajalTinggiBadan = '';

    public $rajalPemeriksaanFisik = '';

    public $rajalIcd1 = '';

    public $rajalIcd1Text = '';

    public $rajalIcd2 = '';

    public $rajalIcd2Text = '';

    public $rajalRasionalKlinis = '';

    public $rajalPrognosis = '';

    public $rajalPrognosisSnomedCode = '';

    public $rajalPrognosisSnomedTerm = '';

    public $rajalIcd9 = '';

    public $rajalIcd9Text = '';

    public $rajalRencanaMedis = '';

    public $rajalTindakanMedis = '';

    public $rajalInstruksiMedis = '';

    public $rajalEdukasi = '';

    public $rajalWaktuPulang = '';

    public $rajalCaraPulang = '';

    public $rajalKondisiSaatKeluar = '';

    public $rajalStats = [
        'diagnosas' => 0,
        'layanans_icd9' => 0,
        'penunjang' => 0,
        'obat_kfa' => 0,
        'has_asesmen' => false,
    ];

    public function mount(Request $request)
    {
        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
        $this->jenisPelayanan = $request->jenis ?? '';
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTanggalperiksa()
    {
        $this->resetPage();
    }

    public function updatingJenisPelayanan()
    {
        $this->resetPage();
    }

    public function updatingFilterSync()
    {
        $this->resetPage();
    }

    public function setJenisPelayanan(string $jenis = '')
    {
        $this->jenisPelayanan = $this->jenisPelayanan === $jenis ? '' : $jenis;
        $this->resetPage();
    }

    public function setHariIni()
    {
        $this->tanggalperiksa = now()->format('Y-m-d');
        $this->resetPage();
    }

    public function clearTanggal()
    {
        $this->tanggalperiksa = '';
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['search', 'jenisPelayanan', 'filterSync']);
        $this->tanggalperiksa = now()->format('Y-m-d');
        $this->resetPage();
    }

    public function caritanggal()
    {
        $this->resetPage();
    }

    public function render()
    {
        $baseQuery = Kunjungan::query()->where('status', '!=', 99);

        $searchTerm = trim((string) $this->search);
        if ($searchTerm !== '') {
            $like = '%'.$searchTerm.'%';
            $baseQuery->where(function ($query) use ($like) {
                $query->where('kode', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like)
                    ->orWhere('sep', 'like', $like)
                    ->orWhereHas('pasien', function ($pasienQuery) use ($like) {
                        $pasienQuery->where('nik', 'like', $like);
                    });
            });
        }

        if (! empty($this->tanggalperiksa)) {
            $tanggal = $this->tanggalperiksa;
            $baseQuery->where(function ($query) use ($tanggal) {
                $query->whereDate('tgl_masuk', $tanggal)
                    ->orWhere(function ($ranapQuery) use ($tanggal) {
                        $ranapQuery->where('jeniskunjungan', 6)
                            ->whereDate('tgl_masuk', '<=', $tanggal)
                            ->where(function ($pulangQuery) use ($tanggal) {
                                $pulangQuery->whereDate('tgl_pulang', '>=', $tanggal)
                                    ->orWhere(function ($aktifQuery) {
                                        $aktifQuery->whereNull('tgl_pulang')
                                            ->where('status', 1);
                                    });
                            });
                    });
            });
        }

        if ($this->filterSync === 'synced') {
            $baseQuery->whereNotNull('idencounter')->where('idencounter', '!=', '');
        } elseif ($this->filterSync === 'unsynced') {
            $baseQuery->where(function ($query) {
                $query->whereNull('idencounter')->orWhere('idencounter', '');
            });
        }

        $summary = (clone $baseQuery)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(CASE WHEN jeniskunjungan IN (1, 2, 3, 4) THEN 1 ELSE 0 END), 0) as rajal')
            ->selectRaw('COALESCE(SUM(CASE WHEN jeniskunjungan = 6 THEN 1 ELSE 0 END), 0) as ranap')
            ->selectRaw('COALESCE(SUM(CASE WHEN jeniskunjungan = 5 THEN 1 ELSE 0 END), 0) as igd')
            ->first();

        $listQuery = (clone $baseQuery)
            ->with(['pasien', 'dokters', 'units', 'asesmenrajal', 'diagnosas', 'antrian', 'jaminans']);

        if ($this->jenisPelayanan === 'rajal') {
            $listQuery->whereIn('jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($this->jenisPelayanan === 'ranap') {
            $listQuery->where('jeniskunjungan', 6);
        } elseif ($this->jenisPelayanan === 'igd') {
            $listQuery->where('jeniskunjungan', 5);
        }

        $kunjungans = $listQuery
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id')
            ->paginate(25);

        $modalKunjungans = collect();
        if ($this->showSendModal && $this->selectedKode === '') {
            $modalSearch = trim((string) $this->modalKunjunganSearch);
            $modalQuery = Kunjungan::with(['pasien', 'dokters', 'units', 'asesmenrajal'])
                ->where('status', '!=', 99)
                ->where(function ($q) {
                    $q->whereNull('idencounter')
                        ->orWhere('idencounter', '')
                        ->orWhereIn('jeniskunjungan', [1, 2, 3, 4]);
                });

            if ($modalSearch !== '') {
                $likeModal = '%'.$modalSearch.'%';
                $modalQuery->where(function ($q) use ($likeModal) {
                    $q->where('kode', 'like', $likeModal)
                        ->orWhere('norm', 'like', $likeModal)
                        ->orWhere('nama', 'like', $likeModal);
                });
            }

            $modalKunjungans = $modalQuery
                ->orderByRaw('CASE WHEN idencounter IS NULL OR idencounter = "" THEN 0 ELSE 1 END')
                ->orderByDesc('tgl_masuk')
                ->limit(15)
                ->get();
        }

        return view('livewire.satusehat.encounter-index', compact('kunjungans', 'summary', 'modalKunjungans'))
            ->title('Encounter SatuSehat');
    }

    protected function resetModalFields(): void
    {
        $this->reset([
            'selectedKode',
            'modalPasienNama',
            'modalNorm',
            'modalJenisLabel',
            'modalOrganizationId',
            'modalPatientId',
            'modalPractitionerId',
            'modalPractitionerName',
            'modalLocationId',
            'modalLocationName',
            'modalStart',
            'modalHasEncounter',
            'rajalKeluhanUtama',
            'rajalKeluhanUtamaSnomedCode',
            'rajalKeluhanUtamaSnomedTerm',
            'rajalKeluhanPenyertaSnomedCode',
            'rajalKeluhanPenyertaSnomedTerm',
            'rajalRiwayatPenyakit',
            'rajalRiwayatPenyakitSnomedCode',
            'rajalRiwayatPenyakitSnomedTerm',
            'rajalRiwayatAlergi',
            'rajalRiwayatPengobatan',
            'rajalStatusPsikologi',
            'rajalTingkatKesadaran',
            'rajalSistole',
            'rajalDistole',
            'rajalDenyutJantung',
            'rajalPernapasan',
            'rajalSuhu',
            'rajalSpo2',
            'rajalBeratBadan',
            'rajalTinggiBadan',
            'rajalPemeriksaanFisik',
            'rajalIcd1',
            'rajalIcd1Text',
            'rajalIcd2',
            'rajalIcd2Text',
            'rajalRasionalKlinis',
            'rajalPrognosis',
            'rajalPrognosisSnomedCode',
            'rajalPrognosisSnomedTerm',
            'rajalIcd9',
            'rajalIcd9Text',
            'rajalRencanaMedis',
            'rajalTindakanMedis',
            'rajalInstruksiMedis',
            'rajalEdukasi',
            'rajalWaktuPulang',
            'rajalCaraPulang',
            'rajalKondisiSaatKeluar',
        ]);
        $this->modalClassCode = 'AMB';
        $this->modalEncounterStatus = 'arrived';
        $this->modalSendMode = 'bundle';
        $this->rajalStats = [
            'diagnosas' => 0,
            'layanans_icd9' => 0,
            'penunjang' => 0,
            'obat_kfa' => 0,
            'has_asesmen' => false,
        ];
    }

    public function openSendModal(?string $kode = null): void
    {
        $this->resetValidation();
        $this->modalKunjunganSearch = '';
        $this->resetModalFields();
        $this->showSendModal = true;

        if ($kode) {
            $this->selectKunjunganForModal($kode);
        }
    }

    public function closeSendModal(): void
    {
        $this->showSendModal = false;
        $this->resetValidation();
    }

    public function clearSelectedKunjungan(): void
    {
        $this->resetModalFields();
        $this->resetValidation();
    }

    public function selectKunjunganForModal(string $kode): void
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'units',
            'dokters',
            'antrian',
            'asesmenrajal',
            'diagnosas',
            'layanans',
            'penunjangOrders',
            'resepfarmasidetails',
        ])->firstWhere('kode', $kode);
        if (! $kunjungan) {
            $this->notify('danger', 'Gagal', 'Data kunjungan tidak ditemukan.');

            return;
        }

        [$classCode, , $locationPrefix] = match ((string) $kunjungan->jeniskunjungan) {
            '5' => ['EMER', 'emergency', 'Lokasi IGD '],
            '6' => ['IMP', 'inpatient', 'Lokasi Rawat Inap '],
            default => ['AMB', 'ambulatory', 'Lokasi Poliklinik '],
        };

        $this->selectedKode = $kunjungan->kode;
        $this->modalNorm = $kunjungan->norm ?? '';
        $this->modalPasienNama = $kunjungan->pasien?->nama ?? $kunjungan->nama ?? '';
        $this->modalJenisLabel = match ((string) $kunjungan->jeniskunjungan) {
            '5' => 'IGD',
            '6' => 'Rawat Inap',
            default => 'Rawat Jalan',
        };
        $this->modalOrganizationId = $this->resolveOrganizationId();
        $this->modalPatientId = $kunjungan->pasien?->idpatient ?? '';
        $this->modalPractitionerId = $kunjungan->dokters?->idpractitioner ?? '';
        $this->modalPractitionerName = $kunjungan->dokters?->nama ?? '';
        $this->modalLocationId = $kunjungan->units?->idlocation ?? '';
        $this->modalLocationName = $kunjungan->units ? ($locationPrefix.$kunjungan->units->nama) : '';
        $this->modalClassCode = $classCode;
        $this->modalHasEncounter = ! empty($kunjungan->idencounter);
        $this->modalSendMode = $classCode === 'AMB' ? 'bundle' : 'encounter';
        $this->modalStart = $kunjungan->tgl_masuk
            ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i')
            : now()->format('Y-m-d\TH:i');

        $asesmen = $kunjungan->antrian
            ? AsesmenRajal::where('antrian_id', (string) $kunjungan->antrian->id)->first()
            : $kunjungan->asesmenrajal;
        if (! $asesmen) {
            $asesmen = $kunjungan->asesmenrajal;
        }

        $waktuPulang = $asesmen?->waktu_pulang ?? $kunjungan->tgl_pulang;
        $this->modalEncounterStatus = $waktuPulang ? 'finished' : ($this->modalHasEncounter ? 'in-progress' : 'arrived');

        $this->rajalKeluhanUtama = (string) ($asesmen?->keluhan_utama ?? '');
        $this->rajalKeluhanUtamaSnomedCode = (string) ($asesmen?->keluhan_utama_snomed_code ?? '');
        $this->rajalKeluhanUtamaSnomedTerm = (string) ($asesmen?->keluhan_utama_snomed_term ?? '');
        $this->rajalKeluhanPenyertaSnomedCode = (string) ($asesmen?->keluhan_penyerta_snomed_code ?? '');
        $this->rajalKeluhanPenyertaSnomedTerm = (string) ($asesmen?->keluhan_penyerta_snomed_term ?? '');
        $this->rajalRiwayatPenyakit = (string) ($asesmen?->riwayat_penyakit ?? '');
        $this->rajalRiwayatPenyakitSnomedCode = (string) ($asesmen?->riwayat_penyakit_snomed_code ?? '');
        $this->rajalRiwayatPenyakitSnomedTerm = (string) ($asesmen?->riwayat_penyakit_snomed_term ?? '');
        $this->rajalRiwayatAlergi = (string) ($asesmen?->riwayat_alergi ?? '');
        $this->rajalRiwayatPengobatan = (string) ($asesmen?->riwayat_pengobatan ?? '');
        $this->rajalStatusPsikologi = (string) ($asesmen?->status_psikologi ?? '');
        $this->rajalTingkatKesadaran = (string) ($asesmen?->tingkat_kesadaran ?? '');
        $this->rajalSistole = $asesmen?->sistole !== null ? (string) $asesmen->sistole : '';
        $this->rajalDistole = $asesmen?->distole !== null ? (string) $asesmen->distole : '';
        $this->rajalDenyutJantung = $asesmen?->denyut_jantung !== null ? (string) $asesmen->denyut_jantung : '';
        $this->rajalPernapasan = $asesmen?->pernapasan !== null ? (string) $asesmen->pernapasan : '';
        $this->rajalSuhu = $asesmen?->suhu !== null ? (string) $asesmen->suhu : '';
        $this->rajalSpo2 = $asesmen?->spo2 !== null ? (string) $asesmen->spo2 : '';
        $this->rajalBeratBadan = $asesmen?->berat_badan !== null ? (string) $asesmen->berat_badan : '';
        $this->rajalTinggiBadan = $asesmen?->tinggi_badan !== null ? (string) $asesmen->tinggi_badan : '';
        $this->rajalPemeriksaanFisik = (string) ($asesmen?->pemeriksaan_fisik_dokter ?: ($asesmen?->pemeriksaan_fisik_perawat ?? ''));

        [$primCode, $primName] = $this->resolvePrimaryDiagnosis($kunjungan);
        $this->rajalIcd1 = (string) ($asesmen?->icd1 ?: ($primCode ?? ''));
        $this->rajalIcd1Text = (string) ($asesmen?->idc1_text ?: ($primName ?? ''));
        $this->rajalIcd2 = (string) ($asesmen?->icd2 ?? '');
        $this->rajalIcd2Text = (string) ($asesmen?->icd2_text ?? '');
        $this->rajalRasionalKlinis = (string) ($asesmen?->rasional_klinis ?? '');
        $this->rajalPrognosis = (string) ($asesmen?->prognosis ?? '');
        $this->rajalPrognosisSnomedCode = (string) ($asesmen?->prognosis_snomed_code ?? '');
        $this->rajalPrognosisSnomedTerm = (string) ($asesmen?->prognosis_snomed_term ?? '');

        $firstLayIcd9 = $kunjungan->layanans->first(fn ($l) => ! empty($l->kode_icd9));
        $this->rajalIcd9 = (string) ($asesmen?->icd9 ?: ($firstLayIcd9?->kode_icd9 ?? ''));
        $this->rajalIcd9Text = (string) ($asesmen?->icd9_text ?: ($firstLayIcd9?->nama ?? ''));
        $this->rajalRencanaMedis = (string) ($asesmen?->rencana_medis ?? '');
        $this->rajalTindakanMedis = (string) ($asesmen?->tindakan_medis ?? '');
        $this->rajalInstruksiMedis = (string) ($asesmen?->instruksi_medis ?? '');
        $this->rajalEdukasi = (string) ($asesmen?->edukasi ?? '');
        $this->rajalWaktuPulang = $waktuPulang ? Carbon::parse($waktuPulang)->format('Y-m-d\TH:i') : '';
        $this->rajalCaraPulang = (string) ($asesmen?->cara_pulang ?? '');
        $this->rajalKondisiSaatKeluar = (string) ($asesmen?->kondisi_saat_keluar ?? '');

        $this->rajalStats = [
            'diagnosas' => $kunjungan->diagnosas->filter(fn ($d) => ! empty($d->kode_icd10))->count(),
            'layanans_icd9' => $kunjungan->layanans->filter(fn ($l) => ! empty($l->kode_icd9))->count(),
            'penunjang' => $kunjungan->penunjangOrders->count(),
            'obat_kfa' => $kunjungan->resepfarmasidetails->filter(fn ($r) => ! empty($r->kode_kfa))->count(),
            'has_asesmen' => $asesmen !== null,
        ];
    }

    public function submitSendEncounter(): void
    {
        $isRajalBundle = $this->modalClassCode === 'AMB' && $this->modalSendMode === 'bundle';

        $rules = [
            'selectedKode' => 'required|string',
            'modalOrganizationId' => 'required|string',
            'modalPatientId' => 'required|string',
            'modalPasienNama' => 'required|string',
            'modalPractitionerId' => 'required|string',
            'modalPractitionerName' => 'required|string',
            'modalLocationId' => 'required|string',
            'modalLocationName' => 'required|string',
            'modalClassCode' => 'required|in:AMB,IMP,EMER',
            'modalEncounterStatus' => 'required|in:arrived,triaged,in-progress,onleave,finished',
            'modalStart' => 'required|date',
        ];
        $messages = [
            'selectedKode.required' => 'Pilih kunjungan terlebih dahulu.',
            'modalOrganizationId.required' => 'Organization ID SatuSehat belum diisi.',
            'modalPatientId.required' => 'Patient ID SatuSehat belum tersedia pada data pasien.',
            'modalPractitionerId.required' => 'Practitioner ID SatuSehat belum tersedia pada data dokter.',
            'modalLocationId.required' => 'Location ID SatuSehat belum tersedia pada data unit.',
        ];

        if ($isRajalBundle) {
            $rules['rajalKeluhanUtama'] = 'required|string';
            $rules['rajalSistole'] = 'nullable|numeric';
            $rules['rajalDistole'] = 'nullable|numeric';
            $rules['rajalDenyutJantung'] = 'nullable|numeric';
            $rules['rajalPernapasan'] = 'nullable|numeric';
            $rules['rajalSuhu'] = 'nullable|numeric';
            $rules['rajalSpo2'] = 'nullable|numeric';
            $rules['rajalBeratBadan'] = 'nullable|numeric';
            $rules['rajalTinggiBadan'] = 'nullable|numeric';
            $messages['rajalKeluhanUtama.required'] = 'Keluhan utama wajib diisi untuk pengiriman Bundle Rawat Jalan.';
        }

        $this->validate($rules, $messages);

        try {
            $kunjungan = Kunjungan::with(['antrian', 'asesmenrajal'])->firstWhere('kode', $this->selectedKode);
            if (! $kunjungan) {
                $this->notify('danger', 'Gagal', 'Data kunjungan tidak ditemukan.');

                return;
            }

            if ($isRajalBundle) {
                $this->syncAsesmenRajalFromModal($kunjungan);

                $bundleService = new SatusehatRajalBundleService;
                $result = $bundleService->sendBundle($kunjungan->fresh());

                if ($result['ok']) {
                    $this->closeSendModal();
                    $this->notify('success', 'Berhasil', $result['message']);
                } else {
                    $this->notify('danger', 'Gagal', $result['message']);
                }

                return;
            }

            if ($kunjungan->idencounter) {
                $this->notify('warning', 'Informasi', 'Kunjungan sudah tersinkronisasi dengan SatuSehat.');

                return;
            }

            $classDisplay = match ($this->modalClassCode) {
                'EMER' => 'emergency',
                'IMP' => 'inpatient',
                default => 'ambulatory',
            };

            $request = new Request;
            $request['organization_id'] = trim($this->modalOrganizationId);
            $request['patient_id'] = trim($this->modalPatientId);
            $request['patient_name'] = trim($this->modalPasienNama);
            $request['practitioner_id'] = trim($this->modalPractitionerId);
            $request['practitioner_name'] = trim($this->modalPractitionerName);
            $request['location_id'] = trim($this->modalLocationId);
            $request['location_name'] = trim($this->modalLocationName);
            $request['encounter_id'] = $kunjungan->kode;
            $request['class_code'] = $this->modalClassCode;
            $request['class_display'] = $classDisplay;
            $request['status'] = $this->modalEncounterStatus;
            $request['start'] = Carbon::parse($this->modalStart)->toIso8601String();

            $api = new EncounterController;
            $res = $api->encounter_create($request);
            if (($res->metadata->code ?? null) == 200) {
                $kunjungan->update([
                    'idencounter' => $res->response->id,
                ]);
                $this->closeSendModal();
                $this->notify('success', 'Berhasil', $res->metadata->message ?? 'Encounter berhasil dikirim ke SatuSehat.');
            } else {
                $this->notify('danger', 'Gagal', $res->metadata->message ?? 'Gagal mengirim Encounter ke SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Terjadi kesalahan saat mengirim ke SatuSehat: '.$e->getMessage());
        }
    }

    protected function syncAsesmenRajalFromModal(Kunjungan $kunjungan): void
    {
        $asesmen = $kunjungan->antrian
            ? AsesmenRajal::where('antrian_id', (string) $kunjungan->antrian->id)->first()
            : $kunjungan->asesmenrajal;
        if (! $asesmen) {
            $asesmen = $kunjungan->asesmenrajal;
        }

        $bmi = null;
        if (is_numeric($this->rajalBeratBadan) && is_numeric($this->rajalTinggiBadan) && (float) $this->rajalTinggiBadan > 0) {
            $tinggiM = (float) $this->rajalTinggiBadan / 100;
            $bmi = number_format((float) $this->rajalBeratBadan / ($tinggiM * $tinggiM), 2, '.', '');
        }

        $payload = [
            'kunjungan_id' => (string) $kunjungan->id,
            'kodekunjungan' => (string) $kunjungan->kode,
            'antrian_id' => $kunjungan->antrian?->id ?? $asesmen?->antrian_id ?? null,
            'kodebooking' => (string) ($kunjungan->antrian?->kodebooking ?? $kunjungan->kode),
            'counter' => (string) ($kunjungan->counter ?? 1),
            'norm' => (string) $kunjungan->norm,
            'nama' => (string) $kunjungan->nama,
            'tgl_lahir' => (string) ($kunjungan->tgl_lahir ?? '1990-01-01'),
            'gender' => (string) ($kunjungan->gender ?? 'L'),
            'keluhan_utama' => $this->rajalKeluhanUtama ?: null,
            'keluhan_utama_snomed_code' => $this->rajalKeluhanUtamaSnomedCode ?: null,
            'keluhan_utama_snomed_term' => $this->rajalKeluhanUtamaSnomedTerm ?: null,
            'keluhan_penyerta_snomed_code' => $this->rajalKeluhanPenyertaSnomedCode ?: null,
            'keluhan_penyerta_snomed_term' => $this->rajalKeluhanPenyertaSnomedTerm ?: null,
            'riwayat_penyakit' => $this->rajalRiwayatPenyakit ?: null,
            'riwayat_penyakit_snomed_code' => $this->rajalRiwayatPenyakitSnomedCode ?: null,
            'riwayat_penyakit_snomed_term' => $this->rajalRiwayatPenyakitSnomedTerm ?: null,
            'riwayat_alergi' => $this->rajalRiwayatAlergi ?: null,
            'riwayat_pengobatan' => $this->rajalRiwayatPengobatan ?: null,
            'status_psikologi' => $this->rajalStatusPsikologi ?: null,
            'tingkat_kesadaran' => $this->rajalTingkatKesadaran ?: null,
            'sistole' => $this->rajalSistole !== '' ? $this->rajalSistole : null,
            'distole' => $this->rajalDistole !== '' ? $this->rajalDistole : null,
            'denyut_jantung' => $this->rajalDenyutJantung !== '' ? $this->rajalDenyutJantung : null,
            'pernapasan' => $this->rajalPernapasan !== '' ? $this->rajalPernapasan : null,
            'suhu' => $this->rajalSuhu !== '' ? $this->rajalSuhu : null,
            'spo2' => $this->rajalSpo2 !== '' ? (float) $this->rajalSpo2 : null,
            'berat_badan' => $this->rajalBeratBadan !== '' ? $this->rajalBeratBadan : null,
            'tinggi_badan' => $this->rajalTinggiBadan !== '' ? $this->rajalTinggiBadan : null,
            'bmi' => $bmi,
            'pemeriksaan_fisik_dokter' => $this->rajalPemeriksaanFisik ?: null,
            'icd1' => $this->rajalIcd1 ?: null,
            'idc1_text' => $this->rajalIcd1Text ?: null,
            'icd2' => $this->rajalIcd2 ?: null,
            'icd2_text' => $this->rajalIcd2Text ?: null,
            'rasional_klinis' => $this->rajalRasionalKlinis ?: null,
            'prognosis' => $this->rajalPrognosis ?: null,
            'prognosis_snomed_code' => $this->rajalPrognosisSnomedCode ?: null,
            'prognosis_snomed_term' => $this->rajalPrognosisSnomedTerm ?: null,
            'icd9' => $this->rajalIcd9 ?: null,
            'icd9_text' => $this->rajalIcd9Text ?: null,
            'rencana_medis' => $this->rajalRencanaMedis ?: null,
            'tindakan_medis' => $this->rajalTindakanMedis ?: null,
            'instruksi_medis' => $this->rajalInstruksiMedis ?: null,
            'ada_edukasi' => ! empty($this->rajalEdukasi),
            'edukasi' => $this->rajalEdukasi ?: null,
            'waktu_pulang' => $this->rajalWaktuPulang ? Carbon::parse($this->rajalWaktuPulang) : null,
            'cara_pulang' => $this->rajalCaraPulang ?: null,
            'kondisi_saat_keluar' => $this->rajalKondisiSaatKeluar ?: null,
        ];

        if ($asesmen) {
            $asesmen->update($payload);
        } else {
            $payload['status_asesmen_perawat'] = '1';
            $payload['waktu_asesmen_perawat'] = now();
            $payload['pic_perawat'] = auth()->user()?->name;
            $payload['user_perawat'] = auth()->id() ? (string) auth()->id() : null;
            $payload['status_asesmen_dokter'] = '1';
            $payload['waktu_asesmen_dokter'] = now();
            $payload['pic_dokter'] = auth()->user()?->name;
            $payload['user_dokter'] = auth()->id() ? (string) auth()->id() : null;
            AsesmenRajal::create($payload);
        }

        if ($this->rajalWaktuPulang) {
            $kunjungan->update(['tgl_pulang' => Carbon::parse($this->rajalWaktuPulang)]);
        }

        activity('Update Asesmen Rajal SatuSehat')->log((auth()->user()?->name ?? 'System').' menyimpan data asesmen rajal untuk kirim bundle SatuSehat kunjungan '.$kunjungan->kode);
    }

    public function createEncounter($kode)
    {
        try {
            $kunjungan = Kunjungan::with(['pasien', 'units', 'dokters'])->firstWhere('kode', $kode);
            if (! $kunjungan) {
                $this->notify('danger', 'Gagal', 'Data kunjungan tidak ditemukan.');

                return;
            }

            if ($kunjungan->idencounter) {
                $this->notify('warning', 'Informasi', 'Kunjungan sudah tersinkronisasi dengan SatuSehat.');

                return;
            }

            $pasien = $kunjungan->pasien;
            $unit = $kunjungan->units;
            $dokter = $kunjungan->dokters;
            $organizationId = $this->resolveOrganizationId();

            if ($organizationId === '' || ! $pasien?->idpatient || ! $dokter?->idpractitioner || ! $unit?->idlocation) {
                $this->notify('danger', 'Data Belum Lengkap', 'ID SatuSehat (Organization / Patient / Practitioner / Location) belum lengkap.');

                return;
            }

            [$classCode, $classDisplay, $locationPrefix] = match ((string) $kunjungan->jeniskunjungan) {
                '5' => ['EMER', 'emergency', 'Lokasi IGD '],
                '6' => ['IMP', 'inpatient', 'Lokasi Rawat Inap '],
                default => ['AMB', 'ambulatory', 'Lokasi Poliklinik '],
            };

            $request = new Request;
            $request['organization_id'] = $organizationId;
            $request['patient_id'] = $pasien->idpatient;
            $request['patient_name'] = $pasien->nama;
            $request['practitioner_id'] = $dokter->idpractitioner;
            $request['practitioner_name'] = $dokter->nama;
            $request['location_id'] = $unit->idlocation;
            $request['location_name'] = $locationPrefix.$unit->nama;
            $request['encounter_id'] = $kunjungan->kode;
            $request['class_code'] = $classCode;
            $request['class_display'] = $classDisplay;
            $request['start'] = Carbon::parse($kunjungan->tgl_masuk)->toIso8601String();

            $api = new EncounterController;
            $res = $api->encounter_create($request);
            if (($res->metadata->code ?? null) == 200) {
                $kunjungan->update([
                    'idencounter' => $res->response->id,
                ]);
                $this->notify('success', 'Berhasil', $res->metadata->message ?? 'Encounter berhasil dikirim ke SatuSehat.');
            } else {
                $this->notify('danger', 'Gagal', $res->metadata->message ?? 'Gagal mengirim Encounter ke SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Terjadi kesalahan saat mengirim Encounter: '.$e->getMessage());
        }
    }

    public function createConditition($kode)
    {
        try {
            $kunjungan = Kunjungan::with(['pasien', 'asesmenrajal', 'diagnosas'])->firstWhere('kode', $kode);
            if (! $kunjungan) {
                $this->notify('danger', 'Gagal', 'Data kunjungan tidak ditemukan.');

                return;
            }

            if (! $kunjungan->idencounter) {
                $this->notify('warning', 'Belum Ada Encounter', 'Silakan sinkronkan Encounter terlebih dahulu sebelum mengirim Condition.');

                return;
            }

            $pasien = $kunjungan->pasien;
            if (! $pasien?->idpatient) {
                $this->notify('danger', 'Data Belum Lengkap', 'Patient ID SatuSehat belum tersedia.');

                return;
            }

            [$codeIcd10, $nameIcd10] = $this->resolvePrimaryDiagnosis($kunjungan);
            if (! $codeIcd10 || ! $nameIcd10) {
                $this->notify('warning', 'Diagnosa Kosong', 'Diagnosa primer ICD-10 belum diisi pada kunjungan ini.');

                return;
            }

            $request = new Request;
            $request['patient_id'] = $pasien->idpatient;
            $request['patient_name'] = $pasien->nama;
            $request['encounter_id'] = $kunjungan->idencounter;
            $request['code_idc10'] = $codeIcd10;
            $request['name_icd10'] = $nameIcd10;

            $api = new CondititionController;
            $res = $api->conditition_create($request);
            if (($res->metadata->code ?? null) == 200) {
                $kunjungan->update([
                    'idconditition' => $res->response->id,
                ]);
                $this->notify('success', 'Berhasil', $res->metadata->message ?? 'Condition berhasil dikirim ke SatuSehat.');
            } else {
                $this->notify('danger', 'Gagal', $res->metadata->message ?? 'Gagal mengirim Condition ke SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Terjadi kesalahan saat mengirim Condition: '.$e->getMessage());
        }
    }

    protected function resolvePrimaryDiagnosis(Kunjungan $kunjungan): array
    {
        $icdText = $kunjungan->asesmenrajal?->icd1;
        if ($icdText && str_contains($icdText, ' - ')) {
            $parts = explode(' - ', $icdText, 2);

            return [trim($parts[0]), trim($parts[1])];
        }

        $firstDiag = $kunjungan->diagnosas->first();
        if ($firstDiag && $firstDiag->kode_icd10 && $firstDiag->nama_icd10) {
            return [trim($firstDiag->kode_icd10), trim($firstDiag->nama_icd10)];
        }

        if ($kunjungan->diagnosa1 && str_contains($kunjungan->diagnosa1, ' - ')) {
            $parts = explode(' - ', $kunjungan->diagnosa1, 2);

            return [trim($parts[0]), trim($parts[1])];
        }

        return [null, null];
    }

    public function syncPatientIhs(string $norm): void
    {
        try {
            $pasien = Pasien::where('norm', $norm)->first();
            if (! $pasien || empty($pasien->nik)) {
                $this->notify('danger', 'Gagal', 'Pasien tidak ditemukan atau belum memiliki NIK.');

                return;
            }

            $api = new PatientController;
            $res = $api->get_patient_id(new Request(['nik' => $pasien->nik]));

            if (($res->metadata->code ?? null) == 200) {
                $pasien->refresh();
                if ($this->modalNorm === $norm && ! empty($pasien->idpatient)) {
                    $this->modalPatientId = $pasien->idpatient;
                    $this->resetValidation('modalPatientId');
                }
                $this->notify('success', 'Berhasil', 'Berhasil sync Patient IHS Number untuk '.$pasien->nama.'.');
            } else {
                $this->notify('danger', 'Gagal Sync IHS', $res->metadata->message ?? 'Patient tidak ditemukan di SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Terjadi kesalahan saat sync Patient IHS: '.$e->getMessage());
        }
    }

    public function registerPatientSatuSehat(string $norm): void
    {
        try {
            $pasien = Pasien::where('norm', $norm)->first();
            if (! $pasien) {
                $this->notify('danger', 'Gagal', 'Data pasien tidak ditemukan.');

                return;
            }

            if (empty($pasien->nik) || empty($pasien->nama) || empty($pasien->tgl_lahir) || empty($pasien->alamat)) {
                $this->notify('warning', 'Data Pasien Belum Lengkap', 'NIK, Nama, Tanggal Lahir, dan Alamat pasien wajib diisi sebelum mendaftar ke SatuSehat.');

                return;
            }

            $admin = PatientController::resolveAdministrativeCodes(
                $pasien->provinsi_id,
                $pasien->kabupaten_id,
                $pasien->kecamatan_id,
                $pasien->desa_id
            );

            $missingWilayah = [];
            if (empty($admin['province'])) {
                $missingWilayah[] = 'Provinsi';
            }
            if (empty($admin['city'])) {
                $missingWilayah[] = 'Kabupaten/Kota';
            }
            if (empty($admin['district'])) {
                $missingWilayah[] = 'Kecamatan';
            }
            if (empty($admin['village'])) {
                $missingWilayah[] = 'Kelurahan/Desa';
            }

            if (! empty($missingWilayah)) {
                $this->notify(
                    'warning',
                    'Data Wilayah Pasien Belum Lengkap',
                    'Wilayah pasien ('.implode(', ', $missingWilayah).') belum terisi atau tidak ditemukan. Lengkapi alamat wilayah pada Data Pasien terlebih dahulu sebelum mendaftar ke SatuSehat.'
                );

                return;
            }

            $payloadRequest = new Request([
                'norm' => $pasien->norm,
                'nik' => $pasien->nik,
                'nama' => $pasien->nama,
                'gender' => $pasien->gender ?: 'L',
                'tgl_lahir' => Carbon::parse($pasien->tgl_lahir)->format('Y-m-d'),
                'alamat' => $pasien->alamat,
                'city_name' => $admin['city_name'] ?: $pasien->kabupaten_id,
                'province_code' => $admin['province'],
                'city_code' => $admin['city'],
                'district_code' => $admin['district'],
                'village_code' => $admin['village'],
                'marital_status' => 'U',
                'multiple_birth' => 0,
                'deceased' => false,
            ]);

            $api = new PatientController;
            $res = $api->patient_create($payloadRequest);

            if (($res->metadata->code ?? null) == 200) {
                $newId = $res->response->id ?? $res->response->data->patient_id ?? null;
                if ($newId) {
                    $pasien->update(['idpatient' => $newId]);
                    if ($this->modalNorm === $norm) {
                        $this->modalPatientId = $newId;
                        $this->resetValidation('modalPatientId');
                    }
                }
                $this->notify('success', 'Berhasil', 'Pasien '.$pasien->nama.' berhasil didaftarkan ke SatuSehat.');
            } else {
                $this->notify('danger', 'Gagal Daftar Patient', $res->metadata->message ?? 'Gagal mendaftarkan pasien ke SatuSehat.');
            }
        } catch (\Throwable $e) {
            $this->notify('danger', 'Error', 'Terjadi kesalahan saat mendaftarkan pasien: '.$e->getMessage());
        }
    }

    protected function resolveOrganizationId(): string
    {
        $satusehat = PengaturanSatuSehat::first();
        if (! empty($satusehat?->kode)) {
            return trim((string) $satusehat->kode);
        }

        return trim((string) (Pengaturan::first()?->idorganization ?? ''));
    }

    protected function notify(string $type, string $title, string $message): void
    {
        flash($message, $type);
        $this->dispatch('app-notify', type: $type, title: $title, message: $message);
    }
}
