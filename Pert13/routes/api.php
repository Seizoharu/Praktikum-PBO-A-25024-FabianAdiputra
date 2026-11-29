<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanBukuController;
use Illuminate\Support\Facades\Route;

// Endpoint dari proyek awal (Laravel.pdf)
Route::get('/buku/get', [BukuController::class, 'index']);
Route::post('/buku/create', [BukuController::class, 'store']);
Route::patch('/buku/update/{id}', [BukuController::class, 'update']);
Route::delete('/buku/delete/{id}', [BukuController::class, 'destroy']);

Route::get('/anggota/get', [AnggotaController::class, 'index']);
Route::post('/anggota/create', [AnggotaController::class, 'store']);
Route::patch('/anggota/update/{id}', [AnggotaController::class, 'update']);
Route::delete('/anggota/delete/{id}', [AnggotaController::class, 'destroy']);

Route::get('/pinjam-buku/get', [PeminjamanBukuController::class, 'index']);
Route::post('/pinjam-buku/create', [PeminjamanBukuController::class, 'store']);
Route::patch('/pinjam-buku/update/{id}', [PeminjamanBukuController::class, 'update']);
Route::delete('/pinjam-buku/delete/{id}', [PeminjamanBukuController::class, 'destroy']);

// Endpoint RESTful standar sesuai Modul Praktikum Sesi 13
Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/{id}', [BukuController::class, 'show']);
Route::post('/buku', [BukuController::class, 'store']);
Route::patch('/buku/{id}', [BukuController::class, 'update']);
Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/{id}', [AnggotaController::class, 'show']);
Route::post('/anggota', [AnggotaController::class, 'store']);
Route::patch('/anggota/{id}', [AnggotaController::class, 'update']);
Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy']);

Route::get('/pinjam-buku', [PeminjamanBukuController::class, 'index']);
Route::get('/pinjam-buku/{id}', [PeminjamanBukuController::class, 'show']);
Route::post('/pinjam-buku', [PeminjamanBukuController::class, 'store']);
Route::patch('/pinjam-buku/{id}', [PeminjamanBukuController::class, 'update']);
Route::delete('/pinjam-buku/{id}', [PeminjamanBukuController::class, 'destroy']);
