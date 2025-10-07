<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DriverModel extends Model
{
    public static function get_booking_driver($id_branch, $start_date, $end_date)
    {
        $query = DB::table('view_booking_data');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        $query->where(function($q) use ($start_date, $end_date){
            $q->whereBetween('pickup_date', [$start_date, $end_date])
            ->orWhereBetween('return_date', [$start_date, $end_date])
            ->orWhereBetween('continue_car_date', [$start_date, $end_date])
            ->orWhereBetween('return_early_date', [$start_date, $end_date])
            ->orWhere('return_date', '=', $end_date)
            ->orWhere('continue_car_date', '=', $end_date)
            ->orWhere('return_early_date', '=', $end_date);
        })
        ->whereIn('booking_status', ['1', '2']);
            //->whereMonth('return_date', date('m', strtotime($end_date)));
        
        return $query->get();
    }

    public static function car_driver_expense($id_branch, $count='', $year='', $month='', $id_expense='', $access_branch='', $start_date='', $end_date='', $search_driver='', $search_expense_list='', $search_expense_branch='')
    {
        if($count)
        {
            $query = DB::table('app_car_driver_expense')
                ->where('id_branch', $id_branch)
                ->where('expense_status', 1);

            if($start_date||$end_date)
                $query->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('expense_date', [$start_date, $end_date]);
                });

            if($year)
                $query->where('expense_year', $year);

            if($month)
                $query->where('expense_month', $month);

            if($access_branch)
                $query->where('id_branch', $access_branch);

            if($search_expense_branch)
                $query->where('id_branch_expense', $search_expense_branch);

            if($search_expense_list)
                $query->where('expense_list', $search_expense_list);

            if($search_driver)
                $query->where('id_driver', $search_driver);

            return $query->get()
                ->sum('amount_cost');
        }
        else
        {
            $query = DB::table('app_car_driver_expense as a')
                ->select('a.*', 'b.car_title', 'b.car_model_title', 'b.car_license','c.firstname', 'c.lastname')
                ->join('view_all_car as b', 'a.id_car', '=', 'b.id_car', 'left')
                ->join('app_admin as c', 'a.id_driver', '=', 'c.id', 'left')
                ->where('a.id_branch', $id_branch)
                ->where('a.expense_status', 1);

            if($start_date||$end_date)
                $query->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('a.expense_date', [$start_date, $end_date]);
                });

            if ($id_expense)
                return $query->where('a.id_expense', $id_expense)
                    ->first();
            else
            {
                if($access_branch)
                    $query->where('a.id_branch_expense', $access_branch);
                
                if($search_expense_branch)
                    $query->where('a.id_branch_expense', $search_expense_branch);

                if($search_expense_list)
                    $query->where('a.expense_list', $search_expense_list);

                if($search_driver)
                    $query->where('a.id_driver', $search_driver);

                $query->orderBy('a.expense_date', 'desc')
                    ->orderBy('a.id_driver', 'asc');

                return $query->get();
            }
        }
    }

    public static function car_driver_transfer_money($id_branch, $count='', $year='', $month='', $access_branch='', $start_date='', $end_date='', $search_expense_branch='', $id_transfer_money='')
    {
        if($count)
        {
            $query = DB::table('app_car_driver_transfer_money')
                ->where('id_branch', $id_branch)
                ->where('transfer_status', 1)
                ->where(function($q) use ($start_date, $end_date){
                    $q->whereBetween('transfer_date', [$start_date, $end_date]);
                })
                ->where('transfer_year', $year)
                ->where('transfer_month', $month);

            if($access_branch)
                $query->where('id_branch_transfer', $access_branch);

            if($search_expense_branch)
                $query->where('id_branch_transfer', $search_expense_branch);

            return $query->get()
                ->sum('transfer_amount');
        }
        else
        {
            $query = DB::table('app_car_driver_transfer_money')
                ->where('transfer_status', 1);

            if($id_branch)
                $query->where('id_branch', $id_branch);
                    
            if($start_date)
                $query->where(function($q) use ($start_date, $end_date){
                        $q->whereBetween('transfer_date', [$start_date, $end_date]);
                    });

            if($year)
                $query->where('transfer_year', $year);

            if($month)        
                $query->where('transfer_month', $month);

            if($id_transfer_money)
                return $query->where('id_transfer_money', $id_transfer_money)
                    ->first();
            else
            if ($access_branch)
                return $query->where('id_branch_transfer', $access_branch)
                    ->first();
            else
            {
                if($search_expense_branch)
                    $query->where('id_branch_transfer', $search_expense_branch);

                return $query->orderBy('transfer_year', 'desc')
                    ->orderBy('transfer_month', 'desc')
                    ->orderBy('transfer_date', 'desc')
                    ->orderBy('add_datetime', 'desc')
                    ->get();
            }
        }
    }

    public static function car_driver_expense_image($id_expense='', $id_transfer_money='', $id_image_path='')
    {
        $query = DB::table('app_car_driver_image_files');        

        if($id_expense)
            $query->where('id_expense', $id_expense);

        if($id_transfer_money)
            $query->where('id_transfer_money', $id_transfer_money);

        if($id_image_path)
            return $query->where('id_image_path', $id_image_path)
                ->first();
        else
            return $query->get();
    }

    public static function carDeliveryCustomer($id_booking='', $return_money='')
    {
        $query = DB::table('app_car_delivery_customer');

        if($id_booking)
        {
            return $query->where('id_booking', $id_booking)
                ->first();
        }
        else
        {
            if($return_money)
                $query->where('return_money', $return_money);

            return $query->get();
        }
    }

    public static function CarDeliveryCustomerFile($id_booking='', $delivery_type='', $id_files='', $uuid_booking='')
    {
        $query = DB::table('app_car_delivery_customer_files');

        if($delivery_type)
            $query->where('delivery_type', $delivery_type);

        if($id_files||$uuid_booking)
        {
            if($id_files)
                $query->where('id_files', $id_files);

            if($uuid_booking)
                $query->where('uuid_booking', $uuid_booking);
            
            return $query->first();
        }
        else
        {
            if($id_booking)
                $query->where('id_booking', $id_booking);
                
            return $query->get();
        }
    }
}
