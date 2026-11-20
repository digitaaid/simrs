<?php

namespace App\Livewire\Kodemedis;

use App\Http\Controllers\KodemedisController;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Referensi Kode Medis')]
class ReferensiKodemedisIndex extends Component
{
    public string $activeTab = 'snomed';

    public ?string $errorMessage = null;
    public ?string $originalText = null;
    public ?string $translatedText = null;
    public ?int $searchQuota = null;
    public ?int $searchUsed = null;

    // SNOMED CT
    public string $snomedMode = 'semantic'; // semantic | concepts
    public string $snomedQuery = '';
    public string $snomedSearchField = 'term'; // term | concept_id
    public string $snomedTag = '';
    public array $snomedTags = [];
    public array $snomedResults = [];
    public int $snomedPage = 0;
    public int $snomedSize = 20;
    public int $snomedTotal = 0;

    // ICD
    public string $icdMode = 'catalog'; // catalog | semantic
    public string $icdQuery = '';
    public string $icdSystem = 'ICD_10_2010_IM'; // '' | ICD_10_2010_IM | ICD_9CM_2010_IM | ICD_O_MORFOLOGY
    public string $icdSearchField = 'description'; // description | code
    public array $icdResults = [];
    public int $icdPage = 0;
    public int $icdSize = 20;
    public int $icdTotal = 0;
    public int $icdTotalPages = 0;

    // LOINC
    public string $loincTab = 'laboratorium'; // laboratorium | radiologi | lainnya
    public string $loincQuery = '';
    public string $loincSearchField = 'long_common_name'; // long_common_name | loinc_num | component
    public string $loincClass = '';
    public array $loincClasses = [];
    public array $loincResults = [];
    public int $loincPage = 0;
    public int $loincSize = 20;
    public int $loincTotal = 0;
    public int $loincTotalPages = 0;

    // KFA
    public string $kfaMode = 'catalog'; // catalog | semantic
    public string $kfaQuery = '';
    public string $kfaCatalogTab = 'produk_varian'; // produk_varian | produk_template | produk_kemasan | zat_aktif
    public string $kfaSearchField = 'name'; // name | kfa_code | nama_dagang | nie | zat_aktif
    public string $kfaFarmalkesType = ''; // '' | medicine | vaccine | supplement | herbal | kuasi | paket_obat
    public string $kfaBentukSediaan = '';
    public array $kfaBentukSediaanList = [];
    public array $kfaResults = [];
    public int $kfaPage = 0;
    public int $kfaSize = 20;
    public int $kfaTotal = 0;
    public int $kfaTotalPages = 0;

    // KPTL
    public string $kptlQuery = '';
    public array $kptlResults = [];
    public ?array $kptlDetail = null;

    public function mount(): void
    {
        $this->syncQuotaFromCache();
        $this->loadSnomedTags();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->errorMessage = null;
        $this->originalText = null;
        $this->translatedText = null;

        if ($tab === 'snomed' && empty($this->snomedTags)) {
            $this->loadSnomedTags();
        } elseif ($tab === 'loinc' && empty($this->loincClasses)) {
            $this->loadLoincClasses();
        } elseif ($tab === 'kfa' && empty($this->kfaBentukSediaanList)) {
            $this->loadKfaBentukSediaan();
        }
    }

    public function updatedLoincTab(): void
    {
        $this->loincClass = '';
        $this->loincClasses = [];
        $this->loincPage = 0;
        $this->loadLoincClasses();
    }

    public function updatedSnomedMode(): void
    {
        $this->errorMessage = null;
        $this->snomedResults = [];
        $this->snomedPage = 0;
        $this->snomedTotal = 0;
    }

    public function updatedIcdMode(): void
    {
        $this->errorMessage = null;
        $this->icdResults = [];
        $this->icdPage = 0;
        $this->icdTotal = 0;
        $this->icdTotalPages = 0;
    }

    public function updatedKfaMode(): void
    {
        $this->errorMessage = null;
        $this->kfaResults = [];
        $this->kfaPage = 0;
        $this->kfaTotal = 0;
        $this->kfaTotalPages = 0;
    }

