<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    protected $table = 'dokumentasi';

    protected $fillable = ['judul', 'tanggal', 'kategori', 'foto', 'deskripsi'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Kategori dan labelnya mengikuti daftar kategori galeri.
    public const KATEGORI = [
        'upacara' => ['label' => 'Upacara', 'badge' => 'Upacara', 'warna' => 'navy'],
        'akademik' => ['label' => 'Akademik', 'badge' => 'Akademik', 'warna' => 'pucat'],
        'ekstrakurikuler' => ['label' => 'Ekstrakurikuler', 'badge' => 'Ekstrakurikuler', 'warna' => 'hijau'],
        'prestasi' => ['label' => 'Prestasi', 'badge' => 'Prestasi', 'warna' => 'pucat'],
        'kedisiplinan' => ['label' => 'Kedisiplinan', 'badge' => 'Kedisiplinan', 'warna' => 'pucat'],
        'keagamaan' => ['label' => 'Keagamaan', 'badge' => 'Keagamaan', 'warna' => 'pucat'],
        'olahraga' => ['label' => 'Olahraga', 'badge' => 'Olahraga', 'warna' => 'pucat'],
        'seni-budaya' => ['label' => 'Seni & Budaya', 'badge' => 'Seni & Budaya', 'warna' => 'pucat'],
        'lainnya' => ['label' => 'Lainnya', 'badge' => 'Lainnya', 'warna' => 'pucat'],
    ];

    public function getKategoriAttribute(?string $value): ?string
    {
        return match ($value) {
            'kegiatan-siswa', 'kegiatan-sekolah' => 'lainnya',
            default => $value,
        };
    }

    public function getFotoUrlAttribute(): string
    {
        return asset('storage/' . $this->foto);
    }

    public function getBadgeAttribute(): string
    {
        return self::KATEGORI[$this->kategori]['badge'] ?? ucfirst($this->kategori);
    }

    public function getWarnaAttribute(): string
    {
        return self::KATEGORI[$this->kategori]['warna'] ?? 'pucat';
    }

    // Contoh: "15 September 2026"
    public function getTanggalIndoAttribute(): string
    {
        return $this->tanggal->locale('id')->translatedFormat('d F Y');
    }
}