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
            $categories = ['makanan', 'obat', 'lingkungan'];
            $afterColumn = 'riwayat_alergi';

            foreach ($categories as $category) {
                $flagCol = "alergi_{$category}";
                $codeCol = "alergi_{$category}_snomed_code";
                $termCol = "alergi_{$category}_snomed_term";
                $severityCol = "alergi_{$category}_keparahan";

                if (! Schema::hasColumn('asesmen_rajals', $flagCol)) {
                    $table->boolean($flagCol)->default(false)->after($afterColumn);
                }
                if (! Schema::hasColumn('asesmen_rajals', $codeCol)) {
                    $table->string($codeCol)->nullable()->after($flagCol);
                }
                if (! Schema::hasColumn('asesmen_rajals', $termCol)) {
                    $table->string($termCol)->nullable()->after($codeCol);
                }
                if (! Schema::hasColumn('asesmen_rajals', $severityCol)) {
                    $table->string($severityCol)->nullable()->after($termCol);
                }

                $afterColumn = $severityCol;
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = [];
            foreach (['makanan', 'obat', 'lingkungan'] as $category) {
                foreach ([
                    "alergi_{$category}",
                    "alergi_{$category}_snomed_code",
                    "alergi_{$category}_snomed_term",
                    "alergi_{$category}_keparahan",
                ] as $col) {
                    if (Schema::hasColumn('asesmen_rajals', $col)) {
                        $columns[] = $col;
                    }
                }
            }

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
