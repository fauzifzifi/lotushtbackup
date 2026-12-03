@extends('layouts.admin')

@section('judul', 'Galeri & Album')

@section('konten')
@php
    $tautan = fn ($nama, $param = []) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';
    $adaFilter = $q !== '' || $kategori !== '' || $tipe !== '';
    $tabTipe = ['' => 'Semua Album', 'foto' => 'Album Foto', 'video' => 'Koleksi Video'];
@endphp

{{-- Kepala halaman --}}
<div class="gl-kepala">
  <div>
    <h1>Manajemen Galeri &amp; Album Foto</h1>
    <p>Kelola koleksi album foto, video kegiatan sekolah, serta kurasi dokumentasi visual yang tampil di website publik SMP Negeri 1 Loceret.</p>
  </div>
  <a href="{{ $tautan('admin.galeri.create') }}" class="gl-tambah">
    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
    Tambah Album Baru
  </a>
</div>

{{-- Tab, tampilan, pencarian & filter --}}
<form method="GET" action="{{ route('admin.galeri.index') }}" class="gl-toolbar" id="formCariAlbum">
  <input type="hidden" name="tipe" value="{{ $tipe }}" id="inputTipe">

  <div class="gl-baris">
    <nav class="gl-tab" aria-label="Jenis album">
      @foreach ($tabTipe as $nilai => $label)
        <a href="{{ $tautan('admin.galeri.index', array_filter(['q' => $q, 'kategori' => $kategori, 'tipe' => $nilai], fn ($v) => $v !== '')) }}"
           data-tipe="{{ $nilai }}" class="{{ $tipe === $nilai ? 'is-aktif' : '' }}"
           @if ($tipe === $nilai) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>

    <div class="gl-tampil" role="group" aria-label="Pilihan tampilan">
      <button type="button" data-tampil="grid" class="is-aktif" aria-label="Tampilan kotak" title="Tampilan kotak">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
      </button>
      <button type="button" data-tampil="daftar" aria-label="Tampilan daftar" title="Tampilan daftar">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/></svg>
      </button>
    </div>
  </div>

  <div class="gl-baris">
    <label class="gl-cari">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama album atau kata kunci kegiatan..." aria-label="Cari album">
    </label>

    <div class="gl-pilih">
      <select name="kategori" aria-label="Filter kategori">
        <option value="">Semua Kategori</option>
        @foreach ($daftarKategori as $k)
          <option value="{{ $k }}" @selected($k === $kategori)>{{ $k }}</option>
        @endforeach
      </select>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </div>
  </div>
</form>

{{-- Daftar album --}}
<section class="gl-hasil" id="hasilAlbum">
  @if ($albums->count())
    <div class="gl-grid" id="gridAlbum">
      @foreach ($albums as $a)
        <article class="gl-kartu">
          <div class="gl-cover">
            @if ($a->cover_url)
              <img src="{{ $a->cover_url }}" alt="Sampul {{ $a->judul }}" loading="lazy">
            @else
              <span class="gl-cover-kosong" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
              </span>
            @endif
            <span class="gl-badge">{{ $a->badge }}</span>
            @if ($a->tipe === 'video')
              <span class="gl-play" aria-label="Koleksi video"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
            @endif
          </div>

          <div class="gl-isi">
            <p class="gl-tgl">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
              {{ $a->tanggal?->locale('id')->translatedFormat('d M Y') }}
            </p>
            <h3 class="gl-nama">{{ $a->judul }}</h3>
            <p class="gl-desk">{{ $a->deskripsi }}</p>

            <div class="gl-aksi">
              <a href="{{ $a->sumber === 'dokumentasi' ? route('admin.dokumentasi.edit', $a->id) : route('admin.galeri.edit', $a->id) }}" class="gl-ikon" aria-label="Edit {{ $a->judul }}" title="Edit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h12"/><path d="M3 12h7"/><path d="M3 18h5"/><path d="M19.5 11.5a1.8 1.8 0 0 1 2.5 2.5L15 21l-3.5 1 1-3.5z"/></svg>
              </a>
              <button type="button" class="gl-ikon gl-hapus" data-url="{{ $a->sumber === 'dokumentasi' ? route('admin.dokumentasi.destroy', $a->id) : route('admin.galeri.destroy', $a->id) }}" data-nama="{{ $a->judul }}" aria-label="Hapus {{ $a->judul }}" title="Hapus">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
              </button>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @else
    <p class="gl-kosong">
      {{ $adaFilter ? 'Tidak ada foto dokumentasi atau album yang cocok dengan pencarian atau filter Anda.' : 'Belum ada foto dokumentasi atau album. Klik "Tambah Album Baru" untuk menambahkan.' }}
    </p>
  @endif

  <div class="gl-foot">
    <p>
      @if ($albums->total() > 0)
        Menampilkan <strong>{{ $albums->firstItem() }} - {{ $albums->lastItem() }}</strong> dari <strong>{{ $albums->total() }}</strong> item galeri
      @else
        Tidak ada data untuk ditampilkan
      @endif
    </p>
    {{ $albums->links('partials.admin.pagination') }}
  </div>
