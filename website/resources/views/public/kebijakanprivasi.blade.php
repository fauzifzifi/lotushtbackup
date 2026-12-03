@extends('layouts.public')

@section('judul', 'Kebijakan Privasi')

@section('konten')
<main class="st">
  <header class="st-kepala">
    <h1 class="st-judul">Kebijakan Privasi</h1>
    <p class="st-sub">Terakhir diperbarui: 21 Oktober 2026</p>
  </header>

  <article class="st-kartu">
    <p>
      SMP Negeri 1 Loceret menghargai privasi setiap pengunjung website ini. Kebijakan ini menjelaskan data apa
      yang kami kumpulkan, untuk apa data itu digunakan, dan bagaimana kami menjaganya.
    </p>

    <h2>1. Data yang Kami Kumpulkan</h2>
    <ul>
      <li><strong>Data yang Anda kirim sendiri</strong>, yaitu nama, alamat email, dan isi pesan saat mengisi formulir pada halaman Kontak.</li>
      <li><strong>Data teknis dasar</strong>, seperti alamat IP, jenis peramban, dan halaman yang dikunjungi, yang tercatat otomatis pada log server.</li>
      <li><strong>Data akun pengelola</strong>, yaitu nama pengguna dan kata sandi terenkripsi, khusus bagi guru atau staf yang diberi akses admin.</li>
      <li><strong>Cookie sesi</strong>, yang diperlukan agar proses masuk (login) dan keamanan formulir dapat berjalan.</li>
    </ul>

    <h2>2. Tujuan Penggunaan Data</h2>
    <ul>
      <li>Menanggapi pertanyaan, saran, atau pengaduan yang Anda kirim melalui formulir Kontak.</li>
      <li>Mengelola konten website seperti berita, dokumentasi kegiatan, galeri, dan data sekolah.</li>
      <li>Menjaga keamanan website dan mencegah penyalahgunaan, termasuk pengiriman pesan berulang atau spam.</li>
      <li>Memahami penggunaan website secara umum untuk meningkatkan layanan informasi sekolah.</li>
    </ul>

    <h2>3. Pembagian Data kepada Pihak Lain</h2>
    <p>
      Kami tidak menjual, menyewakan, atau memperdagangkan data pribadi Anda. Data hanya dapat dibuka kepada pihak
      berwenang apabila diwajibkan oleh peraturan perundang-undangan yang berlaku di Indonesia.
    </p>

    <h2>4. Foto dan Dokumentasi Kegiatan</h2>
    <p>
      Website ini memuat foto dan dokumentasi kegiatan sekolah, termasuk kegiatan yang melibatkan peserta didik.
      Konten tersebut dipublikasikan untuk keperluan informasi dan pendidikan. Orang tua atau wali murid yang
      keberatan terhadap penayangan foto anaknya dapat meminta penghapusan melalui kontak resmi di bawah ini.
    </p>

    <h2>5. Keamanan Data</h2>
    <p>
      Kami menerapkan langkah pengamanan yang wajar, antara lain pembatasan akses ke halaman admin, penyimpanan
      kata sandi dalam bentuk terenkripsi, serta pembatasan jumlah percobaan masuk dan pengiriman formulir. Meski
      demikian, tidak ada sistem yang sepenuhnya bebas risiko, sehingga kami tidak dapat menjamin keamanan mutlak.
    </p>

    <h2>6. Penyimpanan Data</h2>
    <p>
      Data pesan dari formulir Kontak disimpan selama diperlukan untuk menindaklanjuti pesan tersebut, kemudian
      dihapus atau dianonimkan. Data akun pengelola disimpan selama akun tersebut masih aktif.
    </p>

    <h2>7. Hak Anda</h2>
    <p>
      Anda berhak meminta informasi mengenai data pribadi Anda yang kami simpan, meminta perbaikan, atau meminta
      penghapusan data tersebut sesuai ketentuan peraturan perlindungan data pribadi yang berlaku. Silakan
      hubungi kami melalui kontak di bawah ini.
    </p>

    <h2>8. Tautan ke Website Lain</h2>
    <p>
      Website ini dapat memuat tautan ke situs pihak lain, misalnya media sosial sekolah. Kami tidak bertanggung
      jawab atas praktik privasi atau isi situs-situs tersebut.
    </p>

    <h2>9. Perubahan Kebijakan</h2>
    <p>
      Kebijakan ini dapat diperbarui sewaktu-waktu. Perubahan berlaku sejak dipublikasikan pada halaman ini, dan
      tanggal pembaruan terakhir tercantum di bagian atas.
    </p>

    <h2>10. Hubungi Kami</h2>
    <p>
      SMP Negeri 1 Loceret<br>
      Jl. Raya Kediri - Nganjuk No.303, Loceret, Godean, Kec. Loceret, Kab. Nganjuk, Jawa Timur 64471<br>
      Email: <a href="mailto:smpn1loceret84@gmail.com">smpn1loceret84@gmail.com</a><br>
      Telepon: +62 857 3222 2727 / +62 822 3367 1706<br>
      Jam layanan: Senin - Sabtu, 07:00 - 15:30 WIB
    </p>

    <div class="st-catatan">
      Lihat juga <a href="{{ route('syarat-ketentuan') }}">Syarat &amp; Ketentuan</a> penggunaan website ini.
    </div>
  </article>
</main>
@endsection