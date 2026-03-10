<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LatihanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Halo, selamat datang di laravel!';
});

// Tampilkan halaman sapaan menggunakan controller dan view resources/views/sapaan.blade.php
Route::get('/sapaan/{nama?}', [LatihanController::class, 'index'])->name('sapaan');

// Daftar dan detail product
Route::get('/product', [ProductController::class, 'apiIndex']);
Route::get('/product/{id}', [ProductController::class, 'show']);

// Daftar dan detail student
Route::get('/students' , [StudentController::class, 'indexS']);
Route::get('/students/{nim}', [StudentController::class, 'tampilkan']);
