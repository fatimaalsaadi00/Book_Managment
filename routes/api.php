<?php

use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookCategoryController;
use App\Http\Controllers\CategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('books', [BookController::class, 'index']);
Route::post('books', [BookController::class, 'store']);
Route::get('books/{id}', [BookController::class, 'show']);
Route::delete('books/{id}', [BookController::class, 'destroy']);


Route::apiResource('authors', AuthorController::class);

Route::get('/authors/{author}/books', [AuthorController::class, 'books']);
Route::post('/authors/{author}/books', [AuthorController::class, 'storeBook']);
Route::get('/books/{book}/author', [BookController::class, 'author']);
Route::put('/books/{book}/author', [BookController::class, 'updateAuthor']);
Route::delete('/books/{book}/author', [BookController::class, 'removeAuthor']);

Route::apiResource('categories', CategoryController::class);

Route::post('/books/{id}/categories/attach', [BookCategoryController::class, 'attach']);
Route::delete('/books/{id}/categories/detach', [BookCategoryController::class, 'detach']);
Route::put('/books/{id}/categories/sync', [BookCategoryController::class, 'sync']);
Route::post('/books/{id}/categories/sync-without-detaching', [BookCategoryController::class, 'syncWithoutDetaching']);
Route::patch('/books/{id}/categories/toggle', [BookCategoryController::class, 'toggle']);