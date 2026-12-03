@extends('layouts.admin')

@section('judul', 'Dokumentasi Kegiatan')

@section('konten')
@php
    $adaFilter = $q !== '' || $kategori !== '' || $tahun !== '';
@endphp

<section class="dok-kepala dok-index-kepala">
  <div class="dok-kepala-teks">
    <h1 class="halaman-judul">Dokumentasi Kegiatan Sekolah</h1>
    <p class="halaman-sub">Kelola foto dokumentasi kegiatan SMP Negeri 1 Loceret untuk arsip resmi, laporan kinerja, dan galeri website sekolah.</p>
  </div>
  <div class="dok-index-aksi">
    <a href="{{ route('galeri') }}" class="btn btn-garis" target="_blank" rel="noopener">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
      Lihat Galeri Publik
    </a>
    <a href="{{ route('admin.dokumentasi.create') }}" class="btn btn-primer">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
      Tambah Dokumentasi
    </a>
  </div>
</section>

<form method="GET" action="{{ route('admin.dokumentasi.index') }}" class="dok-toolbar" id="formCariDokumentasi">
  <label class="dok-cari">
    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul kegiatan atau kata kunci..." aria-label="Cari dokumentasi">
  </label>

  <div class="dok-filter">
    <label class="sr-only" for="filterKategoriDokumentasi">Filter kategori</label>
    <select name="kategori" id="filterKategoriDokumentasi">
      <option value="">Semua Kategori</option>
      @foreach ($daftarKategori as $slug => $data)
        <option value="{{ $slug }}" @selected($kategori === $slug)>{{ $data['label'] }}</option>
      @endforeach
    </select>

    <label class="sr-only" for="filterTahunDokumentasi">Filter waktu</label>
    <select name="tahun" id="filterTahunDokumentasi">
      <option value="">Semua Waktu</option>
      @foreach ($tahunTersedia as $tahunPilihan)
        <option value="{{ $tahunPilihan }}" @selected($tahun === $tahunPilihan)>{{ $tahunPilihan }}</option>
      @endforeach
    </select>

    <a href="{{ route('admin.dokumentasi.index') }}" class="dok-reset" aria-label="Atur ulang filter" title="Atur ulang filter">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
    </a>
  </div>
</form>

<section class="dok-hasil" id="hasilDokumentasi">
  @if ($dokumentasi->count())
    <div class="dok-grid">
      @foreach ($dokumentasi as $item)
        <article class="dok-kartu">
          <div class="dok-foto">
            <img src="{{ $item->foto_url }}" alt="Dokumentasi {{ $item->judul }}" loading="lazy">
            <span class="dok-badge dok-badge--{{ $item->warna }}">{{ $item->badge }}</span>
          </div>
          <div class="dok-isi">
            <p class="dok-tanggal">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
              {{ $item->tanggal?->locale('id')->translatedFormat('d F Y') }}
            </p>
            <h2 class="dok-judul" title="{{ $item->judul }}">{{ $item->judul }}</h2>
            <p class="dok-deskripsi">{{ $item->deskripsi ?: 'Tidak ada deskripsi kegiatan.' }}</p>
            <div class="dok-aksi">
              <a href="{{ route('admin.dokumentasi.edit', $item) }}" class="dok-ikon" aria-label="Edit {{ $item->judul }}" title="Edit dokumentasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
              </a>
              <button type="button" class="dok-ikon dok-ikon--hapus" data-url="{{ route('admin.dokumentasi.destroy', $item) }}" data-nama="{{ $item->judul }}" aria-label="Hapus {{ $item->judul }}" title="Hapus dokumentasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
              </button>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @else
    <p class="dok-kosong">
      {{ $adaFilter ? 'Tidak ada dokumentasi yang cocok dengan pencarian atau filter Anda.' : 'Belum ada dokumentasi. Klik "Tambah Dokumentasi" untuk menambahkan.' }}
    </p>
  @endif

  <div class="dok-foot">
    <p>
      @if ($dokumentasi->total() > 0)
        Menampilkan <strong>{{ $dokumentasi->firstItem() }}–{{ $dokumentasi->lastItem() }}</strong> dari <strong>{{ $dokumentasi->total() }}</strong> kegiatan tersimpan
      @else
        Tidak ada data untuk ditampilkan
      @endif
    </p>
    {{ $dokumentasi->links('partials.admin.pagination') }}
  </div>
</section>

<div class="modal" id="modalHapusDokumentasi">
  <div class="modal-latar" data-tutup-dok></div>
  <div class="modal-kotak" role="dialog" aria-modal="true" aria-labelledby="judulHapusDokumentasi">
    <span class="modal-ikon">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
    </span>
    <h2 id="judulHapusDokumentasi">Hapus Dokumentasi?</h2>
    <p>Dokumentasi <strong id="namaHapusDokumentasi"></strong> beserta foto akan dihapus permanen.</p>
    <form method="POST" id="formHapusDokumentasi">
      @csrf
      @method('DELETE')
      <div class="modal-aksi">
        <button type="button" class="btn-batal" data-tutup-dok>Batal</button>
        <button type="submit" class="btn-hapus">Ya, Hapus</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const form = document.getElementById('formCariDokumentasi');
    const modal = document.getElementById('modalHapusDokumentasi');
    const formHapus = document.getElementById('formHapusDokumentasi');
    const namaHapus = document.getElementById('namaHapusDokumentasi');
    let timer;

    form.querySelector('input[name="q"]').addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { form.requestSubmit(); }, 350);
    });

    form.querySelectorAll('select').forEach(function (select) {
      select.addEventListener('change', function () { form.requestSubmit(); });
    });

    document.addEventListener('click', function (event) {
      const tombolHapus = event.target.closest('.dok-ikon--hapus');
      if (tombolHapus) {
        formHapus.action = tombolHapus.dataset.url;
        namaHapus.textContent = tombolHapus.dataset.nama;
        modal.classList.add('is-open');
        document.body.classList.add('modal-terbuka');
        return;
      }
      if (event.target.closest('[data-tutup-dok]')) {
        modal.classList.remove('is-open');
        document.body.classList.remove('modal-terbuka');
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        modal.classList.remove('is-open');
        document.body.classList.remove('modal-terbuka');
      }
    });
  })();
</script>
@endpush
