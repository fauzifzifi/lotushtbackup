@extends('layouts.admin')

@section('judul', 'Tambah Album')

@section('konten')
<div class="form-halaman">
  <div class="form-kepala">
    <div>
      <h1 class="halaman-judul">Tambah Album Baru</h1>
      <p class="halaman-sub">Lengkapi data album foto atau koleksi video untuk ditampilkan di galeri website.</p>
    </div>
    <a href="{{ route('admin.galeri.index') }}" class="btn-kembali">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
      Kembali
    </a>
  </div>

  @include('admin.galeri._form')
</div>
@endsection