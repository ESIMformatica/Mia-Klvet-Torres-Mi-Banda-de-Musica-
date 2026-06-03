<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrupoController;

Route::get('/', function () {
    return redirect('/grupo1');
});

Route::get('/grupo1', [GrupoController::class, 'index']);
Route::get('/curiosidad', [GrupoController::class, 'curiosidad']);
