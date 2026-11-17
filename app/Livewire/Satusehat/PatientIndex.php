<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\PatientController;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class PatientIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterSync = 'all';

    // Quick lookup Satu Sehat (by NIK / IHS)
    public $lookupType = 'nik';
    public $lookupValue = '';
    public $lookupResult = null;

    // Modal state
    public $showFormModal = false;
    public $formMode = 'create'; // 'create' | 'patch'
    public $showDetailModal = false;
    public $detailJson = '';
    public $detailTitle = '';

    // Form fields (bridged dengan tabel pasiens + field tambahan FHIR)
    public $norm;
    public $nik;
    public $idpatient;
    public $nama;
    public $gender = 'L';
    public $tgl_lahir;
    public $alamat;
    public $city_name;
    public $postal_code = '';
    public $province_code = '';
    public $city_code = '';
    public $district_code = '';
    public $village_code = '';
    public $rt = '';
    public $rw = '';
    public $marital_status = 'U';
    public $multiple_birth = 0;
    public $deceased = false;
    public $contact_name = '';
    public $contact_phone = '';

    // Existing values di server Satu Sehat untuk JSON Patch "test" op
    public $existing_nama;
    public $existing_gender;
    public $existing_tgl_lahir;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSync()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Pasien::query();

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('nik', 'like', $search)
                    ->orWhere('norm', 'like', $search)
                    ->orWhere('nomorkartu', 'like', $search)
                    ->orWhere('idpatient', 'like', $search);
            });
        }

        if ($this->filterSync === 'synced') {
            $query->whereNotNull('idpatient')->where('idpatient', '!=', '');
        } elseif ($this->filterSync === 'unsynced') {
            $query->where(function ($q) {
                $q->whereNull('idpatient')->orWhere('idpatient', '');
            });
        }

        $pasiens = $query->orderBy('norm', 'desc')->paginate(15);

        $totalPasien = Pasien::count();
        $totalSynced = Pasien::whereNotNull('idpatient')->where('idpatient', '!=', '')->count();
        $totalUnsynced = $totalPasien - $totalSynced;

        return view('livewire.satusehat.patient-index', compact(
            'pasiens',
            'totalPasien',
            'totalSynced',
            'totalUnsynced'
        ))->title('Satu Sehat - Patient');
    }

    /**
     * GET: Cari langsung di server Satu Sehat berdasarkan NIK atau IHS Number.
     */
    public function cariSatuSehat()
    {
        if (empty($this->lookupValue)) {
            flash('Masukkan NIK atau IHS Number terlebih dahulu.', 'warning');
            return;
        }

        $api = new PatientController();
        if ($this->lookupType === 'ihs') {
            $res = $api->patient_by_id(new Request(['idpatient' => trim($this->lookupValue)]));
        } else {
            $res = $api->patient_by_nik(new Request(['nik' => trim($this->lookupValue)]));
        }

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Hasil Pencarian Satu Sehat (' . strtoupper($this->lookupType) . ': ' . $this->lookupValue . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET: Sync IHS Number dari Satu Sehat ke database lokal berdasarkan NIK pasien.
     */
    public function syncByNik($norm)
    {
        $pasien = Pasien::where('norm', $norm)->first();
        if (!$pasien || empty($pasien->nik)) {
            flash('Pasien tidak ditemukan atau belum memiliki NIK.', 'danger');
            return;
        }

        $api = new PatientController();
        $res = $api->get_patient_id(new Request(['nik' => $pasien->nik]));

        if ($res->metadata->code == 200) {
            flash('Berhasil sync Patient IHS Number untuk ' . $pasien->nama, 'success');
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET: Lihat detail resource Patient di Satu Sehat.
     */
    public function getPatientDetail($norm)
    {
        $pasien = Pasien::where('norm', $norm)->first();
        if (!$pasien) {
            flash('Data pasien tidak ditemukan.', 'danger');
            return;
        }

        $api = new PatientController();
        if (!empty($pasien->idpatient)) {
            $res = $api->patient_by_id(new Request(['idpatient' => $pasien->idpatient]));
        } elseif (!empty($pasien->nik)) {
            $res = $api->patient_by_nik(new Request(['nik' => $pasien->nik]));
        } else {
            flash('Pasien belum memiliki NIK maupun IHS Number.', 'warning');
            return;
        }

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Detail Satu Sehat - ' . $pasien->nama . ' (' . ($pasien->idpatient ?: $pasien->nik) . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailJson = '';
    }

    /**
     * Buka modal Create Patient ke Satu Sehat dari data database lokal.
     */
    public function openCreateModal($norm)
    {
        $this->fillFormFromPasien($norm);
        $this->formMode = 'create';
        $this->showFormModal = true;
    }

    /**
     * Buka modal Patch/Update Patient di Satu Sehat dari data database lokal.
     */
    public function openPatchModal($norm)
    {
        $this->fillFormFromPasien($norm);
        $this->formMode = 'patch';

        // Ambil nilai eksisting di Satu Sehat agar JSON Patch op "test" sesuai
        if (!empty($this->idpatient)) {
            $api = new PatientController();
            $res = $api->patient_by_id(new Request(['idpatient' => $this->idpatient]));
            if ($res->metadata->code == 200 && isset($res->response)) {
                $remote = $res->response;
                $this->existing_nama = $remote->name[0]->text ?? $this->nama;
                $this->existing_gender = $remote->gender ?? $this->gender;
                $this->existing_tgl_lahir = $remote->birthDate ?? $this->tgl_lahir;
            }
        }

        $this->showFormModal = true;
    }

    public function closeFormModal()
    {
        $this->showFormModal = false;
    }

    /**
     * Eksekusi Create atau Patch ke Satu Sehat + update data lokal.
     */
    public function submitForm()
    {
        $this->validate([
            'nik' => 'required',
            'nama' => 'required',
            'gender' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
        ]);

        $payloadRequest = new Request([
            'norm' => $this->norm,
            'idpatient' => $this->idpatient,
            'nik' => $this->nik,
            'nama' => $this->nama,
            'gender' => $this->gender,
            'tgl_lahir' => $this->tgl_lahir,
            'alamat' => $this->alamat,
            'city_name' => $this->city_name,
            'postal_code' => $this->postal_code,
            'province_code' => $this->province_code,
            'city_code' => $this->city_code,
            'district_code' => $this->district_code,
            'village_code' => $this->village_code,
            'rt' => $this->rt,
            'rw' => $this->rw,
            'marital_status' => $this->marital_status,
            'multiple_birth' => $this->multiple_birth,
            'deceased' => $this->deceased,
            'contact_name' => $this->contact_name,
            'contact_phone' => $this->contact_phone,
            'existing_nama' => $this->existing_nama,
            'existing_gender' => $this->existing_gender,
            'existing_tgl_lahir' => $this->existing_tgl_lahir,
        ]);

        $api = new PatientController();
        if ($this->formMode === 'create') {
            $res = $api->patient_create($payloadRequest);
        } else {
            $res = $api->patient_patch($payloadRequest);
        }

        if ($res->metadata->code == 200) {
            // Sinkronkan perubahan data ke database lokal pasiens
            $pasien = Pasien::where('norm', $this->norm)->first();
            if ($pasien) {
                $localGender = in_array(strtolower($this->gender), ['male', 'l']) ? 'L' : 'P';
                $updateData = [
                    'nik' => $this->nik,
                    'nama' => $this->nama,
                    'gender' => $localGender,
                    'tgl_lahir' => $this->tgl_lahir,
                    'alamat' => $this->alamat,
                ];
                if ($this->formMode === 'create') {
                    $newId = $res->response->id ?? $res->response->data->patient_id ?? null;
                    if ($newId) {
                        $updateData['idpatient'] = $newId;
                    }
                }
                $pasien->update($updateData);
            }

            $msg = $this->formMode === 'create'
                ? 'Patient berhasil dibuat di Satu Sehat!'
                : 'Patient berhasil di-update (PATCH) di Satu Sehat!';
            flash($msg, 'success');
            $this->showFormModal = false;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    protected function fillFormFromPasien($norm)
    {
        $pasien = Pasien::where('norm', $norm)->firstOrFail();

        $this->norm = $pasien->norm;
        $this->nik = $pasien->nik;
        $this->idpatient = $pasien->idpatient;
        $this->nama = $pasien->nama;
        $this->gender = $pasien->gender ?: 'L';
        $this->tgl_lahir = $pasien->tgl_lahir;
        $this->alamat = $pasien->alamat;
        $this->postal_code = '';
        $this->rt = '';
        $this->rw = '';
        $this->marital_status = 'U';
        $this->multiple_birth = 0;
        $this->deceased = false;
        $this->contact_name = '';
        $this->contact_phone = '';

        $admin = PatientController::resolveAdministrativeCodes(
            $pasien->provinsi_id,
            $pasien->kabupaten_id,
            $pasien->kecamatan_id,
            $pasien->desa_id
        );

        $this->province_code = $admin['province'];
        $this->city_code = $admin['city'];
        $this->city_name = $admin['city_name'] ?: $pasien->kabupaten_id;
        $this->district_code = $admin['district'];
        $this->village_code = $admin['village'];

        $this->existing_nama = $pasien->nama;
        $this->existing_gender = $pasien->gender;
        $this->existing_tgl_lahir = $pasien->tgl_lahir;
    }
}
