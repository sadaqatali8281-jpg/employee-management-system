<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;

use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('login');
Route::post('loginMatch', [AdminController::class, 'login'])->name('loginMatch');
Route::get('registration', [AdminController::class, 'registration'])->name('registration');
Route::post('registerSave', [AdminController::class, 'register'])->name('registerSave');
Route::get('dashboard', [AdminController::class, 'dashboardPage'])->name('dashboard');
Route::get('logout', [AdminController::class, 'logout'])->name('logout');


Route::get('employeeList', [EmployeeController::class, 'index'])->name('employeeList');
Route::get('addEmployee', [EmployeeController::class, 'addEmployee'])->name('addEmployee');
Route::post('saveEmployee', [EmployeeController::class, 'saveEmployee'])->name('saveEmployee');
// Route::get('/', function () {
//     return view('welcome');
// });
