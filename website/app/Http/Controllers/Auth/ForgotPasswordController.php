<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan formulir permintaan tautan reset password.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim email berisi tautan reset password kepada pengguna.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
            'email.max'      => 'Panjang alamat email maksimal 255 karakter.',
        ]);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with(
                    'status',
                    'Tautan reset kata sandi telah berhasil dikirim ke email Anda! Silakan periksa kotak masuk atau folder spam.'
                );
            }

            if ($status === Password::RESET_THROTTLED) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'Anda baru saja meminta tautan reset. Harap tunggu sekitar 1 menit sebelum mencoba mengirim lagi.',
                    ]);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Alamat email tersebut tidak ditemukan dalam sistem kami.',
                ]);
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset password: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Terjadi kendala saat mengirim email verifikasi. Pastikan konfigurasi SMTP pengiriman email sudah aktif atau hubungi administrator.',
                ]);
        }
    }
}

