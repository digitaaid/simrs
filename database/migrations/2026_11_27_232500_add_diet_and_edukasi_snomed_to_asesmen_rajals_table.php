<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'ada_diet')) {
                $table->boolean('ada_diet')->default(false)->after('edukasi');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'diet_snomed_code')) {
                $table->string('diet_snomed_code', 64)->nullable()->after('ada_diet');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'diet_snomed_term')) {
                $table->text('diet_snomed_term')->nullable()->after('diet_snomed_code');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'diet_instruksi')) {
                $table->text('diet_instruksi')->nullable()->after('diet_snomed_term');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'ada_edukasi')) {
                $table->boolean('ada_edukasi')->default(false)->after('diet_instruksi');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'edukasi_snomed_code')) {
                $table->string('edukasi_snomed_code', 64)->nullable()->after('ada_edukasi');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'edukasi_snomed_term')) {
                $table->text('edukasi_snomed_term')->nullable()->after('edukasi_snomed_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = [
                'ada_diet',
                'diet_snomed_code',
                'diet_snomed_term',
                'diet_instruksi',
                'ada_edukasi',
                'edukasi_snomed_code',
                'edukasi_snomed_term',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('asesmen_rajals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
