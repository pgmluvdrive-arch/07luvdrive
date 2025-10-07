<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CustomerModel extends Model
{
    public static function get_customer($id_customer='', $birthday_month='', $search_customer='')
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

        if($birthday_month)
            $query->whereMonth('birthday', $birthday_month);

        if($id_customer)
            return $query->where('id_customer', $id_customer)
                ->first();
        else
           return $query->get();
    }

    public static function exchange_reward($id_customer='', $id_reward='', $reward_status)
    {
        $query = DB::table('app_customer_exchange')
            ->where('reward_status', $reward_status);

        if($id_customer)
            $query->where('add_by', $id_customer);

        if($id_reward)
            $query->where('id_reward', $id_reward);

        return $query->get();
    }

    public static function customerPoint($id_booking='', $id_customer='')
    {
        $query = DB::table('app_point');

        if($id_booking)
            $query->where('id_booking', $id_booking);
        
        if($id_customer)
            $query->where('id_customer', $id_customer);

        return $query->get();
    }

    public static function addressOrder($id_customer='')
    {
        $query = DB::table('app_customer_address');

        if($id_customer)
            $query->where('id_customer', $id_customer);

        return $query->get();
    }
}

