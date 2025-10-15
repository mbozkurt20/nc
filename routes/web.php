<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\Password\ForgotPasswordController;
use App\Http\Controllers\Auth\VerifyController;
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


Route::get('/login',[AuthController::class,'loginPage'])->name('loginPage');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::get('register', [AuthController::class, 'registerPage'])->name('register.page');
Route::post('register', [AuthController::class, 'register'])->name('registerr');
Route::get('verify/{token}', [VerifyController::class,'VerifyEmail']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
// Password Reset Routes...
Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');


Route::group(['middleware' => ['auth']], function () {
    include "user/index.php";
});

Route::get('/',[UiController::class,'index']);
Route::get('/about',[UiController::class,'about']);
Route::get('/projects',[UiController::class,'projects']);
Route::get('/blog/detail/{slug}',[UiController::class,'blogDetail'])->name('ui.blog.detail');
Route::get('/portfolio/{username}',[UiController::class,'portfolio'])->name('portfolio');
Route::get('/project/detail/{slug}',[UiController::class,'projectDetail'])->name('project.detail');
Route::post('/blog/comment/',[UiController::class,'blogComment'])->name('ui.blog.comment');
Route::post('/contact/form/',[UiController::class,'contactForm'])->name('ui.contact.send');





