<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MaintenanceModel extends Model
{
    public static function maintenance_event($id_branch='', $start_date='', $end_date='', $id_maintenance_event='', $id_car='')
    {
        $query = DB::table('view_maintenance_car');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($id_maintenance_event)
            return $query->where('id_maintenance_event', $id_maintenance_event)
                ->first();
        else
        {
            if($id_car)
                $query->where('id_car', $id_car);

            if(($start_date)&&$end_date)
                $query->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('event_start_date', [$start_date, $end_date])
                    ->orWhereBetween('event_end_date', [$start_date, $end_date]);
                });

            $query->where('event_status', '!=', 0);

            return $query->orderBy('event_start_date', 'desc')
                ->get();
        }
    }

    public static function maintenance_event_file($id_maintenance_event_checklist='', $id_maintenance_event='')
    {
        $query = DB::table('app_maintenance_event_files');

        if($id_maintenance_event_checklist)
            $query->where('id_maintenance_event_checklist', $id_maintenance_event_checklist);

        if($id_maintenance_event)
            $query->where('id_maintenance_event', $id_maintenance_event);
                
        return $query->get();
    }

    public static function maintenance_event_checklist($id_maintenance_event='', $id_maintenance_event_checklist='')
    {
        $query = DB::table('app_maintenance_event_checklist');

        if($id_maintenance_event_checklist)
            return $query->where('id_maintenance_event_checklist', $id_maintenance_event_checklist)
                ->first();
        else
            return $query->where('id_maintenance_event', $id_maintenance_event)
            ->get();
    }

    public static function maintenanceCategory($id_maintenance_category='', $search_category='')
    {
        $query = DB::table('app_car_maintenance_category');

        if ($id_maintenance_category)
            return $query->where('id_maintenance_category', $id_maintenance_category)
                ->first();
        else
        {
            if($search_category)
                $query->where('name_category', 'like', $search_category);
            
            return $query->get();
        }
    }

    public static function maintenanceInfo($id_maintenance_info='')
    {
        $query = DB::table('app_maintenance_info');

        if($id_maintenance_info)
            return $query->where('id_maintenance_info', $id_maintenance_info)
                ->first();
        else
            return $query->get();
    }

    public static function maintenanceProblemInfo($id_problem_info='')
    {
        $query = DB::table('app_maintenance_problem_info');

        if($id_problem_info)
            return $query->where('id_problem_info', $id_problem_info)
                ->first();
        else
            return $query->get();
    }

    public static function maintenance_car_problem($id_car_problem='')
    {
        $query = DB::table('view_car_problem');

        if($id_car_problem)
            return $query->where('id_car_problem', $id_car_problem)
            ->first();
        else
            return $query->orderBy('id_car_problem', 'desc')
                ->get();
    }

    public static function maintenance_car_problem_file($id_car_problem='', $id_problem_files='')
    {
        $query = DB::table('app_maintenance_problem_files');

        if($id_car_problem)
            return $query->where('id_car_problem', $id_car_problem)
                ->get();
        else
        if($id_problem_files)
            return $query->where('id_problem_files', $id_problem_files)
                ->first();
    }

    public static function maintenance_car_problem_log($id_car_problem)
    {
        return  DB::table('app_maintenance_log as a')
            ->select('a.*', 'b.name_th', 'b.lastname_th')
            ->join('app_employee_info as b', 'a.add_by', '=', 'b.id_admin', 'left')
            ->where('a.id_car_problem', $id_car_problem)
            ->orderBy('a.id_maintenance_log', 'desc')
            ->get();
    }

    public static function maintenance_car_expense($id_branch='', $count='', $id_car='', $year='', $month='', $id_maintenance_expense='')
    {
        $query = DB::table('view_car_maintenance_expense')
            ->where('maintenance_expense_status', 1);        

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($year)
            $query->where('maintenance_expense_year', $year);

        if($month)
            $query->where('maintenance_expense_month', $month);
        
        if($id_car)
            $query->where('id_car', $id_car);

        if($count)
            return $query->get()
                ->sum('maintenance_amount_cost');
        else
        if($id_maintenance_expense)
            return $query->where('id_maintenance_expense', $id_maintenance_expense)
                ->first();
        else
           return $query->orderBy('maintenance_expense_date', 'desc')
                ->orderBy('id_maintenance_expense', 'desc')
                ->get();
    }

    public static function maintenance_car_expense_file($id_maintenance_expense='', $id_maintenance_expense_file='')
    {
        $query = DB::table('app_car_maintenance_expense_file');

        if($id_maintenance_expense_file)
            return $query->where('id_maintenance_expense_file', $id_maintenance_expense_file)
                ->first();
        else
        {
            if($id_maintenance_expense)
                $query->where('id_maintenance_expense', $id_maintenance_expense);
                
            return $query->get();
        }
    }

    public static function maintenance_car_transfer_money($id_branch='', $count='', $id_car='', $year='', $month='', $start_date='', $end_date='')
    {
        $query = DB::table('app_car_maintenance_transfer_money')
            ->where('maintenance_transfer_status', 1);

        if($id_branch)
            $query->where('id_branch', $id_branch);
        
        if($id_car)
            $query->where('id_car', $id_car);

        if($start_date&&$end_date)
            $query->where(function($q) use ($start_date, $end_date){
                $q->whereBetween('maintenance_transfer_date', [$start_date, $end_date]);
            });

        if($year)
            $query->where('maintenance_transfer_year', $year);

        if($month)
            $query->where('maintenance_transfer_month', $month);
        
        if($count)
            return $query->get()
                ->sum('maintenance_transfer_amount');
        else
            return $query->orderBy('maintenance_transfer_year', 'desc')
                ->orderBy('maintenance_transfer_month', 'desc')
                ->orderBy('maintenance_transfer_date', 'desc')
                ->orderBy('add_datetime', 'desc')
                ->get();
    }

    public static function getGarage($id_garage='', $search_garage='', $garage_type='')
    {
        $query = DB::table('app_car_maintenance_garage');

        if($id_garage)
            return $query->where('id_garage', $id_garage)
                ->first();
        else
        {
            if($search_garage)
                $query->where('name_garage', $search_garage);

            if($garage_type)
                $query->where('garage_type', $garage_type);

            return $query->get();
        }
    }    

    public static function getChecklist($id_maintenance_category='', $id_maintenance_checklist='')
    {
        $query = DB::table('app_car_maintenance_checklist');

        if($id_maintenance_checklist)
            return $query->where('id_maintenance_checklist', $id_maintenance_checklist)
                ->first();
        else
        {
            if($id_maintenance_category)
                $query->where('id_maintenance_category', $id_maintenance_category);

            return $query->get();
        }
    }

    public static function getMaintenancePeriod($id_maintenance_period = '')
    {
        $query = DB::table('app_car_maintenance_period');

        if ($id_maintenance_period)
            return $query->where('id_maintenance_period', $id_maintenance_period)
                ->first();
        else
            return $query->get();
    }

    public static function getChecklistSub($id_maintenance_category='', $id_maintenance_checklist='')
    {
        $query = DB::table('app_car_maintenance_checklist_sub');

        if($id_maintenance_category)
            $query->where('id_maintenance_category', 'like', '%'.$id_maintenance_category.'%')
                ->where('id_maintenance_checklist', 'like', '%'.$id_maintenance_checklist.'%');

        return $query->get();
    }

    public static function getChecklistSubChoice($id_maintenance_checklist_sub='', $id_maintenance_checklist_choice='')
    {
        $query = DB::table('app_car_maintenance_checklist_sub_choice');

        if($id_maintenance_checklist_choice)
            return $query->where('id_maintenance_checklist_choice', $id_maintenance_checklist_choice)
                ->first();
        else
            return $query->where('id_maintenance_checklist_sub', 'like', '%'.$id_maintenance_checklist_sub.'%')
                ->get();
    }

    public static function getMaintenanceRepair($id_car)
    {
        return DB::table('app_car_maintenance_repair')
            ->where('id_car', $id_car)
            ->orderBy('id_maintenance_repair', 'desc')
            ->get();
    }

    public static function getCarRepair($id_car_repair='', $id_car='', $car_repair_start_date='', $search_start_date='', $search_end_date='', $car_repair_status='')
    {
        $query = DB::table('view_car_repair');

        if($id_car_repair)
            return $query->where('id_car_repair', $id_car_repair)
                ->first();
        else
        {
            if($id_car)
                $query->where('id_car', $id_car);

            if($car_repair_start_date)
                $query->where('car_repair_start_date', $car_repair_start_date);
            
            if(($search_start_date)&&$search_end_date)
                $query->where(function($q) use ($search_start_date, $search_end_date){
                    $q->whereBetween('car_repair_start_date', [$search_start_date, $search_end_date])
                    ->orWhereBetween('car_repair_end_date', [$search_start_date, $search_end_date]);
                });
            
            if($car_repair_status)
                $query->where('car_repair_status', $car_repair_status);

            return $query->get();
        }
    }

    public static function getCarRepairFiles($id_car_repair='', $id_car_repair_files='')
    {
        $query = DB::table('app_car_repair_files');

        if($id_car_repair_files)
            return $query->where('id_car_repair_files', $id_car_repair_files)
                ->first();
        else
        {
            if($id_car_repair)
                $query->where('id_car_repair', $id_car_repair);
            
            return $query->get();
        }
    }
}
