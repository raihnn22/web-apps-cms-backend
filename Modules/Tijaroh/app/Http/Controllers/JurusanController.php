<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Jurusan;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class JurusanController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-master-jurusan';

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
        $Jurusan = Jurusan::select('*')->with('yayasan', 'sekolah');

        $arr_filter = [
            'yayasan.name',
            'sekolah.name',
            'name',
        ];

        $Jurusan = search_table($Jurusan, $arr_filter);

        return responsePagination($Jurusan);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Jurusan = Jurusan::find($id);

        return responseData($Jurusan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id' => 'required',
            'sekolah_id' => 'required',
            'name'       => 'required',
        ];

        $customMessages = [
            'yayasan_id.required' => 'Nama Yayasan Wajib Diisi!',
            'sekolah_id.required' => 'Nama Sekolah Wajib Diisi!',
            'name.required'       => 'Nama Jurusan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id' => $request->yayasan_id,
            'sekolah_id' => $request->sekolah_id,
            'name'       => $request->name,
        ];

        $Jurusan = new Jurusan;

        $Jurusan = checkField($Jurusan, $arrInput);

        $Jurusan->save();

        setLog('Create Jurusan', 'CREATE', $Jurusan->name, $Jurusan);

        return responseSuccessData($Jurusan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id' => 'required',
            'sekolah_id' => 'required',
            'name'       => 'required',
        ];

        $customMessages = [
            'yayasan_id.required' => 'Nama Yayasan Wajib Diisi!',
            'sekolah_id.required' => 'Nama Sekolah Wajib Diisi!',
            'name.required'       => 'Nama Jurusan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id' => $request->yayasan_id,
            'sekolah_id' => $request->sekolah_id,
            'name'       => $request->name,
        ];

        $Jurusan = Jurusan::find($id);

        if ($Jurusan == null) {
            return responseNotFound();
        }

        $oldValues = $Jurusan->replicate();

        $Jurusan = checkField($Jurusan, $arrInput);

        $Jurusan->save();

        setLog('Update Jurusan', 'UPDATE', $Jurusan->name, $Jurusan, $oldValues);

        return responseSuccessData($Jurusan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Jurusan = Jurusan::find($id);

        if ($Jurusan == null) {
            return responseNotFound();
        }

        $oldValues = $Jurusan->replicate();

        $Jurusan->delete();

        setLog('Delete Jurusan', 'DELETE', $oldValues->name, $Jurusan);

        return responseSuccess();
    }
}
