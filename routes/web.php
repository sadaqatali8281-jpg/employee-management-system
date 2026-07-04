<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('login');
Route::post('loginMatch', [AdminController::class, 'login'])->name('loginMatch');
Route::get('registration', [AdminController::class, 'registration'])->name('registration');
Route::post('registerSave', [AdminController::class, 'register'])->name('registerSave');
Route::get('dashboard', [AdminController::class, 'dashboardPage'])->name('dashboard');
// Route::get('/', function () {
//     return view('welcome');
// });
