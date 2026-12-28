<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriSkillController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\UlasanController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::resource('kategori', KategoriSkillController::class)
            ->except('show');

        Route::resource('skill', SkillController::class)
            ->except('show');

        // Route Katalog Skill
        Route::get('katalog', [KatalogController::class, 'index'])
            ->name('katalog.index');

        Route::get('katalog/{skill}', [KatalogController::class, 'show'])
            ->name('katalog.show');

        // Route Pengajuan Sesi
        Route::get('sesi/{skill}/create', [SesiController::class, 'create'])
            ->name('sesi.create');

        Route::post('sesi/{skill}', [SesiController::class, 'store'])
            ->name('sesi.store');

        Route::get('sesi', [SesiController::class, 'index'])
            ->name('sesi.index');

        Route::post('sesi/{sesi}/terima', [SesiController::class, 'terima'])
            ->name('sesi.terima');

        Route::post('sesi/{sesi}/tolak', [SesiController::class, 'tolak'])
            ->name('sesi.tolak');

        Route::post('sesi/{sesi}/batalkan', [SesiController::class, 'batalkan'])
            ->name('sesi.batalkan');

        Route::post('sesi/{sesi}/konfirmasi-selesai', [SesiController::class, 'konfirmasiSelesai'])
            ->name('sesi.konfirmasiSelesai');

        Route::get('riwayat-transaksi', [SesiController::class, 'riwayatTransaksi'])
            ->name('sesi.riwayatTransaksi');

        Route::get('sesi/{sesi}/ulasan', [UlasanController::class, 'create'])->name('ulasan.create');
        Route::post('sesi/{sesi}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

        Route::get('sertifikat', [LaporanController::class, 'sertifikat'])->name('laporan.sertifikat');
        Route::get('ekspor-sesi', [LaporanController::class, 'excel'])->name('laporan.excel');
    });

require __DIR__.'/settings.php';
