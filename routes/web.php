<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect('/raw');
});

// RAW SQL
Route::get('/raw',              [MahasiswaController::class, 'indexRaw']);
Route::post('/raw/store',       [MahasiswaController::class, 'storeRaw']);
Route::get('/raw/edit/{id}',    [MahasiswaController::class, 'editRaw']);
Route::post('/raw/update/{id}', [MahasiswaController::class, 'updateRaw']);
Route::get('/raw/delete/{id}',  [MahasiswaController::class, 'deleteRaw']);

// QUERY BUILDER
Route::get('/qb',              [MahasiswaController::class, 'indexQB']);
Route::post('/qb/store',       [MahasiswaController::class, 'storeQB']);
Route::get('/qb/edit/{id}',    [MahasiswaController::class, 'editQB']);
Route::post('/qb/update/{id}', [MahasiswaController::class, 'updateQB']);
Route::get('/qb/delete/{id}',  [MahasiswaController::class, 'deleteQB']);