    public function searchSnomed(int $page = 0): void
    {
        $this->resetMeta();
        $this->snomedPage = max(0, $page);

        if ($this->snomedMode === 'semantic') {
            if (trim($this->snomedQuery) === '') {
                $this->errorMessage = 'Kata kunci pencarian SNOMED CT wajib diisi.';
                return;
            }

            $payload = [
                'text' => trim($this->snomedQuery),
                'search_field' => $this->snomedSearchField,
            ];
            if ($this->snomedTag !== '') {
                $payload['semantic_tag'] = [$this->snomedTag];
            }

            $res = $this->api()->requestApi('POST', 'api/v1/snomed/semantic-search', $payload);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->applyMetaFromResponse($data);
            $this->snomedResults = $data['results'] ?? [];
            $this->snomedTotal = count($this->snomedResults);
        } else {
            $query = [
                'page' => $this->snomedPage,
                'size' => $this->snomedSize,
            ];
            if ($this->snomedTag !== '') {
                $query['semantic_tag'] = $this->snomedTag;
            }

            $res = $this->api()->requestApi('GET', 'api/v1/snomed/concepts', [], $query);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->snomedResults = $data['concepts'] ?? [];
            $this->snomedTotal = (int) ($data['total'] ?? count($this->snomedResults));
        }
    }

    public function searchIcd(int $page = 0): void
    {
        $this->resetMeta();
        $this->icdPage = max(0, $page);

        if ($this->icdMode === 'catalog') {
            $payload = [
                'query' => trim($this->icdQuery),
                'search_field' => $this->icdSearchField,
                'page' => $this->icdPage,
                'size' => $this->icdSize,
            ];
            if ($this->icdSystem !== '') {
                $payload['system'] = $this->icdSystem;
            }

            $res = $this->api()->requestApi('POST', 'api/v1/icd/catalog-search', $payload);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->applyMetaFromResponse($data);
            $this->icdResults = $data['hits'] ?? [];
            $this->icdTotal = (int) ($data['total'] ?? count($this->icdResults));
            $this->icdTotalPages = (int) ($data['total_pages'] ?? 0);
        } else {
            if (trim($this->icdQuery) === '') {
                $this->errorMessage = 'Kata kunci pencarian semantik ICD wajib diisi.';
                return;
            }

            $payload = [
                'text' => trim($this->icdQuery),
            ];
            if ($this->icdSystem !== '') {
                $payload['system'] = [$this->icdSystem];
            }

            $res = $this->api()->requestApi('POST', 'api/v1/icd/semantic-search', $payload);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->applyMetaFromResponse($data);
            $this->icdResults = $data['results'] ?? [];
            $this->icdTotal = count($this->icdResults);
            $this->icdTotalPages = 1;
        }
    }

    public function searchLoinc(int $page = 0): void
    {
        $this->resetMeta();
        $this->loincPage = max(0, $page);

        $payload = [
            'tab' => $this->loincTab,
            'query' => trim($this->loincQuery),
            'search_field' => $this->loincSearchField,
            'page' => $this->loincPage,
            'size' => $this->loincSize,
        ];
        if ($this->loincClass !== '') {
            $payload['classes'] = [$this->loincClass];
        }

        $res = $this->api()->requestApi('POST', 'api/v1/loinc-table/search', $payload);
        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $data = $res['data'] ?? [];
        $this->applyMetaFromResponse($data);
        $this->loincResults = $data['hits'] ?? [];
        $this->loincTotal = (int) ($data['total'] ?? count($this->loincResults));
        $this->loincTotalPages = (int) ($data['total_pages'] ?? 0);
    }

