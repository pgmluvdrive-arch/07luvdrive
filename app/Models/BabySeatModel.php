<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BabySeatModel extends Model
{
    public static function babySeatBrand($id_baby_seat_brand='', $baby_seat_brand_status='')
    {
        $query = DB::table('app_baby_seat_brand');

        if($baby_seat_brand_status)
            $query->where('baby_seat_brand_status', $baby_seat_brand_status);

        if($id_baby_seat_brand)
            return $query->where('id_baby_seat_brand', $id_baby_seat_brand)
                ->first();
        else
            return $query->orderBy('id_baby_seat_brand', 'desc')
                ->get();
    }

    public static function babySeat($id_branch='', $id_baby_seat='', $baby_seat_status='', $order_by='')
    {
        $query = DB::table('view_baby_seat');

        if($id_branch)
        {
            if($id_branch==1)
                $query->whereIn('id_branch', ['1','-1']);
            else
                $query->where('id_branch', $id_branch); 
        }

        if($baby_seat_status)
            $query->where('baby_seat_status', $baby_seat_status);
        
        if($id_baby_seat)
            return $query->where('id_baby_seat', $id_baby_seat)
                ->first();
        else
        {
            if($order_by)
                $query->orderBy($order_by, 'asc');
            else
                $query->orderBy('baby_seat_code', 'asc');

            return $query->get();
        }
    }
}

