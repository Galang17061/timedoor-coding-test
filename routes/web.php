<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\RatingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect root to books index
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Books routes
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

// Authors routes
Route::get('/authors/top', [AuthorController::class, 'topAuthors'])->name('authors.top');

// Ratings routes
Route::get('/ratings/create', [RatingController::class, 'create'])->name('ratings.create');
Route::post('/ratings/store', [RatingController::class, 'store'])->name('ratings.store');
Route::get('/ratings/books', [RatingController::class, 'getBooksByAuthor'])->name('ratings.getBooks');
