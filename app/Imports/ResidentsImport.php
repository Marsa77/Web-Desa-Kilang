<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResidentsImport implements WithHeadingRow
{
    // This class is used to configure the import (e.g. enable heading row)
    // We will use Excel::toArray() to process data in the controller
}
