<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('triase_igds', function (Blueprint $table) {
            if (!Schema::hasColumn('triase_igds', 'id_composition')) {
                $table->string('id_composition')->nullable()->after('user');
            }
            if (!Schema::hasColumn('triase_igds', 'id_procedure_triase')) {
                $table->string('id_procedure_triase')->nullable()->after('id_composition');
            }
            if (!Schema::hasColumn('triase_igds', 'id_observation_triase')) {
                $table->string('id_observation_triase')->nullable()->after('id_procedure_triase');
            }
        });

        Schema::table('asesmen_igds', function (Blueprint $table) {
            if (!Schema::hasColumn('asesmen_igds', 'keluhan_penyerta')) {
                $table->text('keluhan_penyerta')->nullable()->after('keluhan_utama');
            }
            if (!Schema::hasColumn('asesmen_igds', 'riwayat_penyakit_sekarang')) {
                $table->text('riwayat_penyakit_sekarang')->nullable()->after('riwayat_penyakit');
            }
            if (!Schema::hasColumn('asesmen_igds', 'riwayat_penyakit_terdahulu')) {
                $table->text('riwayat_penyakit_terdahulu')->nullable()->after('riwayat_penyakit_sekarang');
            }
            if (!Schema::hasColumn('asesmen_igds', 'riwayat_penyakit_keluarga')) {
                $table->text('riwayat_penyakit_keluarga')->nullable()->after('riwayat_penyakit_terdahulu');
            }
            if (!Schema::hasColumn('asesmen_igds', 'alergi_kategori')) {
                $table->string('alergi_kategori')->nullable()->after('alergi_keterangan');
            }
            if (!Schema::hasColumn('asesmen_igds', 'alergi_kode')) {
                $table->string('alergi_kode')->nullable()->after('alergi_kategori');
            }
            if (!Schema::hasColumn('asesmen_igds', 'rasional_klinis')) {
                $table->text('rasional_klinis')->nullable()->after('diagnosa_banding');
            }
            if (!Schema::hasColumn('asesmen_igds', 'riwayat_perjalanan_penyakit')) {
                $table->text('riwayat_perjalanan_penyakit')->nullable()->after('rasional_klinis');
            }
            if (!Schema::hasColumn('asesmen_igds', 'penilaian_risiko')) {
                $table->text('penilaian_risiko')->nullable()->after('riwayat_perjalanan_penyakit');
            }
            if (!Schema::hasColumn('asesmen_igds', 'kondisi_keluar_rs')) {
                $table->string('kondisi_keluar_rs')->nullable()->after('status_pulang');
            }
            if (!Schema::hasColumn('asesmen_igds', 'sarana_transportasi_rujuk')) {
                $table->string('sarana_transportasi_rujuk')->nullable()->after('rujuk_ke');
            }
            if (!Schema::hasColumn('asesmen_igds', 'id_clinical_impression')) {
                $table->string('id_clinical_impression')->nullable()->after('user');
            }
            if (!Schema::hasColumn('asesmen_igds', 'id_careplan')) {
                $table->string('id_careplan')->nullable()->after('id_clinical_impression');
            }
            if (!Schema::hasColumn('asesmen_igds', 'id_goal')) {
                $table->string('id_goal')->nullable()->after('id_careplan');
            }
        });

        Schema::table('asesmen_keperawatan_igds', function (Blueprint $table) {
            if (!Schema::hasColumn('asesmen_keperawatan_igds', 'skrining_batuk')) {
                $table->json('skrining_batuk')->nullable()->after('skrining_gizi');
            }
            if (!Schema::hasColumn('asesmen_keperawatan_igds', 'risiko_decubitus')) {
                $table->boolean('risiko_decubitus')->nullable()->after('skrining_batuk');
            }
            if (!Schema::hasColumn('asesmen_keperawatan_igds', 'bsa_anak')) {
                $table->string('bsa_anak')->nullable()->after('risiko_decubitus');
            }
        });

        Schema::table('layanans', function (Blueprint $table) {
            if (!Schema::hasColumn('layanans', 'kode_icd9')) {
                $table->string('kode_icd9')->nullable()->after('tarif_id');
            }
            if (!Schema::hasColumn('layanans', 'kode_snomed')) {
                $table->string('kode_snomed')->nullable()->after('kode_icd9');
            }
            if (!Schema::hasColumn('layanans', 'pelaksana')) {
                $table->string('pelaksana')->nullable()->after('user');
            }
            if (!Schema::hasColumn('layanans', 'waktu_mulai')) {
                $table->dateTime('waktu_mulai')->nullable()->after('tgl_input');
            }
            if (!Schema::hasColumn('layanans', 'waktu_selesai')) {
                $table->dateTime('waktu_selesai')->nullable()->after('waktu_mulai');
            }
            if (!Schema::hasColumn('layanans', 'id_procedure')) {
                $table->string('id_procedure')->nullable()->after('status');
            }
        });

        Schema::table('resep_farmasi_details', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasi_details', 'kode_kfa')) {
                $table->string('kode_kfa')->nullable()->after('obat_id');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'rute_kode')) {
                $table->string('rute_kode')->nullable()->after('waktu');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'dosis_nilai')) {
                $table->string('dosis_nilai')->nullable()->after('rute_kode');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'dosis_unit')) {
                $table->string('dosis_unit')->nullable()->after('dosis_nilai');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'id_medication')) {
                $table->string('id_medication')->nullable()->after('klasifikasi');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'id_medication_request')) {
                $table->string('id_medication_request')->nullable()->after('id_medication');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'id_medication_dispense')) {
                $table->string('id_medication_dispense')->nullable()->after('id_medication_request');
            }
        });

        Schema::table('resep_farmasis', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasis', 'pengkajian_resep')) {
                $table->json('pengkajian_resep')->nullable()->after('status');
            }
            if (!Schema::hasColumn('resep_farmasis', 'id_questionnaire_response')) {
                $table->string('id_questionnaire_response')->nullable()->after('pengkajian_resep');
            }
        });

        Schema::table('discharge_planning_igds', function (Blueprint $table) {
            if (!Schema::hasColumn('discharge_planning_igds', 'kriteria_pemulangan')) {
                $table->string('kriteria_pemulangan')->nullable()->after('keadaan_pulang');
            }
            if (!Schema::hasColumn('discharge_planning_igds', 'kontrol_unit')) {
                $table->string('kontrol_unit')->nullable()->after('kontrol_waktu');
            }
            if (!Schema::hasColumn('discharge_planning_igds', 'kontak_darurat_instruksi')) {
                $table->text('kontak_darurat_instruksi')->nullable()->after('kontrol_unit');
            }
            if (!Schema::hasColumn('discharge_planning_igds', 'id_careplan')) {
                $table->string('id_careplan')->nullable()->after('user');
            }
            if (!Schema::hasColumn('discharge_planning_igds', 'id_servicerequest_rtl')) {
                $table->string('id_servicerequest_rtl')->nullable()->after('id_careplan');
            }
        });

        Schema::table('resume_medis_igds', function (Blueprint $table) {
            if (!Schema::hasColumn('resume_medis_igds', 'id_composition')) {
                $table->string('id_composition')->nullable()->after('user');
            }
        });
    }

    public function down(): void
    {
        $drops = [
            'triase_igds' => ['id_composition', 'id_procedure_triase', 'id_observation_triase'],
            'asesmen_igds' => [
                'keluhan_penyerta', 'riwayat_penyakit_sekarang', 'riwayat_penyakit_terdahulu',
                'riwayat_penyakit_keluarga', 'alergi_kategori', 'alergi_kode',
                'rasional_klinis', 'riwayat_perjalanan_penyakit', 'penilaian_risiko',
                'kondisi_keluar_rs', 'sarana_transportasi_rujuk',
                'id_clinical_impression', 'id_careplan', 'id_goal',
            ],
            'asesmen_keperawatan_igds' => ['skrining_batuk', 'risiko_decubitus', 'bsa_anak'],
            'layanans' => ['kode_icd9', 'kode_snomed', 'pelaksana', 'waktu_mulai', 'waktu_selesai', 'id_procedure'],
            'resep_farmasi_details' => [
                'kode_kfa', 'rute_kode', 'dosis_nilai', 'dosis_unit',
                'id_medication', 'id_medication_request', 'id_medication_dispense',
            ],
            'resep_farmasis' => ['pengkajian_resep', 'id_questionnaire_response'],
            'discharge_planning_igds' => [
                'kriteria_pemulangan', 'kontrol_unit', 'kontak_darurat_instruksi',
                'id_careplan', 'id_servicerequest_rtl',
            ],
            'resume_medis_igds' => ['id_composition'],
        ];

        foreach ($drops as $tableName => $cols) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $cols) {
                foreach ($cols as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
