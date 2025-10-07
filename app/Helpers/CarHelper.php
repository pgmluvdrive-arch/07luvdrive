<?php
namespace App\Helpers;

use App\Models\AdminModel;
use App\Models\GlobalModel;
use App\Models\CarModel;
use App\Helpers\AdminHelper;
use Carbon\Carbon;

class CarHelper
{
    public static function getCarInfo($id_branch, $id_car, $search_car, $search_brand, $search_by_car_model, $car_published, $order_by, $search_partner, $car_with_driver)
    {
        $carInfo = CarModel::carInfo($id_branch, $id_car, $search_car, $search_brand, $search_by_car_model, $car_published, $order_by, $search_partner, $car_with_driver);
        $arr_car_model = array();
        $arr_car_info = array();
        $data = array();
        
        if(isset($carInfo)&&$carInfo)
        {
            foreach($carInfo as $item)
            {
                $arr_car_model[$item->id_car_model] = array(
                    'id_brand' => $item->id_brand,
                    'id_car_model' => $item->id_car_model,
                    'car_title' => $item->car_title,
                    'car_model_title' => $item->car_model_title,
                    'id_model_type' => $item->id_model_type
                ); 

                $carModelYear = collect(CarModel::carModelYear($id_branch, $car_model_year_published='', $id_car_model_year='', $item->id_car_model))->all();
                if(isset($carModelYear)&&$carModelYear)
                {
                    foreach($carModelYear as $val)
                    {
                        $arr_car_info[$item->id_brand][$item->id_car_model]['car_model_data'] = $val;
                        $arr_car_info[$item->id_brand][$item->id_car_model]['car_model_year'][$val->car_model_year] = $val->car_model_year;
                    }
                }
            }

            $data = array(
                'car_model' => $arr_car_model,
                'car_info' => $arr_car_info
            );
        }

        return $data;
    }

    public static function getCarModel($id_branch, $car_with_driver)
    {
        $id_car = '';
        $search_car = '';
        $search_brand = '';
        $search_by_car_model = '';
        $car_published = 1; 
        $order_by = ''; 
        $search_partner = '';
        $car_model = array();

        $getCarInfo = \App\Helpers\CarHelper::getCarInfo($id_branch, $id_car, $search_car, $search_brand, $search_by_car_model, $car_published, $order_by, $search_partner, $car_with_driver);

        $get_price = array();
        $car_brand = AdminHelper::CarBrandHelper($id_branch);
        if(isset($getCarInfo)&&$getCarInfo)
        {
            foreach($getCarInfo['car_model'] as $item)
            {
                $get_price[$item['id_car_model']] = collect(AdminModel::get_price($id_branch, $item['id_model_type'], $item['id_car_model'], '', 1))->all();

                if(isset($get_price[$item['id_car_model']])&&$get_price[$item['id_car_model']])
                {
                    foreach($get_price[$item['id_car_model']] as $val)
                    {
                        if($val->period_type_date==1)
                        {
                            $daily_price = json_decode($val->daily_price);
                            $arr_daily_price = array();
                            foreach($daily_price as $model_year => $val_daily_price)
                            {   
                                $arr_daily_price[$item['id_car_model']]['all_price'][$val_daily_price->all_price][] = $model_year;
                                $arr_daily_price[$item['id_car_model']]['member_price'][$val_daily_price->member_price][] = $model_year;
                            }
                            $data_daily_price = \App\Helpers\CarHelper::sort_price_by_year($arr_daily_price, $item['id_car_model'], 'daily_price');

                            $weekly_price = json_decode($val->weekly_price);
                            $arr_weekly_price = array();
                            foreach($weekly_price as $model_year => $val_weekly_price)
                            {   
                                $arr_weekly_price[$item['id_car_model']]['all_price'][$val_weekly_price->all_price][] = $model_year;
                                $arr_weekly_price[$item['id_car_model']]['member_price'][$val_weekly_price->member_price][] = $model_year;
                            }
                            $data_weekly_price = \App\Helpers\CarHelper::sort_price_by_year($arr_weekly_price, $item['id_car_model'], 'weekly_price');

                            $monthly_price = json_decode($val->monthly_price);
                            $arr_monthly_price = array();
                            foreach($monthly_price as $model_year => $val_monthly_price)
                            {   
                                $arr_monthly_price[$item['id_car_model']]['all_price'][$val_monthly_price->all_price][] = $model_year;
                                $arr_monthly_price[$item['id_car_model']]['member_price'][$val_monthly_price->member_price][] = $model_year;
                            }
                            $data_monthly_price = \App\Helpers\CarHelper::sort_price_by_year($arr_monthly_price, $item['id_car_model'], 'monthly_price');

                            $car_model[$item['id_brand']][$item['id_car_model']]['price_data'] = array(
                                'holiday_title' => '',
                                'period_start_date' => '',
                                'period_end_date' => '',
                                'minimum_day' => '',
                                'daily_price' => $data_daily_price[$item['id_car_model']]['daily_price'],
                                'weekly_price' => $data_weekly_price[$item['id_car_model']]['weekly_price'],
                                'monthly_price' => $data_monthly_price[$item['id_car_model']]['monthly_price']
                            );
                        }
                        else
                        if($val->period_type_date==2)
                        {
                            $holiday_daily_price = json_decode($get_price[$item['id_car_model']][0]->daily_price);
                            $arr_holiday_daily_price = array();
                            foreach($holiday_daily_price as $model_year => $val_daily_price)
                            {  
                                $arr_holiday_daily_price[$item['id_car_model']]['all_price'][$val_daily_price->all_price][] = $model_year;
                                $arr_holiday_daily_price[$item['id_car_model']]['member_price'][$val_daily_price->member_price][] = $model_year;
                            }
                            $data_holiday_daily_price = \App\Helpers\CarHelper::sort_price_by_year($arr_holiday_daily_price, $item['id_car_model'], 'daily_price');

                            $car_model[$item['id_brand']][$item['id_car_model']]['holiday_price_data'] = array(
                                'holiday_title' => $get_price[$item['id_car_model']][0]->holiday_title,
                                'period_start_date' => $get_price[$item['id_car_model']][0]->period_start_date,
                                'period_end_date' => $get_price[$item['id_car_model']][0]->period_end_date,
                                'minimum_day' => $get_price[$item['id_car_model']][0]->minimum_day,
                                'daily_price' => $data_holiday_daily_price[$item['id_car_model']]['daily_price'],
                                'weekly_price' => '',
                                'monthly_price' => ''
                            );

                            continue;
                        }
                    }
                }

                $car_model[$item['id_brand']][$item['id_car_model']]['close_sell'] = AdminModel::get_close_price($id_branch, $item['id_car_model']);
                $car_model[$item['id_brand']][$item['id_car_model']]['car_model_data'] = $getCarInfo['car_info'][$item['id_brand']][$item['id_car_model']]['car_model_data'];
                $car_model[$item['id_brand']][$item['id_car_model']]['car_model_year'] = $getCarInfo['car_info'][$item['id_brand']][$item['id_car_model']]['car_model_year'];
            }
        }

        return $car_model;
    }

