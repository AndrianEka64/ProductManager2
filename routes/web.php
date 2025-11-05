<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tentang',function(){
    return view('tentang');
});
Route::get('/beranda',[BerandaController::class,'beranda']);
Route::get('/dashboard',[ProductController::class,'index']);
Route::get('/dashboard/tambah',[ProductController::class,'create']);
Route::post('/dashboard/store',[ProductController::class,'store']);
Route::get('/dashboard/edit/{id}',[ProductController::class,'edit']);
Route::post('dashboard/update/{id}',[ProductController::class,'update']);
Route::get('/dashboard/delete/{id}',[ProductController::class,'destroy']);