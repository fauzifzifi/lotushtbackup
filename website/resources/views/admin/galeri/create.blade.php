@extends('layouts.admin')

@section('judul', 'Tambah Album')

@section('konten')
<div class="gl-halaman-form">
  <div class="gl-form-kepala">
    <div>
      <h1 class="halaman-judul">Tambah Album Baru</h1>
      <p class="halaman-sub">Lengkapi data album foto atau koleksi video untuk ditampilkan di galeri website.</p>
    </div>
    <a href="{{ route('admin.galeri.index') }}" class="gl-kembali">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Kembali
    </a>
  </div>

  @include('admin.galeri._form')
</div>
@endsection