<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk menampilkan daftar buku
Route::get('/books', [BookController::class, 'index']);
