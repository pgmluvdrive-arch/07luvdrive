<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\BookingDataController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\SmsController;
use App\Http\Controllers\Api\LineController;
use App;
use Config;

class BookingController extends Controller
{
    public function __construct()
    {   
        $this->client = new Client();
        $this->api_price = new PriceController;
        $this->api_booking = new BookingDataController;
        $this->api_reward = new RewardController;
        $this->api_sms = new SmsController;
        $this->api_line = new LineController;
        $this->data['js'] = array('AutoProvince.js', 'booking.js?ver=1.4.9');
    }

    public function bookingCar($lang, Request $request)
    {   
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        if(isset(session('search_data')['id_car_model']))
        {
            if(isset($request['id_car_model'])&&$request['id_car_model'])
                session(['search_data' => $request->all()]);
        }
        else
            session(['search_data' => $request->all()]);

        $id_pickup_location = (isset($request['id_pickup_location'])&&$request['id_pickup_location'])?$request['id_pickup_location']:session('search_data')['id_pickup_location'];
        $id_return_location = (isset($request['id_return_location'])&&$request['id_return_location'])?$request['id_return_location']:session('search_data')['id_return_location'];
        $pickup_date = (isset($request['pickup_date'])&&$request['pickup_date'])?$request['pickup_date']:session('search_data')['pickup_date'];
        $return_date = (isset($request['return_date'])&&$request['return_date'])?$request['return_date']:session('search_data')['return_date'];
        $id_brand = (isset($request['id_brand'])&&$request['id_brand'])?$request['id_brand']:session('search_data')['id_brand'];
        $id_car_model = (isset($request['id_car_model'])&&$request['id_car_model'])?$request['id_car_model']:session('search_data')['id_car_model'];
        $id_car_model_year = (isset($request['id_car_model_year'])&&$request['id_car_model_year'])?$request['id_car_model_year']:session('search_data')['id_car_model_year'];
        $id_model_type = (isset($request['id_model_type'])&&$request['id_model_type'])?$request['id_model_type']:session('search_data')['id_model_type'];
        $car_generation = (isset($request['car_generation'])&&$request['car_generation'])?$request['car_generation']:session('search_data')['car_generation'];

        $pickup_time = (isset($request['pickup_time'])&&$request['pickup_time'])?$request['pickup_time']:session('search_data')['pickup_time'];

        if( (strtotime(date('H:i A', strtotime($pickup_time))) > strtotime(date('H:i A', strtotime('00:00')))) && (strtotime(date('H:i A', strtotime($pickup_time))) < strtotime(date('H:i A', strtotime('05:30')))) )
            $pickup_time = '08:00';

        if((date('i', strtotime($pickup_time)) > 0)&&(date('i', strtotime($pickup_time)) < 30))
            $pickup_time = date('H:30', strtotime($pickup_time));
        else
        if((date('i', strtotime($pickup_time)) > 30)&&(date('i', strtotime($pickup_time)) < 60))  
            $pickup_time = date('H:00', strtotime($pickup_time.'+1 hour'));

        $return_time = (isset($request['return_time'])&&$request['return_time'])?$request['return_time']:session('search_data')['return_time'];

        if( (strtotime(date('H:i A', strtotime($return_time))) > strtotime(date('H:i A', strtotime('00:00')))) && (strtotime(date('H:i A', strtotime($return_time))) < strtotime(date('H:i A', strtotime('05:30')))) )
            $return_time = '08:00';
        
        if((date('i', strtotime($return_time)) > 0)&&(date('i', strtotime($return_time)) < 30))
            $return_time = date('H:30', strtotime($return_time));
        else
        if((date('i', strtotime($return_time)) > 30)&&(date('i', strtotime($return_time)) < 60))  
            $return_time = date('H:00', strtotime($return_time.'+1 hour'));

        $get_pickup_car_branch = GlobalHelper::locationHelper($id_pickup_location);
        $get_return_car_branch = GlobalHelper::locationHelper($id_return_location);
        $id_branch = (isset($get_pickup_car_branch->id_branch))?$get_pickup_car_branch->id_branch:1;
       
        if(isset($id_car_model)&&$id_car_model)
        {   
            $get_location = GlobalHelper::locationHelper();
            
            $booking_request = array(
                'id_branch' => $id_branch,
                'id_brand' => $id_brand,
                'id_car_model' => $id_car_model,
                'id_car_model_year' => $id_car_model_year,
                'id_model_type' => $id_model_type,
                'pickup_date' => $pickup_date,
                'return_date' => $return_date,
                'pickup_time' => $pickup_time,
                'return_time' => $return_time,
                'pickup_location' => $id_pickup_location,
                'return_location' => $id_return_location,
                'car_generation' => $car_generation,
                'test' => (isset(session('customer')->id_customer)&&(session('customer')->id_customer==45898))?1:0
            );

            $res_price_info = $this->api_price->price($booking_request);
            $price_info = response()->json($res_price_info);
            $arr_price_info = json_decode($price_info->getContent());
            $car_price =  $arr_price_info->original;
            
            if($get_pickup_car_branch->id_branch==$get_return_car_branch->id_branch)
                $return_location_title = ($lang=='th')?$get_return_car_branch->car_location_title:$get_return_car_branch->car_location_title_en;
            else
                $return_location_title = ($lang=='th')?$get_pickup_car_branch->car_location_title:$get_pickup_car_branch->car_location_title_en;
            
            $arr_search = array(
                'url' => url()->current(),
                'id_branch' => $id_branch,
                'id_brand' => $id_brand,
                'id_car_model' => $id_car_model,
                'id_car_model_year' => $id_car_model_year,
                'id_model_type' => $id_model_type,
                'pickup_date' => $pickup_date,
                'pickup_time' => $pickup_time,
                'return_date' => $return_date,
                'return_time' => $return_time,
                'pickup_location' => $id_pickup_location,
                'return_location' => $id_return_location,
                'pickup_location_title' => ($lang=='th')?$get_pickup_car_branch->car_location_title:$get_pickup_car_branch->car_location_title_en,
                'return_location_title' => $return_location_title,
                'car_generation' => $car_generation
            ); 

            $this->data['customer'] = (session()->has('customer'))?GlobalHelper::customerHelper(session('customer')->id_customer,'',''):'';
            $this->data['search_data'] = $arr_search;
            $this->data['location'] = $get_location;

            if(isset($car_price)&&$car_price)
                $this->data['car_price'] = $car_price->$id_car_model;
            //dd($car_price);
            return view('booking.index')->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function showModalPrivacyPolicy($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        return view('booking.showPrivacyPolicy')->with('data', $this->data);
    }

    public function showPromotion()
    {
        $res_reward = $this->client->request('POST', 'http://luvdrive.com/api/reward/get_data', [
            'form_params' => [
                'id_customer' => session('customer')->id_customer,
                'reward_status' => 0,
                'page' => 1
            ]
        ]);
        $reward = json_decode($res_reward->getBody()->getContents());

        if(isset($reward)&&$reward)
        {
            foreach($reward as $item)
            {
                if(date('Y-m-d H:i:s') <= $item->reward_expired)
                {
                    $now = Carbon::now();
                    $reward_expired = Carbon::parse($item->reward_expired);
                    $day = $reward_expired->diffInDays($now);
                    $hours = $reward_expired->diffInHours($now);
                    $minutes = $reward_expired->diffInMinutes($now);

                    if($day==0)
                    {
                        if($hours>0)
                            $promotion_expired = 'กำลังจะหมดอายุในอีก '.$hours.' ชั่วโมง';
                        else
                            $promotion_expired = 'กำลังจะหมดอายุในอีก '.$minutes.' นาที';
                    }
                    else
                        $promotion_expired = 'วันหมดอายุ '.GlobalHelper::displayDateFormatTh($item->reward_expired);

                    $arr_promotion[] = array(
                        'id_promotion' => $item->id_reward,
                        'id_customer_exchange' => $item->id_customer_exchange,
                        'promotion_title' => $item->reward_title,
                        'promotion_code' => $item->reward_promotion_code,
                        'promotion_amount' => $item->reward_amount,
                        'promotion_expired' => $promotion_expired,
                        'promotion_type' => 'reward_code',
                        'promotion_remark' => $item->reward_remark
                    );
                }
            }
        }

        $this->data['reward'] = isset($arr_promotion)?$arr_promotion:'';

        return view('booking.boxPromotion')->with('data', $this->data);
    }

    public function checkPromotion(Request $request)
    {
        if(isset($request)&&$request)
        {
            $id_customer = (isset(session('customer')->id_customer))?session('customer')->id_customer:''; 
            
            $code_request = array(
                'id_branch' => $request['id_branch'],
                'id_car_model' => $request['id_car_model'],
                'pickup_location' => $request['pickup_location'],
                'return_location' => $request['return_location'],
                'pickup_location_carfee' => $request['pickup_carfee'],
                'return_location_carfee' => $request['return_carfee'],
                'total_day' => $request['total_day'],
                'is_holiday' => ($request['total_holiday']>0)?1:0,
                'promotion_code' => $request['promotion_code'],
                'promotion_type' => $request['promotion_type'],
                'id_customer' => $id_customer
            );

            $res_reward = $this->api_reward->promotion_code($code_request);
            $reward_info = response()->json($res_reward);
            $arr_reward = json_decode($reward_info->getContent());
            $reward =  $arr_reward->original;

            /*if($id_customer==4541)
            {
                print_r($reward);
                exit;
            }*/
            return json_encode($reward);
        }
        else
           return json_encode(array('message' => 'ขออภัยค่ะ โค้ดส่วนลดของท่านไม่ถูกต้องค่ะ')); 
    }

    public function thankYou($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
    

        if(isset($request['id_customer'])&&$request['id_customer'])
            $customer = GlobalHelper::customerHelper($request['id_customer'],'','');
        else
        {
            if(isset($request['customer_email'])&&$request['customer_email'])
                $customer_email = GlobalHelper::customerHelper('',$request['customer_email']);

            if(isset($request['customer_mobile'])&&$request['customer_mobile'])
                $customer_phone = GlobalHelper::customerHelper('', '', '', '', '', $request['customer_mobile']);
        }
        
        $confirm_booking = 1;
        if(isset($customer_email)&&$customer_email)
        {
            if(isset($customer_email->customer_status)&&($customer_email->customer_status==1))
            {
                return redirect('sign-out/th');
            }
        }

        if(isset($customer_phone)&&$customer_phone)
        {
            if(isset($customer_phone->customer_status)&&($customer_phone->customer_status==1))
            {
                return redirect('sign-out/th');
            }
        }
            
        if(isset($request['g-recaptcha-response'])&&$request['g-recaptcha-response'])
        {
            $recaptcha = $request['g-recaptcha-response'];      
            $result_captcha = $this->check_captcha($recaptcha);

            if($result_captcha==true)
            {
                $tax_info = array(
                    'tax_type' => $request['tax_type']?$request['tax_type']:'',
                    'tax_person_name' => $request['tax_person_name']?$request['tax_person_name'].' '.$request['tax_person_lastname']:'',
                    'tax_company_name' => $request['tax_company_name']?$request['tax_company_name']:'',
                    'tax_company_branch' => $request['tax_company_branch']?$request['tax_company_branch']:'',
                    'tax_id_card' => $request['tax_id_card']?$request['tax_id_card']:'',
                    'address_no' => $request['address_no']?$request['address_no']:'',
                    'address_moo' => $request['address_moo']?$request['address_moo']:'',
                    'address_place' => $request['address_place']?$request['address_place']:'',
                    'address_soi' => $request['address_soi']?$request['address_soi']:'',
                    'address_road' => $request['address_road']?$request['address_road']:'',
                    'province' => $request['province']?$request['province']:'',
                    'amphur' => $request['amphur']?$request['amphur']:'',
                    'district' => $request['district']?$request['district']:'',
                    'zip_code' => $request['postcode']?$request['postcode']:''
                );
                
                $data_customer = array(
                    'name' => $request['customer_name'],
                    'lastname' => $request['customer_lastname'],
                    'phone' => $request['customer_mobile'],
                    'email' => $request['customer_email'],  
                    'tax_info' => json_encode($tax_info),                 
                    'update_datetime' => date('Y-m-d H:i:s')
                );

                if(isset($customer)&&$customer)
                {
                    $id_customer = $customer->id_customer;
                    DB::table('app_customer')
                        ->where('id_customer', $id_customer)
                        ->update($data_customer);
                }
                else
                if(isset($request['customer_name'])&&$request['customer_name'])
                {
                    $data_customer['uuid_customer'] = (string) Str::uuid();
                    $data_customer['add_datetime'] = date('Y-m-d H:i:s');
                    $id_customer = DB::table('app_customer')->insertGetId($data_customer);
                }
                

                $baby_seat = array(
                    'baby_seat_no' => $request['baby_seat_no']?$request['baby_seat_no']:'',
                    'baby_seat_price' => $request['baby_seat_price']?$request['baby_seat_price'] : '',
                    'baby_seat_day' => $request['baby_seat_day']?$request['baby_seat_day']:'',
                    'baby_seat_vat' => $request['baby_seat_price']?($request['baby_seat_price']*7)/100:''
                );

                $insurance = array(
                    'insurance_tpye' => $request['insurance_tpye']?$request['insurance_tpye']:'',
                    'insurance_price' => $request['insurance_price']?$request['insurance_price']:'',
                    'insurance_day' => $request['insurance_day']?$request['insurance_day']:'',
                    'insurance_vat' => $request['insurance_price']?($request['insurance_price']*7)/100:''
                );

                //$booking_car = GlobalHelper::bookingCarHelper($request['id_branch'], $request['id_brand'], $request['id_car_model'],$request['pickup_date'], $request['return_date'], $request['pickup_time'], $request['return_time']);

                if ( date('z') === '0' )
                {
                    $get_booking_code = $this->get_booking_code();
                    if (isset($get_booking_code->booking_code)&&$get_booking_code->booking_code) 
                    {
                        //$last_booking = substr($get_booking_code->booking_code, 0, 2);
                        if (strpos($get_booking_code->booking_code, 'M') !== false)
                            $last_booking_code = substr($get_booking_code->booking_code, 1);
                        else
                            $last_booking_code = $get_booking_code->booking_code;

                        $no = (int)$last_booking_code;
                        $no++;
                        $num_code = sprintf("%03d", $no);
                        $booking_code = $num_code;
                    } 
                    else
                        $booking_code = (date('y', strtotime('+543 years'))) . '000001';

                }
                else
                {
                    $get_booking_code = $this->get_booking_code();
                    if (isset($get_booking_code->booking_code)&&$get_booking_code->booking_code) 
                    {
                        if (strpos($get_booking_code->booking_code, 'M') !== false)
                            $last_booking_code = substr($get_booking_code->booking_code, 1);
                        else
                            $last_booking_code = $get_booking_code->booking_code;

                        $no = (int)$last_booking_code;
                        $no++;
                        $num_code = sprintf("%03d", $no);
                        $booking_code = $num_code;
                    } 
                    else
                        $booking_code = (date('y', strtotime('+543 years'))) . '000001';
                }
                
                $id_car_model = $request['id_car_model'];
                $booking_request = array(
                    'id_branch' => $request['id_branch'],
                    'id_brand' => $request['id_brand'],
                    'id_car_model' => $id_car_model,
                    'id_car_model_year' => $request['id_car_model_year'],
                    'id_model_type' => $request['id_car_model_type'],
                    'pickup_date' => $request['pickup_date'],
                    'return_date' => $request['return_date'],
                    'pickup_time' => $request['pickup_time'],
                    'return_time' => $request['return_time'],
                    'pickup_location' => $request['pickup_location'],
                    'return_location' => $request['return_location'],
                    'car_generation' => $request['car_generation']
                );
                
                $res_price_info = $this->api_price->price($booking_request);
                $price_info = response()->json($res_price_info);
                $arr_price_info = json_decode($price_info->getContent());
                $car_price =  $arr_price_info->original;

                if($request['total_day'])
                {
                    $rent_car_type = 1;
                    $daily_price_date = json_decode($car_price->$id_car_model->booking_info->daily_price_date);
                    if(isset($daily_price_date)&&$daily_price_date)
                    {
                        foreach($daily_price_date as $date => $item)
                        {
                            if(($request['total_day']==1)&&($request['grace_period_hours']>4))
                                $price = $item->member_price;
                            else
                            if(($request['total_day']>1)||($request['total_week'])||($request['total_month']))
                                $price = $item->member_price;
                            else
                                $price = $item->price;
                            
                            $arr_day[$date] = array(
                                'title' => $item->title,
                                //'price' => ($request['is_member']==1)?$item->member_price:$item->price,
                                'price' => $price,
                                'deposit_price' => $item->deposit_price,
                                'grace_period_price' => $item->grace_period_price,
                                'holiday' => $item->holiday,
                                'holiday_minimum_days' => $item->holiday_minimum_days
                            );
                        }
                    }
                }

                if($request['total_week'])
                {
                    $rent_car_type = 2;
                    $arr_week = array(
                        'num_week' => $request['total_week'],
                        'week_price' => $request['total_weekly_price'],
                        'week_price_day' => $request['total_weekly_price']?($request['total_weekly_price']/$request['total_week']):'',
                        'week_price_data' => $car_price->$id_car_model->booking_info->weekly_price_date 
                    );
                }

                if($request['total_month'])
                {
                    $rent_car_type = 3;
                    $arr_month = array(
                        'num_month' => $request['total_month'],
                        'monthly_price' => $request['total_monthly_price'],
                        'monthly_price_day' => $request['total_monthly_price']?($request['total_monthly_price']/$request['total_month']):'',
                        'monthly_price_data' => $car_price->$id_car_model->booking_info->monthly_price_date
                    );
                }
                $get_pickup_location = GlobalHelper::locationHelper($request['pickup_location']);
                
                $ins_booking = array(
                    'booking_code' => ($request['id_branch']==3)?'M'.$booking_code:$booking_code,
                    'uuid_booking' => (string) Str::uuid(),
                    'page' => $request['page'],
                    'step' => 2,
                    'lang' => 1,
                    'id_company' => 1,
                    'id_old_branch' => (isset($get_pickup_location->id_branch))?$get_pickup_location->id_branch:$request['id_branch'],
                    'id_branch' => (isset($get_pickup_location->id_branch))?$get_pickup_location->id_branch:$request['id_branch'],
                    'id_customer' => $id_customer,
                    'rent_car_type' => $rent_car_type,
                    'pickup_location' => $request['pickup_location'],
                    'return_location' => $request['return_location'],
                    'id_brand' => $request['id_brand'],
                    'id_car_model' => $request['id_car_model'],
                    'car_generation' => $request['car_generation'],
                    'id_car' => (isset($request['id_car'])&&$request['id_car'])?$request['id_car']:0,
                    'car_image' => (isset($car_price->$id_car_model)&&$car_price->$id_car_model)?$car_price->$id_car_model->booking_info->car_model_year_image:$request['car_image'],
                    'pickup_date' => $request['pickup_date'],
                    'return_date' => $request['return_date'],
                    'pickup_carfee' => $request['pickup_carfee'],
                    'return_carfee' => $request['return_carfee'],
                    'pickup_time' => date('H:i', strtotime($request['pickup_time'])),
                    'return_time' => date('H:i', strtotime($request['return_time'])),
                    'pickup_ot' => $request['pickup_ot_price'],
                    'return_ot' => $request['return_ot_price'],
                    'total_all_day' => $request['total_all_day'],
                    'day_rent' => $request['total_day'],
                    'week_rent' => $request['total_week'],
                    'month_rent' => $request['total_month'],
                    'overtime' => $request['grace_period_hours'],
                    'overtime_price' => $request['grace_period_price'],
                    'is_price_member' => $request['is_member'],
                    'date_price' => (isset($arr_day)&&$arr_day)?json_encode($arr_day):'',
                    'week_price' => (isset($arr_week)&&$arr_week)?json_encode($arr_week):'',
                    'monthly_price' => (isset($arr_month)&&$arr_month)?json_encode($arr_month):'',
                    'car_price' => $request['total_car_price'],
                    'baby_seat' => json_encode($baby_seat),
                    'insurance' => json_encode($insurance),
                    'return_other_branch_price' => $request['return_other_branch_price'],
                    'damage_insurance_price' =>  $request['damage_insurance_price'],
                    'vat' => $request['vat'],
                    'discount_price' => (isset($request['promotion_price'])&&$request['promotion_price'])?$request['promotion_price']:0,
                    'total_price' => $request['total_price'],
                    'promotion_type' => $request['promotion_type'],
                    'payment_type' => (isset($request['payment'])&&$request['payment'])?$request['payment']:'transfer',
                    'get_tax' => (isset($request['get_tax'])&&$request['get_tax'])?$request['get_tax']:0,
                    'remark' => (isset($request['customer_remark'])&&$request['customer_remark'])?$request['customer_remark']:'',
                    'booking_status' => 1,
                    'booking_type' => 1,
                    'booking_car_for' => 1,
                    'add_by' => $id_customer,
                    'add_datetime' => date('Y-m-d H:i:s'),
                    'update_by' => $id_customer,
                    'update_datetime' => date('Y-m-d H:i:s')
                );

                $id_booking = DB::table('app_car_booking')->insertGetId($ins_booking);
                
                if(isset($request['promotion_type'])&&$request['promotion_type'])
                {
                    if($request['promotion_type']=='reward_code')
                    {
                        $promotion = array(
                            'id_booking' => $id_booking,
                            'id_customer_exchange' => $request['id_customer_exchange'],
                            'reward_status' => 1,
                            'add_by' => $id_customer,
                            'add_datetime' => date('Y-m-d H:i:s'),
                            'update_by' => $id_customer,
                            'update_datetime' => date('Y-m-d H:i:s')
                        );   
                        DB::table('app_car_booking_reward')->insertGetId($promotion);             

                        DB::table('app_customer_exchange')
                        ->where('id_customer_exchange', $request['id_customer_exchange'])
                        ->update(array('reward_status' => 1));
                    }
                    else
                    if ($request['promotion_type']=='promotion_code') 
                    {                   
                        $promotion = array(
                            'id_booking' => $id_booking,
                            'id_promotion' => $request['id_promotion'],
                            'promotion_status' => 1,
                            'add_by' => $id_customer,
                            'add_datetime' => date('Y-m-d H:i:s'),
                            'update_by' => $id_customer,
                            'update_datetime' => date('Y-m-d H:i:s')
                        );

                        DB::table('app_car_booking_promotion')->insertGetId($promotion); 
                    }
                    else
                    if ($request['promotion_type']=='coupon_code') 
                    {      
                        $promotion = array(
                            'customer_use' => $id_customer,
                            'id_coupon_booking' => $id_booking,
                            'coupon_code_status' => 1,
                            'update_by' => $id_customer,
                            'update_datetime' => date('Y-m-d H:i:s')
                        );

                        DB::table('app_coupon_code')
                            ->where('id_coupon_code', $request['id_promotion'])
                            ->update($promotion);

                        /*$voucher = explode(',',$this->request['voucher']);
                        foreach($voucher as $_item)
                        {
                            $data_coupon_code = array(
                                'id_booking' => $id_booking,
                                'coupon_code_status' => 1,
                                'add_by' => $id_customer,
                                'add_datetime' => date('Y-m-d H:i:s'),
                                'update_by' => $id_customer,
                                'update_datetime' => date('Y-m-d H:i:s')
                            );
                            $this->db->update('app_coupon_code', $data_coupon_code, array('id_coupon_code'=>$_item));
                        }*/
                    }
                }                           

                if(isset($id_booking)&&$id_booking)
                {
                    //keep log
                    $log_data = array(
                        'id_customer' => $id_customer,
                        'id_car' => (isset($request['id_car'])&&$request['id_car'])?$request['id_car']:0,
                        'booking_data' => json_encode($ins_booking),
                        'booking_type' => 1,
                        'booking_status' => 1,
                        'name' => $request['customer_name'],
                        'lastname' => $request['customer_lastname'],
                        'phone' => $request['customer_mobile'],
                        'email' => $request['customer_email'],  
                        'staff_accept' => 0
                    );

                    $data_booking_log = array(
                        'id_booking' => $id_booking,
                        'log_data' => json_encode($log_data),
                        'add_by' => $id_customer,
                        'add_datetime' => date('Y-m-d H:i:s'),
                        'update_by' => $id_customer,
                        'update_datetime' => date('Y-m-d H:i:s')
                    );
                    $id_booking_log = DB::table('app_car_booking_log')->insertGetId($data_booking_log);
                
                
                    $booking_code = ($request['id_branch']==3)?'M'.$booking_code:$booking_code;

                    $arr_request = array(
                        'id_booking' =>  $id_booking
                    );

                    $res_booking_info = $this->api_booking->booking_info($arr_request);
                    $booking_info = response()->json($res_booking_info);
                    $arr_booking_info = json_decode($booking_info->getContent());
                    
                    $this->data['booking'] =  $arr_booking_info->original;

                    //send sms
                    $booking_request = array(
                        'id_booking' => $id_booking,
                        'message' => 'เพิ่มเพื่อนกับเรา@Line https://luvdrive.com/addFriend/th เพื่อยืนยันการจอง#'.$booking_code,
                        'booking_status' => 1,
                        'phone' => $request['customer_mobile']
                    );
                    $this->api_sms->sms_booking($booking_request);

                    //api line notify
                    $arr_message = array(
                        'id_booking' => $id_booking,
                        'booking_code' => $booking_code,
                        'group' => 'booking',
                        'section' => 'reserve'
                    );
                    $this->api_line->sendMessageLine($arr_message);
                           
                    //send mail to customer
                    $this->send_mail_booking($lang, $this->data['booking'], $booking_code);

                    return view('booking.bookingThankyou')->with('data', $this->data);
                }
            }
            return redirect('/');
        }
        else
            return redirect('/');
    }

    public function genHtmlBooking($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $arr_request = array(
            'id_booking' => $request['id_booking']
        );

        $res_booking_info = $this->api_booking->booking_info($arr_request);
        $booking_info = response()->json($res_booking_info);
        $arr_booking_info = json_decode($booking_info->getContent());
        $booking = $arr_booking_info->original;
        //echo'<pre>';print_r($booking);exit;
        $this->data['booking'] = $booking;

        return view('booking.bookingStatus')->with('data', $this->data);
    }
    
    private function send_mail_booking($lang, $data_booking, $booking_code)
    {
        $customer_email = $data_booking->email;

        if($lang=='th')
        {
            $subject = 'แจ้งการจองรถเช่ากับ LuvDrive | หมายเลขการจอง #'.$booking_code;
            Mail::send(['html' => 'booking.bookingEmailTH'], ['booking' => $data_booking], function($message) use ($subject, $customer_email)
            {
                $message->to($customer_email, 'Email Message')
                ->bcc('jirat.bw@gmail.com','Jirat')
                ->subject($subject);
            });
        }
        else
        {
            $subject = 'Thank you for car rental with LuvDrive | Booking code #'.$booking_code;
            Mail::send(['html' => 'booking.bookingEmailEN'], ['booking' => $data_booking], function($message) use ($subject, $customer_email)
            {
                $message->to($customer_email, 'Email Message')
                ->bcc('jirat.bw@gmail.com','Jirat')
                ->subject($subject);
            }); 
        }
    }

    private function check_captcha($recaptcha)
    {    
        $captchaContact = config('recaptcha.booking.secret_key');
        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$captchaContact."&response=".$recaptcha."&remoteip=".request()->ip();
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        $output = curl_exec($ch); 
        curl_close($ch);      
            
        $status= json_decode($output, true);
        
        if ($status['success'])
            return true;          
        else
            return false;
    }

    private function get_promotion_code($promotion_code, $id_branch)
    {
        return DB::table('app_promotion')
            ->where('promotion_code', $promotion_code)
            ->where('promotion_startdate', '<=', Carbon::now())
            ->where('promotion_enddate', '>=', Carbon::now())
            ->where('id_branch',$id_branch)
            ->first();
    }

    private function get_reward_code($promotion_code)
    {
        return DB::table('app_customer_exchange')
            ->where('reward_promotion_code', $promotion_code)
            ->first();
    }

    private function get_booking_code()
    {
        return DB::table('app_car_booking')
            ->orderBy('id_booking', 'desc')
            ->first();
    }
}