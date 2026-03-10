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
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignUlid('id_user')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_detail_barang')->constrained('detail_barangs')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_status')->constrained('status')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('no_pengajuan');
            $table->string('perihal');
            $table->enum('prioritas', ['rendah','sedang','tinggi']);
            $table->date('target_kebutuhan');
            $table->string('alasan')->nullable();
            $table->string('syarat_barang')->nullable();
            $table->string('kelompok');
            $table->string('catatan')->nullable();
            $table->string('jenis_kebutuhan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
