<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\SetupController;
Route::get('/setup/admin',[SetupController::class,'show'])->name('setup.admin');
Route::post('/setup/admin',[SetupController::class,'install'])->middleware('throttle:5,1')->name('setup.admin.submit');
Route::get('/login',[AuthController::class,'show'])->name('login');
Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.submit');
Route::get('/register',[AuthController::class,'registerForm'])->name('register');
Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1')->name('register.submit');
Route::middleware(['auth','approved'])->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/',[FinanceController::class,'dashboard'])->name('dashboard');
 Route::resource('students',FinanceController::class)->only(['index','store','update','destroy']);
 Route::resource('teachers',FinanceController::class)->only(['index','store','destroy']);
 Route::resource('transactions',FinanceController::class)->only(['index','store','destroy']);
 Route::middleware('admin')->prefix('admin')->name('admin.')->group(function(){Route::get('/registrations',[RegistrationApprovalController::class,'index'])->name('registrations');Route::post('/registrations/{user}/approve',[RegistrationApprovalController::class,'approve'])->name('registrations.approve');Route::post('/registrations/{user}/reject',[RegistrationApprovalController::class,'reject'])->name('registrations.reject');});
});