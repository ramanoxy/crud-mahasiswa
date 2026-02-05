<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MhsContorller;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('mahasiswa', MhsContorller::class);


