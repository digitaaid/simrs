<?php

namespace App\Livewire\Perawat;

use App\Http\Controllers\PractitionerController;
use App\Models\Perawat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class PerawatIndex extends Component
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
    public $perawatId;
    public $nama, $kode, $nik, $idpractitioner, $title, $gender = 'L', $status = 1;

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

        $perawats = Perawat::query()
            ->when(trim($this->search) !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', $search)
                        ->orWhere('kode', 'like', $search)
                        ->orWhere('nik', 'like', $search)
                        ->orWhere('idpractitioner', 'like', $search)
                        ->orWhere('title', 'like', $search);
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

        return view('livewire.perawat.perawat-index', compact('perawats'))->title('Perawat');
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

        $perawat = Perawat::findOrFail($id);
        $this->perawatId = $perawat->id;
        $this->nama = $perawat->nama;
        $this->kode = $perawat->kode;
        $this->nik = $perawat->nik;
        $this->idpractitioner = $perawat->idpractitioner;
        $this->title = $perawat->title;
        $this->gender = $perawat->gender ?: 'L';
        $this->status = (int) $perawat->status;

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
                Rule::unique('perawats', 'kode')->ignore($this->perawatId),
            ],
            'nik' => 'nullable|string|max:20',
            'idpractitioner' => 'nullable|string|max:100',
            'title' => 'nullable|string|max:100',
            'gender' => 'required|in:L,P',
        ], [
            'nama.required' => 'Nama perawat wajib diisi.',
            'kode.required' => 'Kode perawat wajib diisi.',
            'kode.unique' => 'Kode perawat sudah digunakan.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin harus L atau P.',
        ]);

        $perawat = $this->perawatId ? Perawat::findOrFail($this->perawatId) : new Perawat();
        $perawat->kode = trim($this->kode);
        $perawat->nama = trim($this->nama);
        $perawat->nik = $this->nik ? trim($this->nik) : null;
        $perawat->idpractitioner = $this->idpractitioner ? trim($this->idpractitioner) : null;
        $perawat->title = $this->title ? trim($this->title) : null;
        $perawat->gender = $this->gender ?: 'L';
        $perawat->status = $this->perawatId ? (int) $this->status : 1;
        $perawat->user = Auth::id();
        $perawat->pic = Auth::user()?->name ?? 'System';
        $perawat->save();

        $nama = $perawat->nama;
        $this->closeFormModal();
        flash('Data perawat ' . $nama . ' berhasil disimpan.', 'success');
    }

    public function confirmDelete(int $id)
    {
        $perawat = Perawat::findOrFail($id);
        $this->deleteId = $perawat->id;
        $this->deleteNama = $perawat->nama;
        $this->deleteKode = $perawat->kode;
        $this->deleteNik = $perawat->nik;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->reset(['deleteId', 'deleteNama', 'deleteKode', 'deleteNik']);
    }

    public function destroy()
    {
        $perawat = Perawat::findOrFail($this->deleteId);
        $nama = $perawat->nama;
        $perawat->delete();

        $this->closeDeleteModal();
        flash('Data perawat ' . $nama . ' berhasil dihapus.', 'success');
    }

    public function toggleStatus(int $id)
    {
        $perawat = Perawat::findOrFail($id);
        $perawat->status = $perawat->status ? 0 : 1;
        $perawat->user = Auth::id();
        $perawat->pic = Auth::user()?->name ?? 'System';
        $perawat->save();

        $label = $perawat->status ? 'Aktif' : 'Nonaktif';
        flash('Status perawat ' . $perawat->nama . ' diubah menjadi ' . $label . '.', 'success');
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

                if ($this->perawatId) {
                    Perawat::whereKey($this->perawatId)->update([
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
     * Sinkronisasi Practitioner ID SatuSehat untuk satu baris perawat berdasarkan ID.
     */
    public function syncSatuSehat(int $id)
    {
        $perawat = Perawat::findOrFail($id);
        $nik = trim((string) $perawat->nik);

        if ($nik === '') {
            flash('NIK perawat ' . $perawat->nama . ' belum diisi.', 'danger');
            return;
        }

        try {
            $result = $this->fetchPractitionerByNik($nik);

            if ($result['found']) {
                $practitionerId = $result['id'];
                $perawat->update([
                    'idpractitioner' => $practitionerId,
                    'user' => Auth::id(),
                    'pic' => Auth::user()?->name ?? 'System',
                ]);
                flash('Perawat ' . $perawat->nama . ' berhasil disinkronkan SatuSehat (ID: ' . $practitionerId . ').', 'success');
                return;
            }

            if (!$result['ok']) {
                flash($result['message'] . ' (' . $perawat->nama . ')', 'danger');
                return;
            }

            flash("Data Practitioner untuk {$perawat->nama} (NIK: {$nik}) tidak ditemukan di SatuSehat.", 'warning');
        } catch (\Throwable $th) {
            flash('Gagal sinkronisasi SatuSehat (' . $perawat->nama . '): ' . $th->getMessage(), 'danger');
        }
    }

    /**
     * Sinkronisasi massal semua perawat yang memiliki NIK tetapi belum memiliki IdPractitioner.
     */
    public function syncAllSatuSehat()
    {
        $perawats = Perawat::query()
            ->whereNotNull('nik')
            ->where('nik', '!=', '')
            ->where(function ($q) {
                $q->whereNull('idpractitioner')->orWhere('idpractitioner', '');
            })
            ->get();

        if ($perawats->isEmpty()) {
            flash('Semua perawat yang memiliki NIK sudah tersinkronisasi dengan SatuSehat.', 'info');
            return;
        }

        $synced = 0;
        $notFound = 0;
        $failed = 0;
        $userId = Auth::id();
        $picName = Auth::user()?->name ?? 'System';

        foreach ($perawats as $perawat) {
            try {
                $result = $this->fetchPractitionerByNik(trim($perawat->nik));
                if ($result['found']) {
                    $perawat->update([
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
            'perawatId',
            'nama',
            'kode',
            'nik',
            'idpractitioner',
            'title',
        ]);
        $this->gender = 'L';
        $this->status = 1;
    }

    public function placeholder()
    {
        return view('components.placeholder.placeholder-text');
    }
}
