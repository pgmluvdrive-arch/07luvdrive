<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PriceModel extends Model
{
	public static function getPrice($id_branch='', $id_car_model_type, $id_car_model, $id_car_price='', $car_with_driver='')
    {
        $query = DB::table('app_car_price');

        if($id_branch)
            $query->where('id_branch' , $id_branch);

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
}