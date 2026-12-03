@extends('layouts.public')

@section('judul', 'Peta Situs')

@section('konten')
@php
    // Tautan otomatis hidup begitu route-nya ada; kalau belum, jadi '#'
    $tautan = fn ($nama) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : '#';

    $kelompok = [
        'Halaman Utama' => [
            ['Beranda',            'beranda', 'Halaman depan website sekolah'],
            ['Profil Sekolah',     'profil',  'Sejarah, visi, misi, dan data sekolah'],
            ['Akademik',           'akademik','Kurikulum dan informasi pembelajaran'],
            ['Galeri & Aktivitas', 'galeri',  'Foto dan dokumentasi kegiatan sekolah'],
            ['Kontak',             'kontak',  'Alamat, telepon, email, dan formulir pesan'],
            ['Pencarian',          'cari',    'Cari informasi di seluruh website'],
        ],
        'Informasi Hukum' => [
            ['Kebijakan Privasi',   'kebijakan-privasi', 'Cara kami mengelola data pengunjung'],
            ['Syarat & Ketentuan',  'syarat-ketentuan',  'Aturan penggunaan website'],
            ['Peta Situs',          'peta-situs',        'Daftar seluruh halaman website'],
        ],
        'Akses Pengelola' => [
            ['Masuk Admin', 'login', 'Khusus guru atau staf yang diberi akses'],
        ],
    ];
@endphp

<main class="st lebar">
  <header class="st-kepala">
    <h1 class="st-judul">Peta Situs</h1>
    <p class="st-sub">Daftar seluruh halaman yang tersedia di website SMP Negeri 1 Loceret.</p>
  </header>

  <div class="st-grid">
    @foreach ($kelompok as $judul => $daftar)
      <section class="st-kartu">
        <h2>{{ $judul }}</h2>
        <ul class="st-menu">
          @foreach ($daftar as [$teks, $rute, $ket])
            <li>
              <a href="{{ $tautan($rute) }}">
                {{ $teks }}
                <small>{{ $ket }}</small>
              </a>
            </li>
          @endforeach
        </ul>
      </section>
    @endforeach
  </div>
</main>
@endsection