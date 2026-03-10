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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignUlid('id_user')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_satuan')->constrained('satuans')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('id_sub_kategori')->constrained('sub_kategoris')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('slug');
            $table->string('nama_barang');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
