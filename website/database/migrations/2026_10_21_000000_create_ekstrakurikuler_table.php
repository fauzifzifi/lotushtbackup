<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikuler', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60);
            $table->unsignedInteger('total_siswa')->default(0);
            $table->unsignedInteger('kelas_7')->nullable();
            $table->unsignedInteger('kelas_8')->nullable();
            $table->unsignedInteger('kelas_9')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler');
    }
};