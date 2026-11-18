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
        Schema::create('apotekers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode')->unique();
            $table->string('nik')->nullable();
            $table->string('user_id')->nullable();
            $table->string('idpractitioner')->nullable();
            $table->string('title')->nullable();
            $table->string('gender')->default('L');
            $table->string('sipa')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->string('user');
            $table->string('pic');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apotekers');
    }
};
