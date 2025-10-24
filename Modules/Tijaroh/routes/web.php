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

Route::group(['prefix' => 'tijaroh', 'namespace' => 'Modules\Tijaroh\Http\Controllers', 'middleware' => ['auth:api']], function () {

    Route::resource('yayasan', 'YayasanController', ['names' => 'tijaroh.yayasan']);
    Route::resource('sekolah', 'SekolahController', ['names' => 'tijaroh.sekolah']);
    Route::resource('tahun-ajaran', 'TahunAjaranController', ['names' => 'tijaroh.tahun-ajaran']);
    Route::resource('jurusan', 'JurusanController', ['names' => 'tijaroh.jurusan']);
    Route::resource('kelas', 'KelasController', ['names' => 'tijaroh.kelas']);
    Route::resource('kelas-sub', 'KelasSubController', ['names' => 'tijaroh.kelas-sub']);
    Route::resource('siswa', 'SiswaController', ['names' => 'tijaroh.siswa']);
    Route::resource('tagihan', 'TagihanController', ['names' => 'tijaroh.tagihan']);
    Route::resource('pembayaran', 'PembayaranController', ['names' => 'tijaroh.pembayaran']);
});

Route::group(['prefix' => 'ajax/tijaroh', 'namespace' => 'Modules\Tijaroh\Http\Controllers'], function () {

    Route::post('show-sekolah-by-yayasan-id', 'AjaxController@show_sekolah_by_yayasan_id')->name('ajax-tijaroh.show-sekolah-by-yayasan-id');
    Route::post('show-jurusan-by-sekolah-id', 'AjaxController@show_jurusan_by_sekolah_id')->name('ajax-tijaroh.show-jurusan-by-sekolah-id');
    Route::post('show-kelas-by-jurusan-id', 'AjaxController@show_kelas_by_jurusan_id')->name('ajax-tijaroh.show-kelas-by-jurusan-id');
    Route::post('show-kelas-sub-by-kelas-id', 'AjaxController@show_kelas_sub_by_kelas_id')->name('ajax-tijaroh.show-kelas-sub-by-kelas-id');
    Route::post('show-siswa-by-kelas-sub-id', 'AjaxController@show_siswa_by_kelas_sub_id')->name('ajax-tijaroh.show-siswa-by-kelas-sub-id');
    Route::delete('delete-kelas-sub/{id}', 'AjaxController@delete_kelas_sub')->name('ajax-tijaroh.delete-kelas-sub');
});
