<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,MemberController,CategoryController,LevelController,TransactionController,PaymentController};
Route::get('/login',[AuthController::class,'login'])->name('login')->middleware('guest');
Route::post('/login',[AuthController::class,'authenticate'])->name('login.submit')->middleware('guest');
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('members',MemberController::class);
 Route::resource('categories',CategoryController::class)->except('show')->parameters(['categories'=>'category']);
 Route::resource('levels',LevelController::class)->except('show')->parameters(['levels'=>'level']);
 Route::get('/transactions',[TransactionController::class,'index'])->name('transactions.index');
 Route::get('/transactions/create',[TransactionController::class,'create'])->name('transactions.create');
 Route::post('/transactions',[TransactionController::class,'store'])->name('transactions.store');
 Route::get('/transactions/{transaction}',[TransactionController::class,'show'])->name('transactions.show');
 Route::post('/transactions/{transaction}/approve',[TransactionController::class,'approve'])->name('transactions.approve');
 Route::post('/transactions/{transaction}/cancel',[TransactionController::class,'cancel'])->name('transactions.cancel');
 Route::get('/payments',[PaymentController::class,'index'])->name('payments.index');
 Route::get('/transactions/{transaction}/payments/create',[PaymentController::class,'create'])->name('payments.create');
 Route::post('/transactions/{transaction}/payments',[PaymentController::class,'store'])->name('payments.store');
 Route::get('/payments/{payment}/receipt',[PaymentController::class,'receipt'])->name('payments.receipt');
});
