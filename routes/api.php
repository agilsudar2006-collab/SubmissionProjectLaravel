<?php

namespace App\Http\Controllers;
use App\Http\Controllers\PenjualanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);
Route::get('/ApiPeminjaman/inner', [PeminjamanController::class, 'apiInner']);
Route::get('/ApiPeminjaman/left', [PeminjamanController::class, 'apiLeft']);
Route::get('/ApiPeminjaman/right', [PeminjamanController::class, 'apiRight']);
Route::get('/ApiPeminjaman/aktif', [PeminjamanController::class, 'apiAktif']);
Route::get('/ApiPeminjaman/jumlah', [PeminjamanController::class, 'apiJumlah']);
