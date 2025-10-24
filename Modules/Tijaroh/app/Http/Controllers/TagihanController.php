<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Tijaroh\Models\Tagihan;
use Modules\Tijaroh\Models\Siswa;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Auth;

class TagihanController extends Controller implements HasMiddleware {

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

        $permissionKey = 'tijaroh-tagihan-tagihan';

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
        $Tagihan = Tagihan::select('tijaroh_tagihan.*')->with('yayasan', 'sekolah', 'jurusan', 'kelas', 'kelas_sub', 'siswa');

        $arr_filter = [
            'nama_tagihan',
            'siswa.name',
            'siswa.no_siswa',
            'kelas.kelas',
            'kelas_sub.kelas_sub',
            'jurusan.name',
            'sekolah.name',
            'jumlah_tagihan',
            'batas_akhir',
            'created_at',
            'status',
        ];

        $Tagihan = search_table($Tagihan, $arr_filter);

        return responsePagination($Tagihan);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Tagihan = Tagihan::find($id);

        return responseData($Tagihan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'yayasan_id'     => 'required',
            'nama_tagihan'   => 'required',
            'jumlah_tagihan' => 'required',
            'batas_akhir'    => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'     => 'Nama Yayasan wajib diisi',
            'nama_tagihan.required'   => 'Nama Tagihan wajib diisi',
            'jumlah_tagihan.required' => 'Jumlah Tagihan wajib diisi',
            'batas_akhir.required'    => 'Batas Akhir wajib diisi',
        ];

        $request->validate($rules, $customMessages);

        $dataSiswa = Siswa::where('yayasan_id', $request->yayasan_id);

        if ($request->sekolah_id != '') {
            $dataSiswa->where('sekolah_id', $request->sekolah_id);
        }

        if ($request->jurusan_id != '') {
            $dataSiswa->where('jurusan_id', $request->jurusan_id);
        }

        if ($request->kelas_id != '') {
            $dataSiswa->where('kelas_id', $request->kelas_id);
        }

        if ($request->kelas_sub_id != '') {
            $dataSiswa->where('kelas_sub_id', $request->kelas_sub_id);
        }

        if ($request->siswa_id != '') {
            $dataSiswa->where('id', $request->siswa_id);
        }

        $dataSiswa = $dataSiswa->get();

        foreach ($dataSiswa as $Siswa) {

            $Tagihan                 = new Tagihan;
            $Tagihan->yayasan_id     = $Siswa->yayasan_id;
            $Tagihan->sekolah_id     = $Siswa->sekolah_id;
            $Tagihan->jurusan_id     = $Siswa->jurusan_id;
            $Tagihan->kelas_id       = $Siswa->kelas_id;
            $Tagihan->kelas_sub_id   = $Siswa->kelas_sub_id;
            $Tagihan->siswa_id       = $Siswa->id;
            $Tagihan->nama_tagihan   = $request->nama_tagihan;
            $Tagihan->jumlah_tagihan = $request->jumlah_tagihan;
            $Tagihan->batas_akhir    = $request->batas_akhir;
            $Tagihan->status         = $request->status;
            $Tagihan->created_by     = Auth::user()->id;
            $Tagihan->save();

            setLog('Tagihan Siswa', 'CREATE', $Tagihan->nama_tagihan . ' - ' . ($Tagihan->siswa->name ?? null), $Tagihan);
        }

        return responseSuccess();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'yayasan_id'     => 'required',
            'nama_tagihan'   => 'required',
            'jumlah_tagihan' => 'required',
            'batas_akhir'    => 'required',
        ];

        $customMessages = [
            'yayasan_id.required'     => 'Nama Yayasan wajib diisi',
            'nama_tagihan.required'   => 'Nama Tagihan wajib diisi',
            'jumlah_tagihan.required' => 'Jumlah Tagihan wajib diisi',
            'batas_akhir.required'    => 'Batas Akhir wajib diisi',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'nama_tagihan'   => $request->nama_tagihan,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'batas_akhir'    => $request->batas_akhir,
        ];

        $Tagihan = Tagihan::find($id);

        if ($Tagihan == null) {
            return responseNotFound();
        }

        $oldValues = $Tagihan->replicate();

        $Tagihan = checkField($Tagihan, $arrInput);

        $Tagihan->save();

        setLog('Update Tagihan', 'UPDATE', $Tagihan->nama_tagihan . ' - ' . ($Tagihan->siswa->name ?? null), $Tagihan, $oldValues);

        return responseSuccessData($Tagihan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Tagihan = Tagihan::find($id);

        if ($Tagihan == null) {
            return responseNotFound();
        }

        $oldValues = $Tagihan->replicate();

        $Tagihan->delete();

        setLog('Delete Tagihan', 'DELETE', $oldValues->nama_tagihan . ' - ' . ($oldValues->siswa->name ?? null), $Tagihan);

        return responseSuccess();
    }
}
