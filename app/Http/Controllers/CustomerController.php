<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use App\Http\Controllers\Api\PointController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\LineController;
use GuzzleHttp\Client;
use Carbon\Carbon;
use App\Helpers\GlobalHelper;
use App\Models\GlobalModel;
use App\Models\CustomerModel;
use App\Models\BookingModel;
use App\Models\RewardModel;
use App;
use Config;

class CustomerController extends Controller
{
    public function __construct()
    {   
        $this->api_point = new PointController;
        $this->api_reward = new RewardController;
        $this->api_line = new LineController;
        $this->client = new Client();
        $this->data['js'] = array('AutoProvince.js', 'customer.js?ver=1.2.3');
    }

    public function login($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('customer.login')->with('data', $this->data);
    }

    public function happyBirthdayGift($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
        {
            $id_reward = 19;
            $reward_status = 0; 
            $exchange_reward = collect(CustomerModel::exchange_reward($request['id_customer'], $id_reward, $reward_status))->all();
            
            if(isset($exchange_reward)&&$exchange_reward)
                return response()->json(['exchange' => 1, 'message'=> 'ขออภัยค่ะ ท่านได้รับของขวัญวันเกิดแล้ว รบกวนตรวจสอบได้ที่ เมนูโค้ดส่วนลดของฉัน ค่ะ']);
            else
            {
                $arr_request = array(
                    'id_customer' => $request['id_customer'],
                    'id_reward' => $id_reward,
                    'code_expire' => date('Y-m-d 23:59:59', strtotime('+1 month'))
                );

                $res_gen_code = $this->api_reward->genCode($arr_request);
                $gen_code_info = response()->json($res_gen_code);
                $arr_gen_code = json_decode($gen_code_info->getContent());
                $gen_code = $arr_gen_code->original;

                return view('customer.modalHappyBirthDayGift')->with('data', $this->data);
            }
        }
    }

    public function popupLogin($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $this->data['lang'] = $lang;
        $this->data['request'] = $request;

        return view('customer.modalLogin')->with('data', $this->data);
    }

    public function register($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('customer.register')->with('data', $this->data);
    }

    public function submitRegister($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $recaptcha = $request['g-recaptcha-response-register'];      
        $result_captcha = $this->check_captcha($recaptcha);

        if($result_captcha==true)
        {
            $data_customer = array(
                'uuid_customer' => (string) Str::uuid(),
                'name' => $request['customer_name'],
                'lastname' => $request['customer_lastname'],
                'email' => $request['customer_email'],
                'phone' => $request['customer_mobile'],
                'password' => $request['customer_password'],
                'customer_status' => 0,
                'subscribe' => $request['subscribe'],
                'consent_personal' => $request['consent_personal'],
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_datetime' => date('Y-m-d H:i:s')
            );

            $id_customer = DB::table('app_customer')->insertGetId($data_customer);
            
            $subject = 'LuvDrive : แจ้งข้อมูลการเข้าใช้งานเว็บไซต์';
            $customer_email = $request['customer_email'];

            Mail::send(['html' => 'customer.emailCustomer'], ['text_html' => $data_customer], function($message) use ($subject, $customer_email)
            {
                $message->to($customer_email, 'Email Message')->subject($subject);
            });

            return view('customer.registerThanks');
        }
        else
            return redirect('/');
    }    

