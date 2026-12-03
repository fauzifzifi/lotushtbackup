@extends('layouts.public')

@section('judul', 'SMP Negeri 1 Loceret - Galeri Foto & Video')

@section('konten')

<style>
  .gal-tile { position: relative; overflow: hidden; }
  .gal-tile .gal-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
  .gal-tile .gal-overlay { position: absolute; inset: 0; z-index: 1;
    background: linear-gradient(to bottom, rgba(10,30,70,0) 35%, rgba(10,30,70,.88) 100%); }
  .gal-tile .gal-badge { position: absolute; top: 14px; left: 14px; z-index: 2; }
  .gal-tile .gal-cap { position: relative; z-index: 2; }
  .video-thumb { position: relative; overflow: hidden; }
  .video-thumb .video-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
</style>

<main class="wrap">

  {{-- ========== FOTO ========== --}}
  <section id="foto" class="profil-bagian rapat">

    <div class="gal-filter tengah">
      <a href="{{ route('galeri') }}#foto" class="gal-tab {{ $aktif === '' ? 'aktif' : '' }}">Semua ({{ $totalFoto }})</a>
      @foreach ($kategori as $slug => $label)
        <a href="{{ route('galeri', ['kategori' => $slug]) }}#foto" class="gal-tab {{ $aktif === $slug ? 'aktif' : '' }}">{{ $label }}</a>
      @endforeach
    </div>

    <div class="gal-halaman">
      @forelse ($foto as $f)
        <figure class="gal-tile">
          @if (!empty($f['gambar']))
            <img class="gal-img" src="{{ $f['gambar'] }}" alt="{{ $f['judul'] }}" loading="lazy">
            <div class="gal-overlay"></div>
          @endif
          <span class="gal-badge {{ $f['warna'] }}">{{ $f['badge'] }}</span>
          <figcaption class="gal-cap">
            <strong>{{ $f['judul'] }}</strong>
            <small>{{ $f['ket'] }}</small>
          </figcaption>
          @if (!empty($f['gambar']))
            <button
              type="button"
              class="gal-tile-trigger"
              aria-label="Lihat detail {{ $f['judul'] }}"
              data-gambar="{{ $f['gambar'] }}"
              data-judul="{{ $f['judul'] }}"
              data-deskripsi="{{ $f['ket'] }}"
              data-tanggal="{{ $f['tanggal'] ? \Illuminate\Support\Carbon::parse($f['tanggal'])->locale('id')->translatedFormat('d F Y') : '—' }}"
              data-kategori="{{ $f['badge'] }}"
            ></button>
          @endif
        </figure>
      @empty
        <p class="kosong">Belum ada foto pada kategori ini.</p>
      @endforelse
    </div>

  </section>

  <dialog class="gal-detail" id="galDetail" aria-labelledby="galDetailJudul">
    <button type="button" class="gal-detail-tutup" id="galDetailTutup" aria-label="Tutup detail">×</button>
    <img class="gal-detail-gambar" id="galDetailGambar" alt="">
    <div class="gal-detail-isi">
      <span class="gal-detail-kategori" id="galDetailKategori"></span>
      <h2 id="galDetailJudul"></h2>
      <dl class="gal-detail-meta">
        <div>
          <dt>Tanggal Upload</dt>
          <dd id="galDetailTanggal"></dd>
        </div>
        <div>
          <dt>Kategori</dt>
          <dd id="galDetailKategoriNama"></dd>
        </div>
      </dl>
      <section class="gal-detail-deskripsi-bagian" aria-labelledby="galDetailDeskripsiJudul">
        <h3 id="galDetailDeskripsiJudul">Deskripsi Lengkap</h3>
        <p class="gal-detail-deskripsi" id="galDetailDeskripsi"></p>
      </section>
    </div>
  </dialog>

  {{-- ========== VIDEO ========== --}}
  <section id="video" class="profil-bagian">

    <div class="bagian-kepala garis">
      <div>
        <h2>Video Terkini SMP Negeri 1 Loceret</h2>
        <p>Tayangan profil, liputan acara, dan video inspiratif sekolah dalam format visual dinamis.</p>
      </div>
      <a href="https://youtube.com/@smpnegeri1loceret515?si=KI4mTLXvOoF61OX4" target="_blank" rel="noopener noreferrer" class="link-kanal">Kunjungi Kanal Resmi YouTube SMPN 1 Loceret
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    @if ($videoUtama)
    <div class="video-grid {{ $videoLain->isEmpty() ? 'video-grid-tunggal' : '' }}">

      <a href="{{ $videoUtama['url'] }}" target="_blank" rel="noopener" class="video-kartu video-utama">
        <div class="video-thumb">
          @if (!empty($videoUtama['gambar']))
            <img class="video-img" src="{{ $videoUtama['gambar'] }}" alt="{{ $videoUtama['judul'] }}" loading="lazy">
          @endif
          @if (!empty($videoUtama['durasi']))
            <span class="video-durasi">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
              {{ $videoUtama['durasi'] }}
            </span>
          @endif
          <span class="video-play">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
          </span>
        </div>
        <div class="video-isi">
          <span class="lencana {{ $videoUtama['warna'] }}">{{ $videoUtama['badge'] }}</span>
          <h3>{{ $videoUtama['judul'] }}</h3>
          <p>{{ $videoUtama['ket'] }}</p>
        </div>
      </a>

      @if ($videoLain->isNotEmpty())
      <div class="video-sisi">
        @include('public.partials.kartu-video', ['video' => $videoLain->first(), 'kelas' => 'video-pilihan'])
      </div>
      @endif

    </div>

    @if ($videoLain->count() > 1)
      <div class="video-bawah">
        @foreach ($videoLain->slice(1) as $v)
          @include('public.partials.kartu-video', ['video' => $v, 'kelas' => 'video-mini'])
        @endforeach
      </div>
    @endif
    @else
      <p class="kosong">Belum ada video.</p>
    @endif

  </section>

</main>

@push('scripts')
<script>
  (function () {
    const dialog = document.getElementById('galDetail');
    if (!dialog) return;

    const gambar = document.getElementById('galDetailGambar');
    const judul = document.getElementById('galDetailJudul');
    const tanggal = document.getElementById('galDetailTanggal');
    const kategori = document.getElementById('galDetailKategori');
    const kategoriNama = document.getElementById('galDetailKategoriNama');
    const deskripsi = document.getElementById('galDetailDeskripsi');

    document.querySelectorAll('.gal-tile-trigger').forEach(function (tombol) {
      tombol.addEventListener('click', function () {
        gambar.src = tombol.dataset.gambar || '';
        gambar.alt = tombol.dataset.judul || '';
        judul.textContent = tombol.dataset.judul || '';
        tanggal.textContent = tombol.dataset.tanggal || '—';
        kategori.textContent = tombol.dataset.kategori || '';
        kategoriNama.textContent = tombol.dataset.kategori || '—';
        deskripsi.textContent = tombol.dataset.deskripsi || 'Belum ada deskripsi.';
        dialog.showModal();
      });
    });

    document.getElementById('galDetailTutup').addEventListener('click', function () {
      dialog.close();
    });
    dialog.addEventListener('click', function (event) {
      if (event.target === dialog) dialog.close();
    });
  })();
</script>
@endpush

@endsection