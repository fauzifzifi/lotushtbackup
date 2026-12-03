@extends('layouts.auth')

@section('judul', 'Lupa Password')

@section('konten')
@php
    $emailError = $errors->has('email');
@endphp

<section class="login-card">
  <h1>Lupa Password?</h1>
  <p class="login-sub">Masukkan alamat email akun Anda. Kami akan mengirimkan tautan verifikasi untuk membuat kata sandi baru.</p>

  {{-- Pesan Status Berhasil --}}
  @if (session('status'))
    <div class="alert-success" role="alert">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      <div>
        <strong>Email Terkirim!</strong>
        <p>{{ session('status') }}</p>
      </div>
    </div>
  @endif

  {{-- Pesan Error Validasi / Pengiriman --}}
  @if ($emailError)
    <div class="alert-error" role="alert">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
      <div>
        <strong>Permintaan Tidak Dapat Diproses</strong>
        <p>{{ $errors->first('email') }}</p>
      </div>
    </div>
  @endif

  <form method="POST" action="{{ route('password.email') }}" novalidate>
    @csrf

    {{-- ALAMAT EMAIL --}}
    <div class="field {{ $emailError ? 'is-error' : '' }}">
      <label for="email">Alamat Email <span class="req">*</span></label>
      <div class="input-wrap">
        <svg class="ic ic-left" viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               placeholder="Masukkan alamat email akun" autocomplete="email" autofocus required>
        @if ($emailError)
          <svg class="ic ic-err" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
        @endif
      </div>
      @if ($emailError)
        <p class="field-msg">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
          {{ $errors->first('email') }}
        </p>
      @endif
    </div>

    <button type="submit" class="btn-masuk" style="margin-top: 12px;">
      KIRIM TAUTAN RESET
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
    </button>

    <div style="text-align: center; margin-top: 24px;">
      <a href="{{ route('login') }}" class="link-lupa" style="text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
        Kembali ke Halaman Masuk
      </a>
    </div>
  </form>
</section>
@endsection

@push('scripts')
<script>
  function bersihkanError() {
    const elemen = document.querySelectorAll('.alert-error, .alert-success, .field-msg, .ic-err');
    elemen.forEach(el => el.classList.add('memudar'));
    document.querySelectorAll('.field.is-error').forEach(el => el.classList.remove('is-error'));
    setTimeout(() => elemen.forEach(el => el.remove()), 400);
  }

  if (document.querySelector('.alert-error')) {
    setTimeout(bersihkanError, 5000);
  }

  document.querySelectorAll('#email').forEach(input => {
    input.addEventListener('input', bersihkanError);
  });
</script>
@endpush

