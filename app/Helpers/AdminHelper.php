<?php
namespace App\Helpers;

use App\Models\GlobalModel;
use App\Models\AdminModel;
use App\Models\CarModel;

class AdminHelper
{
    public static function branchHelper($id_branch)
    {
        $data_branch = array();
        $get_branch = AdminModel::get_branch($id_branch);
        if(isset($get_branch)&&$get_branch)
            $data_branch = array(
                'id_branch' => $get_branch->id_branch,
                'branch_title' => $get_branch->branch_title
            );

        return $data_branch;
    }

    public static function CarModelByBrandHelper($id_branch)
    {
        //car model by brand
        $carModelInfo = CarModel::carModelInfo($id_branch);
        $arr_car_model = array();
        
        if(isset($carModelInfo)&&$carModelInfo)
        {
            foreach ($carModelInfo as $item)
            {
                $arr_car_model[$item->id_car_model] = array(
                    'id_brand' => $item->id_brand,
                    'id_car_model' => $item->id_car_model,
                    'car_model_title' => $item->car_model_title
                );
            }
        }

        return $arr_car_model;
    }

    public static function CarBrandHelper($id_branch)
    {
        $get_car_model_year = CarModel::carModelYear();
        $car_brand = array();
        if(isset($get_car_model_year)&&$get_car_model_year)
        {
            foreach($get_car_model_year as $item)
            {
                $arr_branch_location = explode(',', $item->branch_location);

                if($item->car_model_year_published==1)
                {
                    if(in_array($id_branch, $arr_branch_location))
                    {
                        $car_brand['car_brand'][$item->id_brand] = array(
                            'id' => $item->id_brand,
                            'car_title' => $item->car_title,
                            'car_published' => $item->car_brand_published
                        );

                        $car_brand['car_model'][$item->id_brand][$item->id_car_model]['car_model_data'] = $item;
                        $car_brand['car_model'][$item->id_brand][$item->id_car_model]['car_model_year'][$item->car_model_year] = $item->car_model_year;
                    }
                }
            }
        }

        return $car_brand;
    }

    public static function MarketingListHelper()
    {
        $marketingList = array('3', '8', '17', '20');

        return $marketingList;
    }

    public static function DriverListHelper()
    {
        $driverList = array('1', '6', '13');

        return $driverList;
    }

    public static function bookingChannelHelper()
    {
        $data_booking_channel = array(
            '1' => 'Luvdrive',
            '2' => 'Walk in/Line@',
            //'3' => 'Drive hub',
            '4' => 'Traveloka',
            '5' => 'KLOOK',
            '6' => 'Gother',
            '7' => 'Rentconnected',
            '8' => 'Morich',
            '9' => 'Facebook',
            '10' => 'Trip.com',
            '11' => 'Discovercars.com',
            '12' => 'ZUZUCHE',
            '13' => 'EconomyBookings',
            '14' => 'Localrent.com'
        );

        return $data_booking_channel;
    }

    public static function reasonCancelHelper()
    {
        $data_reason = array(
            '1' => 'รถไม่ว่าง/ไม่ได้ลงคิว',
            '2' => 'จองด่วนมากส่งรถไม่ทัน',
            '3' => 'ติดต่อลูกค้าไม่ได้',
            '4' => 'ติดต่อลูกค้าไม่ทัน',
            '5' => 'จองคันใหม่ในระบบ/จองซ้ำ',
            '6' => 'ต้องการใช้ส่วนลด/เปลี่ยนแปลง',
            '7' => 'เอกสารไม่ตรงตามเงื่อนไข/เลยกำหนดการโอนจอง/ไม่สะดวกโอนจอง',
            '8' => 'บุคคลต้องสงสัย',
            '9' => 'ไม่จ่ายค่ารับส่งรถนอกเวลา/ต้องการบิล VAT/ซื้อประกันเพิ่ม',
            '10' => 'ทดสอบระบบ',
            '12' => 'ลูกค้ายกเลิกเอง',
            '13' => 'ลูกค้าไม่มารับรถ',
            '11' => 'อื่นๆ โปรดระบุ'
        );

        return $data_reason;
    }

    public static function LeaveTypeHelper()
    {
        $data_booking_channel = array(
            '1' => 'ลาป่วย',
            '2' => 'ลากิจ(ไม่หักเงิน)',
            '3' => 'ลาพักร้อน',
            '4' => 'ลากิจพิเศษ(หักเงิน)'
        );

        return $data_booking_channel;
    }

