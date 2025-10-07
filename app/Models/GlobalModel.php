<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GlobalModel extends Model
{
    public static function insertData($tb, $data_insert)
    {
        $id_table = DB::table($tb)->insertGetId($data_insert);

        return $id_table;
    }

    public static function deleteData($tb, $data_delete)
    {
        $query = DB::table($tb);

        if(isset($data_delete)&&$data_delete)
        {
            foreach($data_delete as $column => $item)
                $query->where($column, $item);
        }

        return $query->delete();

    }

    public static function updateData($tb, $data_update, $condition)
    {
        $query = DB::table($tb);
        
        if(isset($condition)&&$condition)
        {
            foreach($condition as $column => $item)
                $query->where($column, $item);
                    
            $query->update($data_update);
        }

        return $query;
    }

    public static function get_brand($id_branch, $id_brand='')
    {
        if($id_brand)
            return DB::table('app_brand')
                ->select('id','id_branch','car_title', 'car_published')
                ->where('id_branch', $id_branch)
                ->where('car_published', 1)
                ->where('id', $id_brand)
                ->first();
        else
            return DB::table('app_brand')
                ->select('id','id_branch','car_title', 'car_published')
                ->where('id_branch', $id_branch)
                ->where('car_published', 1)
                ->orderBy('car_title', 'asc')
                ->get();
    }

    public static function get_location($id_car_location='')
    {
        if($id_car_location)
            return DB::table('app_car_location')
                ->where('id_car_location', $id_car_location)
                ->first();
        else
            return DB::table('app_car_location as a')
                ->select('a.*', 'b.id_province', 'b.province_name', 'b.province_name_en', 'b.province_name_cn','c.location_type_title', 'c.location_type_title_en', 'c.location_type_title_cn', 'c.location_type_icon')
                ->join('app_province as b', 'a.id_province', '=', 'b.id_province', 'left')
                ->join('app_car_location_type as c', 'a.id_location_type', '=', 'c.id_location_type', 'left')
                ->where('a.car_location_published', 1)
                ->orderBy('b.province_name', 'desc')
                ->orderBy('a.car_order', 'asc')
                ->orderBy('a.car_location_title', 'asc')
                ->get();
    }

    public static function get_customer($id_customer='', $email='', $password='', $name='', $lastname='', $phone='')
    {
        $query = DB::table('app_customer');

        if($id_customer)
            $query->where('id_customer', $id_customer);

        if($name)
            $query->where('name', 'like', $name);
        else
        if(($name)&&($lastname))
            $query->where('name', 'like', $name)
                ->where('lastname', 'like', $lastname);
        
        if($email&&$password)
            $query->where('password', 'like', $password)
                ->where(function($q)use ($email) {
                    $q->where('email', $email)
                    ->orWhere('phone', $email);
                });
        else  
        if($email)
            $query->where('email', 'like', $email);
        else
        if($password)
            $query->where('password', 'like', $password);
        else
        if($phone)
            $query->where('phone', $phone);   

        return $query->first();
    }

    public static function get_data_customer($name='', $lastname='')
    {
        return $query = DB::table('app_customer')
            ->where('name', 'like', $name)
            ->where('lastname', 'like', $lastname)
            ->first();
    }

    public static function get_customer_exchange($id_customer,$reward_category)
    {
       return DB::table('app_customer_exchange as a')
            ->join('app_reward as b', 'a.id_reward', '=', 'b.id_reward')
            ->where('b.reward_category', $reward_category)
            ->where('a.add_by',$id_customer)
            ->where('b.reward_startdate', '<=', Carbon::now())
            ->where('b.reward_enddate', '>=', Carbon::now())
            ->get()
            ->count();
    }

    public static function get_reward($reward_category='', $id_reward='')
    {
        $query = DB::table('app_reward')
            ->where('reward_startdate', '<=', Carbon::now());

        if(($reward_category==1)||($reward_category==2))
        {
            $query->where('point_use_type', 1);

            if($reward_category==1)
                $query->where('reward_published', 1);
        }
        else
            $query->where('reward_enddate', '>=', Carbon::now());

        if($reward_category)
            $query->where('reward_category', $reward_category);

        if($id_reward)
        {
            return $query->where('id_reward', $id_reward)
                ->first();
        }
        else
            return $query->get();
    }

    public static function get_promotion($promotion_code, $id_customer)
    {
        $query = DB::table('app_promotion');

        if($promotion_code)
            $query->where('promotion_code', $promotion_code);
       
        /*
        if($id_customer)
            $query->where('is_member',1);
        */
            
        $query->where('promotion_startdate', '<=', Carbon::now())
            ->where('promotion_enddate', '>=', Carbon::now());
        
        if($promotion_code)
            return $query->first();
        else
            return $query->get();
    }

    public static function get_reward_code($promotion_code, $id_customer)
    {
        $query = DB::table('app_customer_exchange as a')
            ->select('a.*', 'b.id_branch', 'b.reward_title', 'b.reward_use_holiday', 'b.reward_minimum_day', 'b.reward_amount')
            ->join('app_reward as b', 'a.id_reward', '=', 'b.id_reward', 'left');

        if($promotion_code)
            $query->where('a.reward_promotion_code', $promotion_code);
       
        if($id_customer)
            $query->where('a.add_by', $id_customer);

        return $query->where('a.reward_expired', '>=', Carbon::now())
            ->first();
    }

    public static function get_exchange_all_reward($reward_category)
    {
        return DB::table('app_customer_exchange as a')
            ->select('a.add_by as customer_exchange', 'a.add_datetime as customer_exchange_datetime', 'b.*')
            ->join('app_reward as b', 'a.id_reward', '=', 'b.id_reward')
            ->where('b.reward_startdate', '<=', Carbon::now())
            ->where('b.reward_enddate', '>=', Carbon::now())
            ->where('b.reward_category',$reward_category)
            ->get();
    }

    public static function get_customer_exchange_gifts($id_customer, $exchange_date='')
    {
        $query = DB::table('app_customer_exchange_gifts')
            ->where('add_by', $id_customer);

        if($exchange_date)
            $query->where('exchange_date', $exchange_date);
            
        return $query->get();
    }

    public static function get_point($id_customer, $point_status='')
    {
        $query = DB::table('app_point')
            ->where('id_customer', $id_customer);

        if($point_status)
            $query->where('point_status', $point_status);
        else
            $query->where('point_status', 1);

        return $query->orderBy('expired_datetime', 'asc')
            ->orderBy('point', 'asc')
            ->get();
    }

    public static function get_booking_car($id_branch, $id_brand, $id_car_model, $pickup_date, $return_date, $pickup_time, $return_time)
    {
        return DB::table('app_car_booking as a')
            ->select('b.id_car')
            ->join('app_car as b', function($join_car){
                $join_car->on('a.id_car', '!=', 'b.id_car')
                    ->on('a.id_car_model', '=', 'b.id_car_model');
            })
            ->where('a.id_branch', $id_branch)
            ->where('a.id_car_model', $id_car_model)
            ->where('b.car_published', 1)
            /*->where(function($q) use ($pickup_date, $return_date) {
                $q->whereBetween('a.pickup_date', [$pickup_date, $return_date])
                ->orwhereBetween('a.return_date', [$pickup_date, $return_date]);
            })*/
            ->first();
    }

    public static function get_booking_data($id_booking='', $partner='')
    {
        if($partner)
            return DB::table('view_booking_data_partner')
                ->where('id_booking', $id_booking)
                ->first();
        else
        {
            if($id_booking)
                return DB::table('view_booking_data')
                    ->where('id_booking', $id_booking)
                    ->first();
        }
    }

    public static function get_block_car($id_branch, $id_car_model, $pickup_date, $return_date)
    {
        return DB::table('app_block_car')
            ->where('id_branch', $id_branch)
            ->where('id_car_model', $id_car_model)
            ->where(function($q) use ($pickup_date, $return_date) {
                $q->whereBetween('block_start_date', [$pickup_date, $return_date])
                ->orwhereBetween('block_end_date', [$pickup_date, $return_date]);
            })
            ->get();
    }

    public static function get_car_model($id_branch='', $id_car_model='', $car_generation='')
    {
        $query = DB::table('view_car_model_year')
            ->where('car_model_year_published', 1);

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($id_car_model)
            $query->where('id_car_model', $id_car_model);

        if($car_generation)
            $query->where('car_model_year', $car_generation);

        if($id_car_model&&$car_generation)
            return $query->first();
        else
            return $query->get();
    }

    public static function get_data_price($id_branch, $id_car_model_type, $id_car_model, $pickup_date='', $return_date='', $car_with_driver='')
    {
        $query = DB::table('app_car_price')
            ->select('id_car_price', 'car_price_type', 'is_holiday', 'holiday_title', 'is_use_promotion', 'period_type_date', 'period_start_date', 'period_end_date', 'use_day', 'minimum_day', 'daily_price', 'weekly_price', 'monthly_price')
            ->where('id_branch' , $id_branch);
            //->where('period_start_date', '<=', $pickup_date)
            //->where('period_end_date', '>=', $return_date);

        if($car_with_driver)
            $query->where('car_with_driver', $car_with_driver);
        else
            $query->where('car_with_driver', 0);

        if($id_car_model_type)
            $query->where('id_car_model_type', $id_car_model_type);

        if($id_car_model)
            $query->where('id_car_model',$id_car_model);
        
        return $query->orderBy('period_type_date','desc')
            ->orderBy('period_start_date','asc')
            ->orderBy('id_car_price','asc')
            ->get();
    }

    public static function get_data_price_include_vat($id_branch, $id_car_model_type, $id_car_model, $pickup_date='', $return_date='')
    {
        $query = DB::table('app_car_price_include_vat')
            ->select('car_price_type', 'is_holiday', 'holiday_title', 'is_use_promotion', 'period_type_date', 'period_start_date', 'period_end_date', 'use_day', 'minimum_day', 'daily_price', 'weekly_price', 'monthly_price')
            ->where('id_branch' , $id_branch);
            //->where('period_start_date', '<=', $pickup_date)
            //->where('period_end_date', '>=', $return_date);

        if($id_car_model_type)
            $query->where('id_car_model_type', $id_car_model_type);

        if($id_car_model)
            $query->where('id_car_model',$id_car_model);
        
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

    public static function get_feature($id_feature='')
    {
        if($id_feature)
            return DB::table('app_car_feature')
                ->where('id_car_feature', $id_feature)
                ->first();
        else
            return DB::table('app_car_feature')
                ->get();
    }

    public static function get_booking_promotion($id_booking)
    {
        return DB::table('app_car_booking_promotion as a')
            ->select('a.id_promotion', 'b.promotion_title')
            ->join('app_promotion as b', 'a.id_promotion', '=', 'b.id_promotion')   
            ->where('a.id_booking', $id_booking)
            ->first();
    }

    public static function get_customer_booking($id_customer)
    {
        return DB::table('app_car_booking')
            ->where('id_customer',$id_customer)
            ->get()
            ->count();
    }

    public static function get_count_booking_promotion($id_promotion, $id_customer)
    {
        return DB::table('app_car_booking_promotion as a')
            ->join('app_promotion as b', 'a.id_promotion', '=', 'b.id_promotion')
            ->where('a.id_promotion',$id_promotion)
            ->where('a.promotion_status', 1)
            ->where('a.add_by', $id_customer)
            ->get()
            ->count();
    }

    public static function get_booking_reward($id_booking)
    {
        return DB::table('app_car_booking_reward as a')
            ->select('a.*', 'b.id_customer_exchange', 'b.id_reward', 'b.reward_promotion_code', 'c.reward_title')
            ->join('app_customer_exchange as b', 'a.id_customer_exchange', '=', 'b.id_customer_exchange')   
            ->join('app_reward as c', 'b.id_reward', '=', 'c.id_reward')
            ->where('a.id_booking', $id_booking)
            ->first();
    }

    public static function get_province($province='')
    {
        $query = DB::table('app_province');

        if($province)
            return  $query->where('id_province', $province)
                ->first();
        else
            return  $query->get();
    }

    public static function get_amphur($amphur='')
    {
        $query = DB::table('app_amphur');

        if($amphur)
            return  $query->where('amphur_id', $amphur)
                ->first();
        else
            return  $query->get();
    }

    public static function get_district($district='')
    {
        $query = DB::table('app_district');

        if($district)
            return  $query->where('district_id', $district)
                ->first();
        else
            return  $query->get();
    }

    public static function get_e_voucher($id_e_voucher='')
    {
        if($id_e_voucher)
            return DB::table('app_e_voucher')
            ->where('id_e_voucher', $id_e_voucher)
            ->first();
        else
            return DB::table('app_e_voucher')
                ->orderBy('e_voucher_price', 'asc')
                ->get();
    }

    public static function get_e_voucher_order($id_customer='', $ip_address='', $id_e_voucher='', $order_status='', $id_order_complete='')
    {
        $query = DB::table('view_e_voucher_order');

        if($id_customer)
            $query->where('id_customer', $id_customer);

        if($ip_address)
            $query->where('ip_address', $ip_address);

        if($order_status)
        {
            if($order_status==-1)
                $query->where('add_datetime', '<=', Carbon::now())
                    ->where('expired_order_datetime', '>=', Carbon::now());
                
            $query->where('order_status', $order_status);
        }

        if($id_order_complete)
            $query->where('id_order_complete', $id_order_complete);

        if($id_e_voucher)
            return $query->where('id_e_voucher', $id_e_voucher)
                ->first();
        else
            return $query->orderBy('id_order', 'asc')
                ->get();
    }

    public static function get_order_complete($id_order_complete)
    {
        return DB::table('app_e_voucher_order_complete')
            ->where('id_order_complete', $id_order_complete)
            ->first();
    }
}

