<?php

namespace App\Services;

use App\Models\Album;
use App\Models\Dokumentasi;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class KoleksiGaleri
{
    public function kategoriPrestasi(): array
    {
        return [
            'prestasi' => 'Prestasi',
            'akademik' => 'Akademik',
            'olahraga' => 'Olahraga',
            'seni-budaya' => 'Seni & Budaya',
        ];
    }

    public function kategori(): array
    {
        return collect(Album::DAFTAR_KATEGORI)
            ->mapWithKeys(fn ($label) => [Str::slug($label) => $label])
            ->all();
    }

    public function foto(): Collection
    {
        $fotoAlbum = Album::where('tipe', 'foto')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($album) => [
                'id' => $album->id,
                'sumber' => 'album',
                'tanggal' => $album->tanggal,
                'kategori' => Str::slug($album->kategori),
                'badge' => $album->kategori,
                'warna' => $this->warna($album->kategori),
                'judul' => $album->judul,
                'ket' => $album->deskripsi,
                'gambar' => $album->cover_url,
            ]);

        $fotoDokumentasi = Dokumentasi::query()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($dokumentasi) => [
                'id' => $dokumentasi->id,
                'sumber' => 'dokumentasi',
                'tanggal' => $dokumentasi->tanggal,
                'kategori' => Str::slug($dokumentasi->kategori),
                'badge' => $dokumentasi->badge,
                'warna' => $dokumentasi->warna,
                'judul' => $dokumentasi->judul,
                'ket' => $dokumentasi->deskripsi,
                'gambar' => $dokumentasi->foto_url,
            ]);

        return $fotoAlbum
            ->concat($fotoDokumentasi)
            ->sortByDesc('tanggal')
            ->values();
    }

    public function prestasi(): Collection
    {
        return $this->foto()
            ->whereIn('kategori', array_keys($this->kategoriPrestasi()))
            ->map(function (array $foto) {
                $foto['tanggal'] = $foto['tanggal']
                    ? \Illuminate\Support\Carbon::parse($foto['tanggal'])->locale('id')->translatedFormat('d F Y')
                    : '';
                $foto['warna'] = match ($foto['kategori']) {
                    'olahraga' => 'olahraga',
                    'seni-budaya' => 'seni',
                    default => 'akademik',
                };

                return $foto;
            })
            ->values();
    }

    private function warna(string $label): string
    {
        return match (Str::slug($label)) {
            'upacara' => 'navy',
            'ekstrakurikuler' => 'hijau',
            default => 'pucat',
        };
    }
}
