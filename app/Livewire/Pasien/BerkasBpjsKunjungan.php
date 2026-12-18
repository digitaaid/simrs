<?php

namespace App\Livewire\Pasien;

use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy(bundle: true)]
class BerkasBpjsKunjungan extends Component
{
    public mixed $kunjungan = null;

    public mixed $pasien = null;

    public ?string $nomorkartu = null;

    public mixed $peserta = null;

    public array $rujukans = [];

    public array $rujukanrs = [];

    public array $seps = [];

    public ?string $sepHistoryMessage = null;

    public array $sepinternals = [];

    public bool $formPeserta = false;

    public bool $formRujukan = false;

    public bool $formSep = false;

    public bool $formTambahSep = false;

    public bool $searchingRujukanSep = false;

    public bool $showSurkonSearchTable = false;

    public ?string $editingNoSep = null;

    public array $editingSepRaw = [];

    public bool $formSepInternal = false;

    public bool $formSurkon = false;

    public bool $formRelasi = false;

    public bool $showSepPreview = false;

    public bool $detailBerkasLoaded = false;

    public array $sepDetail = [];

    public ?string $sepDetailError = null;

    public array $surkonDetail = [];

    public ?string $surkonDetailNomor = null;

    public ?string $surkonDetailSumber = null;

    public ?string $surkonDetailError = null;

    public ?string $activeNoSep = null;

    public ?string $confirmHapusSepNo = null;

    public ?array $confirmHapusSepInternal = null;

    public array $relasiChains = [];

    public array $relasiUnlinkedSurkons = [];

    public array $relasiSummary = [];

    public string $relasiFilter = 'all';

    public bool $relasiLoaded = false;

    public array $sepPolikliniks = [];

    public array $sepDokters = [];

    public array $sepDiagnosas = [];

    public array $sepRujukanList = [];

    public array $sepRujukanTableData = [];

    public array $sepSurkonList = [];

    public ?string $sepNoKartu = null;

    public ?string $sepNoMr = null;

    public ?string $sepNama = null;

    public ?string $sepNoTelp = null;

    public ?string $sepTglSep = null;

    public string $sepJnsPelayanan = '2';

    public string $sepKlsRawatHak = '3';

    public string $sepSumberKunjungan = 'rujukan';

    public string $sepAsalRujukan = '1';

    public ?string $sepNoRujukan = null;

    public ?string $sepTglRujukan = null;

    public ?string $sepPpkRujukan = null;

    public ?string $sepNoSurat = null;

    public ?string $sepTujuan = null;

    public ?string $sepDpjpLayan = null;

    public ?string $sepKodeDpjp = null;

    public ?string $sepDiagAwal = null;

    public string $sepCatatan = 'Pembuatan SEP Kunjungan';

    public string $sepEksekutif = '0';

    public string $sepTujuanKunj = '0';

    public string $sepFlagProcedure = '';

    public string $sepKdPenunjang = '';

    public string $sepAssesmentPel = '';

    public function render()
    {
        return view('livewire.pasien.berkas-bpjs-kunjungan');
    }

    public function toggleSepPreview(): void
    {
        $this->showSepPreview = ! $this->showSepPreview;
    }

    #[On('refreshSurkon')]
    public function refreshSurkon(): void
    {
        if ($this->kunjungan && method_exists($this->kunjungan, 'load')) {
            $this->kunjungan->load('suratKontrol');
        }
        $this->detailBerkasLoaded = false;
        $this->loadDetailBerkasVclaim(true);
        $this->dispatch('refreshPage');
    }

    public function loadDetailBerkasVclaim(bool $force = false): void
    {
        if ($this->detailBerkasLoaded && ! $force) {
            return;
        }

        $this->sepDetail = [];
        $this->sepDetailError = null;
        $this->surkonDetail = [];
        $this->surkonDetailNomor = null;
        $this->surkonDetailSumber = null;
        $this->surkonDetailError = null;

        $noSep = trim((string) ($this->kunjungan?->sep ?: ($this->kunjungan?->antrian?->sep ?? '')));
        $api = new VclaimController;

        if ($noSep !== '') {
            try {
                $resSep = $api->sep_nomor(new Request(['noSep' => $noSep]));
                if (($resSep->metadata->code ?? null) == '200' && isset($resSep->response)) {
                    $this->sepDetail = json_decode(json_encode($resSep->response), true) ?? [];
                } else {
                    $this->sepDetailError = (string) ($resSep->metadata->message ?? 'Gagal mengambil detail SEP dari VClaim.');
                }
            } catch (\Throwable $e) {
                $this->sepDetailError = 'Gagal memuat detail SEP: '.$e->getMessage();
            }
        }

        $sk = $this->kunjungan?->suratKontrol;
        if ($sk && $sk->isDibuat() && ! empty($sk->noSuratKontrol)) {
            $this->surkonDetailNomor = trim((string) $sk->noSuratKontrol);
            $this->surkonDetailSumber = 'Surat Kontrol Kunjungan';
        } elseif (! empty($this->sepDetail['kontrol']['noSurat'])) {
            $this->surkonDetailNomor = trim((string) $this->sepDetail['kontrol']['noSurat']);
            $this->surkonDetailSumber = 'Kontrol / SPRI di SEP';
        } elseif (! empty($this->kunjungan?->antrian?->nomorsuratkontrol)) {
            $this->surkonDetailNomor = trim((string) $this->kunjungan->antrian->nomorsuratkontrol);
            $this->surkonDetailSumber = 'Antrian';
        }

        if ($this->surkonDetailNomor) {
            try {
                $resSurkon = $api->suratkontrol_nomor(new Request(['noSuratKontrol' => $this->surkonDetailNomor]));
                if (($resSurkon->metadata->code ?? null) == '200' && isset($resSurkon->response)) {
                    $this->surkonDetail = json_decode(json_encode($resSurkon->response), true) ?? [];
                } else {
                    $this->surkonDetailError = (string) ($resSurkon->metadata->message ?? 'Gagal mengambil detail Surat Kontrol dari VClaim.');
                }
            } catch (\Throwable $e) {
                $this->surkonDetailError = 'Gagal memuat detail Surat Kontrol: '.$e->getMessage();
            }
        }

        $this->detailBerkasLoaded = true;
    }

    #[On('openSurkon')]
    public function closeSurkon(): void
    {
        $this->formSurkon = false;
        $this->refreshSurkon();
    }

    public function openSurkon(): void
    {
        $this->formSurkon = ! $this->formSurkon;
    }

    public function openSepInternal(): void
    {
        $this->formSepInternal = ! $this->formSepInternal;
    }

    public function openSep(): void
    {
        $this->formSep = ! $this->formSep;
        if (! $this->formSep) {
            $this->formTambahSep = false;
            $this->searchingRujukanSep = false;
            $this->showSurkonSearchTable = false;
            $this->editingNoSep = null;
            $this->editingSepRaw = [];
            $this->sepHistoryMessage = null;
        }
    }

    protected function notifySep(string $message, string $type = 'success')
    {
        $swalIcon = match ($type) {
            'danger', 'error' => 'error',
            'warning' => 'warning',
            'info' => 'info',
            default => 'success',
        };
        $this->dispatch('berkas-sep-toast', message: $message, type: $swalIcon);

        return flash($message, $type);
    }