    public static function ExpenseListHelper()
    {
        $data_expense_list = array(
            '1' => 'ค่าน้ำมัน',
            '2' => 'ค่าเดินทาง',
            '3' => 'ค่าจอดรถสนามบินดอนเมือง',
            '3' => 'ค่าจอดรถสนามบินสุวรรณภูมิ',
            '4' => 'ค่าอุปกรณ์สำนักงาน',
            '5' => 'ลูกค้าให้หักค่าน้ำมันจากเงินประกัน'
        );

        return $data_expense_list;
    }
    
    public static function MonthNameTh()
    {
        $data_month = array(
            '1' => 'มกราคม',
            '2' => 'กุมภาพันธ์',
            '3' => 'มีนาคม',
            '4' => 'เมษายน',
            '5' => 'พฤษภาคม',
            '6' => 'มิถุนายน',
            '7' => 'กรกฎาคม',
            '8' => 'สิงหาคม',
            '9' => 'กันยายน',
            '10' => 'ตุลาคม',
            '11' => 'พฤศจิกายน',
            '12' => 'ธันวาคม'
        );

        return $data_month;
    }

    public static function dayNameTh()
    {
        $data_dayName = array(
            '1' => 'จันทร์',
            '2' => 'อังคาร',
            '3' => 'พุธ',
            '4' => 'พฤหัสบดี',
            '5' => 'ศุกร์',
            '6' => 'เสาร์',
            '7' => 'อาทิตย์'
        );

        return $data_dayName;
    }

    public static function babySeatAge()
    {
        $data_age['-1'] = 'เด็กแรกเกิด'; 
        for($i=1;$i<=12;$i++)
            $data_age[$i] = $i.' ปี';

        return $data_age;
    }

    public static function displayLongMonthTh($str_month)
    {
        $arr_MonthCut = Array("","มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม","พฤศจิกายน","ธันวาคม");
        $str_MonthTh = $arr_MonthCut[$str_month];
        
        return $str_MonthTh;
    }

    public static function displayMonthTh($str_month)
    {
        $arr_MonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
        $str_MonthTh = $arr_MonthCut[$str_month];
        
        return $str_MonthTh;
    }

    public static function customerTitleList()
    {
        $data_title = array(
            '1' => 'นาย/Mr.',
            '2' => 'นาง/Mrs.',
            '3' => 'น.ส./Ms.',
            '4' => 'ร.ต.หญิง',
            '5' => 'ว่าที่ ร.ต.',
            '6' => 'บริษัท',
            '7' => 'ร.อ',
            '8' => 'คุณ'
        );

        return $data_title;
    }

