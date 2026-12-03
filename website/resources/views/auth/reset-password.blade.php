@extends('layouts.auth')

@section('judul', 'Reset Password')

@section('konten')
@php
    $emailError = $errors->has('email');
    $passError  = $errors->has('password');
@endphp

<section class="login-card">
  <h1>Buat Password Baru</h1>
  <p class="login-sub">Silakan buat password baru yang kuat untuk mengamankan akun Sistem Informasi Anda.</p>

  {{-- Pesan Error Validasi --}}
  @if ($errors->any())
    <div class="alert-error" role="alert">
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
      <div>
        <strong>Gagal Memperbarui Password:</strong>
        <p>
          @if ($errors->has('email'))
            {{ $errors->first('email') }}
          @elseif ($errors->has('password'))
            {{ $errors->first('password') }}
          @elseif ($errors->has('token'))
            {{ $errors->first('token') }}
          @else
            Silakan periksa kembali formulir di bawah ini.
          @endif
        </p>
      </div>
    </div>
  @endif

  <form method="POST" action="{{ route('password.update') }}" novalidate>
    @csrf

    {{-- Token reset password rahasia --}}
    <input type="hidden" name="token" value="{{ $token }}">

    {{-- ALAMAT EMAIL --}}
    <div class="field {{ $emailError ? 'is-error' : '' }}">
      <label for="email">Alamat Email <span class="req">*</span></label>
      <div class="input-wrap">
        <svg class="ic ic-left" viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
               placeholder="Masukkan alamat email akun" autocomplete="email" required>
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

    {{-- PASSWORD BARU --}}
    <div class="field {{ $passError ? 'is-error' : '' }}">
      <label for="password">Password Baru <span class="req">*</span></label>
      <div class="input-wrap">
        <svg class="ic ic-left" viewBox="0 0 24 24" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <input type="password" id="password" name="password"
               placeholder="Minimal 8 karakter" autocomplete="new-password" autofocus required>
        <button type="button" class="toggle-pass" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false">
          <svg class="ic icon-eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg class="ic icon-eye-off" viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11.4 11.4 0 0 1 12 5c7 0 10 7 10 7a15.7 15.7 0 0 1-4 5.1"/><path d="M6.6 6.6C3.6 8.5 2 12 2 12s3 7 10 7a10.8 10.8 0 0 0 2.1-.2"/></svg>
        </button>
      </div>
      @if ($passError)
        <p class="field-msg">
          <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
          {{ $errors->first('password') }}
        </p>
      @endif
    </div>

    {{-- KONFIRMASI PASSWORD BARU --}}
    <div class="field">
      <label for="password_confirmation">Ulangi Password Baru <span class="req">*</span></label>
      <div class="input-wrap">
        <svg class="ic ic-left" viewBox="0 0 24 24" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <input type="password" id="password_confirmation" name="password_confirmation"
               placeholder="Masukkan ulang password baru" autocomplete="new-password" required>
        <button type="button" class="toggle-pass" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
          <svg class="ic icon-eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg class="ic icon-eye-off" viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11.4 11.4 0 0 1 12 5c7 0 10 7 10 7a15.7 15.7 0 0 1-4 5.1"/><path d="M6.6 6.6C3.6 8.5 2 12 2 12s3 7 10 7a10.8 10.8 0 0 0 2.1-.2"/></svg>
        </button>
      </div>
    </div>

    <button type="submit" class="btn-masuk" style="margin-top: 12px;">
      SIMPAN PASSWORD BARU
      <svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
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
  function setupTogglePass(inputId, btnId) {
    const input = document.getElementById(inputId);
    const btn   = document.getElementById(btnId);
    if (!input || !btn) return;

    btn.addEventListener('click', () => {
      const tampil = input.type === 'password';
      input.type = tampil ? 'text' : 'password';
      btn.querySelector('.icon-eye').hidden = tampil;
      btn.querySelector('.icon-eye-off').hidden = !tampil;
      btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
      btn.setAttribute('aria-pressed', tampil);
    });
  }

  setupTogglePass('password', 'togglePassword');
  setupTogglePass('password_confirmation', 'togglePasswordConfirm');

  function bersihkanError() {
    const elemen = document.querySelectorAll('.alert-error, .field-msg, .ic-err');
    elemen.forEach(el => el.classList.add('memudar'));
    document.querySelectorAll('.field.is-error').forEach(el => el.classList.remove('is-error'));
    setTimeout(() => elemen.forEach(el => el.remove()), 400);
  }

  if (document.querySelector('.alert-error')) {
    setTimeout(bersihkanError, 5000);
  }

  document.querySelectorAll('#email, #password, #password_confirmation').forEach(input => {
    input.addEventListener('input', bersihkanError);
  });
</script>
@endpush

