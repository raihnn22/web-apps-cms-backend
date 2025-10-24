<?php
function log_api_success($request, $response) {
    Log::channel('api-success')->info('-------------------------------------------------');
    Log::channel('api-success')->info('Request: ' . json_encode($request));
    Log::channel('api-success')->info('Response: ' . json_encode($response));
    Log::channel('api-success')->info("-------------------------------------------------\n");
}

function log_api_failed($request, $response) {
    Log::channel('api-failed')->error('-------------------------------------------------');
    Log::channel('api-failed')->error('Request: ' . json_encode($request));
    Log::channel('api-failed')->error('Response: ' . json_encode($response));
    Log::channel('api-failed')->error("-------------------------------------------------\n");
}

function log_api_error($request, $response) {
    Log::channel('api-error')->error('-------------------------------------------------');
    Log::channel('api-error')->error('Request: ' . json_encode($request));
    Log::channel('api-error')->error('Response: ' . json_encode($response));
    Log::channel('api-error')->error("-------------------------------------------------\n");
}