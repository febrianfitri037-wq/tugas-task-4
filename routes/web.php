<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;

Route::get('/', fn()=>view('login'));

Route::post('/login-siswa', [AuthController::class,'loginSiswa']);
Route::post('/login-admin', [AuthController::class,'loginAdmin']);
Route::get('/logout', [AuthController::class,'logout']);

Route::get('/siswa/dashboard', fn()=>view('siswa.dashboard'));
Route::post('/pengaduan', [PengaduanController::class,'store']);

Route::get('/admin/dashboard',[PengaduanController::class,'index']);
Route::get('/admin/pengaduan/{id}',[PengaduanController::class,'updateStatus']);
