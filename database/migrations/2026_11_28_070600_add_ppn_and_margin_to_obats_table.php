<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (!Schema::hasColumn('obats', 'ppn')) {
                $table->double('ppn')->default(11)->after('diskon_beli');
            }
            if (!Schema::hasColumn('obats', 'margin')) {
                $table->double('margin')->default(30)->after('ppn');
            }
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $cols = array_values(array_filter(['ppn', 'margin'], fn (string $col) => Schema::hasColumn('obats', $col)));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
