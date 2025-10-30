<?php

use App\Http\Controllers\BookController;

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/create', [BookController::class, 'create']);   // show form
Route::post('/books', [BookController::class, 'store']);          // save form

