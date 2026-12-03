@extends('layouts.admin')

@section('judul', $album->exists ? 'Edit Album' : 'Tambah Album')

@section('konten')
<div class="fa-kepala">
  <h1>{{ $album->exists ? 'Edit Album' : 'Tambah Album Baru' }}</h1>
  <p>Album yang disimpan di sini akan tampil di halaman galeri publik.</p>
</div>

<form method="POST"
      action="{{ $album->exists ? route('admin.galeri.update', $album) : route('admin.galeri.store') }}"
      enctype="multipart/form-data" class="fa-kartu">
  @csrf
  @if ($album->exists) @method('PUT') @endif

  <div class="fa-baris">
    <label for="judul">Judul Album</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $album->judul) }}" maxlength="150" required>
    @error('judul') <div class="fa-error">{{ $message }}</div> @enderror
  </div>

  <div class="fa-baris fa-dua">
    <div>
      <label for="kategori">Kategori</label>
      <select id="kategori" name="kategori" required>
        <option value="">Pilih kategori</option>
        @foreach ($daftarKategori as $k)
          <option value="{{ $k }}" @selected(old('kategori', $album->kategori) === $k)>{{ $k }}</option>
        @endforeach
      </select>
      @error('kategori') <div class="fa-error">{{ $message }}</div> @enderror
    </div>
    <div>
      <label for="tipe">Jenis Album</label>
      <select id="tipe" name="tipe" required>
        @foreach ($daftarTipe as $nilai => $label)
          <option value="{{ $nilai }}" @selected(old('tipe', $album->tipe ?: 'foto') === $nilai)>{{ $label }}</option>
        @endforeach
      </select>
      @error('tipe') <div class="fa-error">{{ $message }}</div> @enderror
    </div>
  </div>

  <div class="fa-baris">
    <label for="tanggal">Tanggal Kegiatan</label>
    <input type="date" id="tanggal" name="tanggal"
           value="{{ old('tanggal', $album->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    @error('tanggal') <div class="fa-error">{{ $message }}</div> @enderror
  </div>

  <div class="fa-baris">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $album->deskripsi) }}</textarea>
    @error('deskripsi') <div class="fa-error">{{ $message }}</div> @enderror
  </div>

  <div class="fa-baris">
    <label for="cover">Foto Sampul</label>
    <div id="coverPratinjau">
    @if ($album->cover)
      <img src="{{ asset('storage/' . $album->cover) }}" alt="Sampul saat ini" class="fa-cover">
    @endif
    </div>
    <label for="cover" class="fa-pilih">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2"/></svg>
      Pilih dan Sesuaikan Foto
    </label>
    <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp" class="fa-file">
    <span class="fa-nama" id="coverNama"></span>
    <div class="fa-bantu">Format JPG, PNG, atau WEBP. Hasil potongan disimpan dengan bingkai galeri (maksimal 4 MB).{{ $album->exists ? ' Kosongkan jika tidak ingin mengganti.' : '' }}</div>
    @error('cover') <div class="fa-error">{{ $message }}</div> @enderror
  </div>

  <div class="fa-baris" id="barisVideo">
    <label for="url_video">Tautan Video (YouTube)</label>
    <input type="url" id="url_video" name="url_video" value="{{ old('url_video', $album->url_video) }}"
           placeholder="https://www.youtube.com/watch?v=...">
    <div class="fa-bantu">Untuk Koleksi Video. Jika sampul kosong, thumbnail diambil otomatis dari YouTube.</div>
    @error('url_video') <div class="fa-error">{{ $message }}</div> @enderror
  </div>

  <div class="fa-aksi">
    <button type="submit" class="btn btn-primer">{{ $album->exists ? 'Simpan Perubahan' : 'Simpan Album' }}</button>
    <a href="{{ route('admin.galeri.index') }}" class="fa-batal">Batal</a>
  </div>
