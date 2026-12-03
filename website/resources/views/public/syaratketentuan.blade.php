@extends('layouts.public')

@section('judul', 'Syarat & Ketentuan')

@section('konten')
<main class="st">
  <header class="st-kepala">
    <h1 class="st-judul">Syarat &amp; Ketentuan</h1>
    <p class="st-sub">Terakhir diperbarui: 21 Oktober 2026</p>
  </header>

  <article class="st-kartu">
    <p>
      Dengan mengakses dan menggunakan website SMP Negeri 1 Loceret, Anda dianggap telah membaca, memahami, dan
      menyetujui syarat dan ketentuan berikut. Apabila Anda tidak setuju, mohon untuk tidak menggunakan website ini.
    </p>

    <h2>1. Tujuan Website</h2>
    <p>
      Website ini adalah media informasi resmi SMP Negeri 1 Loceret yang memuat profil sekolah, informasi
      akademik, dokumentasi kegiatan, galeri, serta sarana komunikasi dengan pihak sekolah.
    </p>

    <h2>2. Penggunaan yang Diperbolehkan</h2>
    <p>Anda setuju untuk menggunakan website ini secara wajar dan tidak melakukan hal-hal berikut:</p>
    <ul>
      <li>mengirim pesan yang berisi ujaran kebencian, ancaman, pornografi, SARA, atau informasi palsu;</li>
      <li>mengirim pesan berulang, iklan, atau spam melalui formulir Kontak;</li>
      <li>mencoba masuk ke halaman admin tanpa izin, mengganggu server, atau mengeksploitasi celah keamanan;</li>
      <li>mengambil data secara massal dengan alat otomatis tanpa izin tertulis dari sekolah.</li>
    </ul>

    <h2>3. Akun Pengelola</h2>
    <p>
      Akses ke halaman admin hanya diberikan kepada guru atau staf yang ditunjuk sekolah. Pemilik akun wajib
      menjaga kerahasiaan kata sandi dan bertanggung jawab atas seluruh aktivitas yang dilakukan melalui akunnya.
      Sekolah berhak menonaktifkan akun yang disalahgunakan.
    </p>

    <h2>4. Hak Kekayaan Intelektual</h2>
    <p>
      Teks, logo, foto, dan materi lain di website ini merupakan milik SMP Negeri 1 Loceret atau digunakan dengan
      izin pemiliknya. Anda boleh membagikan tautan halaman dan mengutip sebagian informasi untuk keperluan
      nonkomersial dengan menyebutkan sumbernya. Penggandaan, perubahan, atau penggunaan komersial tanpa izin
      tertulis dari sekolah tidak diperbolehkan.
    </p>

    <h2>5. Keakuratan Informasi</h2>
    <p>
      Kami berupaya menyajikan informasi yang benar dan terbaru, namun kami tidak menjamin bahwa seluruh isi
      website bebas dari kekeliruan atau selalu mutakhir. Untuk informasi yang bersifat penting dan mengikat,
      seperti jadwal, pendaftaran, atau pengumuman resmi, silakan konfirmasi langsung ke pihak sekolah.
    </p>

    <h2>6. Tautan ke Pihak Ketiga</h2>
    <p>
      Website ini dapat memuat tautan ke situs lain. Tautan tersebut disediakan untuk kemudahan Anda, dan sekolah
      tidak bertanggung jawab atas isi maupun kebijakan situs pihak ketiga.
    </p>

    <h2>7. Batasan Tanggung Jawab</h2>
    <p>
      Website ini disediakan sebagaimana adanya. Sekolah tidak bertanggung jawab atas kerugian yang timbul akibat
      gangguan akses, kehilangan data, atau penggunaan informasi dari website ini, sejauh diizinkan oleh hukum.
    </p>

    <h2>8. Perubahan Ketentuan</h2>
    <p>
      Sekolah dapat mengubah syarat dan ketentuan ini sewaktu-waktu. Penggunaan website setelah perubahan
      dipublikasikan berarti Anda menerima ketentuan yang baru.
    </p>

    <h2>9. Hukum yang Berlaku</h2>
    <p>
      Syarat dan ketentuan ini diatur menurut hukum Republik Indonesia. Perselisihan yang mungkin timbul akan
      diupayakan diselesaikan secara musyawarah terlebih dahulu.
    </p>

    <h2>10. Kontak</h2>
    <p>
      Pertanyaan mengenai ketentuan ini dapat disampaikan melalui
      <a href="{{ route('kontak') }}">halaman Kontak</a> atau email
      <a href="mailto:smpn1loceret84@gmail.com">smpn1loceret84@gmail.com</a>.
    </p>

    <div class="st-catatan">
      Lihat juga <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a> kami.
    </div>
  </article>
</main>
@endsection