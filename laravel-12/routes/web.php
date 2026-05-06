<?php

use App\Http\Controllers\BangunanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/bangunan' , [BangunanController::class, 'index']);
Route::get('/createBangunan', function () {
    return view('bangunan.createBangunan');
});
Route::post('/createDataBangunan', [BangunanController::class, 'store']);
Route::get('/pageUpdateDataBangunan/{id}', [BangunanController::class, 'pageUpdate']);
Route::put('/updateDataBangunan/{id}', [BangunanController::class, 'update']);
Route::delete('/deleteDataBangunan/{id}', [BangunanController::class, 'destroy']);
