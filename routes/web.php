<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\KosController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/katalog-kos', [KosController::class, 'katalog'])->name('katalog-kos');
    Route::get('/katalog-kos/{kos}', [KosController::class, 'detailKatalog'])->name('katalog-kos.detail');

    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/katalog-kamar', [KamarController::class, 'katalog'])
        ->name('katalog-kamar');

    // INVOICE PDF
    Route::get('/pemesanans/{pemesanan}/invoice', [InvoiceController::class, 'download'])
        ->name('pemesanans.invoice');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // Pemesanan untuk semua pengguna yang sudah login
    Route::middleware(['role:admin,pemilik,pelanggan'])->group(function () {
        Route::resource('pemesanans', PemesananController::class);

        // Tindakan khusus pemilik untuk pesanan yang masuk
        Route::middleware(['role:pemilik'])->group(function () {
            Route::patch(
                '/pemesanans/{pemesanan}/konfirmasi',
                [PemesananController::class, 'konfirmasi']
            )->name('pemesanans.konfirmasi');

            Route::patch(
                '/pemesanans/{pemesanan}/tolak',
                [PemesananController::class, 'tolak']
            )->name('pemesanans.tolak');
        });
    });


    // Menampilkan daftar pembayaran
    Route::get('/pembayarans', [PembayaranController::class, 'index'])
        ->name('pembayarans.index');

    // Form pengajuan pembayaran
    Route::get('/pembayarans/create', [PembayaranController::class, 'create'])
        ->name('pembayarans.create');

    // Menyimpan pengajuan pembayaran
    Route::post('/pembayarans', [PembayaranController::class, 'store'])
        ->name('pembayarans.store');

    // Menampilkan detail pembayaran
    Route::get('/pembayarans/{pembayaran}', [PembayaranController::class, 'show'])
        ->name('pembayarans.show');
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('reviews', ReviewController::class);
    });

    // Pengelolaan Data Kos dan Kamar
    Route::middleware(['role:admin,pemilik'])->group(function () {
        Route::resource('kos', KosController::class);
        Route::resource('kamars', KamarController::class);
    });

    // Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('fasilitas', FasilitasController::class);
        Route::resource('users', UserController::class);

        Route::get('/laporan/pendapatan', [LaporanController::class, 'pendapatan'])
            ->name('laporan.pendapatan');
        Route::patch('/pembayarans/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])
            ->name('pembayarans.verifikasi');
    });
});
