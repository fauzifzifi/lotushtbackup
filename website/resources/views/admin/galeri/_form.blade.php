@php
    $sampulAwal = $album->cover ? asset('storage/' . $album->cover) : null;
@endphp

<form method="POST"
      action="{{ $album->exists ? route('admin.galeri.update', $album) : route('admin.galeri.store') }}"
      enctype="multipart/form-data" class="form-kartu" novalidate>
  @csrf
  @if ($album->exists) @method('PUT') @endif

  {{-- JUDUL --}}
  <div class="f-grup">
    <label for="judul" class="f-label">Judul Album <span class="req">*</span></label>
    <input type="text" id="judul" name="judul"
           class="f-input {{ $errors->has('judul') ? 'is-error' : '' }}"
           value="{{ old('judul', $album->judul) }}"
           placeholder="misal: Upacara Hari Kemerdekaan"
           maxlength="150" autocomplete="off">
    @error('judul')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- KATEGORI --}}
  <div class="f-grup">
    <label for="kategori" class="f-label">Kategori <span class="req">*</span></label>
    <select id="kategori" name="kategori" class="f-input {{ $errors->has('kategori') ? 'is-error' : '' }}">
      <option value="">-- Pilih Kategori --</option>
      @foreach ($daftarKategori as $k)
        <option value="{{ $k }}" @selected(old('kategori', $album->kategori) === $k)>{{ $k }}</option>
      @endforeach
    </select>
    @error('kategori')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- JENIS ALBUM --}}
  <div class="f-grup">
    <label for="tipe" class="f-label">Jenis Album <span class="req">*</span></label>
    <select id="tipe" name="tipe" class="f-input {{ $errors->has('tipe') ? 'is-error' : '' }}">
      @foreach ($daftarTipe as $nilai => $label)
        <option value="{{ $nilai }}" @selected(old('tipe', $album->tipe ?: 'foto') === $nilai)>{{ $label }}</option>
      @endforeach
    </select>
    @error('tipe')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- TANGGAL --}}
  <div class="f-grup">
    <label for="tanggal" class="f-label">Tanggal Kegiatan <span class="req">*</span></label>
    <input type="date" id="tanggal" name="tanggal"
           class="f-input {{ $errors->has('tanggal') ? 'is-error' : '' }}"
           value="{{ old('tanggal', $album->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
    @error('tanggal')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- DESKRIPSI --}}
  <div class="f-grup">
    <label for="deskripsi" class="f-label">Deskripsi <small>(Opsional)</small></label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              class="f-input {{ $errors->has('deskripsi') ? 'is-error' : '' }}">{{ old('deskripsi', $album->deskripsi) }}</textarea>
    @error('deskripsi')
      <p class="f-error">{{ $message }}</p>
    @else
      <p class="f-bantu">Maksimal 1000 karakter.</p>
    @enderror
  </div>

  {{-- FOTO SAMPUL: pratinjau, tombol pilih file, pesan error --}}
  <div class="f-grup">
    <span class="f-label">Foto Sampul <small>(Opsional)</small></span>

    <div class="unggah {{ $errors->has('cover') ? 'is-error' : '' }}">
      <div class="unggah-kotak" id="coverKotak">
        @if ($sampulAwal)
          <img src="{{ $sampulAwal }}" alt="Sampul saat ini">
        @else
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <rect width="18" height="18" x="3" y="3" rx="2"/>
            <circle cx="9" cy="9" r="2"/>
            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
          </svg>
          <span>Sampul</span>
        @endif
      </div>

      <div class="unggah-info">
        <strong>Unggah Foto Sampul</strong>
        <p>Format JPG, PNG, atau WEBP, maksimal 4 MB.{{ $album->exists ? ' Kosongkan jika tidak ingin mengganti.' : '' }}</p>

        <label for="cover" class="btn-pilih">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" x2="12" y1="3" y2="15"/>
          </svg>
          Pilih Foto Sampul
        </label>

        <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp" class="sr-only"
               data-pangkas data-rasio="1.4444" data-lebar="1300">
        <span class="unggah-nama" id="coverNama"></span>
      </div>
    </div>

    <p class="f-error" id="coverPesan">{{ $errors->first('cover') }}</p>
  </div>

  {{-- URL VIDEO: cuma kepakai kalau tipe = video --}}
  <div class="f-grup" id="barisVideo">
    <label for="url_video" class="f-label">Tautan Video (YouTube) <span class="req">*</span></label>
    <input type="url" id="url_video" name="url_video"
           class="f-input {{ $errors->has('url_video') ? 'is-error' : '' }}"
           value="{{ old('url_video', $album->url_video) }}"
           placeholder="https://www.youtube.com/watch?v=...">
    @error('url_video')
      <p class="f-error">{{ $message }}</p>
    @else
      <p class="f-bantu">Jika sampul kosong, thumbnail diambil otomatis dari YouTube.</p>
    @enderror
  </div>

  {{-- TOMBOL AKSI --}}
  <div class="f-aksi">
    <a href="{{ route('admin.galeri.index') }}" class="btn-batal">Batal</a>
    <button type="submit" class="btn-simpan">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
        <polyline points="17 21 17 13 7 13 7 21"/>
        <polyline points="7 3 7 8 15 8"/>
      </svg>
      {{ $album->exists ? 'Simpan Perubahan' : '+ Simpan Album' }}
    </button>
  </div>
