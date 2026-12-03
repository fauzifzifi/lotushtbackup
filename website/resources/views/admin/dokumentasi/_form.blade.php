@php
    $fotoAwal = $dokumentasi?->foto_url;
@endphp

<div class="form-sempit">
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="form-kartu" id="formDokumentasi" novalidate>
  @csrf
  @if (!empty($method))
    @method($method)
  @endif

  {{-- JUDUL --}}
  <div class="f-grup">
    <label for="judul" class="f-label">Judul Kegiatan <span class="req">*</span></label>
    <input type="text" id="judul" name="judul"
           class="f-input f-isi {{ $errors->has('judul') ? 'is-error' : '' }}"
           value="{{ old('judul', $dokumentasi?->judul) }}"
           placeholder="Contoh: Upacara Peringatan HUT Kemerdekaan RI Ke-81"
           maxlength="150" autocomplete="off">
    @error('judul')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  {{-- TANGGAL & KATEGORI --}}
  <div class="f-baris">
    <div class="f-grup">
      <label for="tanggal" class="f-label">Tanggal Pelaksanaan <span class="req">*</span></label>
      <input type="date" id="tanggal" name="tanggal"
             class="f-input f-isi {{ $errors->has('tanggal') ? 'is-error' : '' }}"
             value="{{ old('tanggal', $dokumentasi?->tanggal?->format('Y-m-d')) }}"
             max="{{ now()->format('Y-m-d') }}">
      @error('tanggal')
        <p class="f-error">{{ $message }}</p>
      @enderror
    </div>

    <div class="f-grup">
      <label for="kategori" class="f-label">Kategori Kegiatan <span class="req">*</span></label>
      <select id="kategori" name="kategori" class="f-input f-isi {{ $errors->has('kategori') ? 'is-error' : '' }}">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategori as $slug => $k)
          <option value="{{ $slug }}" @selected(old('kategori', $dokumentasi?->kategori) === $slug)>{{ $k['label'] }}</option>
        @endforeach
      </select>
      @error('kategori')
        <p class="f-error">{{ $message }}</p>
      @enderror
    </div>
  </div>

  {{-- FOTO --}}
  <div class="f-grup">
    <span class="f-label">Foto Dokumentasi @if (!$dokumentasi)<span class="req">*</span>@endif</span>

    <label for="foto" class="dropzone {{ $errors->has('foto') ? 'is-error' : '' }}" id="dropzone">
      <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="sr-only">

      <div class="dz-kosong" id="dzKosong" @if ($fotoAwal) hidden @endif>
        <span class="dz-ikon">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 5h6"/><path d="M19 2v6"/><path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/><circle cx="9" cy="9" r="2"/></svg>
        </span>
        <strong>Klik atau seret foto ke sini</strong>
        <small>Foto akan dipotong ke ukuran kartu 16:9 (JPG, PNG, maks. 5 MB)</small>
      </div>

      <div class="dz-pratinjau" id="dzPratinjau" @if (!$fotoAwal) hidden @endif>
        <img id="dzGambar" @if ($fotoAwal) src="{{ $fotoAwal }}" @endif alt="Pratinjau foto">
        <span class="dz-nama" id="dzNama">{{ $fotoAwal ? 'Foto saat ini' : '' }}</span>
        <small>Klik atau seret foto lain untuk mengganti</small>
      </div>
    </label>

    <p class="f-error" id="fotoPesan">{{ $errors->first('foto') }}</p>
  </div>

  {{-- DESKRIPSI --}}
  <div class="f-grup">
    <div class="f-label-baris">
      <label for="deskripsi" class="f-label">Deskripsi Singkat Kegiatan</label>
      <span class="f-hitung" id="deskripsiHitung">0 / 1.000 karakter</span>
    </div>
    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
              class="f-input f-isi f-area {{ $errors->has('deskripsi') ? 'is-error' : '' }}"
              placeholder="Tulis ringkasan kegiatan, tempat, dan peserta yang terlibat...">{{ old('deskripsi', $dokumentasi?->deskripsi) }}</textarea>
    @error('deskripsi')
      <p class="f-error">{{ $message }}</p>
    @enderror
  </div>

  <div class="f-aksi">
    <a href="{{ route('admin.dokumentasi.index') }}" class="btn-batal">Batal</a>
    <button type="submit" class="btn-simpan">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"/><path d="M7 3v4a1 1 0 0 0 1 1h7"/></svg>
      <span class="btn-teks">{{ $teksSimpan }}</span>
    </button>
  </div>
</form>

