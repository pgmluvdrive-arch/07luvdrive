<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use App\Helpers\GlobalHelper;
use App;
use Config;

class PartnerController extends Controller
{
    public function __construct()
    {   
        $this->data['js'] = array('partner.js');
    }

    public function register($lang)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        return view('partner.register')->with('data', $this->data);
    }

    public function thankyouRegister($lang, Request $request)
    {
        $lang = (isset($lang)&&$lang)?$lang:'th';
        App::setlocale($lang);

        if(isset($request['g-recaptcha-response'])&&$request['g-recaptcha-response'])
        {
            $recaptcha = $request['g-recaptcha-response'];      
            $result_captcha = $this->check_captcha($recaptcha);

            if($result_captcha==true)
            {
                $data_partner = array(
                    'partner_name' => $request['partner_name'],
                    'partner_lastname' => $request['partner_lastname'],
                    'partner_phone' => $request['partner_phone'],
                    'partner_email' => $request['partner_email'],
                    'partner_career' => $request['partner_career'],
                    'partner_car_brand' => $request['partner_car_brand'],
                    'partner_car_year' => $request['partner_car_year'],
                    'partner_rental_address' => $request['partner_rental_address'],
                    'partner_rental_format' => $request['partner_rental_format'],
                    'price_rental_day' => str_replace(',', '', $request['price_rental_day']),
                    'price_rental_month' => str_replace(',', '', $request['price_rental_month']),
                    'partner_use_car' => $request['partner_use_car'],
                    'partner_rental_purpose' => $request['partner_rental_purpose'],
                    'partner_get_know' => $request['partner_get_know'],
                    'partner_experience_renting' => $request['partner_experience_renting'],
                    'partner_status' => 1,
                    'add_datetime' => date('Y-m-d H:i:s'),
                    'update_datetime' => date('Y-m-d H:i:s')
                );

                $id_partner = DB::table('app_partner_member')->insertGetId($data_partner);
                
                $this->sendMessage($lang, $data_partner);
                
                return view('partner.thankyouRegister')->with('data', $this->data);                
            }
            else
                return redirect('/'.$lang);
        }
        else
            return redirect('/'.$lang);
    }

    private function sendMessage($lang, $request)
    {  
        $partner_email = $request['partner_email'];
        $user_car = GlobalHelper::useCarHelper();
        $rental_purpose = GlobalHelper::rentalPurposeHelper();
        $get_know = GlobalHelper::getKnowHelper();
        $subject = 'LuvDrive : Thank you for your interest in renting a car | ขอบคุณสำหรับการสนใจปล่อยเช่ารถ';

        Mail::send(['html' => 'partner.emailHtmlTH'], ['partner' => $request, 'user_car' => $user_car, 'rental_purpose' => $rental_purpose, 'get_know' => $get_know], function($message) use ($subject, $partner_email)
        {
            $message->to($partner_email, 'Email Message')
                ->bcc(array('jirat.bw@gmail.com', 'nijwareeluvdrive@gmail.com'))
                ->subject($subject);
        });
    }

    private function check_captcha($recaptcha)
    {    
        $captchaPartnerRegister = config('recaptcha.partner_register.secret_key');
        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$captchaPartnerRegister."&response=".$recaptcha."&remoteip=".request()->ip();
        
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