<?php

use Illuminate\Support\Facades\Route;
// Impor Controller yang baru dibuat
use App\Http\Controllers\ChirpController;

// Ubah route '/' agar memanggil fungsi 'index' di ChirpController
Route::get('/', [ChirpController::class, 'index']);