<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class PenilaianPreviewImport implements ToArray
{
    public array $rows = [];

    public function array(array $array): void
    {
        $this->rows = $array;
    }
}