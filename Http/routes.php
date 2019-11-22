<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth')->group(function () {
        Route::get('/',             'IndexController@index');
        Route::get('/{funcionario}','IndexController@show');
        Route::post('/',            'IndexController@store');
        Route::put('/{funcionario}','IndexController@update');
        Route::delete('/{funcionario}','IndexController@destroy');
        Route::patch('/{funcionario}', 'IndexController@patch');

        // Usuário de Funcionário
        Route::post('/{funcionario}/usuario',   'FuncionarioUsuarioController@store');
        Route::delete('/{funcionario}/usuario', 'FuncionarioUsuarioController@destroy');
        Route::get('/{funcionario}/usuario', 'FuncionarioUsuarioController@show');
        Route::put('/{funcionario}/usuario', 'FuncionarioUsuarioController@update');
    });
});
