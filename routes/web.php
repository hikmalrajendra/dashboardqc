<?php

use App\Http\Controllers\QcLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QcLogController::class, 'index'])->name('qc.index');
Route::post('/qc-log', [QcLogController::class, 'store'])->name('qc.store');
Route::get('/qc-logs', [QcLogController::class, 'getLogs'])->name('qc.logs');