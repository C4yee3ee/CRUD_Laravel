<?php

use App\Http\Controllers\MusicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('music.index');
});

Route::resource('music', MusicController::class);
