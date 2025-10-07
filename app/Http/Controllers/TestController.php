<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App;
use Carbon\Carbon;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\PriceVatController;
use App\Http\Controllers\Api\BookingDataController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\SmsController;
use App\Helpers\GlobalHelper;
use App\Models\GlobalModel;
use App\Models\AdminModel;
use App\Models\CarModel;
use App\Models\PriceModel;
use App\Helpers\AdminHelper;


class TestController extends Controller
{
    public function __construct()
    {   
        $this->api_price = new PriceController;
        $this->api_price_vat = new PriceVatController;
        $this->api_car = new CarController;
        $this->api_booking = new BookingDataController;
        $this->api_reward = new RewardController;
        $this->api_point = new PointController;
        $this->api_sms = new SmsController;
        $this->day = array('','Mon','Tue','Wed','Thu','Fri','Sat','Sun');
    }

    public function test($lang, Request $request)
    {  
        /*$arr_request = array(
            'id_customer' => 4541,
            'holiday' => 0
        );

        $res_reward_code = $this->api_reward->random_reward_code($arr_request);
        $reward_code = response()->json($res_reward_code);
        $arr_reward_code = json_decode($reward_code->getContent());
        $promotion = $arr_reward_code->original;

        echo'<pre>';
        print_r($promotion);
        exit;*/
        $id_car_model = $request['id_car_model'];     
        $id_branch = (isset($request['id_branch'])&&$request['id_branch'])?$request['id_branch']:1;
        $car_with_driver = (isset($request['car_with_driver'])&&$request['car_with_driver'])?$request['car_with_driver']:0;
        $pages = (isset($request['pages'])&&$request['pages'])?$request['pages']:'';
        $get_pickup_location = GlobalHelper::locationHelper($request['pickup_location']);
        $get_return_location = GlobalHelper::locationHelper($request['return_location']);
        $id_car='';
        $license_number='';
        $search_brand='';
        $search_car_model='';
        $order_by='';
        $id_company='';
        $car_published = 1;
        $test = (isset($request['test'])&&$request['test'])?$request['test']:0;
        $arrCarModel = array();
        $carModelYear = array();
        $carInfo = CarModel::carInfo($id_branch, $id_car, $license_number, $search_brand, $search_car_model, $car_published, $order_by, $id_company, $car_with_driver);

        if(isset($carInfo)&&$carInfo)
        {
            foreach($carInfo as $item)
            {
                $available_car[$item->id_car_model][$item->car_generation] = \App\Helpers\GlobalHelper::checkAvailableCar($id_branch, $item->id_car_model, date('Y-m-d', strtotime($request['pickup_date'])), date('H:i', strtotime($request['pickup_time'])), date('Y-m-d', strtotime($request['return_date'])), date('H:i', strtotime($request['return_time'])), $item->car_generation, $test, $pages='');
                $json_available_car[$item->id_car_model][$item->car_generation] = (isset($available_car[$item->id_car_model][$item->car_generation])&&$available_car[$item->id_car_model][$item->car_generation])?json_decode($available_car[$item->id_car_model][$item->car_generation]):'';

                if(isset($json_available_car[$item->id_car_model][$item->car_generation]->is_booking)&&($json_available_car[$item->id_car_model][$item->car_generation]->is_booking==1))
                {
                    $free_car[$item->id_car_model][$item->car_generation] = $json_available_car[$item->id_car_model][$item->car_generation];
                }

                $all_car_model[$item->id_car_model]['id_brand'] = $item->id_brand;
                $all_car_model[$item->id_car_model]['id_model_type'] = $item->id_model_type;
                $all_car_model[$item->id_car_model]['car_generation'][$item->car_generation] = $item->car_generation;
            }
        }

        if(isset($all_car_model)&&$all_car_model)
        {
            foreach($all_car_model as $id_car_model => $item)
            {
                foreach($item['car_generation'] as $val)
                {   
                    $arr_request = array(
                        'id_branch' => $id_branch,
                        'id_brand' => $item['id_brand'],
                        'id_car_model' => $id_car_model,
                        'id_car_model_year' => $val,
                        'id_model_type' => $item['id_model_type'],
                        'pickup_date' => $request['pickup_date'],
                        'return_date' => $request['return_date'],
                        'pickup_time' => $request['pickup_time'],
                        'return_time' => $request['return_time'],
                        'pickup_location' => $request['pickup_location'],
                        'return_location' => ($get_pickup_location->id_branch==$get_return_location->id_branch)?$request['return_location']:$request['pickup_location'],
                        'car_generation' => $val,
                        'pages' => (isset($request['pages'])&&$request['pages'])?$request['pages']:'',
                        'test' => $test
                    );

                    $res_price_info = $this->api_price->price($arr_request);
                    $price_info = response()->json($res_price_info);
                    $arr_price_info = json_decode($price_info->getContent());
                    $car_model_price[] =  $arr_price_info->original;
                }
            }
        }
        echo'<pre>';
        print_r($car_model_price);
        exit;
        /*if(isset($carInfo)&&$carInfo)
        {
            foreach($carInfo as $item)
            {
                $arrCarModel[$item->id_car_model]['info'] = array(
                    'id_brand' => $item->id_brand,
                    'id_car_model' => $item->id_car_model,
                    'car_title' => $item->car_title,
                    'car_model_title' => $item->car_model_title,
                    'car_model_year_image' => $item->car_model_year_image
                );

                $arrCarModel[$item->id_car_model]['car_model_year'][$item->car_generation] = $item->car_generation;
            }
        }

        $get_price = array();
        $car_brand = AdminHelper::CarBrandHelper($id_branch);
        $car_model = array();

        if(isset($car_brand['car_model'])&&$car_brand['car_model'])
        {
            foreach($car_brand['car_model'] as $item)
            {
                foreach($item as $val_model)
                {
                    if($val_model['car_model_data']->car_brand_published==1)
                    {
                        $get_price = PriceModel::getPrice($id_branch, $val_model['car_model_data']->id_model_type, $val_model['car_model_data']->id_car_model);

                        if(isset($get_price)&&$get_price)
                        {
                            foreach($get_price as $item_price)
                            {
                                $text_price = ($item_price->period_type_date==2)?'holiday':'normal';
                                $price[$val_model['car_model_data']->id_car_model][$text_price]['holiday_title'] = $item_price->holiday_title;
                                $price[$val_model['car_model_data']->id_car_model][$text_price]['period_start_date'] = $item_price->period_start_date;
                                $price[$val_model['car_model_data']->id_car_model][$text_price]['holiday_titperiod_end_datele'] = $item_price->period_end_date;
                                $price[$val_model['car_model_data']->id_car_model][$text_price]['minimum_day'] = $item_price->minimum_day;

                                $daily_price = json_decode($item_price->daily_price);
                                if(isset($daily_price)&&$daily_price)
                                {
                                    foreach($daily_price as $car_model_year => $val_price)
                                    {
                                        $member_price = (isset($val_price->member_price)&&$val_price->member_price)?$val_price->member_price:$val_price->all_price;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['daily_price']['all_price'][$val_price->all_price][$car_model_year] = $car_model_year;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['daily_price']['member_price'][$member_price][$car_model_year] = $car_model_year;
                                    }
                                }

                                $weekly_price = json_decode($item_price->weekly_price);
                                if(isset($weekly_price)&&$weekly_price)
                                {
                                    foreach($weekly_price as $car_model_year => $val_price)
                                    {
                                        $member_price = (isset($val_price->member_price)&&$val_price->member_price)?$val_price->member_price:$val_price->all_price;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['weekly_price']['all_price'][$val_price->all_price][$car_model_year] = $car_model_year;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['weekly_price']['member_price'][$member_price][$car_model_year] = $car_model_year;
                                    }
                                }

                                $monthly_price = json_decode($item_price->monthly_price);
                                if(isset($monthly_price)&&$monthly_price)
                                {
                                    foreach($monthly_price as $car_model_year => $val_price)
                                    {
                                        $member_price = (isset($val_price->member_price)&&$val_price->member_price)?$val_price->member_price:$val_price->all_price;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['monthly_price']['all_price'][$val_price->all_price][$car_model_year] = $car_model_year;
                                        $price[$val_model['car_model_data']->id_car_model][$text_price]['monthly_price']['member_price'][$member_price][$car_model_year] = $car_model_year;
                                    }
                                }
                            }   
                        }

                        $car_model[$val_model['car_model_data']->id_brand][$val_model['car_model_data']->id_car_model] = array(
                            'car_model_info' => $val_model['car_model_data'],
                            'price' => $price[$val_model['car_model_data']->id_car_model]
                        );
                    }
                }
            }
        }

        if(isset($car_model)&&$car_model)
        {
            foreach($car_model as $id_brand => $item_car_model)
            {
                foreach($item_car_model as $id_car_model => $item)
                {
                    if(isset($item['price'])&&$item['price'])
                    {
                        if(isset($item['price']['holiday'])&&($item['price']['holiday']))
                        {
                            if((strtotime($request['pickup_date'])>=strtotime($item_price->period_start_date))&&(strtotime($item_price->period_end_date)>=strtotime($request['return_date'])))
                            {
                                unset($car_model[$id_brand][$id_car_model]['price']['normal']);
                                $car_model[$id_brand][$id_car_model]['price'] = $car_model[$id_brand][$id_car_model]['price']['holiday'];
                            }
                            else
                            {
                                unset($car_model[$id_brand][$id_car_model]['price']['holiday']);
                                $car_model[$id_brand][$id_car_model]['price'] = $car_model[$id_brand][$id_car_model]['price']['normal'];
                            }
                        }
                    }
                }
            }

            $group_daily_price = array();
            $group_weekly_price = array();
            $group_monthly_price = array();
            foreach($car_model as $id_brand => $item_car_model)
            {
                foreach($item_car_model as $id_car_model => $item_price)
                {
                    if(isset($item_price['price']['daily_price'])&&($item_price['price']['daily_price']))
                    {
                        foreach($item_price['price']['daily_price']['all_price'] as $daily_price => $val)
                        {
                            $group_daily_price[$daily_price][$id_brand][$id_car_model]['car_model_info'] = $item_price['car_model_info'];
                            $group_daily_price[$daily_price][$id_brand][$id_car_model]['car_model_year'] = $val;
                            $group_daily_price[$daily_price][$id_brand][$id_car_model]['daily_price'] = $item_price['price'];

                        }
                    }

                    if(isset($item_price['price']['weekly_price'])&&($item_price['price']['weekly_price']))
                    {
                        foreach($item_price['price']['weekly_price']['all_price'] as $weekly_price => $val)
                        {
                            $group_weekly_price[$weekly_price][$id_brand][$id_car_model]['car_model_info'] = $item_price['car_model_info'];
                            $group_weekly_price[$weekly_price][$id_brand][$id_car_model]['car_model_year'] = $val;
                            $group_weekly_price[$weekly_price][$id_brand][$id_car_model]['weekly_price'] = $item_price['price']['weekly_price'];

                        }
                    }

                    if(isset($item_price['price']['monthly_price'])&&($item_price['price']['monthly_price']))
                    {
                        foreach($item_price['price']['monthly_price']['all_price'] as $monthly_price => $val)
                        {
                            $group_monthly_price[$monthly_price][$id_brand][$id_car_model]['car_model_info'] = $item_price['car_model_info'];
                            $group_monthly_price[$monthly_price][$id_brand][$id_car_model]['car_model_year'] = $val;
                            $group_monthly_price[$monthly_price][$id_brand][$id_car_model]['monthly_price'] = $item_price['price']['monthly_price'];

                        }
                    }
                }
            }
        }

        echo'<pre>';
        print_r($group_monthly_price);
        exit;*/

        /*if(isset($arrCarModel)&&$arrCarModel)
        {
            foreach($arrCarModel as $item)
            {
                $booking_request = array(
                    'id_branch' => $id_branch,
                    'id_brand' =>  $item['info']['id_brand'],
                    'id_car_model' => $item['info']['id_car_model'],
                    //'id_car_model_year' =>  $item->id_car_model_year,
                    //'id_model_type' =>  $item->id_model_type,
                    'pickup_date' => $request['pickup_date'],
                    'return_date' => $request['return_date'],
                    'pickup_time' => $request['pickup_time'],
                    'return_time' => $request['return_time'],
                    'pickup_location' => $request['pickup_location'],
                    'return_location' => $request['return_location'],
                    'car_generation' => $item['car_model_year'],
                    'test' => 1,
                    'pages' => $pages,
                    'car_with_driver' => $car_with_driver,
                    'car_model_info' => $item['info']
                );
                
                $res_price_info[$item['info']['id_car_model']] = $this->price($booking_request);

                //$res_price_info = $this->api_price->prices($booking_request);
                $price_info[$item['info']['id_car_model']] = response()->json($res_price_info[$item['info']['id_car_model']]);
                $arr_price_info[$item['info']['id_car_model']] = json_decode($price_info[$item['info']['id_car_model']]->getContent());
                $car_price[$item['info']['id_car_model']] =  $arr_price_info[$item['info']['id_car_model']]->original;
            }
        }
        echo'<pre>';
        print_r($car_price);
        exit;*/

        /*$get_car_model = GlobalModel::get_car_model($id_branch);
        foreach ($get_car_model as $item)
        {
            $booking_request = array(
                'id_branch' => $id_branch,
                'id_brand' =>  $item->id_brand,
                'id_car_model' => $item->id_car_model,
                'id_car_model_year' =>  $item->id_car_model_year,
                'id_model_type' =>  $item->id_model_type,
                'pickup_date' => $request['pickup_date'],
                'return_date' => $request['return_date'],
                'pickup_time' => $request['pickup_time'],
                'return_time' => $request['return_time'],
                'pickup_location' => $request['pickup_location'],
                'return_location' => $request['return_location'],
                'car_generation' => $item->car_model_year,
                'test' => 1,
                'pages' => '',
                'car_with_driver' => $car_with_driver
            );
            $res_price_info = $this->price($booking_request);
            /*$price_info = response()->json($res_price_info);
            $arr_price_info = json_decode($price_info->getContent());
            $car_price[$item->id_car_model] =  $arr_price_info->original;
        }

        echo '<pre>';
        print_r($car_price);
        exit;
        
        
        
        /*$arr_request = array(
            'id_branch' => $id_branch,
            'pickup_date' => $request['pickup_date'],
            'return_date' => $request['return_date'],
            'pickup_time' => $request['pickup_time'],
            'return_time' => $request['return_time'],
            'pickup_location' => $request['pickup_location'],
            'return_location' => $request['return_location'],
            'test' => 1,
            'pages' => 'home'
        );

        $res_car_info = $this->api_car->car_info($arr_request);
        $car_info = response()->json($res_car_info);
        $arr_car_info = json_decode($car_info->getContent());
        $car_info =  $arr_car_info->original;
    
        echo'<pre>';
        print_r($car_info);
        exit;*/
        
        /*$code_request = array(
            'id_reward' => 1,
            'point' => 1000,
            'id_customer' => '4541',
            'items' => 1,
        );
        
        $res_reward = $this->api_reward->exchange_reward($code_request);
        $reward_info = response()->json($res_reward);
        $arr_reward = json_decode($reward_info->getContent());
        $reward =  $arr_reward->original; 

        $arr_request = array(
            'id_customer' => 4541,
            'point_status' => 1
        );

        $res_point = $this->api_point->point_data($arr_request);
        $point_info = response()->json($res_point);
        $arr_point = json_decode($point_info->getContent());
        $point =  $arr_point->original;
    
        $id_booking = '';
        $id_customer = 4541;
        $total_point = 0;
        $total_expired_point = 0;
    
        $get_booking_point = AdminModel::get_booking_point($id_booking, $id_customer);
        if(isset($get_booking_point)&&$get_booking_point)
        {
            foreach ($get_booking_point as $item)
            {
                if($item->point_status==1)
                    $total_point = ($item->point_balance>0)?$total_point+$item->point_balance:$total_point+$item->point;
                
                if($item->point_status==3)
                    $total_expired_point = ($item->point_balance>0)?$total_expired_point+$item->point_balance:$total_expired_point+$item->point;
            }
        }        
        
        $is_holiday = 0;
        if(isset($car_price)&&$car_price)
        {
            $json_daily_price_date = json_decode($car_price->$id_car_model->booking_info->daily_price_date);
            foreach ($json_daily_price_date as $date => $item) 
            {
                if($item->is_use_promotion==0)
                {
                    if($item->holiday==1)
                    {
                        $is_holiday = 1;
                        break;
                    }
                }
            }
        }
    
        $code_request = array(
            'id_branch' => $id_branch,
            'id_car_model' => $id_car_model,
            'pickup_location' => $request['pickup_location'],
            'return_location' => $request['return_location'],
            'pickup_location_carfee' => $car_price->$id_car_model->booking_info->pickup_location_carfee,
            'return_location_carfee' => $car_price->$id_car_model->booking_info->return_location_carfee,
            'total_day' => $car_price->$id_car_model->booking_info->total_day,
            'is_holiday' => $is_holiday,
            'promotion_code' => 'N7dLFG4M',
            'promotion_type' => 'reward_code',
            'id_customer' => '4541',
            'test' => 1
        );
        
        $res_reward = $this->api_reward->promotion_code($code_request);
        $reward_info = response()->json($res_reward);
        $arr_reward = json_decode($reward_info->getContent());
        $reward =  $arr_reward->original; 
        
        echo '<pre>';
        print_r($reward);
        /*
        $get_pickup_location = GlobalHelper::locationHelper($request['pickup_location']);
        $id_branch = (isset($get_pickup_location->id_branch))?$get_pickup_location->id_branch:1;
        */
        /*
        $arr_request = array(
            'id_branch' => $id_branch,
            'pickup_date' => $request['pickup_date'],
            'return_date' => $request['return_date'],
            'pickup_time' => $request['pickup_time'],
            'return_time' => $request['return_time'],
            'pickup_location' => $request['pickup_location'],
            'return_location' => $request['return_location'],
            'test' => 1
        );

        $res_price_info = $this->api_car->car_info($arr_request);
        $price_info = response()->json($res_price_info);
        $arr_price_info = json_decode($price_info->getContent());
        $car_price =  $arr_price_info->original;
        echo'<pre>';
        print_r($car_price);
        exit;
        
        
        /*
        $pickup_time = $request['pickup_time'];
        $return_time = $request['return_time'];
        $select_car_generation = explode('-',$request['car_generation']);
        $data_booking = AdminModel::get_booking_data_timeline($id_branch, $request['pickup_date'], $request['return_date']);

        $request_pickup_datetime = date('Y-m-d H:i', strtotime($request['pickup_date'].' '.$request['pickup_time']));
        $request_return_datetime = date('Y-m-d H:i', strtotime($request['return_date'].' '.$request['return_time']));
        $start_date = Carbon::parse(date('Y-m-d H:i', strtotime($request_pickup_datetime)));
        $end_date = Carbon::parse(date('Y-m-d H:i', strtotime($request_return_datetime)));
        $period_date = $start_date->range($end_date, 1, 'day');
        foreach ($period_date as $dt)
            $arr_date[] = $dt->format("Y-m-d");

        $arr_booking[$id_car_model] = array();
        $arr_has_booking[$id_car_model] = array();
        $arr_available_car[$id_car_model] = array();
        $arr_not_available_car[$id_car_model] = array();      
        */
        /*
        $pickup_datetime = '2023-04-13 08:00';
        $return_datetime = '2023-04-31 08:00';
        $request_pickup_datetime = date('Y-m-d H:i',strtotime('-2 hours',strtotime($request_pickup_datetime)));
        $request_return_datetime = date('Y-m-d H:i',strtotime('+2 hours',strtotime($request_return_datetime)));

        echo $request_pickup_datetime.' '.$request_return_datetime.'<br>';
        echo $pickup_datetime.' '.$return_datetime.'<br>';

        if( (strtotime($request_pickup_datetime)>strtotime($return_datetime)) || (strtotime($request_return_datetime)<strtotime($pickup_datetime)) )
        {
            echo 'Yes<br>';
        }
        else
        {
            echo 'No<br>';
        }
        exit;
        */
        
        /*
        $request_pickup_datetime = date('Y-m-d H:i',strtotime('-2 hours',strtotime($request_pickup_datetime)));
        $request_return_datetime = date('Y-m-d H:i',strtotime('+2 hours',strtotime($request_return_datetime)));

        if(count($select_car_generation)>1)
        {
            $first_car_generation = $select_car_generation[0];
            $last_car_generation = $select_car_generation[1];
        }
        else
        {
            $first_car_generation = $select_car_generation[0];
            $last_car_generation = $select_car_generation[0];
        }

        if(isset($data_booking)&&$data_booking)
        {
            foreach($data_booking as $key => $item)
            {
                foreach($arr_date as $val_date)
                {
                    $val_datetime = date('Y-m-d H:i', strtotime($val_date.' '.$pickup_time));
                    if($item->id_car_model==$id_car_model)
                    {
                        $pickup_datetime = date('Y-m-d H:i', strtotime($item->pickup_date.' '.$item->pickup_time));
                        if(($item->return_early_date!='0000-00-00')&&$item->return_early_date)
                            $return_datetime = date('Y-m-d H:i', strtotime($item->return_early_date.' '.$item->return_early_time));
                        else
                        if($item->continue_car==1)
                            $return_datetime = date('Y-m-d H:i', strtotime($item->continue_car_date.' '.$item->continue_car_time));
                        else
                            $return_datetime = date('Y-m-d H:i', strtotime($item->return_date.' '.$item->return_time));

                        if( (date('m', strtotime($request_pickup_datetime))>=date('m', strtotime($pickup_datetime)))&&(date('m', strtotime($request_return_datetime))<=date('m', strtotime($return_datetime))) )
                        {
                            if(($item->sys_car_generation>=$last_car_generation)&&($item->sys_car_generation<=$first_car_generation))
                            {
                                //echo $item->id_car.' '.$request_pickup_datetime.' '.$pickup_datetime.'<br>';
                                //echo $item->id_car.' '.$request_return_datetime.' '.$return_datetime.'<br>';

                                if( (strtotime($request_pickup_datetime)>=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)>=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยคะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                if( (strtotime($request_pickup_datetime)<=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)>=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยคะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                if( (strtotime($request_pickup_datetime)>=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)<=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยคะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                if( (strtotime($request_pickup_datetime)<=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)<=strtotime($pickup_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยคะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                {
                                    $arr_available_car[$id_car_model][$item->id_car] = array(
                                        'id_car' => $item->id_car,
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 1,
                                        'message_th' => '',
                                        'message_en' => '',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                            }  
                        }                                     
                    }
                }
            }
        }  
        //echo'<pre>';print_r($arr_available_car);print_r($arr_not_available_car);
        $full_car = array();
        $get_car_data = AdminModel::get_car_data($id_branch);
        if(isset($get_car_data)&&$get_car_data)
        {
            foreach($get_car_data as $item)
            {
                if(($id_car_model==$item->id_car_model)&&$item->car_published&&($item->car_swap==0))
                {
                    if(($item->car_generation>=$last_car_generation)&&($item->car_generation<=$first_car_generation))
                    {  
                        if(isset($arr_not_available_car[$id_car_model][$item->id_car]))
                        {
                            if(isset($arr_available_car[$id_car_model][$item->id_car]))
                            {
                                $full_car[$item->id_car] = $item->id_car;
                                unset($arr_available_car[$id_car_model][$item->id_car]);
                            }
                        }
                        else
                        if(!isset($full_car[$item->id_car]))
                        {
                            $arr_available_car[$id_car_model] = array(
                                'id_car' => $item->id_car,
                                'car_generation' => $item->car_generation,
                                'is_booking' => 1,
                                'message_th' => '',
                                'message_en' => ''
                            );
                        }    
                    }                
                }
            }
        } 

        
        $data_available_car[$id_car_model] = (isset($arr_available_car[$id_car_model])&&$arr_available_car[$id_car_model])?$arr_available_car[$id_car_model]:reset($arr_not_available_car[$id_car_model]);  

        echo'<pre>';
        print_r($data_available_car[$id_car_model]);
        exit;
        */
        /*
        $available_car = \App\Helpers\GlobalHelper::checkAvailableCar($item->booking_info->id_branch, $item->booking_info->id_car_model, $item->booking_info->pickup_date, $item->booking_info->pickup_time, $item->booking_info->return_date, $item->booking_info->return_time);
        */
    }    

