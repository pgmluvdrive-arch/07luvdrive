<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableEmployeeExport implements FromView, WithTitle
{
    public function __construct($data)
    {
        $this->data['employee'] = $data['employee'];
    }

    public function view(): View
    {
        return view('admin.company.employee.excelEmployee')->with('data', $this->data);
    }

    public function title(): string
    {
        return 'รายชื่อพนักงาน';
    }
}
