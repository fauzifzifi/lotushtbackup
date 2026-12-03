<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Services\KoleksiGaleri;

class BerandaController extends Controller
{
    public function index(KoleksiGaleri $koleksiGaleri)
    {
        return view('public.beranda', [
            'kategoriGaleri' => $koleksiGaleri->kategori(),
            'fotoBeranda' => $koleksiGaleri->foto(),
            'prestasiTerbaru' => $koleksiGaleri->prestasi()
                ->where('kategori', 'prestasi')
                ->take(3)
                ->values(),
            'ekstrakurikulerBeranda' => Ekstrakurikuler::query()
                ->orderBy('nama')
                ->limit(4)
                ->pluck('nama'),
            'totalEkstrakurikuler' => Ekstrakurikuler::count(),
        ]);
    }
}