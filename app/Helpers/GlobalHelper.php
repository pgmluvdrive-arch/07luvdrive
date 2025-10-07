<?php
namespace App\Helpers;

use App\Models\AdminModel;
use App\Models\GlobalModel;
use App\Models\CarModel;
use Carbon\Carbon;

class GlobalHelper
{
    public static function locationHelper($id_car_location='')
    {
        return GlobalModel::get_location($id_car_location);
    }

    public static function brandHelper($id_branch)
    {
        return GlobalModel::get_brand($id_branch);
    }

    public static function customerHelper($id_customer='', $email='', $password='', $name='', $lastname='', $phone='')   
    {
        return GlobalModel::get_customer($id_customer, $email, $password, $name, $lastname, $phone);
    }

    public static function rewardHelper($reward_category='')   
    {
        return GlobalModel::get_reward($reward_category);
    }

    public static function pointHelper($id_customer, $point_status='')   
    {
        return GlobalModel::get_point($id_customer, $point_status);
    }

    public static function bookingCarHelper($id_branch, $id_brand, $id_car_model, $pickup_date, $return_date, $pickup_time, $return_time)   
    {
        return GlobalModel::get_booking_car($id_branch, $id_brand, $id_car_model, $pickup_date, $return_date, $pickup_time, $return_time);
    }

    public static function displayDateFormatTh($str_Date,$str_DayTh_show=true)
    {
        $arr_str_Date = explode('-',$str_Date);
        $convert_year = ($arr_str_Date[0]).'-'.$arr_str_Date[1].'-'.$arr_str_Date[2];
        $convert_year = date('Y-m-d',strtotime($convert_year));
        $datein = date('Y-m-d',strtotime(str_replace('/','-',$str_Date)));
        $date_ChkInd = date('w', strtotime($convert_year));
        $date_ChkInD = date('j', strtotime($datein));
        $date_ChkInM = date('n', strtotime($datein));
        $date_ChkInY = date('Y', strtotime($datein));
        $arr_DayCut = Array("อา.","จ.","อ.","พ.","พฤ.","ศ.","ส.");
        $arr_MonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
        $str_MonthTh = $arr_MonthCut[$date_ChkInM];
        $str_DayTh = $arr_DayCut[$date_ChkInd];
        
        return $date_ChkInD.' '.$str_MonthTh.' '.$date_ChkInY;
    }

    public static function displayLongDateFormatTh($str_Date,$str_DayTh_show=true)
    {
        $arr_str_Date = explode('-',$str_Date);
        $convert_year = ($arr_str_Date[0]).'-'.$arr_str_Date[1].'-'.$arr_str_Date[2];
        $convert_year = date('Y-m-d',strtotime($convert_year));
        $datein = date('Y-m-d',strtotime(str_replace('/','-',$str_Date)));
        $date_ChkInd = date('w', strtotime($convert_year));
        $date_ChkInD = date('j', strtotime($datein));
        $date_ChkInM = date('n', strtotime($datein));
        $date_ChkInY = date('Y', strtotime($datein));
        $arr_DayCut = Array("อา.","จ.","อ.","พ.","พฤ.","ศ.","ส.");
        $arr_MonthCut = Array("","มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม");
        $str_MonthTh = $arr_MonthCut[$date_ChkInM];
        $str_DayTh = $arr_DayCut[$date_ChkInd];
        
        return $date_ChkInD.' '.$str_MonthTh.' '.$date_ChkInY;
    }

    public static function displayShortMonthTh($str_Date,$str_DayTh_show=true)
    {
        $arr_str_Date = explode('-',$str_Date);
        $convert_year = ($arr_str_Date[0]).'-'.$arr_str_Date[1].'-'.$arr_str_Date[2];
        $convert_year = date('Y-m-d',strtotime($convert_year));
        $datein = date('Y-m-d',strtotime(str_replace('/','-',$str_Date)));
        $date_ChkInd = date('w', strtotime($convert_year));
        $date_ChkInD = date('j', strtotime($datein));
        $date_ChkInM = date('n', strtotime($datein));
        $date_ChkInY = date('Y', strtotime($datein));
        $arr_DayCut = Array("อา.","จ.","อ.","พ.","พฤ.","ศ.","ส.");
        $arr_MonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
        $str_MonthTh = $arr_MonthCut[$date_ChkInM];
        $str_DayTh = $arr_DayCut[$date_ChkInd];
        
        return $str_MonthTh;
    }

