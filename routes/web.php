<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\NotificationController;
Route::get('/notify',[NotificationController::class, 'notify']);

use App\Http\Controllers\DashboardController;
Route::get('/dashboard', [DashboardController::class, 'index']);

// Rotas para OrderService e API Consumer
use App\Http\Controllers\ApiConsumerController;

Route::get('/api-consumer', [ApiConsumerController::class, 'consumeOrderService']);
Route::get('/get-order/{id?}', [ApiConsumerController::class, 'getOrder']);
Route::get('/example-order', [ApiConsumerController::class, 'getExampleOrder']);
