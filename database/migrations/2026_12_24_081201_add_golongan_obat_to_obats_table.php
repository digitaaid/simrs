<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table): void {
            if (! Schema::hasColumn('obats', 'golongan_obat')) {
                $table->string('golongan_obat', 50)->nullable()->default('Bebas')->after('tipeobat')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table): void {
            if (Schema::hasColumn('obats', 'golongan_obat')) {
                $table->dropIndex(['golongan_obat']);
                $table->dropColumn('golongan_obat');
            }
        });
    }
};
