@php
    // Foto yang sudah ada (mode edit)
    $fotoAwal = $guru?->foto_url;
@endphp

{{-- FORM GURU: dipakai bersama untuk tambah & edit (action, method, teks tombol dikirim dari view pemanggil) --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="form-kartu" novalidate>
  @csrf
  @if (!empty($method))
    @method($method)
  @endif

  {{-- FOTO: pratinjau, tombol pilih file, dan pesan error --}}
  <div class="f-grup">
    <span class="f-label">Foto Profil Guru <small>(Opsional)</small></span>

    <div class="unggah {{ $errors->has('foto') ? 'is-error' : '' }}">
      <div class="unggah-kotak" id="fotoKotak">
        @if ($fotoAwal)
          <img src="{{ $fotoAwal }}" alt="Foto saat ini">
        @else
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/>
            <circle cx="12" cy="13" r="3"/>
          </svg>
          <span>3 × 4</span>
        @endif
      </div>

      <div class="unggah-info">
        <strong>Unggah Pasfoto Formal</strong>
        <p>Format JPG atau PNG, ukuran maksimal 2 MB dengan pencahayaan jelas.</p>

        <label for="foto" class="btn-pilih">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" x2="12" y1="3" y2="15"/>
          </svg>
          Pilih Foto Guru
        </label>

        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="sr-only" data-pangkas>
        <span class="unggah-nama" id="fotoNama"></span>
      </div>
    </div>

    <p class="f-error" id="fotoPesan">{{ $errors->first('foto') }}</p>
  </div>

  {{-- NAMA: wajib diisi, isian lama dipertahankan lewat old() --}}
  <div class="f-grup">
    <label for="nama" class="f-label">Nama Lengkap & Gelar <span class="req">*</span></label>
    <input type="text" id="nama" name="nama"
           class="f-input {{ $errors->has('nama') ? 'is-error' : '' }}"
           value="{{ old('nama', $guru?->nama) }}"
           placeholder="misal: Dra. Hj. Sri Wahyuni, M.Pd."
           maxlength="150" autocomplete="off">
    @error('nama')
      <p class="f-error">{{ $message }}</p>
    @else
      <p class="f-bantu">Tulis nama lengkap beserta gelar akademik untuk buku profil dan sistem sekolah.</p>
    @enderror
  </div>

  {{-- MAPEL: dropdown dari daftar mapel, wajib dipilih --}}
  <div class="f-grup">
    <label for="mapel" class="f-label">Mata Pelajaran <span class="req">*</span></label>
    <select id="mapel" name="mapel" class="f-input {{ $errors->has('mapel') ? 'is-error' : '' }}">
      <option value="">-- Pilih Mata Pelajaran --</option>
      @foreach ($daftarMapel as $m)
        <option value="{{ $m }}" @selected(old('mapel', $guru?->mapel) === $m)>{{ $m }}</option>
      @endforeach
    </select>
    @error('mapel')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- TOMBOL AKSI: batal & simpan --}}
  <div class="f-aksi">
    <a href="{{ route('admin.guru.index') }}" class="btn-batal">Batal</a>
    <button type="submit" class="btn-simpan">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <line x1="19" x2="19" y1="8" y2="14"/>
        <line x1="22" x2="16" y1="11" y2="11"/>
      </svg>
      {{ $teksSimpan }}
    </button>
  </div>
</form>

