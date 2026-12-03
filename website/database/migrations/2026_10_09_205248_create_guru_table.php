<?php

use Illuminate\Database\Migrations\Migration;               // Kelas dasar migration Laravel
use Illuminate\Database\Schema\Blueprint;                   // Objek untuk mendefinisikan kolom tabel
use Illuminate\Support\Facades\Schema;                      // Facade untuk membuat/menghapus tabel

return new class extends Migration {                        // Migration berupa kelas anonim
    public function up(): void                              // Dijalankan saat `php artisan migrate`
    {
        Schema::create('guru', function (Blueprint $table) { // Buat tabel bernama 'guru'
            $table->id();                                   // Kolom id: primary key, auto increment
            $table->string('nama', 150);                    // Kolom nama: teks maksimal 150 karakter, wajib diisi
            $table->string('mapel')->index();               // Kolom mapel: teks (255), diberi index agar filter/pencarian cepat
            $table->string('foto')->nullable();             // Kolom foto: path file gambar, boleh kosong
            $table->timestamps();                           // Kolom created_at & updated_at (diisi otomatis)
        });
    }

    public function down(): void                            // Dijalankan saat rollback (`migrate:rollback`)
    {
        Schema::dropIfExists('guru');                       // Hapus tabel 'guru' jika ada
    }
};