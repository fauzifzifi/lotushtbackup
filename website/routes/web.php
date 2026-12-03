<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokumentasiController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\EkstrakurikulerController; // BARU
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\CariController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/akademik', [AkademikController::class, 'index'])->name('akademik');
Route::get('/akademik/ekstrakurikuler/data', [AkademikController::class, 'dataEkstrakurikuler'])->name('akademik.ekstrakurikuler.data');
Route::get('/akademik/prestasi/data', [AkademikController::class, 'dataPrestasi'])->name('akademik.prestasi.data');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'kirim'])->middleware('throttle:5,1')->name('kontak.kirim');
Route::get('/cari', [CariController::class, 'index'])->name('cari');

// Halaman statis (footer)
Route::view('/kebijakan-privasi', 'public.kebijakanprivasi')->name('kebijakan-privasi');
Route::view('/syarat-ketentuan', 'public.syaratketentuan')->name('syarat-ketentuan');
Route::view('/peta-situs', 'public.petasitus')->name('peta-situs');

Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'proses'])->middleware(['guest', 'throttle:5,1'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Fitur Lupa & Reset Password
Route::get('/lupa-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->middleware('guest')->name('password.request');
Route::post('/lupa-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware(['guest', 'throttle:5,1'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware(['guest', 'throttle:5,1'])->name('password.update');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    // Unduh data guru (harus di atas resource): /admin/guru/unduh/excel atau /admin/guru/unduh/pdf
    Route::get('guru/unduh/{format}', [GuruController::class, 'unduh'])->whereIn('format', ['excel', 'pdf'])->name('guru.unduh');
    Route::resource('guru', GuruController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('dokumentasi', DokumentasiController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // BARU: Galeri & Album (admin.galeri.*)
    Route::resource('galeri', AlbumController::class)
        ->parameters(['galeri' => 'album'])
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // BARU: Ekstrakurikuler (rekap harus di atas resource)
    Route::get('ekstrakurikuler/unduh/{format}', [EkstrakurikulerController::class, 'unduh'])
        ->whereIn('format', ['excel', 'pdf'])
        ->name('ekstrakurikuler.unduh');
    Route::get('ekstrakurikuler/rekap', [EkstrakurikulerController::class, 'rekap'])->name('ekstrakurikuler.rekap');
    Route::resource('ekstrakurikuler', EkstrakurikulerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});