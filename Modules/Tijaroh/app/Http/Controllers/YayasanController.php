<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Yayasan;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class YayasanController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-master-yayasan';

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
        $Yayasan = Yayasan::select('*');

        $arr_filter = [
            'company_code',
            'company_name',
        ];

        $Yayasan = search_table($Yayasan, $arr_filter);

        return responsePagination($Yayasan);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Yayasan = Yayasan::find($id);

        return responseData($Yayasan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'company_id' => 'required',
            'name'       => 'required',
        ];

        $customMessages = [
            'company_id.required' => 'ID Company Wajib Diisi!',
            'name.required'       => 'Nama Yayasan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'company_id' => $request->company_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'status'     => $request->status,
        ];

        $Yayasan = new Yayasan;

        $Yayasan = checkField($Yayasan, $arrInput);

        $Yayasan->save();

        setLog('Create Yayasan', 'CREATE', $Yayasan->name, $Yayasan);

        return responseSuccessData($Yayasan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'company_id' => 'required',
            'name'       => 'required',
        ];

        $customMessages = [
            'company_id.required' => 'ID Company Wajib Diisi!',
            'name.required'       => 'Nama Yayasan Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'company_id' => $request->company_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'status'     => $request->status,
        ];

        $Yayasan = Yayasan::find($id);

        if ($Yayasan == null) {
            return responseNotFound();
        }

        $oldValues = $Yayasan->replicate();

        $Yayasan = checkField($Yayasan, $arrInput);

        $Yayasan->save();

        setLog('Update Yayasan', 'UPDATE', $Yayasan->name, $Yayasan, $oldValues);

        return responseSuccessData($Yayasan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Yayasan = Yayasan::find($id);

        if ($Yayasan == null) {
            return responseNotFound();
        }

        $oldValues = $Yayasan->replicate();

        $Yayasan->delete();

        setLog('Delete Yayasan', 'DELETE', $oldValues->name, $Yayasan);

        return responseSuccess();
    }
}
