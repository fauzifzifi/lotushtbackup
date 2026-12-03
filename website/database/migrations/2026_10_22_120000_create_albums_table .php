<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('kategori', 50);
            $table->string('tipe', 10)->default('foto'); // foto | video
            $table->date('tanggal');
            $table->text('deskripsi')->nullable();
            $table->string('cover')->nullable();
            $table->string('url_video')->nullable();
            $table->timestamps();

            $table->index('tipe');
            $table->index('kategori');
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};