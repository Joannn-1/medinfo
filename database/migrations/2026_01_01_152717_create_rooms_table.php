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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kamar');
            $table->string('foto_ruangan')->nullable();
            $table->enum('tipe_kamar', ['ICU', 'VIP', 'Standar']);
            $table->enum('status', ['Tersedia', 'Penuh'])->default('Tersedia');
            $table->integer('kapasitas')->default(1);
            $table->longText('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
