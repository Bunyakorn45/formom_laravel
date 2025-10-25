<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormomController;

Route::get('/', [FormomController::class, 'index']);

Route::get('/form', function () {
    return view('form');
});

Route::post('/submit', [FormomController::class, 'store']);