    public function checkCustomer($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $id_customer = (isset($request['id_customer'])&&$request['id_customer'])?$request['id_customer']:'';
        $email = (isset($request['customer_email'])&&$request['customer_email'])?$request['customer_email']:'';
        $passoword = (isset($request['customer_password'])&&$request['customer_password'])?$request['customer_password']:'';
        $page_type = (isset($request['page_type'])&&$request['page_type'])?$request['page_type']:'';

        $customer = GlobalHelper::customerHelper($id_customer, $email, $passoword);
        
        if(isset($customer)&&$customer)
        {
            if($page_type=='register')
                return response()->json(['code' => 200, 'is_user' => 1, 'message'=> 'อีเมลนี้เป็นสมาชิกเลิฟไดร์ฟอยู่แล้วค่ะ']);
            else
            if($page_type=='login')
            {
                if($customer->customer_status==1)
                    return response()->json(['code' => 200, 'is_user' => 0, 'message'=> 'ขออภัยคะ ไม่พบข้อมูลของท่าน กรุณาตรวจสอบอีกครั้ง']);
                else
                {
                    session(['customer' => $customer]);
                    return response()->json(['code' => 200, 'is_user' => 1, 'message'=> '']);
                }
            }
            else
            if($page_type=='forgot_password')
                return response()->json(['code' => 200, 'is_user' => 1, 'message'=> '']);
            else
            if($page_type=='change_password')
                return response()->json(['code' => 200, 'is_user' => 1, 'message'=> '']);
        }
        else
        {
            if($page_type=='register')
                return response()->json(['code' => 200, 'is_user' => 0, 'message'=> '']);
            else
            if($page_type=='login')
                return response()->json(['code' => 200, 'is_user' => 0, 'message'=> 'ขออภัยคะ ไม่พบข้อมูลของท่าน กรุณาตรวจสอบอีกครั้ง']);
            else
            if($page_type=='forgot_password')
                return response()->json(['code' => 200, 'is_user' => 0, 'message'=> 'ไม่พบอีเมลของท่าน']);
            else
            if($page_type=='change_password')
                return response()->json(['code' => 200, 'is_user' => 0, 'message'=> 'รหัสผ่านเดิมไม่ถูกต้อง']);
        }
    }

    public function forgotPassword($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('customer.forgotPassword')->with('data', $this->data);
    }

    public function sendPassword($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_customer = '';
        $email = $request['customer_email'];
        $passoword = '';

        $data_customer = GlobalHelper::customerHelper($id_customer, $email, $passoword);
        $recaptcha = $request['g_recaptcha'];      
        $result_captcha = $this->check_captcha($recaptcha);

        if($result_captcha==true)
        {
            $subject = 'LuvDrive : แจ้งข้อมูลการเข้าใช้งานเว็บไซต์';
            $customer_email = $request['customer_email'];

            Mail::send(['html' => 'customer.emailCustomer'], ['text_html' => (array)$data_customer], function($message) use ($subject, $customer_email)
            {
                $message->to($customer_email, 'Email Message')->subject($subject);
            });

            return response()->json(['code' => 200, 'message'=> '']);
        }
        else
            return response()->json(['code' => 400, 'message'=> 'not found']);
    }

    public function customerProfile($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        if(session()->has('customer'))
        {
            if(isset(session('customer')->customer_status)&&(session('customer')->customer_status==1))
                return redirect('sign-out/th');
            else
            {
                $this->data['customer'] = GlobalHelper::customerHelper(session('customer')->id_customer,'','');
                $this->data['reward'] = GlobalHelper::rewardHelper(1);
                $this->data['gift'] = (isset(session('customer')->id_customer)&&(session('customer')->id_customer==45898))?GlobalHelper::rewardHelper(2):'';
                $this->data['customer_exchange_gifts'] = GlobalModel::get_customer_exchange_gifts(session('customer')->id_customer, date('Y-m-d'));

                return view('customer.profile')->with('data', $this->data);
            }
        }
        else
            return redirect('/');
    }

    public function editProfile($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        if(session()->has('customer'))
        {
            if(isset(session('customer')->customer_status)&&(session('customer')->customer_status==1))
                return redirect('sign-out/th');
            else
            {
                $this->data['customer'] = GlobalHelper::customerHelper(session('customer')->id_customer,'','');

                return view('customer.editProfile')->with('data', $this->data);
            }
        }
        else
            return redirect('/');
    }