{{-- ===== PEMOTONG FOTO (Cropper.js): aktif untuk input ber-atribut data-pangkas; harus tepat setelah form ===== --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<style>
  /* Kunci scroll halaman saat popup terbuka */
  body.pf-kunci {
    overflow: hidden;
  }

  /* Latar gelap layar penuh */
  .pf-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(11, 26, 60, .62);
  }
  .pf-overlay[hidden] {
    display: none;
  }

  /* Kotak putih popup */
  .pf-kotak {
    width: min(640px, 100%);
    max-height: 100%;
    overflow: auto;
    padding: 22px 24px 20px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 24px 60px -20px rgba(11, 26, 60, .55);
  }

  /* Kepala popup: judul + tombol silang */
  .pf-kepala {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 14px;
  }
  .pf-kepala h3 {
    margin: 0 0 4px;
    font-size: 20px;
    font-weight: 800;
    color: #0b2a5c;
  }
  .pf-kepala p {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: #59627a;
  }
  .pf-x {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 10px;
    background: #eef1fb;
    color: #0b2a5c;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
  }

  /* Area gambar yang dipotong */
  .pf-area {
    height: min(58vh, 440px);
    overflow: hidden;
    background: #0f172a;
    border-radius: 14px;
  }
  .pf-area img {
    display: block;
    max-width: 100%;
  }

  /* Tombol alat: zoom, putar, reset */
  .pf-alat {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 14px 0 4px;
  }
  .pf-alat button {
    height: 36px;
    padding: 0 14px;
    border: 0;
    border-radius: 10px;
    background: #eef1fb;
    color: #0b2a5c;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }
  .pf-alat button:hover {
    background: #e0e7f8;
  }

  /* Tombol batal & terapkan */
  .pf-aksi {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 16px;
  }
  .pf-btn {
    height: 42px;
    padding: 0 22px;
    border: 0;
    border-radius: 12px;
    font: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
  }
  .pf-btn--terang {
    background: #e4ebfb;
    color: #0b2a5c;
  }
  .pf-btn--gelap {
    background: #173b78;
    color: #fff;
  }
  .pf-btn--gelap:hover {
    background: #0b2a5c;
  }

  /* Layar kecil */
  @media (max-width: 520px) {
    .pf-kotak { padding: 18px 16px; }
    .pf-btn { flex: 1; }
  }
</style>

{{-- Popup pemotong foto: area gambar, tombol alat (zoom/putar/reset), tombol batal & terapkan --}}
<div class="pf-overlay" id="pfOverlay" hidden role="dialog" aria-modal="true" aria-labelledby="pfJudul">
  <div class="pf-kotak">
    <div class="pf-kepala">
      <div>
        <h3 id="pfJudul">Sesuaikan Foto</h3>
        <p>Geser dan perbesar foto agar wajah berada di tengah bingkai. Hasilnya yang akan diunggah.</p>
      </div>
      <button type="button" class="pf-x" data-pf="batal" aria-label="Tutup">&times;</button>
    </div>

    <div class="pf-area">
      <img id="pfGambar" alt="Foto yang akan dipangkas">
    </div>

    <div class="pf-alat">
      <button type="button" data-pf="perkecil">&minus; Perkecil</button>
      <button type="button" data-pf="perbesar">+ Perbesar</button>
      <button type="button" data-pf="putar-kiri">&#8634; Putar</button>
      <button type="button" data-pf="putar-kanan">&#8635; Putar</button>
      <button type="button" data-pf="reset">Atur Ulang</button>
    </div>

    <div class="pf-aksi">
      <button type="button" class="pf-btn pf-btn--terang" data-pf="batal">Batal</button>
      <button type="button" class="pf-btn pf-btn--gelap" data-pf="terapkan">Terapkan Foto</button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
  (function () {
    function mulai() {
      const input   = document.querySelector('input[type="file"][data-pangkas]');
      const overlay = document.getElementById('pfOverlay');
      const gambar  = document.getElementById('pfGambar');
      if (!input || !overlay || !window.Cropper) return false;

      // Pengaturan: rasio bingkai 5:6, lebar hasil 600 px, batas foto asli 15 MB
      const rasio    = parseFloat(input.dataset.rasio) || 5 / 6;
      const lebar    = parseInt(input.dataset.lebar, 10) || 600;
      const tinggi   = Math.round(lebar / rasio);
      const maksAsli = 15 * 1024 * 1024; // hasil akhir jauh lebih kecil dari ini

      let cropper = null;
      let url = null;
      let berkasAsli = null;
      let lewati = false; // true saat event change berasal dari hasil pangkas

      const alert2 = (teks) => window.alert(teks);

      // Menutup popup dan membersihkan Cropper & URL sementara
      function tutup(kosongkan) {
        overlay.hidden = true;
        document.body.classList.remove('pf-kunci');
        if (cropper) { cropper.destroy(); cropper = null; }
        if (url) { URL.revokeObjectURL(url); url = null; }
        gambar.removeAttribute('src');
        if (kosongkan) input.value = '';
      }

      // Membuka popup dan mengaktifkan Cropper pada foto yang dipilih
      function buka(berkas) {
        berkasAsli = berkas;
        url = URL.createObjectURL(berkas);
        gambar.src = url;
        overlay.hidden = false;
        document.body.classList.add('pf-kunci');

        cropper = new Cropper(gambar, {
          aspectRatio: rasio,
          viewMode: 1,
          dragMode: 'move',
          autoCropArea: 1,
          background: false,
          responsive: true,
          toggleDragModeOnDblclick: false,
        });
      }

      // Memotong foto, mengubahnya jadi JPEG, lalu memasukkannya kembali ke input file
      function terapkan() {
        if (!cropper) return;

        const kanvas = cropper.getCroppedCanvas({
          width: lebar,
          height: tinggi,
          fillColor: '#fff',
          imageSmoothingQuality: 'high',
        });
        if (!kanvas) return alert2('Foto tidak dapat diproses. Coba pilih foto lain.');

        kanvas.toBlob((blob) => {
          if (!blob) return alert2('Foto tidak dapat diproses. Coba pilih foto lain.');

          const nama  = (berkasAsli.name || 'foto').replace(/\.[^.]+$/, '') + '-pangkas.jpg';
          const hasil = new File([blob], nama, { type: 'image/jpeg', lastModified: Date.now() });

          const dt = new DataTransfer();
          dt.items.add(hasil);
          input.files = dt.files;

          tutup(false);
          lewati = true; // change berikutnya berasal dari hasil pangkas, jangan buka popup lagi
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }, 'image/jpeg', 0.9);
      }

      // Fase capture: berjalan sebelum listener pratinjau, sehingga foto asli tidak sempat tampil
      // Saat file dipilih: validasi tipe & ukuran, lalu buka popup pemotong
      input.addEventListener('change', (e) => {
        if (lewati) { lewati = false; return; }

        const berkas = input.files && input.files[0];
        if (!berkas) return;

        e.stopImmediatePropagation();

        if (!/^image\/(jpeg|png)$/.test(berkas.type)) {
          input.value = '';
          return alert2('Format foto harus JPG atau PNG.');
        }
        if (berkas.size > maksAsli) {
          input.value = '';
          return alert2('Ukuran foto terlalu besar (maksimal 15 MB). Pilih foto yang lebih kecil.');
        }

        buka(berkas);
      }, true);

      // Aksi tombol di popup, dipetakan berdasarkan nilai data-pf
      const aksi = {
        batal:         () => tutup(true),
        terapkan:      () => terapkan(),
        perbesar:      () => cropper.zoom(0.1),
        perkecil:      () => cropper.zoom(-0.1),
        'putar-kiri':  () => cropper.rotate(-90),
        'putar-kanan': () => cropper.rotate(90),
        reset:         () => cropper.reset(),
      };

      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) return tutup(true); // klik latar gelap: batalkan

        const tombol = e.target.closest('[data-pf]');
        if (!tombol) return;

        const nama = tombol.dataset.pf;
        if (!cropper && nama !== 'batal') return; // Cropper belum siap

        if (aksi[nama]) aksi[nama]();
      });

      // Tombol Esc menutup popup
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !overlay.hidden) tutup(true);
      });

      return true;
    }

    // Dipasang segera (sebelum skrip pratinjau di bagian scripts) agar selalu berjalan lebih dulu di semua browser.
    // Cadangan: kalau input belum ada, tunggu DOM selesai dimuat.
    if (!mulai()) document.addEventListener('DOMContentLoaded', mulai);
  })();
