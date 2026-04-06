<?php

namespace App\Imports;

use App\Models\Business;
use Maatwebsite\Excel\Concerns\ToModel;

class BusinessImport implements ToModel
{
    public function model(array $row)
    {
        return new Business([
            'business_name' => $row[0],
            'area' => $row[1],
            'city' => $row[2],
            'mobile_no' => $row[3],
            'category' => $row[4],
            'sub_category' => $row[5],
        ]);
    }
}
