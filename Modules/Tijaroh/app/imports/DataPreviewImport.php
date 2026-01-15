<?php

namespace Modules\Tijaroh\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class DataPreviewImport implements ToArray
{
    public function array(array $array)
    {
        // buang header (baris pertama)
        unset($array[0]);

        return array_values($array);
    }
}
