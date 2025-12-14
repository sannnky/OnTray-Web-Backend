<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
Route::get('/', [MenuController::class, 'index']);
Route::post('/menu', [MenuController::class, 'storeMenu'])->name('menu.store');
Route::get('/menu/delete/{id}', [MenuController::class, 'deleteMenu']);
Route::post('/schedule', [MenuController::class, 'storeSchedule'])->name('schedule.store');
Route::get('/schedule/delete/{id}', [MenuController::class, 'deleteSchedule']);
Route::get('/update-status/{id}/{status}', [MenuController::class, 'updateStatus']);