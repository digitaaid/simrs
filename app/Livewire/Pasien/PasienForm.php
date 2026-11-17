<?php

namespace App\Livewire\Pasien;

use App\Http\Controllers\SatuSehatController;
use App\Http\Controllers\VclaimController;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class PasienForm extends Component
{
    public $id, $norm, $nama, $nomorkartu, $nik, $jenis_identitas = 'NIK', $no_paspor, $nik_ibu, $idpatient;
    public $nohp, $no_telp_rumah, $email, $gender, $bahasa = 'id-ID', $status_pernikahan;
    public $tempat_lahir, $tgl_lahir, $multiple_birth = 0;
    public $hakkelas, $jenispeserta, $fktp;
    public $desa_id, $kecamatan_id, $kabupaten_id, $provinsi_id, $alamat, $rt, $rw, $kode_pos, $negara = 'ID';
    public $nama_ibu_kandung, $nama_kontak, $no_hp_kontak, $hubungan_kontak = 'C';
    public $status = 1, $is_meninggal = false, $tgl_meninggal, $keterangan;

    public $kabupatens = [], $provinsis = [], $kecamatans = [], $desas = [];

    public function store()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'norm' => 'nullable|string|max:50|unique:pasiens,norm,' . ($this->id ?: 'NULL') . ',id',
            'nohp' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string',
            'gender' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'multiple_birth' => 'nullable|integer|min:0',
            'tgl_meninggal' => 'nullable|date',
        ]);

        if ($this->id) {
            $pasien = Pasien::findOrFail($this->id);
            if ($this->norm) {
                $pasien->norm = $this->norm;
            }
        } else {
            $pasien = new Pasien();
            if ($this->norm) {
                $pasien->norm = $this->norm;
            } else {
                $lastNorm = Pasien::withTrashed()->orderByDesc('id')->value('norm');
                $nextNumber = is_numeric($lastNorm) ? ((int) $lastNorm + 1) : (Pasien::withTrashed()->count() + 1);
                $pasien->norm = sprintf('%06d', $nextNumber);
            }
        }

        $pasien->nomorkartu = $this->nomorkartu;
        $pasien->nik = $this->nik;
        $pasien->jenis_identitas = $this->jenis_identitas ?: 'NIK';
        $pasien->no_paspor = $this->no_paspor;
        $pasien->nik_ibu = $this->nik_ibu;
        $pasien->idpatient = $this->idpatient;
        $pasien->nama = $this->nama;
        $pasien->nohp = $this->nohp;
        $pasien->no_telp_rumah = $this->no_telp_rumah;
        $pasien->email = $this->email;
        $pasien->gender = $this->gender;
        $pasien->bahasa = $this->bahasa ?: 'id-ID';
        $pasien->status_pernikahan = $this->status_pernikahan ?: null;
        $pasien->tempat_lahir = $this->tempat_lahir;
        $pasien->tgl_lahir = $this->tgl_lahir;
        $pasien->multiple_birth = (int) ($this->multiple_birth ?? 0);
        $pasien->hakkelas = $this->hakkelas;
        $pasien->jenispeserta = $this->jenispeserta;
        $pasien->fktp = $this->fktp;
        $pasien->desa_id = $this->desa_id;
        $pasien->kecamatan_id = $this->kecamatan_id;
        $pasien->kabupaten_id = $this->kabupaten_id;
        $pasien->provinsi_id = $this->provinsi_id;
        $pasien->alamat = $this->alamat;
        $pasien->rt = $this->rt;
        $pasien->rw = $this->rw;
        $pasien->kode_pos = $this->kode_pos;
        $pasien->negara = $this->negara ?: 'ID';
        $pasien->nama_ibu_kandung = $this->nama_ibu_kandung;
        $pasien->nama_kontak = $this->nama_kontak;
        $pasien->no_hp_kontak = $this->no_hp_kontak;
        $pasien->hubungan_kontak = $this->hubungan_kontak ?: 'C';
        $pasien->status = $this->status ?: 1;
        $pasien->is_meninggal = (bool) $this->is_meninggal;
        $pasien->tgl_meninggal = $this->is_meninggal && $this->tgl_meninggal ? $this->tgl_meninggal : null;
        $pasien->keterangan = $this->keterangan;
        $pasien->user = Auth::id();
        $pasien->pic = Auth::user()->name;
        $pasien->save();

        Alert::success('Success', 'Pasien ' . $pasien->nama . ' berhasil disimpan');
        return redirect()->route('pasien.index');
    }

    public function updatedTempatLahir()
    {
        $this->kabupatens = Kabupaten::where('name', 'like', '%' . $this->tempat_lahir . '%')->limit(20)->pluck('name', 'code');
    }

    public function updatedProvinsiId()
    {
        $this->provinsis = Provinsi::where('name', 'like', '%' . $this->provinsi_id . '%')->limit(20)->pluck('name', 'code');
    }

    public function updatedKabupatenId()
    {
        $this->kabupatens = [];
        $provinsi = Provinsi::where('name', $this->provinsi_id)->first();
        if ($provinsi) {
            $this->kabupatens = Kabupaten::where('province_code', $provinsi->code)
                ->where('name', 'like', '%' . $this->kabupaten_id . '%')
                ->limit(20)
                ->pluck('name', 'code');
        }
    }

    public function updatedKecamatanId()
    {
        $this->kecamatans = [];
        $kabupaten = Kabupaten::where('name', $this->kabupaten_id)->first();
        if ($kabupaten) {
            $this->kecamatans = Kecamatan::where('city_code', $kabupaten->code)
                ->where('name', 'like', '%' . $this->kecamatan_id . '%')
                ->limit(20)
                ->pluck('name', 'code');
        }
    }

    public function updatedDesaId()
    {
        $this->desas = [];
        $kecamatan = Kecamatan::where('name', $this->kecamatan_id)->first();
        if ($kecamatan) {
            $this->desas = Kelurahan::where('district_code', $kecamatan->code)
                ->where('name', 'like', '%' . $this->desa_id . '%')
                ->limit(20)
                ->pluck('name', 'code');
        }
    }

    public function cariNomorKartu()
    {
        $request = new Request([
            'nomorkartu' => $this->nomorkartu,
            'tanggal' => now()->format('Y-m-d'),
        ]);
        $pasien = Pasien::where('nomorkartu', $this->nomorkartu)->first();
        if ($pasien) {
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController();
        $res = $api->peserta_nomorkartu($request);
        if ($res->metadata->code == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan;
            $this->hakkelas = $peserta->hakKelas->kode;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message, 'danger');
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
            $this->norm = $pasien->norm;
            $this->nohp = $pasien->nohp;
        }
        $api = new VclaimController();
        $res = $api->peserta_nik($request);
        if ($res->metadata->code == 200) {
            $peserta = $res->response->peserta;
            $this->nama = $peserta->nama;
            $this->nomorkartu = $peserta->noKartu;
            $this->nik = $peserta->nik;
            $this->tgl_lahir = $peserta->tglLahir;
            $this->fktp = $peserta->provUmum->nmProvider;
            $this->jenispeserta = $peserta->jenisPeserta->keterangan;
            $this->hakkelas = $peserta->hakKelas->kode;
            $this->gender = $peserta->sex;
            flash($res->metadata->message, 'success');
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    public function cariIdPatient($nik = null)
    {
        $nik = $nik ?: $this->nik;
        if (!$nik) {
            flash('NIK harus diisi terlebih dahulu untuk mencari IdPatient SatuSehat', 'danger');
            return;
        }

        $pasien = Pasien::where('nik', $nik)->first();
        $res = $this->patient_by_nik($nik);
        if ($res->metadata->code == 200) {
            if (!empty($res->response->entry)) {
                $id = $res->response->entry[0]->resource->id;
                $this->idpatient = $id;
                if ($pasien) {
                    $pasien->update(['idpatient' => $id]);
                }
                flash('Data Pasien sudah disinkronkan SatuSehat', 'success');
            } else {
                flash('Data Pasien tidak ditemukan di SatuSehat', 'danger');
            }
        } else {
            flash($res->metadata->message ?? 'Gagal mencari data di SatuSehat', 'danger');
        }
    }

    public function patient_by_nik($nik)
    {
        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest(
            'GET',
            '/Patient?identifier=https://fhir.kemkes.go.id/id/nik|' . $nik
        );
        return $api->responseSatuSehat($response->json());
    }

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nohp = $pasien->nohp;
        }
    }

    public function mount($norm = null)
    {
        if ($norm) {
            $this->norm = $norm;
        }
        $pasien = $this->norm ? Pasien::firstWhere('norm', $this->norm) : null;
        if ($pasien) {
            $this->id = $pasien->id;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->jenis_identitas = $pasien->jenis_identitas ?? 'NIK';
            $this->no_paspor = $pasien->no_paspor;
            $this->nik_ibu = $pasien->nik_ibu;
            $this->idpatient = $pasien->idpatient;
            $this->nohp = $pasien->nohp;
            $this->no_telp_rumah = $pasien->no_telp_rumah;
            $this->email = $pasien->email;
            $this->gender = $pasien->gender;
            $this->bahasa = $pasien->bahasa ?? 'id-ID';
            $this->status_pernikahan = $pasien->status_pernikahan;
            $this->tempat_lahir = $pasien->tempat_lahir;
            $this->tgl_lahir = $pasien->tgl_lahir?->format('Y-m-d');
            $this->multiple_birth = $pasien->multiple_birth ?? 0;
            $this->hakkelas = $pasien->hakkelas;
            $this->jenispeserta = $pasien->jenispeserta;
            $this->fktp = $pasien->fktp;
            $this->desa_id = $pasien->desa_id;
            $this->kecamatan_id = $pasien->kecamatan_id;
            $this->kabupaten_id = $pasien->kabupaten_id;
            $this->provinsi_id = $pasien->provinsi_id;
            $this->alamat = $pasien->alamat;
            $this->rt = $pasien->rt;
            $this->rw = $pasien->rw;
            $this->kode_pos = $pasien->kode_pos;
            $this->negara = $pasien->negara ?? 'ID';
            $this->nama_ibu_kandung = $pasien->nama_ibu_kandung;
            $this->nama_kontak = $pasien->nama_kontak;
            $this->no_hp_kontak = $pasien->no_hp_kontak;
            $this->hubungan_kontak = $pasien->hubungan_kontak ?? 'C';
            $this->status = $pasien->status;
            $this->is_meninggal = (bool) $pasien->is_meninggal;
            $this->tgl_meninggal = $pasien->tgl_meninggal?->format('Y-m-d\TH:i');
            $this->keterangan = $pasien->keterangan;
        }
    }

    public function render()
    {
        $pasien = $this->norm ? Pasien::firstWhere('norm', $this->norm) : null;
        return view('livewire.pasien.pasien-form')->title('Pasien ' . ($pasien ? $pasien->nama : 'Baru'));
    }
}
