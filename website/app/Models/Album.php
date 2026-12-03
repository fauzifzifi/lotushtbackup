<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    /** Jenis album: kunci => label (dipakai tab di halaman galeri admin). */
    public const TIPE = [
        'foto'  => 'Album Foto',
        'video' => 'Koleksi Video',
    ];

    public const DAFTAR_KATEGORI = [
        'Upacara',
        'Akademik',
        'Ekstrakurikuler',
        'Prestasi',
        'Kedisiplinan',
        'Keagamaan',
        'Olahraga',
        'Seni & Budaya',
        'Lainnya',
    ];

    protected $fillable = [
        'judul',
        'kategori',
        'tipe',
        'tanggal',
        'deskripsi',
        'cover',
        'url_video',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * URL gambar sampul. Untuk koleksi video tanpa sampul, dipakai
     * gambar mini otomatis dari YouTube.
     */
    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover) {
            return asset('storage/' . $this->cover);
        }

        if ($this->tipe === 'video' && ($id = self::idYoutube($this->url_video))) {
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }

        return null;
    }

    /** Ambil ID video dari tautan youtube.com / youtu.be. */
    public static function idYoutube(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }
}