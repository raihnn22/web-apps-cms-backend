<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Master\Models\Banner;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BannerController extends Controller implements HasMiddleware {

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

        $permissionKey = 'master-banner';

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
    public function index(Request $request) {
        $Banner = Banner::with('company');

        $arr_filter = [
            'company.company_name',
            'banner_name',
            'banner_path',
            'ordering',
            'status:eq',
        ];

        $Banner = search_table($Banner, $arr_filter);

        if ($request->sortBy == '') {
            $Banner->orderBy('ordering', 'ASC');
        }

        return responsePagination($Banner);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Banner = Banner::find($id);

        return responseData($Banner);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'company_id'  => 'required',
            'banner_name' => 'required',
            'banner_path' => 'required',
        ];

        $customMessages = [
            'company_id.required'  => 'Company wajib diisi',
            'banner_name.required' => 'Nama Banner Wajib Diisi!',
            'banner_path.required' => 'Gambar Banner Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'banner_name' => $request->banner_name,
            'banner_path' => $request->banner_path,
            'ordering'    => $request->ordering,
            'status'      => $request->status,
            'company_id'  => $request->company_id,
        ];

        $Banner = new Banner;

        $Banner = checkField($Banner, $arrInput);

        $Banner->save();

        setLog('Create Banner', 'CREATE', $Banner->banner_name, $Banner);

        return responseSuccessData($Banner);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'company_id'  => 'required',
            'banner_name' => 'required',
        ];

        $customMessages = [
            'company_id.required'  => 'Company wajib diisi',
            'banner_name.required' => 'Nama Banner Wajib Diisi!',
            'banner_path.required' => 'Gambar Banner Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'banner_name' => $request->banner_name,
            'banner_path' => $request->banner_path,
            'ordering'    => $request->ordering,
            'status'      => $request->status,
            'company_id'  => $request->company_id,
        ];

        $Banner = Banner::find($id);

        if ($Banner == null) {
            return responseNotFound();
        }

        $oldValues = $Banner->replicate();

        $Banner = checkField($Banner, $arrInput);

        $Banner->save();

        setLog('Update Banner', 'UPDATE', $Banner->banner_name, $Banner, $oldValues);

        return responseSuccessData($Banner);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Banner = Banner::find($id);

        if ($Banner == null) {
            return responseNotFound();
        }

        $oldValues = $Banner->replicate();

        $Banner->delete();

        setLog('Delete Banner', 'DELETE', $oldValues->banner_name, $Banner);

        return responseSuccess();
    }
}
