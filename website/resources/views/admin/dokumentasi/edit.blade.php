@extends('layouts.admin')

@section('judul', 'Edit Dokumentasi')

@section('konten')
<div class="dok-kepala">
  <span class="judul-ikon">
    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
  </span>
  <div class="dok-kepala-teks">
    <h1 class="halaman-judul">Edit Dokumentasi</h1>
    <p class="halaman-sub">Perbarui foto dan rincian kegiatan sekolah.</p>
  </div>
  <a href="{{ route('admin.dokumentasi.index') }}" class="btn-kembali">
    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
    Kembali ke Daftar
  </a>
</div>

@include('admin.dokumentasi._form', [
    'dokumentasi' => $dokumentasi,
    'action'      => route('admin.dokumentasi.update', $dokumentasi),
    'method'      => 'PUT',
    'teksSimpan'  => 'Simpan Perubahan',
    'kategori'    => $kategori,
])
@endsection
