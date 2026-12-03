@extends('layouts.admin')

@section('judul', 'Tambah Ekstrakurikuler')

@section('konten')
<a href="{{ route('admin.ekstrakurikuler.index') }}" class="ef-back"><i>←</i> Kembali ke Data Ekstrakurikuler</a>
<h1 class="ef-title">Tambah Ekstrakurikuler</h1>
<p class="ef-sub">Isi nama ekstrakurikuler dan jumlah siswa aktif SMP Negeri 1 Loceret.</p>

@include('admin.ekstrakurikuler._form', ['action' => route('admin.ekstrakurikuler.store'), 'method' => 'POST'])
@endsection