    public function openTambahSep(): void
    {
        if ($this->editingNoSep !== null) {
            $this->editingNoSep = null;
            $this->editingSepRaw = [];
            $this->formTambahSep = false;
            $this->searchingRujukanSep = false;
            $this->showSurkonSearchTable = false;

            return;
        }

        $this->formTambahSep = ! $this->formTambahSep;
        if ($this->formTambahSep) {
            $this->initTambahSepForm();
        } else {
            $this->searchingRujukanSep = false;
            $this->showSurkonSearchTable = false;
        }
    }

    public function editSep(string $noSep): void
    {
        try {
            $this->initTambahSepForm();

            $api = new VclaimController;
            $res = $api->sep_nomor(new Request(['noSep' => $noSep]));

            if (($res->metadata->code ?? null) != '200' || ! isset($res->response)) {
                $this->notifySep($res->metadata->message ?? 'Gagal mengambil detail SEP untuk diedit.', 'danger');

                return;
            }

            $detail = $res->response;
            $this->editingNoSep = (string) ($detail->noSep ?? $noSep);
            $this->editingSepRaw = json_decode(json_encode($detail), true) ?? [];

            $this->sepTglSep = (string) ($detail->tglSep ?? $this->sepTglSep);
            $this->sepNoKartu = (string) ($detail->peserta->noKartu ?? $this->sepNoKartu);
            $this->sepNoMr = (string) ($detail->peserta->noMr ?? $this->sepNoMr);
            $this->sepNama = (string) ($detail->peserta->nama ?? $this->sepNama);
            $this->sepNoTelp = (string) ($detail->peserta->noTelp ?? ($detail->noTelp ?? $this->sepNoTelp));

            $hakKelas = (string) ($detail->klsRawat->klsRawatHak ?? $this->sepKlsRawatHak);
            $this->sepKlsRawatHak = in_array($hakKelas, ['1', '2', '3'], true) ? $hakKelas : '3';

            $jnsRaw = (string) ($detail->jnsPelayanan ?? '');
            $this->sepJnsPelayanan = ($jnsRaw === '1' || stripos($jnsRaw, 'inap') !== false) ? '1' : '2';

            $this->sepCatatan = (string) ($detail->catatan ?? '');
            $this->sepEksekutif = (string) ($detail->poliEksekutif ?? '0');
            $this->sepNoRujukan = (string) ($detail->noRujukan ?? '');
            $this->sepNoSurat = (string) ($detail->kontrol->noSurat ?? '');
            $this->sepSumberKunjungan = $this->sepNoSurat !== '' ? 'surat_kontrol' : 'rujukan';

            $diagnosaRaw = trim((string) ($detail->diagnosa ?? ''));
            if ($diagnosaRaw !== '') {
                $parts = explode(' - ', $diagnosaRaw, 2);
                $this->sepDiagAwal = trim($parts[0]);
            }

            $poliRaw = trim((string) ($detail->poli ?? ''));
            if ($poliRaw !== '') {
                if (isset($this->sepPolikliniks[$poliRaw])) {
                    $this->sepTujuan = $poliRaw;
                } else {
                    foreach ($this->sepPolikliniks as $kode => $nama) {
                        if (stripos((string) $nama, $poliRaw) !== false || stripos($poliRaw, (string) $kode) !== false) {
                            $this->sepTujuan = (string) $kode;
                            break;
                        }
                    }
                }
            }

            $kdDpjp = trim((string) ($detail->dpjp->kdDPJP ?? ($detail->kontrol->kdDokter ?? '')));
            if ($kdDpjp !== '') {
                $this->sepDpjpLayan = $kdDpjp;
                $this->sepKodeDpjp = $kdDpjp;
            }

            $this->showSurkonSearchTable = false;
            $this->formTambahSep = true;
            $this->notifySep('Data SEP '.$this->editingNoSep.' dimuat untuk diedit.', 'info');
        } catch (\Throwable $e) {
            $this->notifySep('Gagal memuat data edit SEP: '.$e->getMessage(), 'danger');
        }
    }

    public function simpanSep(): void
    {
        if ($this->editingNoSep !== null) {
            $this->updateSep();

            return;
        }

        $this->buatSep();
    }

    public function updateSep(): void
    {
        try {
            $this->validate([
                'editingNoSep' => 'required|string',
                'sepNoMr' => 'required|string',
                'sepNoTelp' => 'required|string',
                'sepKlsRawatHak' => 'required|in:1,2,3',
                'sepTujuan' => 'required|string',
                'sepDpjpLayan' => 'required|string',
                'sepDiagAwal' => 'required|string',
                'sepCatatan' => 'required|string',
            ]);

            $raw = $this->editingSepRaw;
            $data = [
                'request' => [
                    't_sep' => [
                        'noSep' => $this->editingNoSep,
                        'klsRawat' => [
                            'klsRawatHak' => $this->sepKlsRawatHak,
                            'klsRawatNaik' => (string) ($raw['klsRawat']['klsRawatNaik'] ?? ''),
                            'pembiayaan' => (string) ($raw['klsRawat']['pembiayaan'] ?? ''),
                            'penanggungJawab' => (string) ($raw['klsRawat']['penanggungJawab'] ?? ''),
                        ],
                        'noMR' => $this->sepNoMr,
                        'catatan' => $this->sepCatatan,
                        'diagAwal' => trim((string) $this->sepDiagAwal),
                        'poli' => [
                            'tujuan' => $this->sepTujuan,
                            'eksekutif' => $this->sepEksekutif ?: '0',
                        ],
                        'cob' => [
                            'cob' => (string) ($raw['cob'] ?? '0'),
                        ],
                        'katarak' => [
                            'katarak' => (string) ($raw['katarak'] ?? '0'),
                        ],
                        'jaminan' => [
                            'lakaLantas' => (string) ($raw['kdStatusKecelakaan'] ?? '0'),
                            'noLP' => (string) ($raw['noLP'] ?? ''),
                            'penjamin' => [
                                'tglKejadian' => (string) ($raw['lokasiKejadian']['tglKejadian'] ?? ''),
                                'keterangan' => (string) ($raw['lokasiKejadian']['ketKejadian'] ?? ''),
                                'suplesi' => [
                                    'suplesi' => (string) ($raw['lokasiKejadian']['suplesi'] ?? '0'),
                                    'noSepSuplesi' => (string) ($raw['lokasiKejadian']['noSepSuplesi'] ?? ''),
                                    'lokasiLaka' => [
                                        'kdPropinsi' => (string) ($raw['lokasiKejadian']['kdProp'] ?? ''),
                                        'kdKabupaten' => (string) ($raw['lokasiKejadian']['kdKab'] ?? ''),
                                        'kdKecamatan' => (string) ($raw['lokasiKejadian']['kdKec'] ?? ''),
                                    ],
                                ],
                            ],
                        ],
                        'dpjpLayan' => $this->sepDpjpLayan,
                        'noTelp' => $this->sepNoTelp,
                        'user' => auth()->user()->name ?? 'system',
                    ],
                ],
            ];

            $api = new VclaimController;
            $res = $api->sep_update($data);

            if (($res->metadata->code ?? null) == '200') {
                $noSepUpdated = $this->editingNoSep;
                activity('sep_update')->log('Memperbarui SEP BPJS pada modul berkas kunjungan.');
                $this->fetchSepHistory();
                $this->editingNoSep = null;
                $this->editingSepRaw = [];
                $this->formTambahSep = false;
                $this->showSurkonSearchTable = false;
                $this->dispatch('refreshPage');
                $this->notifySep(($res->metadata->message ?? 'SEP berhasil diperbarui.').' ('.$noSepUpdated.')', 'success');

                return;
            }

            $this->notifySep($res->metadata->message ?? 'Gagal memperbarui SEP.', 'danger');
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Periksa kembali input form Edit SEP.';
            $this->notifySep($firstError, 'danger');
            throw $e;
        } catch (\Throwable $e) {
            $this->notifySep('Terjadi kesalahan saat memperbarui SEP: '.$e->getMessage(), 'danger');
        }
    }

