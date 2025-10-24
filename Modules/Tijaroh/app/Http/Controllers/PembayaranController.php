<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Tagihan;
use Modules\Tijaroh\Models\Siswa;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Auth;

class PembayaranController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-tagihan-pembayaran';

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
        $Tagihan = Tagihan::whereIn('status', ['paid', 'manual'])->select('*')->with('yayasan', 'sekolah', 'jurusan', 'kelas', 'kelas_sub', 'siswa');

        $arr_filter = [
            'nama_tagihan',
            'siswa.name',
            'siswa.no_siswa',
            'kelas.kelas',
            'kelas_sub.kelas_sub',
            'jurusan.name',
            'sekolah.name',
            'jumlah_tagihan',
            'payment_date',
            'payment_by_name',
            'admin_name',
            'status',
        ];

        $Tagihan = search_table($Tagihan, $arr_filter);

        if ($request->sortBy == '') {
            $Tagihan->orderBy('payment_date', 'DESC');
        }

        return responsePagination($Tagihan);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {

        $Tagihan = Tagihan::where('id', $id)->with('yayasan', 'sekolah', 'jurusan', 'kelas', 'kelas_sub', 'siswa')->first();

        return responseData($Tagihan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'payment_by_name' => 'required',
            'admin_name'      => 'required',
        ];

        $customMessages = [
            'payment_by_name.required' => 'Nama Pembayar wajib diisi',
            'admin_name.required'      => 'Nama Kasir/Petugas wajib diisi',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'payment_by_name' => $request->payment_by_name,
            'admin_name'      => $request->admin_name,
        ];

        $Tagihan = Tagihan::find($id);

        if ($Tagihan == null) {
            return responseNotFound();
        }

        $Tagihan = checkField($Tagihan, $arrInput);

        $Tagihan->payment_date   = date('Y-m-d H:i:s');
        $Tagihan->payment_method = 'manual';
        $Tagihan->status         = 'manual';
        $Tagihan->admin_id       = Auth::user()->id;

        $Tagihan->save();

        return responseSuccessData($Tagihan);
    }

}
