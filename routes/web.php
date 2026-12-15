<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\SongController;
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('artists', [ArtistController::class, 'index']);
Route::get('artists/create', [ArtistController::class, 'create']);
Route::post('artists', [ArtistController::class, 'store']);
Route::get('artists/edit/{id}', [ArtistController::class, 'edit']);

Route::post('artists/update/{id}', [ArtistController::class, 'update']);

Route::get('artists/delete/{id}', [ArtistController::class, 'delete']);
Route::get('/songs/{id}/restore',  [SongController::class, 'restore'])->name('songs.restore');

Route::resource('albums', AlbumController::class);
Route::resource('songs', SongController::class);
