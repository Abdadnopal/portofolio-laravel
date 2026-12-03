<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/proyek', [ProjectController::class, 'index'])->name('proyek');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');