<div class="crop-overlay" id="cropOverlay" hidden>
  <section class="crop-dialog" role="dialog" aria-modal="true" aria-labelledby="cropJudul">
    <div class="crop-header">
      <div>
        <h2 id="cropJudul">Sesuaikan Foto Dokumentasi</h2>
        <p>Geser foto di dalam bingkai atau gunakan tombol zoom. Bagian di dalam bingkai yang akan tampil di galeri.</p>
      </div>
      <button type="button" class="crop-tutup" id="tutupCrop" aria-label="Tutup">×</button>
    </div>
    <div class="crop-area" id="cropArea">
      <canvas id="cropCanvas" width="1200" height="800" aria-label="Pratinjau dan bingkai potongan foto 16 banding 9"></canvas>
    </div>
    <div class="crop-tools" aria-label="Pengaturan foto">
      <button type="button" id="perkecilCrop">− Perkecil</button>
      <button type="button" id="perbesarCrop">+ Perbesar</button>
      <button type="button" id="putarKiriCrop">↶ Putar</button>
      <button type="button" id="putarKananCrop">↷ Putar</button>
      <button type="button" id="resetCrop">Atur Ulang</button>
    </div>
    <div class="crop-aksi">
      <button type="button" class="crop-batal" id="batalCrop">Batal</button>
      <button type="button" class="crop-terapkan" id="terapkanCrop">Gunakan Foto</button>
    </div>
  </section>
</div>
</div>

