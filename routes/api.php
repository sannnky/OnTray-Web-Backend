<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
Route::get('/menus', [ApiController::class, 'getWeeklyMenus']);
Route::post('/subscribe', [ApiController::class, 'subscribe']);
Route::get('/status', [ApiController::class, 'getStatus']);