<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Tijaroh\Models\Sekolah;
use Modules\Tijaroh\Models\Jurusan;
use Modules\Tijaroh\Models\Kelas;
use Modules\Tijaroh\Models\KelasSub;
use Modules\Tijaroh\Models\Siswa;
use Gate;

class AjaxController extends Controller {

    public function show_sekolah_by_yayasan_id(Request $request) {

        $dataSekolah = Sekolah::where('yayasan_id', $request->yayasan_id)->get();

        return responseData($dataSekolah);
    }

    public function show_jurusan_by_sekolah_id(Request $request) {

        $dataJurusan = Jurusan::where('sekolah_id', $request->sekolah_id)->get();

        return responseData($dataJurusan);
    }

    public function show_kelas_by_jurusan_id(Request $request) {

        $dataKelas = Kelas::where('jurusan_id', $request->jurusan_id)->get();

        return responseData($dataKelas);
    }

    public function show_kelas_sub_by_kelas_id(Request $request) {

        $dataKelasSub = KelasSub::where('kelas_id', $request->kelas_id)->get();

        return responseData($dataKelasSub);
    }

    public function show_siswa_by_kelas_sub_id(Request $request) {

        $dataSiswa = Siswa::where('kelas_sub_id', $request->kelas_sub_id)->get();

        return responseData($dataSiswa);
    }

    public function delete_kelas_sub($id) {
        $KelasSub = KelasSub::find($id);

        if ($KelasSub == null) {
            return responseNotFound();
        }

        $KelasSub->delete();

        return responseSuccess();
    }
}