    private function sort_price_by_year($arr_price, $id_car_model, $price_type)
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
                foreach($arr_price[$id_car_model]+x*['grace_period_price'] as $deposit_val_price => $deposit_val_year)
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

    public function price($request)
    {
        $code = 200;
        $message_en = array();
        $message_th = array();
        $message = array();
        $is_booking = array();
        $is_block = array();
        $is_holiday = array();
        $grace_period_all_price = 0;
        $grace_period_member_price = 0;
        $insurance_price = 0;
        $promotion_amount = 0;
        $one_days = 0;
        $test = (isset($request['test'])&&($request['test']==1))?1:0;
        $car_with_driver = (isset($request['car_with_driver'])&&($request['car_with_driver']==1))?1:0;
        $car_generation = (isset($request['car_generation'])&&$request['car_generation'])?$request['car_generation']:'';
        $data_price = array();
        $check_day_booking = '';
        $arr_date_rental = array();
        $id_car = (isset($request['id_car'])&&$request['id_car'])?$request['id_car']:'';
        $pages = (isset($request['pages'])&&$request['pages'])?$request['pages']:'';
        $id_car_model = (isset($request['id_car_model'])&&$request['id_car_model'])?$request['id_car_model']:'';
        $id_brand = (isset($request['id_brand'])&&$request['id_brand'])?$request['id_brand']:'';
        $id_car_price = '';
        $id_car_model_type = (isset($request['id_model_type'])&&$request['id_model_type'])?$request['id_model_type']:'';
        $pickup_location = (isset($request['pickup_location'])&&$request['pickup_location'])?$request['pickup_location']:1;
        $return_location = (isset($request['return_location'])&&$request['return_location'])?$request['return_location']:1;
        $pickup_date = (isset($request['pickup_date'])&&$request['pickup_date'])?$request['pickup_date']:date('Y-m-d');
        $return_date = (isset($request['return_date'])&&$request['return_date'])?$request['return_date']:date('Y-m-d',strtotime('+30 days'));
        $pickup_time = (isset($request['pickup_time'])&&$request['pickup_time'])?$request['pickup_time']:'08:00';
        $return_time = (isset($request['return_time'])&&$request['return_time'])?$request['return_time']:'08:00';
        $id_branch = (isset($request['id_branch'])&&$request['id_branch'])?$request['id_branch']:1;
        $begin_time = strtotime("today 06:00");
        $end_time = (isset($request['id_branch'])&&($request['id_branch']==2))?strtotime("today 22:30"):strtotime("today 24:00");
        $timestamp = time() + (60*60*2);
        
        if( ($timestamp>=$begin_time)&&($timestamp<=$end_time) )
            $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
        else
            $time_twohours = date('H:00',strtotime('08:00'));

        $get_pickup_location = GlobalHelper::locationHelper($pickup_location);
        $get_return_location = GlobalHelper::locationHelper($return_location); 

        if(isset($request['page_admin'])&&($request['page_admin']=='admin'))
            $carModelYear = collect(CarModel::carModelYear(1, $car_model_year_published=1, $id_car_model_year='', $id_car_model))->all(); 
        else 
            $carModelYear = collect(CarModel::carModelYear('', $car_model_year_published=1, $id_car_model_year='', $id_car_model))->all(); 
        
        if( ($timestamp>=$begin_time)&&($timestamp<=$end_time) )
            $time_twohours = (date('i')>='30')?date('H:30',$timestamp):date('H:00',$timestamp);
        else
            $time_twohours = date('H:00',strtotime('08:00'));

        if(strtotime($return_date)>=strtotime($pickup_date))
        {     
            $pickup_datetime = date('Y-m-d H:i', strtotime($pickup_date.' '.$pickup_time));
            $return_datetime = date('Y-m-d H:i', strtotime($return_date.' '.$return_time));

            if(strtotime($return_time)<strtotime($pickup_time))
            {
                $pickup_datetime = date('Y-m-d H:i', strtotime($pickup_date.' '.$pickup_time));
                $return_datetime = date('Y-m-d H:i', strtotime($return_date.' '.$pickup_time));
            }

            $diff_pickup_date = Carbon::parse($pickup_datetime);
            $diff_return_date = Carbon::parse($return_datetime);
            $months = ($pages=='home')?1:(int)$diff_pickup_date->diff($diff_return_date)->format('%M');
            $weeks = ($pages=='home')?1:$diff_pickup_date->diffInWeeks($diff_return_date);

            $days = (int)$diff_pickup_date->diff($diff_return_date)->format('%D');
            $hours = (int)$diff_pickup_date->diff($diff_return_date)->format('%H');
            $minutes = (int)$diff_pickup_date->diff($diff_return_date)->format('%I');
            $total_all_day = $diff_pickup_date->diffInDays($diff_return_date);

            if(!$pages)
                $months = (($total_all_day/30)==$months)?$months:floor($total_all_day/30);


            if(strtotime($pickup_date)==strtotime($return_date))
            {                
                if(strtotime($return_datetime)>strtotime($pickup_datetime))
                {
                    if(strtotime($pickup_datetime)>strtotime(date('Y-m-d H:i:s')))
                    {
                        $one_days = 1;
                        $days = 1;
                        $arr_date_rental = array($pickup_date);
                        $check_day_booking = $this->check_day_booking($arr_date_rental);
                    }
                    else
                    {
                        $pickup_date = date('Y-m-d', strtotime('+1 days'));
                        $code = 200;
                        $is_booking[$id_car_model] = 0;
                        $message_th[$id_car_model]  = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($pickup_date)).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ';
                        $message_en[$id_car_model]  = 'Please select drop-off time more than pick-up time.';
                    }
                }
                else
                {
                    $code = 200;
                    $is_booking[$id_car_model] = 0;
                    $message_th[$id_car_model]  = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($pickup_date)).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ';
                    $message_en[$id_car_model]  = 'Please select drop-off time more than pick-up time.';
                }
            }
            else
            {
                if((strtotime($pickup_datetime)>strtotime(date('Y-m-d H:i')))||(strtotime($return_datetime)>strtotime(date('Y-m-d H:i'))))
                {   
                    $no_price = 0;                    
                    $get_price = AdminModel::get_price($id_branch, $id_car_model_type, $id_car_model, $id_car_price, $car_with_driver);
                    
                    if(isset($get_price)&&$get_price)
                    {
                        foreach($get_price as $item)
                        {
                            $daily_price = (isset($item->daily_price)&&$item->daily_price)?json_decode($item->daily_price):'';
                            $weekly_price = (isset($item->weekly_price)&&$item->weekly_price)?json_decode($item->weekly_price):'';
                            $monthly_price = (isset($item->monthly_price)&&$item->monthly_price)?json_decode($item->monthly_price):'';

                            foreach($weekly_price as $val)
                            {
                                $weeks = ($val->all_price==0)?0:$weeks;
                                $no_price = 1;
                                break;
                            }
                        }
                    }

                    $is_booking[$id_car_model] = 1;
                    $weeks = ($weeks%4==0)?0:$weeks;
                    
                    if(($total_all_day>=7)||($weeks>=1))
                    {

                        $close_weekly_sale = 0; //sale
                        //check close booking for sale
                        $get_close_price = GlobalModel::get_close_price($id_branch, $id_car_model);
                        if(isset($get_close_price)&&$get_close_price)
                        {
                            $pickup_month = date('n', strtotime($pickup_date));
                            $return_month = date('n', strtotime($return_date));
                            if($get_close_price->close_type==1)
                            {
                                $arr_close_month = explode(',' , $get_close_price->close_month);
                                if( (in_array($pickup_month, $arr_close_month))||(in_array($return_month, $arr_close_month)) )
                                    $weeks = 0;
                                else
                                    $weeks = ($pages=='home')?1:$diff_pickup_date->diffInWeeks($diff_return_date);
                            }
                        }
                    }

                    if(!$pages)
                    {
                        if(($weeks/4==1)&&($total_all_day!=31))
                        {
                            if($weeks/4==1)
                            {
                                if($total_all_day/30<7)
                                {
                                    $weeks = 0;
                                    $months = ($total_all_day<30)?1:$months;
                                }
                            }

                            /*if(($total_all_day/30==1)&&($total_all_day==30))
                                $weeks = 0;*/
                        }
                        else
                        if((floor($weeks / 4.34812141)==$months)&&($total_all_day>=29))
                        {
                            $weeks = 0;
                        }
                        else
                        if( ($total_all_day==29) || ($total_all_day==31) ||  (($total_all_day/30==1)&&($total_all_day==30)) )
                        {
                            $weeks = 0;
                            $months = 1;
                        }
                        else
                        if($days/7==4)
                        {
                            $weeks = 0;
                            $months = 1;
                        }
                    }
                    else
                    {
                        $weeks = 1;
                        $months = 1;
                    }

                    
                    /*if($test==1)
                    {
                        echo $pages.' '.$total_all_day.' '.$months.' '.$weeks;
                        //exit;
                    }*/

                    $start_date = 1;
                    $period = $diff_pickup_date->range($diff_return_date, 1, 'day');
                    foreach ($period as $dt)
                        $arr_date_rental[] = $dt->format("Y-m-d");

                    $check_day_booking = $this->check_day_booking($arr_date_rental);    

                    if($months)
                    {
                        $total_day_of_month = date('t', strtotime($pickup_date));
                        $days = ($days>0)?$total_all_day%$total_day_of_month:$days;                     

                        if($days>=7)
                        {
                            $weeks = floor($days/7);
                            $days = $days%7;

                            if($weeks/4==1)
                            {
                                $days = 0;
                                $weeks = 0;
                                $months = ($months>1)?$months:1;
                            }

                            if(($hours<=4)&&($minutes==0)||($hours<4))
                            {
                                if($days==0)
                                    $arr_date_rental = array();
                                else
                                    array_pop($arr_date_rental);
                            }
                            else
                            if($hours>4)
                                $days += 1;

                            if($days>0)
                                $arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);
                        }
                        else
                        {
                            if(($hours<=4)&&($minutes==0)||($hours<4))
                            {
                                if($days==0)
                                    $arr_date_rental = array();
                                else
                                    array_pop($arr_date_rental);
                            }
                            else
                                $days += 1;

                            $arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);
                        }                                        
                    } 
                    else
                    if($weeks)
                    {
                        $weeks = floor($days/7);
                        $days = $days%7;

                        if($days>=1)
                        {
                            if(($hours<=4)&&($minutes==0)||($hours<4))
                                array_pop($arr_date_rental);
                            else
                               $days += 1;

                            $arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);
                        }
                        else
                        {
                            if(($hours<=4)&&($minutes==0)||($hours<4))
                            {
                                if($days==0)
                                    $arr_date_rental = array();
                                else
                                    array_pop($arr_date_rental);
                            }
                            else
                            {
                                $days += 1;
                                $arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);
                            }
                        }                           
                    } 
                    else
                    if($days>0)
                    {
                        if(($hours<=4)&&($minutes==0)||($hours<4))
                            array_pop($arr_date_rental);
                    }
                }
                else
                {
                    $pickup_date = date('Y-m-d', strtotime('+1 days'));
                    $code = 200;
                    $is_booking[$id_car_model] = 0;
                    $message_th[$id_car_model]  = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($pickup_date)).' เวลารับรถต้องเริ่มที่  '.date('H:i', strtotime($time_twohours)).' น. ค่ะ';
                    $message_en[$id_car_model]  = 'Please select drop-off time more than pick-up time.';
                }
            }
            
            $old_hours = $hours;
            $cal_price[$id_car_model] = $this->cal_price($id_branch, $id_car_model, $check_day_booking, $days, $weeks, $months, $arr_date_rental, $pickup_date, $pickup_time, $return_date, $return_datetime, $car_generation, $hours, $test, $car_with_driver);

            echo'<pre>';
            print_r($cal_price);
            if($one_days)
            {
                $hours = 0;
                $minutes = 0;
                $last_price = array();
                $grace_period_all_price = 0;
                $grace_period_member_price = 0;
            }
            else
            {
                if(($hours<=4)&&($minutes==0)||($hours<4))
                {
                    if(isset($cal_price[$id_car_model]['data_price']['daily'])&&$cal_price[$id_car_model]['data_price']['daily'])
                    {
                        ksort($cal_price[$id_car_model]['data_price']['daily']);
                        
                        if($minutes==30)
                            $hours += 1;

                        $last_price = end($cal_price[$id_car_model]['data_price']['daily']);
                        $grace_period_all_price = $last_price['grace_period_price']*$hours;
                        $grace_period_member_price = $last_price['grace_period_price']*$hours;
                    }
                    else
                    if(isset($cal_price[$id_car_model]['data_price']['weekly'])&&$cal_price[$id_car_model]['data_price']['weekly'])
                    {
                        if($minutes==30)
                            $hours += 1;

                        $last_price = end($cal_price[$id_car_model]['data_price']['weekly']);
                        $grace_period_all_price = $last_price['grace_period_price']*$hours;
                        $grace_period_member_price = $last_price['grace_period_price']*$hours;
                    }
                    else
                    {
                        $grace_period_all_price = 100*$hours;
                        $grace_period_member_price = 100*$hours;
                    }
                }
                else
                {
                    if(isset($cal_price[$id_car_model]['data_price']['daily'])&&$cal_price[$id_car_model]['data_price']['daily'])
                    {
                        ksort($cal_price[$id_car_model]['data_price']['daily']);
                        $last_price = end($cal_price[$id_car_model]['data_price']['daily']);
                        $grace_period_all_price = $last_price['price'];
                        $grace_period_member_price = $last_price['member_price'];

                        array_pop($cal_price[$id_car_model]['data_price']['daily']); 
                    }
                }
            }

            /*if($test==1)
            {
                echo '<pre>';
                print_r($cal_price);
                exit;
            }*/

            $pickup_ot_price = 0;
            $pickup_ot_text = '';
            $pickup_ot_text_en = '';
            $pickup_ot_text_cn = '';
            $return_ot_price = 0;
            $return_ot_text = '';
            $return_ot_text_en = '';
            $return_ot_text_cn = '';
            
            if($id_branch==1)
            {
                if(($pickup_location==1)||($pickup_location==2))    
                {
                    $pickup_ot_price = 0;
                    $pickup_ot_text = '';
                    $pickup_ot_text_en = '';
                    $pickup_ot_text_cn = '';
                }
                else
                {    
                    $pickup_ot_price = ((strtotime($pickup_time)<=strtotime('7:30'))||(strtotime($pickup_time)>=strtotime('20:30')))?300:0;
                    
                    if($pickup_ot_price>0)
                    {
                        $pickup_ot_text = (strtotime($pickup_time)<=strtotime('7:30'))?'รับรถ : ค่าล่วงเวลาก่อน 8:00 น.':'รับรถ : ค่าล่วงเวลาหลัง 20:00 น.';
                        $pickup_ot_text_en = (strtotime($pickup_time)<=strtotime('7:30'))?'Pick-up : Out of business hours Rate Before 8:00 AM':'Pick-up : Out of business hours Rate After 8:00 PM';
                        $pickup_ot_text_cn = (strtotime($pickup_time)<=strtotime('7:30'))?'接车：8.00点之前的服务费用':'接车：20.00点以后的服务费用';
                    }
                }

                if(($return_location==1)||($return_location==2))    
                {
                    $return_ot_price = 0;
                    $return_ot_text = '';
                    $return_ot_text_en = '';
                    $return_ot_text_cn = '';
                }
                else
                {    
                    $return_ot_price = ((strtotime($return_time)<=strtotime('7:30'))||(strtotime($return_time)>=strtotime('20:30')))?300:0;

                    if ($return_ot_price>0)
                    {
                        $return_ot_text = (strtotime($return_time)<=strtotime('7:30'))?'คืนรถ : ค่าล่วงเวลาก่อน 8:00 น.':'คืนรถ : ค่าล่วงเวลาหลัง 20:00 น.';
                        $return_ot_text_en = (strtotime($pickup_time)<=strtotime('7:30'))?'Drop-off : Out of business hours Rate Before 8:00 AM':'Drop-off : Out of business hours Rate After 8:00 PM';
                        $return_ot_text_cn = (strtotime($pickup_time)<=strtotime('7:30'))?'还车：8.00点之前的服务费用':'还车：20.00点以后的服务费用'; 
                    }
                }
            }
            else
            {
                $pickup_ot_text = '';
                $pickup_ot_text_en = '';
                $pickup_ot_text_cn = '';
                $return_ot_text = '';
                $return_ot_text_en = '';
                $return_ot_text_cn = '';

                $pickup_ot_price = ((strtotime($pickup_time)<=strtotime('6:30'))||(strtotime($pickup_time)>=strtotime('22:30')))?300:0;
                if($pickup_ot_price>0)
                {
                    $pickup_ot_text = (strtotime($pickup_time)<=strtotime('6:30'))?'รับรถ : ค่าล่วงเวลาก่อน 8:00 น.':'รับรถ : ค่าล่วงเวลาหลัง 22:00 น.';
                    $pickup_ot_text_en = (strtotime($pickup_time)<=strtotime('7:30'))?'Pick-up : Out of business hours Rate Before 8:00 AM':'Pick-up : Out of business hours Rate After 8:00 PM';
                    $pickup_ot_text_cn = (strtotime($pickup_time)<=strtotime('7:30'))?'接车：8.00点之前的服务费用':'接车：20.00点以后的服务费用';
                }

                $return_ot_price = ((strtotime($return_time)<=strtotime('6:30'))||(strtotime($return_time)>=strtotime('22:30')))?300:0;
                if ($return_ot_price>0)
                {
                    $return_ot_text = (strtotime($return_time)<=strtotime('6:30'))?'คืนรถ : ค่าล่วงเวลาก่อน 7:00 น.':'คืนรถ : ค่าล่วงเวลาหลัง 22:00 น.';
                    $return_ot_text_en = (strtotime($pickup_time)<=strtotime('7:30'))?'Drop-off : Out of business hours Rate Before 8:00 AM':'Drop-off : Out of business hours Rate After 8:00 PM';
                    $return_ot_text_cn = (strtotime($pickup_time)<=strtotime('7:30'))?'还车：8.00点之前的服务费用':'还车：20.00点以后的服务费用'; 
                }
            }

            $daily_all_price = 0;
            $daily_member_price = 0;
            if(isset($cal_price[$id_car_model]['data_price']['daily']))
            {
                ksort($cal_price[$id_car_model]['data_price']['daily']);
                foreach($cal_price[$id_car_model]['data_price']['daily'] as $item)
                {
                    $daily_all_price += ((($hours>4)&&($days>1))||(($hours>4)&&($days==1)))?(int)$item['member_price']:(int)$item['price'];
                    $daily_member_price += (int)$item['member_price'];
                }
            }

            $weekly_all_price = 0;
            $weekly_member_price =0;
            if(isset($cal_price[$id_car_model]['data_price']['weekly']))
            {
                foreach($cal_price[$id_car_model]['data_price']['weekly'] as $item)
                {
                    $weekly_all_price += (int)$item['price'];
                    $weekly_member_price += (int)$item['member_price'];
                }

                $weekly_member_price = ($weekly_member_price==0)?$weekly_all_price:$weekly_member_price;
            }
            
            $monthly_all_price = 0;
            $monthly_member_price = 0;
            if(isset($cal_price[$id_car_model]['data_price']['monthly']))
            {
                foreach($cal_price[$id_car_model]['data_price']['monthly'] as $item)
                {
                    $monthly_all_price += (int)$item['price'];
                    $monthly_member_price += (int)$item['member_price'];
                }

                $monthly_member_price = ($monthly_member_price==0)?$monthly_all_price:$monthly_member_price;
            }

            $car_model_year_deposit_price = (isset($carModelYear[0]->car_model_year_deposit_price)&&$carModelYear[0]->car_model_year_deposit_price)?$carModelYear[0]->car_model_year_deposit_price:0;

            $grace_period_all_price = ($hours>0)?(int)$grace_period_all_price:0;
            $grace_period_member_price = ($hours>0)?(int)$grace_period_member_price:0;

            $total_all_price = ($daily_all_price + $weekly_all_price + $monthly_all_price + $get_pickup_location->car_fee + $get_return_location->car_fee + $pickup_ot_price + $return_ot_price + $insurance_price + $grace_period_all_price) - $promotion_amount;
            $vat_all_price = ($total_all_price*7)/100;
            $total_all_price = $total_all_price + $car_model_year_deposit_price + $vat_all_price;

            $total_member_price = ($daily_member_price + $weekly_member_price + $monthly_member_price + $get_pickup_location->car_fee + $get_return_location->car_fee + $pickup_ot_price + $return_ot_price + $insurance_price + $grace_period_member_price) - $promotion_amount;
            $vat_member_price = ($total_member_price*7)/100;
            $total_member_price = $total_member_price + $car_model_year_deposit_price+ $vat_member_price;
            
            /*if($test==1)
            {
                echo'<pre>';
                print_r($cal_price);
                //exit;
                //$arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);

                //echo $message_th[$id_car_model];
                //exit;
            }*/
            $new_car_generation = reset($car_generation).'-'.end($car_generation);
            $available_car[$id_car_model] = \App\Helpers\GlobalHelper::checkAvailableCar($id_branch, $id_car_model, $pickup_date, $pickup_time, $return_date, $return_time, $new_car_generation, $test, $pages, $id_car, $car_with_driver);

            $json_available_car[$id_car_model] = (isset($available_car[$id_car_model])&&$available_car[$id_car_model])?json_decode($available_car[$id_car_model]):'';
        
            /*if($test==1)
            {
                echo'<pre>';
                //echo $id_car_model.' '.$car_generation.' ';
                //print_r($json_available_cars);
                print_r($cal_price);
            }*/
            
            if(!isset($json_available_car[$id_car_model]->id_car))
            {
                $is_booking[$id_car_model] = 0;
                $is_block[$id_car_model] = 0;
                $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                $message_en[$id_car_model] = 'The car is not available yet.';
            }
            else
            if(($cal_price[$id_car_model]['is_holiday']==1)&&($cal_price[$id_car_model]['is_block']==1))
            {
                /*if( (($days==1)||(($hours>4)&&($days>1))||(($hours>4)&&($days==1)))&&((isset($json_available_car[$id_car_model]->is_booking))&&($json_available_car[$id_car_model]->is_booking==1))||(($cal_price[$id_car_model]['is_holiday']==0)) ) 
                {
                    $is_booking[$id_car_model] = 1;
                    $is_block[$id_car_model] = 1;
                    $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                    $message_th[$id_car_model] = '';
                    $message_en[$id_car_model] = '';
                }
                else
                {
                    $is_booking[$id_car_model] = 0;
                    $is_block[$id_car_model] = 1;
                    $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                    $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                    $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                }*/
                if( (($days==1)&&($hours>4))&&((isset($json_available_car[$id_car_model]->is_booking))&&($json_available_car[$id_car_model]->is_booking==1))&&(($cal_price[$id_car_model]['is_holiday']==0)) ) 
                    {
                        $is_booking[$id_car_model] = 1;
                        $is_block[$id_car_model] = 1;
                        $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                        $message_th[$id_car_model] = '';
                        $message_en[$id_car_model] = '';
                    }
                    else
                    {
                        $is_booking[$id_car_model] = 0;
                        $is_block[$id_car_model] = 1;
                        $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                        $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                        $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                    }

                /*if($test==1)
                {

                    echo'<pre>';
                    //echo $id_car_model.' '.$car_generation.' ';
                    //print_r($json_available_cars);
                    print_r($cal_price);
                }*/
            }
            else
            {
                if(isset($json_available_car[$id_car_model]->is_booking)&&($json_available_car[$id_car_model]->is_booking==0))
                {
                    if($cal_price[$id_car_model]['is_block']==1)
                    {
                        if((($hours>4)&&($days>1))||(($hours>4)&&($days==1)))
                        {
                            $is_booking[$id_car_model] = $json_available_car[$id_car_model]->is_booking;
                            $is_block[$id_car_model] = 1;
                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                            $message_th[$id_car_model] = $json_available_car[$id_car_model]->message_th;
                            $message_en[$id_car_model] = $json_available_car[$id_car_model]->message_en;
                        }
                        else
                        {
                            $is_booking[$id_car_model] = 0;
                            $is_block[$id_car_model] = 1;
                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                            $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                            $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                        }
                    }
                    else
                    {
                        $is_booking[$id_car_model] = 0;
                        $is_block[$id_car_model] = 1;
                        $message_th[$id_car_model] = $json_available_car[$id_car_model]->message_th;
                        $message_en[$id_car_model] = $json_available_car[$id_car_model]->message_en;
                    }
                }
                else
                if($cal_price[$id_car_model]['is_block']==1)
                {
                    if((($hours>4)&&($days>1))||(($hours>4)&&($days==1)))
                    {
                        if(!isset($json_available_car[$id_car_model]->id_car))
                        {
                            $is_booking[$id_car_model] = 0;
                            $is_block[$id_car_model] = 1;
                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                            $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                            $message_en[$id_car_model] = 'The car is not available yet.';
                        }
                        else
                        {
                            $is_booking[$id_car_model] = 1;
                            $is_block[$id_car_model] = 1;
                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                            $message_th[$id_car_model] = '';
                            $message_en[$id_car_model] = '';
                        }
                    }
                    else
                    {
                        $is_booking[$id_car_model] = $cal_price[$id_car_model]['is_booking'];
                        $is_block[$id_car_model] = 1;
                        $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                        $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                        $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                    }
                }
                else
                {
                    if( (strtotime(date('Y-m-d')) == strtotime($pickup_date))&&($total_all_day==1) ) 
                    {
                        if(strtotime(date('H:i', strtotime($pickup_time))) < strtotime(date('H:i', strtotime($time_twohours))))
                        {
                            $is_booking[$id_car_model] = 0;
                            $is_block[$id_car_model] = 0;
                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                            $message_th[$id_car_model] = 'เช่ารถวันที่ '.(\App\Helpers\GlobalHelper::displayDateFormatTh($pickup_date)).' เวลารับรถต้องเริ่มที่ '.date('H:i', strtotime($time_twohours)).' น. ค่ะ';
                            $message_en[$id_car_model] = 'Please select drop-off time more than pick-up time.';
                        }
                        else
                        {   
                            if($hours>4)
                            {
                                if(!isset($json_available_car[$id_car_model]->id_car))
                                {
                                    $is_booking[$id_car_model] = 0;
                                    $is_block[$id_car_model] = 0;
                                    $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                    $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                                    $message_en[$id_car_model] = 'The car is not available yet.';
                                }
                                else
                                {
                                    $is_booking[$id_car_model] = 1;
                                    $is_block[$id_car_model] = 0;
                                    $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                    $message_th[$id_car_model] = '';
                                    $message_en[$id_car_model] = '';
                                }
                            }
                            else
                            {
                                $is_booking[$id_car_model] = $cal_price[$id_car_model]['is_booking'];
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                                $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                            }
                        } 
                    }
                    else
                    {
                        if((($hours>4)&&($days>1))||(($hours>4)&&($days==1)))
                        {
                            if(!isset($json_available_car[$id_car_model]->id_car))
                            {
                                $is_booking[$id_car_model] = 0;
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                                $message_en[$id_car_model] = 'The car is not available yet.';
                            }
                            else
                            {
                                $is_booking[$id_car_model] = 1;
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = '';
                                $message_en[$id_car_model] = '';
                            }
                        }
                        else
                        {
                            if(!isset($json_available_car[$id_car_model]->id_car))
                            {
                                $is_booking[$id_car_model] = 0;
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                                $message_en[$id_car_model] = 'The car is not available yet.';
                            }
                            else
                            {
                                $is_booking[$id_car_model] = $cal_price[$id_car_model]['is_booking'];
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];
                                $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];
                            }
                        }

                    }
                }
            }

            //dd($cal_price);
            if(isset($get_car_model->car_model_year_feature)&&$get_car_model->car_model_year_feature)
            {
                $arr_feature = explode(',', $get_car_model->car_model_year_feature);
                foreach ($arr_feature as $item_feature) 
                {
                    $get_feature = GlobalModel::get_feature($item_feature);
                    $arr_car_feature[] = $get_feature->car_feature_title;
                }
            }            

            if($get_pickup_location->id_branch != $get_return_location->id_branch)
            {  
                $is_booking[$id_car_model] = 0;
                $is_block[$id_car_model] = 0;
                $message_th[$id_car_model] = 'ขออภัยค่ะ สถานที่รับและคืนรถต้องเป็นจังหวัดเดียวกันค่ะ';
                $message_en[$id_car_model] = 'This location is not same branch';
            }            

            //check friday saturday sunday 
            if($months==0&&$weeks==0)
            {
                if(isset($cal_price[$id_car_model]['data_price']['daily'])&&$cal_price[$id_car_model]['data_price']['daily'])
                {
                    if((count($cal_price[$id_car_model]['data_price']['daily'])==1)&&($hours<=3))
                    {
                        foreach($cal_price[$id_car_model]['data_price']['daily'] as $i_date => $v_date)
                        {
                            if(!isset($json_available_car[$id_car_model]->id_car))
                            {
                                $is_booking[$id_car_model] = 0;
                                $is_block[$id_car_model] = 0;
                                $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                $message_th[$id_car_model] = 'ขออภัยค่ะ รถยังไม่พร้อมบริการ';
                                $message_en[$id_car_model] = 'The car is not available yet.';
                            } 
                            else
                            {
                               if((date('N', strtotime($i_date))==5)||(date('N', strtotime($i_date))==6)||(date('N', strtotime($i_date))==7))
                               {
                                    $is_booking[$id_car_model] = 0;
                                    $is_block[$id_car_model] = 0;
                                    $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                    $message_th[$id_car_model] = 'ขออภัยค่ะ ช่วงวันศุกร์ เสาร์ อาทิตย์ ต้องจอง 2 วันขึ้นไปค่ะ';
                                    $message_en[$id_car_model] = 'On Friday, Saturday and Sunday booking for 2 days.';
                               } 
                               else
                               {
                                    if( ((($hours>4)&&($days>1))||(($hours>4)&&($days==1)))&&((isset($json_available_car[$id_car_model]->is_booking))&&($json_available_car[$id_car_model]->is_booking==1))&&(($cal_price[$id_car_model]['is_holiday']==0)) ) 
                                    {
                                        $is_booking[$id_car_model] = 1;
                                        $is_block[$id_car_model] = 0;
                                        $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                        $message_th[$id_car_model] = '';
                                        $message_en[$id_car_model] = '';
                                    }
                                    else
                                    {
                                        if((isset($json_available_car[$id_car_model]->is_booking))&&($json_available_car[$id_car_model]->is_booking==1)&&($cal_price[$id_car_model]['is_holiday']==0))
                                        {
                                            $is_booking[$id_car_model] = 1;
                                            $is_block[$id_car_model] = 0;
                                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                            $message_th[$id_car_model] = '';
                                            $message_en[$id_car_model] = '';
                                        }
                                        else
                                        {
                                            if(isset($json_available_car[$id_car_model]->message_th)&&$json_available_car[$id_car_model]->message_th)
                                                $message_th[$id_car_model] = $json_available_car[$id_car_model]->message_th;
                                            else
                                                $message_th[$id_car_model] = $cal_price[$id_car_model]['message_th'];//(date('m', strtotime($pickup_date))==12)?'ขออภัยค่ะ เดือนธันวาคมรับจอง 2 วันขึ้นไปค่ะ':$cal_price[$id_car_model]['message_th'];

                                            if(isset($json_available_car[$id_car_model]->message_th)&&$json_available_car[$id_car_model]->message_th)
                                                $message_en[$id_car_model] = $json_available_car[$id_car_model]->message_en;
                                            else
                                                $message_en[$id_car_model] = $cal_price[$id_car_model]['message_en'];//(date('m', strtotime($pickup_date))==12)?'Sorry, we accept reservations for 2 days or more in December.':$cal_price[$id_car_model]['message_en'];

                                            $is_booking[$id_car_model] = 0;
                                            $is_block[$id_car_model] = 1;
                                            $is_holiday[$id_car_model] = $cal_price[$id_car_model]['is_holiday'];
                                            //$message_th[$id_car_model] = $json_available_car[$id_car_model]->message_th;
                                            //$message_en[$id_car_model] = $json_available_car[$id_car_model]->message_en;

                                            /*if($test==1)
                                            {
                                                echo 'ขออภัยค่ะ เดือนธันวาคมรับจอง 2 วันขึ้นไปค่ะ';
                                                echo'<pre>';
                                                print_r($cal_price[$id_car_model]);
                                                print_r($json_available_car[$id_car_model]);
                                            }*/
                                        }
                                    }
                               }

                            }
                        }
                    }
                }
            }

            /*if($test==1)
            {
                //echo $one_days.' '.$days.' ';
                //echo $old_hours;
                echo'<pre>';
                print_r($cal_price);
                //exit;
                //$arr_date_rental = $this->sort_date($start_date, $days, $arr_date_rental);

                //echo $message_th[$id_car_model];
                //exit;
            }*/

            $data_price[$id_car_model]['booking_info'] = array(
                'code' => $code,
                'message_th' => (isset($request['page_admin'])&&($request['page_admin']=='admin'))?'':(($vat_all_price==0)?'ขออภัยค่ะ ท่านเลือกวันเวลาไม่ถูกต้อง':((isset($message_th[$id_car_model])&&$message_th[$id_car_model])?$message_th[$id_car_model]:'')),
                'message_en' => (isset($request['page_admin'])&&($request['page_admin']=='admin'))?'':(($vat_all_price==0)?'This information is invalid':((isset($message_en[$id_car_model])&&$message_en[$id_car_model])?$message_en[$id_car_model]:'')),
                'is_booking' => (isset($request['page_admin'])&&($request['page_admin']=='admin'))?1:(($vat_all_price==0)?0:((isset($is_booking[$id_car_model])&&$is_booking[$id_car_model])?$is_booking[$id_car_model]:0)),
                'is_block' => (isset($is_block[$id_car_model])&&$is_block[$id_car_model])?$is_block[$id_car_model]:0,
                'is_holiday' => (isset($is_holiday[$id_car_model])&&$is_holiday[$id_car_model])?$is_holiday[$id_car_model]:0,
                'id_branch' => $id_branch,
                'id_brand' => $id_brand,
                'id_car' => (isset($json_available_car[$id_car_model]->is_booking)&&($json_available_car[$id_car_model]->is_booking==1))?$json_available_car[$id_car_model]->id_car:'',
                'id_car_model' => $id_car_model,
                'id_car_model_type' => $carModelYear[0]->id_model_type,
                'id_car_model_year' => $carModelYear[0]->id_car_model_year,
                'car_title' => $carModelYear[0]->car_title,
                'car_model_title' => $carModelYear[0]->car_model_title,
                'car_model_year_gear' => $carModelYear[0]->car_model_year_gear,
                'car_model_year_user' => $carModelYear[0]->car_model_year_user,
                'car_model_year_bag' => $carModelYear[0]->car_model_year_bag,
                'car_model_year_feature' => isset($arr_car_feature)?$arr_car_feature:'',
                'car_model_year_baby_seat' => $carModelYear[0]->car_model_year_baby_seat,
                'car_model_year_image' => $carModelYear[0]->car_model_year_image,
                'car_model_year_status' => $carModelYear[0]->car_model_year_status,
                'car_model_type_th' => $carModelYear[0]->car_model_type_th,
                'car_model_type' => $carModelYear[0]->car_model_type,
                'car_generation' => $car_generation,
                'pickup_date' => $pickup_date,
                'pickup_time' => $pickup_time,
                'return_date' => $return_date,
                'return_time' => $return_time,
                'total_all_day' => ($total_all_day)?$total_all_day:$days,
                'total_day' => (isset($cal_price[$id_car_model]['data_price']['daily']))?count($cal_price[$id_car_model]['data_price']['daily']):0,
                'total_week' => (isset($cal_price[$id_car_model]['data_price']['weekly']))?count($cal_price[$id_car_model]['data_price']['weekly']):0,
                'total_month' => (isset($cal_price[$id_car_model]['data_price']['monthly']))?$months:0,
                'id_pickup_location' => $pickup_location,
                'pickup_location_title' => $get_pickup_location->car_location_title,
                'pickup_location_title_en' => $get_pickup_location->car_location_title_en,
                'pickup_location_carfee' => $get_pickup_location->car_fee,
                'id_return_location' => $return_location,
                'return_location_title' => $get_return_location->car_location_title,
                'return_location_title_en' => $get_return_location->car_location_title_en,
                'return_location_carfee' => $get_return_location->car_fee,
                'pickup_ot_price' => $pickup_ot_price,
                'pickup_ot_text' => $pickup_ot_text,
                'pickup_ot_text_en' => $pickup_ot_text_en,
                'pickup_ot_text_cn' => $pickup_ot_text_cn,
                'return_ot_price' => $return_ot_price,
                'return_ot_text' => $return_ot_text,
                'return_ot_text_en' => $return_ot_text_en,
                'return_ot_text_cn' => $return_ot_text_cn,
                'insurance_price' => $insurance_price,
                'daily_price_date' => isset($cal_price[$id_car_model]['data_price']['daily'])?json_encode($cal_price[$id_car_model]['data_price']['daily']):'',
                'daily_all_price' => $daily_all_price,
                'daily_member_price' => $daily_member_price,
                'weekly_price_date' => isset($cal_price[$id_car_model]['data_price']['weekly'])?json_encode($cal_price[$id_car_model]['data_price']['weekly']):'',
                'weekly_all_price' => $weekly_all_price,
                'weekly_member_price' => $weekly_member_price,
                'monthly_price_date' => isset($cal_price[$id_car_model]['data_price']['monthly'])?json_encode($cal_price[$id_car_model]['data_price']['monthly']):'',
                'monthly_all_price' => $monthly_all_price,
                'monthly_member_price' => $monthly_member_price,
                'grace_period_hours' => ($one_days)?0:(($old_hours==$hours)?$hours:$old_hours),
                'grace_period_minutes' => $minutes,
                'grace_period_price' => ($hours>0)?(int)$grace_period_all_price:0,
                'grace_period_price_member' => ($hours>0)?(int)$grace_period_member_price:0,
                'promotion' => '',
                'car_insurance_price' => $carModelYear[0]->car_model_year_insurance_price,
                'damage_insurance_price' => $car_model_year_deposit_price,
                'vat_all_price' => $vat_all_price,
                'total_all_price' => $total_all_price,
                'vat_member_price' => $vat_member_price,
                'total_member_price' => $total_member_price
            );
        }
        else
            $data_price[$id_car_model]['booking_info']  = array(
                'code' => 404,
                'message_th' => 'ไม่พบรถที่ต้องการค้นหาค่ะ',
                'message_en' => 'The car not found.'
            );

        return response()->json($data_price);
    }  

    private function check_day_booking($arr_date_rental)
    {
        $arr_day = array();
        if(isset($arr_date_rental)&&$arr_date_rental)
        {
            foreach($arr_date_rental as $date)
                $day_rent[] = date('D', strtotime($date));
            
            foreach($this->day as $index_date => $val_date)
                $arr_day[$index_date] = (in_array($val_date,$day_rent))?1:0;

            unset($arr_day[0]);
        }
        
        return $arr_day;
    }

    private function cal_price($id_branch, $id_car_model, $check_day_booking, $total_all_day, $weeks, $months, $arr_date_rental, $pickup_date, $pickup_time, $return_date, $return_datetime, $car_generation, $hours,$test, $car_with_driver)
    {   
        $is_block = 0;
        $is_full = 0;
        $is_holiday = 0;
        $arr_car_model = array();
        $arr_max_price[$id_car_model] = array();
        $available_car[$id_car_model] = array();
        $arr_data_price_normal[$id_car_model] = array();
        $arr_data_price_holiday[$id_car_model] = array();
        $arr_price[$id_car_model]['is_booking'] = 1;
        $arr_price[$id_car_model]['message_en'] = '';
        $arr_price[$id_car_model]['message_th']  = '';
        $holiday_select[$id_car_model]['select_message'] = 0;
        $id_car_price = '';
        $id_car_model_type = '';
        $holiday_minimum_days = 0;
        $total_all_day = ($hours>4)?$total_all_day+1:$total_all_day;

        if($total_all_day==1)
        {
            foreach($check_day_booking as $index => $item)
            {
                if($index==5)
                    $check_day_booking[$index] = 0;
            }
        }

        $get_price = collect(AdminModel::get_price($id_branch, $id_car_model_type, $id_car_model, $id_car_price, $car_with_driver))->all();
    
        if(isset($get_price)&&$get_price)
        {
            foreach($get_price as $item)
            {
                $daily_price = (isset($item->daily_price)&&$item->daily_price)?json_decode($item->daily_price):'';
                $weekly_price = (isset($item->weekly_price)&&$item->weekly_price)?json_decode($item->weekly_price):'';
                $monthly_price = (isset($item->monthly_price)&&$item->monthly_price)?json_decode($item->monthly_price):'';

                foreach($car_generation as $val_year)
                {
                    //check date booking on friday saturday sunday
                    if(isset($item->use_day)&&$item->use_day)
                    {
                        $use_day = explode(',',$item->use_day);

                        foreach($use_day as $no_day => $i_day)
                        {
                            if(isset($check_day_booking[$i_day])&&$check_day_booking[$i_day])
                            {
                                if(($check_day_booking[6]!=1)&&($check_day_booking[7]==1)&&($is_full==0))
                                { 
                                    if($total_all_day<$item->minimum_day)
                                    {
                                        if(!$months&&!$weeks)
                                        {
                                            $is_block = 1;
                                            $is_holiday = 1;
                                            $arr_price[$id_car_model]['is_booking'] = 0;
                                            $arr_price[$id_car_model]['message_en'] = 'During long weekends, reservations are required '.$item->minimum_day.' days or more.';
                                            $arr_price[$id_car_model]['message_th'] = 'ขออภัยค่ะ ช่วงวันหยุดยาวต้องจอง '.$item->minimum_day.' วันขึ้นไปค่ะ'; 
                                        }
                                    }
                                    else
                                    {
                                        if($is_block==0)
                                        {
                                            $arr_price[$id_car_model]['is_booking'] = 1;
                                            $arr_price[$id_car_model]['message_en'] = '';
                                            $arr_price[$id_car_model]['message_th'] = '';
                                        }
                                    }
                                }
                                else
                                if($holiday_select[$id_car_model]['select_message']==0)
                                {
                                    if($total_all_day<$item->minimum_day)
                                    {
                                        if(!$months&&!$weeks)
                                        {
                                            $is_block = 1;
                                            $is_holiday = 1;
                                            $arr_price[$id_car_model]['is_booking'] = 0;
                                            $arr_price[$id_car_model]['message_en'] = 'During long weekends, reservations are required '.$item->minimum_day.' days or more.';
                                            $arr_price[$id_car_model]['message_th'] = 'ขออภัยค่ะ ช่วงวันหยุดยาวต้องจอง '.$item->minimum_day.' วันขึ้นไปค่ะ'; 
                                        }
                                    }
                                    else
                                    {
                                        if($is_block==0)
                                        {
                                            $arr_price[$id_car_model]['is_booking'] = 1;
                                            $arr_price[$id_car_model]['message_en'] = '';
                                            $arr_price[$id_car_model]['message_th'] = '';
                                        }
                                        else
                                        {
                                            if($total_all_day<$item->minimum_day)
                                            {
                                                if(!$months&&!$weeks)
                                                {
                                                    $is_block = 1;
                                                    $is_holiday = 1;
                                                    $arr_price[$id_car_model]['is_booking'] = 0;
                                                    $arr_price[$id_car_model]['message_en'] = 'During long weekends, reservations are required '.$item->minimum_day.' days or more.';
                                                    $arr_price[$id_car_model]['message_th'] = 'ขออภัยค่ะ ช่วงวันหยุดยาวต้องจอง '.$item->minimum_day.' วันขึ้นไปค่ะ'; 
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                
                    foreach($arr_date_rental as $item_date)
                    {
                        //holiday
                        if( (strtotime($item_date)>=strtotime($item->period_start_date))&&(strtotime($item_date)<=strtotime($item->period_end_date)) )
                        {
                            if($item->car_price_type==1)
                            {
                                if($total_all_day<$item->minimum_day)
                                {
                                    if(!$months&&!$weeks)
                                    {
                                        $is_block = 1;
                                        $is_holiday = 1;
                                        $arr_price[$id_car_model]['is_booking'] = 0;
                                        $arr_price[$id_car_model]['message_en'] = 'During long weekends, reservations are required '.$item->minimum_day.' days or more.';
                                        $arr_price[$id_car_model]['message_th'] = 'ขออภัยค่ะ ช่วงวันหยุดยาวต้องจอง '.$item->minimum_day.' วันขึ้นไปค่ะ'; 
                                        $holiday_select[$id_car_model]['select_message'] = 1;
                                    }
                                } 
                            }

                            
                            if(isset($daily_price->$val_year)&&$daily_price->$val_year)
                            {
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['title'] = $item->holiday_title;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['price'] = (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->all_price:0;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['member_price'] = (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->member_price:0;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['is_use_promotion'] = $item->is_use_promotion;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['holiday'] = $item->is_holiday;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['holiday_minimum_days'] = $item->minimum_day;
                                $arr_max_price[$id_car_model][$item_date][$daily_price->$val_year->all_price]['car_price_type'] = $item->car_price_type;
                            }

                            $arr_price[$id_car_model][$daily_price->$val_year->all_price]['daily'][$item_date] = array(
                                'title' => $item->holiday_title,
                                'price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->all_price:0,
                                'member_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->member_price:0,
                                'deposit_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->deposit_price:0,
                                'grace_period_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->grace_period_price:0,
                                'is_use_promotion' => $item->is_use_promotion,
                                'holiday' => $item->is_holiday,
                                'holiday_minimum_days' => $item->minimum_day,
                                'car_price_type' => $item->car_price_type
                            );
                            
                            if(isset($daily_price->$val_year)&&$daily_price->$val_year)
                                $arr_price[$id_car_model][$daily_price->$val_year->all_price]['car_generation'][$val_year] = $val_year;
                        }
                        else
                        {
                            /*if($test==1)
                            {
                                echo'<pre>';
                                print_r($check_day_booking);
                                //print_r($arr_price[$id_car_model]);
                            }*/

                            if(($item->is_holiday==0)&&(!isset($arr_price[$id_car_model][$daily_price->$val_year->all_price]['daily'][$item_date])))
                            {
                                if(($check_day_booking[5]==1)||($check_day_booking[6]==1)&&($is_full==0))
                                {
                                    if((!$months&&!$weeks)&&($total_all_day<2))
                                    {
                                        $is_block = 1;
                                        $is_holiday = 1;
                                        $arr_price[$id_car_model]['is_booking'] = 0;
                                        $arr_price[$id_car_model]['message_en'] = 'During long weekends, reservations are required '.$item->minimum_day.' days or more.';
                                        $arr_price[$id_car_model]['message_th'] = 'ขออภัยค่ะ ช่วงวันหยุดยาวต้องจอง '.$item->minimum_day.' วันขึ้นไปค่ะ'; 
                                        $holiday_select[$id_car_model]['select_message'] = 1;
                                    }
                                } 
                                else
                                {
                                    $is_block = 0;
                                    $is_holiday = 0;
                                    $arr_price[$id_car_model]['is_booking'] = 1;
                                    $arr_price[$id_car_model]['message_en'] = '';
                                    $arr_price[$id_car_model]['message_th'] = '';
                                }
                            
                                $arr_price[$id_car_model][$daily_price->$val_year->all_price]['daily'][$item_date] = array(
                                    'title' => '',
                                    'price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->all_price:0,
                                    'member_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->member_price:0,
                                    'deposit_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->deposit_price:0,
                                    'grace_period_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->grace_period_price:0,
                                    'is_use_promotion' => $item->is_use_promotion,
                                    'holiday' => $item->is_holiday,
                                    'holiday_minimum_days' => 0,
                                    'car_price_type' => $item->car_price_type
                                );
                            }

                            if(isset($daily_price->$val_year)&&$daily_price->$val_year)
                                $arr_price[$id_car_model][$daily_price->$val_year->all_price]['car_generation'][$val_year] = $val_year;
                        }
                    }

                    if(isset($weeks)&&$weeks)
                    {
                        if(isset($weekly_price->$val_year->all_price)&&($weekly_price->$val_year->all_price>0))
                        {
                            for($i=1;$i<=$weeks;$i++)
                            {
                                $arr_price[$id_car_model][$weekly_price->$val_year->all_price]['weekly'][$i] = array(
                                    'title' => $item->holiday_title,
                                    'price' => (isset($weekly_price->$val_year)&&($weekly_price->$val_year->all_price>0))?$weekly_price->$val_year->all_price:0,
                                    'member_price' => (isset($weekly_price->$val_year)&&($weekly_price->$val_year->member_price>0))?$weekly_price->$val_year->member_price:0,
                                    'deposit_price' => (isset($weekly_price->$val_year)&&$weekly_price->$val_year)?$weekly_price->$val_year->deposit_price:0,
                                    'grace_period_price' => (isset($weekly_price->$val_year)&&$weekly_price->$val_year)?$weekly_price->$val_year->grace_period_price:0,
                                    'is_use_promotion' => 0,
                                    'holiday' => 0,
                                    'holiday_minimum_days' => 0,
                                    'car_price_type' => $item->car_price_type
                                );
                            }

                            if(isset($weekly_price->$val_year)&&$weekly_price->$val_year)
                                $arr_price[$id_car_model][$weekly_price->$val_year->all_price]['car_generation'][$val_year] = $val_year;
                        }   
                    }

                    if(isset($months)&&$months)
                    {                    
                        for($i=1;$i<=$months;$i++)
                        {
                            $arr_price[$id_car_model][$monthly_price->$val_year->all_price]['monthly'][$i] = array(
                                'title' => $item->holiday_title,
                                'price' => (isset($monthly_price->$val_year)&&$monthly_price->$val_year)?$monthly_price->$val_year->all_price:0,
                                'member_price' => (isset($monthly_price->$val_year)&&$monthly_price->$val_year)?$monthly_price->$val_year->member_price:0,
                                'deposit_price' => (isset($monthly_price->$val_year)&&$monthly_price->$val_year)?$monthly_price->$val_year->deposit_price:0,
                                'grace_period_price' => (isset($monthly_price->$val_year)&&$monthly_price->$val_year)?$monthly_price->$val_year->grace_period_price:0,
                                'is_use_promotion' => 0,
                                'holiday' => 0,
                                'holiday_minimum_days' => 0,
                                'car_price_type' => $item->car_price_type
                            );
                        }

                        if(isset($monthly_price->$val_year)&&$monthly_price->$val_year)
                            $arr_price[$id_car_model][$monthly_price->$val_year->all_price]['car_generation'][$val_year] = $val_year;
                    }
                }
            }                
        }
        

        if(isset($arr_max_price[$id_car_model])&&$arr_max_price[$id_car_model])
        {
            foreach($arr_price[$id_car_model]['daily'] as $item_date => $val)
            {
                if(isset($arr_max_price[$id_car_model][$item_date])&&$arr_max_price[$id_car_model][$item_date])
                {
                    krsort($arr_max_price[$id_car_model][$item_date]);
                    $price_key = (key($arr_max_price[$id_car_model][$item_date]));
                    
                    //$max_keys = array_keys($arr_max_price[$id_car_model][$item_date], max($arr_max_price[$id_car_model][$item_date]));                

                    $holiday_title = $arr_max_price[$id_car_model][$item_date][$price_key]['title'];
                    $price = $arr_max_price[$id_car_model][$item_date][$price_key]['price'];
                    $member_price = $arr_max_price[$id_car_model][$item_date][$price_key]['member_price'];
                    $is_use_promotion = $arr_max_price[$id_car_model][$item_date][$price_key]['is_use_promotion'];
                    $holiday = $arr_max_price[$id_car_model][$item_date][$price_key]['holiday'];
                    $holiday_minimum_days = $arr_max_price[$id_car_model][$item_date][$price_key]['holiday_minimum_days'];
                    $car_price_type = $arr_max_price[$id_car_model][$item_date][$price_key]['car_price_type'];
                }
                else
                {
                    $holiday_title = $val['title'];
                    $price = $val['price'];
                    $member_price = $val['member_price'];
                    $is_use_promotion = $val['is_use_promotion'];
                    $holiday = $val['holiday_minimum_days'];
                    $car_price_type = $val['car_price_type'];
                }

                foreach($car_generation as $val_year)
                {
                    $arr_price[$id_car_model][$price]['daily'][$item_date] = array(
                        'title' => $holiday_title,
                        'price' => $price,
                        'member_price' => $member_price,
                        'deposit_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->deposit_price:0,
                        'grace_period_price' => (isset($daily_price->$val_year)&&$daily_price->$val_year)?$daily_price->$val_year->grace_period_price:0,
                        'is_use_promotion' => $is_use_promotion,
                        'holiday' => $holiday,
                        'holiday_minimum_days' => $holiday_minimum_days,
                        'car_price_type' => $car_price_type
                    );
                }
            }
        }

        return array(
            'is_booking' => $arr_price[$id_car_model]['is_booking'],
            'is_block' => $is_block,
            'is_full' => $is_full,
            'is_holiday' => $is_holiday,
            //'available_car' => $available_car[$id_car_model],
            'message_en' => $arr_price[$id_car_model]['message_en'],
            'message_th' => $arr_price[$id_car_model]['message_th'],
            'data_price' => isset($arr_price[$id_car_model])?$arr_price[$id_car_model]:array()
        );
    }

    private function sort_date($start_date, $days, $arr_date)
    {
        krsort($arr_date);
        
        foreach($arr_date as $key => $item)
        {
            if($start_date>$days)
                unset($arr_date[$key]);

            $start_date++;
        }
        ksort($arr_date);

        return $arr_date;
    }

    private function sort_month($weeks, $arr_weekly)
    {
        ksort($arr_weekly);
        $row = 1;

        foreach($arr_weekly as $key => $item)
        {
            if($row>$weeks)
                unset($arr_weekly[$key]);

            $row++;
        }
        ksort($arr_weekly);

        return $arr_weekly;
    }
    public function gps($lang, Request $request)
    {
        $user_id ='Morich';
        $user_pwd_md5 = '8b85dbff523a2791eb91008da8d74066';
        $expires_in = '7200';
        $appKey = '8FB345B8693CCD00A836279C3AF56F54';
        $appSecrect = '5faf9f0bc50c4543bd08750c5307dfa0';
        $timestamp = date('yyyy-MM-dd HH:mm:ss');
        $method = 'jimi.oauth.token.get';

        $a = $appSecrect.'morich3luvdrive2gps4'.$appSecrect;
        $sign = md5($a);

        $url = "https://hk-open.tracksolidpro.com/route/rest";

        $data_request = array(
            'method' => 'jimi.oauth.token.get',
            'app_key' => '8FB345B8693CCD00A836279C3AF56F54',
            'user_id' => 'Morich',
            'user_pwd_md5' => '8b85dbff523a2791eb91008da8d74066',
            'expires_in' => '1200',
            'timestamp' => date('Y-m-d H:i:s'),
            'format' => 'json',
            'v' => '0.9',
            'sign_method' => 'md5',
            'sign' => $sign,
            'app_secret' => '5faf9f0bc50c4543bd08750c5307dfa0'
        );

        $client = curl_init();
        curl_setopt($client, CURLOPT_URL, $url);
        curl_setopt($client, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($client, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($client, CURLOPT_USERPWD, "$user_id:$user_pwd_md5");
        curl_setopt($client, CURLOPT_POST, count($data_request));
        curl_setopt($client, CURLOPT_POSTFIELDS, $data_request);

        $response = curl_exec($client);
        curl_close($client);

        return $response;

        //$Parameter = "user_id=$sms_username&user_pwd_md5=$sms_password&expires_in=$expires_in&appKey=$appKey";
        //$API_URL = "http://open.10000track.com/route/rest";
        /*
        $ch = curl_init();   
        curl_setopt($ch,CURLOPT_URL,$API_URL);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,1); 
        curl_setopt($ch,CURLOPT_POST,1); 
        curl_setopt($ch,CURLOPT_POSTFIELDS,$Parameter);
        
        $Result = curl_exec($ch);
        $http_code = curl_getinfo($ch,CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $Result;
        */
    }

    public function sendMessage2($lang, Request $request)
    {
        //$userId = "Ua2049f7ccf51ca9e570e2449aa7e32c5";
        $groupId = "Ca0570d85cb96fbf0bfe42e270881101a";
        //$LINEDatas['url'] = "https://api.line.me/v2/bot/profile/".$userId;
        $LINEDatas['token'] = "17Rd6HU6LEHkdwrYdChiwDa5UEzhF0wCIRkRPdxqgIcgHo9VgVHeOjYf+0KgwmwCxqkuMmGaJw5wmFfA+82nxWuAKhPl59sq6gNnCjtnValLzfKXi0f3jGkgPl6W9g1S4Rgy4gIROaU3JHDJOIS8sgdB04t89/1O/w1cDnyilFU=";
        $results = $this->callApiMessage($LINEDatas);
        //file_put_contents('log-profile.txt', $results['message'] . PHP_EOL, FILE_APPEND);

        $encodeJson = json_decode($results['message']);  
        echo'<pre>';
        print_r($encodeJson); 
    }

    public function callApiMessage($datas)
    {
       $datasReturn = [];
       $curl = curl_init();
       curl_setopt_array($curl, array(
         CURLOPT_URL => $datas['url'],
         CURLOPT_RETURNTRANSFER => true,
         CURLOPT_ENCODING => "",
         CURLOPT_MAXREDIRS => 10,
         CURLOPT_TIMEOUT => 30,
         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
         CURLOPT_CUSTOMREQUEST => "GET",
         CURLOPT_HTTPHEADER => array(
           "Authorization: Bearer ".$datas['token'],
           "cache-control: no-cache"
         ),
       ));
       $response = curl_exec($curl);
       $err = curl_error($curl);
       curl_close($curl);
       if($err){
          $datasReturn['result'] = 'E';
          $datasReturn['message'] = $err;
       }else{
          if($response == "{}"){
              $datasReturn['result'] = 'S';
              $datasReturn['message'] = 'Success';
          }else{
              $datasReturn['result'] = 'E';
              $datasReturn['message'] = $response;
          }
       }
       return $datasReturn;
    }

    public function sendMessage($lang, Request $request)
    {
        $accessToken = "17Rd6HU6LEHkdwrYdChiwDa5UEzhF0wCIRkRPdxqgIcgHo9VgVHeOjYf+0KgwmwCxqkuMmGaJw5wmFfA+82nxWuAKhPl59sq6gNnCjtnValLzfKXi0f3jGkgPl6W9g1S4Rgy4gIROaU3JHDJOIS8sgdB04t89/1O/w1cDnyilFU=";//copy ข้อความ Channel access token ตอนที่ตั้งค่า 
        //$content = file_get_contents('php://input');
        //$arrayJson = json_decode($content, true);
        $arrayHeader = array();
        $arrayHeader[] = "Content-Type: application/json";
        $arrayHeader[] = "Authorization: Bearer {$accessToken}";
        //รับข้อความจากผู้ใช้
        $message = 'สวัสดี';
        //รับ id ของผู้ใช้
        $id = 'Cec8ac2d6c8e5c8c379a325e367d66b81';
        $arrayPostData['to'] = $id;
        $arrayPostData['messages'][0]['type'] = "text";
        $arrayPostData['messages'][0]['text'] = "ทดสอบการส่ง bot message";
        /*$arrayPostData['messages'][1]['type'] = "sticker";
        $arrayPostData['messages'][1]['packageId'] = "2";
        $arrayPostData['messages'][1]['stickerId'] = "34";*/

        /*for($i=0;$i<2;$i++)
        {
            $arrayPostData['messages'][$i]['type'] = "image";
            $arrayPostData['messages'][$i]['originalContentUrl'] = "https://luvdrive.com/public/assets/files/problem//33/2025-06-26/img_1750914685_0.jpg";
            $arrayPostData['messages'][$i]['previewImageUrl'] = "https://luvdrive.com/public/assets/files/problem//33/2025-06-26/img_1750914685_0.jpg";
        }*/
        $a = $this->pushMsg($arrayHeader,$arrayPostData);

        echo'<pre>';
        print_r(json_decode($a));
    }

    public function pushMsg($arrayHeader,$arrayPostData)
    {
       $strUrl = "https://api.line.me/v2/bot/message/push";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$strUrl);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $arrayHeader);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arrayPostData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $result = curl_exec($ch);
        curl_close ($ch);

        return $result;
    }
}