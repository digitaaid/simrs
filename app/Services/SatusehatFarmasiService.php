<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Controllers\SatuSehatController;
use App\Models\Apoteker;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepKemoterapi;
use App\Models\ResepKemoterapiDetail;
use App\Models\SatusehatLog;
use App\Models\StokObat;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SatusehatFarmasiService
{
    public const TELAAH_ITEMS = [
        'administrasi' => [
            'nama_pasien' => '1. Nama Pasien',
            'umur_pasien' => '2. Umur Pasien',
            'gender_bb_tb' => '3. Jenis Kelamin & BB/TB',
            'paraf_dokter' => '4. Paraf & Nama Dokter',
            'tgl_resep' => '5. Tanggal Resep',
            'asal_ruangan' => '6. Asal Ruangan / Klinik',
        ],
        'farmasetik' => [
            'nama_bentuk_kekuatan' => '1. Nama, Bentuk, Kekuatan Sediaan',
            'dosis_jumlah' => '2. Dosis & Jumlah Obat',
            'aturan_cara' => '3. Aturan & Cara Penggunaan',
        ],
        'klinis' => [
            'indikasi_dosis_waktu' => '1. Indikasi, Dosis, Waktu, Durasi Penggunaan',
            'duplikasi' => '2. Duplikasi Pengobatan',
            'alergi_rotd' => '3. Alergi & ROTD',
            'kontraindikasi' => '4. Kontraindikasi',
            'interaksi_obat' => '5. Interaksi Obat',
            'formularium' => '6. Kesesuaian Resep dengan Formularium',
        ],
    ];

    public static function defaultPengkajianResep(): array
    {
        $uncheckedByDefault = ['duplikasi', 'alergi_rotd', 'kontraindikasi', 'interaksi_obat'];
        $result = [];
        foreach (self::TELAAH_ITEMS as $group => $items) {
            foreach ($items as $key => $label) {
                $result[$group][$key] = ! ($group === 'klinis' && in_array($key, $uncheckedByDefault, true));
            }
        }

        return $result;
    }

    /**
     * Pilih batch StokObat berdasarkan prinsip FEFO (First Expired First Out).
     */
    public function resolveFefoBatch(int $obatId): ?StokObat
    {
        if ($obatId <= 0) {
            return null;
        }

        return StokObat::where('obat_id', $obatId)
            ->where('sisa_stok', '>', 0)
            ->orderByRaw('CASE WHEN tgl_expire IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('tgl_expire', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    public function getOrganizationId(): ?string
    {
        return PengaturanSatuSehat::first()?->kode ?: Pengaturan::first()?->idorganization;
    }

    /**
     * Sinkronisasi ResepFarmasi ke SatuSehat sebagai Bundle Transaction:
     * - Medication (KFA + Ingredient + Form)
     * - MedicationRequest (Resep Dokter)
     * - QuestionnaireResponse (Pengkajian Resep Administrasi, Farmasetik, Klinis)
     * - MedicationDispense (Penyerahan Obat Apotek)
     */
    public function syncResepFarmasi(ResepFarmasi $resep): array
    {
        $resep->loadMissing(['kunjungan.pasien', 'kunjungan.dokters', 'kunjungan.units', 'apoteker', 'resepfarmasidetails.obat']);

        $kunjungan = $resep->kunjungan;
        $orgId = $this->getOrganizationId();
        $patientId = $kunjungan?->pasien?->idpatient;
        $doctorPractitionerId = $kunjungan?->dokters?->idpractitioner;
        $apotekerPractitionerId = $resep->id_practitioner_apoteker
            ?: $resep->apoteker?->idpractitioner
            ?: Apoteker::whereNotNull('idpractitioner')->where('idpractitioner', '!=', '')->value('idpractitioner')
            ?: $doctorPractitionerId;

        if (!$orgId || !$patientId || !$doctorPractitionerId) {
            return [
                'ok' => false,
                'message' => 'Prasyarat SatuSehat belum lengkap (Organization ID / Patient ID / Practitioner ID Dokter belum tersinkron).',
            ];
        }

        $obatDetails = $resep->resepfarmasidetails->filter(function (ResepFarmasiDetail $d) {
            if ($d->isTebusLuar()) {
                return false;
            }
            $kfa = $d->kode_kfa ?: $d->obat?->kode_kfa;

            return !empty($kfa);
        });

        if ($obatDetails->isEmpty()) {
            return [
                'ok' => false,
                'message' => 'Belum ada item obat pada resep ini yang memiliki Kode KFA SatuSehat.',
            ];
        }

        $bundle = $this->buildFarmasiBundle(
            $resep,
            $orgId,
            $patientId,
            $doctorPractitionerId,
            $apotekerPractitionerId ?: $doctorPractitionerId
        );

        try {
            $client = new SatuSehatController();
            $response = $client->sendSatuSehatRequest('POST', '', $bundle);
            $res = $response->json();

            $success = $response->successful() && (($res['resourceType'] ?? null) === 'Bundle');
            $errorMessage = null;
            if (!$success) {
                $errorMessage = $res['issue'][0]['diagnostics']
                    ?? $res['fault']['faultstring']
                    ?? $response->body();
            }

            SatusehatLog::create([
                'kunjungan_id' => $kunjungan?->id,
                'kodekunjungan' => $kunjungan?->kode ?? $resep->kode,
                'resource_type' => 'Bundle-Farmasi',
                'local_table' => 'resep_farmasis',
                'local_id' => $resep->id,
                'satusehat_id' => $res['id'] ?? null,
                'method' => 'POST',
                'status' => $success ? 'success' : 'failed',
                'request_payload' => json_encode($bundle),
                'response_payload' => json_encode($res),
                'error_message' => $errorMessage,
                'synced_at' => $success ? now() : null,
            ]);

            if ($success && !empty($res['entry']) && is_array($res['entry'])) {
                $this->storeReturnedResourceIds($resep, $res['entry']);
            }

            return [
                'ok' => $success,
                'total_entries' => count($bundle['entry']),
                'message' => $success
                    ? 'Resep & Penyerahan Obat berhasil dikirim ke SatuSehat (' . count($bundle['entry']) . ' resource FHIR).'
                    : ('Gagal kirim ke SatuSehat: ' . ($errorMessage ?: 'Unknown error')),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal menghubungi SatuSehat: ' . $e->getMessage(),
            ];
        }
    }

    public function buildFarmasiBundle(
        ResepFarmasi $resep,
        string $orgId,
        string $patientId,
        string $doctorPractitionerId,
        string $apotekerPractitionerId
    ): array {
        $kunjungan = $resep->kunjungan;
        $patientName = $resep->nama ?: ($kunjungan?->nama ?? 'Pasien');
        $doctorName = $resep->namadokter ?: ($kunjungan?->dokters?->nama ?? 'Dokter');
        $apotekerName = $resep->nama_apoteker ?: ($resep->apoteker?->nama ?? $resep->pic ?? 'Apoteker');

        $authoredIso = Carbon::parse($resep->waktu ?? now())->toIso8601String();
        $preparedIso = Carbon::parse($resep->waktu_terima ?? $resep->waktu ?? now())->toIso8601String();
        $handedOverIso = Carbon::parse($resep->waktu_serah ?? now())->toIso8601String();

        $encounterRef = $kunjungan?->idencounter ? ('Encounter/' . $kunjungan->idencounter) : null;
        $categoryCode = match ((string) ($kunjungan?->jeniskunjungan ?? '')) {
            '6' => ['code' => 'inpatient', 'display' => 'Inpatient'],
            default => ['code' => 'outpatient', 'display' => 'Outpatient'],
        };

        $entries = [];

        // 1. QuestionnaireResponse untuk Pengkajian Resep Farmasi (Q0007 SatuSehat)
        $pengkajian = is_array($resep->pengkajian_resep) && !empty($resep->pengkajian_resep)
            ? $resep->pengkajian_resep
            : self::defaultPengkajianResep();

        $adm = $pengkajian['administrasi'] ?? [];
        $far = $pengkajian['farmasetik'] ?? [];
        $kli = $pengkajian['klinis'] ?? [];

        $codingAnswer = static fn (bool $sesuai): array => [[
            'valueCoding' => [
                'system' => 'http://terminology.kemkes.go.id/CodeSystem/clinical-term',
                'code' => $sesuai ? 'OV000052' : 'OV000053',
                'display' => $sesuai ? 'Sesuai' : 'Tidak Sesuai',
            ],
        ]];

        $qrUuid = 'urn:uuid:' . Str::uuid()->toString();
        $qrItems = [
            [
                'linkId' => '1',
                'text' => 'Persyaratan Administrasi',
                'item' => [
                    [
                        'linkId' => '1.1',
                        'text' => 'Apakah nama, umur, jenis kelamin, berat badan dan tinggi badan pasien sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($adm['nama_pasien'] ?? true) && (bool) ($adm['umur_pasien'] ?? true) && (bool) ($adm['gender_bb_tb'] ?? true)),
                    ],
                    [
                        'linkId' => '1.2',
                        'text' => 'Apakah nama, nomor ijin, alamat dan paraf dokter sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($adm['paraf_dokter'] ?? true)),
                    ],
                    [
                        'linkId' => '1.3',
                        'text' => 'Apakah tanggal resep sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($adm['tgl_resep'] ?? true)),
                    ],
                    [
                        'linkId' => '1.4',
                        'text' => 'Apakah ruangan/unit asal resep sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($adm['asal_ruangan'] ?? true)),
                    ],
                ],
            ],
            [
                'linkId' => '2',
                'text' => 'Persyaratan Farmasetik',
                'item' => [
                    [
                        'linkId' => '2.1',
                        'text' => 'Apakah nama obat, bentuk dan kekuatan sediaan sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($far['nama_bentuk_kekuatan'] ?? true)),
                    ],
                    [
                        'linkId' => '2.2',
                        'text' => 'Apakah dosis dan jumlah obat sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($far['dosis_jumlah'] ?? true)),
                    ],
                    [
                        'linkId' => '2.3',
                        'text' => 'Apakah stabilitas obat sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($far['stabilitas'] ?? true)),
                    ],
                    [
                        'linkId' => '2.4',
                        'text' => 'Apakah aturan dan cara penggunaan obat sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($far['aturan_cara'] ?? true)),
                    ],
                ],
            ],
            [
                'linkId' => '3',
                'text' => 'Persyaratan Klinis',
                'item' => [
                    [
                        'linkId' => '3.1',
                        'text' => 'Apakah ketepatan indikasi, dosis, dan waktu penggunaan obat sudah sesuai?',
                        'answer' => $codingAnswer((bool) ($kli['indikasi_dosis_waktu'] ?? true)),
                    ],
                    [
                        'linkId' => '3.2',
                        'text' => 'Apakah terdapat duplikasi pengobatan?',
                        'answer' => $codingAnswer((bool) ($kli['duplikasi'] ?? false)),
                    ],
                    [
                        'linkId' => '3.3',
                        'text' => 'Apakah terdapat alergi dan reaksi obat yang tidak dikehendaki (ROTD)?',
                        'answer' => $codingAnswer((bool) ($kli['alergi_rotd'] ?? false)),
                    ],
                    [
                        'linkId' => '3.4',
                        'text' => 'Apakah terdapat kontraindikasi pengobatan?',
                        'answer' => $codingAnswer((bool) ($kli['kontraindikasi'] ?? false)),
                    ],
                    [
                        'linkId' => '3.5',
                        'text' => 'Apakah terdapat dampak interaksi obat?',
                        'answer' => $codingAnswer((bool) ($kli['interaksi_obat'] ?? false)),
                    ],
                ],
            ],
        ];

        $qrResource = [
            'resourceType' => 'QuestionnaireResponse',
            'questionnaire' => 'https://fhir.kemkes.go.id/Questionnaire/Q0007',
            'status' => 'completed',
            'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
            'authored' => $preparedIso,
            'author' => ['reference' => 'Practitioner/' . $apotekerPractitionerId, 'display' => $apotekerName],
            'source' => ['reference' => 'Patient/' . $patientId],
            'item' => $qrItems,
        ];
        if ($encounterRef) {
            $qrResource['encounter'] = ['reference' => $encounterRef];
        }

        $entries[] = [
            'fullUrl' => $qrUuid,
            'resource' => $qrResource,
            'request' => ['method' => 'POST', 'url' => 'QuestionnaireResponse'],
        ];

        // 2. Medication + MedicationRequest + MedicationDispense per item KFA
        foreach ($resep->resepfarmasidetails as $rf) {
            if ($rf->isTebusLuar()) {
                continue;
            }
            /** @var Obat|null $obat */
            $obat = $rf->obat;
            $kodeKfa = $rf->kode_kfa ?: $obat?->kode_kfa;
            if (empty($kodeKfa)) {
                continue;
            }

            $namaKfa = $obat?->nama_kfa ?: $rf->nama;
            $medRef = 'urn:uuid:' . Str::uuid()->toString();
            $medTypeCode = $rf->is_racikan ? 'SD' : 'NC';
            $medTypeDisplay = $rf->is_racikan ? 'Give of Such Doses' : 'Non-compound';

            $medResource = [
                'resourceType' => 'Medication',
                'meta' => ['profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/Medication']],
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use' => 'official',
                    'value' => $rf->koderesep . '-' . $rf->id,
                ]],
                'code' => [
                    'coding' => [[
                        'system' => 'http://sys-ids.kemkes.go.id/kfa',
                        'code' => (string) $kodeKfa,
                        'display' => (string) $namaKfa,
                    ]],
                ],
                'status' => 'active',
                'extension' => [[
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code' => $medTypeCode,
                            'display' => $medTypeDisplay,
                        ]],
                    ],
                ]],
            ];

            if (!empty($obat?->bentuk_sediaan_kode)) {
                $medResource['form'] = [
                    'coding' => [[
                        'system' => 'http://terminology.kemkes.go.id/CodeSystem/medication-form',
                        'code' => (string) $obat->bentuk_sediaan_kode,
                        'display' => (string) ($obat->bentuk_sediaan_nama ?: $obat->bentuk_sediaan_kode),
                    ]],
                ];
            }

            if (!empty($rf->no_batch) || !empty($rf->tgl_expire)) {
                $medResource['batch'] = array_filter([
                    'lotNumber' => $rf->no_batch ?: null,
                    'expirationDate' => $rf->tgl_expire ? Carbon::parse($rf->tgl_expire)->format('Y-m-d') : null,
                ]);
            }

            $entries[] = [
                'fullUrl' => $medRef,
                'resource' => $medResource,
                'request' => ['method' => 'POST', 'url' => 'Medication'],
            ];

            $dosageText = trim(implode(' ', array_filter([
                $rf->frekuensi,
                $rf->waktu,
                $rf->keterangan,
                $rf->is_racikan && $rf->nama_racikan ? ('[Racikan: ' . $rf->nama_racikan . ' ' . ($rf->bentuk_racikan ?? '') . ']') : null,
            ])));

            $dosageInstruction = [[
                'sequence' => 1,
                'text' => $dosageText ?: 'Sesuai petunjuk dokter',
            ]];

            $medReqRef = 'urn:uuid:' . Str::uuid()->toString();
            $medReqResource = [
                'resourceType' => 'MedicationRequest',
                'identifier' => [
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId, 'use' => 'official', 'value' => (string) $rf->koderesep],
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-' . $rf->id],
                ],
                'status' => 'completed',
                'intent' => 'order',
                'category' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category',
                        'code' => $categoryCode['code'],
                        'display' => $categoryCode['display'],
                    ]],
                ]],
                'medicationReference' => ['reference' => $medRef, 'display' => (string) $namaKfa],
                'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                'authoredOn' => $authoredIso,
                'requester' => ['reference' => 'Practitioner/' . $doctorPractitionerId, 'display' => $doctorName],
                'dosageInstruction' => $dosageInstruction,
                'dispenseRequest' => [
                    'numberOfRepeatsAllowed' => (int) ($resep->iterasi ?? 0),
                    'quantity' => [
                        'value' => (float) $rf->jumlah,
                        'unit' => (string) ($rf->dosis_unit ?: $obat?->satuan ?: 'TAB'),
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                        'code' => (string) ($rf->dosis_unit ?: $obat?->satuan ?: 'TAB'),
                    ],
                ],
            ];
            if ($encounterRef) {
                $medReqResource['encounter'] = ['reference' => $encounterRef];
            }

            $entries[] = [
                'fullUrl' => $medReqRef,
                'resource' => $medReqResource,
                'request' => ['method' => 'POST', 'url' => 'MedicationRequest'],
            ];

            $medDispResource = [
                'resourceType' => 'MedicationDispense',
                'identifier' => [
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-D'],
                    ['system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId, 'use' => 'official', 'value' => $rf->koderesep . '-D' . $rf->id],
                ],
                'status' => 'completed',
                'category' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/medicationdispense-category',
                        'code' => $categoryCode['code'],
                        'display' => $categoryCode['display'],
                    ]],
                ],
                'medicationReference' => ['reference' => $medRef, 'display' => (string) $namaKfa],
                'subject' => ['reference' => 'Patient/' . $patientId, 'display' => $patientName],
                'performer' => [[
                    'actor' => ['reference' => 'Practitioner/' . $apotekerPractitionerId, 'display' => $apotekerName],
                ]],
                'authorizingPrescription' => [['reference' => $medReqRef]],
                'quantity' => [
                    'value' => (float) $rf->jumlah,
                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                    'code' => (string) ($rf->dosis_unit ?: $obat?->satuan ?: 'TAB'),
                ],
                'whenPrepared' => $preparedIso,
                'whenHandedOver' => $handedOverIso,
                'dosageInstruction' => $dosageInstruction,
            ];
            if ($encounterRef) {
                $medDispResource['context'] = ['reference' => $encounterRef];
            }

            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => $medDispResource,
                'request' => ['method' => 'POST', 'url' => 'MedicationDispense'],
            ];
        }

        return [
            'resourceType' => 'Bundle',
            'type' => 'transaction',
            'entry' => $entries,
        ];
    }

    private function storeReturnedResourceIds(ResepFarmasi $resep, array $bundleEntries): void
    {
        $qrId = null;
        $medIds = [];
        $reqIds = [];
        $dispIds = [];

        foreach ($bundleEntries as $entry) {
            $location = $entry['response']['location'] ?? '';
            if (!is_string($location) || $location === '') {
                continue;
            }
            if (preg_match('/QuestionnaireResponse\/([^\/]+)/', $location, $m)) {
                $qrId = $m[1];
            } elseif (preg_match('/MedicationRequest\/([^\/]+)/', $location, $m)) {
                $reqIds[] = $m[1];
            } elseif (preg_match('/MedicationDispense\/([^\/]+)/', $location, $m)) {
                $dispIds[] = $m[1];
            } elseif (preg_match('/Medication\/([^\/]+)/', $location, $m)) {
                $medIds[] = $m[1];
            }
        }

        if ($qrId) {
            $resep->update(['id_questionnaire_response' => $qrId]);
        }

        $kfaDetails = $resep->resepfarmasidetails->filter(fn ($d) => !empty($d->kode_kfa ?: $d->obat?->kode_kfa))->values();
        foreach ($kfaDetails as $idx => $detail) {
            $updates = [];
            if (!empty($medIds[$idx])) {
                $updates['id_medication'] = $medIds[$idx];
            }
            if (!empty($reqIds[$idx])) {
                $updates['id_medication_request'] = $reqIds[$idx];
            }
            if (!empty($dispIds[$idx])) {
                $updates['id_medication_dispense'] = $dispIds[$idx];
            }
            if (!empty($updates)) {
                $detail->update($updates);
            }
        }
    }

    /**
     * Sinkronisasi ResepKemoterapi ke SatuSehat sebagai Bundle Transaction:
     * - Observation (BSA pasien jika tersedia)
     * - Medication (KFA)
     * - MedicationRequest (Order Kemoterapi DPJP)
     * - MedicationDispense (Penyerahan Obat Kemoterapi Farmasi)
     */
    public function syncResepKemoterapi(ResepKemoterapi $resep): array
    {
        $resep->loadMissing(['kunjungan.pasien', 'kunjungan.dokters', 'kunjungan.units', 'details.obat']);

        $kunjungan = $resep->kunjungan;
        $orgId = $this->getOrganizationId();
        $patientId = $kunjungan?->pasien?->idpatient
            ?: Pasien::where('norm', $resep->norm)->value('idpatient');
        $doctorPractitionerId = $kunjungan?->dokters?->idpractitioner
            ?: ($resep->dpjp ? Dokter::where('nama', $resep->dpjp)->value('idpractitioner') : null);
        $apotekerPractitionerId = ($resep->apoteker ? Apoteker::where('nama', $resep->apoteker)->value('idpractitioner') : null)
            ?: Apoteker::whereNotNull('idpractitioner')->where('idpractitioner', '!=', '')->value('idpractitioner')
            ?: $doctorPractitionerId;

        if (! $orgId || ! $patientId || ! $doctorPractitionerId) {
            return [
                'ok' => false,
                'message' => 'Prasyarat SatuSehat belum lengkap (Organization ID / Patient IHS ID / Practitioner ID Dokter belum tersinkron).',
            ];
        }

        $kfaDetails = $resep->details->filter(fn (ResepKemoterapiDetail $d) => ! empty($d->obat?->kode_kfa))->values();
        if ($kfaDetails->isEmpty()) {
            return [
                'ok' => false,
                'message' => 'Belum ada item obat kemoterapi pada resep ini yang memiliki Kode KFA SatuSehat di Master Obat.',
            ];
        }

        $bundle = $this->buildKemoterapiBundle(
            $resep,
            $kfaDetails,
            $orgId,
            $patientId,
            $doctorPractitionerId,
            $apotekerPractitionerId ?: $doctorPractitionerId
        );

        try {
            $client = new SatuSehatController();
            $response = $client->sendSatuSehatRequest('POST', '', $bundle);
            $res = $response->json();

            $success = $response->successful() && (($res['resourceType'] ?? null) === 'Bundle');
            $errorMessage = null;
            if (! $success) {
                $errorMessage = $res['issue'][0]['diagnostics']
                    ?? $res['fault']['faultstring']
                    ?? $response->body();
            }

            SatusehatLog::create([
                'kunjungan_id' => $kunjungan?->id,
                'kodekunjungan' => $kunjungan?->kode ?? $resep->kode,
                'resource_type' => 'Bundle-Kemoterapi',
                'local_table' => 'resep_kemoterapis',
                'local_id' => $resep->id,
                'satusehat_id' => $res['id'] ?? null,
                'method' => 'POST',
                'status' => $success ? 'success' : 'failed',
                'request_payload' => json_encode($bundle),
                'response_payload' => json_encode($res),
                'error_message' => $errorMessage,
                'synced_at' => $success ? now() : null,
            ]);

            if ($success) {
                $resep->update([
                    'satusehat_bundle_id' => $res['id'] ?? $resep->satusehat_bundle_id,
                    'satusehat_synced_at' => now(),
                ]);

                if (! empty($res['entry']) && is_array($res['entry'])) {
                    $this->storeKemoterapiResourceIds($kfaDetails, $res['entry']);
                }
            }

            return [
                'ok' => $success,
                'total_entries' => count($bundle['entry']),
                'message' => $success
                    ? 'Resep Kemoterapi berhasil dikirim ke SatuSehat (' . count($bundle['entry']) . ' resource FHIR).'
                    : ('Gagal kirim ke SatuSehat: ' . ($errorMessage ?: 'Unknown error')),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal menghubungi SatuSehat: ' . $e->getMessage(),
            ];
        }
    }

    protected function buildKemoterapiBundle(
        ResepKemoterapi $resep,
        $kfaDetails,
        string $orgId,
        string $patientId,
        string $doctorPractitionerId,
        string $apotekerPractitionerId
    ): array {
        $kunjungan = $resep->kunjungan;
        $encounterId = $kunjungan?->id_encounter;
        $encounterRef = $encounterId ? 'Encounter/' . $encounterId : null;
        $patientRef = 'Patient/' . $patientId;
        $patientName = $kunjungan?->pasien?->nama ?? $resep->nama ?? 'Pasien';
        $doctorName = $kunjungan?->dokters?->nama ?? $resep->dpjp ?? 'Dokter';
        $apotekerName = $resep->apoteker ?: $resep->pic ?: 'Apoteker';

        $authoredOn = $resep->waktu ? Carbon::parse($resep->waktu)->toIso8601String() : now()->toIso8601String();
        $handedOverAt = $resep->stok_dipotong_at ? Carbon::parse($resep->stok_dipotong_at)->toIso8601String() : now()->toIso8601String();

        $isRanap = $kunjungan && (int) $kunjungan->jeniskunjungan === 6;
        $categoryCode = $isRanap ? 'inpatient' : 'outpatient';
        $categoryDisplay = $isRanap ? 'Inpatient' : 'Outpatient';

        $entries = [];

        if (is_numeric($resep->bsa) && (float) $resep->bsa > 0) {
            $obsResource = [
                'resourceType' => 'Observation',
                'status' => 'final',
                'category' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/observation-category',
                        'code' => 'vital-signs',
                        'display' => 'Vital Signs',
                    ]],
                ]],
                'code' => [
                    'coding' => [[
                        'system' => 'http://loinc.org',
                        'code' => '8277-6',
                        'display' => 'Body surface area',
                    ]],
                ],
                'subject' => ['reference' => $patientRef, 'display' => $patientName],
                'effectiveDateTime' => $authoredOn,
                'issued' => $authoredOn,
                'performer' => [['reference' => 'Practitioner/' . $doctorPractitionerId, 'display' => $doctorName]],
                'valueQuantity' => [
                    'value' => (float) $resep->bsa,
                    'unit' => 'm2',
                    'system' => 'http://unitsofmeasure.org',
                    'code' => 'm2',
                ],
            ];
            if ($encounterRef) {
                $obsResource['encounter'] = ['reference' => $encounterRef];
            }

            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => $obsResource,
                'request' => ['method' => 'POST', 'url' => 'Observation'],
            ];
        }

        foreach ($kfaDetails as $idx => $detail) {
            $obat = $detail->obat;
            $kfaCode = trim((string) $obat->kode_kfa);
            $kfaDisplay = $obat->nama_kfa ?: $detail->nama;
            $medUuid = 'urn:uuid:' . Str::uuid()->toString();
            $reqUuid = 'urn:uuid:' . Str::uuid()->toString();

            $medResource = [
                'resourceType' => 'Medication',
                'meta' => [
                    'profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/Medication'],
                ],
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use' => 'official',
                    'value' => $resep->kode . '-KEMO-' . ($idx + 1),
                ]],
                'code' => [
                    'coding' => [[
                        'system' => 'http://sys-ids.kemkes.go.id/kfa',
                        'code' => $kfaCode,
                        'display' => $kfaDisplay,
                    ]],
                ],
                'status' => 'active',
                'extension' => [[
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system' => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code' => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ]],
            ];

            $entries[] = [
                'fullUrl' => $medUuid,
                'resource' => $medResource,
                'request' => ['method' => 'POST', 'url' => 'Medication'],
            ];

            $instructionText = trim(($resep->regimen ? "Regimen {$resep->regimen}. " : '')
                . ($detail->keterangan ? "{$detail->keterangan}. " : '')
                . ($resep->instruksi_pemberian ?: 'Sesuai protokol kemoterapi DPJP'));

            $dosageInstruction = [[
                'sequence' => 1,
                'text' => $instructionText,
                'patientInstruction' => $instructionText,
            ]];

            $medReqResource = [
                'resourceType' => 'MedicationRequest',
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId,
                    'use' => 'official',
                    'value' => $resep->kode,
                ], [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId,
                    'use' => 'official',
                    'value' => $resep->kode . '-KEMO-' . ($idx + 1),
                ]],
                'status' => $resep->stok_dipotong_at ? 'completed' : 'active',
                'intent' => 'order',
                'category' => [[
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category',
                        'code' => $categoryCode,
                        'display' => $categoryDisplay,
                    ]],
                ]],
                'medicationReference' => [
                    'reference' => $medUuid,
                    'display' => $kfaDisplay,
                ],
                'subject' => ['reference' => $patientRef, 'display' => $patientName],
                'authoredOn' => $authoredOn,
                'requester' => ['reference' => 'Practitioner/' . $doctorPractitionerId, 'display' => $doctorName],
                'dosageInstruction' => $dosageInstruction,
                'dispenseRequest' => [
                    'quantity' => [
                        'value' => max(1, (int) $detail->jumlah),
                        'unit' => $detail->satuan ?: 'vial',
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                        'code' => 'VIAL',
                    ],
                ],
            ];
            if ($encounterRef) {
                $medReqResource['encounter'] = ['reference' => $encounterRef];
            }
            if (! empty($resep->diagnosa_icd10)) {
                $medReqResource['reasonCode'] = [[
                    'coding' => [[
                        'system' => 'http://hl7.org/fhir/sid/icd-10',
                        'code' => trim((string) $resep->diagnosa_icd10),
                        'display' => $resep->diagnosa ?: trim((string) $resep->diagnosa_icd10),
                    ]],
                ]];
            }

            $entries[] = [
                'fullUrl' => $reqUuid,
                'resource' => $medReqResource,
                'request' => ['method' => 'POST', 'url' => 'MedicationRequest'],
            ];

            $medDispResource = [
                'resourceType' => 'MedicationDispense',
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId,
                    'use' => 'official',
                    'value' => $resep->kode,
                ], [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId,
                    'use' => 'official',
                    'value' => $resep->kode . '-KEMO-' . ($idx + 1),
                ]],
                'status' => $resep->stok_dipotong_at ? 'completed' : 'in-progress',
                'category' => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/medicationdispense-category',
                        'code' => $categoryCode,
                        'display' => $categoryDisplay,
                    ]],
                ],
                'medicationReference' => [
                    'reference' => $medUuid,
                    'display' => $kfaDisplay,
                ],
                'subject' => ['reference' => $patientRef, 'display' => $patientName],
                'performer' => [[
                    'actor' => ['reference' => 'Practitioner/' . $apotekerPractitionerId, 'display' => $apotekerName],
                ]],
                'authorizingPrescription' => [['reference' => $reqUuid]],
                'quantity' => [
                    'value' => max(1, (int) $detail->jumlah),
                    'unit' => $detail->satuan ?: 'vial',
                    'system' => 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                    'code' => 'VIAL',
                ],
                'whenPrepared' => $authoredOn,
                'whenHandedOver' => $handedOverAt,
                'dosageInstruction' => $dosageInstruction,
            ];
            if ($encounterRef) {
                $medDispResource['context'] = ['reference' => $encounterRef];
            }

            $entries[] = [
                'fullUrl' => 'urn:uuid:' . Str::uuid()->toString(),
                'resource' => $medDispResource,
                'request' => ['method' => 'POST', 'url' => 'MedicationDispense'],
            ];
        }

        return [
            'resourceType' => 'Bundle',
            'type' => 'transaction',
            'entry' => $entries,
        ];
    }

    private function storeKemoterapiResourceIds($kfaDetails, array $bundleEntries): void
    {
        $medIds = [];
        $reqIds = [];
        $dispIds = [];

        foreach ($bundleEntries as $entry) {
            $location = $entry['response']['location'] ?? '';
            if (! is_string($location) || $location === '') {
                continue;
            }
            if (preg_match('/MedicationRequest\/([^\/]+)/', $location, $m)) {
                $reqIds[] = $m[1];
            } elseif (preg_match('/MedicationDispense\/([^\/]+)/', $location, $m)) {
                $dispIds[] = $m[1];
            } elseif (preg_match('/Medication\/([^\/]+)/', $location, $m)) {
                $medIds[] = $m[1];
            }
        }

        foreach ($kfaDetails as $idx => $detail) {
            $updates = [];
            if (! empty($medIds[$idx])) {
                $updates['id_medication'] = $medIds[$idx];
            }
            if (! empty($reqIds[$idx])) {
                $updates['id_medication_request'] = $reqIds[$idx];
            }
            if (! empty($dispIds[$idx])) {
                $updates['id_medication_dispense'] = $dispIds[$idx];
            }
            if (! empty($updates)) {
                $detail->update($updates);
            }
        }
    }
}
