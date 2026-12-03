@extends('layouts.public')

@section('judul', 'SMP Negeri 1 Loceret - Layanan & Informasi Akademik')

@section('konten')

<main class="wrap">

  {{-- ========== KEPALA HALAMAN ========== --}}
  <div class="hal-kepala pita" style="--pita:#F3F4FE">
    <div class="hal-kepala-isi">
      <div>
        <h1>Layanan &amp; Informasi Akademik</h1>
        <p>Data tenaga pendidik, partisipasi ekstrakurikuler, serta prestasi siswa SMP Negeri 1 Loceret tersaji secara transparan dan akuntabel.</p>
      </div>

      <div class="stat-ganda">
        <div class="stat-item">
          <span class="stat-ikon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 2v2M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2M8 2v2"/><circle cx="12" cy="11" r="3"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>
          </span>
          <div>
            <small>Pendidik</small>
            <strong>{{ $ringkasan['guru'] }} Guru</strong>
          </div>
        </div>
        <span class="stat-pisah"></span>
        <div class="stat-item">
          <span class="stat-ikon hijau">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          </span>
          <div>
            <small>Prestasi</small>
            <strong>{{ $ringkasan['juara'] }} Juara</strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ========== 1. DATA GURU & TENAGA PENDIDIK ========== --}}
  <section id="guru" class="profil-bagian pita">

    <div class="bagian-kepala">
      <h2>Data Guru &amp; Tenaga Pendidik</h2>

      <form class="cari-form" method="GET" action="{{ route('akademik') }}#guru">
        <label class="cari-kotak">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau mapel...">
        </label>

        <select name="mapel" class="cari-pilih" aria-label="Filter mata pelajaran">
          <option value="">Semua Mata Pelajaran</option>
          @foreach ($daftarMapel as $m)
            <option value="{{ $m }}" {{ $mapel === $m ? 'selected' : '' }}>{{ $m }}</option>
          @endforeach
        </select>
      </form>
    </div>

  <div id="guruHasil">
    <div class="guru-grid">
      @forelse ($guru as $g)
        <article class="guru-kartu">
          <div class="guru-foto">
            @if ($g->foto_url)
              <img src="{{ $g->foto_url }}" alt="Foto {{ $g->nama }}" loading="lazy">
            @else
              <span aria-hidden="true">{{ mb_strtoupper(mb_substr($g->nama, 0, 1)) }}</span>
            @endif
          </div>
          <div>
            <span class="guru-mapel">{{ $g->mapel }}</span>
            <h3 class="guru-nama">{{ $g->nama }}</h3>
          </div>
        </article>
      @empty
        <p class="kosong">Tidak ada tenaga pendidik yang cocok dengan pencarianmu.</p>
      @endforelse
    </div>

    @if ($guru->total() > 0)
      <div class="halaman">
        <small>Menampilkan {{ $guru->count() }} dari {{ $guru->total() }} Tenaga Pendidik Terdaftar</small>

        <nav class="halaman-nav" aria-label="Halaman data guru">
          <a href="{{ $guru->previousPageUrl() ?? '#' }}" class="hal-btn {{ $guru->onFirstPage() ? 'mati' : '' }}">← Sebelumnya</a>

          @for ($i = 1; $i <= $guru->lastPage(); $i++)
            <a href="{{ $guru->url($i) }}" class="hal-btn nomor {{ $i === $guru->currentPage() ? 'aktif' : '' }}">{{ $i }}</a>
          @endfor

          <a href="{{ $guru->nextPageUrl() ?? '#' }}" class="hal-btn {{ $guru->hasMorePages() ? '' : 'mati' }}">Selanjutnya →</a>
        </nav>
      </div>
    @endif
  </div>

  </section>

  {{-- ========== 2. REKAPITULASI EKSTRAKURIKULER ========== --}}
  <section id="statistik" class="profil-bagian">

    <div class="ek-kartu" id="rekapEkstrakurikuler" data-url="{{ route('akademik.ekstrakurikuler.data') }}">

      <div class="ek-kepala">
        <h2>Rekapitulasi Partisipasi Ekstrakurikuler</h2>
        <div class="ek-chips">
          <div class="ek-chip">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <div>
              <small>Total Partisipan</small>
              <strong><span id="totalPartisipan">{{ number_format($totalPartisipan, 0, ',', '.') }}</span> Siswa</strong>
            </div>
          </div>
          <div class="ek-chip hijau">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.3 10a.7.7 0 0 1-.626-1.079L11.4 3a.7.7 0 0 1 1.198-.043L16.3 8.9a.7.7 0 0 1-.572 1.1Z"/><rect x="3" y="14" width="7" height="7" rx="1"/><circle cx="17.5" cy="17.5" r="3.5"/></svg>
            <div>
              <small>Cabang Aktif</small>
              <strong><span id="totalEkskul">{{ count($ekskul) }}</span> Bidang</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="ek-bungkus">
        <table class="ek-tabel">
          <thead>
            <tr>
              <th class="kol-no">No</th>
              <th>Nama Ekstrakurikuler</th>
              <th class="kol-jml">Jumlah</th>
              <th class="kol-bar">Proporsi &amp; Persentase</th>
            </tr>
          </thead>
          <tbody id="barisEkstrakurikuler">
            @foreach ($ekskul as $e)
              @php $persen = $totalPartisipan > 0 ? $e['jumlah'] / $totalPartisipan * 100 : 0; @endphp
              <tr>
                <td class="kol-no">{{ $loop->iteration }}</td>
                <td class="ek-nama {{ $e['jumlah'] >= 50 ? 'tebal' : '' }}">{{ $e['nama'] }}</td>
                <td class="ek-jml">{{ $e['jumlah'] }}</td>
                <td>
                  <div class="ek-bar">
                    <span class="ek-trek"><span class="ek-isi {{ $e['jumlah'] >= 50 ? 'tinggi' : '' }}" style="width: {{ number_format($persen, 2, '.', '') }}%"></span></span>
                    <span class="ek-persen">{{ number_format($persen, 2, ',', '.') }}%</span>
                  </div>
                </td>
              </tr>
            @endforeach
            @if (count($ekskul) === 0)
              <tr><td colspan="4" class="kosong">Belum ada data ekstrakurikuler.</td></tr>
            @endif
          </tbody>
          <tfoot>
            <tr class="ek-total">
              <td colspan="2">TOTAL PESERTA TERDATA</td>
              <td class="ek-jml" id="totalPartisipanTabel">{{ number_format($totalPartisipan, 0, ',', '.') }}</td>
              <td>
                <div class="ek-bar">
                  <span class="ek-trek"><span class="ek-isi penuh" id="barTotalEkstrakurikuler" style="width: {{ $totalPartisipan > 0 ? '100' : '0' }}%"></span></span>
                  <span class="ek-persen" id="persenTotalEkstrakurikuler">{{ $totalPartisipan > 0 ? '100' : '0' }}%</span>
                </div>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>

    </div>
  </section>

  {{-- ========== 3. DIREKTORI PRESTASI SISWA ========== --}}
  <section id="prestasi" class="profil-bagian pita" data-url="{{ route('akademik.prestasi.data') }}" data-bidang="{{ $bidangAktif }}">

    <div class="bagian-kepala">
      <div>
        <h2>Direktori Prestasi Siswa</h2>
        <p>Rekam jejak prestasi dan pencapaian gemilang peserta didik SMP Negeri 1 Loceret.</p>
      </div>
    </div>

    <div class="gal-filter">
      @foreach ($daftarBidang as $slug => $label)
        <a href="{{ route('akademik', ['bidang' => $slug]) }}#prestasi" class="gal-tab {{ $bidangAktif === $slug ? 'aktif' : '' }}">{{ $label }}</a>
      @endforeach
    </div>

    <div class="pr-grid" id="direktoriPrestasi">
      @forelse ($prestasi as $p)
        <article class="pr-kartu">
          <div class="pr-foto">
            @if ($p['gambar'])
              <img src="{{ $p['gambar'] }}" alt="{{ $p['judul'] }}" loading="lazy">
            @endif
            <span class="pr-badge {{ $p['warna'] }}">{{ $p['badge'] }}</span>
          </div>
          <div class="pr-isi">
            <div class="pr-tgl">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              {{ $p['tanggal'] }}
            </div>
            <h3>{{ $p['judul'] }}</h3>
          </div>
        </article>
      @empty
        <p class="kosong">Belum ada prestasi pada bidang ini.</p>
      @endforelse
    </div>

  </section>

