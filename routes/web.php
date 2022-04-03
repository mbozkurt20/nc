<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Ui\UiController;
use App\Http\Controllers\User\UserController;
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
Route::group(['prefix' => ''],function (){
    Route::get('/login',[AuthController::class,'loginPage'])->name('login');
});

Route::group(['prefix' => ''],function (){
   Route::get('/',[UiController::class,'index']);
   Route::get('/me',[UserController::class,'index']);
});
