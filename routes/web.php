<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'beranda'])->name('home');
Route::get('/visi-misi', [PortalController::class, 'visiMisi'])->name('visi-misi');

Route::get('/berita', [PortalController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [PortalController::class, 'beritaDetail'])->name('berita.detail');

Route::get('/pengumuman', [PortalController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengumuman/{slug}', [PortalController::class, 'pengumumanDetail'])->name('pengumuman.detail');

Route::get('/program-studi', [PortalController::class, 'programStudi'])->name('program-studi');
Route::get('/program-studi/{slug}', [PortalController::class, 'programStudiDetail'])->name('program-studi.detail');

Route::get('/fasilitas', [PortalController::class, 'fasilitas'])->name('fasilitas');

Route::get('/bantuan', [PortalController::class, 'bantuan'])->name('bantuan');
Route::get('/bantuan/{slug}', [PortalController::class, 'bantuanDetail'])->name('bantuan.detail');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::middleware('role:admin,editor')->group(function (): void {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            Route::prefix('konten')->name('konten.')->whereIn('resource', ['berita', 'pengumuman', 'kategori-faq', 'faq'])->group(function (): void {
                Route::get('/{resource}', [ResourceController::class, 'index'])->name('index');
                Route::get('/{resource}/create', [ResourceController::class, 'create'])->name('create');
                Route::post('/{resource}', [ResourceController::class, 'store'])->name('store');
                Route::get('/{resource}/{item}/edit', [ResourceController::class, 'edit'])->name('edit');
                Route::put('/{resource}/{item}', [ResourceController::class, 'update'])->name('update');
                Route::delete('/{resource}/{item}', [ResourceController::class, 'destroy'])->name('destroy');
            });
        });

        Route::middleware('role:admin')->group(function (): void {
            Route::prefix('master')->name('master.')->whereIn('resource', ['program-studi', 'fasilitas'])->group(function (): void {
                Route::get('/{resource}', [ResourceController::class, 'index'])->name('index');
                Route::get('/{resource}/create', [ResourceController::class, 'create'])->name('create');
                Route::post('/{resource}', [ResourceController::class, 'store'])->name('store');
                Route::get('/{resource}/{item}/edit', [ResourceController::class, 'edit'])->name('edit');
                Route::put('/{resource}/{item}', [ResourceController::class, 'update'])->name('update');
                Route::delete('/{resource}/{item}', [ResourceController::class, 'destroy'])->name('destroy');
            });

            Route::get('/profil', [SiteSettingController::class, 'edit'])->name('profile.edit');
            Route::put('/profil', [SiteSettingController::class, 'update'])->name('profile.update');

            Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
            Route::get('/pengguna/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
            Route::get('/pengguna/{item}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/pengguna/{item}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/pengguna/{item}', [UserController::class, 'destroy'])->name('users.destroy');
        });
    });
});
