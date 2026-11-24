<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class DashboardPreviewImport implements ToCollection
{
    public int $rowCount = 0;

    public function collection(Collection $rows): void
    {
        $this->rowCount = max(0, $rows->count() - 1);
    }
}
