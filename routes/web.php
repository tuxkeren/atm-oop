<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ATMController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/atm', [ATMController::class, 'demo']);
