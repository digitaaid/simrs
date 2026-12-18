<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bebaskan batas row-size InnoDB (65.535 byte) dengan mengubah kolom VARCHAR(255) teks panjang menjadi TEXT
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `asesmen_rajals`
                MODIFY `keluhan_utama_snomed_term` TEXT NULL,
                MODIFY `keluhan_penyerta_snomed_term` TEXT NULL,
                MODIFY `riwayat_penyakit_snomed_term` TEXT NULL,
                MODIFY `alergi_makanan_snomed_term` TEXT NULL,
                MODIFY `alergi_obat_snomed_term` TEXT NULL,
                MODIFY `alergi_lingkungan_snomed_term` TEXT NULL,
                MODIFY `keluhan_nyeri` TEXT NULL,
                MODIFY `alat_bantu_text` TEXT NULL,
                MODIFY `cacat_fisik_text` TEXT NULL,
                MODIFY `status_psikologi` TEXT NULL,
                MODIFY `edukasi` TEXT NULL');
        }

        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'spo2')) {
                $table->decimal('spo2', 5, 2)->nullable()->after('pernapasan');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'prognosis_snomed_code')) {
                $table->text('prognosis_snomed_code')->nullable()->after('rasional_klinis');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'prognosis_snomed_term')) {
                $table->text('prognosis_snomed_term')->nullable()->after('prognosis_snomed_code');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'prognosis')) {
                $table->text('prognosis')->nullable()->after('prognosis_snomed_term');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            foreach (['spo2', 'prognosis_snomed_code', 'prognosis_snomed_term', 'prognosis'] as $col) {
                if (Schema::hasColumn('asesmen_rajals', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
