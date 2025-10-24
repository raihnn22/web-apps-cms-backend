<?php
function getHeader($key) {
    $header = getRequestHeaders();
    return isset_data($header, $key);
}

function getRequestHeaders() {
    $headers = array();
    foreach ($_SERVER as $key => $value) {
        if (substr($key, 0, 5) != 'HTTP_') {
            continue;
        }
        $header           = str_replace(' ', '-', strtolower(str_replace('_', ' ', strtolower(substr($key, 5)))));
        $headers[$header] = $value;
    }
    return $headers;
}

function isset_data($data, $field) {
    if (is_array($data)) {
        return (isset($data[$field]) ? $data[$field] : '');
    }

    if (is_object($data)) {
        return (isset($data->$field) ? $data->$field : '');
    }
}
?>