<?php
use Illuminate\support\Facades\Route;  
use App\Http\Controllers\eskulController;

Route::get('/', function () {
    return view('index');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/eskul',[eskulController::class,'index']);


Route::get('/galeri', function () {
    return view('galeri');
});


