<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableMaintenanceCarExport implements FromView, WithTitle
{
    public function __construct($data)
    {
        $this->data['maintenance_car'] = $data['maintenance_car'];
        $this->data['start_date'] = $data['start_date'];
        $this->data['end_date'] = $data['end_date'];
    }

    public function view(): View
    {
        return view('admin.maintenance.excelMaintenanceCar')->with('data', $this->data);
    }

    public function title(): string
    {
        return 'รายการบำรุงรักษารถยนต์';
    }
}
