<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DashboardSnapshotExport implements FromArray, WithHeadings
{
    public function __construct(private readonly string $role) {}

    public function headings(): array
    {
        return ['Ringkasan', 'Nilai'];
    }

    public function array(): array
    {
        return [['Role', $this->role], ['Status', 'Snapshot demo'], ['Dibuat', now()->toDateTimeString()]];
    }
}
