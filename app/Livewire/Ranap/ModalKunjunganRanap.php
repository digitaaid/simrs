<?php

namespace App\Livewire\Ranap;

use App\Http\Controllers\AplicaresController;
use App\Http\Controllers\VclaimController;
use App\Models\Bed;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kamar;
use App\Models\Kunjungan;
use App\Models\KunjunganLokasiHistory;
use App\Models\Pasien;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

#[Lazy(bundle: true)]
class ModalKunjunganRanap extends Component
{
    public $kunjungan;
    public $jaminans, $units, $dokters, $beds = [];
    public $norm, $nohp, $nomorkartu, $nama, $bed, $nik, $tgl_lahir, $jenispeserta, $fktp, $hakkelas, $gender;
    public $kode, $counter, $tgl_masuk, $unit, $dokter, $cara_masuk, $jeniskunjungan, $penjamin, $nomorreferensi, $sep;

    public function render()
    {
        return view('livewire.ranap.modal-kunjungan-ranap');
    }

    protected function formatTanggalLahir($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $th) {
            return null;
        }
    }

    protected function fillFromPasien(Pasien $pasien): void
    {
        $this->nomorkartu = $pasien->nomorkartu;
        $this->nik = $pasien->nik;
        $this->norm = $pasien->norm;
        $this->nama = $pasien->nama;
        $this->nohp = $pasien->nohp;
        $this->hakkelas = $pasien->hakkelas;
        $this->tgl_lahir = $this->formatTanggalLahir($pasien->tgl_lahir);
        $this->gender = $pasien->gender;
        $this->jenispeserta = $pasien->jenispeserta;
        $this->fktp = $pasien->fktp ?? $this->fktp;
    }

    protected function syncAplicaresBed($kamarId): void
    {
        if (!$kamarId) {
            return;
        }

        try {
            $kamar = Kamar::with('beds')->find($kamarId);
            if (!$kamar) {
                return;
            }

            $tersedia = $kamar->beds
                ->filter(fn ($item) => (int) $item->status === 0 && !$item->terisi)
                ->count();

            $request = new Request([
                'data' => [
                    'kodekelas' => (string) $kamar->kodekelas,
                    'koderuang' => (string) $kamar->koderuang,
                    'namaruang' => 'RUANG ' . $kamar->namaruang,
                    'kapasitas' => (string) ($kamar->kapasitastotal ?? 0),
                    'tersedia' => (string) $tersedia,
                    'tersediapria' => (string) ($kamar->kapasitaspria ?? 0),
                    'tersediawanita' => (string) ($kamar->kapasitaswanita ?? 0),
                    'tersediapriawanita' => (string) ($kamar->kapasitaspriawanita ?? 0),
                ],
            ]);

            $api = new AplicaresController();
            $api->update_ketersediaan_kamar($request);
        } catch (\Throwable $th) {
            // Abaikan error bridging Aplicares agar proses simpan kunjungan ranap tetap berjalan
        }
    }

    public function mount($kunjungan = null)
    {
        $this->kunjungan = $kunjungan;
        if ($kunjungan) {
            $this->beds = $kunjungan->unit ? Bed::where('koderuang', $kunjungan->unit)->get() : [];
            $this->bed = $kunjungan->bed_id;
            $this->nomorkartu = $kunjungan->nomorkartu;
            $this->nik = $kunjungan->pasien?->nik ?? $kunjungan->nik;
            $this->nohp = $kunjungan->pasien?->nohp;
            $this->norm = $kunjungan->norm;
            $this->nama = $kunjungan->nama;
            $this->tgl_lahir = $this->formatTanggalLahir($kunjungan->tgl_lahir);
            $this->gender = $kunjungan->gender;
            $this->hakkelas = $kunjungan->kelas;
            $this->jenispeserta = $kunjungan->penjamin;
            $this->kode = $kunjungan->kode;
            $this->counter = $kunjungan->counter;
            $this->tgl_masuk = $kunjungan->tgl_masuk
                ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i')
                : now()->format('Y-m-d\TH:i');
            $this->unit = $kunjungan->unit;
            $this->dokter = $kunjungan->dokter;
            $this->cara_masuk = $kunjungan->cara_masuk;
            $this->jeniskunjungan = $kunjungan->jeniskunjungan ?: '6';
            $this->penjamin = $kunjungan->jaminan;
            $this->nomorreferensi = $kunjungan->nomorreferensi;
            $this->sep = $kunjungan->sep;
        } else {
            $this->tgl_masuk = now()->format('Y-m-d\TH:i');
            $this->jeniskunjungan = '6';
        }
        $this->jaminans = Jaminan::pluck('nama', 'kode');
        $this->units = Unit::where("jenis", "Pelayanan Rawat Inap")->pluck('nama', 'kode');
        $this->dokters = Dokter::where('status', 1)->pluck('nama', 'kode');
    }

    public function updatedUnit($value)
    {
        $this->beds = $value ? Bed::where('koderuang', $value)->get() : [];
        $this->bed = null;
    }

    public function cariNomorKartu()
    {
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
        }
        $api = new VclaimController();
        $res = $api->peserta_nomorkartu($request);
        if (($res->metadata->code ?? null) == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik ?? $pasien?->nik;
            $this->tgl_lahir = $this->formatTanggalLahir($peserta->tglLahir ?? null) ?? $this->tgl_lahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? $this->fktp;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? $this->jenispeserta;
            $this->hakkelas = $peserta->hakKelas->kode ?? $this->hakkelas;
            $this->gender = $peserta->sex ?? $this->gender;
            flash($res->metadata->message, 'success');
        } elseif ($pasien) {
            flash('Data pasien ' . $pasien->nama . ' ditemukan dari database. (' . ($res->metadata->message ?? 'VClaim BPJS tidak terhubung') . ')', 'warning');
        } else {
            flash($res->metadata->message ?? 'Gagal terhubung ke VClaim BPJS.', 'danger');
        }
    }

    public function cariNIK()
    {
        $request = new Request([
            'nik' => $this->nik,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nik', $this->nik)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
        }
        $api = new VclaimController();
        $res = $api->peserta_nik($request);
        if (($res->metadata->code ?? null) == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $this->formatTanggalLahir($peserta->tglLahir ?? null) ?? $this->tgl_lahir;
            $this->fktp = $peserta->provUmum->nmProvider ?? $this->fktp;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan ?? $this->jenispeserta;
            $this->hakkelas = $peserta->hakKelas->kode ?? $this->hakkelas;
            $this->gender = $peserta->sex ?? $this->gender;
            flash($res->metadata->message, 'success');
        } elseif ($pasien) {
            flash('Data pasien ' . $pasien->nama . ' ditemukan dari database. (' . ($res->metadata->message ?? 'VClaim BPJS tidak terhubung') . ')', 'warning');
        } else {
            flash($res->metadata->message ?? 'Gagal terhubung ke VClaim BPJS.', 'danger');
        }
    }

    #[On('pilihPasien')]
    public function onPilihPasien($norm)
    {
        $this->norm = $norm;
        $this->cariNoRM();
    }

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->fillFromPasien($pasien);
            flash('Data pasien ' . $pasien->nama . ' ditemukan.', 'success');
        } else {
            flash('Pasien dengan No RM ' . $this->norm . ' tidak ditemukan.', 'danger');
        }
    }

    public function editKunjungan()
    {
        $this->validate([
            'norm' => 'required',
            'nomorkartu' => 'nullable',
            'nik' => 'nullable|digits:16',
            'nama' => 'required',
            'nohp' => 'nullable',
            'tgl_lahir' => 'required|date',
            'gender' => 'required',
            'hakkelas' => 'nullable',
            'jenispeserta' => 'nullable',
            'tgl_masuk' => 'required|date',
            'penjamin' => 'required',
            'unit' => 'required',
            'bed' => 'required',
            'dokter' => 'required',
            'cara_masuk' => 'required',
            'jeniskunjungan' => 'required',
        ]);

        $pasien = Pasien::firstWhere('norm', $this->norm);
        if (!$pasien) {
            return flash('Pasien dengan No RM ' . $this->norm . ' belum terdaftar. Silakan daftarkan pada menu Data Pasien terlebih dahulu.', 'danger');
        }

        if (!$this->kode) {
            $kunjunganaktif = Kunjungan::with('units')
                ->where('norm', $this->norm)
                ->where('status', 1)
                ->first();
            if ($kunjunganaktif) {
                return flash('Pasien atas nama ' . $kunjunganaktif->nama . ' masih memiliki kunjungan aktif ke ' . ($kunjunganaktif->units?->nama ?? '-') . ' (' . $kunjunganaktif->tgl_masuk . ')', 'danger');
            }
        }

        $unit = Unit::firstWhere('kode', $this->unit);
        $kamar = $unit ? Kamar::firstWhere('unit_id', $unit->id) : null;
        $bed = Bed::find($this->bed);
        $oldBedId = $this->kunjungan?->bed_id;

        if (!$bed) {
            return flash('Data bed tidak ditemukan.', 'danger');
        }

        if (((int) $bed->status === 1 || $bed->terisi) && $bed->id != $oldBedId) {
            $this->beds = Bed::where('koderuang', $this->unit)->get();
            return flash('BED ' . $bed->nomorbed . ' sudah terisi / dipakai pasien lain. Silakan pilih bed yang kosong.', 'danger');
        }

        try {
            DB::beginTransaction();

            $pasien->update([
                'nomorkartu' => $this->nomorkartu,
                'nik' => $this->nik,
                'nama' => $this->nama,
                'nohp' => $this->nohp,
                'tgl_lahir' => $this->tgl_lahir,
                'gender' => $this->gender,
                'hakkelas' => $this->hakkelas,
                'jenispeserta' => $this->jenispeserta,
            ]);

            if (!$this->kode) {
                $this->kode = strtoupper(uniqid());
            }
            if (!$this->counter) {
                $this->counter = Kunjungan::nextCounter($this->norm);
            }

            $kunjunganranap = Kunjungan::updateOrCreate(
                [
                    'kode' => $this->kode,
                ],
                [
                    'counter' => $this->counter,
                    'tgl_masuk' => Carbon::parse($this->tgl_masuk),
                    'jaminan' => $this->penjamin,
                    'nomorkartu' => $this->nomorkartu ?: '-',
                    'nik' => $this->nik,
                    'norm' => $this->norm,
                    'nama' => $this->nama,
                    'tgl_lahir' => $this->tgl_lahir,
                    'gender' => $this->gender,
                    'kelas' => $this->hakkelas ?: '-',
                    'penjamin' => $this->jenispeserta ?: '-',
                    'unit' => $this->unit,
                    'dokter' => $this->dokter,
                    'kamar_id' => $kamar?->id ?? $bed->kamar_id,
                    'bed_id' => $bed->id,
                    'jeniskunjungan' => $this->jeniskunjungan,
                    'nomorreferensi' => $this->nomorreferensi,
                    'sep' => $this->sep,
                    'cara_masuk' => $this->cara_masuk,
                    'status' => 1,
                    'user1' => auth()->user()->id,
                ]
            );

            // Sinkronisasi status bed dengan menu Kamar & Bed Rawat Inap (/kamar-bed)
            $bed->update([
                'status' => 1,
                'user' => auth()->user()->id,
                'pic' => auth()->user()->name,
            ]);

            $oldKamarId = null;
            if ($oldBedId && $oldBedId != $bed->id) {
                $oldBed = Bed::find($oldBedId);
                if ($oldBed && !Kunjungan::where('bed_id', $oldBed->id)->where('status', 1)->exists()) {
                    $oldBed->update([
                        'status' => 0,
                        'user' => auth()->user()->id,
                        'pic' => auth()->user()->name,
                    ]);
                    $oldKamarId = $oldBed->kamar_id;
                }
            }

            if (Schema::hasTable('kunjungan_lokasi_histories') && !KunjunganLokasiHistory::where('kunjungan_id', $kunjunganranap->id)->exists()) {
                KunjunganLokasiHistory::create([
                    'kunjungan_id' => $kunjunganranap->id,
                    'kodekunjungan' => $kunjunganranap->kode,
                    'unit_id' => $unit?->id,
                    'id_location' => $unit?->idlocation,
                    'nama_lokasi' => $unit?->nama ?? 'Rawat Inap',
                    'status_encounter' => 'arrived',
                    'waktu_mulai' => Carbon::parse($this->tgl_masuk),
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();

            if ($oldKamarId && $oldKamarId != $bed->kamar_id) {
                $this->syncAplicaresBed($oldKamarId);
            }
            $this->syncAplicaresBed($bed->kamar_id);

            Alert::success('Success', 'Kunjungan Rawat Inap berhasil disimpan');
            flash('Kunjungan Rawat Inap Berhasil Disimpan', 'success');
            $url = route('pendaftaran.ranap.proses', $kunjunganranap->kode);
            return redirect()->to($url);
        } catch (\Throwable $th) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return flash('Gagal menyimpan kunjungan rawat inap: ' . $th->getMessage(), 'danger');
        }
    }
}
