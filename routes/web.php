<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataMahasiswaController;

Route::get('/', function () {
    return view('welcome');
});


// biodatamahsiswa
Route::get('/biodatamhs', [BiodataMahasiswaController::class, 'index']);
Route::get('/biodatamhs/tambahmhs', [BiodataMahasiswaController::class, 'tambah']);
Route::get('/biodatamhs/editmhs/{id}', [BiodataMahasiswaController::class, 'edit']);
Route::get('/biodatamhs/hapusmhs/{id}', [BiodataMahasiswaController::class, 'hapus']);

Route::post('/biodatamhs/storemhs', [BiodataMahasiswaController::class, 'store']);
Route::post('/biodatamhs/updatemhs', [BiodataMahasiswaController::class, 'update']);
Route::get('laporanmhs', [BiodataMahasiswaController::class, 'laporan']);

