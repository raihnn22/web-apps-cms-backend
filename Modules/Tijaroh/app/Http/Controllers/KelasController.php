<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Kelas;
use Modules\Tijaroh\Models\KelasSub;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class KelasController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-master-kelas';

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
        $Kelas = Kelas::select('*')->with('yayasan', 'sekolah', 'jurusan', 'kelas_sub');

        $arr_filter = [
            'yayasan.name',
            'sekolah.name',
            'jurusan.name',
            'kelas',
        ];

        $Kelas = search_table($Kelas, $arr_filter);

        return responsePagination($Kelas);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Kelas = Kelas::find($id);

        $dataKelasSub = KelasSub::where('kelas_id', $id)->get();

        $arr_kelas_sub = [];
        foreach ($dataKelasSub as $KelasSub) {

            $arr_kelas_sub[] = [
                'kelas_sub_id' => $KelasSub->id,
                'kelas_sub'    => $KelasSub->kelas_sub,
            ];
        }

        $Kelas->kelas_sub = $arr_kelas_sub;

        return responseData($Kelas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id' => 'required',
            'sekolah_id' => 'required',
            'jurusan_id' => 'required',
            'kelas'      => 'required',
        ];

        $customMessages = [
            'yayasan_id.required' => 'Yayasan Wajib Diisi!',
            'sekolah_id.required' => 'Sekolah Wajib Diisi!',
            'jurusan_id.required' => 'Jurusan Wajib Diisi!',
            'kelas.required'      => 'Nama Kelas Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id' => $request->yayasan_id,
            'sekolah_id' => $request->sekolah_id,
            'jurusan_id' => $request->jurusan_id,
            'kelas'      => $request->kelas,
        ];

        $Kelas = new Kelas;

        $Kelas = checkField($Kelas, $arrInput);

        $Kelas->save();

        setLog('Create Kelas', 'CREATE', $Kelas->kelas, $Kelas);

        $kelas_id = $Kelas->id;

        if (is_array($request->kelas_sub)) {
            foreach ($request->kelas_sub as $kelas_sub) {
                if ($kelas_sub != '') {

                    $KelasSub             = new KelasSub;
                    $KelasSub->yayasan_id = $Kelas->yayasan_id;
                    $KelasSub->sekolah_id = $Kelas->sekolah_id;
                    $KelasSub->jurusan_id = $Kelas->jurusan_id;
                    $KelasSub->kelas_id   = $kelas_id;
                    $KelasSub->kelas_sub  = $kelas_sub;
                    $KelasSub->save();
                }
            }
        }

        return responseSuccessData($Kelas);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id' => 'required',
            'sekolah_id' => 'required',
            'jurusan_id' => 'required',
            'kelas'      => 'required',
        ];

        $customMessages = [
            'yayasan_id.required' => 'Yayasan Wajib Diisi!',
            'sekolah_id.required' => 'Sekolah Wajib Diisi!',
            'jurusan_id.required' => 'Jurusan Wajib Diisi!',
            'kelas.required'      => 'Nama Kelas Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'yayasan_id' => $request->yayasan_id,
            'sekolah_id' => $request->sekolah_id,
            'jurusan_id' => $request->jurusan_id,
            'kelas'      => $request->kelas,
        ];

        $Kelas = Kelas::find($id);

        if ($Kelas == null) {
            return responseNotFound();
        }

        $oldValues = $Kelas->replicate();

        $Kelas = checkField($Kelas, $arrInput);

        $Kelas->save();

        setLog('Update Kelas', 'UPDATE', $Kelas->kelas, $Kelas, $oldValues);

        $kelas_id = $Kelas->id;

        $arr_kelas_sub_id = $request->kelas_sub_id;

        if (is_array($request->kelas_sub)) {
            foreach ($request->kelas_sub as $key => $kelas_sub) {
                if ($kelas_sub != '') {

                    $kelas_sub_id = $arr_kelas_sub_id[$key] ?? null;

                    if ($kelas_sub_id == 'new') {
                        $KelasSub             = new KelasSub;
                        $KelasSub->yayasan_id = $Kelas->yayasan_id;
                        $KelasSub->sekolah_id = $Kelas->sekolah_id;
                        $KelasSub->jurusan_id = $Kelas->jurusan_id;
                        $KelasSub->kelas_id   = $kelas_id;
                        $KelasSub->kelas_sub  = $kelas_sub;
                        $KelasSub->save();
                    } else {
                        $KelasSub = KelasSub::find($kelas_sub_id);

                        if ($KelasSub != null) {
                            $KelasSub->kelas_sub = $kelas_sub;
                            $KelasSub->save();
                        }
                    }
                }
            }
        }

        return responseSuccessData($Kelas);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Kelas = Kelas::find($id);

        if ($Kelas == null) {
            return responseNotFound();
        }

        $oldValues = $Kelas->replicate();

        $Kelas->delete();

        setLog('Delete Kelas', 'DELETE', $oldValues->kelas, $Kelas);

        return responseSuccess();
    }
}
