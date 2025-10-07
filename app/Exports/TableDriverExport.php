<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableDriverExport implements FromView, WithTitle
{
    public function __construct($data)
    {
        $this->data['car_driver_expense'] = $data['car_driver_expense'];
        $this->data['expense_list'] = $data['expense_list'];
        $this->data['expense_branch'] = $data['expense_branch'];
        $this->data['start_date'] = $data['start_date'];
        $this->data['end_date'] = $data['end_date'];
    }

    public function view(): View
    {
        return view('admin.driver.driverExpense.excelExpense')->with('data', $this->data);
    }

    public function title(): string
    {
        return 'ค่าใช้จ่ายพนักงานขับรถ';
    }
}
