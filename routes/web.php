<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PengumpulanController;
use App\Http\Controllers\PenyebarluasanController;

// Gunakan Route::resource untuk mengelola semua rute CRUD pengguna
Route::resource('users', UserController::class);
Route::get('users/{user}/delete', [UserController::class, 'delete'])->name('users.delete');

// Gunakan Route::resource untuk mengelola semua rute CRUD bidang
Route::resource('bidangs', BidangController::class);
Route::get('bidangs/{bidang}/delete', [BidangController::class, 'delete'])->name('bidangs.delete');

// Gunakan Route::resource untuk mengelola semua rute CRUD tahun
Route::resource('tahuns', TahunController::class);
Route::get('tahuns/{tahun}/delete', [TahunController::class, 'delete'])->name('tahuns.delete');

// Gunakan Route::resource untuk mengelola semua rute CRUD metadata
Route::resource('metadata', MetadataController::class);
Route::get('metadata/{metadata}/delete', [MetadataController::class, 'delete'])->name('metadata.delete');

// Gunakan Route::resource untuk mengelola semua rute CRUD DataPengumpulan
Route::resource('pengumpulan', PengumpulanController::class);
Route::get('pengumpulan/{pengumpulan}/delete', [PengumpulanController::class, 'delete'])->name('pengumpulan.delete');

Route::get('pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
Route::post('pemeriksaan/{pengumpulan}/toggle', [PemeriksaanController::class, 'toggle'])->name('pemeriksaan.toggle');


Route::get('penyebarluasan', [PenyebarluasanController::class, 'index'])->name('penyebarluasan.index');