    public static function sort_price_by_year($arr_price, $id_car_model, $price_type)
    {
        foreach($arr_price[$id_car_model]['all_price'] as $val_price => $a)
            $new_arr_price[$id_car_model]['all_price'][$val_price] = implode('_', $a);

        foreach($new_arr_price[$id_car_model]['all_price'] as $val_price => $val_year)
        {
            $arr_data_price[$id_car_model][$price_type][$val_year]['all_price'] = $val_price;

            if(isset($arr_price[$id_car_model]['deposit_price'])&&$arr_price[$id_car_model]['deposit_price'])
            {
                foreach($arr_price[$id_car_model]['deposit_price'] as $deposit_val_price => $deposit_val_year)
                { 
                    $arr_val_year = explode('_', $val_year);
                    if(count($arr_val_year)==1)
                    {
                        if(in_array($arr_val_year[0], $deposit_val_year))
                           $arr_data_price[$id_car_model][$price_type][$val_year]['deposit_price'] = $deposit_val_price;    
                    }
                    else
                    {
                        $arr_deposit_val_year= array_intersect($arr_val_year, $deposit_val_year);
                        if(array_diff($arr_val_year, $arr_deposit_val_year) == array_diff($arr_deposit_val_year,$arr_val_year))
                            $arr_data_price[$id_car_model][$price_type][$val_year]['deposit_price'] = $deposit_val_price;
                    }
                }
            }
            
            if(isset($arr_price[$id_car_model]['grace_period_price'])&&$arr_price[$id_car_model]['grace_period_price'])
            {
                foreach($arr_price[$id_car_model]['grace_period_price'] as $deposit_val_price => $deposit_val_year)
                {
                    $arr_val_year = explode('_', $val_year);
                    if(count($arr_val_year)==1)
                    {
                        if(in_array($arr_val_year[0], $deposit_val_year))
                           $arr_data_price[$id_car_model][$price_type][$val_year]['grace_period_price'] = $deposit_val_price;    
                    }
                    else
                    {
                        $arr_deposit_val_year= array_intersect($arr_val_year, $deposit_val_year);
                        if(array_diff($arr_val_year, $arr_deposit_val_year) == array_diff($arr_deposit_val_year,$arr_val_year))
                            $arr_data_price[$id_car_model][$price_type][$val_year]['grace_period_price'] = $deposit_val_price;
                    }
                }
            }
        }

        foreach($arr_price[$id_car_model]['member_price'] as $val_price => $a)
        {
            if($val_price)
            {
                $new_arr_price[$id_car_model]['member_price'][$val_price] = implode('_', $a);
            
                foreach($new_arr_price[$id_car_model]['member_price'] as $val_price => $val_year)
                    $arr_data_price[$id_car_model][$price_type][$val_year]['member_price'] = $val_price;
            }
        }

        return $arr_data_price;
    }

