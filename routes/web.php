<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return "Portal Akademik Versi 1.1";
});

Route::prefix('klinik')->group(function () {

    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik' => 'Klinik Kesehatan Kampus',
            'jam' => 'Senin - Jumat, 08.00 - 16.00 WIB',
            'kepala' => 'dr. Anjani Mutia'
        ]);
    });

    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    Route::get('/poli/{nama_poli?}', function ($nama_poli = null) {
        if ($nama_poli) {
            $tampil = 'Poli ' . $nama_poli;
        } else {
            $tampil = 'Poli Umum (Default)';
        }

        return "<h2>Anda sedang melihat jadwal dan layanan untuk: " . $tampil . "</h2><br><a href='/klinik/layanan'>Kembali ke Daftar Layanan</a>";
    });

    Route::get('/antrean/{nomor}', function ($nomor) {
        return "<h2>Nomor Antrean Anda adalah: " . $nomor . ". Silakan menunggu panggilan di ruang tunggu.</h2>";
    })->where('nomor', '[0-9]+');

    Route::get('/kontak', function () {
        return view('klinik_kontak');
    });

    Route::prefix('laporan')->group(function () {
        Route::get('/', [laporanController::class, 'index']);
        Route::get('/pdf', [laporanController::class, 'exportPdf']);
        Route::get('/excel', [laporanController::class, 'exportExcel']);
});
});

Route::prefix('perpus')->group(function () {

    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::get('/dashboard', function () {
        return view('perpus_dashboard');
    })->middleware('auth');

    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<h1>Halaman Kelola Buku</h1><p>Khusus pustakawan.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<h1>Halaman Pinjam Buku</h1><p>Khusus anggota.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:anggota']);

});


// ROUTE PENGUJIAN NILAI AKADEMIK
Route::prefix('uji-nilai')->group(function () {

    Route::get('/', [NilaiAkademikController::class, 'index']);

    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);

});

// ROUTE PORTAL WEB KONSUMEN API MAHASISWA
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// ROUTE PROFIL MAHASISWA
Route::get('/profil', [ProfilController::class, 'index']);