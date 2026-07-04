<?php
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('login');

// Route::get('/', function () {
//     return view('welcome');
// });