</form>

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

<script>
  (function () {
    var tipe = document.getElementById('tipe');
    var baris = document.getElementById('barisVideo');
    function atur() { baris.style.display = tipe.value === 'video' ? '' : 'none'; }
    tipe.addEventListener('change', atur);
    atur();
  })();
</script>

{{-- ===== PEMOTONG FOTO (Cropper.js): sama mekanismenya kaya form guru, kunci di atribut data-pangkas ===== --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<div class="pf-overlay" id="pfOverlay" hidden role="dialog" aria-modal="true" aria-labelledby="pfJudul">
  <div class="pf-kotak">
    <div class="pf-kepala">
      <div>
        <h3 id="pfJudul">Sesuaikan Foto Sampul</h3>
        <p>Geser dan perbesar foto di dalam bingkai. Hasilnya yang akan diunggah.</p>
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

      const rasio    = parseFloat(input.dataset.rasio) || 4 / 3;
      const lebar    = parseInt(input.dataset.lebar, 10) || 1300;
      const tinggi   = Math.round(lebar / rasio);
      const maksAsli = 15 * 1024 * 1024;

      let cropper = null;
      let url = null;
      let berkasAsli = null;
      let lewati = false;

      const alert2 = (teks) => window.alert(teks);

      function tutup(kosongkan) {
        overlay.hidden = true;
        document.body.classList.remove('pf-kunci');
        if (cropper) { cropper.destroy(); cropper = null; }
        if (url) { URL.revokeObjectURL(url); url = null; }
        gambar.removeAttribute('src');
        if (kosongkan) input.value = '';
      }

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

          const nama  = (berkasAsli.name || 'sampul').replace(/\.[^.]+$/, '') + '-pangkas.jpg';
          const hasil = new File([blob], nama, { type: 'image/jpeg', lastModified: Date.now() });

          const dt = new DataTransfer();
          dt.items.add(hasil);
          input.files = dt.files;

          tutup(false);
          lewati = true;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }, 'image/jpeg', 0.88);
      }

      input.addEventListener('change', (e) => {
        if (lewati) { lewati = false; return; }

        const berkas = input.files && input.files[0];
        if (!berkas) return;

        e.stopImmediatePropagation();

        if (!/^image\/(jpeg|png|webp)$/.test(berkas.type)) {
          input.value = '';
          return alert2('Format sampul harus JPG, PNG, atau WEBP.');
        }
        if (berkas.size > maksAsli) {
          input.value = '';
          return alert2('Ukuran foto terlalu besar (maksimal 15 MB). Pilih foto yang lebih kecil.');
        }

        buka(berkas);
      }, true);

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
        if (e.target === overlay) return tutup(true);

        const tombol = e.target.closest('[data-pf]');
        if (!tombol) return;

        const nama = tombol.dataset.pf;
        if (!cropper && nama !== 'batal') return;

        if (aksi[nama]) aksi[nama]();
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !overlay.hidden) tutup(true);
      });

      return true;
    }

    if (!mulai()) document.addEventListener('DOMContentLoaded', mulai);
  })();
</script>

@push('scripts')
<script>
  (function () {
    const input = document.getElementById('cover');
    const kotak = document.getElementById('coverKotak');
    const nama  = document.getElementById('coverNama');
    const pesan = document.getElementById('coverPesan');
    const awal  = kotak.innerHTML;
    const MAKS  = 4 * 1024 * 1024;

    function resetTampilan() {
      kotak.innerHTML = awal;
      nama.textContent = '';
    }

    function tolak(teks) {
      input.value = '';
      resetTampilan();
      pesan.textContent = teks;
    }

    input.addEventListener('change', () => {
      pesan.textContent = '';

      const f = input.files[0];
      if (!f) return resetTampilan();

      if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) return tolak('Format sampul harus JPG, PNG, atau WEBP.');
      if (f.size > MAKS) return tolak('Ukuran sampul maksimal 4 MB.');

      const img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      img.alt = 'Pratinjau sampul';

      kotak.innerHTML = '';
      kotak.appendChild(img);
      nama.textContent = f.name;
    });
  })();
</script>
@endpush