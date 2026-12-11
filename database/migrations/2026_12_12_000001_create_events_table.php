<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id('id_event');                      // ID Event
            $table->string('gambar')->nullable();        // Gambar
            $table->string('nama_event', 150);           // Nama Event
            $table->date('tanggal');                     // Tanggal
            $table->string('tempat', 150);               // Tempat
            $table->string('penanggung_jawab', 100);     // Penanggung Jawab
            // kolom pendukung (opsional)
            $table->string('cabang_olahraga', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
