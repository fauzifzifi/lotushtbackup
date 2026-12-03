<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Ekstrakurikuler;
use App\Services\KoleksiGaleri;

class AkademikController extends Controller
{
    public function index(Request $request, KoleksiGaleri $koleksiGaleri)
    {
        // ---------- Data guru (dari database) ----------
        $q = trim((string) $request->query('q', ''));
        $mapel = (string) $request->query('mapel', '');

        $guru = Guru::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('mapel', 'like', "%{$q}%");
                });
            })
            ->when($mapel !== '', fn($query) => $query->where('mapel', $mapel))
            ->orderBy('id')
            ->paginate(6)
            ->appends($request->query())
            ->fragment('guru');

        // Filter hanya menampilkan mapel yang benar-benar ada gurunya
        $daftarMapel = Guru::query()->distinct()->orderBy('mapel')->pluck('mapel');

        // ---------- Direktori prestasi dari galeri ----------
        $daftarBidang = ['prestasi' => 'Prestasi'];
        $semuaPrestasi = $koleksiGaleri->prestasi()
            ->where('kategori', 'prestasi')
            ->values();
        $bidangAktif = 'prestasi';
        $prestasi = $semuaPrestasi;

        [$ekskul, $totalPartisipan] = $this->rekapDataEkstrakurikuler();
        $ringkasan = ['guru' => Guru::count(), 'juara' => $semuaPrestasi->count()];

        return view('public.akademik', compact(
            'ringkasan',
            'guru',
            'daftarMapel',
            'q',
            'mapel',
            'ekskul',
            'totalPartisipan',
            'daftarBidang',
            'prestasi',
            'bidangAktif'
        ));
    }

    public function dataEkstrakurikuler()
    {
        [$ekskul, $totalPartisipan] = $this->rekapDataEkstrakurikuler();

        return response()->json([
            'ekskul' => $ekskul,
            'totalPartisipan' => $totalPartisipan,
            'totalEkskul' => count($ekskul),
        ]);
    }

    public function dataPrestasi(KoleksiGaleri $koleksiGaleri)
    {
        return response()->json([
            'prestasi' => $koleksiGaleri->prestasi()
                ->where('kategori', 'prestasi')
                ->map(fn (array $item) => [
                    'kategori' => $item['kategori'],
                    'badge' => $item['badge'],
                    'warna' => $item['warna'],
                    'tanggal' => $item['tanggal'],
                    'judul' => $item['judul'],
                    'gambar' => $item['gambar'],
                ])->values(),
        ]);
    }

    private function rekapDataEkstrakurikuler(): array
    {
        $items = Ekstrakurikuler::query()
            ->orderByDesc('total_siswa')
            ->orderBy('nama')
            ->get(['nama', 'total_siswa']);

        $totalPartisipan = (int) $items->sum('total_siswa');
        $ekskul = $items->map(fn (Ekstrakurikuler $item) => [
            'nama' => $item->nama,
            'jumlah' => (int) $item->total_siswa,
        ])->all();

        return [$ekskul, $totalPartisipan];
    }
}