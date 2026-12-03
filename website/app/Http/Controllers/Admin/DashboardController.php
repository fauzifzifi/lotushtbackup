<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Dokumentasi;
use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', $this->dashboardData());
    }

    public function data()
    {
        return response()->json($this->dashboardData());
    }

    private function dashboardData(): array
    {
        return [
            'statistik' => $this->statistik(),
            'kegiatan' => $this->kegiatanTerbaru(),
            'ekskul' => $this->ekskulTeratas(),
        ];
    }

    private function statistik(): array
    {
        return [
            [
                'label' => 'Total Guru & GTK',
                'angka' => Guru::count(),
                'satuan' => 'Orang',
                'teks' => 'Lihat Data',
                'route' => 'admin.guru.index',
            ],
            [
                'label' => 'Data Ekstrakurikuler',
                'angka' => Ekstrakurikuler::count(),
                'satuan' => 'Cabang',
                'teks' => 'Kelola Ekskul',
                'route' => 'admin.ekstrakurikuler.index',
            ],
            [
                'label' => 'Dokumentasi Terarsip',
                'angka' => Dokumentasi::count(),
                'satuan' => 'Foto',
                'teks' => 'Lihat Arsip',
                'route' => 'admin.dokumentasi.index',
            ],
            [
                'label' => 'Item Galeri',
                'angka' => Album::count() + Dokumentasi::count(),
                'satuan' => 'Item',
                'teks' => 'Lihat Galeri',
                'route' => 'admin.galeri.index',
            ],
        ];
    }

    private function kegiatanTerbaru(): Collection
    {
        $dokumentasi = Dokumentasi::query()
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(fn (Dokumentasi $item) => [
                'kategori' => $item->badge,
                'judul' => $item->judul,
                'tanggal' => $item->tanggal,
                'gambar' => $item->foto_url,
                'route' => route('admin.dokumentasi.edit', $item),
            ]);

        $album = Album::query()
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(fn (Album $item) => [
                'kategori' => $item->kategori,
                'judul' => $item->judul,
                'tanggal' => $item->tanggal,
                'gambar' => $item->cover_url,
                'route' => route('admin.galeri.edit', $item),
            ]);

        return $dokumentasi
            ->concat($album)
            ->sortByDesc('tanggal')
            ->take(3)
            ->values()
            ->map(function (array $item) {
                $item['tanggal'] = $item['tanggal']?->locale('id')->translatedFormat('d F Y');
                return $item;
            });
    }

    private function ekskulTeratas(): Collection
    {
        return Ekstrakurikuler::query()
            ->orderByDesc('total_siswa')
            ->orderBy('nama')
            ->take(5)
            ->get()
            ->map(fn (Ekstrakurikuler $item) => [
                'nama' => $item->nama,
                'jumlah' => $item->total_siswa,
            ]);
    }
}
