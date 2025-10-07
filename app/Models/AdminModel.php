<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AdminModel extends Model
{
    public static function get_profile($id_admin)
    {
        return DB::table('app_admin as a')
            ->select('a.*', 'b.department_title')
            ->join('app_department as b', 'a.id_department', '=', 'b.id_department', 'left')
            ->where('a.id', $id_admin)
            ->first();
    }
    
    public static function get_admin($username='', $password='', $id_department='', $admin_status='')
    {
        if(($username)||($password))
        {
            $query = DB::table('app_admin');

            if($username)
                $query->where('username', $username);
            
            if($password)
                $query->where('password', $password);

            return $query->where('admin_status', 1)
                ->first();
        }
        else
        {
            $query = DB::table('app_admin as a')
                ->select('a.*', 'b.department_title')
                ->join('app_department as b', 'a.id_department', '=', 'b.id_department');

            if($id_department)
            {
                $query->where('a.id_department', $id_department);

                if(($id_department==4)||($admin_status))
                    $query->where('admin_status', 1);
            }

            return $query->orderBy('a.admin_status', 'desc')
                ->orderBy('a.id', 'asc')
                ->get();
        }
    }

    public static function get_branch($id_branch='', $branch_published='')
    {
        $query = DB::table('app_branch');

        if($branch_published)
            $query->where('branch_published', $branch_published);
        
        if($id_branch)
            return $query->where('id_branch', $id_branch)
                ->first();
        else
            return $query->get();
    }

    public static function get_location($id_branch='')
    {
        $query = DB::table('app_car_location')
            ->where('car_location_published', 1);

        if($id_branch)
            $query->where('id_branch', $id_branch);

        return $query->get();
    }

    public static function get_car_model_type()
    {
        return DB::table('app_car_model_type')
            ->get();
    }

    public static function get_brand($id_branch, $id_brand='')
    {
        if($id_brand)
            return DB::table('app_brand')
                ->select('id','id_branch','car_title', 'car_published')
                ->where('id_branch', $id_branch)
                ->where('id', $id_brand)
                ->first();
        else
            return DB::table('app_brand')
                ->select('id','id_branch','car_title', 'car_published')
                ->where('id_branch', $id_branch)
                ->orderBy('car_title', 'asc')
                ->get();
    }

    public static function get_car_model($id_branch='', $id_car_model='', $id_brand='')
    {
        $query = DB::table('app_car_model')
            ->where('id_branch', $id_branch);

        if($id_car_model)
            return $query->where('id_car_model', $id_car_model)
                ->first();
        else
        if($id_brand)
            return $query->where('id_brand', $id_brand)
                ->get();
        else
            return $query->get();
    }

    public static function get_car_model_year($id_branch='', $id_car_model='', $id_car_model_year='', $car_model_year_published='')
    {
        $query = DB::table('view_car_model_year')
            ->where('id_branch', $id_branch);

        if($car_model_year_published)
            $query->where('car_model_year_published', $car_model_year_published);

        if($id_car_model_year)
            return $query->where('id_car_model_year', $id_car_model_year)
                ->first();
        else
        if($id_car_model)
            return $query->where('id_car_model', $id_car_model)
                ->get();
        else
            return $query->get();
    }

    public static function get_car_data($id_branch, $id_car='', $license_number='', $search_brand='', $search_by_car_model='', $limit='', $show='', $car_published='')
    {
        if($id_car)
            return DB::table('view_all_car')
                ->where('id_car', $id_car)
                ->where('id_branch', $id_branch)
                ->where('car_published', 1)
                ->first();
        else
        {
            $query = DB::table('view_all_car')
                ->where('id_branch', $id_branch)
                ->where('car_published', 1)
                ->where('car_status', 1);

            if($license_number)
                $query->where('car_license', 'like', '%'.$license_number.'%');
                
            if($limit)
                $query->offset(0)->limit($limit);

            if($show)
                return $query->get()
                    ->count();
            else
                return $query->get();
        }
    }

    public static function get_car($car_expired_type='', $id_car='', $id_branch='', $car_license='', $id_brand='', $id_car_model='', $id_company='')
    {
        $query = DB::table('view_all_car')
            ->where('car_published', 1);

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if(isset($id_brand)&&$id_brand)
            $query->where('id_brand', $id_brand);

        if(isset($id_car_model)&&$id_car_model)
            $query->where('id_car_model', $id_car_model);

        if(isset($car_license)&&$car_license)
            $query->where('car_license', 'like', '%'.$car_license.'%');

        if(isset($id_company)&&$id_company)
            $query->where('id_company', $id_company);

        if(isset($id_car)&&$id_car)
        {
            return $query->where('id_car', '=', $id_car)
                ->first();
        }
        else
        {
            if($car_expired_type=='car_insurance')
            {
                $query->where('car_insurance_expired', '<=', Carbon::now())
                    ->orwhere(function($q){
                        $q->where('car_insurance_expired', '>=', Carbon::now())
                        ->where('car_insurance_expired', '<', Carbon::now()->subDays(10)->toDateTimeString());
                    })
                    ->orderBy('car_insurance_expired', 'asc');
            }
            else
            if($car_expired_type=='car_tax')
            {
                $query->where('car_tax', '<=', Carbon::now())
                    ->orwhere(function($q){
                        $q->where('car_tax', '>=', Carbon::now())
                        ->where('car_tax', '<', Carbon::now()->subDays(10)->toDateTimeString());
                    })
                    ->orderBy('car_tax', 'asc');
            }

            return $query->get();
        }
    }

    public static function get_car_byID($id_car)
    {
        return DB::table('view_all_car')
            ->where('car_published', 1)
            ->where('id_car', '=', $id_car)
            ->first();
    }

    public static function get_booking_by_customer($id_customer, $id_booking='')
    {
        $query = DB::table('view_booking_data');

        if($id_booking)
            return $query->where('id_booking', $id_booking)
                ->first();
        else
            return $query->where('id_customer', $id_customer)
                ->get();
    }

    public static function get_booking_data($id_branch, $booking_status, $limit, $search, $search_start_booking_date, $search_end_booking_date, $booking_channel, $booking_checklist, $id_car='')
    {
        $query = DB::table('view_booking_data')
            ->where('id_branch', $id_branch);
            //->where('booking_car_for', 1);

        if(isset($booking_status)&&$booking_status)
        {
            $arr_booking_status = explode(',', $booking_status);

            $query->whereIn('booking_status', $arr_booking_status);
        }

        if(isset($search)&&$search)
            $query->where(function($q) use ($search){
                $q->where('booking_code', 'like', '%'.$search.'%')
                ->orWhere('name', 'like', '%'.$search.'%');
            });
        else
        {
            if(isset($search_start_booking_date)&&$search_start_booking_date)
                $query->where(function($q) use ($search_start_booking_date, $search_end_booking_date){
                    $q->whereBetween('add_datetime', [$search_start_booking_date, $search_end_booking_date]);
                });

            if(isset($booking_channel)&&$booking_channel)
                $query->where('booking_type', $booking_channel);

            if(isset($booking_checklist)&&($booking_checklist!=-1))
            {
                $booking_checklist = ($booking_checklist==2)?0:$booking_checklist;

                if($booking_checklist)
                    $query->where('booking_checklist', $booking_checklist);
            }
        }
        
        if($id_car)
            $query->where('id_car', $id_car);

        $query->orderBy('booking_status', 'asc')
            ->orderBy('id_booking', 'desc');

        if($limit)
            $query->skip(0)->take($limit);

        return $query->get(); 
    }

    public static function get_booking_data_timeline($id_branch='', $start_date, $end_date, $id_car_model='', $partner='', $id_car='', $search_booking_code_partner='', $order='', $car_with_driver='')
    {
        if($partner)
        {
            $query = DB::table('view_booking_data_partner')
                ->where('id_branch', $id_branch)
                ->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('pickup_date', [$start_date, $end_date])
                    ->orWhereBetween('return_date', [$start_date, $end_date])
                    ->orWhereBetween('continue_car_date', [$start_date, $end_date])
                    ->orWhereBetween('return_early_date', [$start_date, $end_date])
                    ->orWhere('return_date', '>=', $end_date)
                    ->orWhere('continue_car_date', '>=', $end_date)
                    ->orWhere('return_early_date', '>=', $end_date);
                })
                ->whereIn('booking_status', ['1', '2']);
            
            return $query->get();
        }
        else
        {
            $query = DB::table('view_booking_data');

            if($id_branch)
                $query->where('id_branch', $id_branch);

            if($start_date)
                $query->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('pickup_date', [$start_date, $end_date])
                    ->orWhereBetween('return_date', [$start_date, $end_date])
                    ->orWhereBetween('continue_car_date', [$start_date, $end_date])
                    ->orWhereBetween('return_early_date', [$start_date, $end_date])
                    ->orWhere('return_date', '>=', $end_date)
                    ->orWhere('continue_car_date', '>=', $end_date)
                    ->orWhere('return_early_date', '>=', $end_date);
                });

            if($search_booking_code_partner)
                $query->where('booking_code_partner', 'like', '%'.$search_booking_code_partner.'%');
            
            if($id_car)
                $query->where('id_car', $id_car);

            if($id_car_model)
                $query->where('id_car_model', $id_car_model);

            if($car_with_driver)
                $query->where('car_with_driver', $car_with_driver);
            
            $query->whereIn('booking_status', ['1', '2']);
                //->where('car_published', 1);
            
            if($order)
                $query->orderBy('id_booking','asc');
            
            return $query->get();
        }
    }

    public static function get_booking_all($id_branch, $start_date, $end_date)
    {
        $query = DB::table('app_car_booking')
            ->where('id_branch', $id_branch)
            ->where(function($q) use ($start_date, $end_date){
                $q->whereBetween('pickup_date', [$start_date, $end_date]);
                //->orWhereBetween('return_date', [$start_date, $end_date]);
            });
            //->whereIn('booking_status', ['1', '2']);
       
        return $query->get();
    }

    public static function get_booking_file($id_booking)
    {
        return DB::table('app_car_booking_file')
            ->where('id_booking', $id_booking)
            ->get();
    }

    public static function get_booking_continue_car($id_booking, $id_booking_continue='')
    {
        $query = DB::table('app_car_booking_continue')
            ->where('id_booking', $id_booking);

        if($id_booking_continue)
            $query->where('id_booking_continue', $id_booking_continue);

        return $query->orderBy('payment_status', 'asc')
            ->orderBy('id_booking_continue', 'desc')
            ->get();
    }

    public static function get_customer_exchange($id_customer)
    {
        $query = DB::table('app_customer_exchange')
            ->where('add_by', $id_customer);

        return $query->get();
    }

    public static function get_customer($request=array())
    {
        $query = DB::table('app_customer');

        if(isset($request['search_type'])&&($request['search_type']=='id_card'))
            $query->where('id_card', 'like', '%'.$request['search_data'].'%');

        if(isset($request['search_type'])&&($request['search_type']=='name'))
            $query->where('name', 'like', '%'.$request['search_data'].'%')
                ->orWhere('lastname', '%'.$request['search_data'].'%');
                
        return $query->orderBy('id_customer', 'desc')
            ->get();
    }

    public static function get_serach_customer($id_customer='', $search_customer='')
    {
        $query = DB::table('app_customer');

        if($search_customer)
        {
            $arr_customer = explode(' ', $search_customer);

            if(count($arr_customer)>2)
            {
                $query->where('name', 'like', '%'.$arr_customer[0].'%')
                    ->Where('lastname', $arr_customer[2]);;
            }
            else
            {
                if((isset($arr_customer[0])&&$arr_customer[0])&&(isset($arr_customer[1])&&$arr_customer[1]))
                    $query->where('name', 'like', '%'.$arr_customer[0].'%')
                        ->Where('lastname', $arr_customer[1]);
                else
                {
                    if(isset($arr_customer[0])&&$arr_customer[0])
                        $query->where('name', 'like', '%'.$arr_customer[0].'%')
                            ->orWhere('phone', 'like', '%'.$arr_customer[0].'%')
                            ->orWhere('email', 'like', '%'.$arr_customer[0].'%');
                    
                    if(isset($arr_customer[1])&&$arr_customer[1])
                        $query->orWhere('lastname', '%'.$arr_customer[1].'%');
                }
            }
        }

        if($id_customer)
            return $query->where('id_customer', $id_customer)
                ->first();
        else
            return $query->orderBy('id_customer', 'desc')
                ->get();
    }

    public static function get_reason_block_customer()
    {
        return DB::table('app_reason_block_customer')
            ->get();
    }

    public static function get_holiday($data_year='', $id_holiday='')
    {
        $query = DB::table('app_holiday');

        if($id_holiday)
            return $query->where('id_holiday', $id_holiday)
                ->first();
        else
        {
            if($data_year)
                $query->whereYear('holiday_date', '>=', date('Y', strtotime($data_year)));

            return $query->orderBy('holiday_date', 'asc')
                ->get();
        }         
    }

    public static function get_booking_point($id_booking, $id_customer='', $is_main='')
    {
        if(isset($id_customer)&&$id_customer)
            return DB::table('app_point')
                ->where('id_customer', $id_customer)
                ->get();
        else
        if(isset($id_booking)&&$id_booking)
        {
            $query = DB::table('app_point')
                ->where('id_booking', $id_booking);

            if(isset($is_main)&&$is_main)
                $query->where('is_main', $is_main);

            return $query->get()
                ->first();
        }
    }

    public static function get_booking_point_by_customer($id_booking='', $id_customer='')
    {
        $query = DB::table('app_point');

        if($id_booking)
            $query->where('id_booking', $id_booking);
        
        if($id_customer)
            $query->where('id_customer', $id_customer);

        return $query->get()
            ->first();
    }

    public static function check_new_customer($id_customer)
    {
        return DB::table('app_car_booking')
            ->where('booking_type', 1)
            ->where('id_customer', $id_customer)
            ->get()
            ->count();
    }

    public static function get_manage_point()
    {
        return DB::table('app_manage_point')
            ->where('set_default',1)
            ->get()
            ->first();
    }

    public static function get_manage_point_old_member()
    {
        return DB::table('app_manage_point')
            ->where('point_start_date', '<=', Carbon::now())
            ->where('point_end_date', '<=', Carbon::now())
            ->where('new_member',0)
            ->where('old_member',1)
            ->get()
            ->first();    
    }

    public static function get_manage_point_new_member()
    {
        return DB::table('app_manage_point')
            ->where('point_start_date', '<=', Carbon::now())
            ->where('point_end_date', '<=', Carbon::now())
            ->where('new_member', 1)
            ->where('old_member', 0)
            ->get()
            ->first();     
    }

    public static function insertKeepLog($data_insert, $partner='')
    {
        if($partner)
            return DB::table('app_log_partner')->insertGetId($data_insert);
        else
            return DB::table('app_log')->insertGetId($data_insert);
    }

    public static function insertKeepSwindlerLog($data_insert)
    {
        return DB::table('app_swindler_log')->insertGetId($data_insert);
    }

    public static function insertKeepLogProblemCar($data_insert)
    {
        return DB::table('app_maintenance_log')->insertGetId($data_insert);
    }

    public static function insertKeepLogSurveyAnswer($data_insert)
    {
        return DB::table('app_survey_answer_log')->insertGetId($data_insert);
    }

    public static function get_log($id_booking='', $id_log='')
    {
        if($id_log)
            return DB::table('app_log')
                ->where('id_log', $id_log)
                ->first();
        else
            return DB::table('app_log as a')
                ->select('a.log_title', 'a.log_request', 'a.log_response','a.add_by', 'a.add_datetime', 'b.firstname', 'b.lastname')
                ->join('app_admin as b', 'a.add_by', '=', 'b.id')
                ->where('a.id_booking', $id_booking)
                ->orderBy('a.add_datetime', 'desc')
                ->get();
    }

    public static function get_car_delivery_customer($id_booking)
    {
        return DB::table('app_car_delivery_customer')
            ->where('id_booking', $id_booking)
            ->get()
            ->first();
    }

    public static function get_car_delivery_customer_file($id_booking, $delivery_type='', $id_files='')
    {
        $query = DB::table('app_car_delivery_customer_files');

        if($id_files)
            return $query->where('id_files', $id_files)
                ->first();
        else
        {
            $query->where('id_booking', $id_booking);
            
            if($delivery_type)
                $query->where('delivery_type', $delivery_type);
                
            return $query->get();
        }
    }

    public static function get_insurance_company($id_insurance_company='')
    {
        if($id_insurance_company)
            return DB::table('app_insurance_company')
                ->where('id_insurance_company', $id_insurance_company)
                ->first();
        else
            return DB::table('app_insurance_company')
                ->get();
    }

    public static function get_sell_car_checklist_category($id_checklist_category='')
    {
        if($id_checklist_category)
            return DB::table('app_sell_car_checklist_category')
                ->where('id_checklist_category', $id_checklist_category)
                ->first();
        else
            return DB::table('app_sell_car_checklist_category')
                ->get();
    }

    public static function get_sell_car_checklist_info($id_checklist_category='', $id_checklist_info='')
    {
        if($id_checklist_info)
            return DB::table('app_sell_car_checklist_info')
                ->where('id_checklist_info', $id_checklist_info)
                ->first();
        else
            return DB::table('app_sell_car_checklist_info')
                ->where('id_checklist_category', $id_checklist_category)
                ->get();
    }

    public static function get_sell_car_checklist_sub_info($id_checklist_info='', $id_checklist_sub_info='')
    {
        if($id_checklist_sub_info)
            return DB::table('app_sell_car_checklist_sub_info')
                ->where('id_checklist_sub_info', $id_checklist_sub_info)
                ->first();
        else
            return DB::table('app_sell_car_checklist_sub_info')
                ->where('id_checklist_info', $id_checklist_info)
                ->get();
    }

    public static function get_price($id_branch, $id_car_model_type, $id_car_model, $id_car_price='', $car_with_driver='')
    {
        $query = DB::table('app_car_price')
            ->where('id_branch' , $id_branch);

        if($id_car_model_type)
            $query->where('id_car_model_type', $id_car_model_type);

        if($id_car_model)
            $query->where('id_car_model',$id_car_model);
        
        if($car_with_driver)
            $query->where('car_with_driver', $car_with_driver);
        else
            $query->where('car_with_driver', 0);

        if($id_car_price)
            return $query->where('id_car_price',$id_car_price)
                ->first();
        else
            return $query->orderBy('period_type_date','desc')
                ->orderBy('period_start_date','asc')
                ->orderBy('id_car_price','asc')
                ->get();
    }

    public static function get_car_price_include_vat($id_branch, $id_car_model_type, $id_car_model, $id_car_price='')
    {
        $query = DB::table('app_car_price_include_vat')
            ->where('id_branch' , $id_branch);

        if($id_car_model_type)
            $query->where('id_car_model_type', $id_car_model_type);

        if($id_car_model)
            $query->where('id_car_model',$id_car_model);
        
        if($id_car_price)
            return $query->where('id_car_price',$id_car_price)
                ->first();
        else
            return $query->orderBy('period_type_date','desc')
                ->orderBy('period_start_date','asc')
                ->orderBy('id_car_price','asc')
                ->get();
    }

    public static function get_close_price($id_branch, $id_car_model)
    {
        return DB::table('app_car_price_close')
            ->where('id_branch', $id_branch)
            ->where('id_car_model', $id_car_model)
            ->first();
    }

    public static function get_countries($id_country='')
    {
        $query = DB::table('app_countries');

        if($id_country)
            return $query->where('id_country', $id_country)
            ->first();
        else
            return $query->get();
    }
}

