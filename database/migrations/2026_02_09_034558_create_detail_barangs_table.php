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
        Schema::create('detail_barangs', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignUlid('id_user')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_barang')->constrained('barangs')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_kondisi')->constrained('kondisis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_status')->constrained('status')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('slug');
            $table->string('merek');
            $table->string('kode_barang')->unique();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_barangs');
    }
};
