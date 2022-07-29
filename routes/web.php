<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\authUser;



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




/* Route::get('/logTest','App\Http\Controllers\indexController@logTest'); */
/* Route::get('/removeTest','App\Http\Controllers\indexController@testRemove'); */



Route::prefix('swift')->group(function () {

    /* Route::get("/horizon", function() {
        return redirect("{{config('horizon.path')}}");
    })->name('horizon_dash'); */

    Route::get('/','App\Http\Controllers\indexController@index')->name('index');
    Route::post('/','App\Http\Controllers\indexController@login')->name('indexStore');
    
    Route::middleware([authUser::class])->group(function () {
        Route::get('/home','App\Http\Controllers\indexController@register')->name('register');
        Route::post('/home','App\Http\Controllers\indexController@store')->name('registerStore');
        Route::post('/remove','App\Http\Controllers\indexController@remove')->name('remove');
    });
});