@push('scripts')
<script>
  (function () {
    const MAKS = 5 * 1024 * 1024;

    const form      = document.getElementById('formDokumentasi');
    const input     = document.getElementById('foto');
    const zona      = document.getElementById('dropzone');
    const kosong    = document.getElementById('dzKosong');
    const pratinjau = document.getElementById('dzPratinjau');
    const gambar    = document.getElementById('dzGambar');
    const nama      = document.getElementById('dzNama');
    const pesan     = document.getElementById('fotoPesan');
    const overlay   = document.getElementById('cropOverlay');
    const areaCrop  = document.getElementById('cropArea');
    const canvas    = document.getElementById('cropCanvas');
    const tombolPakai = document.getElementById('terapkanCrop');
    const konteks   = canvas.getContext('2d');
    const kotakCrop = { x: 60, y: 96.25, width: 1080, height: 607.5 };

    const srcAwal  = gambar.getAttribute('src') || '';
    const namaAwal = nama.textContent;
    let urlPratinjau = null;
    let urlSumber = null;
    let fileTerpilih = null;
    let gambarSumber = null;
    let zoom = 1;
    let zoomAwal = 1;
    let rotasi = 0;
    let geserX = 0;
    let geserY = 0;
    let pointer = null;

    function pulihkanFoto() {
      input.value = '';
      fileTerpilih = null;
      if (urlPratinjau) {
        URL.revokeObjectURL(urlPratinjau);
        urlPratinjau = null;
      }
      if (srcAwal) {
        gambar.src = srcAwal;
        nama.textContent = namaAwal;
        kosong.hidden = true;
        pratinjau.hidden = false;
      } else {
        gambar.removeAttribute('src');
        nama.textContent = '';
        kosong.hidden = false;
        pratinjau.hidden = true;
      }
    }

    function periksa(file) {
      if (!['image/jpeg', 'image/png'].includes(file.type)) return 'Format foto harus JPG, JPEG, atau PNG.';
      if (file.size > MAKS) return 'Ukuran foto maksimal 5 MB.';
      return '';
    }

    function renderCrop() {
      if (!gambarSumber || !konteks) return;
      const putarSamping = Math.abs(rotasi % 180) === 90;
      const lebarPutar = putarSamping ? gambarSumber.naturalHeight : gambarSumber.naturalWidth;
      const tinggiPutar = putarSamping ? gambarSumber.naturalWidth : gambarSumber.naturalHeight;
      const skala = Math.max(kotakCrop.width / lebarPutar, kotakCrop.height / tinggiPutar) * zoom;
      const gambarLebar = gambarSumber.naturalWidth * skala;
      const gambarTinggi = gambarSumber.naturalHeight * skala;
      const lebarPutarTampil = lebarPutar * skala;
      const tinggiPutarTampil = tinggiPutar * skala;
      geserX = Math.max(-(lebarPutarTampil - kotakCrop.width) / 2,
        Math.min((lebarPutarTampil - kotakCrop.width) / 2, geserX));
      geserY = Math.max(-(tinggiPutarTampil - kotakCrop.height) / 2,
        Math.min((tinggiPutarTampil - kotakCrop.height) / 2, geserY));
      const tengahX = kotakCrop.x + kotakCrop.width / 2 + geserX;
      const tengahY = kotakCrop.y + kotakCrop.height / 2 + geserY;

      konteks.clearRect(0, 0, canvas.width, canvas.height);
      konteks.fillStyle = '#080d16';
      konteks.fillRect(0, 0, canvas.width, canvas.height);
      konteks.save();
      konteks.translate(tengahX, tengahY);
      konteks.rotate(rotasi * Math.PI / 180);
      konteks.drawImage(gambarSumber, -gambarLebar / 2, -gambarTinggi / 2, gambarLebar, gambarTinggi);
      konteks.restore();

      konteks.fillStyle = 'rgba(3, 9, 18, 0.58)';
      konteks.fillRect(0, 0, canvas.width, kotakCrop.y);
      konteks.fillRect(0, kotakCrop.y + kotakCrop.height, canvas.width, canvas.height - kotakCrop.y - kotakCrop.height);
      konteks.fillRect(0, kotakCrop.y, kotakCrop.x, kotakCrop.height);
      konteks.fillRect(kotakCrop.x + kotakCrop.width, kotakCrop.y,
        canvas.width - kotakCrop.x - kotakCrop.width, kotakCrop.height);

      konteks.strokeStyle = '#42a5f5';
      konteks.lineWidth = 3;
      konteks.strokeRect(kotakCrop.x, kotakCrop.y, kotakCrop.width, kotakCrop.height);
      konteks.fillStyle = '#42a5f5';
      [
        [kotakCrop.x, kotakCrop.y],
        [kotakCrop.x + kotakCrop.width, kotakCrop.y],
        [kotakCrop.x, kotakCrop.y + kotakCrop.height],
        [kotakCrop.x + kotakCrop.width, kotakCrop.y + kotakCrop.height],
      ].forEach(function (titik) {
        konteks.fillRect(titik[0] - 6, titik[1] - 6, 12, 12);
      });
    }

    function perbaruiZoom(nilai) {
      zoom = Math.max(1, Math.min(4, zoom + nilai));
      renderCrop();
    }

    function putarFoto(derajat) {
      rotasi = (rotasi + derajat + 360) % 360;
      geserX = 0;
      geserY = 0;
      renderCrop();
    }

    function aturUlangCrop() {
      zoom = zoomAwal;
      rotasi = 0;
      geserX = 0;
      geserY = 0;
      renderCrop();
    }

    function mulaiCrop(file) {
      pesan.textContent = '';
      zona.classList.remove('is-error');
      const salah = periksa(file);
      if (salah) {
        pulihkanFoto();
        pesan.textContent = salah;
        zona.classList.add('is-error');
        return;
      }

      if (urlSumber) URL.revokeObjectURL(urlSumber);
      urlSumber = URL.createObjectURL(file);
      gambarSumber = new Image();
      gambarSumber.onload = function () {
        const skalaCrop = Math.max(
          kotakCrop.width / gambarSumber.naturalWidth,
          kotakCrop.height / gambarSumber.naturalHeight
        );
        const skalaArea = Math.max(
          canvas.width / gambarSumber.naturalWidth,
          canvas.height / gambarSumber.naturalHeight
        );
        zoomAwal = Math.max(1, skalaArea / skalaCrop);
        zoom = zoomAwal;
        rotasi = 0;
        geserX = 0;
        geserY = 0;
        renderCrop();
        overlay.hidden = false;
        document.getElementById('batalCrop').focus();
      };
      gambarSumber.onerror = function () {
        if (urlSumber) {
          URL.revokeObjectURL(urlSumber);
          urlSumber = null;
        }
        pulihkanFoto();
        pesan.textContent = 'Foto tidak dapat dibuka. Silakan pilih file gambar lain.';
        zona.classList.add('is-error');
      };
      gambarSumber.src = urlSumber;
    }

    input.addEventListener('change', function () {
      const file = input.files[0];
      if (file) mulaiCrop(file);
      else pulihkanFoto();
    });

    document.getElementById('perkecilCrop').addEventListener('click', function () { perbaruiZoom(-0.15); });
    document.getElementById('perbesarCrop').addEventListener('click', function () { perbaruiZoom(0.15); });
    document.getElementById('putarKiriCrop').addEventListener('click', function () { putarFoto(-90); });
    document.getElementById('putarKananCrop').addEventListener('click', function () { putarFoto(90); });
    document.getElementById('resetCrop').addEventListener('click', aturUlangCrop);

    areaCrop.addEventListener('pointerdown', function (event) {
      pointer = { x: event.clientX, y: event.clientY };
      areaCrop.setPointerCapture(event.pointerId);
      areaCrop.classList.add('is-dragging');
    });
    areaCrop.addEventListener('pointermove', function (event) {
      if (!pointer) return;
      const batasCanvas = canvas.getBoundingClientRect();
      geserX += (event.clientX - pointer.x) * canvas.width / batasCanvas.width;
      geserY += (event.clientY - pointer.y) * canvas.height / batasCanvas.height;
      pointer = { x: event.clientX, y: event.clientY };
      renderCrop();
    });
    function akhirGeser() {
      pointer = null;
      areaCrop.classList.remove('is-dragging');
    }
    areaCrop.addEventListener('pointerup', akhirGeser);
    areaCrop.addEventListener('pointercancel', akhirGeser);

    function tutupCrop() {
      overlay.hidden = true;
      if (urlSumber) {
        URL.revokeObjectURL(urlSumber);
        urlSumber = null;
      }
      gambarSumber = null;
      areaCrop.classList.remove('is-dragging');
      pointer = null;
      pulihkanFoto();
    }
    document.getElementById('batalCrop').addEventListener('click', tutupCrop);
    document.getElementById('tutupCrop').addEventListener('click', tutupCrop);
    overlay.addEventListener('click', function (event) {
      if (event.target === overlay) tutupCrop();
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !overlay.hidden) tutupCrop();
    });

    tombolPakai.addEventListener('click', function () {
      tombolPakai.disabled = true;
      const hasilCrop = document.createElement('canvas');
      hasilCrop.width = 1200;
      hasilCrop.height = 675;
      const konteksHasil = hasilCrop.getContext('2d');
      const skalaOutput = hasilCrop.width / kotakCrop.width;
      const putarSamping = Math.abs(rotasi % 180) === 90;
      const lebarPutar = putarSamping ? gambarSumber.naturalHeight : gambarSumber.naturalWidth;
      const tinggiPutar = putarSamping ? gambarSumber.naturalWidth : gambarSumber.naturalHeight;
      const skalaGambar = Math.max(kotakCrop.width / lebarPutar, kotakCrop.height / tinggiPutar) * zoom;
      konteksHasil.translate(hasilCrop.width / 2 + geserX * skalaOutput,
        hasilCrop.height / 2 + geserY * skalaOutput);
      konteksHasil.rotate(rotasi * Math.PI / 180);
      konteksHasil.drawImage(gambarSumber,
        -gambarSumber.naturalWidth * skalaGambar * skalaOutput / 2,
        -gambarSumber.naturalHeight * skalaGambar * skalaOutput / 2,
        gambarSumber.naturalWidth * skalaGambar * skalaOutput,
        gambarSumber.naturalHeight * skalaGambar * skalaOutput);
      hasilCrop.toBlob(function (blob) {
        tombolPakai.disabled = false;
        if (!blob) {
          pesan.textContent = 'Foto gagal diproses. Silakan coba lagi.';
          return;
        }
        if (blob.size > MAKS) {
          pesan.textContent = 'Hasil crop melebihi batas 5 MB. Kurangi zoom atau pilih foto lain.';
          return;
        }

        const namaFile = (input.files[0]?.name || 'dokumentasi').replace(/\.[^.]+$/, '') + '-crop.jpg';
        fileTerpilih = new File([blob], namaFile, { type: 'image/jpeg' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(fileTerpilih);
        input.files = dataTransfer.files;

        if (urlPratinjau) URL.revokeObjectURL(urlPratinjau);
        urlPratinjau = URL.createObjectURL(blob);
        gambar.src = urlPratinjau;
        nama.textContent = namaFile + ' (' + (blob.size / 1024 / 1024).toFixed(2) + ' MB)';
        kosong.hidden = true;
        pratinjau.hidden = false;
        overlay.hidden = true;
        if (urlSumber) {
          URL.revokeObjectURL(urlSumber);
          urlSumber = null;
        }
        gambarSumber = null;
      }, 'image/jpeg', 0.9);
    });

    // Seret & lepas
    ['dragenter', 'dragover'].forEach(function (ev) {
      zona.addEventListener(ev, function (e) { e.preventDefault(); zona.classList.add('is-drag'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
      zona.addEventListener(ev, function (e) { e.preventDefault(); zona.classList.remove('is-drag'); });
    });
    zona.addEventListener('drop', function (e) {
      const files = e.dataTransfer.files;
      if (!files.length) return;

      // Ambil satu file saja, karena form ini hanya menerima satu foto
      const dt = new DataTransfer();
      dt.items.add(files[0]);
      input.files = dt.files;
      mulaiCrop(files[0]);
    });

    // Penghitung karakter deskripsi
    const area   = document.getElementById('deskripsi');
    const hitung = document.getElementById('deskripsiHitung');
    function perbaruiHitung() {
      hitung.textContent = area.value.length.toLocaleString('id-ID') + ' / 1.000 karakter';
    }
    area.addEventListener('input', perbaruiHitung);
    perbaruiHitung();

    // Cegah klik ganda saat foto sedang diunggah
    form.addEventListener('submit', function (event) {
      if (input.files.length && !fileTerpilih) {
        event.preventDefault();
        pesan.textContent = 'Selesaikan pemotongan foto sebelum menyimpan.';
        return;
      }
      const tombol = form.querySelector('.btn-simpan');
      tombol.disabled = true;
      tombol.querySelector('.btn-teks').textContent = 'Menyimpan...';
    });
  })();
</script>
@endpush