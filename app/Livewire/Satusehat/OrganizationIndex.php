<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\SatuSehatController;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\Unit;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterSync = 'all';

    public $showDetailModal = false;
    public $detailTitle = '';
    public $detailJson = '';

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
        $query = Unit::query();

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('kode', 'like', $search)
                    ->orWhere('idorganization', 'like', $search);
            });
        }

        if ($this->filterSync === 'synced') {
            $query->whereNotNull('idorganization')->where('idorganization', '!=', '');
        } elseif ($this->filterSync === 'unsynced') {
            $query->where(function ($q) {
                $q->whereNull('idorganization')->orWhere('idorganization', '');
            });
        }

        $units = $query->orderBy('nama', 'asc')->paginate(15);

        $totalUnit = Unit::count();
        $totalSynced = Unit::whereNotNull('idorganization')->where('idorganization', '!=', '')->count();
        $totalUnsynced = $totalUnit - $totalSynced;

        return view('livewire.satusehat.organization-index', compact(
            'units',
            'totalUnit',
            'totalSynced',
            'totalUnsynced'
        ))->title('Satu Sehat - Organization');
    }

    /**
     * GET Organization milik faskes (partof = Org_id).
     */
    public function getOrganizationPartOf()
    {
        $ss = PengaturanSatuSehat::first();
        if (!$ss || empty($ss->kode)) {
            flash('Kode Faskes (Organization ID) di Pengaturan Satu Sehat belum diisi.', 'danger');
            return;
        }

        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest('GET', '/Organization?partof=' . $ss->kode);
        $res = $api->responseSatuSehat($response->json());

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Daftar Organization di Satu Sehat (partof: ' . $ss->kode . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET Detail Organization berdasarkan idorganization unit.
     */
    public function getOrganizationDetail($id)
    {
        $unit = Unit::find($id);
        if (!$unit || empty($unit->idorganization)) {
            flash('Unit belum memiliki Organization ID.', 'warning');
            return;
        }

        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest('GET', '/Organization/' . $unit->idorganization);
        $res = $api->responseSatuSehat($response->json());

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Detail Organization - ' . $unit->nama . ' (' . $unit->idorganization . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * POST Create Organization ke Satu Sehat dari data Unit & Pengaturan RS.
     */
    public function createOrganization($id)
    {
        $unit = Unit::find($id);
        $pengaturan = Pengaturan::first();
        $ss = PengaturanSatuSehat::first();

        if (!$unit || !$pengaturan || !$ss) {
            flash('Data Unit atau Pengaturan belum lengkap.', 'danger');
            return;
        }

        $request = new Request([
            'organization_id' => $ss->kode,
            'identifier' => $unit->kode,
            'name' => $unit->nama,
            'phone' => $pengaturan->phone ?? '021000000',
            'email' => $pengaturan->email ?? 'rs@example.com',
            'url' => $pengaturan->website ?? 'https://example.com',
            'address' => $pengaturan->address ?? '-',
            'postalCode' => $pengaturan->postalCode ?? '45100',
            'province' => $pengaturan->province ?? '32',
            'city' => $pengaturan->city ?? '3209',
            'district' => $pengaturan->district ?? '320901',
            'village' => $pengaturan->village ?? '3209012001',
        ]);

        $controller = new OrganizationController();
        $res = $controller->store($request);

        if (isset($res->metadata->code) && $res->metadata->code == 200 && !empty($res->response->id)) {
            $unit->update([
                'idorganization' => $res->response->id,
            ]);
            flash('Organization berhasil dibuat di Satu Sehat: ' . $res->response->id, 'success');
        } else {
            $msg = $res->metadata->message ?? (method_exists($res, 'getData') ? ($res->getData()->metadata->message ?? 'Gagal membuat Organization') : 'Gagal membuat Organization');
            flash($msg, 'danger');
        }
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailJson = '';
    }
}