</main>

@endsection

@push('scripts')
<script>
  (function () {
    const direktori = document.getElementById('prestasi');
    const daftarPrestasi = document.getElementById('direktoriPrestasi');
    if (direktori && daftarPrestasi) {
      const endpoint = direktori.dataset.url;
      const bidangAktif = direktori.dataset.bidang;

      function elemen(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
      }

      function renderPrestasi(items) {
        const tampil = bidangAktif
          ? items.filter((item) => item.kategori === bidangAktif)
          : items;
        daftarPrestasi.replaceChildren();

        if (!tampil.length) {
          daftarPrestasi.appendChild(elemen('p', 'kosong', 'Belum ada prestasi pada bidang ini.'));
          return;
        }

        tampil.forEach((item) => {
          const kartu = elemen('article', 'pr-kartu');
          const foto = elemen('div', 'pr-foto');
          if (item.gambar) {
            const gambar = elemen('img');
            gambar.src = item.gambar;
            gambar.alt = item.judul;
            gambar.loading = 'lazy';
            foto.appendChild(gambar);
          }
          foto.appendChild(elemen('span', 'pr-badge ' + item.warna, item.badge));

          const isi = elemen('div', 'pr-isi');
          const tanggal = elemen('div', 'pr-tgl');
          const ikonTanggal = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
          ikonTanggal.setAttribute('width', '14');
          ikonTanggal.setAttribute('height', '14');
          ikonTanggal.setAttribute('viewBox', '0 0 24 24');
          ikonTanggal.setAttribute('fill', 'none');
          ikonTanggal.setAttribute('stroke', 'currentColor');
          ikonTanggal.setAttribute('stroke-width', '2');
          ikonTanggal.setAttribute('stroke-linecap', 'round');
          ikonTanggal.setAttribute('stroke-linejoin', 'round');
          const ikonKotak = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
          ikonKotak.setAttribute('x', '3');
          ikonKotak.setAttribute('y', '4');
          ikonKotak.setAttribute('width', '18');
          ikonKotak.setAttribute('height', '18');
          ikonKotak.setAttribute('rx', '2');
          const ikonGaris = document.createElementNS('http://www.w3.org/2000/svg', 'path');
          ikonGaris.setAttribute('d', 'M16 2v4M8 2v4M3 10h18');
          ikonTanggal.append(ikonKotak, ikonGaris);
          tanggal.appendChild(ikonTanggal);
          tanggal.appendChild(elemen('span', '', item.tanggal));
          isi.append(tanggal, elemen('h3', '', item.judul));
          kartu.append(foto, isi);
          daftarPrestasi.appendChild(kartu);
        });
      }

      async function segarkanPrestasi() {
        try {
          const response = await fetch(endpoint, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
          });
          if (!response.ok) throw new Error('Direktori prestasi gagal diperbarui: HTTP ' + response.status);
          const data = await response.json();
          renderPrestasi(data.prestasi);
        } catch (error) {
          console.error(error);
        }
      }

      window.setInterval(segarkanPrestasi, 10000);
    }

    const rekap = document.getElementById('rekapEkstrakurikuler');
    if (rekap) {
      const endpoint = rekap.dataset.url;
      const badanTabel = document.getElementById('barisEkstrakurikuler');
      const totalHeader = document.getElementById('totalPartisipan');
      const jumlahBidang = document.getElementById('totalEkskul');
      const totalTabel = document.getElementById('totalPartisipanTabel');
      const barTotal = document.getElementById('barTotalEkstrakurikuler');
      const persenTotal = document.getElementById('persenTotalEkstrakurikuler');
      const angka = new Intl.NumberFormat('id-ID');

      function buatElemen(tag, kelas, isi) {
        const elemen = document.createElement(tag);
        if (kelas) elemen.className = kelas;
        if (isi !== undefined) elemen.textContent = isi;
        return elemen;
      }

      async function segarkanRekap() {
        try {
          const response = await fetch(endpoint, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
          });
          if (!response.ok) throw new Error('Rekap ekstrakurikuler gagal diperbarui: HTTP ' + response.status);

          const data = await response.json();
          badanTabel.replaceChildren();
          totalHeader.textContent = angka.format(data.totalPartisipan);
          totalTabel.textContent = angka.format(data.totalPartisipan);
          jumlahBidang.textContent = angka.format(data.totalEkskul);
          barTotal.style.width = data.totalPartisipan > 0 ? '100%' : '0%';
          persenTotal.textContent = data.totalPartisipan > 0 ? '100%' : '0%';

          if (!data.ekskul.length) {
            const barisKosong = buatElemen('tr');
            barisKosong.appendChild(buatElemen('td', 'kosong', 'Belum ada data ekstrakurikuler.'));
            barisKosong.firstElementChild.colSpan = 4;
            badanTabel.appendChild(barisKosong);
            return;
          }

          data.ekskul.forEach(function (item, index) {
            const proporsi = data.totalPartisipan > 0
              ? item.jumlah / data.totalPartisipan * 100
              : 0;
            const baris = buatElemen('tr');
            baris.appendChild(buatElemen('td', 'kol-no', index + 1));
            baris.appendChild(buatElemen('td', 'ek-nama' + (item.jumlah >= 50 ? ' tebal' : ''), item.nama));
            baris.appendChild(buatElemen('td', 'ek-jml', angka.format(item.jumlah)));

            const selPersentase = buatElemen('td');
            const bar = buatElemen('div', 'ek-bar');
            const trek = buatElemen('span', 'ek-trek');
            const isi = buatElemen('span', 'ek-isi' + (item.jumlah >= 50 ? ' tinggi' : ''));
            isi.style.width = proporsi.toFixed(2) + '%';
            trek.appendChild(isi);
            bar.append(trek, buatElemen('span', 'ek-persen', proporsi.toLocaleString('id-ID', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            }) + '%'));
            selPersentase.appendChild(bar);
            baris.appendChild(selPersentase);
            badanTabel.appendChild(baris);
          });
        } catch (error) {
          console.error(error);
        }
      }

      window.setInterval(segarkanRekap, 10000);
    }

    const form  = document.querySelector('#guru .cari-form');
    const hasil = document.getElementById('guruHasil');
    if (!form || !hasil) return;

    const input = form.querySelector('input[name="q"]');
    const pilih = form.querySelector('select[name="mapel"]');
    let timer, kontrolTerakhir;

    // Susun alamat pencarian dari isi form, tanpa kolom yang kosong
    function urlPencarian() {
      const p = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...p]) if (v === '') p.delete(k);
      const qs = p.toString();
      return form.action.split('#')[0] + (qs ? '?' + qs : '');
    }

    async function muat(url) {
      if (kontrolTerakhir) kontrolTerakhir.abort();   // batalkan permintaan lama
      const saya = new AbortController();
      kontrolTerakhir = saya;
      hasil.classList.add('memuat');

      try {
        const res = await fetch(url, { signal: saya.signal });
        if (!res.ok) throw new Error('Status ' + res.status);

        const html = await res.text();
        const baru = new DOMParser().parseFromString(html, 'text/html').getElementById('guruHasil');
        if (!baru) throw new Error('Bagian hasil tidak ditemukan');

        hasil.innerHTML = baru.innerHTML;
        history.replaceState(null, '', url + '#guru');  // alamat di browser ikut berubah
      } catch (e) {
        if (e.name === 'AbortError') return;            // normal: kalah oleh ketikan berikutnya
        window.location.href = url + '#guru';           // cadangan: muat halaman seperti biasa
      } finally {
        if (kontrolTerakhir === saya) hasil.classList.remove('memuat');
      }
    }

    // Ketik: tunggu 0,3 detik setelah berhenti mengetik
    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => muat(urlPencarian()), 300);
    });

    // Ganti mata pelajaran: langsung cari
    pilih.addEventListener('change', () => muat(urlPencarian()));

    // Tekan Enter: cari sekarang juga, tanpa memuat ulang halaman
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      clearTimeout(timer);
      muat(urlPencarian());
    });

    // Klik nomor halaman: pindah tanpa memuat ulang
    hasil.addEventListener('click', (e) => {
      const a = e.target.closest('.halaman-nav a');
      if (!a || a.classList.contains('mati') || a.getAttribute('href') === '#') return;
      e.preventDefault();
      muat(a.href.split('#')[0]);
      document.getElementById('guru').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  })();
</script>
@endpush