<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DataExport implements WithMultipleSheets
{
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        if(isset($this->data['page'])&&($this->data['page']=='driver-expense'))
        {
            $sheets = [
                new TableDriverExport($this->data)
            ];
        }
        else
        if(isset($this->data['page'])&&($this->data['page']=='driver-appointment'))
        {
            $sheets = [
                new TableDriverAppointment($this->data)
            ];
        }
        else
        if(isset($this->data['page'])&&($this->data['page']=='employee'))
        {
            $sheets = [
                new TableEmployeeExport($this->data)
            ];
        }
        else
        if(isset($this->data['page'])&&($this->data['page']=='maintenance-car'))
        {
            $sheets = [
                new TableMaintenanceCarExport($this->data)
            ];
        }
        else
        if(isset($this->data['page'])&&($this->data['page']=='time-work'))
        {
            $sheets = [];

            if(isset($this->data['time_work'])&&$this->data['time_work'])
            {
                foreach($this->data['time_work'] as $item)
                {
                    $sheets[] = new TableTimeWorkExport($item, $this->data['start_date'], $this->data['end_date']);
                }
            }
        }
        else
        if(isset($this->data['page'])&&($this->data['page']=='report'))
        {
            $sheets = [
                new TableReportExport($this->data)
            ];
        }
            
        return $sheets;
    }
}
