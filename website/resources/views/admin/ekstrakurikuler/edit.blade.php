@extends('layouts.admin')

@section('judul', 'Edit Ekstrakurikuler')

@section('konten')
<a href="{{ route('admin.ekstrakurikuler.index') }}" class="ef-back"><i>←</i> Kembali ke Data Ekstrakurikuler</a>
<h1 class="ef-title">Edit Ekstrakurikuler</h1>
<p class="ef-sub">Perbarui nama ekstrakurikuler dan jumlah siswa aktif SMP Negeri 1 Loceret.</p>

@include('admin.ekstrakurikuler._form', [
    'action' => route('admin.ekstrakurikuler.update', $item),
    'method' => 'PUT',
    'item'   => $item,
])
@endsection