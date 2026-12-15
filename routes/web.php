<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\UserController;
// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/register', 'user.register');

Route::get('artists', [ArtistController::class, 'index']);
Route::get('artists/create', [ArtistController::class, 'create']);
Route::post('artists', [ArtistController::class, 'store']);
Route::get('artists/edit/{id}', [ArtistController::class, 'edit']);

Route::post('artists/update/{id}', [ArtistController::class, 'update']);

Route::get('artists/delete/{id}', [ArtistController::class, 'delete']);
Route::get('/songs/{id}/restore',  [SongController::class, 'restore'])->name('songs.restore');

Route::post('/register', [UserController::class, 'register'])->name('user.register');


Route::resource('albums', AlbumController::class);
Route::resource('songs', SongController::class);
