<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - SMP Negeri 1 Loceret</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f1f4f9;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      color: #14213d;
      -webkit-font-smoothing: antialiased;
    }
    .wrapper {
      width: 100%;
      background-color: #f1f4f9;
      padding: 40px 16px;
    }
    .container {
      max-width: 580px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(23, 59, 120, 0.08);
      border: 1px solid #e2e8f0;
    }
    .header {
      background-color: #173b78;
      padding: 32px 24px;
      text-align: center;
      color: #ffffff;
    }
    .header h1 {
      margin: 0;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .header p {
      margin: 6px 0 0;
      font-size: 14px;
      color: #c9d8f5;
    }
    .body {
      padding: 36px 32px;
      line-height: 1.65;
      font-size: 15px;
      color: #334155;
    }
    .greeting {
      font-size: 17px;
      font-weight: 600;
      color: #0b2a5c;
      margin-top: 0;
      margin-bottom: 16px;
    }
    .btn-container {
      text-align: center;
      margin: 32px 0;
    }
    .btn-reset {
      display: inline-block;
      background-color: #173b78;
      color: #ffffff !important;
      text-decoration: none;
      padding: 14px 32px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 15px;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 14px rgba(23, 59, 120, 0.25);
    }
    .notice {
      background-color: #f8fafc;
      border-left: 4px solid #2857a4;
      padding: 14px 16px;
      border-radius: 0 8px 8px 0;
      margin: 24px 0;
      font-size: 13.5px;
      color: #475569;
    }
    .subtext {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid #e2e8f0;
      font-size: 12.5px;
      color: #64748b;
      word-break: break-all;
    }
    .footer {
      background-color: #f8fafc;
      padding: 24px;
      text-align: center;
      font-size: 13px;
      color: #64748b;
      border-top: 1px solid #e2e8f0;
    }
    .footer p {
      margin: 4px 0;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="container">
      <div class="header">
        <h1>SMP NEGERI 1 LOCERET</h1>
        <p>Sistem Informasi Sekolah &bull; Loceret, Nganjuk, Jawa Timur</p>
      </div>
      
      <div class="body">
        <p class="greeting">Halo, {{ $user->name ?? 'Pengguna' }}</p>
        
        <p>
          Kami menerima permintaan untuk mengatur ulang kata sandi (reset password) akun Sistem Informasi SMP Negeri 1 Loceret yang terdaftar dengan alamat email ini.
        </p>
        
        <p>
          Silakan klik tombol di bawah ini untuk membuat kata sandi baru Anda:
        </p>
        
        <div class="btn-container">
          <a href="{{ $resetUrl }}" target="_blank" class="btn-reset">
            Atur Ulang Kata Sandi
          </a>
        </div>
        
        <div class="notice">
          <strong>Penting:</strong> Tautan pengaturan ulang kata sandi ini hanya berlaku selama <strong>{{ $count }} menit</strong>. Jika Anda tidak pernah meminta perubahan kata sandi ini, silakan abaikan email ini dengan aman. Akun Anda tetap terlindungi.
        </div>
        
        <div class="subtext">
          Jika Anda mengalami kesulitan menekan tombol di atas, salin dan tempelkan tautan berikut ke peramban (browser) Anda:<br>
          <a href="{{ $resetUrl }}" style="color: #2857a4;">{{ $resetUrl }}</a>
        </div>
      </div>
      
      <div class="footer">
        <p>&copy; {{ date('Y') }} SMP Negeri 1 Loceret. All rights reserved.</p>
        <p>Email ini dikirim secara otomatis oleh sistem, mohon untuk tidak membalas email ini.</p>
      </div>
    </div>
  </div>
</body>
</html>

