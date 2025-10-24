<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\TahunAjaran;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class TahunAjaranController extends Controller implements HasMiddleware {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {

    }

    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array {

        $permissionKey = 'tijaroh-master-tahun-ajaran';

        return [
            'auth',
            new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $TahunAjaran = TahunAjaran::select('*')->with('yayasan');

        $arr_filter = [
            'tahun_ajaran',
        ];

        $TahunAjaran = search_table($TahunAjaran, $arr_filter);

        return responsePagination($TahunAjaran);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $TahunAjaran = TahunAjaran::find($id);

        return responseData($TahunAjaran);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id'   => 'required',
            'tahun_ajaran' => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'   => 'Yayasan Wajib Diisi!',
            'tahun_ajaran.required' => 'Tahun Ajaran Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id'   => $request->yayasan_id,
            'tahun_ajaran' => $request->tahun_ajaran,
        ];

        $TahunAjaran = new TahunAjaran;

        $TahunAjaran = checkField($TahunAjaran, $arrInput);

        $TahunAjaran->save();

        return responseSuccessData($TahunAjaran);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id'   => 'required',
            'tahun_ajaran' => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'   => 'Yayasan Wajib Diisi!',
            'tahun_ajaran.required' => 'Tahun Ajaran Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id'   => $request->yayasan_id,
            'tahun_ajaran' => $request->tahun_ajaran,
        ];

        $TahunAjaran = TahunAjaran::find($id);

        if ($TahunAjaran == null) {
            return responseNotFound();
        }

        $TahunAjaran = checkField($TahunAjaran, $arrInput);

        $TahunAjaran->save();

        return responseSuccessData($TahunAjaran);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $TahunAjaran = TahunAjaran::find($id);

        if ($TahunAjaran == null) {
            return responseNotFound();
        }

        $TahunAjaran->delete();

        return responseSuccess();
    }
}
