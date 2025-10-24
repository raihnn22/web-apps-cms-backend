<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {

    Route::group(['prefix' => 'auth'], function () {

        Route::post('login', 'LoginController@login');
        Route::post('input-otp', 'LoginController@input_otp');
        Route::post('logout', 'LoginController@logout')->middleware('auth:api');
    });

    Route::post('upload-file', 'UploadFileController@upload');

    Route::group(['namespace' => 'AuditTrail', 'middleware' => ['auth:api']], function () {

        Route::resource('audit-trail', 'AuditTrailController');
    });
});