    public static function rentalFormatHelper()
    {
        $data_rental_format = array(
            '1' => 'ประจำ',
            '2' => 'ครั้งคราว'
        );

        return $data_rental_format;
    }

    public static function useCarHelper()
    {
        $data_use_car = array(
            '1' => 'ไม่ได้ใช้รถ',
            '2' => '1-3 ครั้ง/สัปดาห์',
            '3' => '4-6 ครั้ง/สัปดาห์',
            '4' => 'ทุกวัน'
        );

        return $data_use_car;
    }

    public static function rentalPurposeHelper()
    {
        $data_rental_purpose = array(
            '1' => 'หารายได้เสริม',
            '2' => 'ทำธุรกิจ',
            '3' => 'มองรถเป็นการลงทุน',
            '4' => 'อื่นๆ'
        );

        return $data_rental_purpose;
    }

    public static function getKnowHelper()
    {
        $data_get_know = array(
            '1' => 'Google',
            '2' => 'Facebook',
            '3' => 'Line',
            '4' => 'TikTok',
            '5' => 'เพื่อน/คนรู้จักแนะนำ',
            '6' => 'อื่นๆ',
        );

        return $data_get_know;
    }

    public static function keepSurveyAnswerLogHelper($log_title, $data_request, $data_response, $id_booking='', $id_car='', $add_by='')
    {
        $data_insert = array(
            'id_booking' => ($id_booking)?$id_booking:0,
            'id_car' => ($id_car)?$id_car:0,
            'log_title' => $log_title,
            'log_request' => $data_request,
            'log_response' => $data_response,
            'add_by' => $add_by,
            'add_datetime' => date('Y-m-d H:i:s')
        );
        
        return AdminModel::insertKeepLogSurveyAnswer($data_insert);
    }