    public function updateProfile($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(session()->has('customer'))
        {
            $data_address = array(
                'address_no' => $request['address_no'],
                'address_moo' => $request['address_moo'],
                'address_place' => $request['address_place'],
                'address_soi' => $request['address_soi'],
                'address_road' => $request['address_road'],
                'province' => $request['province'],
                'amphur' => $request['amphur'],
                'district' => $request['district'],
                'postcode' => $request['postcode']
            );

            $data_customer = array(
                'id_card' => $request['id_card'],
                'driver_license' => $request['driver_license'],
                'name' => $request['name'],
                'lastname' => $request['lastname'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'address' => json_encode($data_address),
                'update_by' => session('customer')->id_customer,
                'update_datetime' => date('Y-m-d H:i:s')
            );
            
            DB::table('app_customer')
                ->where('id_customer', session('customer')->id_customer)
                ->update($data_customer);
            
            return redirect('profile/'.$lang)->with('data', $this->data);
        }
        else
            return redirect('/');
    }

    public function updatePassword($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(session()->has('customer'))
        {
            $data_customer = array(
                'password' => $request['customer_password'],
                'update_by' => session('customer')->id_customer,
                'update_datetime' => date('Y-m-d H:i:s')
            );

            DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update($data_customer);
            
            return redirect('change-password/'.$lang);
        }
        else
            return redirect('/');
    }

    public function updateTaxInvoince($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(session()->has('customer'))
        {
            $data_tax_info = array(
                'tax_type' => $request['tax_type'],
                'tax_person_name' => $request['tax_person_name'],
                'tax_company_name' => $request['tax_company_name'],
                'tax_company_branch' => $request['tax_company_branch'],
                'tax_id_card' => $request['tax_id_card'],
                'address_no' => $request['address_no'],
                'address_moo' => $request['address_moo'],
                'address_place' => $request['address_place'],
                'address_soi' => $request['address_soi'],
                'address_road' => $request['address_road'],
                'province' => $request['province'],
                'amphur' => $request['amphur'],
                'district' => $request['district'],
                'zip_code' => $request['postcode']
            );

            DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('tax_info' => $data_tax_info));
            
            return redirect('edit-tax-invoice/'.$lang);
        }
        else
            return redirect('/');
    }

    public function uploadFile($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(session()->has('customer'))
        {
            $data_customer = GlobalHelper::customerHelper(session('customer')->id_customer,'','');
            $path = '/'.session('customer')->id_customer; 

            if($request->file('upload_id_card')&&$request->file('upload_id_card')->isValid())
            {                    
                if($data_customer->id_card_file)
                    @unlink($data_customer->id_card_file);

                $path_file = $request->file('upload_id_card')->store($path, ['disk' => 'photos_upload_customer']);
                DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('id_card_file' => 'public/assets/files/customer/'.$path_file));
            }
            
            if($request->file('upload_driver_card')&&$request->file('upload_driver_card')->isValid())
            {
                if($data_customer->driver_card_file)
                    @unlink($data_customer->driver_card_file);

                $path_file = $request->file('upload_driver_card')->store($path, ['disk' => 'photos_upload_customer']);
                DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('driver_card_file' => 'public/assets/files/customer/'.$path_file));
            }

