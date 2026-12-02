<?php

use App\Http\Controllers\DemoRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::post('/demo-requests', [DemoRequestController::class, 'store'])->name('demo-requests.store');
