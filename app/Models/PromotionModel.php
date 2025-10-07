<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PromotionModel extends Model
{
    public static function promotion($id_promotion='')
    {
        $query = DB::table('app_promotion');

        if($id_promotion)
            return $query->where('id_promotion', $id_promotion)
                ->first();
        else
            return $query->orderBy('id_promotion', 'desc')
                ->get();
    }

    public static function bookingPromotion($id_promotion, $count='')
    {
        $query = DB::table('app_car_booking_promotion')
            ->where('id_promotion', $id_promotion);

        if($count)
            return $query->count();
        else
            return $query->get();
    }

    public static function coupon($id_coupon='')
    {
        $query = DB::table('app_coupon');

        if($id_coupon)
            return $query->where('id_coupon', $id_coupon)
                ->first();
        else
            return $query->orderBy('id_coupon', 'desc')
                ->get();
    }

    public static function couponCode($id_coupon='', $id_coupon_code='', $coupon_code='', $id_coupon_booking='')
    {
        $query = DB::table('view_coupon_code');

        if($id_coupon)
            $query->where('id_coupon', $id_coupon);

        if(($id_coupon_code)||($coupon_code)||($id_coupon_booking))
        {   
            if($id_coupon_code)
                $query->where('id_coupon_code', $id_coupon_code);

            if($coupon_code)
                $query->where('coupon_code', $coupon_code);

            if($id_coupon_booking)
                $query->where('id_coupon_booking', $id_coupon_booking);

            return $query->first();
        }
        else
            return $query->orderBy('id_coupon_code', 'desc')
                ->get();
    }
}

