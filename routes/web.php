<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\KelasJurusanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/* ==== INDEX ==== */

Route::get('/dashboard',[DashboardController::class, 'index']);
Route::get('/siswa',[SiswaController::class, 'index']);
Route::get('/guru',[GuruController::class, 'index']);
Route::get('/kelas_jurusan',[KelasJurusanController::class, 'index']);
Route::get('/data_pelanggaran',[PelanggaranController::class, 'index']);
Route::get('/laporan',[LaporanController::class, 'index']);

/* ==== CREATE ==== */

Route::get('/siswa/tambah_siswa',[SiswaController::class, 'create']);
Route::get('/guru/tambah_guru',[GuruController::class, 'create']);
Route::get('/data_pelanggaran/tambah_pelanggaran',[PelanggaranController::class,'create']);
Route::get('/laporan/tambah_laporan',[LaporanController::class,'create']);

/* ==== STORE ==== */

Route::post('/siswa/tambah_siswa/store', [SiswaController::class, 'store']);
Route::post('/guru/tambah_guru/store', [GuruController::class, 'store']);
Route::post('/data_pelanggaran/tambah_pelanggaran/store', [PelanggaranController::class, 'store']);
Route::post('/laporan/tambah_laporan/store', [LaporanController::class, 'store']);

/* ==== EDIT ==== */

Route::get('/siswa/edit_siswa/{id}', [SiswaController::class, 'edit']);
Route::get('/guru/edit_guru/{id}', [GuruController::class, 'edit']);
Route::get('/data_pelanggaran/edit_pelanggaran/{id}', [PelanggaranController::class, 'edit']);

/* ==== UPDATE ==== */

Route::put('/siswa/edit_siswa/update/{id}', [SiswaController::class, 'update']);
Route::put('/guru/edit_guru/update/{id}', [GuruController::class, 'update']);
Route::put('/data_pelanggaran/edit_pelanggaran/update/{id}', [PelanggaranController::class, 'update']);

/* ==== DELETE ====*/ 
Route::get('/siswa/delete/{id}',[SiswaController::class,'destroy']);
Route::get('/guru/delete/{id}',[GuruController::class,'destroy']);
Route::get('/data_pelanggaran/delete/{id}',[PelanggaranController::class,'destroy']);

