<?php
if (!function_exists('responseSuccess')) {
    function responseSuccess($data = null, $message = 'Success') {

        $response = [
            'status_code' => 200,
            'message'     => $message,
        ];

        if ($data != null) {
            $response['data'] = $data;
        }

        return response()->json($response, 200);
    }
}

if (!function_exists('responseSuccessMessage')) {
    function responseSuccessMessage($message = 'Success') {

        return responseSuccess(null, $message);
    }
}

if (!function_exists('responseSuccessData')) {
    function responseSuccessData($data, $message = 'Success') {

        return responseSuccess($data, $message);
    }
}

if (!function_exists('responseFailed')) {
    function responseFailed($message = '', $status_code = 400, $data = null) {

        $response = [
            'status_code' => $status_code,
            'message'     => $message,
        ];

        if ($data != null) {
            $response['data'] = $data;
        }

        return response()->json($response, $status_code);
    }
}

if (!function_exists('responseNotFound')) {
    function responseNotFound() {

        return responseFailed('Data tidak ditemukan', 404);
    }
}

if (!function_exists('responseValidation')) {
    function responseValidation($rules, $customMessages) {

        $request = request();

        $validator = \Validator::make($request->all(), $rules, $customMessages);
        if ($validator->fails()) {
            $messages = $validator->messages();
            $errors   = $messages->all();
            $errors   = $errors[0] ?? null;

            return responseFailed($errors);
        }
    }
}

if (!function_exists('responsePagination')) {
    function responsePagination($model) {

        $request = request();

        if ($request->paginate == 'false') {
            $model = $model->get();

            $result = $model->toArray();

            $response = [
                'status_code' => 200,
                'message'     => 'Success',
                'data'        => $result,
            ];

        } else {
            $model = $model->paginate($request->limit);

            $result = $model->toArray();

            $data         = $result['data'] ?? null;
            $per_page     = $result['per_page'] ?? null;
            $total        = $result['total'] ?? null;
            $current_page = $result['current_page'] ?? null;
            $last_page    = $result['last_page'] ?? null;

            $response = [
                'status_code' => 200,
                'message'     => 'Success',
            ];

            if ($data != null) {
                $response['data'] = $data;
            }

            if ($per_page != null) {
                $meta = [
                    'itemsPerPage' => $per_page,
                    'totalItems'   => $total,
                    'currentPage'  => $current_page,
                    'totalPages'   => $last_page,
                ];

                $response['meta'] = $meta;
            }
        }

        return response()->json($response, 200);
    }
}

function responseData($Model) {

    if ($Model == null) {
        return responseNotFound();
    } else {
        return responseSuccess($Model, 'Success');
    }
}