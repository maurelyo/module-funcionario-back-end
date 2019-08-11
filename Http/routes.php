<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/',                     'IndexController@index');
        Route::get('/{cliente}',            'IndexController@show');
        Route::post('/',                    'IndexController@store');
        Route::put('/{cliente}',            'IndexController@update');
        Route::delete('/{cliente}',         'IndexController@destroy');
    });
});
