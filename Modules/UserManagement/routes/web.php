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

Route::group(['prefix' => 'user-management', 'namespace' => 'Modules\UserManagement\Http\Controllers', 'middleware' => ['auth:api']], function () {

    Route::resource('user-list', 'UserListController');
    Route::resource('user-role', 'UserRoleController');

    Route::group(['prefix' => 'user-access'], function () {

        Route::get('menu-all', 'UserAccessController@menu_all');
        Route::get('menu-permission', 'UserAccessController@menu_permission');
        Route::get('user-access-login', 'UserAccessController@user_access_login');
    });
});
