<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/proyek', [ProjectController::class, 'index'])->name('proyek');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');