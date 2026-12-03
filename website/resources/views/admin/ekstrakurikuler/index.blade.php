@extends('layouts.admin')

@section('judul', 'Data Ekstrakurikuler')

@section('konten')
<style>
    .ek-unduh { position: relative; }
    .ek-unduh > summary { list-style: none; cursor: pointer; }
    .ek-unduh > summary::-webkit-details-marker { display: none; }
    .ek-unduh-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 30;
        min-width: 210px;
        padding: 6px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 14px 30px -10px rgba(15, 42, 102, .3);
    }
    .ek-unduh-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 8px;
        color: #14213d;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .ek-unduh-menu a:hover { background: #eef2fb; }
    .ek-unduh-menu svg { width: 18px; height: 18px; flex-shrink: 0; }
</style>

@if (session('success'))
    <div class="ek-flash">{{ session('success') }}</div>
@endif

<div class="ek-card ek-head">
    <div>
        <h1>Data Ekstrakurikuler</h1>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
        <details class="ek-unduh">
            <summary class="ek-btn ek-btn-soft">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
                Unduh Data (Excel/PDF)
            </summary>
            <div class="ek-unduh-menu">
                <a href="{{ route('admin.ekstrakurikuler.unduh', ['format' => 'excel'] + request()->only('q')) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>
                    Excel (.xlsx)
                </a>
                <a href="{{ route('admin.ekstrakurikuler.unduh', ['format' => 'pdf'] + request()->only('q')) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                    PDF (.pdf)
                </a>
            </div>
        </details>
        <a href="{{ route('admin.ekstrakurikuler.create') }}" class="ek-btn ek-btn-primary">
            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
            Tambah Ekstrakurikuler
        </a>
    </div>
</div>

<form method="GET" action="{{ route('admin.ekstrakurikuler.index') }}" class="ek-card ek-search">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari ekstrakurikuler..." aria-label="Cari ekstrakurikuler">
    <a href="{{ route('admin.ekstrakurikuler.index') }}" class="ek-reset" title="Atur ulang pencarian" aria-label="Atur ulang pencarian">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 11-3-6.7M21 4v5h-5"/></svg>
    </a>
</form>

<div class="ek-card" style="padding:12px 12px 4px">
    <div style="overflow-x:auto">
    <table class="ek-table">
        <thead>
            <tr>
                <th class="col-no" style="width:70px">No</th>
                <th>Nama Ekstrakurikuler</th>
                <th>Jumlah Siswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($items as $item)
            <tr>
                <td class="col-no">{{ $items->firstItem() + $loop->index }}</td>
                <td class="nama">{{ $item->nama }}</td>
                <td class="jml">{{ number_format($item->total_siswa, 0, ',', '.') }} Siswa</td>
                <td>
                    <div class="ek-aksi">
                        <a href="{{ route('admin.ekstrakurikuler.edit', $item) }}" title="Edit" aria-label="Edit {{ $item->nama }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.ekstrakurikuler.destroy', $item) }}"
                              onsubmit="return confirm('Hapus ekstrakurikuler {{ addslashes($item->nama) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" title="Hapus" aria-label="Hapus {{ $item->nama }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4"><div class="ek-empty">
                {{ $q ? 'Tidak ada ekstrakurikuler yang cocok dengan "'.$q.'".' : 'Belum ada ekstrakurikuler. Klik "Tambah Ekstrakurikuler" untuk memulai.' }}
            </div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    <div class="ek-foot">
        <div>
            @if ($items->total())
                Menampilkan <b>{{ $items->firstItem() }} - {{ $items->lastItem() }}</b> dari
                <b>{{ $items->total() }}</b> Ekstrakurikuler (Total {{ number_format($totalPartisipan, 0, ',', '.') }} Partisipan)
            @endif
        </div>
        @if ($items->hasPages())
        <nav class="ek-pager" aria-label="Halaman">
            @if ($items->onFirstPage()) <span class="off">‹ Sebelumnya</span>
            @else <a href="{{ $items->previousPageUrl() }}">‹ Sebelumnya</a> @endif

            @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)
                @if ($page == $items->currentPage()) <span class="on">{{ $page }}</span>
                @else <a href="{{ $url }}">{{ $page }}</a> @endif
            @endforeach

            @if ($items->hasMorePages()) <a href="{{ $items->nextPageUrl() }}">Berikutnya ›</a>
            @else <span class="off">Berikutnya ›</span> @endif
        </nav>
        @endif
    </div>
</div>
@endsection