</section>

{{-- Popup konfirmasi hapus --}}
<div class="modal" id="modalHapus">
  <div class="modal-latar" data-tutup></div>
  <div class="modal-kotak" role="dialog" aria-modal="true" aria-labelledby="modalJudul">
    <span class="modal-ikon">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
    </span>
    <h2 id="modalJudul">Hapus Album?</h2>
    <p>Album <strong id="modalNama"></strong> beserta foto sampulnya akan dihapus permanen dan tidak bisa dikembalikan.</p>
    <form method="POST" id="formHapus">
      @csrf
      @method('DELETE')
      <div class="modal-aksi">
        <button type="button" class="btn-batal" id="modalBatal" data-tutup>Batal</button>
        <button type="submit" class="btn-hapus">Ya, Hapus</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const body = document.body;

    // ============ POPUP HAPUS (delegasi klik: tetap jalan setelah daftar diganti) ============
    const modalHapus = document.getElementById('modalHapus');
    const formHapus  = document.getElementById('formHapus');
    const namaHapus  = document.getElementById('modalNama');

    function tutupSemua() {
      document.querySelectorAll('.modal.is-open').forEach(m => m.classList.remove('is-open'));
      body.classList.remove('modal-terbuka');
    }

    document.addEventListener('click', (e) => {
      const hapus = e.target.closest('.gl-hapus');
      if (hapus) {
        formHapus.action = hapus.dataset.url;
        namaHapus.textContent = hapus.dataset.nama;
        modalHapus.classList.add('is-open');
        body.classList.add('modal-terbuka');
        document.getElementById('modalBatal').focus();
        return;
      }
      if (e.target.closest('[data-tutup]')) tutupSemua();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') tutupSemua();
    });

    // ============ TAMPILAN KOTAK / DAFTAR (diingat di browser ini) ============
    const tombolTampil = document.querySelectorAll('[data-tampil]');
    let tampil = 'grid';
    try { tampil = localStorage.getItem('galeriTampil') === 'daftar' ? 'daftar' : 'grid'; } catch (e) {}

    function terapkanTampil() {
      const grid = document.getElementById('gridAlbum');
      if (grid) grid.classList.toggle('is-daftar', tampil === 'daftar');
      tombolTampil.forEach(b => b.classList.toggle('is-aktif', b.dataset.tampil === tampil));
    }
    tombolTampil.forEach(b => b.addEventListener('click', () => {
      tampil = b.dataset.tampil;
      try { localStorage.setItem('galeriTampil', tampil); } catch (e) {}
      terapkanTampil();
    }));
    terapkanTampil();

    // ============ PENCARIAN, TAB & FILTER LANGSUNG ============
    const form  = document.getElementById('formCariAlbum');
    const hasil = document.getElementById('hasilAlbum');
    const input = form.querySelector('input[name="q"]');
    const pilih = form.querySelector('select[name="kategori"]');
    const tipe  = document.getElementById('inputTipe');
    const tab   = form.querySelectorAll('.gl-tab a');
    let timer, kontrolTerakhir;

    function urlPencarian() {
      const p = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...p]) if (v === '') p.delete(k);
      const qs = p.toString();
      return form.action + (qs ? '?' + qs : '');
    }

    async function muat(url) {
      if (kontrolTerakhir) kontrolTerakhir.abort();
      const saya = new AbortController();
      kontrolTerakhir = saya;
      hasil.classList.add('memuat');

      try {
        const res = await fetch(url, { signal: saya.signal });
        if (!res.ok) throw new Error('Status ' + res.status);

        const html = await res.text();
        const baru = new DOMParser().parseFromString(html, 'text/html').getElementById('hasilAlbum');
        if (!baru) throw new Error('Bagian hasil tidak ditemukan');

        hasil.innerHTML = baru.innerHTML;
        terapkanTampil();
        history.replaceState(null, '', url);
      } catch (e) {
        if (e.name === 'AbortError') return;
        window.location.href = url;   // cadangan: muat halaman seperti biasa
      } finally {
        if (kontrolTerakhir === saya) hasil.classList.remove('memuat');
      }
    }

    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => muat(urlPencarian()), 300);
    });

    pilih.addEventListener('change', () => muat(urlPencarian()));

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      clearTimeout(timer);
      muat(urlPencarian());
    });

    tab.forEach(a => a.addEventListener('click', (e) => {
      e.preventDefault();
      tipe.value = a.dataset.tipe;
      tab.forEach(t => {
        t.classList.toggle('is-aktif', t === a);
        if (t === a) t.setAttribute('aria-current', 'page'); else t.removeAttribute('aria-current');
      });
      clearTimeout(timer);
      muat(urlPencarian());
    }));

    hasil.addEventListener('click', (e) => {
      const a = e.target.closest('.pager a');
      if (!a) return;
      e.preventDefault();
      muat(a.href);
    });
  })();
</script>
@endpush