</form>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<div class="fa-crop-latar" id="cropLatar" hidden role="dialog" aria-modal="true" aria-labelledby="cropJudul">
  <div class="fa-crop-kotak">
    <div class="fa-crop-kepala">
      <h2 id="cropJudul">Sesuaikan Foto Sampul</h2>
      <p>Geser foto di dalam bingkai atau gunakan tombol zoom. Bagian di dalam bingkai yang akan tampil di galeri.</p>
    </div>
    <div class="fa-crop-area"><img id="cropGambar" alt="Foto sampul yang akan dipotong"></div>
    <div class="fa-crop-alat">
      <button type="button" data-crop="perkecil">− Perkecil</button>
      <button type="button" data-crop="perbesar">+ Perbesar</button>
      <button type="button" data-crop="kiri">↶ Putar</button>
      <button type="button" data-crop="kanan">↷ Putar</button>
      <button type="button" data-crop="reset">Atur Ulang</button>
    </div>
    <div class="fa-crop-aksi">
      <button type="button" class="fa-crop-batal" data-crop="batal">Batal</button>
      <button type="button" class="fa-crop-terapkan" data-crop="terapkan">Gunakan Foto</button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
  (function () {
    var tipe = document.getElementById('tipe');
    var baris = document.getElementById('barisVideo');
    function atur() { baris.style.display = tipe.value === 'video' ? '' : 'none'; }
    tipe.addEventListener('change', atur);
    atur();

    var input = document.getElementById('cover');
    var pratinjau = document.getElementById('coverPratinjau');
    var nama = document.getElementById('coverNama');
    var latar = document.getElementById('cropLatar');
    var gambar = document.getElementById('cropGambar');
    var tombolTerapkan = latar.querySelector('[data-crop="terapkan"]');
    var cropper = null;
    var urlSumber = null;
    var urlPratinjau = null;
    var berkasSumber = null;
    var isiPratinjauAwal = pratinjau.innerHTML;
    var ukuranMaksimalSumber = 15 * 1024 * 1024;
    var ukuranHasil = { width: 1300, height: 900 };

    function kosongkanPilihan() {
      input.value = '';
      nama.textContent = '';
      if (urlPratinjau) { URL.revokeObjectURL(urlPratinjau); urlPratinjau = null; }
      pratinjau.innerHTML = isiPratinjauAwal;
    }

    function tutupCropper(kosongkan) {
      latar.hidden = true;
      document.body.classList.remove('fa-crop-terbuka');
      if (cropper) { cropper.destroy(); cropper = null; }
      if (urlSumber) { URL.revokeObjectURL(urlSumber); urlSumber = null; }
      gambar.removeAttribute('src');
      if (kosongkan) kosongkanPilihan();
    }

    function bukaCropper(berkas) {
      if (!window.Cropper) {
        alert('Fitur pemotong foto belum dapat dimuat. Periksa koneksi internet lalu coba lagi.');
        kosongkanPilihan();
        return;
      }
      berkasSumber = berkas;
      urlSumber = URL.createObjectURL(berkas);
      gambar.src = urlSumber;
      latar.hidden = false;
      document.body.classList.add('fa-crop-terbuka');
      cropper = new Cropper(gambar, {
        aspectRatio: ukuranHasil.width / ukuranHasil.height,
        viewMode: 1,
        dragMode: 'move',
        autoCropArea: 1,
        background: false,
        responsive: true,
        toggleDragModeOnDblclick: false
      });
    }

    input.addEventListener('change', function () {
      var berkas = input.files && input.files[0];
      if (!berkas) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(berkas.type)) {
        alert('Format foto harus JPG, PNG, atau WEBP.');
        kosongkanPilihan();
        return;
      }
      if (berkas.size > ukuranMaksimalSumber) {
        alert('Ukuran foto asli maksimal 15 MB. Pilih foto yang lebih kecil.');
        kosongkanPilihan();
        return;
      }
      bukaCropper(berkas);
    });

    latar.addEventListener('click', function (event) {
      if (event.target === latar) { tutupCropper(true); return; }
      var tombol = event.target.closest('[data-crop]');
      if (!tombol) return;
      if (tombol.dataset.crop === 'batal') { tutupCropper(true); return; }
      if (!cropper) return;
      switch (tombol.dataset.crop) {
        case 'perkecil': cropper.zoom(-0.1); break;
        case 'perbesar': cropper.zoom(0.1); break;
        case 'kiri': cropper.rotate(-90); break;
        case 'kanan': cropper.rotate(90); break;
        case 'reset': cropper.reset(); break;
        case 'terapkan':
          tombolTerapkan.disabled = true;
          var kanvas = cropper.getCroppedCanvas({
            width: ukuranHasil.width,
            height: ukuranHasil.height,
            fillColor: '#fff',
            imageSmoothingQuality: 'high'
          });
          if (!kanvas) {
            tombolTerapkan.disabled = false;
            alert('Foto tidak dapat diproses. Coba pilih foto lain.');
            return;
          }
          kanvas.toBlob(function (blob) {
            tombolTerapkan.disabled = false;
            if (!blob) {
              alert('Foto tidak dapat diproses. Coba pilih foto lain.');
              return;
            }
            var namaBerkas = (berkasSumber.name || 'sampul').replace(/\.[^.]+$/, '') + '-crop.jpg';
            var hasil = new File([blob], namaBerkas, { type: 'image/jpeg', lastModified: Date.now() });
            var transfer = new DataTransfer();
            transfer.items.add(hasil);
            input.files = transfer.files;
            if (urlPratinjau) URL.revokeObjectURL(urlPratinjau);
            urlPratinjau = URL.createObjectURL(hasil);
            pratinjau.innerHTML = '';
            var img = document.createElement('img');
            img.src = urlPratinjau;
            img.alt = 'Pratinjau foto sampul yang sudah disesuaikan';
            img.className = 'fa-cover';
            pratinjau.appendChild(img);
            nama.textContent = hasil.name;
            tutupCropper(false);
          }, 'image/jpeg', 0.88);
          break;
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !latar.hidden) tutupCropper(true);
    });
  })();
</script>
@endsection