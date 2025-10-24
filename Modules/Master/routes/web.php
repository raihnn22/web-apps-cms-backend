<?php

use Illuminate\Support\Facades\Route;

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

Route::group(['prefix' => 'master', 'namespace' => 'Modules\Master\Http\Controllers', 'middleware' => ['auth:api']], function () {

    Route::resource('company', 'CompanyController', ['names' => 'master.company']);
    Route::resource('article', 'ArticleController', ['names' => 'master.article']);
    Route::resource('banner', 'BannerController', ['names' => 'master.banner']);
});