            return redirect('upload-file/'.$lang);
        }
        else
            return redirect('/');        
    }

    public function deleteImage($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(session()->has('customer'))
        {
            $data_customer = GlobalHelper::customerHelper(session('customer')->id_customer,'','');

            if($request['image_type']=='id_card')
            {
                unlink($data_customer->id_card_file);

                DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('id_card_file' => ''));
            }
            else
            if($request['image_type']=='driver_card')
            {
                unlink($data_customer->driver_card_file);

                DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('driver_card_file' => ''));
            }

            return redirect('upload-file/'.$lang);
        }
        else
            return redirect('/');     
    }

    public function historyScore($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $page = $request['page']?$request['page']:1;
        $point_status = $request['point_status'];
        
        $arr_request = array(
            'id_customer' => session('customer')->id_customer,
            'point_status' => $point_status
        );

        $res_point = $this->api_point->point_data($arr_request);
        $point_info = response()->json($res_point);
        $arr_point = json_decode($point_info->getContent());
        $point =  $arr_point->original;

        if(isset($point->data_point)&&$point->data_point)
        {
            $arr_total_point_data = array(
                'total_booking' => count($point->data_point),
                'total' => count($point->data_point)
            );

            $this->data['total_all_point'] = $this->paginate($arr_total_point_data, $point_status);
        }

        $this->data['history_point'] = $point->data_point;
        return view('customer.boxMyScore')->with('data', $this->data);
    }

    public function historyCar($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $page = $request['page']?$request['page']:1;
        $booking_status = $request['booking_status'];
        
        $res_total_booking = $this->client->request('POST', 'http://luvdrive.com/api/booking/booking_customer', [
            'form_params' => [
                'id_customer' => session('customer')->id_customer,
                'booking_status' => $booking_status,
            ]
        ]);
        $total_booking = collect(json_decode($res_total_booking->getBody()->getContents(), true));

        $res_history_booking = $this->client->request('POST', 'http://luvdrive.com/api/booking/booking_customer', [
            'form_params' => [
                'id_customer' => session('customer')->id_customer,
                'booking_status' => $booking_status,
                'page' => $page
            ]
        ]);
        $history_booking = collect(json_decode($res_history_booking->getBody()->getContents(), true));

        $this->data['total_booking'] = $this->paginate($total_booking, $booking_status);
        $this->data['history_booking'] = $history_booking;

        return view('customer.boxMyRental')->with('data', $this->data);
    }

    public function exchangeReward($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_reward = $request['id_reward']?$request['id_reward']:1;
        $customer_point = $request['customer_point']?$request['customer_point']:0;
        $reward_point = $request['reward_point']?$request['reward_point']:0;
        
        $code_request = array(
            'id_reward' => $id_reward,
            'point' => $reward_point,
            'id_customer' => session('customer')->id_customer,
            'items' => 1
        );
        
        $res_reward = $this->api_reward->exchange_reward($code_request);
        $reward_info = response()->json($res_reward);
        $arr_reward = json_decode($reward_info->getContent());
        $exchange_reward =  $arr_reward->original; 

        if(isset($exchange_reward)&&$exchange_reward)
        {
            $exchange_data = array(
                'id_reward' => $id_reward,
                'point_use' => $reward_point,
                'reward_promotion_code' => $exchange_reward->promotion_code,
                'reward_expired' => date('Y-m-d 23:59:59', strtotime('+1 months')),
                'reward_status' => 0,
                'add_by' => session('customer')->id_customer,
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_by' => session('customer')->id_customer,
                'update_datetime' => date('Y-m-d H:i:s'),
            );

            $id_customer_exchange = DB::table('app_customer_exchange')->insertGetId($exchange_data);

            $data_point = GlobalHelper::pointHelper(session('customer')->id_customer);

            if(isset($data_point)&&$data_point)
            {
                $total_expire_point = 0;
                foreach($data_point as $val)
                {
                    if(($total_expire_point<=$reward_point)||($reward_point>0))
                    {
                        if($val->point>=$reward_point)
                        {
                            if($val->point_balance>0)
                            {
                                $point_balance = $val->point_balance-$reward_point;
                                $arr_point[$val->id_point] = array(
                                    'id_point' => $val->id_point,
                                    'point_balance' => ($point_balance>0)?$point_balance:0,
                                    'point_status' => ($point_balance>0)?1:3
                                );

                                $total_expire_point = $total_expire_point+$val->point_balance;
                                $reward_point = $reward_point-$val->point_balance;
                            }
                            else
                            {
                                //point_balance =0
                                $arr_point[$val->id_point] = array(
                                    'id_point' => $val->id_point,
                                    'point_balance' => $val->point-$reward_point,
                                    'point_status' => 1
                                );

                                $total_expire_point = $total_expire_point+$val->point;
                                $reward_point = $reward_point-$val->point;
                            }
                        }
                        else
                        {
                            if($val->point>=$reward_point)
                                $point_balance = $val->point-$reward_point;
                            else
                                $point_balance = 0;

                            $arr_point[$val->id_point] = array(
                                'id_point' => $val->id_point,
                                'point_balance' => $point_balance,
                                'point_status' => 3
                            );

                            $total_expire_point = $total_expire_point+$val->point;
                            $reward_point = $reward_point-$val->point;
                        }
                    }
                }

                /*if(session('customer')->id_customer==4541)
                {
                    echo'<pre>';
                    //print_r($data_point);
                    print_r($arr_point);
                    //exit;
                }*/

                if(isset($arr_point)&&$arr_point)
                {
                    foreach($arr_point as $val)
                    {
                        $data_point = array(
                            'point_status' => $val['point_status'],
                            'point_balance' => $val['point_balance'],
                            'update_by' => session('customer')->id_customer,
                            'update_datetime' => date('Y-m-d H:i:s')
                        );

                        DB::table('app_point')
                            ->where('id_point', $val['id_point'])
                            ->update($data_point);
                    }
                }

                $arr_request = array(
                    'id_customer' => session('customer')->id_customer
                );

                $res_point_info = $this->api_point->sum_point($arr_request);
                $point_info = response()->json($res_point_info);
                $arr_point_info = json_decode($point_info->getContent());
                $sum_point = $arr_point_info->original;

                /*$customer_point = session('customer')->point - $request['reward_point'];
                $total_point = ($customer_point>0)?$customer_point:0;*/
                
                DB::table('app_customer')
                    ->where('id_customer', session('customer')->id_customer)
                    ->update(array('point' => $sum_point->total_point));

                $this->data['exchange_info'] = $exchange_data;

                $customer = GlobalModel::get_customer(session('customer')->id_customer);
                session(['customer' => $customer]);

                return view('customer.boxShowCode')->with('data', $this->data);
            }
        }
    }

    public function exchangeGiftsPremium($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
        {  
            $this->data['customer'] = GlobalHelper::customerHelper(session('customer')->id_customer,'','');
            $this->data['request'] = $request->all();

            return view('customer.confirmDetailDelivery')->with('data', $this->data);
        }
    }

    public function thankyouExchange($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(isset(session('customer')->id_customer)&&session('customer')->id_customer)
        { 
            $id_customer = session('customer')->id_customer;
            $id_reward = $request['id_reward'];
            $reward_status = 0; 
            
            $arr_request = array(
                'id_customer' => session('customer')->id_customer,
                'id_reward' => $request['id_reward'],
                'reward_category' => $request['reward_category'],
                'items' => 1,
                'point' => session('customer')->point
            );

            /*$res_reward = $this->api_reward->exchange_reward($arr_request);
            $reward_info = response()->json($res_reward);
            $arr_reward = json_decode($reward_info->getContent());
            $exchange_reward =  $arr_reward->original; */
            
            if(isset($exchange_reward)&&$exchange_reward)
            {
                $reward_point = $exchange_reward->reward_minimum_point;

                $exchange_data = array(
                    'id_reward' => $id_reward,
                    'point_use' => $reward_point,
                    'reward_promotion_code' => '',
                    'reward_expired' => date('Y-m-d H:i:s'),
                    'reward_status' => 1,
                    'add_by' => session('customer')->id_customer,
                    'add_datetime' => date('Y-m-d H:i:s'),
                    'update_by' => session('customer')->id_customer,
                    'update_datetime' => date('Y-m-d H:i:s'),
                );

                //$id_customer_exchange = DB::table('app_customer_exchange')->insertGetId($exchange_data);

                //$data_point = GlobalHelper::pointHelper(session('customer')->id_customer);

                if(isset($data_point)&&$data_point)
                {
                    $total_expire_point = 0;
                    foreach($data_point as $val)
                    {
                        if(($total_expire_point<=$reward_point)||($reward_point>0))
                        {
                            if($val->point>=$reward_point)
                            {
                                if($val->point_balance>0)
                                {
                                    $point_balance = $val->point_balance-$reward_point;
                                    $arr_point[$val->id_point] = array(
                                        'id_point' => $val->id_point,
                                        'point_balance' => ($point_balance>0)?$point_balance:0,
                                        'point_status' => ($point_balance>0)?1:3
                                    );

                                    $total_expire_point = $total_expire_point+$val->point_balance;
                                    $reward_point = $reward_point-$val->point_balance;
                                }
                                else
                                {
                                    //point_balance =0
                                    $arr_point[$val->id_point] = array(
                                        'id_point' => $val->id_point,
                                        'point_balance' => $val->point-$reward_point,
                                        'point_status' => 1
                                    );

                                    $total_expire_point = $total_expire_point+$val->point;
                                    $reward_point = $reward_point-$val->point;
                                }
                            }
                            else
                            {
                                if($val->point>=$reward_point)
                                    $point_balance = $val->point-$reward_point;
                                else
                                    $point_balance = 0;

                                $arr_point[$val->id_point] = array(
                                    'id_point' => $val->id_point,
                                    'point_balance' => $point_balance,
                                    'point_status' => 3
                                );

                                $total_expire_point = $total_expire_point+$val->point;
                                $reward_point = $reward_point-$val->point;
                            }
                        }
                    }

                    if(isset($arr_point)&&$arr_point)
                    {
                        foreach($arr_point as $val)
                        {
                            $data_point = array(
                                'point_status' => $val['point_status'],
                                'point_balance' => $val['point_balance'],
                                'update_by' => session('customer')->id_customer,
                                'update_datetime' => date('Y-m-d H:i:s')
                            );

                            /*DB::table('app_point')
                                ->where('id_point', $val['id_point'])
                                ->update($data_point);*/
                        }
                    }

                    $arr_request = array(
                        'id_customer' => session('customer')->id_customer
                    );

                    /*$res_point_info = $this->api_point->sum_point($arr_request);
                    $point_info = response()->json($res_point_info);
                    $arr_point_info = json_decode($point_info->getContent());
                    $sum_point = $arr_point_info->original;
                    
                    DB::table('app_customer')
                        ->where('id_customer', session('customer')->id_customer)
                        ->update(array('point' => $sum_point->total_point));

                    $customer = GlobalModel::get_customer(session('customer')->id_customer);*/
                    session(['customer' => $customer]);
                }
            }

            $bookingGift = collect(BookingModel::bookingGift())->all();
            if (isset($bookingGift)&&$bookingGift) 
            {  
                $last_booking_code = $bookingGift[0]->booking_code;
                $no = (int)$last_booking_code;
                $no++;
                $num_code = sprintf("%03d", $no);
                $booking_code = $num_code;

            }
            else
                $booking_code = (date('y', strtotime('+543 years'))) . '0001';

            $data_booking = array( 
                'booking_code' => $booking_code,
                'id_customer' => $id_customer,
                'id_reward' => $request['id_reward'],
                'booking_status' => 1,
                'add_by' => $id_customer,
                'add_datetime' => date('Y-m-d H:i:s'),
                'update_by' => $id_customer,
                'update_datetime' => date('Y-m-d H:i:s')
            );

            //$id_booking = GlobalModel::insertData('app_gift_booking', $data_booking);

            $data_address = array(
                'id_customer' => $id_customer,
                'address_no' => $request['address_no'],
                'address_moo' => $request['address_moo'],
                'address_place' => $request['address_place'],
                'address_soi' => $request['address_soi'],
                'address_road' => $request['address_road'],
                'province' => $request['province'],
                'amphur' => $request['amphur'],
                'district' => $request['district'],
                'postcode' => $request['postcode'],
                'update_by' => $id_customer,
                'update_datetime' => date('Y-m-d H:i:s')
            );

            $addressOrder = collect(CustomerModel::addressOrder($id_customer))->all();
            if(isset($addressOrder)&&$addressOrder)
            {
                
            }
            else
            {
                $data_address['add_by'] = $id_customer;
                $data_address['add_datetime'] = date('Y-m-d H:i:s');

                $id_address = GlobalModel::insertData('app_customer_address', $data_address);
            }

            $RewardInfo = RewardModel::RewardInfo(2, $request['id_reward']);

            $arr_message = array(
                //'id_booking' => $id_booking,
                'booking_code' => $booking_code,
                'group' => 'booking',
                'messages' => 'คุณ'.$request['name'].'หมายเลข : '.$booking_code.' แลก '.$RewardInfo->reward_title.' จำนวน 1 อัน',
                'delivery' => '1'
            );

            //$this->api_line->sendMessageLine($arr_message);
            
            $data_exchange = array(
                'booking_code' => $booking_code,
                'customer' => $request->all(),
                'reward' => $RewardInfo,
                'add_datetime' => date('Y-m-d H:i:s'),
            );
            //$this->send_mail_booking($lang, $data_email);

            $this->data['data_exchange'] = $data_exchange;

            return view('customer.thankyouGift')->with('data', $this->data);
        }
    }

    private function send_mail_booking($lang, $data_email)
    {
        $customer_email = $data_email['customer']['email'];

        $subject = 'ขอบคุณสำหรับการแลกของกำนัล LuvDrive | หมายเลขคำสั่งซื้อ #'.$data_email['booking_code'];
        Mail::send(['html' => 'customer.emailGift'], ['data_email' => $data_email], function($message) use ($subject, $customer_email)
        {
            $message->to($customer_email, 'Email Message')
            //->bcc('jirat.bw@gmail.com','Jirat')
            ->subject($subject);
        });
    }

    public function exchangeGifts($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        $id_reward = $request['id_reward']?$request['id_reward']:1;
        $customer_point = $request['customer_point']?$request['customer_point']:0;
        $reward_point = $request['reward_point']?$request['reward_point']:0;

        $code_request = array(
            'point' => $reward_point,
            'id_customer' => session('customer')->id_customer,
            'item_gifts' => $request['item_gifts']
        );
        
        $res_exchange_gifts = $this->api_reward->exchange_gift($code_request);
        $exchange_gifts_info = response()->json($res_exchange_gifts);
        $arr_exchange_gifts = json_decode($exchange_gifts_info->getContent());
        $exchange_gifts =  $arr_exchange_gifts->original;

        $this->data['exchange_reward'] = $exchange_gifts;

        return view('customer.boxShowGifts')->with('data', $this->data);
    }

    public function historyReward($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);
        
        $page = $request['page']?$request['page']:1;
        $reward_status = $request['reward_status'];
        
        $res_total_reward = $this->client->request('POST', 'http://luvdrive.com/api/reward/get_data', [
            'form_params' => [
                'id_customer' => session('customer')->id_customer,
                'reward_status' => $reward_status,
            ]
        ]);
        $total_reward = collect(json_decode($res_total_reward->getBody()->getContents(), true));

        $res_history_reward = $this->client->request('POST', 'http://luvdrive.com/api/reward/get_data', [
            'form_params' => [
                'id_customer' => session('customer')->id_customer,
                'reward_status' => $reward_status,
                'page' => $page
            ]
        ]);
        $history_reward = collect(json_decode($res_history_reward->getBody()->getContents(), true));

        $this->data['total_reward'] = $this->paginate($total_reward, $reward_status);
        $this->data['history_reward'] = $history_reward;

        return view('customer.boxMyReward')->with('data', $this->data);
    }

    private function paginate($items, $status, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);

        return new LengthAwarePaginator($items->forPage($page, $perPage), $items['total'], $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);
    }

    private function check_captcha($recaptcha)
    {    
        $captchaContact = config('recaptcha.register.secret_key');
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
}