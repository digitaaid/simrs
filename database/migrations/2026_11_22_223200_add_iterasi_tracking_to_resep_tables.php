<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_obats', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_obats', 'parent_resep_id')) {
                $table->unsignedBigInteger('parent_resep_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('resep_obats', 'parent_kode_resep')) {
                $table->string('parent_kode_resep')->nullable()->index()->after('parent_resep_id');
            }
            if (!Schema::hasColumn('resep_obats', 'iterasi_ke')) {
                $table->integer('iterasi_ke')->default(0)->after('iterasi');
            }
            if (!Schema::hasColumn('resep_obats', 'iterasi_terpakai')) {
                $table->integer('iterasi_terpakai')->default(0)->after('iterasi_ke');
            }
        });

        Schema::table('resep_farmasis', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasis', 'parent_resep_id')) {
                $table->unsignedBigInteger('parent_resep_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('resep_farmasis', 'parent_kode_resep')) {
                $table->string('parent_kode_resep')->nullable()->index()->after('parent_resep_id');
            }
            if (!Schema::hasColumn('resep_farmasis', 'iterasi_ke')) {
                $table->integer('iterasi_ke')->default(0)->after('iterasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resep_obats', function (Blueprint $table) {
            foreach (['parent_resep_id', 'parent_kode_resep', 'iterasi_ke', 'iterasi_terpakai'] as $col) {
                if (Schema::hasColumn('resep_obats', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('resep_farmasis', function (Blueprint $table) {
            foreach (['parent_resep_id', 'parent_kode_resep', 'iterasi_ke'] as $col) {
                if (Schema::hasColumn('resep_farmasis', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
