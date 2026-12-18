<?php

namespace App\Livewire\Kodemedis;

use App\Http\Controllers\KodemedisController;
use App\Services\TerminologiService;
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

        $query = trim($this->snomedQuery);
        if ($query === '') {
            $this->errorMessage = 'Kata kunci pencarian SNOMED CT wajib diisi.';
            return;
        }

        $service = $this->terminologi();
        $res = $service->search('snomed', [
            'q' => $query,
            'source' => 'all',
            'domain' => $this->snomedTag !== '' ? $this->snomedTag : 'all',
            'count' => $this->snomedSize,
            'offset' => $this->snomedPage * $this->snomedSize,
        ]);

        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $items = $service->extractItems($res['data']);
        $this->snomedResults = array_values(array_map(static function (array $row): array {
            return [
                'concept_id' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                'term' => (string) ($row['display'] ?? $row['term'] ?? $row['fsn'] ?? ''),
                'term_id' => (string) ($row['display_id'] ?? $row['term_id'] ?? ''),
                'semantic_tag' => (string) ($row['semantic_tag'] ?? $row['domain'] ?? '-'),
                'score' => $row['score'] ?? null,
            ];
        }, $items));
        $this->snomedTotal = $service->extractTotal($res['data'], count($this->snomedResults));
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

        $query = trim($this->loincQuery);
        if ($query === '') {
            $this->errorMessage = 'Kata kunci pencarian LOINC wajib diisi.';
            return;
        }

        $service = $this->terminologi();
        $res = $service->search('loinc', [
            'q' => $query,
            'source' => 'all',
            'scope' => 'all',
            'count' => $this->loincSize,
            'offset' => $this->loincPage * $this->loincSize,
        ]);

        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $items = $service->extractItems($res['data']);
        $this->loincResults = array_values(array_map(static function (array $row): array {
            return [
                'loinc_num' => (string) ($row['loinc_num'] ?? $row['code'] ?? ''),
                'long_common_name' => (string) ($row['long_common_name'] ?? $row['display'] ?? $row['name'] ?? ''),
                'component' => (string) ($row['component'] ?? $row['nama_lokal'] ?? '-'),
                'system' => (string) ($row['system'] ?? '-'),
                'class' => (string) ($row['class'] ?? $row['kategori_pemeriksaan'] ?? $row['source'] ?? '-'),
                'status' => !empty($row['is_active']) ? 'ACTIVE' : (string) ($row['status'] ?? 'ACTIVE'),
            ];
        }, $items));
        $this->loincTotal = $service->extractTotal($res['data'], count($this->loincResults));
        $this->loincTotalPages = (int) ceil($this->loincTotal / max(1, $this->loincSize));
    }

    public function searchKfa(int $page = 0): void
    {
        $this->resetMeta();
        $this->kfaPage = max(0, $page);

        $query = trim($this->kfaQuery);
        if ($query === '') {
            $this->errorMessage = 'Kata kunci pencarian KFA wajib diisi.';
            return;
        }

        $service = $this->terminologi();
        $res = $service->search('kfa', [
            'q' => $query,
            'source' => 'all',
            'product_type' => 'all',
            'page' => $this->kfaPage + 1,
            'size' => $this->kfaSize,
        ]);

        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $items = $service->extractItems($res['data']);
        $this->kfaResults = array_values(array_map(static function (array $row): array {
            return [
                'kfa_code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                'display_name' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                'name' => (string) ($row['name'] ?? $row['display_name'] ?? ''),
                'nama_dagang' => (string) ($row['manufacturer'] ?? $row['nama_dagang'] ?? '-'),
                'dosage_form_name' => (string) ($row['dosage_form_name'] ?? '-'),
                'bentuk_sediaan' => (string) ($row['dosage_form_name'] ?? '-'),
                'bahan_aktif' => $row['active_ingredients'] ?? '-',
                'golongan_obat' => (string) ($row['product_type'] ?? '-'),
                'nie' => (string) ($row['nie'] ?? '-'),
                'score' => $row['score'] ?? null,
            ];
        }, $items));
        $this->kfaTotal = $service->extractTotal($res['data'], count($this->kfaResults));
        $this->kfaTotalPages = (int) ceil($this->kfaTotal / max(1, $this->kfaSize));
    }

    public function searchKptl(): void
    {
        $this->resetMeta();
        $this->kptlDetail = null;

        $query = trim($this->kptlQuery);
        if ($query === '') {
            $this->errorMessage = 'Nama tindakan/layanan KPTL wajib diisi.';
            return;
        }

        $service = $this->terminologi();
        $res = $service->search('kptl', [
            'q' => $query,
            'source' => 'all',
            'mode' => 'all',
            'limit' => 20,
            'offset' => 0,
        ]);

        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }

        $items = $service->extractItems($res['data']);
        $this->kptlResults = array_values(array_map(static function (array $row): array {
            $modifiers = $row['modifiers'] ?? null;
            return [
                'base_code' => (string) ($row['base_code'] ?? $row['code'] ?? ''),
                'code' => (string) ($row['code'] ?? $row['base_code'] ?? ''),
                'name' => (string) ($row['name'] ?? $row['display'] ?? ''),
                'allowed_modifiers_text' => is_array($modifiers) ? json_encode($modifiers, JSON_UNESCAPED_UNICODE) : (string) ($modifiers ?? '-'),
                'status' => !empty($row['is_active']) ? 'ACTIVE' : (string) ($row['status'] ?? 'ACTIVE'),
                'has_modifier' => !empty($modifiers) || !empty($row['base_code']),
                'modifier_count' => is_array($modifiers) ? count($modifiers) : 0,
                'score' => $row['score'] ?? null,
            ];
        }, $items));
    }

    public function loadKptlDetail(string $baseCode): void
    {
        $this->errorMessage = null;
        $service = $this->terminologi();
        $res = $service->lookup('kptl', $baseCode);
        if (!$res['ok']) {
            $this->errorMessage = $res['message'];
            return;
        }
        $this->kptlDetail = $service->extractDetail($res['data']);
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

    protected function terminologi(): TerminologiService
    {
        return app(TerminologiService::class);
    }

    public function render()
    {
        return view('livewire.kodemedis.referensi-kodemedis-index');
    }
}
