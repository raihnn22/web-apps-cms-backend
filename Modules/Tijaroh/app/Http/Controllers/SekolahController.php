<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Sekolah;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SekolahController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-master-sekolah';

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
        $Sekolah = Sekolah::select('*')->with('yayasan');

        $arr_filter = [
            'yayasan.name',
            'name',
            'npsn',
            'jenjang_pendidikan',
        ];

        $Sekolah = search_table($Sekolah, $arr_filter);

        return responsePagination($Sekolah);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Sekolah = Sekolah::find($id);

        return responseData($Sekolah);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id'         => 'required',
            'name'               => 'required',
            'jenjang_pendidikan' => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'         => 'ID Yayasan Wajib Diisi!',
            'name.required'               => 'Nama Sekolah Wajib Diisi!',
            'jenjang_pendidikan.required' => 'Jenjang Pendidikan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id'         => $request->yayasan_id,
            'name'               => $request->name,
            'npsn'               => $request->npsn,
            'jenjang_pendidikan' => $request->jenjang_pendidikan,
        ];

        $Sekolah = new Sekolah;

        $Sekolah = checkField($Sekolah, $arrInput);

        $Sekolah->save();

        setLog('Create Sekolah', 'CREATE', $Sekolah->name, $Sekolah);

        return responseSuccessData($Sekolah);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id'         => 'required',
            'name'               => 'required',
            'jenjang_pendidikan' => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'         => 'ID Yayasan Wajib Diisi!',
            'name.required'               => 'Nama Sekolah Wajib Diisi!',
            'jenjang_pendidikan.required' => 'Jenjang Pendidikan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id'         => $request->yayasan_id,
            'name'               => $request->name,
            'npsn'               => $request->npsn,
            'jenjang_pendidikan' => $request->jenjang_pendidikan,
        ];

        $Sekolah = Sekolah::find($id);

        if ($Sekolah == null) {
            return responseNotFound();
        }

        $oldValues = $Sekolah->replicate();

        $Sekolah = checkField($Sekolah, $arrInput);

        $Sekolah->save();

        setLog('Update Sekolah', 'UPDATE', $Sekolah->name, $Sekolah, $oldValues);

        return responseSuccessData($Sekolah);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Sekolah = Sekolah::find($id);

        if ($Sekolah == null) {
            return responseNotFound();
        }

        $oldValues = $Sekolah->replicate();

        $Sekolah->delete();

        setLog('Delete Sekolah', 'DELETE', $oldValues->name, $Sekolah);

        return responseSuccess();
    }
}
