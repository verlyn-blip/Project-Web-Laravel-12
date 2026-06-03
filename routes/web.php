<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;

Route::get('/', function () {
    return view('welcome');
    // return "halo nama aku verlyn";
});

Route::get('/masyarakat/{masyarakat}',
[MasyarakatController::class,'show']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('Masyarakat', MasyarakatController::class); 