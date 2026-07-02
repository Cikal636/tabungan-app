<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

Route::get('/', [TransaksiController::class,'index']);

Route::post('/simpan',
[TransaksiController::class,'store']);

Route::get('/edit/{id}',
[TransaksiController::class,'edit']);

Route::put('/update/{id}',
[TransaksiController::class,'update']);

Route::delete('/hapus/{id}',
[TransaksiController::class,'destroy']);