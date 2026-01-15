<?php

namespace Modules\Tijaroh\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Tijaroh\Models\Siswa;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class TambahDataController extends Controller
{
    /**
     * =====================
     * PREVIEW EXCEL
     * =====================
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $path = $request->file('file')->store('tmp');

        $rows = Excel::toArray([], storage_path('app/' . $path))[0];

        return view('tijaroh::user.tambahdata.index', [
            'rows' => $rows,
            'path' => $path
        ]);
    }

    /**
     * =====================
     * SIMPAN KE DATABASE
     * =====================
     */
    public function simpan(Request $request)
    {
        $rows = Excel::toArray([], storage_path('app/' . $request->path))[0];
        $dataRows = array_slice($rows, 1); // skip header

        foreach ($dataRows as $row) {

            // skip kalau minimal data kosong
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }

            $arrInput = [
                // ===== WAJIB =====
                'name'       => trim($row[0]),
                'no_siswa'   => trim($row[1]),

                // ===== RELASI (sementara NULL) =====
                'yayasan_id' => null,
                'sekolah_id' => null,
                'jurusan_id' => null,
                'kelas_id'   => null,
                'kelas_sub_id' => null,
                'tahun_ajaran_id' => null,

                // ===== TAMBAHAN =====
                'tempat' => $row[5] ?? null,

                'tanggal_lahir' => !empty($row[4]) && is_numeric($row[4])
                    ? Date::excelToDateTimeObject($row[4])
                    : null,

                'jenis_kelamin' => $row[6] ?? null,
                'alamat'        => $row[8] ?? null,
                'no_telp'       => $row[9] ?? null,
                'status'        => 1,
            ];

            $siswa = new Siswa();
            $siswa = checkField($siswa, $arrInput);
            $siswa->save();
        }

        Storage::delete($request->path);

        return redirect()->back()->with('success', 'Data siswa berhasil disimpan');
    }
}
