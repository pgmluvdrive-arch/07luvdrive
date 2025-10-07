<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BookingModel extends Model
{
    public static function bookingData($id_branch='', $start_date='', $end_date='', $id_car_model='', $partner='', $id_car='', $booking_status='', $id_admin='', $id_customer='', $booking_code='', $page='', $uuid_booking='', $id_booking='', $search='')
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

            if(isset($search)&&$search)
            {
                $arr_customer = explode(' ', $search);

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
                                ->orWhere('booking_code', 'like', '%'.$arr_customer[0].'%');
                        
                        if(isset($arr_customer[1])&&$arr_customer[1])
                            $query->orWhere('lastname', '%'.$arr_customer[1].'%');
                    }
                }

                /*$query->where(function($q) use ($search){
                    $q->where('booking_code', 'like', '%'.$search.'%')
                    ->orWhere('name', 'like', '%'.$search.'%');
                });*/

               return $query->get(); 
            }
            else
            {
                if($page=='timeline')
                {
                    if($start_date)
                    {
                        $query->where(function($q) use ($start_date, $end_date){
                            $q->whereBetween('pickup_date', [$start_date, $end_date])
                            ->orWhereBetween('return_date', [$start_date, $end_date])
                            ->orWhereBetween('continue_car_date', [$start_date, $end_date])
                            ->orWhereBetween('return_early_date', [$start_date, $end_date])
                            ->orWhere('return_date', '>=', $end_date)
                            ->orWhere('continue_car_date', '>=', $end_date)
                            ->orWhere('return_early_date', '>=', $end_date);
                        });
                    }
                }
                else
                {
                    if($start_date)
                    {
                        $query->where(function($q) use ($start_date, $end_date){
                            $q->whereBetween('pickup_date', [$start_date, $end_date])
                            ->orWhereBetween('return_date', [$start_date, $end_date])
                            ->orWhereBetween('continue_car_date', [$start_date, $end_date])
                            ->orWhereBetween('return_early_date', [$start_date, $end_date]);
                        });
                    }
                }

                if($id_car)
                    $query->where('id_car', $id_car);

                if($id_car_model)
                    $query->where('id_car_model', $id_car_model);
                
                if($booking_status)
                    $query->where('booking_status', $booking_status);
                else
                {
                    if($id_customer)
                        $query->whereIn('booking_status', ['0', '1', '2']);
                    else
                        $query->whereIn('booking_status', ['1', '2']);
                }
                
                if($id_admin)
                    $query->where('staff_accept', $id_admin);

                if($id_customer)
                    $query->where('id_customer', $id_customer);

                if($booking_code||$uuid_booking||$id_booking)
                {
                    if($id_booking)
                        $query->where('id_booking', $id_booking);

                    if($booking_code)
                        $query->where('booking_code', $booking_code);
                    
                    if($uuid_booking)
                        $query->where('uuid_booking', $uuid_booking);
                    
                    return $query->first();
                }
                else
                    return $query->get();
            }
        }
    }

    public static function bookingContinueCar($id_booking, $id_booking_continue='', $sort_continue_date='')
    {
        $query = DB::table('app_car_booking_continue')
            ->where('id_booking', $id_booking);

        if($id_booking_continue)
            return $query->where('id_booking_continue', $id_booking_continue)
                ->first();
        else
        {
            if($sort_continue_date)
                $query->orderBy('continue_date', 'asc');
            else
                $query->orderBy('payment_status', 'asc')
                    ->orderBy('id_booking_continue', 'desc');

            return $query->get();
        }
    }

    public static function bookingGift($id_booking='')
    {
        $query = DB::table('app_gift_booking');

        if($id_booking)
            return $query->where('id_booking', $id_booking)
            ->first();
        else
        {
            $query->orderBy('id_booking', 'desc');

            return $query->get();
        }
    }
}

