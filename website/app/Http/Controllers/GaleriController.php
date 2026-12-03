<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Services\KoleksiGaleri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index(Request $request, KoleksiGaleri $koleksiGaleri)
    {
        $kategori = $koleksiGaleri->kategori();
        $semuaFoto = $koleksiGaleri->foto();

        $totalFoto = $semuaFoto->count();

        $aktif = (string) $request->query('kategori', '');
        $foto = array_key_exists($aktif, $kategori)
            ? $semuaFoto->where('kategori', $aktif)->values()
            : $semuaFoto;

        // ---------- Video ----------
        $semuaVideo = Album::where('tipe', 'video')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($v) => [
                'id'     => $v->id,
                'badge'  => $v->kategori,
                'warna'  => match (Str::slug($v->kategori)) {
                    'upacara' => 'navy',
                    'ekstrakurikuler' => 'hijau',
                    default => 'pucat',
                },
                'durasi' => null,
                'url'    => $v->url_video ?: '#',
                'judul'  => $v->judul,
                'ket'    => $v->deskripsi,
                'gambar' => $v->cover_url,
            ]);

        $videoUtama = $semuaVideo->first();
        $videoLain  = $semuaVideo->slice(1)->values();

        return view('public.galeri', compact(
            'kategori', 'aktif', 'foto', 'totalFoto', 'videoUtama', 'videoLain'
        ));
    }
}