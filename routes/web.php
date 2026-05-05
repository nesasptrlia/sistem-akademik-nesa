<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SiswaControllerNesa;
use App\Http\Controllers\PelajaranControllerNesa;
use App\Http\Controllers\GuruControllerNesa;
use App\Http\Controllers\JurusanControllerNesa;
use App\Http\Controllers\KelasControllerNesa;
use App\Http\Controllers\KurikulumControllerNesa;
use App\Http\Controllers\JadwalControllerNesa;
use App\Http\Controllers\NilaiControllerNesa;

Route::resource('siswa', SiswaControllerNesa::class);
Route::resource('pelajaran', PelajaranControllerNesa::class);
Route::resource('guru', GuruControllerNesa::class);
Route::resource('jurusan', JurusanControllerNesa::class);
Route::resource('kelas', KelasControllerNesa::class);
Route::resource('kurikulum', KurikulumControllerNesa::class);
Route::resource('jadwal', JadwalControllerNesa::class);
Route::resource('nilai', NilaiControllerNesa::class);


Route::get('/', function () {
    return view('welcome');
});

