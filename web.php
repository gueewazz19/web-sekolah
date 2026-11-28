<?php

use App\Http\Controllers\SiswaController;
use Iluminate\Support\Facades\Route;

Route::get('/siswa', [SiswaController::class, 'index']);