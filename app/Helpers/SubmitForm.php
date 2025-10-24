<?php
function checkField($Collection, $arrInput) {

    $request = request();

    foreach ($arrInput as $input => $data) {

        if ($request->has($input)) {

            $field = (isset($data['field']) ? $data['field'] : $input);
            $value = (isset($data['value']) ? $data['value'] : $data);

            $Collection->$field = $value;
        }
    }

    return $Collection;
}