    protected function initTambahSepForm(): void
    {
        if (empty($this->sepPolikliniks)) {
            $polis = Unit::where('status', 1)
                ->whereNotNull('kodejkn')
                ->where('kodejkn', '!=', '')
                ->orderBy('nama')
                ->pluck('nama', 'kodejkn')
                ->toArray();
            if (! isset($polis['IGD'])) {
                $polis = ['IGD' => 'IGD (Instalasi Gawat Darurat)'] + $polis;
            }
            $this->sepPolikliniks = $polis;
        }

        if (empty($this->sepDokters)) {
            $this->sepDokters = Dokter::where('status', 1)
                ->whereNotNull('kodejkn')
                ->where('kodejkn', '!=', '')
                ->orderBy('nama')
                ->pluck('nama', 'kodejkn')
                ->toArray();
        }

        $this->sepNoKartu = $this->sepNoKartu ?: $this->getNoBpjs();
        $this->sepNoMr = $this->sepNoMr ?: ($this->pasien?->norm ?? $this->kunjungan?->norm);
        $this->sepNama = $this->sepNama ?: ($this->pasien?->nama ?? ($this->kunjungan?->nama ?? ($this->peserta->nama ?? null)));
        $this->sepNoTelp = $this->sepNoTelp ?: ($this->pasien?->nohp ?: ($this->pasien?->no_telp_rumah ?: ($this->kunjungan?->antrian?->nohp ?: '')));
        $this->sepTglSep = $this->sepTglSep ?: ($this->kunjungan?->tgl_masuk
            ? Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d')
            : now()->format('Y-m-d'));

        $isRanap = ($this->kunjungan?->units?->jenis === 'Pelayanan Rawat Inap');
        $this->sepJnsPelayanan = $isRanap ? '1' : '2';

        $hakKelas = (string) ($this->pasien?->hakkelas ?: ($this->kunjungan?->kelas ?: ($this->peserta->hakKelas->kode ?? '3')));
        $this->sepKlsRawatHak = in_array($hakKelas, ['1', '2', '3'], true) ? $hakKelas : '3';

        if (! $this->sepTujuan && $this->kunjungan?->units?->kodejkn) {
            $this->sepTujuan = (string) $this->kunjungan->units->kodejkn;
        }

        if (! $this->sepDpjpLayan && $this->kunjungan?->dokters?->kodejkn) {
            $this->sepDpjpLayan = (string) $this->kunjungan->dokters->kodejkn;
            $this->sepKodeDpjp = $this->sepDpjpLayan;
        }
    }

    public function cariRujukanSep(): void
    {
        if (! $this->sepNoKartu) {
            $this->notifySep('Nomor kartu BPJS peserta wajib diisi.', 'danger');

            return;
        }

        try {
            $api = new VclaimController;
            $req = new Request(['nomorkartu' => $this->sepNoKartu]);
            $res = $this->sepAsalRujukan === '2'
                ? $api->rujukan_rs_peserta($req)
                : $api->rujukan_peserta($req);

            $this->sepRujukanList = [];
            $this->sepRujukanTableData = [];
            if (($res->metadata->code ?? null) == '200') {
                foreach ((array) ($res->response->rujukan ?? []) as $index => $item) {
                    $row = [
                        'noKunjungan' => (string) ($item->noKunjungan ?? ''),
                        'tglKunjungan' => (string) ($item->tglKunjungan ?? ''),
                        'ppkKode' => (string) ($item->provPerujuk->kode ?? ''),
                        'ppkNama' => (string) ($item->provPerujuk->nama ?? ''),
                        'poliKode' => (string) ($item->poliRujukan->kode ?? ''),
                        'poliNama' => (string) ($item->poliRujukan->nama ?? ''),
                        'diagKode' => (string) ($item->diagnosa->kode ?? ''),
                        'diagNama' => (string) ($item->diagnosa->nama ?? ''),
                    ];
                    $this->sepRujukanList[] = $row;
                    $this->sepRujukanTableData[] = [
                        'no' => $index + 1,
                        'noKunjungan' => $row['noKunjungan'],
                        'tglKunjungan' => $row['tglKunjungan'],
                        'poli' => trim(($row['poliKode'] ? $row['poliKode'].' - ' : '').($row['poliNama'] ?: '-')),
                        'diagnosa' => trim(($row['diagKode'] ? $row['diagKode'].' - ' : '').($row['diagNama'] ?: '-')),
                    ];
                }
                $this->notifySep('Data rujukan ditemukan ('.count($this->sepRujukanList).').', 'success');

                return;
            }

            $this->notifySep($res->metadata->message ?? 'Data rujukan tidak ditemukan.', 'warning');
        } catch (\Throwable $e) {
            $this->notifySep('Gagal mengambil rujukan: '.$e->getMessage(), 'danger');
        }
    }

    public function bukaPencarianRujukanSep(bool $force = false): void
    {
        if ($this->editingNoSep !== null) {
            return;
        }

        if ($force || empty($this->sepRujukanList)) {
            $this->cariRujukanSep();
        }
        $this->searchingRujukanSep = true;
    }

    public function tutupPencarianRujukanSep(): void
    {
        $this->searchingRujukanSep = false;
    }

    public function pilihRujukanSep(array $item): void
    {
        $noKunjungan = (string) ($item['noKunjungan'] ?? '');
        $this->sepNoRujukan = $noKunjungan;
        $this->searchingRujukanSep = false;
        $this->updatedSepNoRujukan($noKunjungan);
    }

    public function updatedSepAsalRujukan(): void
    {
        $this->sepRujukanList = [];
        $this->sepRujukanTableData = [];
        $this->searchingRujukanSep = false;
    }

    public function updatedSepSumberKunjungan($value): void
    {
        if ($value === 'surat_kontrol') {
            $this->sepNoRujukan = null;
            $this->sepTglRujukan = null;
            $this->sepPpkRujukan = null;
            $this->searchingRujukanSep = false;
        } else {
            $this->sepNoSurat = null;
            $this->showSurkonSearchTable = false;
        }
    }

    public function updatedSepNoRujukan($value): void
    {
        foreach ($this->sepRujukanList as $item) {
            if ($item['noKunjungan'] === (string) $value) {
                $this->sepTglRujukan = $item['tglKunjungan'] ?: $this->sepTglRujukan;
                $this->sepPpkRujukan = $item['ppkKode'] ?: $this->sepPpkRujukan;
                if (! $this->sepTujuan && ! empty($item['poliKode'])) {
                    $this->sepTujuan = $item['poliKode'];
                }
                if (! $this->sepDiagAwal && ! empty($item['diagKode'])) {
                    $this->sepDiagAwal = $item['diagKode'];
                }
                break;
            }
        }
    }