    public function searchKfa(int $page = 0): void
    {
        $this->resetMeta();
        $this->kfaPage = max(0, $page);

        if ($this->kfaMode === 'catalog') {
            $payload = [
                'query' => trim($this->kfaQuery),
                'search_field' => $this->kfaSearchField,
                'tab' => $this->kfaCatalogTab,
                'page' => $this->kfaPage,
                'size' => $this->kfaSize,
                'sort_field' => 'name',
                'sort_order' => 'asc',
            ];
            if ($this->kfaFarmalkesType !== '') {
                $payload['farmalkes_type'] = $this->kfaFarmalkesType;
            }

            $res = $this->api()->requestApi('POST', 'api/v1/kfa-products/search', $payload);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->kfaResults = $data['hits'] ?? [];
            $this->kfaTotal = (int) ($data['total'] ?? count($this->kfaResults));
            $this->kfaTotalPages = (int) ($data['total_pages'] ?? 0);
        } else {
            if (trim($this->kfaQuery) === '') {
                $this->errorMessage = 'Kata kunci pencarian semantik KFA wajib diisi.';
                return;
            }

            $payload = [
                'text' => trim($this->kfaQuery),
            ];
            if ($this->kfaBentukSediaan !== '') {
                $payload['bentuk_sediaan'] = [$this->kfaBentukSediaan];
            }

            $res = $this->api()->requestApi('POST', 'api/v1/kfa/semantic-search', $payload);
            if (!$res['ok']) {
                $this->errorMessage = $res['message'];
                return;
            }

            $data = $res['data'] ?? [];
            $this->applyMetaFromResponse($data);
            $this->kfaResults = $data['results'] ?? [];
            $this->kfaTotal = count($this->kfaResults);
            $this->kfaTotalPages = 1;
        }
    }

    public function searchKptl(): void
    {
        $this->resetMeta();
        $this->kptlDetail = null;

        if (trim($this->kptlQuery) === '') {
            $this->errorMessage = 'Nama tindakan/layanan KPTL wajib diisi.';
            return;
        }

        $res = $this->api()->requestApi('POST', 'api/v1/kptl/semantic-search', [
            'text' => trim($this->kptlQuery),
        ]);
        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $data = $res['data'] ?? [];
        $this->applyMetaFromResponse($data);
        $this->kptlResults = $data['results'] ?? [];
    }

    public function loadKptlDetail(string $baseCode): void
    {
        $this->errorMessage = null;
        $res = $this->api()->requestApi('GET', 'api/v1/kptl/' . urlencode($baseCode));
        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }
        $this->kptlDetail = $res['data'] ?? null;
    }

    public function closeKptlDetail(): void
    {
        $this->kptlDetail = null;
    }

    protected function loadSnomedTags(): void
    {
        $this->snomedTags = Cache::remember('kodemedis_snomed_tags', now()->addHours(6), function () {
            $res = $this->api()->requestApi('GET', 'api/v1/snomed/semantic-tags');
            return ($res['ok'] && is_array($res['data'])) ? $res['data'] : [];
        });
    }

    protected function loadLoincClasses(): void
    {
        $tab = $this->loincTab;
        $this->loincClasses = Cache::remember('kodemedis_loinc_classes_' . $tab, now()->addHours(6), function () use ($tab) {
            $res = $this->api()->requestApi('GET', 'api/v1/loinc-table/classes', [], ['tab' => $tab]);
            return ($res['ok'] && is_array($res['data'])) ? $res['data'] : [];
        });
    }

    protected function loadKfaBentukSediaan(): void
    {
        $this->kfaBentukSediaanList = Cache::remember('kodemedis_kfa_bentuk_sediaan', now()->addHours(6), function () {
            $res = $this->api()->requestApi('GET', 'api/v1/kfa/bentuk-sediaan');
            return ($res['ok'] && is_array($res['data'])) ? $res['data'] : [];
        });
    }

    protected function resetMeta(): void
    {
        $this->errorMessage = null;
        $this->originalText = null;
        $this->translatedText = null;
    }

    protected function applyMetaFromResponse(array $data): void
    {
        $this->originalText = $data['original_text'] ?? null;
        $this->translatedText = $data['translated_text'] ?? null;
        if (isset($data['searchQuota'])) {
            $this->searchQuota = (int) $data['searchQuota'];
            $this->searchUsed = (int) ($data['searchUsed'] ?? 0);
        } else {
            $this->syncQuotaFromCache();
        }
    }

    protected function syncQuotaFromCache(): void
    {
        $quota = Cache::get('kodemedis_quota');
        if (is_array($quota)) {
            $this->searchQuota = isset($quota['searchQuota']) ? (int) $quota['searchQuota'] : null;
            $this->searchUsed = isset($quota['searchUsed']) ? (int) $quota['searchUsed'] : null;
        }
    }

    protected function api(): KodemedisController
    {
        return new KodemedisController();
    }

    public function render()
    {
        return view('livewire.kodemedis.referensi-kodemedis-index');
    }
}
