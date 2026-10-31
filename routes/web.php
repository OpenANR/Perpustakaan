<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/books', BookController::class);
Route::get('/books/{id}/print', [BookController::class, 'print'])->name('books.print');