    public function cariSurkonSep(): void
    {
        if (! $this->sepNoKartu) {
            $this->notifySep('Nomor kartu BPJS peserta wajib diisi.', 'danger');

            return;
        }

        try {
            $api = new VclaimController;
            $tanggal = $this->sepTglSep ?: now()->format('Y-m-d');
            $res = $api->suratkontrol_peserta(new Request([
                'nomorkartu' => $this->sepNoKartu,
                'formatfilter' => 2,
                'tanggal' => $tanggal,
            ]));

            $this->sepSurkonList = [];
            if (($res->metadata->code ?? null) == '200') {
                foreach ((array) ($res->response->list ?? []) as $item) {
                    $this->sepSurkonList[] = [
                        'noSuratKontrol' => (string) ($item->noSuratKontrol ?? ''),
                        'jnsKontrol' => (string) ($item->jnsKontrol ?? ''),
                        'namaJnsKontrol' => (string) ($item->namaJnsKontrol ?? ''),
                        'tglRencanaKontrol' => (string) ($item->tglRencanaKontrol ?? ''),
                        'tglTerbitKontrol' => (string) ($item->tglTerbitKontrol ?? ''),
                        'terbitSEP' => (string) ($item->terbitSEP ?? ''),
                        'noSepAsalKontrol' => (string) ($item->noSepAsalKontrol ?? ''),
                        'tglSEP' => (string) ($item->tglSEP ?? ''),
                        'poliAsal' => (string) ($item->poliAsal ?? ''),
                        'namaPoliAsal' => (string) ($item->namaPoliAsal ?? ''),
                        'poliTujuan' => (string) ($item->poliTujuan ?? ''),
                        'namaPoliTujuan' => (string) ($item->namaPoliTujuan ?? ''),
                        'kodeDokter' => (string) ($item->kodeDokter ?? ''),
                        'namaDokter' => (string) ($item->namaDokter ?? ''),
                    ];
                }
                $this->showSurkonSearchTable = true;
                $this->notifySep('Data Surat Kontrol/SPRI ditemukan ('.count($this->sepSurkonList).').', 'success');

                return;
            }

            $this->showSurkonSearchTable = false;
            $this->notifySep($res->metadata->message ?? 'Data Surat Kontrol/SPRI tidak ditemukan.', 'warning');
        } catch (\Throwable $e) {
            $this->showSurkonSearchTable = false;
            $this->notifySep('Gagal mengambil Surat Kontrol/SPRI: '.$e->getMessage(), 'danger');
        }
    }

    public function pilihSurkonSep(string $noSuratKontrol): void
    {
        $this->sepNoSurat = $noSuratKontrol;
        $this->updatedSepNoSurat($noSuratKontrol);
        $this->showSurkonSearchTable = false;
        $this->notifySep('No Surkon / SPRI dipilih: '.$noSuratKontrol, 'info');
    }

    public function tutupSurkonSearchTable(): void
    {
        $this->showSurkonSearchTable = false;
    }

    public function updatedSepNoSurat($value): void
    {
        foreach ($this->sepSurkonList as $item) {
            if ($item['noSuratKontrol'] === (string) $value) {
                if (! empty($item['poliTujuan'])) {
                    $this->sepTujuan = $item['poliTujuan'];
                }
                if (! empty($item['kodeDokter'])) {
                    $this->sepDpjpLayan = $item['kodeDokter'];
                    $this->sepKodeDpjp = $item['kodeDokter'];
                }
                break;
            }
        }
    }

