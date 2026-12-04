<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $peta = [
            'upacara' => 'Upacara',
            'akademik' => 'Akademik',
            'ekstrakurikuler' => 'Ekstrakurikuler',
            'prestasi' => 'Prestasi',
            'kedisiplinan' => 'Kedisiplinan',
            'keagamaan' => 'Keagamaan',
            'olahraga' => 'Olahraga',
            'seni-budaya' => 'Seni & Budaya',
            'lainnya' => 'Lainnya',
            'kegiatan-siswa' => 'Lainnya',
            'kegiatan-sekolah' => 'Lainnya',
        ];

        foreach (DB::table('dokumentasi')->get() as $row) {
            DB::table('albums')->insert([
                'judul' => $row->judul,
                'kategori' => $peta[$row->kategori] ?? 'Lainnya',
                'tipe' => 'foto',
                'tanggal' => $row->tanggal,
                'deskripsi' => $row->deskripsi,
                'cover' => $row->foto,
                'url_video' => null,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        // Data migration, no auto-revert. Restore from backup.
    }
};