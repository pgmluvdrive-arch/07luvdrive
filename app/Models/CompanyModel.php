<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CompanyModel extends Model
{
    public static function company($id_company='')
    {
        $query = DB::table('app_employee_company');

        if ($id_company)
            return $query->where('id_company', $id_company)
                ->first();
        else
            return $query->get();
    }

    public static function department($id_department='', $id_company='')
    {
        $query = DB::table('app_employee_department');

        if($id_department)
            return $query->where('id_department', $id_department)
                ->first();
        else
        if($id_company)
            $query->where('id_company', $id_company);

        return $query->get();
    }

    public static function sub_department($id_sub_department='', $id_company='', $id_department='')
    {
        $query = DB::table('app_employee_sub_department');

        if($id_sub_department)
            return $query->where('id_sub_department', $id_sub_department)
                ->first();
        else
        if(($id_company)&&($id_department))
            $query->where('id_company', $id_company)
                ->where('id_department', $id_department);
                
        return $query->get();
    }

    public static function position($id_position='', $id_company='', $id_department='', $id_sub_department='')
    {
        $query = DB::table('app_employee_position');

        if($id_position)
            return $query->where('id_position', $id_position)
                ->first();
        else
        {
            if($id_company&&$id_department&&$id_sub_department)
                $query->where('id_company', $id_company)
                    ->where('id_department', $id_department)
                    ->where('id_sub_department', $id_sub_department);
                    
            return $query->get();
        }
    }

    public static function employee_info($id_employee_info='', $status_work='', $search_employee='', $search_company='', $search_department='', $search_sub_department='', $id_admin='', $admin_status='', $search_access_branch='', $admin_department='')
    {
        $query = DB::table('view_employee');
        
        if($search_employee)
            $query->where('name_th', 'like', '%'.$search_employee.'%')
                ->orWhere('name_en', 'like', '%'.$search_employee.'%');
                    
        if($status_work)
            $query->where('status_work', $status_work);

        if($search_company)
            $query->where('id_company', $search_company);

        if(isset($search_department)&&$search_department)
            $query->whereIn('id_department', $search_department);

        if($search_sub_department)
            $query->where('id_sub_department', $search_sub_department);

        if($admin_status)
            $query->where('admin_status', $admin_status);

        if($search_access_branch)
            $query->where('access_branch', $search_access_branch);
        
        if($admin_department)
            $query->where('admin_department', $admin_department);

        if($id_employee_info)
            return $query->where('id_employee_info', $id_employee_info)
                ->first();
        else
        if($id_admin)
            return $query->where('id_admin', $id_admin)
                ->first();
        else
        {
            return $query->orderBy('status_work', 'asc')
                ->orderBy('id_employee_info', 'desc')
                ->get();
        }
    }

    public static function employeeSettingVacation($vacation_year='', $id_employee_info='', $id_setting_online_vacation='')
    {
        $query = DB::table('app_employee_setting_vacation');
        
        if($vacation_year)
            $query->where('vacation_year', $vacation_year);

        if($id_employee_info)
            $query->where('id_employee_info', $id_employee_info);

        if($id_setting_online_vacation)
            $query->where('id_setting_online_vacation', $id_setting_online_vacation);

        $query->orderBy('vacation_year', 'desc');
        
        if((($id_employee_info)&&($vacation_year))||$id_setting_online_vacation)
            return $query->first();
        else
            return $query->get();
    }

    public static function employeeSettingVacationType($id_setting_vacation_type='')
    {
        $query = DB::table('app_employee_setting_vacation_type');

        if($id_setting_vacation_type)
            return $query->where('id_setting_vacation_type', $id_setting_vacation_type)
                ->first();
        else
        {
            return $query->orderBy('vacation_type_title', 'asc')
                ->get();
        }
    }


    public static function employee_info_export($id_company='', $id_department='', $id_sub_department='')
    {
        $query = DB::table('view_employee');
        
        if($id_company)
            $query->where('id_company', $id_company);

        if($id_department)
            $query->where('id_department', $id_department);

        if($id_sub_department)
            $query->where('id_sub_department', $id_sub_department);

        return $query->get();
    }

    public static function employee_online_vacation($id_admin='', $level='', $user_role='', $id_department='', $approve_leave='', $start_date_search_leave='', $end_date_search_leave='', $id_online_vacation='')
    {
        $query = DB::table('app_employee_online_vacation as a')
            ->select('a.*', 'b.firstname', 'b.lastname', 'c.department_title', 'd.firstname as approve_firstname', 'd.lastname as approve_lastname')
            ->join('app_admin as b', 'a.add_by', '=', 'b.id')
            ->join('app_department as c', 'c.id_department', '=', 'b.id_department')
            ->join('app_admin as d', 'a.approve_by', '=', 'd.id', 'left');

        if(($level!=1)||(($user_role==0)&&($id_department!=5)))
        {
            if(($approve_leave==1)&&($id_department!=5))
                $query->where('c.id_department', $id_department);
            else
            if($id_department!=5)
                $query->where('a.add_by', $id_admin);
        }

        if($start_date_search_leave&&$end_date_search_leave)
            $query->where(function($q) use ($start_date_search_leave, $end_date_search_leave){
                $q->whereBetween('start_datetime_leave', [$start_date_search_leave, $end_date_search_leave])
                ->orWhereBetween('end_datetime_leave', [$start_date_search_leave, $end_date_search_leave]);
            });

        if($id_online_vacation)
            return $query->where('a.id_online_vacation', $id_online_vacation)
                ->first();
        else
            return $query->orderBy('a.approve_datetime', 'asc')
                ->orderBy('a.start_datetime_leave', 'desc')
                ->orderBy('a.id_online_vacation', 'desc')
                ->get();
    }

    public static function employee_info_contact_person($id_employee_info, $id_contact_person='')
    {
        $query = DB::table('app_employee_info_contact_person');
        
        if($id_contact_person)
            return $query->where('id_contact_person', $id_contact_person)
                ->first();
        else
        if($id_employee_info)
            return $query->where('id_employee_info', $id_employee_info)
                ->get();
    }

    public static function employee_info_document($id_employee_info, $id_employee_document='')
    {
        $query = DB::table('app_employee_info_document');
        
        if($id_employee_document)
            return $query->where('id_employee_document', $id_employee_document)
                ->first();
        else
        if($id_employee_info)
            return $query->where('id_employee_info', $id_employee_info)
                ->get();
    }

    public static function employee_timework($id_employee_info='', $id_employee_timework='', $date_work='', $time_work_start_date='', $time_work_end_date='', $sort_date='', $time_check_in='')
    {
        $query = DB::table('app_employee_timework');
        
        if($date_work)
            $query->where('date_work', $date_work);
        
        if($id_employee_timework)
            return $query->where('id_employee_timework', $id_employee_timework)
                ->first();
        else
        {
            if($id_employee_info)
                $query->where('id_employee_info', $id_employee_info);

            if($time_work_start_date)
                $query->where(function($q) use ($time_work_start_date, $time_work_end_date){
                    $q->whereBetween('date_work', [$time_work_start_date, $time_work_end_date]);
                });

            if($sort_date)
                $query->orderBy('date_work', $sort_date);

            if($time_check_in)
                $query->orderBy('time_check_in', $time_check_in);

            return $query->get();
        }
    }
}
