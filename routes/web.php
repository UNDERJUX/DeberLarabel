<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BossController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('bosses', BossController::class);
