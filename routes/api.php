<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Middleware\AuthenticateToken;
use App\Http\Middleware\AuthenticateSwift;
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



Route::post('/login','App\Http\Controllers\indexController@swiftLogin')->name('login');
Route::post('/removeToken','App\Http\Controllers\indexController@removeToken');


Route::middleware([AuthenticateSwift::class])->group(function () {
    Route::post('/verify','App\Http\Controllers\indexController@verify')->name('verify');
    Route::post('/swift_plus','App\Http\Controllers\indexController@swiftPlus')->name('swiftPlus');
});

Route::middleware([AuthenticateToken::class])->group(function () {
    Route::post('/general', 'App\Http\Controllers\indexController@general');
    Route::post('/generalURL', 'App\Http\Controllers\indexController@generalURL');
    Route::post('/generalMass', 'App\Http\Controllers\indexController@generalMass');
});