</script>

{{-- PRATINJAU & VALIDASI FOTO: dimasukkan ke @stack('scripts') di layout --}}
@push('scripts')
<script>
  (function () {
    const input = document.getElementById('foto');
    const kotak = document.getElementById('fotoKotak');
    const nama  = document.getElementById('fotoNama');
    const pesan = document.getElementById('fotoPesan');
    const awal  = kotak.innerHTML;     // isi awal kotak, dipakai saat reset
    const MAKS  = 2 * 1024 * 1024;     // batas ukuran: 2 MB

    // Mengembalikan kotak pratinjau ke tampilan awal
    function resetTampilan() {
      kotak.innerHTML = awal;
      nama.textContent = '';
    }

    // Menolak file: reset input & pratinjau, tampilkan pesan error
    function tolak(teks) {
      input.value = '';
      resetTampilan();
      pesan.textContent = teks;
    }

    // Saat file dipilih: validasi (JPG/PNG, maks 2 MB) lalu tampilkan pratinjau dan nama file
    input.addEventListener('change', () => {
      pesan.textContent = '';

      const f = input.files[0];
      if (!f) return resetTampilan();

      if (!['image/jpeg', 'image/png'].includes(f.type)) return tolak('Format foto harus JPG atau PNG.');
      if (f.size > MAKS) return tolak('Ukuran foto maksimal 2 MB.');

      const img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      img.alt = 'Pratinjau foto';

      kotak.innerHTML = '';
      kotak.appendChild(img);
      nama.textContent = f.name;
    });
  })();
</script>
@endpush