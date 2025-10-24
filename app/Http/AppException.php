<?php

namespace App\Http;

use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Arr;
use Throwable;

class AppException {
    public function __invoke(Exceptions $exceptions) {

        $exceptions->render(function (AuthenticationException $exception, Request $request) {

            if ($request->expectsJson()) {

                return response()->json([
                    'status_code' => 401,
                    'message'     => "Anda tidak punya akses, Harap login dulu",
                ], 401);
            }
        });

        $exceptions->render(function (ValidationException $exception, Request $request) {

            if ($request->expectsJson()) {

                $validator = $exception->validator;
                $messages  = $validator->messages();
                $message   = $messages->all();
                $message   = $message[0] ?? null;

                return response()->json([
                    'status_code' => $exception->status,
                    'message'     => $message,
                    'errors'      => $exception->errors(),
                ], $exception->status);
            }

            return null;
        });

        $exceptions->respond(function (Response $response, Throwable $e) {

            $arrStatusCodeExcept = [
                401,
                422,
            ];

            if (!in_array($response->getStatusCode(), $arrStatusCodeExcept)) {

                $arr_response = config('app.debug') ? [
                    'status_code' => $response->getStatusCode(),
                    'message'     => $e->getMessage(),
                    'exception'   => get_class($e),
                    'file'        => $e->getFile(),
                    'line'        => $e->getLine(),
                    'trace'       => collect($e->getTrace())->map(fn($trace) => Arr::except($trace, ['args']))->all(),
                ] : [
                    'status_code' => $response->getStatusCode(),
                    'message'     => ($response->getStatusCode() !== 500) ? $e->getMessage() : 'Server Error',
                ];

                return response()->json($arr_response, $response->getStatusCode());
            }

            return $response;
        });
    }
}
