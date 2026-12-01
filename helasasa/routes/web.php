<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,VideoController,WalletController};
Route::get('/',fn()=>view('welcome'))->name('home');
Route::middleware('guest')->group(function(){Route::get('/register',[AuthController::class,'showRegister'])->name('register');Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');Route::get('/login',[AuthController::class,'showLogin'])->name('login');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/email/verify',[EmailVerificationController::class,'notice'])->name('verification.notice');
 Route::get('/email/verify/{id}/{hash}',[EmailVerificationController::class,'verify'])->middleware(['signed','throttle:6,1'])->name('verification.verify');
 Route::post('/email/verification-notification',[EmailVerificationController::class,'send'])->middleware('throttle:6,1')->name('verification.send');
});
Route::middleware(['auth','verified'])->group(function(){
 Route::get('/admin',[DashboardController::class,'admin'])->middleware('role:admin')->name('admin.dashboard');
 Route::get('/viewer',[DashboardController::class,'viewer'])->middleware('role:viewer')->name('viewer.dashboard');
 Route::get('/client',[DashboardController::class,'client'])->middleware('role:client')->name('client.dashboard');
 Route::get('/wallet',[WalletController::class,'index'])->middleware('role:viewer')->name('wallet.index');
 Route::post('/wallet/withdraw',[WalletController::class,'withdraw'])->middleware(['role:viewer','throttle:3,10'])->name('wallet.withdraw');
 Route::get('/watch/{video}',[VideoController::class,'show'])->middleware('role:viewer')->name('videos.show');
});
