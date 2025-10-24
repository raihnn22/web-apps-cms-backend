<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Siswa;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SiswaController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-user-siswa';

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
        $Siswa = Siswa::select('*')->with('yayasan', 'sekolah');

        $arr_filter = [
            'yayasan.name',
            'sekolah.name',
            'name',
            'no_siswa',
            'no_card',
        ];

        $Siswa = search_table($Siswa, $arr_filter);

        return responsePagination($Siswa);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Siswa = Siswa::find($id);

        return responseData($Siswa);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id'   => 'required',
            'sekolah_id'   => 'required',
            'jurusan_id'   => 'required',
            'kelas_id'     => 'required',
            'kelas_sub_id' => 'required',
            // 'tahun_ajaran_id' => 'required',
            'name'         => 'required',
            'no_siswa'     => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'      => 'Nama Yayasan Wajib Diisi!',
            'sekolah_id.required'      => 'Nama Sekolah Wajib Diisi!',
            'jurusan_id.required'      => 'Jurusan Wajib Diisi!',
            'kelas_id.required'        => 'Kelas Wajib Diisi!',
            'kelas_sub_id.required'    => 'Sub Kelas Wajib Diisi!',
            'tahun_ajaran_id.required' => 'Tahun Ajaran Wajib Diisi!',
            'name.required'            => 'Nama Siswa Wajib Diisi!',
            'no_siswa.required'        => 'Nomor Siswa Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'name'            => $request->name,
            'no_siswa'        => $request->no_siswa,
            'no_card'         => $request->no_card,
            'yayasan_id'      => $request->yayasan_id,
            'sekolah_id'      => $request->sekolah_id,
            'jurusan_id'      => $request->jurusan_id,
            'kelas_id'        => $request->kelas_id,
            'kelas_sub_id'    => $request->kelas_sub_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'status'          => $request->status,
        ];

        $Siswa = new Siswa;

        $Siswa = checkField($Siswa, $arrInput);

        $Siswa->save();

        setLog('Create Siswa', 'CREATE', $Siswa->name, $Siswa);

        return responseSuccessData($Siswa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id'   => 'required',
            'sekolah_id'   => 'required',
            'jurusan_id'   => 'required',
            'kelas_id'     => 'required',
            'kelas_sub_id' => 'required',
            // 'tahun_ajaran_id' => 'required',
            'name'         => 'required',
            'no_siswa'     => 'required',
            // 'no_card'    => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'      => 'Nama Yayasan Wajib Diisi!',
            'sekolah_id.required'      => 'Nama Sekolah Wajib Diisi!',
            'jurusan_id.required'      => 'Jurusan Wajib Diisi!',
            'kelas_id.required'        => 'Kelas Wajib Diisi!',
            'kelas_sub_id.required'    => 'Sub Kelas Wajib Diisi!',
            'tahun_ajaran_id.required' => 'Tahun Ajaran Wajib Diisi!',
            'name.required'            => 'Nama Siswa Wajib Diisi!',
            'no_siswa.required'        => 'Nomor Siswa Wajib Diisi!',
            'no_card.required'         => 'Nomor Kartu Siswa Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'name'            => $request->name,
            'no_siswa'        => $request->no_siswa,
            'no_card'         => $request->no_card,
            'yayasan_id'      => $request->yayasan_id,
            'sekolah_id'      => $request->sekolah_id,
            'jurusan_id'      => $request->jurusan_id,
            'kelas_id'        => $request->kelas_id,
            'kelas_sub_id'    => $request->kelas_sub_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'status'          => $request->status,
        ];

        $Siswa = Siswa::find($id);

        if ($Siswa == null) {
            return responseNotFound();
        }

        $oldValues = $Siswa->replicate();

        $Siswa = checkField($Siswa, $arrInput);

        $Siswa->save();

        setLog('Update Siswa', 'UPDATE', $Siswa->name, $Siswa, $oldValues);

        return responseSuccessData($Siswa);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Siswa = Siswa::find($id);

        if ($Siswa == null) {
            return responseNotFound();
        }

        $oldValues = $Siswa->replicate();

        $Siswa->delete();

        setLog('Delete Siswa', 'DELETE', $oldValues->name, $Siswa);

        return responseSuccess();
    }
}
