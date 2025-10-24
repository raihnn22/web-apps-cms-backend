<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadFileController extends Controller {
    public function upload(Request $request) {

        $path_name = $request->path_name;

        if ($request->hasFile('path_file')) {
            $folderUpload = public_path('upload');
            @mkdir($folderUpload, 0777);

            $file = $request->file('path_file');

            $newFileName     = $path_name;
            $arr_folder_name = explode('/', $path_name);
            $folder_name     = $arr_folder_name[0];

            $destinationPath = $folderUpload . '/' . $folder_name;
            @mkdir($destinationPath, 0777);

            $destinationFileName = $folderUpload . '/' . $newFileName;

            $file->move($destinationPath, $newFileName);

            if (file_exists($destinationFileName)) {
                return responseSuccess();
            }
        }

        return responseFailed('Gagal Upload File');
    }
}
