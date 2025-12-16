<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayrollExport implements FromArray, WithHeadings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Employee Number',
            'Employee Name',
            'Department',
            'Position',
            'Period Start',
            'Period End',
            'Regular Hours',
            'Overtime Hours',
            'Night Diff Hours',
            'Overtime Pay',
            'Night Diff Pay',
            'Gross Salary',
            'SSS',
            'PhilHealth',
            'Pag-IBIG',
            'Tax',
            'Other Deductions',
            'Total Deductions',
            'Net Salary',
            'Status',
            'Processed On',
        ];
    }
}
