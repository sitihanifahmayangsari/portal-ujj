<?php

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
