<?php

namespace App\Livewire\Apoteker;

use App\Http\Controllers\PractitionerController;
use App\Models\Apoteker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ApotekerIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $filterSatuSehat = '';
    public $sortBy = 'nama';
    public $sortDirection = 'asc';
    public $perPage = 15;

    // Modal flags
    public $formModal = false;
    public $deleteModal = false;

    // Delete target
    public $deleteId, $deleteNama, $deleteKode, $deleteNik;

    // Form fields
    public $apotekerId;
    public $nama, $kode, $nik, $idpractitioner, $title, $gender = 'L', $sipa, $status = 1;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterSatuSehat()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sort($field)
    {
        $allowed = ['kode', 'nama', 'nik', 'idpractitioner', 'status', 'updated_at'];
        if (!in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $search = '%' . trim($this->search) . '%';

        $apotekers = Apoteker::query()
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', $search)
                        ->orWhere('kode', 'like', $search)
                        ->orWhere('nik', 'like', $search)
                        ->orWhere('idpractitioner', 'like', $search)
                        ->orWhere('title', 'like', $search)
                        ->orWhere('sipa', 'like', $search);
                });
            })
            ->when($this->filterStatus !== '', function ($q) {
                $q->where('status', (int) $this->filterStatus);
            })
            ->when($this->filterSatuSehat === 'synced', function ($q) {
                $q->whereNotNull('idpractitioner')->where('idpractitioner', '!=', '');
            })
            ->when($this->filterSatuSehat === 'unsynced', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('idpractitioner')->orWhere('idpractitioner', '');
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.apoteker.apoteker-index', compact('apotekers'))->title('Apoteker');
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->resetValidation();
        $this->formModal = true;
    }

    public function openEdit(int $id)
    {
        $this->resetForm();
        $this->resetValidation();

        $apoteker = Apoteker::findOrFail($id);
        $this->apotekerId = $apoteker->id;
        $this->nama = $apoteker->nama;
        $this->kode = $apoteker->kode;
        $this->nik = $apoteker->nik;
        $this->idpractitioner = $apoteker->idpractitioner;
        $this->title = $apoteker->title;
        $this->gender = $apoteker->gender ?: 'L';
        $this->sipa = $apoteker->sipa;
        $this->status = (int) $apoteker->status;

        $this->formModal = true;
    }

    public function closeFormModal()
    {
        $this->formModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('apotekers', 'kode')->ignore($this->apotekerId),
            ],
            'nik' => 'nullable|string|max:20',
            'idpractitioner' => 'nullable|string|max:100',
            'title' => 'nullable|string|max:100',
            'gender' => 'required|in:L,P',
            'sipa' => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama apoteker wajib diisi.',
            'kode.required' => 'Kode apoteker wajib diisi.',
            'kode.unique' => 'Kode apoteker sudah digunakan.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
        ]);

        $apoteker = $this->apotekerId ? Apoteker::findOrFail($this->apotekerId) : new Apoteker();
        $apoteker->kode = trim($this->kode);
        $apoteker->nama = trim($this->nama);
        $apoteker->nik = $this->nik ? trim($this->nik) : null;
        $apoteker->idpractitioner = $this->idpractitioner ? trim($this->idpractitioner) : null;
        $apoteker->title = $this->title ? trim($this->title) : null;
        $apoteker->gender = $this->gender ?: 'L';
        $apoteker->sipa = $this->sipa ? trim($this->sipa) : null;
        $apoteker->status = $this->apotekerId ? (int) $this->status : 1;
        $apoteker->user = Auth::id();
        $apoteker->pic = Auth::user()?->name ?? 'System';
        $apoteker->save();

        $nama = $apoteker->nama;
        $this->closeFormModal();
        flash('Data apoteker ' . $nama . ' berhasil disimpan.', 'success');
    }

    public function confirmDelete(int $id)
    {
        $apoteker = Apoteker::findOrFail($id);
        $this->deleteId = $apoteker->id;
        $this->deleteNama = $apoteker->nama;
        $this->deleteKode = $apoteker->kode;
        $this->deleteNik = $apoteker->nik;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteNama', 'deleteKode', 'deleteNik']);
    }

    public function destroy()
    {
        $apoteker = Apoteker::findOrFail($this->deleteId);
        $nama = $apoteker->nama;
        $apoteker->delete();

        $this->closeDeleteModal();
        flash('Data apoteker ' . $nama . ' berhasil dihapus.', 'success');
    }

    public function toggleStatus(int $id)
    {
        $apoteker = Apoteker::findOrFail($id);
        $apoteker->status = $apoteker->status ? 0 : 1;
        $apoteker->user = Auth::id();
        $apoteker->pic = Auth::user()?->name ?? 'System';
        $apoteker->save();

        $label = $apoteker->status ? 'Aktif' : 'Nonaktif';
        flash('Status apoteker ' . $apoteker->nama . ' diubah menjadi ' . $label . '.', 'success');
    }

    /**
     * Ambil dan normalisasi data Practitioner dari SatuSehat berdasarkan NIK.
     */
    private function fetchPractitionerByNik(string $nik): array
    {
        $api = new PractitionerController();
        $res = $api->practitioner_by_nik(new Request(['nik' => $nik]));

        if (($res->metadata->code ?? 500) != 200) {
            return [
                'ok' => false,
                'found' => false,
                'message' => $res->metadata->message ?? 'Gagal menghubungi server SatuSehat.',
            ];
        }

        if (empty($res->response->entry)) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'Data Practitioner tidak ditemukan di SatuSehat.',
            ];
        }

        $resource = $res->response->entry[0]->resource ?? null;
        $practitionerId = $resource->id ?? null;

        if (!$practitionerId) {
            return [
                'ok' => true,
                'found' => false,
                'message' => 'ID Practitioner tidak tersedia pada response SatuSehat.',
            ];
        }

        return [
            'ok' => true,
            'found' => true,
            'id' => $practitionerId,
            'resource' => $resource,
        ];
    }

    /**
     * Cari Practitioner ID dari SatuSehat berdasarkan NIK yang sedang diinput di modal.
     */
    public function cariIdPractitioner()
    {
        $nik = trim((string) $this->nik);
        if ($nik === '') {
            flash('NIK harus diisi terlebih dahulu untuk mencari IdPractitioner SatuSehat.', 'danger');
            return;
        }

        try {
            $result = $this->fetchPractitionerByNik($nik);

            if ($result['found']) {
                $resource = $result['resource'];
                $practitionerId = $result['id'];
                $this->idpractitioner = $practitionerId;

                if (empty($this->nama) && !empty($resource->name[0]->text)) {
                    $this->nama = $resource->name[0]->text;
                }
                if (!empty($resource->gender)) {
                    $this->gender = $resource->gender === 'female' ? 'P' : 'L';
                }

                if ($this->apotekerId) {
                    Apoteker::whereKey($this->apotekerId)->update([
                        'idpractitioner' => $practitionerId,
                        'user' => Auth::id(),
                        'pic' => Auth::user()?->name ?? 'System',
                    ]);
                }

                flash('IdPractitioner SatuSehat berhasil disinkronkan: ' . $practitionerId, 'success');
                return;
            }

            if (!$result['ok']) {
                flash($result['message'], 'danger');
                return;
            }

            flash("Data Practitioner untuk NIK {$nik} tidak ditemukan di SatuSehat.", 'warning');
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat: ' . $th->getMessage(), 'danger');
        }
    }

    /**
     * Sinkronisasi Practitioner ID SatuSehat untuk satu baris apoteker berdasarkan ID.
     */
    public function syncSatuSehat(int $id)
    {
        $apoteker = Apoteker::findOrFail($id);
        $nik = trim((string) $apoteker->nik);

        if ($nik === '') {
            flash('NIK apoteker ' . $apoteker->nama . ' belum diisi.', 'danger');
            return;
        }

        try {
            $result = $this->fetchPractitionerByNik($nik);

            if ($result['found']) {
                $practitionerId = $result['id'];
                $apoteker->update([
                    'idpractitioner' => $practitionerId,
                    'user' => Auth::id(),
                    'pic' => Auth::user()?->name ?? 'System',
                ]);
                flash('Apoteker ' . $apoteker->nama . ' berhasil disinkronkan SatuSehat (ID: ' . $practitionerId . ').', 'success');
                return;
            }

            if (!$result['ok']) {
                flash($result['message'] . ' (' . $apoteker->nama . ')', 'danger');
                return;
            }

            flash("Data Practitioner untuk {$apoteker->nama} (NIK: {$nik}) tidak ditemukan di SatuSehat.", 'warning');
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat (' . $apoteker->nama . '): ' . $th->getMessage(), 'danger');
        }
    }

    /**
     * Sinkronisasi massal semua apoteker yang memiliki NIK tetapi belum memiliki IdPractitioner.
     */
    public function syncAllSatuSehat()
    {
        $apotekers = Apoteker::query()
            ->whereNotNull('nik')
            ->where('nik', '!=', '')
            ->where(function ($q) {
                $q->whereNull('idpractitioner')->orWhere('idpractitioner', '');
            })
            ->get();

        if ($apotekers->isEmpty()) {
            flash('Semua apoteker yang memiliki NIK sudah tersinkronisasi dengan SatuSehat.', 'info');
            return;
        }

        $synced = 0;
        $notFound = 0;
        $failed = 0;
        $userId = Auth::id();
        $picName = Auth::user()?->name ?? 'System';

        foreach ($apotekers as $apoteker) {
            try {
                $result = $this->fetchPractitionerByNik(trim($apoteker->nik));
                if ($result['found']) {
                    $apoteker->update([
                        'idpractitioner' => $result['id'],
                        'user' => $userId,
                        'pic' => $picName,
                    ]);
                    $synced++;
                } elseif ($result['ok']) {
                    $notFound++;
                } else {
                    $failed++;
                }
            } catch (\Throwable $th) {
                $failed++;
            }
        }

        $theme = $synced > 0 ? 'success' : ($notFound > 0 && $failed === 0 ? 'warning' : 'danger');
        flash("Sinkronisasi SatuSehat selesai: {$synced} berhasil, {$notFound} tidak ditemukan, {$failed} gagal.", $theme);
    }

    public function resetForm()
    {
        $this->reset([
            'apotekerId',
            'nama',
            'kode',
            'nik',
            'idpractitioner',
            'title',
            'sipa',
        ]);
        $this->gender = 'L';
        $this->status = 1;
    }

    public function placeholder()
    {
        return view('components.placeholder.placeholder-text');
    }
}
