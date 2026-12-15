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
Route::get('/login', [UserController::class, 'login'])->name('login');



Route::post('/register', [UserController::class, 'register'])->name('user.register');


Route::post('signin', [UserController::class, 'postSignin'])->name('user.signin');



Route::middleware(['auth'])->group(function () {
    Route::get('logout', [UserController::class, 'logout'])->name('logout');

    Route::get('artists', [ArtistController::class, 'index']);
    Route::get('artists/create', [ArtistController::class, 'create']);
    Route::post('artists', [ArtistController::class, 'store']);
    Route::get('artists/edit/{id}', [ArtistController::class, 'edit']);

    Route::post('artists/update/{id}', [ArtistController::class, 'update']);

    Route::get('artists/delete/{id}', [ArtistController::class, 'delete']);
    Route::get('/songs/{id}/restore',  [SongController::class, 'restore'])->name('songs.restore');
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::resource('albums', AlbumController::class);
    Route::resource('songs', SongController::class);
});
