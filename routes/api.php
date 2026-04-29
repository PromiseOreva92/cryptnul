<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('login','App\Http\Controllers\ApiController@login');
Route::post('register','App\Http\Controllers\ApiController@register');
Route::post('update_wallets','App\Http\Controllers\ApiController@update_wallets');
Route::post('check_email','App\Http\Controllers\ApiController@check_email');

Route::get('fetch_notifications/{id}','App\Http\Controllers\ApiController@fetch_notifications');
Route::get('fetch_transactions/{id}','App\Http\Controllers\ApiController@fetch_transactions');
Route::get('fetch_latest_transactions/{id}','App\Http\Controllers\ApiController@fetch_latest_transactions');
Route::get('fetch_wallet2/{id}','App\Http\Controllers\ApiController@fetch_wallet2');


Route::post('deposit_funds','App\Http\Controllers\ApiController@deposit_funds');
Route::post('transfer_funds','App\Http\Controllers\ApiController@transfer_funds');
Route::post('restore_wallet','App\Http\Controllers\ApiController@restore_wallet');
Route::post('change_password','App\Http\Controllers\ApiController@change_password');
Route::post('kyc_update','App\Http\Controllers\ApiController@kyc_update');
Route::post('reset_password','App\Http\Controllers\ApiController@reset_password');






