{{-- Halaman daftar guru: memakai kerangka admin --}}
@extends('layouts.admin')

@section('judul', 'Data Guru')

@section('konten')
@php
    // Buat URL route bila terdaftar, kalau tidak pakai '#' (mencegah error)
    $tautan = fn ($nama, $param = []) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';

    // True jika ada pencarian atau filter mapel aktif
    $adaFilter = $q !== '' || $mapel !== '';
@endphp

<style>
  /* Dropdown menu unduh */
  .unduh {
    position: relative;
  }
  .unduh > summary {
    list-style: none;
    cursor: pointer;
  }
  .unduh > summary::-webkit-details-marker {
    display: none;
  }
  .unduh-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    z-index: 30;
    min-width: 210px;
    padding: 6px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 14px 30px -10px rgba(15, 42, 102, .3);
  }
  .unduh-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #14213d;
    text-decoration: none;
  }
  .unduh-menu a:hover {
    background: #eef2fb;
  }
  .unduh-menu .ic {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
  }
</style>

{{-- KEPALA HALAMAN: judul, tombol unduh (Excel/PDF), dan tombol tambah --}}
<section class="kartu kepala-halaman">
  <div>
    <h1 class="halaman-judul">Data Guru & Tenaga Pendidik</h1>
    <p class="halaman-sub">Kelola informasi guru dan tenaga pendidik SMP Negeri 1 Loceret secara ringkas, terstruktur, dan terpadu.</p>
  </div>

  <div class="kepala-aksi">
    {{-- Dropdown unduh; data-dasar = URL polos yang dirakit ulang JS sesuai pencarian aktif --}}
    <details class="unduh" id="menuUnduh">
      <summary class="btn btn-garis">
        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <polyline points="7 10 12 15 17 10"/>
          <line x1="12" x2="12" y1="15" y2="3"/>
        </svg>
        Unduh Data (Excel/PDF)
      </summary>

      <div class="unduh-menu">
        <a href="{{ $tautan('admin.guru.unduh', ['format' => 'excel'] + request()->only(['q', 'mapel'])) }}"
           data-dasar="{{ $tautan('admin.guru.unduh', ['format' => 'excel']) }}">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M3 9h18"/>
            <path d="M3 15h18"/>
            <path d="M9 3v18"/>
          </svg>
          Excel (.xlsx)
        </a>

        <a href="{{ $tautan('admin.guru.unduh', ['format' => 'pdf'] + request()->only(['q', 'mapel'])) }}"
           data-dasar="{{ $tautan('admin.guru.unduh', ['format' => 'pdf']) }}">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
            <polyline points="14 2 14 8 20 8"/>
            <path d="M8 13h8"/>
            <path d="M8 17h8"/>
          </svg>
          PDF (.pdf)
        </a>
      </div>
    </details>

    <a href="{{ $tautan('admin.guru.create') }}" class="btn btn-primer">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="10"/>
        <path d="M8 12h8"/>
        <path d="M12 8v8"/>
      </svg>
      Tambah Guru
    </a>
  </div>
</section>

{{-- PENCARIAN & FILTER: form GET (?q=...&mapel=...) --}}
<form method="GET" action="{{ route('admin.guru.index') }}" class="kartu toolbar" id="formCariGuru">
  <label class="cari">
    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
      <circle cx="11" cy="11" r="8"/>
      <path d="m21 21-4.3-4.3"/>
    </svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama guru atau mata pelajaran..." aria-label="Cari guru">
  </label>

  <div class="filter">
    <span class="filter-label">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 6h18"/>
        <path d="M7 12h10"/>
        <path d="M10 18h4"/>
      </svg>
      Filter:
    </span>

    <select name="mapel" aria-label="Filter mata pelajaran">
      <option value="">Semua Mapel</option>
      @foreach ($daftarMapel as $m)
        <option value="{{ $m }}" @selected($m === $mapel)>{{ $m }}</option>
      @endforeach
    </select>

    <a href="{{ route('admin.guru.index') }}" class="reset" id="resetGuru" aria-label="Atur ulang pencarian" title="Atur ulang">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
        <path d="M3 3v5h5"/>
      </svg>
    </a>
  </div>
</form>

