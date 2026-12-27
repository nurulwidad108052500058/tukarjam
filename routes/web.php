<?php

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriSkillController;
use App\Http\Controllers\SkillController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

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
    });

require __DIR__.'/settings.php';
