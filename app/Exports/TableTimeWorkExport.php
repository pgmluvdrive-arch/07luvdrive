<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableTimeWorkExport implements FromView, WithTitle
{
    public function __construct($data_work, $start_date, $end_date)
    {
        $this->data['data_work']= $data_work;
        $this->data['start_date'] = $start_date;
        $this->data['end_date'] = $end_date;
    }

    public function view(): View
    {
        return view('admin.company.timeWork.excelTimeWork')->with('data', $this->data);
    }

    public function title(): string
    {
        return $this->data['data_work']['employee_name'];
    }
}
