<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableReportExport implements FromView, WithTitle
{
    public function __construct($export_data)
    {
        $this->data['report_type'] = $export_data['report_type'];
        $this->data['channel'] = $export_data['channel'];
        $this->data['revenue_data'] = $export_data['revenue_data'];
    }

    public function view(): View
    {  
        return view('admin.report.exportExcelReport')->with('data', $this->data);
    }

    public function title(): string
    {
        return ($this->data['report_type']==1)?'รายงานยอดขาย':'รายงานยอดขายจากทีมแอดมิน';
    }
}
