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
        Schema::table('layanans', function (Blueprint $table) {
            if (!Schema::hasColumn('layanans', 'pelaksana_type')) {
                $table->string('pelaksana_type', 20)->nullable()->after('pelaksana');
            }
            if (!Schema::hasColumn('layanans', 'pelaksana_id')) {
                $table->unsignedBigInteger('pelaksana_id')->nullable()->after('pelaksana_type');
            }
            if (!Schema::hasColumn('layanans', 'pelaksana_user_id')) {
                $table->unsignedBigInteger('pelaksana_user_id')->nullable()->after('pelaksana_id')->index();
            }
            $table->index(['pelaksana_type', 'pelaksana_id'], 'layanans_pelaksana_type_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->dropIndex('layanans_pelaksana_type_id_index');
            if (Schema::hasColumn('layanans', 'pelaksana_user_id')) {
                $table->dropColumn('pelaksana_user_id');
            }
            if (Schema::hasColumn('layanans', 'pelaksana_id')) {
                $table->dropColumn('pelaksana_id');
            }
            if (Schema::hasColumn('layanans', 'pelaksana_type')) {
                $table->dropColumn('pelaksana_type');
            }
        });
    }
};
