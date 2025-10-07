<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CarLocationModel extends Model
{
    public static function carLocation($id_branch='', $id_car_location='', $max_order='', $search_car_location='')
    {
        $query = DB::table('app_car_location');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($search_car_location)
            $query->where(function($q) use ($search_car_location){
                $q->where('car_location_title', 'like', '%'.$search_car_location.'%')
                ->orWhere('car_location_title_en', 'like', '%'.$search_car_location.'%')
                ->orWhere('car_location_title_cn', 'like', '%'.$search_car_location.'%');
            });

        $query->where('car_location_published', 1);

        if($id_car_location)
            return $query->where('id_car_location', $id_car_location)
                ->first();
        else
        if($max_order)
            return $query->max('car_order');
        else
            return $query->orderBy('id_car_location', 'desc')
                ->get();
    }

    public static function carLocationType($id_location_type='')
    {
        $query = DB::table('app_car_location_type');

        if($id_location_type)
            return $query->where('id_location_type', $id_location_type)
                ->first();
        else
            return $query->orderBy('location_type_title', 'asc')
                ->get();
    }
}

