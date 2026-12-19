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
            if (!Schema::hasColumn('asesmen_rajals', 'waktu_asesmen_penunjang')) {
                $table->timestamp('waktu_asesmen_penunjang')->nullable()->after('pemeriksaan_penunjang');
            }
            if (!Schema::hasColumn('asesmen_rajals', 'pic_penunjang')) {
                $table->string('pic_penunjang')->nullable()->after('waktu_asesmen_penunjang');
            }
            if (!Schema::hasColumn('asesmen_rajals', 'user_penunjang')) {
                $table->string('user_penunjang')->nullable()->after('pic_penunjang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('asesmen_rajals', 'waktu_asesmen_penunjang') ? 'waktu_asesmen_penunjang' : null,
                Schema::hasColumn('asesmen_rajals', 'pic_penunjang') ? 'pic_penunjang' : null,
                Schema::hasColumn('asesmen_rajals', 'user_penunjang') ? 'user_penunjang' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
