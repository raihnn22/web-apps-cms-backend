<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Master\Models\Company;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CompanyController extends Controller implements HasMiddleware {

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

        $permissionKey = 'master-company';

        return [
            'auth',
            // new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            // new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            // new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            // new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $Company = Company::select('*');

        $arr_filter = [
            'company_code',
            'company_name',
        ];

        $Company = search_table($Company, $arr_filter);

        return responsePagination($Company);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Company = Company::find($id);

        return responseData($Company);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'company_code' => 'required|unique:companies,company_code,NULL,id,deleted_at,NULL',
            'company_name' => 'required',
        ];

        $customMessages = [
            'company_code.required' => 'Kode Company Wajib Diisi!',
            'company_code.unique'   => 'Kode Company Sudah Ada Dalam Sistem, Harap Gunakan Kode Company Lain!',
            'company_name.required' => 'Nama Company Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'company_code'  => $request->company_code,
            'company_name'  => $request->company_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'pic'           => $request->pic,
            'database_name' => $request->database_name,
            'status'        => $request->status,
        ];

        $Company = new Company;

        $Company = checkField($Company, $arrInput);

        $Company->save();

        return responseSuccessData($Company);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'company_code' => 'required|unique:companies,company_code,' . $id . ',id,deleted_at,NULL',
            'company_name' => 'required',
        ];

        $customMessages = [
            'company_code.required' => 'Kode Company Wajib Diisi!',
            'company_code.unique'   => 'Kode Company Sudah Ada Dalam Sistem, Harap Gunakan Kode Company Lain!',
            'company_name.required' => 'Nama Company Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'company_code'  => $request->company_code,
            'company_name'  => $request->company_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'pic'           => $request->pic,
            'database_name' => $request->database_name,
            'status'        => [
                'field' => 'status',
                'value' => $request->status,
            ],
        ];

        $Company = Company::find($id);

        if ($Company == null) {
            return responseNotFound();
        }

        $Company = checkField($Company, $arrInput);

        $Company->save();

        return responseSuccessData($Company);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Company = Company::find($id);

        if ($Company == null) {
            return responseNotFound();
        }

        $Company->delete();

        return responseSuccess();
    }
}
