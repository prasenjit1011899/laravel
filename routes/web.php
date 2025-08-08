<?php

use App\Http\Controllers\Mparidarshan;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('paridarshan/section01');
// });


Route::get('/', [Mparidarshan::class, 'index'])->name('mparidarshan.index');
