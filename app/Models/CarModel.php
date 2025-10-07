<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CarModel extends Model
{
    public static function carBrandInfo($id_branch='', $id_brand='')
    {
        $query = DB::table('app_brand');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($id_brand)
            return $query->where('id', $id_brand)
                ->first();
        else
            return $query->orderBy('car_title', 'asc')
                ->get();
    }

    public static function carModelInfo($id_branch='', $id_car_model='', $id_brand='')
    {
        $query = DB::table('app_car_model');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        //$query->where('car_model_published', 1);

        if($id_car_model)
            return $query->where('id_car_model', $id_car_model)
                ->first();
        else
        {
            if($id_brand)
                $query->where('id_brand', $id_brand);

            return $query->orderBy('car_model_title', 'asc')
                ->get();
        }
    }

    public static function carInfo($id_branch='', $id_car='', $license_number='', $search_brand='', $search_car_model='', $car_published='', $order_by='', $id_company='', $car_with_driver='', $sell_car='', $car_all_show='')
    {
        $query = DB::table('view_all_car');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($id_car)
            return $query->where('id_car', $id_car)
                ->first();
        else
        {
            if(isset($id_company)&&($id_company==3))
                $query->whereIn('id_company', ['3', '4']);
            else
            if(isset($id_company)&&($id_company==1))
                $query->where('id_company', $id_company);

            if($search_brand)
                $query->where('id_brand', $search_brand);

            if($search_car_model)
                $query->where('id_car_model', $search_car_model);

            if($car_all_show)
            {
                $query->whereIn('car_show_website', ['1', '2'])
                    ->where('sell_car', 0);
            }
            else
            if(($car_published==1)||($car_published==0))
                $query->where('car_published', $car_published);

            if($license_number)
                $query->where('car_license', 'like', '%'.$license_number.'%');

            if($sell_car)
                $query->where('sell_car', $sell_car);

            if($car_with_driver)
                $query->where('car_with_driver', $car_with_driver);
            else
                $query->where('car_with_driver', 0);
            
            if($order_by=='id_car')
                $query->orderBy('id_car', 'desc');
            
            return $query->get();
        }
    }

    public static function carModelYear($id_branch='', $car_model_year_published='', $id_car_model_year='', $id_car_model='', $car_generation='')
    {
        $query = DB::table('view_car_model_year');

        if($id_branch)
            $query->where('id_branch', $id_branch);

        if($car_model_year_published)
            $query->where('car_model_year_published', $car_model_year_published);
        
        if($car_generation)
            $query->where('car_model_year', $car_generation);

        if($id_car_model)
            $query->where('id_car_model', $id_car_model);

        if($id_car_model_year)
            return $query->where('id_car_model_year', $id_car_model_year)
                ->first();
        else
            return $query->get();
    }

    public static function carModelType($id_car_model_type='')
    {
        $query = DB::table('app_car_model_type');

        if($id_car_model_type)
            return $query->where('id_car_model_type', $id_car_model_type)
                ->first();
        else
            return $query->get();
    }

    public static function carInsurance($id_car='', $data_type='', $id_car_insurance='')
    {
        $query = DB::table('view_car_insurance')
            ->where('id_car', $id_car);

        if($id_car_insurance)
            $query->where('id_car_insurance', $id_car_insurance);

        $query->orderBy('insurance_expired_date', 'desc')
            ->orderBy('id_car_insurance', 'desc');

        if(($data_type=='lastest')||($id_car_insurance))
            return $query->first();
        else
            return $query->get();
    }

    public static function carInsuranceFile($id_car, $id_car_insurance_file='', $id_car_insurance='')
    {
        $query = DB::table('app_car_insurance_file')
            ->where('id_car', $id_car);

        if($id_car_insurance)
            $query->where('id_car_insurance', $id_car_insurance);

        if($id_car_insurance_file)
            return $query->where('id_car_insurance_file', $id_car_insurance_file)
                ->first();
        else
            return $query->get();
    }

    public static function carLicenseFile($id_car, $id_car_license='')
    {
        $query = DB::table('app_car_license_file')
            ->where('id_car', $id_car);

        if($id_car_license)
            return $query->where('id_car_license', $id_car_license)
                ->first();
        else
            return $query->get();
    }

    public static function carMileage($id_car='', $data_type='', $id_car_mileage='')
    {
        $query = DB::table('app_car_mileage')
            ->where('id_car', $id_car);

        if($data_type=='all')
            return $query->get();
        else
        {
            if($id_car_mileage)
                $query->where('id_car_mileage', $id_car_mileage);
            else
                $query->orderBy('id_car_mileage', 'desc');
            
            return $query->first();
        }
    }
}

