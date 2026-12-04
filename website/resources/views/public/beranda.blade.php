@extends('layouts.public')

@section('judul', 'SMP Negeri 1 Loceret - Beranda')

@section('konten')

<section class="hero-foto"> 
    <div class="wrap"> 
      <div class="hero-teks">
        
          <div class="hero-salam">Selamat Datang di Website</div>
          <h1>SMP NEGERI 1 LOCERET</h1>
          <p class="hero-lede">Mewujudkan Generasi Berkarakter, Berprestasi, dan Berwawasan Masa Depan melalui ekosistem pendidikan berkarakter Pancasila yang adaptif dan inklusif.</p>

          <div class="hero-ctas">
            <a href="{{ route('profil') }}" class="btn btn-biru">Jelajahi Profil
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a href="{{ route('akademik') }}#prestasi" class="btn btn-garis">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
              Lihat Prestasi
            </a>
          </div>

          <div class="hero-chips">
            <span class="hero-chip">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
              Terakreditasi A (Unggul)
            </span>
            <span class="hero-chip">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/></svg>
              NPSN: 20538363
            </span>
          </div>

        </div>
    </div>
  </section>

<main class="wrap">
  <section>
    <div class="feat-grid">

      <div>
        <h2 class="gen-judul">Membangun Generasi Unggul untuk Masa Depan Gemilang</h2>
        <p class="gen-isi">Kami berkomitmen memberikan pendidikan terbaik secara komprehensif melalui pembelajaran berbasis teknologi, penanaman adab luhur, dan sarana pengembangan minat bakat peserta didik.</p>

        <ul class="gen-cek">
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
            Penerapan Kurikulum Merdeka yang Adaptif
          </li>
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
            Ekosistem Sekolah Ramah Anak &amp; Anti-Perundungan
          </li>
          <li>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
            Program Digitalisasi Kelas &amp; Literasi Perpustakaan
          </li>
        </ul>

        <a href="{{ route('profil') }}" class="gen-link">Pelajari Profil &amp; Sejarah Selengkapnya
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>

      <div class="gen-kartu-grid">

        <div class="gen-kartu">
          <span class="gen-nomor">01</span>
          <div class="gen-ikon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          </div>
          <h3>Pendidikan Berkualitas</h3>
          <p>Integrasi materi kurikulum nasional yang diperkuat proyek Profil Pelajar Pancasila, pemikiran kritis, dan akhlak mulia.</p>
          <a href="{{ route('akademik') }}" class="gen-go">Kurikulum Terpadu
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          </a>
        </div>

        <div class="gen-kartu">
          <span class="gen-nomor">02</span>
          <div class="gen-ikon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/></svg>
          </div>
          <h3>Guru Profesional</h3>
          <p>Tenaga pendidik berdedikasi tinggi, mayoritas tersertifikasi pendidik profesional, inovatif dalam media digital dan peduli siswa.</p>
          <a href="{{ route('akademik') }}#guru" class="gen-go biru">Dewan Guru Unggul
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          </a>
        </div>

        <div class="gen-kartu">
          <span class="gen-nomor">03</span>
          <div class="gen-ikon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/></svg>
          </div>
          <h3>Lingkungan Nyaman</h3>
          <p>Ruang kelas representatif ber-LCD, laboratorium IPA &amp; Komputer mutakhir, perpustakaan digital, sarana olahraga, dan taman asri.</p>
          <a href="{{ route('profil') }}" class="gen-go biru">Fasilitas Lengkap
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          </a>
        </div>

        <div class="gen-kartu">
          <span class="gen-nomor">04</span>
          <div class="gen-ikon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
          </div>
          <h3>Bakat &amp; Ekstrakurikuler</h3>
          <p>
            @if ($ekstrakurikulerBeranda->isNotEmpty())
              Wadah pembinaan bakat melalui {{ $ekstrakurikulerBeranda->join(', ', ' dan ') }}.
            @else
              Data ekstrakurikuler sekolah akan ditampilkan di sini.
            @endif
          </p>
          <a href="{{ route('akademik') }}#statistik" class="gen-go biru">Lihat Daftar Ekskul ({{ $totalEkstrakurikuler }})
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
          </a>
        </div>

      </div>
    </div>

  </section>

  <section class="wahana pita">
    <div class="wahana-grid">

      <div class="ph wahana-foto">
         <img src="{{ asset('images/beranda/gapuro.jpeg') }}" alt="SMP Negeri 1 Loceret">
      </div>

      <div class="wahana-isi">
        <h2>SMP Negeri 1 Loceret: Wahana Cendekia Berpijak pada Karakter</h2>
        <p>SMP Negeri 1 Loceret merupakan satuan pendidikan formal tingkat menengah pertama terkemuka di wilayah selatan Kabupaten Nganjuk. Kami berkomitmen menyelenggarakan pembelajaran berpusat pada murid, mengembangkan rasa ingin tahu ilmiah, memperkuat kearifan lokal Jawa Timur, dan menempa kepribadian mandiri yang tangguh menghadapi era globalisasi.</p>
        <a href="{{ route('profil') }}" class="btn btn-navy">Selengkapnya Tentang Sekolah</a>
      </div>

    </div>

  </section>

  <section>
    <div class="pres-head">
      <div>
        <h2>Prestasi Terbaru Generasi Emas Loceret</h2>
        <p>Apresiasi nyata atas kerja keras, bimbingan para guru pembina, dan semangat pantang menyerah anak-anak didik kami.</p>
      </div>
      <a href="{{ route('akademik') }}#prestasi" class="pres-semua">Lihat Semua Rekam Prestasi
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <div class="pres-grid">
      @forelse ($prestasiTerbaru as $prestasi)
        <article class="pres-kartu">
          <div class="pres-foto">
            @if ($prestasi['gambar'])
              <img src="{{ $prestasi['gambar'] }}" alt="{{ $prestasi['judul'] }}" loading="lazy">
            @endif
            <span class="pres-badge">{{ $prestasi['badge'] }}</span>
          </div>
          <div class="pres-isi">
            <span class="pres-tingkat">{{ $prestasi['tanggal'] }}</span>
            <h3>{{ $prestasi['judul'] }}</h3>
            @if ($prestasi['ket'])
              <p>{{ \Illuminate\Support\Str::limit($prestasi['ket'], 140) }}</p>
            @endif
          </div>
          @if ($prestasi['gambar'])
            <button
              type="button"
              class="pres-kartu-trigger"
              aria-label="Lihat detail {{ $prestasi['judul'] }}"
              data-gambar="{{ $prestasi['gambar'] }}"
              data-judul="{{ $prestasi['judul'] }}"
              data-deskripsi="{{ $prestasi['ket'] }}"
              data-tanggal="{{ $prestasi['tanggal'] ?: '—' }}"
              data-kategori="{{ $prestasi['badge'] }}"
            ></button>
          @endif
        </article>
      @empty
        <p class="kosong">Belum ada prestasi terbaru.</p>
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

  <section>
    <div class="gal-head">
      <div>
        <h2>Galeri Dinamika Sekolah</h2>
        <p>Dokumentasi ragam aktivitas belajar mengajar, kedisiplinan upacara, kepramukaan, dan kecerian civitas akademika.</p>
      </div>
      <div class="gal-filter">
        <a href="{{ route('galeri') }}#foto" class="gal-tab aktif">Semua</a>
        @foreach ($kategoriGaleri as $slug => $label)
          <a href="{{ route('galeri', ['kategori' => $slug]) }}#foto" class="gal-tab">{{ $label }}</a>
        @endforeach
      </div>
    </div>

    @if ($fotoBeranda->isNotEmpty())
      <div class="gal-utama {{ $fotoBeranda->count() === 1 ? 'gal-utama-tunggal' : '' }}">
        @foreach ($fotoBeranda->take(1) as $foto)
          <figure class="gal-tile besar">
            @if ($foto['gambar'])
              <img class="gal-img" src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
            @endif
            <span class="gal-badge {{ $foto['warna'] }}">{{ $foto['badge'] }}</span>
            <figcaption class="gal-cap">
              <strong>{{ $foto['judul'] }}</strong>
              @if ($foto['ket'])
                <small>{{ $foto['ket'] }}</small>
              @endif
            </figcaption>
            @if ($foto['gambar'])
              <button type="button" class="beranda-gal-trigger" aria-label="Lihat detail {{ $foto['judul'] }}"
                data-gambar="{{ $foto['gambar'] }}" data-judul="{{ $foto['judul'] }}"
                data-deskripsi="{{ $foto['ket'] }}"
                data-tanggal="{{ $foto['tanggal'] ? \Illuminate\Support\Carbon::parse($foto['tanggal'])->locale('id')->translatedFormat('d F Y') : '—' }}"
                data-kategori="{{ $foto['badge'] }}"></button>
            @endif
          </figure>
        @endforeach

        @if ($fotoBeranda->count() > 1)
          <div class="gal-samping">
            @foreach ($fotoBeranda->slice(1, 2) as $foto)
              <figure class="gal-tile">
                @if ($foto['gambar'])
                  <img class="gal-img" src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
                @endif
                <span class="gal-badge {{ $foto['warna'] }}">{{ $foto['badge'] }}</span>
                <figcaption class="gal-cap">
                  <strong>{{ $foto['judul'] }}</strong>
                  @if ($foto['ket'])
                    <small>{{ $foto['ket'] }}</small>
                  @endif
                </figcaption>
                @if ($foto['gambar'])
                  <button type="button" class="beranda-gal-trigger" aria-label="Lihat detail {{ $foto['judul'] }}"
                    data-gambar="{{ $foto['gambar'] }}" data-judul="{{ $foto['judul'] }}"
                    data-deskripsi="{{ $foto['ket'] }}"
                    data-tanggal="{{ $foto['tanggal'] ? \Illuminate\Support\Carbon::parse($foto['tanggal'])->locale('id')->translatedFormat('d F Y') : '—' }}"
                    data-kategori="{{ $foto['badge'] }}"></button>
                @endif
              </figure>
            @endforeach
          </div>
        @endif
      </div>

      @if ($fotoBeranda->count() > 3)
        <div class="gal-baris">
          @foreach ($fotoBeranda->slice(3, 3) as $foto)
            <figure class="gal-tile">
              @if ($foto['gambar'])
                <img class="gal-img" src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
              @endif
              <span class="gal-badge {{ $foto['warna'] }}">{{ $foto['badge'] }}</span>
              <figcaption class="gal-cap">
                <strong>{{ $foto['judul'] }}</strong>
                @if ($foto['ket'])
                  <small>{{ $foto['ket'] }}</small>
                @endif
              </figcaption>
              @if ($foto['gambar'])
                <button type="button" class="beranda-gal-trigger" aria-label="Lihat detail {{ $foto['judul'] }}"
                  data-gambar="{{ $foto['gambar'] }}" data-judul="{{ $foto['judul'] }}"
                  data-deskripsi="{{ $foto['ket'] }}"
                  data-tanggal="{{ $foto['tanggal'] ? \Illuminate\Support\Carbon::parse($foto['tanggal'])->locale('id')->translatedFormat('d F Y') : '—' }}"
                  data-kategori="{{ $foto['badge'] }}"></button>
              @endif
            </figure>
          @endforeach
        </div>
      @endif

      @foreach ($fotoBeranda->slice(6)->chunk(3) as $kelompokFoto)
        <div class="gal-baris">
          @foreach ($kelompokFoto as $foto)
            <figure class="gal-tile">
              @if ($foto['gambar'])
                <img class="gal-img" src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
              @endif
              <span class="gal-badge {{ $foto['warna'] }}">{{ $foto['badge'] }}</span>
              <figcaption class="gal-cap">
                <strong>{{ $foto['judul'] }}</strong>
                @if ($foto['ket'])
                  <small>{{ $foto['ket'] }}</small>
                @endif
              </figcaption>
              @if ($foto['gambar'])
                <button type="button" class="beranda-gal-trigger" aria-label="Lihat detail {{ $foto['judul'] }}"
                  data-gambar="{{ $foto['gambar'] }}" data-judul="{{ $foto['judul'] }}"
                  data-deskripsi="{{ $foto['ket'] }}"
                  data-tanggal="{{ $foto['tanggal'] ? \Illuminate\Support\Carbon::parse($foto['tanggal'])->locale('id')->translatedFormat('d F Y') : '—' }}"
                  data-kategori="{{ $foto['badge'] }}"></button>
              @endif
            </figure>
          @endforeach
        </div>
      @endforeach
    @else
      <p class="kosong">Belum ada foto di galeri sekolah.</p>
    @endif

    <div class="gal-lengkap">
      {{-- Jika nama route galeri Anda berbeda, ganti 'galeri' di bawah ini (cek: php artisan route:list) --}}
      <a href="{{ Route::has('galeri') ? route('galeri') : '#' }}" class="gal-album">Jelajahi Album Dokumentasi Lengkap
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg>
      </a>
    </div>
  </section>

  <section>
    <div class="ajak">
      <img src="{{ asset('images/logo.png') }}" alt="" class="ajak-logo" aria-hidden="true">

      <div class="ajak-isi">
        <h2>Kenali Lebih Dekat SMP Negeri 1 Loceret</h2>
        <p>Temukan informasi lengkap mengenai kurikulum pembelajaran, fasilitas sekolah, prestasi peserta didik. Pintu kami senantiasa terbuka untuk menyambut calon pemimpin masa depan bangsa.</p>
        <a href="{{ route('kontak') }}" class="btn btn-lime">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
          Hubungi Kami Sekarang
        </a>
      </div>
    </div>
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

    document.querySelectorAll('.pres-kartu-trigger, .beranda-gal-trigger').forEach(function (tombol) {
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

<script>
  (function () {
    var hero = document.querySelector('.hero-foto');
    if (!hero) return;
    var tick = false;
    function update() {
      var y = window.scrollY || document.documentElement.scrollTop || 0;
      var p = Math.min(Math.max(y / (hero.offsetHeight * 0.6), 0), 1);
      hero.style.setProperty('--hero-p', p.toFixed(3));
      tick = false;
    }
    window.addEventListener('scroll', function () {
      if (!tick) { tick = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
  })();
</script>
@endpush

@endsection