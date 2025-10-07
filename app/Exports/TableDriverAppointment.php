<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableDriverAppointment implements FromView, WithTitle
{
    public function __construct($data)
    {
        $this->data['booking_process'] = $data['booking_process'];
        $this->data['branch'] = $data['branch'];
        $this->data['start_date'] = $data['start_date'];
        $this->data['driver'] = $data['driver'];
        $this->data['admin_booking'] = $data['admin_booking'];
    }

    public function view(): View
    {
        return view('admin.driver.excelDriverAppointment')->with('data', $this->data);
    }

    public function title(): string
    {
        return 'ตารางนัดส่งรถ';
    }
}
