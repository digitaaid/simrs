<?php

namespace App\Livewire\Pendaftaran;

use App\Http\Controllers\SatuSehatController;
use App\Http\Controllers\VclaimController;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\WithPagination;

#[Lazy(bundle: true)]
class ModalPasienRajal extends Component
{
    use WithPagination;

    public $search = '';
    public $form = false;

    // Form fields (Standar SatuSehat & SIMRS terbaru)
    public $id, $norm, $nama, $nomorkartu, $nik, $jenis_identitas = 'NIK', $no_paspor, $nik_ibu, $idpatient;
    public $nohp, $no_telp_rumah, $email, $gender, $bahasa = 'id-ID', $status_pernikahan;
    public $tempat_lahir, $tgl_lahir, $multiple_birth = 0;
    public $hakkelas, $jenispeserta, $fktp;
    public $desa_id, $kecamatan_id, $kabupaten_id, $provinsi_id, $alamat, $rt, $rw, $kode_pos, $negara = 'ID';
    public $nama_ibu_kandung, $nama_kontak, $no_hp_kontak, $hubungan_kontak = 'C';
    public $status = 1, $is_meninggal = false, $tgl_meninggal, $keterangan;

    public $kabupatens = [], $provinsis = [], $kecamatans = [], $desas = [], $tempatLahirList = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = '%' . $this->search . '%';
        $pasiens = Pasien::where(function ($query) use ($search) {
            $query->where('nama', 'like', $search)
                ->orWhere('nik', 'like', $search)
                ->orWhere('norm', 'like', $search)
                ->orWhere('nomorkartu', 'like', $search)
                ->orWhere('alamat', 'like', $search)
                ->orWhere('desa_id', 'like', $search)
                ->orWhere('kecamatan_id', 'like', $search)
                ->orWhere('kabupaten_id', 'like', $search)
                ->orWhere('provinsi_id', 'like', $search);
        })
            ->where('status', 1)
            ->orderBy('norm', 'desc')
            ->paginate(10);