    public static function reCustomerName($title, $name, $lang='')
    {
        $customer_name = $name;
        $customer_title = $title;
        $title_pdf = '';


        if(strpos($name, 'น.ส.') !== false)
        {
            if($title=='น.ส./Ms.')
            {
                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('น.ส.','', $name);
                $customer_title = 'น.ส./Ms.';

                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';
            }
        } 
        else
        if(strpos($name, 'น.ส') !== false)
        {
            if($title=='น.ส./Ms.')
            {
                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('น.ส','', $name);
                $customer_title = 'น.ส./Ms.';

                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';
            }
         }
        else
        if(strpos($name, 'นางสาว') !== false)
        {
            if($title=='น.ส./Ms.')
            {
                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('นางสาว','', $name);
                $customer_title = 'น.ส./Ms.';

                if($lang==1)
                    $title_pdf = 'น.ส.';
                else
                    $title_pdf = 'Ms.';
            }
        }
        else
        if(strpos($name, 'นาง') !== false)
        {
            if($title=='นาง/Mrs.')
            {
                if($lang==1)
                    $title_pdf = 'นาง';
                else
                    $title_pdf = 'Mrs.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('นาง','', $name);
                $customer_title = 'นาง/Mrs.';

                if($lang==1)
                    $title_pdf = 'นาง';
                else
                    $title_pdf = 'Mrs.';
            }
        }
        else
        if(strpos($name, 'นาย') !== false)
        {   
            if($title=='นาย/Mr.')
            {
                if($lang==1)
                    $title_pdf = 'นาย';
                else
                    $title_pdf = 'Mr.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('นาย','', $name);
                $customer_title = 'นาย/Mr.';

                if($lang==1)
                    $title_pdf = 'นาย';
                else
                    $title_pdf = 'Mr.';
            }   
        }
        else
        if(strpos($name, 'Mr.') !== false)
        {   
            if($title=='นาย/Mr.')
            {
                if($lang==1)
                    $title_pdf = 'นาย';
                else
                    $title_pdf = 'Mr.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('นาย','', $name);
                $customer_title = 'นาย/Mr.';

                if($lang==1)
                    $title_pdf = 'นาย';
                else
                    $title_pdf = 'Mr.';
            }
        }
        else
        if(strpos($name, 'ร.ต.หญิง') !== false)
        {   
            if($title=='ร.ต.หญิง')
            {
                if($lang==1)
                    $title_pdf = 'ร.ต.หญิง';
                else
                    $title_pdf = 'Ms.';

                $customer_name = $name;
            }
            else
            {
                $customer_name = str_replace('ร.ต.หญิง','', $name);
                $customer_title = 'ร.ต.หญิง';

                if($lang==1)
                    $title_pdf = 'ร.ต.หญิง';
                else
                    $title_pdf = 'Ms.';
            }
        }
        /*else
        {
            $customer_name = $name;
            $customer_title = $title;
        }*/

        if($lang==1)
        {
            if($customer_title=='นาย/Mr.')
                $title_pdf = 'นาย';
            else
            if($customer_title=='น.ส./Ms.')
                $title_pdf = 'น.ส.';
            else
            if($customer_title=='นาง/Mrs.')
                $title_pdf = 'นาง';
            else
            if($customer_title=='ร.ต.หญิง')
                $title_pdf = 'ร.ต.หญิง';
        }
        else
        if($lang==2)
        {
            if($customer_title=='นาย/Mr.')
                $title_pdf = 'Mr.';
            else
            if($customer_title=='น.ส./Ms.')
                $title_pdf = 'Ms.';
            else
            if($customer_title=='นาง/Mrs.')
                $title_pdf = 'Mrs';
            else
            if($customer_title=='ร.ต.หญิง')
                $title_pdf = 'Ms.';
        }  

        $data_customer = array(
            'title' => $customer_title,
            'name' => $customer_name,
            'title_pdf' => $title_pdf
        );
        return $data_customer;
    }

    public static function keepLogHelper($log_title, $data_request, $data_response, $id_admin, $id_booking='', $partner='', $id_car='', $id_gift_booking='')
    {
        $data_insert = array(
            'id_booking' => ($id_booking)?$id_booking:0,
            //'id_gift_booking' => ($id_gift_booking)?$id_gift_booking:0,
            'id_car' => ($id_car)?$id_car:0,
            'log_title' => $log_title,
            'log_request' => $data_request,
            'log_response' => $data_response,
            'add_by' => $id_admin,
            'add_datetime' => date('Y-m-d H:i:s')
        );
        
        return AdminModel::insertKeepLog($data_insert, $partner);
    }

    public static function keepSwindlerLogHelper($id_swindler_info, $log_title, $data_request, $data_response, $id_admin)
    {
        $data_insert = array(
            'id_swindler_info' => $id_swindler_info,
            'log_title' => $log_title,
            'log_request' => $data_request,
            'log_response' => $data_response,
            'add_by' => $id_admin,
            'add_datetime' => date('Y-m-d H:i:s')
        );
        
        return AdminModel::insertKeepSwindlerLog($data_insert);
    }

    public static function keepProblemCarLogHelper($id_maintenance_event, $id_car_problem, $log_title, $log_menu, $data_request, $data_response, $id_admin)
    {
        $data_insert = array(
            'id_maintenance_event' => $id_maintenance_event,
            'id_car_problem' => $id_car_problem,
            'log_title' => $log_title,
            'log_menu' => $log_menu,
            'log_request' => $data_request,
            'log_response' => $data_response,
            'add_by' => $id_admin,
            'add_datetime' => date('Y-m-d H:i:s')
        );
        
        return AdminModel::insertKeepLogProblemCar($data_insert);
    }

    public static function GetLogHelper($id_booking)
    {
        return AdminModel::get_log($id_booking);
    }
}