    public static function checkAvailableCar($id_branch, $start_date, $end_date)
    {

        $id_car = '';
        $search_car = '';
        $search_brand = '';
        $search_by_car_model = '';
        $car_published = 1; 
        $order_by = ''; 
        $search_partner = '';
        $car_model = array();
        $car_with_driver = 0;

        $getCarInfo = \App\Helpers\CarHelper::getCarInfo($id_branch, $id_car, $search_car, $search_brand, $search_by_car_model, $car_published, $order_by, $search_partner, $car_with_driver);

        $free_car = array();
        $total_car = 0; 
        $carInfo = CarModel::carInfo($id_branch, $id_car, $search_car='', $search_brand='', $search_by_car_model='', $car_published=1);
        if(isset($carInfo)&&$carInfo)
        {   
            $total_car = count($carInfo);
            foreach($carInfo as $item)
            {
                $available_car[$item->id_car_model][$item->car_generation] = \App\Helpers\GlobalHelper::checkAvailableCar($id_branch, $item->id_car_model, date('Y-m-d', strtotime($start_date)), date('H:i', strtotime($start_date)), date('Y-m-d', strtotime($end_date)), date('H:i', strtotime($end_date)), $item->car_generation, $test='', $page='admin');
                $json_available_car[$item->id_car_model][$item->car_generation] = (isset($available_car[$item->id_car_model][$item->car_generation])&&$available_car[$item->id_car_model][$item->car_generation])?json_decode($available_car[$item->id_car_model][$item->car_generation]):'';

                if(isset($json_available_car[$item->id_car_model][$item->car_generation]->available_car)&&$json_available_car[$item->id_car_model][$item->car_generation]->available_car)
                {
                    $free_car[$item->id_car_model][$item->car_generation]['car_model'] = $item->car_title.' '.$item->car_model_title;
                    $free_car[$item->id_car_model][$item->car_generation]['total_free'] = count(get_object_vars($json_available_car[$item->id_car_model][$item->car_generation]->available_car));
                }
            }
        }

        $total_available_all_car = 0;
        foreach($free_car as $item)
        {
            foreach($item as $val)
                $total_available_all_car = $total_available_all_car+$val['total_free'];
        }

        return $data = array(
            'total_available_all_car' => $total_available_all_car
        );
        
        /*$arr_request = array(
            'id_branch' => 1,
            'pickup_date' => date('Y-m-d', strtotime($start_date)),
            'return_date' => date('Y-m-d', strtotime($end_date)),
            'pickup_time' => date('H:i', strtotime($start_date)),
            'return_time' => date('H:i', strtotime($end_date)),
            'pickup_location' => 1,
            'return_location' => 1,
            'page' => '',
            'test' => 0
        );
        //echo'<pre>';
        //print_r($arr_request);
        /*$res_car_info = $this->api_car->car_info($arr_request);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_model =  $arr_car_info->original;
        
        $arr_car_generation = array();
        if(isset($car_model)&&$car_model)
        {
            foreach($car_model as $car_price => $item_data)
            {
                foreach($item_data as $id_car_model => $item)
                {
                    $arr_car_generation[$car_price][$id_car_model] = $item->car_generation;
                }
            }

        }
        
        

        $total_available_all_car = 0;
        $data_free = array();
        foreach($arr_car_generation as $item_model)
        {
            foreach($item_model as $id_car_model => $item_car_generation)
            {
                $total_available_car_model = 0;
                if(isset($free_car[$id_car_model])&&$free_car[$id_car_model])
                {
                    if(count($item_car_generation)>1)
                    {
                        ksort($item_car_generation);
                        $first_car_generation = reset($item_car_generation);
                        $last_car_generation = end($item_car_generation);
                        
                        if($first_car_generation>$last_car_generation)
                            $text_car_generation = $last_car_generation.'-'.$first_car_generation;
                        else
                            $text_car_generation = ($first_car_generation==$last_car_generation)?$first_car_generation:$first_car_generation.'-'.$last_car_generation;
                    }
                    else
                        $text_car_generation = reset($item_car_generation);

                    foreach($item_car_generation as $car_generation)
                    {
                        if(isset($free_car[$id_car_model][$car_generation])&&$free_car[$id_car_model][$car_generation])
                        {
                            if(in_array($car_generation, $item_car_generation))
                            {   
                                $total_available_all_car = $total_available_all_car+$free_car[$id_car_model][$car_generation]['total_free'];
                                $total_available_car_model = $total_available_car_model+$free_car[$id_car_model][$car_generation]['total_free'];

                                $data_free[$id_car_model][$text_car_generation] = array(
                                    'id_car_model' => $id_car_model,
                                    'car_model' => $free_car[$id_car_model][$car_generation]['car_model'],
                                    'car_generation' => $text_car_generation,
                                    'available_car' => $total_available_car_model
                                );
                            }
                        }
                    }
                }
            }
        }
        
        $data_car = array(
            'total_car' => $total_car,
            'sum' => $total_available_all_car,
            'color' => '#5fac07',
            'data_car_free' => $data_free
        );

        return $data_car;*/
    }
}

