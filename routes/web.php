<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakultasController;

Route::get('/', function () {
    return redirect('/fakultas');
});

Route::resource('fakultas', FakultasController::class);