    public function updatedSepDiagAwal($value): void
    {
        $keyword = trim((string) $value);
        if (strlen($keyword) < 3) {
            return;
        }

        try {
            $api = new VclaimController;
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == '200') {
                $this->sepDiagnosas = [];
                foreach ((array) ($res->response->diagnosa ?? []) as $item) {
                    $this->sepDiagnosas[] = [
                        'kode' => (string) ($item->kode ?? ''),
                        'nama' => (string) ($item->nama ?? ''),
                    ];
                }
            }
        } catch (\Throwable) {
        }
    }

    public function buatSep(): void
    {
        try {
            $this->validate([
                'sepTglSep' => 'required|date',
                'sepNoKartu' => 'required|string',
                'sepNama' => 'required|string',
                'sepNoMr' => 'required|string',
                'sepNoTelp' => 'required|string',
                'sepJnsPelayanan' => 'required|in:1,2',
                'sepKlsRawatHak' => 'required|in:1,2,3',
                'sepTujuan' => 'required|string',
                'sepDpjpLayan' => 'required|string',
                'sepDiagAwal' => 'required|string',
                'sepCatatan' => 'required|string',
                'sepTujuanKunj' => 'required',
                'sepNoRujukan' => 'required_without:sepNoSurat',
                'sepNoSurat' => 'required_without:sepNoRujukan',
            ], [
                'sepNoRujukan.required_without' => 'No Rujukan atau No Surat Kontrol/SPRI wajib diisi.',
                'sepNoSurat.required_without' => 'No Surat Kontrol/SPRI atau No Rujukan wajib diisi.',
            ]);

            $kodePpk = Pengaturan::current()->kodeFaskes();
            $api = new VclaimController;
            $asalRujukan = $this->sepAsalRujukan ?: '1';
            $noRujukan = trim((string) $this->sepNoRujukan);
            $tglRujukan = $this->sepTglRujukan;
            $ppkRujukan = $this->sepPpkRujukan;
            $noSurat = trim((string) $this->sepNoSurat);
            $kodeDpjpSurat = null;

            if ($noSurat !== '') {
                $resSk = $api->suratkontrol_nomor(new Request(['noSuratKontrol' => $noSurat]));
                if (($resSk->metadata->code ?? null) != '200') {
                    $this->notifySep($resSk->metadata->message ?? 'Nomor Surat Kontrol/SPRI tidak valid.', 'danger');

                    return;
                }
                $kodeDpjpSurat = (string) ($resSk->response->kodeDokter ?? '');
                if (($resSk->response->jnsKontrol ?? null) == 1) {
                    $asalRujukan = '2';
                    $noRujukan = (string) ($resSk->response->noSuratKontrol ?? $noSurat);
                    $tglRujukan = (string) ($resSk->response->tglRencanaKontrol ?? $this->sepTglSep);
                    $ppkRujukan = $kodePpk;
                } else {
                    $provPerujuk = $resSk->response->sep->provPerujuk ?? null;
                    if ($provPerujuk) {
                        $asalRujukan = (string) ($provPerujuk->asalRujukan ?? $asalRujukan);
                        $noRujukan = (string) ($provPerujuk->noRujukan ?? $noRujukan);
                        $tglRujukan = (string) ($provPerujuk->tglRujukan ?? $tglRujukan);
                        $ppkRujukan = (string) ($provPerujuk->kdProviderPerujuk ?? $ppkRujukan);
                    }
                }
                if ($noRujukan === '') {
                    $noRujukan = $noSurat;
                }
                if (! $tglRujukan) {
                    $tglRujukan = $this->sepTglSep;
                }
                if (! $ppkRujukan) {
                    $ppkRujukan = $kodePpk;
                }
            } elseif ($noRujukan !== '' && (! $tglRujukan || ! $ppkRujukan)) {
                $resRuj = $asalRujukan === '2'
                    ? $api->rujukan_rs_nomor(new Request(['nomorrujukan' => $noRujukan]))
                    : $api->rujukan_nomor(new Request(['nomorrujukan' => $noRujukan]));
                if (($resRuj->metadata->code ?? null) != '200') {
                    $this->notifySep($resRuj->metadata->message ?? 'Nomor Rujukan tidak valid.', 'danger');

                    return;
                }
                $ruj = $resRuj->response->rujukan ?? null;
                $noRujukan = (string) ($ruj->noKunjungan ?? $noRujukan);
                $tglRujukan = (string) ($ruj->tglKunjungan ?? $this->sepTglSep);
                $ppkRujukan = (string) ($ruj->provPerujuk->kode ?? $kodePpk);
            }

            $res = $api->sep_insert(new Request([
                'noKartu' => $this->sepNoKartu,
                'tglSep' => $this->sepTglSep,
                'nama' => $this->sepNama,
                'noMR' => $this->sepNoMr,
                'noTelp' => $this->sepNoTelp,
                'noRujukan' => $noRujukan,
                'asalRujukan' => $asalRujukan,
                'tglRujukan' => $tglRujukan ?: $this->sepTglSep,
                'ppkRujukan' => $ppkRujukan ?: $kodePpk,
                'noSurat' => $noSurat,
                'kodeDPJP' => $kodeDpjpSurat ?: ($this->sepKodeDpjp ?: $this->sepDpjpLayan),
                'jnsPelayanan' => $this->sepJnsPelayanan,
                'tujuan' => $this->sepTujuan,
                'dpjpLayan' => $this->sepDpjpLayan,
                'diagAwal' => trim((string) $this->sepDiagAwal),
                'catatan' => $this->sepCatatan,
                'tujuanKunj' => $this->sepTujuanKunj,
                'flagProcedure' => $this->sepFlagProcedure,
                'kdPenunjang' => $this->sepKdPenunjang,
                'assesmentPel' => $this->sepAssesmentPel,
                'eksekutif' => $this->sepEksekutif,
                'ppkPelayanan' => $kodePpk,
                'klsRawatHak' => $this->sepKlsRawatHak,
                'user' => auth()->user()->name ?? 'system',
            ]));

            if (($res->metadata->code ?? null) == '200') {
                $noSepBaru = $res->response->sep->noSep ?? null;
                $nomorReferensi = $noSurat !== '' ? $noSurat : $noRujukan;

                if ($this->kunjungan && $noSepBaru) {
                    $this->kunjungan->sep = $noSepBaru;
                    if ($nomorReferensi !== '') {
                        $this->kunjungan->nomorreferensi = $nomorReferensi;
                    }
                    $this->kunjungan->save();

                    if ($this->kunjungan->antrian) {
                        $this->kunjungan->antrian->update([
                            'sep' => $noSepBaru,
                            'nomorreferensi' => $nomorReferensi ?: $this->kunjungan->antrian->nomorreferensi,
                            'nomorsuratkontrol' => $noSurat !== '' ? $noSurat : $this->kunjungan->antrian->nomorsuratkontrol,
                            'nomorrujukan' => $noRujukan !== '' ? $noRujukan : $this->kunjungan->antrian->nomorrujukan,
                        ]);
                    }
                }
                activity('sep_insert')->log('Membuat SEP BPJS baru pada modul berkas kunjungan.');

                $this->fetchSepHistory();
                $this->formTambahSep = false;
                $this->showSurkonSearchTable = false;
                $this->dispatch('refreshPage');
                $this->notifySep(($res->metadata->message ?? 'SEP berhasil dibuat.').($noSepBaru ? ' ('.$noSepBaru.')' : ''), 'success');

                return;
            }

            $this->notifySep($res->metadata->message ?? 'Gagal membuat SEP.', 'danger');
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Periksa kembali input form Tambah SEP.';
            $this->notifySep($firstError, 'danger');
            throw $e;
        } catch (\Throwable $e) {
            $this->notifySep('Terjadi kesalahan saat membuat SEP: '.$e->getMessage(), 'danger');
        }
    }

    public function openRujukan(): void
    {
        $this->formRujukan = ! $this->formRujukan;
    }

    public function openPeserta(): void
    {
        $this->formPeserta = ! $this->formPeserta;
    }

    public function openRelasi(): void
    {
        $this->formRelasi = ! $this->formRelasi;

        if ($this->formRelasi && ! $this->relasiLoaded) {
            $this->loadRelasiBerkas();
        }
    }

    public function setRelasiFilter(string $filter): void
    {
        $this->relasiFilter = in_array($filter, ['all', 'active', 'rajal', 'ranap'], true) ? $filter : 'all';
    }

    protected function getNoBpjs(): ?string
    {
        $noBpjs = trim((string) ($this->nomorkartu ?: ($this->kunjungan?->nomorkartu ?: $this->pasien?->nomorkartu)));

        return $noBpjs !== '' ? $noBpjs : null;
    }

    public function loadRelasiBerkas(): void
    {
        $noBpjs = $this->getNoBpjs();
        if (! $noBpjs) {
            flash('Nomor kartu BPJS pasien tidak ditemukan.', 'danger');

            return;
        }

        try {
            $api = new VclaimController;
            $reqKartu = new Request(['nomorkartu' => $noBpjs]);

            $rujukanList = [];
            $resFktp = $api->rujukan_peserta($reqKartu);
            if (($resFktp->metadata->code ?? null) == '200') {
                foreach ((array) ($resFktp->response->rujukan ?? []) as $item) {
                    $rujukanList[] = $this->normalizeRujukan($item, 'FKTP');
                }
            }

            $resRs = $api->rujukan_rs_peserta($reqKartu);
            if (($resRs->metadata->code ?? null) == '200') {
                foreach ((array) ($resRs->response->rujukan ?? []) as $item) {
                    $rujukanList[] = $this->normalizeRujukan($item, 'Antar RS');
                }
            }

            $sepMap = [];
            $dateRanges = [
                [now()->subDays(90)->format('Y-m-d'), now()->format('Y-m-d')],
            ];

            if (! empty($this->kunjungan?->tgl_masuk)) {
                $tglMasuk = Carbon::parse($this->kunjungan->tgl_masuk);
                if ($tglMasuk->lt(now()->subDays(85))) {
                    $dateRanges[] = [
                        $tglMasuk->copy()->subDays(30)->format('Y-m-d'),
                        $tglMasuk->copy()->addDays(60)->min(now())->format('Y-m-d'),
                    ];
                }
            }

            foreach ($dateRanges as [$tglMulai, $tglAkhir]) {
                $resSep = $api->monitoring_pelayanan_peserta(new Request([
                    'nomorkartu' => $noBpjs,
                    'tanggalMulai' => $tglMulai,
                    'tanggalAkhir' => $tglAkhir,
                ]));
                if (($resSep->metadata->code ?? null) == '200') {
                    foreach ((array) ($resSep->response->histori ?? []) as $sep) {
                        $norm = $this->normalizeSep($sep);
                        if ($norm['noSep'] !== '') {
                            $sepMap[$norm['noSep']] = $norm;
                        }
                    }
                }
            }

            $activeNoSep = $this->kunjungan?->sep;
            if ($activeNoSep) {
                $resDetailSep = $api->sep_nomor(new Request(['noSep' => $activeNoSep]));
                if (($resDetailSep->metadata->code ?? null) == '200' && isset($resDetailSep->response)) {
                    $detail = $resDetailSep->response;
                    $existing = $sepMap[$activeNoSep] ?? [];
                    $sepMap[$activeNoSep] = $this->mergeSepDetail($existing, $detail);
                }
            }

            $months = collect([
                now()->subMonths(2)->format('Y-m'),
                now()->subMonth()->format('Y-m'),
                now()->format('Y-m'),
                now()->addMonth()->format('Y-m'),
            ]);
            if (! empty($this->kunjungan?->tgl_masuk)) {
                $tglM = Carbon::parse($this->kunjungan->tgl_masuk);
                $months->push($tglM->format('Y-m'));
                $months->push($tglM->copy()->addMonth()->format('Y-m'));
            }

            $surkonMap = [];
            foreach ($months->unique() as $ym) {
                $resSk = $api->suratkontrol_peserta(new Request([
                    'nomorkartu' => $noBpjs,
                    'tanggal' => $ym.'-01',
                    'formatfilter' => 2,
                ]));
                if (($resSk->metadata->code ?? null) == '200') {
                    foreach ((array) ($resSk->response->list ?? []) as $sk) {
                        $norm = $this->normalizeSurkon($sk);
                        if ($norm['noSuratKontrol'] !== '') {
                            $surkonMap[$norm['noSuratKontrol']] = $norm;
                        }
                    }
                }
            }

            $this->buildRelasiGraph($rujukanList, $sepMap, $surkonMap, $activeNoSep);
            $this->relasiLoaded = true;
            flash('Peta relasi berkas BPJS berhasil dimuat dari VClaim.', 'success');
        } catch (\Throwable $e) {
            flash('Gagal memuat relasi berkas BPJS: '.$e->getMessage(), 'danger');
        }
    }

    protected function normalizeRujukan(object|array $item, string $sumber): array
    {
        $item = (object) $item;
        $tglKunjungan = $item->tglKunjungan ?? null;
        $sisaHari = null;
        $tglBerlaku = null;

        if ($tglKunjungan && $sumber === 'FKTP') {
            try {
                $exp = Carbon::parse($tglKunjungan)->addDays(90);
                $tglBerlaku = $exp->format('Y-m-d');
                $sisaHari = (int) now()->startOfDay()->diffInDays($exp->startOfDay(), false);
            } catch (\Throwable) {
            }
        }

        return [
            'node_type' => 'rujukan',
            'sumber' => $sumber,
            'noKunjungan' => (string) ($item->noKunjungan ?? ''),
            'tglKunjungan' => $tglKunjungan ?? '-',
            'tglBerlaku' => $tglBerlaku,
            'sisaHari' => $sisaHari,
            'provPerujuk' => trim(($item->provPerujuk->kode ?? '').' - '.($item->provPerujuk->nama ?? '-'), ' -'),
            'poliRujukan' => trim(($item->poliRujukan->kode ?? '').' - '.($item->poliRujukan->nama ?? '-'), ' -'),
            'diagnosa' => trim(($item->diagnosa->kode ?? '').' - '.($item->diagnosa->nama ?? '-'), ' -'),
            'pelayanan' => $item->pelayanan->nama ?? '-',
            'keluhan' => $item->keluhan ?? '-',
        ];
    }

    protected function normalizeSep(object|array $item): array
    {
        $item = (object) $item;
        $jnsRaw = (string) ($item->jnsPelayanan ?? '');
        $isRanap = $jnsRaw === '1' || stripos($jnsRaw, 'inap') !== false;

        return [
            'node_type' => 'sep',
            'noSep' => (string) ($item->noSep ?? ''),
            'tglSep' => $item->tglSep ?? '-',
            'tglPlgSep' => $item->tglPlgSep ?? '-',
            'jnsPelayanan' => $isRanap ? 'Rawat Inap' : 'Rawat Jalan',
            'is_ranap' => $isRanap,
            'kelasRawat' => $item->kelasRawat ?? '-',
            'diagnosa' => $item->diagnosa ?? '-',
            'poli' => $item->poli ?? '-',
            'poliTujSep' => $item->poliTujSep ?? '-',
            'ppkPelayanan' => $item->ppkPelayanan ?? '-',
            'noRujukan' => trim((string) ($item->noRujukan ?? '')),
            'noSuratKontrol' => '',
            'dpjp' => '-',
        ];
    }

    protected function mergeSepDetail(array $existing, object $detail): array
    {
        $jnsRaw = (string) ($detail->jnsPelayanan ?? ($existing['jnsPelayanan'] ?? ''));
        $isRanap = $jnsRaw === '1' || stripos($jnsRaw, 'inap') !== false;
        $noRujukan = trim((string) ($detail->noRujukan ?? ($existing['noRujukan'] ?? '')));
        $noSurat = trim((string) ($detail->kontrol->noSurat ?? ($existing['noSuratKontrol'] ?? '')));

        return [
            'node_type' => 'sep',
            'noSep' => (string) ($detail->noSep ?? ($existing['noSep'] ?? '')),
            'tglSep' => $detail->tglSep ?? ($existing['tglSep'] ?? '-'),
            'tglPlgSep' => $existing['tglPlgSep'] ?? '-',
            'jnsPelayanan' => $isRanap ? 'Rawat Inap' : 'Rawat Jalan',
            'is_ranap' => $isRanap,
            'kelasRawat' => $detail->kelasRawat ?? ($existing['kelasRawat'] ?? '-'),
            'diagnosa' => $detail->diagnosa ?? ($existing['diagnosa'] ?? '-'),
            'poli' => $detail->poli ?? ($existing['poli'] ?? '-'),
            'poliTujSep' => $existing['poliTujSep'] ?? ($detail->poli ?? '-'),
            'ppkPelayanan' => $existing['ppkPelayanan'] ?? '-',
            'noRujukan' => $noRujukan,
            'noSuratKontrol' => $noSurat,
            'dpjp' => $detail->dpjp->nmDPJP ?? ($detail->kontrol->nmDokter ?? ($existing['dpjp'] ?? '-')),
        ];
    }

    protected function normalizeSurkon(object|array $item): array
    {
        $item = (object) $item;
        $namaJns = (string) ($item->namaJnsKontrol ?? '');
        $jns = (string) ($item->jnsKontrol ?? '');
        $isSpri = $jns === '1' || stripos($namaJns, 'SPRI') !== false;

        return [
            'node_type' => $isSpri ? 'spri' : 'surkon',
            'noSuratKontrol' => (string) ($item->noSuratKontrol ?? ''),
            'jnsKontrol' => $jns,
            'namaJnsKontrol' => $isSpri ? 'SPRI' : ($namaJns !== '' ? $namaJns : 'Surat Kontrol'),
            'is_spri' => $isSpri,
            'noSepAsalKontrol' => trim((string) ($item->noSepAsalKontrol ?? '')),
            'tglSEP' => $item->tglSEP ?? '-',
            'tglRencanaKontrol' => $item->tglRencanaKontrol ?? '-',
            'tglTerbitKontrol' => $item->tglTerbitKontrol ?? '-',
            'terbitSEP' => $item->terbitSEP ?? '-',
            'poliAsal' => $item->namaPoliAsal ?? ($item->poliAsal ?? '-'),
            'poliTujuan' => $item->namaPoliTujuan ?? ($item->poliTujuan ?? '-'),
            'namaDokter' => $item->namaDokter ?? '-',
        ];
    }

    protected function buildRelasiGraph(array $rujukanList, array $sepMap, array $surkonMap, ?string $activeNoSep): void
    {
        uasort($sepMap, fn ($a, $b) => strcmp((string) $a['tglSep'], (string) $b['tglSep']));
        uasort($surkonMap, fn ($a, $b) => strcmp((string) $a['tglRencanaKontrol'], (string) $b['tglRencanaKontrol']));

        $rujukanByNo = [];
        foreach ($rujukanList as $r) {
            if ($r['noKunjungan'] !== '') {
                $rujukanByNo[$r['noKunjungan']] = $r;
            }
        }

        $sepsByOrigin = [];
        foreach ($sepMap as $noSep => $sep) {
            $origin = $sep['noSuratKontrol'] !== '' ? $sep['noSuratKontrol'] : $sep['noRujukan'];
            if ($origin !== '') {
                $sepsByOrigin[$origin][] = $noSep;
            }
        }

        $surkonsBySep = [];
        foreach ($surkonMap as $noSk => $sk) {
            if ($sk['noSepAsalKontrol'] !== '') {
                $surkonsBySep[$sk['noSepAsalKontrol']][] = $noSk;
            }
        }

        $usedSeps = [];
        $usedSurkons = [];
        $chains = [];

        $buildSurkonBranch = null;
        $buildSepBranch = function (string $noSep, array $visited = []) use (
            &$sepMap,
            &$surkonMap,
            &$surkonsBySep,
            &$usedSeps,
            &$buildSurkonBranch,
            $activeNoSep
        ): ?array {
            if (isset($visited['sep:'.$noSep]) || ! isset($sepMap[$noSep])) {
                return null;
            }
            $visited['sep:'.$noSep] = true;
            $usedSeps[$noSep] = true;

            $node = $sepMap[$noSep];
            $node['is_active_sep'] = $activeNoSep && $noSep === $activeNoSep;
            $node['children'] = [];
            $hasActive = $node['is_active_sep'];

            foreach ($surkonsBySep[$noSep] ?? [] as $childSk) {
                $childNode = $buildSurkonBranch($childSk, $visited);
                if ($childNode !== null) {
                    if ($childNode['has_active']) {
                        $hasActive = true;
                    }
                    $node['children'][] = $childNode;
                }
            }

            $node['has_active'] = $hasActive;

            return $node;
        };

        $buildSurkonBranch = function (string $noSk, array $visited = []) use (
            &$surkonMap,
            &$sepsByOrigin,
            &$usedSurkons,
            &$buildSepBranch
        ): ?array {
            if (isset($visited['sk:'.$noSk]) || ! isset($surkonMap[$noSk])) {
                return null;
            }
            $visited['sk:'.$noSk] = true;
            $usedSurkons[$noSk] = true;

            $node = $surkonMap[$noSk];
            $node['children'] = [];
            $hasActive = false;

            foreach ($sepsByOrigin[$noSk] ?? [] as $childSep) {
                $childNode = $buildSepBranch($childSep, $visited);
                if ($childNode !== null) {
                    if ($childNode['has_active']) {
                        $hasActive = true;
                    }
                    $node['children'][] = $childNode;
                }
            }

            $node['has_active'] = $hasActive;

            return $node;
        };

        foreach ($rujukanByNo as $noRuj => $ruj) {
            $root = $ruj;
            $root['children'] = [];
            $hasActive = false;

            foreach ($sepsByOrigin[$noRuj] ?? [] as $noSep) {
                $sepNode = $buildSepBranch($noSep, []);
                if ($sepNode !== null) {
                    if ($sepNode['has_active']) {
                        $hasActive = true;
                    }
                    $root['children'][] = $sepNode;
                }
            }

            $root['has_active'] = $hasActive;
            $root['flow_type'] = 'rajal';
            $chains[] = $root;
        }

        foreach ($surkonMap as $noSk => $sk) {
            if (isset($usedSurkons[$noSk])) {
                continue;
            }
            $parentInLoadedSep = $sk['noSepAsalKontrol'] !== '' && isset($sepMap[$sk['noSepAsalKontrol']]);
            if ($sk['is_spri'] && ! $parentInLoadedSep) {
                $spriNode = $buildSurkonBranch($noSk, []);
                if ($spriNode !== null) {
                    $spriNode['flow_type'] = 'ranap';
                    $chains[] = $spriNode;
                }
            }
        }

        foreach ($sepMap as $noSep => $sep) {
            if (isset($usedSeps[$noSep])) {
                continue;
            }
            $sepNode = $buildSepBranch($noSep, []);
            if ($sepNode !== null) {
                $sepNode['flow_type'] = $sepNode['is_ranap'] ? 'ranap' : 'rajal';
                $chains[] = $sepNode;
            }
        }

        usort($chains, fn ($a, $b) => ($b['has_active'] ? 1 : 0) <=> ($a['has_active'] ? 1 : 0));

        $unlinkedSurkons = [];
        foreach ($surkonMap as $noSk => $sk) {
            if (! isset($usedSurkons[$noSk])) {
                $unlinkedSurkons[] = $sk;
            }
        }

        $spriCount = count(array_filter($surkonMap, fn ($s) => $s['is_spri']));
        $surkonCount = count($surkonMap) - $spriCount;

        $this->relasiChains = $chains;
        $this->relasiUnlinkedSurkons = $unlinkedSurkons;
        $this->relasiSummary = [
            'rujukan' => count($rujukanByNo),
            'spri' => $spriCount,
            'sep' => count($sepMap),
            'surkon' => $surkonCount,
            'chains' => count($chains),
        ];
    }

    protected function fetchSepInternal(string $noSep): bool
    {
        $api = new VclaimController;
        $request = new Request(['noSep' => $noSep]);
        $res = $api->sep_internal($request);

        if (($res->metadata->code ?? null) == '200') {
            $this->sepinternals = (array) ($res->response->list ?? []);

            return true;
        }

        $this->sepinternals = [];
        flash($res->metadata->message ?? 'Gagal mengambil data SEP Internal.', 'danger');

        return false;
    }

    public function getsepinternal($noSep = null): void
    {
        if (! $noSep) {
            flash('Nomor SEP tidak valid.', 'danger');

            return;
        }

        $this->activeNoSep = $noSep;
        if ($this->fetchSepInternal($noSep)) {
            $this->formSepInternal = true;
        }
    }

    public function konfirmasiHapusSepInternal($noSep, $noSurat, $tglRujukanInternal, $kdPoliTuj): void
    {
        $this->confirmHapusSepInternal = [
            'noSep' => (string) $noSep,
            'noSurat' => (string) $noSurat,
            'tglRujukanInternal' => (string) $tglRujukanInternal,
            'kdPoliTuj' => (string) $kdPoliTuj,
        ];
    }

    public function batalHapusSepInternal(): void
    {
        $this->confirmHapusSepInternal = null;
    }

    public function hapusConfirmedSepInternal(): void
    {
        if (! $this->confirmHapusSepInternal) {
            return;
        }

        $payload = $this->confirmHapusSepInternal;
        $this->confirmHapusSepInternal = null;

        $this->hapussepinternal(
            $payload['noSep'],
            $payload['noSurat'],
            $payload['tglRujukanInternal'],
            $payload['kdPoliTuj']
        );
    }

    public function hapussepinternal($noSep, $noSurat, $tglRujukanInternal, $kdPoliTuj): void
    {
        $api = new VclaimController;
        $request = new Request([
            'noSep' => $noSep,
            'noSurat' => $noSurat,
            'tglRujukanInternal' => $tglRujukanInternal,
            'kdPoliTuj' => $kdPoliTuj,
            'user' => auth()->user()->name ?? 'system',
        ]);
        $res = $api->sep_internal_delete($request);

        if (($res->metadata->code ?? null) == '200') {
            activity('sep_internal_delete')->log('Menghapus SEP Internal pada modul berkas kunjungan.');
            $this->notifySep($res->metadata->message ?? 'SEP Internal berhasil dihapus.', 'success');
            $this->fetchSepInternal($noSep);

            return;
        }

        $this->notifySep($res->metadata->message ?? 'Gagal menghapus SEP Internal.', 'danger');
    }

    protected function fetchSepHistory(): bool
    {
        $this->seps = [];
        $this->sepHistoryMessage = null;

        $noBpjs = $this->getNoBpjs();
        if (! $noBpjs) {
            $this->sepHistoryMessage = 'Nomor kartu BPJS pasien tidak ditemukan.';
            flash($this->sepHistoryMessage, 'danger');

            return false;
        }

        $request = new Request([
            'nomorkartu' => $noBpjs,
            'tanggalAkhir' => now()->format('Y-m-d'),
            'tanggalMulai' => now()->subDays(90)->format('Y-m-d'),
        ]);

        try {
            $api = new VclaimController;
            $res = $api->monitoring_pelayanan_peserta($request);

            if (($res->metadata->code ?? null) == '200') {
                $this->seps = (array) ($res->response->histori ?? []);
                if (count($this->seps) === 0) {
                    $this->sepHistoryMessage = 'Tidak ada data SEP dalam 90 hari terakhir.';
                }

                return true;
            }

            $message = trim((string) ($res->metadata->message ?? 'Gagal mengambil histori SEP peserta.'));
            $this->sepHistoryMessage = $message !== '' ? $message : 'Gagal mengambil histori SEP peserta.';
            $isNoData = ($res->metadata->code ?? null) == '201' || stripos($this->sepHistoryMessage, 'tidak ada') !== false;
            flash($this->sepHistoryMessage, $isNoData ? 'warning' : 'danger');

            return false;
        } catch (\Throwable $e) {
            $this->sepHistoryMessage = 'Gagal mengambil histori SEP peserta: '.$e->getMessage();
            flash($this->sepHistoryMessage, 'danger');

            return false;
        }
    }

    public function sepPeserta(): void
    {
        $this->formSep = true;
        if ($this->fetchSepHistory()) {
            flash('Data histori SEP berhasil dimuat.', 'success');
        }
    }

    public function konfirmasiHapusSep(string $noSep): void
    {
        $this->confirmHapusSepNo = $noSep;
    }

    public function batalHapusSep(): void
    {
        $this->confirmHapusSepNo = null;
    }

    public function hapusConfirmedSep(): void
    {
        if (! $this->confirmHapusSepNo) {
            return;
        }

        $noSep = $this->confirmHapusSepNo;
        $this->confirmHapusSepNo = null;
        $this->hapus($noSep);
    }

    public function hapus($noSep): void
    {
        $api = new VclaimController;
        $request = new Request([
            'noSep' => $noSep,
            'user' => auth()->user()->name ?? 'system',
        ]);
        $res = $api->sep_delete($request);

        if (($res->metadata->code ?? null) == '200') {
            if ($this->kunjungan && $this->kunjungan->sep === $noSep) {
                $this->kunjungan->update([
                    'sep' => null,
                    'nomorreferensi' => null,
                ]);
                if ($this->kunjungan->antrian) {
                    $this->kunjungan->antrian->update([
                        'sep' => null,
                        'nomorreferensi' => null,
                        'nomorsuratkontrol' => null,
                        'nomorrujukan' => null,
                    ]);
                }
            }
            activity('sep_delete')->log('Menghapus SEP BPJS pada modul berkas kunjungan.');
            $this->notifySep($res->metadata->message ?? 'SEP berhasil dihapus.', 'success');
            $this->fetchSepHistory();
            $this->dispatch('refreshPage');

            return;
        }

        $this->notifySep($res->metadata->message ?? 'Gagal menghapus SEP.', 'danger');
    }

    public function rujukanPeserta(): void
    {
        $noBpjs = $this->getNoBpjs();
        if (! $noBpjs) {
            flash('Nomor kartu BPJS pasien tidak ditemukan.', 'danger');

            return;
        }

        $api = new VclaimController;
        $request = new Request(['nomorkartu' => $noBpjs]);

        $this->rujukans = [];
        $this->rujukanrs = [];

        $resFktp = $api->rujukan_peserta($request);
        if (($resFktp->metadata->code ?? null) == '200') {
            $this->rujukans = (array) ($resFktp->response->rujukan ?? []);
        }

        $resRs = $api->rujukan_rs_peserta($request);
        if (($resRs->metadata->code ?? null) == '200') {
            $this->rujukanrs = (array) ($resRs->response->rujukan ?? []);
        }

        if (count($this->rujukans) > 0 || count($this->rujukanrs) > 0) {
            $this->formRujukan = true;
            flash('Data rujukan peserta berhasil dimuat.', 'success');

            return;
        }

        $message = $resFktp->metadata->message ?? $resRs->metadata->message ?? 'Data rujukan tidak ditemukan.';
        flash($message, 'danger');
    }

    public function cekPeserta(): void
    {
        $noBpjs = $this->getNoBpjs();
        if (! $noBpjs) {
            flash('Nomor kartu BPJS pasien tidak ditemukan.', 'danger');

            return;
        }

        $api = new VclaimController;
        $request = new Request([
            'nomorkartu' => $noBpjs,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        $this->peserta = null;
        $res = $api->peserta_nomorkartu($request);

        if (($res->metadata->code ?? null) == '200' && isset($res->response->peserta)) {
            $this->peserta = $res->response->peserta;
            $this->formPeserta = true;
            flash($res->metadata->message ?? 'Data peserta berhasil dimuat.', 'success');

            return;
        }

        flash($res->metadata->message ?? 'Gagal mengambil data peserta.', 'danger');
    }

    #[On('pilihPasien')]
    public function onPilihPasien(string $norm): void
    {
        $pasien = Pasien::where('norm', trim($norm))->first();
        if (! $pasien) {
            return;
        }

        $this->pasien = $pasien;
        $this->nomorkartu = trim((string) ($pasien->nomorkartu ?: ($this->kunjungan?->nomorkartu ?: ''))) ?: null;
        $this->peserta = null;
        $this->rujukans = [];
        $this->rujukanrs = [];
        $this->seps = [];
        $this->sepHistoryMessage = null;
        $this->sepinternals = [];
        $this->formPeserta = false;
        $this->formRujukan = false;
        $this->formSep = false;
        $this->formTambahSep = false;
        $this->searchingRujukanSep = false;
        $this->showSurkonSearchTable = false;
        $this->editingNoSep = null;
        $this->editingSepRaw = [];
        $this->formSepInternal = false;
        $this->formSurkon = false;
        $this->formRelasi = false;
        $this->relasiLoaded = false;
        $this->relasiChains = [];
        $this->relasiUnlinkedSurkons = [];
        $this->relasiSummary = [];
        $this->detailBerkasLoaded = false;
        $this->sepDetail = [];
        $this->sepDetailError = null;
        $this->surkonDetail = [];
        $this->surkonDetailNomor = null;
        $this->surkonDetailSumber = null;
        $this->surkonDetailError = null;
    }

    public function mount($kunjungan = null, $pasien = null, ?string $nomorkartu = null): void
    {
        $this->kunjungan = $kunjungan;
        $this->pasien = $pasien ?? $kunjungan?->pasien;
        $this->nomorkartu = trim((string) ($nomorkartu ?: ($this->kunjungan?->nomorkartu ?: $this->pasien?->nomorkartu))) ?: null;

        if ($this->kunjungan && method_exists($this->kunjungan, 'loadMissing')) {
            $this->kunjungan->loadMissing(['suratKontrol', 'units', 'dokters', 'antrian']);
        }
    }

    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-injured mr-1"></i> Berkas BPJS Kunjungan</h3>
            </div>
            <div class="card-body text-muted">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat berkas BPJS...
            </div>
        </div>
        HTML;
    }
}
