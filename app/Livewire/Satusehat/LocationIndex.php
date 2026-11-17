<?php

namespace App\Livewire\Satusehat;

use App\Http\Controllers\LocationController;
use App\Http\Controllers\SatuSehatController;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\Unit;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class LocationIndex extends Component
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
                    ->orWhere('idlocation', 'like', $search)
                    ->orWhere('idorganization', 'like', $search);
            });
        }

        if ($this->filterSync === 'synced') {
            $query->whereNotNull('idlocation')->where('idlocation', '!=', '');
        } elseif ($this->filterSync === 'unsynced') {
            $query->where(function ($q) {
                $q->whereNull('idlocation')->orWhere('idlocation', '');
            });
        }

        $units = $query->orderBy('nama', 'asc')->paginate(15);

        $totalUnit = Unit::count();
        $totalSynced = Unit::whereNotNull('idlocation')->where('idlocation', '!=', '')->count();
        $totalUnsynced = $totalUnit - $totalSynced;

        return view('livewire.satusehat.location-index', compact(
            'units',
            'totalUnit',
            'totalSynced',
            'totalUnsynced'
        ))->title('Satu Sehat - Location');
    }

    /**
     * GET Location milik faskes berdasarkan Organization ID.
     */
    public function getLocationsByOrg()
    {
        $ss = PengaturanSatuSehat::first();
        if (!$ss || empty($ss->kode)) {
            flash('Kode Faskes (Organization ID) di Pengaturan Satu Sehat belum diisi.', 'danger');
            return;
        }

        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest('GET', '/Location?organization=' . $ss->kode);
        $res = $api->responseSatuSehat($response->json());

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Daftar Location di Satu Sehat (organization: ' . $ss->kode . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * GET Detail Location berdasarkan idlocation unit.
     */
    public function getLocationDetail($id)
    {
        $unit = Unit::find($id);
        if (!$unit || empty($unit->idlocation)) {
            flash('Unit belum memiliki Location ID.', 'warning');
            return;
        }

        $api = new SatuSehatController();
        $response = $api->sendSatuSehatRequest('GET', '/Location/' . $unit->idlocation);
        $res = $api->responseSatuSehat($response->json());

        if ($res->metadata->code == 200) {
            $this->detailTitle = 'Detail Location - ' . $unit->nama . ' (' . $unit->idlocation . ')';
            $this->detailJson = json_encode($res->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $this->showDetailModal = true;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }

    /**
     * POST Create Location ke Satu Sehat dari data Unit.
     */
    public function createLocation($id)
    {
        $unit = Unit::find($id);
        $pengaturan = Pengaturan::first();
        $ss = PengaturanSatuSehat::first();

        if (!$unit || !$pengaturan || !$ss) {
            flash('Data Unit atau Pengaturan belum lengkap.', 'danger');
            return;
        }

        $request = new Request([
            'organization_id' => $unit->idorganization ?: $ss->kode,
            'identifier' => $unit->kode,
            'name' => $unit->nama,
            'description' => 'Lokasi ' . $unit->nama,
            'phone' => $pengaturan->phone ?? '021000000',
            'email' => $pengaturan->email ?? 'rs@example.com',
            'url' => $pengaturan->website ?? 'https://example.com',
            'address' => $pengaturan->address ?? '-',
            'postalCode' => $pengaturan->postalCode ?? '45100',
            'province' => $pengaturan->province ?? '32',
            'city' => $pengaturan->city ?? '3209',
            'district' => $pengaturan->district ?? '320901',
            'longitude' => (float) ($pengaturan->longitude ?? 108.5523),
            'latitude' => (float) ($pengaturan->latitude ?? -6.7320),
            'altitude' => (float) ($pengaturan->altitude ?? 0),
        ]);

        $controller = new LocationController();
        $res = $controller->store($request);

        if (isset($res->metadata->code) && $res->metadata->code == 200 && !empty($res->response->id)) {
            $unit->update([
                'idlocation' => $res->response->id,
            ]);
            flash('Location berhasil dibuat di Satu Sehat: ' . $res->response->id, 'success');
        } else {
            $msg = $res->metadata->message ?? (method_exists($res, 'getData') ? ($res->getData()->metadata->message ?? 'Gagal membuat Location') : 'Gagal membuat Location');
            flash($msg, 'danger');
        }
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailJson = '';
    }
}