    public static function checkAvailableCar($id_branch, $id_car_model, $pickup_date, $pickup_time, $return_date, $return_time, $select_car_generation, $test='', $page='', $id_car='', $car_with_driver='')
    {
        $data_booking = AdminModel::get_booking_data_timeline($id_branch, $pickup_date, $return_date, $id_car_model, $partner='', $id_car='', $search_booking_code_partner='', $order='', $car_with_driver);

        $request_pickup_datetime = date('Y-m-d H:i', strtotime($pickup_date.' '.$pickup_time));
        $request_return_datetime = date('Y-m-d H:i', strtotime($return_date.' '.$return_time));


        $start_date = Carbon::parse(date('Y-m-d H:i:s', strtotime($request_pickup_datetime)));
        $end_date = Carbon::parse(date('Y-m-d H:i:s', strtotime($request_return_datetime)));
        $period_date = $start_date->range($end_date, 1, 'day');
        $arr_date = array();
        foreach ($period_date as $dt)
            $arr_date[] = $dt->format("Y-m-d");

        $arr_booking[$id_car_model] = array();
        $arr_has_booking[$id_car_model] = array();
        $arr_available_car[$id_car_model] = array();
        $arr_not_available_car[$id_car_model] = array();   

        //get_car = AdminModel::get_car('','', $id_branch);
        $arr_car_generation = explode('-',$select_car_generation);

        $request_pickup_datetime = date('Y-m-d H:i',strtotime('-2 hours',strtotime($request_pickup_datetime)));
        $request_return_datetime = date('Y-m-d H:i',strtotime('+2 hours',strtotime($request_return_datetime)));
        if(count($arr_car_generation)>1)
        {
            $first_car_generation = $arr_car_generation[0];
            $last_car_generation = $arr_car_generation[1];
        }
        else
        {
            $first_car_generation = $select_car_generation;
            $last_car_generation = $select_car_generation;
        }

        if($test==1)
        {
            //echo $first_car_generation.' '.$last_car_generation.'<br>';
            //echo'<pre>'; 
            //print_r($data_booking);
        }

        if(isset($data_booking)&&$data_booking)
        {
            foreach($data_booking as $item)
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

                        if( (date('Y-m', strtotime($request_pickup_datetime))>=date('Y-m', strtotime($pickup_datetime)))||(date('Y-m', strtotime($request_return_datetime))<=date('Y-m', strtotime($return_datetime))) )
                        {
                            /*if($test==1)
                            {
                                echo $item->id_car.' '.$request_pickup_datetime.' '.$pickup_datetime.' '.$request_return_datetime.' '.$return_datetime.'<br>';
                                //echo $item->id_car.' '.$item->sys_car_generation.' '.$first_car_generation.' '.$last_car_generation.'<br>';
                            }*/

                            if(($item->sys_car_generation>=$first_car_generation)&&($item->sys_car_generation<=$last_car_generation))
                            {
                                if( ((strtotime($request_pickup_datetime)>=strtotime($pickup_datetime))&&(strtotime($request_pickup_datetime)<=strtotime($return_datetime)))&&(strtotime($request_return_datetime)>=strtotime($return_datetime)) )
                                {
                                    /*if($test==1)
                                    {
                                        echo $item->id_car.' '.$request_pickup_datetime.' '.$pickup_datetime.' '.$request_return_datetime.' '.$return_datetime.'<br>';
                                    }*/

                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_branch' => $item->id_branch,
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยค่ะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                if( (strtotime($request_pickup_datetime)<=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)>=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_branch' => $item->id_branch,
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยค่ะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }
                                else
                                if( (strtotime($request_pickup_datetime)>=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)<=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_branch' => $item->id_branch,
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยค่ะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
                                        'pickup_datetime' => $pickup_datetime,
                                        'return_datetime' => $return_datetime,
                                    );
                                }                                
                                else
                                if( (strtotime($request_return_datetime)>=strtotime($pickup_datetime))&&(strtotime($request_return_datetime)<=strtotime($return_datetime)) )
                                {
                                    $arr_not_available_car[$id_car_model][$item->id_car] = array(
                                        'id_branch' => $item->id_branch,
                                        'id_car' => '',
                                        'car_generation' => $item->sys_car_generation,
                                        'is_booking' => 0,
                                        'message_th' => 'ขออภัยค่ะ ช่วงวันที่ '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_pickup_datetime))). ' เวลา '.date('H:i', strtotime($request_pickup_datetime)).' น. - '.\App\Helpers\GlobalHelper::displayDateFormatTh(date('Y-m-d', strtotime($request_return_datetime))). ' เวลา '.date('H:i', strtotime($request_return_datetime)).' น. รถเต็มแล้วค่ะ',
                                        'message_en' => date('d M Y', strtotime($request_pickup_datetime)).', '.date('H:i A', strtotime($request_pickup_datetime)).' - '.date('d M Y', strtotime($request_return_datetime)).', '.date('H:i A', strtotime($request_return_datetime)).' is full, please reserve another date.',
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

        /*if($test==1)
        {
            echo'<pre>';
            print_r($arr_not_available_car);
            //exit;
        }*/


        $full_car = array();
        $carInfo = CarModel::carInfo($id_branch, $id_car='', $license_number='', $search_brand='', $search_car_model='', $car_published=1);

        /*if($test==1)
        {
            echo'<pre>';
            print_r($carInfo);
            exit;
        }*/
        if(isset($carInfo)&&$carInfo)
        {
            foreach($carInfo as $item)
            {
                if(($id_car_model==$item->id_car_model)&&($item->car_published==1)&&($item->car_status==1))
                {
                    $check_id_car = ($id_car==$item->id_car)?$id_car:$item->id_car;

                    if(($item->car_generation>=$first_car_generation)&&($item->car_generation<=$last_car_generation))
                    {  
                        if(isset($arr_not_available_car[$id_car_model][$check_id_car]))
                        {
                            if(isset($arr_available_car[$id_car_model][$check_id_car]))
                            {
                                $full_car[$check_id_car] = $check_id_car;
                                unset($arr_available_car[$id_car_model][$check_id_car]);
                            }
                        }
                        else
                        if(!isset($full_car[$check_id_car]))
                        {
                            $arr_available_car[$id_car_model][$check_id_car] = array(
                                'id_branch' => $item->id_branch,
                                'id_car' => $check_id_car,
                                'car_generation' => $item->car_generation,
                                'is_booking' => 1,
                                'message_th' => '',
                                'message_en' => '',
                                'id_brand' => $item->id_brand
                            );
                        }    
                    }                
                }
            }
        }

        /*if($test==1)
        {
            echo'<pre>';
            print_r($arr_available_car);
        }*/

        if($page=='admin')
            $data_available_car[$id_car_model] = array(
                'not_available_car' => $arr_not_available_car[$id_car_model],
                'available_car' => $arr_available_car[$id_car_model]
            );
        else
            $data_available_car[$id_car_model] = (isset($arr_available_car[$id_car_model])&&$arr_available_car[$id_car_model])?reset($arr_available_car[$id_car_model]):reset($arr_not_available_car[$id_car_model]);


        return json_encode($data_available_car[$id_car_model]);
    }
}