<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('tagline', 200)->nullable();
            $table->text('tentang')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('cabangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->date('tanggal');
            $table->string('status', 20)->default('terbit'); // terbit / draft
            $table->timestamps();
        });

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('gambar');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('beritas');
        Schema::dropIfExists('cabangs');
        Schema::dropIfExists('profils');
    }
};