{{-- TABEL: #hasilGuru diganti oleh JS saat pencarian langsung --}}
<section class="kartu tabel-kartu" id="hasilGuru">
  <div class="tabel-scroll">
    <table class="tabel">
      <thead>
        <tr>
          <th class="kol-no">No.</th>
          <th>Guru & Tenaga Pendidik</th>
          <th>Mata Pelajaran</th>
          <th class="kol-aksi">Aksi</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($guru as $g)
          <tr>
            {{-- Nomor urut lintas halaman (01, 02, ...) --}}
            <td class="kol-no">{{ str_pad($guru->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>

            {{-- Foto atau inisial, beserta nama --}}
            <td>
              <div class="guru-sel">
                @if ($g->foto_url)
                  <img class="avatar" src="{{ $g->foto_url }}" alt="Foto {{ $g->nama }}" loading="lazy">
                @else
                  <span class="avatar avatar--inisial" aria-hidden="true">{{ mb_strtoupper(mb_substr($g->nama, 0, 1)) }}</span>
                @endif
                <strong>{{ $g->nama }}</strong>
              </div>
            </td>

            <td><span class="pil">{{ $g->mapel }}</span></td>

            {{-- Aksi: Lihat (popup), Edit, Hapus (popup); data guru dititipkan di atribut data-* --}}
            <td class="kol-aksi">
              <div class="aksi">
                <button type="button" class="aksi-link aksi-lihat"
                        data-nama="{{ $g->nama }}"
                        data-mapel="{{ $g->mapel }}"
                        data-foto="{{ $g->foto_url }}"
                        data-tanggal="{{ $g->created_at?->locale('id')->translatedFormat('d F Y') }}"
                        data-edit="{{ route('admin.guru.edit', $g) }}">
                  <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                  </svg>
                  Lihat
                </button>

                <a href="{{ $tautan('admin.guru.edit', $g) }}" class="aksi-link">
                  <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/>
                    <path d="m15 5 4 4"/>
                  </svg>
                  Edit
                </a>

                <button type="button" class="aksi-hapus"
                        data-url="{{ route('admin.guru.destroy', $g) }}"
                        data-nama="{{ $g->nama }}"
                        aria-label="Hapus {{ $g->nama }}" title="Hapus">
                  <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          {{-- Data kosong: pesan berbeda untuk hasil filter kosong vs belum ada data --}}
          <tr>
            <td colspan="4" class="kosong">
              {{ $adaFilter ? 'Tidak ada guru yang cocok dengan pencarian atau filter Anda.' : 'Belum ada data guru. Klik "Tambah Guru" untuk menambahkan.' }}
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Footer tabel: keterangan jumlah data + pagination --}}
  <div class="tabel-foot">
    <p>
      @if ($guru->total() > 0)
        Menampilkan <strong>{{ $guru->firstItem() }}–{{ $guru->lastItem() }}</strong> dari <strong>{{ $guru->total() }}</strong> guru dan tenaga kependidikan
      @else
        Tidak ada data untuk ditampilkan
      @endif
    </p>
    {{ $guru->links('partials.admin.pagination') }}
  </div>
</section>

{{-- POPUP KONFIRMASI HAPUS: action form & nama guru diisi JS --}}
<div class="modal" id="modalHapus">
  <div class="modal-latar" data-tutup></div>
  <div class="modal-kotak" role="dialog" aria-modal="true" aria-labelledby="modalJudul">
    <span class="modal-ikon">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 6h18"/>
        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
      </svg>
    </span>
    <h2 id="modalJudul">Hapus Data Guru?</h2>
    <p>Data <strong id="modalNama"></strong> beserta fotonya akan dihapus permanen dan tidak bisa dikembalikan.</p>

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

{{-- POPUP DETAIL GURU: foto, nama, mapel, tanggal diisi JS --}}
<div class="modal" id="modalLihat">
  <div class="modal-latar" data-tutup></div>
  <div class="modal-kotak modal-detail" role="dialog" aria-modal="true" aria-labelledby="lihatNama">
    <button type="button" class="modal-x" aria-label="Tutup" data-tutup>&times;</button>
    <div class="detail-foto" id="lihatFoto"></div>
    <h2 id="lihatNama"></h2>
    <span class="pil" id="lihatMapel"></span>
    <dl class="detail-meta">
      <div>
        <dt>Ditambahkan</dt>
        <dd id="lihatTanggal"></dd>
      </div>
    </dl>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const body = document.body;

    // Menyusun URL dari isi form (parameter kosong dibuang)
    function rakitUrl(dasar) {
      const p = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...p]) if (v === '') p.delete(k);
      const qs = p.toString();
      return dasar + (qs ? '?' + qs : '');
    }

    // ============ POPUP (delegasi klik: tetap jalan setelah tabel diganti) ============
    const modalHapus = document.getElementById('modalHapus');
    const formHapus  = document.getElementById('formHapus');
    const namaHapus  = document.getElementById('modalNama');

    const modalLihat   = document.getElementById('modalLihat');
    const lihatFoto    = document.getElementById('lihatFoto');
    const lihatNama    = document.getElementById('lihatNama');
    const lihatMapel   = document.getElementById('lihatMapel');
    const lihatTanggal = document.getElementById('lihatTanggal');
    const lihatEdit    = document.getElementById('lihatEdit'); // belum ada di HTML, jadi bernilai null

    function bukaModal(el) {
      el.classList.add('is-open');
      body.classList.add('modal-terbuka');
    }

    function tutupSemua() {
      document.querySelectorAll('.modal.is-open').forEach(m => m.classList.remove('is-open'));
      body.classList.remove('modal-terbuka');
    }

    // Isi popup detail dari data-* tombol Lihat
    function isiDetail(d) {
      lihatFoto.innerHTML = '';
      if (d.foto) {
        const img = document.createElement('img');
        img.src = d.foto;
        img.alt = 'Foto ' + d.nama;
        lihatFoto.appendChild(img);
      } else {
        lihatFoto.textContent = d.nama.trim().charAt(0).toUpperCase();
      }

      lihatNama.textContent    = d.nama;
      lihatMapel.textContent   = d.mapel;
      lihatTanggal.textContent = d.tanggal || '-';
      if (lihatEdit) lihatEdit.href = d.edit;
    }

    document.addEventListener('click', (e) => {
      // Tombol Hapus: isi popup konfirmasi lalu buka
      const hapus = e.target.closest('.aksi-hapus');
      if (hapus) {
        formHapus.action = hapus.dataset.url;
        namaHapus.textContent = hapus.dataset.nama;
        bukaModal(modalHapus);
        document.getElementById('modalBatal').focus();
        return;
      }

      // Tombol Lihat: isi popup detail lalu buka
      const lihat = e.target.closest('.aksi-lihat');
      if (lihat) {
        isiDetail(lihat.dataset);
        bukaModal(modalLihat);
        if (lihatEdit) lihatEdit.focus();
        return;
      }

      // Klik latar, tombol batal, atau silang: tutup popup
      if (e.target.closest('[data-tutup]')) tutupSemua();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') tutupSemua();
    });

    // ============ PENCARIAN LANGSUNG (fetch lalu ganti isi #hasilGuru) ============
    const form  = document.getElementById('formCariGuru');
    const hasil = document.getElementById('hasilGuru');
    const input = form.querySelector('input[name="q"]');
    const pilih = form.querySelector('select[name="mapel"]');
    const reset = document.getElementById('resetGuru');

    let timer;             // untuk debounce pengetikan
    let kontrolTerakhir;   // untuk membatalkan request yang tertinggal

    const urlPencarian = () => rakitUrl(form.action);

    async function muat(url) {
      if (kontrolTerakhir) kontrolTerakhir.abort();
      const saya = new AbortController();
      kontrolTerakhir = saya;
      hasil.classList.add('memuat');

      try {
        const res = await fetch(url, { signal: saya.signal });
        if (!res.ok) throw new Error('Status ' + res.status);

        const html = await res.text();
        const baru = new DOMParser().parseFromString(html, 'text/html').getElementById('hasilGuru');
        if (!baru) throw new Error('Bagian hasil tidak ditemukan');

        hasil.innerHTML = baru.innerHTML;
        history.replaceState(null, '', url);
      } catch (e) {
        if (e.name === 'AbortError') return;
        window.location.href = url; // cadangan: muat halaman seperti biasa
      } finally {
        if (kontrolTerakhir === saya) hasil.classList.remove('memuat');
      }
    }

    // Mengetik: tunggu 300 ms setelah berhenti, baru muat
    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => muat(urlPencarian()), 300);
    });

    // Ganti filter mapel: langsung muat
    pilih.addEventListener('change', () => muat(urlPencarian()));

    // Enter pada form: muat tanpa reload penuh
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      clearTimeout(timer);
      muat(urlPencarian());
    });

    // Reset: kosongkan pencarian & filter
    reset.addEventListener('click', (e) => {
      e.preventDefault();
      clearTimeout(timer);
      input.value = '';
      pilih.value = '';
      muat(urlPencarian());
    });

    // Link pagination: muat lewat fetch
    hasil.addEventListener('click', (e) => {
      const a = e.target.closest('.pager a');
      if (!a) return;
      e.preventDefault();
      muat(a.href);
    });

    // ============ UNDUH DATA (ikut pencarian & filter yang sedang aktif) ============
    const unduh = document.getElementById('menuUnduh');
    if (unduh) {
      unduh.querySelectorAll('a[data-dasar]').forEach(a => {
        a.addEventListener('click', () => {
          a.href = rakitUrl(a.dataset.dasar);
          setTimeout(() => { unduh.open = false; }, 150);
        });
      });

      // Klik di luar atau tekan Esc: tutup dropdown
      document.addEventListener('click', (e) => { if (!unduh.contains(e.target)) unduh.open = false; });
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape') unduh.open = false; });
    }
  })();
</script>
@endpush