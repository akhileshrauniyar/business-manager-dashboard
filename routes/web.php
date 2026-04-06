<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ReportController;

Route::get('/', [BusinessController::class, 'index']);

Route::post('/import', [BusinessController::class, 'import']);

Route::get('/duplicates', [BusinessController::class, 'duplicates']);

Route::get('/merge', [BusinessController::class, 'mergeDuplicates']);

Route::get('/report', [ReportController::class, 'index']);

// Route::get('/', function () {
//     return view('welcome');
// });