        return view('livewire.pendaftaran.modal-pasien-rajal', compact('pasiens'));
    }

    public function tambahPasien()
    {
        if ($this->form) {
            $this->closeForm();
            return;
        }

        $this->resetForm();
        $this->provinsis = Provinsi::orderBy('name')->pluck('name', 'code')->toArray();
        $this->tempatLahirList = Kabupaten::orderBy('name')->pluck('name', 'code')->toArray();
        $this->form = true;
        $this->dispatchWilayahUpdated(true);
    }

    public function closeForm()
    {
        $this->form = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->resetValidation();
        $this->reset([
            'id', 'norm', 'nama', 'nomorkartu', 'nik', 'no_paspor', 'nik_ibu', 'idpatient',
            'nohp', 'no_telp_rumah', 'email', 'gender', 'status_pernikahan',
            'tempat_lahir', 'tgl_lahir', 'hakkelas', 'jenispeserta', 'fktp',
            'desa_id', 'kecamatan_id', 'kabupaten_id', 'provinsi_id', 'alamat',
            'rt', 'rw', 'kode_pos', 'nama_ibu_kandung', 'nama_kontak', 'no_hp_kontak',
            'tgl_meninggal', 'keterangan',
        ]);
        $this->jenis_identitas = 'NIK';
        $this->bahasa = 'id-ID';
        $this->multiple_birth = 0;
        $this->negara = 'ID';
        $this->hubungan_kontak = 'C';
        $this->status = 1;
        $this->is_meninggal = false;
        $this->kabupatens = [];
        $this->kecamatans = [];
        $this->desas = [];
    }

    public function editPasien($id)
    {
        $this->resetForm();
        $pasien = Pasien::findOrFail($id);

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

        $this->loadWilayahOptions();
        $this->form = true;
        $this->dispatchWilayahUpdated(true);
    }

    private function findProvinsi($value)
    {
        if (!$value) {
            return null;
        }

        return Provinsi::where('name', $value)->orWhere('code', $value)->first();
    }

    private function findKabupaten($value, ?Provinsi $provinsi = null)
    {
        if (!$value) {
            return null;
        }

        if ($provinsi) {
            $scoped = Kabupaten::where('province_code', $provinsi->code)
                ->where(function ($query) use ($value) {
                    $query->where('name', $value)->orWhere('code', $value);
                })
                ->first();

            if ($scoped) {
                return $scoped;
            }
        }

        return Kabupaten::where('name', $value)->orWhere('code', $value)->first();
    }

    private function findKecamatan($value, ?Kabupaten $kabupaten = null)
    {
        if (!$value) {
            return null;
        }

        if ($kabupaten) {
            $scoped = Kecamatan::where('city_code', $kabupaten->code)
                ->where(function ($query) use ($value) {
                    $query->where('name', $value)->orWhere('code', $value);
                })
                ->first();

            if ($scoped) {
                return $scoped;
            }
        }

        return Kecamatan::where('name', $value)->orWhere('code', $value)->first();
    }

    private function loadWilayahOptions()
    {
        $this->provinsis = Provinsi::orderBy('name')->pluck('name', 'code')->toArray();
        $this->tempatLahirList = Kabupaten::orderBy('name')->pluck('name', 'code')->toArray();

        $provinsi = $this->findProvinsi($this->provinsi_id);
        $this->kabupatens = $provinsi
            ? Kabupaten::where('province_code', $provinsi->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $kabupaten = $this->findKabupaten($this->kabupaten_id, $provinsi);
        $this->kecamatans = $kabupaten
            ? Kecamatan::where('city_code', $kabupaten->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $kecamatan = $this->findKecamatan($this->kecamatan_id, $kabupaten);
        $this->desas = $kecamatan
            ? Kelurahan::where('district_code', $kecamatan->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];
    }

    public function nonaktifPasien($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->status = 0;
        $pasien->save();
        flash('Pasien ' . $pasien->nama . ' berhasil dinonaktifkan', 'success');
    }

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

        try {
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

            $this->dispatch('pilihPasien', norm: $pasien->norm);
            flash('Pasien ' . $pasien->nama . ' berhasil disimpan', 'success');
            $this->closeForm();
        } catch (\Throwable $th) {
            flash($th->getMessage(), 'danger');
        }
    }

    public function pilihPasien($norm)
    {
        $this->dispatch('pilihPasien', norm: $norm);
    }

    private function dispatchWilayahUpdated(bool $includeStatic = false)
    {
        $payload = [
            'includeStatic' => $includeStatic,
            'kabupaten_id' => $this->kabupaten_id,
            'kabupatens' => $this->kabupatens,
            'kecamatan_id' => $this->kecamatan_id,
            'kecamatans' => $this->kecamatans,
            'desa_id' => $this->desa_id,
            'desas' => $this->desas,
        ];

        if ($includeStatic) {
            $payload['tempat_lahir'] = $this->tempat_lahir;
            $payload['tempatLahirList'] = $this->tempatLahirList;
            $payload['provinsi_id'] = $this->provinsi_id;
            $payload['provinsis'] = $this->provinsis;
        }

        $this->dispatch('wilayah-updated', wilayah: $payload);
    }

    public function updatedTempatLahir()
    {
        // Select2 dikelola melalui wire:ignore
    }

    public function updatedProvinsiId($value)
    {
        $this->kabupaten_id = null;
        $this->kecamatan_id = null;
        $this->desa_id = null;
        $this->kecamatans = [];
        $this->desas = [];

        $provinsi = $this->findProvinsi($value);
        $this->kabupatens = $provinsi
            ? Kabupaten::where('province_code', $provinsi->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatchWilayahUpdated(false);
    }

    public function updatedKabupatenId($value)
    {
        $this->kecamatan_id = null;
        $this->desa_id = null;
        $this->desas = [];

        $provinsi = $this->findProvinsi($this->provinsi_id);
        $kabupaten = $this->findKabupaten($value, $provinsi);
        $this->kecamatans = $kabupaten
            ? Kecamatan::where('city_code', $kabupaten->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatchWilayahUpdated(false);
    }

    public function updatedKecamatanId($value)
    {
        $this->desa_id = null;

        $provinsi = $this->findProvinsi($this->provinsi_id);
        $kabupaten = $this->findKabupaten($this->kabupaten_id, $provinsi);
        $kecamatan = $this->findKecamatan($value, $kabupaten);
        $this->desas = $kecamatan
            ? Kelurahan::where('district_code', $kecamatan->code)->orderBy('name')->pluck('name', 'code')->toArray()
            : [];

        $this->dispatchWilayahUpdated(false);
    }

    public function updatedDesaId()
    {
        // Select2 dikelola melalui wire:ignore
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
        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest(
            'GET',
            '/Patient?identifier=https://fhir.kemkes.go.id/id/nik|' . $nik
        );
        $res = $api->responseSatuSehat($response->json());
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

    public function cariNoRM()
    {
        $pasien = Pasien::where('norm', $this->norm)->first();
        if ($pasien) {
            $this->nomorkartu = $pasien->nomorkartu;
            $this->nik = $pasien->nik;
            $this->norm = $pasien->norm;
            $this->nama = $pasien->nama;
            $this->nohp = $pasien->nohp;
            $this->hakkelas = $pasien->hakkelas;
            $this->tgl_lahir = $pasien->tgl_lahir?->format('Y-m-d');
            $this->gender = $pasien->gender;
            $this->jenispeserta = $pasien->jenispeserta;
        }
    }
}
