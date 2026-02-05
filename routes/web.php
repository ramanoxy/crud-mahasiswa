<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MhsContorller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', [MhsContorller::class, 'index']);
Route::get('/mahasiswa/create', [MhsContorller::class, 'create']);
Route::post('/mahasiswa', [MhsContorller::class, 'store']);

Route::get('/mahasiswa/{id}/edit', [MhsContorller::class, 'edit']);
Route::put('/mahasiswa/{id}', [MhsContorller::class, 'update']);
Route::delete('/mahasiswa/{id}', [MhsContorller::class, 'destroy']);

