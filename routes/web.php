<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiTestController;
use App\Http\Controllers\ProjectGenerationController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/ai-test',[\App\Http\Controllers\AiTestController::class,'index']);
