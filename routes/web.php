<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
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

//Route::get('/', function () {
  //  return view('Templates.layouts');
//});

Route::get('/register',[AdminController::class ,'AdminPanel'])->name('AdminPanel');
Route::get('/login',[AdminController::class ,'login'])->name('login');
Route::post('/register',[AdminController::class,'store'])->name('store');
Route::post('/login',[AdminController::class ,'loginin'])->name('login.in');
Route::get('/',[AdminController::class ,'dashboard'])->name('dashboard');
Route::get('/logout',[AdminController::class ,'logout'])->name('logout');


// USER ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/', fn () => view('welcome'))->name('dashboard');
    Route::resource('employee', EmployeeController::class);
});

// EMPLOYEE ROUTES
Route::middleware(['auth:employees'])->group(function () {
    
    Route::get('/emp/dashboard', [EmployeeController::class, 'dashboard'])
        ->name('emp.dashboard');
         Route::get('/emp/profile', [EmployeeController::class, 'profile'])
        ->name('emp.profile');
});
