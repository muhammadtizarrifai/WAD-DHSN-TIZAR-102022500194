<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PesertaController;

Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta']);

Route::get('/', function () {
    return view('welcome');
});
