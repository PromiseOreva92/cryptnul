<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [PagesController::class,'login'])->name('login');
Route::get('login', [PagesController::class,'login'])->name('login');
Route::get('chat', [PagesController::class,'chat'])->name('chat');

Route::post('sign_in',[PagesController::class,'sign_in'])->name('sign_in');

Route::get('register', [PagesController::class,'register'])->name('register');

Route::post('admin_signup',[PagesController::class,'admin_signup'])->name('admin_signup');

Route::get('my-dashboard', [PagesController::class,'dashboard'])->name('dashboard');
Route::get('my-users', [PagesController::class,'my_users'])->name('users');
Route::get('transactions', [PagesController::class,'transactions'])->name('transactions');
Route::get('cards', [PagesController::class,'cards'])->name('cards');

Route::post('update_user/{id}',[PagesController::class,'update_user']);
Route::post('update_transaction',[PagesController::class,'update_transaction']);
Route::get('delete_user/{id}',[PagesController::class,'delete_user']);
Route::get('delete_transaction/{id}',[PagesController::class,'delete_transaction']);

Route::post('fund_bitcoin/{id}',[PagesController::class,'fund_bitcoin']);
Route::post('fund_ethereum/{id}',[PagesController::class,'fund_ethereum']);
Route::post('fund_usdt/{id}',[PagesController::class,'fund_usdt']);

Route::post('deduct_bitcoin/{id}',[PagesController::class,'deduct_bitcoin']);
Route::post('deduct_ethereum/{id}',[PagesController::class,'deduct_ethereum']);
Route::post('deduct_usdt/{id}',[PagesController::class,'deduct_usdt']);

Route::get('approve_transaction/{id}',[PagesController::class,'approve_transaction']);
Route::get('deny_transaction/{id}',[PagesController::class,'deny_transaction']);


Route::get('logout', [PagesController::class,'logout'])->name('logout');

Route::post('auth_user',[CustomerController::class,'auth_user'])->name('auth_user');
Route::post('new_user',[CustomerController::class,'new_user'])->name('new_user');
Route::post('send',[CustomerController::class,'send'])->name('send');
Route::post('receive',[CustomerController::class,'receive'])->name('receive');
Route::post('purchase',[CustomerController::class,'purchase'])->name('purchase');
Route::post('new_card',[CustomerController::class,'new_card'])->name('new_card');
Route::post('change_password',[CustomerController::class,'change_password'])->name('change_password');

Route::get('fetch_transactions/{id}',[CustomerController::class,'fetch_transactions']);
Route::get('fetch_wallet/{id}',[CustomerController::class,'fetch_wallet']);
Route::post('submit_kyc',[CustomerController::class,'submit_kyc'])->name('submit_kyc');


Route::get('/php-version', function () {
    return 'PHP Version: ' . phpversion();
});

















